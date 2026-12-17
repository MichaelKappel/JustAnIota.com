# Research brief R01: Tokenizer cost of message constructs

You are an independent research agent. Carry out the task below and return one report file. You do not need access to anything else: the background section tells you everything about the project.

## Background: all you need to know about the project

JustAnIota.com publishes IOTA-1 (written ɩ≃1), an alpha draft of a compact, exact message format for AI agents that hand work to each other and to programs. It is at version 1.0.0-alpha.2 and may change in any way before 1.0.0.

- One message is one line. Examples:
  - `ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z`
  - `DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh`
  - `INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)`
- A line is a sequence of statements. Each statement starts with one of 13 act words (HI ASK REQ INF PRO ACC REJ ACK DONE ERR CAN DEF BYE), then a head, an optional object, role-value pairs that use 25 reserved role words (of is by to from in at with via as for about if because before after due eta n max min per prog pri conf), key=value pairs and +flags. An optional header follows ` | ` (id= re= v= reg= and others). The marker `ɩ1` (U+0269 then the digit 1) starts a line and may be left out after a session is opened with HI.
- Values are lowercase codes from a registry of 263 concepts (run, test, fail, report, meeting, ...), identifiers (`release-2.4`, `PR-1187`, with `#` in front when the word could be read as a code, as in `#test_token_refresh`), quoted text, numbers, quantities (`812ms`, `6.8%`, `23.45eur`), ISO dates and times, and ranges (`a..b`).
- Every line has a lossless JSON form and parses deterministically without a model. Agents learn the format from a primer of about 1,700 tokens placed in their instructions.

What has been measured so far:

- A hand-written benchmark of 25 messages: IOTA-1 lines used 64% fewer tokens than the same messages as minified JSON, and about as many as concise English.
- The first agent-to-agent test (2026-12-16): Claude Opus 5.5 talked to itself on 3 tasks, 5 conversations per task in IOTA-1 and 5 in concise English, counting o200k_base tokens of the messages only. IOTA-1 completed 15 of 15 tasks and changed no literal; English completed 13 of 15 (both failures came from the test setup). But IOTA-1 used more tokens than English on every task: 228.8 against 212.8 (CI triage, 7.5% more), 272 against 125.8 (data handoff, 116% more) and 214.4 against 141.8 (scheduling, 51% more).
- Measured causes: optional header fields and the marker on most lines (30 to 36% of IOTA-1 tokens); definitions of names used only once; ISO date-times (11 tokens each, 53% of the IOTA-1 tokens in scheduling); and asking one thing per message (3.4 to 7 messages per IOTA-1 conversation against 2.6 to 4 in English). 19 of 84 IOTA-1 lines were invalid, mostly because the primer stated one rule wrongly.

The goal: make compact machine-to-machine messaging measurably better than its alternatives (concise English and JSON) on tokens, task success and exactness, and find where it wins clearly.

## Your task

Measure how many tokens each candidate construct of a compact agent message format costs in the tokenizers of widely used language models, and recommend the cheapest unambiguous spelling for each part of a line. This is a measurement task: write and run code.

### Tokenizers

Use as many as you can run, at least five: OpenAI o200k_base and cl100k_base (tiktoken or js-tiktoken); Llama 3.x; Qwen2.5 or Qwen3; Gemma 2 or 3; a current Mistral tokenizer; DeepSeek-V3. Use the official tokenizer files (for example from Hugging Face; an ungated mirror is fine if the vocabulary is identical, and say which you used). For Anthropic Claude models use the official token-counting API if you have access; otherwise write "not measured". Name every tokenizer with its version or file hash.

### What to measure

Count each string below twice: at the start of a line, and after a single space (many tokenizers differ).

- Line markers: `ɩ1 ` · `ɩ1` · `i1 ` · `@1 ` · `~ ` · `» ` · `>> `
- Acts: `REQ` `INF` `ASK` `DONE` `ACC` `REJ` `PRO` `BYE` `DEF` · lowercase `req` `inf` `ask` `done` · `Req` · `R:` · `?:`
- Separators: ` | ` · ` ; ` · `; ` · `,` · ` . `
- Headers: ` | id=m3 re=b2` · ` | v=1.0.0-alpha.2 reg=core@1` · ` #m3` · ` ^b2`
- Identifiers: `release-2.4` · `PR-1187` · `test_token_refresh` · `#test_token_refresh` · `returns_nov.csv` · `#returns_nov.csv` · `payment-gateway` · `https://reports.example.com/r/7781`
- Numbers and quantities: `214` · `48213` · `48,213` · `812ms` · `812 ms` · `6.8%` · `23.45eur` · `23.45 EUR` · `60min` · `60 minutes`
- Dates and times: `2026-12-22T15:00Z` · `2026-12-22 15:00 UTC` · `2026-12-22T15:00` · `12-22T15:00Z` · `12-22 15:00` · `Dec 22 15:00 UTC` · `22T15Z` · `15:00Z` · `15:00` · `1500Z` · `15h`
- Ranges: `2026-12-21T09:00Z..12:00Z` · `2026-12-21 09:00-12:00` · `12-21T09:00..12:00` · `09:00..12:00` · `9-12`
- Role words with spaces: ` of ` · ` is ` · ` because ` · ` due ` · ` max ` · ` n `
- Other: `(time of payment-gateway is 812ms max 500ms)` · `len=60min` · `+urgent` · `$j` · `^m3` · `"wrong size"`

Then count these whole messages in both forms:

| # | Concise English | IOTA-1 line |
| --- | --- | --- |
| 1 | Run the test suite on branch release-2.4 and report failures by 17:00 UTC. | `ɩ1 REQ run test in release-2.4 REQ report fail to me due 17:00Z` |
| 2 | 214 tests ran on release-2.4; 2 failed: test_checkout_total and test_token_refresh. | `DONE test in release-2.4 n 214 INF fail is #test_checkout_total,#test_token_refresh` |
| 3 | test_token_refresh fails because payment-gateway responds in 812 ms; the limit is 500 ms. | `INF fail of #test_token_refresh because (time of payment-gateway is 812ms max 500ms)` |
| 6 | Ana is free 2026-12-22 14:00-17:00 UTC. When is Ben free for 60 minutes? | `INF Ana is available at 2026-12-22T14:00Z..17:00Z ASK Ben is available at ? len=60min` |
| 7 | Ben can meet 2026-12-22 15:00-16:00 UTC. | `PRO meeting at 2026-12-22T15:00Z..16:00Z` |
| 9 | The report on returns_nov.csv is at https://reports.example.com/r/7781: 48213 rows, return rate 6.8%. | `DONE report of #returns_nov.csv is https://reports.example.com/r/7781 INF "rows" is 48213 INF rate is 6.8%` |

### Analysis

- A table of counts per string and tokenizer, and the same data as CSV.
- Which spellings are one token in most tokenizers.
- For each slot (line marker, act names, statement separator, header separator, identifier sigil, date-time, time range, quantity): the cheapest unambiguous form, and how many tokens it would save on messages 6 and 7.
- A simple cost model that predicts the tokens of an IOTA-1 line from its parts, with its error on the messages above.

## Rules

- Work on your own. This brief is all the context you get; do not wait for more.
- Use primary sources: papers, official documentation, source code and your own measurements. Give a URL and the access date for every source.
- Mark every claim as **measured** (by you or by a source, with the number), **reported** (a claim you could not check) or **inference** (your own reasoning).
- Never invent a source, title, number or quote. If you cannot find or measure something, say so plainly. Where this brief names a paper or product, check that it exists before you rely on it.
- Prefer sources from 2023 to 2026, and say when something may be out of date.
- Stay on effectiveness and efficiency. Leave out policy, ethics and governance.
- Length: 2,500 to 6,000 words, plus tables and appendices.

## Deliverable

One Markdown file named `JAI-R01-report-tokenizer-costs.md`, with these sections:

1. **Summary**: at most 200 words, including the three most useful numbers.
2. **Findings**.
3. **Evidence table**: claim, number, source, and whether it is measured, reported or inference.
4. **Recommendations for IOTA-1**, ranked by expected effect on tokens, task success and exactness. For each one: the evidence behind it, the expected effect, and how to test it.
5. **What would change these recommendations**.
6. **Sources**, with URLs and access dates.
- Appendix A: all counts as CSV.
- Appendix B: the code you ran.

Give the file to the person who gave you this brief. Include nothing else.
