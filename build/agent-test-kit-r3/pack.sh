#!/bin/sh
# Assemble, dry-run and zip kit r3. Run from the site root:  sh build/agent-test-kit-r3/pack.sh [OUTDIR]
# Writes OUTDIR/iota1-agent-test-kit-r3.zip (default OUTDIR: /tmp/kit-r3).
set -eu
OUT="${1:-/tmp/kit-r3}"
K="$OUT/iota1-agent-test-kit-r3"
rm -rf "$K" "$OUT/iota1-agent-test-kit-r3.zip"
mkdir -p "$K/iota-1/candidate"
for f in ASSIGNMENT.md README.md tasks.json graphs.mjs render.mjs kit.mjs run.mjs score.mjs measure.mjs check.mjs package.json; do
  cp "build/agent-test-kit-r3/$f" "$K/"
done
# Kit r3 carries frozen copies in build/agent-test-kit-r3/iota-1/ (the alpha.2 primer and registry, the iota1.js
# with candidate c1, and the c1 primer and vectors), byte-identical to the shipped r3 zip, because the site
# moved on to draft m1 in 1.6.0. README.md is packaged as shipped; do not edit it.
cp build/agent-test-kit-r3/iota-1/primer.txt build/agent-test-kit-r3/iota-1/iota1.js build/agent-test-kit-r3/iota-1/core-registry.json "$K/iota-1/"
cp build/agent-test-kit-r3/iota-1/candidate/primer-1.0.0-alpha.3.c1.txt build/agent-test-kit-r3/iota-1/candidate/vectors-1.0.0-alpha.3.c1.json "$K/iota-1/candidate/"
(cd "$K" && npm install --no-audit --no-fund --silent && npm run dry --silent && node iota-1/iota1.js vectors iota-1/candidate/vectors-1.0.0-alpha.3.c1.json)
rm -rf "$K/node_modules" "$K/package-lock.json" "$K/dry-perfect" "$K/dry-empty" "$K/measure.json"
(cd "$OUT" && zip -qrX iota1-agent-test-kit-r3.zip iota1-agent-test-kit-r3)
echo "$OUT/iota1-agent-test-kit-r3.zip"
