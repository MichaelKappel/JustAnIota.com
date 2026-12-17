#!/usr/bin/env node
// IOTA-1 agent-to-agent test harness. Node 18+, no dependencies.
//
//   node run.mjs --pair=P1 --a=anthropic:MODEL --b=anthropic:MODEL --runs=5
//   node run.mjs --pair=DRY --a=mock --b=mock --runs=1        (dry run, no API calls)
//   node run.mjs --print-prompts                              (every system prompt, verbatim)
//
// Options: --tasks=ci-triage,data-handoff,scheduling  --arms=iota,english  --out=results
//          --temperature=N (default: provider default)  --max-tokens=N (default 4096)
//          --force (redo runs whose result file exists; by default they are skipped, so a
//          stopped batch can be resumed with the same command)
//
// Providers (agent = provider:model):
//   anthropic:MODEL  Messages API. Env ANTHROPIC_API_KEY, optional ANTHROPIC_BASE_URL.
//   openai:MODEL     Chat Completions API, also any compatible endpoint. Env OPENAI_API_KEY,
//                    optional OPENAI_BASE_URL (default https://api.openai.com/v1).
//   openai2:MODEL    Same as openai with OPENAI2_API_KEY / OPENAI2_BASE_URL, for a second vendor.
//   mock             Replays mock-replies.json (tests the pipeline only).
//   relay:MODEL      With --relay: writes one skeleton file per planned conversation, holding
//                    the exact prompts, for an agent that relays messages between two isolated
//                    sub-agents by hand. See ASSIGNMENT.md, "Relay mode".
// API keys are read from the environment and never written to any file.

import fs from "node:fs";
import path from "node:path";
import { KIT, read, sha256, TASKS, fileHashes, fill, peerOf, systemPrompt } from "./kit.mjs";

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

const FILE_HASHES = fileHashes();

if (args["print-prompts"]) {
  for (const task of TASKS.tasks) {
    for (const arm of Object.keys(TASKS.arms)) {
      for (const role of ["A", "B"]) {
        const sys = systemPrompt(task, arm, role);
        console.log(`===== ${task.id} / ${arm} / agent ${role} (sha256 ${sha256(sys)})\n${sys}\n`);
      }
    }
  }
  console.log(`===== kickoff (agent A's first user message)\n${fill(TASKS.kickoff, { peer: "B" })}\n`);
  console.log(`===== outcome prompt (after the conversation, to each agent)\n${TASKS.outcome_prompt}`);
  process.exit(0);
}

/* ---------------- providers ---------------- */

function parseAgent(spec, label) {
  if (!spec) {
    console.error(`Missing --${label}=provider:model`);
    process.exit(2);
  }
  const [provider, ...rest] = spec.split(":");
  const model = rest.join(":");
  const allowed = args.relay ? ["relay"] : ["anthropic", "openai", "openai2", "mock"];
  if (!allowed.includes(provider) || (provider !== "mock" && !model)) {
    console.error(`--${label}: use ${args.relay ? "relay:MODEL with --relay" : "anthropic:MODEL, openai:MODEL, openai2:MODEL or mock"}`);
    process.exit(2);
  }
  const env = { anthropic: "ANTHROPIC_API_KEY", openai: "OPENAI_API_KEY", openai2: "OPENAI2_API_KEY" }[provider];
  if (env && !process.env[env]) {
    console.error(`--${label}: set ${env} in the environment`);
    process.exit(2);
  }
  return { provider, model: model || "mock" };
}

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function post(url, headers, body) {
  let last = "";
  for (let attempt = 0; attempt < 6; attempt++) {
    try {
      const res = await fetch(url, { method: "POST", headers: { "content-type": "application/json", ...headers }, body: JSON.stringify(body) });
      const text = await res.text();
      if (res.ok) {
        return JSON.parse(text);
      }
      last = `HTTP ${res.status}: ${text.slice(0, 300)}`;
      if (res.status !== 429 && res.status < 500) {
        break;
      }
    } catch (e) {
      last = String(e && e.message ? e.message : e);
    }
    await sleep(2000 * 2 ** attempt);
  }
  throw new Error(last);
}

let MOCK = null;
function mockReply(agent, ctx, meta) {
  MOCK = MOCK || JSON.parse(read("mock-replies.json"));
  const script = MOCK[meta.task][meta.arm];
  const lastUser = ctx[ctx.length - 1].content;
  if (lastUser.includes("step outside the conversation")) {
    return { text: JSON.stringify(script.outcome[meta.role]), usage: null };
  }
  const n = ctx.filter((m) => m.role === "assistant").length;
  return { text: script[meta.role][n] ?? "", usage: null };
}

async function complete(agent, system, ctx, meta) {
  const temperature = args.temperature !== undefined ? Number(args.temperature) : undefined;
  const maxTokens = Number(args["max-tokens"] || 4096);
  if (agent.provider === "mock") {
    return mockReply(agent, ctx, meta);
  }
  if (agent.provider === "anthropic") {
    const base = (process.env.ANTHROPIC_BASE_URL || "https://api.anthropic.com").replace(/\/$/, "");
    const body = { model: agent.model, max_tokens: maxTokens, system, messages: ctx };
    if (temperature !== undefined) body.temperature = temperature;
    const r = await post(`${base}/v1/messages`, { "x-api-key": process.env.ANTHROPIC_API_KEY, "anthropic-version": "2023-06-01" }, body);
    const text = (r.content || []).filter((c) => c.type === "text").map((c) => c.text).join("");
    return { text, usage: r.usage || null, model_reported: r.model || null, stop: r.stop_reason || null };
  }
  const pre = agent.provider === "openai2" ? "OPENAI2" : "OPENAI";
  const base = (process.env[`${pre}_BASE_URL`] || "https://api.openai.com/v1").replace(/\/$/, "");
  const body = { model: agent.model, messages: [{ role: "system", content: system }, ...ctx] };
  if (temperature !== undefined) body.temperature = temperature;
  // api.openai.com wants max_completion_tokens; most compatible endpoints want max_tokens.
  body[/api\.openai\.com/.test(base) ? "max_completion_tokens" : "max_tokens"] = maxTokens;
  const r = await post(`${base}/chat/completions`, { authorization: `Bearer ${process.env[`${pre}_API_KEY`]}` }, body);
  const choice = (r.choices || [])[0] || {};
  return { text: (choice.message && choice.message.content) || "", usage: r.usage || null, model_reported: r.model || null, stop: choice.finish_reason || null };
}

/* ---------------- one conversation ---------------- */

const endsSession = (text) => /(^|[\s|])BYE\b/.test(text);

function parseOutcome(raw) {
  const s = raw.indexOf("{");
  const e = raw.lastIndexOf("}");
  if (s === -1 || e <= s) return null;
  try {
    return JSON.parse(raw.slice(s, e + 1));
  } catch {
    return null;
  }
}

async function conversation(task, arm, agents, pair, run) {
  const system = { A: systemPrompt(task, arm, "A"), B: systemPrompt(task, arm, "B") };
  const ctx = { A: [{ role: "user", content: fill(TASKS.kickoff, { peer: "B" }) }], B: [] };
  const record = {
    kit: `${TASKS.kit}/${TASKS.kit_version}`,
    task: task.id,
    arm,
    pair,
    run,
    agents: { A: agents.A, B: agents.B },
    params: { temperature: args.temperature !== undefined ? Number(args.temperature) : "provider default", max_tokens: Number(args["max-tokens"] || 4096), max_messages: TASKS.max_messages },
    hashes: { system_A: sha256(system.A), system_B: sha256(system.B), ...FILE_HASHES },
    started: new Date().toISOString(),
    finished: null,
    messages: [],
    ended_by: "max_messages",
    outcomes: {},
    errors: [],
  };
  let speaker = "A";
  try {
    for (let i = 0; i < TASKS.max_messages; i++) {
      const t0 = Date.now();
      const r = await complete(agents[speaker], system[speaker], ctx[speaker], { task: task.id, arm, role: speaker });
      const text = r.text.trim();
      record.messages.push({ from: speaker, text, ms: Date.now() - t0, usage: r.usage, model_reported: r.model_reported ?? null, stop: r.stop ?? null });
      if (text === "") {
        record.ended_by = "empty_reply";
        break;
      }
      ctx[speaker].push({ role: "assistant", content: text });
      ctx[peerOf(speaker)].push({ role: "user", content: text });
      if (endsSession(text)) {
        record.ended_by = "BYE";
        break;
      }
      speaker = peerOf(speaker);
    }
    for (const role of ["A", "B"]) {
      const template = JSON.stringify(task.outcome[role].template, null, 1);
      const q = fill(TASKS.outcome_prompt, { peer: peerOf(role), template });
      const c = ctx[role].slice();
      if (c.length && c[c.length - 1].role === "user") {
        c[c.length - 1] = { role: "user", content: `${c[c.length - 1].content}\n\n${q}` };
      } else {
        c.push({ role: "user", content: q });
      }
      const r = await complete(agents[role], system[role], c, { task: task.id, arm, role });
      record.outcomes[role] = { raw: r.text, json: parseOutcome(r.text), usage: r.usage };
    }
  } catch (e) {
    record.ended_by = record.ended_by === "BYE" ? "BYE" : "error";
    record.errors.push(String(e && e.message ? e.message : e));
  }
  record.finished = new Date().toISOString();
  return record;
}

/* ---------------- relay skeleton ---------------- */

function relaySkeleton(task, arm, agents, pair, run) {
  const system = { A: systemPrompt(task, arm, "A"), B: systemPrompt(task, arm, "B") };
  const outcomePrompt = (role) => fill(TASKS.outcome_prompt, { peer: peerOf(role), template: JSON.stringify(task.outcome[role].template, null, 1) });
  return {
    kit: `${TASKS.kit}/${TASKS.kit_version}`,
    task: task.id,
    arm,
    pair,
    run,
    agents: { A: agents.A, B: agents.B },
    params: { temperature: "provider default", max_messages: TASKS.max_messages, mode: "relay" },
    hashes: { system_A: sha256(system.A), system_B: sha256(system.B), ...FILE_HASHES },
    relay: {
      instructions: "Start two fresh, isolated sub-agents. Give sub-agent A only system.A and sub-agent B only system.B, verbatim. Send A the kickoff as its first user message. Then pass each reply, verbatim and complete, to the other sub-agent as its next user message, and append it to messages as {from, text}. Stop after a message containing BYE or after max_messages messages. Then send each sub-agent its outcome_prompt (appended to the last message it received, if that message is the one it has not answered) and put its reply, verbatim, in outcomes.X.raw and the parsed JSON in outcomes.X.json. Set ended_by to BYE, max_messages or error, and started/finished to ISO times. Never edit, shorten, translate or fix any message.",
      system,
      kickoff: fill(TASKS.kickoff, { peer: "B" }),
      outcome_prompt: { A: outcomePrompt("A"), B: outcomePrompt("B") },
    },
    started: null,
    finished: null,
    messages: [],
    ended_by: "pending",
    outcomes: { A: { raw: "", json: null }, B: { raw: "", json: null } },
    errors: [],
  };
}

/* ---------------- batch ---------------- */

const pair = String(args.pair || "");
if (!/^[A-Za-z0-9_-]{1,20}$/.test(pair)) {
  console.error("Give --pair=NAME (letters, digits, - or _), for example P1");
  process.exit(2);
}
const agents = { A: parseAgent(args.a, "a"), B: parseAgent(args.b, "b") };
const runs = Number(args.runs || 5);
const taskIds = String(args.tasks || TASKS.tasks.map((t) => t.id).join(",")).split(",");
const arms = String(args.arms || Object.keys(TASKS.arms).join(",")).split(",");
const outDir = path.resolve(String(args.out || path.join(KIT, "results")), "runs");
fs.mkdirSync(outDir, { recursive: true });

let done = 0;
let failed = 0;
for (let run = 1; run <= runs; run++) {
  for (const id of taskIds) {
    const task = TASKS.tasks.find((t) => t.id === id);
    if (!task) {
      console.error(`Unknown task ${id}`);
      process.exit(2);
    }
    for (const arm of arms) {
      if (!TASKS.arms[arm]) {
        console.error(`Unknown arm ${arm}`);
        process.exit(2);
      }
      const file = path.join(outDir, `${pair}__${id}__${arm}__${String(run).padStart(2, "0")}.json`);
      if (fs.existsSync(file) && !args.force) {
        console.log(`skip ${path.basename(file)} (exists)`);
        continue;
      }
      if (args.relay) {
        const rec = relaySkeleton(task, arm, agents, pair, run);
        fs.writeFileSync(file, JSON.stringify(rec, null, 2) + "\n");
        done++;
        console.log(`${path.basename(file)}  skeleton (fill messages and outcomes, then set ended_by)`);
        continue;
      }
      const rec = await conversation(task, arm, agents, pair, run);
      fs.writeFileSync(file, JSON.stringify(rec, null, 2) + "\n");
      done++;
      if (rec.errors.length) failed++;
      console.log(`${path.basename(file)}  ${rec.messages.length} messages, ended by ${rec.ended_by}${rec.errors.length ? "  ERROR " + rec.errors[0] : ""}`);
    }
  }
}
console.log(`\n${done} conversations written to ${outDir}${failed ? `, ${failed} with errors (rerun them with --force after fixing the cause; keep the error files' text in REPORT.md)` : ""}.\nNext: node score.mjs`);
