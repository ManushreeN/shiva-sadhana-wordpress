<?php
/**
 * Template Name: Shiva Sadhana - Shraddha Kriya
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Sacred Ancestral Rituals', 'shiva-sadhana-child' ),
	get_the_title(),
	__( 'Authentic Vedic Shraddha Kriya arrangements performed with reverence and clear service pricing.', 'shiva-sadhana-child' )
);
?>

<main id="primary" role="main">
	<section class="ss-section ss-section-white">
		<div class="ss-container ss-container-narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				$content = trim( get_the_content() );
				if ( '' !== $content ) {
					the_content();
				} else {
					?>
					<div class="ss-info-notice">
						<strong><?php esc_html_e( 'Shraddha Kriya Overview (Placeholder):', 'shiva-sadhana-child' ); ?></strong>
						<?php esc_html_e( 'Existing Shiva Sadhana Shraddha Kriya guidance and ritual background copy can be added directly in the WordPress page editor when source content is supplied.', 'shiva-sadhana-child' ); ?>
					</div>
					<?php
				}
			endwhile;
			?>
		</div>
	</section>

	<section class="ss-section">
		<div class="ss-container">
			<?php echo do_shortcode( '[ss_shraddha_kriya_form]' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();
