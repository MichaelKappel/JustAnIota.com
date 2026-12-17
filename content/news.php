<?php
/**
 * News archive support cards (ported from uaix_authority_release_reader_paths()).
 */

defined( 'JAI_ROOT' ) || exit;

return [
	'newcomer' => [
		'title' => 'New here?',
		'summary' => 'Use the canonical reading path before the news archive, so the IOTA-1 record stays readable without reconstructing it from update summaries.',
		'links' => [
			[
				'label' => 'Get Started',
				'url' => '/get-started/',
			],
			[
				'label' => 'IOTA-1 Specification',
				'url' => '/specification/iota-1/',
			],
			[
				'label' => 'JustAnIota Converter',
				'url' => '/tools/encoder/',
			],
			[
				'label' => 'Validator',
				'url' => '/tools/validator/',
			],
		],
	],
	'following' => [
		'title' => 'Following releases?',
		'summary' => 'Use the changelog and trust pages when you need what changed, which tools moved, or the attribution and citation rules behind a change.',
		'links' => [
			[
				'label' => 'Changelog',
				'url' => '/governance/changelog/',
			],
			[
				'label' => 'Implementations',
				'url' => '/implementations/',
			],
			[
				'label' => 'References',
				'url' => '/about/references/',
			],
			[
				'label' => 'Policy and Security',
				'url' => '/governance/policy-and-security/',
			],
		],
	],
];
