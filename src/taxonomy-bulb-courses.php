<?php
/**
 * Template for a lesson's archive: its title and a list of its Lesson Pages.
 *
 * @package BU Learning Blocks
 */

get_header();
?>

<article class="bulb-archive-container">

	<h1><strong>Lesson Title:</strong> <?php single_term_title(); ?></h1>
	<h3><?php single_term_title(); ?> Lesson Pages:</h3>
	<?php

	$bulb_tax_args = array(
		'paged'          => $paged,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'posts_per_page' => -1,
		'tax_query'      => array( // WPCS: slow query ok.
			array(
				'taxonomy' => 'bulb-courses',
				'field'    => 'term_id',
				'terms'    => get_queried_object_id(),
			),
		),
	);

	$bulb_tax_query = new WP_Query( $bulb_tax_args );

	if ( $bulb_tax_query->have_posts() ) :
		while ( $bulb_tax_query->have_posts() ) :
			$bulb_tax_query->the_post();
			?>
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			<br>
			<br>
			<?php
		endwhile;
	endif;
	?>
</article>
<div class="sidebar"></div>
<?php

get_footer();
