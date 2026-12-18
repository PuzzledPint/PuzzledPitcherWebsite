<?php
/**
 * Template part for displaying events
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Puzzled_Pint
 */

?>



<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header<?php if(has_post_thumbnail()){ echo ' with-thumb'; } ?>">
		<?php 
		if(has_post_thumbnail()) {
			?>
		<div class="post-thumbnail">
				<?php the_post_thumbnail('medium'); ?>
		</div>
		<?php 
		}
		?>
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header><!-- .entry-header -->

	<div class="entry-content">
		<?php
		the_content();
		?>
	</div><!-- .entry-content -->


	<?php 
	$pre_event = true;
	$locations_display = 'd-none';
	$show_location_puzzle = false;

	global $EM_Event;
	$start_date_txt = '2999-12-31';
	if( $EM_Event->event_start_date ){
		$start_date_txt = $EM_Event->event_start_date;
	}
    $timezone = new DateTimeZone('UTC');
    $now = new DateTime('now', $timezone );

    if( get_field('location_auto', $post_ID) ){
      $show_loc_date = DateTime::createFromFormat('Y-m-d H:i:s', $start_date_txt . ' 00:00:00', $timezone);
      $show_loc_when = '4 days + 3 hours';
      if( get_field('display_location_puzzle_when', 'option') ){
        $show_loc_when = get_field('display_location_puzzle_when', 'option');
      }
      $show_loc_date->sub(DateInterval::createFromDateString($show_loc_when)); // For a Tuesday event, show from 21:00 UTC on the previous Thursday
      if( $now > $show_loc_date ){
        $show_location_puzzle = true;
      }
    } elseif( get_field('locations_ready', $post_ID) ){
      $show_location_puzzle = true;
    }

	if( get_field('post_event_auto') ){
		$reveal_date = DateTime::createFromFormat('Y-m-d H:i:s', $start_date_txt . ' 00:00:00', $timezone);
		$reveal_when = '1 day + 8 hours';
		if( get_field('display_solutions_when', 'option') ){
			$reveal_when = get_field('display_solutions_when', 'option');
		}

		$reveal_date->add(DateInterval::createFromDateString($reveal_when));
		if( $now > $reveal_date ){
			$pre_event = false;
			$locations_display = '';
		}
	} elseif( get_field('post_event_manual') ){
		$pre_event = false;
		$locations_display = 'd-block';
	}

	if(!$pre_event){
		?>
		<style type="text/css">
			.em-event-where {
				display: none !important;
			}
			.em-item-meta-line.em-event-time.em-event-meta-datetime {
			    display: none !important;
			}
		</style>
		<?php
	}

	if( !$show_location_puzzle ){
		?>
		<div id="location-intro">
			<h2>Where is Puzzled Pint held?</h2>
			<p>Puzzled Pint is held in a number of venues around the world, and they change each month. The locations for this event (and the <abbr title="a puzzle in the theme of this event that you need to solve to view the locations">location puzzle</abbr>) will be available nearer the event date.</p>
		</div>
		<?php 
	} else {
		if(!$pre_event){
			?>
			<div class="post-event-content">
				<?php
					the_field('post_event_content'); 
				?>
			<h2>Need a little help to solve the puzzles?</h2>
				<p>If you are new to Puzzled Pint or just looking for general help then check out <a href="/wp-content/uploads/2022/12/Puzzling_Basics.pdf" target="_blank">Puzzling Basics</a> for tips on how to tackle these style of puzzles. For some puzzles, the <a href="/wp-content/uploads/2022/12/Code_Sheet.pdf" target="_blank">Code Sheet</a> is very helpful.</p>

			</div>
			<?php
		} else {
			?>


			<div id="location-intro">

				<h2>Where is Puzzled Pint held?</h2>
				<p>Puzzled Pint is held in a number of venues around the world, and they change each month. To view the locations for this event you need to solve the <strong>location puzzle</strong> (don't worry, there are hints available if you need them).</p>

				<div class="location-puzzle-container">
				<div class="location-puzzle">
				<h3>Location Puzzle</h3>
					<?php
						the_field('location_puzzle_question'); 
					?>
					<div class="answer-entry">
						<form><label>Type your answer in below and press 'Submit Answer':
						<br/><input type="text" id="answer-value" /></label> <input type="submit" id="answer-submit" value="Submit Answer" /></form>
						<div id="location-puzzle-feedback" class="toast d-none"></div>
						<p class="no-time">Not got time for the location puzzle right now? We hear you, life can be hectic! Just <a href="#locations-list" id="location-puzzle-skip">click here to reveal the locations</a>.</p>
					</div>

				</div>

				<div class="location-hints">
					<h3>Need a little help?</h3>
					<p>If you are new to Puzzled Pint or just looking for general help then check out <a href="/wp-content/uploads/2022/12/Puzzling_Basics.pdf" target="_blank">Puzzling Basics</a> for tips on how to tackle these style of puzzles. For some puzzles, the <a href="/wp-content/uploads/2022/12/Code_Sheet.pdf" target="_blank">Code Sheet</a> is very helpful.</p>
					<?php 
					$hint_counter = 1;
					echo '<ol>';
					if( have_rows('location_puzzle_hints') ){
					    while ( have_rows('location_puzzle_hints') ) {
					    	the_row();
					        $hint_text = get_sub_field('location_puzzle_hint');
					        echo '<li>Hint ' . $hint_counter . ': <a href="#sp-' . $hint_counter . '" id="sp-' . $hint_counter . '" class="spoiler">' . $hint_text . '</a></li>';
					        $hint_counter++;
					    }
					}
					echo '<li>Answer: <a href="#sp-' . $hint_counter . '" id="sp-' . $hint_counter . '" class="spoiler location-puzzle-answer">' . get_field('location_puzzle_answer') . '</a></li>';
				    echo "</ol>";
					?>
				</div>
			</div>


				<div id="location-answer" class="d-none">
					<span class="location-puzzle-success-message">The correct answer is:</span> <span class="answer-display">
					<?php
						the_field('location_puzzle_answer'); 
					?>
					</span>
				</div>



				<div class="location-post-correct d-none">
					<?php
						the_field('location_puzzle_correct'); 
					?>
				</div>
			<?php 
		}
		?>

		<div id="locations-list" class="<?php echo $locations_display; ?>">
			<h2>Locations</h2>
			<?php 
			if(!$pre_event){
				?>
			<p>The locations for this event were:</p>
				<?php 
			}
			?>

			<div id="legacy-locations"></div>
		</div>

		<?php 
	}
	?>



	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'puzzled-pint' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
