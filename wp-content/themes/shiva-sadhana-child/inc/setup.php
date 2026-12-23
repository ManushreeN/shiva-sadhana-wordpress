<?php
/**
 * Shiva Sadhana Child Theme — Setup, Enqueues & Performance Helpers
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SS_CHILD_VERSION', '1.1.1' );
define( 'SS_CHILD_DIR', get_stylesheet_directory() );
define( 'SS_CHILD_URI', get_stylesheet_directory_uri() );

/**
 * Theme setup: menus, theme support, WooCommerce support, image sizes.
 */
function ss_theme_setup() {
	load_child_theme_textdomain( 'shiva-sadhana-child', SS_CHILD_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	// WooCommerce support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'       => __( 'Shiva Sadhana Primary Navigation', 'shiva-sadhana-child' ),
			'footer_quick'  => __( 'Footer Quick Links', 'shiva-sadhana-child' ),
			'footer_legal'  => __( 'Footer Legal & Policies', 'shiva-sadhana-child' ),
		)
	);

	add_image_size( 'ss-card', 720, 460, true );
	add_image_size( 'ss-feature', 960, 720, true );
}
add_action( 'after_setup_theme', 'ss_theme_setup', 15 );

/**
 * Enqueue Google Fonts (Lora & Poppins), child styles, and modular JS.
 */
function ss_enqueue_assets() {
	wp_enqueue_style(
		'ss-google-fonts',
		'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'shiva-sadhana-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css', 'ss-google-fonts' ),
		SS_CHILD_VERSION
	);

	wp_enqueue_style(
		'ss-main-css',
		SS_CHILD_URI . '/assets/css/main.css',
		array( 'shiva-sadhana-child-style' ),
		SS_CHILD_VERSION
	);

	wp_enqueue_style(
		'ss-forms-css',
		SS_CHILD_URI . '/assets/css/forms.css',
		array( 'ss-main-css' ),
		SS_CHILD_VERSION
	);

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style(
			'ss-woocommerce-css',
			SS_CHILD_URI . '/assets/css/woocommerce.css',
			array( 'ss-main-css' ),
			SS_CHILD_VERSION
		);
	}

	wp_enqueue_script(
		'ss-main-js',
		SS_CHILD_URI . '/assets/js/main.js',
		array(),
		SS_CHILD_VERSION,
		true
	);

	wp_enqueue_script(
		'ss-forms-js',
		SS_CHILD_URI . '/assets/js/forms.js',
		array(),
		SS_CHILD_VERSION,
		true
	);

	wp_localize_script(
		'ss-forms-js',
		'shivaSadhanaForms',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		)
	);

	if ( is_page_template( 'page-templates/template-shraddha-kriya.php' ) || is_page( 'shraddha-kriya' ) ) {
		wp_enqueue_script(
			'ss-shraddha-calculator',
			SS_CHILD_URI . '/assets/js/shraddha-calculator.js',
			array(),
			SS_CHILD_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ss_enqueue_assets', 20 );

/**
 * Add preconnect hints for Google Fonts and lightweight performance cleanup.
 */
function ss_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => false,
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ss_resource_hints', 10, 2 );

/**
 * Remove unnecessary emoji scripts for cleaner frontend performance.
 */
function ss_performance_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'ss_performance_cleanup' );

/**
 * Output Google Analytics 4 snippet when Measurement ID is configured.
 * Compatible with Google Site Kit (skips duplicate output if Site Kit is active).
 */
function ss_output_ga4_tracking() {
	if ( defined( 'GOOGLESITEKIT_VERSION' ) ) {
		return;
	}
	$ga_id = trim( (string) get_theme_mod( 'ss_ga4_measurement_id', '' ) );
	if ( empty( $ga_id ) || ! preg_match( '/^G-[A-Z0-9]+$/i', $ga_id ) ) {
		return;
	}
	?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( $ga_id ); ?>');
	</script>
	<?php
}
add_action( 'wp_head', 'ss_output_ga4_tracking', 30 );

/**
 * Ensure full-width no-sidebar layout and clean Astra title removal on Shiva Sadhana templates.
 */
function ss_astra_layout_overrides( $layout ) {
	if ( is_front_page() || is_page_template() || is_home() || is_archive() || is_single() || ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) ) {
		return 'no-sidebar';
	}
	return $layout;
}
add_filter( 'astra_page_layout', 'ss_astra_layout_overrides', 20 );

/**
 * Add fullwidth body class on custom page templates and archives.
 */
function ss_body_classes( $classes ) {
	if ( is_front_page() || is_page_template() || is_home() || is_archive() ) {
		$classes[] = 'ss-fullwidth-template';
	}
	return $classes;
}
add_filter( 'body_class', 'ss_body_classes' );

/**
 * Suppress Astra default page header title where our custom page hero renders.
 */
function ss_disable_astra_default_title( $enabled ) {
	if ( is_front_page() || is_page_template() || is_home() || is_archive() ) {
		return false;
	}
	return $enabled;
}
add_filter( 'astra_the_title_enabled', 'ss_disable_astra_default_title', 20 );
