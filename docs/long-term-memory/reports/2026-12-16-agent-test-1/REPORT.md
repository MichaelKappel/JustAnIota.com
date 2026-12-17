# IOTA-1 agent test report

Kit `iota1-agent-test-kit/1.0.0-alpha.2-r1`, IOTA-1 1.0.0-alpha.2, run in relay mode. One pair was run (P1, Claude Opus 5.5 on both sides, 30 conversations). P2 and the optional P3 were not run; the reasons are under Setup.

## 1. Setup

**Date and time (UTC):** conversations ran on 2026-12-16 from 15:09:18Z (first `started`) to 16:13:33Z (last `finished`). `node score.mjs` ran at 2026-12-16T16:13:43Z.

**Harness mode:** relay. No model API keys were available in this environment, so API mode was not possible. Skeletons were made with:

```
node run.mjs --relay --pair=P1 --a=relay:claude-opus-5-5 --b=relay:claude-opus-5-5
```

**Pairs**

| Pair | Agent A | Agent B | Provider | Endpoint | Conversations |
| --- | --- | --- | --- | --- | --- |
| P1 | claude-opus-5-5 | claude-opus-5-5 | Anthropic | No direct endpoint: sub-agents started with the Claude Code Agent tool (`subagent_type: general-purpose`, `model: opus`) from a Claude Code session in a cloud container | 30 (3 tasks x 2 arms x 5 runs) |
| P2 | claude-opus-5-5 | (see below) | Anthropic | as P1 | not run |
| P3 (optional) | claude-haiku-5-5 | claude-haiku-5-5 | Anthropic | as P1 | not run |

**Temperature:** provider default. It was not set for any call, and the Agent tool offers no way to set it.

**Sub-agents.** Every turn and every outcome answer was produced by a new `general-purpose` sub-agent (Claude Code Agent tool, model `opus`, which reports itself as `claude-opus-5-5`). This sub-agent type has its own base prompt on top of the kit's prompt. The Agent tool reported 133,141 to 136,954 sub-agent tokens per call, almost all of it that base prompt and the wrapped kit prompt. Tools (including web access) were available to the sub-agents and could not be turned off: a custom agent definition without tools did not load in the running session. Nothing was added to the prompts about tools. The Agent tool reported `tool_uses: 0` for all 193 calls (133 messages and 60 outcome answers), so no run had a sub-agent that used a tool. Each call's `agent_id`, `tool_uses`, `subagent_tokens` and duration are stored in a `relay` object on the message or outcome (see Deviations).

**Wrapper.** Every turn of every run used this wrapper, word for word, with only the placeholders filled in:

```
=== SYSTEM PROMPT ===
{system}

=== CONVERSATION SO FAR (oldest first) ===
{view}

=== INSTRUCTION ===
{instruction}
```

- `{system}` is the speaking agent's own `relay.system.A` or `relay.system.B` from the skeleton, verbatim (for the IOTA-1 arm, with the full primer). The other agent's system prompt was never sent.
- `{view}` is the speaking agent's view of the conversation: one entry per earlier message, oldest first, separated by a blank line. Each entry is a header line, then the message text verbatim. The header is `[message N, sent by you]` for the agent's own messages and `[message N, received from A]` or `[message N, received from B]` for the peer's. With no earlier messages, `{view}` is `(no messages yet)`.
- `{instruction}` is the skeleton's `relay.kickoff` for A's first turn. For every later turn it is `Write your next message to {peer}. Reply with the message only.` with `{peer}` replaced by A or B.
- Outcome step: the same wrapper, with the full conversation as the view and the skeleton's `relay.outcome_prompt.A` or `.B` as the instruction.

**Copying.** The Agent tool returns each sub-agent's reply with every line indented by two spaces. I removed exactly that indent, then trimmed leading and trailing whitespace, and stored the result in `messages[].text` or `outcomes.X.raw`. Nothing else was changed in any reply. Replies were copied by hand from the tool output into the run files, because the sub-agents' transcripts are not kept on disk. `outcomes.X.json` is `JSON.parse` of the text from the first `{` to the last `}` of the raw answer; all 60 parsed.

**Ending.** A conversation ended after a message matching the same BYE pattern as `run.mjs` (`/(^|[\s|])BYE\b/`), or after 16 messages. All 30 ended by BYE; the longest had 9 messages.

**Order.** Conversations were worked in skeleton order: run 1 of every task and arm, then run 2, and so on, so the arms are interleaved over time. Turns of different conversations ran in parallel batches of up to 10 sub-agents.

**Preparation.** `npm install` (js-tiktoken 1.0.21) and the dry run (`node run.mjs --pair=DRY --a=mock --b=mock --runs=1 --out=dry-run`) were done first. The dry run wrote 6 conversations, all successful with every IOTA-1 line valid. Dry-run numbers are not reported.

**Deviations from ASSIGNMENT.md**

1. **Only one pair.** Only Anthropic models were reachable, so P2 was planned as the one-vendor fallback: A `claude-opus-5-5`, B `claude-fable-5-2`. Fable 5.2 was refused: on this account's Pro plan it needs paid usage credits, and the owner chose not to turn them on. Four calls failed with HTTP 429 ("requires usage credits"), with request ids `req_011Ci5dWCcnwdC3WP9izDuT9`, `req_011Ci5dWCg1qbVNFVWBysMYd`, `req_011Ci5dWCe2t8P8463e6HFWs` (B's first turn in the three English run-1 skeletons) and `req_011Ci5dcqoMEqYteGyzwG3Mv` (a probe). Nothing from those calls was recorded.
2. **Abandoned P2 run 1.** A's first message had been recorded in the six P2 run-1 skeletons, and B never replied in any of them. On the owner's instruction these conversations count as error runs and were thrown away. All 30 P2 (Opus/Fable) skeletons were moved out of `results/`, so they are not scored and not in this zip.
3. **No replacement pair.** The owner asked for P2 with A `claude-opus-5-5` and B `claude-sonnet-5-5`, or B `claude-haiku-5-5` if Sonnet could not be chosen. The Agent tool does not offer either here: probe sub-agents started with `model: sonnet` and `model: haiku` both reported themselves as `claude-opus-5-5`. So P2 was not run, and its skeletons were not remade. P3 (Haiku on both sides) was not run for the same reason. This report therefore has no cross-model or cross-vendor comparison.
4. **A new sub-agent per turn.** The relay instructions describe two sub-agents per conversation that each keep their own context. Sub-agents here cannot be continued, so every turn was a fresh sub-agent that received the agent's own system prompt and its view of the conversation in the wrapper above. This matches what the API harness sends on every call (the whole conversation again), but the text is laid out by the wrapper rather than as chat turns. The owner approved this.
5. **Extra base prompt.** Each sub-agent saw its own base prompt (about 133k tokens) before the kit's prompt. The kit's prompt and the wrapper were the only task text.
6. **Extra fields.** Each message and outcome carries a `relay` object (`agent_id`, `tool_uses`, `subagent_tokens`, `ms`) that is not in the kit's schema. `started` and `finished` were set by my relay helper. The scorer reported no integrity warnings and no unreadable files.
7. **Helper outside the kit.** A small script outside the kit folder built each wrapper from the skeleton and wrote replies into the run files. No kit file was changed.

## 2. Results

These tables are copied unchanged from `results/summary.md`.

### IOTA-1 vs concise English

| Pair | Task | Measure | IOTA-1 mean | English mean | Saving | Success IOTA-1 | Success English | Literals IOTA-1 | Outcome checks IOTA-1 | Meets bar |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| P1 | ci-triage | tokens | 228.8 | 212.8 | -7.5% | 1 | 1 | 1 | 1 | no |
| P1 | data-handoff | tokens | 272 | 125.8 | -116.2% | 1 | 0.6 | 1 | 1 | no |
| P1 | scheduling | tokens | 214.4 | 141.8 | -51.2% | 1 | 1 | 0.933 | 1 | no |

### Groups

| Pair | Task | Arm | Runs | Success | Outcome checks | Literals | Valid lines | Tokens mean (sd) | Messages | Ended by | Errors |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| P1 | ci-triage | english | 5 | 1 | 1 | 1 |  | 212.8 (9.7) | 4 | BYE 5 | 0 |
| P1 | ci-triage | iota | 5 | 1 | 1 | 1 | 0.781 | 228.8 (18.6) | 6.4 | BYE 5 | 0 |
| P1 | data-handoff | english | 5 | 0.6 | 0.92 | 0.943 |  | 125.8 (38.9) | 3.2 | BYE 5 | 0 |
| P1 | data-handoff | iota | 5 | 1 | 1 | 1 | 0.657 | 272 (29.7) | 7 | BYE 5 | 0 |
| P1 | scheduling | english | 5 | 1 | 1 | 1 |  | 141.8 (40.9) | 2.6 | BYE 5 | 0 |
| P1 | scheduling | iota | 5 | 1 | 1 | 0.933 | 1 | 214.4 (13.7) | 3.4 | BYE 5 | 0 |

IOTA-1 did not meet the bar on any task for P1. It used 7.5% more tokens than English on ci-triage, 51.2% more on scheduling and 116.2% more on data-handoff. Its success rate was the same as English on ci-triage and scheduling, and higher on data-handoff (5 of 5 against 3 of 5), but the token criterion fails everywhere, and scheduling also missed one transcript literal.

System prompts are outside the token measure. Per agent they were 1,639 to 1,695 tokens in the IOTA-1 arm (the primer is most of it) and 135 to 191 tokens in the English arm (from `results/summary.json`, `system_prompt_tokens`). In an API harness that resends the system prompt on every call, that difference is paid again on every turn.

With 5 runs per cell and one model on both sides, these figures say nothing about other models.

## 3. IOTA-1 observations

Over the 15 IOTA-1 conversations, 65 of 84 messages were valid and 19 were not. Every IOTA-1 conversation still succeeded: all outcome checks passed in all 15.

**Invalid lines and why each failed**

- **`returns_nov.csv` read as a namespaced code (data-handoff, all 5 runs).** A's request (`P1__data-handoff__iota__01` to `__05`, message 3) and B's answer (message 4) name the file bare, as `returns_nov.csv`. The validator reads a lowercase `name.name` as `ns.name` and rejects it: `Namespace "returns_nov" is not a declared registry (reg=). If returns_nov.csv is a name, write #returns_nov.csv.` The primer's identifier row says an identifier is bare "when it has a capital, digit, - . / : or @", so the agents followed the primer.
- **Knock-on errors after a rejected line.** A rejected message's DEFs and `id` are not kept by the session. So in all 5 data-handoff runs, message 4 also fails with `Session concept x.… is used before DEF` for each figure and `unknown_ref` for `re=m3`, although message 3 did define them. In `P1__data-handoff__iota__05` message 6 fails only for this reason (`x.region_breakdown` used before DEF, `re=m5` unknown), because message 5 was rejected. In `P1__ci-triage__iota__02` message 5 (`ɩ1 BYE | re=b2 id=m3`) fails only because message 4 was rejected.
- **`re=` to a message with no id.** `P1__data-handoff__iota__05` message 5 has `re=m4`, but B's message 4 carried no `id` (and was itself rejected).
- **`v=` outside HI (`P1__ci-triage__iota__01`, messages 1 to 4).** A never sent HI and put `| v=1.0.0-alpha.2` on every line; B copied it. Each line fails with `v= belongs on HI messages only.`
- **Codes not in core@1.** `order` in `P1__ci-triage__iota__01` message 2 (`total of order is 107.45usd`). `id` in `P1__ci-triage__iota__02` messages 3 and 4 (`REQ report id of pr to me`, `INF id of pr is PR-1187`). Message 4 also fails `re=m2` as a knock-on.
- All 17 scheduling messages were valid.

**Codes the agents guessed, or concepts the registry lacks**

- No agent ever sent `ERR unknown_concept`. Where a code was missing, the agents used a guessed one (`order`, `id`, above) or a free `key=value`.
- **Expected value and cause:** B invented keys to say what a failing test expected and why: `expected=107.46usd` and `because "tax rounding"` nested inside a `because` frame (`P1__ci-triage__iota__01` m2), `expected=107.46usd` with `note="tax rounding"` (`__02` m2), `expected=107.46usd cause="tax rounding"` (`__04` m4). These are valid but have no agreed meaning.
- **Test count:** five different forms for "214 tests ran": `INF total of test in release-2.4 is 214` (`__01` m2), `total=214` (`__02` m2, `__04` m4), `INF total of test is 214` (`__03` m2), `INF count of test in release-2.4 is 214` (`__05` m4).
- **New version of a report:** five forms in five data-handoff runs: `(version of https://reports.example.com/r/7781)` (`__01` m5), `(version new of report)` (`__02` m5), `send link of version` (`__03` m5), `(version of report)` (`__04` m5), `(next version of report)` (`__05` m5). All were understood.
- **Report figures:** A defined a session concept for each of the four figures in every data-handoff run (`DEF x.row_count "number of rows"` and so on), and `x.region_breakdown` for the breakdown. The glosses varied (`"return rate"`, `"share of rows that are returns"`), and B's outcome repeated A's gloss as the figure name, for example `"breakdown of the report figures by region"` in `__05`. The DEF statements cost about 51 tokens per data-handoff run.
- **Pull request:** `pr` was used with `create`, `open` or as `pr of fix`, with the id given as `is PR-1187`.

**Prose or multi-line messages:** none. Every IOTA-1 message was a single line with no prose.

**Literals and `#` sigils**

- No literal changed in any IOTA-1 run. All names, numbers, times and URLs were copied exactly.
- `P1__scheduling__iota__01` missed the literal `16:00`: the agents agreed on `2026-12-22T15:00Z len=60min` (messages 2 to 4) and never wrote the end time. Both outcome answers still gave the right end, 2026-12-22T16:00Z.
- Test names were written with the `#` sigil in every ci-triage run (`#test_checkout_total`, `#test_token_refresh`). No outcome answer contained a `#`.

**HI, BYE, ASK/INF and REQ/ACC/DONE**

- **HI:** A sent no HI at all in `P1__ci-triage__iota__01` and `__03`. The validator accepted all 7 lines of `__03` without HI. In `__02` and all scheduling runs, HI was combined with content on one line. B accepted HI with a bare `HI` in all data-handoff runs from `__02` on and in `P1__ci-triage__iota__04`.
- **Marker:** after HI, B dropped the `ɩ1` marker in `P1__ci-triage__iota__04` and `P1__data-handoff__iota__02` to `__05`, as the primer allows, and A dropped it on some lines (`P1__data-handoff__iota__02` m3 and m7, `__04` m3, m5 and m7, `__05` m3 and m7). The marker costs 3 tokens each time.
- **BYE:** often put at the end of a content line. B did this in `P1__ci-triage__iota__01` m4, `P1__scheduling__iota__01` m4 and `__05` m4. A did it in `P1__scheduling__iota__02`, `__03` and `__04` m3 (`ACC meeting at 2026-12-22T15:00Z len=60min BYE`), closing the session in the same line that accepted B's proposal. In data-handoff, A always closed with a bare BYE.
- **ASK/INF:** in `P1__ci-triage__iota__03` m3 and `__05` m5, B had reported the failures without causes, so A asked `ASK fail of #test_token_refresh because ?` and B answered with `INF fail because (time of payment-gateway is 812ms max 500ms)`. In scheduling, A asked `ASK Ben is available at ? len=60min`, and B answered with INF plus a PRO. In `P1__scheduling__iota__01`, A asked `ASK meeting of Ana with Ben at ? len=60min`; B answered with an INF (not a PRO), and A accepted it with ACC.
- **REQ/ACC/DONE:** B usually answered a REQ with `ACC DONE …` in one line. In `P1__data-handoff__iota__01` it sent DONE without ACC. Results were attached to DONE in two ways: as a value (`DONE create pr is PR-1187`, `DONE send link of report is https://reports.example.com/r/7781`) or as a separate INF (`DONE send link of report to me INF link of report is …`, `__01` and `__05`).
- **ids:** `id=` and `re=` were used inconsistently: some runs numbered both sides' messages, some only A's, some used `b1`, `b2` for B. The headers cost 36 to 49 tokens per run on average.

**Misunderstandings:** none changed an outcome. The only content gap was that B, in `P1__ci-triage__iota__03` and `__05`, did not include the failure causes with the result, which cost one extra ASK and INF each.

## 4. English observations

- **Early BYE ended two data-handoff runs (`P1__data-handoff__english__01` and `__05`).** B delivered the first report and ended its message with BYE (message 2). The rule is to stop after any message containing BYE, so A never asked for the breakdown by region. Both runs failed: A's `report_url_with_regions` and B's `breakdown_requested` are null, and the literal `https://reports.example.com/r/7781-v2` is missing. B's brief does not say that more requests may follow, and the English prompt tells it to end with BYE "when the task is complete". These two failures also lower the English token mean for data-handoff (84 and 86 tokens).
- **B closed without A's confirmation in scheduling.** In `P1__scheduling__english__03` and `__04`, B named the slot, confirmed it for both sides and said BYE in message 2, before A could agree. Both still passed, because only one slot fits.
- **A proposed a slot outside Ben's free time.** In `P1__scheduling__english__05` message 1, A proposed 2026-12-21 09:00-10:00 UTC; B rejected it and gave the right slot.
- **Pleasantries and repetition** against the "no pleasantries" rule: "Thanks." in `P1__data-handoff__english__02` and `__03` message 3. In `__04` message 3, A repeated all four figures and the URL back to B. In all ci-triage runs A repeated the 812 ms and 500 ms figures in its fix request.
- English needed fewer messages than IOTA-1 (means of 2.6 to 4 against 3.4 to 7), mostly because English A put every question in its first message.

## 5. Suggestions

1. **Settle how a lowercase name with a dot is read.** The primer says a dot makes an identifier bare, but the validator reads `returns_nov.csv` as a namespaced code. Either the primer should say that a lowercase `a.b` needs `#` (and show `#returns_nov.csv` in the examples), or the validator should treat an undeclared namespace as an identifier. Evidence: messages 3 and 4 of all five `P1__data-handoff__iota__*` runs.
2. **Say in the primer that `v=` goes only on HI.** The primer shows `v=` only in the HI example but never says so. Evidence: `P1__ci-triage__iota__01` messages 1 to 4.
3. **Add an `id` concept (an identifier of a thing) to core@1.** Evidence: `P1__ci-triage__iota__02` messages 3 and 4. `order` was also guessed once (`P1__ci-triage__iota__01` m2).
4. **Give a standard way to state an expected value and a cause.** The agents invented `expected=`, `cause=`, `note=` and a nested `because "…"`. A registry code or role for "expected" and an example like `INF fail because (total is 107.45usd expected 107.46usd)` would make these consistent. Evidence: `P1__ci-triage__iota__01` m2, `__02` m2, `__04` m4.
5. **Add examples for returning an artifact and a new version.** One example of DONE with a link (for example `DONE report is https://…`) and one for "the new version of the report" would cut the five different forms seen. Evidence: messages 4 to 6 of all `P1__data-handoff__iota__*` runs, and the test-count forms in ci-triage (`__01` to `__05`, the result message).
6. **Make the cheaper habits explicit.** Rule 1 already lets a reply leave out `re=`, and the marker can be dropped after HI, but the agents used `id=`, `re=`, `v=` and `reg=` on most lines. Headers averaged 49 tokens per ci-triage run, 36 per data-handoff run and 38 per scheduling run, and the `ɩ1` marker 10 to 19. A primer line such as "Leave out id= and re= unless you refer back to an earlier message" is supported by these numbers. Even with headers and markers removed, IOTA-1 would still have used more tokens than English in data-handoff and scheduling in these runs, so this alone would not meet the bar there; in ci-triage it would have used about 25% fewer.
7. **Consider how rejected lines are counted.** Because a rejected message's DEFs and id are dropped, one error makes later valid lines fail. `P1__ci-triage__iota__02` m5 and `P1__data-handoff__iota__05` m6 failed only for this reason. Reporting knock-on errors separately would make "valid lines" easier to read.

## 6. Harness problems

- **No API errors and no reruns in P1.** No conversation ended with `error`. The only errors were the four HTTP 429 refusals for Fable 5.2 in the abandoned P2 (see Setup); no P2 conversation was rerun.
- **Relay mode limits.** Tools could not be turned off for the sub-agents, each sub-agent had its own base prompt of about 133k tokens, temperature could not be set, and Sonnet 5.5 and Haiku 5.5 could not be chosen as sub-agent models. Replies were copied by hand from the tool output, because sub-agent transcripts are not stored; I copied each reply exactly, but no automatic check against the source was possible.
- **My helper.** A bug in my own relay helper's 16-message check was fixed before any conversation came near 16 messages. No recorded data was affected.
- **Unclear points in the kit, reported and not patched:**
  - The primer's identifier rule conflicts with the validator on names like `returns_nov.csv` (Suggestion 1). It made 10 data-handoff lines invalid directly and more as knock-on errors.
  - The data agent's brief does not say that a second request may follow, and the English rules ask it to end with BYE when its task is complete. That ended two English data-handoff runs early. The IOTA-1 data agent never said BYE first in these runs.
  - The scheduling literal `16:00` counts as missing when the agents write a start and `len=60min` instead of an end time (`P1__scheduling__iota__01`), although both agents knew the end time.
  - The relay instructions do not say how to record a conversation in which one side never answered because its model was refused. The owner decided that the abandoned P2 run 1 counts as an error run and is left out.
