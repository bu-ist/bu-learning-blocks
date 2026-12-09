<?php
/**
 * Enqueue plugin assets
 *
 * @since   0.0.1
 * @package BU Learning Blocks
 */

namespace BU\Plugins\LearningBlocks;

/**
 * Registers the front-end script and the shared block styles.
 *
 * The front-end script loads React, so it is only enqueued on pages that show
 * a question: by bulb_enqueue_frontend_assets() for a single post that contains
 * one, and by bulb_render_question() for any other page that renders one.
 *
 * @since 1.3.0
 */
function bulb_register_assets() {
	wp_register_script(
		'bulb-frontend-js',
		BULB_PLUGIN_URL . 'build/frontend/frontend.build.js',
		array( 'wp-element', 'wp-i18n' ),
		filemtime( BULB_PLUGIN_DIR_PATH . 'build/frontend/frontend.build.js' ),
		true
	);
	wp_set_script_translations( 'bulb-frontend-js', 'bu-learning-blocks' );

	wp_register_style(
		'bulb-block-style-css',
		BULB_PLUGIN_URL . 'build/frontend/frontend.css',
		array(),
		filemtime( BULB_PLUGIN_DIR_PATH . 'build/frontend/frontend.css' )
	);
}
add_action( 'init', __NAMESPACE__ . '\bulb_register_assets' );

/**
 * Enqueues the front-end assets on a single post that contains a question block.
 *
 * Enqueuing here, before the content renders, puts the styles in the head.
 *
 * @since 1.3.0
 */
function bulb_enqueue_frontend_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_post();
	if ( $post && false !== strpos( $post->post_content, '<!-- wp:bulb/' ) ) {
		wp_enqueue_script( 'bulb-frontend-js' );
		wp_enqueue_style( 'bulb-block-style-css' );
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\bulb_enqueue_frontend_assets' );

/**
 * Enqueues the block styles in the editor.
 *
 * Styles enqueued on this hook also load inside the iframed editor canvas that
 * WordPress 6.9 and later use. Styles enqueued on enqueue_block_editor_assets
 * do not.
 *
 * @since 0.0.1
 */
function bulb_block_assets() {
	if ( ! is_admin() ) {
		return;
	}

	wp_enqueue_style( 'bulb-block-style-css' );
	wp_enqueue_style(
		'bulb-block-editor-css',
		BULB_PLUGIN_URL . 'build/blocks/blocks.css',
		array( 'wp-edit-blocks' ),
		filemtime( BULB_PLUGIN_DIR_PATH . 'build/blocks/blocks.css' )
	);
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\bulb_block_assets' );

/**
 * Enqueues the block editor script.
 *
 * @since 1.0.0
 */
function bulb_block_editor_assets() {
	wp_enqueue_script(
		'bulb-block-js',
		BULB_PLUGIN_URL . 'build/blocks/blocks.build.js',
		array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-block-editor', 'wp-components' ),
		filemtime( BULB_PLUGIN_DIR_PATH . 'build/blocks/blocks.build.js' ),
		true
	);
	wp_set_script_translations( 'bulb-block-js', 'bu-learning-blocks' );
}
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\bulb_block_editor_assets' );
