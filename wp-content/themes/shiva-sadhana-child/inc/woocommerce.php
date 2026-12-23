<?php
/**
 * Shiva Sadhana — WooCommerce Integration, Cart Fragments, Product Enquiry & Razorpay Readiness
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Force 3 columns on the Shop grid to align cleanly with the 3-product catalog.
 */
function ss_woocommerce_shop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'ss_woocommerce_shop_columns', 99 );

/**
 * Ensure Astra's WooCommerce shop card structure includes title, price, short description, and add to cart.
 */
function ss_astra_shop_product_structure( $structure ) {
	return array( 'title', 'price', 'short_desc', 'add_to_cart' );
}
add_filter( 'astra_woo_shop_product_structure', 'ss_astra_shop_product_structure', 99 );

/**
 * Use custom Shiva Sadhana placeholder image when a product has no image uploaded yet.
 */
function ss_woocommerce_placeholder_img_src( $src ) {
	return SS_CHILD_URI . '/assets/images/product-placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'ss_woocommerce_placeholder_img_src', 20 );

/**
 * Update header cart count dynamically via WooCommerce AJAX cart fragments.
 */
function ss_woocommerce_cart_count_fragment( $fragments ) {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['span.ss-cart-count'] = '<span class="ss-cart-count">' . esc_html( (string) $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ss_woocommerce_cart_count_fragment' );

/**
 * Add SHIVA10 coupon banner on Shop and Cart pages.
 */
function ss_woocommerce_coupon_banner() {
	$coupon_code = get_theme_mod( 'ss_promo_coupon', 'SHIVA10' );
	?>
	<div class="ss-woo-coupon-banner">
		<div>
			<strong><?php esc_html_e( 'A Special Gift For You:', 'shiva-sadhana-child' ); ?></strong>
			<span><?php esc_html_e( 'Apply coupon code at cart or checkout for exclusive savings on eligible products.', 'shiva-sadhana-child' ); ?></span>
		</div>
		<span class="ss-coupon-code-pill"><?php echo esc_html( $coupon_code ); ?></span>
	</div>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'ss_woocommerce_coupon_banner', 15 );
add_action( 'woocommerce_before_cart', 'ss_woocommerce_coupon_banner', 10 );

/**
 * Display a clear "Placeholder Rate" note next to zero-priced placeholder products.
 */
function ss_placeholder_price_note( $price_html, $product ) {
	if ( $product && ( '' === $product->get_price() || (float) $product->get_price() <= 0 ) ) {
		return '<span class="ss-placeholder-price-badge">' . esc_html__( 'Price Pending Client Catalog (₹0 Placeholder)', 'shiva-sadhana-child' ) . '</span>';
	}
	return $price_html;
}
add_filter( 'woocommerce_get_price_html', 'ss_placeholder_price_note', 20, 2 );

/**
 * Add visible Add to Cart + Product Enquiry buttons inside Astra's .astra-shop-summary-wrap.
 */
function ss_loop_enquire_button() {
	global $product;
	if ( ! $product ) {
		return;
	}
	echo '<div class="ss-loop-card-actions">';
	woocommerce_template_loop_add_to_cart();
	echo '<a href="#ss-product-enquiry-section" class="ss-btn ss-btn-outline ss-btn-sm" data-ss-select-target="#ss-product-select" data-ss-select-value="' . esc_attr( (string) $product->get_id() ) . '">' . esc_html__( 'Product Enquiry', 'shiva-sadhana-child' ) . '</a>';
	echo '</div>';
}
add_action( 'astra_woo_shop_summary_wrap_bottom', 'ss_loop_enquire_button', 20 );

/**
 * Add a calm editorial subtitle under the Shop page heading.
 */
function ss_shop_archive_subtitle() {
	if ( is_shop() ) {
		echo '<p class="ss-page-subtitle">' . esc_html__( 'Sacred offerings and spiritual wellness products. Placeholder items shown until official catalog details are provided.', 'shiva-sadhana-child' ) . '</p>';
	}
}
add_action( 'woocommerce_archive_description', 'ss_shop_archive_subtitle', 10 );

/**
 * Render Product Booking / Enquiry Form after the Shop loop and on Single Product pages.
 */
function ss_render_shop_enquiry_section() {
	if ( ! shortcode_exists( 'ss_product_enquiry_form' ) ) {
		return;
	}
	$product_id = is_product() ? get_the_ID() : 0;
	?>
	<section id="ss-product-enquiry-section" class="ss-shop-enquiry-wrap">
		<div class="ss-container ss-container-narrow">
			<?php echo do_shortcode( '[ss_product_enquiry_form product_id="' . esc_attr( (string) $product_id ) . '"]' ); ?>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_after_main_content', 'ss_render_shop_enquiry_section', 25 );

/**
 * Display honest Razorpay integration readiness notice on WooCommerce Checkout.
 * Live Razorpay credentials are never invented or activated until client authorization.
 */
function ss_checkout_razorpay_readiness_notice() {
	?>
	<div class="ss-checkout-razorpay-note" role="note">
		<strong><?php esc_html_e( 'Payment Gateway Notice:', 'shiva-sadhana-child' ); ?></strong>
		<?php esc_html_e( 'Online payment processing via Razorpay will be activated by the Shiva Sadhana team prior to launch. No live payment gateway is active yet.', 'shiva-sadhana-child' ); ?>
	</div>
	<?php
}
add_action( 'woocommerce_review_order_before_payment', 'ss_checkout_razorpay_readiness_notice', 10 );

/**
 * Ensure WooCommerce shop pages render inside clean container spacing.
 */
function ss_woocommerce_wrapper_start() {
	echo '<section class="ss-section"><div class="ss-container">';
}
function ss_woocommerce_wrapper_end() {
	echo '</div></section>';
}
add_action( 'woocommerce_before_main_content', 'ss_woocommerce_wrapper_start', 5 );
add_action( 'woocommerce_after_main_content', 'ss_woocommerce_wrapper_end', 30 );
