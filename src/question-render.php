<?php
/**
 * Front-end markup shared by the question blocks.
 *
 * @since   1.3.0
 * @package BU Learning Blocks
 */

namespace BU\Plugins\LearningBlocks;

/**
 * Prints a question container and hands its data to the front-end script.
 *
 * The container id doubles as the name of the JavaScript variable that holds
 * the question data, so it is generated here rather than read from the block's
 * saved `id` attribute. A saved id can be edited by hand, and a duplicated
 * block carries the same id as the original.
 *
 * @since 1.3.0
 *
 * @param array $attributes The block's attributes.
 * @param array $data       Question data for the front-end script.
 * @return string Container markup.
 */
function bulb_render_question( $attributes, $data ) {
	$id = wp_unique_id( 'bulb_question_' );

	wp_enqueue_script( 'bulb-frontend-js' );
	wp_enqueue_style( 'bulb-block-style-css' );
	wp_localize_script( 'bulb-frontend-js', $id, $data );

	return sprintf(
		'<div id="%s" class="bulb-question" style="%s"></div>',
		esc_attr( $id ),
		esc_attr( bulb_question_style( $attributes ) )
	);
}

/**
 * Builds the inline style for a question container.
 *
 * Earlier versions of the blocks had color and font size controls, so older
 * lessons can still carry these attributes. Values that are not a plain color
 * or a number are dropped.
 *
 * @since 1.3.0
 *
 * @param array $attributes The block's attributes.
 * @return string CSS declarations, or an empty string.
 */
function bulb_question_style( $attributes ) {
	$declarations = array();

	$background_color = bulb_sanitize_color( $attributes['backgroundColorControl'] ?? '' );
	if ( '' !== $background_color ) {
		$declarations[] = 'background-color:' . $background_color;
	}

	$text_color = bulb_sanitize_color( $attributes['textColorControl'] ?? '' );
	if ( '' !== $text_color ) {
		$declarations[] = 'color:' . $text_color;
	}

	$font_size = $attributes['fontSize'] ?? '';
	if ( is_numeric( $font_size ) && $font_size > 0 ) {
		$declarations[] = 'font-size:' . ( 0 + $font_size ) . 'px';
	}

	return implode( ';', $declarations );
}

/**
 * Returns a CSS color if the value is one, or an empty string.
 *
 * Accepts hex colors, color names, and rgb(), rgba(), hsl() and hsla() with
 * numeric arguments.
 *
 * @since 1.3.0
 *
 * @param mixed $color Saved color value.
 * @return string The color, or an empty string.
 */
function bulb_sanitize_color( $color ) {
	if ( ! is_string( $color ) ) {
		return '';
	}

	$color = trim( $color );
	$valid = '/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|rgba|hsl|hsla)\([0-9.,%\s\/deg]+\))$/i';

	return preg_match( $valid, $color ) ? $color : '';
}

/**
 * Runs shortcodes in a question text field.
 *
 * @since 1.3.0
 *
 * @param mixed $text Saved text, which may be missing from older blocks.
 * @return string Text with shortcodes expanded.
 */
function bulb_question_text( $text ) {
	return do_shortcode( is_string( $text ) ? $text : '' );
}

/**
 * Returns the correct and incorrect feedback with shortcodes expanded.
 *
 * @since 1.3.0
 *
 * @param array $attributes The block's attributes.
 * @return array Feedback with 'correct' and 'incorrect' keys.
 */
function bulb_question_feedback( $attributes ) {
	$feedback = isset( $attributes['feedback'] ) && is_array( $attributes['feedback'] ) ? $attributes['feedback'] : array();

	$feedback['correct']   = bulb_question_text( $feedback['correct'] ?? '' );
	$feedback['incorrect'] = bulb_question_text( $feedback['incorrect'] ?? '' );

	return $feedback;
}

/**
 * Returns the answer list with shortcodes expanded in each answer and its feedback.
 *
 * @since 1.3.0
 *
 * @param array $attributes The block's attributes.
 * @return array Answers.
 */
function bulb_question_answers( $attributes ) {
	$answers = isset( $attributes['answers'] ) && is_array( $attributes['answers'] ) ? $attributes['answers'] : array();

	foreach ( $answers as $index => $answer ) {
		if ( ! is_array( $answer ) ) {
			unset( $answers[ $index ] );
			continue;
		}

		$answers[ $index ]['answer']   = bulb_question_text( $answer['answer'] ?? '' );
		$answers[ $index ]['feedback'] = bulb_question_text( $answer['feedback'] ?? '' );
	}

	return array_values( $answers );
}
