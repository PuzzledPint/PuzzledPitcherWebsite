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

		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', $content_type );

		endwhile; // End of the loop.

        $event_header_html = '<h2>The current Puzzled Pint event is…</h2>';
        $next_event_html = do_shortcode('[events_list limit="1" scope="today"]<article class="upcoming-event upcoming-event-hp"><div class="ribbon ribbon-top-right d-none"><a href="#">puzzle posted</a></div><header class="entry-header">{has_image}<a href="#_EVENTURL">#_EVENTIMAGE{medium}</a>{/has_image}</header><div class="entry-content"><h3 class="entry-title">#_EVENTLINK</h3><div class="em-event-meta em-item-meta"><div class="em-item-meta-line em-event-date em-event-meta-datetime"><i class="fa-regular fa-calendar"></i> #_EVENTDATES</div></div>#_EVENTEXCERPT<p><a href="#_EVENTURL">Read more...</a></p></div></article>[/events_list]');
        if($next_event_html == "No Events"){
            $event_header_html = '<h2>The next Puzzled Pint event is…</h2>';
            $next_event_html = do_shortcode('[events_list limit="1" scope="future"]<article class="upcoming-event upcoming-event-hp"><div class="ribbon ribbon-top-right d-none"><a href="#">puzzle posted</a></div><header class="entry-header">{has_image}<a href="#_EVENTURL">#_EVENTIMAGE{medium}</a>{/has_image}</header><div class="entry-content"><h3 class="entry-title">#_EVENTLINK</h3><div class="em-event-meta em-item-meta"><div class="em-item-meta-line em-event-date em-event-meta-datetime"><i class="fa-regular fa-calendar"></i> #_EVENTDATES</div></div>#_EVENTEXCERPT<p><a href="#_EVENTURL">Read more...</a></p></div></article>[/events_list]');
        }
        if($next_event_html != "No Events"){
            echo $event_header_html;
            echo $next_event_html;
        }

        ?>


        <h2>Puzzled Pint takes place in:</h2>

        <div class="is-layout-flex wp-container-3 wp-block-columns hp-cities">

            <?php

            $args = [
                'post_type' => 'city',
                'posts_per_page' => -1,
            ];

            $the_query = new WP_Query( $args );

            $locations = [];

            // The Loop
            if ( $the_query->have_posts() ) {
                while ( $the_query->have_posts() ) {
                    $the_query->the_post();

                    $locations[] = [
                        'name' => get_the_title(),
                        'permalink' => get_the_permalink(),
                        'country' => get_field('country'),
                        'region' => get_field('region'),
                    ];

                }
            } else {
                // no posts found
            }
            /* Restore original Post Data */
            wp_reset_postdata();

            usort($locations, function ($a, $b) {
                return $a['country'] <=> $b['country'];
            });

            $locationsByCountry = [];
            $lastCountry = "";
            foreach($locations as $location){
                if( $location['country'] != $lastCountry ){
                    if(!isset($locationsByCountry[$location['country']])){
                        $locationsByCountry[$location['country']] = [];
                    }
                    $lastCountry = $location['country'];
                }
                if($location['region'] == ''){
                    $location['region'] = 'zz';
                }
                $locationsByCountry[$location['country']][] = $location;
            }

            $countryList = array_keys($locationsByCountry);
            foreach( $countryList as $country ){
                usort($locationsByCountry[$country], function ($a, $b) {
                    return strcmp($a['region'], $b['region']);
                });
            }

            $locationsByRegion = [];
            foreach($locationsByCountry as $country => $locations){
                $locationsByRegion[$country] = [];
                $lastRegion = "";
                foreach($locations as $location){
                    if( $location['region'] != $lastRegion ){
                        if(!isset($locationsByRegion[$country][$location['region']])){
                            $locationsByRegion[$country][$location['region']] = [];
                        }
                        $lastRegion = $location['region'];
                    }
                    $locationsByRegion[$country][$location['region']][] = $location;
                }
            }


            foreach( $countryList as $country ){

                $regionList = array_keys($locationsByRegion[$country]);

                foreach($regionList as $region){

                    usort($locationsByRegion[$country][$region], function ($a, $b) {
                        return strcmp($a['name'], $b['name']);
                    });

                }

            }

            print '<div class="is-layout-flow wp-block-column">';

            $country = 'USA';
            $byRegion = $locationsByRegion[$country];

            print '<h3>' . $country . '</h3>';

                $lastRegion = "";
                foreach($byRegion as $region => $locations){
                    if($region != $lastRegion){
                        if($lastRegion != ""){
                            print '</ul>';
                        }
                        if($region != 'zz'){
                            print '<h4>' . $region . '</h4>';
                        }
                        print '<ul>';
                        $lastRegion = $region;
                    }
                    foreach($locations as $location){
                        print '<li><a href="' . $location['permalink'] . '">' . $location['name'] . '</a></li>';
                    }
                }
                print '</ul>';


            print '</div>';

            print '<div class="is-layout-flow wp-block-column">';

            unset($locationsByRegion[$country]);

            print '<h3>Around the world</h3>';

            $lastCountry = "";
            foreach($locationsByRegion as $country => $byRegion){
                if($country != $lastCountry){
                    print '<h4>' . $country . '</h4>';
                    $lastCountry = $country;
                }
                $lastRegion = "";
                foreach($byRegion as $region => $locations){
                    if($region != $lastRegion){
                        if($lastRegion != ""){
                            print '</ul>';
                        }
                        if($region != 'zz'){
                            print '<h5>' . $region . '</h5>';
                        }
                        print '<ul>';
                        $lastRegion = $region;
                    }
                    foreach($locations as $location){
                        print '<li><a href="' . $location['permalink'] . '">' . $location['name'] . '</a></li>';
                    }
                }
                print '</ul>';
            }


            ?>
        </div>

    </div>




	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
