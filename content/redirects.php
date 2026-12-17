<?php
/**
 * Permanent (301) redirects: 'from/path' => 'to/path'.
 * Paths have no leading or trailing slash; '' is the home page.
 */

defined( 'JAI_ROOT' ) || exit;

return [
	// The inherited header "Contact" link pointed here; the real page is /contact/.
	'about/contact-and-review' => 'contact',
	// /iota-1/ holds the published IOTA-1 files; its index is the specification page.
	'iota-1'                   => 'specification/iota-1',
];
