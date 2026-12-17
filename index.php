<?php
/**
 * ɩ.com / JustAnIota.com — front controller.
 *
 * Every request that is not a real file (CSS, JS, images) is routed here by
 * .htaccess (Apache), the nginx example in README.md, or router.php when using
 * PHP's built-in server. No database and no WordPress are required.
 */

define( 'JAI_ROOT', __DIR__ );

require JAI_ROOT . '/app/bootstrap.php';

handle_request();
