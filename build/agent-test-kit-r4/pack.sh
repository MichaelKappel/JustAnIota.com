#!/bin/sh
# Assemble, dry-run and zip kit r4 (DRAFT: hold until the owner says to ship it).
# Run from the site root:  sh build/agent-test-kit-r4/pack.sh [OUTDIR]
# Writes OUTDIR/iota1-agent-test-kit-r4-draft.zip (default OUTDIR: /tmp/kit-r4). Needs Node 18+,
# npm, and python3 with wordfreq ("pip install wordfreq[cjk]") for the TABOO-03 check.
set -eu
OUT="${1:-/tmp/kit-r4}"
K="$OUT/iota1-agent-test-kit-r4"
rm -rf "$K" "$OUT/iota1-agent-test-kit-r4-draft.zip"
mkdir -p "$K/iota-1/candidate" "$K/m1"
for f in ASSIGNMENT.md README.md tasks.json graphs.mjs render.mjs kit.mjs run.mjs score.mjs measure.mjs check.mjs package.json; do
  cp "build/agent-test-kit-r4/$f" "$K/"
done
cp iota-1/primer.txt iota-1/iota1.js iota-1/core-registry.json "$K/iota-1/"
cp build/iota-1/candidate/primer-1.0.0-alpha.3.m1.txt build/iota-1/candidate/vectors-1.0.0-alpha.3.m1.json "$K/iota-1/candidate/"
cp build/iota-1/m1/lexicon.json build/iota-1/m1/vocab.json build/iota-1/m1/select.py build/iota-1/m1/taboo03.py "$K/m1/"
(cd "$K" && npm install --no-audit --no-fund --silent && npm run dry --silent && node measure.mjs --check --taboo03 > /dev/null \
  && node measure.mjs --costs > /tmp/m1-costs.json && python3 m1/select.py m1/lexicon.json /tmp/m1-costs.json /tmp/m1-vocab.json > /dev/null \
  && cmp /tmp/m1-vocab.json m1/vocab.json && node iota-1/iota1.js vectors iota-1/candidate/vectors-1.0.0-alpha.3.m1.json)
rm -rf "$K/node_modules" "$K/package-lock.json" "$K/dry-perfect" "$K/dry-empty" "$K/measure.json" "$K/taboo03-hand-written.json" "$K/m1/__pycache__"
(cd "$OUT" && zip -qrX iota1-agent-test-kit-r4-draft.zip iota1-agent-test-kit-r4)
echo "$OUT/iota1-agent-test-kit-r4-draft.zip"
