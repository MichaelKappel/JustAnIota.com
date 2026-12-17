# IOTA-1 reasoning-transfer kit r3 (source)

Source of `iota1-agent-test-kit-r3.zip`, the kit handed to another agent to run the reasoning-transfer test defined in `docs/long-term-memory/iota-1-overhaul.md` (section "Reasoning transfer"). Never served (`build/` is denied). The other agent follows `ASSIGNMENT.md` and returns `iota1-agent-test-results-r3-YYYYMMDD.zip`.

Package it from the site root. The script copies the published alpha.2 files and the unpublished candidate files into the kit, installs `js-tiktoken`, runs `npm run dry` (which fails the build if a perfect transfer does not score 100% or an empty one 0%) and the candidate vectors, then zips:

```sh
sh build/agent-test-kit-r3/pack.sh /tmp/kit-r3
```

Change `kit_version` in `tasks.json` and the zip name whenever a graph, prompt or script changes: every run records the digests of the kit files, and `score.mjs` warns when results were made with a different kit.

The candidate files come from `build/iota-1/`: `python3 build/iota-1/gen_primer.py --candidate iota-1/core-registry.json build/iota-1/candidate/primer-1.0.0-alpha.3.c1.txt` and `python3 build/iota-1/gen_vectors.py --candidate build/iota-1/candidate/vectors-1.0.0-alpha.3.c1.json`. The published `iota-1/primer.txt` and `iota-1/vectors.json` never change for the candidate.

## When results come back

1. Unzip them outside the site folder. Run `node score.mjs --results=<folder>/results` from the kit; the numbers must match the returned `summary.json`, with no integrity warnings.
2. Read `REPORT.md`, single runs where recovery was low, and the invalid IOTA-1 lines.
3. Record the results in memory as measured. Publish nothing about the candidate until the owner decides; the Agent Test Kit page describes this test as planned.

## Versions

- r3 (2026-12-16): first reasoning-transfer kit. Three graphs (diagnosis with rival causes, plan with dependencies, estimate on assumptions), seeded literals, budgets 50/100/200, arms alpha2, alpha3c, en-items, en-free, json and the control none; probes plus a planted-error continuation; billed cost with and without caching; direct API, relay as a documented fallback.
