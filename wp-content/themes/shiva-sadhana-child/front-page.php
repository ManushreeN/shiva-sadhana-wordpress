<?php
/**
 * Home Page Template — Intentionally Blank per Client Instruction
 * Maintains Global Header (with Promo Bar) and Global Footer.
 *
 * @package ShivaSadhanaChild
 */

get_header();
?>
<main id="primary" class="ss-home-blank-canvas" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		$content = trim( get_the_content() );
		if ( '' !== $content ) {
			echo '<div class="ss-container ss-section">';
			the_content();
			echo '</div>';
		} elseif ( current_user_can( 'manage_options' ) ) {
			?>
			<div class="ss-container">
				<div class="ss-admin-blank-notice">
					<strong><?php esc_html_e( 'Home Page — Intentionally Blank', 'shiva-sadhana-child' ); ?></strong>
					<p style="margin:8px 0 0;">
						<?php esc_html_e( 'Per client specification, the Home page content area remains blank for now while retaining the global header and footer. Visible to administrators only.', 'shiva-sadhana-child' ); ?>
					</p>
				</div>
			</div>
			<?php
		}
	endwhile;
	?>
</main>
<?php
get_footer();
