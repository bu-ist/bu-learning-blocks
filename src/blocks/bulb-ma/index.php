<?php
/**
 * Multiple Answer question block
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
function bulb_render_block_ma( $attributes, $content ) {
	$data = array(
		'type'     => $attributes['type'] ?? '',
		'header'   => bulb_question_text( $attributes['header'] ?? '' ),
		'body'     => bulb_question_text( $attributes['body'] ?? '' ),
		'answers'  => bulb_question_answers( $attributes ),
		'feedback' => bulb_question_feedback( $attributes ),
	);

	return bulb_render_question( $attributes, $data );
}

/**
 * Register the dynamic block
 *
 * @return void
 */
function bulb_register_question_ma() {
	register_block_type(
		'bulb/question-ma', [
			'attributes'      => [
				'id'                     => [
					'default' => '',
					'type'    => 'string',
				],
				'type'                   => [
					'default' => 'multiple-answer',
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
				'answers'                => [
					'default' => [
						[
							'answer'   => '',
							'feedback' => '',
							'correct'  => true,
						],
						[
							'answer'   => '',
							'feedback' => '',
							'correct'  => false,
						],
					],
					'type'    => 'array',
					'items'   => [
						'type' => 'object',
					],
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
					'default' => 'left',
					'type'    => 'string',
				],
				'textColorControl'       => [
					'default' => 'left',
					'type'    => 'string',
				],
				'fontSize'               => [
					'default' => 'left',
					'type'    => 'string',
				],
			],
			'render_callback' => __NAMESPACE__ . '\bulb_render_block_ma',
		]
	);
}
add_action( 'init', __NAMESPACE__ . '\bulb_register_question_ma' );
