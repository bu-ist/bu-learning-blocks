<?php
/**
 * Tests for the navigation widget bundled from BU Navigation.
 *
 * The test install has no BU Navigation, so the plugin loads its bundled copy.
 *
 * @package BU Learning Blocks
 */

/**
 * Renders the bundled widget on lesson pages.
 */
class NavigationWidgetTest extends WP_UnitTestCase {

	/**
	 * Lesson IDs by title.
	 *
	 * @var int[]
	 */
	private $lessons = array();

	/**
	 * Creates a lesson with published, draft and private pages.
	 */
	public function set_up() {
		parent::set_up();

		$parent = self::factory()->post->create(
			array(
				'post_type'  => 'bulb-learning-module',
				'post_title' => 'Widget Lesson',
			)
		);

		$this->lessons = array( 'Widget Lesson' => $parent );
		$pages         = array(
			'Widget Published' => 'publish',
			'Widget Draft'     => 'draft',
			'Widget Private'   => 'private',
		);
		foreach ( $pages as $title => $status ) {
			$this->lessons[ $title ] = self::factory()->post->create(
				array(
					'post_type'   => 'bulb-learning-module',
					'post_title'  => $title,
					'post_status' => $status,
					'post_parent' => $parent,
				)
			);
		}
	}

	/**
	 * Renders the widget on a post as a logged-out visitor.
	 *
	 * @param int $post_id The post to render the widget on.
	 * @return string Widget markup.
	 */
	private function render_on( $post_id ) {
		$this->go_to( get_permalink( $post_id ) );
		$GLOBALS['post'] = get_post( $post_id );

		ob_start();
		the_widget(
			'BU\Plugins\Navigation\Navigation_Widget',
			array(
				'navigation_title'      => 'section',
				'navigation_title_text' => '',
				'navigation_title_url'  => '',
				'navigation_style'      => 'section',
			)
		);
		return ob_get_clean();
	}

	/**
	 * The bundled widget loads when BU Navigation is not active.
	 */
	public function test_bundled_widget_is_registered() {
		$this->assertTrue( class_exists( 'BU\Plugins\Navigation\Navigation_Widget' ) );
		$this->assertSame( array( 'bulb-learning-module' ), bu_navigation_supported_post_types() );
	}

	/**
	 * The widget lists the lesson's published pages and leaves out drafts and private pages.
	 */
	public function test_lists_published_lesson_pages() {
		$html = $this->render_on( $this->lessons['Widget Published'] );

		$this->assertStringContainsString( 'Widget Lesson', $html );
		$this->assertStringContainsString( 'Widget Published', $html );
		$this->assertStringNotContainsString( 'Widget Draft', $html );
		$this->assertStringNotContainsString( 'Widget Private', $html );
	}

	/**
	 * A lesson with no other pages renders without an error.
	 */
	public function test_single_page_lesson() {
		$lone = self::factory()->post->create(
			array(
				'post_type'  => 'bulb-learning-module',
				'post_title' => 'Lone Lesson',
			)
		);

		$this->assertIsString( $this->render_on( $lone ) );
	}

	/**
	 * The widget prints nothing on a post type it does not support.
	 */
	public function test_skips_other_post_types() {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertSame( '', $this->render_on( $page ) );
	}
}
