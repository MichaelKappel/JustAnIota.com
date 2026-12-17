# IOTA-1 agent test kit (source)

Source of `iota1-agent-test-kit-{version}.zip`, the kit handed to another agent to run the IOTA-1 agent-to-agent tests. Never served (`build/` is denied). The other agent follows `ASSIGNMENT.md` and returns `iota1-agent-test-results-YYYYMMDD.zip`.

Package it from the site root (the kit also needs the three published IOTA-1 files):

```sh
rm -rf /tmp/kit && mkdir -p /tmp/kit/iota1-agent-test-kit/iota-1
cp build/agent-test-kit/{ASSIGNMENT.md,tasks.json,run.mjs,score.mjs,kit.mjs,mock-replies.json,package.json} /tmp/kit/iota1-agent-test-kit/
cp iota-1/{primer.txt,iota1.js,core-registry.json} /tmp/kit/iota1-agent-test-kit/iota-1/
(cd /tmp/kit/iota1-agent-test-kit && npm install --no-audit --no-fund && npm run dry && rm -rf node_modules dry-run package-lock.json)
(cd /tmp/kit && zip -qr iota1-agent-test-kit-1.0.0-alpha.2-r2.zip iota1-agent-test-kit)
```

Change `kit_version` in `tasks.json` and the zip name whenever a task, prompt or script changes: every run records the digests of these files, and `score.mjs` warns when results were made with a different kit.

## When results come back

1. Unzip them outside the site folder. Run `node score.mjs --results=<folder>` from the kit to re-score them; the numbers must match the returned `summary.json`, and there must be no integrity warnings.
2. Read `REPORT.md` and the invalid lines and failed runs in `summary.md`.
3. Publish the results as measured (Agent Test Kit and Benchmarks pages through `build/iota-1/gen_pages.py`), and turn the supported suggestions into registry or grammar changes with new vectors for 1.0.0-alpha.3.

## Versions

Kit r3 (the reasoning-transfer test, now the primary test) is a separate kit: `build/agent-test-kit-r3/`. This kit (r2) stays unchanged for the handoff test 2.


- r1 (2026-12-16): primer revision 1. Run as agent test 1 (P1 only, Claude Opus 5.5 on both sides); results in `docs/long-term-memory/reports/2026-12-16-agent-test-1/`, published as `iota-1/agent-test-1.json`.
- r2 (2026-12-16): primer revision 2; only agent A ends the session in both arms (r1 let the data agent close data handoffs early); the scheduling literal check no longer needs a written end time; the scorer counts knock-on failures separately; rules for refused models and per-turn relay sub-agents. Zip digests are recorded in `.uai/progress.uai`.
