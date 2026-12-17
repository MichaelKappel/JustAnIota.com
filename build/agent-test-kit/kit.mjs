// Shared by run.mjs and score.mjs: task data, prompt building and file digests.
import fs from "node:fs";
import path from "node:path";
import crypto from "node:crypto";
import { fileURLToPath } from "node:url";

export const KIT = path.dirname(fileURLToPath(import.meta.url));
export const read = (f) => fs.readFileSync(path.join(KIT, f), "utf8");
export const sha256 = (s) => crypto.createHash("sha256").update(s).digest("hex");

export const TASKS = JSON.parse(read("tasks.json"));
export const PRIMER = read("iota-1/primer.txt");

/** Files whose digests every run records; score.mjs compares them with this kit. */
export const KIT_FILES = ["tasks.json", "iota-1/primer.txt", "iota-1/iota1.js", "iota-1/core-registry.json", "kit.mjs", "run.mjs", "score.mjs"];
export const fileHashes = () => Object.fromEntries(KIT_FILES.map((f) => [f, sha256(read(f))]));

export const fill = (tpl, vars) => tpl.replace(/\{(self|peer|brief|primer|template)\}/g, (m, k) => (k in vars ? vars[k] : m));
export const peerOf = (r) => (r === "A" ? "B" : "A");

export function systemPrompt(task, arm, role) {
  const brief = fill(task.briefs[role], { peer: peerOf(role) });
  return fill(TASKS.arms[arm].system, { self: role, peer: peerOf(role), brief, primer: PRIMER.trimEnd() });
}
