<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Puzzled_Pint
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<?php

				$titled = false;
				if ( is_post_type_archive() ) {
					if( post_type_archive_title( '', false ) == "Archive Puzzles"){
						echo '<h1 class="page-title">The Vaults</h1>';
						echo '<div class="archive-description">The Vaults is where you will find all our puzzles from events before September 2022.</div>';
						$titled = true;
					}
				}

				if(!$titled){
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
				}
				?>
			</header><!-- .page-header -->

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				$template_subpart = get_post_type();
				if( $template_subpart === 'event' ){
					$template_subpart = 'event-archive';
				}
				get_template_part( 'template-parts/content', $template_subpart );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
