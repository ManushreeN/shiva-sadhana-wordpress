<?php
/**
 * Category / Tag Archive Template — Shares Articles Grid Layout
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Articles Archive', 'shiva-sadhana-child' ),
	get_the_archive_title(),
	wp_strip_all_tags( get_the_archive_description() )
);
?>

<main id="primary" role="main">
	<section class="ss-section">
		<div class="ss-container">
			<?php if ( have_posts() ) : ?>
				<div class="ss-grid ss-grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'ss-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="ss-card-media">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'ss-card', array( 'loading' => 'lazy' ) );
								} else {
									ss_render_placeholder_visual( get_the_title() );
								}
								?>
							</a>
							<div class="ss-card-body">
								<div class="ss-card-meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								</div>
								<h2 class="ss-card-title">
									<a href="<?php the_permalink(); ?>" style="color:inherit;"><?php the_title(); ?></a>
								</h2>
								<p class="ss-article-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
								<div class="ss-card-footer">
									<a href="<?php the_permalink(); ?>" class="ss-btn ss-btn-outline ss-btn-sm">
										<?php esc_html_e( 'Read More', 'shiva-sadhana-child' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<nav class="ss-pagination">
					<?php echo wp_kses_post( paginate_links() ); ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
