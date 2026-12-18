<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Puzzled_Pint
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php 
	if ( !has_post_thumbnail() ) {
		?>
			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<img width="278" height="300" src="/wp-content/uploads/2022/12/pp-upcoming-polaroid-278x300.png" class="attachment-medium size-medium wp-post-image" alt="August 2022" decoding="async" srcset="/wp-content/uploads/2022/12/pp-upcoming-polaroid-278x300.png 278w, /wp-content/uploads/2022/12/pp-upcoming-polaroid.png 373w" sizes="(max-width: 278px) 100vw, 278px">
			</a>
		<?php
	} else {
		puzzled_pint_post_thumbnail('medium');
	}

	?>

	<header class="entry-header">
		<?php
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			?>
	</header><!-- .entry-header -->

<?php /*
	<div class="entry-content">
		<?php
		the_excerpt(
			sprintf(
				wp_kses(
					__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'puzzled-pint' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			)
		);

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'puzzled-pint' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
		<?php //puzzled_pint_entry_footer(); ?>
	</footer><!-- .entry-footer -->
<?php 
 */ 
?>
</article><!-- #post-<?php the_ID(); ?> -->
