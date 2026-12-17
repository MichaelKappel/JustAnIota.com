#!/usr/bin/env node
// Scripted dry run (npm run dry): no API calls.
//  1. measure.mjs --check (primer size and example, contamination, leaks, valid hand-written messages,
//     and TABOO-03 when python3 with wordfreq is installed)
//  2. a perfect transfer (mock:perfect) must score recovery 1 and detection 1 in every run
//  3. an empty transfer (mock:empty) must score 0 and 0 in every run
//  4. run.mjs must refuse sampling parameters for Claude
import { execFileSync, spawnSync } from "node:child_process";
import fs from "node:fs";
import path from "node:path";
import { KIT } from "./kit.mjs";
import { scoreFolder } from "./score.mjs";

const node = process.execPath;
const run = (args) => execFileSync(node, [path.join(KIT, ...args.slice(0, 1)), ...args.slice(1)], { cwd: KIT, stdio: "pipe" }).toString();
let bad = 0;
const expect = (ok, what) => {
  console.log(`${ok ? "ok  " : "FAIL"} ${what}`);
  if (!ok) bad++;
};

const m = spawnSync(node, [path.join(KIT, "measure.mjs"), "--check"], { cwd: KIT, stdio: "pipe" });
process.stdout.write(m.stdout.toString());
expect(m.status === 0, "measurements and checks (measure.mjs --check)");

for (const [mock, want] of [["perfect", 1], ["empty", 0]]) {
  const dir = path.join(KIT, `dry-${mock}`);
  fs.rmSync(dir, { recursive: true, force: true });
  run(["run.mjs", "--tag=DRY", `--sender=mock:${mock}`, "--seeds=2", `--out=${dir}`]);
  const s = scoreFolder(dir);
  const rows = s.rows;
  expect(rows.length === 2 * 3 * (5 * 3 + 1), `${mock}: ${rows.length} runs scored (2 seeds x 3 tasks x (5 arms x 3 budgets + control))`);
  expect(rows.every((r) => r.recovery === want && r.detection === want), `${mock} transfer: every run has recovery ${want} and detection ${want}`);
  expect(s.warnings.length === 0, `${mock}: no integrity warnings`);
  if (mock === "perfect") {
    const iota = rows.filter((r) => r.valid !== null);
    expect(iota.length > 0 && iota.filter((r) => r.budget === 200).every((r) => r.valid), "perfect: every hand-written IOTA-1 message at budget 200 is valid");
    expect(rows.some((r) => r.truncated), "perfect: messages longer than the budget are cut");
  }
}

const env = { ...process.env, ANTHROPIC_API_KEY: "not-a-key" };
const t = spawnSync(node, [path.join(KIT, "run.mjs"), "--tag=X", "--sender=anthropic:claude-opus-5-5", "--temperature=0", "--out=/nonexistent"], { cwd: KIT, env, stdio: "pipe" });
expect(t.status === 2 && /no sampling parameters/.test(t.stderr.toString()), "run.mjs refuses --temperature for Claude");

console.log(bad ? `\n${bad} dry-run check(s) failed.` : "\nDry run passed. The dry-run numbers come from scripted replies; do not report them.");
process.exit(bad ? 1 : 0);
