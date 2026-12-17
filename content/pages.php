<?php
/**
 * Page records for the JustAnIota site.
 *
 * Ported from justaniota_active_content_records() in the WordPress theme
 * (inc/justaniota-content-overrides.php). Each key is the public path without
 * slashes; nested paths ("about/references") become child pages of their
 * parent path. Array order is the menu order used by section navigation.
 *
 * Fields:
 *   id          Stable record number used in document codes (JAI-XXXX-0008).
 *   title       Page title (H1, <title>, breadcrumbs, navigation).
 *   excerpt     Subtitle and meta description.
 *   plain       "Plain English" layer.
 *   technical   "Technical summary" layer.
 *   deep        "Deep spec" layer (collapsible).
 *   sections    Optional list of [title, paragraphs[], items[], code].
 *   components  Optional interactive tool consoles, rendered in order:
 *               semantic-unit-converter, concept-bridge, html-keyless-extractor,
 *               validator-encoder, registry-explorer.
 *
 * The "home" record is searchable but the front page itself is rendered by
 * templates/home.php.
 */

defined( 'JAI_ROOT' ) || exit;
return [
	'home' => [
		'id' => 4,
		'title' => 'Home',
		'excerpt' => 'ɩ.com is the brand for JustAnIota, the authority surface for IOTA-1 (ɩ≃1) compact AI-message profiles, tooling, and evidence records.',
		'plain' => 'JustAnIota is the public home for IOTA-1 (ɩ≃1): compact AI-message profiles, reviewable examples, registry-backed tooling, and evidence vocabulary.',
		'technical' => 'The platform uses Unicode constraints, phrase-aware review, registries, canonicalization, schemas, and validator evidence to make short machine messages inspectable before they are reused.',
		'deep' => 'The public architecture has five layers: Unicode-correct text handling, phrase and segment evidence, registry-backed semantic mapping, canonical message envelopes, and validation/export tooling. UAI-1 authority remains with UAIX.org.',
		'sections' => [
			[
				'title' => 'What ships on this site',
				'items' => [
					'Concept Bridge Console for source text, locale metadata, segment evidence, registry candidates, and warnings.',
					'JustAnIota Converter workbench that turns English into IOTA-1 lines, with the JSON form, glosses and a size comparison.',
					'HTML Keyless Extractor for turning HTML source into raw, cleaned, and positional keyless review artifacts.',
					'Registry and mapping pages for controlled meaning instead of glyph intuition.',
					'Implementation and trust records that explain what is current, planned, or unsupported.',
				],
			],
		],
	],
	'get-started' => [
		'id' => 6,
		'title' => 'Get Started',
		'excerpt' => 'First reading path for understanding IOTA-1 authority, the UAI boundary, and the JustAnIota tool workflow.',
		'plain' => 'Start with what JustAnIota owns: the IOTA-1 (ɩ≃1) profile story, public explanation, registry drafts, evidence vocabulary, and reference tools.',
		'technical' => 'Read the product definition, IOTA-1 authority profile, registry model, examples, approximation evidence, and validator output before treating any compact message as reusable.',
		'deep' => 'The first decision is authority: JustAnIota controls IOTA-1 profile records, interfaces, registry drafts, examples, and release claims; UAIX.org controls UAI-1.',
		'sections' => [
			[
				'title' => 'Recommended path',
				'items' => [
					'About: understand what JustAnIota is and is not.',
					'Specification: review the IOTA-1 (ɩ≃1) authority profile.',
					'Registry: see where compact identifiers get controlled meaning.',
					'Tools: run the JustAnIota Converter, Concept Bridge, HTML Keyless Extractor, and Validator / Encoder prototypes.',
					'Governance: check claim boundaries before repeating support language.',
				],
			],
		],
	],
	'about' => [
		'id' => 8,
		'title' => 'About / What It Is',
		'excerpt' => 'JustAnIota is the authority surface for IOTA-1 compact AI messaging while UAIX.org remains the UAI-1 authority.',
		'plain' => 'JustAnIota helps people inspect, validate, and build IOTA-1 compact AI messages without pretending symbols magically carry universal meaning.',
		'technical' => 'It combines Unicode-correct text handling, phrase-aware segmentation, explicit registries, schemas, canonicalization, and validation reports into a standards-style authority surface.',
		'deep' => 'Unicode carries code points and normalization obligations. PUA characters are private-use only. IOTA-1 meaning comes from profiles, registry records, schemas, examples, evidence fields, and validator behavior.',
		'sections' => [
			[
				'title' => 'Responsibility boundary',
				'items' => [
					'UAIX.org controls the UAI-1 protocol.',
					'JustAnIota controls IOTA-1 profile records, tool claims, public examples, and registry drafts.',
					'Protocol5 implements the .NET experiment track and should point back to JustAnIota for IOTA-1 authority language.',
					'JustAnIota must not claim UAI-1 protocol ownership, certification, or universal semantic authority.',
				],
			],
			[
				'title' => 'Product definition',
				'items' => [
					'Brand: ɩ.com.',
					'Canonical domain: JustAnIota.com.',
					'Purpose: IOTA-1 (ɩ≃1) compact, structured, language-agnostic AI messaging.',
					'Current mode: self-contained plain PHP site with browser tools and published IOTA-1 files.',
				],
			],
		],
	],
	'contact' => [
		'id' => 10,
		'title' => 'Contact Michael Kappel',
		'excerpt' => 'Public contact information for JustAnIota, IOTA-1 tooling, UAI-related implementation work, and related software architecture.',
		'plain' => 'For questions about JustAnIota, IOTA-1 tooling, UAI-related implementation work, or related software architecture, contact Michael Kappel directly.',
		'technical' => 'Use the public contact channels below for software, standards, content, project handoff, or implementation questions connected to JustAnIota.',
		'deep' => 'This page is an explicit JustAnIota production record. It must not be overwritten by inherited placeholder content during content synchronization.',
		'sections' => [
			[
				'title' => 'Public contact channels',
				'items' => [
					'Email: Michael.Kappel@Protocol5.com.',
					'Phone: 1 (630) 362-7576.',
					'Public profile: http://MichaelKappel.com/.',
				],
			],
			[
				'title' => 'Work focus',
				'items' => [
					'Enterprise web systems and scalable application architecture.',
					'AI-assisted engineering, project handoff, AI memory, and LLM Wiki practices.',
					'Standards-style records, validation evidence, and implementation boundaries.',
				],
			],
		],
	],
	'about/what-we-are-building' => [
		'id' => 48,
		'title' => 'What We Are Building',
		'excerpt' => 'Plain-language explanation of IOTA-1, the tools on this site, and the Protocol5 experiment track without overclaiming.',
		'plain' => 'JustAnIota is building the public authority record for IOTA-1 (ɩ≃1): how ordinary text becomes compact AI-message candidates, and how those candidates explain what they mean.',
		'technical' => 'This site publishes the IOTA-1 format, registry core@1, a JSON Schema, conformance vectors, a reference implementation and browser tools that convert, validate and explore messages. The Protocol5 path is the .NET experiment track for approximate public-symbol retrieval, segmentation evidence, SQL corpus lookup, and ranked result comparison.',
		'deep' => 'The system is evidence-led: code points, glyphs, embeddings, token IDs, hashes, compact strings, and model output are not authority by themselves; profiles, registries, schemas, canonicalization, examples, validation, release records, and segment traces define what can be trusted.',
		'sections' => [
			[
				'title' => 'What exists now',
				'items' => [
					'Public pages for the JustAnIota product story, the IOTA-1 specification, registry, schemas, examples, governance, launch readiness, roadmap, and press record.',
					'IOTA-1 files under /iota-1/: agent primer, registry, JSON Schema, conformance vectors, reference implementation and benchmark.',
					'Browser tools for concept review, HTML keyless extraction, registry exploration, validation, and compact candidate inspection.',
					'Root discovery files for robots, sitemap, web app manifest, and JustAnIota public discovery metadata.',
				],
			],
			[
				'title' => 'What we are trying to learn',
				'items' => [
					'Whether compact AI-message candidates can stay reviewable when every result keeps its evidence, mode, warning list, and source envelope visible.',
					'Whether phrase-first segmentation, public Unicode-derived descriptors, category/word anchors, and English anchors can support approximate symbol retrieval without pretending raw code points assign meaning.',
					'How much meaning drifts during round trips, and which cases should be rejected, warned, or kept as research-only evidence.',
					'Where database-only lookup remains useful, and where embedding or live AI assistance must be disclosed as a different result mode.',
				],
			],
			[
				'title' => 'What we are not claiming',
				'items' => [
					'JustAnIota does not control UAI-1; UAIX.org remains the UAI-1 protocol authority.',
					'JustAnIota does not certify, endorse, or approve third-party implementations.',
					'Unicode, ISO numbers, PUA characters, glyph appearance, token IDs, and embeddings do not carry JustAnIota semantics by themselves.',
					'The Protocol5 work is approximate semantic retrieval and evidence comparison, not exact translation or a secret universal language.',
				],
			],
			[
				'title' => 'Strategic positioning',
				'items' => [
					'Frame JustAnIota as compact AI-message middleware: a registry-backed evidence layer for agents, validators, edge systems, and implementation teams.',
					'Lead with the current proof surfaces: the IOTA-1 specification, registry core@1, conformance vectors, reference implementation, measured benchmark, converter, validator, registry explorer and HTML keyless extractor.',
					'Describe Protocol5 as the experiment track that feeds ranked evidence, vector coverage, source-atlas counts, unknown-rate measures, and drift language back into JustAnIota records.',
					'Reserve open-core, hosted API, SDK, partnership, certification, and enterprise claims for future evidence after code, public docs, tests, release notes, and support ownership exist.',
				],
			],
		],
	],
	'about/strategic-positioning' => [
		'id' => 50,
		'title' => 'Strategic Positioning',
		'excerpt' => 'How JustAnIota should explain its market role, best-fit users, technology display, and claim boundaries.',
		'plain' => 'JustAnIota is strategically strongest as the IOTA-1 authority and implementation workbench for compact, reviewable AI handoffs.',
		'technical' => 'Position the site as middleware and evidence infrastructure: not an AI model, not a raw blockchain, not a UAI-1 authority, and not a universal semantic language. It helps teams package short AI-message candidates with profiles, registries, Unicode handling, canonical envelopes, validation output, provenance, warnings, and drift.',
		'deep' => 'The public strategy should convert every broader promise into an evidence path. If a claim mentions adoption, enterprise readiness, security value, or interoperability, the page should point to current tooling, validator behavior, implementation records, discovery metadata, or an explicit roadmap boundary.',
		'sections' => [
			[
				'title' => 'Best-fit audiences',
				'items' => [
					'AI developers and architects building multi-agent or multi-tool systems that need portable message evidence.',
					'Governance, compliance, and review teams that need visible provenance, warnings, schema checks, and validator output before compact messages travel.',
					'Edge, IoT, and low-bandwidth AI experiments where compact payloads are attractive but still need registry meaning and reviewable envelopes.',
					'Standards and platform reviewers who need clear boundaries between UAI-1 authority, JustAnIota IOTA-1 profiles, and Protocol5 implementation evidence.',
				],
			],
			[
				'title' => 'Differentiation',
				'items' => [
					'Registry-backed meaning instead of raw Unicode or glyph intuition.',
					'Validator-first publishing discipline instead of model-only trust.',
					'Three-layer communication: plain English, technical summary, and deep spec.',
					'Separation of authority and implementation: JustAnIota records IOTA-1 language, Protocol5 experiments, UAIX.org controls UAI-1.',
					'Evidence fields for mode, score, provenance, Unicode sequence, registry reference, segment trace, ranking lanes, vector coverage, unknown rate, warnings, live-AI use, and round-trip drift.',
				],
			],
			[
				'title' => 'Technology advances to display',
				'items' => [
					'JustAnIota Converter: English to IOTA-1 lines with coverage, JSON form, glosses and byte comparison, all in the browser.',
					'Validator and registry explorer: schema checks, required metadata, Unicode warnings, registry references, positive and negative examples.',
					'HTML Keyless Extractor: raw DOM evidence, cleaned visible text, normalization choice, registry candidates, and positional keyless arrays.',
					'Protocol5 evidence model: phrase-first segmentation, category and word anchors, ISO10646 public-symbol lanes, seed-vs-SQL ranking demos, source-atlas counts, vector evidence summaries, database-only fallback, and local-only embedding population.',
					'Discovery and documentation: sitemap, public discovery manifest, external documentation guide, authority pages, implementation records, governance pages, and changelog alignment.',
				],
			],
			[
				'title' => 'Claims to avoid until supported',
				'items' => [
					'Do not claim UAI-1 ownership, UAI certification, third-party endorsement, or production conformance.',
					'Do not claim exact semantic translation, universal language behavior, or Unicode-assigned meaning.',
					'Do not claim hosted production validation, SDKs, CLIs, public repositories, enterprise SLAs, or formal standards-body partnership until those surfaces exist.',
					'Do not claim security prevention as a guarantee. Say the approach exposes normalization, provenance, warnings, and validation evidence that supports review.',
				],
			],
		],
	],
	'about/references' => [
		'id' => 52,
		'title' => 'References and Contributors',
		'excerpt' => 'Citation, attribution, and source-boundary guidance for ɩ.com and JustAnIota.com.',
		'plain' => 'Cite JustAnIota by page path, record title, and the visible ɩ.com brand when you refer to this site.',
		'technical' => 'References should distinguish JustAnIota implementation records from UAI protocol authority at UAIX.org.',
		'deep' => 'Do not cite screenshots, draft prompts, or inherited source documents as current public truth when a canonical JustAnIota page exists.',
		'sections' => [
			[
				'title' => 'Citation rule',
				'items' => [
					'Visible brand: ɩ.com.',
					'Canonical host: JustAnIota.com.',
					'Protocol boundary: UAIX.org controls UAI-1.',
					'Current attribution: Michael Joseph Kappel, MCP.',
				],
			],
		],
	],
	'about/related-links' => [
		'id' => 54,
		'title' => 'Related Links',
		'excerpt' => 'Adjacent standards and implementation references without treating them as JustAnIota authority.',
		'plain' => 'Related links are context, not control.',
		'technical' => 'Unicode, ISO 10646, schema systems, AI tool protocols, and UAI authority documents help explain the implementation environment, but JustAnIota claims must still be backed by its own pages and evidence.',
		'deep' => 'External references should never be used to turn Unicode into a semantic layer or imply that JustAnIota governs UAI-1.',
		'sections' => [
			[
				'title' => 'Useful reference categories',
				'items' => [
					'Unicode and ISO 10646 for text encoding and normalization context.',
					'UAIX.org for UAI-1 protocol authority.',
					'JSON Schema and canonicalization references for structured validation.',
					'Adjacent AI tool protocols for runtime boundaries and interoperability comparisons.',
				],
			],
		],
	],
	'specification' => [
		'id' => 12,
		'title' => 'Specification',
		'excerpt' => 'IOTA-1 (ɩ≃1) 1.0.0-alpha.2: a compact, exact message format for AI agents, with its registry, schema, conformance vectors, benchmark and agent test kit.',
		'plain' => 'These pages define IOTA-1, the compact line format AI agents use to send each other exact, structured messages, and everything needed to implement and test it.',
		'technical' => 'Normative pages: IOTA-1 (grammar, envelope, sessions, errors), Registry, Schemas and Conformance. Informative pages: Examples, Approximation and Evidence, Benchmarks and the Agent Test Kit. Machine-readable files live under /iota-1/.',
		'deep' => 'Status: alpha (1.0.0-alpha.2). Not an adopted standard; it may change without notice. IOTA-1 is published by JustAnIota.com and builds on UAI-1, which UAIX.org controls.',
		'sections' => [
			[
				'title' => 'Status',
				'paragraphs' => [
					'Alpha. IOTA-1 version 1.0.0-alpha.2, published 2026-12-16 by JustAnIota.com. It is not an adopted standard, and any part may change before 1.0.0. Test it, build on it, and send findings through the contact page.',
				],
			],
			[
				'title' => 'Why IOTA-1',
				'paragraphs' => [
					'In the published benchmark (25 agent-to-agent messages in three conversations), IOTA-1 lines used 64.2% fewer tokens than the same messages as minified JSON and 14% fewer bytes than concise English. Against concise English the token count was close: 8.9% fewer once a session was open, 2.9% more when the two HI messages that open each session are counted (o200k_base tokenizer). Those lines were written by JustAnIota. In the first agent test (2026-12-16, Claude Opus 5.5 on both sides, 30 conversations), agents that wrote IOTA-1 themselves completed every task and kept every literal, but used 7.5% to 116.2% more tokens than the same agents in concise English. Every line parses deterministically without a model call, at about 182,970 messages per second on one thread.',
				],
			],
			[
				'title' => 'Pages',
				'links' => [
					[
						'IOTA-1 (ɩ≃1) 1.0.0-alpha.2',
						'page:specification/iota-1',
						'The line, the JSON envelope, sessions, errors and limits. Normative.',
					],
					[
						'Registry',
						'page:specification/registry',
						'Registry core@1: the 263 shared concept codes. Normative.',
					],
					[
						'Schemas',
						'page:specification/schemas',
						'The L1 JSON Schema and what it leaves to the validator. Normative.',
					],
					[
						'Conformance',
						'page:specification/conformance',
						'Producer, consumer, converter and validator classes and the vectors. Normative.',
					],
					[
						'Examples',
						'page:specification/examples',
						'Worked messages in all three levels. Informative.',
					],
					[
						'Approximation and Evidence',
						'page:specification/approximation-and-evidence',
						'How the English converter approximates, and the Protocol5 evidence vocabulary. Informative.',
					],
					[
						'Benchmarks',
						'page:specification/benchmarks',
						'Measured tokens and bytes against concise English and JSON. Informative.',
					],
					[
						'Agent Test Kit',
						'page:specification/agent-test-kit',
						'How to test IOTA-1 between two agents. Informative.',
					],
					[
						'UAI-1 Authority Boundary',
						'page:specification/uai-1',
						'How IOTA-1 relates to UAI-1, which UAIX.org controls.',
					],
				],
			],
			[
				'title' => 'Machine-readable files',
				'links' => [
					[
						'primer.txt',
						'/iota-1/primer.txt',
						'Everything an agent needs to speak IOTA-1, in about 1,700 tokens (revision 2). Paste it into the agent\'s instructions.',
					],
					[
						'core-registry.json',
						'/iota-1/core-registry.json',
						'Registry core@1: 263 concepts, 13 acts, 25 roles, 19 units, header fields, warnings, limits.',
					],
					[
						'envelope.schema.json',
						'/iota-1/envelope.schema.json',
						'JSON Schema (2020-12) for the L1 envelope.',
					],
					[
						'vectors.json',
						'/iota-1/vectors.json',
						'79 conformance vectors with expected lines, JSON, digests, glosses and error codes.',
					],
					[
						'iota1.js',
						'/iota-1/iota1.js',
						'Reference implementation for browsers and Node, with a command line. No dependencies.',
					],
					[
						'benchmark.json',
						'/iota-1/benchmark.json',
						'Measured token and byte counts for every benchmark message.',
					],
					[
						'benchmark-corpus.json',
						'/iota-1/benchmark-corpus.json',
						'The benchmark conversations.',
					],
					[
						'benchmark.mjs',
						'/iota-1/benchmark.mjs',
						'The script that produced benchmark.json.',
					],
					[
						'index.json',
						'/iota-1/index.json',
						'Machine index of these files with sizes and SHA-256 digests.',
					],
					[
						'agent-test-1.json',
						'/iota-1/agent-test-1.json',
						'Agent test 1: conditions, scores, where the tokens went, every invalid line and all 30 transcripts.',
					],
				],
			],
		],
	],
	'specification/iota-1' => [
		'id' => 56,
		'title' => 'IOTA-1 (ɩ≃1) 1.0.0-alpha.2',
		'excerpt' => 'The IOTA-1 compact message format: one line per message, acts and role words, exact typed literals, a lossless JSON form, sessions with stated downgrades, and error codes.',
		'plain' => 'IOTA-1 lets AI agents send each other short, exact messages that any program can check. "ɩ1 REQ review result by human before release" is a complete IOTA-1 message.',
		'technical' => 'A message is a line of statements. Each statement starts with an act (REQ, ASK, INF and ten more), then a head, an optional object, role-value pairs, key=value pairs and flags. Values are registry codes or exact literals. The same message has a lossless JSON form (L1) and a deterministic English or Chinese gloss (L2).',
		'deep' => 'This page is normative for IOTA-1 1.0.0-alpha.2 except where a section says informative. The key words MUST, MUST NOT, SHOULD, SHOULD NOT and MAY are to be read as described in BCP 14 (RFC 2119, RFC 8174) when they appear in capitals. The reference implementation is iota1.js; where this page and the conformance vectors disagree, report it.',
		'sections' => [
			[
				'title' => 'Status',
				'paragraphs' => [
					'Alpha. IOTA-1 version 1.0.0-alpha.2, published 2026-12-16 by JustAnIota.com. It is not an adopted standard, and any part may change before 1.0.0. Test it, build on it, and send findings through the contact page.',
				],
			],
			[
				'title' => 'Why compact lines (informative)',
				'paragraphs' => [
					'Agents that hand work to each other in prose spend tokens on grammar, repeat context, and give programs nothing to check. Agents that hand work over in JSON are exact but pay for field names and punctuation on every message. IOTA-1 aims to keep JSON-level structure at the token cost of concise English. Lines written with care reach that; agents writing IOTA-1 for the first time did not yet (see the Agent Test Kit page).',
					'In the published benchmark (25 agent-to-agent messages in three conversations), IOTA-1 lines used 64.2% fewer tokens than the same messages as minified JSON and 14% fewer bytes than concise English. Against concise English the token count was close: 8.9% fewer once a session was open, 2.9% more when the two HI messages that open each session are counted (o200k_base tokenizer). Those lines were written by JustAnIota. In the first agent test (2026-12-16, Claude Opus 5.5 on both sides, 30 conversations), agents that wrote IOTA-1 themselves completed every task and kept every literal, but used 7.5% to 116.2% more tokens than the same agents in concise English. Every line parses deterministically without a model call, at about 182,970 messages per second on one thread.',
				],
				'links' => [
					[
						'Benchmark method and per-message numbers',
						'page:specification/benchmarks',
					],
				],
			],
			[
				'title' => 'The line (normative)',
				'paragraphs' => [
					'A message MUST be one line of UTF-8 text in Unicode NFC. It starts with the marker ɩ1 (U+0269 followed by the digit 1). Inside a channel opened with HI the marker MAY be omitted; the canonical form always includes it.',
					'Each act word starts a new statement; there is no separator. After the act comes the head (what the statement is about), an optional object, then any number of role-value pairs, key=value pairs and +flags. ! before the head negates it. Header fields follow " | ".',
					'Role words are reserved and MUST be written "role value", never "role=value". Any other key MUST use key=value. Within one frame a role or key MUST NOT repeat; use a list instead (by human,agent).',
				],
				'code' => 'line     = [ "ɩ1" SP ] stmt *( SP stmt ) [ SP "|" 1*( SP field ) ]
stmt     = act [ SP frame ]                ; a new act word starts a new statement
act      = "HI" / "ASK" / "REQ" / "INF" / "PRO" / "ACC" / "REJ"
         / "ACK" / "DONE" / "ERR" / "CAN" / "DEF" / "BYE"
frame    = [ [ "!" ] head [ SP object ] ] *( SP part )
part     = role SP value / key "=" value / "+" code
role     = "of" / "is" / "by" / "to" / "from" / "in" / "at" / "with" / "via"
         / "as" / "for" / "about" / "if" / "because" / "before" / "after"
         / "due" / "eta" / "n" / "max" / "min" / "per" / "prog" / "pri" / "conf"
head     = code / ident / text / alias / ref
value    = item *( "," item )              ; a list has no spaces
item     = code / ident / text / number / quantity / time / range
         / alias / ref / "?" / "true" / "false" / "(" frame ")"
field    = fkey "=" fvalue                 ; id re from to t v reg lvl dg tp hop
code     = lower *( lower / digit / "_" ) [ "." lower *( lower / digit / "_" ) ]
ident    = "#" 1*idchar / bare-ident       ; bare: starts with a letter and has a
                                           ; capital, digit, "-", ".", "/", ":" or "@"
text     = JSON string
number   = [ "-" ] int [ "." 1*digit ]     ; must equal its shortest decimal form
quantity = number unit                     ; unit from the registry: 30s 62% 12.5usd
time     = date / date "T" clock [ zone ] / clock [ zone ]
range    = item ".." item
alias    = "$" code       ref = "^" msg-id',
				'code_lang' => 'abnf',
			],
			[
				'title' => 'Acts (normative)',
				'table' => [
					'head' => [
						'Act',
						'Meaning',
						'Expected answer',
					],
					'rows' => [
						[
							'HI',
							'Open a session; state version, levels and registries.',
							'HI',
						],
						[
							'ASK',
							'Ask; ? marks the slot to fill, no ? means yes or no.',
							'INF',
						],
						[
							'REQ',
							'Request an action.',
							'ACC or REJ, then DONE or ERR',
						],
						[
							'INF',
							'State a fact or status.',
							'none',
						],
						[
							'PRO',
							'Propose a plan, value or option.',
							'ACC or REJ',
						],
						[
							'ACC',
							'Accept a request or proposal and commit to it.',
							'none',
						],
						[
							'REJ',
							'Decline, usually with because.',
							'none',
						],
						[
							'ACK',
							'Confirm receipt only; no commitment.',
							'none',
						],
						[
							'DONE',
							'Report that a request was carried out, with results.',
							'none',
						],
						[
							'ERR',
							'Report an error; the head MUST be an error code.',
							'none',
						],
						[
							'CAN',
							'Withdraw an earlier request or proposal.',
							'ACK',
						],
						[
							'DEF',
							'Define a session alias ($name) or session concept (x.name).',
							'none',
						],
						[
							'BYE',
							'Close the session; aliases and session concepts end.',
							'none',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Role words (normative)',
				'paragraphs' => [
					'Roles appear in this order in the canonical form.',
				],
				'table' => [
					'head' => [
						'Role',
						'Meaning',
						'English gloss',
					],
					'rows' => [
						[
							'of',
							'The thing that the head or object belongs to or is a part or attribute of.',
							'of …',
						],
						[
							'is',
							'The value, state, or answer for the frame.',
							'is …',
						],
						[
							'by',
							'The party that does the action.',
							'by …',
						],
						[
							'to',
							'Recipient, destination, or new value.',
							'to …',
						],
						[
							'from',
							'Source, origin, or previous value.',
							'from …',
						],
						[
							'in',
							'Location, container, scope, or environment.',
							'in …',
						],
						[
							'at',
							'A point in time or a position.',
							'at …',
						],
						[
							'with',
							'Instrument, attachment, or co-participant.',
							'with …',
						],
						[
							'via',
							'Channel or route.',
							'via …',
						],
						[
							'as',
							'Format, type, or capacity.',
							'as …',
						],
						[
							'for',
							'Beneficiary or purpose.',
							'for …',
						],
						[
							'about',
							'Topic.',
							'about …',
						],
						[
							'if',
							'Condition that must hold.',
							'if …',
						],
						[
							'because',
							'Reason.',
							'because …',
						],
						[
							'before',
							'Must happen before this event or time.',
							'before …',
						],
						[
							'after',
							'Must happen after this event or time.',
							'after …',
						],
						[
							'due',
							'Deadline.',
							'due …',
						],
						[
							'eta',
							'Expected time of completion or arrival.',
							'expected …',
						],
						[
							'n',
							'Count.',
							'count …',
						],
						[
							'max',
							'Upper limit.',
							'at most …',
						],
						[
							'min',
							'Lower limit.',
							'at least …',
						],
						[
							'per',
							'Rate or distribution unit.',
							'per …',
						],
						[
							'prog',
							'Progress, as a percentage or fraction.',
							'progress …',
						],
						[
							'pri',
							'Priority.',
							'priority …',
						],
						[
							'conf',
							'Confidence from 0 to 1.',
							'confidence …',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Values (normative)',
				'table' => [
					'head' => [
						'Kind',
						'In the line',
						'In L1 JSON',
						'Rule',
					],
					'rows' => [
						[
							'code',
							'review',
							'"review"',
							'A registry concept code; x.name for session concepts, ns.name for codes from a declared registry.',
						],
						[
							'identifier',
							'feature-x  PR-412  Ana  #q3  #sales_q3.csv',
							'{"id":"feature-x"}',
							'A word that starts with a letter and is lowercase letters, digits and _ with at most one dot before a letter is a code (review, q3, x.triage, sales_q3.csv). Any other word that starts with a letter and is not a number, quantity or time is a bare identifier (feature-x, PR-412, Ana, release-2.4). An identifier that would read as a code or a number MUST carry # (#q3, #sales_q3.csv, #2026); # is always allowed. Kept exactly.',
						],
						[
							'text',
							'"Grüße, \\"quoted\\""',
							'{"text":"Grüße, \\"quoted\\""}',
							'JSON string rules; any language; kept exactly.',
						],
						[
							'number',
							'3  -2  0.92',
							'3',
							'Plain decimal equal to its shortest form: no exponent, no trailing zeros, no -0. NaN and Infinity do not exist.',
						],
						[
							'quantity',
							'30s  62%  12.5usd',
							'{"qty":30,"unit":"s"}',
							'Number plus a registry unit.',
						],
						[
							'date, time',
							'2026-12-20  2026-12-20T17:00Z  17:00Z',
							'{"time":"17:00Z"}',
							'RFC 3339 forms. Times SHOULD carry a zone.',
						],
						[
							'range',
							'1..5  2026-12-21T10:00Z..12:00Z',
							'{"range":[1,5]}',
							'Both ends the same kind; a date-time may end at a time on the same day.',
						],
						[
							'list',
							'Ana,Ben',
							'[{"id":"Ana"},{"id":"Ben"}]',
							'Two or more items, no spaces, no nested lists.',
						],
						[
							'nested frame',
							'(result of check)',
							'{"head":"result","of":"check"}',
							'A frame without an act; at most 4 deep.',
						],
						[
							'alias',
							'$j',
							'{"alias":"j"}',
							'Defined earlier with DEF.',
						],
						[
							'reference',
							'^m3',
							'{"ref":"m3"}',
							'The id of an earlier message.',
						],
						[
							'slot',
							'?',
							'null',
							'Only in ASK.',
						],
						[
							'boolean',
							'true  false',
							'true',
							'',
						],
					],
					'code' => [
						1,
						2,
					],
				],
			],
			[
				'title' => 'Header fields (normative)',
				'table' => [
					'head' => [
						'Field',
						'Meaning',
					],
					'rows' => [
						[
							'id',
							'Message id, unique within the session.',
						],
						[
							're',
							'Id of the message this one answers.',
						],
						[
							'from',
							'Sender.',
						],
						[
							'to',
							'Receiver.',
						],
						[
							't',
							'Send time, RFC 3339 with zone.',
						],
						[
							'v',
							'IOTA-1 version (HI only).',
						],
						[
							'reg',
							'Registries in use, as name@version, comma separated.',
						],
						[
							'lvl',
							'Levels the sender accepts (HI), or the level of a downgraded message.',
						],
						[
							'dg',
							'Reason code for a downgrade below the negotiated level.',
						],
						[
							'tp',
							'W3C traceparent for tracing across agents.',
						],
						[
							'hop',
							'Relay hop count, 0 to 255.',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'The JSON envelope, L1 (normative)',
				'paragraphs' => [
					'Every line has exactly one L1 envelope and every L1 envelope has exactly one canonical line. "iota" is 1; "msg" holds the statements in order; header fields sit beside it. A statement holds "act", then "head", "neg" (true or absent), "obj", the role keys, "ext" for key=value pairs and "flags" as a sorted list.',
					'Converters MUST convert L0 to L1 and back without loss. A plain JSON string is always a registry code; other literals use the typed objects shown above.',
				],
				'code' => '{
  "iota": 1,
  "msg": [
    {"act": "REQ", "head": "run", "obj": "test", "in": {"id": "feature-x"}},
    {"act": "REQ", "head": "report", "obj": "fail", "to": "me", "due": {"time": "17:00Z"}}
  ],
  "id": "m1"
}',
				'code_lang' => 'json',
			],
			[
				'title' => 'Canonical form and digest (normative)',
				'items' => [
					'Canonical line: marker, single spaces, statements in order, object after the head, roles in the order of the role table, then extension keys and flags each sorted by code point, then header fields in the order id re from to t v reg lvl dg tp hop.',
					'Identifiers drop # when the bare word can only be read as an identifier; numbers keep their shortest decimal form; text uses minimal JSON escaping; the whole line is NFC.',
					'Digest: "sha256:" followed by the SHA-256 of the RFC 8785 (JSON Canonicalization Scheme) form of the L1 envelope.',
					'Two messages are the same message exactly when their digests are equal.',
				],
			],
			[
				'title' => 'The gloss, L2 (normative)',
				'paragraphs' => [
					'L2 is a deterministic natural-language rendering of L1 for people and for peers that read no IOTA-1. It uses the registry labels and role templates for the locale (en-US and zh-CN in core@1) and MUST copy every literal exactly. L2 is a view: it is never parsed back.',
				],
				'code' => 'ɩ1 REQ review result by human before release
Request: review result by human before release.
请求：审查结果，由人类，在发布之前。',
			],
			[
				'title' => 'Sessions (normative)',
				'items' => [
					'The first HI MUST carry v= and MAY carry lvl= (default line,json) and reg= (default core@1). The answer is HI with no fields to accept, or HI with the version, levels and registries it accepts, which MUST be a subset of the offer.',
					'Peers then use the highest agreed level: line, then json, then text. A message at a lower level than agreed MUST carry dg= with a reason code. Downgrades are never silent.',
					'A message without re= answers the other side\'s latest message. Use re= only to answer something older.',
					'DEF $name value binds an alias; DEF x.name "gloss" defines a session concept. Both last until redefined or BYE. Using either before DEF is an error.',
					'A receiver MUST NOT guess an unknown code. It answers ERR unknown_concept is "the-code", or the matching error.',
					'Message ids are unique within a session. ^id refers to an earlier message.',
				],
				'code' => 'ɩ1 HI | v=1.0.0-alpha.2
HI
REQ run test in feature-x REQ report fail to me due 17:00Z
ACC
DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction
ASK fail of #test_login_timeout because ?
INF fail because (time of auth-service is 31s max 30s)
BYE',
			],
			[
				'title' => 'Errors and warnings (normative)',
				'paragraphs' => [
					'Error codes are registry concepts and can be sent as the head of ERR. Warnings never make a message invalid.',
				],
				'table' => [
					'head' => [
						'Code',
						'Kind',
						'Meaning',
					],
					'rows' => [
						[
							'bad_syntax',
							'error',
							'The message could not be parsed.',
						],
						[
							'unknown_act',
							'error',
							'The act is not in the spec.',
						],
						[
							'unknown_concept',
							'error',
							'A concept code is not in the declared registries or session.',
						],
						[
							'bad_literal',
							'error',
							'A literal is malformed.',
						],
						[
							'bad_number',
							'error',
							'A number is not in canonical form or out of range.',
						],
						[
							'unknown_unit',
							'error',
							'A quantity uses a unit that is not in the registry.',
						],
						[
							'unknown_alias',
							'error',
							'An alias was used before DEF.',
						],
						[
							'unknown_ref',
							'error',
							'A message reference does not match a known message id.',
						],
						[
							'reserved_key',
							'error',
							'An extension key uses a reserved word.',
						],
						[
							'duplicate_key',
							'error',
							'A role or key appears twice in one frame.',
						],
						[
							'bad_meta',
							'error',
							'A meta field is malformed.',
						],
						[
							'missing_part',
							'error',
							'A statement lacks a part its act requires.',
						],
						[
							'bad_level',
							'error',
							'The receiver cannot use this level.',
						],
						[
							'silent_downgrade',
							'error',
							'A message used a lower level than negotiated without a dg reason.',
						],
						[
							'bad_version',
							'error',
							'The peers do not share the same IOTA-1 version.',
						],
						[
							'registry_mismatch',
							'error',
							'The receiver does not have the declared registry version.',
						],
						[
							'too_big',
							'error',
							'A limit was exceeded.',
						],
						[
							'cannot',
							'error',
							'The receiver cannot carry out the request.',
						],
						[
							'not_found',
							'error',
							'The target does not exist.',
						],
						[
							'denied',
							'error',
							'The receiver lacks access.',
						],
						[
							'timeout',
							'error',
							'The operation took too long.',
						],
						[
							'conflict',
							'error',
							'The request conflicts with current state.',
						],
						[
							'not_nfc',
							'warning',
							'The line is not in Unicode NFC; the canonical form normalizes it.',
						],
						[
							'hidden_chars',
							'warning',
							'A text literal contains bidirectional controls or invisible format characters.',
						],
						[
							'pua_text',
							'warning',
							'A text literal contains private-use characters, which carry no public meaning.',
						],
						[
							'no_tz',
							'warning',
							'A date-time or time has no zone.',
						],
						[
							'text_head',
							'warning',
							'A head is a text literal, not a registry concept.',
						],
						[
							'no_marker',
							'warning',
							'A line without the marker before any HI.',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Limits and Unicode (normative)',
				'items' => [
					'A line holds at most 4096 bytes, 32 statements and frames nested 4 deep; a list holds at most 256 items. Exceeding a limit is too_big.',
					'Outside text literals a line is ASCII apart from the marker. Text literals may hold any Unicode; private-use characters, bidirectional controls and invisible characters raise warnings.',
					'Unicode carries the text. Meaning comes from the registry, the grammar and validation, never from glyph appearance or code point numbers.',
				],
			],
			[
				'title' => 'Conformance (normative)',
				'paragraphs' => [
					'Implementations claim one or more classes (producer, consumer, converter, validator) at a level (core, compact, session) and pass the conformance vectors for that class.',
				],
				'links' => [
					[
						'Conformance classes and vectors',
						'page:specification/conformance',
					],
				],
			],
			[
				'title' => 'Relation to other work (informative)',
				'items' => [
					'UAI-1 belongs to UAIX.org. An IOTA-1 message may travel as the payload of a UAI-1 exchange; IOTA-1 validation says nothing about UAI-1 conformance.',
					'IOTA-1 is a symbolic control-plane format. Latent or vector payloads are outside alpha 2; a future profile may attach them by digest, and the exact statements in the line always win over any attachment.',
					'The approximate English converter on this site is a tool, not part of the format.',
				],
			],
			[
				'title' => 'Not goals (informative)',
				'items' => [
					'Exact translation of arbitrary prose.',
					'A universal language or a replacement for human languages.',
					'Meaning carried by glyphs, emoji, code point numbers, embeddings or hashes.',
					'Hidden dictionaries: every code is public in the registry.',
				],
			],
			[
				'title' => 'Files',
				'links' => [
					[
						'primer.txt',
						'/iota-1/primer.txt',
						'Everything an agent needs to speak IOTA-1, in about 1,700 tokens (revision 2). Paste it into the agent\'s instructions.',
					],
					[
						'core-registry.json',
						'/iota-1/core-registry.json',
						'Registry core@1: 263 concepts, 13 acts, 25 roles, 19 units, header fields, warnings, limits.',
					],
					[
						'envelope.schema.json',
						'/iota-1/envelope.schema.json',
						'JSON Schema (2020-12) for the L1 envelope.',
					],
					[
						'vectors.json',
						'/iota-1/vectors.json',
						'79 conformance vectors with expected lines, JSON, digests, glosses and error codes.',
					],
					[
						'iota1.js',
						'/iota-1/iota1.js',
						'Reference implementation for browsers and Node, with a command line. No dependencies.',
					],
				],
			],
		],
		'components' => [
			'semantic-unit-converter',
		],
	],
	'specification/uai-1' => [
		'id' => 58,
		'title' => 'UAI-1 Authority Boundary',
		'excerpt' => 'How IOTA-1 relates to UAI-1, which UAIX.org controls.',
		'plain' => 'UAI-1 belongs to UAIX.org. IOTA-1 is JustAnIota\'s compact message format and can travel inside UAI-1 exchanges, but JustAnIota does not define, own or certify UAI-1.',
		'technical' => 'IOTA-1 defines the line, the L1 envelope, the registry and the validator rules published on this site. When a UAI-1 exchange carries an IOTA-1 message, UAI-1 governs the outer exchange and IOTA-1 governs the message.',
		'deep' => 'Passing the IOTA-1 validator or the IOTA-1 conformance vectors is not UAI-1 conformance. For UAI-1 itself, read UAIX.org.',
		'sections' => [
			[
				'title' => 'Who owns what',
				'items' => [
					'JustAnIota.com: the IOTA-1 format, registry core@1, schemas, vectors, reference implementation, benchmark and tools.',
					'UAIX.org: the UAI-1 protocol, its specification, conformance language and governance.',
				],
			],
		],
	],
	'specification/approximation-and-evidence' => [
		'id' => 60,
		'title' => 'Approximation and Evidence',
		'excerpt' => 'How the English-to-IOTA-1 converter approximates, how it reports what it could not match, and the Protocol5 evidence vocabulary.',
		'plain' => 'IOTA-1 lines are exact. Turning free English into a line is not: the converter on this site makes a best guess and shows what it could not match.',
		'technical' => 'The converter keeps literals exactly (numbers, quantities, dates, times, identifiers, quoted text, URLs), matches registry phrases longest first, picks the act from the sentence form, and puts unmatched words in rest="..." so nothing disappears silently. It reports a coverage score.',
		'deep' => 'Conversion from prose is informative tooling, not part of IOTA-1 conformance. Agents that speak IOTA-1 write lines directly; the converter helps people see what a line would look like.',
		'sections' => [
			[
				'title' => 'How the converter works',
				'items' => [
					'Normalize the input to NFC and split it into sentences.',
					'Take exact literals first: quoted text, URLs, dates and times (5pm becomes 17:00), quantities (30 seconds becomes 30s), names with digits or hyphens (job 4821 becomes job-4821).',
					'Match registry labels and synonyms longest first, then simple word forms (failed matches fail).',
					'Choose the act from the sentence: questions become ASK, imperatives REQ, "let\'s" PRO, "ok" ACC, "no" REJ, "done" DONE, statements INF.',
					'Assign head, object and roles from the order of the words and the role words found (by, to, before, due ...). A clause starting with "and" plus an action becomes a new statement.',
					'Put unmatched words in rest="..." and report coverage = matched words ÷ content words.',
				],
			],
			[
				'title' => 'Review rule',
				'items' => [
					'A converted line is a candidate. Read its gloss before sending it.',
					'Low coverage means the registry lacks the words: use text literals, DEF a session concept, or propose a registry addition.',
					'The glyph view (codes shown as their registry glyphs) is for people only; the line always uses codes.',
				],
			],
			[
				'title' => 'Protocol5 evidence vocabulary',
				'paragraphs' => [
					'Protocol5.com runs the separate .NET experiment in approximate retrieval over public Unicode symbols. Its results use these terms, which JustAnIota keeps as evidence vocabulary.',
				],
				'items' => [
					'Result modes: DatabaseOnly, CachedSemantic, Hybrid, AiAssisted, RoundTripApproximate.',
					'Evidence fields: segment trace (raw text, lookup key, match level), ranked alternatives and ranking lanes, vector coverage, unknown rate, live_ai_used, round-trip drift.',
					'Public Protocol5 endpoints are read-only; population happens in local tooling with recorded sources, models, dimensions and hashes.',
					'Approximate results say so, and low confidence shows as warnings or alternatives, never as certainty.',
				],
			],
		],
	],
	'registry' => [
		'id' => 14,
		'title' => 'Registry / Mapping System',
		'excerpt' => 'Controlled mapping records for compact identifiers, localized descriptions, ambiguity handling, and reversibility notes.',
		'plain' => 'The registry is where compact strings get meaning.',
		'technical' => 'Registry records map identifiers to definitions, allowed profiles, localized labels, public symbol candidates, examples, negative cases, reversibility levels, and validator expectations.',
		'deep' => 'Neither Unicode nor PUA assigns JustAnIota semantics. PUA is private-use only, and public meaning must be carried by the registry plus validation evidence.',
		'sections' => [
			[
				'title' => 'Registry entry requirements',
				'items' => [
					'Stable ID and human-readable label.',
					'Plain-English definition.',
					'Allowed profiles and payload positions.',
					'Locale notes and direction-sensitive warnings.',
					'Positive examples, negative examples, and validator issue behavior.',
				],
			],
		],
		'components' => [
			'registry-explorer',
		],
	],
	'schemas' => [
		'id' => 16,
		'title' => 'Schemas',
		'excerpt' => 'Shape rules for JustAnIota envelopes, registry references, validator input, and export records.',
		'plain' => 'Schemas check whether a message has the right shape before anyone interprets its meaning.',
		'technical' => 'They require fields such as profile, UAI target version, locale, normalization, registry, and payload, then leave semantic interpretation to registry and validator layers.',
		'deep' => 'A schema cannot prove semantic correctness by itself. It proves structure; registry lookup and validation prove whether a compact mapping is acceptable for the declared profile.',
		'sections' => [
			[
				'title' => 'Schema jobs',
				'items' => [
					'Reject missing required metadata.',
					'Separate readable source forms from compact export forms.',
					'Preserve validator reports as evidence instead of hidden state.',
					'Allow future server-side validators without changing the page structure.',
				],
			],
		],
	],
	'examples' => [
		'id' => 18,
		'title' => 'Examples',
		'excerpt' => 'Readable source, registry expansion, compact candidate, and validator output for JustAnIota message workflows.',
		'plain' => 'Examples show the same message in readable and compact forms.',
		'technical' => 'Each example should include source text, envelope metadata, registry mappings, validator output, and at least one negative case.',
		'deep' => 'Do not use examples as proof of universal semantic equivalence. They are fixtures for a declared profile and registry version.',
		'sections' => [
			[
				'title' => 'Current example pattern',
				'paragraphs' => [
					'Source: "Request human review for the validator result." Registry candidates: request_review, human_review, validator_result. Compact demo: IOTA:REQ_REVIEW:VAL_RESULT.',
				],
				'code' => "Readable -> registry candidates -> validation report -> compact demo\n\"Request human review for the validator result.\" -> request_review + validator_result -> warnings: none -> IOTA:REQ_REVIEW:VAL_RESULT",
			],
		],
	],
	'tools' => [
		'id' => 20,
		'title' => 'Tools',
		'excerpt' => 'JustAnIota Converter, Concept Bridge Console, Validator / Encoder, registry exploration, and developer-facing inspection tools.',
		'plain' => 'Tools turn the messaging model into something you can inspect and test.',
		'technical' => 'The browser tools use the IOTA-1 reference implementation and registry core@1: they convert English to lines, validate lines and JSON envelopes, explore the registry, and extract keyless data from HTML. No server API is involved.',
		'deep' => 'They are not a hosted UAI-1 validator, certification service, or protocol authority. They are JustAnIota implementation surfaces for building on top of UAI.',
		'sections' => [
			[
				'title' => 'Tool map',
				'items' => [
					'Concept Bridge Console: source text, locale, normalization, registry candidates, warnings.',
					'JustAnIota Converter: English in, IOTA-1 line out, with coverage, unmatched words, JSON form, digest, glosses and byte counts.',
					'Validator / Encoder: a line, a JSON envelope or a whole session transcript in; issue codes, canonical line, JSON, digest and glosses out.',
					'HTML Keyless Extractor: HTML source parsing, visible-text cleanup, and positional keyless array output.',
					'Registry Explorer: search registry core@1 by code, label, synonym or kind, in English or Chinese.',
					'Export Pack: planned evidence bundle for release review.',
				],
			],
			[
				'title' => 'Technology display guidance',
				'items' => [
					'Show the approach through working surfaces first: source text, envelope, registry match, validator issue, compact candidate, and drift.',
					'Keep Protocol5 evidence as read-only or imported documentation until a reviewed package or API record is available.',
					'When an output is approximate, expose mode, ranking lane, score, warning, live-AI status, vector coverage, unknown rate, and source-atlas evidence instead of hiding uncertainty.',
				],
			],
		],
		'components' => [
			'semantic-unit-converter',
			'concept-bridge',
			'html-keyless-extractor',
			'validator-encoder',
			'registry-explorer',
		],
	],
	'tools/concept-bridge' => [
		'id' => 62,
		'title' => 'Concept Bridge Console',
		'excerpt' => 'Human-in-the-loop console for source text, locale metadata, registry candidates, ambiguity review, and export readiness.',
		'plain' => 'The Concept Bridge Console helps a reviewer move from plain text to controlled mapping candidates.',
		'technical' => 'It exposes source locale, normalization, tokenization, segment evidence, registry matches, ambiguity, PUA warnings, and export readiness before any compact output is trusted.',
		'deep' => 'Embedding or hashing systems may suggest candidates, but deterministic registry approval is what gives a compact identifier public meaning.',
		'sections' => [
			[
				'title' => 'Console columns',
				'items' => [
					'Source panel for natural-language input and locale metadata.',
					'Bridge panel for registry candidates, ambiguity, and review status.',
					'Bit/export panel for compact preview, warnings, and evidence packaging.',
				],
			],
		],
		'components' => [
			'concept-bridge',
		],
	],
	'tools/validator' => [
		'id' => 64,
		'title' => 'Validator',
		'excerpt' => 'Browser validator for IOTA-1 lines, JSON envelopes and session transcripts, with issue codes, canonical forms, digests and glosses.',
		'plain' => 'The validator tells you whether an IOTA-1 message is valid, and if not, exactly what is wrong.',
		'technical' => 'It runs the reference implementation: grammar, L1 shape, canonical numbers and dates, registry codes and units, aliases, references, text warnings and, for transcripts, session rules.',
		'deep' => 'Passing this check means the message conforms to IOTA-1 1.0.0-alpha.2. It is not UAI-1 conformance, certification, or UAIX.org approval.',
		'sections' => [
			[
				'title' => 'Validation pipeline',
				'items' => [
					'Detect the input: a line, a JSON envelope, or several lines (a session transcript).',
					'Parse and report the first syntax error with its code and position.',
					'Check registry codes, units, flags, act requirements, aliases and references.',
					'Warn on missing time zones, text heads, case mistakes, private-use and hidden characters.',
					'Show the canonical line, the RFC 8785 JSON, the digest, and the English and Chinese glosses.',
				],
			],
		],
		'components' => [
			'validator-encoder',
		],
	],
	'tools/encoder' => [
		'id' => 66,
		'title' => 'JustAnIota IOTA-1 Bidirectional Semantic Converter',
		'excerpt' => 'Converts English to IOTA-1 lines and back to English and Chinese glosses, with the JSON form, digest and a size comparison.',
		'plain' => 'The JustAnIota Converter turns English into an IOTA-1 line and turns lines back into English or Chinese.',
		'technical' => 'English to line is approximate and reports coverage and unmatched words; line to JSON and line to gloss are exact and deterministic.',
		'deep' => 'Conversion must not invent meaning. Unmatched words stay visible in rest="...", and the glyph view is display only.',
		'sections' => [
			[
				'title' => 'Converter stages',
				'items' => [
					'Normalize to NFC and split sentences.',
					'Keep exact literals: numbers, quantities, dates, times, names, quoted text, URLs.',
					'Match registry phrases longest first, then simple word forms.',
					'Pick the act from the sentence form and assign head, object and roles.',
					'Validate the line and show its JSON form, digest and glosses.',
					'Decode any line or JSON envelope into English and Chinese.',
				],
			],
		],
		'components' => [
			'semantic-unit-converter',
			'validator-encoder',
		],
	],
	'tools/registry-explorer' => [
		'id' => 68,
		'title' => 'Registry Explorer',
		'excerpt' => 'Search registry core@1: codes, kinds, English and Chinese labels, definitions, synonyms and display glyphs.',
		'plain' => 'The Registry Explorer shows the mapping records behind compact output.',
		'technical' => 'A compact token is usable only when its registry entry, profile, version, examples, negative cases, and validator behavior are visible.',
		'deep' => 'Registry entries should prefer assigned public symbols for public output. Private-use characters remain private-use, and the registry plus envelope carry meaning.',
		'sections' => [
			[
				'title' => 'Explorer jobs',
				'items' => [
					'Find a stable ID from a label, definition, code point, or example.',
					'Separate lossless lexical mappings from lossy concept candidates.',
					'Show whether a unit is public, vendor/session, or local debug scope.',
					'Keep registry policy visible before encoder output is reused.',
				],
			],
		],
		'components' => [
			'registry-explorer',
		],
	],
	'tools/html-keyless-extractor' => [
		'id' => 70,
		'title' => 'HTML Keyless Extractor',
		'excerpt' => 'Browser-only prototype for converting pasted HTML into raw DOM evidence, cleaned text records, and positional keyless arrays.',
		'plain' => 'The HTML Keyless Extractor turns HTML source into a reviewable compact-data candidate without treating markup as semantic truth.',
		'technical' => 'It separates raw parse evidence, cleaned visible text, normalization choice, registry candidates, warnings, and the final positional array so a reviewer can see what was preserved and what was compressed.',
		'deep' => 'This is a local implementation prototype. It does not replace schema validation, signed registry snapshots, production canonicalization, or UAIX.org protocol authority.',
		'sections' => [
			[
				'title' => 'Extractor stages',
				'items' => [
					'Parse pasted HTML in the browser and inventory source tags.',
					'Remove script-like and invisible source concerns from the visible-text candidate.',
					'Normalize text with NFC or NFKC and split it into reviewable units.',
					'Keep registry matches separate from the positional keyless array.',
					'Warn when raw HTML evidence and cleaned text are not enough for production reuse.',
				],
			],
		],
		'components' => [
			'html-keyless-extractor',
		],
	],
	'tools/converter' => [
		'id' => 72,
		'title' => 'JustAnIota Converter',
		'excerpt' => 'Approximate conversion from English to IOTA-1 lines, with exact decoding back to English and Chinese.',
		'plain' => 'The converter turns short English messages into IOTA-1 lines you can check and send.',
		'technical' => 'It keeps literals exact, matches registry core@1 phrases, builds the line, and shows coverage, unmatched words, the JSON form and the glosses.',
		'deep' => 'A converted line is a candidate. Read its gloss before sending it; agents that speak IOTA-1 write lines directly.',
		'sections' => [
			[
				'title' => 'Conversion boundary',
				'items' => [
					'Phrase matches come from registry core@1.',
					'Unmatched words go to rest="..." so nothing disappears silently.',
					'Line, JSON and gloss conversions are exact; only English to line is approximate.',
					'Protocol5 private vectors and SQL/LM Studio state are not used by this tool.',
				],
			],
		],
		'components' => [
			'semantic-unit-converter',
		],
	],
	'tools/normalization-notes' => [
		'id' => 74,
		'title' => 'Normalization Notes',
		'excerpt' => 'Public notes for Unicode normalization, locale, direction, invisible controls, and registry matching in IOTA-1 demos.',
		'plain' => 'Normalization makes text comparable before a registry lookup.',
		'technical' => 'The public demo defaults to NFC, allows NFKC as an explicit review choice, and reports when normalized input differs from raw input.',
		'deep' => 'Normalization is a transport and canonicalization rule. It does not assign semantic authority; the registry record and validation evidence do that.',
		'sections' => [
			[
				'title' => 'Review rules',
				'items' => [
					'Default to NFC for public demo records.',
					'Use NFKC only when compatibility folding is intentional and reviewed.',
					'Keep locale and direction visible on envelopes.',
					'Warn on bidi controls, variation selectors, invisible controls, and private-use characters.',
				],
			],
		],
	],
	'tools/security-notes' => [
		'id' => 76,
		'title' => 'Security Notes',
		'excerpt' => 'Security and publishable-payload guidance for compact candidates, HTML extraction, validation, and registry projection.',
		'plain' => 'Compact messages can hide risk, so every public demo keeps warnings visible.',
		'technical' => 'The site escapes all output, runs its tools in the browser without a server API, blocks its internal folders from the web, and keeps vectors, embeddings, private corpora, hidden codebooks, SQL Server fields and LM Studio fields out of public files.',
		'deep' => 'Security notes support review; they are not a guarantee of prevention, certification, or third-party endorsement.',
		'sections' => [
			[
				'title' => 'Default blocks',
				'items' => [
					'No execution of pasted HTML.',
					'No public registry mutation endpoints.',
					'No live SQL Server vectors, LM Studio calls, private embeddings, or private semantic corpora.',
					'No hidden bilingual tables or unexplained codebooks as semantic authority.',
				],
			],
		],
	],
	'specification/schemas' => [
		'id' => 78,
		'title' => 'Schemas',
		'excerpt' => 'The JSON Schema for the IOTA-1 L1 envelope, and the rules only the validator can check.',
		'plain' => 'The schema lets any JSON tool check the shape of an IOTA-1 message in its JSON form.',
		'technical' => 'envelope.schema.json (JSON Schema 2020-12) describes the L1 envelope: iota, msg, statements, frames, typed values, header fields and limits it can express. The reference validator adds the rules a schema cannot state.',
		'deep' => 'Rules outside the schema: numbers equal to their shortest decimal form, dates that exist, nesting depth, codes present in the declared registries, ? only in ASK, alias and reference resolution, session negotiation and downgrades.',
		'sections' => [
			[
				'title' => 'Use it',
				'code' => 'python3 -m pip install jsonschema
python3 -c "import json,jsonschema; jsonschema.validate(json.load(open(\'msg.json\')), json.load(open(\'envelope.schema.json\')))"

node iota1.js check \'{"iota":1,"msg":[{"act":"ACK"}]}\'',
				'code_lang' => 'sh',
			],
			[
				'title' => 'Value objects',
				'table' => [
					'head' => [
						'Shape',
						'Meaning',
					],
					'rows' => [
						[
							'"review"',
							'registry code',
						],
						[
							'{"id":"feature-x"}',
							'identifier',
						],
						[
							'{"text":"…"}',
							'exact text',
						],
						[
							'{"qty":30,"unit":"s"}',
							'quantity',
						],
						[
							'{"time":"17:00Z"}',
							'date or time',
						],
						[
							'{"range":[1,5]}',
							'range',
						],
						[
							'{"alias":"j"}',
							'session alias',
						],
						[
							'{"ref":"m3"}',
							'message reference',
						],
						[
							'null',
							'asked slot',
						],
						[
							'{"head":"result","of":"check"}',
							'nested frame',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Files',
				'links' => [
					[
						'envelope.schema.json',
						'/iota-1/envelope.schema.json',
						'JSON Schema (2020-12) for the L1 envelope.',
					],
					[
						'iota1.js',
						'/iota-1/iota1.js',
						'Reference implementation for browsers and Node, with a command line. No dependencies.',
					],
				],
			],
		],
	],
	'specification/registry' => [
		'id' => 80,
		'title' => 'Registry',
		'excerpt' => 'Registry core@1: 263 shared concept codes with English and Chinese labels, plus the acts, roles, units, header fields and warnings of IOTA-1.',
		'plain' => 'The registry is the shared vocabulary. Both agents look up the same codes, so "review" means the same thing to each of them, whatever language their people speak.',
		'technical' => 'core@1 lists each concept\'s code, kind, English and Chinese labels, definition, optional synonyms for converters and an optional display glyph. Kinds: party 9, action 87, thing 82, quality 25, state 18, time 10, flag 10, error 22. 75 concepts have an assigned Unicode glyph for display.',
		'deep' => 'Codes are never reused with a different meaning. New registry versions only add codes, so a message valid under core@1 stays valid under core@2. Retired codes stay listed as deprecated. Glyphs are display only; the line always uses codes.',
		'sections' => [
			[
				'title' => 'Concept kinds',
				'table' => [
					'head' => [
						'Kind',
						'Codes',
						'Examples',
					],
					'rows' => [
						[
							'party',
							'9',
							'me you human user agent team owner reviewer',
						],
						[
							'action',
							'87',
							'run stop pause resume retry wait start finish',
						],
						[
							'thing',
							'82',
							'task job step goal result output input data',
						],
						[
							'quality',
							'25',
							'total average high medium low more less same',
						],
						[
							'state',
							'18',
							'ok fail pass pending running done blocked ready',
						],
						[
							'time',
							'10',
							'now today tomorrow yesterday asap soon later eod',
						],
						[
							'flag',
							'10',
							'urgent all again dry quiet verbose force draft',
						],
						[
							'error',
							'22',
							'bad_syntax unknown_act unknown_concept bad_literal bad_number unknown_unit unknown_alias unknown_ref',
						],
					],
					'code' => [
						0,
						2,
					],
				],
			],
			[
				'title' => 'Beyond core@1',
				'items' => [
					'Session concepts: DEF x.triage "sort new issues by urgency" defines x.triage until BYE.',
					'Other registries: declare them with reg=core@1,acme@2 and use their codes as acme.rotate. Codes from undeclared namespaces are errors.',
					'Missing a common concept? Propose it through the contact page; additions arrive in the next registry version.',
				],
			],
			[
				'title' => 'Files',
				'links' => [
					[
						'core-registry.json',
						'/iota-1/core-registry.json',
						'Registry core@1: 263 concepts, 13 acts, 25 roles, 19 units, header fields, warnings, limits.',
					],
				],
			],
		],
		'components' => [
			'registry-explorer',
		],
	],
	'specification/examples' => [
		'id' => 82,
		'title' => 'Examples',
		'excerpt' => 'Worked IOTA-1 messages with the English they replace: requests, questions, reports, negotiation, ranges, aliases, errors and downgrades.',
		'plain' => 'Each example shows an IOTA-1 line and the concise English it replaces. Paste any line into the Validator to see its JSON form, digest and gloss.',
		'technical' => 'All examples are valid IOTA-1 1.0.0-alpha.2 and pass the reference validator. Lines without the marker would be valid inside a channel opened with HI.',
		'deep' => 'The conformance vectors hold the exact expected JSON, digest and gloss for many of these forms.',
		'sections' => [
			[
				'title' => 'Request with a deadline',
				'paragraphs' => [
					'Run the test suite on branch feature-x and report failures to me by 17:00 UTC.',
				],
				'code' => 'ɩ1 REQ run test in feature-x REQ report fail to me due 17:00Z',
			],
			[
				'title' => 'Status question and answer',
				'paragraphs' => [
					'What is the status of job 4821? / Job 4821 is running, 62% done, expected at 17:30 UTC.',
				],
				'code' => 'ɩ1 ASK status of job-4821 is ? | id=q1
ɩ1 INF job-4821 is running eta 17:30Z prog 62%',
			],
			[
				'title' => 'Result report with exact names',
				'paragraphs' => [
					'Tests finished: 140 passed, 3 failed: test_login_timeout, test_cache_eviction, test_unicode_paths.',
				],
				'code' => 'ɩ1 DONE test in feature-x is fail n 3 INF fail is #test_login_timeout,#test_cache_eviction,#test_unicode_paths INF pass n 140',
			],
			[
				'title' => 'Cause, with numbers kept exact',
				'paragraphs' => [
					'It failed because the auth service took 31 seconds; the limit is 30 seconds.',
				],
				'code' => 'ɩ1 INF fail because (time of auth-service is 31s max 30s)',
			],
			[
				'title' => 'Negotiation',
				'paragraphs' => [
					'I propose 2026-12-23 at 15:00 UTC for 30 minutes. / Accepted for Ana. / Accepted for Ben; send the invite with a video link.',
				],
				'code' => 'ɩ1 PRO meeting at 2026-12-23T15:00Z len=30min | id=c4
ɩ1 ACC for Ana
ɩ1 ACC for Ben REQ send meeting with link via email',
			],
			[
				'title' => 'Ranges',
				'paragraphs' => [
					'Ana is free on 2026-12-21 10:00-12:00 UTC and 2026-12-23 14:00-16:00 UTC.',
				],
				'code' => 'ɩ1 INF Ana is available at 2026-12-21T10:00Z..12:00Z,2026-12-23T14:00Z..16:00Z',
			],
			[
				'title' => 'Session alias and concept',
				'paragraphs' => [
					'Define a short name for a long URL and a session concept, then use both.',
				],
				'code' => 'ɩ1 DEF $u https://docs.example.com/q3-board-report DEF x.triage "sort new issues by urgency"
ɩ1 REQ review $u REQ x.triage issue',
			],
			[
				'title' => 'Refusing to guess',
				'paragraphs' => [
					'The receiver does not know "triage" and says so instead of guessing.',
				],
				'code' => 'ɩ1 REQ triage issue | id=m4
ɩ1 ERR unknown_concept is "triage" | re=m4',
			],
			[
				'title' => 'Stated downgrade',
				'paragraphs' => [
					'A peer that cannot produce the agreed line level sends JSON and says why.',
				],
				'code' => '{"iota":1,"msg":[{"act":"DONE","head":"test","is":"fail","n":3}],"dg":"cannot"}',
			],
			[
				'title' => 'Try them',
				'links' => [
					[
						'Validator',
						'page:tools/validator',
						'Paste a line or JSON envelope.',
					],
					[
						'Conformance vectors',
						'/iota-1/vectors.json',
					],
				],
			],
		],
	],
	'specification/conformance' => [
		'id' => 100,
		'title' => 'Conformance',
		'excerpt' => 'IOTA-1 conformance classes and levels, and the 79 vectors every implementation runs.',
		'plain' => 'An implementation conforms when it passes the published vectors for what it claims to do.',
		'technical' => 'Classes: producer, consumer, converter, validator. Levels: core (L1 JSON), compact (line and JSON), session (adds HI, DEF, references and downgrade rules). vectors.json holds 79 cases: 27 parse, 3 json, 31 error, 9 validate, 9 session.',
		'deep' => 'Before IOTA-1 leaves alpha, at least two independently written implementations must pass every vector and exchange messages with each other.',
		'sections' => [
			[
				'title' => 'Classes',
				'table' => [
					'head' => [
						'Class',
						'MUST',
					],
					'rows' => [
						[
							'producer',
							'Emit lines or envelopes that validate against the declared registries; copy literals exactly; never emit a silent downgrade.',
						],
						[
							'consumer',
							'Parse lines and envelopes, apply DEF, references and limits, and answer unknown codes with ERR instead of guessing.',
						],
						[
							'converter',
							'Convert line to JSON and back without loss and produce the canonical line and digest.',
						],
						[
							'validator',
							'Report the error and warning codes the vectors expect.',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Levels',
				'table' => [
					'head' => [
						'Level',
						'Covers',
					],
					'rows' => [
						[
							'core',
							'L1 JSON envelopes only.',
						],
						[
							'compact',
							'L0 lines and L1 envelopes.',
						],
						[
							'session',
							'Compact plus HI negotiation, DEF, references, implicit replies and stated downgrades.',
						],
					],
					'code' => [
						0,
					],
				],
			],
			[
				'title' => 'Run the vectors',
				'code' => 'node iota1.js vectors vectors.json
79 passed, 0 failed (IOTA-1 1.0.0-alpha.2, core@1)',
				'code_lang' => 'sh',
				'paragraphs' => [
					'Each vector names its kind. parse: input line, expected canonical line, L1 JSON, digest and optionally gloss and warnings. json: L1 to line. error: the first error code. validate: all issue codes. session: issue codes per message, final level, resolved aliases.',
				],
			],
			[
				'title' => 'Claiming conformance',
				'code' => 'Conforms to IOTA-1 1.0.0-alpha.2
Classes: producer, consumer
Level: session
Vectors: vectors.json for 1.0.0-alpha.2, all passed',
			],
			[
				'title' => 'Files',
				'links' => [
					[
						'vectors.json',
						'/iota-1/vectors.json',
						'79 conformance vectors with expected lines, JSON, digests, glosses and error codes.',
					],
					[
						'iota1.js',
						'/iota-1/iota1.js',
						'Reference implementation for browsers and Node, with a command line. No dependencies.',
					],
					[
						'envelope.schema.json',
						'/iota-1/envelope.schema.json',
						'JSON Schema (2020-12) for the L1 envelope.',
					],
				],
			],
		],
	],
	'specification/benchmarks' => [
		'id' => 102,
		'title' => 'Benchmarks',
		'excerpt' => 'Measured: in our benchmark, IOTA-1 lines use 64.2% fewer tokens than minified JSON and about the same tokens as concise English. In the first agent test, agents used more tokens in IOTA-1 than in concise English.',
		'plain' => 'We wrote 25 agent-to-agent messages three ways (concise English, minified JSON and IOTA-1) and counted tokens with two widely used tokenizers.',
		'technical' => 'In the published benchmark (25 agent-to-agent messages in three conversations), IOTA-1 lines used 64.2% fewer tokens than the same messages as minified JSON and 14% fewer bytes than concise English. Against concise English the token count was close: 8.9% fewer once a session was open, 2.9% more when the two HI messages that open each session are counted (o200k_base tokenizer). Those lines were written by JustAnIota. In the first agent test (2026-12-16, Claude Opus 5.5 on both sides, 30 conversations), agents that wrote IOTA-1 themselves completed every task and kept every literal, but used 7.5% to 116.2% more tokens than the same agents in concise English. Every line parses deterministically without a model call, at about 182,970 messages per second on one thread.',
		'deep' => 'Tokens were counted with js-tiktoken (cl100k_base and o200k_base). Other model families tokenize differently. The corpus was written by JustAnIota; the English is concise but natural, as a capable agent writes it. This benchmark measures size and parse cost, not task success: the agent test kit measures that.',
		'sections' => [
			[
				'title' => 'Totals',
				'table' => [
					'head' => [
						'Form',
						'o200k_base tokens',
						'cl100k_base tokens',
						'UTF-8 bytes',
					],
					'rows' => [
						[
							'Concise English',
							'481',
							'481',
							'1701',
						],
						[
							'Minified JSON (L1)',
							'1383',
							'1325',
							'3818',
						],
						[
							'IOTA-1 line, marker on every message',
							'575',
							'565',
							'1563',
						],
						[
							'IOTA-1 line in a session, HI included',
							'495',
							'488',
							'1463',
						],
						[
							'IOTA-1 line in a session, after HI',
							'438',
							'431',
							'1373',
						],
					],
					'code' => [],
				],
			],
			[
				'title' => 'By conversation (o200k_base tokens)',
				'table' => [
					'head' => [
						'Conversation',
						'Messages',
						'English',
						'JSON',
						'IOTA-1 (HI included)',
					],
					'rows' => [
						[
							'CI failure triage (planner and coder agents)',
							'10',
							'165',
							'493',
							'158',
						],
						[
							'Data report handoff (analyst and writer agents)',
							'8',
							'163',
							'486',
							'178',
						],
						[
							'Meeting negotiation (two assistant agents)',
							'7',
							'153',
							'404',
							'159',
						],
						[
							'All',
							'25',
							'481',
							'1383',
							'495',
						],
					],
					'code' => [],
				],
			],
			[
				'title' => 'What the numbers mean',
				'items' => [
					'Against JSON, the structured format agents use today, IOTA-1 saves 64.2% of tokens and 61.7% of bytes for the same information.',
					'Against concise English, tokens are close in this benchmark: 8.9% fewer after the HI exchange and 2.9% more with it. That is below the 15% bar our evaluation research sets for a token-only benefit.',
					'These lines were written by JustAnIota. In the first agent test, agents writing their own IOTA-1 used 7.5% to 116.2% more tokens than their own concise English, so a token saving over English is not shown. What IOTA-1 gives that English does not: a structure programs can check without a model call, a shared vocabulary across languages, and a lossless JSON form. Results and transcripts: Agent Test Kit page.',
					'Parse cost: about 182,970 messages per second on one thread (Node v22.23.5, one thread).',
					'Where lines lost tokens: ISO date-times (about 12 tokens each), quoted text and nested lists. Where they won: acknowledgements, requests and results with many exact names.',
				],
			],
			[
				'title' => 'Reproduce',
				'code' => 'npm install js-tiktoken
node benchmark.mjs <folder with iota1.js and core-registry.json> benchmark-corpus.json',
				'code_lang' => 'sh',
				'links' => [
					[
						'benchmark.json',
						'/iota-1/benchmark.json',
						'Measured token and byte counts for every benchmark message.',
					],
					[
						'benchmark-corpus.json',
						'/iota-1/benchmark-corpus.json',
						'The benchmark conversations.',
					],
					[
						'benchmark.mjs',
						'/iota-1/benchmark.mjs',
						'The script that produced benchmark.json.',
					],
				],
			],
		],
	],
	'specification/agent-test-kit' => [
		'id' => 104,
		'title' => 'Agent Test Kit',
		'excerpt' => 'How to test IOTA-1 between two AI agents, and the results of the first test: every task completed and every literal kept, at more tokens than concise English.',
		'plain' => 'Give two agents the primer, give them a task, let them talk in IOTA-1, then run the same task in plain English and compare. The first test is published below with every transcript.',
		'technical' => 'Each run records the transcript. node iota1.js session transcript.txt checks every line (valid rate, errors, downgrades). Score task success, exact-literal preservation, valid-line rate, turns and tokens for both arms.',
		'deep' => 'A result counts as a benefit for a task class only if IOTA-1 uses at least 15% fewer tokens than the comparison arm with no loss in task success and every literal preserved. Results that miss the bar are published the same way.',
		'sections' => [
			[
				'title' => 'Setup',
				'items' => [
					'Two agents, A and B, on any models. Load primer.txt into both (about 1,700 tokens).',
					'Arm 1: they talk only in IOTA-1 lines. Arm 2: the same task in concise English. Optional arm 3: JSON messages.',
					'Same models, same task text, same number of runs per arm (at least 5; more for small differences). Only agent A ends the session.',
				],
			],
			[
				'title' => 'Agent instructions',
				'code' => 'You are agent {self}. You talk to agent {peer} only in IOTA-1 lines.
Rules: read the IOTA-1 primer below; send exactly one line per message; never
guess a code you do not know (answer ERR unknown_concept); copy every name,
number and time exactly; no prose. Only agent A ends the session: when the task
is complete, A ends its last line with BYE.
Task: {task}
--- IOTA-1 primer ---
{contents of https://justaniota.com/iota-1/primer.txt}',
			],
			[
				'title' => 'Tasks',
				'items' => [
					'CI triage: A asks B to run tests on a branch, B reports named failures and a cause with numbers, A asks for a fix and a pull request.',
					'Data handoff: A asks B for a report on a file with specific metrics; B reports exact figures and a URL; A asks for edits.',
					'Scheduling: A and B negotiate a meeting from two calendars with time windows and agree on one slot.',
					'Your own: any multi-turn handoff with names, numbers, dates and at least one decision.',
				],
			],
			[
				'title' => 'Scoring',
				'table' => [
					'head' => [
						'Measure',
						'How',
					],
					'rows' => [
						[
							'task success',
							'After the conversation each agent fills in a fixed questionnaire; every answer of both agents must match the facts.',
						],
						[
							'literal preservation',
							'Share of names, numbers, quantities, dates and URLs that arrive exactly as sent.',
						],
						[
							'valid-line rate',
							'node iota1.js session transcript.txt: lines that pass ÷ all lines.',
						],
						[
							'tokens',
							'Sum over both agents\' messages with the same tokenizer for every arm.',
						],
						[
							'turns',
							'Messages until the task is done.',
						],
					],
					'code' => [],
				],
			],
			[
				'title' => 'Check a transcript',
				'code' => 'node iota1.js session transcript.txt
1 ok   line   ɩ1 HI | v=1.0.0-alpha.2
2 ok   line   HI
3 ok   line   REQ run test in feature-x',
				'code_lang' => 'sh',
			],
			[
				'title' => 'Results: agent test 1 (2026-12-16)',
				'paragraphs' => [
					'Claude Opus 5.5 talked to Claude Opus 5.5: 30 conversations, 5 per task in each arm, IOTA-1 1.0.0-alpha.2 with primer revision 1. The test was run by a separate agent with a fixed kit and re-scored here with the same scorer; the digests of the kit, primer and prompts match. Tokens are o200k_base counts of the messages only.',
				],
				'table' => [
					'head' => [
						'Task',
						'IOTA-1 tokens',
						'English tokens',
						'IOTA-1 vs English',
						'Success IOTA-1',
						'Success English',
						'Valid IOTA-1 lines',
						'Meets bar',
					],
					'rows' => [
						[
							'CI triage',
							'228.8',
							'212.8',
							'7.5% more',
							'5 of 5',
							'5 of 5',
							'78%',
							'no',
						],
						[
							'Data handoff',
							'272',
							'125.8',
							'116.2% more',
							'5 of 5',
							'3 of 5',
							'66%',
							'no',
						],
						[
							'Scheduling',
							'214.4',
							'141.8',
							'51.2% more',
							'5 of 5',
							'5 of 5',
							'100%',
							'no',
						],
					],
					'code' => [],
				],
				'links' => [
					[
						'agent-test-1.json',
						'/iota-1/agent-test-1.json',
						'Agent test 1: conditions, scores, where the tokens went, every invalid line and all 30 transcripts.',
					],
				],
			],
			[
				'title' => 'What the first test showed',
				'items' => [
					'Task success: IOTA-1 completed all 15 conversations; concise English 13 of 15. Both English failures were data handoffs in which the data agent closed the session before the second request. The kit allowed that, so it is a flaw in the kit, not in English; kit r2 lets only agent A close the session.',
					'Literals: no name, number, time or URL changed in either arm. In one scheduling run the IOTA-1 agents agreed on a start and len=60min without writing the end time; both still answered it correctly.',
					'Valid lines: 65 of 84 IOTA-1 messages. 10 invalid lines came from one gap in the primer: it said a dot makes a bare identifier, but a lowercase file name such as returns_nov.csv reads as a namespaced code and needs #. 4 put v= on lines other than HI, 3 used codes that are not in core@1 (order, id), 1 answered a message id that was never sent, and 2 failed only because a line they relied on had been rejected. No agent sent ERR unknown_concept.',
					'Tokens: IOTA-1 used more tokens than concise English on all three tasks, so no task meets the bar. The English data-handoff mean includes the two failed runs, which ended early; the three successful English runs averaged 153 tokens against 272 for IOTA-1.',
					'Why: most IOTA-1 lines carried header fields (id=, re=, v=, reg=) that the format makes optional, the ɩ1 marker was often repeated after HI, and data handoffs defined session concepts with DEF for names used once. The IOTA-1 agents also asked one thing per message, while the English agents asked for everything at once: IOTA-1 took 3.4 to 7 messages per conversation, English 2.6 to 4.',
					'Limits: one model on both sides, 5 runs per cell, and relay mode, in which every turn went to a new sub-agent with its own large base prompt. A second model and a small model were planned but could not be run. These numbers say nothing about other models.',
				],
			],
			[
				'title' => 'Where the IOTA-1 tokens went (test 1, mean per conversation)',
				'table' => [
					'head' => [
						'Task',
						'IOTA-1 total',
						'Header fields',
						'ɩ1 markers',
						'DEF statements',
						'Everything else',
						'English total',
					],
					'rows' => [
						[
							'CI triage',
							'228.8',
							'49',
							'19.2',
							'0',
							'160.6',
							'212.8',
						],
						[
							'Data handoff',
							'272',
							'36.4',
							'9.6',
							'50.6',
							'175.4',
							'125.8',
						],
						[
							'Scheduling',
							'214.4',
							'37.8',
							'10.2',
							'0',
							'166.4',
							'141.8',
						],
					],
					'code' => [],
				],
			],
			[
				'title' => 'What changed after test 1',
				'items' => [
					'Primer revision 2, for the same language (1.0.0-alpha.2): the identifier rule now matches the validator; v= goes on HI only; header fields only when pointing back to an older message; one message for all questions and one for all answers; DEF only for names used three times or more; only the side that opened the session ends it. New examples show # on dotted file names and results returned on DONE.',
					'Kit r2: only agent A ends the session in both arms, the scheduling check no longer needs a written end time, and the scorer reports knock-on errors separately.',
					'Not changed yet: new registry codes (order, id). One case each is not enough; the next test decides. For an expected value, the primer now shows expected=10usd, the form the agents chose most often.',
					'Next: the same tasks with primer revision 2, on more than one model, and the reasoning-transfer test below.',
				],
			],
			[
				'title' => 'Planned: reasoning-transfer test',
				'paragraphs' => [
					'The handoff tests above measure whether the final facts arrive. The purpose of IOTA-1 is wider: to carry a whole line of reasoning from one agent to another, more fully per token than English. The next test measures that. It has not been run; there are no results yet.',
				],
				'items' => [
					'One-way transfer: a sender agent gets private notes holding a whole line of reasoning (conclusions with confidence, the observations behind them, rival explanations ruled out with their evidence, premises taken without checking, open questions, and which step waits on which) and sends one message within a budget of 50, 100 or 200 tokens. Anything over the budget is cut before delivery.',
					'A receiver agent that never sees the notes answers questions about that reasoning from the message alone, then reads a continuation of the reasoning and names the one step that contradicts the message.',
					'Every value asked about is drawn from a seed, so it cannot be guessed. A control with no message measures guessing.',
					'Arms: the published IOTA-1 1.0.0-alpha.2, a draft revision, English told to carry the same items, concise English, and JSON. All arms get the same notes and questions.',
					'Scores: the share of the reasoning recovered (per item and per kind of item), planted-error detection, recovery per 100 delivered tokens at each budget, the share of valid IOTA-1 messages, and the billed cost per transfer with and without prompt caching.',
					'The rule for keeping a draft change is fixed before the results: it must recover at least as much as English carrying the same items at every budget, and more per token at 100 or 200 tokens. Results will be published here as measured, including results that miss the rule.',
				],
			],
			[
				'title' => 'Report',
				'items' => [
					'Models and versions, tokenizer, number of runs, per-arm means and spread for every measure, and every failed or invalid line.',
					'Send results through the contact page; they shape the next alpha.',
				],
			],
			[
				'title' => 'Files',
				'links' => [
					[
						'primer.txt',
						'/iota-1/primer.txt',
						'Everything an agent needs to speak IOTA-1, in about 1,700 tokens (revision 2). Paste it into the agent\'s instructions.',
					],
					[
						'iota1.js',
						'/iota-1/iota1.js',
						'Reference implementation for browsers and Node, with a command line. No dependencies.',
					],
					[
						'agent-test-1.json',
						'/iota-1/agent-test-1.json',
						'Agent test 1: conditions, scores, where the tokens went, every invalid line and all 30 transcripts.',
					],
				],
			],
		],
	],
	'references' => [
		'id' => 22,
		'title' => 'References',
		'excerpt' => 'Top-level reference path for JustAnIota citation and source-boundary guidance.',
		'plain' => 'References explain what can be cited as current JustAnIota public truth.',
		'technical' => 'Cite JustAnIota pages, registry records, schema files, fixtures, and release notes before citing strategy drafts or implementation experiments.',
		'deep' => 'External references such as Unicode, ISO 10646, DID, VC, JSON Schema, and UAI context are plumbing and context, not automatic JustAnIota semantic authority.',
		'sections' => [
			[
				'title' => 'Citation boundary',
				'items' => [
					'JustAnIota.com publishes IOTA-1 public tooling and demo records.',
					'UAIX.org controls UAI-1 authority.',
					'Protocol5 private engine work remains outside this site.',
				],
			],
		],
	],
	'related-links' => [
		'id' => 24,
		'title' => 'Related Links',
		'excerpt' => 'Top-level related-link path for adjacent standards, tooling, and implementation context.',
		'plain' => 'Related links are context, not control.',
		'technical' => 'Use them to understand encoding, schema, provenance, identity, and implementation environments while keeping JustAnIota claims tied to local evidence.',
		'deep' => 'IOTA Foundation, DID, VC, and hierarchy anchoring are optional future provenance plumbing, not required for this implementation pass.',
		'sections' => [
			[
				'title' => 'Useful categories',
				'items' => [
					'Unicode and ISO 10646 for text encoding context.',
					'JSON Schema for public record validation.',
					'UAIX.org for UAI-1 authority.',
					'Protocol5 documentation for private experiment evidence after review.',
				],
			],
		],
	],
	'reports' => [
		'id' => 26,
		'title' => 'Reports',
		'excerpt' => 'Background source notes and reviewed implementation reports for JustAnIota.',
		'plain' => 'Reports are background until promoted into current pages, code, schemas, tests, or release notes.',
		'technical' => 'The current implementation pass promoted the publishable parts of the Protocol5 and semantic-decoupling strategy docs into registry-backed tooling on this site.',
		'deep' => 'Do not treat dropped reports, old chats, or private experiment notes as public authority without review and traceable promotion.',
		'sections' => [
			[
				'title' => 'Report handling',
				'items' => [
					'Summarize accepted material.',
					'Promote only publishable claims.',
					'Keep private vectors, corpora, SQL details, and LM Studio operations out of this site.',
				],
			],
		],
	],
	'coding-agents-guide' => [
		'id' => 28,
		'title' => 'Coding Agents Guide',
		'excerpt' => 'Top-level guide for coding agents working with JustAnIota public handoff records.',
		'plain' => 'Coding agents should start from public handoff records, not private chat memory.',
		'technical' => 'Read AGENTS.md, readme.human, .uai files, active file handoff indexes, and public boundary pages before changing code or claims.',
		'deep' => 'Agent work must keep the public tooling on this site separate from private Protocol5 semantic-engine experiments.',
		'sections' => [
			[
				'title' => 'Agent rules',
				'items' => [
					'Use wp-content themes, plugins, mu-plugins, docs, schemas, and fixtures for site behavior.',
					'Do not edit wp-admin or wp-includes.',
					'Do not expose secrets or private payloads.',
					'Verify converter, validator, registry, and discovery routes after changes.',
				],
			],
		],
	],
	'openai-handoff-guide' => [
		'id' => 30,
		'title' => 'OpenAI Handoff Guide',
		'excerpt' => 'Top-level guide for OpenAI/Codex-compatible handoff while keeping durable project memory in the repository.',
		'plain' => 'OpenAI or Codex can run the work; the repository keeps durable project memory.',
		'technical' => 'Use the handoff files to seed context, then write accepted facts back into code, docs, tests, .uai progress, or public pages.',
		'deep' => 'Runtime traces, generated summaries, and private prompts are not public authority until reviewed and promoted.',
		'sections' => [
			[
				'title' => 'Handoff loop',
				'items' => [
					'Load project handoff context.',
					'Perform bounded implementation work.',
					'Run targeted checks.',
					'Update durable evidence and report limitations.',
				],
			],
		],
	],
	'context-budget-guide' => [
		'id' => 32,
		'title' => 'Context Budget Guide',
		'excerpt' => 'Top-level guide for keeping JustAnIota handoff context compact and current.',
		'plain' => 'Keep startup context focused on current truth and active constraints.',
		'technical' => 'Long reports, old chats, and historical snapshots belong in cold memory until a reviewed fact is promoted.',
		'deep' => 'Do not let broad research notes silently widen public support or certification claims.',
		'sections' => [
			[
				'title' => 'Budget rule',
				'items' => [
					'Hot memory: current facts, constraints, decisions, progress, and tests.',
					'Cold memory: background reports, old drafts, and long evidence snapshots.',
					'Promotion path: reviewed change to code, docs, schema, fixture, release note, or public page.',
				],
			],
		],
	],
	'file-handoff' => [
		'id' => 34,
		'title' => 'File Handoff',
		'excerpt' => 'Top-level guide for dropped-file intake, review disposition, and archive boundaries.',
		'plain' => 'File Handoff makes dropped local files visible before broad work starts.',
		'technical' => 'Each active file needs a disposition: apply now, convert to roadmap/progress state, archive as duplicate, defer with reason, ask for clarification, or block as out of scope.',
		'deep' => 'Dropped files are review inputs only. They are not public truth, trusted content, release evidence, or permission to execute code.',
		'sections' => [
			[
				'title' => 'Current active buckets',
				'items' => [
					'agent-file-handoff/Content for candidate public or editorial material.',
					'agent-file-handoff/Improvement for audits, SEO, QA, bugs, and site improvements.',
					'agent-file-handoff/Archive for processed originals.',
				],
			],
		],
	],
	'starter-evidence-notes' => [
		'id' => 36,
		'title' => 'Starter Evidence Notes',
		'excerpt' => 'Starter evidence pattern for registry-backed IOTA-1 examples, validation reports, and compact payload review.',
		'plain' => 'Starter evidence is the minimum proof packet behind a compact demo output.',
		'technical' => 'It should show the source text, the IOTA-1 line, its digest, the registry version, the validator report, the gloss, and any unmatched words.',
		'deep' => 'Evidence notes keep a converted line inspectable; they do not certify that the line says what the source meant.',
		'sections' => [
			[
				'title' => 'Evidence fields',
				'items' => [
					'Profile and registry digest.',
					'Segment trace and matched registry candidates.',
					'Evidence notes and usage notes from each record.',
					'Validation report and recommended fixes.',
					'Explicit approximation boundary.',
				],
			],
		],
	],
	'governance/roadmap' => [
		'id' => 84,
		'title' => 'Roadmap',
		'excerpt' => 'Governance-scoped roadmap entry for current, next, and future JustAnIota work.',
		'plain' => 'The roadmap keeps future ideas out of current support claims.',
		'technical' => 'Current work: IOTA-1 1.0.0-alpha.2 with registry core@1, schema, vectors, reference implementation, benchmark, agent test kit and browser tools. Next: agent-to-agent test results and a second independent implementation.',
		'deep' => 'Future provenance plumbing such as DID, VC, hierarchy anchoring, SDKs, hosted APIs, and formal certification remains optional until public evidence exists.',
		'sections' => [
			[
				'title' => 'Next implementation chunk',
				'items' => [
					'Agent-to-agent tests with the agent test kit, published with their numbers.',
					'Richer registry governance workflow.',
					'OpenAPI export generated from live routes.',
					'Public fixture pack tied to validator examples.',
				],
			],
		],
	],
	'implementations' => [
		'id' => 38,
		'title' => 'Implementation / Dev Docs',
		'excerpt' => 'Developer documentation for building IOTA-1 tooling on JustAnIota while preserving the UAI-1 protocol boundary.',
		'plain' => 'Implementation pages explain how to build and test JustAnIota tools.',
		'technical' => 'Developers should keep UAI ownership, route behavior, registry versions, schemas, validation reports, and release notes aligned.',
		'deep' => 'Reference implementations should publish fixtures before public support claims. A working local prototype is not a certification badge or protocol endorsement.',
		'sections' => [
			[
				'title' => 'Developer surfaces',
				'items' => [
					'Plain PHP publication surface for canonical pages and locale routing.',
					'Browser tools for first-pass validation, HTML extraction, and encoding review.',
					'.NET bridge planning for strict parsing and service integration.',
					'Fixture and evidence packs for future regression checks.',
				],
			],
		],
	],
	'implementations/wordpress-and-protocol5' => [
		'id' => 86,
		'title' => 'JustAnIota.com and Protocol5 Tracks',
		'excerpt' => 'Implementation-track explanation separating the JustAnIota.com authority surface from the Protocol5 approximate semantic experiment.',
		'plain' => 'JustAnIota.com is the IOTA-1 authority surface and public workbench. Protocol5 is the .NET experiment track for approximate public-symbol retrieval.',
		'technical' => 'The JustAnIota.com track publishes the IOTA-1 specification, registry, schema, vectors, reference implementation, benchmark and browser tools. The Protocol5 track now carries facade-led .NET/C#/SQL Server experiment work for phrase-first segmentation, public-symbol descriptor search, category-corpus lookup, seed-vs-SQL ranking demos, read-only API/status surfaces, embedding experiments, database-only fallback, and evaluation reports.',
		'deep' => 'The two tracks must not blur claims: JustAnIota owns IOTA-1 authority language and public records, while Protocol5 must report approximate ranked results with provenance, scores, segment evidence, drift, and live-AI disclosure before any support language widens.',
		'sections' => [
			[
				'title' => 'JustAnIota.com track',
				'items' => [
					'Owns the canonical IOTA-1 public pages, discovery files, launch-readiness records, and reader-facing explanations.',
					'Runs the JustAnIota IOTA-1 Bidirectional Semantic Converter in the browser on the reference implementation and registry core@1.',
					'Needs no server API: every tool works from static files.',
					'Receives Protocol5 evidence as reviewed vocabulary and documentation, not as a live SQL mutation dependency.',
					'Publishes validation reports and warnings instead of claiming certification or UAIX.org approval.',
				],
			],
			[
				'title' => 'Protocol5 track',
				'items' => [
					'Implements the .NET experiment with explicit facade contracts, logic services, ADO.NET repositories, SQL Server category corpus lookup, and optional LM Studio embedding assistance.',
					'Uses UCD, CLDR, Unihan, public metadata, approved grapheme or emoji sequences, Category.Categories, Category.Words, Category.ISO10646, and English anchors as evidence sources.',
					'Exposes read-only public endpoints for status, conversion, meaning, similarity, round-trip, ranking demo, and category corpus search.',
					'Preserves database-only mode as a required fallback and discloses embedding or live-AI assistance when used.',
					'Returns ranked candidates with provenance, ranking lanes, evidence summaries, vector coverage, unknown rate, and drift metrics rather than promising exact translation.',
					'Keeps embedding population in local desktop or script tooling, not public web mutation routes.',
				],
			],
			[
				'title' => 'Protocol5 API boundary',
				'items' => [
					'Public status may report SQL corpus reachability, table rows, embedded rows, vector dimensions, seed count, and whether live embedding is configured.',
					'Public search and ranking-demo routes are evidence surfaces: they compare and query stored vectors but do not train, populate, approve, certify, or rewrite registries.',
					'Local population tooling owns embedding generation, model selection, dimensions, source-field choice, private connection strings, and write access to SQL vector columns.',
					'JustAnIota authority pages decide which durable evidence vocabulary becomes part of the IOTA-1 public record.',
				],
			],
			[
				'title' => 'Technology advances to show without overclaiming',
				'items' => [
					'Phrase-first segmentation and maximal stored-segment lookup as an explainable bridge between plain English and compact candidates.',
					'Candidate ranking lanes that separate seed registry matches, category rows, word rows, ISO10646 public-symbol rows, and fallback evidence.',
					'Source-evidence atlas counts so a reviewer can see whether a candidate came from public Unicode assignment, plain-language descriptors, category corpus, word corpus, or English anchors.',
					'Segment-vector summaries such as dimensions, magnitude, preview coordinates, vector coverage, and unknown rate when stored vectors are part of the experiment.',
					'Seed-only versus SQL-backed ranking demos that reveal when a richer corpus changes output or top-candidate choice.',
					'Database-only fallback and local-only population boundaries so public pages do not imply live training, public mutation, or exact translation.',
				],
			],
			[
				'title' => 'Shared release rule',
				'items' => [
					'Do not move roadmap ideas into public support language until code, docs, examples, tests, release notes, and discovery records agree.',
					'Do not use private-use characters, raw Unicode numbers, or model token IDs as semantic authority.',
					'Every public result should preserve mode, score, provenance, Unicode sequence, registry reference, segment trace, source atlas, vector evidence, warnings, and live-AI status when available.',
				],
			],
		],
	],
	'governance' => [
		'id' => 40,
		'title' => 'Governance / Trust',
		'excerpt' => 'Trust boundaries, compatibility labels, review rules, and protocol-ownership limits for JustAnIota.',
		'plain' => 'Governance keeps JustAnIota honest about what it controls.',
		'technical' => 'The site can govern its own tools, registries, examples, implementation profiles, release notes, and claims. It does not govern UAI-1.',
		'deep' => 'Every support claim should name its profile, registry version, fixture coverage, validator behavior, unsupported cases, and release trail.',
		'sections' => [
			[
				'title' => 'Trust rules',
				'items' => [
					'Use ɩ.com as the visual brand and JustAnIota.com as the canonical domain.',
					'Name UAIX.org as the UAI-1 authority when UAI-1 is discussed.',
					'Do not claim universal semantic language behavior from Unicode or PUA.',
					'Do not imply certification, endorsement, SDK, CLI, hosted validator, or protocol control without public evidence.',
				],
			],
			[
				'title' => 'Positioning rule',
				'items' => [
					'Use strategic language only when it points back to current surfaces: authority pages, converter behavior, validator evidence, implementation notes, discovery files, or roadmap boundaries.',
					'Describe security value as review support and evidence visibility, not guaranteed prevention.',
					'Separate current support from roadmap and partnership ambitions on every public-facing page.',
				],
			],
		],
	],
	'governance/changelog' => [
		'id' => 88,
		'title' => 'Changelog',
		'excerpt' => 'Dated record of JustAnIota content, tooling, registry, validation, and claim-boundary changes.',
		'plain' => 'The changelog records what changed on JustAnIota.',
		'technical' => 'Entries may describe pages, prototypes, registry examples, validator behavior, logo assets, and launch-readiness work, but they must not widen protocol ownership claims.',
		'deep' => 'Any entry that mentions UAI-1 should preserve the authority boundary: UAIX.org controls the protocol; JustAnIota implements and demonstrates tooling on top of it.',
		'sections' => [
			[
				'title' => 'Current change focus',
				'items' => [
					'Replace inherited UAIX identity with JustAnIota product language.',
					'Keep the official transparent logo asset family in use.',
					'Publish JustAnIota Converter, Concept Bridge, Validator, registry, and implementation records.',
					'Publish the HTML Keyless Extractor as the first concrete browser tool from the keyless JSON and HTML intake reports.',
					'Make Unicode, PUA, registry, schema, and validator boundaries explicit.',
				],
			],
		],
	],
	'governance/policy-and-security' => [
		'id' => 90,
		'title' => 'Policy and Security',
		'excerpt' => 'Security posture for Unicode handling, compact payloads, PUA limits, registry trust, and validator evidence.',
		'plain' => 'Compact messages can hide problems, so validation checks are part of the product.',
		'technical' => 'Policy requires strict UTF-8, explicit normalization, visible registry references, warnings for invisible or directional controls, and clear unsupported cases.',
		'deep' => 'PUA output is private-use only and must not be presented as a public Unicode assignment or standard character semantics.',
		'sections' => [
			[
				'title' => 'Default security checks',
				'items' => [
					'Reject malformed JSON and malformed UTF-8 before mapping.',
					'Warn on bidi controls, variation selectors, invisible controls, and PUA in open profiles.',
					'Keep raw, normalized, and display forms separate in reports.',
					'Attach validator evidence before release claims widen.',
				],
			],
		],
	],
	'governance/privacy-and-data' => [
		'id' => 92,
		'title' => 'Privacy and Data',
		'excerpt' => 'Privacy posture for source text, compact payloads, validator reports, logs, and export evidence.',
		'plain' => 'Short payloads can still carry sensitive meaning.',
		'technical' => 'Tools should avoid hidden logging of source text, compact payloads, registry choices, or validator reports unless a public policy explicitly says otherwise.',
		'deep' => 'Future hosted tools need a data-retention policy before accepting real user payloads.',
		'sections' => [
			[
				'title' => 'Data boundaries',
				'items' => [
					'Browser prototypes run locally in the page.',
					'Do not submit secrets or private payloads into prototype tools.',
					'Do not treat screenshots as durable validation evidence.',
				],
			],
		],
	],
	'governance/analytics' => [
		'id' => 94,
		'title' => 'Analytics',
		'excerpt' => 'Measurement posture for a compact-message tools site without silent payload collection.',
		'plain' => 'Analytics should measure whether the site works, not capture message contents by default.',
		'technical' => 'For prototype tools, source text, compact payloads, registry choices, validation reports, and exported envelopes should stay local unless a future hosted tool publishes a clear policy and consent path.',
		'deep' => 'Operational metrics can cover page health, tool errors, route behavior, and aggregate usage. Semantic payloads and registry proposals need separate review, retention, and security controls.',
		'sections' => [
			[
				'title' => 'Default measurement boundary',
				'items' => [
					'Do not log source text from the browser prototypes by default.',
					'Do not treat compact payloads as anonymous just because they are short.',
					'Measure route health, JavaScript errors, and aggregate tool engagement separately from message content.',
					'Publish retention and review rules before accepting hosted registry submissions.',
				],
			],
		],
	],
	'governance/accessibility' => [
		'id' => 96,
		'title' => 'Accessibility',
		'excerpt' => 'Accessibility requirements for dense specifications, tool consoles, locale handling, code blocks, and validation reports.',
		'plain' => 'Dense technical tools still need to be readable and operable.',
		'technical' => 'Pages should use semantic headings, keyboard-reachable controls, visible focus, labeled form fields, and validation output that does not depend on color alone.',
		'deep' => 'Symbol previews need textual names and code point displays because glyph rendering varies by platform and private-use characters may render as blank boxes.',
		'sections' => [
			[
				'title' => 'Tool UI requirements',
				'items' => [
					'Every control has a visible label.',
					'Outputs update in an aria-live region.',
					'Warnings are text, not only color.',
					'Long code blocks and tables remain scrollable on mobile.',
				],
			],
		],
	],
	'governance/launch-readiness' => [
		'id' => 98,
		'title' => 'Launch Readiness',
		'excerpt' => 'Production checklist for ɩ.com branding, JustAnIota canonical hosting, UAI authority boundaries, tools, locale paths, and metadata.',
		'plain' => 'Launch readiness means the site answers what JustAnIota is without overclaiming.',
		'technical' => 'Before public launch, homepage, about, specification, tools, implementation, governance, press, metadata, and locale paths must agree on the same product definition.',
		'deep' => 'No page should assign UAI-1 ownership to JustAnIota, turn Unicode into a semantic layer, or give PUA characters public meaning outside controlled profiles.',
		'sections' => [
			[
				'title' => 'Go-live checklist',
				'items' => [
					'ɩ.com visually emphasized; JustAnIota.com canonical in URLs and metadata.',
					'UAIX.org named as UAI-1 protocol authority.',
					'Tools pages have visible prototype functionality and clear current/future boundaries.',
					'Registry, schemas, examples, validator, and governance records agree.',
					'Logo assets remain official and transparent.',
					'Strategic positioning page, public discovery manifest, sitemap, external documentation guide, and press copy agree on the same bounded value proposition.',
				],
			],
		],
	],
	'press' => [
		'id' => 42,
		'title' => 'Press',
		'excerpt' => 'Approved descriptions, logo guidance, domain explanation, and non-claim boundaries for ɩ.com / JustAnIota.',
		'plain' => 'ɩ.com is the brand. JustAnIota.com is the canonical domain.',
		'technical' => 'Describe JustAnIota as a platform for compact, structured, language-agnostic AI messaging tools built on Unicode constraints, registries, canonicalization, validation systems, and UAI-oriented implementation work.',
		'deep' => 'Avoid wording that assigns UAI-1 control to JustAnIota or treats Unicode, PUA, or compact symbols as universal semantics.',
		'sections' => [
			[
				'title' => 'Strategic positioning language',
				'items' => [
					'Use: JustAnIota is middleware for compact AI-message evidence, registry-backed meaning, and validator-first review.',
					'Use: JustAnIota is best suited to agent handoffs, edge AI messaging, compliance review, and implementation teams that need compact payloads without losing provenance.',
					'Use: Protocol5 is the experiment track for approximate ranked public-symbol retrieval and vector evidence that can feed JustAnIota documentation after review.',
					'Avoid: exact translation, certified security, universal semantic language, hosted enterprise service, or UAI-1 protocol authority claims.',
				],
			],
			[
				'title' => 'Approved short description',
				'paragraphs' => [
					'ɩ.com is the public brand for JustAnIota, a canonical JustAnIota.com platform for compact, structured, language-agnostic AI messaging tools that implement and demonstrate UAI-oriented workflows.',
				],
			],
		],
	],
	'roadmap' => [
		'id' => 44,
		'title' => 'Roadmap',
		'excerpt' => 'Current and planned work for JustAnIota tools, registry depth, validator evidence, implementation docs, and launch readiness.',
		'plain' => 'The roadmap keeps IOTA-1 authority records ahead of implementation experiments.',
		'technical' => 'Near-term work is authority-page alignment, phrase-aware tool evidence, registry examples, validator behavior, implementation docs, and launch QA.',
		'deep' => 'Planned work becomes current support only when pages, code, fixture evidence, validation behavior, and release notes agree.',
		'sections' => [
			[
				'title' => 'Build order',
				'items' => [
					'Homepage and About authority positioning.',
					'IOTA-1 (ɩ≃1) profile and UAI-1 boundary records.',
					'Tools: JustAnIota Converter, Concept Bridge, HTML Keyless Extractor, Validator, and segment evidence surfaces.',
					'Implementation and developer docs that route Protocol5 evidence back to JustAnIota authority pages.',
					'Governance, trust, launch readiness, and press.',
				],
			],
			[
				'title' => 'Strategic roadmap',
				'items' => [
					'Short term: make the positioning page, About, IOTA-1 profile, tools, implementation docs, discovery metadata, and press language agree.',
					'Near term: publish OpenAPI-style route notes, fixture examples, validator issue examples, and protocol-boundary guidance before claiming broad developer integration.',
					'Mid term: add reviewed package import/export, richer registry snapshots, and Protocol5 evidence summaries as documentation or read-only displays.',
					'Future: consider SDKs, CLIs, hosted APIs, open-core services, partnerships, and formal governance only after public code, ownership, support, and release evidence exist.',
				],
			],
		],
	],
	'news' => [
		'id' => 46,
		'title' => 'News',
		'excerpt' => 'Dated JustAnIota updates for content, tools, validation, registry work, and implementation milestones.',
		'plain' => 'News explains what changed.',
		'technical' => 'Current truth remains on the canonical specification, registry, tools, implementation, governance, and changelog records.',
		'deep' => 'Posts should not widen UAI, protocol-control, security, certification, or support claims without matching evidence.',
		'sections' => [],
	],
];
