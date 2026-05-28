<?php

/**
 * Common functions 
 */

/**
 * Gets the settings, sets defaults etc
 */
function jemxp_get_settings(){
	$settings = get_option(JEM_XPRO_DOMAIN);


	//ok lets check they are set, if not lets set them to defaults
	//we use this array, makes it very easy to add new ones
	global $current_user;
	$defaults= array(
			"filename"			=> "woo-export.csv",
			"date_format" 		=> "Y/m/d",
			"encoding" 			=> "UTF-8",
			"delimiter"			=> ",",
			"field_defaults" 	=> array(),   //need to make this entity specific???!!!
			"time_limit"		=> "",
			"mime_version"		=> "MIME-Version: 1.0",
			"email_from"		=> $current_user->user_email,
            "line_break"        => '\r\n'

	);



	foreach($defaults as $key => $value){
		if(empty($settings[$key])){
			$settings[$key] = $value;
		}
	}

	//If no setting for content type make a default otherwise us it
	if(empty($settings["content_type"])){
		$settings["content_type"] = "text/plain; charset=\"" . $settings['encoding'] ."\"";

	} else {
		$settings["content_type"] = $settings['content_type'];

	}

	return $settings;
	
}

/**
 * Gets the relevent archive posts (if any)
 * Returns the posts or null for no posts
 */
function jemxp_get_archive_posts(){
	$postType = 'attachment';
	//$metaKey = '_jemxp_archive';
	$args = array(
			'post_type' => $postType,
			'post_mime_type' => array( 'text/csv' ),
			//'meta_key' => $metaKey,
			'meta_value' => null,
			'post_status' => 'any',
			'posts_per_page' => -1
	);
	
	$files = get_posts( $args );
	return $files;
}

/**
 * Creates an html output for meta data
 * @param $meta_data - the meta data, assumes you have already got it
 * @return string - html data
 */
function  jemxp_explode_meta_to_html($meta_data){

	$html = "";

	foreach($meta_data as $meta_name => $val){

		if( count( maybe_unserialize( $val ) ) == 1 ){
			$val = $val[0];

		}

		$val = maybe_unserialize( $val );

		//is the val an array?
		if(is_array($val)){
			$html .= "<TR><TD style='width: 20%;'>{$meta_name}</TD><TD></TD></TR>";

			foreach($val as $child_name => $child_val){
				$html .= "<TR><TD>{$child_name}</TD><TD></TD></TR>";
				//get it in a nice format
				if(is_array(maybe_unserialize($child_val)) && count(maybe_unserialize($child_val)) == 1){
					$child_val = $child_val[0];
				}

				maybe_unserialize($child_val);

				//possible for children to be arrays as well!!!
				if(is_array($child_val)){
					foreach($child_val as $grandchild_name => $grandchild_val){
						$html .= "<TR><TD>---{$grandchild_name}</TD><TD>{$grandchild_val}</TD></TR>";
					}
				} else {
					$html .= "<TR><TD>---{$child_name}</TD><TD>{$child_val}</TD></TR>";

				}

			}
		} else {
			$html .= "<TR><TD style='width: 20%;'>{$meta_name}</TD><TD>{$val}</TD></TR>";

		}

	}


	return $html;

}

if ( ! function_exists('jem_write_log')) {
	function jem_write_log ( $log )  {
		if ( is_array( $log ) || is_object( $log ) ) {
			error_log( print_r( $log, true ) );
		} else {
			error_log( $log );
		}
	}
}

?>