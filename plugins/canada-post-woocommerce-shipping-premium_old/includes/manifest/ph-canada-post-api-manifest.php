<form method="post" action="<?php echo $_SERVER['REQUEST_URI'];?>">

	<style type="text/css">
		p {
			display: block;
			margin-top: 1em;
			margin-bottom: 1em;
			margin-left: 0;
			margin-right: 0;
			font-size: 1.2em;
		}
		.api_manifest_from_date_error {
			color: red;
			font-size: small;
			vertical-align: sub;
			display: none;
		}
	</style>

	<div class="wrap"><p>Print manifest directly from your Canada Post account</p></div>

	<table class="form-table ph_canada_post_manifest_table" style="width:90%;">

		<?php

		if (isset($_GET['paged'])) {
			$from_date_temp = get_option( 'woocommerce_ph_canada_post_api_manifest_from_date', array() );
			$to_date_temp   = get_option( 'woocommerce_ph_canada_post_api_manifest_to_date', array() );
		}

		$from_date 	= '';
		$to_date 	= '';

		if (isset($_POST['api_manifest_from_date'])) {

			$from_date 	= $_POST['api_manifest_from_date'];

		} elseif (!empty($from_date_temp)) {

			$from_date 	= $from_date_temp;
		}

		if (isset($_POST['api_manifest_to_date'])) {

			$to_date 	= $_POST['api_manifest_to_date'];

		} elseif (!empty($to_date_temp)) {

			$to_date 	= $to_date_temp;
		}

		?>

		<tbody>

			<tr valign="top" class="ph_canada_post_manifest_options">

				<td class="forminp forminp-text">

					<label for="api_manifest_from_date"><?php echo  __( 'Print manifest for orders placed between', 'wf-shipping-canada-post' ); ?></label>

					<input name="api_manifest_from_date" id="api_manifest_from_date" type="date" class="api_manifest_from_date" placeholder="" style="margin: 0px 10px;" value="<?php echo $from_date; ?>">

					<label for="api_manifest_to_date" style="margin: 0px 10px;"><?php echo  __( 'to', 'wf-shipping-canada-post' ); ?></label>

					<input name="api_manifest_to_date" id="api_manifest_to_date" type="date" style="margin: 0px 10px;" class="api_manifest_to_date" placeholder="" value="<?php echo $to_date; ?>">

					<button name="ph_get_api_manifests" id="ph_get_api_manifests" style="margin: 0px 10px;" class="button-primary ph_get_api_manifests" type="submit" value="Get Manifests">
						<?php echo  __( 'Get Manifests', 'wf-shipping-canada-post' )?>
					</button>		
				</td>
			</tr>

		</tbody>

	</table>
</br>
<span class="api_manifest_from_date_error">Please select the Date, and try again..!</span>

</form>

<?php
$settings 			= get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', array() );
$wf_debug 			= isset($settings['debug']) && $settings['debug'] == 'yes' ? true : false;
$customerId 		= isset($settings['customer_number']) ? $settings['customer_number'] : '';
$mobo 				= $customerId;
$production 		= isset($settings['production']) && $settings['production'] == 'yes' ? true : false;
$serviceUrl 		= ($production) ? "https://soa-gw.canadapost.ca/rs/" : "https://ct.soa-gw.canadapost.ca/rs/";
$platform_id 		= wf_canada_post_woocommerce_shipping_setup::$automated_registration ? '-'.PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;
$customer_id 		= $customerId.$platform_id;
$order_matrix 		= array();
$from_date 			= isset($_POST['api_manifest_from_date']) ? $_POST['api_manifest_from_date'] : '';
$to_date 			= isset($_POST['api_manifest_to_date']) ? $_POST['api_manifest_to_date'] : '';

if (!empty($from_date) && !empty($to_date)) {
	update_option( 'woocommerce_ph_canada_post_api_manifest_from_date', $from_date );
	update_option( 'woocommerce_ph_canada_post_api_manifest_to_date', $to_date );			
}

if (isset($_GET[ 'paged' ])) {
	$order_matrix   = get_option( 'woocommerce_ph_canada_post_order_matrix', array() );
}

if( !empty($from_date) && !empty($to_date) || !empty($order_matrix) ) {

	if (empty($order_matrix)) {

		// Canada Post Get Manifest API Hit
		$service_url 	= $serviceUrl.$customer_id."/".$mobo."/manifest?start=".$from_date."&end=".$to_date."";

		$response 		= wp_remote_post( $service_url,
			array(
				'method'		=> 'GET',
				'timeout'	    => 70,
				'sslverify'		=> 0,
				'headers'	    => wf_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml')
			)
		);

		$wp_error_message = '';
		$response_status  = '';

		if ( is_wp_error( $response ) ) {

			$wp_error_message 	= $response->get_error_message();
			$response 			= '';

		} else if ( ! empty( $response['body'] ) ) {

			$response = $response['body'];

		} else {
			$response_status	= "Response Code : ". $response['response']['code']. PHP_EOL ."Response Message : ". $response['response']['message'];
			$response 			= '';
		}

		libxml_use_internal_errors(true);

		$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );
		$transmitErrorMessage="";

		if (!$xml) {
			$transmitErrorMessage .=  'Failed loading XML;' ;
			$transmitErrorMessage .=  $response . ";";

			foreach(libxml_get_errors() as $error) {
				$transmitErrorMessage .=  $error->message;
			}

		} else {

			if ($xml->{'manifests'} ) {

				$manifest = $xml->{'manifests'}->children('http://www.canadapost.ca/ws/manifest-v7');
				$manifestLinkList = array();

				if ( $manifest->{'link'} ) {

					foreach ( $manifest->{'link'} as $link ) {  

						if($link->attributes()->{'rel'} ==  "manifest")
						{
							$manifestLinkList[] = (string)$link->attributes()->{'href'};
						}						
					}
				}
			}

			if ($xml->{'messages'} ) {

				$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');

				foreach ( $messages as $message ) {
					$transmitErrorMessage .=  'Error Code: ' . $message->code . "\n";
					$transmitErrorMessage .=  'Error Msg: ' . $message->description . "\n\n";
					if( $wf_debug ) {
						admin_diagnostic_report('-------------------- Manifest Dashboard: CanadaPost Get Manifests Error --------------------');
						admin_diagnostic_report( $$transmitErrorMessage );
					}
				}
			}
		} 

		if (!empty($manifestLinkList) ) {

			$i = 1;

			foreach($manifestLinkList as $manifestLink) {
                
				$manifest_button_link = admin_url( '/post.php?ph_api_manifest=' . base64_encode($manifestLink.'||'.$i.'||'.$wf_debug) );
				
				$order_matrix[] = array(
					'manifest_no'	=> "#".$i,
					'p_o_num'		=> "",
					'cp_manifest' 	=> $manifest_button_link,
				);

				$i++;
			}

			update_option( 'woocommerce_ph_canada_post_order_matrix', $order_matrix );
		}
	}

	echo "<style>#the-list{font-size:13px; } "		
	. ".wp-list-table .column-id {  font-size: 13px; text}"
	. ".wp-list-table .column-S.No { width: 50px; font-size: 13px; padding: 8px 13px ; }"
	. ".wp-list-table .column-PoNumber { width: 50px; font-size: 13px; padding: 8px 13px ; }"
	. ".wp-list-table .column-Manifest { width: 50px; padding: 8px 13px ; font-size: 13px; margin-bottom:15px; }"
	. ".select2-container{ !important;font-size: 13px;}"
	. ".xa_sp_label{  resize:none;  word-wrap: break-word;  word-break: break-all; display:table-cell !important; word-wrap:break-word !important; border-style:none !important;background:none !important;	 width: 50%;  margin: 0px;box-shadow: none !important;  padding: 0px;} "
	. "#doaction{display:none} #doaction2{display:none} "
	. "</style>";

	$default 			= array('manifest_no','cp_manifest');
	$displayed_columns 	= $default; 
	$all_col 			= array(
		'manifest_no',
		'p_o_num',
		'cp_manifest'
	);

	if(!class_exists('ph-canada-post-api-manifest-table.php')) {
		include_once('ph-canada-post-api-manifest-table.php');
	}

	$list_table = new ph_canadapost_api_manifest_table( array( 'data' => $order_matrix, 'displayed_columns' => $displayed_columns ) );
	$list_table->prepare_items(); 
	$list_table->display();
}

function wf_get_request_header( $accept, $contentType=false ) {

	$settings 	= get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', array() );
	$username 	= isset($settings['merchant_username']) ? $settings['merchant_username'] : '';
	$password 	= isset($settings['merchant_password']) ? $settings['merchant_password'] : '';

	$header_array['Accept'] 			= $accept;
	$header_array['Authorization'] 		= 'Basic ' . base64_encode( $username . ':' . $password );
	$header_array['Accept-language'] 	= 'en-CA';

	if( $contentType ) {
		$header_array['Content-Type'] = $contentType;
	}
	
	if( wf_canada_post_woocommerce_shipping_setup::$automated_registration ) {
		// Platform Id is not required for manual entered credentials
		$header_array['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;
	}

	return $header_array;
}	

function admin_diagnostic_report( $data ) {

	if( function_exists("wc_get_logger") ) {

		$log = wc_get_logger();
		$log->debug( ($data).PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Error-Debug-Log'));
	}
}