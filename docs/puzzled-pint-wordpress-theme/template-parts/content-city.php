<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Puzzled_Pint
 */

$fields = get_fields();

/*
print "<pre>";
print_r($fields);
print "</pre>";
*/

$linkMatches = [
	'MeetUp' => ['meetup.com',false], // match, show href
	'Instagram' => ['instagram.com',false], // match, show href
];

$cityLinks = false;
if($fields['twitter'] || $fields['facebook'] || $fields['mastodon'] || $fields['other_link_1']  || $fields['other_link_2']){
	$cityLinks = '';
	if($fields['twitter']){
		$cityLinks .= '<span class="network-chip"><span class="network">Twitter:</span> ';
		$cityLinks .= '<a href="' . $fields['twitter'] . '" target="_blank" rel="noopener noreferer">';

		$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['twitter']);
		if(substr($linkText, -1) == '/'){
			$linkText = substr($linkText, 0, strlen($linkText) - 1);
		}
		$linkTextArr = explode('/', $linkText);
		$linkText = '@' . $linkTextArr[1];
		$cityLinks .= $linkText;
		$cityLinks .= '</a>';
		$cityLinks .= '</span>';
	}
	if($fields['facebook']){
		$cityLinks .= '<span class="network-chip"><span class="network"><a href="' . $fields['facebook'] . '" target="_blank" rel="noopener noreferer">Facebook</a></span></span>';
	}
	if($fields['mastodon']){
		$cityLinks .= '<span class="network-chip"><span class="network">Mastodon:</span> ';
		$cityLinks .= '<a href="' . $fields['mastodon'] . '" target="_blank" rel="noopener noreferer">';

		$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['mastodon']);
		if(substr($linkText, -1) == '/'){
			$linkText = substr($linkText, 0, strlen($linkText) - 1);
		}
		$linkTextArr = explode('/@', $linkText);
		$linkText = '@' . $linkTextArr[1] . '@' . $linkTextArr[0];
		$cityLinks .= $linkText;
		$cityLinks .= '</a>';
		$cityLinks .= '</span>';
	}
	if($fields['other_link_1']){
		$linked = false;
		foreach($linkMatches as $name => $match){
			if( strpos($fields['other_link_1'], $match[0]) !== false ){
				if($match[1]){
					$cityLinks .= '<span class="network-chip"><span class="network">' . $name . ':</span> ';
					$cityLinks .= '<a href="' . $fields['other_link_1'] . '" target="_blank" rel="noopener noreferer">';
					$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['other_link_1']);
					if(substr($linkText, -1) == '/'){
						$linkText = substr($linkText, 0, strlen($linkText) - 1);
					}
					$cityLinks .= $linkText;
					$cityLinks .= '</a>';
					$cityLinks .= '</span>';
				} else {
					$cityLinks .= '<span class="network-chip"><span class="network"><a href="' . $fields['other_link_1'] . '" target="_blank" rel="noopener noreferer">' . $name . '</a></span></span>';
				}
				$linked = true;
				break;
			}
		}
		if(!$linked){
			$cityLinks .= '<span class="network-chip"><span class="network">';
			$cityLinks .= '<a href="' . $fields['other_link_1'] . '" target="_blank" rel="noopener noreferer">';
			$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['other_link_1']);
			if(substr($linkText, -1) == '/'){
				$linkText = substr($linkText, 0, strlen($linkText) - 1);
			}
			$cityLinks .= $linkText;
			$cityLinks .= '</a>';
			$cityLinks .= '</span></span>';
		}
	}

	if($fields['other_link_2']){
		$linked = false;
		foreach($linkMatches as $name => $match){
			if( strpos($fields['other_link_2'], $match[0]) !== false ){
				if($match[1]){
					$cityLinks .= '<span class="network-chip"><span class="network">' . $name . ':</span> ';
					$cityLinks .= '<a href="' . $fields['other_link_2'] . '" target="_blank" rel="noopener noreferer">';
					$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['other_link_2']);
					if(substr($linkText, -1) == '/'){
						$linkText = substr($linkText, 0, strlen($linkText) - 1);
					}
					$cityLinks .= $linkText;
					$cityLinks .= '</a>';
					$cityLinks .= '</span>';
				} else {
					$cityLinks .= '<span class="network-chip"><span class="network"><a href="' . $fields['other_link_2'] . '" target="_blank" rel="noopener noreferer">' . $name . '</a></span>';
				}
				$linked = true;
				break;
			}
		}
		if(!$linked){
			$cityLinks .= '<span class="network-chip"><span class="network">';
			$cityLinks .= '<a href="' . $fields['other_link_2'] . '" target="_blank" rel="noopener noreferer">';
			$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['other_link_2']);
			if(substr($linkText, -1) == '/'){
				$linkText = substr($linkText, 0, strlen($linkText) - 1);
			}
			$cityLinks .= $linkText;
			$cityLinks .= '</a>';
			$cityLinks .= '</span></span>';
		}
	}

	if($fields['email_address']){
		$linked = false;
		foreach($linkMatches as $name => $match){
			if( strpos($fields['email_address'], $match[0]) !== false ){
				if($match[1]){
					$cityLinks .= '<span class="network-chip"><span class="network">' . $name . ':</span> ';
					$cityLinks .= '<a href="mailto:' . $fields['email_address'] . '" target="_blank" rel="noopener noreferer">';
					//$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['email_address']);
					$linkText = $fields['email_address'];
					//if(substr($linkText, -1) == '/'){
					//	$linkText = substr($linkText, 0, strlen($linkText) - 1);
					//}
					$cityLinks .= $linkText;
					$cityLinks .= '</a>';
					$cityLinks .= '</span>';
				} else {
					$cityLinks .= '<span class="network-chip"><span class="network"><a href="' . $fields['other_link_2'] . '" target="_blank" rel="noopener noreferer">' . $name . '</a></span>';
				}
				$linked = true;
				break;
			}
		}
		if(!$linked){
			$cityLinks .= '<span class="network-chip"><span class="network">';
			$cityLinks .= '<a href="mailto:' . $fields['email_address'] . '" target="_blank" rel="noopener noreferer">';
			//$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $fields['email_address']);
			$linkText = $fields['email_address'];
			//if(substr($linkText, -1) == '/'){
			//	$linkText = substr($linkText, 0, strlen($linkText) - 1);
			//}
			$cityLinks .= $linkText;
			$cityLinks .= '</a>';
			$cityLinks .= '</span></span>';
		}
	}
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		if ( is_singular() ) {
			$title_prefix = '<h1 class="entry-title">';
			if($cityLinks){
				$title_prefix = '<h1 class="entry-title with-links">';
			}
			the_title( $title_prefix, '</h1>' );
			if($cityLinks){
				print '<div class="city-links">' . $cityLinks . '</div>';
			}
		} else {
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		}
?>	
	</header><!-- .entry-header -->

<?php 

	$cityPhotoAvatar = false;

	if(isset($fields['photo_avatar']) && is_array($fields['photo_avatar']) && count($fields['photo_avatar']) > 0){
		$cityPhotoAvatar = wp_get_attachment_image( $fields['photo_avatar']['ID'], 'large' );
	}
?>

	<div class="entry-content entry-content-city<?php if( $cityPhotoAvatar ){ echo ' with-img'; } ?>">
		<?php
		if( $cityPhotoAvatar ){
			print $cityPhotoAvatar;
		}
		print '<div>';
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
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
		print '</div>';

		?>
	</div><!-- .entry-content -->

	<?php
		if(is_array($fields['game_controllers']) && count($fields['game_controllers']) > 0){
			?>
			<h2>Game Controllers</h2>
			<?php 
			foreach($fields['game_controllers'] as $game_controller){
				?>
				<section class="game-controller">
				<?php 


				$gcLinks = false;
				if($game_controller['twitter'] || $game_controller['facebook'] || $game_controller['mastodon'] || $game_controller['other_link_1']  || $game_controller['other_link_2']){
					$gcLinks = '';
					if($game_controller['twitter']){
						$gcLinks .= '<span class="network-chip"><span class="network">Twitter:</span> ';
						$gcLinks .= '<a href="' . $game_controller['twitter'] . '" target="_blank" rel="noopener noreferer">';

						$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['twitter']);
						if(substr($linkText, -1) == '/'){
							$linkText = substr($linkText, 0, strlen($linkText) - 1);
						}
						$linkTextArr = explode('/', $linkText);
						$linkText = '@' . $linkTextArr[1];
						$gcLinks .= $linkText;
						$gcLinks .= '</a>';
						$gcLinks .= '</span>';
					}
					if($game_controller['facebook']){
						$gcLinks .= '<span class="network-chip"><span class="network"><a href="' . $game_controller['other_link_1'] . '" target="_blank" rel="noopener noreferer">Facebook</a></span></span>';
					}
					if($game_controller['mastodon']){
						$gcLinks .= '<span class="network-chip"><span class="network">Mastodon:</span> ';
						$gcLinks .= '<a href="' . $game_controller['mastodon'] . '" target="_blank" rel="noopener noreferer">';

						$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['mastodon']);
						if(substr($linkText, -1) == '/'){
							$linkText = substr($linkText, 0, strlen($linkText) - 1);
						}
						$linkTextArr = explode('/@', $linkText);
						$linkText = '@' . $linkTextArr[1] . '@' . $linkTextArr[0];
						$gcLinks .= $linkText;
						$gcLinks .= '</a>';
						$gcLinks .= '</span>';
					}
					if($game_controller['other_link_1']){
						$linked = false;
						foreach($linkMatches as $name => $match){
							if( strpos($game_controller['other_link_1'], $match[0]) !== false ){
								if($match[1]){
									$gcLinks .= '<span class="network-chip"><span class="network">' . $name . ':</span> ';
									$gcLinks .= '<a href="' . $game_controller['other_link_1'] . '" target="_blank" rel="noopener noreferer">';
									$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['other_link_1']);
									if(substr($linkText, -1) == '/'){
										$linkText = substr($linkText, 0, strlen($linkText) - 1);
									}
									$gcLinks .= $linkText;
									$gcLinks .= '</a>';
									$gcLinks .= '</span>';
								} else {
									$gcLinks .= '<span class="network-chip"><span class="network"><a href="' . $game_controller['other_link_1'] . '" target="_blank" rel="noopener noreferer">' . $name . '</a></span></span>';
								}
								$linked = true;
								break;
							}
						}
						if(!$linked){
							$gcLinks .= '<span class="network-chip"><span class="network">';
							$gcLinks .= '<a href="' . $game_controller['other_link_1'] . '" target="_blank" rel="noopener noreferer">';
							$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['other_link_1']);
							if(substr($linkText, -1) == '/'){
								$linkText = substr($linkText, 0, strlen($linkText) - 1);
							}
							$gcLinks .= $linkText;
							$gcLinks .= '</a>';
							$gcLinks .= '</span></span>';
						}
					}

					if($game_controller['other_link_2']){
						$linked = false;
						foreach($linkMatches as $name => $match){
							if( strpos($game_controller['other_link_2'], $match[0]) !== false ){
								if($match[1]){
									$gcLinks .= '<span class="network-chip"><span class="network">' . $name . ':</span> ';
									$gcLinks .= '<a href="' . $game_controller['other_link_2'] . '" target="_blank" rel="noopener noreferer">';
									$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['other_link_2']);
									if(substr($linkText, -1) == '/'){
										$linkText = substr($linkText, 0, strlen($linkText) - 1);
									}
									$gcLinks .= $linkText;
									$gcLinks .= '</a>';
									$gcLinks .= '</span>';
								} else {
									$gcLinks .= '<span class="network-chip"><span class="network"><a href="' . $game_controller['other_link_2'] . '" target="_blank" rel="noopener noreferer">' . $name . '</a></span>';
								}
								$linked = true;
								break;
							}
						}
						if(!$linked){
							$gcLinks .= '<span class="network-chip"><span class="network">';
							$gcLinks .= '<a href="' . $game_controller['other_link_2'] . '" target="_blank" rel="noopener noreferer">';
							$linkText = str_replace(['https://www.','http://www.','https://','http://',], '', $game_controller['other_link_2']);
							if(substr($linkText, -1) == '/'){
								$linkText = substr($linkText, 0, strlen($linkText) - 1);
							}
							$gcLinks .= $linkText;
							$gcLinks .= '</a>';
							$gcLinks .= '</span></span>';
						}
					}

				}

				print '<header>';

				print '<h3';
				if($gcLinks){
					print ' class="with-links"';
				}
				print '>' . $game_controller['name'] . '</h3>';
				if($gcLinks){
					print '<div class="gc-links">' . $gcLinks . '</div>';
				}

				print '</header>';

				$gcPhotoAvatar = false;

				if(isset($game_controller['photo_avatar']) && is_array($game_controller['photo_avatar']) && count($game_controller['photo_avatar']) > 0){
					$gcPhotoAvatar = wp_get_attachment_image( $game_controller['photo_avatar']['ID'], 'large' );
				}
			?>

				<div class="gc-content<?php if( $gcPhotoAvatar ){ echo ' with-img'; } ?>">
					<?php
					if( $gcPhotoAvatar ){
						print $gcPhotoAvatar;
					}
					print '<div>';

					print apply_filters( 'the_content', $game_controller['description'] );

					print '</div>';

					?>
				</div>

				</section>
				<?php 
			}
		} 
	?>

</article><!-- #post-<?php the_ID(); ?> -->
