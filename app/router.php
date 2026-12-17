<?php
/**
 * Request routing: maps clean URLs onto views, replacing WordPress rewrite
 * rules, canonical redirects and the theme's template_redirect hooks.
 *
 *   /                          home
 *   /{page path}/              page (from content/pages.php)
 *   /news/ , /news/page/N/     news archive
 *   /YYYY/MM/DD/slug/          news post (from content/posts.php)
 *   /search/{terms}/[page/N/]  search (?surface=lane)
 *   /en-us/... , /zh-cn/...    same content; canonical links use /en-us/
 *   /robots.txt /sitemap.xml /site.webmanifest
 */

defined( 'JAI_ROOT' ) || exit;

function handle_request() {
	$uri   = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$path  = rawurldecode( (string) parse_url( $uri, PHP_URL_PATH ) );
	$query = (string) parse_url( $uri, PHP_URL_QUERY );
	$path  = '/' . ltrim( preg_replace( '#/+#', '/', $path ), '/' );

	$GLOBALS['jai_request_path'] = normalize_path( $path );

	// Never expose memory, test or application files, even if the web server forwards them.
	if ( is_internal_path( $path ) ) {
		return render_not_found( $path );
	}

	// The short brand domain only redirects to the canonical host.
	if ( config( 'redirect_short_domain', true ) && in_array( request_host(), short_domain_hosts(), true ) ) {
		$machine = (bool) preg_match( '#^/(\.well-known|robots\.txt|sitemap\.xml|site\.webmanifest|favicon\.ico|assets/)#', $path );
		$target  = 'https://justaniota.com' . ( $machine ? $path : locale_path( $path ) );
		redirect( $target . ( '' !== $query ? '?' . $query : '' ) );
	}

	switch ( strtolower( $path ) ) {
		case '/robots.txt':
			return serve_robots_txt();
		case '/sitemap.xml':
			return serve_sitemap_xml();
		case '/site.webmanifest':
			return serve_webmanifest();
	}

	// ?s=term searches redirect to the clean /search/term/ URL.
	if ( isset( $_GET['s'] ) && '' !== trim( (string) $_GET['s'] ) ) {
		$lane = search_lane_filter();
		redirect( search_url( trim( (string) $_GET['s'] ) ) . ( 'all' !== $lane ? '?surface=' . rawurlencode( $lane ) : '' ) );
	}

	// Optional locale prefix.
	$locale_prefix = '';

	if ( preg_match( '#^/(en-us|zh-cn)(/.*)?$#i', $path, $m ) ) {
		$locale_prefix = '/' . strtolower( $m[1] );
		$path          = isset( $m[2] ) && '' !== $m[2] ? $m[2] : '/';
	}

	// Pages live at trailing-slash URLs.
	if ( '/' !== $path && '/' !== substr( $path, -1 ) && ! preg_match( '/\.[a-z0-9]{2,5}$/i', $path ) ) {
		redirect( $locale_prefix . str_replace( '%2F', '/', rawurlencode( $path ) ) . '/' . ( '' !== $query ? '?' . $query : '' ) );
	}

	$GLOBALS['jai_request_path'] = normalize_path( $path );
	$trimmed                     = trim( $path, '/' );

	if ( '' === $trimmed ) {
		return render_view( 'home', [ 'type' => 'home', 'record' => get_page( 'home' ) ] );
	}

	if ( 'home' === $trimmed ) {
		redirect( $locale_prefix . '/' );
	}

	if ( preg_match( '#^search/(.+?)(?:/page/(\d+))?$#', $trimmed, $m ) ) {
		return render_search( str_replace( '+', ' ', $m[1] ), isset( $m[2] ) ? (int) $m[2] : 1 );
	}

	if ( 'search' === $trimmed ) {
		return render_search( '', 1 );
	}

	if ( preg_match( '#^news(?:/page/(\d+))?$#', $trimmed, $m ) ) {
		return render_news( isset( $m[1] ) ? (int) $m[1] : 1 );
	}

	if ( preg_match( '#^\d{4}/\d{2}/\d{2}/[^/]+$#', $trimmed ) ) {
		$post = get_post_by_path( $trimmed );

		if ( $post ) {
			return render_view( 'single', [ 'type' => 'post', 'record' => $post ] );
		}
	}

	$page = get_page( $trimmed );

	if ( $page ) {
		return render_view( 'press' === $trimmed ? 'press' : 'page', [ 'type' => 'page', 'record' => $page ] );
	}

	$redirects = data( 'redirects' );

	if ( isset( $redirects[ $trimmed ] ) ) {
		redirect( $locale_prefix . page_url( $redirects[ $trimmed ] ) );
	}

	// Like WordPress, send an unknown path whose last segment is a unique page slug to that page.
	$guess = guess_page_path( basename( $trimmed ) );

	if ( null !== $guess && $guess !== $trimmed ) {
		redirect( $locale_prefix . page_url( $guess ) );
	}

	return render_not_found( $path );
}

/**
 * Page path whose last segment equals $slug, when exactly one page has it.
 */
function guess_page_path( $slug ) {
	$matches = [];

	foreach ( array_keys( pages() ) as $path ) {
		if ( 'home' !== $path && basename( $path ) === $slug ) {
			$matches[] = $path;
		}
	}

	return 1 === count( $matches ) ? $matches[0] : null;
}

function render_not_found( $path ) {
	return render_view( '404', [ 'type' => '404', 'path' => $path ], 404 );
}

function render_news( $page_number ) {
	$per_page = max( 1, (int) config( 'per_page', 10 ) );
	$all      = posts();
	$total    = (int) ceil( count( $all ) / $per_page );

	if ( $page_number > 1 && $page_number > $total ) {
		return render_not_found( '/news/page/' . $page_number . '/' );
	}

	return render_view(
		'news',
		[
			'type'        => 'news',
			'record'      => get_page( 'news' ),
			'posts'       => array_slice( $all, ( $page_number - 1 ) * $per_page, $per_page ),
			'page'        => $page_number,
			'total_pages' => $total,
		]
	);
}

function render_search( $query, $page_number ) {
	$query    = trim( (string) $query );
	$lane     = search_lane_filter();
	$per_page = max( 1, (int) config( 'per_page', 10 ) );
	$all      = search_records( $query, $lane );
	$total    = (int) ceil( count( $all ) / $per_page );

	if ( $page_number > 1 && $page_number > $total ) {
		return render_not_found( '/search/' . $query . '/page/' . $page_number . '/' );
	}

	return render_view(
		'search',
		[
			'type'        => 'search',
			'query'       => $query,
			'lane'        => $lane,
			'found'       => count( $all ),
			'results'     => array_slice( $all, ( $page_number - 1 ) * $per_page, $per_page ),
			'page'        => $page_number,
			'total_pages' => $total,
		]
	);
}

/**
 * Paths that are never web content: AI memory (.uai, docs, AGENTS.md), tests,
 * build scripts, application code and project files. Checked before any other routing.
 */
function is_internal_path( $path ) {
	return (bool) preg_match(
		'#(^|/)\.uai(/|$)|\.uai$|^/((en-us|zh-cn)/)?(app|content|templates|docs|tests|build)(/|$)|^/((en-us|zh-cn)/)?(config\.php|router\.php|README\.md|AGENTS\.md)$|\.zip$#i',
		$path
	);
}
