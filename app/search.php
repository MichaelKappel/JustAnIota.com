<?php
/**
 * Site search over page and post records, following WordPress search rules
 * (all terms must match title, excerpt or stored content; quoted phrases;
 * "-term" exclusions; stopwords) and the theme's ranking and search lanes.
 */

defined( 'JAI_ROOT' ) || exit;

function search_lanes() {
	return data( 'search' )['lanes'];
}

/**
 * Active lane from ?surface=, defaulting to "all".
 */
function search_lane_filter() {
	$lane = isset( $_GET['surface'] ) ? strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', (string) $_GET['surface'] ) ) : 'all';

	return isset( search_lanes()[ $lane ] ) ? $lane : 'all';
}

/**
 * Lane a record belongs to.
 */
function search_lane_for( $record ) {
	if ( 'post' === $record['type'] ) {
		return 'news';
	}

	if ( 'home' === $record['path'] ) {
		return 'core-record';
	}

	foreach ( [ 'core-record', 'launch-kit', 'trust', 'news' ] as $lane ) {
		if ( in_array( $record['path'], search_lanes()[ $lane ]['paths'], true ) ) {
			return $lane;
		}
	}

	return 'core-record';
}

function search_lane_support_links( $lane ) {
	$links = data( 'search' )['support_links'];

	return $links[ $lane ] ?? $links['all'];
}

/**
 * Split a query into search terms like WP_Query::parse_search().
 */
function search_terms( $query ) {
	$stopwords = [ 'about', 'an', 'are', 'as', 'at', 'be', 'by', 'com', 'for', 'from', 'how', 'in', 'is', 'it', 'of', 'on', 'or', 'that', 'the', 'this', 'to', 'was', 'what', 'when', 'where', 'who', 'will', 'with', 'www' ];

	if ( ! preg_match_all( '/".*?("|$)|((?<=[\t ",+])|^)[^\t ",+]+/', $query, $matches ) ) {
		return [ $query ];
	}

	$terms = [];

	foreach ( $matches[0] as $term ) {
		$term = preg_match( '/^".+"$/', $term ) ? trim( $term, "\"'" ) : trim( $term, "\"' " );

		if ( '' === $term || ( 1 === strlen( $term ) && preg_match( '/^[a-z\-]$/i', $term ) ) ) {
			continue;
		}

		if ( in_array( mb_strtolower( $term ), $stopwords, true ) ) {
			continue;
		}

		$terms[] = $term;
	}

	if ( ! $terms || count( $terms ) > 9 ) {
		return [ $query ];
	}

	return $terms;
}

/**
 * Every searchable record (pages plus posts) with its haystack fields.
 */
function search_index() {
	static $index = null;

	if ( null !== $index ) {
		return $index;
	}

	$index = [];

	foreach ( array_keys( pages() ) as $path ) {
		$record  = get_page( $path );
		$index[] = [ 'record' => $record, 'title' => $record['title'], 'excerpt' => $record['excerpt'], 'content' => record_source_html( $record ), 'slug' => basename( $path ) ];
	}

	foreach ( posts() as $post ) {
		$index[] = [ 'record' => $post, 'title' => $post['title'], 'excerpt' => $post['excerpt'], 'content' => $post['content'], 'slug' => $post['slug'] ];
	}

	return $index;
}

/**
 * Records matching the query (all lanes), ranked.
 *
 * @return array<int,array> list of records
 */
function search_records( $query, $lane = 'all' ) {
	$query = trim( (string) $query );

	if ( '' === $query ) {
		return [];
	}

	$terms   = search_terms( $query );
	$lower   = static function ( $s ) {
		return mb_strtolower( (string) $s, 'UTF-8' );
	};
	$results = [];

	foreach ( search_index() as $entry ) {
		$fields = [ $lower( $entry['title'] ), $lower( $entry['excerpt'] ), $lower( $entry['content'] ) ];
		$match  = true;

		foreach ( $terms as $term ) {
			$exclude = '' !== $term && '-' === $term[0] && strlen( $term ) > 1;
			$needle  = $lower( $exclude ? substr( $term, 1 ) : $term );
			$found   = false;

			foreach ( $fields as $field ) {
				if ( false !== strpos( $field, $needle ) ) {
					$found = true;
					break;
				}
			}

			if ( $found === $exclude ) {
				$match = false;
				break;
			}
		}

		if ( ! $match ) {
			continue;
		}

		$record = $entry['record'];

		if ( 'all' !== $lane ) {
			if ( 'news' === $lane && 'post' !== $record['type'] ) {
				continue;
			}

			if ( 'news' !== $lane && ( 'page' !== $record['type'] || ! in_array( $record['path'], search_lanes()[ $lane ]['paths'], true ) ) ) {
				continue;
			}
		}

		$results[] = [
			'record'   => $record,
			'weight'   => search_weight( $entry, $query ),
			'rank'     => search_relevance( $entry, $query, $terms ),
			'date'     => 'post' === $record['type'] ? $record['date'] : '',
			'id'       => (int) $record['id'],
		];
	}

	usort(
		$results,
		static function ( $a, $b ) {
			return [ $b['weight'], $a['rank'], $b['date'], $a['id'] ] <=> [ $a['weight'], $b['rank'], $a['date'], $b['id'] ];
		}
	);

	return array_column( $results, 'record' );
}

/**
 * Theme ranking boost: canonical launch records above dated updates.
 */
function search_weight( $entry, $query ) {
	$record = $entry['record'];
	$lower  = mb_strtolower( $query, 'UTF-8' );
	$slug   = sanitize_title( $query );
	$title  = mb_strtolower( $entry['title'], 'UTF-8' );
	$name   = mb_strtolower( $entry['slug'], 'UTF-8' );
	$weight = 0;

	$weight += $title === $lower ? 1300 : 0;
	$weight += $name === $slug ? 1150 : 0;
	$weight += false !== strpos( $title, $lower ) ? 180 : 0;
	$weight += '' !== $slug && false !== strpos( $name, $slug ) ? 130 : 0;
	$weight += 'page' === $record['type'] ? 90 : 10;

	if ( 'page' === $record['type'] ) {
		$path = $record['path'];

		foreach ( [ 'core-record' => 360, 'launch-kit' => 240, 'trust' => 160 ] as $lane => $boost ) {
			$paths = search_lanes()[ $lane ]['paths'];

			if ( in_array( $path, $paths, true ) || ( 'core-record' === $lane && 'home' === $path ) ) {
				$weight += $boost;
			}
		}
	}

	return $weight;
}

/**
 * WordPress relevance order (lower is better).
 */
function search_relevance( $entry, $query, $terms ) {
	$title = mb_strtolower( $entry['title'], 'UTF-8' );
	$lower = mb_strtolower( $query, 'UTF-8' );
	$terms = array_map(
		static function ( $t ) {
			return mb_strtolower( $t, 'UTF-8' );
		},
		$terms
	);

	if ( count( $terms ) <= 1 ) {
		return false !== strpos( $title, $terms[0] ?? $lower ) ? 0 : 1;
	}

	$has_negative = (bool) preg_match( '/(?:\s|^)\-/', $query );

	if ( ! $has_negative && false !== strpos( $title, $lower ) ) {
		return 1;
	}

	if ( count( $terms ) < 7 ) {
		$in_title = array_map(
			static function ( $t ) use ( $title ) {
				return false !== strpos( $title, $t );
			},
			$terms
		);

		if ( ! in_array( false, $in_title, true ) ) {
			return 2;
		}

		if ( in_array( true, $in_title, true ) ) {
			return 3;
		}
	}

	if ( ! $has_negative ) {
		if ( false !== strpos( mb_strtolower( $entry['excerpt'], 'UTF-8' ), $lower ) ) {
			return 4;
		}

		if ( false !== strpos( mb_strtolower( $entry['content'], 'UTF-8' ), $lower ) ) {
			return 5;
		}
	}

	return 6;
}

/**
 * Match counts per lane for the lane tabs.
 */
function search_lane_counts( $query ) {
	$counts = array_fill_keys( array_keys( search_lanes() ), 0 );

	foreach ( search_records( $query ) as $record ) {
		++$counts['all'];
		$lane = search_lane_for( $record );

		if ( 'all' !== $lane && isset( $counts[ $lane ] ) ) {
			++$counts[ $lane ];
		}
	}

	return $counts;
}

/**
 * Public URL for a search query: /search/term/ ('+' for spaces).
 */
function search_url( $query ) {
	return '/search/' . str_replace( '%20', '+', rawurlencode( (string) $query ) ) . '/';
}
