<?php
/**
 * Shiva Sadhana — Global Header (with Top Promotional Bar) & Global Footer
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replace Astra's default header and footer builders with Shiva Sadhana's bespoke components.
 */
function ss_override_astra_header_footer() {
	remove_all_actions( 'astra_header' );
	remove_all_actions( 'astra_footer' );

	add_action( 'astra_header', 'ss_render_global_header' );
	add_action( 'astra_footer', 'ss_render_global_footer' );
}
add_action( 'wp', 'ss_override_astra_header_footer', 99 );

/**
 * Default ordered navigation items matching client specification.
 *
 * @return array
 */
function ss_get_default_nav_items() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	if ( empty( $shop_url ) ) {
		$shop_url = home_url( '/shop/' );
	}

	return array(
		array( 'label' => 'Home', 'url' => home_url( '/' ) ),
		array( 'label' => 'Shop', 'url' => $shop_url ),
		array( 'label' => 'Travel', 'url' => home_url( '/travel/' ) ),
		array( 'label' => 'Shraddha Kriya', 'url' => home_url( '/shraddha-kriya/' ) ),
		array( 'label' => 'Accommodation', 'url' => home_url( '/accommodation/' ) ),
		array( 'label' => 'Meditation Retreat Center', 'url' => home_url( '/meditation-retreat-center/' ) ),
		array( 'label' => 'Articles', 'url' => home_url( '/articles/' ) ),
		array( 'label' => 'Sadhana Squad', 'url' => home_url( '/sadhana-squad/' ) ),
	);
}

/**
 * Fallback navigation menu if primary menu has not been assigned yet.
 */
function ss_fallback_primary_menu( $args = array() ) {
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'ss-nav-menu';
	$current_url = trailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) ) );

	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( ss_get_default_nav_items() as $item ) {
		$item_url  = trailingslashit( $item['url'] );
		$is_active = ( $current_url === $item_url ) || ( 'Home' === $item['label'] && is_front_page() );
		$li_class  = $is_active ? 'current-menu-item' : '';
		echo '<li class="' . esc_attr( $li_class ) . '"><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Render Global Top Promotional Bar + Header + Mobile Drawer.
 */
function ss_render_global_header() {
	$promo_badge  = get_theme_mod( 'ss_promo_badge', 'A SPECIAL GIFT FOR YOU!' );
	$promo_text   = get_theme_mod( 'ss_promo_text', 'GET EXCLUSIVE SAVINGS ON PRODUCTS WITH CODE SHIVA10' );
	$promo_coupon = get_theme_mod( 'ss_promo_coupon', 'SHIVA10' );

	$instagram_url = get_theme_mod( 'ss_instagram_url', 'https://www.instagram.com/' );
	$facebook_url  = get_theme_mod( 'ss_facebook_url', 'https://www.facebook.com/' );

	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	?>

	<!-- Top Promotional Bar -->
	<div class="ss-promo-bar" role="region" aria-label="<?php esc_attr_e( 'Promotional Offer', 'shiva-sadhana-child' ); ?>">
		<div class="ss-container ss-promo-inner">
			<span class="ss-promo-badge"><?php echo esc_html( $promo_badge ); ?></span>
			<span class="ss-promo-text"><?php echo esc_html( $promo_text ); ?></span>
			<button type="button" class="ss-promo-cta" data-copy-coupon="<?php echo esc_attr( $promo_coupon ); ?>">
				<span><?php echo esc_html( sprintf( __( 'Use Code: %s', 'shiva-sadhana-child' ), $promo_coupon ) ); ?></span>
			</button>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="ss-promo-cta">
				<?php esc_html_e( 'Shop Now', 'shiva-sadhana-child' ); ?>
			</a>
			<span id="ss-promo-copied-msg" class="ss-promo-copied" aria-live="polite"></span>
		</div>
	</div>

	<!-- Sticky Global Site Header -->
	<header id="ss-site-header" class="ss-site-header" role="banner">
		<div class="ss-container ss-header-inner">
			<!-- Left: Brand Logo -->
			<div class="ss-header-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ss-brand-link" rel="home">
					<?php
					if ( has_custom_logo() ) {
						$custom_logo_id = get_theme_mod( 'custom_logo' );
						$logo_img       = wp_get_attachment_image(
							$custom_logo_id,
							'full',
							false,
							array(
								'class' => 'ss-brand-logo-img',
								'alt'   => get_bloginfo( 'name' ),
							)
						);
						echo wp_kses_post( $logo_img );
					} else {
						?>
						<span class="ss-brand-mark" aria-hidden="true">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
								<circle cx="12" cy="12" r="9"></circle>
								<path d="M12 6c2 2.5 2 5.5 0 8-2-2.5-2-5.5 0-8z"></path>
								<path d="M7.5 14.5c2.5 1 6.5 1 9 0"></path>
							</svg>
						</span>
						<span class="ss-brand-text">
							<span class="ss-brand-title"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Shiva Sadhana' ); ?></span>
							<span class="ss-brand-tagline"><?php esc_html_e( 'Spiritual Wellness & Pilgrimage', 'shiva-sadhana-child' ); ?></span>
						</span>
					<?php } ?>
				</a>
			</div>

			<!-- Center: Primary Navigation -->
			<nav class="ss-nav-wrap" aria-label="<?php esc_attr_e( 'Primary Navigation', 'shiva-sadhana-child' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'ss-nav-menu',
							'fallback_cb'    => 'ss_fallback_primary_menu',
							'depth'          => 2,
						)
					);
				} else {
					ss_fallback_primary_menu( array( 'menu_class' => 'ss-nav-menu' ) );
				}
				?>
			</nav>

			<!-- Right: Social Icons + WooCommerce Cart + Mobile Toggle -->
			<div class="ss-header-actions">
				<div class="ss-header-social-desktop">
					<?php if ( ! empty( $instagram_url ) ) : ?>
						<a href="<?php echo esc_url( $instagram_url ); ?>" class="ss-icon-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Shiva Sadhana on Instagram', 'shiva-sadhana-child' ); ?>">
							<?php echo ss_get_social_svg( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $facebook_url ) ) : ?>
						<a href="<?php echo esc_url( $facebook_url ); ?>" class="ss-icon-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Shiva Sadhana on Facebook', 'shiva-sadhana-child' ); ?>">
							<?php echo ss_get_social_svg( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>

				<a href="<?php echo esc_url( $cart_url ); ?>" class="ss-cart-link" aria-label="<?php esc_attr_e( 'View Shopping Cart', 'shiva-sadhana-child' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="9" cy="21" r="1"></circle>
						<circle cx="20" cy="21" r="1"></circle>
						<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
					</svg>
					<span class="ss-cart-count"><?php echo esc_html( (string) $cart_count ); ?></span>
				</a>

				<button type="button" id="ss-mobile-toggle" class="ss-mobile-toggle" aria-expanded="false" aria-controls="ss-mobile-drawer" aria-label="<?php esc_attr_e( 'Open Navigation Menu', 'shiva-sadhana-child' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<line x1="3" y1="12" x2="21" y2="12"></line>
						<line x1="3" y1="18" x2="21" y2="18"></line>
					</svg>
				</button>
			</div>
		</div>
	</header>

	<!-- Mobile Navigation Drawer -->
	<div id="ss-mobile-drawer" class="ss-mobile-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'shiva-sadhana-child' ); ?>">
		<div id="ss-mobile-backdrop" class="ss-mobile-backdrop"></div>
		<div class="ss-mobile-panel">
			<div class="ss-mobile-panel-head">
				<span class="ss-brand-title"><?php esc_html_e( 'Shiva Sadhana', 'shiva-sadhana-child' ); ?></span>
				<button type="button" id="ss-mobile-close" class="ss-mobile-close" aria-label="<?php esc_attr_e( 'Close Menu', 'shiva-sadhana-child' ); ?>">&times;</button>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Mobile Menu', 'shiva-sadhana-child' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'ss-mobile-nav',
							'fallback_cb'    => 'ss_fallback_primary_menu',
							'depth'          => 2,
						)
					);
				} else {
					ss_fallback_primary_menu( array( 'menu_class' => 'ss-mobile-nav' ) );
				}
				?>
			</nav>
			<div class="ss-footer-socials">
				<?php if ( ! empty( $instagram_url ) ) : ?>
					<a href="<?php echo esc_url( $instagram_url ); ?>" class="ss-icon-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
						<?php echo ss_get_social_svg( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $facebook_url ) ) : ?>
					<a href="<?php echo esc_url( $facebook_url ); ?>" class="ss-icon-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
						<?php echo ss_get_social_svg( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render Reusable Global Footer across all pages.
 */
function ss_render_global_footer() {
	$about_text    = get_theme_mod(
		'ss_footer_about_text',
		'Shiva Sadhana is a sacred sanctuary dedicated to authentic spiritual guidance, Varanasi & international pilgrimages, Shraddha Kriya rituals, serene guest house stays, and mindful living. [Placeholder — Replace with official Shiva Sadhana About Us content]'
	);
	$copyright     = get_theme_mod( 'ss_footer_copyright', 'Shiva Sadhana. All rights reserved.' );
	$instagram_url = get_theme_mod( 'ss_instagram_url', 'https://www.instagram.com/' );
	$facebook_url  = get_theme_mod( 'ss_facebook_url', 'https://www.facebook.com/' );
	$youtube_url   = get_theme_mod( 'ss_youtube_url', '' );
	$shop_url      = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	?>
	<footer id="colophon" class="ss-site-footer" role="contentinfo">
		<div class="ss-container">
			<div class="ss-footer-grid">
				<!-- About Us -->
				<div>
					<h3 class="ss-footer-heading"><?php esc_html_e( 'About Us', 'shiva-sadhana-child' ); ?></h3>
					<p class="ss-footer-about"><?php echo wp_kses_post( $about_text ); ?></p>
				</div>

				<!-- Explore -->
				<div>
					<h3 class="ss-footer-heading"><?php esc_html_e( 'Offerings', 'shiva-sadhana-child' ); ?></h3>
					<ul class="ss-footer-links">
						<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/travel/' ) ); ?>"><?php esc_html_e( 'Travel', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/shraddha-kriya/' ) ); ?>"><?php esc_html_e( 'Shraddha Kriya', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/accommodation/' ) ); ?>"><?php esc_html_e( 'Accommodation', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/meditation-retreat-center/' ) ); ?>"><?php esc_html_e( 'Meditation Retreat Center', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/articles/' ) ); ?>"><?php esc_html_e( 'Articles', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/sadhana-squad/' ) ); ?>"><?php esc_html_e( 'Sadhana Squad', 'shiva-sadhana-child' ); ?></a></li>
					</ul>
				</div>

				<!-- Policies -->
				<div>
					<h3 class="ss-footer-heading"><?php esc_html_e( 'Policies & Community', 'shiva-sadhana-child' ); ?></h3>
					<ul class="ss-footer-links">
						<li><a href="<?php echo esc_url( home_url( '/sadhana-squad/' ) ); ?>"><?php esc_html_e( 'Sadhana Squad', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>"><?php esc_html_e( 'Refund Policy', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'shiva-sadhana-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'shiva-sadhana-child' ); ?></a></li>
					</ul>
				</div>

				<!-- Connect -->
				<div>
					<h3 class="ss-footer-heading"><?php esc_html_e( 'Connect With Us', 'shiva-sadhana-child' ); ?></h3>
					<p class="ss-footer-about">
						<?php esc_html_e( 'Follow Shiva Sadhana for sacred journeys, articles, and sanctuary updates.', 'shiva-sadhana-child' ); ?>
					</p>
					<div class="ss-footer-socials">
						<?php if ( ! empty( $instagram_url ) ) : ?>
							<a href="<?php echo esc_url( $instagram_url ); ?>" class="ss-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
								<?php echo ss_get_social_svg( 'instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $facebook_url ) ) : ?>
							<a href="<?php echo esc_url( $facebook_url ); ?>" class="ss-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
								<?php echo ss_get_social_svg( 'facebook' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $youtube_url ) ) : ?>
							<a href="<?php echo esc_url( $youtube_url ); ?>" class="ss-footer-social-btn" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
								<?php echo ss_get_social_svg( 'youtube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="ss-footer-bottom">
				<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $copyright ); ?></span>
				<span><?php esc_html_e( 'Use code SHIVA10 on eligible store products', 'shiva-sadhana-child' ); ?></span>
			</div>
		</div>
	</footer>
	<?php
}
