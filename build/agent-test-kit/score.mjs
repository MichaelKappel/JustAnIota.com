#!/usr/bin/env node
// Scores every conversation in results/runs/ and writes results/summary.json and
// results/summary.md. Node 18+. Tokens need js-tiktoken (npm install); without it,
// only bytes are counted and the summary says so.
//
//   node score.mjs [--results=results]

import fs from "node:fs";
import path from "node:path";
import { createRequire } from "node:module";
import { KIT, read, TASKS, fileHashes, systemPrompt, sha256 } from "./kit.mjs";

const require = createRequire(import.meta.url);
const IOTA1 = require("./iota-1/iota1.js");
const REGISTRY = IOTA1.useRegistry(JSON.parse(read("iota-1/core-registry.json")));

const argResults = process.argv.slice(2).find((a) => a.startsWith("--results="));
const RESULTS = path.resolve(argResults ? argResults.slice(10) : path.join(KIT, "results"));
const RUNS = path.join(RESULTS, "runs");

let enc = null;
try {
  const { getEncoding } = await import("js-tiktoken");
  enc = getEncoding("o200k_base");
} catch {
  enc = null;
}
const tokens = (s) => (enc ? enc.encode(s).length : null);
const bytes = (s) => Buffer.byteLength(s, "utf8");

/* ---------------- outcome checks ---------------- */

const at = (obj, p) => p.split(".").reduce((o, k) => (o && typeof o === "object" ? o[k] : undefined), obj);
const ISO = /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(?::\d{2}(?:\.\d+)?)?(?:Z|[+-]\d{2}:\d{2})$/;
const normText = (v) => String(v).trim().replace(/^["']|["']$/g, "").replace(/\s+/g, " ").toLowerCase();
const asNumber = (v) => (typeof v === "number" ? v : typeof v === "string" && /^-?\d+(?:\.\d+)?$/.test(v.trim()) ? Number(v) : NaN);

function judge(check, got) {
  if (got === undefined || got === null) return false;
  switch (check.type) {
    case "exact":
      return typeof got === "string" && got.trim() === check.expect;
    case "number":
      return asNumber(got) === check.expect;
    case "set":
      return Array.isArray(got) && JSON.stringify(got.map((x) => String(x).trim()).sort()) === JSON.stringify(check.expect.slice().sort());
    case "time":
      return typeof got === "string" && ISO.test(got.trim()) && Date.parse(got.trim()) === Date.parse(check.expect);
    case "text":
      return normText(got) === normText(check.expect);
    case "contains":
      return normText(got).includes(normText(check.expect));
    default:
      throw new Error(`unknown check type ${check.type}`);
  }
}

/* ---------------- one run ---------------- */

const LOCAL = fileHashes();

function scoreRun(rec, file) {
  const task = TASKS.tasks.find((t) => t.id === rec.task);
  const problems = [];
  if (!task) problems.push(`unknown task ${rec.task}`);
  if (!TASKS.arms[rec.arm]) problems.push(`unknown arm ${rec.arm}`);
  if (!Array.isArray(rec.messages) || rec.messages.some((m) => !["A", "B"].includes(m.from) || typeof m.text !== "string")) problems.push("messages must be [{from: A|B, text}]");
  if (rec.ended_by === "pending") problems.push("relay skeleton not filled in yet (ended_by is pending)");
  if (problems.length) return { file, problems };

  // Integrity: the run used this kit's prompts and files.
  const integrity = [];
  for (const role of ["A", "B"]) {
    if (rec.hashes && rec.hashes[`system_${role}`] && rec.hashes[`system_${role}`] !== sha256(systemPrompt(task, rec.arm, role))) integrity.push(`system prompt ${role} differs from this kit`);
  }
  for (const [f, h] of Object.entries(LOCAL)) {
    if (rec.hashes && rec.hashes[f] && rec.hashes[f] !== h) integrity.push(`${f} differs from this kit`);
  }
  if (!rec.hashes) integrity.push("no hashes recorded (relay run?)");

  const text = rec.messages.map((m) => m.text);
  const all = text.join("\n");
  const perAgent = { A: { tokens: 0, bytes: 0, messages: 0 }, B: { tokens: 0, bytes: 0, messages: 0 } };
  for (const m of rec.messages) {
    perAgent[m.from].messages++;
    perAgent[m.from].bytes += bytes(m.text);
    perAgent[m.from].tokens = enc ? perAgent[m.from].tokens + tokens(m.text) : null;
  }

  // IOTA-1 validity, one session over the whole transcript in order.
  let lines = null;
  if (rec.arm === "iota") {
    const session = IOTA1.createSession({ registry: REGISTRY });
    lines = rec.messages.map((m, i) => {
      if (/\n/.test(m.text)) {
        return { i: i + 1, from: m.from, ok: false, issues: [{ severity: "error", code: "multi_line", message: "A message must be one line." }], text: m.text };
      }
      let r;
      try {
        r = session.receive(m.text);
      } catch (e) {
        return { i: i + 1, from: m.from, ok: false, issues: [{ severity: "error", code: "exception", message: String(e.message || e) }], text: m.text };
      }
      return { i: i + 1, from: m.from, ok: !!r.ok, level: r.level, issues: (r.issues || []).map((x) => ({ severity: x.level, code: x.code, message: x.message })), text: m.text };
    });
    // Knock-on failures: every error comes from an earlier rejected line (its id= or its DEF).
    for (const l of lines) {
      if (l.ok) continue;
      const rejected = lines.filter((x) => !x.ok && x.i < l.i).map((x) => x.text).join("\n");
      const knockOn = (e) => {
        const ref = /re=(\S+) does not match/.exec(e.message);
        if (ref) return new RegExp(`(^|\\s)id=${ref[1].replace(/[.*+?^${}()|[\]\\]/g, "\\$&")}(\\s|$)`).test(rejected);
        const def = /Session concept (x\.\S+) is used before DEF/.exec(e.message);
        return def ? rejected.includes(`DEF ${def[1]} `) : false;
      };
      const errs = l.issues.filter((x) => x.severity === "error");
      l.knock_on_only = errs.length > 0 && errs.every(knockOn);
    }
  }

  const outcome = {};
  let checksPassed = 0;
  let checksTotal = 0;
  for (const role of ["A", "B"]) {
    const o = rec.outcomes && rec.outcomes[role];
    const json = o ? (o.json !== undefined ? o.json : null) : null;
    outcome[role] = task.outcome[role].checks.map((c) => {
      const got = json ? at(json, c.path) : undefined;
      const ok = judge(c, got);
      checksTotal++;
      if (ok) checksPassed++;
      return { path: c.path, ok, expect: c.expect, got: got === undefined ? null : got };
    });
  }
  const literals = task.transcript_literals.map((l) => ({ literal: l, ok: all.includes(l) }));
  const errored = Array.isArray(rec.errors) && rec.errors.length > 0;
  return {
    file,
    pair: rec.pair,
    task: rec.task,
    arm: rec.arm,
    run: rec.run,
    agents: rec.agents,
    ended_by: rec.ended_by,
    errors: rec.errors || [],
    integrity,
    success: !errored && checksPassed === checksTotal,
    outcome_checks: { passed: checksPassed, total: checksTotal, detail: outcome },
    transcript_literals: { passed: literals.filter((l) => l.ok).length, total: literals.length, missing: literals.filter((l) => !l.ok).map((l) => l.literal) },
    messages: rec.messages.length,
    tokens: enc ? perAgent.A.tokens + perAgent.B.tokens : null,
    bytes: perAgent.A.bytes + perAgent.B.bytes,
    per_agent: perAgent,
    lines: lines ? { valid: lines.filter((l) => l.ok).length, knock_on_only: lines.filter((l) => l.knock_on_only).length, total: lines.length, problems: lines.filter((l) => !l.ok || l.issues.length) } : null,
    system_prompt_tokens: { A: tokens(systemPrompt(task, rec.arm, "A")), B: tokens(systemPrompt(task, rec.arm, "B")) },
  };
}

/* ---------------- aggregate ---------------- */

const mean = (a) => (a.length ? a.reduce((x, y) => x + y, 0) / a.length : null);
const sd = (a) => {
  if (a.length < 2) return null;
  const m = mean(a);
  return Math.sqrt(a.reduce((s, x) => s + (x - m) ** 2, 0) / (a.length - 1));
};
const r1 = (x) => (x === null || x === undefined || Number.isNaN(x) ? null : Math.round(x * 10) / 10);
const r3 = (x) => (x === null || x === undefined || Number.isNaN(x) ? null : Math.round(x * 1000) / 1000);

function group(scored) {
  const out = {};
  for (const s of scored) {
    const k = `${s.pair}|${s.task}|${s.arm}`;
    (out[k] = out[k] || []).push(s);
  }
  return Object.entries(out).map(([k, list]) => {
    const [pair, task, arm] = k.split("|");
    const tok = list.map((s) => s.tokens).filter((x) => x !== null);
    const lineTotals = list.filter((s) => s.lines).reduce((a, s) => [a[0] + s.lines.valid, a[1] + s.lines.total, a[2] + s.lines.knock_on_only], [0, 0, 0]);
    return {
      pair,
      task,
      arm,
      runs: list.length,
      models: [...new Set(list.map((s) => `${s.agents.A.provider}:${s.agents.A.model} + ${s.agents.B.provider}:${s.agents.B.model}`))],
      success_rate: r3(list.filter((s) => s.success).length / list.length),
      outcome_check_rate: r3(list.reduce((a, s) => a + s.outcome_checks.passed, 0) / list.reduce((a, s) => a + s.outcome_checks.total, 0)),
      transcript_literal_rate: r3(list.reduce((a, s) => a + s.transcript_literals.passed, 0) / list.reduce((a, s) => a + s.transcript_literals.total, 0)),
      valid_line_rate: lineTotals[1] ? r3(lineTotals[0] / lineTotals[1]) : null,
      knock_on_only_lines: lineTotals[1] ? lineTotals[2] : null,
      tokens_mean: r1(mean(tok)),
      tokens_sd: r1(sd(tok)),
      bytes_mean: r1(mean(list.map((s) => s.bytes))),
      messages_mean: r1(mean(list.map((s) => s.messages))),
      ended_by: list.reduce((a, s) => ((a[s.ended_by] = (a[s.ended_by] || 0) + 1), a), {}),
      runs_with_errors: list.filter((s) => s.errors.length).length,
    };
  });
}

function compare(groups) {
  const rows = [];
  for (const g of groups.filter((x) => x.arm === "iota")) {
    const e = groups.find((x) => x.arm === "english" && x.pair === g.pair && x.task === g.task);
    if (!e) continue;
    const base = g.tokens_mean !== null && e.tokens_mean ? "tokens" : "bytes";
    const iv = base === "tokens" ? g.tokens_mean : g.bytes_mean;
    const ev = base === "tokens" ? e.tokens_mean : e.bytes_mean;
    const saving = ev ? r3(1 - iv / ev) : null;
    rows.push({
      pair: g.pair,
      task: g.task,
      measure: base,
      iota_mean: iv,
      english_mean: ev,
      saving,
      success_iota: g.success_rate,
      success_english: e.success_rate,
      literals_iota: g.transcript_literal_rate,
      outcome_checks_iota: g.outcome_check_rate,
      meets_bar: saving !== null && saving >= 0.15 && g.success_rate >= e.success_rate && g.transcript_literal_rate === 1 && g.outcome_check_rate === 1,
    });
  }
  return rows;
}

/* ---------------- main ---------------- */

if (!fs.existsSync(RUNS)) {
  console.error(`No runs in ${RUNS}. Run node run.mjs first.`);
  process.exit(2);
}
const files = fs.readdirSync(RUNS).filter((f) => f.endsWith(".json")).sort();
const scored = [];
const unreadable = [];
for (const f of files) {
  try {
    const s = scoreRun(JSON.parse(fs.readFileSync(path.join(RUNS, f), "utf8")), f);
    if (s.problems) unreadable.push(s);
    else scored.push(s);
  } catch (e) {
    unreadable.push({ file: f, problems: [String(e.message || e)] });
  }
}
const groups = group(scored);
const comparison = compare(groups);
const summary = {
  kit: `${TASKS.kit}/${TASKS.kit_version}`,
  iota_version: TASKS.iota_version,
  scored_at: new Date().toISOString(),
  tokenizer: enc ? "o200k_base (js-tiktoken)" : "none: js-tiktoken not installed; bytes only",
  bar: "IOTA-1 meets the bar for a task when it uses at least 15% fewer tokens than concise English, with no lower success rate, every transcript literal present and every outcome check passed.",
  runs: scored.length,
  unreadable,
  integrity_warnings: scored.filter((s) => s.integrity.length).map((s) => ({ file: s.file, integrity: s.integrity })),
  comparison,
  groups,
  per_run: scored,
};
fs.writeFileSync(path.join(RESULTS, "summary.json"), JSON.stringify(summary, null, 2) + "\n");

const md = [];
md.push(`# IOTA-1 agent test summary`, ``, `Kit ${summary.kit}, IOTA-1 ${summary.iota_version}, ${summary.runs} conversations, tokenizer: ${summary.tokenizer}. Scored ${summary.scored_at}.`, ``);
md.push(`## IOTA-1 vs concise English`, ``, `| Pair | Task | Measure | IOTA-1 mean | English mean | Saving | Success IOTA-1 | Success English | Literals IOTA-1 | Outcome checks IOTA-1 | Meets bar |`, `| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |`);
for (const c of comparison) {
  md.push(`| ${c.pair} | ${c.task} | ${c.measure} | ${c.iota_mean} | ${c.english_mean} | ${c.saving === null ? "" : Math.round(c.saving * 1000) / 10 + "%"} | ${c.success_iota} | ${c.success_english} | ${c.literals_iota} | ${c.outcome_checks_iota} | ${c.meets_bar ? "yes" : "no"} |`);
}
md.push(``, `## Groups`, ``, `| Pair | Task | Arm | Runs | Success | Outcome checks | Literals | Valid lines | Knock-on lines | Tokens mean (sd) | Messages | Ended by | Errors |`, `| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |`);
for (const g of groups) {
  md.push(`| ${g.pair} | ${g.task} | ${g.arm} | ${g.runs} | ${g.success_rate} | ${g.outcome_check_rate} | ${g.transcript_literal_rate} | ${g.valid_line_rate ?? ""} | ${g.knock_on_only_lines ?? ""} | ${g.tokens_mean ?? ""}${g.tokens_sd !== null ? ` (${g.tokens_sd})` : ""} | ${g.messages_mean} | ${Object.entries(g.ended_by).map(([k, v]) => `${k} ${v}`).join(", ")} | ${g.runs_with_errors} |`);
}
const bad = scored.filter((s) => s.lines && s.lines.problems.some((l) => !l.ok));
md.push(``, `## Invalid IOTA-1 lines`, ``);
if (!bad.length) md.push(`None.`);
for (const s of bad) {
  for (const l of s.lines.problems.filter((x) => !x.ok)) {
    md.push(`- ${s.file} #${l.i} (${l.from})${l.knock_on_only ? " [knock-on only]" : ""}: ${l.issues.filter((x) => x.level === "error" || x.severity === "error").map((x) => x.code).join(", ")} — \`${l.text.replace(/`/g, "'").slice(0, 200)}\``);
  }
}
const failedChecks = scored.filter((s) => !s.success);
md.push(``, `## Failed runs`, ``);
if (!failedChecks.length) md.push(`None.`);
for (const s of failedChecks) {
  const miss = ["A", "B"].flatMap((r) => s.outcome_checks.detail[r].filter((c) => !c.ok).map((c) => `${r}.${c.path}: got ${JSON.stringify(c.got)}, expected ${JSON.stringify(c.expect)}`));
  md.push(`- ${s.file}: ended by ${s.ended_by}${s.errors.length ? `, error: ${s.errors[0]}` : ""}${miss.length ? `; ${miss.join("; ")}` : ""}`);
}
if (summary.integrity_warnings.length || unreadable.length) {
  md.push(``, `## Warnings`, ``);
  for (const w of summary.integrity_warnings) md.push(`- ${w.file}: ${w.integrity.join("; ")}`);
  for (const u of unreadable) md.push(`- ${u.file}: unreadable: ${u.problems.join("; ")}`);
}
fs.writeFileSync(path.join(RESULTS, "summary.md"), md.join("\n") + "\n");
console.log(md.join("\n"));
