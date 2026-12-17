<?php
/**
 * Loads the application. Included by index.php only.
 */

defined( 'JAI_ROOT' ) || exit;

mb_internal_encoding( 'UTF-8' );

if ( ! ini_get( 'date.timezone' ) ) {
	date_default_timezone_set( 'UTC' );
}

require JAI_ROOT . '/app/version.php';
require JAI_ROOT . '/app/helpers.php';
require JAI_ROOT . '/app/records.php';
require JAI_ROOT . '/app/components.php';
require JAI_ROOT . '/app/content.php';
require JAI_ROOT . '/app/render.php';
require JAI_ROOT . '/app/search.php';
require JAI_ROOT . '/app/seo.php';
require JAI_ROOT . '/app/machine.php';
require JAI_ROOT . '/app/router.php';

/**
 * Render a full HTML page: header, body template, footer.
 */
function render_view( $template, array $view, $status = 200 ) {
	$GLOBALS['jai_view'] = $view;

	http_response_code( $status );
	header( 'Content-Type: text/html; charset=UTF-8' );

	if ( in_array( $view['type'], [ 'search', '404' ], true ) ) {
		header( 'X-Robots-Tag: noindex, follow' );
	}

	require JAI_ROOT . '/templates/header.php';
	require JAI_ROOT . '/templates/' . $template . '.php';
	require JAI_ROOT . '/templates/footer.php';
}

/**
 * Body classes kept close to the WordPress output for custom CSS hooks.
 */
function body_classes( array $view ) {
	$classes = [];

	switch ( $view['type'] ) {
		case 'home':
			$classes = [ 'home', 'page', 'page-id-' . (int) $view['record']['id'], 'uaix-front-page', 'uaix-page-view' ];
			break;
		case 'page':
			$classes = [ 'page', 'page-id-' . (int) $view['record']['id'] ];

			if ( page_children( $view['record']['path'] ) ) {
				$classes[] = 'page-parent';
			}

			if ( page_ancestors( $view['record']['path'] ) ) {
				$classes[] = 'page-child';
			}

			$classes[] = 'uaix-page-view';
			break;
		case 'post':
			$classes = [ 'single', 'single-post', 'postid-' . (int) $view['record']['id'] ];
			break;
		case 'news':
			$classes = [ 'blog', 'uaix-index-view' ];
			break;
		case 'search':
			$classes = [ 'search', $view['results'] ? 'search-results' : 'search-no-results' ];
			break;
		default:
			$classes = [ 'error404' ];
	}

	$classes[] = 'uaix-no-sidebar';

	return implode( ' ', $classes );
}
