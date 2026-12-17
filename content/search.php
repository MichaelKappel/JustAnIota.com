<?php
/**
 * Search lanes and lane callouts.
 *
 * A page belongs to the first lane whose paths list it (core-record,
 * launch-kit, trust, news); unlisted pages fall back to core-record. News
 * posts are "news". Lane keys are used in URLs (?surface=...), so keep them
 * stable and change only the labels and descriptions.
 */

defined( 'JAI_ROOT' ) || exit;

return [
	'lanes' => [
		'all' => [
			'label' => 'All records',
			'description' => 'Every public page, browser tool, trust record and dated update on JustAnIota.',
			'paths' => [],
		],
		'core-record' => [
			'label' => 'Core record',
			'description' => 'Home, Get Started, the IOTA-1 specification pages, schemas, registry and examples.',
			'paths' => [
				'home',
				'get-started',
				'specification',
				'specification/iota-1',
				'specification/uai-1',
				'specification/approximation-and-evidence',
				'specification/schemas',
				'specification/registry',
				'specification/examples',
				'specification/conformance',
				'specification/benchmarks',
				'specification/agent-test-kit',
				'schemas',
				'registry',
				'examples',
			],
		],
		'launch-kit' => [
			'label' => 'Tools',
			'description' => 'The browser tools, tool notes, starter evidence and implementation tracks.',
			'paths' => [
				'tools',
				'tools/concept-bridge',
				'tools/validator',
				'tools/encoder',
				'tools/registry-explorer',
				'tools/html-keyless-extractor',
				'tools/converter',
				'tools/normalization-notes',
				'tools/security-notes',
				'starter-evidence-notes',
				'implementations',
				'implementations/wordpress-and-protocol5',
			],
		],
		'trust' => [
			'label' => 'Trust surface',
			'description' => 'About, contact, references, roadmap, governance, changelog, the trust pages and press materials.',
			'paths' => [
				'about',
				'about/what-we-are-building',
				'about/strategic-positioning',
				'about/references',
				'about/related-links',
				'contact',
				'references',
				'related-links',
				'roadmap',
				'governance',
				'governance/roadmap',
				'governance/changelog',
				'governance/policy-and-security',
				'governance/privacy-and-data',
				'governance/accessibility',
				'governance/analytics',
				'governance/launch-readiness',
				'press',
			],
		],
		'news' => [
			'label' => 'Release notes',
			'description' => 'The news archive and dated JustAnIota updates.',
			'paths' => [
				'news',
			],
		],
	],
	'support_links' => [
		'all' => [
			[
				'label' => 'Get Started',
				'detail' => 'Recommended first reading path.',
				'url' => '/get-started/',
			],
			[
				'label' => 'IOTA-1 Specification',
				'detail' => 'The canonical JustAnIota compact-message profile.',
				'url' => '/specification/iota-1/',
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
				'label' => 'Registry Explorer',
				'detail' => 'Look up the records that give compact tokens meaning.',
				'url' => '/tools/registry-explorer/',
			],
			[
				'label' => 'Roadmap',
				'detail' => 'What is current, next and still future work.',
				'url' => '/roadmap/',
			],
		],
		'core-record' => [
			[
				'label' => 'Get Started',
				'detail' => 'Recommended first reading path.',
				'url' => '/get-started/',
			],
			[
				'label' => 'IOTA-1 Specification',
				'detail' => 'Profile layers, envelope fields and non-goals.',
				'url' => '/specification/iota-1/',
			],
			[
				'label' => 'Schemas',
				'detail' => 'Shape rules for JustAnIota envelopes.',
				'url' => '/schemas/',
			],
			[
				'label' => 'Examples',
				'detail' => 'Readable and compact forms of the same message.',
				'url' => '/examples/',
			],
		],
		'launch-kit' => [
			[
				'label' => 'Validator',
				'detail' => 'Check a candidate envelope in your browser.',
				'url' => '/tools/validator/',
			],
			[
				'label' => 'JustAnIota Converter',
				'detail' => 'English to IOTA-1 lines, JSON form, glosses and size comparison.',
				'url' => '/tools/encoder/',
			],
			[
				'label' => 'Concept Bridge',
				'detail' => 'Review source text before compact output exists.',
				'url' => '/tools/concept-bridge/',
			],
			[
				'label' => 'HTML Keyless Extractor',
				'detail' => 'Turn pasted HTML into a keyless review artifact.',
				'url' => '/tools/html-keyless-extractor/',
			],
			[
				'label' => 'Starter Evidence Notes',
				'detail' => 'The minimum proof packet behind a demo output.',
				'url' => '/starter-evidence-notes/',
			],
			[
				'label' => 'Implementation Tracks',
				'detail' => 'How JustAnIota tools are built and tested.',
				'url' => '/implementations/',
			],
		],
		'trust' => [
			[
				'label' => 'Governance',
				'detail' => 'What JustAnIota governs and what it does not.',
				'url' => '/governance/',
			],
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
				'label' => 'References and Contributors',
				'detail' => 'Attribution, citation rules and discovery files.',
				'url' => '/about/references/',
			],
			[
				'label' => 'Roadmap',
				'detail' => 'What is current, next and still future work.',
				'url' => '/roadmap/',
			],
			[
				'label' => 'Changelog',
				'detail' => 'Dated record of changes.',
				'url' => '/governance/changelog/',
			],
		],
		'news' => [
			[
				'label' => 'News',
				'detail' => 'Dated JustAnIota updates.',
				'url' => '/news/',
			],
			[
				'label' => 'Changelog',
				'detail' => 'The dated change record behind the summaries.',
				'url' => '/governance/changelog/',
			],
			[
				'label' => 'Press',
				'detail' => 'Approved outward-facing language.',
				'url' => '/press/',
			],
			[
				'label' => 'Implementation Tracks',
				'detail' => 'How JustAnIota tools are built and tested.',
				'url' => '/implementations/',
			],
		],
	],
];
