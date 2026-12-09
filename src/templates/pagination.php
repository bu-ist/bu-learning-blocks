<?php
/**
 * Page navigation for a lesson's pages.
 *
 * Variables come from bulb_add_pagination(): $module_ids, $current_post_id,
 * $current_module_index, $total_pages, $range and $showitems.
 *
 * @package BU Learning Blocks
 */

?>
<nav class="bulb-pagination" aria-label="<?php esc_attr_e( 'Lesson pages', 'bu-learning-blocks' ); ?>">
	<div class="bulb-pagination-label">
		<?php
		/* translators: 1: current page number, 2: number of pages in the lesson. */
		echo esc_html( sprintf( __( 'Page %1$d of %2$d', 'bu-learning-blocks' ), $current_module_index + 1, $total_pages ) );
		?>
	</div>

	<?php
	if ( 1 !== $total_pages ) {
		if ( $current_module_index > 1 && $current_module_index > $range - 1 && $showitems < $total_pages ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $module_ids[0] ) ), esc_html__( '« First Page', 'bu-learning-blocks' ) );
		}

		if ( $current_module_index > 0 && $showitems < $total_pages ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $module_ids[ $current_module_index - 1 ] ) ), esc_html__( '‹ Previous Page', 'bu-learning-blocks' ) );
		}

		foreach ( $module_ids as $position => $page_id ) {
			if ( ! ( $position >= $current_module_index + $range + 2 || $position <= $current_module_index - $range ) || $total_pages <= $showitems ) {
				if ( $current_post_id === $page_id ) {
					printf( '<span class="current" aria-current="page">%s</span>', esc_html( $position + 1 ) );
				} else {
					printf( '<a href="%s" class="inactive">%s</a>', esc_url( get_permalink( $page_id ) ), esc_html( $position + 1 ) );
				}
			}
		}

		if ( $current_module_index < $total_pages - 1 && $showitems < $total_pages ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( $module_ids[ $current_module_index + 1 ] ) ), esc_html__( 'Next Page ›', 'bu-learning-blocks' ) );
		}

		if ( $current_module_index < $total_pages - 2 && $showitems < $total_pages ) {
			printf( '<a href="%s">%s</a>', esc_url( get_permalink( end( $module_ids ) ) ), esc_html__( 'Last Page »', 'bu-learning-blocks' ) );
		}
	}
	?>
</nav>
