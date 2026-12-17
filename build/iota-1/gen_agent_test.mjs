// Builds iota-1/agent-test-1.json from the retained agent test results.
// Reproduce: npm install js-tiktoken, then from the site root:
//   node build/iota-1/gen_agent_test.mjs docs/long-term-memory/reports/2026-12-16-agent-test-1 iota-1/agent-test-1.json
// Deterministic: the output depends only on the retained files.
import fs from "node:fs";
import path from "node:path";
import { getEncoding } from "js-tiktoken";

const [src, out] = process.argv.slice(2);
const enc = getEncoding("o200k_base");
const T = (s) => enc.encode(s).length;
const r1 = (x) => Math.round(x * 10) / 10;
const summary = JSON.parse(fs.readFileSync(path.join(src, "summary.json"), "utf8"));
const runsDir = path.join(src, "runs");
const records = Object.fromEntries(fs.readdirSync(runsDir).filter((f) => f.endsWith(".json")).sort().map((f) => [f, JSON.parse(fs.readFileSync(path.join(runsDir, f), "utf8"))]));
const first = Object.values(records)[0];

// Where the IOTA-1 tokens went, per task (means per conversation).
const ACT = "HI|ASK|REQ|INF|PRO|ACC|REJ|ACK|DONE|ERR|CAN|DEF|BYE";
const parts = {};
for (const rec of Object.values(records)) {
  if (rec.arm !== "iota") continue;
  const p = (parts[rec.task] = parts[rec.task] || { runs: 0, total: 0, header: 0, marker: 0, def: 0 });
  p.runs++;
  for (const m of rec.messages) {
    const t = m.text;
    p.total += T(t);
    const bar = t.indexOf(" | ");
    const body = bar >= 0 ? t.slice(0, bar) : t;
    if (bar >= 0) p.header += T(t) - T(body);
    if (body.startsWith("ɩ1")) p.marker += T(body) - T(body.replace(/^ɩ1 ?/, ""));
    for (const d of body.replace(/^ɩ1 ?/, "").match(new RegExp(`(?:^|\\s)DEF\\s.*?(?=\\s(?:${ACT})\\b|$)`, "g")) || []) p.def += T(d.trim());
  }
}
const tokensByPart = Object.entries(parts).map(([task, p]) => ({
  task,
  total: r1(p.total / p.runs),
  header_fields: r1(p.header / p.runs),
  markers: r1(p.marker / p.runs),
  def_statements: r1(p.def / p.runs),
  rest: r1((p.total - p.header - p.marker - p.def) / p.runs),
}));

// Invalid IOTA-1 lines by cause. A line can have more than one cause.
const causes = { dotted_name: [], v_outside_hi: [], guessed_code: [], re_to_unknown_id: [], knock_on_only: [] };
let lines = 0;
let invalid = 0;
for (const run of summary.per_run) {
  if (!run.lines) continue;
  lines += run.lines.total;
  for (const l of run.lines.problems.filter((x) => !x.ok)) {
    invalid++;
    const errs = l.issues.filter((x) => x.severity === "error");
    const where = { run: run.file.replace(/\.json$/, ""), message: l.i, from: l.from, text: l.text };
    const earlierRejected = run.lines.problems.filter((x) => !x.ok && x.i < l.i).map((x) => x.text).join("\n");
    const knockOn = (e) => {
      const ref = /re=(\S+) does not match/.exec(e.message);
      if (ref) return new RegExp(`(^|\\s)id=${ref[1]}(\\s|$)`).test(earlierRejected);
      const def = /Session concept (x\.\S+) is used before DEF/.exec(e.message);
      return def ? earlierRejected.includes(`DEF ${def[1]} `) : false;
    };
    let tagged = false;
    if (errs.some((e) => /Namespace "/.test(e.message))) (causes.dotted_name.push(where), (tagged = true));
    if (errs.some((e) => /v= belongs on HI/.test(e.message))) (causes.v_outside_hi.push(where), (tagged = true));
    if (errs.some((e) => /is not in core@1/.test(e.message))) (causes.guessed_code.push({ ...where, code: errs.map((e) => /"([^"]+)" is not in core@1/.exec(e.message)).filter(Boolean).map((m) => m[1]).join(",") }), (tagged = true));
    if (!tagged && errs.some((e) => e.code === "unknown_ref" && !knockOn(e))) (causes.re_to_unknown_id.push(where), (tagged = true));
    if (!tagged && errs.every(knockOn)) (causes.knock_on_only.push(where), (tagged = true));
    if (!tagged) throw new Error(`unclassified invalid line ${run.file} #${l.i}`);
  }
}
const doc = {
  format: "jai.iota-1.agent-test.v1",
  id: "agent-test-1",
  date: "2026-12-16",
  status: "measured",
  iota: { version: "1.0.0-alpha.2", registry: "core@1", primer: "revision 1", primer_sha256: first.hashes["iota-1/primer.txt"] },
  kit: { version: first.kit, zip_sha256: "1c1c2ddf76c54ae34c5b3ded1c76cd5583ce6258e9bead548025a11b93a0be72", tasks_sha256: first.hashes["tasks.json"] },
  results_zip_sha256: "aca2431898218c3d1c802fc0a1a5ad4218095a6b21a52a0fc1a302a32d0493ae",
  conditions: {
    pairs: [{ pair: "P1", A: "claude-opus-5-5", B: "claude-opus-5-5" }],
    tasks: ["ci-triage", "data-handoff", "scheduling"],
    arms: { iota: "IOTA-1 lines; both agents get the primer", english: "concise English; no primer" },
    runs_per_task_and_arm: 5,
    conversations: Object.keys(records).length,
    max_messages: 16,
    mode: "Relay: every turn was answered by a new sub-agent (Claude Code general-purpose agent, model claude-opus-5-5) that received the speaking agent's system prompt from the kit and that agent's view of the conversation so far. Each sub-agent also had its own base prompt (about 133,000 tokens) and tools; 0 tool uses were recorded in 193 calls.",
    temperature: "provider default",
    tokenizer: "o200k_base (js-tiktoken 1.0.21); messages only, system prompts excluded",
    system_prompt_tokens: { iota: "1,639 to 1,695 per agent (mostly the primer)", english: "135 to 191 per agent" },
    not_run: "A second model (P2) and a small model (P3): Claude Fable 5.2 needed paid usage credits on the runner's plan, and Claude Sonnet 5.5 and Claude Haiku 5.5 could not be chosen as sub-agent models in the runner's environment. These results say nothing about other models.",
  },
  bar: summary.bar,
  comparison: summary.comparison,
  groups: summary.groups.map(({ models, ...g }) => g),
  iota_tokens_by_part: tokensByPart,
  invalid_lines: {
    lines,
    invalid,
    note: "A line can have more than one cause. knock_on_only: the line failed only because an earlier message it relied on (its id or its DEF) had been rejected.",
    causes: Object.fromEntries(Object.entries(causes).map(([k, v]) => [k, { lines: v.length, examples: v }])),
  },
  runs: summary.per_run.map((r) => {
    const rec = records[r.file];
    return {
      run: r.file.replace(/\.json$/, ""),
      task: r.task,
      arm: r.arm,
      success: r.success,
      ended_by: r.ended_by,
      tokens: r.tokens,
      messages: rec.messages.map((m) => ({ from: m.from, text: m.text })),
      outcomes: { A: rec.outcomes.A.json, B: rec.outcomes.B.json },
      failed_checks: ["A", "B"].flatMap((role) => r.outcome_checks.detail[role].filter((c) => !c.ok).map((c) => ({ agent: role, field: c.path, got: c.got, expected: c.expect }))),
      valid_lines: r.lines ? `${r.lines.valid}/${r.lines.total}` : null,
    };
  }),
};
fs.writeFileSync(out, JSON.stringify(doc, null, 1) + "\n");
console.log(`wrote ${out}: ${doc.runs.length} runs, ${invalid}/${lines} invalid lines`, JSON.stringify(Object.fromEntries(Object.entries(causes).map(([k, v]) => [k, v.length]))));
