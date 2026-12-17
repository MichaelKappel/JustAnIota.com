<?php
/**
 * Router for PHP's built-in development server:
 *
 *     php -S localhost:8000 router.php
 *
 * Real files under assets/ and the published files under iota-1/ are served
 * as-is; everything else goes through index.php, the same way .htaccess does
 * on Apache.
 */

$path = rawurldecode( (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );
$file = __DIR__ . $path;

if ( 0 === strpos( $path, '/assets/' ) && is_file( $file ) ) {
	return false;
}

// Published IOTA-1 files, with the same types Apache sends.
if ( preg_match( '#^/iota-1/[A-Za-z0-9._-]+$#', $path ) && is_file( $file ) ) {
	$types = [
		'txt'  => 'text/plain; charset=UTF-8',
		'json' => 'application/json',
		'js'   => 'text/javascript; charset=UTF-8',
		'mjs'  => 'text/javascript; charset=UTF-8',
	];
	$ext   = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );

	if ( isset( $types[ $ext ] ) ) {
		header( 'Content-Type: ' . $types[ $ext ] );
		header( 'Access-Control-Allow-Origin: *' );
		header( 'Content-Length: ' . filesize( $file ) );
		if ( 'HEAD' !== $_SERVER['REQUEST_METHOD'] ) {
			readfile( $file );
		}
		return true;
	}
}

require __DIR__ . '/index.php';
