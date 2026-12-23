<?php
/**
 * Template Name: Shiva Sadhana - Travel
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Sacred Journeys & Pilgrimages', 'shiva-sadhana-child' ),
	get_the_title(),
	__( 'Curated spiritual travel beginning with Varanasi and extending to international destinations.', 'shiva-sadhana-child' )
);

$varanasi_packages = get_posts(
	array(
		'post_type'   => 'ss_travel_package',
		'post_status' => 'publish',
		'numberposts' => 3,
		'meta_key'    => '_ss_travel_scope',
		'meta_value'  => 'varanasi',
		'orderby'     => 'menu_order',
		'order'       => 'ASC',
	)
);

$international_packages = get_posts(
	array(
		'post_type'   => 'ss_travel_package',
		'post_status' => 'publish',
		'numberposts' => 12,
		'meta_key'    => '_ss_travel_scope',
		'meta_value'  => 'international',
		'orderby'     => 'menu_order',
		'order'       => 'ASC',
	)
);
?>

<main id="primary" role="main">
	<!-- Varanasi Highlight Section (First) -->
	<section class="ss-section ss-section-white">
		<div class="ss-container">
			<div class="ss-section-header">
				<span class="ss-eyebrow"><?php esc_html_e( 'Featured Pilgrimage', 'shiva-sadhana-child' ); ?></span>
				<h2><?php esc_html_e( 'Varanasi Sacred Journey', 'shiva-sadhana-child' ); ?></h2>
				<div class="ss-divider"></div>
			</div>

			<?php
			$varanasi = ! empty( $varanasi_packages ) ? $varanasi_packages[0] : null;
			$v_price  = $varanasi ? get_post_meta( $varanasi->ID, '_ss_travel_price_label', true ) : '';
			?>
			<div class="ss-feature-split">
				<div class="ss-feature-media">
					<?php
					if ( $varanasi && has_post_thumbnail( $varanasi->ID ) ) {
						echo get_the_post_thumbnail( $varanasi->ID, 'ss-feature', array( 'loading' => 'lazy' ) );
					} else {
						ss_render_placeholder_visual( __( 'Varanasi Ghats & Temple Visual', 'shiva-sadhana-child' ) );
					}
					?>
				</div>
				<div class="ss-feature-content">
					<span class="ss-eyebrow"><?php esc_html_e( 'Kashi • India', 'shiva-sadhana-child' ); ?></span>
					<h2><?php echo esc_html( $varanasi ? $varanasi->post_title : __( 'Varanasi Spiritual Retreat & Pilgrimage', 'shiva-sadhana-child' ) ); ?></h2>
					<div>
						<?php
						if ( $varanasi && trim( $varanasi->post_content ) !== '' ) {
							echo wp_kses_post( wpautop( $varanasi->post_content ) );
						} else {
							echo '<p>' . esc_html__( 'Detailed Varanasi itinerary, sacred ghat experiences, and spiritual guidance information will appear here once client source copy is provided.', 'shiva-sadhana-child' ) . '</p>';
						}
						?>
					</div>
					<div class="ss-info-notice">
						<strong><?php esc_html_e( 'Package Pricing:', 'shiva-sadhana-child' ); ?></strong>
						<?php echo esc_html( $v_price ? $v_price : __( 'Available upon enquiry (awaiting client rate confirmation).', 'shiva-sadhana-child' ) ); ?>
					</div>
					<a href="#ss-travel-enquiry-section" class="ss-btn ss-btn-primary" data-ss-select-target="#ss-travel-package-select" data-ss-select-value="Varanasi Sacred Journey">
						<?php esc_html_e( 'Enquire About Varanasi Trip', 'shiva-sadhana-child' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- International Travel Packages Section -->
	<section class="ss-section">
		<div class="ss-container">
			<div class="ss-section-header">
				<span class="ss-eyebrow"><?php esc_html_e( 'Global Spiritual Journeys', 'shiva-sadhana-child' ); ?></span>
				<h2><?php esc_html_e( 'International Travel Packages', 'shiva-sadhana-child' ); ?></h2>
				<p><?php esc_html_e( 'Each international package displays its country heading, imagery, travel information, and an enquiry link.', 'shiva-sadhana-child' ); ?></p>
				<div class="ss-divider"></div>
			</div>

			<div class="ss-grid ss-grid-3">
				<?php if ( ! empty( $international_packages ) ) : ?>
					<?php foreach ( $international_packages as $pkg ) : ?>
						<?php
						$country = get_post_meta( $pkg->ID, '_ss_travel_country', true ) ?: $pkg->post_title;
						$price   = get_post_meta( $pkg->ID, '_ss_travel_price_label', true );
						?>
						<article class="ss-card">
							<div class="ss-card-media">
								<?php
								if ( has_post_thumbnail( $pkg->ID ) ) {
									echo get_the_post_thumbnail( $pkg->ID, 'ss-card', array( 'loading' => 'lazy' ) );
								} else {
									ss_render_placeholder_visual( $country );
								}
								?>
							</div>
							<div class="ss-card-body">
								<h3 class="ss-card-title"><?php echo esc_html( $country ); ?></h3>
								<?php if ( $price ) : ?>
									<span class="ss-price-tag"><?php echo esc_html( $price ); ?></span>
								<?php endif; ?>
								<div class="ss-article-excerpt">
									<?php
									if ( trim( $pkg->post_content ) !== '' ) {
										echo wp_kses_post( wpautop( $pkg->post_content ) );
									} else {
										echo '<p>' . esc_html__( 'Travel package details awaiting client itinerary and destination confirmation.', 'shiva-sadhana-child' ) . '</p>';
									}
									?>
								</div>
								<div class="ss-card-footer">
									<a href="#ss-travel-enquiry-section" class="ss-btn ss-btn-outline ss-btn-sm" data-ss-select-target="#ss-travel-package-select" data-ss-select-value="<?php echo esc_attr( $country ); ?>">
										<?php esc_html_e( 'Enquire Now', 'shiva-sadhana-child' ); ?>
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Travel Enquiry Form -->
	<section id="ss-travel-enquiry-section" class="ss-section ss-section-alt">
		<div class="ss-container ss-container-narrow">
			<?php echo do_shortcode( '[ss_travel_enquiry_form]' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();
