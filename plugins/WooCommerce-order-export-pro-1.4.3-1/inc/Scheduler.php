<?php

/**
 * The main class that runs scheduled queries 
 * @author JEM Marketing LLC
 *
 */
include_once 'functions.php';

class JEM_export_pro_scheduler{
	
	//Archive DIR
	
	
	/**
	 * CONSTRUCTOR
	 */
	public function __construct(){
		$x=1;
		
	}
	
	
	/**
	 * Runs the query for a particular entity
	 * @param unknown $ent
	 */
	public function run_query_for_entiity($ent){
		
		
		//OK lets create the object for the entity
		
		$obj = new $ent;
		
		
		//lets get the schedule settings for this entity
		$sett = get_option(JEM_XPRO_DOMAIN .'_' . $ent . '_schedule');

		error_log(print_r($sett) );
		//check there are settings
		if(!$sett){
			return;
		}

		
		//get the settings - this includes the defaults and save them in the object
		$settings = jemxp_get_settings();
		$obj->settings = $settings;
		
		//First what fields are we exporting?
		if($sett['fields'] == 'all'){
			//exporting ALL fields, loop thru and add them to fields to export
			$fields = array();
			foreach ($obj->fields as $key => $bal){
				$fields[$key] = $key;	
			}
			
			$obj->fieldsToExport = $fields;
			
		} else {
			//need to load the list of custom fields


			
			$fields = array();
			//exporting DEFAULT fields, loop thru and add the default fields to export
			foreach ($obj->fields as $key => $bal){
				if(isset($settings['field_defaults'][$obj->id][$key])){
					$fields[$key] = $key;
						
				}
			}
				
			$obj->fieldsToExport = $fields;


			//Lets load any meta data for Orders & Products
			if($ent == "Order"){
				$obj->meta = $settings['meta']['Order'];
				$obj->product = $settings['product']['Order'];
				$obj->item_meta = $settings['item_meta']['Order'];
			}

			if($ent == "Product"){
				//Load the values into the object
				//Simon June 1 2016
				//If there is no meta, avoid the warning!
                $obj->meta = ( isset($settings['meta']['Product']) ? $settings['meta']['Product'] : '' );
                $obj->custom =  ( isset($settings['custom']['Product']) ? $settings['custom']['Product'] : '' );
			}

		}
		
		
		//set the filters
		$obj->filters = $sett['filters'];

		//create the file name - this is the name stored on our server, we use the netity & date time
		$dir = wp_upload_dir();
		$shortFileName = 'JEM_sched_' . $obj->id . '_' .  date("Y-m-d-H-i-s") .'.csv';
		$fileName = $dir['basedir'] . '/' . $shortFileName;
		$file = fopen( $fileName, 'w+');

		
		//ok lets run this bad boy
		$ret = $obj->run_query($file);
		
		if($ret === false){

			fclose($fileName);
			unlink($fileName);
			return;
		
				
		}
		
		fclose($file);
		
		//ok we have a file, now what do we do with it?
		error_log('print?"');
		error_log($sett['delivery']);

		if($sett['delivery'] == 'email'){

						//Simon June 1 2016
			//Get the email settings for the headers and use them

			$email_settings = jemxp_get_settings();

			//craft the email
			$headers = $email_settings['mime_version'] . $email_settings['line_break'] .
				"From: " . $email_settings['email_from'] . $email_settings['line_break'] .
				"Content-Type: " . $email_settings['content_type'] . $email_settings['line_break'];

			//error_log('Emailing using headers:' . $headers);

			//add attachment
			$attachments = array( $fileName);
			//$headers = 'From: WooCommerce Order Export+' . "\r\n";

			wp_mail( $sett['email'], 'Order Export+ Scheduled Export', 'Here is your file from your scheduled export.', $headers, $attachments );
			
		}

		
		//change the filename to what the user wants
		$newFileName = $settings['filename'];

		$newFileName = str_replace('{{date}}', date('Y_m_d'), $newFileName);
		$newFileName = str_replace('{{time}}', date('H_i_s'), $newFileName);
		$newFileName = str_replace('{{type}}', $obj->id, $newFileName);
		
		$shortFileName = $newFileName;
		
		$newFileName = $dir['basedir'] . '/' . $newFileName;
		
		rename($fileName, $newFileName);
			
		//save it as an attachment
		$args = array(
				'post_title' => $shortFileName,
				'post_type' => 'jemxp_archive',
				'post_mime_type' => 'text/csv'
		);
		
		$post_ID = wp_insert_attachment( $args, $newFileName );
		
		if( is_wp_error( $post_ID ) ){
			error_log( sprintf( '[JEM-exporter-Prp] wp_insert_attachment() - %s: %s', $newFileName, $post_id->get_error_message() ) );
			return;
		}
		
		//now delete the original file
		//unlink($newFileName);
		
		//add the META data to the post
		
		add_post_meta( $post_ID, '_jemxp_entity', $obj->id );
		add_post_meta( $post_ID, '_jemxp_run_date', date('Y-m-d H:i:s') );
				
			
		
	}
	
	
	
	
	
	
}