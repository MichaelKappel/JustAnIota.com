<?php
/**
 * <head> metadata: title, description, canonical, Open Graph, Twitter,
 * keywords and JSON-LD. Ported from uaix_authority_output_seo_meta().
 */

defined( 'JAI_ROOT' ) || exit;

function seo_topics() {
	return [ 'JustAnIota', 'ɩ.com', 'UAI', 'UAI-1', 'compact AI messaging', 'language-agnostic AI messaging', 'conformance validation', 'machine-readable schemas', 'registry records', 'validator guidance', 'Unicode normalization', 'canonicalization', 'implementation tracks', 'implementation evidence', 'release evidence' ];
}

function document_title( $view ) {
	switch ( $view['type'] ) {
		case 'home':
			return 'ɩ.com | JustAnIota Compact AI Messaging';
		case 'page':
			return $view['record']['title'] . ' | ɩ.com | JustAnIota';
		case 'post':
			return $view['record']['title'] . ' | JustAnIota News | UAI Tooling Updates';
		case 'news':
			return 'JustAnIota News and Release Notes | UAI Tooling';
		case 'search':
			return 'JustAnIota Search Results for "' . $view['query'] . '" | ɩ.com';
	}

	return 'Page Not Found | ɩ.com | JustAnIota';
}

function meta_description( $view ) {
	switch ( $view['type'] ) {
		case 'home':
			return 'ɩ.com is the JustAnIota public surface for compact AI messaging: IOTA-1 converter workflows, registry-backed Unicode constraints, schemas, examples, and validation evidence.';
		case 'page':
		case 'post':
			$record = $view['record'];

			if ( '' !== trim( (string) $record['excerpt'] ) ) {
				return trim_meta_text( $record['excerpt'] );
			}

			return trim_meta_text( record_plain_text( $record ) );
		case 'news':
			return 'JustAnIota news, release notes, implementation updates, and public records covering tools, validation, registry work, and UAI-oriented implementation.';
		case 'search':
			return trim_meta_text( sprintf( 'Search JustAnIota for UAI implementation profile documents, registry records, examples, validator guidance, implementation tracks, references, news, and press assets related to %1$s.', $view['query'] ) );
	}

	return 'The requested JustAnIota page could not be found. Browse Specification, References, News, Press, or the implementation records instead.';
}

/**
 * Canonical URL for the view, decorated with the /en-us/ locale prefix.
 */
function canonical_url( $view ) {
	switch ( $view['type'] ) {
		case 'home':
			return absolute_url( locale_path( '/' ) );
		case 'page':
		case 'post':
			return absolute_url( locale_path( record_url( $view['record'] ) ) );
		case 'news':
			return absolute_url( locale_path( '/news/' ) );
	}

	return absolute_url( locale_path( $GLOBALS['jai_request_path'] ?? '/' ) );
}

function structured_data_type( $view ) {
	if ( 'post' === $view['type'] ) {
		return 'Article';
	}

	if ( 'page' !== $view['type'] && 'home' !== $view['type'] ) {
		return 'WebPage';
	}

	$path = 'home' === $view['type'] ? '' : $view['record']['path'];

	$technical = [ 'get-started', 'specification', 'specification/uai-1', 'specification/iota-1', 'specification/schemas', 'specification/registry', 'specification/examples', 'specification/approximation-and-evidence', 'schemas', 'registry', 'examples', 'tools', 'tools/concept-bridge', 'tools/converter', 'tools/encoder', 'tools/validator', 'tools/registry-explorer', 'tools/html-keyless-extractor', 'tools/normalization-notes', 'tools/security-notes', 'implementations', 'implementations/wordpress-and-protocol5' ];
	$documents = [ 'about', 'about/what-we-are-building', 'about/strategic-positioning', 'about/references', 'about/related-links', 'references', 'related-links', 'reports', 'coding-agents-guide', 'openai-handoff-guide', 'context-budget-guide', 'file-handoff', 'starter-evidence-notes', 'governance', 'governance/changelog', 'governance/roadmap', 'governance/policy-and-security', 'press' ];

	if ( in_array( $path, $technical, true ) ) {
		return 'TechArticle';
	}

	if ( in_array( $path, $documents, true ) ) {
		return 'DigitalDocument';
	}

	return 'WebPage';
}

/**
 * Last-modified timestamp for a record (explicit "modified" field, else the data file).
 */
function record_modified_time( $record ) {
	if ( ! empty( $record['modified'] ) && strtotime( $record['modified'] ) ) {
		return strtotime( $record['modified'] );
	}

	if ( 'post' === $record['type'] ) {
		return strtotime( $record['date'] );
	}

	return (int) filemtime( JAI_ROOT . '/content/pages.php' );
}

/**
 * Print all SEO tags for the view.
 */
function render_seo_meta( $view ) {
	$title       = document_title( $view );
	$description = meta_description( $view );
	$url         = canonical_url( $view );
	$site_url    = absolute_url( '/' );
	$image       = image_asset( 'assets/brand/justaniota-social-1200x630.png' );
	$image_url   = $image ? absolute_url( $image['url'] ) : '';
	$image_alt   = 'ɩ.com JustAnIota compact AI messaging preview';
	$is_post     = 'post' === $view['type'];
	$is_singular = in_array( $view['type'], [ 'home', 'page', 'post' ], true );
	$page_path   = 'page' === $view['type'] ? $view['record']['path'] : '';
	$topics      = seo_topics();
	$topic_graph = array_map(
		static function ( $topic ) {
			return [ '@type' => 'Thing', 'name' => $topic ];
		},
		$topics
	);
	$page_type   = structured_data_type( $view );
	$robots      = in_array( $view['type'], [ 'search', '404' ], true ) ? 'noindex,follow' : 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1';
	$language    = config( 'language', 'en-US' );

	$image_object = null;

	if ( $image_url ) {
		$image_object = [ '@type' => 'ImageObject', 'url' => $image_url ];

		if ( $image['width'] > 0 ) {
			$image_object['width'] = $image['width'];
		}

		if ( $image['height'] > 0 ) {
			$image_object['height'] = $image['height'];
		}

		$image_object['caption'] = $image_alt;
	}

	$graph = [
		[
			'@type'         => 'Organization',
			'@id'           => $site_url . '#organization',
			'name'          => 'JustAnIota.com',
			'alternateName' => 'ɩ.com',
			'url'           => $site_url,
			'description'   => 'ɩ.com / JustAnIota builds compact, structured AI messaging tools for IOTA-1 while UAIX.org controls UAI-1.',
			'knowsAbout'    => $topics,
		],
		[
			'@type'           => 'WebSite',
			'@id'             => $site_url . '#website',
			'url'             => $site_url,
			'name'            => 'ɩ.com | JustAnIota',
			'alternateName'   => [ 'JustAnIota', 'ɩ.com' ],
			'description'     => 'ɩ.com publishes JustAnIota implementation profiles, registry guidance, schemas, examples, validator workflows, converter tooling, governance notes, and release records.',
			'about'           => $topic_graph,
			'publisher'       => [ '@id' => $site_url . '#organization' ],
			'inLanguage'      => $language,
			'potentialAction' => [
				'@type'       => 'SearchAction',
				'target'      => absolute_url( '/en-us/search/' ) . '{search_term_string}/',
				'query-input' => 'required name=search_term_string',
			],
		],
		[
			'@type' => 'Person',
			'@id'   => $site_url . '#current-attribution',
			'name'  => 'Michael Joseph Kappel, MCP',
			'url'   => absolute_url( page_url( 'about/references' ) ),
		],
		[
			'@type'       => $page_type,
			'@id'         => $url . '#webpage',
			'url'         => $url,
			'name'        => $title,
			'description' => $description,
			'about'       => $topic_graph,
			'keywords'    => implode( ', ', $topics ),
			'isPartOf'    => [ '@id' => $site_url . '#website' ],
			'inLanguage'  => $language,
			'author'      => [ '@id' => $site_url . '#current-attribution' ],
			'publisher'   => [ '@id' => $site_url . '#organization' ],
		],
	];

	if ( $image_object ) {
		$graph[0]['logo']               = $image_object;
		$graph[3]['primaryImageOfPage'] = $image_object;
		$graph[3]['thumbnailUrl']       = $image_url;
	}

	if ( $is_singular ) {
		$record                  = $view['record'];
		$graph[3]['headline']    = $record['title'];

		if ( $is_post ) {
			$graph[3]['datePublished'] = date( DATE_W3C, strtotime( $record['date'] ) );
		} elseif ( ! empty( $record['published'] ) && strtotime( $record['published'] ) ) {
			$graph[3]['datePublished'] = date( DATE_W3C, strtotime( $record['published'] ) );
		}

		$graph[3]['dateModified'] = date( DATE_W3C, record_modified_time( $record ) );
	}

	if ( 'page' === $view['type'] && 'TechArticle' === $page_type ) {
		$graph[3]['version'] = 'JustAnIota UAI tooling draft';
	}

	$tools = [
		'tools/concept-bridge'         => 'Concept Bridge',
		'tools/converter'              => 'JustAnIota Converter',
		'tools/encoder'                => 'JustAnIota Converter',
		'tools/validator'              => 'IOTA-1 Validator',
		'tools/registry-explorer'      => 'Registry Explorer',
		'tools/html-keyless-extractor' => 'HTML Keyless Extractor',
	];

	if ( isset( $tools[ $page_path ] ) ) {
		$graph[] = [
			'@type'               => 'SoftwareApplication',
			'@id'                 => $url . '#software-application',
			'name'                => $tools[ $page_path ],
			'applicationCategory' => 'DeveloperApplication',
			'operatingSystem'     => 'Web',
			'url'                 => $url,
			'description'         => $description,
			'isAccessibleForFree' => true,
			'featureList'         => [ 'Public seed registry lookup', 'Approximate registry-backed conversion', 'Validation evidence and warnings', 'No private vectors or live private semantic engine access' ],
			'isPartOf'            => [ '@id' => $site_url . '#website' ],
		];
	}

	if ( $is_singular || 'news' === $view['type'] ) {
		$items = [];

		foreach ( breadcrumb_items( $view ) as $index => $crumb ) {
			$items[] = [
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb['label'],
				'item'     => '' !== $crumb['url'] ? absolute_url( $crumb['url'] ) : $url,
			];
		}

		$graph[] = [ '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items ];
	}

	echo '<link rel="canonical" href="' . h( $url ) . '">' . "\n";
	echo '<meta name="robots" content="' . h( $robots ) . '">' . "\n";
	echo '<meta name="description" content="' . h( $description ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . h( str_replace( '-', '_', $language ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( $is_post ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . h( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . h( $description ) . '">' . "\n";
	echo '<meta property="og:url" content="' . h( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="ɩ.com | JustAnIota">' . "\n";

	if ( $image_url ) {
		echo '<meta property="og:image" content="' . h( $image_url ) . '">' . "\n";
		echo '<meta property="og:image:secure_url" content="' . h( $image_url ) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . h( $image_alt ) . '">' . "\n";
		echo '<meta property="og:image:width" content="' . (int) $image['width'] . '">' . "\n";
		echo '<meta property="og:image:height" content="' . (int) $image['height'] . '">' . "\n";
	}

	echo '<meta name="twitter:card" content="' . ( $image_url ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . h( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . h( $description ) . '">' . "\n";
	echo '<meta name="keywords" content="' . h( implode( ', ', $topics ) ) . '">' . "\n";

	if ( $image_url ) {
		echo '<meta name="twitter:image" content="' . h( $image_url ) . '">' . "\n";
		echo '<meta name="twitter:image:alt" content="' . h( $image_alt ) . '">' . "\n";
	}

	echo '<script type="application/ld+json">' . json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}

/**
 * Favicons, touch icon and web manifest links.
 */
function render_brand_icons() {
	echo '<link rel="manifest" href="/site.webmanifest">' . "\n";

	$icons = [
		[ 'icon', 'image/png', '32x32', 'assets/brand/justaniota-official-mark-32.png' ],
		[ 'icon', 'image/png', '16x16', 'assets/brand/justaniota-official-mark-16.png' ],
		[ 'apple-touch-icon', '', '180x180', 'assets/brand/apple-touch-icon.png' ],
		[ 'shortcut icon', 'image/x-icon', '', 'assets/brand/favicon.ico' ],
	];

	foreach ( $icons as $icon ) {
		if ( ! is_file( JAI_ROOT . '/' . $icon[3] ) ) {
			continue;
		}

		echo '<link rel="' . h( $icon[0] ) . '"' . ( '' !== $icon[1] ? ' type="' . h( $icon[1] ) . '"' : '' ) . ( '' !== $icon[2] ? ' sizes="' . h( $icon[2] ) . '"' : '' ) . ' href="' . h( asset_url( $icon[3] ) ) . '">' . "\n";
	}
}

/**
 * Google Analytics 4 tag (config.php: ga4_measurement_id).
 */
function render_analytics_tag() {
	$id = (string) config( 'ga4_measurement_id', '' );

	if ( '' === $id ) {
		return;
	}

	echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . rawurlencode( $id ) . '"></script>' . "\n";
	echo '<script>' . "\n";
	echo 'window.dataLayer = window.dataLayer || [];' . "\n";
	echo 'function gtag(){dataLayer.push(arguments);}' . "\n";
	echo 'gtag("js", new Date());' . "\n";
	echo 'gtag("config", ' . json_encode( $id ) . ');' . "\n";
	echo '</script>' . "\n";
}
