<?php
/**
 * Template Name: Shiva Sadhana - Meditation Retreat Center
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Stillness, Contemplation & Renewal', 'shiva-sadhana-child' ),
	get_the_title(),
	__( 'A tranquil sanctuary dedicated to silence, meditation practice, and inner awakening.', 'shiva-sadhana-child' )
);
?>

<main id="primary" role="main">
	<section class="ss-section ss-section-white">
		<div class="ss-container">
			<div class="ss-feature-split">
				<div class="ss-feature-media">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'ss-feature', array( 'loading' => 'lazy' ) );
					} else {
						ss_render_placeholder_visual( __( 'Meditation Retreat Center Sanctuary Visual', 'shiva-sadhana-child' ) );
					}
					?>
				</div>
				<div class="ss-feature-content">
					<span class="ss-eyebrow"><?php esc_html_e( 'The Sanctuary', 'shiva-sadhana-child' ); ?></span>
					<h2><?php esc_html_e( 'Shiva Sadhana Meditation Retreat Center', 'shiva-sadhana-child' ); ?></h2>
					<?php
					while ( have_posts() ) :
						the_post();
						$content = trim( get_the_content() );
						if ( '' !== $content ) {
							the_content();
						} else {
							?>
							<p><?php esc_html_e( 'Official Shiva Sadhana Meditation Retreat Center descriptions, daily rhythm details, and teacher notes will be placed here once the client provides the source text and Google Drive photography.', 'shiva-sadhana-child' ); ?></p>
							<?php
						}
					endwhile;
					?>
					<div class="ss-info-notice">
						<?php esc_html_e( 'Retreat schedules and contribution details are shared directly upon enquiry.', 'shiva-sadhana-child' ); ?>
					</div>
					<a href="#ss-retreat-enquiry-section" class="ss-btn ss-btn-primary">
						<?php esc_html_e( 'Enquire About Retreats', 'shiva-sadhana-child' ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<section class="ss-section">
		<div class="ss-container">
			<div class="ss-section-header">
				<span class="ss-eyebrow"><?php esc_html_e( 'Sanctuary Spaces', 'shiva-sadhana-child' ); ?></span>
				<h2><?php esc_html_e( 'Quiet Spaces Designed for Inner Stillness', 'shiva-sadhana-child' ); ?></h2>
				<div class="ss-divider"></div>
			</div>
			<div class="ss-grid ss-grid-3">
				<article class="ss-card">
					<div class="ss-card-media"><?php ss_render_placeholder_visual( __( 'Meditation Hall Visual', 'shiva-sadhana-child' ) ); ?></div>
					<div class="ss-card-body">
						<h3 class="ss-card-title"><?php esc_html_e( 'Meditation Hall', 'shiva-sadhana-child' ); ?></h3>
						<p class="ss-article-excerpt"><?php esc_html_e( 'Placeholder section for official Meditation Hall information.', 'shiva-sadhana-child' ); ?></p>
					</div>
				</article>
				<article class="ss-card">
					<div class="ss-card-media"><?php ss_render_placeholder_visual( __( 'Contemplative Grounds Visual', 'shiva-sadhana-child' ) ); ?></div>
					<div class="ss-card-body">
						<h3 class="ss-card-title"><?php esc_html_e( 'Contemplative Grounds', 'shiva-sadhana-child' ); ?></h3>
						<p class="ss-article-excerpt"><?php esc_html_e( 'Placeholder section for official Retreat Grounds & nature details.', 'shiva-sadhana-child' ); ?></p>
					</div>
				</article>
				<article class="ss-card">
					<div class="ss-card-media"><?php ss_render_placeholder_visual( __( 'Satvik Dining Visual', 'shiva-sadhana-child' ) ); ?></div>
					<div class="ss-card-body">
						<h3 class="ss-card-title"><?php esc_html_e( 'Mindful Living & Nourishment', 'shiva-sadhana-child' ); ?></h3>
						<p class="ss-article-excerpt"><?php esc_html_e( 'Placeholder section for official Retreat Nourishment information.', 'shiva-sadhana-child' ); ?></p>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section id="ss-retreat-enquiry-section" class="ss-section ss-section-alt">
		<div class="ss-container ss-container-narrow">
			<?php echo do_shortcode( '[ss_retreat_enquiry_form]' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();
