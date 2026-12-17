#!/usr/bin/env node
// Deterministic measurements and checks for kit r3. No API calls.
//
//   node measure.mjs              prints the tables and writes measure.json
//   node measure.mjs --check      also exits 1 if any check fails (used by npm run dry)
//
// Measures (o200k_base): the two primers; the tokens each arm needs to carry a whole
// reference graph when the message is written by hand (render.mjs), averaged over seeds 1-5;
// and the cost of each alpha.3.c1 addition inside those hand-written candidate messages.
// Checks: candidate primer at most 600 tokens and its examples valid; no seeded literal or
// task scenario word in either primer (contamination); no probe question containing an answer;
// every answer and the planted value present in the sender's notes; hand-written messages
// valid under their versions.
import fs from "node:fs";
import path from "node:path";
import { KIT, TASKS, ARMS, TASK_IDS, generate, PRIMERS, tokens, IOTA1 } from "./kit.mjs";
import { ideal } from "./render.mjs";

const CHECK = process.argv.includes("--check");
const failures = [];
const check = (ok, what) => {
  if (!ok) failures.push(what);
};
const mean = (xs) => xs.reduce((a, b) => a + b, 0) / xs.length;
const r1 = (x) => Math.round(x * 10) / 10;
const SEEDS = [1, 2, 3, 4, 5];
const CHECK_SEEDS = Array.from({ length: 20 }, (_, i) => i + 1);
const CAND = IOTA1.CANDIDATE;

/* ---------------- primers ---------------- */

const primer = { alpha2: tokens(PRIMERS.alpha2), alpha3c: tokens(PRIMERS.alpha3c) };
check(primer.alpha3c <= 600, `candidate primer is ${primer.alpha3c} tokens (limit 600)`);
const examples = PRIMERS.alpha3c.split("\n").filter((l) => l.startsWith("ɩ1 "));
check(examples.length >= 2, "candidate primer has at least two example lines");
for (const l of examples) {
  const r = IOTA1.validate(l, { version: CAND });
  check(r.ok, `candidate primer example is invalid: ${l} (${r.issues.map((i) => i.code).join(",")})`);
}

/* ---------------- graphs: contamination, leaks, recoverability, validity ---------------- */

const SCENARIO_WORDS = ["checkout", "connection pool", "resolver", "migrat", "row count", "replication", "hit rate", "requests per minute", "pool limit", "price per million"];
for (const w of SCENARIO_WORDS) check(!PRIMERS.alpha3c.toLowerCase().includes(w), `candidate primer mentions the test scenario word "${w}"`);

const asText = (v) => (typeof v === "number" ? String(v) : String(v));
for (const task of TASK_IDS) {
  for (const seed of CHECK_SEEDS) {
    const g = generate(task, seed);
    const literals = g.probes.flatMap((p) => (Array.isArray(p.answer) ? p.answer : [p.answer])).map(asText);
    for (const p of g.probes) {
      for (const lit of g.probes.filter((x) => x.type === "id" || x.type === "date").map((x) => asText(x.answer))) {
        check(!p.q.includes(lit), `${task} s${seed} ${p.id}: question contains the answer literal ${lit}`);
      }
    }
    for (const lit of literals) check(g.notes.includes(lit), `${task} s${seed}: answer ${lit} is not in the notes`);
    check(g.notes.includes(asText(g.continuation.error_value)), `${task} s${seed}: planted value ${g.continuation.error_value} is not in the notes`);
    check(g.continuation.steps.length === 3 && g.continuation.error_step >= 1 && g.continuation.error_step <= 3, `${task} s${seed}: continuation shape`);
    for (const lit of literals.filter((l) => /[a-z]-|[A-Z]/.test(l))) {
      for (const [name, text] of Object.entries(PRIMERS)) check(!text.includes(lit), `${name} primer contains the test literal ${lit}`);
    }
    const a3 = IOTA1.validate(ideal(g, "alpha3c"), { version: CAND });
    check(a3.ok, `${task} s${seed}: hand-written alpha3c message invalid (${a3.issues.map((i) => i.code).join(",")})`);
    const a2 = IOTA1.validate(ideal(g, "alpha2"));
    check(a2.ok, `${task} s${seed}: hand-written alpha2 message invalid (${a2.issues.map((i) => i.code).join(",")})`);
    try {
      JSON.parse(ideal(g, "json"));
    } catch {
      check(false, `${task} s${seed}: hand-written JSON message does not parse`);
    }
  }
}

/* ---------------- tokens per arm (hand-written, whole graph) ---------------- */

const HAND_ARMS = ARMS.filter((a) => a !== "en-free");
const perTask = {};
for (const task of TASK_IDS) {
  const gs = SEEDS.map((s) => generate(task, s));
  perTask[task] = {
    notes: r1(mean(gs.map((g) => tokens(g.notes)))),
    ...Object.fromEntries(HAND_ARMS.map((a) => [a, r1(mean(gs.map((g) => tokens(ideal(g, a)))))])),
  };
}

/* ---------------- cost of each candidate addition ---------------- */

const strip = {
  labels: (m) => m.replace(/\b([A-Z]{2,4}):[A-Za-z0-9_-]+/g, "$1"),
  citations: (m) => m.replace(/ (because|after) \^[A-Za-z0-9_-]+(?:,\^[A-Za-z0-9_-]+)*/g, ""),
  flags: (m) => m.replace(/ \+(assume|out)\b/g, ""),
  value_confidence: (m) => m.replace(/~\d+(?:\.\d+)?%?/g, ""),
};
const additions = {};
for (const [name, f] of Object.entries(strip)) {
  const per = [];
  for (const task of TASK_IDS) for (const s of SEEDS) {
    const m = ideal(generate(task, s), "alpha3c");
    per.push(tokens(m) - tokens(f(m)));
  }
  additions[name] = { tokens_per_message: r1(mean(per)) };
}
// Spelling of confidence: percent (candidate) against a decimal 0..1 (alpha.2).
{
  const per = [];
  for (const task of TASK_IDS) for (const s of SEEDS) {
    const m = ideal(generate(task, s), "alpha3c");
    const dec = m.replace(/(conf |~)(\d+)%/g, (x, p, n) => p + String(Number(n) / 100));
    per.push(tokens(m) - tokens(dec));
  }
  additions.percent_confidence = { tokens_per_message: r1(mean(per)), note: "negative: the percent spelling is cheaper than 0..1" };
}
// What the alpha.2 workaround for an unchecked premise costs against +assume.
additions.assume_vs_alpha2_text = { tokens_each: tokens(' because "assumed, not checked"') - tokens(" +assume") };
// What a single word written with # costs (an open vocabulary would drop it; not adopted).
{
  const per = [];
  for (const task of TASK_IDS) for (const s of SEEDS) {
    const m = ideal(generate(task, s), "alpha3c");
    per.push(tokens(m) - tokens(m.replace(/#(?=[a-z])/g, "")));
  }
  additions.hash_words_open_vocabulary = { tokens_per_message: r1(mean(per)), note: "proposal only: the cost of # on words outside the registry" };
}

const out = {
  kit: `${TASKS.kit}/${TASKS.kit_version}`,
  tokenizer: "o200k_base",
  primer_tokens: primer,
  hand_written_tokens_whole_graph: perTask,
  candidate_additions: additions,
  checks: { passed: failures.length === 0, failures },
};
fs.writeFileSync(path.join(KIT, "measure.json"), JSON.stringify(out, null, 1) + "\n");

console.log(`Primer tokens: alpha.2 ${primer.alpha2}, candidate ${primer.alpha3c}`);
console.log(`\nTokens to carry the whole graph, hand-written, mean of seeds 1-5 (notes = sender's notes):`);
console.log(["task", "notes", ...HAND_ARMS].join("\t"));
for (const t of TASK_IDS) console.log([t, perTask[t].notes, ...HAND_ARMS.map((a) => perTask[t][a])].join("\t"));
console.log(`\nCandidate additions in those messages (tokens per message, mean of 15):`);
for (const [k, v] of Object.entries(additions)) console.log(`  ${k}: ${v.tokens_per_message ?? v.tokens_each}${v.tokens_each !== undefined ? " each" : ""}${v.note ? "  (" + v.note + ")" : ""}`);
console.log(failures.length ? `\n${failures.length} check(s) failed:\n- ${failures.join("\n- ")}` : `\nAll checks passed.`);
if (CHECK && failures.length) process.exit(1);
