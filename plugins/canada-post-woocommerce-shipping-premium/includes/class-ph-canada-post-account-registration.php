<?php

if( ! defined('ABSPATH') )	return;


if( ! class_exists('Ph_Canada_Post_Account_Registration') ) {
	class Ph_Canada_Post_Account_Registration {

		/**
		 * @var array $settings
		 */
		private $settings;
		
		/**
		 * Constructor of Ph_Canada_Post_Account_Registration.
		 */
		public function __construct( $settings = array() )
		{
			$this->settings = $settings;
			add_action( 'wp_ajax_ph_canada_post_get_registration_token', array( $this, 'get_registration_token') );
			// add_action( 'wp_ajax_ph_canada_post_registration', array( $this, 'canada_post_account_registration') );
			add_action( 'wp_ajax_ph_canada_post_get_user_account_info', array( $this, 'get_user_account_info') );
		}

		/**
		 * Canada Post Account Registration.
		 */
		public function canada_post_account_registration() {
			if( empty($token_id ) )	exit;				// Exit If no token returned

			$this->get_registration_info( $token_id );		// Get registration Info
		}

		/**
		 * Get Registration Token. Note - Token Id is valid for only 30 minutes to complete the registration Process.
		 */
		public function get_registration_token(){

			// Production mode
			if( $_POST['mode'] == 'prod' ) {
				$url 		= "https://soa-gw.canadapost.ca/ot/token";
				$username	= PH_CANADAPOST_PROD_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_PROD_PLATFORM_PASSWORD;
			}
			else{
				// Development mode
				$url 		= "https://ct.soa-gw.canadapost.ca/ot/token";
				$username	= PH_CANADAPOST_DEV_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_DEV_PLATFORM_PASSWORD;
			}
			$response = wp_remote_post( $url, array(
				'headers'	=> array(
					'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ),
				),
				'timeout'	=>	20,
				'body'	=>	array()
			));
			
			if( is_wp_error($response) ) {
				$error_code = $response->get_error_code();
				$result		= array(
					'Status'	=>	false,
					'Code'		=>	$error_code,
					'Message'	=>	$response->get_error_message($error_code),
					'TokenId'	=>	Null
				);
			}
			else{
				$response_body	= $response['body'];
				$response_code	= $response['response']['code'];

				// Check if the response is JSON (WAF block scenario)
				$json_response = json_decode($response_body, true);

				if (json_last_error() === JSON_ERROR_NONE) {
					
					// Handle JSON error response
					$result = array(
						'Status'	=> false,
						'Code'		=> $response_code,
						'Message'	=> $json_response['message'] == 'Request is blocked by WAF-R' ? __("It appears that your IP has been blocked by Canada Post. Please contact Canada Post with the following details:","wf-shipping-canada-post") : $json_response['message'],
						'Details'	=> $json_response,
						'TokenId'	=> ''
					);					
				} else {
					libxml_use_internal_errors(true);
					$xml = simplexml_load_string($response_body);
					if (!$xml) {
						echo 'Failed loading XML' . "\n";
						echo $response_body . "\n";
						foreach(libxml_get_errors() as $error) {
							echo "\t" . $error->message;
						}
					} else {
							
						$token = $xml->children('http://www.canadapost.ca/ws/merchant/registration');
						if ( $token ) {
							$result		= array(
								'Status'	=>	true,
								'Code'		=>	$response_code,
								'Message'	=>	'',
								'TokenId'	=>	(string) $token->{'token-id'}
							);
							// Save the token to use later
							if( $_POST['mode'] == 'prod' )	WC()->session->set( 'ph_canada_post_prod_registration_token', (string) $token->{'token-id'} );
							else	WC()->session->set( 'ph_canada_post_dev_registration_token', (string) $token->{'token-id'} );
						} else {
							$messages = $xml->children('http://www.canadapost.ca/ws/messages');
							foreach ( $messages as $message ) {
								$result		= array(
									'Status'	=>	false,
									'Code'		=>	(string) $message->code,
									'Message'	=>	(string) $message->description,
									'TokenId'	=>	''
								);
								break;
							}
						}
					}
				}
			}

			$log = wc_get_logger();
			$request=array(
						'url' 		=> $url,
						'username'	=> $username,
						'password'	=> $password
					);
			$log->debug( print_r( '------------------------ CanadaPost Account Registration Request -------------------------------'.PHP_EOL.json_encode($request).PHP_EOL,true), array('source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME));
			$log->debug( print_r( '------------------------ CanadaPost Account Registration Response -------------------------------'.PHP_EOL.json_encode($result).PHP_EOL,true), array('source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME));

			echo print_r( json_encode($result),true);
			exit;
		}

		/**
		 * Get User Account Info.
		 */
		public function get_user_account_info() {

			$log = wc_get_logger();
			
			if( $_POST['mode'] == 'prod' ) {
				$token_id	= ! empty($_POST['token_id']) ? $_POST['token_id'] : WC()->session->get('ph_canada_post_prod_registration_token');		// Token Id
				$url 		= "https://soa-gw.canadapost.ca/ot/token/$token_id";				// Link to get the Information
				$username	= PH_CANADAPOST_PROD_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_PROD_PLATFORM_PASSWORD;
			}
			else{
				// Development mode
				$token_id	= ! empty($_POST['token_id']) ? $_POST['token_id'] : WC()->session->get('ph_canada_post_dev_registration_token');		// Token Id
				$url 		= "https://ct.soa-gw.canadapost.ca/ot/token/$token_id";				// Link to get the Information
				$username	= PH_CANADAPOST_DEV_PLATFORM_USER_ID;
				$password	= PH_CANADAPOST_DEV_PLATFORM_PASSWORD;
			}

			// Initialization of result
			$result = array(
				'status'	=>	false,
				'code'		=>	"",
				'message'	=>	"",
				'response'	=>	""
			);

			if( ! empty($token_id) ) {
				
				$response = wp_remote_get( $url, array(
					'headers'	=> array(
						'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ),
					),
					'timeout'	=>	20,
				));

				// Handle WP Error
				if( is_wp_error($response) ) {
					$error_code = $response->get_error_code();
					$result		= array(
						'status'	=>	false,
						'code'		=>	$error_code,
						'message'	=>	$response->get_error_message($error_code),
						'response'	=>	""
					);
				}
				else{
					$response_body	= $response['body'];
					$response_code	= $response['response']['code'];

					$json_response = json_decode($response_body, true);

					if (json_last_error() === JSON_ERROR_NONE) {
						
						// Handle JSON error response
						$result = array(
							'status'	=> false,
							'code'		=> $response_code,
							'message'	=> $json_response['message'] == 'Request is blocked by WAF-R' ? __("It appears that your IP has been blocked by Canada Post. Please contact Canada Post with the following details:","wf-shipping-canada-post") : $json_response['message'],
							'details'	=> $json_response,
						);						
					} else {
						libxml_use_internal_errors(true);
						$xml = simplexml_load_string($response_body);
						if (!$xml) {
							
							$error_message = null;
							foreach(libxml_get_errors() as $error) {
								$error_message .=  (string) $error->message."\n";
							}
							$result = array(
								'status'	=>	false,
								'code'		=>	"",
								'message'	=>	__( 'Failed loading XML' . "\n"). $error_message,
								'response'	=>	$response_body
							);

						} else {
							$merchantInfo = $xml->children('http://www.canadapost.ca/ws/merchant/registration');
							if ( $merchantInfo ) {
								$result = array(
									'status'				=>	true,
									'customer_number'		=>	( $merchantInfo->{'customer-number'} ) ? (string) ( $merchantInfo->{'customer-number'} ) : "",
									'contract_number'		=>	( $merchantInfo->{'contract-number'} ) ? (string) ( $merchantInfo->{'contract-number'} ) : "",
									'merchant_username'		=>	( $merchantInfo->{'merchant-username'} ) ? (string) ( $merchantInfo->{'merchant-username'} ) : "",
									'merchant_password'		=>	( $merchantInfo->{'merchant-password'} ) ? (string) ( $merchantInfo->{'merchant-password'} ) : "",
									'default_credit_card'	=>	( $merchantInfo->{'has-default-credit-card'} ) ? (string) ( $merchantInfo->{'has-default-credit-card'} ) : false,
								);

								// Auto Save the Settings
								if( ! empty($result['customer_number']) ) {
									$this->settings['customer_number'] = $result['customer_number'];
									$this->settings['merchant_username'] = $result['merchant_username'];
									$this->settings['merchant_password'] = $result['merchant_password'];
									$this->settings['contract_number'] = $result['contract_number'];
									// Non-contract user can use Credit card as payment option only.
									if( empty($this->settings['contract_number']) )
										$this->settings['payment_method'] = 'CreditCard';
									if( empty($this->settings['production']) )	$this->settings['production'] = 'no';		// By Default Keep Test Mode
									update_option( 'woocommerce_wf_shipping_canada_post_settings', $this->settings );
									update_option( 'ph_canada_post_automatic_account_registration', true);					// For BackWard Compatibility

									$this->settings = get_option( 'woocommerce_wf_shipping_canada_post_settings', array() );

									$merchant_username 	= isset($this->settings['merchant_username']) ? $this->settings['merchant_username'] : '';
									$merchant_password 	= isset($this->settings['merchant_password']) ? $this->settings['merchant_password'] : '';
									$customer_number 	= isset($this->settings['customer_number']) ? $this->settings['customer_number'] : '';
									$contract_number 	= isset($this->settings['contract_number']) ? $this->settings['contract_number'] : '';
									
									$settings = array(
										'Merchant Username' => $merchant_username,
										'Merchant Password' => $merchant_password,
										'Customer Number' 	=> $customer_number,
										'Contract Number'	=> $contract_number,
									);
									
									$log->debug( print_r( '------------------------ CanadaPost Synced Merchant Details -------------------------------'.PHP_EOL.json_encode($settings).PHP_EOL,true), array('source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME));
								}

							} else {
								$messages = $xml->children('http://www.canadapost.ca/ws/messages');
								foreach ( $messages as $message ) {

									$result = array(
										'status'	=>	false,
										'code'		=>	(string) $message->code,
										'message'	=>	(string) $message->description,
										'response'	=>	(string) $response_body
									);
									break;
								}
							}
						}
					}
				}
			}
			else{

				$result = array(
					'status'		=>	false,
					'code'			=>	'',
					'message'		=>	__( 'Could not request for getting the information since no token-id found.', ''),
					'response'		=>	""
				);
			}

			$request=array(
						'token_id'  => $token_id,
						'url' 		=> $url,
						'username'	=> $username,
						'password'	=> $password
					);
			$log->debug( print_r( '------------------------ CanadaPost Resync Account Request -------------------------------'.PHP_EOL.json_encode($request).PHP_EOL,true), array('source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME));
			$log->debug( print_r( '------------------------ CanadaPost Resync Account Response -------------------------------'.PHP_EOL.json_encode($result).PHP_EOL,true), array('source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME));

			echo json_encode($result);
			exit;
		}

	}
}