<?php
/**
 * Shiva Sadhana Child Theme Functions
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ss_includes = array(
	'/inc/setup.php',
	'/inc/customizer.php',
	'/inc/template-tags.php',
	'/inc/header-footer.php',
	'/inc/woocommerce.php',
);

foreach ( $ss_includes as $ss_file ) {
	$ss_path = get_stylesheet_directory() . $ss_file;
	if ( file_exists( $ss_path ) ) {
		require_once $ss_path;
	}
}
