<?php
/**
 * True/False question block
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
function bulb_render_block_tf( $attributes, $content ) {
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
function bulb_register_question_tf() {
	register_block_type(
		'bulb/question-tf', [
			'attributes'      => [
				'id'                     => [
					'default' => '',
					'type'    => 'string',
				],
				'type'                   => [
					'default' => 'true-false',
					'type'    => 'string',
				],
				'header'                 => [
					'default' => 'Is the following statement true or false',
					'type'    => 'string',
				],
				'body'                   => [
					'default' => '',
					'type'    => 'string',
				],
				'answers'                => [
					'default' => [
						[
							'answer'   => 'True',
							'feedback' => '',
							'correct'  => true,
						],
						[
							'answer'   => 'False',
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
			'render_callback' => __NAMESPACE__ . '\bulb_render_block_tf',
		]
	);
}
add_action( 'init', __NAMESPACE__ . '\bulb_register_question_tf' );
