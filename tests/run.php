<?php
/**
 * Release check suite for the JustAnIota.com plain PHP site.
 *
 *     php tests/run.php                   run every check
 *     php tests/run.php --write-manifest  regenerate .uai/exports/manifest.json first
 *     php tests/run.php --port=8123       use a fixed port for the built-in server
 *     php tests/run.php --live=https://justaniota.com
 *                                         check the DEPLOYED site instead: the live footer
 *                                         version must equal app/version.php, and the
 *                                         known deploy failures are diagnosed
 *
 * Needs only the PHP CLI. Starts `php -S` with router.php on a local port,
 * crawls the site, and checks memory files. Exit code 0 means every check passed.
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

define( 'TEST_ROOT', dirname( __DIR__ ) );
define( 'JAI_ROOT', TEST_ROOT );

/**
 * Original protected bytes of the Totem and Taboo (owner-protected anchors).
 * The live files must start with exactly these bytes. Change only on an exact
 * owner order that changes the original text.
 */
const PROTECTED_PREFIXES = [
	'.uai/totem.uai' => [ 4473, 'ed5327b84729e20edd00cf21e4ea0fe18b204e0139d7db8727c1c1997cac5c7c' ],
	'.uai/taboo.uai' => [ 3070, '780faddd62a38410eec1966175c25b1924a0291a70df0792f187433204edbbe2' ],
];

/**
 * Published IOTA-1 1.0.0-alpha.2 files that the unpublished 1.0.0-alpha.3.c1 candidate
 * must leave unchanged. Change only when a new IOTA-1 version is released.
 */
const PUBLISHED_ALPHA2 = [
	'iota-1/primer.txt'          => 'e129328420f25a12a8826601094dedfda2c1abbd66bf6b055b778d63386e1d08',
	'iota-1/vectors.json'        => '82f9b12cd3969262f8dac96a37b8c75c2123ccd1268b2407b64c77331b3ad71e',
	'iota-1/core-registry.json'  => '6f6ed4e2e0f94a7fce5ad43db36865a8fbd82b6c2bc654bf2045091ea6a33ef4',
	'iota-1/envelope.schema.json' => 'be51b1f93fde51d91305b43775d8a5a9ad8a15a79224de34cceaf40adac9c392',
];

/** Unpublished draft m1 files, the TABOO-03 check, and the reasoning-transfer kit sources (r3 shipped, r4 draft). */
const CANDIDATE_VECTORS = 'build/iota-1/candidate/vectors-1.0.0-alpha.3.m1.json';
const CANDIDATE_PRIMER  = 'build/iota-1/candidate/primer-1.0.0-alpha.3.m1.txt';
const TABOO03_CHECK     = 'build/iota-1/m1/taboo03.py';
const KIT_R3_FILES      = [ 'ASSIGNMENT.md', 'README.md', 'tasks.json', 'graphs.mjs', 'render.mjs', 'kit.mjs', 'run.mjs', 'score.mjs', 'measure.mjs', 'check.mjs', 'package.json', 'pack.sh' ];
const KIT_R4_FILES      = [ 'ASSIGNMENT.md', 'README.md', 'tasks.json', 'graphs.mjs', 'render.mjs', 'kit.mjs', 'run.mjs', 'score.mjs', 'measure.mjs', 'check.mjs', 'package.json', 'pack.sh' ];
/** Kit r3's frozen copies: byte-identical to the shipped iota1-agent-test-kit-r3.zip. */
const KIT_R3_FROZEN = [
	'build/agent-test-kit-r3/iota-1/iota1.js'                                     => '99db02b26890d61142090ebc212b9aa07e8928872a1fa4ea849f2d79dabf98ec',
	'build/agent-test-kit-r3/iota-1/primer.txt'                                   => 'e129328420f25a12a8826601094dedfda2c1abbd66bf6b055b778d63386e1d08',
	'build/agent-test-kit-r3/iota-1/core-registry.json'                           => '6f6ed4e2e0f94a7fce5ad43db36865a8fbd82b6c2bc654bf2045091ea6a33ef4',
	'build/agent-test-kit-r3/iota-1/candidate/primer-1.0.0-alpha.3.c1.txt'        => '995e5b52e7cf71de620286f401ec966e4931b56ab4203c298e1dc0aab040a9c1',
	'build/agent-test-kit-r3/iota-1/candidate/vectors-1.0.0-alpha.3.c1.json'      => 'de20f51b03585ad60c42cc10073c2e5164cb98df10b2893c771e65793c489d41',
];

/** Talisman is empty by owner decision (2026-12-15). */
const PROTECTED_EMPTY = [ '.uai/talisman.uai' ];

/** Published text must not contain these (Taboo TABOO-01). */
const TABOO_PATTERN = '/safe|guardrail/i';

/** Internal paths that must never be served. */
const DENIED_PATHS = [
	'/.uai/', '/.uai/totem.uai', '/.uai/readme.human', '/.uai/exports/manifest.json',
	'/en-us/.uai/taboo.uai', '/docs/', '/docs/long-term-memory/index.md',
	'/docs/long-term-memory/reports/README.md', '/tests/', '/tests/run.php',
	'/build/', '/build/iota-1/gen_registry.py', '/build/release.php', '/JustAnIota-1.0.0.zip', '/AGENTS.md', '/README.md', '/config.php', '/router.php', '/app/version.php',
	'/content/pages.php', '/templates/page.php', '/en-us/docs/long-term-memory/index.md',
];

$failures = [];
$passes   = 0;

function check( $ok, $label, $detail = '' ) {
	global $failures, $passes;
	if ( $ok ) {
		$passes++;
		return true;
	}
	$failures[] = $label . ( '' !== $detail ? ' — ' . $detail : '' );
	return false;
}

function section( $title ) {
	echo "\n== {$title}\n";
}

function rel( $abs ) {
	return ltrim( str_replace( '\\', '/', substr( $abs, strlen( TEST_ROOT ) ) ), '/' );
}

function list_files( $dir, $pattern = null ) {
	$out = [];
	if ( ! is_dir( $dir ) ) {
		return $out;
	}
	$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
	foreach ( $it as $file ) {
		if ( $file->isFile() && ( null === $pattern || preg_match( $pattern, $file->getFilename() ) ) ) {
			$out[] = $file->getPathname();
		}
	}
	sort( $out );
	return $out;
}

/* ------------------------------------------------------------------ */
/* Manifest                                                            */
/* ------------------------------------------------------------------ */

function manifest_file_list() {
	$files = [ TEST_ROOT . '/AGENTS.md' ];
	foreach ( list_files( TEST_ROOT . '/.uai' ) as $f ) {
		if ( 'exports/manifest.json' !== substr( rel( $f ), 5 ) ) {
			$files[] = $f;
		}
	}
	$ltm = TEST_ROOT . '/docs/long-term-memory';
	foreach ( glob( $ltm . '/*.md' ) as $f ) {
		$files[] = $f;
	}
	foreach ( [ 'reports/README.md', 'reports/reports-manifest.json', 'history/README.md', 'history/history-manifest.json' ] as $f ) {
		if ( is_file( $ltm . '/' . $f ) ) {
			$files[] = $ltm . '/' . $f;
		}
	}
	$files[] = TEST_ROOT . '/docs/.htaccess';
	$files[] = TEST_ROOT . '/build/.htaccess';
	$files[] = TEST_ROOT . '/tests/.htaccess';
	$files = array_values( array_unique( $files ) );
	sort( $files );
	return $files;
}

function startup_order() {
	$text  = (string) @file_get_contents( TEST_ROOT . '/.uai/startup-packet.uai' );
	$order = [];
	if ( preg_match( '/## Required, in order\s*\n(.*?)\n## /s', $text, $m ) ) {
		preg_match_all( '/^\d+\.\s+`([^`]+)`/m', $m[1], $mm );
		$order = $mm[1];
	}
	return $order;
}

function build_manifest() {
	require_once TEST_ROOT . '/app/version.php';
	$files = [];
	foreach ( manifest_file_list() as $f ) {
		$files[] = [ 'path' => rel( $f ), 'bytes' => filesize( $f ), 'sha256' => hash_file( 'sha256', $f ) ];
	}
	$protected = [];
	foreach ( PROTECTED_PREFIXES as $path => $p ) {
		$protected[] = [ 'path' => $path, 'original_prefix_bytes' => $p[0], 'original_prefix_sha256' => $p[1], 'rule' => 'original owner-protected bytes; authorized additions appended below' ];
	}
	foreach ( PROTECTED_EMPTY as $path ) {
		$protected[] = [ 'path' => $path, 'bytes' => 0, 'rule' => 'empty by owner decision 2026-12-15' ];
	}
	return [
		'format'        => 'justaniota.uai-manifest.v1',
		'project'       => 'JustAnIota.com',
		'site_version'  => JAI_VERSION,
		'memory'        => [ 'hot' => '.uai/', 'durable' => 'docs/long-term-memory/', 'pointer_ledger' => '.uai/long-term-memory.uai', 'setup' => '.uai/system-profile.uai' ],
		'startup_order' => array_values( array_unique( array_merge( [ 'AGENTS.md' ], startup_order() ) ) ),
		'protected'     => $protected,
		'files'         => $files,
	];
}

/** Files published under /iota-1/, in index order, with media types. */
const IOTA_FILES = [
	'primer.txt'            => [ 'primer', 'text/plain; charset=UTF-8' ],
	'core-registry.json'    => [ 'registry', 'application/json' ],
	'envelope.schema.json'  => [ 'schema', 'application/json' ],
	'vectors.json'          => [ 'vectors', 'application/json' ],
	'iota1.js'              => [ 'reference-implementation', 'text/javascript; charset=UTF-8' ],
	'benchmark.json'        => [ 'benchmark', 'application/json' ],
	'benchmark-corpus.json' => [ 'benchmark-corpus', 'application/json' ],
	'benchmark.mjs'         => [ 'benchmark-script', 'text/javascript; charset=UTF-8' ],
	'agent-test-1.json'     => [ 'agent-test', 'application/json' ],
];

function build_iota_index() {
	$registry  = json_decode( (string) file_get_contents( TEST_ROOT . '/iota-1/core-registry.json' ), true );
	$artifacts = [];
	foreach ( IOTA_FILES as $name => $meta ) {
		$file        = TEST_ROOT . '/iota-1/' . $name;
		$artifacts[] = [ 'role' => $meta[0], 'path' => '/iota-1/' . $name, 'media_type' => $meta[1], 'bytes' => filesize( $file ), 'sha256' => hash_file( 'sha256', $file ) ];
	}
	return [
		'format'    => 'jai.iota-1.index.v1',
		'name'      => 'IOTA-1',
		'version'   => $registry['spec'],
		'status'    => 'alpha',
		'notice'    => 'Alpha draft published by JustAnIota.com. Not an adopted standard; any part may change before 1.0.0.',
		'marker'    => "\u{0269}1",
		'registry'  => $registry['id'],
		'base'      => 'https://justaniota.com',
		'spec'      => '/en-us/specification/iota-1/',
		'artifacts' => $artifacts,
	];
}

function write_if_changed( $path, $json, $label ) {
	if ( ! is_file( $path ) || file_get_contents( $path ) !== $json ) {
		file_put_contents( $path, $json );
		echo "Wrote {$label}\n";
	} else {
		echo "{$label} unchanged\n";
	}
}

if ( in_array( '--write-manifest', $argv, true ) ) {
	write_if_changed( TEST_ROOT . '/iota-1/index.json', json_encode( build_iota_index(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n", 'iota-1/index.json' );
	$json = json_encode( build_manifest(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
	$path = TEST_ROOT . '/.uai/exports/manifest.json';
	if ( ! is_dir( dirname( $path ) ) ) {
		mkdir( dirname( $path ), 0755, true );
	}
	write_if_changed( $path, $json, '.uai/exports/manifest.json' );
}

/* ------------------------------------------------------------------ */
/* Live deployment check (--live=URL)                                  */
/* ------------------------------------------------------------------ */

/**
 * GET a live URL. Uses the curl extension when present (it honours HTTPS_PROXY),
 * otherwise PHP streams. Returns [status, body].
 */
function live_get( $url ) {
	if ( function_exists( 'curl_init' ) ) {
		$ch = curl_init( $url );
		curl_setopt_array( $ch, [ CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 30, CURLOPT_USERAGENT => 'JustAnIota-live-check' ] );
		foreach ( [ 'CURL_CA_BUNDLE', 'SSL_CERT_FILE' ] as $env ) {
			if ( getenv( $env ) && is_file( getenv( $env ) ) ) {
				curl_setopt( $ch, CURLOPT_CAINFO, getenv( $env ) );
				break;
			}
		}
		$body   = curl_exec( $ch );
		$status = (int) curl_getinfo( $ch, CURLINFO_RESPONSE_CODE );
		$error  = curl_error( $ch );
		curl_close( $ch );
		return [ $status, false === $body ? '' : $body, $error ];
	}
	$ctx  = stream_context_create( [ 'http' => [ 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 30, 'user_agent' => 'JustAnIota-live-check' ] ] );
	$body = @file_get_contents( $url, false, $ctx );
	$status = 0;
	foreach ( isset( $http_response_header ) ? $http_response_header : [] as $h ) {
		if ( preg_match( '#^HTTP/\S+\s+(\d+)#', $h, $m ) ) {
			$status = (int) $m[1];
		}
	}
	return [ $status, false === $body ? '' : $body, 0 === $status ? 'no response' : '' ];
}

function footer_version( $html ) {
	return preg_match( '/Site version ([0-9][0-9A-Za-z.\-]*)/', $html, $m ) ? $m[1] : '';
}

$live = '';
foreach ( $argv as $arg ) {
	if ( 0 === strpos( $arg, '--live=' ) ) {
		$live = rtrim( substr( $arg, 7 ), '/' );
	}
}
if ( '' !== $live ) {
	require_once TEST_ROOT . '/app/version.php';
	$want = JAI_VERSION;
	echo "Live deployment check of {$live}\nExpected (app/version.php): Site version {$want}\n";
	$found = [];
	$diag  = [];

	section( 'Live version' );
	list( $s, $body, $err ) = live_get( $live . '/en-us/' );
	$root_v = footer_version( $body );
	echo str_pad( 'GET /en-us/', 44 ) . " {$s}  footer: " . ( '' !== $root_v ? $root_v : '(none)' ) . ( '' !== $err ? "  ({$err})" : '' ) . "\n";
	if ( 0 === $s ) {
		check( false, 'live site reachable', $err );
		$diag[] = "The site did not answer ({$err}). Check the URL, DNS and that the host is up, then run this again.";
		goto live_report;
	}
	check( 200 === $s, 'GET /en-us/ is 200', (string) $s );
	$root_ok = check( $root_v === $want, "live footer shows Site version {$want}", 'live shows ' . ( '' !== $root_v ? $root_v : 'no version' ) );

	list( $s2, $body2 ) = live_get( $live . '/en-us/?jai-live-check=' . time() );
	$bust_v = footer_version( $body2 );
	echo str_pad( 'GET /en-us/?jai-live-check=(time)', 44 ) . " {$s2}  footer: " . ( '' !== $bust_v ? $bust_v : '(none)' ) . "\n";
	check( $bust_v === $root_v, 'cache-busted page shows the same version', "plain {$root_v}, cache-busted {$bust_v}" );

	$nested = [];
	foreach ( [ 'justaniota-site', 'JustAnIota-' . $want, 'site' ] as $dir ) {
		// A real copy in a subfolder serves its own static files; without one the
		// root site answers with its 404 page.
		list( $s3, $css ) = live_get( $live . '/' . $dir . '/assets/css/style.css' );
		list( , $body3 )  = live_get( $live . '/' . $dir . '/en-us/' );
		$v3   = footer_version( $body3 );
		$copy = ( 200 === $s3 && '<' !== substr( ltrim( $css ), 0, 1 ) ) || ( '' !== $v3 && $v3 !== $root_v );
		// Its pages may be answered by the root app (RewriteBase /), so its own
		// version is known only when the footer there differs from the root's.
		$v3 = ( '' !== $v3 && $v3 !== $root_v ) ? $v3 : '';
		echo str_pad( "GET /{$dir}/assets/css/style.css", 44 ) . " {$s3}" . ( $copy ? '  SITE COPY HERE' . ( '' !== $v3 ? " (Site version {$v3})" : '' ) : '' ) . "\n";
		if ( $copy ) {
			$nested[ $dir ] = $v3;
		}
		check( ! $copy, "no second copy of the site at /{$dir}/", 'a copy of the site files is there' );
	}

	section( 'Live files and denials' );
	list( $s4, $body4 ) = live_get( $live . '/iota-1/index.json' );
	$idx_ok = 200 === $s4 && $body4 === (string) @file_get_contents( TEST_ROOT . '/iota-1/index.json' );
	echo str_pad( 'GET /iota-1/index.json', 44 ) . " {$s4}" . ( $idx_ok ? '  (matches this release)' : '' ) . "\n";
	check( $idx_ok, '/iota-1/index.json matches this release', (string) $s4 );
	list( $s5 ) = live_get( $live . '/sitemap.xml' );
	check( 200 === $s5, 'GET /sitemap.xml is 200', (string) $s5 );
	$open = [];
	foreach ( [ '/.uai/totem.uai', '/.uai/startup-packet.uai', '/AGENTS.md', '/README.md', '/docs/long-term-memory/index.md', '/tests/run.php', '/build/release.php', '/app/version.php', '/JustAnIota-' . $want . '.zip' ] as $p ) {
		list( $s6, $body6 ) = live_get( $live . $p );
		$leak = 200 === $s6 && ( false !== strpos( $body6, 'uai: "1.0"' ) || false !== strpos( $body6, 'TABOO-0' ) || 'PK' === substr( $body6, 0, 2 ) || 0 === strpos( $body6, '#' ) || 0 === strpos( $body6, '<?php' ) );
		echo str_pad( "GET {$p}", 44 ) . " {$s6}" . ( $leak ? '  EXPOSED' : '' ) . "\n";
		if ( ! check( ! $leak, "{$p} is not served", (string) $s6 ) ) {
			$open[] = $p;
		}
	}

	section( 'Diagnosis' );
	if ( $nested ) {
		foreach ( $nested as $dir => $v3 ) {
			$diag[] = 'A copy of the site' . ( '' !== $v3 ? " (Site version {$v3})" : '' ) . " is in the subfolder /{$dir}/ of the web root. The release was extracted into a FOLDER instead of into the web root itself. Fix: move everything inside public_html/{$dir}/ (including .htaccess and .uai/) up into public_html/, overwriting, then delete the empty {$dir}/ folder. Or delete {$dir}/ and extract the current zip directly inside public_html/.";
		}
	}
	if ( ! $root_ok && $bust_v === $want ) {
		$diag[] = 'The new files are live but a page cache or CDN still serves old HTML. Fix: purge the LiteSpeed/host page cache and any CDN cache.';
	} elseif ( ! $root_ok && ! $nested && '' !== $root_v && version_compare( $root_v, $want, '<' ) ) {
		$diag[] = "The web root still runs {$root_v}. If {$want} has not been deployed yet, that is expected: deploy it (.uai/operations.uai, section C). Otherwise the upload did not reach the web root (check the domain's document root in the hosting panel), files were not overwritten, or PHP OPcache serves old compiled files (restart PHP or reset OPcache in the hosting panel).";
	} elseif ( ! $root_ok && '' !== $root_v && version_compare( $root_v, $want, '>' ) ) {
		$diag[] = "Production runs {$root_v}, which is NEWER than this folder ({$want}). This copy is out of date: get the latest source before building a release.";
	} elseif ( ! $root_ok && '' === $root_v ) {
		$diag[] = 'The home page has no "Site version" footer: the site at the web root is not this PHP site, or the page failed. If /en-us/ is 404 or 500, .htaccess is missing or mod_rewrite is off, or PHP shows an error.';
	}
	if ( $open ) {
		$diag[] = 'Internal files are served (' . implode( ', ', $open ) . '). The hidden .htaccess was probably not uploaded, or AllowOverride is off. A served .zip must be deleted from the web root.';
	}
	if ( ! $diag && ! $failures ) {
		$diag[] = "Deployed: production shows Site version {$want}.";
	}
	foreach ( $diag as $d ) {
		echo '* ' . wordwrap( $d, 78, "\n  " ) . "\n";
	}

	live_report:
	section( 'Result' );
	if ( $failures ) {
		foreach ( $failures as $f ) {
			echo "FAIL {$f}\n";
		}
		echo "\nNOT DEPLOYED: " . count( $failures ) . " live checks failed, {$passes} passed. Production does not match {$want}.\n";
		exit( 1 );
	}
	echo "DEPLOYED: all {$passes} live checks passed. Production shows Site version {$want}.\n";
	exit( 0 );
}

/* ------------------------------------------------------------------ */
/* 1. PHP lint                                                         */
/* ------------------------------------------------------------------ */

section( 'PHP lint' );
$php_files = [];
foreach ( list_files( TEST_ROOT, '/\.php$/' ) as $f ) {
	$r = rel( $f );
	if ( 0 === strpos( $r, 'docs/' ) ) {
		continue;
	}
	$php_files[] = $f;
}
foreach ( $php_files as $f ) {
	$out = [];
	exec( escapeshellarg( PHP_BINARY ) . ' -l ' . escapeshellarg( $f ) . ' 2>&1', $out, $code );
	check( 0 === $code, 'lint ' . rel( $f ), implode( ' ', $out ) );
}
echo count( $php_files ) . " files linted\n";

/* ------------------------------------------------------------------ */
/* 2. Memory files                                                     */
/* ------------------------------------------------------------------ */

section( 'Memory' );
foreach ( PROTECTED_PREFIXES as $path => $p ) {
	$bytes = (string) @file_get_contents( TEST_ROOT . '/' . $path );
	check( strlen( $bytes ) >= $p[0] && hash( 'sha256', substr( $bytes, 0, $p[0] ) ) === $p[1], "protected prefix {$path}" );
}
foreach ( PROTECTED_EMPTY as $path ) {
	check( is_file( TEST_ROOT . '/' . $path ) && 0 === filesize( TEST_ROOT . '/' . $path ), "{$path} present and empty" );
}

$manifest_path = TEST_ROOT . '/.uai/exports/manifest.json';
$manifest      = is_file( $manifest_path ) ? json_decode( (string) file_get_contents( $manifest_path ), true ) : null;
if ( check( is_array( $manifest ) && isset( $manifest['files'] ), 'manifest present and valid JSON' ) ) {
	$listed = [];
	foreach ( $manifest['files'] as $entry ) {
		$listed[ $entry['path'] ] = true;
		$abs = TEST_ROOT . '/' . $entry['path'];
		check( is_file( $abs ) && hash_file( 'sha256', $abs ) === $entry['sha256'], 'manifest digest ' . $entry['path'], 'run php tests/run.php --write-manifest after editing memory files' );
	}
	foreach ( manifest_file_list() as $f ) {
		check( isset( $listed[ rel( $f ) ] ), 'manifest lists ' . rel( $f ), 'run php tests/run.php --write-manifest' );
	}
	require_once TEST_ROOT . '/app/version.php';
	check( isset( $manifest['site_version'] ) && JAI_VERSION === $manifest['site_version'], 'manifest site_version matches app/version.php' );
}

// Startup order files exist.
foreach ( array_unique( array_merge( [ 'AGENTS.md' ], startup_order() ) ) as $path ) {
	check( is_file( TEST_ROOT . '/' . $path ), "startup file {$path} exists" );
}
check( count( startup_order() ) >= 10, 'startup packet lists its required files' );

// Version in short-term memory.
require_once TEST_ROOT . '/app/version.php';
$stm = (string) @file_get_contents( TEST_ROOT . '/.uai/short-term-memory.uai' );
check( false !== strpos( $stm, 'Site version: ' . JAI_VERSION ), 'short-term memory names the current site version' );

// Backticked repository paths in memory records resolve.
$memory_docs = array_merge( [ TEST_ROOT . '/AGENTS.md' ], list_files( TEST_ROOT . '/.uai' ) );
foreach ( $memory_docs as $f ) {
	if ( substr( $f, -5 ) === '.json' ) {
		continue;
	}
	preg_match_all( '/`((?:\.uai|docs|tests|build|app|content|templates|assets)\/[^`\s*{}<>]+|AGENTS\.md|README\.md)`/', (string) file_get_contents( $f ), $mm );
	foreach ( array_unique( $mm[1] ) as $ref ) {
		$target = TEST_ROOT . '/' . rtrim( $ref, '/' );
		check( file_exists( $target ), 'reference ' . $ref . ' in ' . rel( $f ) );
	}
}

// Relative Markdown links in docs memory resolve, including #anchors.
function heading_slugs( $file ) {
	static $cache = [];
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$slugs = [];
	$seen  = [];
	$fence = false;
	foreach ( file( $file ) as $line ) {
		if ( 0 === strpos( $line, '```' ) ) {
			$fence = ! $fence;
		}
		if ( $fence || ! preg_match( '/^#{1,6} (.*)$/', rtrim( $line, "\r\n" ), $m ) ) {
			continue;
		}
		$t = $m[1];
		$t = preg_replace( '/\\\\(.)/u', '$1', $t );
		$t = preg_replace( '/\*\*|__|\*|`/', '', $t );
		$t = preg_replace( '/!\[[^\]]*\]\[[^\]]*\]|!\[[^\]]*\]\([^)]*\)/', '', $t );
		$t = preg_replace( '/\[([^\]]*)\]\([^)]*\)/', '$1', $t );
		$t = mb_strtolower( trim( $t ), 'UTF-8' );
		$t = preg_replace( '/[^\p{L}\p{N}_\- ]/u', '', $t );
		$s = str_replace( ' ', '-', $t );
		$n = isset( $seen[ $s ] ) ? $seen[ $s ] : 0;
		$seen[ $s ] = $n + 1;
		$slugs[ 0 === $n ? $s : $s . '-' . $n ] = true;
	}
	return $cache[ $file ] = $slugs;
}

$ltm       = TEST_ROOT . '/docs/long-term-memory';
$doc_pages = array_merge( glob( $ltm . '/*.md' ), [ $ltm . '/reports/README.md', $ltm . '/history/README.md' ] );
$doc_links = 0;
foreach ( $doc_pages as $page ) {
	if ( ! is_file( $page ) ) {
		check( false, 'docs page ' . rel( $page ) . ' exists' );
		continue;
	}
	preg_match_all( '/\]\(([^)\s]+)\)/', (string) file_get_contents( $page ), $mm );
	foreach ( $mm[1] as $href ) {
		if ( preg_match( '#^[a-z]+:#i', $href ) ) {
			continue;
		}
		$doc_links++;
		$parts  = explode( '#', $href, 2 );
		$target = '' === $parts[0] ? $page : realpath( dirname( $page ) . '/' . rawurldecode( $parts[0] ) );
		if ( ! check( false !== $target && is_file( $target ), 'docs link ' . $href . ' in ' . rel( $page ) ) ) {
			continue;
		}
		if ( isset( $parts[1] ) && '.md' === substr( $target, -3 ) ) {
			$slugs = heading_slugs( $target );
			check( isset( $slugs[ $parts[1] ] ), 'docs anchor #' . $parts[1] . ' in ' . rel( $target ) );
		}
	}
}
echo "{$doc_links} docs links checked\n";

/* ------------------------------------------------------------------ */
/* 3. IOTA-1 published files                                           */
/* ------------------------------------------------------------------ */

section( 'IOTA-1' );
$index = json_decode( (string) @file_get_contents( TEST_ROOT . '/iota-1/index.json' ), true );
if ( check( is_array( $index ) && isset( $index['artifacts'] ), 'iota-1/index.json present' ) ) {
	check( $index == build_iota_index(), 'iota-1/index.json is current', 'run php tests/run.php --write-manifest' );
}
foreach ( array_keys( IOTA_FILES ) as $name ) {
	check( is_file( TEST_ROOT . '/iota-1/' . $name ), "iota-1/{$name} exists" );
}
$registry = json_decode( (string) @file_get_contents( TEST_ROOT . '/iota-1/core-registry.json' ), true );
$codes    = [];
foreach ( isset( $registry['concepts'] ) ? $registry['concepts'] : [] as $c ) {
	check( ! isset( $codes[ $c['code'] ] ), 'registry code unique: ' . $c['code'] );
	$codes[ $c['code'] ] = true;
	foreach ( [ 'kind', 'en', 'zh', 'gloss' ] as $field ) {
		check( '' !== (string) ( isset( $c[ $field ] ) ? $c[ $field ] : '' ), "registry {$c['code']} has {$field}" );
	}
}
check( count( $codes ) > 200, 'registry core@1 lists its concepts', count( $codes ) . ' concepts' );
foreach ( PUBLISHED_ALPHA2 as $f => $sha ) {
	check( is_file( TEST_ROOT . '/' . $f ) && hash_file( 'sha256', TEST_ROOT . '/' . $f ) === $sha, "published alpha.2 file unchanged: {$f}", 'the candidate must not change published alpha.2 files' );
}
foreach ( array_merge( [ CANDIDATE_VECTORS, CANDIDATE_PRIMER, TABOO03_CHECK, 'build/iota-1/m1/lexicon.json', 'build/iota-1/m1/vocab.json', 'build/iota-1/m1/select.py' ], array_map( function ( $f ) {
	return 'build/agent-test-kit-r3/' . $f;
}, KIT_R3_FILES ), array_map( function ( $f ) {
	return 'build/agent-test-kit-r4/' . $f;
}, KIT_R4_FILES ) ) as $f ) {
	check( is_file( TEST_ROOT . '/' . $f ), "{$f} exists" );
}
foreach ( KIT_R3_FROZEN as $f => $sha ) {
	check( is_file( TEST_ROOT . '/' . $f ) && hash_file( 'sha256', TEST_ROOT . '/' . $f ) === $sha, "kit r3 frozen copy unchanged: {$f}", 'kit r3 must keep the files it shipped with' );
}
$kit3 = json_decode( (string) @file_get_contents( TEST_ROOT . '/build/agent-test-kit-r3/tasks.json' ), true );
check( is_array( $kit3 ) && [ 50, 100, 200 ] === $kit3['budgets'] && [ 'alpha2', 'alpha3c', 'en-items', 'en-free', 'json' ] === array_keys( $kit3['arms'] ), 'kit r3 has budgets 50/100/200 and the five arms' );
$kit4 = json_decode( (string) @file_get_contents( TEST_ROOT . '/build/agent-test-kit-r4/tasks.json' ), true );
check( is_array( $kit4 ) && [ 50, 100, 200 ] === $kit4['budgets'] && [ 'alpha2', 'm1', 'en-items', 'en-free', 'json' ] === array_keys( $kit4['arms'] ) && 'r4-draft' === $kit4['kit_version'], 'kit r4 draft has budgets 50/100/200 and the arm m1' );
$primer = (string) @file_get_contents( TEST_ROOT . '/iota-1/primer.txt' );
foreach ( array_keys( $codes ) as $code ) {
	if ( false === strpos( $primer, ' ' . $code ) ) {
		check( false, "primer lists registry code {$code}", 'regenerate primer.txt from the registry' );
	}
}

$node = trim( (string) shell_exec( 'command -v node 2>/dev/null' ) );
if ( '' !== $node ) {
	$out = [];
	exec( escapeshellarg( $node ) . ' ' . escapeshellarg( TEST_ROOT . '/iota-1/iota1.js' ) . ' vectors ' . escapeshellarg( TEST_ROOT . '/iota-1/vectors.json' ) . ' 2>&1', $out, $code );
	check( 0 === $code, 'IOTA-1 conformance vectors pass in Node', implode( ' | ', array_slice( $out, -3 ) ) );
	echo end( $out ) . "\n";
	$out = [];
	exec( escapeshellarg( $node ) . ' ' . escapeshellarg( TEST_ROOT . '/iota-1/iota1.js' ) . ' vectors ' . escapeshellarg( TEST_ROOT . '/' . CANDIDATE_VECTORS ) . ' 2>&1', $out, $code );
	check( 0 === $code && false !== strpos( (string) end( $out ), '1.0.0-alpha.3.m1' ), 'draft 1.0.0-alpha.3.m1 vectors pass in Node', implode( ' | ', array_slice( $out, -3 ) ) );
	echo end( $out ) . "\n";
	$primer_m1 = (string) @file_get_contents( TEST_ROOT . '/' . CANDIDATE_PRIMER );
	$example   = trim( (string) substr( $primer_m1, (int) strpos( $primer_m1, "\n", (int) strpos( $primer_m1, 'EXAMPLE' ) ) ) );
	check( substr_count( $example, "\n" ) >= 4, 'draft m1 primer has an example message' );
	$out = [];
	exec( escapeshellarg( $node ) . ' ' . escapeshellarg( TEST_ROOT . '/iota-1/iota1.js' ) . ' --candidate check ' . escapeshellarg( $example ) . ' 2>&1', $out, $code );
	check( 0 === $code, 'draft m1 primer example validates', implode( ' ', array_slice( $out, 0, 6 ) ) );
	$python = trim( (string) shell_exec( 'command -v python3 2>/dev/null' ) );
	if ( '' !== $python && '' !== trim( (string) shell_exec( escapeshellarg( $python ) . ' -c "import wordfreq" 2>&1 && echo yes' ) ) && false !== strpos( (string) shell_exec( escapeshellarg( $python ) . ' -c "import wordfreq; print(1)" 2>/dev/null' ), '1' ) ) {
		$res = json_decode( (string) trim( (string) shell_exec( escapeshellarg( $python ) . ' ' . escapeshellarg( TEST_ROOT . '/' . TABOO03_CHECK ) . ' --text ' . escapeshellarg( $example ) . ' 2>/dev/null' ) ), true );
		check( is_array( $res ) && true === $res['pass'], 'TABOO-03: the draft m1 primer example does not read as one human language', json_encode( $res ) );
	} else {
		echo "SKIP TABOO-03 check: needs python3 with wordfreq (pip install \"wordfreq[cjk]\")\n";
	}
	foreach ( [ 'r3' => KIT_R3_FILES, 'r4' => KIT_R4_FILES ] as $kit => $files ) {
		foreach ( $files as $f ) {
			if ( '.mjs' === substr( $f, -4 ) ) {
				$out = [];
				exec( escapeshellarg( $node ) . ' --check ' . escapeshellarg( TEST_ROOT . "/build/agent-test-kit-{$kit}/" . $f ) . ' 2>&1', $out, $code );
				check( 0 === $code, "kit {$kit} {$f} parses", implode( ' | ', $out ) );
			}
		}
	}
	$bench = json_decode( (string) @file_get_contents( TEST_ROOT . '/iota-1/benchmark.json' ), true );
	$lines = [];
	foreach ( isset( $bench['scenarios'] ) ? $bench['scenarios'] : [] as $sc ) {
		foreach ( $sc['turns'] as $turn ) {
			$lines[] = $turn['line_session'];
		}
	}
	$tmp = tempnam( sys_get_temp_dir(), 'iota' );
	file_put_contents( $tmp, implode( "\n", array_merge( [ "\u{0269}1 HI | v=1.0.0-alpha.2", 'HI' ], $lines ) ) . "\n" );
	$out = [];
	exec( escapeshellarg( $node ) . ' ' . escapeshellarg( TEST_ROOT . '/iota-1/iota1.js' ) . ' session ' . escapeshellarg( $tmp ) . ' 2>&1', $out, $code );
	unlink( $tmp );
	check( 0 === $code && count( $lines ) > 20, 'every benchmark line is valid IOTA-1', implode( ' | ', preg_grep( '/FAIL/', $out ) ) );
} else {
	echo "SKIP Node not found: run node iota-1/iota1.js vectors iota-1/vectors.json separately\n";
}

/* ------------------------------------------------------------------ */
/* 4. HTTP checks against the built-in server                          */
/* ------------------------------------------------------------------ */

section( 'HTTP' );
$port = 0;
foreach ( $argv as $arg ) {
	if ( 0 === strpos( $arg, '--port=' ) ) {
		$port = (int) substr( $arg, 7 );
	}
}
if ( ! $port ) {
	$sock = stream_socket_server( 'tcp://127.0.0.1:0' );
	$name = stream_socket_get_name( $sock, false );
	$port = (int) substr( $name, strrpos( $name, ':' ) + 1 );
	fclose( $sock );
}
$origin = 'http://127.0.0.1:' . $port;
$server = proc_open(
	[ PHP_BINARY, '-S', '127.0.0.1:' . $port, 'router.php' ],
	[ 0 => [ 'pipe', 'r' ], 1 => [ 'file', DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null', 'w' ], 2 => [ 'file', DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null', 'w' ] ],
	$pipes,
	TEST_ROOT
);

function http( $path, $method = 'GET' ) {
	global $origin;
	$ctx = stream_context_create( [ 'http' => [ 'method' => $method, 'ignore_errors' => true, 'follow_location' => 0, 'timeout' => 15 ] ] );
	$body = @file_get_contents( $origin . $path, false, $ctx );
	$status = 0;
	$location = '';
	foreach ( isset( $http_response_header ) ? $http_response_header : [] as $h ) {
		if ( preg_match( '#^HTTP/\S+\s+(\d+)#', $h, $m ) ) {
			$status = (int) $m[1];
		} elseif ( 0 === stripos( $h, 'Location:' ) ) {
			$location = trim( substr( $h, 9 ) );
		}
	}
	return [ $status, false === $body ? '' : $body, $location ];
}

$ready = false;
for ( $i = 0; $i < 50 && ! $ready; $i++ ) {
	usleep( 100000 );
	list( $status ) = http( '/robots.txt' );
	$ready = 200 === $status;
}
if ( ! check( $ready, 'built-in server started' ) ) {
	goto report;
}

function to_path( $url ) {
	global $origin;
	if ( 0 === strpos( $url, $origin ) ) {
		$url = substr( $url, strlen( $origin ) );
	}
	return '' === $url ? '/' : $url;
}

// Machine files.
$published = [];
foreach ( [ '/robots.txt', '/sitemap.xml', '/site.webmanifest' ] as $p ) {
	list( $status, $body ) = http( $p );
	check( 200 === $status, "GET {$p} is 200", (string) $status );
	$published[ $p ] = $body;
}

// Every sitemap page.
preg_match_all( '#<loc>([^<]+)</loc>#', $published['/sitemap.xml'], $mm );
$pages = array_values( array_unique( array_map( 'to_path', array_map( 'html_entity_decode', $mm[1] ) ) ) );
check( count( $pages ) > 40, 'sitemap lists the site pages', count( $pages ) . ' URLs' );
$links = [];
foreach ( $pages as $p ) {
	list( $status, $body ) = http( $p );
	if ( check( 200 === $status, "GET {$p} is 200", (string) $status ) ) {
		$published[ $p ] = $body;
		preg_match_all( '#(?:href|src)="([^"]+)"#', $body, $lm );
		foreach ( $lm[1] as $href ) {
			$href = html_entity_decode( $href );
			if ( 0 === strpos( $href, $origin ) ) {
				$href = substr( $href, strlen( $origin ) );
			}
			if ( '' === $href || '/' !== $href[0] || 0 === strpos( $href, '//' ) ) {
				continue;
			}
			$href = explode( '#', $href, 2 )[0];
			if ( '' !== $href ) {
				$links[ $href ] = $p;
			}
		}
	}
}
echo count( $pages ) . " pages fetched\n";

// Internal links and assets resolve (one redirect hop allowed).
foreach ( $links as $href => $from ) {
	list( $status, , $location ) = http( $href );
	if ( in_array( $status, [ 301, 302 ], true ) && '' !== $location ) {
		list( $status ) = http( to_path( $location ) );
	}
	check( 200 === $status, "link {$href} (from {$from})", (string) $status );
}
echo count( $links ) . " internal links checked\n";

// Internal paths are denied.
foreach ( DENIED_PATHS as $p ) {
	foreach ( [ 'GET', 'HEAD' ] as $method ) {
		list( $status, $body ) = http( $p, $method );
		check( in_array( $status, [ 403, 404 ], true ), "{$method} {$p} denied", (string) $status );
		if ( 'GET' === $method && '' !== $body ) {
			check( false === strpos( $body, 'TABOO-0' ) && false === strpos( $body, 'uai: "1.0"' ), "{$p} body does not leak memory" );
		}
	}
}

// Published IOTA-1 files are served with their media types.
foreach ( IOTA_FILES as $name => $meta ) {
	list( $status, $body ) = http( '/iota-1/' . $name );
	check( 200 === $status && $body === file_get_contents( TEST_ROOT . '/iota-1/' . $name ), "GET /iota-1/{$name} serves the file", (string) $status );
	$published[ '/iota-1/' . $name ] = $body;
}
list( $status, , $location ) = http( '/iota-1/' );
check( 301 === $status && false !== strpos( $location, '/specification/iota-1/' ), '/iota-1/ redirects to the specification page', $status . ' ' . $location );

// Taboo TABOO-01 in published text and tool script.
$published['/assets/js/justaniota-tools.js'] = (string) file_get_contents( TEST_ROOT . '/assets/js/justaniota-tools.js' );
$published['/iota-1/index.json']            = (string) @file_get_contents( TEST_ROOT . '/iota-1/index.json' );
foreach ( $published as $p => $body ) {
	if ( preg_match_all( TABOO_PATTERN, $body, $tm, PREG_OFFSET_CAPTURE ) ) {
		$first = $tm[0][0][1];
		check( false, "TABOO-01 term in {$p}", trim( preg_replace( '/\s+/', ' ', substr( $body, max( 0, $first - 40 ), 90 ) ) ) );
	} else {
		check( true, "TABOO-01 clean {$p}" );
	}
}

// Footer version.
list( , $home ) = http( '/en-us/' );
check( false !== strpos( $home, 'Site version ' . JAI_VERSION ), 'footer shows version ' . JAI_VERSION );

report:
if ( is_resource( $server ) ) {
	proc_terminate( $server );
	proc_close( $server );
}

section( 'Result' );
if ( $failures ) {
	foreach ( $failures as $f ) {
		echo "FAIL {$f}\n";
	}
	echo "\n" . count( $failures ) . " failed, {$passes} passed\n";
	exit( 1 );
}
echo "All {$passes} checks passed (site version " . JAI_VERSION . ")\n";
exit( 0 );
