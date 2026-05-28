<?php
/**
 * Manifest page for WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package wf-shipping-canada-post
 */

if (!defined('ABSPATH')) exit;

class PH_Canada_Post_Manifest_Page {

	/**
	 * General variables
	 */
	public $settings, $debug_mode;

	/**
	 * Constructor
	**/
	public function __construct() {

		if ( isset( $_GET['ph_api_manifest'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canada_post_get_api_manifest' ) );
		}

		$settings_helper = new PH_WC_CP_Settings_Helper();
		$this->settings  = $settings_helper->settings;
	}

	function ph_canada_post_get_api_manifest() {

		$manifestLinkAndId 	= explode('||', base64_decode($_GET['ph_api_manifest']));
		$service_url 		= $manifestLinkAndId[0]; 
		$id 				= $manifestLinkAndId[1];
		$ph_debug 			= $manifestLinkAndId[2];

		$response = wp_remote_post( $service_url,
			array(
				'method'		  => 'GET',
				'timeout'		  => 70,
				'sslverify'		  => 0,
				'headers'		  => $this->ph_get_request_header('application/vnd.cpc.manifest-v8+xml','application/vnd.cpc.manifest-v8+xml')
			)
		);

		$wp_error_message = '';
		$response_status  = '';

		if ( is_wp_error( $response ) ) {

			$wp_error_message	= $response->get_error_message();
			$response 			= '';

		} else if ( ! empty( $response['body'] ) ) {

			$response = $response['body'];

		} else {

			$response_status	= "Response Code : ". $response['response']['code']. PHP_EOL ."Response Message : ". $response['response']['message'];
			$response 			= '';
		}

		libxml_use_internal_errors(true);
		$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );
		$manifestErrorMessage = "";

		if (!$xml) {
			$manifestErrorMessage .= 'Failed loading XML' . "\n";
			$manifestErrorMessage .= $response . "\n";

			foreach(libxml_get_errors() as $error) {
				$manifestErrorMessage .= "\t" . $error->message;
			}

		}else {

			if ($xml->{'manifest'} ) {

				$manifest = $xml->{'manifest'}->children('http://www.canadapost.ca/ws/manifest-v8');

				if ( $manifest->{'po-number'} ) {

					$poNumber =  (string)$manifest->{'po-number'} ;

					foreach ( $manifest->{'links'}->{'link'} as $link ) { 

						if($link->attributes()->{'rel'} == 'artifact') {

							$manifestArtifactLink 		= (string)$link->attributes()->{'href'};						
							$manifestArtifactMediaType 	= (string)$link->attributes()->{'media-type'};	
						}
					}
				}
			}

			if ($xml->{'messages'} ) {					
				$messages = $xml->{'messages'}->children('http://www.canadapost.ca/ws/messages');

				foreach ( $messages as $message ) {

					$manifestErrorMessage .=  'Error Code: ' . $message->code . "\n";
					$manifestErrorMessage .=  'Error Msg: ' . $message->description . "\n\n";

					if( $ph_debug ) {

						PH_WC_CP_Common::ph_add_debug_log('---------------------------------------- Manifest Dashboard: CanadaPost Manifest Error ----------------------------------------', $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_debug_log( $manifestErrorMessage, $this->settings['debug'] );
					}
				}
			}
		}

		if (isset($manifestArtifactLink) && !empty($manifestArtifactLink)) {

			$response = wp_remote_post( $manifestArtifactLink,
				array(
					'method'		  => 'GET',
					'timeout'		  => 70,
					'sslverify'		  => 0,
					'headers'		  => $this->ph_get_request_header($manifestArtifactMediaType)
				)
			);

			header('Content-Type: application/pdf');
			header('Content-disposition: attachment; filename="Artifact_PO_' . $id  . '.pdf"');
			print($response['body'] );
			exit;
		}

		if ( !empty($manifestErrorMessage) ) {

			echo "Canada Post manifest could not be found at the moment. Please try again after some time.<b> If the issue still persists, please submit Diagnostic Report to PluginHive Support Team.<b/>";
			exit;
		}
	}

	function ph_get_request_header( $accept, $contentType = false ) {

		$header_array['Accept'] 			= $accept;
		$header_array['Authorization'] 		= 'Basic ' . base64_encode( $this->settings['merchant_username'] . ':' . $this->settings['merchant_password'] );
		$header_array['Accept-language'] 	= 'en-CA';

		if( $contentType ) {
			$header_array['Content-Type'] = $contentType;
		}

		if( ph_canada_post_woocommerce_shipping_setup::$automated_registration ) {
			// Platform Id is not required for manual entered credentials
			$header_array['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;
		}

		return $header_array;
	}
}

new PH_Canada_Post_Manifest_Page();