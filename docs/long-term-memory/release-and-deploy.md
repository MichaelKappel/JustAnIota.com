# Release and deploy

How a JustAnIota.com release reaches production and how to prove it did. The working procedure and the ledger of live versions are in `.uai/operations.uai`; this page keeps the reasons.

## The rule

A version is live only when the footer at https://justaniota.com/en-us/ shows it. Local tests, a built zip and a hand-over message say nothing about production. The live check reads production and decides:

```sh
php tests/run.php --live=https://justaniota.com
```

## Zip layout: the zip root is the web root

From 1.3.1, `php build/release.php` writes `JustAnIota-X.zip` with `index.php`, `.htaccess`, `app/`, `.uai/` and every other site file at the top of the zip, with no wrapper folder. Extracting it inside the web root, with overwrite, is the whole deployment. The script reads the zip back and refuses to finish if `index.php` or `.htaccess` is not at the root, if `.uai/` is missing, if a wrapper folder exists, or if the zipped `app/version.php` differs.

This follows the owner's order of 2026-12-16: "I expect a root deploy zip that is how all the other agents provide sites".

## Incident 2026-12-16: the release in a subfolder

- What the owner saw: "Site version 1.1.1" in the footer after deploying 1.3.0, so 1.2.0 to 1.3.0 had never been live.
- What production showed: at about 14:30 UTC the root answered with 1.1.1, and `https://justaniota.com/justaniota-site/en-us/` answered with a page whose footer said 1.3.0. Internal files under the subfolder were refused (403), so nothing leaked.
- Cause: every zip up to 1.3.0 wrapped the site in one folder, `justaniota-site/`. Extracting it in the web root created `public_html/justaniota-site/` beside the old files, and the old 1.1.1 files kept serving the domain.
- Resolution: the owner moved the files up. At about 14:33 UTC the live check passed for 1.3.0 (17 of 17 checks), and the subfolder no longer served its own files.
- Prevention: root deploy zips built only by `build/release.php`; the live check with a diagnosis for each failure; a mandatory check at the start of every session (`AGENTS.md`, `.uai/startup-packet.uai`); hand-over replies that always carry the deploy steps and the verify command.

## What the live check detects

| Signature | Meaning |
| --- | --- |
| A real static file (`assets/css/style.css`) is served under `/justaniota-site/`, `/JustAnIota-X/` or `/site/` | A second copy of the site sits in a subfolder: the zip was extracted into a folder |
| Plain request old, cache-busted request (`?jai-live-check=time`) new | A page cache or CDN serves old HTML |
| Old version everywhere and no copy found | The upload went elsewhere, files were not overwritten, or OPcache serves old compiled files |
| No footer, `/en-us/` 404 or 500 | `.htaccess` is missing, mod_rewrite is off, or PHP fails |
| `.uai/`, `AGENTS.md`, `README.md` or a `.zip` served | `.htaccess` is missing or ignored, or a zip was left in the web root |
| Production newer than the working copy | The working copy is out of date |

A copy in a subfolder is found by a static file, not by its pages: with `RewriteBase /` its page requests can be answered by the root app, which shows the root's footer. The check was run on 2026-12-16 against a local Apache set up as a subfolder deploy, as a deploy without `.htaccess` and as a correct deploy, and against production.

## Hosting facts observed

- Response headers on 2026-12-16: `server: LiteSpeed`, PHP 8.2.36, no page-cache header.
- Agent sessions could reach the site over HTTPS from the shell (curl, PHP) through the session proxy, while the WebFetch tool refused composed URLs. The live check runs from the shell.

## Still open

The Totem's release-truth requirement (`site-release-truth-v1`): an `/updates/` page, release dates, last-published UTC time and `/.well-known/` release records. Until they exist, the live check and the ledger in `.uai/operations.uai` are the publication record.
