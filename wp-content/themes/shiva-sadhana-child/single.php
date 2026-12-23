<?php
/**
 * Individual Article Template
 *
 * @package ShivaSadhanaChild
 */

get_header();

$articles_url = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/articles/' );
?>

<main id="primary" role="main">
	<section class="ss-section">
		<div class="ss-container ss-container-narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				$cats = get_the_category();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'ss-single-article' ); ?>>
					<div style="margin-bottom:20px;">
						<a href="<?php echo esc_url( $articles_url ); ?>" style="font-size:0.88rem;font-weight:500;">
							&larr; <?php esc_html_e( 'Back to Articles', 'shiva-sadhana-child' ); ?>
						</a>
					</div>

					<div class="ss-card-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php if ( ! empty( $cats ) ) : ?>
							&middot; <?php echo esc_html( $cats[0]->name ); ?>
						<?php endif; ?>
					</div>

					<h1 class="ss-page-title" style="font-size:clamp(1.8rem,3.5vw,2.5rem);margin-bottom:20px;"><?php the_title(); ?></h1>

					<?php if ( has_post_thumbnail() ) : ?>
						<div class="ss-single-featured">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>

					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</section>
</main>

<?php
get_footer();
