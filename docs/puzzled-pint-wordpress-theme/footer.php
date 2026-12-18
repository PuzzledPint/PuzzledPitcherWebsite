<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Puzzled_Pint
 */

?>

  <?php
    $show_location_puzzle = false;
    if(is_front_page()){
      $next_events = EM_Events::get( array('limit'=>1,'scope'=>'today') );
      if(!$next_events || count($next_events) == 0){
        $next_events = EM_Events::get( array('limit'=>1,'scope'=>'future') );
      }
      if($next_events && count($next_events) > 0 ){
        $event = $next_events[0];
        $post_ID = $event->post_id;
        $event_link = get_permalink( $post_ID );
        $start_date_txt = '2999-12-31';
        if( $event->event_start_date ){
          $start_date_txt = $event->event_start_date;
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

      }
    } 
  ?>


	<footer id="colophon" class="site-footer">
    <div class="content-width">
      <a href="#" id="mode-switch"><i class="fa-regular fa-sun"></i> switch to light mode</a>
      </div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
<script>
window.onload = function() {
  // Stop href="#hashtarget" links jumping around the page
  // See https://medium.com/@pimterry/better-css-only-tabs-with-target-7886c88deb75
//  let hashLinks = document.querySelectorAll("a[href^='#']"); // general case
  let hashLinks = document.querySelectorAll(".spoiler");
  [].forEach.call(hashLinks, function (link) {
    link.addEventListener("click", function (event) {
      event.preventDefault();
      link.classList.add('spoiler-revealed');
      history.pushState({}, "", link.href);
      history.pushState({}, "", link.href);
      history.back();
    });
  });

  <?php
  if( $show_location_puzzle ){
  ?>
  const ribbon = document.querySelector('.ribbon');
  if(ribbon){
    ribbon.classList.remove('d-none');
    document.querySelector('.ribbon a').href = '<?php echo $event_link; ?>#location-intro';
  }

  <?php 
  }
  ?>
  
};
</script>
</body>
</html>
