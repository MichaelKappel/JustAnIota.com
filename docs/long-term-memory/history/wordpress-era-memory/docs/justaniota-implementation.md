# JustAnIota IOTA-1 WordPress Implementation

This site is the public WordPress authority, demo, and tooling surface for IOTA-1 compact AI-message workflows. It publishes inspectable registry-backed tools and documentation. It does not host the private Protocol5 semantic engine.

## Boundary

- JustAnIota.com publishes public IOTA-1 pages, schemas, fixtures, seed registry records, browser tools, and REST demo endpoints.
- UAIX.org controls UAI-1 authority.
- Protocol5 private .NET, SQL Server, LM Studio, vectors, private embeddings, and private semantic corpora stay outside WordPress.
- Unicode / ISO 10646 characters are a transport substrate. Meaning comes from registry records, schemas, examples, canonicalization, validation evidence, source governance, and traceable mappings.

## Public Seed Registry

The current public seed registry lives at:

`wp-content/plugins/justaniota-iota1-converter/data/public-seed-registry.json`

Each record should include `id`, `stable_id`, `label`, `short_description`, `canonical_phrase`, `visible_token`, `normalization_form`, `locale`, `direction`, `source_governance_label`, `status`, `version`, `created`, `updated`, `evidence_notes`, `safety_notes`, `reverse_gloss`, and optional `examples`.

Do not add vectors, embeddings, raw private corpora, SQL connection details, LM Studio details, hidden bilingual tables, secret dictionaries, or private semantic corpora.

## REST Routes

Current public routes:

- `GET /wp-json/justaniota/v1/status`
- `GET /wp-json/justaniota/v1/registry`
- `GET /wp-json/justaniota/v1/registry/{id}`
- `POST /wp-json/justaniota/v1/convert`
- `POST /wp-json/justaniota/v1/validate`
- `POST /wp-json/justaniota/v1/resolve`
- `GET /wp-json/justaniota/v1/examples`

Legacy `/wp-json/justaniota/v1/iota1/*` routes remain for compatibility.

## Public Package Format

Admin package review expects:

- `manifest.json` with `schema_version: "iota-1-public-registry-package.v1"`.
- Records as JSON array or NDJSON/JSONL.
- Public-safe record fields only.

The admin reviewer logs a summary and rejects private/vector-shaped fields. It does not mutate the live registry in this implementation pass.

## Adding Seed Records

1. Edit `public-seed-registry.json`.
2. Use `status: "public-demo"` for demo records unless a future governance process marks a record authoritative.
3. Add examples that show source phrase and compact candidate.
4. Keep evidence and safety notes clear.
5. Validate JSON and run the converter tests.

## Local Verification

Preferred checks:

```powershell
studio wp eval-file wp-content/plugins/justaniota-iota1-converter/tests/run-tests.php
node -e "JSON.parse(require('fs').readFileSync('wp-content/plugins/justaniota-iota1-converter/data/public-seed-registry.json','utf8')); console.log('registry json ok')"
node -e "new Function(require('fs').readFileSync('wp-content/themes/iota-authority-theme/assets/js/justaniota-tools.js','utf8')); console.log('tool js syntax ok')"
studio wp rewrite flush
```

If `php` is on PATH, the standalone plugin tests can also run directly:

```powershell
php wp-content/plugins/justaniota-iota1-converter/tests/run-tests.php
```

## Deployment Notes

The converter plugin is loaded by `wp-content/mu-plugins/justaniota-iota1-converter-loader.php`. After deploying content-page changes, load the site once as WordPress so the theme content override version can seed or refresh pages. Flush permalinks if new routes or pages do not resolve.
