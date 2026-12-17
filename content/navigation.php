<?php
/**
 * Menus (ported from uaix_authority_menu_blueprints()).
 *
 * Each item: label, path (no slashes; '' for the front page), optional children.
 * utility = top bar links, primary = main menu (one dropdown level),
 * footer = "Internal Links" column, sidebar = "Browse JustAnIota" list on News.
 */

defined( 'JAI_ROOT' ) || exit;

return [
	'utility' => [
		[
			'label' => 'About',
			'path' => 'about',
		],
		[
			'label' => 'Contact',
			'path' => 'contact',
		],
	],
	'primary' => [
		[
			'label' => 'Get Started',
			'path' => 'get-started',
		],
		[
			'label' => 'Concept Bridge',
			'path' => 'tools/concept-bridge',
			'children' => [
				[
					'label' => 'JustAnIota Converter',
					'path' => 'tools/converter',
				],
				[
					'label' => 'Validator',
					'path' => 'tools/validator',
				],
				[
					'label' => 'Registry Explorer',
					'path' => 'tools/registry-explorer',
				],
				[
					'label' => 'HTML Keyless Extractor',
					'path' => 'tools/html-keyless-extractor',
				],
				[
					'label' => 'Normalization Notes',
					'path' => 'tools/normalization-notes',
				],
				[
					'label' => 'Security Notes',
					'path' => 'tools/security-notes',
				],
				[
					'label' => 'Examples',
					'path' => 'examples',
				],
			],
		],
		[
			'label' => 'Specification',
			'path' => 'specification',
			'children' => [
				[
					'label' => 'IOTA-1',
					'path' => 'specification/iota-1',
				],
				[
					'label' => 'Approximation and Evidence',
					'path' => 'specification/approximation-and-evidence',
				],
				[
					'label' => 'Schemas',
					'path' => 'specification/schemas',
				],
				[
					'label' => 'Registry',
					'path' => 'specification/registry',
				],
				[
					'label' => 'Examples',
					'path' => 'specification/examples',
				],
				[
					'label' => 'Conformance',
					'path' => 'specification/conformance',
				],
				[
					'label' => 'Benchmarks',
					'path' => 'specification/benchmarks',
				],
				[
					'label' => 'Agent Test Kit',
					'path' => 'specification/agent-test-kit',
				],
			],
		],
		[
			'label' => 'Implementations',
			'path' => 'implementations',
			'children' => [
				[
					'label' => 'JustAnIota.com and Protocol5',
					'path' => 'implementations/wordpress-and-protocol5',
				],
				[
					'label' => 'Approximation and Evidence',
					'path' => 'specification/approximation-and-evidence',
				],
				[
					'label' => 'What We Are Building',
					'path' => 'about/what-we-are-building',
				],
				[
					'label' => 'Strategic Positioning',
					'path' => 'about/strategic-positioning',
				],
			],
		],
		[
			'label' => 'Governance',
			'path' => 'governance',
			'children' => [
				[
					'label' => 'Changelog',
					'path' => 'governance/changelog',
				],
				[
					'label' => 'Roadmap',
					'path' => 'governance/roadmap',
				],
				[
					'label' => 'Policy',
					'path' => 'governance/policy-and-security',
				],
			],
		],
		[
			'label' => 'Tools',
			'path' => 'tools',
			'children' => [
				[
					'label' => 'Validator',
					'path' => 'tools/validator',
				],
				[
					'label' => 'Concept Bridge',
					'path' => 'tools/concept-bridge',
				],
				[
					'label' => 'JustAnIota Converter',
					'path' => 'tools/converter',
				],
				[
					'label' => 'HTML Keyless Extractor',
					'path' => 'tools/html-keyless-extractor',
				],
				[
					'label' => 'Registry Explorer',
					'path' => 'tools/registry-explorer',
				],
				[
					'label' => 'Examples',
					'path' => 'specification/examples',
				],
			],
		],
	],
	'footer' => [
		[
			'label' => 'About',
			'path' => 'about',
		],
		[
			'label' => 'What We Are Building',
			'path' => 'about/what-we-are-building',
		],
		[
			'label' => 'Strategic Positioning',
			'path' => 'about/strategic-positioning',
		],
		[
			'label' => 'References',
			'path' => 'references',
		],
		[
			'label' => 'Related Links',
			'path' => 'related-links',
		],
		[
			'label' => 'Contact',
			'path' => 'contact',
		],
		[
			'label' => 'IOTA-1 Specification',
			'path' => 'specification/iota-1',
		],
		[
			'label' => 'Approximation and Evidence',
			'path' => 'specification/approximation-and-evidence',
		],
		[
			'label' => 'JustAnIota.com and Protocol5',
			'path' => 'implementations/wordpress-and-protocol5',
		],
		[
			'label' => 'Registry Explorer',
			'path' => 'tools/registry-explorer',
		],
		[
			'label' => 'Validator',
			'path' => 'tools/validator',
		],
		[
			'label' => 'JustAnIota Converter',
			'path' => 'tools/converter',
		],
		[
			'label' => 'HTML Keyless Extractor',
			'path' => 'tools/html-keyless-extractor',
		],
		[
			'label' => 'OpenAI Handoff Guide',
			'path' => 'openai-handoff-guide',
		],
		[
			'label' => 'Coding Agents Guide',
			'path' => 'coding-agents-guide',
		],
		[
			'label' => 'Context Budget Guide',
			'path' => 'context-budget-guide',
		],
		[
			'label' => 'File Handoff',
			'path' => 'file-handoff',
		],
		[
			'label' => 'Starter Evidence Notes',
			'path' => 'starter-evidence-notes',
		],
		[
			'label' => 'Governance',
			'path' => 'governance',
		],
		[
			'label' => 'Policy and Security',
			'path' => 'governance/policy-and-security',
		],
		[
			'label' => 'Roadmap',
			'path' => 'governance/roadmap',
		],
		[
			'label' => 'Reports',
			'path' => 'reports',
		],
		[
			'label' => 'News',
			'path' => 'news',
		],
		[
			'label' => 'Press',
			'path' => 'press',
		],
	],
	'sidebar' => [
		[
			'label' => 'Overview',
			'path' => 'get-started',
		],
		[
			'label' => 'About JustAnIota',
			'path' => 'about',
		],
		[
			'label' => 'What We Are Building',
			'path' => 'about/what-we-are-building',
		],
		[
			'label' => 'Strategic Positioning',
			'path' => 'about/strategic-positioning',
		],
		[
			'label' => 'IOTA-1 Specification',
			'path' => 'specification/iota-1',
		],
		[
			'label' => 'UAI-1 Boundary',
			'path' => 'specification/uai-1',
		],
		[
			'label' => 'Approximation and Evidence',
			'path' => 'specification/approximation-and-evidence',
		],
		[
			'label' => 'Registry',
			'path' => 'registry',
		],
		[
			'label' => 'Concept Bridge',
			'path' => 'tools/concept-bridge',
		],
		[
			'label' => 'Validator',
			'path' => 'tools/validator',
		],
		[
			'label' => 'JustAnIota Converter',
			'path' => 'tools/converter',
		],
		[
			'label' => 'HTML Keyless Extractor',
			'path' => 'tools/html-keyless-extractor',
		],
		[
			'label' => 'Registry Explorer',
			'path' => 'tools/registry-explorer',
		],
		[
			'label' => 'Schemas',
			'path' => 'specification/schemas',
		],
		[
			'label' => 'Examples',
			'path' => 'specification/examples',
		],
		[
			'label' => 'Implementation Tracks',
			'path' => 'implementations',
		],
		[
			'label' => 'JustAnIota.com and Protocol5',
			'path' => 'implementations/wordpress-and-protocol5',
		],
		[
			'label' => 'Policy and Security',
			'path' => 'governance/policy-and-security',
		],
		[
			'label' => 'Roadmap',
			'path' => 'governance/roadmap',
		],
		[
			'label' => 'Governance',
			'path' => 'governance',
		],
		[
			'label' => 'References',
			'path' => 'references',
		],
		[
			'label' => 'Reports',
			'path' => 'reports',
		],
		[
			'label' => 'Contact',
			'path' => 'contact',
		],
		[
			'label' => 'News',
			'path' => 'news',
		],
	],
];
