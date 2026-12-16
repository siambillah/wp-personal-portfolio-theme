<?php
/**
 * 404 Not Found Template
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<section class="hero container">
		<span class="section-kicker">404</span>
		<h1 class="hero-title"><?php esc_html_e( 'Page Not Found', 'siam-portfolio' ); ?></h1>
		<p class="hero-bio"><?php esc_html_e( 'The page you are looking for might have been moved or deleted.', 'siam-portfolio' ); ?></p>
		<div class="hero-cta">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Return Home', 'siam-portfolio' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
