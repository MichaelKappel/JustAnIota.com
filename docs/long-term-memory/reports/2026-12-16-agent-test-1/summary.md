# IOTA-1 agent test summary

Kit iota1-agent-test-kit/1.0.0-alpha.2-r1, IOTA-1 1.0.0-alpha.2, 30 conversations, tokenizer: o200k_base (js-tiktoken). Scored 2026-12-16T16:13:43.063Z.

## IOTA-1 vs concise English

| Pair | Task | Measure | IOTA-1 mean | English mean | Saving | Success IOTA-1 | Success English | Literals IOTA-1 | Outcome checks IOTA-1 | Meets bar |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| P1 | ci-triage | tokens | 228.8 | 212.8 | -7.5% | 1 | 1 | 1 | 1 | no |
| P1 | data-handoff | tokens | 272 | 125.8 | -116.2% | 1 | 0.6 | 1 | 1 | no |
| P1 | scheduling | tokens | 214.4 | 141.8 | -51.2% | 1 | 1 | 0.933 | 1 | no |

## Groups

| Pair | Task | Arm | Runs | Success | Outcome checks | Literals | Valid lines | Tokens mean (sd) | Messages | Ended by | Errors |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| P1 | ci-triage | english | 5 | 1 | 1 | 1 |  | 212.8 (9.7) | 4 | BYE 5 | 0 |
| P1 | ci-triage | iota | 5 | 1 | 1 | 1 | 0.781 | 228.8 (18.6) | 6.4 | BYE 5 | 0 |
| P1 | data-handoff | english | 5 | 0.6 | 0.92 | 0.943 |  | 125.8 (38.9) | 3.2 | BYE 5 | 0 |
| P1 | data-handoff | iota | 5 | 1 | 1 | 1 | 0.657 | 272 (29.7) | 7 | BYE 5 | 0 |
| P1 | scheduling | english | 5 | 1 | 1 | 1 |  | 141.8 (40.9) | 2.6 | BYE 5 | 0 |
| P1 | scheduling | iota | 5 | 1 | 1 | 0.933 | 1 | 214.4 (13.7) | 3.4 | BYE 5 | 0 |

## Invalid IOTA-1 lines

- P1__ci-triage__iota__01.json #1 (A): bad_meta — `ɩ1 REQ run test in release-2.4 REQ report result to me due 2026-12-17T17:00Z | v=1.0.0-alpha.2`
- P1__ci-triage__iota__01.json #2 (B): unknown_concept, bad_meta — `ɩ1 ACC DONE test in release-2.4 is fail n 2 INF total of test in release-2.4 is 214 INF fail is #test_checkout_total,#test_token_refresh INF fail of #test_checkout_total because (total of order is 107`
- P1__ci-triage__iota__01.json #3 (A): bad_meta — `ɩ1 REQ fix #test_token_refresh in release-2.4 REQ open pr for #test_token_refresh REQ report pr to me | v=1.0.0-alpha.2`
- P1__ci-triage__iota__01.json #4 (B): bad_meta — `ɩ1 ACC DONE fix of #test_token_refresh in release-2.4 DONE pr for #test_token_refresh is PR-1187 BYE | v=1.0.0-alpha.2`
- P1__ci-triage__iota__02.json #3 (A): unknown_concept — `ɩ1 REQ fix #test_token_refresh in release-2.4 REQ create pr in release-2.4 REQ report id of pr to me | re=b1 id=m2`
- P1__ci-triage__iota__02.json #4 (B): unknown_concept, unknown_ref — `ɩ1 ACC DONE fix #test_token_refresh in release-2.4 DONE create pr in release-2.4 INF id of pr is PR-1187 | re=m2 id=b2`
- P1__ci-triage__iota__02.json #5 (A): unknown_ref — `ɩ1 BYE | re=b2 id=m3`
- P1__data-handoff__iota__01.json #3 (A): unknown_concept — `ɩ1 DEF x.row_count "number of rows in the file" DEF x.return_rate "return rate" DEF x.top_return_reason "most common return reason" DEF x.median_refund "median refund" REQ create report of returns_nov`
- P1__data-handoff__iota__01.json #4 (B): unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_ref — `ɩ1 DONE create report of returns_nov.csv INF x.row_count is 48213 INF x.return_rate is 6.8% INF x.top_return_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report to me INF l`
- P1__data-handoff__iota__02.json #3 (A): unknown_concept — `DEF x.row_count "number of rows" DEF x.return_rate "return rate" DEF x.top_reason "top return reason" DEF x.median_refund "median refund" REQ report of returns_nov.csv with x.row_count,x.return_rate,x`
- P1__data-handoff__iota__02.json #4 (B): unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_ref — `ACC DONE report of returns_nov.csv INF x.row_count is 48213 INF x.return_rate is 6.8% INF x.top_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report is https://reports.examp`
- P1__data-handoff__iota__03.json #3 (A): unknown_concept — `ɩ1 DEF x.row_count "number of rows" DEF x.return_rate "return rate" DEF x.top_reason "top return reason" DEF x.median_refund "median refund" REQ create report of returns_nov.csv with x.row_count,x.ret`
- P1__data-handoff__iota__03.json #4 (B): unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_ref — `ACC DONE create report of returns_nov.csv INF x.row_count is 48213 INF x.return_rate is 6.8% INF x.top_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report is https://report`
- P1__data-handoff__iota__04.json #3 (A): unknown_concept — `DEF x.rows "number of rows" DEF x.return_rate "return rate" DEF x.top_reason "top return reason" DEF x.median_refund "median refund" REQ report of returns_nov.csv with x.rows,x.return_rate,x.top_reaso`
- P1__data-handoff__iota__04.json #4 (B): unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_ref — `ACC DONE report of returns_nov.csv INF x.rows is 48213 INF x.return_rate is 6.8% INF x.top_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report is https://reports.example.co`
- P1__data-handoff__iota__05.json #3 (A): unknown_concept — `DEF x.row_count "number of rows" DEF x.return_rate "share of rows that are returns" DEF x.top_reason "most frequent return reason" DEF x.median_refund "median refund amount" REQ create report of retur`
- P1__data-handoff__iota__05.json #4 (B): unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_concept, unknown_ref — `ACC DONE create report of returns_nov.csv INF x.row_count is 48213 INF x.return_rate is 6.8% INF x.top_reason is "wrong size" INF x.median_refund is 23.45eur DONE send link of report to me INF link of`
- P1__data-handoff__iota__05.json #5 (A): unknown_ref — `ɩ1 DEF x.region_breakdown "breakdown of the report figures by region" REQ add x.region_breakdown to https://reports.example.com/r/7781 REQ send link of (next version of report) to me | id=m5 re=m4`
- P1__data-handoff__iota__05.json #6 (B): unknown_concept, unknown_ref — `ACC DONE add x.region_breakdown to https://reports.example.com/r/7781 DONE send link of (next version of report) to me INF link of (next version of report) is https://reports.example.com/r/7781-v2 | r`

## Failed runs

- P1__data-handoff__english__01.json: ended by BYE; A.report_url_with_regions: got null, expected "https://reports.example.com/r/7781-v2"; B.breakdown_requested: got null, expected "region"
- P1__data-handoff__english__05.json: ended by BYE; A.report_url_with_regions: got null, expected "https://reports.example.com/r/7781-v2"; B.breakdown_requested: got null, expected "region"
