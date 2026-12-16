<?php
/**
 * Template Name: Printable A4 CV
 *
 * Dedicated page template focused on printing/saving the 1-page A4 CV.
 *
 * @package Siam_Minimal_Portfolio
 */

get_header();
?>
<main id="main-content">
	<section class="hero container">
		<span class="section-kicker"><?php esc_html_e( 'Curriculum Vitae', 'siam-portfolio' ); ?></span>
		<h1 class="hero-title"><?php the_title(); ?></h1>
		<p class="hero-bio">
			<?php esc_html_e( 'Click the button below (or press Ctrl+P / Cmd+P) to print or save a clean, ATS-friendly 1-page A4 PDF version of the CV.', 'siam-portfolio' ); ?>
		</p>
		<div class="hero-cta">
			<button type="button" class="btn btn-primary print-trigger">
				<span><?php esc_html_e( 'Print / Save A4 PDF', 'siam-portfolio' ); ?></span>
			</button>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-secondary">
				<?php esc_html_e( 'Back to Portfolio', 'siam-portfolio' ); ?>
			</a>
		</div>
	</section>
</main>
<?php
get_footer();
