<?php
/**
 * Lumen Dental Studio: concept dental clinic theme by Tajé Thomas.
 * Shared engine in inc/core (forms, settings, blocks, setup); treatments, team and online booking in inc/clinic.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'CW_VER', '1.1.0' );
define( 'CW_PFX', 'lum' );
define( 'CW_NAME', 'Lumen Dental Studio' );
define( 'CW_DIR', get_template_directory() );
define( 'CW_URI', get_template_directory_uri() );
define( 'CW_CHECK_PAGE', 'contact' );
define( 'CW_THEME_COLOR', '#0f7c73' );

require CW_DIR . '/inc/core.php';
require CW_DIR . '/inc/clinic.php';
require CW_DIR . '/inc/content.php';
