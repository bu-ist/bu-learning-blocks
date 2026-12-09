<?php
/**
 * Register the 'bulb-learning-module' custom post type.
 *
 * @since   0.0.1
 * @package BU Learning Blocks
 */

namespace BU\Plugins\LearningBlocks;

/**
 * Calls register_taxonomy
 *
 * @since 0.0.6
 */
function register_course_tax() {

	$labels  = array(
		'name'                       => _x( 'Lessons', 'Taxonomy General Name', 'bu-learning-blocks' ),
		'singular_name'              => _x( 'Lesson', 'Taxonomy Singular Name', 'bu-learning-blocks' ),
		'menu_name'                  => __( 'Lessons', 'bu-learning-blocks' ),
		'all_items'                  => __( 'All Lessons', 'bu-learning-blocks' ),
		'view_item'                  => __( 'View Lesson', 'bu-learning-blocks' ),
		'parent_item'                => __( 'Parent Lesson', 'bu-learning-blocks' ),
		'parent_item_colon'          => __( 'Parent Lesson:', 'bu-learning-blocks' ),
		'new_item_name'              => __( 'New Lesson Name', 'bu-learning-blocks' ),
		'add_new_item'               => __( 'Include in Lesson (start typing name of Lesson)', 'bu-learning-blocks' ),
		'edit_item'                  => __( 'Edit Lesson', 'bu-learning-blocks' ),
		'update_item'                => __( 'Update Lesson', 'bu-learning-blocks' ),
		'separate_items_with_commas' => __( 'Separate lessons with commas', 'bu-learning-blocks' ),
		'search_items'               => __( 'Search Lessons', 'bu-learning-blocks' ),
		'add_or_remove_items'        => __( 'Add or remove lessons', 'bu-learning-blocks' ),
		'choose_from_most_used'      => __( 'Choose from the most used lessons', 'bu-learning-blocks' ),
		'not_found'                  => __( 'Not Found', 'bu-learning-blocks' ),
	);
	$rewrite = array(
		'slug'       => 'lesson',
		'with_front' => false,
	);
	$args    = array(
		'labels'            => $labels,
		'hierarchical'      => false,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'show_tagcloud'     => true,
		'rewrite'           => $rewrite,
		'has_archive'       => true,
	);
	register_taxonomy( 'bulb-courses', 'bulb-learning-module', $args );
}
add_action( 'init', __NAMESPACE__ . '\register_course_tax' );

/**
 * Calls register_post_type
 *
 * @since 0.0.1
 */
function register_learning_module_post_type() {
	// Set various pieces of text, $labels is used inside the $args array.
	$labels  = array(
		'name'               => __( 'Lesson Pages', 'bu-learning-blocks' ),
		'singular_name'      => __( 'Lesson Page', 'bu-learning-blocks' ),
		'menu_name'          => __( 'BULB Lessons', 'bu-learning-blocks' ),
		'add_new'            => __( 'New Lesson Page', 'bu-learning-blocks' ),
		'add_new_item'       => __( 'New Lesson Page', 'bu-learning-blocks' ),
		'edit_item'          => __( 'Edit Lesson Page', 'bu-learning-blocks' ),
		'update_item'        => __( 'Update Lesson Page', 'bu-learning-blocks' ),
		'new_item'           => __( 'New Lesson Page', 'bu-learning-blocks' ),
		'all_items'          => __( 'All Lesson Pages', 'bu-learning-blocks' ),
		'view_item'          => __( 'View Lesson Page', 'bu-learning-blocks' ),
		'view_items'         => __( 'View Lesson Pages', 'bu-learning-blocks' ),
		'attributes'         => __( 'Lesson Page Attributes', 'bu-learning-blocks' ),
		'search_items'       => __( 'Search Lesson Pages', 'bu-learning-blocks' ),
		'not_found'          => __( 'No Lesson Pages found', 'bu-learning-blocks' ),
		'not_found_in_trash' => __( 'No Lessons Pages found in Trash', 'bu-learning-blocks' ),
		'archives'           => __( 'Lesson Page Archives', 'bu-learning-blocks' ),
		'parent_item_colon'  => __( 'Parent Lesson Page:', 'bu-learning-blocks' ),
	);
	$rewrite = array(
		'slug'       => 'lessons',
		'with_front' => false,
	);

	// Set various pieces of information about the post type.
	$args = array(
		'label'               => __( 'lesson', 'bu-learning-blocks' ),
		'labels'              => $labels,
		'description'         => __( 'Holds our Lessons', 'bu-learning-blocks' ),
		'public'              => true,
		'publicly_queryable'  => true,
		'query_var'           => true,
		'capability_type'     => 'post',
		'supports'            => array(
			'title',
			'editor',
			'author',
			'revisions',
			'page-attributes',
		),
		'taxonomies'          => array( 'bulb-courses' ),
		'hierarchical'        => true,
		'has_archive'         => true,
		'rewrite'             => $rewrite,
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'can_export'          => true,
		'menu_icon'           => 'dashicons-welcome-learn-more',
		'menu_position'       => 30,
		'exclude_from_search' => false,
	);
	register_post_type( 'bulb-learning-module', $args );
}
add_action( 'init', __NAMESPACE__ . '\register_learning_module_post_type' );

/**
 * Adds Lesson Pages to the post types BU Access Control can restrict.
 *
 * BU Access Control reads its post types from this filter and supports pages
 * and attachments by default. This file only loads on sites where the lesson
 * post type is installed. Without BU Access Control the filter never runs.
 *
 * @since 1.3.0
 *
 * @param array $post_types Supported post type slugs.
 * @return array Post type slugs including the lesson post type.
 */
function add_acl_support( $post_types ) {
	if ( ! in_array( 'bulb-learning-module', (array) $post_types, true ) ) {
		$post_types[] = 'bulb-learning-module';
	}
	return $post_types;
}
add_filter( 'bu_acl_supported_post_types', __NAMESPACE__ . '\add_acl_support' );

/**
 * Flush rewrite rules for CPT
 *
 * @since 0.0.4
 */
function bulb_flush_rewrites() {
	register_learning_module_post_type();
	flush_rewrite_rules();
}
register_activation_hook( BULB_PLUGIN_FILE_PATH, __NAMESPACE__ . '\bulb_flush_rewrites' );

/**
 * Appends page navigation to a single Lesson Page.
 *
 * A lesson is a top-level Lesson Page and its child pages, in menu order.
 * Only pages the current visitor can read are counted and linked: published
 * pages, plus private ones for users who can read private posts.
 *
 * @param string $content The rendered post content.
 * @return string Post content with the page navigation appended.
 */
function bulb_add_pagination( $content ) {
	$post = get_post();

	if ( ! $post || 'bulb-learning-module' !== $post->post_type ) {
		return $content;
	}

	// Leave other views of the post alone, such as excerpts in an archive.
	if ( ! is_singular( 'bulb-learning-module' ) || get_queried_object_id() !== $post->ID ) {
		return $content;
	}

	if ( post_password_required( $post ) ) {
		return $content;
	}

	$statuses  = array( 'publish' );
	$post_type = get_post_type_object( 'bulb-learning-module' );
	if ( $post_type && current_user_can( $post_type->cap->read_private_posts ) ) {
		$statuses[] = 'private';
	}

	$module_parent = $post->post_parent ? (int) $post->post_parent : $post->ID;
	$module_ids    = array();

	if ( in_array( get_post_status( $module_parent ), $statuses, true ) ) {
		$module_ids[] = $module_parent;
	}

	$children   = new \WP_Query(
		array(
			'post_type'      => 'bulb-learning-module',
			'post_parent'    => $module_parent,
			'post_status'    => $statuses,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			// phpcs:ignore WordPress.VIP.PostsPerPage.posts_per_page_posts_per_page -- Page numbers need every page in the lesson.
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$module_ids = array_merge( $module_ids, array_map( 'intval', $children->posts ) );

	$current_post_id      = $post->ID;
	$current_module_index = array_search( $current_post_id, $module_ids, true );

	if ( false === $current_module_index ) {
		return $content;
	}

	$total_pages = count( $module_ids );
	$range       = 2; // Number of page links shown on each side of the current page.
	$showitems   = ( $range * 2 ) + 1;

	ob_start();
	include BULB_PLUGIN_DIR_PATH . 'src/templates/pagination.php';
	$pagination = ob_get_clean();

	return $content . $pagination;
}
add_filter( 'the_content', __NAMESPACE__ . '\bulb_add_pagination' );

/**
 * Load custom archive template.
 *
 * @param string $archive_template Template to be replaced.
 *
 * @return string $archive_template New Template.
 */
function get_custom_post_type_template( $archive_template ) {
	global $post;

	if ( is_post_type_archive( 'bulb-learning-module' ) ) {
		$archive_template = dirname( __FILE__ ) . '/bulb-learning-module-archive.php';
	}
	return $archive_template;
}
add_filter( 'archive_template', __NAMESPACE__ . '\get_custom_post_type_template' );

/**
 * Enqueue the custom Taxonomy's archive template.
 *
 * @param string $template Template file to be filtered.
 *
 * @return string $template Filtered template.
 *
 * @since 0.0.5
 */
function bulb_archive_template( $template ) {

	/* Checks for single template by post type */
	if ( is_tax( 'bulb-courses' ) ) {
		if ( file_exists( BULB_PLUGIN_DIR_PATH . 'src/taxonomy-bulb-courses.php' ) ) {
			return BULB_PLUGIN_DIR_PATH . 'src/taxonomy-bulb-courses.php';
		}
	}

	return $template;

}
/* Filter the single_template with our custom function*/
add_filter( 'template_include', __NAMESPACE__ . '\bulb_archive_template' );

/**
 * Load script to kill attributes panel in Document editor panel.
 *
 * @since 0.0.3
 */
function remove_bulb_attributes_panel() {
	wp_enqueue_script(
		'remove-panel-js',
		BULB_PLUGIN_URL . 'src/remove_attributes_panel.js',
		array( 'wp-data', 'wp-edit-post' ), // The script dispatches to the 'core/edit-post' store.
		filemtime( plugin_dir_path( __DIR__ ) . 'src/remove_attributes_panel.js' ), // Gets file modification time for cache busting.
		true // Enqueue the script in the footer.
	);
}
if ( class_exists( 'BU_Navigation_Plugin' ) ) {
	add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\remove_bulb_attributes_panel' );
}

/**
 * Loads a script to customize the bu-courses taxonomy label.
 *
 * This used to modify the label of the taxonomy panel in the block editor.  Changes in the block editor made this
 * much more difficult, so now the default label is the string that is used in the block editor.  This script
 * customizes the taxonomy page instead, to what the default label used to be.
 *
 * Activated by the 'bulb-courses_add_form_fields' action, which is fired when the bu-courses taxonomy form is loaded.
 *
 * @since 0.0.7
 *
 * @param string $hook_suffix The name of the hook that was activated.
 */
function bulb_add_admin_scripts( $hook_suffix ) {
	// Double check that we're on the bulb taxonomy page, and bail if not.
	if ( 'bulb-courses' !== $hook_suffix ) {
		return;
	}

	// If we are on the bulb taxonomy page, enqueue the script to customize the label.
	wp_enqueue_script(
		'customize_tax_label',
		BULB_PLUGIN_URL . 'src/customize_tax_label.js',
		array(),
		filemtime( plugin_dir_path( __DIR__ ) . 'src/customize_tax_label.js' ), // Gets file modification time for cache busting.
		true // Enqueue the script in the footer.
	);
}
add_action( 'bulb-courses_add_form_fields', __NAMESPACE__ . '\bulb_add_admin_scripts' );
