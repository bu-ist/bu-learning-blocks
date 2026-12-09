<?php
/**
 * Class PaginationTest
 *
 * @package BULB
 */

use function BU\Plugins\LearningBlocks\bulb_add_pagination;

/**
 * Tests for the page navigation added to Lesson Pages.
 */
class PaginationTest extends WP_UnitTestCase {

	/**
	 * Lesson Page ids, keyed by status.
	 *
	 * @var int[]
	 */
	private $pages = array();

	/**
	 * Creates a published lesson with one child page in each status.
	 */
	public function set_up() {
		parent::set_up();

		$this->pages['parent'] = self::factory()->post->create(
			array(
				'post_type'   => 'bulb-learning-module',
				'post_status' => 'publish',
				'post_title'  => 'Lesson',
			)
		);

		$order = 1;
		foreach ( array( 'publish', 'draft', 'pending', 'private', 'future' ) as $status ) {
			$this->pages[ $status ] = self::factory()->post->create(
				array(
					'post_type'   => 'bulb-learning-module',
					'post_status' => $status,
					'post_parent' => $this->pages['parent'],
					'post_title'  => "Child $status",
					'post_date'   => 'future' === $status ? gmdate( 'Y-m-d H:i:s', time() + DAY_IN_SECONDS ) : '',
					'menu_order'  => $order++,
				)
			);
		}
	}

	/**
	 * Renders the navigation for a page the way a visit to it would.
	 *
	 * @param int $post_id Lesson Page id.
	 * @return string Navigation markup, without the post content.
	 */
	private function navigation_for( $post_id ) {
		$this->go_to( get_permalink( $post_id ) );
		$GLOBALS['post'] = get_post( $post_id );
		setup_postdata( $GLOBALS['post'] );

		return bulb_add_pagination( '' );
	}

	/**
	 * A visitor sees only the published pages counted and linked.
	 */
	public function test_visitor_sees_published_pages_only() {
		wp_set_current_user( 0 );

		$nav = $this->navigation_for( $this->pages['parent'] );

		$this->assertStringContainsString( 'Page 1 of 2', $nav );
		$this->assertStringContainsString( esc_url( get_permalink( $this->pages['publish'] ) ), $nav );

		foreach ( array( 'draft', 'pending', 'private', 'future' ) as $status ) {
			$this->assertStringNotContainsString( 'p=' . $this->pages[ $status ], $nav, "$status page is linked" );
			$this->assertStringNotContainsString( 'child-' . $status, $nav, "$status page is linked" );
		}
	}

	/**
	 * An administrator also sees private pages.
	 */
	public function test_administrator_sees_private_pages() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );

		$nav = $this->navigation_for( $this->pages['private'] );

		$this->assertStringContainsString( 'Page 3 of 3', $nav );
		$this->assertStringContainsString( 'aria-current="page"', $nav );
	}

	/**
	 * A password-protected page shows no navigation.
	 */
	public function test_password_protected_page_has_no_navigation() {
		wp_update_post(
			array(
				'ID'            => $this->pages['publish'],
				'post_password' => 'secret',
			)
		);

		$this->assertSame( '', $this->navigation_for( $this->pages['publish'] ) );
	}

	/**
	 * Other post types are left alone.
	 */
	public function test_other_post_types_have_no_navigation() {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );

		$this->assertSame( '', $this->navigation_for( $page ) );
	}
}
