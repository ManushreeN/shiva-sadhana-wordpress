<?php
/**
 * Articles Index Template (WordPress Posts Page)
 *
 * @package ShivaSadhanaChild
 */

get_header();

ss_render_page_hero(
	__( 'Wisdom, Reflections & Stories', 'shiva-sadhana-child' ),
	__( 'Articles', 'shiva-sadhana-child' ),
	__( 'Insights on spiritual practice, sacred travel, Vedic traditions, and mindful living.', 'shiva-sadhana-child' )
);

$categories = get_categories( array( 'hide_empty' => true ) );
?>

<main id="primary" role="main">
	<section class="ss-section">
		<div class="ss-container">
			<?php if ( ! empty( $categories ) ) : ?>
				<div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-bottom:36px;">
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/articles/' ) ); ?>" class="ss-btn ss-btn-sm <?php echo is_home() ? 'ss-btn-primary' : 'ss-btn-outline'; ?>">
						<?php esc_html_e( 'All Articles', 'shiva-sadhana-child' ); ?>
					</a>
					<?php foreach ( $categories as $cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="ss-btn ss-btn-sm <?php echo is_category( $cat->term_id ) ? 'ss-btn-primary' : 'ss-btn-outline'; ?>">
							<?php echo esc_html( $cat->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="ss-grid ss-grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						$post_cats = get_the_category();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'ss-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="ss-card-media" aria-label="<?php the_title_attribute(); ?>">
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
									<?php if ( ! empty( $post_cats ) ) : ?>
										&middot; <?php echo esc_html( $post_cats[0]->name ); ?>
									<?php endif; ?>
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

				<nav class="ss-pagination" aria-label="<?php esc_attr_e( 'Articles Pagination', 'shiva-sadhana-child' ); ?>">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'prev_text' => '&larr; ' . __( 'Previous', 'shiva-sadhana-child' ),
								'next_text' => __( 'Next', 'shiva-sadhana-child' ) . ' &rarr;',
							)
						)
					);
					?>
				</nav>
			<?php else : ?>
				<div class="ss-form-card" style="text-align:center;">
					<h2><?php esc_html_e( 'Articles Coming Soon', 'shiva-sadhana-child' ); ?></h2>
					<p style="color:var(--ss-muted);"><?php esc_html_e( 'Articles added in WordPress Posts will appear here automatically.', 'shiva-sadhana-child' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
