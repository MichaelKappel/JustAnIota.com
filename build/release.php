<?php
/**
 * Builds the release zip for the JustAnIota.com plain PHP site.
 *
 *     php build/release.php              write JustAnIota-{version}.zip next to the site folder
 *     php build/release.php --out=DIR    write it into DIR instead
 *
 * Steps, and the build stops at the first failure:
 *   1. The version in app/version.php is {major}.{minor}.{revision} and is named in
 *      README.md (title line and changelog), .uai/short-term-memory.uai and
 *      .uai/exports/manifest.json.
 *   2. php tests/run.php passes.
 *   3. The zip is written with the site files at its ROOT: index.php, .htaccess,
 *      app/, .uai/ and so on, with no wrapper folder. Extracting it inside the web
 *      root (public_html/) is the whole deployment.
 *   4. The zip is read back and checked: root files present, no wrapper folder,
 *      hidden files included, every file present, app/version.php matches.
 *   5. The owner's deploy and verify steps are printed.
 *
 * Needs only the PHP CLI with the zip extension.
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$root = dirname( __DIR__ );
$out  = dirname( $root );
define( 'JAI_ROOT', $root );

// Any stop before the last step is a failed build, never a silent success.
$finished = false;
register_shutdown_function(
	function () use ( &$finished ) {
		if ( ! $finished ) {
			fwrite( STDERR, "\nRELEASE STOPPED before it finished. No zip was delivered.\n" );
			exit( 1 );
		}
	}
);
foreach ( array_slice( $argv, 1 ) as $arg ) {
	if ( 0 === strpos( $arg, '--out=' ) ) {
		$out = rtrim( substr( $arg, 6 ), '/\\' );
	} else {
		fwrite( STDERR, "Unknown option {$arg}\n" );
		exit( 2 );
	}
}

function stop( $message ) {
	global $finished;
	$finished = true;
	fwrite( STDERR, "\nRELEASE STOPPED: {$message}\n" );
	exit( 1 );
}

function step( $text ) {
	echo "\n== {$text}\n";
}

if ( ! class_exists( 'ZipArchive' ) ) {
	stop( 'the PHP zip extension is missing (install php-zip).' );
}
if ( ! is_dir( $out ) || ! is_writable( $out ) ) {
	stop( "output folder {$out} does not exist or is not writable." );
}

/* 1. Version is consistent everywhere ------------------------------- */

step( '1. Version' );
require $root . '/app/version.php';
$v = JAI_VERSION;
if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $v ) ) {
	stop( "app/version.php has '{$v}', expected {major}.{minor}.{revision}." );
}
$readme   = (string) @file_get_contents( $root . '/README.md' );
$stm      = (string) @file_get_contents( $root . '/.uai/short-term-memory.uai' );
$manifest = json_decode( (string) @file_get_contents( $root . '/.uai/exports/manifest.json' ), true );
$need     = [
	'README.md title line "**Version ' . $v . '**"' => false !== strpos( $readme, '**Version ' . $v . '**' ),
	'README.md changelog heading "### ' . $v . ' —"' => (bool) preg_match( '/^### ' . preg_quote( $v, '/' ) . ' —/m', $readme ),
	'.uai/short-term-memory.uai "Site version: ' . $v . '"' => false !== strpos( $stm, 'Site version: ' . $v ),
	'.uai/exports/manifest.json site_version' => is_array( $manifest ) && isset( $manifest['site_version'] ) && $v === $manifest['site_version'],
];
foreach ( $need as $what => $ok ) {
	echo ( $ok ? 'ok   ' : 'MISSING ' ) . $what . "\n";
	if ( ! $ok ) {
		stop( "version {$v} is not recorded in {$what}. Update it (run php tests/run.php --write-manifest for the manifest)." );
	}
}

/* 2. Full test suite ------------------------------------------------ */

step( '2. Tests (php tests/run.php)' );
$lines = [];
exec( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $root . '/tests/run.php' ) . ' 2>&1', $lines, $code );
echo implode( "\n", array_slice( $lines, -4 ) ) . "\n";
if ( 0 !== $code ) {
	stop( 'tests failed. Run php tests/run.php and fix every FAIL line.' );
}

/* 3. Write the zip: site files at the zip root ---------------------- */

step( '3. Zip' );
$skip  = '#(^|/)(\.git|\.DS_Store|Thumbs\.db|node_modules)(/|$)|^JustAnIota-[^/]*\.zip$#i';
$files = [];
$it    = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) );
foreach ( $it as $file ) {
	if ( ! $file->isFile() ) {
		continue;
	}
	$rel = ltrim( str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) ) ), '/' );
	if ( ! preg_match( $skip, $rel ) ) {
		$files[ $rel ] = $file->getPathname();
	}
}
ksort( $files, SORT_STRING );

$zip_path = $out . '/JustAnIota-' . $v . '.zip';
if ( is_file( $zip_path ) && ! unlink( $zip_path ) ) {
	stop( "cannot replace {$zip_path}." );
}
$zip = new ZipArchive();
if ( true !== $zip->open( $zip_path, ZipArchive::CREATE | ZipArchive::EXCL ) ) {
	stop( "cannot create {$zip_path}." );
}
foreach ( $files as $rel => $abs ) {
	$zip->addFile( $abs, $rel );
}
$zip->close();

/* 4. Read the zip back and check its layout ------------------------- */

step( '4. Check the zip' );
$zip = new ZipArchive();
if ( true !== $zip->open( $zip_path ) ) {
	stop( "cannot reopen {$zip_path}." );
}
$names = [];
for ( $i = 0; $i < $zip->numFiles; $i++ ) {
	$names[ $zip->getNameIndex( $i ) ] = true;
}
$tops = [];
foreach ( array_keys( $names ) as $n ) {
	$tops[ explode( '/', $n, 2 )[0] ] = true;
}
$zip_version = preg_match( "/JAI_VERSION\s*=\s*'([^']+)'/", (string) $zip->getFromName( 'app/version.php' ), $m ) ? $m[1] : '';
$zip->close();

$checks = [
	'index.php at the zip root'               => isset( $names['index.php'] ),
	'.htaccess at the zip root (hidden file)' => isset( $names['.htaccess'] ),
	'.uai/ memory included (hidden folder)'   => isset( $names['.uai/startup-packet.uai'] ),
	'no wrapper folder (more than one top-level entry)' => count( $tops ) > 5,
	'every site file is in the zip'           => count( $names ) === count( $files ),
	'app/version.php in the zip says ' . $v   => $zip_version === $v,
];
foreach ( $checks as $what => $ok ) {
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $what . "\n";
	if ( ! $ok ) {
		@unlink( $zip_path );
		stop( "zip check failed: {$what}." );
	}
}
printf( "%s  %d files  %.2f MB\n", $zip_path, count( $names ), filesize( $zip_path ) / 1048576 );

/* 5. Owner steps ---------------------------------------------------- */

step( "5. Deploy JustAnIota-{$v}.zip (owner) and verify" );
echo <<<TXT
The zip has no wrapper folder: its root IS the web root.

 1. Upload JustAnIota-{$v}.zip into the web root (public_html/).
 2. Extract it right there, into public_html itself, and allow it to overwrite.
    Afterwards public_html/index.php, public_html/.htaccess, public_html/app/
    and public_html/.uai/ must exist. If you see public_html/JustAnIota-{$v}/
    or public_html/justaniota-site/ instead, the files went into a subfolder
    and the live site has NOT changed: move that folder's contents up into
    public_html/ and delete the empty folder.
 3. Delete JustAnIota-{$v}.zip from public_html/.
 4. Verify. The deploy is done only when this passes:
        php tests/run.php --live=https://justaniota.com
    or open https://justaniota.com/en-us/ and read the footer:
    it must say "Site version {$v}".

TXT;
$finished = true;
exit( 0 );
