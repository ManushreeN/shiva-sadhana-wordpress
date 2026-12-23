<?php
/**
 * Template Name: Shiva Sadhana - Sadhana Squad
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Creators, Storytellers & Seekers', 'shiva-sadhana-child' ),
	get_the_title(),
	__( 'Join the Sadhana Squad to share authentic spiritual travel, wellness, and mindful culture.', 'shiva-sadhana-child' )
);
?>

<main id="primary" role="main">
	<section class="ss-section ss-section-white">
		<div class="ss-container ss-container-narrow" style="text-align:center;">
			<?php
			while ( have_posts() ) :
				the_post();
				$content = trim( get_the_content() );
				if ( '' !== $content ) {
					the_content();
				} else {
					?>
					<h2><?php esc_html_e( 'Collaborate With Shiva Sadhana', 'shiva-sadhana-child' ); ?></h2>
					<p style="color:var(--ss-muted);max-width:680px;margin:0 auto 24px;">
						<?php esc_html_e( 'Existing Sadhana Squad narrative and partnership highlights will appear here once client source content is provided. Creators across travel, spirituality, food, wellness, and lifestyle are welcome to apply below.', 'shiva-sadhana-child' ); ?>
					</p>
					<?php
				}
			endwhile;
			?>
			<a href="#ss-squad-form-section" class="ss-btn ss-btn-primary">
				<?php esc_html_e( 'Join the Sadhana Squad', 'shiva-sadhana-child' ); ?>
			</a>
		</div>
	</section>

	<section id="ss-squad-form-section" class="ss-section">
		<div class="ss-container ss-container-narrow">
			<?php echo do_shortcode( '[ss_sadhana_squad_form]' ); ?>
		</div>
	</section>
</main>

<?php
get_footer();
