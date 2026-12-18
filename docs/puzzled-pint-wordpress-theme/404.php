<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Puzzled_Pint
 */

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'puzzled-pint' ); ?></h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p>It looks like nothing was found at this web address. If you you got this error while looking for an older puzzle then you should be able to find it on our <a href="https://github.com/PuzzledPint/puzzled_pint_archives/tree/main/archives" target="_blank">archives on GitHub</a> – if you were looking for something else then why not try a search?</p>

					<?php
					get_search_form();
					?>


			</div><!-- .page-content -->
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
