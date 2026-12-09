<?php
/**
 * Fill in the Blank question block
 *
 * Register dynamic block functions
 *
 * @since   0.0.1
 * @package BU Learning Blocks
 */

namespace BU\Plugins\LearningBlocks;

/**
 * Renders the question block.
 *
 * @param array  $attributes The block's attributes.
 * @param string $content    The block's inner content, which is unused.
 * @return string Question markup.
 */
function bulb_render_block_fitb( $attributes, $content ) {
	$data = array(
		'type'          => $attributes['type'] ?? '',
		'header'        => bulb_question_text( $attributes['header'] ?? '' ),
		'body'          => bulb_question_text( $attributes['body'] ?? '' ),
		'answer'        => $attributes['answer'] ?? '',
		'caseSensitive' => $attributes['caseSensitive'] ?? '',
		'feedback'      => bulb_question_feedback( $attributes ),
	);

	return bulb_render_question( $attributes, $data );
}

/**
 * Register the dynamic block
 *
 * @return void
 */
function bulb_register_question_fitb() {
	register_block_type(
		'bulb/question-fitb', [
			'attributes'      => [
				'id'                     => [
					'default' => '',
					'type'    => 'string',
				],
				'type'                   => [
					'default' => 'fill-in-the-blank',
					'type'    => 'string',
				],
				'header'                 => [
					'default' => '',
					'type'    => 'string',
				],
				'body'                   => [
					'default' => '',
					'type'    => 'string',
				],
				'answer'                 => [
					'default' => '',
					'type'    => 'string',
				],
				'caseSensitive'          => [
					'default' => true,
					'type'    => 'boolean',
				],
				'feedback'               => [
					'default' => [
						'correct'   => '',
						'incorrect' => '',
					],
					'type'    => 'object',
				],
				'textAlignment'          => [
					'default' => 'left',
					'type'    => 'string',
				],
				'backgroundColorControl' => [
					'default' => '',
					'type'    => 'string',
				],
				'textColorControl'       => [
					'default' => '',
					'type'    => 'string',
				],
				'fontSize'               => [
					'default' => '',
					'type'    => 'string',
				],
			],
			'render_callback' => __NAMESPACE__ . '\bulb_render_block_fitb',
		]
	);
}
add_action( 'init', __NAMESPACE__ . '\bulb_register_question_fitb' );
