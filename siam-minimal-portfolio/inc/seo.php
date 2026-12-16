<?php
/**
 * Built-in SEO System: Meta Tags, Open Graph, Twitter Cards, Schema.org JSON-LD,
 * Google Search Console Verification & GA4.
 * Automatically defers to Yoast SEO or Rank Math if active.
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect if a third-party SEO plugin is active to avoid duplicate tags.
 */
function siam_portfolio_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Register per-post/page/project SEO Meta Box.
 */
function siam_portfolio_add_seo_metabox() {
	if ( siam_portfolio_has_seo_plugin() ) {
		return;
	}

	$screens = array( 'post', 'page', 'portfolio_project' );
	foreach ( $screens as $screen ) {
		add_meta_box(
			'siam_seo_metabox',
			__( 'SEO Settings (Search & Social Preview)', 'siam-portfolio' ),
			'siam_portfolio_render_seo_metabox',
			$screen,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'siam_portfolio_add_seo_metabox' );

/**
 * Render SEO Meta Box HTML.
 */
function siam_portfolio_render_seo_metabox( $post ) {
	wp_nonce_field( 'siam_seo_save', 'siam_seo_nonce' );

	$seo_title = get_post_meta( $post->ID, '_siam_seo_title', true );
	$seo_desc  = get_post_meta( $post->ID, '_siam_seo_desc', true );
	$seo_kw    = get_post_meta( $post->ID, '_siam_seo_keyword', true );
	$noindex   = get_post_meta( $post->ID, '_siam_seo_noindex', true );
	?>
	<p>
		<label for="siam_seo_title"><strong><?php esc_html_e( 'SEO Title (Recommended: 50–60 chars)', 'siam-portfolio' ); ?></strong></label><br>
		<input type="text" id="siam_seo_title" name="siam_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="widefat" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>" />
	</p>
	<p>
		<label for="siam_seo_desc"><strong><?php esc_html_e( 'Meta Description (Recommended: 140–160 chars)', 'siam-portfolio' ); ?></strong></label><br>
		<textarea id="siam_seo_desc" name="siam_seo_desc" rows="3" class="widefat" placeholder="<?php esc_attr_e( 'Concise summary for Google search results...', 'siam-portfolio' ); ?>"><?php echo esc_textarea( $seo_desc ); ?></textarea>
	</p>
	<p>
		<label for="siam_seo_keyword"><strong><?php esc_html_e( 'Focus Keyword (Internal Reference)', 'siam-portfolio' ); ?></strong></label><br>
		<input type="text" id="siam_seo_keyword" name="siam_seo_keyword" value="<?php echo esc_attr( $seo_kw ); ?>" class="widefat" />
	</p>
	<p>
		<label>
			<input type="checkbox" name="siam_seo_noindex" value="1" <?php checked( $noindex, '1' ); ?> />
			<?php esc_html_e( 'Discourage search engines from indexing this page (noindex)', 'siam-portfolio' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Save SEO Meta Box values.
 */
function siam_portfolio_save_seo_metabox( $post_id ) {
	if ( ! isset( $_POST['siam_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['siam_seo_nonce'] ) ), 'siam_seo_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['siam_seo_title'] ) ) {
		update_post_meta( $post_id, '_siam_seo_title', sanitize_text_field( wp_unslash( $_POST['siam_seo_title'] ) ) );
	}
	if ( isset( $_POST['siam_seo_desc'] ) ) {
		update_post_meta( $post_id, '_siam_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['siam_seo_desc'] ) ) );
	}
	if ( isset( $_POST['siam_seo_keyword'] ) ) {
		update_post_meta( $post_id, '_siam_seo_keyword', sanitize_text_field( wp_unslash( $_POST['siam_seo_keyword'] ) ) );
	}

	$noindex = isset( $_POST['siam_seo_noindex'] ) ? '1' : '';
	update_post_meta( $post_id, '_siam_seo_noindex', $noindex );
}
add_action( 'save_post', 'siam_portfolio_save_seo_metabox' );

/**
 * Filter document title if custom SEO title is set.
 */
function siam_portfolio_filter_title( $title ) {
	if ( siam_portfolio_has_seo_plugin() ) {
		return $title;
	}

	if ( is_front_page() ) {
		$home_title = siam_portfolio_opt( 'siam_seo_home_title', '' );
		if ( ! empty( $home_title ) ) {
			return $home_title;
		}
	} elseif ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), '_siam_seo_title', true );
		if ( ! empty( $custom ) ) {
			return $custom;
		}
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'siam_portfolio_filter_title', 20 );

/**
 * Output SEO meta tags, Open Graph, Twitter Cards, and Schema.org JSON-LD.
 */
function siam_portfolio_output_seo_head() {
	// Google Search Console verification (always output if configured).
	$gsc = trim( siam_portfolio_opt( 'siam_seo_gsc_code', '' ) );
	if ( ! empty( $gsc ) ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '" />' . "\n";
	}

	// Optional Google Analytics 4.
	$ga4 = trim( siam_portfolio_opt( 'siam_seo_ga4_id', '' ) );
	if ( ! empty( $ga4 ) && ! is_user_logged_in() ) {
		?>
		<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4 ); ?>"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', '<?php echo esc_js( $ga4 ); ?>');
		</script>
		<?php
	}

	if ( siam_portfolio_has_seo_plugin() ) {
		return;
	}

	$name        = siam_portfolio_opt( 'siam_full_name', 'Md. Siam Billah Forkan' );
	$role        = siam_portfolio_opt( 'siam_role', 'Executive (Brand & Digital Marketing) · IT Specialist · Web Developer' );
	$site_name   = get_bloginfo( 'name' );
	$default_img = siam_portfolio_opt( 'siam_seo_og_image', '' );

	$title       = wp_get_document_title();
	$description = siam_portfolio_opt( 'siam_seo_home_desc', 'Personal portfolio and curriculum vitae of Md. Siam Billah Forkan — Brand & Digital Marketing, SEO, WordPress & Web Development, and IT Support.' );
	$canonical   = home_url( '/' );
	$og_type     = 'website';
	$og_image    = $default_img;

	if ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$canonical = get_permalink( $post_id );
		$og_type   = is_front_page() ? 'website' : 'article';

		$custom_desc = get_post_meta( $post_id, '_siam_seo_desc', true );
		if ( ! empty( $custom_desc ) ) {
			$description = $custom_desc;
		} elseif ( ! is_front_page() && has_excerpt( $post_id ) ) {
			$description = wp_strip_all_tags( get_the_excerpt( $post_id ) );
		} elseif ( ! is_front_page() ) {
			$content_excerpt = wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 28, '...' );
			if ( ! empty( $content_excerpt ) ) {
				$description = $content_excerpt;
			}
		}

		if ( has_post_thumbnail( $post_id ) ) {
			$og_image = get_the_post_thumbnail_url( $post_id, 'large' );
		}

		if ( '1' === get_post_meta( $post_id, '_siam_seo_noindex', true ) ) {
			echo '<meta name="robots" content="noindex, nofollow" />' . "\n";
		}
	} elseif ( is_post_type_archive() ) {
		$canonical = get_post_type_archive_link( get_post_type() );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term      = get_queried_object();
		$canonical = get_term_link( $term );
		if ( ! empty( $term->description ) ) {
			$description = wp_strip_all_tags( $term->description );
		}
	}

	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow" />' . "\n";
	}

	?>
	<meta name="description" content="<?php echo esc_attr( wp_trim_words( $description, 32, '' ) ); ?>" />
	<?php if ( ! is_wp_error( $canonical ) && ! empty( $canonical ) ) : ?>
	<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>" />
	<?php endif; ?>
	<meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>" />
	<meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>" />
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>" />
	<?php if ( ! is_wp_error( $canonical ) && ! empty( $canonical ) ) : ?>
	<meta property="og:url" content="<?php echo esc_url( $canonical ); ?>" />
	<?php endif; ?>
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>" />
	<?php if ( ! empty( $og_image ) ) : ?>
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
	<?php endif; ?>
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>" />
	<?php if ( ! empty( $og_image ) ) : ?>
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>" />
	<?php endif; ?>
	<?php

	// Schema.org JSON-LD Structured Data.
	$same_as = array_values(
		array_filter(
			array(
				siam_portfolio_opt( 'siam_linkedin', 'https://linkedin.com/in/siambillah' ),
				siam_portfolio_opt( 'siam_github', 'https://github.com/siambillah' ),
				siam_portfolio_opt( 'siam_fiverr', 'https://www.fiverr.com/users/siambillahf' ),
				siam_portfolio_opt( 'siam_company_url', 'https://techmationbd.com' ),
			)
		)
	);

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Person',
				'@id'         => home_url( '/#person' ),
				'name'        => $name,
				'jobTitle'    => $role,
				'url'         => home_url( '/' ),
				'email'       => 'mailto:' . siam_portfolio_opt( 'siam_email', 'siambillahf@gmail.com' ),
				'sameAs'      => $same_as,
			),
			array(
				'@type'     => 'WebSite',
				'@id'       => home_url( '/#website' ),
				'url'       => home_url( '/' ),
				'name'      => $site_name ? $site_name : $name,
				'publisher' => array( '@id' => home_url( '/#person' ) ),
			),
		),
	);

	if ( is_singular( 'post' ) ) {
		$schema['@graph'][] = array(
			'@type'         => 'BlogPosting',
			'headline'      => get_the_title(),
			'datePublished' => get_the_date( DATE_W3C ),
			'dateModified'  => get_the_modified_date( DATE_W3C ),
			'author'        => array( '@id' => home_url( '/#person' ) ),
			'url'           => get_permalink(),
		);
	} elseif ( is_singular( 'portfolio_project' ) ) {
		$schema['@graph'][] = array(
			'@type'  => 'CreativeWork',
			'name'   => get_the_title(),
			'author' => array( '@id' => home_url( '/#person' ) ),
			'url'    => get_permalink(),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'siam_portfolio_output_seo_head', 2 );
