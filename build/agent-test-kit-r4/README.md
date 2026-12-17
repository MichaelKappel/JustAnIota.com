# IOTA-1 reasoning-transfer kit r4 (DRAFT source)

Source of `iota1-agent-test-kit-r4-draft.zip`. The test is the one defined in `docs/long-term-memory/iota-1-overhaul.md` (section "Reasoning transfer"), with the arm `alpha3c` replaced by `m1`, the unpublished machine-code draft 1.0.0-alpha.3.m1 (Totem "IOTA-1 Wire Form", Taboo TABOO-03). Held: do not hand it to anyone until the owner says to ship it. Never served (`build/` is denied).

Package it from the site root. The script copies the published alpha.2 files, the site's `iota1.js` (draft m1 behind the version switch), the m1 primer and vectors from `build/iota-1/candidate/`, and `build/iota-1/m1/` (lexicon and TABOO-03 check); installs `js-tiktoken`; runs `npm run dry`, `node measure.mjs --check --taboo03` and the m1 vectors; and zips:

```sh
sh build/agent-test-kit-r4/pack.sh /tmp/kit-r4
```

`node measure.mjs` prints the token tables (o200k and cl100k, seeds 1 to 20), the cost of the m1 signs and lexicon forms, the ablations and the TABOO-03 shares recorded in the overhaul plan.

The graphs, prompts and scorer are those of kit r3 with three additions: hand-written `m1` and `et` (terse English with the same wording) renderings, `c1` measured for tokens only, and the delivered m1 messages written out for the TABOO-03 check.

## Versions

- r4-draft (2026-12-16): first draft, for IOTA-1 1.0.0-alpha.3.m1. Not shipped.
