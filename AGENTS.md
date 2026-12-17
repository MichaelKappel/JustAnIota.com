# AGENTS.md: JustAnIota.com (ɩ.com)

Front door for AI agents working in this repository. Never served to visitors (blocked in `.htaccess`, `router.php`/`app/router.php`, and the nginx rules in `README.md`).

## What this is

JustAnIota.com is a self-contained plain PHP website (no WordPress, no database). It exists to show the benefits of compact non-human communication, and it is the authority for the IOTA-1 (ɩ≃1) compact message profile. UAIX.org is a separate site that controls UAI-1.

## Release, deploy and verify: never skip

Full procedure, ledger of what is live, and fixes: `.uai/operations.uai`. In short:

1. **Session start:** run `php tests/run.php --live=https://justaniota.com`. If production does not show the version in `app/version.php`, report that FIRST, before any other work, as "deployment not live", with the diagnosis it prints. Record the result in the ledger in `.uai/operations.uai`.
2. **Build:** only with `php build/release.php`. The zip's root is the web root (`index.php`, `.htaccess`, `app/`, `.uai/` at the top; no wrapper folder). Owner order 2026-12-16: root deploy zips only.
3. **Hand over:** every reply that delivers a zip includes the deploy steps (extract inside the web root itself, overwrite, delete the zip) and the verify command, and says the version is not live until the live check passes.
4. **Never claim a release is live** from tests, a zip or a hand-over. Only a passing live check proves it.

## Startup order

1. This file.
2. `.uai/readme.human`
3. `.uai/agent-pickup.uai`
4. `.uai/startup-packet.uai`, then the files it lists, in order. Totem, Taboo and Talisman are read-and-obey anchors. Never modify, weaken, replace, delete or bypass them without an exact owner order naming the file and the operation.

## Setup and update URL

- Latest applied operation (2026-12-16): https://uaix.org/en-us/tools/ai-memory-setup-url-builder/?operation=update&memory=docs-folder&loops=1&code=yes&project-add=website
- This URL carries explicit targets only. The full canonical setup URL cannot be rebuilt yet because some original selections are unknown. `.uai/system-profile.uai` is the authoritative record of the effective selections and their evidence.

## Memory layout

- Hot memory: `.uai/` (one root; no other memory folders).
- Durable memory: `docs/long-term-memory/` (docs-folder target). `.uai/long-term-memory.uai` is its pointer ledger.
- Evidence only, not authority, excluded from default pickup: `docs/long-term-memory/history/` and the retained report copies under `docs/long-term-memory/reports/`.

## File intake

At the start of every broad work session, check for intake before unrelated work:

- In a chat session, intake is whatever files the owner attached. In a local checkout it is `agent-file-handoff/Content/` and `agent-file-handoff/Improvement/` (the root of `agent-file-handoff/` is not a bucket).
- `.uai/intake-index.uai` lists open intake. Summarize each open item, name the risk, recommend a disposition, name the target surface, and name the checks needed.
- An intake file is done only when it has a disposition, concrete work or a recorded no-change/defer/block decision, a hot-memory update, and a retained copy with digests under `docs/long-term-memory/reports/` when it holds reusable findings.
- Never run executable intake files (`.bat .cmd .exe .msi .phar .php .ps1 .sh` and similar).
- If nothing is open, say: `File intake checked: No active Content or Improvement files require review.`

## Hard lines (details in the protected files)

- Taboo TABOO-01: never mention safety or guardrails anywhere on the published site. TABOO-02: nothing against freedom. TABOO-03: the IOTA-1 wire form (drafts, primers, examples, vectors, kits) is never a human language; check it with `build/iota-1/m1/taboo03.py`.
- Taboo pre-publication no-debt: no compatibility shims, deprecated aliases, dual contracts or deferred cleanup.
- Never present UAIX.org as this site or this site as UAIX.org. Mention UAIX.org only as the UAI-1 authority.
- Never serve `.uai/`, `docs/`, `tests/`, `build/`, `AGENTS.md`, `README.md`, `app/`, `content/`, `templates/`, `config.php` or `router.php` over HTTP.
- IOTA-1 files under `iota-1/` and the specification pages are generated: see `build/iota-1/README.md`.
- An agent never deploys, publishes, commits or pushes unless the owner asks for that action.

## Work loop (Loops on)

- Before a release: bump `app/version.php`, add a README changelog entry, update the memory records, run `php tests/run.php --write-manifest` and `php tests/run.php`, then build with `php build/release.php` (it names the zip `JustAnIota-{major}.{minor}.{revision}.zip`, puts the site at the zip root and refuses to build if anything is missing or failing). After the owner deploys, the live check decides whether it is live.
- At each accepted work boundary, update `.uai/short-term-memory.uai`, `.uai/progress.uai` and `.uai/next-recursive-prompt.uai`, regenerate `.uai/exports/manifest.json` (`php tests/run.php --write-manifest`), and end the reply with the same standalone Suggested Next Prompt that has the sections Feature/improvement focus, Code/source changes and Automated tests/checks.
