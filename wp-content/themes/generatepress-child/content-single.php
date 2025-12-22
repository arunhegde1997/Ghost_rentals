<?php
/**
 * Template part for displaying single posts
 *
 * @package GeneratePress Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_microdata( 'article' ); ?>>
	<div class="inside-article">

		
		
		<?php

		// ✅ Meta (date | author | comments)
		echo '<div class="entry-meta">';
			echo '<span class="date"><span class="dashicons dashicons-calendar-alt"></span>' . get_the_date() . '</span> | ';
			echo '</span>';
		echo '</div>';

		// ✅ Title
		echo '<header class="entry-header">';
			the_title( '<h1 class="entry-title">', '</h1>' );
		echo '</header>';

		// ✅ Excerpt (optional)
		if ( has_excerpt() ) {
			echo '<div class="entry-excerpt">';
				the_excerpt();
			echo '</div>';
		}

		
		// ✅ Featured Image
		if ( has_post_thumbnail() ) {
			echo '<div class="entry-featured-image">';
				the_post_thumbnail( 'large' );
			echo '</div>';
		}

		// ✅ Main Content
		echo '<div class="entry-content">';
			the_content();
		echo '</div>';
?>
		 
		
           
          </div>
         
		</article>
