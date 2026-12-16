<?php
/**
 * Theme Header
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$monogram = siam_portfolio_opt( 'siam_monogram', 'SB' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="web-portfolio">
	<a class="screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to content', 'siam-portfolio' ); ?></a>

	<header class="site-header">
		<div class="container header-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="brand-mark"><?php echo esc_html( $monogram ); ?></span>
				<?php endif; ?>
				<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
			</a>

			<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'siam-portfolio' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/#experience' ) ); ?>"><?php esc_html_e( 'Experience', 'siam-portfolio' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Work', 'siam-portfolio' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#skills' ) ); ?>"><?php esc_html_e( 'Skills', 'siam-portfolio' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#education' ) ); ?>"><?php esc_html_e( 'Education', 'siam-portfolio' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'siam-portfolio' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<div class="header-actions">
				<button type="button" id="themeToggle" class="icon-btn" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'siam-portfolio' ); ?>">
					<svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
					<svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
				</button>
				<button type="button" class="btn btn-primary btn-sm print-trigger">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
					<span><?php esc_html_e( 'Print A4 CV', 'siam-portfolio' ); ?></span>
				</button>
				<button type="button" id="mobileMenuBtn" class="icon-btn mobile-menu-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'siam-portfolio' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
				</button>
			</div>
		</div>

		<div id="mobileNavDrawer" class="mobile-nav-drawer">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/#experience' ) ); ?>"><?php esc_html_e( 'Experience', 'siam-portfolio' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Work', 'siam-portfolio' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#skills' ) ); ?>"><?php esc_html_e( 'Skills', 'siam-portfolio' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#education' ) ); ?>"><?php esc_html_e( 'Education', 'siam-portfolio' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'siam-portfolio' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</div>
	</header>
