# Plain PHP Port (December 2026)

Durable record of how the site became a plain PHP site and what that means for later work. Current architecture is in `.uai/architecture.uai`; release notes are in the changelog at the end of `README.md`.

## Source

- Uploaded 2026-12-15: `JustAnIota-20261215.zip`, the WordPress theme "JustAnIota Authority" 3.187.0 (SHA-256 `0314725c43c980c0cfe038dd6394ab3f2c77f4e77d5ce9ecd983c4803bd8f9a6`).
- Method: WordPress (cloned from GitHub) on SQLite ran the original theme as a reference. Page data, menus, search lanes and tool markup were extracted by calling the theme's own functions, then rendered by plain PHP templates with the original CSS and JavaScript.

## Verification at 1.0.0

- 48 of 69 crawled routes were structurally identical to WordPress output; the rest differed only where expected (host names in code samples, the default "Hello World" post, search tie order).
- Pixel-identical on most pages; all 17 tool outputs matched in a Playwright run.
- Apache `.htaccess` behavior tested with Apache 2.4 and mod_php.

## Releases since

- 1.1.0: inherited UAIX identity wording removed; 0 dead internal links across 68 pages; versioned zips and footer version.
- 1.1.1: main header bar height 129 to 74 px at 1917 px wide (105 to 73 at 1366, 151 to 120 at 390) with nothing else moved.
- 1.2.0: Totem and Taboo directives from the owner; 14 published strings reworded to comply.
- 1.2.1: empty universal UAIX files added.
- 1.2.2: memory system restored and updated; tests added; safety-named fields renamed.
- 1.3.0: IOTA-1 1.0.0-alpha.2 published (files under `iota-1/`, ten specification pages, tools rewired); WordPress-era claims about plugins and REST endpoints corrected across the site.

## WordPress-era features not in the port

These lived outside the theme (plugin, must-use plugins and site-root files) and were not in the upload. Their last known description is in the WordPress-era memory under `history/wordpress-era-memory/` (May 2026, possibly stale):

- The `justaniota-iota1-converter` plugin: public seed registry JSON, conversion, decode, validation and REST routes (`/wp-json/justaniota/v1/status`, `registry`, `registry/{id}`, `convert`, `validate`, `resolve`, `examples`), plus admin package review.
- `llms.txt`, `openapi.justaniota.json`, `.well-known/uaix.json`, `.well-known/justaniota-external-references.json`.
- `schemas/iota-1/*.schema.json`, `fixtures/*`, `tests/jai-fixture-smoke.php`.
- Runtime-seeded pages: `specification/universal-semantic-representations` and its concept-retrieval child, the proof-surface pages and the external-links pages.

Release 1.3.0 replaced the plugin's registry, schemas, fixtures and conversion with the files under `iota-1/` (registry core@1, JSON Schema, vectors, reference implementation). Still not present: `llms.txt`, `openapi.justaniota.json`, `.well-known/*.json` and the universal-semantic-representations pages.

## Known behavior to review

- WordPress compatibility behavior that was ported faithfully: the guess redirect to a page with the same unique slug, the `?s=` redirect, and the explicit redirect `about/contact-and-review` to `contact`. The restored Taboo forbids keeping obsolete routes only for old clients, so these need an owner decision.
- A layout overlap between 921 and 1200 px wide existed in the original theme and was left as is.
