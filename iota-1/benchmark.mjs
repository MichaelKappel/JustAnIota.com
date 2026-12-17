// Reproduce: npm install js-tiktoken, then node benchmark.mjs <folder with iota1.js> [corpus.json] [date]
import { getEncoding } from "js-tiktoken";
import { createRequire } from "module";
import fs from "fs";
const require = createRequire(import.meta.url);
const IOTA1 = require(process.argv[2] + "/iota1.js");
const registry = IOTA1.useRegistry(JSON.parse(fs.readFileSync(process.argv[2] + "/core-registry.json", "utf8")));
const corpus = JSON.parse(fs.readFileSync(process.argv[3] || (process.argv[2] + "/benchmark-corpus.json"), "utf8"));
const encs = { cl100k_base: getEncoding("cl100k_base"), o200k_base: getEncoding("o200k_base") };
const measure = (text) => ({ bytes: Buffer.byteLength(text), cl100k_base: encs.cl100k_base.encode(text).length, o200k_base: encs.o200k_base.encode(text).length });
const add = (a, b) => { for (const k of Object.keys(b)) a[k] = (a[k] || 0) + b[k]; return a; };
const forms = ["english", "json", "line_marked", "line_session"];
const grand = Object.fromEntries(forms.map((f) => [f, {}]));
const scenarios = [];
let allLines = [];
for (const sc of corpus.scenarios) {
  const session = IOTA1.createSession({ registry });
  const hiCost = { json: {}, line_marked: {}, line_session: {} };
  for (const hi of corpus.hi) {
    const r = session.receive(hi);
    if (!r.ok) throw new Error(`HI failed in ${sc.id}: ${JSON.stringify(r.issues)}`);
    add(hiCost.line_marked, measure(r.line)); add(hiCost.line_session, measure(r.line)); add(hiCost.json, measure(r.json));
  }
  const totals = { english: {}, json: Object.assign({}, hiCost.json), line_marked: Object.assign({}, hiCost.line_marked), line_session: Object.assign({}, hiCost.line_session) };
  const turns = [];
  for (const [english, line] of sc.turns) {
    const r = session.receive(line);
    if (!r.ok) throw new Error(`${sc.id}: ${line}: ${JSON.stringify(r.issues)}`);
    const row = { english, line_session: line, line_marked: r.line, json: r.json,
      gloss_en: r.gloss["en-US"],
      counts: { english: measure(english), json: measure(r.json), line_marked: measure(r.line), line_session: measure(line) } };
    for (const f of forms) add(totals[f], row.counts[f]);
    turns.push(row);
    allLines.push(line);
  }
  for (const f of forms) add(grand[f], totals[f]);
  scenarios.push({ id: sc.id, title: sc.title, messages: sc.turns.length, hi_overhead: hiCost, totals, turns });
}
const pct = (a, b) => Math.round((1 - a / b) * 1000) / 10;
const steady = {};
for (const sc of scenarios) add(steady, Object.fromEntries(Object.entries(sc.totals.line_session).map(([k, v]) => [k, v - (sc.hi_overhead.line_session[k] || 0)])));
const summary = {};
for (const enc of ["cl100k_base", "o200k_base", "bytes"]) {
  summary[enc] = {
    english: grand.english[enc], json: grand.json[enc], line_marked: grand.line_marked[enc], line_session: grand.line_session[enc],
    line_session_vs_english_pct: pct(grand.line_session[enc], grand.english[enc]),
    line_session_vs_json_pct: pct(grand.line_session[enc], grand.json[enc]),
    line_marked_vs_english_pct: pct(grand.line_marked[enc], grand.english[enc]),
    line_marked_vs_json_pct: pct(grand.line_marked[enc], grand.json[enc]),
    line_after_hi: steady[enc],
    line_after_hi_vs_english_pct: pct(steady[enc], grand.english[enc])
  };
}
// parse throughput (single thread, this machine)
const t0 = process.hrtime.bigint(); let n = 0;
while (process.hrtime.bigint() - t0 < 1000000000n) { for (const l of allLines) { IOTA1.parseLine(l); n++; } }
const secs = Number(process.hrtime.bigint() - t0) / 1e9;
const out = {
  format: "jai.iota-1.benchmark.v1",
  iota: IOTA1.VERSION, registry: registry.id, measured: process.argv[4] || new Date().toISOString().slice(0, 10),
  method: "Token counts from js-tiktoken (cl100k_base, o200k_base); bytes are UTF-8. english: concise English as a capable agent would write it. json: the same message as minified RFC 8785 L1 JSON. line_marked: canonical IOTA-1 line with the ɩ1 marker on every message. line_session: the line as sent inside a channel opened with HI (marker omitted). IOTA-1 totals include the two HI messages that open each channel; English totals have no such overhead. line_after_hi: line_session without the HI messages. Positive percentages are savings.",
  messages: scenarios.reduce((a, s) => a + s.messages, 0),
  summary,
  parse: { messages_per_second: Math.round(n / secs), runtime: `Node ${process.version}, one thread`, note: "Deterministic parse to L1, no model call." },
  scenarios
};
fs.writeFileSync(process.argv[2] + "/benchmark.json", JSON.stringify(out, null, 1) + "\n");
console.log(JSON.stringify(summary, null, 1)); console.log("parse/s", out.parse.messages_per_second);
for (const s of scenarios) console.log(s.id, "en", s.totals.english.o200k_base, "json", s.totals.json.o200k_base, "marked", s.totals.line_marked.o200k_base, "session", s.totals.line_session.o200k_base);
