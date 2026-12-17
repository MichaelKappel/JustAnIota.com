<?php
/**
 * Root discovery files generated from the page records:
 * /robots.txt, /sitemap.xml and /site.webmanifest.
 */

defined( 'JAI_ROOT' ) || exit;

function serve_robots_txt() {
	header( 'Content-Type: text/plain; charset=UTF-8' );

	echo "User-agent: *\n";
	echo "Disallow: /app/\n";
	echo "Disallow: /content/\n";
	echo "Disallow: /templates/\n";
	echo "\n";
	echo 'Sitemap: ' . absolute_url( '/sitemap.xml' ) . "\n";
}

function serve_sitemap_xml() {
	header( 'Content-Type: application/xml; charset=UTF-8' );

	$entries = [];

	foreach ( array_keys( pages() ) as $path ) {
		$record    = get_page( $path );
		$view      = 'home' === $path ? [ 'type' => 'home', 'record' => $record ] : [ 'type' => 'page', 'record' => $record ];
		$entries[] = [ canonical_url( $view ), record_modified_time( $record ) ];
	}

	foreach ( posts() as $post ) {
		$entries[] = [ canonical_url( [ 'type' => 'post', 'record' => $post ] ), record_modified_time( $post ) ];
	}

	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

	foreach ( $entries as $entry ) {
		echo "\t<url><loc>" . h( $entry[0] ) . '</loc><lastmod>' . date( 'Y-m-d', $entry[1] ) . "</lastmod></url>\n";
	}

	echo '</urlset>' . "\n";
}

function serve_webmanifest() {
	header( 'Content-Type: application/manifest+json; charset=UTF-8' );

	$icons = [];

	foreach ( [ 192, 512 ] as $size ) {
		$path = 'assets/brand/justaniota-official-mark-' . $size . '.png';

		if ( is_file( JAI_ROOT . '/' . $path ) ) {
			$icons[] = [ 'src' => '/' . $path, 'sizes' => $size . 'x' . $size, 'type' => 'image/png' ];
		}
	}

	echo json_encode(
		[
			'name'             => 'ɩ.com | JustAnIota',
			'short_name'       => 'ɩ.com',
			'description'      => 'Compact AI messaging tools for IOTA-1: converter workflows, registry-backed Unicode constraints, schemas, examples, and validation evidence.',
			'start_url'        => '/',
			'scope'            => '/',
			'display'          => 'browser',
			'background_color' => '#08111b',
			'theme_color'      => '#08111b',
			'icons'            => $icons,
		],
		JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	);
}
