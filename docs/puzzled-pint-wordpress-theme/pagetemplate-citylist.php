<?php
/*
Template Name: City List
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


		<div class="city-list">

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

			$lastCountry = "";
			foreach($locationsByRegion as $country => $byRegion){
				if($country != $lastCountry){
					print '<h2>' . $country . '</h2>';
					$lastCountry = $country;
				}
				$lastRegion = "";
				foreach($byRegion as $region => $locations){
					if($region != $lastRegion){
						if($lastRegion != ""){
							print '</ul>';
						}
						if($region != 'zz'){
							print '<h3>' . $region . '</h3>';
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

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
