<?php

if (!defined('ABSPATH')) {
	exit;
}

class PH_Canada_Post_Manifest_Page {

	/**
	 * Constructor
	**/
	public function __construct() {

		add_action( 'admin_menu', array($this, 'ph_canada_post_manifest_menu') );

		if ( isset( $_GET['ph_api_manifest'] ) ) {
			
			add_action('init', array($this, 'ph_canada_post_get_api_manifest'));
		}
	}

	/**
	 * Admin Menu
	**/
	public function ph_canada_post_manifest_menu() {

		// Add Menu Page for Settings
		add_menu_page(

			__('Manifest', 'wf-shipping-canada-post'),
			__('Manifest', 'wf-shipping-canada-post'),
			'manage_woocommerce',
			'ph_canada_post',
			array($this, 'ph_canada_post_manifest'),
			'dashicons-text-page',
			56
		);

	}

	/**
	 * Admin Screen Output
	**/
	public function ph_canada_post_manifest() {

		$tab = 'store_orders';

		if ( isset($_GET['tab']) && $_GET['tab'] == 'api_orders' ) {

			$tab = 'api_orders';
		}

		printf( '<div class="wrap"><h2>%s</h2></div>', __( 'Manifest Dashboard', 'wf-shipping-canada-post' ) );
		printf( '<div class="wrap"><p>%s</p></div>', __( 'Print manifest for the WooCommerce Canada Post shipments', 'wf-shipping-canada-post' ) );

		?>
		<style type="text/css">
			
			.notice {
				display: none;
			}
		</style>

		<div class="wrap woocommerce">

			<div class="icon32" id="icon-woocommerce-importer"><br></div>

			<h2 class="nav-tab-wrapper woo-nav-tab-wrapper">

				<a href="<?php echo admin_url('admin.php?page=ph_canada_post&tab=store_orders') ?>" class="nav-tab <?php echo ($tab == 'store_orders') ? 'nav-tab-active' : ''; ?>">
					<?php _e('WooCommerce Orders', 'wf-shipping-canada-post'); ?>
				</a>

				<a href="<?php echo admin_url('admin.php?page=ph_canada_post&tab=api_orders') ?>" class="nav-tab <?php echo ($tab == 'api_orders') ? 'nav-tab-active' : ''; ?>">
					<?php _e('Canada Post Shipments', 'wf-shipping-canada-post'); ?>
				</a>
			</h2>

			<?php
			switch ($tab) {

				case "store_orders" :
				$this->load_store_manifest_settings();
				break;
				case "api_orders" :
				$this->load_api_manifest_settings();
				break;
				default :
				$this->load_store_manifest_settings();
				break;

			}
			?>
		</div>
		<?php
	}

	public function load_store_manifest_settings() {

		include_once( 'manifest/ph-canada-post-store-manifest.php' );
	}

	public function load_api_manifest_settings() {

		include_once( 'manifest/ph-canada-post-api-manifest.php' );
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
				'headers'		  => $this->ph_get_request_header('application/vnd.cpc.manifest-v7+xml','application/vnd.cpc.manifest-v7+xml')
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
		$manifestErrorMessage="";

		if (!$xml) {
			$manifestErrorMessage .= 'Failed loading XML' . "\n";
			$manifestErrorMessage .= $response . "\n";

			foreach(libxml_get_errors() as $error) {
				$manifestErrorMessage .= "\t" . $error->message;
			}

		}else {

			if ($xml->{'manifest'} ) {

				$manifest = $xml->{'manifest'}->children('http://www.canadapost.ca/ws/manifest-v7');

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
						$this->admin_diagnostic_report('-------------------- Manifest Dashboard: CanadaPost Manifest Error --------------------');
						$this->admin_diagnostic_report( $manifestErrorMessage );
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

	function ph_get_request_header( $accept, $contentType=false ) {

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
}

new PH_Canada_Post_Manifest_Page();