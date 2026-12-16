<?php
/**
 * Single Blog Post Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="page-header container">
				<div class="entry-meta">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<span>&middot;</span>
					<span><?php the_category( ', ' ); ?></span>
				</div>
				<h1 class="hero-title"><?php the_title(); ?></h1>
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
