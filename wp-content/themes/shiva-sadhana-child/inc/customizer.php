<?php
/**
 * Shiva Sadhana — WordPress Customizer Settings
 * Allows non-technical admins to update promo bar, social links, footer text, and GA4 ID.
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Shiva Sadhana Customizer panel & controls.
 */
function ss_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'ss_brand_panel',
		array(
			'title'       => __( 'Shiva Sadhana Settings', 'shiva-sadhana-child' ),
			'description' => __( 'Manage promotional bar, social media URLs, footer content, and analytics.', 'shiva-sadhana-child' ),
			'priority'    => 30,
		)
	);

	// 1. Promotional Bar
	$wp_customize->add_section(
		'ss_promo_section',
		array(
			'title' => __( 'Top Promotional Bar', 'shiva-sadhana-child' ),
			'panel' => 'ss_brand_panel',
		)
	);

	$wp_customize->add_setting( 'ss_promo_badge', array( 'default' => 'A SPECIAL GIFT FOR YOU!', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ss_promo_badge', array( 'label' => __( 'Promo Highlight Text', 'shiva-sadhana-child' ), 'section' => 'ss_promo_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'ss_promo_text', array( 'default' => 'GET EXCLUSIVE SAVINGS ON PRODUCTS WITH CODE SHIVA10', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ss_promo_text', array( 'label' => __( 'Promo Message', 'shiva-sadhana-child' ), 'section' => 'ss_promo_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'ss_promo_coupon', array( 'default' => 'SHIVA10', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ss_promo_coupon', array( 'label' => __( 'Coupon Code', 'shiva-sadhana-child' ), 'section' => 'ss_promo_section', 'type' => 'text' ) );

	// 2. Social Media Links
	$wp_customize->add_section(
		'ss_social_section',
		array(
			'title' => __( 'Social Media Links', 'shiva-sadhana-child' ),
			'panel' => 'ss_brand_panel',
		)
	);

	$wp_customize->add_setting( 'ss_instagram_url', array( 'default' => 'https://www.instagram.com/', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ss_instagram_url', array( 'label' => __( 'Instagram URL', 'shiva-sadhana-child' ), 'section' => 'ss_social_section', 'type' => 'url' ) );

	$wp_customize->add_setting( 'ss_facebook_url', array( 'default' => 'https://www.facebook.com/', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ss_facebook_url', array( 'label' => __( 'Facebook URL', 'shiva-sadhana-child' ), 'section' => 'ss_social_section', 'type' => 'url' ) );

	$wp_customize->add_setting( 'ss_youtube_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'ss_youtube_url', array( 'label' => __( 'YouTube URL (Optional)', 'shiva-sadhana-child' ), 'section' => 'ss_social_section', 'type' => 'url' ) );

	// 3. Footer Content
	$wp_customize->add_section(
		'ss_footer_section',
		array(
			'title' => __( 'Footer About & Copyright', 'shiva-sadhana-child' ),
			'panel' => 'ss_brand_panel',
		)
	);

	$wp_customize->add_setting(
		'ss_footer_about_text',
		array(
			'default'           => 'Shiva Sadhana is a sacred sanctuary dedicated to authentic spiritual guidance, Varanasi & international pilgrimages, Shraddha Kriya rituals, serene guest house stays, and mindful living. [Placeholder — Replace with official Shiva Sadhana About Us content]',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control( 'ss_footer_about_text', array( 'label' => __( 'About Us Text', 'shiva-sadhana-child' ), 'section' => 'ss_footer_section', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'ss_footer_copyright', array( 'default' => 'Shiva Sadhana. All rights reserved.', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'ss_footer_copyright', array( 'label' => __( 'Copyright Text', 'shiva-sadhana-child' ), 'section' => 'ss_footer_section', 'type' => 'text' ) );

	// 4. Analytics
	$wp_customize->add_section(
		'ss_analytics_section',
		array(
			'title' => __( 'Analytics & Tracking', 'shiva-sadhana-child' ),
			'panel' => 'ss_brand_panel',
		)
	);

	$wp_customize->add_setting( 'ss_ga4_measurement_id', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'ss_ga4_measurement_id',
		array(
			'label'       => __( 'Google Analytics 4 Measurement ID (e.g. G-XXXXXXXXXX)', 'shiva-sadhana-child' ),
			'description' => __( 'Leave blank if using Google Site Kit plugin.', 'shiva-sadhana-child' ),
			'section'     => 'ss_analytics_section',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'ss_customize_register' );
