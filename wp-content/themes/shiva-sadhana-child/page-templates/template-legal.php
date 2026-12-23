<?php
/**
 * Template Name: Shiva Sadhana - Policy / Legal Page
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Shiva Sadhana Policies', 'shiva-sadhana-child' ),
	get_the_title()
);
?>

<main id="primary" role="main">
	<section class="ss-section">
		<div class="ss-container ss-container-narrow">
			<div class="ss-single-article">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
