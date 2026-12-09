<?php
/**
 * Class QuestionRenderTest
 *
 * @package BULB
 */

use function BU\Plugins\LearningBlocks\bulb_render_block_mc;
use function BU\Plugins\LearningBlocks\bulb_question_style;
use function BU\Plugins\LearningBlocks\bulb_sanitize_color;

/**
 * Tests for the markup the question blocks print.
 */
class QuestionRenderTest extends WP_UnitTestCase {

	/**
	 * A multiple choice block's attributes, as the editor saves them.
	 *
	 * @param array $overrides Attributes to change.
	 * @return array Attributes.
	 */
	private function mc_attributes( $overrides = array() ) {
		return array_merge(
			array(
				'id'                     => 'bulb_question_0a1b2c',
				'type'                   => 'multiple-choice',
				'header'                 => 'Header',
				'body'                   => 'Body',
				'answers'                => array(
					array(
						'answer'   => 'Yes',
						'feedback' => 'Right',
						'correct'  => true,
					),
					array(
						'answer'   => 'No',
						'feedback' => 'Wrong',
						'correct'  => false,
					),
				),
				'feedback'               => array(
					'correct'   => 'Well done',
					'incorrect' => 'Try again',
				),
				'backgroundColorControl' => '',
				'textColorControl'       => '',
				'fontSize'               => '',
			),
			$overrides
		);
	}

	/**
	 * Returns the container id from rendered markup.
	 *
	 * @param string $html Rendered markup.
	 * @return string The id.
	 */
	private function container_id( $html ) {
		$this->assertSame( 1, preg_match( '/<div id="([^"]*)"/', $html, $match ), $html );
		return $match[1];
	}

	/**
	 * The container id comes from the server, not the saved attribute.
	 */
	public function test_saved_id_is_not_used() {
		$html = bulb_render_block_mc( $this->mc_attributes( array( 'id' => 'x=1;alert(1);var y' ) ), '' );
		$id   = $this->container_id( $html );

		$this->assertMatchesRegularExpression( '/^bulb_question_\d+$/', $id );

		$data = wp_scripts()->get_data( 'bulb-frontend-js', 'data' );
		$this->assertStringContainsString( "var $id = ", $data );
		$this->assertStringNotContainsString( 'alert(1)', $data );
	}

	/**
	 * Two blocks saved with the same id, as a duplicated block is, get different containers.
	 */
	public function test_duplicate_blocks_get_their_own_ids() {
		$first  = $this->container_id( bulb_render_block_mc( $this->mc_attributes(), '' ) );
		$second = $this->container_id( bulb_render_block_mc( $this->mc_attributes(), '' ) );

		$this->assertNotSame( $first, $second );
	}

	/**
	 * Rendering a question enqueues the front-end script and styles.
	 */
	public function test_render_enqueues_assets() {
		bulb_render_block_mc( $this->mc_attributes(), '' );

		$this->assertTrue( wp_script_is( 'bulb-frontend-js', 'enqueued' ) );
		$this->assertTrue( wp_style_is( 'bulb-block-style-css', 'enqueued' ) );
	}

	/**
	 * A quote in a saved color cannot add an attribute to the container.
	 */
	public function test_style_attribute_cannot_be_broken_out_of() {
		$html = bulb_render_block_mc(
			$this->mc_attributes( array( 'backgroundColorControl' => 'red" onmouseover="alert(1)' ) ),
			''
		);

		$this->assertStringNotContainsString( 'onmouseover', $html );
	}

	/**
	 * Hex, named and functional colors are kept; anything else is dropped.
	 */
	public function test_sanitize_color() {
		$this->assertSame( '#fff', bulb_sanitize_color( '#fff' ) );
		$this->assertSame( '#1e73be', bulb_sanitize_color( '#1e73be' ) );
		$this->assertSame( 'rebeccapurple', bulb_sanitize_color( 'rebeccapurple' ) );
		$this->assertSame( 'rgba(0, 0, 0, 0.5)', bulb_sanitize_color( 'rgba(0, 0, 0, 0.5)' ) );

		$this->assertSame( '', bulb_sanitize_color( 'red;position:fixed' ) );
		$this->assertSame( '', bulb_sanitize_color( 'url(https://example.com/x.png)' ) );
		$this->assertSame( '', bulb_sanitize_color( array( '#fff' ) ) );
	}

	/**
	 * The style holds only the values that are set and valid.
	 */
	public function test_question_style() {
		$this->assertSame( '', bulb_question_style( $this->mc_attributes() ) );

		$this->assertSame(
			'background-color:#eee;color:#222;font-size:18px',
			bulb_question_style(
				$this->mc_attributes(
					array(
						'backgroundColorControl' => '#eee',
						'textColorControl'       => '#222',
						'fontSize'               => '18',
					)
				)
			)
		);

		$this->assertSame( '', bulb_question_style( $this->mc_attributes( array( 'fontSize' => '18px;color:red' ) ) ) );
	}

	/**
	 * A block saved without some attributes still renders.
	 */
	public function test_missing_attributes() {
		$html = bulb_render_block_mc( array( 'type' => 'multiple-choice' ), '' );

		$this->assertStringContainsString( 'class="bulb-question"', $html );
	}
}
