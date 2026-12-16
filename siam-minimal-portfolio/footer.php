<?php
/**
 * Theme Footer
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$full_name = siam_portfolio_opt( 'siam_full_name', 'Md. Siam Billah Forkan' );
?>
	<footer class="site-footer container">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $full_name ); ?>. <?php esc_html_e( 'Built for web & A4 print.', 'siam-portfolio' ); ?></p>
		<button type="button" class="footer-print print-trigger"><?php esc_html_e( 'Print A4 CV ↗', 'siam-portfolio' ); ?></button>
	</footer>
</div><!-- .web-portfolio -->

<?php get_template_part( 'template-parts/print-cv' ); ?>
<?php wp_footer(); ?>
</body>
</html>
