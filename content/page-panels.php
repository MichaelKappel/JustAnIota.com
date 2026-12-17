<?php
/**
 * Per-page reading aids shown around the page content.
 *
 *   guidance   "How to use this page" dossier text.
 *   support    Support panel: eyebrow, title, summary, cards[], links_title,
 *              links[] (the first four also become dossier buttons, and all of
 *              them are listed in the sidebar), plus an optional copyable code
 *              block (code_label, code_title, code, code_note, copy_label).
 *              "{site}" inside code is replaced with the configured site URL.
 *   operating  Optional sections: "matrix" tables (columns + rows with links)
 *              and "steps" lists.
 *
 * Wording rule: this site is JustAnIota (ɩ.com), the IOTA-1 authority record.
 * UAIX.org is a related but separate site that controls the UAI-1 protocol;
 * mention it only in that role.
 */

defined( 'JAI_ROOT' ) || exit;

return [
	'home' => [
		'guidance' => 'Use the home page to choose a path: read the IOTA-1 profile, open a browser tool, or check the governance boundary.',
	],
	'get-started' => [
		'guidance' => 'Use this page to move from orientation into the IOTA-1 profile, the registry, and the browser tools in a sensible order.',
		'support' => [
			'eyebrow' => 'Fastest Path',
			'title' => 'From first read to a checked IOTA-1 envelope',
			'summary' => 'Read the profile, look up the registry records behind a compact token, then run one message through the browser tools and keep the result with the record you checked.',
			'cards' => [
				[
					'eyebrow' => 'Read boundary',
					'title' => 'One profile, one registry',
					'detail' => 'Start with the IOTA-1 (ɩ≃1) profile and keep the matching registry records in view, so every compact token points back to a definition.',
				],
				[
					'eyebrow' => 'Run proof',
					'title' => 'Validator-backed first evidence',
					'detail' => 'Load the sample envelope in the Validator, run it, then load the invalid sample to see which warnings and errors the checks raise.',
				],
				[
					'eyebrow' => 'Carry forward',
					'title' => 'Keep claims inside the boundary',
					'detail' => 'Before repeating support language, check Governance and the UAI-1 boundary page: JustAnIota controls IOTA-1, and UAIX.org controls UAI-1.',
				],
			],
			'links_title' => 'Start here',
			'links' => [
				[
					'label' => 'IOTA-1 Specification',
					'detail' => 'The canonical JustAnIota compact-message profile.',
					'url' => '/specification/iota-1/',
				],
				[
					'label' => 'Registry',
					'detail' => 'Where compact identifiers get controlled meaning.',
					'url' => '/registry/',
				],
				[
					'label' => 'Validator',
					'detail' => 'Check a candidate envelope in your browser.',
					'url' => '/tools/validator/',
				],
				[
					'label' => 'JustAnIota Converter',
					'detail' => 'Turn English source into visible IOTA-1 tokens and back.',
					'url' => '/tools/encoder/',
				],
				[
					'label' => 'Starter Evidence Notes',
					'detail' => 'The minimum proof packet behind a demo output.',
					'url' => '/starter-evidence-notes/',
				],
				[
					'label' => 'UAI-1 Boundary',
					'detail' => 'What JustAnIota targets but does not control.',
					'url' => '/specification/uai-1/',
				],
			],
		],
	],
	'about' => [
		'guidance' => 'Use this page for what JustAnIota is, what it controls, and where its responsibility stops, before you cite or extend the IOTA-1 record.',
		'support' => [
			'eyebrow' => 'Mission',
			'title' => 'Read JustAnIota as the IOTA-1 authority record, not the UAI-1 protocol site',
			'summary' => 'JustAnIota (ɩ.com) publishes the IOTA-1 profile, registry drafts, examples and browser tools. UAIX.org is a related but separate site that controls the UAI-1 protocol.',
			'cards' => [
				[
					'eyebrow' => 'What this page does',
					'title' => 'Frame the site before the deeper record',
					'detail' => 'Use About to explain what JustAnIota controls, what it builds on, and why every compact message here needs a profile, a registry record and validator output.',
				],
				[
					'eyebrow' => 'Related, not the same',
					'title' => 'UAIX.org is a separate site',
					'detail' => 'JustAnIota targets UAI-1 but does not publish, certify or speak for it. When UAI-1 itself is the topic, UAIX.org is the source.',
				],
				[
					'eyebrow' => 'Where to go next',
					'title' => 'Move into the working record',
					'detail' => 'Continue to Get Started, the IOTA-1 profile, Tools and Governance, so evaluation rests on pages and tools you can inspect.',
				],
			],
			'links_title' => 'Orientation links',
			'links' => [
				[
					'label' => 'Get Started',
					'detail' => 'Recommended first reading path.',
					'url' => '/get-started/',
				],
				[
					'label' => 'IOTA-1 Specification',
					'detail' => 'The canonical JustAnIota profile.',
					'url' => '/specification/iota-1/',
				],
				[
					'label' => 'Tools',
					'detail' => 'Browser tools for conversion, validation and registry lookup.',
					'url' => '/tools/',
				],
				[
					'label' => 'Governance',
					'detail' => 'What JustAnIota governs and what it does not.',
					'url' => '/governance/',
				],
			],
		],
	],
	'about/what-we-are-building' => [
		'guidance' => 'Use this page for what exists now, what the project is trying to learn, and which claims it does not make.',
	],
	'about/strategic-positioning' => [
		'guidance' => 'Use this page for best-fit audiences, differentiation, and the claims to avoid until evidence exists.',
	],
	'about/references' => [
		'guidance' => 'Use this page for citation rules, attribution, and the discovery files that describe this site.',
		'support' => [
			'eyebrow' => 'Citation and Discovery',
			'title' => 'Cite JustAnIota by page path, record code and the ɩ.com brand',
			'summary' => 'Use this page when another reader needs the canonical links, attribution and discovery files for JustAnIota.com, without relying on screenshots or private notes.',
			'cards' => [
				[
					'eyebrow' => 'Current truth',
					'title' => 'Carry the exact public record forward',
					'detail' => 'Link the canonical page path and the record code shown in the page header, such as JAI-SPEC-0056 for the IOTA-1 profile.',
				],
				[
					'eyebrow' => 'Attribution',
					'title' => 'One named public attribution',
					'detail' => 'The current published attribution is Michael Joseph Kappel, MCP. Public contact details are on the Contact page.',
				],
				[
					'eyebrow' => 'Boundary',
					'title' => 'Keep JustAnIota and UAIX.org apart',
					'detail' => 'Cite JustAnIota for IOTA-1 profile records, registry drafts, examples and tools. Cite UAIX.org for UAI-1 protocol authority.',
				],
			],
			'links_title' => 'Reference links',
			'links' => [
				[
					'label' => 'Contact',
					'detail' => 'Public contact channels for Michael Kappel.',
					'url' => '/contact/',
				],
				[
					'label' => 'Governance',
					'detail' => 'What JustAnIota governs.',
					'url' => '/governance/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of changes to the site.',
					'url' => '/governance/changelog/',
				],
				[
					'label' => 'Press',
					'detail' => 'Approved descriptions and brand assets.',
					'url' => '/press/',
				],
			],
			'code_label' => 'Discovery files',
			'code_title' => 'Machine-readable site files',
			'code_note' => 'The sitemap lists every canonical page. Use it instead of query-string links, screenshots or mirrors.',
			'copy_label' => 'Copy URLs',
			'code' => "{site}/sitemap.xml\n{site}/robots.txt\n{site}/site.webmanifest",
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Reference map',
				'subtitle' => 'What a citation or handoff should carry today',
				'summary' => 'Use this table when another reviewer needs the same public record without private notes or screenshots.',
				'columns' => [
					'Area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Attribution and ownership',
						'current' => 'One named public attribution, Michael Joseph Kappel, MCP, plus the canonical pages and the changelog.',
						'links' => [
							[
								'label' => 'Contact',
								'url' => '/contact/',
							],
							[
								'label' => 'Governance',
								'url' => '/governance/',
							],
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
						],
						'future' => 'A wider maintainer roster or governance body is not published.',
					],
					[
						'label' => 'Citation',
						'current' => 'Page path, page title, record code and the visible ɩ.com brand, with JustAnIota.com as the canonical host.',
						'links' => [
							[
								'label' => 'Press',
								'url' => '/press/',
							],
							[
								'label' => 'References',
								'url' => '/references/',
							],
						],
						'future' => 'Do not cite screenshots, draft prompts or inherited source documents as current truth.',
					],
					[
						'label' => 'Discovery',
						'current' => 'The sitemap, robots.txt and web manifest are generated from the same page records the site renders.',
						'links' => [
							[
								'label' => 'sitemap.xml',
								'url' => '/sitemap.xml',
							],
							[
								'label' => 'robots.txt',
								'url' => '/robots.txt',
							],
						],
						'future' => 'No public API or discovery manifest is published beyond these files.',
					],
					[
						'label' => 'Protocol boundary',
						'current' => 'UAIX.org controls UAI-1. JustAnIota targets UAI-1 and documents that boundary.',
						'links' => [
							[
								'label' => 'UAI-1 Boundary',
								'url' => '/specification/uai-1/',
							],
							[
								'label' => 'Related Links',
								'url' => '/about/related-links/',
							],
						],
						'future' => 'JustAnIota does not certify UAI-1 conformance or speak for UAIX.org.',
					],
				],
				'note' => 'Until a public repository or issue tracker is published, the durable handoff is this site plus the record codes and changelog entries attached to it.',
			],
			[
				'type' => 'steps',
				'title' => 'Handoff packet',
				'subtitle' => 'What a public handoff should contain',
				'summary' => 'Use this sequence when another reviewer or contributor needs the current record.',
				'steps' => [
					'Link the canonical page and record code',
					'Name the registry records or tool output involved',
					'Point to the sitemap entry for each page',
					'State the UAI-1 boundary wherever UAI-1 is mentioned',
					'Link the matching changelog entry',
				],
				'note' => 'If a claim cannot be traced to a page, a registry record or tool output on this site, it is not part of the public record yet.',
			],
		],
	],
	'about/related-links' => [
		'guidance' => 'Use this page for adjacent standards and context, including Unicode, ISO 10646, JSON Schema and UAIX.org, without treating them as JustAnIota authority.',
	],
	'contact' => [
		'guidance' => 'Use this page to reach Michael Kappel about JustAnIota, IOTA-1 tooling, or related implementation work.',
	],
	'specification' => [
		'guidance' => 'Use this page to find the IOTA-1 format, its registry, schema, conformance vectors, benchmark and agent test kit, and the machine-readable files under /iota-1/.',
	],
	'specification/iota-1' => [
		'guidance' => 'Use this page as the normative IOTA-1 (ɩ≃1) 1.0.0-alpha.2 definition: the line, the L1 envelope, sessions, errors and limits. Cite it when you implement or describe IOTA-1.',
	],
	'specification/uai-1' => [
		'guidance' => 'Use this page to see how IOTA-1 relates to UAI-1, which UAIX.org, a separate site, controls.',
		'support' => [
			'eyebrow' => 'Authority Boundary',
			'title' => 'JustAnIota targets UAI-1; UAIX.org controls it',
			'summary' => 'UAIX.org is a related site that owns the UAI-1 protocol. IOTA-1 messages can travel inside UAI-1 exchanges; JustAnIota does not redefine, certify or speak for UAI-1.',
			'cards' => [
				[
					'eyebrow' => 'Owned here',
					'title' => 'IOTA-1 format and tools',
					'detail' => 'JustAnIota controls the IOTA-1 format, registry core@1, schema, vectors, reference implementation and the browser tools on this site.',
				],
				[
					'eyebrow' => 'Owned there',
					'title' => 'UAI-1 protocol',
					'detail' => 'UAIX.org controls UAI-1, including its specification, conformance language and governance. Read UAI-1 itself there, not here.',
				],
				[
					'eyebrow' => 'Separate checks',
					'title' => 'IOTA-1 validation is not UAI-1 conformance',
					'detail' => 'Passing the IOTA-1 validator or vectors says nothing about UAI-1 conformance. Check UAI-1 against UAIX.org.',
				],
			],
			'links_title' => 'Read with',
			'links' => [
				[
					'label' => 'IOTA-1',
					'detail' => 'The JustAnIota compact message format.',
					'url' => '/specification/iota-1/',
				],
				[
					'label' => 'Validator',
					'detail' => 'Browser checks for IOTA-1 lines and envelopes.',
					'url' => '/tools/validator/',
				],
				[
					'label' => 'Governance',
					'detail' => 'Claim boundaries for this site.',
					'url' => '/governance/',
				],
				[
					'label' => 'UAIX.org',
					'detail' => 'The separate site that controls UAI-1.',
					'url' => 'https://uaix.org/',
				],
			],
		],
	],
	'specification/approximation-and-evidence' => [
		'guidance' => 'Use this page to see how the English converter approximates and reports unmatched words, and for the Protocol5 evidence vocabulary.',
	],
	'specification/schemas' => [
		'guidance' => 'Use this page for the L1 envelope JSON Schema and the rules only the validator can check.',
	],
	'specification/registry' => [
		'guidance' => 'Use this page for registry core@1, the shared concept codes, and how registries grow without changing old meaning.',
	],
	'specification/examples' => [
		'guidance' => 'Use this page for worked IOTA-1 messages and the English they replace; paste any of them into the Validator.',
	],
	'specification/conformance' => [
		'guidance' => 'Use this page to claim IOTA-1 conformance: pick classes and a level, then pass the vectors.',
	],
	'specification/benchmarks' => [
		'guidance' => 'Use this page for measured token and byte counts of IOTA-1 against concise English and JSON, and how to reproduce them.',
	],
	'specification/agent-test-kit' => [
		'guidance' => 'Use this page to run an IOTA-1 test between two agents and report results that count.',
	],
	'registry' => [
		'guidance' => 'Use this page for how registry records give compact codes meaning, then search registry core@1 in the Registry Explorer.',
	],
	'schemas' => [
		'guidance' => 'Use this page for the shape rules that check JustAnIota envelopes before anyone interprets their meaning.',
	],
	'examples' => [
		'guidance' => 'Use this page for readable and compact forms of the same message, to compare against your own implementation and validator results.',
	],
	'tools' => [
		'guidance' => 'Use this page to run the JustAnIota browser tools: the converter, Concept Bridge, HTML Keyless Extractor, Validator / Encoder and Registry Explorer.',
	],
	'tools/concept-bridge' => [
		'guidance' => 'Use this console to inspect source text, locale and normalization before any compact candidate is trusted.',
	],
	'tools/validator' => [
		'guidance' => 'Use this page to check a candidate JustAnIota envelope in your browser, and keep the report with the record you checked.',
		'support' => [
			'eyebrow' => 'Validation Path',
			'title' => 'Check the envelope here; keep the report with the record',
			'summary' => 'The Validator runs in your browser on the IOTA-1 reference implementation. It checks lines, JSON envelopes and session transcripts and shows issue codes, the canonical line, the digest and glosses.',
			'cards' => [
				[
					'eyebrow' => 'In the browser',
					'title' => 'Checks run in the page',
					'detail' => 'The tool runs its checks in the page and does not send what you paste to a server. Still, do not paste secrets or private payloads into a prototype.',
				],
				[
					'eyebrow' => 'What it checks',
					'title' => 'Shape, Unicode and registry',
					'detail' => 'Line grammar, L1 envelope shape, canonical numbers and dates, registry codes and units, aliases, references, hidden or private-use characters in text, and session rules.',
				],
				[
					'eyebrow' => 'What it is not',
					'title' => 'Not UAI-1 conformance',
					'detail' => 'A passing result is useful evidence for a JustAnIota envelope. It is not UAI-1 conformance, certification or UAIX.org approval.',
				],
			],
			'links_title' => 'Validation inputs',
			'links' => [
				[
					'label' => 'Examples',
					'detail' => 'Readable and compact fixtures.',
					'url' => '/examples/',
				],
				[
					'label' => 'Registry Explorer',
					'detail' => 'Look up the IDs your payload uses.',
					'url' => '/tools/registry-explorer/',
				],
				[
					'label' => 'Schemas',
					'detail' => 'Shape rules for envelopes.',
					'url' => '/schemas/',
				],
				[
					'label' => 'Normalization Notes',
					'detail' => 'NFC, NFKC and control-character rules.',
					'url' => '/tools/normalization-notes/',
				],
			],
		],
	],
	'tools/encoder' => [
		'guidance' => 'Use the converter to turn English source into visible IOTA-1 tokens and decode them back, with the envelope and warnings in view.',
	],
	'tools/registry-explorer' => [
		'guidance' => 'Use the explorer to find a registry record by label, definition, code point or example before reusing a compact token.',
	],
	'tools/html-keyless-extractor' => [
		'guidance' => 'Use the extractor to turn pasted HTML into raw evidence, cleaned text and a keyless array, all inside your browser.',
	],
	'tools/converter' => [
		'guidance' => 'Use this page for the conversion boundary: what the converter matches, what it blocks, and when exact recovery is possible.',
	],
	'tools/normalization-notes' => [
		'guidance' => 'Use this page for the NFC and NFKC defaults and the control characters every tool warns about.',
	],
	'tools/security-notes' => [
		'guidance' => 'Use this page for what the public tools refuse to do and which payloads should never be pasted into them.',
	],
	'references' => [
		'guidance' => 'Use this page for what can be cited as current JustAnIota public truth and what is only context.',
	],
	'related-links' => [
		'guidance' => 'Use this page for adjacent standards and implementation context that support, but never replace, JustAnIota evidence.',
	],
	'reports' => [
		'guidance' => 'Use this page for how background reports are handled before any of their material becomes a public JustAnIota claim.',
	],
	'coding-agents-guide' => [
		'guidance' => 'Use this guide before a coding agent changes code or claims, so it starts from public handoff records rather than chat memory.',
	],
	'openai-handoff-guide' => [
		'guidance' => 'Use this guide to run OpenAI or Codex work while the repository keeps durable project memory.',
	],
	'context-budget-guide' => [
		'guidance' => 'Use this guide to keep startup context small: current facts in hot memory, long reports in cold memory.',
	],
	'file-handoff' => [
		'guidance' => 'Use this guide to give every dropped file a visible disposition before broad work starts.',
	],
	'starter-evidence-notes' => [
		'guidance' => 'Use this page for the minimum proof packet that should travel with any compact demo output.',
	],
	'implementations' => [
		'guidance' => 'Use this page to see how JustAnIota tools are built and tested, and which implementation tracks exist today.',
		'support' => [
			'eyebrow' => 'Implementation Tracks',
			'title' => 'Two tracks, one authority record',
			'summary' => 'JustAnIota.com publishes the IOTA-1 record and the browser tools. Protocol5 is the separate .NET experiment track whose evidence feeds back here after review.',
			'cards' => [
				[
					'eyebrow' => 'This site',
					'title' => 'Pages, registry and browser tools',
					'detail' => 'JustAnIota.com carries the IOTA-1 specification, registry core@1, the published files under /iota-1/, and browser tools that work without a server-side service.',
				],
				[
					'eyebrow' => 'Protocol5',
					'title' => 'Approximate retrieval experiments',
					'detail' => 'Protocol5 explores phrase-first segmentation, public-symbol retrieval and SQL-backed ranking. Its results are approximate and must show provenance, scores and drift.',
				],
				[
					'eyebrow' => 'Evidence first',
					'title' => 'Fixtures before support claims',
					'detail' => 'A track becomes supportable only when code, docs, examples, tests and changelog entries agree. A working prototype is not a certification badge.',
				],
			],
			'links_title' => 'Implementation evidence',
			'links' => [
				[
					'label' => 'JustAnIota.com and Protocol5 Tracks',
					'detail' => 'How the two tracks divide the work.',
					'url' => '/implementations/wordpress-and-protocol5/',
				],
				[
					'label' => 'Approximation and Evidence',
					'detail' => 'Result modes and evidence fields.',
					'url' => '/specification/approximation-and-evidence/',
				],
				[
					'label' => 'Validator',
					'detail' => 'Browser checks for candidate envelopes.',
					'url' => '/tools/validator/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of tool and content changes.',
					'url' => '/governance/changelog/',
				],
			],
		],
	],
	'implementations/wordpress-and-protocol5' => [
		'guidance' => 'Use this page to keep the JustAnIota site track and the Protocol5 experiment track apart when describing results.',
	],
	'governance' => [
		'guidance' => 'Use this page for what JustAnIota governs (its tools, registries, examples and claims) and for the UAI-1 boundary it does not cross.',
		'support' => [
			'eyebrow' => 'Authority Model',
			'title' => 'JustAnIota governs IOTA-1 records, not UAI-1',
			'summary' => 'Governance here covers JustAnIota’s own profile, tools, registry drafts, examples, release notes and claims. UAIX.org, a separate site, governs UAI-1.',
			'cards' => [
				[
					'eyebrow' => 'Published now',
					'title' => 'Single named publisher',
					'detail' => 'The current public authority is the named attribution, the canonical pages and the changelog, kept in step with each other.',
				],
				[
					'eyebrow' => 'Operate carefully',
					'title' => 'Change the record as one surface',
					'detail' => 'When a change touches the profile, registry, examples, tools or policy pages, update the linked pages together and record it in the changelog.',
				],
				[
					'eyebrow' => 'Future work',
					'title' => 'Wider governance comes later',
					'detail' => 'Reviewer rosters, certification programs, SDKs and hosted validators stay future work until they are published with evidence.',
				],
			],
			'links_title' => 'Trust record',
			'links' => [
				[
					'label' => 'Policy and Security',
					'detail' => 'Security checks and the trust-page hub.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Privacy and Data',
					'detail' => 'How tool inputs and site data are handled.',
					'url' => '/governance/privacy-and-data/',
				],
				[
					'label' => 'Accessibility',
					'detail' => 'Readable pages and operable tools.',
					'url' => '/governance/accessibility/',
				],
				[
					'label' => 'Analytics',
					'detail' => 'What the site measures and what it does not.',
					'url' => '/governance/analytics/',
				],
				[
					'label' => 'Launch Readiness',
					'detail' => 'Go-live checklist for brand, hosting, boundary and tools.',
					'url' => '/governance/launch-readiness/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of changes.',
					'url' => '/governance/changelog/',
				],
				[
					'label' => 'References',
					'detail' => 'Attribution and citation rules.',
					'url' => '/about/references/',
				],
			],
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Public operating layer',
				'subtitle' => 'What JustAnIota publishes now, how to verify it, and what is still future work',
				'summary' => 'Use this table as the boundary map for authority, contributor handoff, discovery and trust-significant changes.',
				'columns' => [
					'Operating area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Ownership and decision rights',
						'current' => 'One named public attribution plus aligned canonical pages and changelog entries.',
						'links' => [
							[
								'label' => 'References and Contributors',
								'url' => '/about/references/',
							],
							[
								'label' => 'Contact',
								'url' => '/contact/',
							],
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
						],
						'future' => 'A maintainer roster, partner list or governance body is not published.',
					],
					[
						'label' => 'Contributor intake',
						'current' => 'Contact Michael Kappel with the page path, record code and proposed change; attach tool output when behavior changes.',
						'links' => [
							[
								'label' => 'Contact',
								'url' => '/contact/',
							],
							[
								'label' => 'Validator',
								'url' => '/tools/validator/',
							],
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
						],
						'future' => 'A public issue tracker, mailing list or RFC process is not published.',
					],
					[
						'label' => 'Protocol boundary',
						'current' => 'JustAnIota names UAIX.org as the UAI-1 authority wherever UAI-1 is discussed.',
						'links' => [
							[
								'label' => 'UAI-1 Boundary',
								'url' => '/specification/uai-1/',
							],
							[
								'label' => 'About',
								'url' => '/about/',
							],
						],
						'future' => 'JustAnIota does not certify UAI-1 conformance or speak for UAIX.org.',
					],
					[
						'label' => 'Citation and discovery',
						'current' => 'Canonical /en-us/ page paths, record codes, the sitemap and robots.txt.',
						'links' => [
							[
								'label' => 'References and Contributors',
								'url' => '/about/references/',
							],
							[
								'label' => 'sitemap.xml',
								'url' => '/sitemap.xml',
							],
						],
						'future' => 'Do not rely on query-string links, screenshots or mirrors.',
					],
					[
						'label' => 'Trust-significant changes',
						'current' => 'Privacy, accessibility, analytics and security posture each have a page, and changes are recorded in the changelog.',
						'links' => [
							[
								'label' => 'Policy and Security',
								'url' => '/governance/policy-and-security/',
							],
							[
								'label' => 'Privacy and Data',
								'url' => '/governance/privacy-and-data/',
							],
							[
								'label' => 'Accessibility',
								'url' => '/governance/accessibility/',
							],
							[
								'label' => 'Analytics',
								'url' => '/governance/analytics/',
							],
						],
						'future' => 'Legal, consent-management or security-operations programs are not published.',
					],
				],
				'note' => 'Read the site today as a single-publisher IOTA-1 record with explicit support boundaries and named future work.',
			],
			[
				'type' => 'steps',
				'title' => 'Change path',
				'subtitle' => 'How a change becomes current public truth',
				'summary' => 'Use this sequence when a change affects meaning, tool behavior, support claims or policy posture.',
				'steps' => [
					'Identify the affected page or registry record',
					'Update the page copy and tool behavior together',
					'Attach validator or converter output',
					'State what changed and who is affected',
					'Record it in the changelog',
				],
				'note' => 'Reviewers should not have to reconstruct governance from private chats or screenshots; the page, the tool and the changelog should agree.',
			],
		],
	],
	'governance/roadmap' => [
		'guidance' => 'Use this page for the next implementation chunk and for future work that is not yet a support claim.',
	],
	'governance/changelog' => [
		'guidance' => 'Use this page for the dated record of JustAnIota content, tooling, registry and claim-boundary changes.',
		'support' => [
			'eyebrow' => 'Release Record',
			'title' => 'Read this log as what changed, not as support evidence',
			'summary' => 'The changelog says what changed on JustAnIota, which pages or tools moved, and what readers should re-check.',
			'cards' => [
				[
					'eyebrow' => 'What belongs here',
					'title' => 'Change type and affected records',
					'detail' => 'Record additive, corrective, policy and breaking changes to pages, tools, registry examples and claim boundaries.',
				],
				[
					'eyebrow' => 'Pair with',
					'title' => 'News and implementation notes',
					'detail' => 'Link entries to News for readable summaries and to Implementations for software evidence.',
				],
				[
					'eyebrow' => 'Boundary',
					'title' => 'Never widen UAI-1 claims',
					'detail' => 'Any entry that mentions UAI-1 keeps the boundary: UAIX.org controls the protocol, and JustAnIota builds tools on top of it.',
				],
			],
			'links_title' => 'Release trail',
			'links' => [
				[
					'label' => 'Governance',
					'detail' => 'Authority and change handling.',
					'url' => '/governance/',
				],
				[
					'label' => 'Policy and Security',
					'detail' => 'Trust-significant changes.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Implementations',
					'detail' => 'Current implementation tracks.',
					'url' => '/implementations/',
				],
				[
					'label' => 'News',
					'detail' => 'Readable release summaries.',
					'url' => '/news/',
				],
			],
		],
	],
	'governance/policy-and-security' => [
		'guidance' => 'Use this page for the default security checks on Unicode handling, compact payloads, private-use characters and registry trust.',
		'support' => [
			'eyebrow' => 'Policy Hub',
			'title' => 'Start here for security posture and the dedicated trust pages',
			'summary' => 'This page connects the security checks the tools apply with the dedicated pages for privacy and data, accessibility, analytics and launch readiness.',
			'cards' => [
				[
					'eyebrow' => 'Dedicated pages',
					'title' => 'Each trust area has its own page',
					'detail' => 'Use Privacy and Data, Accessibility, Analytics and Launch Readiness for area-specific posture.',
				],
				[
					'eyebrow' => 'Security discipline',
					'title' => 'Checks travel with the tools',
					'detail' => 'Strict UTF-8, explicit normalization, visible registry references and warnings for invisible or directional controls are built into the tools.',
				],
				[
					'eyebrow' => 'Future work',
					'title' => 'No institutions implied',
					'detail' => 'Consent centers, certification programs and security operations desks are not published and should not be implied.',
				],
			],
			'links_title' => 'Review with',
			'links' => [
				[
					'label' => 'Governance',
					'detail' => 'Authority and change handling.',
					'url' => '/governance/',
				],
				[
					'label' => 'Privacy and Data',
					'detail' => 'How tool inputs and site data are handled.',
					'url' => '/governance/privacy-and-data/',
				],
				[
					'label' => 'Accessibility',
					'detail' => 'Readable pages and operable tools.',
					'url' => '/governance/accessibility/',
				],
				[
					'label' => 'Analytics',
					'detail' => 'Measurement limits.',
					'url' => '/governance/analytics/',
				],
				[
					'label' => 'Launch Readiness',
					'detail' => 'Go-live checklist.',
					'url' => '/governance/launch-readiness/',
				],
				[
					'label' => 'Security Notes',
					'detail' => 'What the public tools refuse to do.',
					'url' => '/tools/security-notes/',
				],
				[
					'label' => 'Normalization Notes',
					'detail' => 'Unicode normalization and control-character rules.',
					'url' => '/tools/normalization-notes/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of trust-significant changes.',
					'url' => '/governance/changelog/',
				],
			],
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Policy hub',
				'subtitle' => 'How the trust pages fit beside the security posture',
				'summary' => 'Use this table when a reviewer needs the whole trust map without assuming infrastructure the site does not publish.',
				'columns' => [
					'Operating area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Unicode and payload checks',
						'current' => 'Tools reject malformed JSON, warn on bidi controls, variation selectors, invisible controls and private-use characters, and keep raw, normalized and display forms apart.',
						'links' => [
							[
								'label' => 'Security Notes',
								'url' => '/tools/security-notes/',
							],
							[
								'label' => 'Normalization Notes',
								'url' => '/tools/normalization-notes/',
							],
							[
								'label' => 'Validator',
								'url' => '/tools/validator/',
							],
						],
						'future' => 'Warnings support review; they are not a guarantee of prevention.',
					],
					[
						'label' => 'Privacy and public data',
						'current' => 'The browser tools run in the page, and the site has no user accounts.',
						'links' => [
							[
								'label' => 'Privacy and Data',
								'url' => '/governance/privacy-and-data/',
							],
							[
								'label' => 'Analytics',
								'url' => '/governance/analytics/',
							],
						],
						'future' => 'Hosted tools that accept real payloads need a published retention policy first.',
					],
					[
						'label' => 'Accessibility',
						'current' => 'Labeled controls, keyboard-reachable tools, aria-live output regions and text warnings.',
						'links' => [
							[
								'label' => 'Accessibility',
								'url' => '/governance/accessibility/',
							],
						],
						'future' => 'No accessibility certification or audit program is published.',
					],
					[
						'label' => 'Hosting and delivery',
						'current' => 'The site is plain PHP with no database; HTTPS, redirects and security headers are set on the web server.',
						'links' => [
							[
								'label' => 'Launch Readiness',
								'url' => '/governance/launch-readiness/',
							],
						],
						'future' => 'No security operations center or incident desk is published.',
					],
				],
				'note' => 'When a trust area changes, update its page, the tool behavior and the changelog together.',
			],
			[
				'type' => 'steps',
				'title' => 'Trust packet',
				'subtitle' => 'How trust-significant changes should travel',
				'summary' => 'Use this sequence when a change affects security checks, data handling or any trust page.',
				'steps' => [
					'Choose the affected trust page',
					'Check the tool or page behavior it describes',
					'Re-run the Validator and converter samples',
					'Update the trust page wording',
					'Record the change in the changelog',
				],
				'note' => 'A trust page is current only when its wording matches what the site and tools actually do.',
			],
		],
	],
	'governance/privacy-and-data' => [
		'guidance' => 'Use this page for how source text, compact payloads, validator reports and logs are handled.',
		'support' => [
			'eyebrow' => 'Privacy Posture',
			'title' => 'Short payloads can still carry sensitive meaning',
			'summary' => 'The browser tools process what you paste inside the page. The site has no user accounts, and a hosted tool would need a published retention policy before accepting real payloads.',
			'cards' => [
				[
					'eyebrow' => 'Local tools',
					'title' => 'Inputs stay in the page',
					'detail' => 'The converter, Concept Bridge, HTML Keyless Extractor, Validator and Registry Explorer run in your browser and do not send what you paste to a server.',
				],
				[
					'eyebrow' => 'Public reading',
					'title' => 'No account walls',
					'detail' => 'Every page and discovery file is readable without signing in.',
				],
				[
					'eyebrow' => 'Future work',
					'title' => 'Retention policy before hosting',
					'detail' => 'A hosted tool that accepts real payloads needs a data-retention policy and a consent path first.',
				],
			],
			'links_title' => 'Review with',
			'links' => [
				[
					'label' => 'Policy and Security',
					'detail' => 'Security checks and the trust-page hub.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Analytics',
					'detail' => 'What the site measures.',
					'url' => '/governance/analytics/',
				],
				[
					'label' => 'References and Contributors',
					'detail' => 'Attribution and discovery files.',
					'url' => '/about/references/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of privacy-significant changes.',
					'url' => '/governance/changelog/',
				],
			],
			'code_label' => 'Discovery files',
			'code_title' => 'Public files that describe the site',
			'code_note' => 'These files list what the site publishes. They contain no visitor data.',
			'copy_label' => 'Copy URLs',
			'code' => "{site}/sitemap.xml\n{site}/robots.txt",
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Privacy and data posture',
				'subtitle' => 'What is published now, how to verify it, and what is not implied',
				'summary' => 'Use this table when a reviewer needs the current boundary for tool inputs, public reading and measurement.',
				'columns' => [
					'Operating area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Tool inputs',
						'current' => 'Source text, envelopes and HTML pasted into the tools are processed in the browser.',
						'links' => [
							[
								'label' => 'Tools',
								'url' => '/tools/',
							],
							[
								'label' => 'Security Notes',
								'url' => '/tools/security-notes/',
							],
						],
						'future' => 'Do not paste secrets or private payloads into prototype tools.',
					],
					[
						'label' => 'Public reading',
						'current' => 'All pages are readable without an account.',
						'links' => [
							[
								'label' => 'Governance',
								'url' => '/governance/',
							],
							[
								'label' => 'References and Contributors',
								'url' => '/about/references/',
							],
						],
						'future' => 'Account portals or private submission programs are not published.',
					],
					[
						'label' => 'Measurement',
						'current' => 'When configured, Google Analytics 4 provides page-level measurement; message contents are not measured by default.',
						'links' => [
							[
								'label' => 'Analytics',
								'url' => '/governance/analytics/',
							],
						],
						'future' => 'Do not treat compact payloads as anonymous just because they are short.',
					],
					[
						'label' => 'Data-significant changes',
						'current' => 'Changes to data handling are recorded in the changelog before they are treated as current.',
						'links' => [
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
							[
								'label' => 'News',
								'url' => '/news/',
							],
						],
						'future' => 'A privacy office or consent center is not published.',
					],
				],
				'note' => 'The current claim is narrow and observable: tools work locally and pages are readable without accounts.',
			],
			[
				'type' => 'steps',
				'title' => 'Privacy review packet',
				'subtitle' => 'How privacy-significant changes should travel',
				'summary' => 'Use this sequence when a change affects tool inputs, logging, measurement or public data.',
				'steps' => [
					'Check what the tool or page collects',
					'Check the analytics and logging boundary',
					'State the data-significant change',
					'Update this page',
					'Record it in the changelog',
				],
				'note' => 'Keep the written posture, the observable behavior and the changelog aligned before asking anyone to trust the new state.',
			],
		],
	],
	'governance/analytics' => [
		'guidance' => 'Use this page for what the site measures, what it does not capture, and how measurement changes are recorded.',
		'support' => [
			'eyebrow' => 'Analytics Posture',
			'title' => 'Measure whether the site works, not what people paste',
			'summary' => 'Analytics covers page health and aggregate usage. Source text, compact payloads, registry choices and validator reports stay in the browser.',
			'cards' => [
				[
					'eyebrow' => 'Narrow measurement',
					'title' => 'Page-level only',
					'detail' => 'When configured, Google Analytics 4 records page views. The tool scripts do not send their inputs or outputs anywhere.',
				],
				[
					'eyebrow' => 'Release trail',
					'title' => 'Changes are recorded',
					'detail' => 'If measurement behavior changes, update this page and the changelog together.',
				],
				[
					'eyebrow' => 'Future work',
					'title' => 'No dashboards implied',
					'detail' => 'Public dashboards, disclosure portals and consent-management systems are not published.',
				],
			],
			'links_title' => 'Review with',
			'links' => [
				[
					'label' => 'Policy and Security',
					'detail' => 'Security checks and the trust-page hub.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Privacy and Data',
					'detail' => 'How tool inputs and site data are handled.',
					'url' => '/governance/privacy-and-data/',
				],
				[
					'label' => 'Accessibility',
					'detail' => 'Scripts and embeds can affect accessibility too.',
					'url' => '/governance/accessibility/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of measurement changes.',
					'url' => '/governance/changelog/',
				],
			],
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Analytics posture',
				'subtitle' => 'How measurement stays narrow, observable and recorded',
				'summary' => 'Use this table when a reviewer needs the current boundary for analytics on the site.',
				'columns' => [
					'Operating area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Measurement boundary',
						'current' => 'Page views, route health and aggregate usage.',
						'links' => [
							[
								'label' => 'Privacy and Data',
								'url' => '/governance/privacy-and-data/',
							],
						],
						'future' => 'Do not infer advertising, profiling or off-site tracking from the current posture.',
					],
					[
						'label' => 'Tool data',
						'current' => 'Tool inputs and outputs are not logged by default.',
						'links' => [
							[
								'label' => 'Tools',
								'url' => '/tools/',
							],
							[
								'label' => 'Security Notes',
								'url' => '/tools/security-notes/',
							],
						],
						'future' => 'Hosted tools would need a published retention and review policy.',
					],
					[
						'label' => 'Measurement changes',
						'current' => 'Changes to scripts or measurement are recorded in the changelog.',
						'links' => [
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
							[
								'label' => 'News',
								'url' => '/news/',
							],
						],
						'future' => 'No analytics operations program is published.',
					],
				],
				'note' => 'Only describe measurement that is actually observable on the site and recorded in the changelog.',
			],
			[
				'type' => 'steps',
				'title' => 'Analytics release packet',
				'subtitle' => 'How measurement changes should travel',
				'summary' => 'Use this sequence when a change adds or removes scripts, embeds or other measurement.',
				'steps' => [
					'Inspect the scripts the page loads',
					'Check the privacy and accessibility overlap',
					'State the measurement change',
					'Update this page',
					'Record it in the changelog',
				],
				'note' => 'Keep the measurement claim narrow so another reviewer can reconstruct the same state later.',
			],
		],
	],
	'governance/accessibility' => [
		'guidance' => 'Use this page for the accessibility requirements on dense pages, tool consoles, code blocks and validation reports.',
		'support' => [
			'eyebrow' => 'Accessibility Posture',
			'title' => 'Dense technical tools still need to be readable and operable',
			'summary' => 'Pages use semantic headings, labeled controls, visible focus and text warnings, and tool output updates in live regions.',
			'cards' => [
				[
					'eyebrow' => 'Readable pages',
					'title' => 'Real text and clear headings',
					'detail' => 'Specifications use real text, predictable heading levels and code blocks that scroll on small screens.',
				],
				[
					'eyebrow' => 'Operable tools',
					'title' => 'Keyboard and live regions',
					'detail' => 'Every tool control has a visible label, and results update in an aria-live region.',
				],
				[
					'eyebrow' => 'Symbols',
					'title' => 'Names beside glyphs',
					'detail' => 'Symbol previews show code points and names, because glyph rendering varies and private-use characters may appear blank.',
				],
			],
			'links_title' => 'Review with',
			'links' => [
				[
					'label' => 'Policy and Security',
					'detail' => 'Security checks and the trust-page hub.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Validator',
					'detail' => 'The main interactive tool to review.',
					'url' => '/tools/validator/',
				],
				[
					'label' => 'Normalization Notes',
					'detail' => 'Control characters and normalization warnings.',
					'url' => '/tools/normalization-notes/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of accessibility changes.',
					'url' => '/governance/changelog/',
				],
			],
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Accessibility posture',
				'subtitle' => 'How the site should stay readable and operable',
				'summary' => 'Use this table when a reviewer needs the current accessibility boundary across reading pages and tools.',
				'columns' => [
					'Operating area',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Readable pages',
						'current' => 'Real text, semantic headings, and code blocks that scroll on mobile.',
						'links' => [
							[
								'label' => 'Home',
								'url' => '/',
							],
							[
								'label' => 'Get Started',
								'url' => '/get-started/',
							],
						],
						'future' => 'No third-party accessibility certification is published.',
					],
					[
						'label' => 'Tool consoles',
						'current' => 'Labeled controls, keyboard reachability and aria-live output.',
						'links' => [
							[
								'label' => 'Validator',
								'url' => '/tools/validator/',
							],
							[
								'label' => 'JustAnIota Converter',
								'url' => '/tools/encoder/',
							],
						],
						'future' => 'No accessibility help desk or audit program is published.',
					],
					[
						'label' => 'Warnings and symbols',
						'current' => 'Warnings are text, not color alone, and symbol previews include code points.',
						'links' => [
							[
								'label' => 'Registry Explorer',
								'url' => '/tools/registry-explorer/',
							],
							[
								'label' => 'Normalization Notes',
								'url' => '/tools/normalization-notes/',
							],
						],
						'future' => 'Glyph rendering still varies by platform.',
					],
				],
				'note' => 'Keyboard flow, readability, mobile layout and real text should travel with every template or tool change.',
			],
			[
				'type' => 'steps',
				'title' => 'Accessibility release packet',
				'subtitle' => 'How accessibility-significant changes should travel',
				'summary' => 'Use this sequence when a change touches templates, navigation, code examples or tool controls.',
				'steps' => [
					'Check keyboard flow',
					'Check headings, labels and contrast',
					'Check mobile layout and code-block overflow',
					'Update this page if the posture changed',
					'Record it in the changelog',
				],
				'note' => 'Manual checks and the changelog should move together so another reviewer can follow both the claim and the change.',
			],
		],
	],
	'governance/launch-readiness' => [
		'guidance' => 'Use this page as the go-live checklist: branding, canonical hosting, the UAI-1 boundary, tools, locale paths and metadata must agree.',
		'support' => [
			'eyebrow' => 'Go-Live Gate',
			'title' => 'Every page must say what JustAnIota is without overclaiming',
			'summary' => 'Before launch, the home page, About, Specification, Tools, Implementations, Governance, Press, metadata and locale paths must give the same product definition.',
			'cards' => [
				[
					'eyebrow' => 'Brand and host',
					'title' => 'ɩ.com brand, JustAnIota.com host',
					'detail' => 'ɩ.com is the visible brand, JustAnIota.com is canonical in URLs and metadata, and the short domain redirects to it.',
				],
				[
					'eyebrow' => 'Boundary',
					'title' => 'UAIX.org named for UAI-1',
					'detail' => 'No page assigns UAI-1 ownership to JustAnIota or presents UAIX.org material as this site’s own.',
				],
				[
					'eyebrow' => 'Tools',
					'title' => 'Working prototypes, clear limits',
					'detail' => 'Tool pages show working browser functionality and say clearly what is current and what is future.',
				],
				[
					'eyebrow' => 'Discovery',
					'title' => 'Sitemap and metadata agree',
					'detail' => 'The sitemap, canonical links and page metadata come from the same records the pages render.',
				],
			],
			'links_title' => 'Launch gate',
			'links' => [
				[
					'label' => 'About',
					'detail' => 'The product definition.',
					'url' => '/about/',
				],
				[
					'label' => 'Tools',
					'detail' => 'Run each tool with its sample input.',
					'url' => '/tools/',
				],
				[
					'label' => 'Policy and Security',
					'detail' => 'Security checks and hosting posture.',
					'url' => '/governance/policy-and-security/',
				],
				[
					'label' => 'Accessibility',
					'detail' => 'Keyboard, mobile and readability checks.',
					'url' => '/governance/accessibility/',
				],
				[
					'label' => 'Press',
					'detail' => 'Approved outward-facing language.',
					'url' => '/press/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of launch changes.',
					'url' => '/governance/changelog/',
				],
			],
			'code_label' => 'Launch checks',
			'code_title' => 'URLs to check after each deploy',
			'code_note' => 'Each should load from JustAnIota.com over HTTPS, and the sitemap should list every page.',
			'copy_label' => 'Copy URLs',
			'code' => "{site}/\n{site}/sitemap.xml\n{site}/robots.txt\n{site}/site.webmanifest",
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Launch readiness gate',
				'subtitle' => 'How go-live evidence should line up before broad publication',
				'summary' => 'Use this table to keep hosting, product definition, the UAI-1 boundary, tools and locale paths on the same record.',
				'columns' => [
					'Gate',
					'Published now',
					'Verify here',
					'Not yet public',
				],
				'rows' => [
					[
						'label' => 'Hosting and response',
						'current' => 'Plain PHP pages with no database; HTTPS, redirects and security headers are configured on the web server.',
						'links' => [
							[
								'label' => 'Policy and Security',
								'url' => '/governance/policy-and-security/',
							],
						],
						'future' => 'This is not a production security program or incident desk.',
					],
					[
						'label' => 'Product definition',
						'current' => 'Home, About, Specification, Tools, Governance and Press describe the same bounded product.',
						'links' => [
							[
								'label' => 'About',
								'url' => '/about/',
							],
							[
								'label' => 'Press',
								'url' => '/press/',
							],
						],
						'future' => 'Broader platform claims wait for public evidence.',
					],
					[
						'label' => 'UAI-1 boundary',
						'current' => 'UAIX.org is named as the UAI-1 protocol authority wherever UAI-1 appears.',
						'links' => [
							[
								'label' => 'UAI-1 Boundary',
								'url' => '/specification/uai-1/',
							],
							[
								'label' => 'Governance',
								'url' => '/governance/',
							],
						],
						'future' => 'No UAI-1 conformance or certification claims.',
					],
					[
						'label' => 'Tools and evidence',
						'current' => 'The converter, Validator, Concept Bridge, HTML Keyless Extractor and Registry Explorer work in the browser with sample data.',
						'links' => [
							[
								'label' => 'Tools',
								'url' => '/tools/',
							],
							[
								'label' => 'Starter Evidence Notes',
								'url' => '/starter-evidence-notes/',
							],
						],
						'future' => 'Hosted APIs, SDKs and CLIs are not published.',
					],
					[
						'label' => 'Locale paths',
						'current' => '/en-us/ is the canonical prefix; /zh-cn/ paths currently show the English record.',
						'links' => [
							[
								'label' => 'References and Contributors',
								'url' => '/about/references/',
							],
						],
						'future' => 'Localized zh-CN copy is not published.',
					],
					[
						'label' => 'Release trail',
						'current' => 'Launch-affecting changes are recorded in the changelog and News.',
						'links' => [
							[
								'label' => 'Changelog',
								'url' => '/governance/changelog/',
							],
							[
								'label' => 'News',
								'url' => '/news/',
							],
							[
								'label' => 'Roadmap',
								'url' => '/roadmap/',
							],
						],
						'future' => 'Private notes or screenshots are not the public record.',
					],
				],
				'note' => 'Launch readiness is an evidence gate, not a certification mark.',
			],
			[
				'type' => 'steps',
				'title' => 'Go-live sequence',
				'subtitle' => 'What to do before a public launch push',
				'summary' => 'Use this sequence whenever a deploy changes pages, tools, hosting or claims.',
				'steps' => [
					'Load the home page, sitemap and robots.txt on the canonical host',
					'Check that the ɩ.com short domain redirects to JustAnIota.com',
					'Run each browser tool with its sample input',
					'Complete keyboard, mobile and content checks',
					'Record the launch in the changelog and News',
				],
				'note' => 'The last step keeps public truth in one place instead of split across pages, notes and screenshots.',
			],
		],
	],
	'press' => [
		'guidance' => 'Use this page for approved descriptions, brand assets, and the non-claim boundaries for ɩ.com and JustAnIota.',
		'support' => [
			'eyebrow' => 'Approved Language',
			'title' => 'Use this page for outward-facing copy that stays inside published facts',
			'summary' => 'Pair this press kit with the canonical technical and trust records so short descriptions, assets and positioning claims stay aligned with what the site actually publishes today.',
			'cards' => [
				[
					'eyebrow' => 'Approved claims now',
					'title' => 'Describe JustAnIota as IOTA-1 tooling and records',
					'detail' => 'Use the approved short description: ɩ.com is the public brand for JustAnIota, a platform for compact, structured, language-agnostic AI messaging tools.',
				],
				[
					'eyebrow' => 'Keep separate',
					'title' => 'UAIX.org is a different site',
					'detail' => 'Mention UAIX.org only as the UAI-1 protocol authority. Do not describe JustAnIota as UAIX, or UAIX.org as part of JustAnIota.',
				],
				[
					'eyebrow' => 'Avoid implying',
					'title' => 'Unpublished programs',
					'detail' => 'Do not imply partners, repositories, certification, hosted services or exact translation that the site has not published.',
				],
			],
			'links_title' => 'Press support',
			'links' => [
				[
					'label' => 'About',
					'detail' => 'Mission, boundary and site role.',
					'url' => '/about/',
				],
				[
					'label' => 'References and Contributors',
					'detail' => 'Citation and attribution.',
					'url' => '/about/references/',
				],
				[
					'label' => 'Governance',
					'detail' => 'Authority and current scope.',
					'url' => '/governance/',
				],
				[
					'label' => 'Policy and Security',
					'detail' => 'Trust posture.',
					'url' => '/governance/policy-and-security/',
				],
			],
		],
	],
	'roadmap' => [
		'guidance' => 'Use this page to tell current support from next and future work before repeating roadmap claims.',
		'support' => [
			'eyebrow' => 'Forward Boundary',
			'title' => 'What is current, what is next, and what is not a claim yet',
			'summary' => 'The roadmap keeps IOTA-1 authority records ahead of implementation experiments. Planned work becomes current only when pages, code, fixtures, validator behavior and the changelog agree.',
			'cards' => [
				[
					'eyebrow' => 'Current',
					'title' => 'Authority pages and browser tools',
					'detail' => 'The IOTA-1 1.0.0-alpha.2 specification, registry core@1, schema, vectors, reference implementation, benchmark, agent test kit, the converter, the Validator, Concept Bridge, HTML Keyless Extractor and Registry Explorer are published now.',
				],
				[
					'eyebrow' => 'Next',
					'title' => 'Route notes, fixtures and examples',
					'detail' => 'Route notes, fixture examples, validator issue examples and protocol-boundary guidance come before any developer-integration claim.',
				],
				[
					'eyebrow' => 'Planned',
					'title' => 'Evidence before claims',
					'detail' => 'Package import and export, richer registry snapshots and Protocol5 evidence summaries arrive as documentation or read-only displays first.',
				],
			],
			'links_title' => 'Proof path',
			'links' => [
				[
					'label' => 'IOTA-1 Specification',
					'detail' => 'The current authority record.',
					'url' => '/specification/iota-1/',
				],
				[
					'label' => 'Validator',
					'detail' => 'Evidence before support claims.',
					'url' => '/tools/validator/',
				],
				[
					'label' => 'Implementations',
					'detail' => 'Current implementation tracks.',
					'url' => '/implementations/',
				],
				[
					'label' => 'Changelog',
					'detail' => 'Dated record of what changed.',
					'url' => '/governance/changelog/',
				],
			],
		],
		'operating' => [
			[
				'type' => 'matrix',
				'title' => 'Roadmap boundary map',
				'subtitle' => 'How future work becomes current public support',
				'summary' => 'Use this table to keep what is published separate from what is only planned.',
				'columns' => [
					'Work area',
					'Published now',
					'Verify here',
					'Future boundary',
				],
				'rows' => [
					[
						'label' => 'Authority records',
						'current' => 'The IOTA-1 profile, UAI-1 boundary, approximation and evidence, registry, schemas and examples pages.',
						'links' => [
							[
								'label' => 'IOTA-1 Specification',
								'url' => '/specification/iota-1/',
							],
							[
								'label' => 'UAI-1 Boundary',
								'url' => '/specification/uai-1/',
							],
						],
						'future' => 'Signed, versioned registry snapshots are future work.',
					],
					[
						'label' => 'Browser tools',
						'current' => 'Converter, Validator / Encoder, Concept Bridge, HTML Keyless Extractor and Registry Explorer, backed by the IOTA-1 reference implementation and registry core@1.',
						'links' => [
							[
								'label' => 'Tools',
								'url' => '/tools/',
							],
							[
								'label' => 'Registry Explorer',
								'url' => '/tools/registry-explorer/',
							],
						],
						'future' => 'Hosted validation, SDKs and CLIs need public code and support ownership first.',
					],
					[
						'label' => 'Protocol5 evidence',
						'current' => 'Experiment vocabulary such as ranking lanes, vector coverage, unknown rate and drift is documented as approximate evidence.',
						'links' => [
							[
								'label' => 'JustAnIota.com and Protocol5 Tracks',
								'url' => '/implementations/wordpress-and-protocol5/',
							],
							[
								'label' => 'Approximation and Evidence',
								'url' => '/specification/approximation-and-evidence/',
							],
						],
						'future' => 'Protocol5 results appear here only as reviewed documentation or read-only displays.',
					],
					[
						'label' => 'Governance and launch',
						'current' => 'Governance, the trust pages, launch readiness and press language.',
						'links' => [
							[
								'label' => 'Governance',
								'url' => '/governance/',
							],
							[
								'label' => 'Launch Readiness',
								'url' => '/governance/launch-readiness/',
							],
						],
						'future' => 'Partnerships, certification and formal governance wait for public evidence.',
					],
				],
				'note' => 'The roadmap is a planning page, not a certification statement.',
			],
			[
				'type' => 'steps',
				'title' => 'Roadmap promotion path',
				'subtitle' => 'How planned work becomes current support',
				'summary' => 'Use this sequence when a roadmap item moves into published behavior or support language.',
				'steps' => [
					'Publish the page change',
					'Update the tool or registry behavior',
					'Add fixture and validator examples',
					'Attach implementation evidence',
					'Record it in the changelog',
				],
				'note' => 'If any step is missing, the item stays planned rather than being described as current support.',
			],
		],
	],
	'news' => [
		'guidance' => 'Use this page for dated JustAnIota updates; current truth stays on the specification, registry, tools and governance pages.',
	],
];
