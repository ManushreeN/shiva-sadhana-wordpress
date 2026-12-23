<?php
/**
 * Plugin Name: Shiva Sadhana Core
 * Plugin URI: https://shivasadhana.com/
 * Description: Core booking forms, database storage, Shraddha Kriya price calculator, travel & accommodation management, email notifications, and admin dashboard for Shiva Sadhana.
 * Version: 1.0.0
 * Author: Shiva Sadhana
 * Text Domain: shiva-sadhana-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SS_CORE_VERSION', '1.0.0' );
define( 'SS_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SS_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once SS_CORE_PATH . 'includes/class-ss-database.php';
require_once SS_CORE_PATH . 'includes/class-ss-content-types.php';
require_once SS_CORE_PATH . 'includes/class-ss-forms-handler.php';
require_once SS_CORE_PATH . 'includes/class-ss-shortcodes.php';
require_once SS_CORE_PATH . 'includes/class-ss-admin.php';

/**
 * Plugin activation hook: create custom database tables and seed default options.
 */
function ss_core_activate() {
	SS_Database::create_tables();
	SS_Content_Types::register_post_types();

	if ( false === get_option( 'ss_shraddha_rates' ) ) {
		update_option(
			'ss_shraddha_rates',
			array(
				'asthi_visarjan'         => 1500,
				'brahmin_bhojan_5'       => 4000,
				'gau_daan'               => 1500,
				'food_traditional'       => 0,
				'food_family_only'       => 0,
				'enable_food_pricing'    => 0,
			)
		);
	}

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ss_core_activate' );

/**
 * Ensure tables exist if plugin was copied without running activation hook.
 */
function ss_core_maybe_upgrade_db() {
	if ( get_option( 'ss_core_db_version' ) !== SS_CORE_VERSION ) {
		SS_Database::create_tables();
	}
}
add_action( 'plugins_loaded', 'ss_core_maybe_upgrade_db' );

/**
 * Initialize plugin components.
 */
function ss_core_init() {
	SS_Content_Types::init();
	SS_Forms_Handler::init();
	SS_Shortcodes::init();
	if ( is_admin() ) {
		SS_Admin::init();
	}
}
add_action( 'init', 'ss_core_init', 5 );
