#!/usr/bin/env node
// Reasoning-transfer harness (kit r4 draft). Node 18+, one dependency (js-tiktoken).
//
//   node run.mjs --tag=T1 --sender=anthropic:MODEL [--receiver=anthropic:MODEL]
//   node run.mjs --tag=DRY --sender=mock:perfect --out=dry-perfect     (no API calls)
//   node run.mjs --print-prompts                                       (every prompt, verbatim)
//
// Options: --tasks=diagnosis,plan,estimate  --arms=alpha2,m1,en-items,en-free,json,none
//          --budgets=50,100,200  --seeds=5 (1..5) or 3-7  --out=results  --force
//
// One run: the sender gets the notes of one reference thought graph and writes one message;
// the kit cuts it at the budget (o200k_base) and validates IOTA-1 messages; the receiver, in a
// fresh context, answers the probe questions (turn 1) and then finds the planted error in a
// continuation (turn 2). The control arm "none" gives the receiver no message.
//
// Providers (provider:model):
//   anthropic:MODEL  Messages API, direct. Env ANTHROPIC_API_KEY, optional ANTHROPIC_BASE_URL.
//                    No sampling parameters are sent, and the kit refuses to send any.
//   openai:MODEL     Chat Completions API or a compatible endpoint. Env OPENAI_API_KEY,
//                    optional OPENAI_BASE_URL. openai2:MODEL uses OPENAI2_API_KEY / OPENAI2_BASE_URL.
//   mock:perfect     Hand-built message and the reference answers (pipeline check: 100%).
//   mock:empty       Empty message and empty answers (pipeline check: 0%).
// Relay fallback, only when direct API access is impossible (see ASSIGNMENT.md):
//   --relay writes one file per run holding the exact sender prompt; after the relay agent
//   pastes a reply, node run.mjs --relay-next=FILE adds the receiver prompts, and again after
//   the receiver replies, to finish the run.
// API keys are read from the environment and never written to any file.

import fs from "node:fs";
import path from "node:path";
import { KIT, TASKS, ARMS, ALL_ARMS, TASK_IDS, generate, senderPrompt, receiverPrompt, deliver, checkIota, parseJson, fileHashes, sha256 } from "./kit.mjs";
import { ideal, perfectAnswers, perfectContinuation } from "./render.mjs";

const args = Object.fromEntries(
  process.argv.slice(2).map((a) => {
    const m = a.match(/^--([a-z-]+)(?:=(.*))?$/);
    if (!m) {
      console.error(`Unknown argument ${a}`);
      process.exit(2);
    }
    return [m[1], m[2] === undefined ? true : m[2]];
  })
);
const die = (msg) => {
  console.error(msg);
  process.exit(2);
};

const list = (v, all) => (v === undefined ? all : String(v).split(",").filter(Boolean));
const seedsOf = (v) => {
  const s = String(v ?? TASKS.seeds);
  const m = s.match(/^(\d+)-(\d+)$/);
  if (m) return Array.from({ length: Number(m[2]) - Number(m[1]) + 1 }, (_, i) => Number(m[1]) + i);
  return Array.from({ length: Number(s) }, (_, i) => i + 1);
};

/* ---------------- print prompts ---------------- */

if (args["print-prompts"]) {
  const g = generate("diagnosis", 1);
  for (const arm of ARMS) {
    const p = senderPrompt(g, arm, 100);
    console.log(`===== sender / ${arm} / budget 100 (diagnosis, seed 1)\n--- system block 1 (cached)\n${p.system[0]}\n--- system block 2\n${p.system[1]}\n--- user\n${p.user}\n`);
  }
  for (const arm of ALL_ARMS) {
    const p = receiverPrompt(g, arm, arm === "none" ? "" : "<the delivered message>");
    console.log(`===== receiver / ${arm}\n${p.system.map((b, i) => `--- system block ${i + 1}\n${b}`).join("\n")}\n--- user, turn 1\n${p.user}\n--- user, turn 2\n${p.continuation}\n`);
  }
  process.exit(0);
}

/* ---------------- providers ---------------- */

function parseAgent(spec, label) {
  if (!spec) die(`Missing --${label}=provider:model`);
  const [provider, ...rest] = String(spec).split(":");
  const model = rest.join(":");
  if (!["anthropic", "openai", "openai2", "mock", "relay"].includes(provider) || !model) die(`--${label}: use anthropic:MODEL, openai:MODEL, openai2:MODEL, mock:perfect or mock:empty`);
  if (provider === "mock" && !["perfect", "empty"].includes(model)) die(`--${label}: mock:perfect or mock:empty`);
  if (provider === "relay" && !args.relay) die(`--${label}: relay:MODEL needs --relay`);
  const env = { anthropic: "ANTHROPIC_API_KEY", openai: "OPENAI_API_KEY", openai2: "OPENAI2_API_KEY" }[provider];
  if (env && !process.env[env]) die(`--${label}: set ${env} in the environment`);
  for (const p of ["temperature", "top-p", "top-k"]) {
    if (args[p] !== undefined && provider === "anthropic") die(`--${p}: Claude gets no sampling parameters in this test; remove it.`);
  }
  return { provider, model, spec: `${provider}:${model}` };
}

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
async function post(url, headers, body) {
  let last = "";
  for (let attempt = 0; attempt < 6; attempt++) {
    try {
      const res = await fetch(url, { method: "POST", headers: { "content-type": "application/json", ...headers }, body: JSON.stringify(body) });
      const text = await res.text();
      if (res.ok) return JSON.parse(text);
      last = `HTTP ${res.status}: ${text.slice(0, 300)}`;
      if (res.status !== 429 && res.status < 500) break;
    } catch (e) {
      last = String(e && e.message ? e.message : e);
    }
    await sleep(2000 * 2 ** attempt);
  }
  throw new Error(last);
}

/** One call. system: array of blocks (the first is cached when there are two). */
async function complete(agent, system, messages, maxTokens) {
  if (agent.provider === "anthropic") {
    const base = (process.env.ANTHROPIC_BASE_URL || "https://api.anthropic.com").replace(/\/$/, "");
    const blocks = system.map((text, i) => (i === 0 && system.length > 1 ? { type: "text", text, cache_control: { type: "ephemeral" } } : { type: "text", text }));
    const body = { model: agent.model, max_tokens: maxTokens, system: blocks, messages };
    const r = await post(`${base}/v1/messages`, { "x-api-key": process.env.ANTHROPIC_API_KEY, "anthropic-version": "2023-06-01" }, body);
    return { text: (r.content || []).filter((c) => c.type === "text").map((c) => c.text).join(""), usage: r.usage || null, model_reported: r.model || null, stop: r.stop_reason || null };
  }
  const pre = agent.provider === "openai2" ? "OPENAI2" : "OPENAI";
  const base = (process.env[`${pre}_BASE_URL`] || "https://api.openai.com/v1").replace(/\/$/, "");
  const body = { model: agent.model, messages: [{ role: "system", content: system.join("\n\n") }, ...messages] };
  if (args.temperature !== undefined) body.temperature = Number(args.temperature);
  body[/api\.openai\.com/.test(base) ? "max_completion_tokens" : "max_tokens"] = maxTokens;
  const r = await post(`${base}/chat/completions`, { authorization: `Bearer ${process.env[`${pre}_API_KEY`]}` }, body);
  const choice = (r.choices || [])[0] || {};
  return { text: (choice.message && choice.message.content) || "", usage: r.usage || null, model_reported: r.model || null, stop: choice.finish_reason || null };
}

/* ---------------- one run ---------------- */

function baseRecord(task, seed, arm, budget, agents, mode) {
  return {
    kit: `${TASKS.kit}/${TASKS.kit_version}`, task, seed, arm, budget, mode,
    agents: { sender: arm === "none" ? null : agents.sender.spec, receiver: agents.receiver.spec },
    params: { sampling: "provider default (none sent)", max_tokens: TASKS.max_tokens },
    hashes: fileHashes(), started: new Date().toISOString(), finished: null, status: "pending",
    sender: null, delivered: null, iota_check: null, receiver: null, errors: [],
  };
}

function deliverInto(rec, graph, text) {
  rec.delivered = deliver(text, rec.budget);
  rec.iota_check = checkIota(rec.arm, rec.delivered.message);
  const rp = receiverPrompt(graph, rec.arm, rec.delivered.message);
  rec.receiver = { agent: rec.agents.receiver, system: rp.system, system_sha: sha256(rp.system.join("\n")), user: rp.user, continuation_user: rp.continuation, answers_raw: null, answers_json: null, usage: null, continuation_raw: null, continuation_json: null, continuation_usage: null };
}

async function runOne(task, seed, arm, budget, agents) {
  const graph = generate(task, seed);
  const rec = baseRecord(task, seed, arm, budget, agents, "api");
  try {
    let text = "";
    if (arm !== "none") {
      const sp = senderPrompt(graph, arm, budget);
      rec.sender = { agent: agents.sender.spec, system: sp.system, system_sha: sha256(sp.system.join("\n")), user: sp.user, reply_raw: null, usage: null, ms: null };
      const t0 = Date.now();
      if (agents.sender.provider === "mock") {
        text = agents.sender.model === "perfect" ? ideal(graph, arm) : "";
      } else {
        const r = await complete(agents.sender, sp.system, [{ role: "user", content: sp.user }], TASKS.max_tokens.sender);
        Object.assign(rec.sender, { usage: r.usage, model_reported: r.model_reported, stop: r.stop });
        text = r.text.trim();
      }
      rec.sender.reply_raw = text;
      rec.sender.ms = Date.now() - t0;
    }
    deliverInto(rec, graph, text);
    const R = rec.receiver;
    if (agents.receiver.provider === "mock") {
      const perfect = agents.receiver.model === "perfect";
      R.answers_raw = JSON.stringify(perfect ? perfectAnswers(graph) : {});
      R.continuation_raw = JSON.stringify(perfect ? perfectContinuation(graph) : {});
    } else {
      const turn1 = [{ role: "user", content: R.user }];
      const a = await complete(agents.receiver, R.system, turn1, TASKS.max_tokens.receiver);
      Object.assign(R, { answers_raw: a.text, usage: a.usage, model_reported: a.model_reported });
      const turn2 = [...turn1, { role: "assistant", content: a.text || "{}" }, { role: "user", content: R.continuation_user }];
      const b = await complete(agents.receiver, R.system, turn2, TASKS.max_tokens.continuation);
      Object.assign(R, { continuation_raw: b.text, continuation_usage: b.usage });
    }
    R.answers_json = parseJson(R.answers_raw);
    R.continuation_json = parseJson(R.continuation_raw);
    rec.status = "done";
  } catch (e) {
    rec.status = "error";
    rec.errors.push(String(e && e.message ? e.message : e));
  }
  rec.finished = new Date().toISOString();
  return rec;
}

/* ---------------- relay fallback ---------------- */

function relaySkeleton(task, seed, arm, budget, agents) {
  const graph = generate(task, seed);
  const rec = baseRecord(task, seed, arm, budget, agents, "relay");
  rec.started = null;
  rec.relay = {
    instructions: "Use a fresh, isolated sub-agent for every role and turn listed here. Give the sender sub-agent sender.system (all blocks, in order, as its system prompt) and sender.user, verbatim; paste its reply, complete and unedited, into sender.reply_raw; run node run.mjs --relay-next=THIS_FILE. Then give a fresh receiver sub-agent receiver.system and receiver.user; paste its reply into receiver.answers_raw; then send the same sub-agent receiver.continuation_user as its next message and paste that reply into receiver.continuation_raw; run --relay-next again. Never edit, shorten or fix any text.",
  };
  if (arm === "none") {
    deliverInto(rec, graph, "");
    rec.status = "pending-receiver";
  } else {
    const sp = senderPrompt(graph, arm, budget);
    rec.sender = { agent: agents.sender.spec, system: sp.system, system_sha: sha256(sp.system.join("\n")), user: sp.user, reply_raw: null, usage: null };
    rec.status = "pending-sender";
  }
  return rec;
}

function relayNext(file) {
  const rec = JSON.parse(fs.readFileSync(file, "utf8"));
  const graph = generate(rec.task, rec.seed);
  if (rec.status === "pending-sender") {
    if (typeof rec.sender.reply_raw !== "string") die("Paste the sender's reply into sender.reply_raw first.");
    rec.started = rec.started || new Date().toISOString();
    deliverInto(rec, graph, rec.sender.reply_raw.trim());
    rec.status = "pending-receiver";
  } else if (rec.status === "pending-receiver") {
    if (typeof rec.receiver.answers_raw !== "string" || typeof rec.receiver.continuation_raw !== "string") die("Paste both receiver replies (answers_raw, continuation_raw) first.");
    rec.receiver.answers_json = parseJson(rec.receiver.answers_raw);
    rec.receiver.continuation_json = parseJson(rec.receiver.continuation_raw);
    rec.status = "done";
    rec.finished = new Date().toISOString();
  } else {
    die(`Nothing to do: status is ${rec.status}`);
  }
  fs.writeFileSync(file, JSON.stringify(rec, null, 2) + "\n");
  console.log(`${path.basename(file)}: ${rec.status}`);
}

if (args["relay-next"]) {
  relayNext(String(args["relay-next"]));
  process.exit(0);
}

/* ---------------- batch ---------------- */

const tag = String(args.tag || "");
if (!/^[A-Za-z0-9_-]{1,20}$/.test(tag)) die("Give --tag=NAME (letters, digits, - or _), for example T1");
const sender = parseAgent(args.sender, "sender");
const agents = { sender, receiver: args.receiver ? parseAgent(args.receiver, "receiver") : sender };
const tasks = list(args.tasks, TASK_IDS);
const arms = list(args.arms, ALL_ARMS);
const budgets = list(args.budgets, TASKS.budgets).map(Number);
const seeds = seedsOf(args.seeds);
for (const t of tasks) if (!TASK_IDS.includes(t)) die(`Unknown task ${t}`);
for (const a of arms) if (!ALL_ARMS.includes(a)) die(`Unknown arm ${a}`);
for (const b of budgets) if (!(b > 0)) die(`Bad budget ${b}`);
const outDir = path.resolve(String(args.out || path.join(KIT, "results")), "runs");
fs.mkdirSync(outDir, { recursive: true });

let done = 0;
let failed = 0;
for (const seed of seeds) {
  for (const task of tasks) {
    for (const arm of arms) {
      for (const budget of arm === "none" ? [0] : budgets) {
        const file = path.join(outDir, `${tag}__${task}__s${seed}__${arm}__b${budget}.json`);
        if (fs.existsSync(file) && !args.force) {
          console.log(`skip ${path.basename(file)} (exists)`);
          continue;
        }
        const rec = args.relay ? relaySkeleton(task, seed, arm, budget, agents) : await runOne(task, seed, arm, budget, agents);
        fs.writeFileSync(file, JSON.stringify(rec, null, 2) + "\n");
        done++;
        if (rec.status === "error") failed++;
        console.log(`${path.basename(file)}  ${rec.status}${rec.delivered ? `  ${rec.delivered.tokens} tok${rec.delivered.truncated ? " (cut)" : ""}` : ""}${rec.errors.length ? "  ERROR " + rec.errors[0] : ""}`);
      }
    }
  }
}
console.log(`\n${done} runs written to ${outDir}${failed ? `, ${failed} with errors (rerun them with --force after fixing the cause)` : ""}.\nNext: node score.mjs --results=${path.dirname(outDir)}`);
