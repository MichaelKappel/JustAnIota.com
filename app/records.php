<?php
/**
 * Page and post lookups: the plain-PHP replacement for the WordPress
 * page hierarchy (ancestors, children, section roots, document codes).
 */

defined( 'JAI_ROOT' ) || exit;

/**
 * All page records keyed by path.
 */
function pages() {
	return data( 'pages' );
}

/**
 * One page record (with its path added), or null.
 */
function get_page( $path ) {
	$path  = trim( (string) $path, '/' );
	$pages = pages();

	if ( ! isset( $pages[ $path ] ) ) {
		return null;
	}

	return $pages[ $path ] + [ 'path' => $path, 'type' => 'page' ];
}

/**
 * Parent path of a page path ("about/references" -> "about"), '' for top level.
 */
function parent_path( $path ) {
	$path = trim( (string) $path, '/' );
	$pos  = strrpos( $path, '/' );

	return false === $pos ? '' : substr( $path, 0, $pos );
}

/**
 * Ancestor paths from the top of the hierarchy down to the direct parent.
 * Only ancestors that exist as pages are returned, like WordPress.
 */
function page_ancestors( $path ) {
	$ancestors = [];
	$parent    = parent_path( $path );

	while ( '' !== $parent ) {
		if ( get_page( $parent ) ) {
			array_unshift( $ancestors, $parent );
		}

		$parent = parent_path( $parent );
	}

	return $ancestors;
}

/**
 * Top-level section page for a path.
 */
function section_root( $path ) {
	$ancestors = page_ancestors( $path );

	return $ancestors ? $ancestors[0] : trim( (string) $path, '/' );
}

/**
 * Direct children of a page path, in menu order.
 */
function page_children( $path ) {
	$path     = trim( (string) $path, '/' );
	$children = [];

	foreach ( array_keys( pages() ) as $candidate ) {
		$candidate = (string) $candidate;

		if ( '' !== $path && parent_path( $candidate ) === $path && get_page( $candidate ) ) {
			$children[] = $candidate;
		}
	}

	return $children;
}

/**
 * Section label shown above document titles: the section root's title.
 */
function document_label( $record ) {
	if ( isset( $record['type'] ) && 'post' === $record['type'] ) {
		return 'News and Updates';
	}

	$root = get_page( section_root( $record['path'] ) );

	return $root ? $root['title'] : 'Documentation';
}

/**
 * Stable JustAnIota-style record code, e.g. JAI-ABOU-0008.
 */
function document_code( $record ) {
	if ( ! $record ) {
		return 'JAI-DOC-0000';
	}

	$series = 'DOC';

	if ( 'post' === $record['type'] ) {
		$series = 'NEWS';
	} else {
		$map  = [
			'home'            => 'HOME',
			'get-started'     => 'GUID',
			'about'           => 'ABOU',
			'press'           => 'PRES',
			'specification'   => 'SPEC',
			'schemas'         => 'SCHE',
			'registry'        => 'REGI',
			'examples'        => 'EXAM',
			'implementations' => 'IMPL',
			'tools'           => 'TOOL',
			'reports'         => 'REPT',
			'governance'      => 'GOVR',
			'news'            => 'NEWS',
		];
		$root = section_root( $record['path'] );

		if ( isset( $map[ $root ] ) ) {
			$series = $map[ $root ];
		}
	}

	return sprintf( 'JAI-%s-%04d', $series, (int) $record['id'] );
}

/**
 * Public URL path of a page or post record.
 */
function record_url( $record ) {
	if ( 'post' === $record['type'] ) {
		return post_url( $record );
	}

	return page_url( $record['path'] );
}

/**
 * Reading aids for a page (guidance, support panel, operating surface).
 */
function page_panels( $path ) {
	$panels = data( 'page-panels' );

	return isset( $panels[ $path ] ) ? $panels[ $path ] : [];
}

/**
 * "How to use this page" text.
 */
function document_guidance( $record ) {
	if ( 'post' === $record['type'] ) {
		return 'Use this update for the public release summary, then follow the linked changelog, implementation, and reference pages for the lasting technical record.';
	}

	$panels = page_panels( $record['path'] );

	if ( ! empty( $panels['guidance'] ) ) {
		return $panels['guidance'];
	}

	return sprintf( 'Use this page as part of the current %s public record, then follow its linked standards pages for the next step.', document_label( $record ) );
}

/**
 * Support panel data for a page (empty array when the page has none).
 */
function document_support( $record ) {
	if ( 'page' !== $record['type'] ) {
		return [];
	}

	$panels = page_panels( $record['path'] );

	return isset( $panels['support'] ) ? $panels['support'] : [];
}

/**
 * Operating-surface sections for a page.
 */
function document_operating( $record ) {
	if ( 'page' !== $record['type'] ) {
		return [];
	}

	$panels = page_panels( $record['path'] );

	return isset( $panels['operating'] ) ? $panels['operating'] : [];
}

/**
 * Whether the validator-backed proof path is shown in the support panel.
 */
function show_proof_path( $record ) {
	if ( 'page' !== $record['type'] ) {
		return false;
	}

	$exact = [ 'get-started', 'schemas', 'registry', 'examples', 'implementations', 'roadmap', 'governance', 'tools/validator' ];

	return in_array( $record['path'], $exact, true ) || 0 === strpos( $record['path'], 'specification/' );
}

/* ---------------------------------------------------------------------------
 * News posts (content/posts.php)
 * ------------------------------------------------------------------------- */

/**
 * Published posts, newest first, each with type/slug/url filled in.
 */
function posts() {
	static $posts = null;

	if ( null !== $posts ) {
		return $posts;
	}

	$posts = [];

	foreach ( data( 'posts' ) as $index => $post ) {
		if ( empty( $post['slug'] ) || empty( $post['title'] ) || empty( $post['date'] ) ) {
			continue;
		}

		$post += [ 'id' => 1000 + $index, 'excerpt' => '', 'content' => '' ];
		$post['type'] = 'post';
		$post['path'] = trim( post_url( $post ), '/' );
		$posts[]      = $post;
	}

	usort(
		$posts,
		static function ( $a, $b ) {
			return strcmp( $b['date'], $a['date'] );
		}
	);

	return $posts;
}

/**
 * Public URL path for a post: /YYYY/MM/DD/slug/.
 */
function post_url( $post ) {
	$time = strtotime( (string) $post['date'] );

	return '/' . date( 'Y/m/d', $time ? $time : time() ) . '/' . trim( (string) $post['slug'], '/' ) . '/';
}

/**
 * Find a post by its /YYYY/MM/DD/slug/ path.
 */
function get_post_by_path( $path ) {
	$path = trim( (string) $path, '/' );

	foreach ( posts() as $post ) {
		if ( $post['path'] === $path ) {
			return $post;
		}
	}

	return null;
}

/**
 * Display date for a post, e.g. "December 15, 2026".
 */
function post_date( $post, $format = 'F j, Y' ) {
	$time = strtotime( (string) $post['date'] );

	return $time ? date( $format, $time ) : '';
}

/**
 * Excerpt text for a page or post (explicit excerpt, else trimmed content).
 */
function record_excerpt( $record, $words = 55 ) {
	if ( '' !== trim( (string) $record['excerpt'] ) ) {
		return $record['excerpt'];
	}

	return trim_words( record_plain_text( $record ), $words, ' [&hellip;]' );
}

/**
 * Searchable plain text of a record's body.
 */
function record_plain_text( $record ) {
	if ( 'post' === $record['type'] ) {
		return trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $record['content'] ) ) );
	}

	$parts = [ $record['plain'] ?? '', $record['technical'] ?? '', $record['deep'] ?? '' ];

	foreach ( $record['sections'] ?? [] as $section ) {
		$parts[] = $section['title'] ?? '';
		$parts   = array_merge( $parts, $section['paragraphs'] ?? [], $section['items'] ?? [] );
		$parts[] = $section['code'] ?? '';
	}

	return trim( preg_replace( '/\s+/', ' ', implode( ' ', $parts ) ) );
}
