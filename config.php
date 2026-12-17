<?php
/**
 * Site settings. This is the only file you normally need to edit.
 */

defined( 'JAI_ROOT' ) || exit;

return [
	/*
	 * Absolute origin used for canonical links, Open Graph tags, JSON-LD,
	 * the sitemap and the copyable command samples. Leave null to keep the
	 * WordPress theme's behaviour: https://justaniota.com when the request
	 * arrives on JustAnIota.com / ɩ.com (or the old UAIX hosts), otherwise
	 * the scheme and host of the current request (handy on localhost).
	 */
	'site_url' => null,

	// Google Analytics 4 measurement ID. Set to '' to remove the tag.
	'ga4_measurement_id' => 'G-5JS3QSETCK',

	/*
	 * Requests for the ɩ.com short domain (xn--8na.com) are sent to
	 * https://justaniota.com with a 301, as the theme did. Point the short
	 * domain at this same folder, or turn this off and redirect at the server.
	 */
	'redirect_short_domain' => true,

	// Posts per page on /news/ and in search results (WordPress default: 10).
	'per_page' => 10,

	// html lang and og:locale.
	'language' => 'en-US',
];
