<?php
/**
 * Page body rendering: the three-layer record, tool components, the keyless
 * JSON companion panels, typographic dashes, heading anchors and code panels.
 * Together these replace WordPress's the_content filter chain for this site.
 */

defined( 'JAI_ROOT' ) || exit;

/**
 * Build the stored HTML of a page record (the WordPress post_content), with
 * component placeholders left as [justaniota_component id="..."] markers.
 */
function record_source_html( $record ) {
	if ( 'post' === $record['type'] ) {
		return (string) $record['content'];
	}

	$html  = '<div class="jai-communication-layers" aria-label="Three-layer explanation">';
	$html .= '<section class="jai-layer jai-layer--plain"><p class="jai-layer__label">Plain English</p><p>' . h( $record['plain'] ?? '' ) . '</p></section>';
	$html .= '<section class="jai-layer jai-layer--technical"><p class="jai-layer__label">Technical summary</p><p>' . h( $record['technical'] ?? '' ) . '</p></section>';
	$html .= '<details class="jai-layer jai-layer--deep"><summary>Deep spec</summary><p>' . h( $record['deep'] ?? '' ) . '</p></details>';
	$html .= '</div>';

	foreach ( $record['sections'] ?? [] as $section ) {
		$html .= '<section class="jai-record-section">';

		if ( '' !== (string) ( $section['title'] ?? '' ) ) {
			$html .= '<h2>' . h( $section['title'] ) . '</h2>';
		}

		foreach ( $section['paragraphs'] ?? [] as $paragraph ) {
			$html .= '<p>' . h( $paragraph ) . '</p>';
		}

		if ( ! empty( $section['items'] ) ) {
			$html .= '<ul class="jai-check-list">';

			foreach ( $section['items'] as $item ) {
				$html .= '<li>' . h( $item ) . '</li>';
			}

			$html .= '</ul>';
		}

		if ( ! empty( $section['table'] ) ) {
			$html .= render_section_table( $section['table'] );
		}

		if ( '' !== (string) ( $section['code'] ?? '' ) ) {
			$lang  = (string) ( $section['code_lang'] ?? '' );
			$html .= '<pre><code' . ( '' !== $lang ? ' class="language-' . h( $lang ) . '"' : '' ) . '>' . h( $section['code'] ) . '</code></pre>';
		}

		if ( ! empty( $section['links'] ) ) {
			$html .= '<ul class="jai-link-list">';

			foreach ( $section['links'] as $link ) {
				$url   = 0 === strpos( $link[1], 'page:' ) ? page_url( substr( $link[1], 5 ) ) : $link[1];
				$html .= '<li><a href="' . h( $url ) . '">' . h( $link[0] ) . '</a>' . ( isset( $link[2] ) ? ' <span>' . h( $link[2] ) . '</span>' : '' ) . '</li>';
			}

			$html .= '</ul>';
		}

		$html .= '</section>';
	}

	foreach ( $record['components'] ?? [] as $component ) {
		$html .= "\n[justaniota_component id=\"" . $component . "\"]\n";
	}

	return $html;
}

/**
 * A data table inside a record section. $table: head (labels), rows (cells),
 * code (column indexes shown as code).
 */
function render_section_table( $table ) {
	$code = isset( $table['code'] ) ? $table['code'] : [];
	$html = '<div class="jai-table-wrap"><table><thead><tr>';

	foreach ( $table['head'] as $label ) {
		$html .= '<th scope="col">' . h( $label ) . '</th>';
	}

	$html .= '</tr></thead><tbody>';

	foreach ( $table['rows'] as $row ) {
		$html .= '<tr>';

		foreach ( array_values( $row ) as $i => $cell ) {
			$html .= '<td>' . ( in_array( $i, $code, true ) ? '<code>' . h( $cell ) . '</code>' : h( $cell ) ) . '</td>';
		}

		$html .= '</tr>';
	}

	return $html . '</tbody></table></div>';
}

/**
 * Render a record body the way the theme's the_content chain did.
 */
function render_record_content( $record ) {
	$html = record_source_html( $record );
	$html = texturize_dashes( $html );
	$html = append_keyless_json_examples( $html );

	return preg_replace_callback(
		'/\[justaniota_component id="([a-z0-9-]+)"\]/',
		static function ( $matches ) {
			return render_component( $matches[1] );
		},
		$html
	);
}

/**
 * WordPress wptexturize() dash handling for text outside code blocks:
 * " - " becomes an en dash, " -- " an em dash.
 */
function texturize_dashes( $html ) {
	$parts    = preg_split( '/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$skip     = 0;
	$skip_tag = '/^<(\/)?(pre|code|kbd|style|script|tt|textarea)\b/i';

	foreach ( $parts as $index => $part ) {
		if ( '' === $part ) {
			continue;
		}

		if ( '<' === $part[0] ) {
			if ( preg_match( $skip_tag, $part, $tag ) ) {
				$skip += empty( $tag[1] ) ? 1 : -1;
				$skip  = max( 0, $skip );
			}

			continue;
		}

		if ( $skip > 0 || false === strpos( $part, '-' ) ) {
			continue;
		}

		$part = str_replace( [ ' -- ', ' - ' ], [ ' &#8212; ', ' &#8211; ' ], $part );
		$part = preg_replace( '/(?<=\s)---(?=\s)/', '&#8212;', $part );

		$parts[ $index ] = $part;
	}

	return implode( '', $parts );
}

/**
 * Convert keyed JSON into an ordered keyless structure.
 */
function keyless_json_value( $value ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}

	$out = [];

	foreach ( $value as $item ) {
		$out[] = keyless_json_value( $item );
	}

	return $out;
}

/**
 * After each <pre><code> JSON object example, add the "Optimized (Keyless)
 * JSON" companion panel.
 */
function append_keyless_json_examples( $html ) {
	if ( false === strpos( $html, '<pre' ) || false !== strpos( $html, 'Optimized (Keyless) JSON' ) ) {
		return $html;
	}

	return preg_replace_callback(
		'#<pre><code>(.*?)</code></pre>#is',
		static function ( $matches ) {
			$raw     = html_entity_decode( trim( strip_tags( $matches[1] ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$decoded = json_decode( $raw, true );

			if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
				return $matches[0];
			}

			$keyless = json_encode( keyless_json_value( $decoded ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

			if ( ! is_string( $keyless ) || '' === $keyless ) {
				return $matches[0];
			}

			return $matches[0] . sprintf(
				'<div class="document-panel uaix-json-example-companion"><div class="document-panel__meta"><span>%1$s</span><strong>%2$s</strong></div><pre><code>%3$s</code></pre><p class="uaix-json-example-note">%4$s</p></div>',
				'Transfer format',
				'Optimized (Keyless) JSON',
				h( $keyless ),
				'Field order follows the keyed JSON example, the published schema order, and the public field registry.'
			);
		},
		$html
	);
}

/**
 * Add anchor ids and "#" permalinks to h2/h3 headings, wrap code examples in
 * copyable panels, and return the heading outline.
 *
 * @return array{content:string,headings:array}
 */
function prepare_document_content( $html, $record ) {
	$headings = [];
	$used     = [];
	$base_url = record_url( $record );

	if ( '' === trim( (string) $html ) ) {
		return [ 'content' => (string) $html, 'headings' => [] ];
	}

	$html = preg_replace_callback(
		'#<h([23])([^>]*)>(.*?)</h\1>#is',
		static function ( $matches ) use ( &$headings, &$used, $base_url ) {
			$level      = (int) $matches[1];
			$attributes = (string) $matches[2];
			$inner      = (string) $matches[3];
			$label      = trim( preg_replace( '/\s+/', ' ', strip_tags( html_entity_decode( $inner, ENT_QUOTES ) ) ) );

			if ( '' === $label ) {
				return $matches[0];
			}

			$base_id = '';

			if ( preg_match( '/\bid=("|\')(.*?)\1/i', $attributes, $id_match ) ) {
				$base_id    = sanitize_title( $id_match[2] );
				$attributes = preg_replace( '/\bid=("|\')(.*?)\1/i', '', $attributes, 1 );
			}

			if ( '' === $base_id ) {
				$base_id = sanitize_title( $label );
			}

			if ( '' === $base_id ) {
				$base_id = 'section-' . ( count( $headings ) + 1 );
			}

			$id     = $base_id;
			$suffix = 2;

			while ( isset( $used[ $id ] ) ) {
				$id = $base_id . '-' . $suffix;
				++$suffix;
			}

			$used[ $id ] = true;
			$headings[]  = [ 'level' => $level, 'id' => $id, 'label' => $label ];
			$attributes  = trim( preg_replace( '/\s+/', ' ', $attributes ) );
			$attributes  = '' !== $attributes ? ' ' . $attributes : '';

			return '<h' . $level . $attributes . ' id="' . h( $id ) . '"><span class="entry-heading__text">' . $inner . '</span><a class="entry-heading__permalink" href="' . h( $base_url . '#' . rawurlencode( $id ) ) . '" aria-label="' . h( 'Direct link to ' . $label ) . '" title="Direct link to this section"><span aria-hidden="true">#</span></a></h' . $level . '>';
		},
		$html
	);

	$code_index = 0;
	$record_id  = (int) $record['id'];
	$html       = preg_replace_callback(
		'#<pre([^>]*)>\s*<code([^>]*)>(.*?)</code>\s*</pre>#is',
		static function ( $matches ) use ( &$code_index, $record_id ) {
			++$code_index;

			$pre_attributes  = trim( preg_replace( '/\s+/', ' ', (string) $matches[1] ) );
			$code_attributes = preg_replace( '/\bid=("|\')(.*?)\1/i', '', (string) $matches[2], 1 );
			$code_attributes = trim( preg_replace( '/\s+/', ' ', $code_attributes ) );
			$pre_attributes  = '' !== $pre_attributes ? ' ' . $pre_attributes : '';
			$code_attributes = '' !== $code_attributes ? ' ' . $code_attributes : '';
			$code_id         = 'uaix-code-' . $record_id . '-' . $code_index;

			return '<div class="entry-code-panel"><div class="entry-code-panel__meta"><span>Code example</span><button class="uaix-copy-button" type="button" data-copy-target="' . h( $code_id ) . '" data-copied-label="Copied">Copy code</button></div><pre' . $pre_attributes . '><code id="' . h( $code_id ) . '"' . $code_attributes . '>' . $matches[3] . '</code></pre></div>';
		},
		$html
	);

	return [ 'content' => $html, 'headings' => $headings ];
}
