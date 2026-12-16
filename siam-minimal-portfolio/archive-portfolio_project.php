<?php
/**
 * Portfolio Projects Archive Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<header class="page-header container">
		<span class="section-kicker"><?php esc_html_e( 'Portfolio', 'siam-portfolio' ); ?></span>
		<h1 class="hero-title"><?php post_type_archive_title(); ?></h1>
	</header>

	<section class="section container">
		<?php if ( have_posts() ) : ?>
			<div class="bento-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$tag = get_post_meta( get_the_ID(), '_siam_project_tag', true );
					$url = get_post_meta( get_the_ID(), '_siam_project_url', true );
					?>
					<article class="card">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="card-thumb"><?php the_post_thumbnail( 'medium_large' ); ?></div>
						<?php endif; ?>
						<?php if ( $tag ) : ?>
							<div class="card-tag"><?php echo esc_html( $tag ); ?></div>
						<?php endif; ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a href="<?php echo esc_url( $url ? $url : get_permalink() ); ?>" <?php echo $url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="card-link">
							<?php echo $url ? esc_html__( 'View Live ↗', 'siam-portfolio' ) : esc_html__( 'Read Case Study ↗', 'siam-portfolio' ); ?>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p class="muted"><?php esc_html_e( 'No portfolio projects published yet.', 'siam-portfolio' ); ?></p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
