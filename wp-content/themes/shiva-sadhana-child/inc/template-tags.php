<?php
/**
 * Shiva Sadhana — Reusable Template Helpers & Placeholder Renderers
 *
 * @package ShivaSadhanaChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render consistent page hero header.
 *
 * @param string $eyebrow  Small uppercase label.
 * @param string $title    Main page H1.
 * @param string $subtitle Optional subtitle paragraph.
 */
function ss_render_page_hero( $eyebrow, $title, $subtitle = '' ) {
	?>
	<section class="ss-page-hero">
		<div class="ss-container">
			<?php if ( $eyebrow ) : ?>
				<span class="ss-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h1 class="ss-page-title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<p class="ss-page-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
			<div class="ss-divider" aria-hidden="true"></div>
		</div>
	</section>
	<?php
}

/**
 * Render a tasteful temporary image placeholder clearly labeled for client Google Drive asset replacement.
 *
 * @param string $label Descriptive placeholder label.
 */
function ss_render_placeholder_visual( $label = 'Client Drive Image Placeholder' ) {
	?>
	<div class="ss-placeholder-frame" role="img" aria-label="<?php echo esc_attr( $label ); ?>">
		<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
			<circle cx="12" cy="12" r="9"></circle>
			<path d="M12 6v6l4 2"></path>
			<path d="M8.5 16.5c1.2-1 2.2-1.5 3.5-1.5s2.3.5 3.5 1.5"></path>
		</svg>
		<span class="ss-placeholder-label"><?php echo esc_html( $label ); ?></span>
		<span class="ss-placeholder-tag"><?php esc_html_e( 'Replace with Client Drive Asset', 'shiva-sadhana-child' ); ?></span>
	</div>
	<?php
}

/**
 * Render clean inline SVG social icons.
 *
 * @param string $network instagram|facebook|youtube.
 * @return string
 */
function ss_get_social_svg( $network ) {
	switch ( $network ) {
		case 'instagram':
			return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>';
		case 'facebook':
			return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>';
		case 'youtube':
			return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>';
	}
	return '';
}
