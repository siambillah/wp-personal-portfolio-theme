<?php
/**
 * Single Portfolio Project Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<?php
	while ( have_posts() ) :
		the_post();
		$tag   = get_post_meta( get_the_ID(), '_siam_project_tag', true );
		$url   = get_post_meta( get_the_ID(), '_siam_project_url', true );
		$stack = get_post_meta( get_the_ID(), '_siam_project_stack', true );
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="page-header container">
				<?php if ( $tag ) : ?>
					<span class="section-kicker"><?php echo esc_html( $tag ); ?></span>
				<?php endif; ?>
				<h1 class="hero-title"><?php the_title(); ?></h1>
				<?php if ( $stack ) : ?>
					<p class="muted"><?php echo esc_html__( 'Stack:', 'siam-portfolio' ) . ' ' . esc_html( $stack ); ?></p>
				<?php endif; ?>
				<?php if ( $url ) : ?>
					<p style="margin-top: 1rem;">
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
							<?php esc_html_e( 'Visit Live Project ↗', 'siam-portfolio' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</header>

			<div class="entry-content container">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="card-thumb" style="margin-bottom: 1.5rem;"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
