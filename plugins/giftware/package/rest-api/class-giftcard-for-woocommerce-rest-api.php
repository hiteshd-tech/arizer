<?php
/**
 * The file that defines the core plugin api class
 *
 * A class definition that includes api's endpoints and functions used across the plugin
 *
 * @link       https://wpswings.com/
 * @since      1.0.0
 *
 * @package    Ultimate Woocommerce Gift Cards
 * @subpackage Ultimate Woocommerce Gift Cards/package/rest-api
 */

/**
 * The core plugin  api class.
 *
 * This is used to define internationalization, api-specific hooks, and
 * endpoints for plugin.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Ultimate Woocommerce Gift Cards
 * @subpackage Ultimate Woocommerce Gift Cards/package/rest-api
 * @author     WP Swings <webmaster@wpswings.com>
 */
class Giftcard_For_Woocommerce_Rest_Api extends WP_REST_Controller {

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin api.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the merthods, and set the hooks for the api and
	 *
	 * @since    1.0.0
	 * @param   string $plugin_name    Name of the plugin.
	 * @param   string $version        Version of the plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version     = $version;

	}

	/**
	 * Endpoint namespace.
	 *
	 * @var string
	 */
	protected $namespace = 'api/v1';

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $base_url = '/giftcard/';

	/**
	 * Define endpoints for the plugin.
	 *
	 * Uses the Giftcard_For_Woocommerce_Rest_Api class in order to create the endpoint
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	public function wps_uwgc_add_endpoint() {
		// for balance fetch of coupons.
		register_rest_route(
			$this->namespace,
			$this->base_url . 'coupon-details',
			array(
				'args'                => array(
					'consumer_key'    => array(
						'description' => __( 'Merchant Consumer Key.', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'consumer_secret' => array(
						'description' => __( 'Merchant Consumer Secret', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'coupon_code' => array(
						'description' => __( 'Gift Card Coupon Code', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'context'         => array(
						'default' => 'view',
					),
				),
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'wps_uwgc_giftcard_fetch_details' ),
				'permission_callback' => array( $this, 'wps_uwgc_get_permission_check' ),
			)
		);
		// For redeem coupon amount.
		register_rest_route(
			$this->namespace,
			$this->base_url . 'redeem-coupon',
			array(
				'args'                => array(
					'consumer_key'    => array(
						'description' => __( 'Merchant Consumer Key.', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'consumer_secret' => array(
						'description' => __( 'Merchant Consumer Secret', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'coupon_code' => array(
						'description' => __( 'Gift Card Coupon Code', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'redeem_amount' => array(
						'description' => __( 'Gift Card Redeem Amount', 'giftware' ),
						'type'        => 'number',
						'required'    => true,
					),
				),
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'wps_uwgc_giftcard_redeem' ),
				'permission_callback' => array( $this, 'wps_uwgc_get_permission_check' ),
			),
		);

		// for recharging and updating the coupon details.
		register_rest_route(
			$this->namespace,
			$this->base_url . 'recharge-coupon',
			array(
				'args'                => array(
					'consumer_key'       => array(
						'description' => __( 'Merchant Consumer Key.', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'consumer_secret'    => array(
						'description' => __( 'Merchant Consumer Secret', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'coupon_code' => array(
						'description' => __( 'Gift Card Coupon Code', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'recharge_amount' => array(
						'description' => __( 'Gift Card Recharge Amount', 'giftware' ),
						'type'        => 'number',
						'required'    => true,
					),
					'coupon_expiry'   => array(
						'description' => __( 'Gift Card Coupon Expiry', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					),
					'usage_count'     => array(
						'description' => __( 'Gift Card Coupon Usage count', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					),
					'usage_limit'     => array(
						'description' => __( 'Gift Card Coupon Usage limit', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					),
				),
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'wps_uwgc_giftcard_recharge' ),
				'permission_callback' => array( $this, 'wps_uwgc_get_permission_check' ),
			),
		);

		// for creating gift cards.
		register_rest_route(
			$this->namespace,
			$this->base_url . 'creating-giftcard',
			array(
				'args'                => array(
					'consumer_key'       => array(
						'description' => __( 'Merchant Consumer Key.', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'consumer_secret'    => array(
						'description' => __( 'Merchant Consumer Secret', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'coupon_code' => array(
						'description' => __( 'Gift Card Coupon Code', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'coupon_amount' => array(
						'description' => __( 'Gift Card Amount', 'giftware' ),
						'type'        => 'number',
						'required'    => true,
					),
					'coupon_expiry'   => array(
						'description' => __( 'Gift Card Coupon Expiry', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					),
					'usage_limit'     => array(
						'description' => __( 'Gift Card Coupon Usage limit', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					),
					'coupon_type'     => array(
						'description' => __( 'Gift Card Coupon Type', 'giftware' ),
						'type'        => 'string',
						'required'    => false,
					),
					'product_id'     => array(
						'description' => __( 'Product ID', 'giftware' ),
						'type'        => 'number',
						'required'    => false,
					)
				),
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'wps_uwgc_creating_giftcards' ),
				'permission_callback' => array( $this, 'wps_uwgc_get_permission_check' ),
			),
		);

		// for sending gift cards.
		register_rest_route(
			$this->namespace,
			$this->base_url . 'sending-giftcard',
			array(
				'args'                => array(
					'consumer_key'       => array(
						'description' => __( 'Merchant Consumer Key.', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'consumer_secret'    => array(
						'description' => __( 'Merchant Consumer Secret', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'to' => array(
						'description' => __( 'To', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'from' => array(
						'description' => __( 'From', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'message'   => array(
						'description' => __( 'Message', 'giftware' ),
						'type'        => 'string',
						'required'    => true,
					),
					'amount'     => array(
						'description' => __( 'Price', 'giftware' ),
						'type'        => 'number',
						'required'    => true,
					),
					'product_id'     => array(
						'description' => __( 'Gift Card Product ID', 'giftware' ),
						'type'        => 'number',
						'required'    => true,
					),
					'schedule'  => array(
						'description' => __( 'Scheduled Date (YYYY-MM-DD)', 'giftware' ),
						'type'        => 'string',
						'required'    => false,
					)
				),
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'wps_uwgc_sending_giftcards' ),
				'permission_callback' => array( $this, 'wps_uwgc_get_permission_check' ),
			),
		);
	}

	/**
	 * Begins validation process of api endpoint.
	 *
	 * @param   Array $request    All information related with the api request containing in this array.
	 * @return  Array   $result   return rest response to server from where the endpoint hits.
	 * @since    1.0.0
	 */
	public function wps_uwgc_get_permission_check( $request ) {
		$parameters    = json_decode($request->get_body(), true );
		$rest_api_keys = get_option( 'wps_uwgc_rest_api_keys', '' );
		if ( ! empty( $rest_api_keys ) && is_array( $rest_api_keys ) ) {
			$key    = $parameters['consumer_key'];
			$secret = $parameters['consumer_secret'];
			if ( $key === $rest_api_keys['consumer_key'] && $secret === $rest_api_keys['consumer_secret'] ) {
				return true;
			}
			return new WP_Error( 'rest_forbidden', esc_html__( 'Sorry, your key details are incorrect.', 'giftware' ), array( 'status' => 401 ) );
		}
		return false;
	}

	/**
	 * Returns Coupon details
	 *
	 * @param Array $request All information related with the api request containing in this array.
	 * @return Array
	 */
	public function wps_uwgc_giftcard_fetch_details( $request ) {
		$parameters    = json_decode($request->get_body(), true );
		require_once WPS_UWGC_DIRPATH . 'package/rest-api/version1/class-giftcard-for-woocommerce-rest-api-process.php';
		$wps_uwgc_rest_api_obj     = new Giftcard_For_Woocommerce_Rest_Api_Process();
		$wps_uwgc_resultsdata = $wps_uwgc_rest_api_obj->wps_uwgc_giftcard_fetch_details( $parameters['coupon_code'] );
		if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 200 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata['data'], 200 );
		} else if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 404 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata, 404 ); 
		} else {
			$wps_uwgc_response = new WP_Error( $wps_uwgc_resultsdata );
		}
		return $wps_uwgc_response;
	}

	/**
	 * Returns Updated Coupon details with updated balance after redemption.
	 *
	 * @param Array $request All information related with the api request containing in this array.
	 * @return Array
	 */
	public function wps_uwgc_giftcard_redeem( $request ) {
		$parameters    = json_decode($request->get_body(), true );
		require_once WPS_UWGC_DIRPATH . 'package/rest-api/version1/class-giftcard-for-woocommerce-rest-api-process.php';
		$wps_uwgc_rest_api_obj     = new Giftcard_For_Woocommerce_Rest_Api_Process();
		$wps_uwgc_resultsdata = $wps_uwgc_rest_api_obj->wps_uwgc_giftcard_redeem( $parameters['coupon_code'], $parameters['redeem_amount'] );
		if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 200 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata['data'], 200 );
		} else if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 404 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata, 404 ); 
		} else {
			$wps_uwgc_response = new WP_Error( $wps_uwgc_resultsdata );
		}
		return $wps_uwgc_response;
	}

	/**
	 * Returns Updated Coupon details after recharging.
	 *
	 * @param Array $request All information related with the api request containing in this array.
	 * @return Array
	 */
	public function wps_uwgc_giftcard_recharge( $request ) {
		$parameters    = json_decode($request->get_body(), true );
		require_once WPS_UWGC_DIRPATH . 'package/rest-api/version1/class-giftcard-for-woocommerce-rest-api-process.php';
		$wps_uwgc_rest_api_obj = new Giftcard_For_Woocommerce_Rest_Api_Process();
		$wps_uwgc_resultsdata = $wps_uwgc_rest_api_obj->wps_uwgc_giftcard_recharge( $parameters['coupon_code'], $parameters['recharge_amount'], $parameters['coupon_expiry'], $parameters['usage_count'], $parameters['usage_limit'] );
		if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 200 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata['data'], 200 );
		} else if ( is_array( $wps_uwgc_resultsdata ) && isset( $wps_uwgc_resultsdata['status'] ) && 404 === $wps_uwgc_resultsdata['status'] ) {
			unset( $wps_uwgc_resultsdata['status'] );
			$wps_uwgc_response = new WP_REST_Response( $wps_uwgc_resultsdata, 404 ); 
		} else {
			$wps_uwgc_response = new WP_Error( $wps_uwgc_resultsdata );
		}
		return $wps_uwgc_response;
	}

	/**
	 * Returns Updated Coupon details after recharging.
	 *
	 * @param Array $request All information related with the api request containing in this array.
	 * @return Array
	 */
	public function wps_uwgc_creating_giftcards( $request ) {
		$parameters    = json_decode($request->get_body(), true );
		require_once WPS_UWGC_DIRPATH . 'package/rest-api/version1/class-giftcard-for-woocommerce-rest-api-process.php';
		$wps_uwgc_rest_api_obj = new Giftcard_For_Woocommerce_Rest_Api_Process();
		if ( empty( $parameters['coupon_code'] ) ) {
			return new WP_Error( 'missing_coupon_code', __( 'Coupon Code cannot be empty.', 'giftware' ), array( 'status' => 400 ) );
		}
		if ( ! is_numeric( $parameters['coupon_amount'] ) || $parameters['coupon_amount'] <= 0 ) {
			return new WP_Error( 'invalid_coupon_amount', __( 'Coupon amount must be a positive number.', 'giftware' ), array( 'status' => 400 ) );
		}
		if ( ! empty( $parameters['product_id'] ) ) {
			$product = wc_get_product( $parameters['product_id'] );
			if ( ! $product || 'publish' !== get_post_status( $parameters['product_id'] ) ) {
				return new WP_Error( 'invalid_product_id', __( 'Invalid Product ID.', 'giftware' ), array( 'status' => 400 ) );
			}

			if ( $product->get_type() !== 'wgm_gift_card' ) {
				return new WP_Error( 'invalid_template_type', __( 'The selected product is not a gift card.', 'giftware' ), array( 'status' => 400 ) );
			}
		}
		if ( ! empty( $parameters['usage_limit'] ) && ( ! is_numeric( $parameters['usage_limit'] ) || $parameters['usage_limit'] <= 0 ) ) {
			return new WP_Error( 'invalid_usage_limit', __( 'Usage limit must be a positive number.', 'giftware' ), array( 'status' => 400 ));
		}

		$wps_uwgc_resultsdata = $wps_uwgc_rest_api_obj->wps_uwgc_creating_giftcards(
			$parameters['coupon_code'],
			$parameters['coupon_amount'],
			isset( $parameters['coupon_expiry'] ) ? $parameters['coupon_expiry'] : '',
			isset( $parameters['usage_limit'] ) ? $parameters['usage_limit'] : '',
			isset( $parameters['coupon_type'] ) ? $parameters['coupon_type'] : '',
			isset( $parameters['product_id'] ) ? $parameters['product_id'] : ''
		);
		if ( is_array( $wps_uwgc_resultsdata ) ) {
			if ( isset( $wps_uwgc_resultsdata['status'] ) && 200 === $wps_uwgc_resultsdata['status'] ) {
				unset( $wps_uwgc_resultsdata['status'] );
				return new WP_REST_Response( $wps_uwgc_resultsdata['data'], 200 );
			} elseif ( isset( $wps_uwgc_resultsdata['status'] ) && 404 === $wps_uwgc_resultsdata['status'] ) {
				unset( $wps_uwgc_resultsdata['status'] );
				return new WP_REST_Response( $wps_uwgc_resultsdata, 404 );
			}
		}
		return new WP_Error( 'giftware_error', __( 'An unknown error occurred while creating the gift card.', 'giftware' ), array( 'status' => 500 ) );

	}

	/**
	 * Returns Updated Coupon details after sending.
	 *
	 * @param Array $request All information related with the api request containing in this array.
	 * @return Array
	 */
	public function wps_uwgc_sending_giftcards( $request ) {
		$parameters = json_decode( $request->get_body(), true );

		$data = array(
			'to'       => sanitize_email( $parameters['to'] ),
			'from'     => sanitize_text_field( $parameters['from'] ),
			'message'  => sanitize_textarea_field( $parameters['message'] ),
			'amount'   => floatval( $parameters['amount'] ),
			'template' => intval( $parameters['product_id'] ),
			'schedule' => isset( $parameters['schedule'] ) ? sanitize_text_field( $parameters['schedule'] ) : null,
		);

		$required_fields = ['to', 'from', 'message', 'amount', 'template'];
		foreach ( $required_fields as $field ) {
			if ( empty( $data[ $field ] ) ) {
		
				return new WP_Error(
					'missing_' . $field,
					// translators: %s is the name of the missing required field.
					sprintf(
						__( '%s is required.', 'giftware' ),
						ucfirst( $field )
					),
					array( 'status' => 400 )
				);
			}
		}

		$product = wc_get_product( $data['template'] );
		if ( ! $product || 'publish' !== get_post_status( $data['template'] ) ) {
			return new WP_Error( 'invalid_template', __( 'Invalid gift card product ID.', 'giftware' ), array( 'status' => 400 ) );
		}

		if ( $product->get_type() !== 'wgm_gift_card' ) {
			return new WP_Error( 'invalid_template_type', __( 'The selected product is not a gift card.', 'giftware' ), array( 'status' => 400 ) );
		}

		if ( ! empty( $data['schedule'] ) ) {
			$date_obj = DateTime::createFromFormat( 'Y-m-d', $data['schedule'] );
			$has_errors = DateTime::getLastErrors();

			if ( ! $date_obj || $has_errors['warning_count'] > 0 || $has_errors['error_count'] > 0 ) {
				return new WP_Error( 'invalid_schedule', __( 'Schedule must be in Y-m-d format (e.g., 2025-06-10).', 'giftware' ), array( 'status' => 400 ) );
			}

			$today = new DateTime( 'today' );
			if ( $date_obj < $today ) {
				return new WP_Error( 'invalid_schedule_date', __( 'Schedule date cannot be in the past.', 'giftware' ), array( 'status' => 400 ) );
			}
		}

		require_once WPS_UWGC_DIRPATH . 'package/rest-api/version1/class-giftcard-for-woocommerce-rest-api-process.php';
		$rest_api_obj = new Giftcard_For_Woocommerce_Rest_Api_Process();

		$results = $rest_api_obj->wps_uwgc_sending_giftcards( $data );

		if ( is_array( $results ) ) {
			if ( isset( $results['status'] ) && 200 === $results['status'] ) {
				unset( $results['status'] );
				return new WP_REST_Response( $results['data'], 200 );
			} elseif ( isset( $results['status'] ) && 404 === $results['status'] ) {
				unset( $results['status'] );
				return new WP_REST_Response( $results, 404 );
			}
		}

		return new WP_Error(
			'giftware_error',
			__( 'An unknown error occurred while sending the gift card.', 'giftware' ),
			[ 'status' => 500 ]
		);
	}

}
