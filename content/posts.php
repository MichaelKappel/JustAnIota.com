<?php
/**
 * News posts shown on /news/ and at /YYYY/MM/DD/slug/.
 *
 * The WordPress theme shipped no JustAnIota posts (inherited UAIX release
 * notes were deliberately removed), so this list starts empty and /news/
 * shows its "No publication entries found" state. Add entries like:
 *
 *	[
 *		'slug'    => 'converter-preview',
 *		'title'   => 'Converter preview published',
 *		'date'    => '2026-12-15 09:00:00',
 *		'excerpt' => 'One-sentence summary used on /news/, in search and as the meta description.',
 *		'content' => '<p>Post body as HTML.</p><h2>Details</h2><p>Headings get anchors automatically.</p>',
 *	],
 *
 * Optional: 'id' => 2001 for a fixed record code (JAI-NEWS-2001).
 */

defined( 'JAI_ROOT' ) || exit;

return [];
