<?php
/**
 * Main Index / Blog Archive Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<header class="page-header container">
		<span class="section-kicker"><?php esc_html_e( 'Archive', 'siam-portfolio' ); ?></span>
		<h1 class="hero-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} elseif ( is_search() ) {
				/* translators: %s: search query */
				printf( esc_html__( 'Search: %s', 'siam-portfolio' ), esc_html( get_search_query() ) );
			} else {
				esc_html_e( 'Articles & Notes', 'siam-portfolio' );
			}
			?>
		</h1>
	</header>

	<section class="section container">
		<?php if ( have_posts() ) : ?>
			<div class="bento-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="card-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></div>
						<?php endif; ?>
						<div class="card-tag"><?php echo esc_html( get_the_date() ); ?></div>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
						<a href="<?php the_permalink(); ?>" class="card-link"><?php esc_html_e( 'Read More ↗', 'siam-portfolio' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'No posts found.', 'siam-portfolio' ); ?></p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
