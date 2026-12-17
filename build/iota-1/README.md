# IOTA-1 build scripts

Sources for the generated files under `iota-1/` and for the specification page records. Never served (denied like `docs/` and `tests/`). Run from the site root:

```sh
python3 -I build/iota-1/gen_registry.py iota-1/core-registry.json      # registry core@1 (edit the table in this script)
python3 -I build/iota-1/gen_schema.py iota-1/core-registry.json iota-1/envelope.schema.json
python3 -I build/iota-1/gen_primer.py iota-1/core-registry.json iota-1/primer.txt
python3 -I build/iota-1/gen_vectors.py iota-1/vectors.json            # hand-written vectors; digests computed here, independently of iota1.js
node iota-1/iota1.js vectors iota-1/vectors.json
node iota-1/benchmark.mjs iota-1 iota-1/benchmark-corpus.json         # needs: npm install js-tiktoken
node build/iota-1/gen_agent_test.mjs docs/long-term-memory/reports/2026-12-16-agent-test-1 iota-1/agent-test-1.json   # needs js-tiktoken
python3 -I build/iota-1/gen_pages.py .                                # rewrites the specification records in content/pages.php
php tests/run.php --write-manifest && php tests/run.php
```

Unpublished draft 1.0.0-alpha.3.m1, a machine code (Totem "IOTA-1 Wire Form", Taboo TABOO-03), written to `build/iota-1/candidate/`, never over the published files:

```sh
python3 -I build/iota-1/gen_primer.py --candidate iota-1/core-registry.json build/iota-1/candidate/primer-1.0.0-alpha.3.m1.txt
python3 -I build/iota-1/gen_vectors.py --candidate build/iota-1/candidate/vectors-1.0.0-alpha.3.m1.json
node iota-1/iota1.js vectors build/iota-1/candidate/vectors-1.0.0-alpha.3.m1.json
node iota-1/iota1.js --candidate check "$(printf '⇒ причина: Baustelle @70 ←b\n•b задержка 14min')"
python3 build/iota-1/m1/taboo03.py --text "<message>"   # TABOO-03 check; needs pip install "wordfreq[cjk]"
sh build/agent-test-kit-r4/pack.sh /tmp/kit-r4       # kit r4 draft: dry run, measurements, TABOO-03, zip
sh build/agent-test-kit-r3/pack.sh /tmp/kit-r3       # kit r3 as shipped, from its frozen copies
```

`gen_pages.py` owns these records in `content/pages.php`: specification, specification/iota-1, specification/uai-1, specification/approximation-and-evidence, specification/schemas, specification/registry, specification/examples, specification/conformance, specification/benchmarks, specification/agent-test-kit. Edit the script, not the generated PHP, or your edits are lost on the next run. It reads the benchmark, the vector counts and `iota-1/agent-test-1.json`, so re-run it after a new benchmark or agent test.

Registry rule: codes are never reused with a different meaning; a new registry version only adds codes (see `iota-1/core-registry.json` "rules").
