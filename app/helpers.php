<?php
/**
 * Small, dependency-free helpers shared by the router and the templates.
 */

defined( 'JAI_ROOT' ) || exit;

/**
 * Escape text for HTML element content and attribute values.
 *
 * Existing entities are left alone, matching WordPress esc_html()/esc_attr().
 */
function h( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false );
}

/**
 * Read a setting from config.php.
 */
function config( $key, $default = null ) {
	static $config = null;

	if ( null === $config ) {
		$config = require JAI_ROOT . '/config.php';
	}

	return array_key_exists( $key, $config ) ? $config[ $key ] : $default;
}

/**
 * Load a data file from content/ once.
 */
function data( $name ) {
	static $cache = [];

	if ( ! isset( $cache[ $name ] ) ) {
		$file           = JAI_ROOT . '/content/' . $name . '.php';
		$cache[ $name ] = is_file( $file ) ? require $file : [];
	}

	return $cache[ $name ];
}

/**
 * Normalize a path to "/" or "/a/b/".
 */
function normalize_path( $path ) {
	$path = '/' . trim( (string) $path, '/' );

	return '/' === $path ? '/' : $path . '/';
}

/**
 * Root-relative URL for a page path such as "tools/validator".
 */
function page_url( $path ) {
	$path = trim( (string) $path, '/' );

	return ( '' === $path || 'home' === $path ) ? '/' : '/' . $path . '/';
}

/**
 * Root-relative URL for a static asset, with a cache-busting version for CSS/JS.
 */
function asset_url( $path ) {
	$path = ltrim( (string) $path, '/' );
	$file = JAI_ROOT . '/' . $path;

	if ( preg_match( '/\.(css|js)$/', $path ) && is_file( $file ) ) {
		return '/' . $path . '?ver=' . filemtime( $file );
	}

	return '/' . $path;
}

/**
 * Hosts that publish under the canonical https://justaniota.com origin.
 */
function public_hosts() {
	return [
		'justaniota.com', 'www.justaniota.com',
		'uaix.org', 'www.uaix.org', 'uiax.org', 'www.uiax.org',
		'xn--8na.com', 'www.xn--8na.com', 'ɩ.com', 'www.ɩ.com',
	];
}

/**
 * Short-domain hosts that only redirect to the canonical host.
 */
function short_domain_hosts() {
	return [ 'xn--8na.com', 'www.xn--8na.com', 'ɩ.com', 'www.ɩ.com' ];
}

/**
 * Current request host without port, lower-cased.
 */
function request_host() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';

	return strtolower( preg_replace( '/:\d+$/', '', $host ) );
}

/**
 * Absolute site origin (no trailing slash) for canonical and social URLs.
 */
function site_origin() {
	static $origin = null;

	if ( null !== $origin ) {
		return $origin;
	}

	$configured = config( 'site_url' );

	if ( is_string( $configured ) && '' !== trim( $configured ) ) {
		return $origin = rtrim( trim( $configured ), '/' );
	}

	if ( in_array( request_host(), public_hosts(), true ) ) {
		return $origin = 'https://justaniota.com';
	}

	$https  = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== strtolower( (string) $_SERVER['HTTPS'] ) )
		|| ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( (string) $_SERVER['HTTP_X_FORWARDED_PROTO'] ) )
		|| ( isset( $_SERVER['SERVER_PORT'] ) && 443 === (int) $_SERVER['SERVER_PORT'] );
	$host   = isset( $_SERVER['HTTP_HOST'] ) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';

	return $origin = ( $https ? 'https' : 'http' ) . '://' . $host;
}

/**
 * Absolute URL for a root-relative path.
 */
function absolute_url( $path = '/' ) {
	return site_origin() . '/' . ltrim( (string) $path, '/' );
}

/**
 * Prefix a public path with the en-us locale segment, as the theme did for
 * canonical URLs ("/about/" -> "/en-us/about/").
 */
function locale_path( $path = '/' ) {
	$path  = normalize_path( preg_replace( '#/+#', '/', (string) $path ) );
	$first = strtolower( (string) strtok( trim( $path, '/' ), '/' ) );

	if ( in_array( $first, [ 'en-us', 'zh-cn' ], true ) ) {
		return $path;
	}

	return '/' === $path ? '/en-us/' : '/en-us' . $path;
}

/**
 * Port of WordPress sanitize_title() ("save" context) for heading anchors.
 */
function sanitize_title( $title ) {
	$title = strip_tags( (string) $title );
	$title = remove_accents( $title );
	$title = preg_replace( '|%([a-fA-F0-9][a-fA-F0-9])|', '---$1---', $title );
	$title = str_replace( '%', '', $title );
	$title = preg_replace( '|---([a-fA-F0-9][a-fA-F0-9])---|', '%$1', $title );

	if ( preg_match( '//u', $title ) ) {
		$title = mb_strtolower( $title, 'UTF-8' );
		$title = utf8_uri_encode( $title );
	}

	$title = strtolower( $title );
	// Non-breaking spaces, en dashes and em dashes become hyphens.
	$title = str_replace( [ '%c2%a0', '%e2%80%93', '%e2%80%94' ], '-', $title );
	$title = str_replace( [ '&nbsp;', '&#160;', '&ndash;', '&#8211;', '&mdash;', '&#8212;' ], '-', $title );
	$title = str_replace( '/', '-', $title );
	// Drop punctuation that WordPress strips in the save context.
	$title = str_replace(
		[ '%c2%ad', '%c2%a1', '%c2%bf', '%c2%ab', '%c2%bb', '%e2%80%b9', '%e2%80%ba', '%e2%80%98', '%e2%80%99', '%e2%80%9c', '%e2%80%9d', '%e2%80%9a', '%e2%80%9b', '%e2%80%9e', '%e2%80%9f', '%e2%80%a2', '%c2%a9', '%c2%ae', '%c2%b0', '%e2%80%a6', '%e2%84%a2', '%c2%b4', '%cb%8a', '%cc%81', '%cd%81', '%cc%80', '%cc%84', '%cc%8c', '%e2%80%8b', '%e2%80%8c', '%e2%80%8d', '%e2%80%8e', '%e2%80%8f', '%e2%80%aa', '%e2%80%ab', '%e2%80%ac', '%e2%80%ad', '%e2%80%ae', '%ef%bb%bf', '%ef%bf%bc' ],
		'',
		$title
	);
	$title = str_replace( '%c3%97', 'x', $title );
	$title = preg_replace( '/&.+?;/', '', $title );
	$title = str_replace( '.', '-', $title );
	$title = preg_replace( '/[^%a-z0-9 _-]/', '', $title );
	$title = preg_replace( '/\s+/', '-', $title );
	$title = preg_replace( '|-+|', '-', $title );

	return trim( $title, '-' );
}

/**
 * Percent-encode non-ASCII bytes the way WordPress utf8_uri_encode() does.
 */
function utf8_uri_encode( $text ) {
	$out = '';

	foreach ( preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
		if ( strlen( $char ) === 1 ) {
			$out .= $char;
			continue;
		}

		foreach ( str_split( $char ) as $byte ) {
			$out .= '%' . strtolower( bin2hex( $byte ) );
		}
	}

	return $out;
}

/**
 * Transliterate common Latin accents (subset of WordPress remove_accents()).
 */
function remove_accents( $text ) {
	if ( ! preg_match( '/[\x80-\xff]/', $text ) ) {
		return $text;
	}

	if ( class_exists( 'Normalizer' ) ) {
		$decomposed = Normalizer::normalize( $text, Normalizer::FORM_D );

		if ( is_string( $decomposed ) ) {
			// Remove combining marks only from Latin letters, leave other scripts alone.
			$text = preg_replace( '/(?<=[A-Za-z])\p{Mn}+/u', '', $decomposed );
			$text = Normalizer::normalize( $text, Normalizer::FORM_C );
		}
	}

	return strtr(
		$text,
		[ 'ß' => 'ss', 'Æ' => 'AE', 'æ' => 'ae', 'Ø' => 'O', 'ø' => 'o', 'Œ' => 'OE', 'œ' => 'oe', 'Ð' => 'D', 'ð' => 'd', 'Þ' => 'TH', 'þ' => 'th', 'Ł' => 'L', 'ł' => 'l' ]
	);
}

/**
 * Collapse markup into a search/meta-friendly sentence (theme port).
 */
function trim_meta_text( $text, $limit = 165 ) {
	$text = trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $text ) ) );

	if ( '' === $text || mb_strlen( $text ) <= $limit ) {
		return $text;
	}

	$trimmed = mb_substr( $text, 0, $limit + 1 );
	$space   = mb_strrpos( $trimmed, ' ' );

	if ( false !== $space ) {
		$trimmed = mb_substr( $trimmed, 0, $space );
	}

	return rtrim( $trimmed, " \t\n\r\0\x0B.,;:-" ) . '.';
}

/**
 * Trim text to a number of words, WordPress wp_trim_words() style.
 */
function trim_words( $text, $words = 55, $more = '&hellip;' ) {
	$text  = trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $text ) ) );
	$parts = preg_split( '/[\n\r\t ]+/', $text, $words + 1, PREG_SPLIT_NO_EMPTY );

	if ( count( $parts ) > $words ) {
		array_pop( $parts );

		return implode( ' ', $parts ) . $more;
	}

	return implode( ' ', $parts );
}

/**
 * Human-readable file size (theme port of uaix_authority_format_file_size()).
 */
function format_file_size( $bytes ) {
	$bytes = (int) $bytes;

	if ( $bytes <= 0 ) {
		return '';
	}

	if ( $bytes >= 1048576 ) {
		return sprintf( '%.1f MB', $bytes / 1048576 );
	}

	if ( $bytes >= 1024 ) {
		return sprintf( '%.1f KB', $bytes / 1024 );
	}

	return sprintf( '%d bytes', $bytes );
}

/**
 * Metadata for an image under the web root, or null when it is missing.
 */
function image_asset( $path ) {
	$path = ltrim( (string) $path, '/' );
	$file = JAI_ROOT . '/' . $path;

	if ( '' === $path || ! is_file( $file ) ) {
		return null;
	}

	$size = @getimagesize( $file );

	return [
		'path'     => $path,
		'url'      => asset_url( $path ),
		'filename' => basename( $path ),
		'width'    => is_array( $size ) ? (int) $size[0] : 0,
		'height'   => is_array( $size ) ? (int) $size[1] : 0,
	];
}

/**
 * Number formatting with thousands separators.
 */
function number( $value ) {
	return number_format( (int) $value );
}

/**
 * Send a redirect and stop.
 */
function redirect( $location, $status = 301 ) {
	header( 'Location: ' . $location, true, $status );
	exit;
}
