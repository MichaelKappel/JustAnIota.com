<?php
/**
 * Shared page fragments: menus, breadcrumbs, section navigation, and the
 * document reading aids (dossier, support panel, proof path, operating
 * surface, outline bar, sidebar). Markup matches the WordPress theme so
 * assets/css/style.css applies unchanged.
 */

defined( 'JAI_ROOT' ) || exit;

/* ---------------------------------------------------------------------------
 * Menus
 * ------------------------------------------------------------------------- */

/**
 * Active state of a menu item for the current request path.
 */
function menu_item_state( $item, $request_path ) {
	$item_path   = normalize_path( page_url( $item['path'] ) );
	$is_current  = $request_path === $item_path;
	$is_ancestor = ! $is_current && '/' !== $item_path && 0 === strpos( $request_path, $item_path );

	if ( ! $is_current && ! $is_ancestor && 'post' === ( $GLOBALS['jai_view']['type'] ?? '' ) && false !== strpos( $item_path, '/news/' ) ) {
		$is_ancestor = true;
	}

	foreach ( $item['children'] ?? [] as $child ) {
		$child_state = menu_item_state( $child, $request_path );

		if ( $child_state['current'] || $child_state['ancestor'] ) {
			$is_ancestor = true;
			break;
		}
	}

	return [ 'current' => $is_current, 'ancestor' => $is_ancestor ];
}

function render_menu_item( $item, $request_path ) {
	$children = $item['children'] ?? [];
	$state    = menu_item_state( $item, $request_path );
	$classes  = [ 'menu-item' ];

	if ( $children ) {
		$classes[] = 'menu-item-has-children';
	}

	if ( $state['current'] ) {
		$classes[] = 'current-menu-item';
		$classes[] = 'current_page_item';
	} elseif ( $state['ancestor'] ) {
		$classes[] = 'current-menu-ancestor';
		$classes[] = 'current_page_ancestor';
	}

	echo '<li class="' . h( implode( ' ', $classes ) ) . '">';
	echo '<a href="' . h( page_url( $item['path'] ) ) . '"' . ( $state['current'] ? ' aria-current="page"' : '' ) . ( $children ? ' aria-haspopup="true"' : '' ) . '>' . h( $item['label'] ) . '</a>';

	if ( $children ) {
		echo '<ul class="sub-menu">';

		foreach ( $children as $child ) {
			render_menu_item( $child, $request_path );
		}

		echo '</ul>';
	}

	echo '</li>';
}

/**
 * Render a menu from content/navigation.php (utility, primary, footer, sidebar).
 */
function render_menu( $location, $menu_class = 'menu' ) {
	$menus = data( 'navigation' );
	$items = $menus[ $location ] ?? [];

	if ( ! $items ) {
		return;
	}

	$request_path = $GLOBALS['jai_request_path'] ?? '/';

	echo '<ul class="' . h( $menu_class ) . '">';

	foreach ( $items as $item ) {
		render_menu_item( $item, $request_path );
	}

	echo '</ul>';
}

/* ---------------------------------------------------------------------------
 * Breadcrumbs and section navigation
 * ------------------------------------------------------------------------- */

/**
 * Breadcrumb trail items (label + url, last item has no url).
 */
function breadcrumb_items( $view ) {
	$items = [ [ 'label' => 'JustAnIota', 'url' => '/' ] ];
	$type  = $view['type'] ?? '';

	if ( 'home' === $type || 'news' === $type ) {
		return $items;
	}

	if ( 'page' === $type ) {
		foreach ( page_ancestors( $view['record']['path'] ) as $ancestor ) {
			$items[] = [ 'label' => get_page( $ancestor )['title'], 'url' => page_url( $ancestor ) ];
		}

		$items[] = [ 'label' => $view['record']['title'], 'url' => '' ];
	} elseif ( 'post' === $type ) {
		$news    = get_page( 'news' );
		$items[] = [ 'label' => $news ? $news['title'] : 'News', 'url' => page_url( 'news' ) ];
		$items[] = [ 'label' => $view['record']['title'], 'url' => '' ];
	}

	return $items;
}

function render_breadcrumbs( $view ) {
	echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';

	foreach ( breadcrumb_items( $view ) as $index => $item ) {
		if ( $index > 0 ) {
			echo '<span class="breadcrumbs__separator" aria-hidden="true">/</span>';
		}

		if ( '' !== $item['url'] ) {
			echo '<a href="' . h( $item['url'] ) . '">' . h( $item['label'] ) . '</a>';
		} else {
			echo '<span class="breadcrumbs__current">' . h( $item['label'] ) . '</span>';
		}
	}

	echo '</nav>';
}

function render_section_branch( $parent, $current, $root ) {
	$children = page_children( $parent );

	if ( ! $children ) {
		return;
	}

	$current_ancestors = page_ancestors( $current );

	echo '<ul class="section-nav__list' . ( $parent !== $root ? ' section-nav__sublist' : '' ) . '">';

	foreach ( $children as $child ) {
		$classes = [ 'section-nav__item' ];

		if ( $child === $current ) {
			$classes[] = 'section-nav__item--current';
		}

		if ( in_array( $child, $current_ancestors, true ) ) {
			$classes[] = 'section-nav__item--ancestor';
		}

		echo '<li class="' . h( implode( ' ', $classes ) ) . '">';
		echo '<a href="' . h( page_url( $child ) ) . '">' . h( get_page( $child )['title'] ) . '</a>';
		render_section_branch( $child, $current, $root );
		echo '</li>';
	}

	echo '</ul>';
}

function render_section_navigation( $record ) {
	$root      = section_root( $record['path'] );
	$root_page = get_page( $root );

	if ( ! $root_page ) {
		return;
	}

	echo '<nav class="section-nav" aria-label="Section navigation">';
	echo '<p class="section-nav__eyebrow">In this section</p>';
	echo '<h2 class="section-nav__title"><a href="' . h( page_url( $root ) ) . '">' . h( $root_page['title'] ) . '</a></h2>';
	echo '<ul class="section-nav__list">';
	echo '<li class="section-nav__item' . ( $record['path'] === $root ? ' section-nav__item--current' : '' ) . '"><a href="' . h( page_url( $root ) ) . '">' . h( $root_page['title'] ) . '</a></li>';
	echo '</ul>';
	render_section_branch( $root, $record['path'], $root );
	echo '</nav>';
}

/**
 * "Recommended public paths" list used on 404, empty search and empty news.
 */
function render_public_record_recovery( $heading = 'Continue with public records' ) {
	$links = [
		[ 'Get Started', 'get-started', 'Use the guided JustAnIota tooling path.' ],
		[ 'IOTA-1 Profile', 'specification/iota-1', 'Read the current JustAnIota implementation profile.' ],
		[ 'Validator', 'tools/validator', 'Check a candidate message against published profiles.' ],
		[ 'Registry Explorer', 'tools/registry-explorer', 'Inspect the mapping records that give compact output meaning.' ],
		[ 'JustAnIota Converter', 'tools/encoder', 'Convert English source into visible IOTA-1 tokens, public symbol previews, envelopes, and reverse glosses.' ],
		[ 'References and Contributors', 'about/references', 'Find discovery, citation, and attribution links.' ],
		[ 'News', 'news', 'Browse public release notes and implementation updates.' ],
		[ 'Press', 'press', 'Use approved outward-facing language and assets.' ],
	];

	echo '<section class="public-record-recovery">';
	echo '<h2>' . h( $heading ) . '</h2>';
	echo '<ul class="resource-links">';

	foreach ( $links as $link ) {
		echo '<li><a href="' . h( page_url( $link[1] ) ) . '"><span>' . h( $link[0] ) . '</span><small>' . h( $link[2] ) . '</small></a></li>';
	}

	echo '</ul>';
	echo '</section>';
}

/* ---------------------------------------------------------------------------
 * Document reading aids
 * ------------------------------------------------------------------------- */

function render_document_dossier( $record ) {
	$support = document_support( $record );
	$links   = array_slice(
		array_values(
			array_filter(
				$support['links'] ?? [],
				static function ( $link ) {
					return ! empty( $link['label'] ) && ! empty( $link['url'] );
				}
			)
		),
		0,
		4
	);
	$links_title = (string) ( $support['links_title'] ?? '' );

	echo '<section class="entry-dossier' . ( $links ? ' entry-dossier--with-actions' : '' ) . '">';
	echo '<div class="entry-dossier__copy">';
	echo '<p class="entry-dossier__label">How to use this page</p>';
	echo '<p class="entry-dossier__text">' . h( document_guidance( $record ) ) . '</p>';
	echo '</div>';

	if ( $links ) {
		echo '<div class="entry-dossier__actions">';

		if ( '' !== $links_title ) {
			echo '<p class="entry-dossier__action-label">' . h( $links_title ) . '</p>';
		}

		echo '<div class="entry-dossier__action-row">';

		foreach ( $links as $index => $link ) {
			$class  = 0 === $index ? 'uaix-button uaix-button--primary' : 'uaix-button uaix-button--ghost';
			$detail = (string) ( $link['detail'] ?? '' );

			echo '<a class="' . h( $class . ' entry-dossier__action' ) . '" href="' . h( $link['url'] ) . '"' . ( '' !== $detail ? ' title="' . h( $detail ) . '"' : '' ) . '>' . h( $link['label'] ) . '</a>';
		}

		echo '</div>';
		echo '</div>';
	}

	echo '</section>';
}

/**
 * Shared four-step proof path (profile, schema, validator, release record).
 */
function render_proof_path( $args = [] ) {
	static $count = 0;

	$args = $args + [
		'class'   => '',
		'eyebrow' => 'Proof path',
		'title'   => 'Move from the IOTA-1 record to validator-backed evidence',
		'summary' => 'Use this route to keep the registry codes, the message, the validator report and its digest attached to the same claim.',
	];
	$steps = [
		[ '1', 'Pick registry codes.', 'Look up the core@1 codes your message needs; DEF a session concept for anything missing.', 'registry' ],
		[ '2', 'Compare with schemas and examples.', 'Check your line or JSON envelope against the worked examples and the L1 schema.', 'schemas' ],
		[ '3', 'Run the validator.', 'Validate the message in your browser and fix every error code before sending it.', 'tools/validator' ],
		[ '4', 'Keep the result with the record.', 'Keep the digest and validator report with the message, and record any public change in the changelog.', 'starter-evidence-notes' ],
	];

	++$count;
	$title_id = 'uaix-proof-path-title' . ( $count > 1 ? '-' . $count : '' );

	echo '<section class="' . h( trim( 'uaix-proof-path ' . $args['class'] ) ) . '" aria-labelledby="' . h( $title_id ) . '">';
	echo '<div class="uaix-proof-path__header">';
	echo '<p class="uaix-proof-path__eyebrow">' . h( $args['eyebrow'] ) . '</p>';
	echo '<h2 id="' . h( $title_id ) . '">' . h( $args['title'] ) . '</h2>';
	echo '<p>' . h( $args['summary'] ) . '</p>';
	echo '</div>';
	echo '<ol class="uaix-proof-path__steps">';

	foreach ( $steps as $step ) {
		echo '<li class="uaix-proof-path__step">';
		echo '<a href="' . h( page_url( $step[3] ) ) . '">';
		echo '<span class="uaix-proof-path__number">' . h( $step[0] ) . '</span>';
		echo '<span class="uaix-proof-path__copy">';
		echo '<strong>' . h( $step[1] ) . '</strong>';
		echo '<small>' . h( $step[2] ) . '</small>';
		echo '</span>';
		echo '</a>';
		echo '</li>';
	}

	echo '</ol>';
	echo '</section>';
}

function render_document_support_panel( $record ) {
	$support    = document_support( $record );
	$show_proof = show_proof_path( $record );

	if ( empty( $support['cards'] ) && empty( $support['code'] ) && empty( $support['links'] ) && ! $show_proof ) {
		return;
	}

	$eyebrow     = (string) ( $support['eyebrow'] ?? '' );
	$title       = (string) ( $support['title'] ?? '' );
	$summary     = (string) ( $support['summary'] ?? '' );
	$links_title = (string) ( $support['links_title'] ?? '' );
	$copy_id     = 'uaix-support-code-' . (int) $record['id'];

	echo '<section class="entry-support-panel" aria-label="' . h( '' !== $title ? $title : 'Proof path' ) . '">';
	echo '<div class="entry-support-panel__header">';

	if ( '' !== $eyebrow ) {
		echo '<p class="entry-support-panel__eyebrow">' . h( $eyebrow ) . '</p>';
	}

	if ( '' !== $title ) {
		echo '<h2>' . h( $title ) . '</h2>';
	}

	if ( '' !== $summary ) {
		echo '<p class="entry-support-panel__summary">' . h( $summary ) . '</p>';
	}

	echo '</div>';

	if ( ! empty( $support['cards'] ) ) {
		echo '<div class="entry-support-panel__grid">';

		foreach ( $support['cards'] as $card ) {
			$card_eyebrow = (string) ( $card['eyebrow'] ?? '' );
			$card_title   = (string) ( $card['title'] ?? '' );
			$card_detail  = (string) ( $card['detail'] ?? '' );

			if ( '' === $card_title && '' === $card_detail ) {
				continue;
			}

			echo '<article class="entry-support-panel__card">';

			if ( '' !== $card_eyebrow ) {
				echo '<p class="entry-support-panel__card-eyebrow">' . h( $card_eyebrow ) . '</p>';
			}

			if ( '' !== $card_title ) {
				echo '<h3>' . h( $card_title ) . '</h3>';
			}

			if ( '' !== $card_detail ) {
				echo '<p>' . h( $card_detail ) . '</p>';
			}

			echo '</article>';
		}

		echo '</div>';
	}

	if ( ! empty( $support['links'] ) ) {
		echo '<div class="entry-support-panel__routes">';

		if ( '' !== $links_title ) {
			echo '<p class="entry-support-panel__card-eyebrow">' . h( $links_title ) . '</p>';
		}

		echo '<div class="entry-support-panel__route-grid">';

		foreach ( $support['links'] as $link ) {
			if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
				continue;
			}

			echo '<a class="entry-support-panel__route" href="' . h( $link['url'] ) . '">';
			echo '<strong class="entry-support-panel__route-title">' . h( $link['label'] ) . '</strong>';

			if ( ! empty( $link['detail'] ) ) {
				echo '<span class="entry-support-panel__route-detail">' . h( $link['detail'] ) . '</span>';
			}

			echo '</a>';
		}

		echo '</div>';
		echo '</div>';
	}

	if ( $show_proof ) {
		render_proof_path(
			[
				'class'   => 'uaix-proof-path--document',
				'title'   => 'Validator-backed proof path',
				'summary' => 'Keep the reading order tied to one evidence trail: registry codes, message, example, validator report and digest.',
			]
		);
	}

	if ( ! empty( $support['code'] ) ) {
		$code = str_replace( '{site}', site_origin(), (string) $support['code'] );

		echo '<div class="entry-support-panel__code">';
		echo '<div class="entry-support-panel__code-meta">';
		echo '<div><span>' . h( $support['code_label'] ?? 'Starter commands' ) . '</span><strong>' . h( $support['code_title'] ?? 'Machine-ready launch calls' ) . '</strong></div>';
		echo '<button class="uaix-copy-button" type="button" data-copy-target="' . h( $copy_id ) . '" data-copied-label="Copied">' . h( $support['copy_label'] ?? 'Copy Commands' ) . '</button>';
		echo '</div>';
		echo '<pre><code id="' . h( $copy_id ) . '">' . h( $code ) . '</code></pre>';

		if ( ! empty( $support['code_note'] ) ) {
			echo '<p class="entry-support-panel__code-note">' . h( $support['code_note'] ) . '</p>';
		}

		echo '</div>';
	}

	echo '</section>';
}

function render_document_operating_surface( $record ) {
	$sections = document_operating( $record );

	if ( ! $sections ) {
		return;
	}

	echo '<div class="operating-surface-stack">';

	foreach ( $sections as $section ) {
		$type     = (string) ( $section['type'] ?? 'matrix' );
		$title    = (string) ( $section['title'] ?? '' );
		$subtitle = (string) ( $section['subtitle'] ?? '' );
		$summary  = (string) ( $section['summary'] ?? '' );
		$note     = (string) ( $section['note'] ?? '' );

		if ( '' === $title ) {
			continue;
		}

		echo '<section class="operating-surface-section operating-surface-section--' . h( $type ) . '" aria-label="' . h( $title ) . '">';
		echo '<div class="operating-surface__header">';
		echo '<p class="operating-surface__eyebrow">' . h( $title ) . '</p>';

		if ( '' !== $subtitle ) {
			echo '<h2>' . h( $subtitle ) . '</h2>';
		}

		if ( '' !== $summary ) {
			echo '<p class="operating-surface__summary">' . h( $summary ) . '</p>';
		}

		echo '</div>';

		if ( 'steps' === $type ) {
			$steps = array_values( $section['steps'] ?? [] );

			if ( $steps ) {
				echo '<ol class="uaix-roadmap-steps operating-surface__steps">';

				foreach ( $steps as $index => $step ) {
					if ( ! is_string( $step ) || '' === $step ) {
						continue;
					}

					echo '<li class="uaix-roadmap-step">';
					echo '<span class="uaix-roadmap-step__number">' . h( 'Step ' . ( $index + 1 ) ) . '</span>';
					echo '<div class="uaix-roadmap-step__body">';
					echo '<h3>' . h( $step ) . '</h3>';
					echo '</div>';
					echo '</li>';
				}

				echo '</ol>';
			}
		} else {
			$columns = $section['columns'] ?? [];
			$rows    = $section['rows'] ?? [];

			if ( count( $columns ) >= 4 && $rows ) {
				echo '<div class="operating-matrix">';
				echo '<div class="operating-matrix__scroll">';
				echo '<table class="operating-matrix__table">';
				echo '<thead><tr>';

				foreach ( $columns as $column ) {
					echo '<th scope="col">' . h( $column ) . '</th>';
				}

				echo '</tr></thead>';
				echo '<tbody>';

				foreach ( $rows as $row ) {
					if ( empty( $row['label'] ) ) {
						continue;
					}

					echo '<tr>';
					echo '<th scope="row">' . h( $row['label'] ) . '</th>';
					echo '<td>' . h( $row['current'] ?? '' ) . '</td>';
					echo '<td>';

					if ( ! empty( $row['links'] ) ) {
						echo '<ul class="operating-matrix__links">';

						foreach ( $row['links'] as $link ) {
							if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
								continue;
							}

							echo '<li><a href="' . h( $link['url'] ) . '">' . h( $link['label'] ) . '</a></li>';
						}

						echo '</ul>';
					}

					echo '</td>';
					echo '<td>' . h( $row['future'] ?? '' ) . '</td>';
					echo '</tr>';
				}

				echo '</tbody>';
				echo '</table>';
				echo '</div>';
				echo '</div>';
			}
		}

		if ( '' !== $note ) {
			echo '<p class="operating-surface__note">' . h( $note ) . '</p>';
		}

		echo '</section>';
	}

	echo '</div>';
}

/**
 * "Jump to section" bar, shown when there are at least two h2 headings.
 */
function render_document_outline_bar( $headings, $record ) {
	$links = array_values(
		array_filter(
			(array) $headings,
			static function ( $heading ) {
				return 2 === (int) ( $heading['level'] ?? 0 ) && '' !== trim( (string) ( $heading['id'] ?? '' ) ) && '' !== trim( (string) ( $heading['label'] ?? '' ) );
			}
		)
	);

	if ( count( $links ) < 2 ) {
		return;
	}

	$base = record_url( $record );

	echo '<nav class="entry-outline" aria-label="Jump to section">';
	echo '<p class="entry-outline__eyebrow">Jump to section</p>';
	echo '<div class="entry-outline__scroller">';

	foreach ( $links as $heading ) {
		echo '<a class="entry-outline__link" href="' . h( $base . '#' . rawurlencode( $heading['id'] ) ) . '">' . h( $heading['label'] ) . '</a>';
	}

	echo '</div>';
	echo '</nav>';
}

/**
 * Left column of document pages: section tree, on-this-page list, support links.
 */
function render_document_sidebar( $record, $headings ) {
	$support = document_support( $record );
	$links   = $support['links'] ?? [];
	$title   = (string) ( $support['links_title'] ?? 'Launch links' );

	echo '<div class="section-sidebar__stack">';
	render_section_navigation( $record );

	if ( count( $headings ) > 1 ) {
		echo '<nav class="section-nav section-nav--toc" aria-label="On this page">';
		echo '<p class="section-nav__eyebrow">On this page</p>';
		echo '<ul class="section-nav__list section-nav__list--toc">';

		foreach ( $headings as $heading ) {
			if ( '' === (string) $heading['id'] || '' === (string) $heading['label'] ) {
				continue;
			}

			echo '<li class="section-nav__item section-nav__item--toc section-nav__item--toc-level-' . h( (string) $heading['level'] ) . '">';
			echo '<a href="#' . h( $heading['id'] ) . '">' . h( $heading['label'] ) . '</a>';
			echo '</li>';
		}

		echo '</ul>';
		echo '</nav>';
	}

	if ( $links ) {
		echo '<section class="section-nav section-nav--support" aria-label="' . h( $title ) . '">';
		echo '<p class="section-nav__eyebrow">' . h( $title ) . '</p>';
		echo '<ul class="section-nav__list section-nav__list--support">';

		foreach ( $links as $link ) {
			if ( empty( $link['label'] ) || empty( $link['url'] ) ) {
				continue;
			}

			echo '<li class="section-nav__item section-nav__item--support">';
			echo '<a href="' . h( $link['url'] ) . '">';
			echo '<span class="section-nav__support-title">' . h( $link['label'] ) . '</span>';

			if ( ! empty( $link['detail'] ) ) {
				echo '<span class="section-nav__detail">' . h( $link['detail'] ) . '</span>';
			}

			echo '</a>';
			echo '</li>';
		}

		echo '</ul>';
		echo '</section>';
	}

	echo '</div>';
}

/**
 * Previous/next pagination for news and search ("Older entries" / "Newer entries").
 */
function render_posts_navigation( $page, $total_pages, $base_url, $query_string = '' ) {
	if ( $total_pages < 2 ) {
		return;
	}

	$link = static function ( $number ) use ( $base_url, $query_string ) {
		$url = 1 === $number ? $base_url : rtrim( $base_url, '/' ) . '/page/' . $number . '/';

		return $url . ( '' !== $query_string ? '?' . $query_string : '' );
	};

	echo "\n\t<nav class=\"navigation posts-navigation\" aria-label=\"Posts navigation\">\n";
	echo "\t\t<h2 class=\"screen-reader-text\">Posts navigation</h2>\n";
	echo "\t\t<div class=\"nav-links\">";

	if ( $page < $total_pages ) {
		echo '<div class="nav-previous"><a href="' . h( $link( $page + 1 ) ) . '" >Older entries</a></div>';
	}

	if ( $page > 1 ) {
		echo '<div class="nav-next"><a href="' . h( $link( $page - 1 ) ) . '" >Newer entries</a></div>';
	}

	echo "</div>\n\t</nav>";
}
