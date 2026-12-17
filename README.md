# ɩ.com / JustAnIota.com — plain PHP site

**Version 1.7.1** (see `app/version.php` and the changelog at the end).

This folder is the JustAnIota WordPress theme ("JustAnIota Authority" 3.187.0)
rebuilt as a self-contained site: plain PHP templates, the theme's original CSS
and JavaScript, and page content stored in PHP arrays. It needs no WordPress, no
database and no Composer packages.

## Deploy

The release zip `JustAnIota-{version}.zip` has no wrapper folder: **its root is
the web root**. Build it with `php build/release.php` (see Versioning).

1. Upload the zip into the web root, for example `public_html/`, and extract it
   **there**, overwriting existing files. Afterwards `public_html/index.php`,
   `public_html/.htaccess`, `public_html/app/` and `public_html/.uai/` must
   exist. If a new folder appeared instead (`JustAnIota-1.3.1/`,
   `justaniota-site/`), the live site has not changed: move that folder's
   contents up and delete the empty folder. Hidden files (`.htaccess`, `.uai/`)
   must be uploaded too. Delete the zip from the web root afterwards.
2. **Verify.** The deploy is done only when this passes:

   ```sh
   php tests/run.php --live=https://justaniota.com
   ```

   or when https://justaniota.com/en-us/ shows "Site version" with the new
   version in its footer. On failure the check prints the cause and the fix
   (subfolder, page cache, old files or OPcache, missing `.htaccess`).
3. Use PHP 7.4 or newer. It was tested on PHP 8.3 and has no PHP 8-only syntax.
   It needs no extensions beyond a standard build (`mbstring`; `intl` is optional).
4. On **Apache** or **LiteSpeed**, make sure `mod_rewrite` is on and `AllowOverride All` (or at
   least `FileInfo` and `AuthConfig`) is allowed. `.htaccess` sends every
   non-file request to `index.php` and, before anything else, blocks `.uai/`,
   `docs/`, `tests/`, `build/`, `app/`, `content/`, `templates/`, `AGENTS.md`,
   `config.php`, `router.php`, this README and any `.zip` file. `.uai/`, `docs/`, `tests/` and
   `build/` also carry their own `Require all denied`. With `mod_headers`, files
   under `/iota-1/` get `Access-Control-Allow-Origin: *`.
5. On **nginx**, use something like:

   ```nginx
   root /var/www/justaniota;
   index index.php;

   location ~ (^|/)\.uai(/|$) { deny all; }
   location ~ \.uai$ { deny all; }
   location ~ ^/(app|content|templates|docs|tests|build)/ { deny all; }
   location ~ ^/(config\.php|router\.php|README\.md|AGENTS\.md)$ { deny all; }
   location /iota-1/ {
       charset utf-8;
       charset_types text/plain application/json text/javascript;
       types { text/plain txt; application/json json; text/javascript js mjs; }
       add_header Access-Control-Allow-Origin *;
       try_files $uri /index.php?$query_string;
   }
   location / { try_files $uri /index.php$is_args$args; }
   location ~ \.php$ {
       try_files /index.php =404;
       include fastcgi_params;
       fastcgi_param SCRIPT_FILENAME $document_root/index.php;
       fastcgi_pass unix:/run/php/php8.3-fpm.sock;
   }
   ```

6. Optional: edit `config.php` (canonical site URL, GA4 ID, short-domain redirect).

Local preview without a web server:

```sh
php -S localhost:8000 router.php
```

## Folder layout

| Path | What it is |
| --- | --- |
| `index.php` | Front controller; every page request goes through it. |
| `app/version.php` | Site version shown in the footer. |
| `AGENTS.md` | Front door for AI agents: startup order, memory layout, intake and release rules. Blocked from the web. |
| `.uai/` | AI working memory (UAIX Project Handoff). `totem.uai` and `taboo.uai` hold the owner's purpose and hard limits. Blocked from the web. |
| `docs/long-term-memory/` | Durable AI memory, retained reports and history. Blocked from the web. |
| `tests/run.php` | Release check suite (`php tests/run.php`) and live deployment check (`--live=URL`). Blocked from the web. |
| `iota-1/` | Published IOTA-1 files: agent primer, registry core@1, JSON Schema, conformance vectors, reference implementation `iota1.js`, benchmark, index. Served as static files with open cross-origin access. |
| `build/release.php` | Builds the root deploy zip `JustAnIota-{version}.zip` (`php build/release.php`). Blocked from the web. |
| `build/iota-1/` | Scripts that generate the IOTA-1 files and the specification pages (see its README). Blocked from the web. |
| `config.php` | Site settings. |
| `app/router.php` | URL → view mapping (pages, news, posts, search, locale prefixes, redirects). |
| `app/records.php` | Page hierarchy, record codes (`JAI-ABOU-0008`), news posts. |
| `app/content.php` | Turns a page record into HTML (three-layer block, sections, heading anchors, code panels, keyless-JSON companions). |
| `app/components.php` | The five browser tool consoles (Converter, Concept Bridge, HTML Keyless Extractor, Validator / Encoder, Registry Explorer). |
| `app/render.php` | Menus, breadcrumbs, section sidebar, dossier, support panel, proof path, operating tables. |
| `app/seo.php` | Title, description, canonical, Open Graph/Twitter tags, JSON-LD, favicons, GA4. |
| `app/search.php` | Site search with the theme's lanes and ranking. |
| `app/machine.php` | `/robots.txt`, `/sitemap.xml`, `/site.webmanifest`. |
| `templates/` | Page templates (`home`, `page`, `press`, `news`, `single`, `search`, `404`, header/footer). |
| `content/pages.php` | **All page text.** One entry per URL path. |
| `content/page-panels.php` | Per-page "How to use this page" text, support panels and operating tables. |
| `content/navigation.php` | Utility, primary, footer and sidebar menus. |
| `content/posts.php` | News posts (empty; see the example in the file). |
| `content/redirects.php` | Permanent redirects for old paths. |
| `content/search.php`, `content/news.php`, `content/press.php` | Search lanes, News page cards, Press page asset list. |
| `assets/` | The theme's `style.css`, `navigation.js`, `justaniota-tools.js`, brand images, and `base.css` (the styles WordPress generated from `theme.json`). |

## Editing content

* **Change a page:** edit its entry in `content/pages.php`. The array keys
  match the theme's own content records (`plain`, `technical`, `deep`,
  `sections`, `components`).
* **Add a page:** add an entry with a new path key and a unique `id`. A key
  such as `tools/new-tool` becomes `/tools/new-tool/` and shows under Tools in
  the section sidebar. Array order is the menu order.
* **Add a news post:** add it to `content/posts.php`. It appears on `/news/`,
  at `/YYYY/MM/DD/slug/`, in search and in the sitemap.
* **Menus:** `content/navigation.php`.

## URLs

* Pages: `/about/`, `/tools/validator/` … (requests without the trailing slash are redirected to it).
* `/en-us/…` and `/zh-cn/…` serve the same pages; canonical links use `/en-us/…`, as the theme did.
* Search: `/search/term/`, lanes with `?surface=core-record|launch-kit|trust|news`; `?s=term` redirects to the clean URL.
* Requests on the ɩ.com short domain (`xn--8na.com`) are 301-redirected to `https://justaniota.com/en-us/…`.
* Unknown paths whose last segment matches one page slug redirect to that page (`/validator/` → `/tools/validator/`), like WordPress.

## What changed from the WordPress theme

* Content now comes from the theme's own records (`justaniota_active_content_records()`)
  instead of the WordPress database. Pages that existed only in a live
  database, or were edited there, are not included.
* Internal links are root-relative (`/about/`) instead of absolute URLs.
* WordPress-only output is gone: wp-emoji, block-library CSS, oEmbed/REST
  links, the duplicate core canonical tag, and the `?ver=` theme version
  (CSS/JS now use the file modification time).
* `/robots.txt`, `/sitemap.xml` and `/site.webmanifest` are generated by the
  site. The theme already linked the manifest, but WordPress served it from a plugin.
* Not carried over: the UAIX-era zh-CN translation pack and literal
  overrides (they translated old UAIX page copy, not JustAnIota content);
  the unused AI-memory wizard, report HTML, promo images and plugin download;
  the theme's database seeding, Customizer, performance tracing and nav-menu
  admin integration.
* The optional JustAnIota converter plugin's REST service is not part of
  this site. The tool consoles already run fully in the browser without it, as
  they did on WordPress when the plugin was inactive.

## AI memory (.uai, docs, AGENTS.md)

AI agents working on the site start at `AGENTS.md`, then `.uai/readme.human`
and `.uai/startup-packet.uai`. `.uai/` holds the current working memory in the
UAIX `.uai` format; `docs/long-term-memory/` holds durable memory, retained
research reports and the older WordPress-era memory as evidence.

`.uai/totem.uai` (what the site is for) and `.uai/taboo.uai` (what the site
must never publish) are protected: they change only on the owner's explicit
instruction. `.uai/talisman.uai` is empty by the owner's choice.

None of this is ever served to visitors. It is blocked by `.htaccess`, by the
nested `.htaccess` files in `.uai/`, `docs/` and `tests/`, by the router, and by
the nginx example above. `php tests/run.php` checks the blocking (GET and HEAD).

## Tests

```sh
php tests/run.php                   # all checks
php tests/run.php --write-manifest  # after editing memory or IOTA-1 files
node iota-1/iota1.js vectors        # IOTA-1 conformance vectors (also run by the suite when Node is installed)
php tests/run.php --live=https://justaniota.com   # is this version live in production?
```

`--live=URL` checks the deployed site instead of this folder: the footer
version must equal `app/version.php` (also with a cache-busting query), no
second copy of the site may answer from a subfolder, `/iota-1/index.json` must
match this release, and memory, code and `.zip` files must not be served. It
prints "DEPLOYED" or "NOT DEPLOYED" with a diagnosis.

The suite lints every PHP file, checks the IOTA-1 files (index digests,
registry, primer, vectors, benchmark lines), starts the built-in server,
fetches every sitemap page and every published IOTA-1 file, checks every
internal link and asset, confirms that memory, test, build and code paths are
denied, scans published text and the tool scripts for terms the Taboo
excludes, checks the footer version, and verifies the protected memory files
and `.uai/exports/manifest.json`.

## IOTA-1

The site publishes IOTA-1 (ɩ≃1) 1.0.0-alpha.2 at `/en-us/specification/iota-1/`
and its files under `/iota-1/`, including the agent test results
(`agent-test-1.json`). `iota-1/iota1.js` is the reference
implementation for browsers and Node (`node iota-1/iota1.js help`). The browser
tools load it, plus `iota-1/core-registry.json`, on pages that contain a tool.
To change the registry, vectors, primer, schema or specification pages, follow
`build/iota-1/README.md`.

An unpublished draft, 1.0.0-alpha.3.m1, sits behind a version switch in
`iota1.js` (`{ version: IOTA1.CANDIDATE }`, or `--candidate` on the command
line); without it the file behaves exactly as 1.0.0-alpha.2. m1 is a machine
code, not a human language (Taboo TABOO-03). Its primer and vectors are in
`build/iota-1/candidate/`, its TABOO-03 check and word list in
`build/iota-1/m1/` (not served). Kit r3 (`build/agent-test-kit-r3/`) tests the
earlier candidate c1; kit r4 (`build/agent-test-kit-r4/`, draft) tests m1.

## JustAnIota and UAIX.org

JustAnIota (ɩ.com) is the IOTA-1 authority record. UAIX.org is a related but
separate site that controls the UAI-1 protocol. Site copy mentions UAIX.org
only in that role (for example "UAIX.org controls UAI-1"). Keep to that rule
when editing `content/page-panels.php`, `content/search.php` and the menus.

## Versioning

The version lives in `app/version.php` as `{major}.{minor}.{revision}` and is
printed in the footer ("Site version 1.4.1"). Build a release only with:

```sh
php build/release.php --out=../releases
```

It stops unless the version is in `app/version.php`, the title line and
changelog of this README, `.uai/short-term-memory.uai` and the manifest, and
unless `php tests/run.php` passes. It writes
`JustAnIota-{major}.{minor}.{revision}.zip` with the site at the zip root,
checks the zip, and prints the deploy and verify steps. The release procedure
and the record of what is live are in `.uai/operations.uai`.

* **major**: incompatible changes to URLs, content files or deployment.
* **minor**: new pages or features, or content rewrites.
* **revision**: fixes and small copy edits.

## Changelog

### 1.7.1 — 2026-12-17

* Memory and records only; the pages, the published IOTA-1 files and the
  browser tools are unchanged. It contains all of 1.7.0, which was never
  deployed, so deploy this one.
* Project memory cleaned and reorganized before the next research reports
  arrive: statements that no longer held were corrected where they live
  (candidate c1 now exists only in kit r3's frozen copies), old per-release
  change lists were retired (this changelog and the progress log keep the
  history), and the wire-form rule (machine code, never a human language) is
  now named in the agent rules and in the human front door of the memory.
* Research batch R11 to R14 (mixed-language machine text, human-language
  detection, concept vocabulary, uncertainty transfer) is recorded as issued,
  with the report file names expected back.

### 1.7.0 — 2026-12-17

* Draft m1 (unpublished) hardened by measurement before any agent test. Its
  primer now teaches a language rotation for content words: español, русский,
  Deutsch, Türkçe, Indonesia, 한국어, polski, Nederlands, then start over; a
  word that comes back keeps its first form, and a word that is also English is
  skipped. Of four ways of choosing words compared on the same 60 test
  messages, it is the only one that passes TABOO-03 on every message with
  margin (worst share of one language 0.30, against the 1/3 limit).
* m1 still carries each test graph in fewer tokens than English carrying the
  same items: 16 to 28% fewer in o200k and 4 to 14% fewer in cl100k. Against
  English with the same terse wording it is longer in cl100k.
* The m1 word list now covers 52 concepts in fifteen languages, with a
  generated file of token costs and of the languages in which each form is a
  common word. Kit r4 compares the word-choice policies and checks that the file
  is current. Kit r4 is still held.

### 1.6.0 — 2026-12-16

* Owner directives recorded in the Totem and Taboo (appended; the protected
  text is unchanged): IOTA-1's wire form is a machine code, not a human
  language, and not readable by a person without a machine (TABOO-03). IOTA-1
  stays in alpha, working toward beta, and any part of it may still be
  rewritten.
* Unpublished draft IOTA-1 1.0.0-alpha.3.m1 replaces candidate c1 behind the
  version switch in `iota-1/iota1.js`. One item per line, led by a
  one-token sign (⇒ conclusion, • fact, ◇ premise not checked, ¬ ruled out,
  ¿ open question, → step, ✓ done, ‼ error, · note), with labels, `←bc` for
  what an item rests on, `@70` for confidence, relations as symbols, exact
  values, and content words drawn from many languages so that none supplies
  more than a third. 21 vectors, a 598-token primer, a lossless JSON form and a
  gloss for people. The published alpha.2 is unchanged; its 79 vectors pass.
* A program checks TABOO-03 (`build/iota-1/m1/taboo03.py`, using wordfreq).
  Written by hand, m1 carries each test graph in 14 to 31% fewer tokens than
  English carrying the same items (o200k; 1 to 17% in cl100k), and every
  hand-written m1 message passes the check. Whether models read and write m1
  is not tested yet.
* Kit r3 now packs from frozen copies of its files, identical to the shipped
  zip. Kit r4, which tests m1, is drafted and held until the owner ships it.
* An English-like draft (c2) was started and dropped before release.

### 1.5.0 — 2026-12-16

* IOTA-1 is re-aimed at its purpose by owner order (Totem directive, appended
  after the protected text): carrying a whole line of reasoning between agents
  more fully per token than English, with neuralese as the reference point.
  The definition of that measure (reference thought graph, recovery score,
  planted-error detection, fidelity per token, billed cost) and a decision
  rule set before any result are in `docs/long-term-memory/iota-1-overhaul.md`
  ("Reasoning transfer").
* Unpublished candidate IOTA-1 1.0.0-alpha.3.c1 in `iota-1/iota1.js`, behind a
  version switch: statement labels (`INF:c1`), `^c1` citations anywhere in the
  message, the flags `+assume` and `+out`, a confidence on any value
  (`value~80%`) and a checked `conf` range. 21 candidate vectors, a candidate
  primer of 578 tokens, and the measured token cost of each addition. The
  published alpha.2 files are unchanged and now pinned by digest in the tests;
  the 79 alpha.2 vectors still pass.
* Kit r3 (`build/agent-test-kit-r3/`, packaged as `iota1-agent-test-kit-r3.zip`):
  the reasoning-transfer test for an external agent. Three seeded reasoning
  graphs, budgets of 50, 100 and 200 tokens, five arms (alpha.2, the candidate,
  English carrying the same items, concise English, JSON) and a no-message
  control, receiver questions plus a planted-error continuation, billed cost
  with and without caching, direct API calls with no sampling parameters, and
  relay as a documented fallback. Its dry run proves that a perfect transfer
  scores 100% and an empty one 0%.
* The Agent Test Kit page describes the reasoning-transfer test as planned; no
  result is stated.
* Intake finished: the remaining neuralese reports are recorded as
  observations, and each of the 32 converter files has a disposition.

### 1.4.1 — 2026-12-16

* Memory and research only; no page changed. Twenty research reports on
  IOTA-1 (R01 to R10, answering the briefs in
  `docs/long-term-memory/research-requests/2026-12-16/`, and a second batch
  P01 to P10) are retained with digests in `docs/long-term-memory/reports/`.
* Their measurable claims were checked here. Verified: the o200k token facts
  in P03 and P09, the P08 rewrites, the Fisher tests in P04, the P05 primer
  size and the Claude platform facts. Rejected: R01's token table and R10's
  token figures. The findings, eleven proposals for alpha.3 and five open
  conflicts are in `docs/long-term-memory/iota-1-overhaul.md`; proposals for
  the next agent test are in `.uai/test-plan.uai`.

### 1.4.0 — 2026-12-16

* Published the first IOTA-1 agent-to-agent test (Claude Opus 5.5 on both
  sides, 30 conversations, run by a separate agent and re-scored here): the
  results, where the tokens went, every invalid line and all transcripts, in
  `/iota-1/agent-test-1.json` and on the Agent Test Kit page. IOTA-1 completed
  every task and kept every literal, but used 7.5% to 116.2% more tokens than
  concise English, so no task met the bar.
* Removed the claim that IOTA-1 costs about as many tokens as concise English
  from the home page, the Benchmarks page and the specification. The JSON
  saving from the benchmark stays, next to the agent test result.
* Fixed the identifier rule on the specification page and in the primer to
  match the validator: a lowercase word with at most one dot before a letter
  (`q3`, `sales_q3.csv`) reads as a code, so such identifiers need `#`.
* Primer revision 2 (same language, IOTA-1 1.0.0-alpha.2): `v=` on HI only,
  header fields only to point back to an older message, all questions and all
  answers in one message, DEF only for names used three times or more, only
  the side that opened the session ends it, and new examples.
* Added the agent test kit source in `build/agent-test-kit/` (kit r2 for the
  next test) and `build/iota-1/gen_agent_test.mjs`.
* Includes 1.3.1, which was built but not deployed.

### 1.3.1 — 2026-12-16

* Release zips are now root deploy zips: the site files sit at the top of the
  zip, with no `justaniota-site/` folder. Extracting the zip inside the web
  root is the whole deployment. Up to 1.3.0 the zip had a wrapper folder;
  extracting it in the web root created `public_html/justaniota-site/`, and
  production kept showing 1.1.1.
* New `php build/release.php`: checks that the version is recorded
  everywhere, runs the tests, writes the zip with the site at its root, reads
  it back to check the layout, and prints the deploy and verify steps.
* New `php tests/run.php --live=URL`: checks that production shows this
  version and diagnoses a subfolder deploy, a page cache, old files or OPcache,
  a missing `.htaccess` and exposed files.
* `.htaccess` and the router refuse `.zip` files, so a zip left in the web
  root cannot be downloaded.
* The build, deploy and verify procedure, with a ledger of what is live, is
  in `.uai/operations.uai`. `AGENTS.md` and the startup packet make the live
  check the first step of every session. No page content changed.

### 1.3.0 — 2026-12-16

* Published IOTA-1 (ɩ≃1) 1.0.0-alpha.2, an overhaul that keeps the standard at
  version 1: one-line messages with act words, reserved role words and exact
  typed literals; a lossless JSON form (L1) with RFC 8785 digests; English and
  Chinese glosses (L2); sessions with HI negotiation, DEF aliases and stated
  downgrades; error codes and limits. The only line marker is `ɩ1`.
* New files under `/iota-1/`: agent primer, registry core@1 (263 concepts),
  JSON Schema, 79 conformance vectors, reference implementation `iota1.js`
  with a Node command line, and a token benchmark measured with real
  tokenizers (about 64% fewer tokens than JSON, about the same as concise
  English, published as measured).
* Rewrote the specification pages and added Conformance, Benchmarks and Agent
  Test Kit. The Converter, Concept Bridge, Validator / Encoder, Registry
  Explorer and HTML Keyless Extractor now run on the reference implementation
  and registry core@1; the old demo registry and token form are gone.
* Corrected pages that still described WordPress plugins and REST endpoints;
  the home page now opens with what IOTA-1 is for.
* Added `build/iota-1/` generators and extended `tests/run.php`.

### 1.2.2 — 2026-12-16

* Restored and updated the AI memory system from the owner's older `.uai`
  memory and a UAIX Update request (long-term memory in `docs/long-term-memory/`,
  work loop on, code scope on, project type `website`). Added `AGENTS.md`,
  filled the startup, identity, world-context and maintenance records, and
  rewrote the typed records for the plain PHP site.
* `.uai/totem.uai` and `.uai/taboo.uai` again start with their original
  protected text; the owner's 2026-12-15 purpose and content-limit directives
  follow it.
* Added `tests/run.php`, the release check suite.
* Blocked `docs/`, `tests/` and `AGENTS.md` from the web (Apache, router,
  nginx example). The router now checks internal paths before any redirect.
* Renamed the tool output fields `safety_notes` to `usage_notes` and
  `public_safe` to `publishable`, and reworded the last five page strings and
  one tool description that named safety, to follow the Taboo.

### 1.2.1 — 2026-12-15

* Added the rest of the standard UAIX `.uai` file set as empty files:
  `startup-packet`, `memory-maintenance`, `identity`, `world-context`,
  `talisman`, `progress` and `short-term-memory`.

### 1.2.0 — 2026-12-15

* Added `.uai/totem.uai` (site purpose: show the benefits of compact
  non-human communication; UAIX.org is a separate site) and `.uai/taboo.uai`
  (topics the site must never cover; nothing against freedom), as instructed
  by the owner. Blocked `.uai` from web access.
* Reworded copy to follow `taboo.uai`: page text, the Validator / Encoder
  intro, the home page chip ("Unicode-native"), press copy, JSON-LD feature
  list, and two tool display strings (the registry card "Notes" label and the
  validator's public-payload error message). Tool checks are unchanged.
* Not changed yet, pending the owner's decision: the `safety_notes` and
  `public_safe` data fields in tool output (and the four lines that document
  `safety_notes`), and the "Policy and Security" and "Security Notes" pages.

### 1.1.1 — 2026-12-15

* Made the main header bar (logo, brand text, Draft pill and menu) shorter:
  129 px → 74 px on wide screens, 105 px → 73 px at 1366 px, and
  151 px → 120 px on phones. Nothing is hidden, and text sizes, colours,
  order and layout are unchanged. The bar uses less vertical padding and
  tighter line spacing in the three small brand lines, and the shield logo
  is sized to the height of the brand text instead of the window width.
  The rules are in the last block of `assets/css/style.css`.

### 1.1.0 — 2026-12-15

* Removed copy inherited from the UAIX.org theme that presented this site as
  the UAI-1 standards site. Rewrote the "How to use this page" text for every
  page and the support panels, operating tables, proof path, search lanes and
  News cards so they describe JustAnIota. UAIX.org now appears only as the
  separate site that controls UAI-1, with a link from the UAI-1 Boundary page.
* Changed the breadcrumb root from "UAIX" to "JustAnIota".
* Fixed every dead internal link. The header, footer and sidebar "Contact"
  links now go to `/contact/`, and `/about/contact-and-review/` redirects there.
  Links to UAIX-only pages and `wp-json/uaix` routes were removed or replaced.
* Replaced command samples for UAIX API routes with this site's real
  discovery files (`/sitemap.xml`, `/robots.txt`, `/site.webmanifest`).
* Renamed the "Launch kit" search lane to "Tools", and assigned every
  specification, tool and trust page to a lane.
* Added a site version in the footer and `content/redirects.php`.

### 1.0.0 — 2026-12-15

* First plain PHP conversion of the JustAnIota WordPress theme 3.187.0.
