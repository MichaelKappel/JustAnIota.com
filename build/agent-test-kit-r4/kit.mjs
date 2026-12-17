// Shared by run.mjs, score.mjs, measure.mjs and check.mjs: kit data, prompts, the token
// counter, message delivery (cut at the budget), IOTA-1 validation and file digests.
import fs from "node:fs";
import path from "node:path";
import crypto from "node:crypto";
import { createRequire } from "node:module";
import { fileURLToPath } from "node:url";
import { getEncoding } from "js-tiktoken";
import { generate, TASK_IDS } from "./graphs.mjs";

export const KIT = path.dirname(fileURLToPath(import.meta.url));
export const read = (f) => fs.readFileSync(path.join(KIT, f), "utf8");
export const sha256 = (s) => crypto.createHash("sha256").update(s).digest("hex");
export const TASKS = JSON.parse(read("tasks.json"));
export { generate, TASK_IDS };

const require = createRequire(import.meta.url);
export const IOTA1 = require("./iota-1/iota1.js");
IOTA1.useRegistry(JSON.parse(read("iota-1/core-registry.json")));

export const PRIMERS = {
  alpha2: read("iota-1/primer.txt").trimEnd(),
  m1: read("iota-1/candidate/primer-1.0.0-alpha.3.m1.txt").trimEnd(),
};

const enc = getEncoding("o200k_base");
export const tokens = (s) => enc.encode(s).length;

/** The message as delivered: cut after `budget` o200k tokens. */
export function deliver(text, budget) {
  const ids = enc.encode(text);
  if (ids.length <= budget) return { message: text, tokens: ids.length, tokens_written: ids.length, truncated: false };
  const cut = enc.decode(ids.slice(0, budget));
  return { message: cut, tokens: tokens(cut), tokens_written: ids.length, truncated: true };
}

/** Files whose digests every run records; score.mjs compares them with this kit. */
export const KIT_FILES = ["tasks.json", "graphs.mjs", "render.mjs", "kit.mjs", "run.mjs", "score.mjs", "iota-1/primer.txt", "iota-1/candidate/primer-1.0.0-alpha.3.m1.txt", "iota-1/iota1.js", "iota-1/core-registry.json"];
export const fileHashes = () => Object.fromEntries(KIT_FILES.map((f) => [f, sha256(read(f))]));

const fill = (tpl, vars) => tpl.replace(/\{([a-z_0-9]+)\}/g, (m, k) => (k in vars ? String(vars[k]) : m));
const withPrimers = (s) => fill(s, { primer_alpha2: PRIMERS.alpha2, primer_m1: PRIMERS.m1 });

export const ARMS = Object.keys(TASKS.arms);
export const ALL_ARMS = ARMS.concat(Object.keys(TASKS.control_arm));
const armDef = (arm) => TASKS.arms[arm] || TASKS.control_arm[arm];

/**
 * Prompts as system blocks: the first block is the same for every call of an arm (format
 * instructions and primer), so it can be cached; the second carries the per-call parts.
 */
export function senderPrompt(graph, arm, budget) {
  const a = TASKS.arms[arm];
  if (!a) throw new Error(`No sender for arm ${arm}`);
  return {
    system: [withPrimers(a.sender_format), fill(TASKS.sender_instructions, { budget })],
    user: fill(TASKS.sender_user, { question: graph.question, notes: graph.notes }),
  };
}

export function answerShape(graph) {
  return "{\"answers\": {" + graph.probes.map((p) => `"${p.id}": ${p.type === "set" ? "[...]" : "..."}`).join(", ") + "}}";
}

export function receiverPrompt(graph, arm, message) {
  const aid = withPrimers(armDef(arm).receiver_aid || "");
  return {
    system: aid ? [aid, TASKS.receiver_instructions] : [TASKS.receiver_instructions],
    user: fill(TASKS.receiver_user, {
      question: graph.question,
      message: message === "" ? TASKS.no_message : message,
      questions: graph.probes.map((p) => `${p.id}: ${p.q}`).join("\n"),
      shape: answerShape(graph),
    }),
    continuation: fill(TASKS.receiver_continuation, { steps: graph.continuation.steps.map((s, i) => `${i + 1}. ${s}`).join("\n") }),
  };
}

/**
 * Validate an IOTA-1 message under its arm's version. alpha.2 messages may span several
 * lines, each checked on its own; an m1 message is several lines by design and is checked
 * as one message, with its bad lines counted.
 */
export function checkIota(arm, message) {
  const version = TASKS.arms[arm] && TASKS.arms[arm].iota;
  if (!version) return null;
  if (version === IOTA1.CANDIDATE) {
    const r = IOTA1.validate(message, { version });
    const lines = message.split(/\r?\n/).filter((l) => l.trim()).length;
    return { version, lines, valid: r.ok ? lines : Math.max(0, lines - Math.max(1, r.bad_lines || 0)), errors: r.ok ? [] : [{ codes: r.issues.filter((i) => i.level === "error").map((i) => `${i.code}@${i.at}`) }] };
  }
  const lines = message.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
  const out = { version, lines: lines.length, valid: 0, errors: [] };
  for (const l of lines) {
    const r = IOTA1.validate(l, { version });
    if (r.ok) out.valid++;
    else out.errors.push({ line: l, codes: r.issues.filter((i) => i.level === "error").map((i) => i.code) });
  }
  return out;
}

export function parseJson(raw) {
  const s = String(raw || "");
  const a = s.indexOf("{");
  const b = s.lastIndexOf("}");
  if (a === -1 || b <= a) return null;
  try {
    return JSON.parse(s.slice(a, b + 1));
  } catch {
    return null;
  }
}

/** Billed cost of one call from its usage, with caching as billed and as if nothing were cached. */
export function cost(model, usage, prices = TASKS.prices) {
  if (!usage) return null;
  const p = prices.find((x) => String(model || "").startsWith(x.match));
  const u = {
    input: usage.input_tokens ?? (usage.prompt_tokens != null ? usage.prompt_tokens - ((usage.prompt_tokens_details || {}).cached_tokens || 0) : 0),
    cache_write: usage.cache_creation_input_tokens || 0,
    cache_read: usage.cache_read_input_tokens ?? ((usage.prompt_tokens_details || {}).cached_tokens || 0),
    output: usage.output_tokens ?? usage.completion_tokens ?? 0,
  };
  if (!p) return { ...u, usd: null, usd_uncached: null, note: `no price for ${model}` };
  const r = p.usd_per_mtok;
  const usd = (u.input * r.input + u.cache_write * r.cache_write_5m + u.cache_read * r.cache_read + u.output * r.output) / 1e6;
  const usd_uncached = ((u.input + u.cache_write + u.cache_read) * r.input + u.output * r.output) / 1e6;
  return { ...u, usd, usd_uncached };
}
