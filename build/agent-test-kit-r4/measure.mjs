#!/usr/bin/env node
// Deterministic measurements and checks for kit r4 (draft). No API calls.
//
//   node measure.mjs                     prints the tables and writes measure.json
//   node measure.mjs --check             also exits 1 if any check fails (used by npm run dry)
//   node measure.mjs --check --taboo03   also requires the TABOO-03 check (python3 with wordfreq)
//   node measure.mjs --costs             prints the token costs of every lexicon form (for m1/select.py)
//
// Measures, in o200k_base and cl100k_base: the two primers; the tokens each format needs to carry a
// whole reference graph when the message is written by hand (render.mjs), averaged over seeds 1-20;
// the token cost of the m1 signs and of the lexicon forms per language; and what each m1 choice
// costs or saves inside those messages (ablations). Checks: m1 primer at most 600 tokens and its
// example valid; no seeded literal or scenario word in the primers; no question containing an
// answer; every answer and planted value in the notes; hand-written messages valid; and, with
// python3, every hand-written m1 message and the primer example passing TABOO-03.
import fs from "node:fs";
import path from "node:path";
import { execFileSync } from "node:child_process";
import { createRequire } from "node:module";
import { KIT, TASKS, TASK_IDS, generate, PRIMERS, tokens, IOTA1 } from "./kit.mjs";
import { ideal, fillM1, VOCAB, POLICY } from "./render.mjs";

const require = createRequire(import.meta.url);
const { getEncoding } = require("js-tiktoken");
const cl = getEncoding("cl100k_base");
const tokensCl = (s) => cl.encode(s).length;

if (process.argv.includes("--costs")) {
  const lex = JSON.parse(fs.readFileSync(path.join(KIT, "m1", "lexicon.json"), "utf8"));
  const out = {};
  for (const [c, f] of Object.entries(lex.concepts)) {
    out[c] = {};
    for (const [l, w] of Object.entries(f)) out[c][l] = { form: w, o200k: tokens(" " + w), cl100k: tokensCl(" " + w) };
  }
  process.stdout.write(JSON.stringify(out) + "\n");
  process.exit(0);
}

const CHECK = process.argv.includes("--check");
const NEED_TABOO = process.argv.includes("--taboo03");
const failures = [];
const notes = [];
const check = (ok, what) => {
  if (!ok) failures.push(what);
};
const mean = (xs) => xs.reduce((a, b) => a + b, 0) / xs.length;
const r1 = (x) => Math.round(x * 10) / 10;
const SEEDS = Array.from({ length: 20 }, (_, i) => i + 1);
const CAND = IOTA1.CANDIDATE;
const graphs = Object.fromEntries(TASK_IDS.map((t) => [t, SEEDS.map((s) => generate(t, s))]));
const all = TASK_IDS.flatMap((t) => graphs[t]);

/* ---------------- primers ---------------- */

const primer = {
  alpha2: { o200k: tokens(PRIMERS.alpha2), cl100k: tokensCl(PRIMERS.alpha2) },
  m1: { o200k: tokens(PRIMERS.m1), cl100k: tokensCl(PRIMERS.m1) },
};
check(primer.m1.o200k <= 600, `m1 primer is ${primer.m1.o200k} tokens (limit 600)`);
const example = PRIMERS.m1.slice(PRIMERS.m1.indexOf("EXAMPLE")).split("\n").slice(1).filter((l) => l.trim()).join("\n");
{
  const r = IOTA1.validate(example, { version: CAND });
  check(example.split("\n").length >= 5 && r.ok, `m1 primer example is invalid (${r.issues.map((i) => i.code).join(",")})`);
}

/* ---------------- graphs: contamination, leaks, recoverability, validity ---------------- */

const SCENARIO_WORDS = ["checkout", "connection pool", "resolver", "migrat", "row count", "replication", "hit rate", "requests per minute", "pool limit", "price per million", "пул", "запрос", "límite"];
for (const w of SCENARIO_WORDS) check(!PRIMERS.m1.toLowerCase().includes(w), `m1 primer mentions the test scenario word "${w}"`);
for (const task of TASK_IDS) {
  for (const g of graphs[task]) {
    const literals = g.probes.flatMap((p) => (Array.isArray(p.answer) ? p.answer : [p.answer])).map(String);
    for (const p of g.probes) {
      for (const lit of g.probes.filter((x) => x.type === "id" || x.type === "date").map((x) => String(x.answer))) {
        check(!p.q.includes(lit), `${task} s${g.seed} ${p.id}: question contains the answer literal ${lit}`);
      }
    }
    for (const lit of literals) check(g.notes.includes(lit), `${task} s${g.seed}: answer ${lit} is not in the notes`);
    check(g.notes.includes(String(g.continuation.error_value)), `${task} s${g.seed}: planted value is not in the notes`);
    for (const lit of literals.filter((l) => /[a-z]-|[A-Z]/.test(l))) {
      for (const [name, text] of Object.entries(PRIMERS)) check(!text.includes(lit), `${name} primer contains the test literal ${lit}`);
    }
    const m = IOTA1.validate(ideal(g, "m1"), { version: CAND });
    check(m.ok, `${task} s${g.seed}: hand-written m1 message invalid (${m.issues.map((i) => i.code).join(",")})`);
    const a2 = IOTA1.validate(ideal(g, "alpha2"));
    check(a2.ok, `${task} s${g.seed}: hand-written alpha2 message invalid (${a2.issues.map((i) => i.code).join(",")})`);
    try {
      JSON.parse(ideal(g, "json"));
    } catch {
      check(false, `${task} s${g.seed}: hand-written JSON message does not parse`);
    }
  }
}
notes.push("c1 messages are measured for tokens only; c1 is validated in kit r3, which carries its own iota1.js.");

/* ---------------- tokens per format (hand-written, whole graph) ---------------- */

const FORMATS = ["alpha2", "c1", "m1", "en-items", "et", "json"];
const perTask = {};
for (const task of TASK_IDS) {
  const gs = graphs[task];
  perTask[task] = { notes: r1(mean(gs.map((g) => tokens(g.notes)))) };
  for (const f of FORMATS) {
    perTask[task][f] = { o200k: r1(mean(gs.map((g) => tokens(ideal(g, f))))), cl100k: r1(mean(gs.map((g) => tokensCl(ideal(g, f))))) };
  }
  const m = perTask[task].m1;
  const e = perTask[task]["en-items"];
  const et = perTask[task].et;
  perTask[task].m1_vs_en_items = { o200k: r1((m.o200k / e.o200k - 1) * 100), cl100k: r1((m.cl100k / e.cl100k - 1) * 100) };
  perTask[task].m1_vs_et = { o200k: r1((m.o200k / et.o200k - 1) * 100), cl100k: r1((m.cl100k / et.cl100k - 1) * 100) };
}

/* ---------------- word-choice policies for m1 ---------------- */

{
  const lex = JSON.parse(fs.readFileSync(path.join(KIT, "m1", "lexicon.json"), "utf8"));
  for (const [c, f] of Object.entries(lex.concepts)) {
    for (const [l, w] of Object.entries(f)) {
      const v = VOCAB.forms[c] && VOCAB.forms[c][l];
      check(v && v.form === w && v.o200k === tokens(" " + w) && v.cl100k === tokensCl(" " + w), `m1/vocab.json is stale for ${c}/${l}: rerun m1/select.py`);
    }
  }
}
const POLICIES = { rotation: POLICY, fixed: { name: "fixed" }, cheapest: { name: "cheapest" }, hand: null };
const policyText = (g, name) => (POLICIES[name] ? fillM1(g.ideal.m1t, POLICIES[name]) : ideal(g, "m1-hand"));
const policies = {};
for (const name of Object.keys(POLICIES)) {
  policies[name] = {};
  for (const task of TASK_IDS) {
    const gs = graphs[task];
    const o = mean(gs.map((g) => tokens(policyText(g, name))));
    const c = mean(gs.map((g) => tokensCl(policyText(g, name))));
    const eo = mean(gs.map((g) => tokens(ideal(g, "en-items"))));
    const ec = mean(gs.map((g) => tokensCl(ideal(g, "en-items"))));
    policies[name][task] = { o200k: r1(o), cl100k: r1(c), vs_en_items: { o200k: r1((o / eo - 1) * 100), cl100k: r1((c / ec - 1) * 100) } };
  }
  for (const g of all) {
    const r = IOTA1.validate(policyText(g, name), { version: CAND });
    check(r.ok, `${name} policy: ${g.task} s${g.seed} m1 message invalid (${r.issues.map((i) => i.code).join(",")})`);
  }
}

/* ---------------- inventory: signs and lexicon forms ---------------- */

const SIGNS = { "⇒": "conclusion", "•": "fact", "◇": "premise not checked", "¬": "ruled out", "¿": "open question", "→": "step", "✓": "done", "‼": "error", "·": "note" };
const RELATIONS = ["<", ">", "≤", "≥", "↑", "↓", "≈", "×", "/", "→", "Σ", "✓", "←", "@"];
const signs = Object.fromEntries(Object.keys(SIGNS).map((s) => [s, { means: SIGNS[s], line_start_o200k: tokens("\n" + s + " x") - tokens("\n x"), line_start_cl100k: tokensCl("\n" + s + " x") - tokensCl("\n x") }]));
const relations = Object.fromEntries(RELATIONS.map((s) => [s, { o200k: tokens(" " + s), cl100k: tokensCl(" " + s) }]));
const lexicon = JSON.parse(fs.readFileSync(path.join(KIT, "m1", "lexicon.json"), "utf8"));
const concepts = Object.keys(lexicon.concepts);
const byLanguage = { en: { o200k: Math.round(mean(concepts.map((c) => tokens(" " + c))) * 100) / 100, cl100k: Math.round(mean(concepts.map((c) => tokensCl(" " + c))) * 100) / 100 } };
for (const l of lexicon.languages) {
  byLanguage[l] = { o200k: Math.round(mean(concepts.map((c) => tokens(" " + lexicon.concepts[c][l]))) * 100) / 100, cl100k: Math.round(mean(concepts.map((c) => tokensCl(" " + lexicon.concepts[c][l]))) * 100) / 100 };
}

/* ---------------- ablations: what each m1 choice costs or saves ---------------- */

const STATUS = { "⇒": "Conclusion:", "•": "Observed:", "◇": "Assumed:", "¬": "Ruled out:", "¿": "Open:", "→": "Step:", "✓": "Done:", "‼": "Error:", "·": "Note:" };
const CJK = /([\u3040-\u30ff\u3400-\u9fff\uac00-\ud7af]+)/g;
const ablate = {
  signs_as_english_status_words: (m) => m.split("\n").map((l) => STATUS[l[0]] + l.slice(1).replace(/^[a-z](?= )/, "")).join("\n"),
  no_labels_or_references: (m) => m.split("\n").map((l) => l[0] + l.slice(1).replace(/^[a-z](?= )/, "").replace(/ ←[a-z]+$/, "")).join("\n"),
  confidence_as_percent_in_brackets: (m) => m.replace(/ @(\d+)/g, " ($1%)"),
  cjk_runs_spaced_from_other_scripts: (m) => m.replace(CJK, " $1 ").replace(/ {2,}/g, " ").replace(/ +\n/g, "\n").replace(/ +$/, ""),
};
const ablations = {};
for (const [name, f] of Object.entries(ablate)) {
  ablations[name] = {
    o200k: r1(mean(all.map((g) => tokens(f(ideal(g, "m1"))) - tokens(ideal(g, "m1"))))),
    cl100k: r1(mean(all.map((g) => tokensCl(f(ideal(g, "m1"))) - tokensCl(ideal(g, "m1"))))),
  };
}

/* ---------------- TABOO-03 (python3 with wordfreq) ---------------- */

const tabooInput = [{ id: "m1-primer-example", text: example }];
for (const g of all) {
  for (const name of Object.keys(POLICIES)) tabooInput.push({ id: `policy-${name}/${g.task}/s${g.seed}`, text: policyText(g, name) });
  tabooInput.push({ id: `m1/${g.task}/s${g.seed}`, text: ideal(g, "m1") });
  tabooInput.push({ id: `en-items/${g.task}/s${g.seed}`, text: ideal(g, "en-items") });
  tabooInput.push({ id: `alpha2/${g.task}/s${g.seed}`, text: ideal(g, "alpha2") });
}
const tabooFile = path.join(KIT, "taboo03-hand-written.json");
fs.writeFileSync(tabooFile, JSON.stringify(tabooInput, null, 1) + "\n");
let taboo = null;
try {
  const outText = execFileSync("python3", [path.join(KIT, "m1", "taboo03.py"), tabooFile], { stdio: ["ignore", "pipe", "ignore"] }).toString();
  taboo = outText;
} catch (e) {
  taboo = e.stdout ? e.stdout.toString() : null;
}
let tabooSummary = null;
if (taboo) {
  const rows = taboo.trim().split("\n").filter((l) => l.startsWith("{")).map((l) => JSON.parse(l));
  const group = (prefix) => rows.filter((r) => r.id.startsWith(prefix));
  const sum = (rs) => ({ messages: rs.length, passed: rs.filter((r) => r.pass).length, mean_max_share: Math.round(mean(rs.map((r) => r.max_share)) * 1000) / 1000, mean_english_share: Math.round(mean(rs.map((r) => r.en_share)) * 1000) / 1000 });
  tabooSummary = { m1: sum(group("m1/")), "en-items": sum(group("en-items/")), alpha2: sum(group("alpha2/")), primer_example: sum(group("m1-primer-example")) };
  for (const name of Object.keys(POLICIES)) {
    const rs = group(`policy-${name}/`);
    tabooSummary[`policy-${name}`] = { ...sum(rs), worst_max_share: Math.max(...rs.map((r) => r.max_share)) };
  }
  tabooSummary.m1.worst_max_share = Math.max(...group("m1/").map((r) => r.max_share));
  check(tabooSummary.m1.worst_max_share <= 0.3, `TABOO-03 margin: the worst hand-written m1 message has a top-language share of ${tabooSummary.m1.worst_max_share} (target at most 0.30)`);
  check(tabooSummary.m1.passed === tabooSummary.m1.messages, `TABOO-03: ${tabooSummary.m1.messages - tabooSummary.m1.passed} hand-written m1 messages read as one human language`);
  check(tabooSummary.primer_example.passed === 1, "TABOO-03: the m1 primer example reads as one human language");
  check(tabooSummary["en-items"].passed === 0, "TABOO-03 sanity: English messages should fail the check");
} else {
  notes.push("TABOO-03 not run: needs python3 with the wordfreq package (pip install \"wordfreq[cjk]\").");
  check(!NEED_TABOO, "TABOO-03 check required but python3 with wordfreq is not available");
}

const out = {
  kit: `${TASKS.kit}/${TASKS.kit_version}`,
  tokenizers: ["o200k_base", "cl100k_base"],
  seeds: "1-20",
  primer_tokens: primer,
  hand_written_tokens_whole_graph: perTask,
  policy: POLICY,
  policies,
  inventory: { signs, relations, lexicon_mean_tokens_per_concept: byLanguage, lexicon_concepts: concepts.length },
  ablations_tokens_per_message: ablations,
  taboo03: tabooSummary,
  notes,
  checks: { passed: failures.length === 0, failures },
};
fs.writeFileSync(path.join(KIT, "measure.json"), JSON.stringify(out, null, 1) + "\n");

console.log(`Primer tokens (o200k / cl100k): alpha.2 ${primer.alpha2.o200k} / ${primer.alpha2.cl100k}, m1 ${primer.m1.o200k} / ${primer.m1.cl100k}`);
console.log(`\nTokens to carry the whole graph, hand-written, mean of seeds 1-20 (o200k / cl100k):`);
console.log(["task", "notes", ...FORMATS, "m1 vs en-items", "m1 vs et"].join("\t"));
for (const t of TASK_IDS) {
  const p = perTask[t];
  console.log([t, p.notes, ...FORMATS.map((f) => `${p[f].o200k}/${p[f].cl100k}`), `${p.m1_vs_en_items.o200k}%/${p.m1_vs_en_items.cl100k}%`, `${p.m1_vs_et.o200k}%/${p.m1_vs_et.cl100k}%`].join("\t"));
}
console.log(`\nWord-choice policies (m1 tokens o200k / cl100k, and against en-items):`);
for (const [name, byTask] of Object.entries(policies)) console.log(`  ${name.padEnd(9)} ${TASK_IDS.map((t) => `${t} ${byTask[t].o200k}/${byTask[t].cl100k} (${byTask[t].vs_en_items.o200k}%/${byTask[t].vs_en_items.cl100k}%)`).join("  ")}`);
console.log(`\nm1 ablations (tokens added per message if the choice were undone; o200k / cl100k):`);
for (const [k, v] of Object.entries(ablations)) console.log(`  ${k}: ${v.o200k} / ${v.cl100k}`);
console.log(`\nLexicon forms, mean tokens per concept (o200k / cl100k): ${Object.entries(byLanguage).map(([l, v]) => `${l} ${v.o200k}/${v.cl100k}`).join("  ")}`);
if (tabooSummary) {
  console.log(`\nTABOO-03 (share of words from the most-used language; pass = at most 1/3):`);
  for (const [k, v] of Object.entries(tabooSummary)) console.log(`  ${k.padEnd(16)} ${v.passed}/${v.messages} pass, mean max share ${v.mean_max_share}${v.worst_max_share !== undefined ? `, worst ${v.worst_max_share}` : ""}, English ${v.mean_english_share}`);
}
for (const n of notes) console.log(`Note: ${n}`);
console.log(failures.length ? `\n${failures.length} check(s) failed:\n- ${failures.join("\n- ")}` : `\nAll checks passed.`);
if (CHECK && failures.length) process.exit(1);
