<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Puzzled_Pint
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
        $content_type = 'page';
        if( 'event' ===  get_post_type() ){
            $content_type = 'event';
        }

        if( 'page' === get_post_type() ){

        	$first_link = "";
        	$last_link = "";
        	$currentID = $post->ID;
        	$parent = $post->post_parent;

        	if($parent == 0){
        		$parent = $post->ID;
        		$first_link = '<a class="here" href="' . get_permalink() . '">' . get_the_title() . '</a>';
        	} else {
        		$first_link = '<a href="' . get_permalink($parent) . '">' . get_the_title($parent) . '</a>';        		
        	}

        	if($parent == 1061){
        		$last_link = '<a href="https://docs.google.com/forms/d/e/1FAIpQLSeNRlT_yZsXEUj69sEFjU1JKyaLTDfNSLX7cR4QlcB-m-UbwA/viewform" target="_blank">Report Form</a>';
        	}

			$args = array(
			    'post_type'      => 'page',
			    'posts_per_page' => -1,
			    'post_parent'    => $parent,
			    'order'          => 'ASC',
			    'orderby'        => 'menu_order'
			 );


			$parent = new WP_Query( $args );

			if ( $parent->have_posts() ) {

				?><div class="inpage-subnav"><?php

				print $first_link;

			    while ( $parent->have_posts() ) { 
			    	$parent->the_post(); 
			    	?>
			            <a <?php if($post->ID == $currentID){ print 'class="here" '; } ?>href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"><?php the_title(); ?></a>
				    <?php
				}

				print $last_link;
				?>
				</div><?php

			}

			wp_reset_postdata();

        }

		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', $content_type );

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
