<?php
/**
 * Komara Forged functions and definitions.
 *
 * Strictly thin bootstrap loading modular theme-territory includes.
 *
 * @package Komara_Forged
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'KOMARA_FORGED_VERSION' ) ) {
	define( 'KOMARA_FORGED_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
require_once get_template_directory() . '/inc/admin-notice.php';
