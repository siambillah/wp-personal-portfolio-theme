<?php
/**
 * Custom Post Type: Portfolio Projects
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register portfolio_project CPT and project_category taxonomy.
 */
function siam_portfolio_register_cpt() {
	register_post_type(
		'portfolio_project',
		array(
			'labels'       => array(
				'name'          => __( 'Portfolio Projects', 'siam-portfolio' ),
				'singular_name' => __( 'Project', 'siam-portfolio' ),
				'add_new_item'  => __( 'Add New Project', 'siam-portfolio' ),
				'edit_item'     => __( 'Edit Project', 'siam-portfolio' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'projects' ),
			'menu_icon'    => 'dashicons-portfolio',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);

	register_taxonomy(
		'project_category',
		'portfolio_project',
		array(
			'labels'       => array(
				'name'          => __( 'Project Categories', 'siam-portfolio' ),
				'singular_name' => __( 'Project Category', 'siam-portfolio' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'rewrite'      => array( 'slug' => 'project-category' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'siam_portfolio_register_cpt' );

/**
 * Flush rewrite rules on theme switch.
 */
function siam_portfolio_rewrite_flush() {
	siam_portfolio_register_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'siam_portfolio_rewrite_flush' );

/**
 * Project details meta box.
 */
function siam_portfolio_project_metabox() {
	add_meta_box(
		'siam_project_details',
		__( 'Project Details', 'siam-portfolio' ),
		'siam_portfolio_render_project_metabox',
		'portfolio_project',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'siam_portfolio_project_metabox' );

/**
 * Render project details meta box.
 */
function siam_portfolio_render_project_metabox( $post ) {
	wp_nonce_field( 'siam_project_save', 'siam_project_nonce' );
	$url   = get_post_meta( $post->ID, '_siam_project_url', true );
	$tag   = get_post_meta( $post->ID, '_siam_project_tag', true );
	$stack = get_post_meta( $post->ID, '_siam_project_stack', true );
	?>
	<p>
		<label for="siam_project_tag"><strong><?php esc_html_e( 'Badge / Category Label', 'siam-portfolio' ); ?></strong></label><br>
		<input type="text" id="siam_project_tag" name="siam_project_tag" value="<?php echo esc_attr( $tag ); ?>" class="widefat" placeholder="e.g. Brand & SEO" />
	</p>
	<p>
		<label for="siam_project_url"><strong><?php esc_html_e( 'Live URL', 'siam-portfolio' ); ?></strong></label><br>
		<input type="url" id="siam_project_url" name="siam_project_url" value="<?php echo esc_attr( $url ); ?>" class="widefat" placeholder="https://..." />
	</p>
	<p>
		<label for="siam_project_stack"><strong><?php esc_html_e( 'Tools / Stack', 'siam-portfolio' ); ?></strong></label><br>
		<input type="text" id="siam_project_stack" name="siam_project_stack" value="<?php echo esc_attr( $stack ); ?>" class="widefat" placeholder="WordPress, SEO, HTML/CSS" />
	</p>
	<?php
}

/**
 * Save project details meta.
 */
function siam_portfolio_save_project_metabox( $post_id ) {
	if ( ! isset( $_POST['siam_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['siam_project_nonce'] ) ), 'siam_project_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['siam_project_tag'] ) ) {
		update_post_meta( $post_id, '_siam_project_tag', sanitize_text_field( wp_unslash( $_POST['siam_project_tag'] ) ) );
	}
	if ( isset( $_POST['siam_project_url'] ) ) {
		update_post_meta( $post_id, '_siam_project_url', esc_url_raw( wp_unslash( $_POST['siam_project_url'] ) ) );
	}
	if ( isset( $_POST['siam_project_stack'] ) ) {
		update_post_meta( $post_id, '_siam_project_stack', sanitize_text_field( wp_unslash( $_POST['siam_project_stack'] ) ) );
	}
}
add_action( 'save_post_portfolio_project', 'siam_portfolio_save_project_metabox' );
