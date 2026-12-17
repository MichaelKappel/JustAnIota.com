# JustAnIota Manual Verification Checklist

Date: 2026-05-16

## Automated/Local Checks

- [x] Registry JSON parses.
- [x] Tool JavaScript parses.
- [x] Converter tests pass through `studio wp eval "require ...run-tests.php"`.
- [x] REST status endpoint returns `status: pass`.
- [x] REST convert endpoint returns `IOTA1:?REV+HREV+VALR+REL!` for the known seed phrase.

## Functional Cases

- [ ] Converter returns known seed concepts for `Request human review for the validator result before release.`
- [ ] Converter reports unresolved terms or blocks public output for an unknown phrase.
- [ ] Validator returns review/pass shape for a valid demo envelope.
- [ ] Validator warns on an unknown registry id.
- [ ] Validator rejects malformed JSON.
- [ ] Validator rejects vector/private fields such as `embedding`.
- [ ] Registry Explorer loads records and copy buttons work.
- [ ] Concept Bridge distinguishes visible token, concept id, reverse gloss, evidence, and public-safe payload.
- [ ] HTML Keyless Extractor strips `script`, `style`, comments, hidden inputs, and unsafe visible markup without executing pasted HTML.
- [ ] Public endpoints do not mutate registry records.
- [ ] Admin package reviewer rejects vector/private fields and records a review summary.
- [ ] Core pages render important content without JavaScript.

## Browser Pages

- [ ] `/tools/converter/`
- [ ] `/tools/validator/`
- [ ] `/tools/registry-explorer/`
- [ ] `/tools/concept-bridge/`
- [ ] `/tools/html-keyless-extractor/`
- [ ] `/specification/iota-1/`
- [ ] `/specification/schemas/`
- [ ] `/specification/registry/`
- [ ] `/specification/examples/`
- [ ] `/governance/policy-and-security/`

## Current Run Notes

- `php` was not available on PATH in the local shell used for this implementation pass.
- WordPress Studio CLI was available and used for PHP/WP checks.
- `studio wp eval-file` could not run the strict-types standalone test directly because WP-CLI wraps eval-file content; `studio wp eval "require ...run-tests.php"` passed.
