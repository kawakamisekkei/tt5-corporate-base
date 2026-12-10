<?php
/**
 * TT5 Corporate Base functions and definitions.
 *
 * SPDX-FileCopyrightText: 2026 kawakamisekkei Inc.
 * SPDX-License-Identifier: GPL-2.0-or-later
 *
 * @package TT5_Corporate_Base
 */

defined( 'ABSPATH' ) || exit;


/**
 * Set up the child theme.
 */
function tt5_corporate_base_setup() {
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'tt5_corporate_base_setup' );


/**
 * Load the supplemental stylesheet on the public site.
 */
function tt5_corporate_base_enqueue_styles() {
	$stylesheet_path = get_theme_file_path( 'assets/css/theme.css' );

	wp_enqueue_style(
		'tt5-corporate-base',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		file_exists( $stylesheet_path ) ? filemtime( $stylesheet_path ) : null
	);
}
add_action( 'wp_enqueue_scripts', 'tt5_corporate_base_enqueue_styles' );


/**
 * Get the title of the page assigned as the posts page.
 *
 * @return string|null
 */
function tt5_corporate_base_get_posts_page_title() {
	$posts_page_id = (int) get_option( 'page_for_posts' );

	if ( $posts_page_id <= 0 ) {
		return null;
	}

	$title = get_the_title( $posts_page_id );

	if ( ! is_string( $title ) || '' === trim( $title ) ) {
		return null;
	}

	return $title;
}


/**
 * Provide the posts page title to bound blocks on the front end.
 */
function tt5_corporate_base_register_block_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'tt5-corporate-base/posts-page-title',
		array(
			'label'              => __( 'Posts page title', 'tt5-corporate-base' ),
			'get_value_callback' => function ( $source_args, $block_instance, $attribute_name ) {
				if ( 'content' !== $attribute_name ) {
					return null;
				}

				return tt5_corporate_base_get_posts_page_title();
			},
		)
	);
}
add_action( 'init', 'tt5_corporate_base_register_block_bindings' );


/**
 * Register the same binding source in the block editor.
 */
function tt5_corporate_base_enqueue_editor_bindings() {
	$script_path = get_theme_file_path( 'assets/js/editor-bindings.js' );

	if ( ! file_exists( $script_path ) ) {
		return;
	}

	wp_enqueue_script(
		'tt5-corporate-base-editor-bindings',
		get_theme_file_uri( 'assets/js/editor-bindings.js' ),
		array( 'wp-blocks' ),
		filemtime( $script_path ),
		true
	);

	wp_add_inline_script(
		'tt5-corporate-base-editor-bindings',
		'window.tt5CorporateBaseBindings = ' . wp_json_encode(
			array(
				'postsPageTitle' => tt5_corporate_base_get_posts_page_title(),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'tt5_corporate_base_enqueue_editor_bindings' );
