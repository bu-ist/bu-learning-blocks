<?php
/**
 * Calculated Numeric question block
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
function bulb_render_block_cn( $attributes, $content ) {
	$data = array(
		'type'          => $attributes['type'] ?? '',
		'header'        => bulb_question_text( $attributes['header'] ?? '' ),
		'body'          => bulb_question_text( $attributes['body'] ?? '' ),
		'answer'        => $attributes['answer'] ?? '',
		'answerRange'   => $attributes['answerRange'] ?? '',
		'decimalPlaces' => $attributes['decimalPlaces'] ?? '',
		'feedback'      => bulb_question_feedback( $attributes ),
	);

	return bulb_render_question( $attributes, $data );
}

/**
 * Register the dynamic block
 *
 * @return void
 */
function bulb_register_question_cn() {
	register_block_type(
		'bulb/question-cn', [
			'attributes'      => [
				'id'                     => [
					'default' => '',
					'type'    => 'string',
				],
				'type'                   => [
					'default' => 'calculated-numeric',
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
					'default' => '0.0',
					'type'    => 'string',
				],
				'answerRange'            => [
					'default' => '0.1',
					'type'    => 'string',
				],
				'decimalPlaces'          => [
					'default' => 3,
					'type'    => 'integer',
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
					'default' => '',
					'type'    => 'string',
				],
				'fontSize'               => [
					'default' => '',
					'type'    => 'string',
				],
			],
			'render_callback' => __NAMESPACE__ . '\bulb_render_block_cn',
		]
	);
}
add_action( 'init', __NAMESPACE__ . '\bulb_register_question_cn' );
