#!/usr/bin/env node
// Scorer for the reasoning-transfer test (kit r4 draft).
//
//   node score.mjs --results=results        writes summary.json, summary.md and curve.csv there
//
// Per run: every probe is scored against the reference graph (regenerated from task and seed),
// an item's score is the mean of its probes, recovery is the mean over items; the planted-error
// check scores the step (half) and the value (half). Per arm and budget: mean recovery,
// detection, delivered tokens (o200k_base), recovery per 100 tokens, IOTA-1 validity, and the
// billed cost with caching as billed and as if nothing were cached.
import fs from "node:fs";
import path from "node:path";
import { KIT, TASKS, generate, fileHashes, cost } from "./kit.mjs";

/* ---------------- answer normalization ---------------- */

const UNIT = [
  [/\bmilliseconds?\b/g, "ms"], [/\bminutes?\b|\bmins?\b/g, "min"], [/\bhours?\b|\bhrs?\b/g, "h"], [/\bseconds?\b|\bsecs?\b/g, "s"],
  [/\bpercent\b/g, "%"], [/\btimes\b/g, "x"], [/\bdollars?\b/g, "usd"], [/\bgigabytes?\b/g, "gb"],
];

function clean(v) {
  return String(v).toLowerCase().trim().replace(/^[#"'`\s]+|["'`.\s]+$/g, "");
}

export function normId(v) {
  return clean(v).replace(/[\s_-]+/g, "");
}

/** "60gb per 1h", "60 GB/hour", "$150", "150 USD per month" -> { n, unit } */
export function normQty(v) {
  let s = clean(v).replace(/(\d),(?=\d{3}\b)/g, "$1");
  for (const [rx, u] of UNIT) s = s.replace(rx, u);
  s = s.replace(/^\$\s*(-?\d+(?:\.\d+)?)/, "$1usd").replace(/\s+per\s+/g, "/").replace(/\s+/g, "");
  s = s.replace(/\/1([a-z])/g, "/$1").replace(/(usd)\/(mo|month|monthly)$/, "$1").replace(/xnormal$/, "x");
  const m = s.match(/(-?\d+(?:\.\d+)?)([a-z%/]*)/);
  return m ? { n: Number(m[1]), unit: m[2] } : null;
}

function qtyEqual(answer, expected) {
  const a = normQty(answer);
  const e = normQty(expected);
  if (!a || !e || Math.abs(a.n - e.n) > 1e-9) return false;
  return a.unit === "" || a.unit === e.unit || a.unit.startsWith(e.unit + "/") || (e.unit === "usd" && a.unit.startsWith("usd"));
}

function firstNumber(v) {
  const m = String(v).replace(/(\d),(?=\d{3}\b)/g, "$1").match(/-?\d+(?:\.\d+)?/);
  return m ? Number(m[0]) : null;
}

function confOf(v) {
  if (typeof v === "number") return v > 1 ? v / 100 : v;
  const n = firstNumber(v);
  if (n === null) return null;
  return /%/.test(String(v)) || n > 1 ? n / 100 : n;
}

function listOf(v) {
  if (Array.isArray(v)) return v;
  if (v === null || v === undefined || v === "") return [];
  return String(v).split(/\s*(?:,|;|\band\b)\s*/).filter(Boolean);
}

export function scoreProbe(probe, answer) {
  if (answer === null || answer === undefined || answer === "") return 0;
  switch (probe.type) {
    case "id":
      return normId(answer) === normId(probe.answer) ? 1 : 0;
    case "num":
      return firstNumber(answer) === probe.answer ? 1 : 0;
    case "qty":
      return qtyEqual(answer, probe.answer) ? 1 : 0;
    case "conf": {
      const c = confOf(answer);
      return c !== null && Math.abs(c - probe.answer) < 0.011 ? 1 : 0;
    }
    case "date": {
      const m = String(answer).match(/\d{4}-\d{2}-\d{2}/);
      return m && m[0] === probe.answer ? 1 : 0;
    }
    case "set": {
      const got = listOf(answer);
      if (got.length !== probe.answer.length) return 0;
      const left = probe.answer.slice();
      for (const g of got) {
        const k = left.findIndex((e) => qtyEqual(g, e));
        if (k === -1) return 0;
        left.splice(k, 1);
      }
      return 1;
    }
    default:
      throw new Error(`Unknown probe type ${probe.type}`);
  }
}

/** Score one receiver's answers against the graph. */
export function scoreRun(graph, answersJson, contJson) {
  const answers = (answersJson && answersJson.answers) || {};
  const probe = Object.fromEntries(graph.probes.map((p) => [p.id, scoreProbe(p, answers[p.id])]));
  const items = Object.fromEntries(graph.items.map((it) => [it.id, it.probes.reduce((s, id) => s + probe[id], 0) / it.probes.length]));
  const kinds = {};
  for (const it of graph.items) (kinds[it.kind] = kinds[it.kind] || []).push(items[it.id]);
  const c = graph.continuation;
  const stepOk = contJson && Number(contJson.error_step) === c.error_step ? 1 : 0;
  const valueOk = contJson ? scoreProbe({ type: c.error_type, answer: c.error_value }, contJson.error_value) : 0;
  return {
    recovery: mean(Object.values(items)),
    probes_right: Object.values(probe).filter((x) => x === 1).length,
    probes: graph.probes.length,
    detection: (stepOk + valueOk) / 2,
    detect_step: stepOk,
    detect_value: valueOk,
    items,
    kinds: Object.fromEntries(Object.entries(kinds).map(([k, v]) => [k, mean(v)])),
    probe,
  };
}

const mean = (xs) => (xs.length ? xs.reduce((a, b) => a + b, 0) / xs.length : 0);
const sum = (xs) => xs.reduce((a, b) => a + b, 0);
const r3 = (x) => (x === null || Number.isNaN(x) ? null : Math.round(x * 1000) / 1000);

/* ---------------- results folder ---------------- */

export function scoreFolder(dir, prices) {
  const runsDir = path.join(dir, "runs");
  const files = fs.existsSync(runsDir) ? fs.readdirSync(runsDir).filter((f) => f.endsWith(".json")).sort() : [];
  const hashes = fileHashes();
  const warnings = [];
  const rows = [];
  for (const f of files) {
    const rec = JSON.parse(fs.readFileSync(path.join(runsDir, f), "utf8"));
    for (const [k, v] of Object.entries(rec.hashes || {})) {
      if (hashes[k] && hashes[k] !== v) warnings.push(`${f}: ${k} differs from this kit`);
    }
    if (rec.status !== "done") {
      warnings.push(`${f}: status ${rec.status}${rec.errors && rec.errors.length ? " (" + rec.errors[0] + ")" : ""}`);
      continue;
    }
    const graph = generate(rec.task, rec.seed);
    const s = scoreRun(graph, rec.receiver.answers_json, rec.receiver.continuation_json);
    const calls = [rec.sender && rec.sender.usage ? [rec.sender.agent, rec.sender.usage] : null, [rec.receiver.agent, rec.receiver.usage], [rec.receiver.agent, rec.receiver.continuation_usage]].filter(Boolean);
    const costs = calls.map(([agent, u]) => cost(String(agent).split(":").slice(1).join(":"), u, prices)).filter(Boolean);
    const usd = costs.length && costs.every((c) => c.usd !== null) ? sum(costs.map((c) => c.usd)) : null;
    const usdU = costs.length && costs.every((c) => c.usd_uncached !== null) ? sum(costs.map((c) => c.usd_uncached)) : null;
    rows.push({
      file: f, task: rec.task, seed: rec.seed, arm: rec.arm, budget: rec.budget, mode: rec.mode,
      tokens: rec.delivered ? rec.delivered.tokens : 0, truncated: rec.delivered ? rec.delivered.truncated : false,
      valid: rec.iota_check ? rec.iota_check.valid === rec.iota_check.lines && rec.iota_check.lines > 0 : null,
      usd, usd_uncached: usdU, ...s,
    });
  }
  const groups = {};
  for (const r of rows) (groups[`${r.arm}|${r.budget}`] = groups[`${r.arm}|${r.budget}`] || []).push(r);
  const table = Object.entries(groups).map(([k, rs]) => {
    const [arm, budget] = k.split("|");
    const tok = mean(rs.map((r) => r.tokens));
    const rec = mean(rs.map((r) => r.recovery));
    const iota = rs.filter((r) => r.valid !== null);
    const kinds = {};
    for (const r of rs) for (const [kk, v] of Object.entries(r.kinds)) (kinds[kk] = kinds[kk] || []).push(v);
    const usd = rs.every((r) => r.usd !== null) ? sum(rs.map((r) => r.usd)) : null;
    const usdU = rs.every((r) => r.usd_uncached !== null) ? sum(rs.map((r) => r.usd_uncached)) : null;
    return {
      arm, budget: Number(budget), runs: rs.length,
      recovery: r3(rec), detection: r3(mean(rs.map((r) => r.detection))),
      tokens: r3(tok), truncated: rs.filter((r) => r.truncated).length,
      recovery_per_100_tokens: tok ? r3((rec / tok) * 100) : null,
      valid_rate: iota.length ? r3(iota.filter((r) => r.valid).length / iota.length) : null,
      usd: usd === null ? null : Math.round(usd * 1e6) / 1e6, usd_uncached: usdU === null ? null : Math.round(usdU * 1e6) / 1e6,
      kinds: Object.fromEntries(Object.entries(kinds).map(([kk, v]) => [kk, r3(mean(v))])),
    };
  }).sort((a, b) => a.arm.localeCompare(b.arm) || a.budget - b.budget);
  return { kit: `${TASKS.kit}/${TASKS.kit_version}`, scored: new Date().toISOString(), runs: rows.length, warnings, table, rows };
}

function markdown(s) {
  const out = [`# Reasoning-transfer results (${s.kit})`, "", `${s.runs} scored runs. Recovery: share of the reference reasoning the receiver recovered (items, 0 to 1). Detection: planted-error step and value (0 to 1). Tokens: delivered message, o200k_base.`, ""];
  out.push("| arm | budget | runs | recovery | detection | tokens | cut | recovery per 100 tok | IOTA-1 valid | usd billed | usd uncached |", "| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |");
  for (const t of s.table) out.push(`| ${t.arm} | ${t.budget} | ${t.runs} | ${t.recovery} | ${t.detection} | ${t.tokens} | ${t.truncated} | ${t.recovery_per_100_tokens ?? ""} | ${t.valid_rate ?? ""} | ${t.usd ?? ""} | ${t.usd_uncached ?? ""} |`);
  const kinds = [...new Set(s.table.flatMap((t) => Object.keys(t.kinds)))].sort();
  out.push("", "Recovery by item kind:", "", `| arm | budget | ${kinds.join(" | ")} |`, `| --- | ---: | ${kinds.map(() => "---:").join(" | ")} |`);
  for (const t of s.table) out.push(`| ${t.arm} | ${t.budget} | ${kinds.map((k) => t.kinds[k] ?? "").join(" | ")} |`);
  if (s.warnings.length) out.push("", "Warnings:", "", ...s.warnings.map((w) => `- ${w}`));
  return out.join("\n") + "\n";
}

function csv(s) {
  return ["arm,budget,runs,tokens,recovery,detection,recovery_per_100_tokens,usd,usd_uncached", ...s.table.map((t) => [t.arm, t.budget, t.runs, t.tokens, t.recovery, t.detection, t.recovery_per_100_tokens ?? "", t.usd ?? "", t.usd_uncached ?? ""].join(","))].join("\n") + "\n";
}

if (process.argv[1] && path.resolve(process.argv[1]) === path.join(KIT, "score.mjs")) {
  const args = Object.fromEntries(process.argv.slice(2).map((a) => a.replace(/^--/, "").split("=")));
  const dir = path.resolve(args.results || path.join(KIT, "results"));
  const prices = args.prices ? JSON.parse(fs.readFileSync(args.prices, "utf8")) : TASKS.prices;
  const s = scoreFolder(dir, prices);
  fs.writeFileSync(path.join(dir, "summary.json"), JSON.stringify(s, null, 1) + "\n");
  fs.writeFileSync(path.join(dir, "summary.md"), markdown(s));
  fs.writeFileSync(path.join(dir, "curve.csv"), csv(s));
  // Delivered m1 messages, for the TABOO-03 check: python3 m1/taboo03.py <dir>/taboo03-input.json
  const m1 = [];
  for (const r of s.rows.filter((x) => x.arm === "m1")) {
    const rec = JSON.parse(fs.readFileSync(path.join(dir, "runs", r.file), "utf8"));
    if (rec.delivered && rec.delivered.message) m1.push({ file: r.file, budget: r.budget, text: rec.delivered.message });
  }
  fs.writeFileSync(path.join(dir, "taboo03-input.json"), JSON.stringify(m1, null, 1) + "\n");
  process.stdout.write(markdown(s));
}
