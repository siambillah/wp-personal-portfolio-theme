<?php
/**
 * WordPress Customizer Settings for Identity, Contact, Social, and SEO.
 *
 * @package Siam_Minimal_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels and controls.
 */
function siam_portfolio_customize_register( $wp_customize ) {
	// 1. Portfolio Identity & Contact Section
	$wp_customize->add_section(
		'siam_identity_section',
		array(
			'title'    => __( 'Portfolio Identity & Contact', 'siam-portfolio' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'siam_monogram'    => array( 'Brand Monogram (e.g. SB)', 'SB', 'sanitize_text_field' ),
		'siam_status_text' => array( 'Availability Badge', 'Lalmonirhat, Bangladesh · Open to Collaborations', 'sanitize_text_field' ),
		'siam_full_name'   => array( 'Full Name', 'Md. Siam Billah Forkan', 'sanitize_text_field' ),
		'siam_role'        => array( 'Headline Role', 'Executive (Brand & Digital Marketing) · IT Specialist · Web Developer', 'sanitize_text_field' ),
		'siam_bio'         => array( 'Hero Bio', 'Results-driven digital marketing and IT professional with hands-on experience in SEO, brand strategy, WordPress & frontend web development, graphic design, and technical support. Currently driving digital growth at Techmation Engineering Limited.', 'sanitize_textarea_field' ),
		'siam_email'       => array( 'Email Address', 'siambillahf@gmail.com', 'sanitize_email' ),
		'siam_phone'       => array( 'Phone / WhatsApp', '+880 1722-668241', 'sanitize_text_field' ),
		'siam_location'    => array( 'Location / Address', 'Aditmari, Lalmonirhat-5510, Bangladesh', 'sanitize_text_field' ),
		'siam_linkedin'    => array( 'LinkedIn URL', 'https://linkedin.com/in/siambillah', 'esc_url_raw' ),
		'siam_github'      => array( 'GitHub URL', 'https://github.com/siambillah', 'esc_url_raw' ),
		'siam_fiverr'      => array( 'Fiverr URL', 'https://www.fiverr.com/users/siambillahf', 'esc_url_raw' ),
		'siam_company_url' => array( 'Company / Website URL', 'https://techmationbd.com', 'esc_url_raw' ),
	);

	foreach ( $fields as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg[0],
				'section' => 'siam_identity_section',
				'type'    => ( 'siam_bio' === $key ) ? 'textarea' : 'text',
			)
		);
	}

	// 2. Built-in SEO & Analytics Section
	$wp_customize->add_section(
		'siam_seo_section',
		array(
			'title'    => __( 'SEO, Search Console & Analytics', 'siam-portfolio' ),
			'priority' => 35,
		)
	);

	$seo_fields = array(
		'siam_seo_home_title' => array( 'Homepage SEO Title', 'Md. Siam Billah Forkan — Brand & Digital Marketing, IT & Web Portfolio', 'sanitize_text_field', 'text' ),
		'siam_seo_home_desc'  => array( 'Homepage Meta Description', 'Portfolio & CV of Md. Siam Billah Forkan — Executive (Brand & Digital Marketing), IT Specialist, SEO & WordPress Web Developer.', 'sanitize_textarea_field', 'textarea' ),
		'siam_seo_og_image'   => array( 'Default Social Share (OG) Image URL', '', 'esc_url_raw', 'url' ),
		'siam_seo_gsc_code'   => array( 'Google Search Console Verification Code', '', 'sanitize_text_field', 'text' ),
		'siam_seo_ga4_id'     => array( 'Google Analytics 4 Measurement ID (G-XXXXXXXXXX)', '', 'sanitize_text_field', 'text' ),
	);

	foreach ( $seo_fields as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[2],
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cfg[0],
				'section' => 'siam_seo_section',
				'type'    => $cfg[3],
			)
		);
	}
}
add_action( 'customize_register', 'siam_portfolio_customize_register' );
