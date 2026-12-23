<?php
/**
 * Template Name: Shiva Sadhana - Accommodation
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Peaceful Stay in Sacred Surroundings', 'shiva-sadhana-child' ),
	__( 'Shiva Sadhana Guest House', 'shiva-sadhana-child' ),
	__( 'Four serene room categories designed for pilgrims, seekers, and families.', 'shiva-sadhana-child' )
);

$rooms = get_posts(
	array(
		'post_type'   => 'ss_room_category',
		'post_status' => 'publish',
		'numberposts' => 8,
		'orderby'     => 'menu_order',
		'order'       => 'ASC',
	)
);
?>

<main id="primary" role="main">
	<section class="ss-section ss-section-white">
		<div class="ss-container">
			<div class="ss-section-header">
				<span class="ss-eyebrow"><?php esc_html_e( 'Room Categories', 'shiva-sadhana-child' ); ?></span>
				<h2><?php esc_html_e( 'Explore Our Four Guest House Room Categories', 'shiva-sadhana-child' ); ?></h2>
				<div class="ss-divider"></div>
			</div>

			<div class="ss-grid ss-grid-2">
				<?php if ( ! empty( $rooms ) ) : ?>
					<?php foreach ( $rooms as $room ) : ?>
						<?php
						$price_label = get_post_meta( $room->ID, '_ss_room_price_label', true );
						$facilities  = get_post_meta( $room->ID, '_ss_room_facilities', true );
						$fac_lines   = array_filter( array_map( 'trim', explode( "\n", (string) $facilities ) ) );
						?>
						<article class="ss-card">
							<div class="ss-card-media">
								<?php
								if ( has_post_thumbnail( $room->ID ) ) {
									echo get_the_post_thumbnail( $room->ID, 'ss-card', array( 'loading' => 'lazy' ) );
								} else {
									ss_render_placeholder_visual( $room->post_title );
								}
								?>
							</div>
							<div class="ss-card-body">
								<h3 class="ss-card-title"><?php echo esc_html( $room->post_title ); ?></h3>
								<span class="ss-price-tag">
									<?php echo esc_html( $price_label ? $price_label : __( 'Price on Request (Pending Client Rate)', 'shiva-sadhana-child' ) ); ?>
								</span>

								<?php if ( trim( $room->post_content ) !== '' ) : ?>
									<div class="ss-article-excerpt"><?php echo wp_kses_post( wpautop( $room->post_content ) ); ?></div>
								<?php endif; ?>

								<?php if ( ! empty( $fac_lines ) ) : ?>
									<ul class="ss-facility-list">
										<?php foreach ( $fac_lines as $fac ) : ?>
											<li><?php echo esc_html( $fac ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="ss-card-footer">
									<a href="#ss-accommodation-booking-section" class="ss-btn ss-btn-primary ss-btn-sm" data-ss-select-target="#ss-room-select" data-ss-select-value="<?php echo esc_attr( $room->post_title ); ?>">
										<?php esc_html_e( 'Book Now', 'shiva-sadhana-child' ); ?>
									</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section id="ss-accommodation-booking-section" class="ss-section">
		<div class="ss-container ss-container-narrow">
			<?php echo do_shortcode( '[ss_accommodation_booking_form]' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();
