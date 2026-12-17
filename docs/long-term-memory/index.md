# JustAnIota.com Long-Term Memory

Durable, reviewed knowledge for JustAnIota.com. Selected as the long-term memory target on 2026-12-16 (UAIX `memory=docs-folder`). Hot, current working memory stays in `.uai/`; `.uai/long-term-memory.uai` is the pointer ledger for this folder.

Not served by the website. Restricted until the owner reviews a page for publication.

## Authority

Source code and tests, then `.uai/` hot memory, then these pages, then evidence. Pages here hold durable facts and their reasons; they never override a newer `.uai/` record or the owner's latest instruction.

## Topics

- [IOTA-1 overhaul](iota-1-overhaul.md): research findings with links to report sections, the measurements behind each syntax decision, what was built for IOTA-1 1.0.0-alpha.2 and open questions. Status: published in site 1.3.0; agent test 1 results and primer revision 2 in site 1.4.0; re-aimed at reasoning transfer in site 1.5.0 ([Reasoning transfer](iota-1-overhaul.md#reasoning-transfer): definition, scoring, the unpublished alpha.3.c1 candidate with measured costs, decision rule); kit r3 shipped, not run; machine-code draft m1 (unpublished) in site 1.6.0 and hardened in 1.7.0, released in 1.7.1 ([Draft m1](iota-1-overhaul.md#draft-m1-unpublished-2026-12-16), [Draft m1 hardened](iota-1-overhaul.md#draft-m1-hardened-2026-12-17)); kit r4 drafted and held.
- [Release and deploy](release-and-deploy.md): how a release reaches production, why the zip root is the web root, the 2026-12-16 subfolder incident, and how the live check proves a deploy. Status: current from 1.3.1.
- [Plain PHP port](plain-php-port.md): how the site was rebuilt from the WordPress theme, verification evidence, releases, and WordPress-era features not yet ported.

## Research requests

- [2026-12-16](research-requests/2026-12-16/README.md): ten self-contained briefs (R01 to R10) issued after agent test 1 to inform IOTA-1 alpha.3. Status: all reports received; with a second batch (P01 to P10) they are retained in [reports](reports/README.md), and the findings are in [IOTA-1 overhaul, Research 2026-12-16](iota-1-overhaul.md#research-2026-12-16).

- 2026-12-17: four assignments (R11 to R14, batch 7a0d8e56-3dce-4ab9-b873-c029e716eadb) on mixed-language machine text, a machine check of TABOO-03, vocabulary without a human language, and carrying uncertainty. Issued to the owner; the prompts are not archived (UAIX guidance). Status: pending, tracked in `.uai/intake-index.uai`.

## Evidence

- [Retained reports](reports/README.md): intake reports with digests and links to where their findings are used.
- [History](history/README.md): the older WordPress-era memory, kept byte-for-byte for provenance. Not loaded by default.

## Migration status

- The previous long-term memory lived in the AIWikis namespace https://AIWikis.org/justaniota/. It was unreachable from the 2026-12-16 update session, so its pages, raw archives and manifests have not been migrated. Nothing there was retired or deleted. Migration stays open until a session with access copies the useful pages here with their provenance and digests.

## Adding to this folder

- Put a fact here only after it is reviewed and still useful beyond the current task.
- Keep one page per topic; link to the exact report section a fact comes from.
- Update this index and `.uai/long-term-memory.uai` in the same change.
