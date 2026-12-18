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
				<h1 class="page-title">Puzzle Archive</h1>
				<div class="archive-description"><p>Here is the record of the puzzles from our past events – you can find the list of <a href="/upcoming-events/">upcoming events here</a>.</p><p>All our puzzles published after August 2022 are here in the Puzzle Archive. The earlier puzzles (dating back to the founding of Puzzled Pint) can be found in <a href="/the-vaults/">The Vaults</a>.</p></div>
			</header><!-- .page-header -->

			<div class="puzzle-archive">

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

			?>
			</div>
			<?php

			the_posts_navigation([
				'prev_text' => 'Older puzzles',
				'next_text' => 'Newer puzzles',
			]);

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
