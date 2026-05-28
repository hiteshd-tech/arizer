<?php
/**
 * Admin file for WooCommerce Canada Post Shipping Plugin with Print Label.
 *
 * @package wf-shipping-canada-post
 */

use Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController;

defined( 'ABSPATH' ) || exit;

/**
 * Admin Class.
 */
class wf_shipping_canada_post_admin {

	/**
	 * General settings variables
	 */
	public $settings, $services, $group_id, $service_type, $namespace, $service_url, $store_weight_unit, $store_dim_unit, $package_to_store;

	/**
	 * Admin Class Constructor.
	 */
	public function __construct() {

		$settings_helper = new PH_WC_CP_Settings_Helper();
		$this->settings  = $settings_helper->settings;

		$this->group_id        = '4326432';
		$this->service_type = ! empty( $this->settings['contract_number'] ) ? 'contract' : 'non_contract';

		// $this->namespace     = ( $this->service_type == 'contract' ) ? 'http://www.canadapost.ca/ws/shipment-v8' : 'http://www.canadapost.ca/ws/ncshipment-v4';
		// Non-Contract Shipment is also using Contract Namespace

		$this->namespace = 'http://www.canadapost.ca/ws/shipment-v8';

		$this->service_url = ( $this->settings['production'] ) ? 'https://soa-gw.canadapost.ca/rs/' : 'https://ct.soa-gw.canadapost.ca/rs/';

		$this->store_weight_unit     = get_option( 'woocommerce_weight_unit' );
		$this->store_dim_unit    = get_option( 'woocommerce_dimension_unit' );

		if ( is_admin() ) {

			$this->init_bulk_printing();

			add_action( 'add_meta_boxes', array( $this, 'ph_add_canada_post_metabox' ), 10, 2 );

			// Generate Packages.
			if ( isset( $_GET['ph_canada_post_generate_packages'] ) ) {
				add_action( 'wp_loaded', array( $this, 'ph_canada_post_generate_packages' ) );
			}

			// Create Return Shipment.
			if ( isset( $_GET['ph_canadapost_create_return_shipment'] ) ) {
				add_action( 'wp_loaded', array( $this, 'ph_canadapost_create_return_shipment' ) );
			}

			// Print Return Label.
			if ( isset( $_GET['ph_canadapost_print_return_shipment'] ) ) {
				add_action( 'wp_loaded', array( $this, 'ph_canadapost_print_return_shipment' ) );
			}

			// Get Rates on Order page.
			if ( ! empty( $_GET['ph_canada_post_generate_packages_rates'] ) ) {
				add_action( 'wp_loaded', array( $this, 'ph_canada_post_generate_packages_rates' ) );
			}

			// D2PO
			if ( ! empty( $this->settings['options'] ) && is_array( $this->settings['options'] ) && in_array( 'D2PO', $this->settings['options'] ) ) {
				add_action( 'woocommerce_admin_order_data_after_shipping_address', array( $this, 'ph_editable_d2po_locations' ), 15 );
				add_action( 'woocommerce_process_shop_order_meta', array( $this, 'ph_save_d2po_location' ), 15 );
			}
		}
		if ( isset( $_GET['ph_canadapost_create_shipment'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_create_shipment' ) );
		}

		if ( isset( $_GET['ph_canadapost_view_label'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_view_label' ) );
		}

		if ( isset( $_GET['ph_get_public_key_info'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_get_public_key_info' ) );
		}

		if ( isset( $_GET['ph_download_qr_code'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_download_qr_code' ) );
		}

		if ( isset( $_GET['ph_canadapost_transmit_shipment'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_transmit_shipment' ) );
		}

		if ( isset( $_GET['ph_canadapost_view_manifest'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_view_manifest' ) );
		}

		if ( isset( $_GET['ph_canadapost_get_manifest'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_get_manifest' ) );
		}

		if ( isset( $_GET['ph_canadapost_void_shipment'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_void_shipment' ) );
		}

		if ( isset( $_GET['ph_canadapost_refund_shipment'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_canadapost_refund_shipment' ) );
		}

		if ( isset( $_GET['ph_clear_history'] ) ) {
			add_action( 'wp_loaded', array( $this, 'ph_clear_history' ) );
		}

		add_action( 'woocommerce_admin_order_actions_end', array( $this, 'ph_canada_post_action_column' ) );

		add_action( 'admin_notices', array( new ph_canadapost_admin_notice(), 'throw_notices' ), 15 ); // New Notice System
	}

	/**
	 * Display Canada Post action button on orders table
	 *
	 * @param $order object WC_Order
	 */
	function ph_canada_post_action_column( $order ) {

		$order_id    = $order->get_id();
		$shipmentIds = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId', false );

		$manifestLink             = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestLink', false );
		$manifestArtifactLinkList = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestArtifactLink', false );

		if ( ! empty( $shipmentIds ) && is_admin() ) {

			$tracking_details = array();
			$tracking_pins    = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_trackingPin', false );

			if ( is_array( $tracking_pins ) ) {

				foreach ( $tracking_pins as $tracking_pin ) {

					$tracking_detail = explode( '||', $tracking_pin );

					if ( count( $tracking_detail ) ) {
						$tracking_details[ $tracking_detail[0] ] = $tracking_detail[1];
					}
				}
			}

			foreach ( $shipmentIds as $shipmentId ) {

				$tracking_number       = '';
				$shipping_label        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_' . $shipmentId );
				$shipping_label_accept = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_accept_' . $shipmentId );

				if ( ! empty( $shipping_label ) ) {

					$download_url = admin_url( '/post.php?ph_canadapost_view_label=' . base64_encode( $shipmentId . '|' . $shipping_label . '|' . $shipping_label_accept . '|' . $order_id ) );

					printf( '<a class="button tips" href="' . $download_url . '" target="_blank" data-tip="' . __( 'Canada Post Print Label', 'wf-shipping-canada-post' ) . '"><img src="' . plugin_dir_url( __DIR__ ) . 'resources/images/ph_cp_label.png" style="width:24px;margin:2px;margin-left:0px;"/></a>' );
				}

				$shipping_qr_code 				= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_woo_canadapost_shipping_qr_code_' . $shipmentId );
				$shipping_qr_code_media_type	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, '_ph_woo_canadapost_shipping_qr_code_media_type_' . $shipmentId);
	
				if ( ! empty( $shipping_qr_code ) && ! empty( $shipping_qr_code_media_type ) ) {

					$qr_code_url = admin_url( '/post.php?ph_get_public_key_info=' . base64_encode( $shipmentId . '|' . $shipping_qr_code . '|' . $shipping_qr_code_media_type . '|' . $order_id ) );
					
					printf( '<a class="button tips" href="' . $qr_code_url . '" target="_blank" data-tip="' . __( 'Canada Post QR Code', 'wf-shipping-canada-post' ) . '"><img src="' . plugin_dir_url( __DIR__ ) . 'resources/images/ph_cp_qr_code.png" style="width:24px;margin:2px;margin-left:0px;"/></a>' );
				}

				$commercial_label = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_commercial_Label_' . $shipmentId );

				if ( ! empty( $commercial_label ) ) {

					$commercial_url = admin_url( '/post.php?ph_canadapost_view_label=' . base64_encode( $shipmentId . '|' . $commercial_label . '|' . $shipping_label_accept . '|' . $order_id ) );

					printf( '<a class="button tips" href="' . $commercial_url . '" target="_blank" data-tip="' . __( 'Commercial Invoice', 'wf-shipping-canada-post' ) . '"><img src="' . plugin_dir_url( __DIR__ ) . 'resources/images/ph_cp_invoice.png" style="width:24px;margin:2px;margin-left:0px;"/></a>' );
				}

				if ( array_key_exists( $shipmentId, $tracking_details ) ) {

					$tracking_number = $tracking_details[ $shipmentId ];

					// Canada Post tracking icon
					$shipment_tracking_url = 'https://www.canadapost.ca/track-reperage/en#/details/' . $tracking_number;
					printf( '<a class="button tips" href="' . $shipment_tracking_url . '" target="_blank" data-tip="' . __( 'Canada Post Tracking-' . $tracking_number, 'wf-shipping-canada-post' ) . '"><img src="' . plugin_dir_url( __DIR__ ) . 'resources/images/ph_cp_tracking.png" style="width:24px;margin:2px;margin-left:0px;"/></a>' );
				}
			}

			if ( ! empty( $manifestLink ) && ! empty( $manifestArtifactLinkList ) ) {
	
				printf( '<a class="button tips" href="' . $manifestArtifactLinkList . '" target="_blank" data-tip="' . __( 'Manifest', 'wf-shipping-canada-post' ) . '"><img src="' . plugin_dir_url( __DIR__ ) . 'resources/images/ph_cp_manifest.png" style="width:24px;margin:2px;margin-left:0px;"/></a>' );
			}
		}

	}

	public function ph_editable_d2po_locations( $order ) {

		$order_id         = $order->get_id();
		$selectedD2PO     = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_canada_post_deliver_to_po' );
		$selectedOfficeId = ( ! empty( $selectedD2PO ) && isset( $selectedD2PO['office-id'] ) ) ? $selectedD2PO['office-id'] : '';
		$address1         = $order->get_shipping_address_1();
		$address2         = $order->get_shipping_address_2();
		$street           = $address1 . ' ' . $address2;
		$city             = $order->get_shipping_city();
		$postcode         = $order->get_shipping_postcode();
		$province         = $order->get_shipping_state();
		$country          = $order->get_shipping_country();
		$max_limit        = $this->settings['d2po_max_limit'];
		$d2po             = true;

		if ( $country != 'CA' ) {

			return;
		}

		if ( $this->settings['production'] ) {
			$username = PH_CANADAPOST_PROD_PLATFORM_USER_ID;
			$password = PH_CANADAPOST_PROD_PLATFORM_PASSWORD;
		} else {
			$username = PH_CANADAPOST_DEV_PLATFORM_USER_ID;
			$password = PH_CANADAPOST_DEV_PLATFORM_PASSWORD;
		}

		$link = $this->settings['production'] ? 'soa-gw.canadapost.ca' : 'ct.soa-gw.canadapost.ca';
		$url  = "https://$link/rs/postoffice?d2po=$d2po&postalCode=$postcode&province=$province&city=$city&streetName=$street&maximum=$max_limit";

		$transient     = 'ph_canada_post_d2po' . md5( $url );
		$cached_data   = get_transient( $transient );
		$data          = array();
		$error_message = null;

		if ( empty( $cached_data ) ) {

			$response = wp_remote_get(
				$url,
				array(
					'headers' => array(
						'Authorization' => 'Basic ' . base64_encode( $username . ':' . $password ),
					),
					'timeout' => 20,
				)
			);

			// Check for WP Error
			if ( is_wp_error( $response ) ) {

				PH_WC_CP_Common::ph_add_debug_log( 'CandaPost Deliver to Post Office' . $response->get_error_message(), $this->settings['debug'] );
				return;
			}

			if ( $response['response']['code'] == 200 ) {

				libxml_use_internal_errors( true );

				$xml = simplexml_load_string( $response['body'] );

				if ( ! $xml ) {

					$error_message = 'Failed loading XML : ' . print_r( $response['body'], true ) . PHP_EOL;

					foreach ( libxml_get_errors() as $error ) {

						$error_message = $error_message . $error->message . PHP_EOL;
					}

					PH_WC_CP_Common::ph_add_debug_log( $error_message, $this->settings['debug'] );
					return;
				} else {

					$postofficelist = $xml->children( 'http://www.canadapost.ca/ws/postoffice' );

					if ( $postofficelist->{'post-office'} ) {

						foreach ( $postofficelist as $postOffice ) {
							$data[] = array(
								'address'               => (array) $postOffice->address,
								'distance'              => (float) $postOffice->{'distance'},
								'location'              => (string) $postOffice->{'location'},
								'name'                  => (string) $postOffice->{'name'},
								'office-id'             => (string) $postOffice->{'office-id'},
								'bilingual-designation' => (string) $postOffice->{'bilingual-designation'},
								'link'                  => (array) $postOffice->link,
							);
						}

						set_transient( $transient, $data, 7 * 24 * 60 * 60 );
					} else {

						$messages = $xml->children( 'http://www.canadapost.ca/ws/messages' );

						foreach ( $messages as $message ) {

							$error_message = $error_message . 'Error Code : ' . $message->code . 'Error Message : ' . $message->description . PHP_EOL;
						}

						PH_WC_CP_Common::ph_add_debug_log( $error_message, $this->settings['debug'] );
						return;
					}
				}
			} else {

				$error_message = 'Error Code: ' . $response['response']['code'] . '. Error Message: ' . $response['response']['message'];

				PH_WC_CP_Common::ph_add_debug_log( $error_message, $this->settings['debug'] );
				return;
			}
		} else {
			$data = $cached_data;
		}

		if ( ! empty( $data ) && is_array( $data ) ) {

			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, 'ph_available_d2po_locations', $data );

			$deliver_to_po_data  = '<div class="edit_address"><p class="form-field form-field-wide"><label>Canada Post Deliver to Post Office</label><select id="ph_canada_post_deliver_to_po" name="ph_canada_post_deliver_to_po" class="select first">';
			$deliver_to_po_data .= "<option value=''>" . __( 'Select Deliver To Post Office Location', 'wf-shipping-canada-post' ) . '</option>';

			foreach ( $data as $deliver_to_po ) {

				$selected = null;
				$details  = $deliver_to_po['name'] . ', ' . $deliver_to_po['address']['city'] . ', ' . $deliver_to_po['address']['postal-code'] . ' (' . $deliver_to_po['distance'] . ' km)';

				if ( $selectedOfficeId == $deliver_to_po['office-id'] ) {
					$selected = "selected='selected'";
				}

				$deliver_to_po_data .= "<option value='" . $deliver_to_po['office-id'] . "' $selected>" . $details . '</option>';
			}

			$deliver_to_po_data .= '</select></p></div>';

			$array['#ph_canada_post_deliver_to_po'] = $deliver_to_po_data;

			echo $array['#ph_canada_post_deliver_to_po'];
		}
	}

	function ph_save_d2po_location( $order_id ) {

		$d2po_locations    = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'ph_available_d2po_locations' );
		$selected_location = isset( $_POST['ph_canada_post_deliver_to_po'] ) ? $_POST['ph_canada_post_deliver_to_po'] : '';

		if ( ! empty( $d2po_locations ) && ! empty( $selected_location ) ) {

			foreach ( $d2po_locations as $key => $location ) {

				if ( isset( $location['office-id'] ) && ! empty( $location['office-id'] ) && $selected_location == $location['office-id'] ) {

					PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, '_ph_canada_post_deliver_to_po', $d2po_locations[ $key ] );
				}
			}
		} else {

			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, '_ph_canada_post_deliver_to_po', '' );
		}
	}

	/**
	 * Check Order contains Deleted Products or not
	 *
	 * @param  $order object WC_Order
	 * @return $status bool Order Item Validation
	 **/
	public function pre_check_order_items( $order ) {

		$status = false;
		if ( $order instanceof WC_Order ) {

			$orderItems       = $order->get_items();
			$deleted_products = array();

			foreach ( $orderItems as $orderItem ) {

				$order_item_product = new WC_Order_Item_Product( $orderItem->get_id() );

				$item_id = $order_item_product->get_variation_id();

				if ( empty( $item_id ) ) {
					$item_id = $order_item_product->get_product_id();
				}

				$product_data = wc_get_product( $item_id );

				if ( empty( $product_data ) ) {
					$deleted_products[] = $orderItem->get_name();
					continue;
				}
			}

			if ( ! empty( $deleted_products ) ) {

				$products = implode( ', ', $deleted_products );

				ph_canadapost_admin_notice::add_notice( __( 'CanadaPost: One or more Ordered Products have been deleted from the Store for the Order #' . $order->get_id() . '. Please check these Products - ' . $products, 'wf-shipping-canada-post' ), 'error' );
				PH_WC_CP_Common::ph_add_debug_log( 'One or more Ordered Products have been deleted from the Store for the Order #' . $order->get_id() . '. Please check these Products - ' . $products, $this->settings['debug'] );
			
			} else {
				$status = true;
			}
		}

		return $status;
	}

	/**
	 * Generate Packages.
	 */
	public function ph_canada_post_generate_packages() {

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) ) {

			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		}

		$woo_cp_wrapper = new wf_shipping_canada_post_admin_helper();

		$order_id = base64_decode( $_GET['ph_canada_post_generate_packages'] );
		$order    = wc_get_order( $order_id );

		$addOptions = array(
			'sign'           => in_array( 'SO', $this->settings['options'] ) ? true : false,
			'pa18'           => in_array( 'PA18', $this->settings['options'] ) ? true : false,
			'pa19'           => in_array( 'PA19', $this->settings['options'] ) ? true : false,
			'cod'            => in_array( 'COD', $this->settings['options'] ) ? true : false,
			'cov'            => in_array( 'COV', $this->settings['options'] ) ? true : false,
			'hfp'            => in_array( 'HFP', $this->settings['options'] ) ? true : false,
			'dns'            => in_array( 'DNS', $this->settings['options'] ) ? true : false,
			'manual_package' => false,
		);

		PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, '_ph_canada_post_enabled_options', $addOptions );

		$result = $this->pre_check_order_items( $order );

		if ( ! $result ) {

			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, '_ph_canada_post_stored_packages', array() );

			if ( ! headers_sent() ) {
				wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit#wfCanadaPost_metabox' ) );
			}
			exit;
		}

		// Case of Multiple Shipping Address
		$multiship      = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_multiple_shipping' );
		$parcelContents = array();

		if ( $multiship == 'yes' ) {

			$multi_ship_packages = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_wcms_packages' );

			foreach ( $multi_ship_packages as $package_key => $package ) {

				$serviceCode = $this->ph_get_shipping_service( $order, false, $package_key );

				$package = $woo_cp_wrapper->ph_get_package_request_wrapper( $order, $serviceCode, $package_key );

				$parcelContents = array_merge( $parcelContents, $package );
			}
		} else {

			$serviceCode = $this->ph_get_shipping_service( $order, false );

			$parcelContents = $woo_cp_wrapper->ph_get_package_request_wrapper( $order, $serviceCode );
		}

		if ( ! isset( $this->package_to_store ) ) {
			$this->package_to_store = array();
		}

		if ( ! empty( $parcelContents ) ) {
			foreach ( $parcelContents as $parcel ) {
				// In case of weight based coming as string not array
				if ( gettype( $parcel ) == 'string' ) {
					$parcel = array( $parcel );
				}
				foreach ( $parcel as $content ) {
					if ( gettype( $content ) == 'string' && strstr( $content, '<parcel-characteristics>' ) !== false ) {

						// Taking weight and dimensions in default unit, which is at 3rd index, to display in store units
						[$length, $width, $height] = ( isset( $parcel[3]['dimensions'] ) ) ? $parcel[3]['dimensions'] : array( null, null, null );
						$weight                    = isset( $parcel[3]['weight'] ) ? $parcel[3]['weight'] : null;

						$box_name = isset( $parcel[1] ) ? (string) $parcel[1] : null;
						// PDS-123
						$coverage = 0;
						if ( strstr( $content, '<options>' ) !== false ) {
							$option_details = strstr( $content, '<options>' ) . '<options>';
							$option_details = strstr( $option_details, '</options>', true ) . '</options>';
							$option_details = simplexml_load_string( $option_details );
							foreach ( $option_details as $key => $option_detail ) {
								if ( (string) $option_detail->{'option-code'} == 'COV' ) {
									// PDS-243
									$coverage_convert = isset( $option_detail->{'option-amount'} ) ? (string) $option_detail->{'option-amount'} : null;
									$coverage         = $coverage_convert ? PH_WC_CP_Common::ph_convert_rate( $coverage_convert, $this->settings['conversion_rate'], true ) : 0;
								}
							}
						}

						$this->package_to_store[] = array(
							'Weight'          => array(
								'Value' => $weight,
							),
							'Dimensions'      => array(
								'Length' => $length,
								'Width'  => $width,
								'Height' => $height,
							),
							'Coverage'        => $coverage,
							'box-name'        => $box_name,
							'Package_request' => $parcel,
						);
					}
				}
			}
		} else {

			$parcel_items = array();
			$order_items  = $order->get_items();
			$coverage     = 0;

			if ( ! empty( $order_items ) ) {

				foreach ( $order_items as $key => $item ) {

					$order_item_product = new WC_Order_Item_Product( $item->get_id() );

					$order_item_id = $order_item_product->get_variation_id();

					if ( empty( $order_item_id ) ) {

						$order_item_id = $order_item_product->get_product_id();
					}

					$order_item     = wc_get_product( $order_item_id );
					$order_item_qty = $item->get_quantity();
					// PDS-123
					$product_price = (float) $order_item->get_price();
					$coverage     += $product_price * $order_item_qty;

					if ( ! $order_item->needs_shipping() ) {
						continue;
					}

					$parcel_items[ $order_item_id ][] = array(
						'item_obj'	=> $order_item,
					);
					$parcel_items[ $order_item_id ][] = $order_item_qty;
				}
			}

			$parcel = array(
				'0' => null,
				'1' => null,
				'2' => $parcel_items,
			);

			$this->package_to_store[] = array(
				'Weight'          => array(
					'Value' => 0,
				),
				'Dimensions'      => array(
					'Length' => null,
					'Width'  => null,
					'Height' => null,
				),
				'Coverage'        => $coverage,
				'box-name'        => ( 'box_packing' === $this->settings['packing_method'] ) ? 'Manual Box' : null,
				'Package_request' => $parcel,
			);

			PH_WC_CP_Common::ph_add_debug_log( 'No Packages Generated from Parcel Packing Method. Manually added Packages', $this->settings['debug'] );
		}

		PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, '_ph_canada_post_stored_packages', $this->package_to_store );

		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit#wfCanadaPost_metabox' ) );
		}

		exit;
	}

	/**
	 * Create Return Shipment.
	 */
	public function ph_canadapost_create_return_shipment() {

		$returnTrackingPin = '';

		list($shipmentId, $orderId) = explode( '||', base64_decode( $_GET['ph_canadapost_create_return_shipment'] ) );

		$request = $this->get_return_shipment_request( $shipmentId, $orderId );

		if ( ! empty( $request ) ) {

			$wsdl     = plugin_dir_path( __DIR__ ) . 'includes/wsdl/authreturn.wsdl';
			$hostName = ( $this->settings['production'] ) ? 'soa-gw.canadapost.ca' : 'ct.soa-gw.canadapost.ca';
			// SOAP URI
			$location = 'https://' . $hostName . '/rs/soap/authreturn/v2';
			// Set WS Security UsernameToken
			$client                  = new SoapClient(
				$wsdl,
				array(
					'location' => $location,
					'trace'    => true,
				)
			);
			$WSSENS                  = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
			$usernameToken           = new stdClass();
			$usernameToken->Username = new SoapVar( $this->settings['merchant_username'], XSD_STRING, null, null, null, $WSSENS );
			$usernameToken->Password = new SoapVar( $this->settings['merchant_password'], XSD_STRING, null, null, null, $WSSENS );
			$content                 = new stdClass();
			$content->UsernameToken  = new SoapVar( $usernameToken, SOAP_ENC_OBJECT, null, null, null, $WSSENS );
			$header                  = new SOAPHeader( $WSSENS, 'Security', $content );
			$client->__setSoapHeaders( $header );
			try {
					$result = $client->__soapCall( 'CreateAuthorizedReturn', $request );
					// Parse Response
				if ( isset( $result->{'authorized-return-info'} ) ) {

					$returnTrackingPin 		= isset( $result->{'authorized-return-info'}->{'tracking-pin'} ) ? $result->{'authorized-return-info'}->{'tracking-pin'} : '';
					$return_qr_code 		= isset($result->{'authorized-return-info'}->{'public-key-info'}) ? ($result->{'authorized-return-info'}->{'public-key-info'}->{'qr-code'} ?? '') : '';
					$return_qr_code_expiry	= isset($result->{'authorized-return-info'}->{'public-key-info'}) ? ($result->{'authorized-return-info'}->{'public-key-info'}->{'expiry-date'} ?? '') : '';

					$order              = wc_get_order( $orderId );
					$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

					$wc_storage_handler->ph_update_meta_data( 'ph_canada_post_return_tracking_id_' . $shipmentId, $returnTrackingPin );

					if( $return_qr_code ) {

						$wc_storage_handler->ph_update_meta_data( '_ph_woo_canadapost_shipping_return_qr_code_' . $shipmentId, base64_encode($return_qr_code) );
						$wc_storage_handler->ph_update_meta_data( '_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $shipmentId, $return_qr_code_expiry );
					}

					foreach ( $result->{'authorized-return-info'}->{'artifacts'} as $artifact ) {
						$update_status = $wc_storage_handler->ph_update_meta_data( 'ph_canadapost_return_shippingLabel_artifact_' . $shipmentId, $artifact->{'artifact-id'} );
						if ( $update_status === false ) {

							PH_WC_CP_Common::ph_add_log_on_page( 'Database Update Error : Unable to update Return Label Artifact Id.', $this->settings['debug'] );
						}
					}

					$wc_storage_handler->ph_save_meta_data();
				} else {
					foreach ( $result->{'messages'}->{'message'} as $message ) {

						PH_WC_CP_Common::ph_add_log_on_page( 'Error Code : <pre>' . print_r( $message->code . '<br/>', true ) . '</pre>', $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_log_on_page( 'Error Msg : <pre>' . print_r( $message->description . '<br/>', true ) . '</pre>', $this->settings['debug'] );

						PH_WC_CP_Common::ph_add_debug_log( '-------------------- Return Shipment Error --------------------', $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
					}
				}
			} catch ( Exception $exception ) {

				PH_WC_CP_Common::ph_add_log_on_page( 'Fault Code : <pre>' . print_r( trim( $exception->faultcode ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_log_on_page( 'Fault Reason : <pre>' . print_r( trim( $exception->getMessage() ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );

				PH_WC_CP_Common::ph_add_debug_log( '-------------------- Return Shipment Fault --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $exception->faultcode, $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $exception->getMessage(), $this->settings['debug'] );
			}


			PH_WC_CP_Common::ph_add_log_on_page( '<br/> CANADA POST RETURN SHIPMENT REQUEST: <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $client->__getLastRequest() ), true ) . '</pre>', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_log_on_page( '<br/> CANADA POST RETURN SHIPMENT RESPONSE: <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $client->__getLastResponse() ), true ) . '</pre>', $this->settings['debug'] );

			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Return Shipment Request --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $client->__getLastRequest() ), $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Return Shipment Response --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $client->__getLastResponse() ), $this->settings['debug'] );
		} else {

			PH_WC_CP_Common::ph_add_debug_log( 'Return Shipment Request Error: Request is empty.', $this->settings['debug'] );
		}

		// Hook to get Canada Post Return Trakcing Ids
		do_action( 'ph_canada_post_shipment_tracking_ids', $returnTrackingPin, $orderId );

		if ( ! $this->settings['debug'] && ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $orderId . '&action=edit' ) );
		}
		exit();
	}

	/**
	 * Get Return Shipment Request.
	 */
	public function get_return_shipment_request( $shipmentId, $orderId ) {

		if ( empty( $shipmentId ) ) {
			return;
		}

		if ( empty( $orderId ) ) {
			return;
		}

		$package_details  = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $orderId, 'wf_woo_canadapost_packageDetails_' . $shipmentId );
		$shipping_service = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $orderId, 'ph_canadapost_service_code_' . $shipmentId );

		if ( empty( $shipping_service ) ) {

			$shipping_service = $this->ph_get_shipping_service( wc_get_order( $orderId ), false );
		}

		$request = null;

		if ( ! empty( $package_details['Weight'] ) ) {

			$order            	= wc_get_order( $orderId );
			$shipping_address 	= $order->get_address( 'shipping' );
			$multiship        	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $orderId, '_multiple_shipping' );
			$create_public_key 	= $this->settings['create_qr_code'] && '8.5x11' === $this->settings['output_format'] ? true : false ;
			$create_qr_code 	= $create_public_key;

			if ( $multiship == 'yes' ) {

				$shipping_address = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $orderId, 'ph_canada_post_multiple_shipping_address_' . $shipmentId );
			}

			$request = array(

				'create-authorized-return-request' => array(

					'locale'            => 'EN',
					'mailed-by'         => $this->settings['customer_number'],
					'authorized-return' => array(

						'service-code'		=> $shipping_service,
						'returner'			=> array(

							'name'             => $shipping_address['first_name'] . ' ' . $shipping_address['last_name'],
							'company'          => ! empty( $shipping_address['company'] ) ? $shipping_address['company'] : '-',
							'domestic-address' => array(
								'address-line-1' => $shipping_address['address_1'],
								'city'           => $shipping_address['city'],
								'province'       => $shipping_address['state'],
								'postal-code'    => str_replace( ' ', '', $shipping_address['postcode'] ),
							),
						),
						'receiver'               => array(

							'name'             => $this->settings['sender_name'],
							'company'          => $this->settings['sender_company_name'],
							'domestic-address' => array(

								'address-line-1' => $this->settings['sender_address_line1'],
								'city'           => $this->settings['sender_city'],
								'province'       => $this->settings['sender_state'],
								'postal-code'    => str_replace( ' ', '', $this->settings['origin'] ),
							),
						),
						'parcel-characteristics' => array(

							'weight' => $package_details['Weight'],
						),
						'print-preferences'      => array(
							'encoding'      => 'PDF',
							'output-format' => $this->settings['output_format'],
						),
						'settlement-info'        => array(
							'contract-id' => $this->settings['contract_number'],
						),
					),
				),
			);

			// Generating QR code is supported only for the '8.5x11' label format.
			if ($create_public_key) {

				$request['create-authorized-return-request']['authorized-return']['create-public-key']	= $create_public_key;
				$request['create-authorized-return-request']['authorized-return']['create-qr-code']	= $create_qr_code;
			}

			if ( ph_canada_post_woocommerce_shipping_setup::$automated_registration ) {
				$request['create-authorized-return-request']['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;
			}

			// For Non Cotract shipment Contract Id node must not be available in request
			if ( $this->service_type == 'non_contract' ) {
				unset( $request['create-authorized-return-request']['authorized-return']['settlement-info']['contract-id'] );
			}

			// DImension of Package
			if ( ! empty( $package_details['Length'] ) && ! empty( $package_details['Width'] ) && ! empty( $package_details['Height'] ) ) {
				$request['create-authorized-return-request']['authorized-return']['parcel-characteristics']['dimensions'] = array(
					'length' => $package_details['Length'],
					'width'  => $package_details['Width'],
					'height' => $package_details['Height'],
				);
			}
		}

		return apply_filters( 'ph_canada_post_return_shipment', $request, $shipmentId, $orderId );
	}

	/**
	 * Print Return Label.
	 */
	public function ph_canadapost_print_return_shipment() {
		list($shipmentId, $artifactId, $orderId) = explode( '||', base64_decode( $_GET['ph_canadapost_print_return_shipment'] ) );

		// Soap require artifactid not the link to the label
		if ( strpos( $artifactId, 'http' ) !== false ) {
			$artifactId = explode( '/', $artifactId );
			$artifactId = $artifactId[ count( $artifactId ) - 2 ];
		}

		$wsdl     = plugin_dir_path( __DIR__ ) . 'includes/wsdl/artifact.wsdl';
		$hostName = ( $this->settings['production'] ) ? 'soa-gw.canadapost.ca' : 'ct.soa-gw.canadapost.ca';
		// SOAP URI
		$location = 'https://' . $hostName . '/rs/soap/artifact';
		// Set WS Security UsernameToken
		$client                  = new SoapClient(
			$wsdl,
			array(
				'location'       => $location,
				'trace'          => true,
				'stream_context' => stream_context_create( array( 'http' => array( 'protocol_version' => 1.0 ) ) ),
			)
		);
		$WSSENS                  = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
		$usernameToken           = new stdClass();
		$usernameToken->Username = new SoapVar( $this->settings['merchant_username'], XSD_STRING, null, null, null, $WSSENS );
		$usernameToken->Password = new SoapVar( $this->settings['merchant_password'], XSD_STRING, null, null, null, $WSSENS );
		$content                 = new stdClass();
		$content->UsernameToken  = new SoapVar( $usernameToken, SOAP_ENC_OBJECT, null, null, null, $WSSENS );
		$header                  = new SOAPHeader( $WSSENS, 'Security', $content );
		$client->__setSoapHeaders( $header );
		try {
			// Execute Request
			$result = $client->__soapCall(
				'GetArtifact',
				array(
					'get-artifact-request' => array(
						'artifact-id' => $artifactId,
						'platform-id' => PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER,
					),
				),
				null,
				null
			);

			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Print Return Shipment Request --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $client->__getLastRequest() ), $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Print Return Shipment Response --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $client->__getLastResponse() ), $this->settings['debug'] );

			// Parse Response
			if ( isset( $result->{'artifact-data'} ) ) {
				if ( strpos( $result->{'artifact-data'}->{'mime-type'}, 'application/pdf' ) !== false ) {
					$exten = 'pdf';
				} else {
					$exten = 'zpl';
				}
						header( 'Content-Type: image/pdf' );
						header( 'Content-disposition: attachment; filename="Canadapost-ReturnLabel-' . $artifactId . '.' . $exten );
						echo base64_decode( $result->{'artifact-data'}->{'image'} );
						exit;
			} else {
				foreach ( $result->{'messages'}->{'message'} as $message ) {
					if ( ! empty( $message ) ) {
							$code        = is_object( $message ) ? $message->code : $message;
							$description = is_object( $message ) ? $message->description : '';

							PH_WC_CP_Common::ph_add_log_on_page( 'Error Code : <pre>' . print_r( trim( $code ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );
							PH_WC_CP_Common::ph_add_log_on_page( 'Error Message : <pre>' . print_r( trim( $description ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );

							PH_WC_CP_Common::ph_add_debug_log( '-------------------- Print Return Shipment Error --------------------', $this->settings['debug'] );
							PH_WC_CP_Common::ph_add_debug_log( $code, $this->settings['debug'] );
							PH_WC_CP_Common::ph_add_debug_log( $description, $this->settings['debug'] );
					}
				}
			}
		} catch ( SoapFault $exception ) {

			PH_WC_CP_Common::ph_add_log_on_page( 'Fault Code : <pre>' . print_r( trim( $exception->faultcode ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_log_on_page( 'Fault Reason : <pre>' . print_r( trim( $exception->getMessage() ) . '<br/>', true ) . '</pre>', $this->settings['debug'] );


			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Print Return Shipment Fault --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( $exception->faultcode, $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( $exception->getMessage(), $this->settings['debug'] );
		}

		PH_WC_CP_Common::ph_add_log_on_page( 'Return Shipment Print Request : <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $client->__getLastRequest() ), true ) . '</pre>', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_log_on_page( 'Return Shipment Print Response : <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $client->__getLastResponse() ), true ) . '</pre>', $this->settings['debug'] );

		if ( ! $this->settings['debug'] && ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $orderId . '&action=edit' ) );
		}
		exit();
	}

	public function ph_clear_history() {

		if ( ! $this->ph_user_permission() ) {
			return;
		}

		$order_id = base64_decode( $_GET['ph_clear_history'] );

		if ( empty( $order_id ) ) {
			return;
		}

		if ( $this->service_type == 'contract' ) {

			$manifestLink             = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestLink', false );
			$manifestArtifactLinkList = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestArtifactLink', false );

			if ( ! empty( $manifestLink ) || ! empty( $manifestArtifactLinkList ) ) {
				return;
			}
		}

		$void_shipments = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_void', false );

		if ( empty( $void_shipments ) ) {
			return;
		}

		$order              = wc_get_order( $order_id );
		$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

		foreach ( $void_shipments as $void_shipment_id ) {

			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_refund_link_' . $void_shipment_id );

			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_packageDetails_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_boxid_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shippingLabel_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shippingLabel_accept_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_commercial_Label_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipmentId', $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipment_void', $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'ph_canadapost_service_code_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'ph_canada_post_return_tracking_id_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'ph_canadapost_return_shippingLabel_artifact_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipment_refund_id_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( '_ph_woo_canadapost_shipping_qr_code_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( '_ph_woo_canadapost_shipping_qr_code_media_type_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( '_ph_woo_canadapost_shipping_return_qr_code_' . $void_shipment_id );
			$wc_storage_handler->ph_delete_meta_data( '_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $void_shipment_id );
		}

		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipment_void_errormessage' );
		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_printLabelErrorMessage' );
		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_service_code' );
		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipment_error_msg' );
		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_shipmentStatus' );
		$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_trackingPin' );
		$wc_storage_handler->ph_delete_meta_data( 'ph_canada_post_generate_packages_rates_response' );
		$wc_storage_handler->ph_save_meta_data();

		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
		}
		exit;
	}

	/**
	 * Get Refund for Non-Contract Shipment.
	 */
	public function ph_canadapost_refund_shipment() {
		$refund_params = explode( '||', base64_decode( $_GET['ph_canadapost_refund_shipment'] ) );

		$shipment_id = $refund_params[0];
		$refund_link = $refund_params[1];
		$order_id    = $refund_params[2];

		$order              = wc_get_order( $order_id );
		$billing_email      = $order->get_billing_email();
		$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

		// Non Contract Shipment Refund using Contract API
		$xmlRequest = <<<XML
	<?xml version="1.0" encoding="utf-8"?>
	<shipment-refund-request xmlns="http://www.canadapost.ca/ws/shipment-v8">
		<email>{$billing_email}</email>
	</shipment-refund-request>
	XML;
		$response   = wp_remote_post(
			$refund_link,
			array(
				'method'    => 'POST',
				'timeout'   => 70,
				'sslverify' => 0,
				'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.shipment-v8+xml', 'application/vnd.cpc.shipment-v8+xml' ),
				'body'      => $xmlRequest,
			)
		);

		$refund_error_message = '';
		$refund_success       = false;

		if ( is_wp_error( $response ) ) {
			$response = '';
		}
		if ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response = '';
		}

		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( '<root>' . preg_replace( '/<\?xml.*\?>/', '', $response ) . '</root>' );

		if ( ! $xml ) {
			$refund_error_message .= 'Failed loading XML;';
			$refund_error_message .= $response . ';';
			foreach ( libxml_get_errors() as $error ) {
				$refund_error_message .= $error->message;
			}
		} elseif ( $xml->{'messages'} ) {
			$messages = $xml->{'messages'}->children( 'http://www.canadapost.ca/ws/messages' );
			foreach ( $messages as $message ) {
				$refund_error_message .= 'Error Code: ' . $message->code . "\n";
				$refund_error_message .= 'Error Msg: ' . $message->description . "\n\n";

				PH_WC_CP_Common::ph_add_debug_log( '-------------------- Refund Shipment Error --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
			}
		} elseif ( $xml->{'shipment-refund-request-info'} ) {
			$refund_success    = true;
			$service_ticket_id = $xml->{'shipment-refund-request-info'}->{'service-ticket-id'};

			$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shipment_void', $shipment_id );
			$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shipment_refund_id_' . $shipment_id, (string) $service_ticket_id, true );

			$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_shipment_void_errormessage', $refund_error_message );
			$wc_storage_handler->ph_save_meta_data();

			if ( ! headers_sent() ) {
				wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
			}
			exit;
		}

		$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_shipment_void_errormessage', $refund_error_message );

		$wc_storage_handler->ph_save_meta_data();

		PH_WC_CP_Common::ph_add_debug_log( '-------------------- Refund Link --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( $refund_link, $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- Refund Shipment Request --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( $xmlRequest, $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- Refund Shipment Response --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( print_r( $response, 1 ), $this->settings['debug'] );

		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
		}
		exit;
	}

	public function ph_canadapost_void_shipment() {
		$user_ok = $this->ph_user_permission();
		if ( ! $user_ok ) {
			return;
		}

		$void_params = explode( '||', base64_decode( $_GET['ph_canadapost_void_shipment'] ) );

		if ( empty( $void_params ) || ! is_array( $void_params ) || count( $void_params ) != 2 ) {
			return;
		}

		$shipment_id = $void_params[0];
		$order_id    = $void_params[1];

		$platform_id = ph_canada_post_woocommerce_shipping_setup::$automated_registration ? '-' . PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;
		$endpoint    = ( $this->service_type == 'contract' ) ? $this->service_url . $this->settings['customer_number'] . $platform_id . '/' . $this->settings['customer_number'] . '/shipment/' . $shipment_id : $this->service_url . $this->settings['customer_number'] . $platform_id . '/ncshipment/' . $shipment_id;

		$response = wp_remote_post(
			$endpoint,
			array(
				'method'    => 'DELETE',
				'timeout'   => 70,
				'sslverify' => 0,
				'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.shipment-v8+xml', 'application/vnd.cpc.shipment-v8+xml' ),
			)
		);

		$void_error_message = '';
		$void_success       = false;
		if ( is_wp_error( $response ) ) {
			$response = '';
		} elseif ( ! empty( $response['response']['code'] ) && $response['response']['code'] == '204' ) {
			$void_success = true;
		} elseif ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response = '';
		}

		if ( $void_success == false ) {
			$void_error_message = 'void shipment failed.';
			libxml_use_internal_errors( true );
			$xml = simplexml_load_string( '<root>' . preg_replace( '/<\?xml.*\?>/', '', $response ) . '</root>' );
			if ( ! $xml ) {
				$void_error_message .= 'Failed loading XML;';
				$void_error_message .= $response . ';';
				foreach ( libxml_get_errors() as $error ) {
					$void_error_message .= $error->message;
				}
			} elseif ( $xml->{'messages'} ) {
					$messages = $xml->{'messages'}->children( 'http://www.canadapost.ca/ws/messages' );
				foreach ( $messages as $message ) {
					$void_error_message .= 'Error Code: ' . $message->code . "\n";
					$void_error_message .= 'Error Msg: ' . $message->description . "\n\n";

					PH_WC_CP_Common::ph_add_debug_log( '-------------------- Void Shipment Error --------------------', $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
				}
			}
		} elseif ( $void_success == true ) {
			PH_WC_Canada_Post_Storage_Handler::ph_add_and_save_meta_data( $order_id, 'wf_woo_canadapost_shipment_void', $shipment_id );
		}

		PH_WC_CP_Common::ph_add_debug_log( '-------------------- Void Shipment Endpoint --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( $endpoint, $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- Void Shipment Response --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( print_r( $response, 1 ), $this->settings['debug'] );

		PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, 'wf_woo_canadapost_shipment_void_errormessage', $void_error_message );
		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
		}
		exit;
	}

	public function ph_canadapost_get_manifest() {

		if ( ! $this->ph_user_permission() ) {
			return;
		}

		$order_id = $_GET['ph_canadapost_get_manifest'];

		$order = wc_get_order( $order_id );

		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$manifestLinkList = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestLink', false );

		if ( ! empty( $manifestLinkList ) ) {
			foreach ( $manifestLinkList as $manifestLink ) {
				$this->ph_get_manifest( $manifestLink, $order );
			}
		}

		// Redirect back to order page
		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
		}
		exit;
	}

	private function ph_user_permission() {

		// Check if user has rights to generate invoices
		$current_user = wp_get_current_user();
		$allowed_user = false;

		if ( $current_user instanceof WP_User ) {

			// if (in_array('administrator', $current_user->roles) || in_array('shop_manager', $current_user->roles)) {
			// $user_ok = true;
			// }

			if ( ( isset( $current_user->allcaps['edit_shop_order'] ) && $current_user->allcaps['edit_shop_order'] ) || ( isset( $current_user->allcaps['edit_shop_orders'] ) && $current_user->allcaps['edit_shop_orders'] ) ) {

				$allowed_user = true;
			}
		}
		return $allowed_user;
	}

	public function ph_canadapost_transmit_shipment() {

		if ( ! $this->ph_user_permission() ) {
			return;
		}

		$order = wc_get_order( $_GET['ph_canadapost_transmit_shipment'] );

		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$this->ph_transmit_shipment( $order );
		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $_GET['ph_canadapost_transmit_shipment'] . '&action=edit' ) );
		}
		exit;
	}

	public function ph_canadapost_view_manifest() {
		$manifestUrlAndID = explode( '||', base64_decode( $_GET['ph_canadapost_view_manifest'] ) );
		$service_url      = $manifestUrlAndID[0];
		$accept           = $manifestUrlAndID[1];
		$orderId          = $manifestUrlAndID[2];

		$response = wp_remote_post(
			$service_url,
			array(
				'method'    => 'GET',
				'timeout'   => 70,
				'sslverify' => 0,
				'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], $accept ),
			)
		);

		header( 'Content-Type: application/pdf' );
		header( 'Content-disposition: attachment; filename="Artifact_PO_' . $orderId . '.pdf"' );
		print( $response['body'] );
		exit;
	}

	public function ph_canadapost_create_shipment() {

		if ( ! $this->ph_user_permission() ) {
			return;
		}

		$order_id = $_GET['ph_canadapost_create_shipment'];

		$order = wc_get_order( $order_id );

		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$shipment_ids = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId' );

		$create_shipment_ok = false;

		if ( empty( $shipment_ids ) ) {

			$create_shipment_ok = $this->ph_create_shipment( $order );
		} else {

			if ( $this->settings['debug'] ) {

				_e( 'Canada Post label generation Suspended. Label has been already generated.', 'wf-shipping-canada-post' );
			}

			if ( class_exists( 'WC_Admin_Meta_Boxes' ) ) {

				WC_Admin_Meta_Boxes::add_error( 'Canada Post label generation Suspended. Label has been already generated.', 'wf-shipping-canada-post' );
			}
		}

		// $serviceCode = $this->ph_get_shipping_service($order,false);
		// some services are not eligible for tracking
		// if( $create_shipment_ok && !in_array( $serviceCode, PH_WC_CP_Constants::NON_TRACKABLE_SERVICES ) ){

		if ( $create_shipment_ok ) {
			$this->add_tracking_details( $order );
		}

		if ( ! $this->settings['debug'] && ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
		} else {
			echo '<a href="' . admin_url( '/post.php?post=' . $order_id . '&action=edit' ) . '">Go Back</a>';
		}
		exit;
	}

	private function add_tracking_details( $order, $bulk_label = false ) {
		$order_id      = $order->get_id();
		$tracking_pins = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_trackingPin', false );

		$tracking_pins_array = array();
		$tracking_pins_cs    = '';

		if ( ! empty( $tracking_pins ) && is_array( $tracking_pins ) ) {

			foreach ( $tracking_pins as $key => $value ) {

				$tracking_num = explode( '||', $value );

				if ( isset( $tracking_num[1] ) && ! empty( $tracking_num[1] ) ) {
					$tracking_pins_array[ $key ] = $tracking_num[1];
				}
			}
		}

		if ( ! empty( $tracking_pins_array ) ) {
			$tracking_pins_cs = implode( ',', $tracking_pins_array );
		}

		// Hook to get Canada Post Tracking Ids
		do_action( 'ph_canada_post_shipment_tracking_ids', $tracking_pins_cs, $order_id );

		// Shipment Tracking (Auto)
		$admin_notice = '';
		try {
			$admin_notice = PHCanadaPostTrackingUtil::ph_cp_update_tracking_data( $order_id, $tracking_pins_cs, 'canada-post', WF_Tracking_Admin_CanadaPost::SHIPMENT_SOURCE_KEY, WF_Tracking_Admin_CanadaPost::SHIPMENT_RESULT_KEY );
		} catch ( Exception $e ) {
			$admin_notice = '';
			// Do nothing.
		}
		// Shipment Tracking (Auto)
		if ( '' != $admin_notice && ! $bulk_label ) {
			WF_Tracking_Admin_CanadaPost::display_admin_notification_message( $order_id, $admin_notice );
		}
	}

	public function ph_canadapost_view_label() {
		$shipmentDetails = explode( '|', base64_decode( $_GET['ph_canadapost_view_label'] ) );
		if ( count( $shipmentDetails ) != 4 ) {
			exit;
		}

		$service_url       = $shipmentDetails[1];
		$accept            = $shipmentDetails[2];
		$order_id          = $shipmentDetails[3];

		$response = $this->get_artifact_response( $service_url, $accept );
		if ( is_wp_error( $response ) ) {
			$response = '';
		}

		if ( ! empty( $response['response']['code'] ) && (string) $response['response']['code'] == '400' ) {

			$printLabelErrorMessage = $response['response']['message'];

			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, 'wf_woo_canadapost_printLabelErrorMessage', $printLabelErrorMessage );

			if ( ! headers_sent() ) {
				wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit' ) );
			}
			exit();
		} else {

			$order              = wc_get_order( $order_id );
			$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );
			$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_printLabelErrorMessage' );
			$wc_storage_handler->ph_save_meta_data();

			header( 'Content-Type: application/pdf' );
			header( 'Content-disposition: attachment; filename="ShipmentArtifact-' . $shipmentDetails[0] . '.pdf"' );
			print( $response['body'] );
			exit;
		}

		/*
		TODO Capture the error message if any ["response"]=> array(2) { ["code"]=> int(200) ["message"]=> string(2) "OK" }
		*/
	}

	/**
	 * Retrieves public key information, processes QR code data, and returns or downloads an image.
	 *
	 * This function decodes shipment details passed via the URL, retrieves a response from the specified service URL,
	 * processes the QR code data from the response, and either returns the QR code as an associative array
	 * or initiates a PNG file download.
	 *
	 * @param string $context Optional. Defines whether to return the QR code as an associative array ('view') 
	 *                        or to download it as a PNG file. Default is ''.
	 * @param array  $shipment_details Optional. An array of shipment details that includes data like 
	 *                                 shipment ID, service URL, content type, and order ID. 
	 *                                 If not provided, the shipment details are decoded from a base64-encoded 
	 *                                 string passed via $_GET['ph_get_public_key_info'].
	 *
	 * @return array|string|void The associative array containing QR code data if the context is 'view'; 
	 *                           otherwise, initiates a PNG file download and exits. Returns false on error.
	 */
	public function ph_get_public_key_info($context = '', $shipment_details = array()) {

		if (empty($shipment_details)) {

			$shipment_details = explode('|', base64_decode($_GET['ph_get_public_key_info']));
		}

		if (count($shipment_details) != 4) {
			exit;
		}

		$shipment_id 			= $shipment_details[0];
		$service_url       		= $shipment_details[1];
		$accept = $content_type = $shipment_details[2];
		$order_id          		= $shipment_details[3];

		$response = $this->get_artifact_response($service_url, $accept, $content_type);

		// Check if the response is an error
		if (is_wp_error($response)) {

			$error_message = $response->get_error_message();

			PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost QR Code WP Error --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( $error_message, $this->settings['debug'] );

			if ($context == 'view') {

				return false;
			}

			wp_die('Request failed: ' . $error_message);
		} else {

			$response_body = wp_remote_retrieve_body($response);
			$response_code = wp_remote_retrieve_response_code($response);

			// Handle cases where the response code is not 200 (OK)
			if (200 !== $response_code) {

				$response_message = wp_remote_retrieve_response_message($response);

				PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost QR Code Error --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $response_message, $this->settings['debug'] );

				if ($context == 'view') {

					return false;
				}

				wp_die('Unexpected Error: ' . $response_message . '[Code: ' . $response_code . ']');
			}

			$qr_code_xml = simplexml_load_string($response_body, 'SimpleXMLElement', LIBXML_NOCDATA);

			// Convert the SimpleXML object to JSON and then to an associative array
			$qr_code_json 	= json_encode($qr_code_xml);
			$qr_code_array 	= json_decode($qr_code_json, true);

			if ($context == 'view') {

				return $qr_code_array;
			}

			$this->ph_download_qr_code($shipment_id, $qr_code_array['qr-code']);
		}
	}

	/**
	 * Downloads the QR code image for a specified shipment.
	 *
	 * This function either processes the shipment ID and order ID from a base64-encoded string passed via the URL,
	 * or uses the provided shipment ID and QR code data to generate and download a PNG file of the QR code.
	 *
	 * @param string|null $shipment_id Optional. The shipment ID for which to download the QR code.
	 *                                 If not provided, it will be retrieved from a base64-encoded string in the URL.
	 * @param string|null $qr_code_data Optional. The base64-encoded QR code data. 
	 *                                   If not provided, it will be retrieved using the order ID associated with the shipment.
	 *
	 * @return void Initiates a PNG file download of the QR code image. Returns early if shipment details are invalid.
	 */

	public function ph_download_qr_code($shipment_id = null, $qr_code_data = null) {

		$return_file_name = null;

		if( empty($shipment_id) ) {

			$shipment_details = explode('|', base64_decode($_GET['ph_download_qr_code']));

			if (count($shipment_details) != 2) {
				return;
			}

			$shipment_id  	= $shipment_details[0];
			$order_id 		= $shipment_details[1];

			$qr_code_data = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_woo_canadapost_shipping_return_qr_code_' . $shipment_id );
			$return_file_name = 'Return-';
		}

		$qr_code_image_data = base64_decode($qr_code_data);
		$image 				= imagecreatefromstring($qr_code_image_data);

		header('Content-Description: File Transfer');
		header('Content-Type: image/png');
		header('Content-Disposition: attachment; filename="Canada-Post-' . $return_file_name . 'QR-Code-' . $shipment_id . '.png"');

		if (ob_get_contents()) {
			ob_clean();
		}

		flush();

		imagepng($image);
		imagedestroy($image);
		exit;
	}

	public function get_artifact_response( $service_url, $accept, $content_type = null ) {

		$response = wp_remote_post(
			$service_url,
			array(
				'method'    => 'GET',
				'timeout'   => 70,
				'sslverify' => 0,
				'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], $accept, $content_type ),
			)
		);
		return $response;
	}

	public function ph_transmit_shipment( $order ) {
		$platform_id = ph_canada_post_woocommerce_shipping_setup::$automated_registration ? '-' . PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;
		$service_url = $this->service_url . $this->settings['customer_number'] . $platform_id . '/' . $this->settings['customer_number'] . '/manifest';

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) ) {
			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		}
		$woo_cp_wrapper = new wf_shipping_canada_post_admin_helper();

		$requestedShippingPoint = str_replace( ' ', '', strtoupper( $woo_cp_wrapper->origin ) );
		$shippingPoint          = $this->settings['pickup'] ? '<requested-shipping-point>' . $requestedShippingPoint . '</requested-shipping-point>' : '';
		$pickupIndicator        = $this->settings['pickup'] ? '<cpc-pickup-indicator>true</cpc-pickup-indicator>' : '<shipping-point-id>' . $this->settings['pickup_point_id'] . '</shipping-point-id>';
		$xmlRequestArray        = array();
		$xmlRequestArray[]      = <<<XML
	<?xml version="1.0" encoding="UTF-8"?>
	<transmit-set xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns="http://www.canadapost.ca/ws/manifest-v8" >
	<group-ids>
		<group-id>{$this->group_id}</group-id>
	</group-ids>
	{$shippingPoint}
	{$pickupIndicator}
	<detailed-manifests>true</detailed-manifests>
	<method-of-payment>{$this->settings['payment_method']}</method-of-payment>
	<manifest-address>
		<manifest-company>{$this->settings['sender_company_name']}</manifest-company>
		<phone-number>{$this->settings['sender_contact_phone']}</phone-number>
		<address-details>
		<address-line-1>{$this->settings['sender_address_line1']}</address-line-1>
		<city>{$this->settings['sender_city']}</city>
		<prov-state>{$this->settings['sender_state']}</prov-state>
		<country-code>CA</country-code>
		<postal-zip-code>{$requestedShippingPoint}</postal-zip-code>
		</address-details>
	</manifest-address>
	</transmit-set>
	XML;

		// To support Multi-Warehouse Shipping Addon
		$xmlRequestArray = apply_filters( 'ph_canadapost_transmit_shipment', $xmlRequestArray, $order );

		foreach ( $xmlRequestArray as $xmlRequest ) {

			$response = wp_remote_post(
				$service_url,
				array(
					'method'    => 'POST',
					'timeout'   => 70,
					'sslverify' => 0,
					'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.manifest-v8+xml', 'application/vnd.cpc.manifest-v8+xml' ),
					'body'      => $xmlRequest,
				)
			);

			usleep( 500000 );

			$wp_error_message = '';
			$response_status  = '';

			if ( is_wp_error( $response ) ) {
					$wp_error_message = $response->get_error_message();
					$response         = '';
			} elseif ( ! empty( $response['body'] ) ) {
				$response = $response['body'];
			} else {
				$response_status = 'Response Code : ' . $response['response']['code'] . PHP_EOL . 'Response Message : ' . $response['response']['message'];
				$response        = '';
			}

			// Add the logs to WC Logger
			PH_WC_CP_Common::ph_add_debug_log( '-------------------- Transmit Shipment for Order #' . $order->get_order_number() . ' --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Transmit Header Request --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( print_r( PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.manifest-v8+xml', 'application/vnd.cpc.manifest-v8+xml' ), true ), $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Transmit XML Request --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $xmlRequest ), $this->settings['debug'] );

			if ( ! empty( $response ) ) {

				PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Transmit XML Response --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $response ), $this->settings['debug'] );
			} else {

				PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Transmit Response Status --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( $response_status, $this->settings['debug'] );
			}

			libxml_use_internal_errors( true );
			$xml                  = simplexml_load_string( '<root>' . preg_replace( '/<\?xml.*\?>/', '', $response ) . '</root>' );
			$transmitErrorMessage = '';
			if ( ! $xml ) {
				$transmitErrorMessage .= 'Failed loading XML;';
				$transmitErrorMessage .= $response . ';';
				foreach ( libxml_get_errors() as $error ) {
					$transmitErrorMessage .= $error->message;
				}
			} else {
				if ( $xml->{'manifests'} ) {
					$manifest         = $xml->{'manifests'}->children( 'http://www.canadapost.ca/ws/manifest-v8' );
					$manifestLinkList = array();
					if ( $manifest->{'link'} ) {
						foreach ( $manifest->{'link'} as $link ) {
							if ( $link->attributes()->{'rel'} == 'manifest' ) {
								$manifestLinkList[] = (string) $link->attributes()->{'href'};
							}
						}
					}
				}
				if ( $xml->{'messages'} ) {
					$messages = $xml->{'messages'}->children( 'http://www.canadapost.ca/ws/messages' );
					foreach ( $messages as $message ) {
						$transmitErrorMessage .= 'Error Code: ' . $message->code . "\n";
						$transmitErrorMessage .= 'Error Msg: ' . $message->description . "\n\n";

						PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Transmit Error --------------------', $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
						PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
					}
				}
			}

			$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

			if ( ! empty( $transmitErrorMessage ) ) {
				$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_transmitErrorMessage', $transmitErrorMessage );
			}

			if ( ! empty( $manifestLinkList ) ) {
				// A Get Manifest request was made too soon after Transmit Shipment will give - The transmit process has not completed yet error. A sleep time of 350 ms per shipment is recommended.

				sleep( 0.5 );    // In Seconds - 500 Milliseconds

				foreach ( $manifestLinkList as $manifestLink ) {
					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_manifestLink', $manifestLink );

					$this->ph_get_manifest( $manifestLink, $order );
				}
			}

			$wc_storage_handler->ph_save_meta_data();
		}
	}

	public function ph_get_manifest( $manifestLink, $order ) {
		// REST URL
		$service_url = $manifestLink;

		$order_id           = $order->get_id();
		$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

		// Create CreateShipment request xml
		$response = wp_remote_post(
			$service_url,
			array(
				'method'    => 'GET',
				'timeout'   => 70,
				'sslverify' => 0,
				'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.manifest-v8+xml', 'application/vnd.cpc.manifest-v8+xml' ),
			)
		);

		$wp_error_message = '';
		$response_status  = '';

		if ( is_wp_error( $response ) ) {
			$wp_error_message = $response->get_error_message();
			$response         = '';
		} elseif ( ! empty( $response['body'] ) ) {
			$response = $response['body'];
		} else {
			$response_status = 'Response Code : ' . $response['response']['code'] . PHP_EOL . 'Response Message : ' . $response['response']['message'];
			$response        = '';
		}

		// Add the logs to WC Logger
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest for Order #' . $order->get_order_number() . ' --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest Header Request --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( print_r( PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], 'application/vnd.cpc.manifest-v8+xml', 'application/vnd.cpc.manifest-v8+xml' ), true ), $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest Service URL --------------------', $this->settings['debug'] );
		PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest Header Request --------------------', $this->settings['debug'] );

		if ( ! empty( $response ) ) {

			PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest XML Response --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $response ), $this->settings['debug'] );
		} else {

			PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest Response Status --------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $response_status ), $this->settings['debug'] );
		}

		libxml_use_internal_errors( true );
		$xml = simplexml_load_string( '<root>' . preg_replace( '/<\?xml.*\?>/', '', $response ) . '</root>' );

		$manifestErrorMessage = '';
		if ( ! $xml ) {
			$manifestErrorMessage .= 'Failed loading XML' . "\n";
			$manifestErrorMessage .= $response . "\n";
			foreach ( libxml_get_errors() as $error ) {
				$manifestErrorMessage .= "\t" . $error->message;
			}
		} else {
			if ( $xml->{'manifest'} ) {
				$manifest = $xml->{'manifest'}->children( 'http://www.canadapost.ca/ws/manifest-v8' );
				if ( $manifest->{'po-number'} ) {
					$poNumber = (string) $manifest->{'po-number'};
					foreach ( $manifest->{'links'}->{'link'} as $link ) {
						if ( $link->attributes()->{'rel'} == 'artifact' ) {
								$manifestArtifactLink      = (string) $link->attributes()->{'href'};
								$manifestArtifactMediaType = (string) $link->attributes()->{'media-type'};
						}
					}
				}
			}
			if ( $xml->{'messages'} ) {
				$messages = $xml->{'messages'}->children( 'http://www.canadapost.ca/ws/messages' );
				foreach ( $messages as $message ) {
					$manifestErrorMessage .= 'Error Code: ' . $message->code . "\n";
					$manifestErrorMessage .= 'Error Msg: ' . $message->description . "\n\n";

					PH_WC_CP_Common::ph_add_debug_log( '-------------------- CanadaPost Manifest Error --------------------', $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
				}
			}
		}
		if ( ! empty( $manifestArtifactLink ) ) {
			$existing_list = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order->get_id(), 'wf_woo_canadapost_manifestArtifactLink', false );
			if ( ! in_array( $manifestArtifactLink, $existing_list ) ) {

				$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_manifestArtifactLink', $manifestArtifactLink );
				$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_manifestArtifactAccept', $manifestArtifactMediaType );
			}
		}
		if ( ! empty( $manifestErrorMessage ) ) {
			$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_manifestErrorMessage', $manifestErrorMessage );
		}

		$wc_storage_handler->ph_save_meta_data();
	}

	private function ph_is_service_valid_for_country( $order, $service_code, $package_key = false ) {

		$service_valid    = false;
		$shipping_address = $order->get_address( 'shipping' );
		$order_id         = $order->get_id();
		$multiship        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_multiple_shipping' );

		if ( $multiship == 'yes' ) {

			$multi_ship_packages = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_wcms_packages' );

			if ( isset( $multi_ship_packages[ $package_key ] ) && isset( $multi_ship_packages[ $package_key ]['destination'] ) ) {

				$shipping_address = $multi_ship_packages[ $package_key ]['destination'];
			}
		}

		if ( $shipping_address['country'] == 'CA' ) {

			return strpos( $service_code, 'DOM.' ) !== false;
		} elseif ( in_array( $shipping_address['country'], array( 'US', 'PR' ) ) ) {

			return strpos( $service_code, 'USA.' ) !== false;
		} else {

			return strpos( $service_code, 'INT.' ) !== false;
		}

		return $service_valid;
	}

	private function ph_get_shipping_service( $order, $retrive_from_order = false, $package_key = false ) {

		$selected_sevice = null;
		$order_id        = $order->get_id();

		if ( $retrive_from_order == true ) {

			$service_code = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_service_code' );

			if ( ! empty( $service_code ) ) {
				return $service_code;
			}
		}

		$shipping_address = $order->get_address( 'shipping' );

		$shipping_methods = $order->get_shipping_methods();

		foreach ( $shipping_methods as $shipping_method ) {

			$shipping_method_id = $shipping_method->get_method_id();

			if ( strpos( $shipping_method_id, WF_CANADAPOST_ID ) !== false || strpos( $shipping_method_id, PH_WC_CP_SHIPPING_ZONE ) !== false  ) {

				$selected_shipping_method = apply_filters( 'ph_canada_post_modify_shipping_method_service', $shipping_method, $order, $package_key );

				break;
			}
		}

		if ( ! empty( $selected_shipping_method ) ) {
			
            // For Older version of Woocommerce less than 3.4
			if ( strpos( $shipping_method_id, ':' ) ) {
				$selected_sevice = str_replace( WF_CANADAPOST_ID . ':', '', $shipping_method_id );
			
            } else {    // For version above 3.4
				
                $selected_shipping_method_meta = $selected_shipping_method->get_meta( 'phive_shipping_method' );
				
                if ( ! empty( $selected_shipping_method_meta ) && strpos( $shipping_method_id, WF_CANADAPOST_ID ) !== false  ) {

					$selected_sevice = str_replace( WF_CANADAPOST_ID . ':', '', $selected_shipping_method_meta['id'] );

				} elseif ( ! empty( $selected_shipping_method_meta ) && strpos( $shipping_method_id, PH_WC_CP_SHIPPING_ZONE ) !== false  ) {

                    $selected_sevice = str_replace( PH_WC_CP_SHIPPING_ZONE . ':', '', $selected_shipping_method_meta['id'] );
                }
			}
		} else {

			$shipping_address = apply_filters( 'ph_canada_post_filter_multiple_address', $shipping_address, $order_id, $package_key );

			// Default Shipping Methods
			if ( 'CA' == $shipping_address['country'] ) {

				return $this->settings['forced_shipping_canada'];

			} elseif ( 'US' == $shipping_address['country'] ) {

				return $this->settings['forced_shipping_usa'];
			} else {

				return $this->settings['forced_international'];
			}
		}

		return $selected_sevice;
	}

	public function ph_create_shipment( $order, $auto = false ) {

		if ( ! class_exists( 'wf_shipping_canada_post_admin_helper' ) ) {

			include_once 'class-wf-shipping-canada-post-admin-helper.php';
		}

		$woo_cp_wrapper = new wf_shipping_canada_post_admin_helper();

		$mailingDate        = date( 'Y-m-d' );
		$order_id           = $order->get_id();
		$order_number       = $order->get_order_number();
		$order              = wc_get_order( $order_id );
		$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

		$shipping_first_name = htmlspecialchars( $order->get_shipping_first_name() );
		$shipping_last_name  = htmlspecialchars( $order->get_shipping_last_name() );
		$shipping_company    = ! empty( $order->get_shipping_company() ) ? htmlspecialchars( $order->get_shipping_company() ) : '-';
		$shipping_address_1  = htmlspecialchars( $order->get_shipping_address_1() );
		$shipping_address_2  = htmlspecialchars( $order->get_shipping_address_2() );
		$shipping_city       = htmlspecialchars( $order->get_shipping_city() );
		$shipping_postcode   = $order->get_shipping_postcode();
		$shipping_country    = $order->get_shipping_country();
		$shipping_state      = htmlspecialchars( $order->get_shipping_state() );

		$billing_email 		= $order->get_billing_email();
		$billing_phone 		= $order->get_billing_phone();
		$shipping_phone		= $order->get_shipping_phone();
		$phone_num			= ! empty($shipping_phone) ? $shipping_phone : $billing_phone;

		$result = $this->pre_check_order_items( $order );

		if ( ! $result ) {
			return false;
		}

		// Case of Multiple Shipping Address
		$multiship        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_multiple_shipping' );
		$parcelContents   = array();
		$shipping_address = array();

		$shipment_error_msg = '';

		$serviceCode = $this->ph_get_shipping_service( $order, false );

		// If service value is empty and if its a bulk action, do not create shipment.
		if( 'none' === $serviceCode && $auto ) {

			$shipment_error_msg = 'Please either select a service by calculating shipping cost or configure the default shipment service to create a shipment';
			
			$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_shipment_error_msg', $shipment_error_msg );
			$wc_storage_handler->ph_save_meta_data();
			return false;
		}

		if ( $multiship == 'yes' ) {

			$multi_ship_packages = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_wcms_packages' );

			foreach ( $multi_ship_packages as $package_key => $package ) {

				$shipping_address[ $package_key ] = apply_filters( 'ph_canada_post_filter_multiple_address', $order->get_address( 'shipping' ), $order_id, $package_key );

				$serviceCode = $this->ph_get_shipping_service( $order, false, $package_key );

				if ( $auto ) {

					$package        = $woo_cp_wrapper->ph_get_package_request_wrapper( $order, $serviceCode, $package_key );
					$parcelContents = array_merge( $parcelContents, $package );
				}
			}

			if ( ! $auto ) {

				$parcelContents = $woo_cp_wrapper->ph_get_package_manual( $order, $serviceCode );
			}
		} elseif ( $auto ) {

				$parcelContents = $woo_cp_wrapper->ph_get_package_request_wrapper( $order, $serviceCode );

		} else {

			$parcelContents = $woo_cp_wrapper->ph_get_package_manual( $order, $serviceCode );
		}

		$shipment_error_msg .= $woo_cp_wrapper->shipment_error_msg;

		if ( '' !== $shipment_error_msg ) {

			$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_shipment_error_msg', $shipment_error_msg );
			$wc_storage_handler->ph_save_meta_data();
			return false;
		}

		if ( empty( $parcelContents ) ) {

			$shipment_success      = false;
			$shipment_error_msg .= 'Unable to Create Shipment - Enable the Package Encryption option and try again.';
		} else {

			foreach ( $parcelContents as $parcelKey => $parcelContent ) {

				if ( $multiship == 'yes' && isset( $shipping_address[ $parcelKey ] ) && ! empty( $shipping_address[ $parcelKey ] ) ) {

					$shipping_first_name = htmlspecialchars( $shipping_address[ $parcelKey ]['first_name'] );
					$shipping_last_name  = htmlspecialchars( $shipping_address[ $parcelKey ]['last_name'] );
					$shipping_company    = ! empty( $shipping_address[ $parcelKey ]['company'] ) ? htmlspecialchars( $shipping_address[ $parcelKey ]['company'] ) : '-';
					$shipping_address_1  = htmlspecialchars( $shipping_address[ $parcelKey ]['address_1'] );
					$shipping_address_2  = htmlspecialchars( $shipping_address[ $parcelKey ]['address_2'] );
					$shipping_city       = htmlspecialchars( $shipping_address[ $parcelKey ]['city'] );
					$shipping_postcode   = $shipping_address[ $parcelKey ]['postcode'];
					$shipping_country    = $shipping_address[ $parcelKey ]['country'];
					$shipping_state      = htmlspecialchars( $shipping_address[ $parcelKey ]['state'] );
				}

				// Canada Post doesn't support Puerto Rico as a Country, US should be passed as country and PR as state
				if ( $shipping_country == 'PR' ) {
					$shipping_country = 'US';
					$shipping_state   = 'PR';
				}

				$packed_products = null;

				if ( is_array( $parcelContent ) ) {

					$parcel_characteristics = $parcelContent[0];
					$boxID                  = isset( $parcelContent[1] ) ? $parcelContent[1] : '';
					$packed_products        = isset( $parcelContent[2] ) ? $parcelContent[2] : null;
					$serviceCode            = isset( $parcelContent[3] ) && !is_array( $parcelContent[3] )? $parcelContent[3] : $serviceCode;

				} else {

					$parcel_characteristics = $parcelContent;
					$packed_products        = null;
					$boxID                  = '';
				}

				if ( $auto && $multiship == 'yes' ) {

					$serviceCode = $this->ph_get_shipping_service( $order, false, $parcelKey );
				}

				$customs     = '';
				$platform_id = ph_canada_post_woocommerce_shipping_setup::$automated_registration ? '-' . PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER : null;

				if ( strstr( $parcel_characteristics, 'D2PO' ) ) {

					$this->settings['on_shipment']  = 'true';
					$this->settings['on_exception'] = 'true';
					$this->settings['on_delivery']  = 'true';
				}

				$endpoint    = $this->service_url . $this->settings['customer_number'] . $platform_id . '/' . $this->settings['customer_number'] . '/shipment';
				$accept      = 'application/vnd.cpc.shipment-v8+xml';
				$contentType = 'application/vnd.cpc.shipment-v8+xml';

				$xml_namespaceTagOpen		= "<shipment xmlns='" . $this->namespace . "'>";
				$xml_namespaceTagClose		= '</shipment>';

				$xml_pickupIndicator        = ( $this->settings['pickup'] ) ? '<cpc-pickup-indicator>true</cpc-pickup-indicator>' : ( ! empty( $this->settings['pickup_point_id'] ) ? '<shipping-point-id>' . $this->settings['pickup_point_id'] . '</shipping-point-id>' : '' );
				$xml_expMailDate            = '<expected-mailing-date>' . $mailingDate . '</expected-mailing-date>';
				$xml_deliverySpecAddrExtras = '<country-code>CA</country-code>';
				$create_qr_code				= $this->settings['create_qr_code'] && '8.5x11' === $this->settings['output_format'] ? '<create-qr-code>true</create-qr-code><create-public-key>true</create-public-key>' : '';

				if ( $this->service_type == 'contract' ) {

					$xml_groupId                = '<group-id>' . $this->group_id . '</group-id>';

					$xml_deliverySpecExtras     = '<notification>
														<email>' . $billing_email . '</email>
														<on-shipment>' . $this->settings['on_shipment'] . '</on-shipment>
														<on-exception>' . $this->settings['on_exception'] . '</on-exception>
														<on-delivery>' . $this->settings['on_delivery'] . '</on-delivery>
													</notification>
													<print-preferences>
														<output-format>' . $this->settings['output_format'] . '</output-format>
													</print-preferences>
													<preferences>
														<show-packing-instructions>true</show-packing-instructions>
														<show-postage-rate>false</show-postage-rate>
														<show-insured-value>true</show-insured-value>
													</preferences>
													<references>
														<customer-ref-1>' . $order_number . '</customer-ref-1>
													</references>
													<settlement-info>
														<contract-id>' . $this->settings['contract_number'] . '</contract-id>
														<intended-method-of-payment>' . $this->settings['payment_method'] . '</intended-method-of-payment>
													</settlement-info>';
				} else {

					// For Non-Contract Shipment use Transmit Shipment Node as true
					$xml_groupId = '<transmit-shipment>true</transmit-shipment>';

					$xml_deliverySpecExtras     = '<notification>
														<email>' . $billing_email . '</email>
														<on-shipment>' . $this->settings['on_shipment'] . '</on-shipment>
														<on-exception>' . $this->settings['on_exception'] . '</on-exception>
														<on-delivery>' . $this->settings['on_delivery'] . '</on-delivery>
													</notification>
													<print-preferences>
														<output-format>' . $this->settings['output_format'] . '</output-format>
													</print-preferences>
													<preferences>
														<show-packing-instructions>true</show-packing-instructions>
														<show-postage-rate>false</show-postage-rate>
														<show-insured-value>true</show-insured-value>
													</preferences>
													<references>
														<customer-ref-1>' . $order_number . '</customer-ref-1>
													</references>
													<settlement-info>
														<intended-method-of-payment>CreditCard</intended-method-of-payment>
													</settlement-info>';
				}

				$requestedShippingPoint = str_replace( ' ', '', strtoupper( $woo_cp_wrapper->origin ) );
				$shippingPoint          = ( $this->settings['pickup'] || empty( $this->settings['pickup_point_id'] ) ) ? '<requested-shipping-point>' . $requestedShippingPoint . '</requested-shipping-point>' : '';
				$state                  = ! empty( $shipping_state ) ? '<prov-state>' . $shipping_state . '</prov-state>' : '';
				// When address line 2 is present recipient name and company name will be combined and passed in company name
				// To avoid adding Shipping Company multiple time for multiple packages
				if ( $this->settings['recipient_name_in_commercial_invoice'] && ! empty( $shipping_address_2 ) ) {

					$shipping_company_name = $shipping_first_name . ' ' . $shipping_last_name . ' - ' . $shipping_company;
				} else {

					$shipping_company_name = $shipping_company;
				}

				$xmlRequest = <<<XML
	<?xml version="1.0" encoding="UTF-8"?>
	{$xml_namespaceTagOpen}
		{$create_qr_code}
		{$xml_groupId}
		{$xml_pickupIndicator}
		{$xml_expMailDate}
		{$shippingPoint}
		<delivery-spec>
			<service-code>{$serviceCode}</service-code>
			<sender>
				<company>{$this->settings['sender_company_name']}</company>
				<contact-phone>{$this->settings['sender_contact_phone']}</contact-phone>
				<address-details>
					<address-line-1>{$this->settings['sender_address_line1']}</address-line-1>
					<city>{$this->settings['sender_city']}</city>
					<prov-state>{$this->settings['sender_state']}</prov-state>
					<postal-zip-code>{$requestedShippingPoint}</postal-zip-code>
					{$xml_deliverySpecAddrExtras}
				</address-details>
			</sender>
			<destination>
				<name>{$shipping_first_name} {$shipping_last_name}</name>
				<company>{$shipping_company_name}</company>
				<client-voice-number>{$phone_num}</client-voice-number>
				<address-details>
					<address-line-1>{$shipping_address_1}</address-line-1>
					<address-line-2>{$shipping_address_2}</address-line-2>
					<city>{$shipping_city}</city>
					{$state}
					<country-code>{$shipping_country}</country-code>
					<postal-zip-code>{$shipping_postcode}</postal-zip-code>
				</address-details>
			</destination>
			{$parcel_characteristics}
			{$xml_deliverySpecExtras}
			{$customs}
		</delivery-spec>
	{$xml_namespaceTagClose}
	XML;

				// Return Label is applicable for Domestic only
				if ( $this->service_type == 'contract' && ! empty( $this->settings['create_return_label_automatically'] ) && $this->settings['create_return_label_automatically'] && in_array( $serviceCode, array( 'DOM.RP', 'DOM.EP', 'DOM.XP', 'DOM.PC', 'DOM.LIB' ) ) ) {

					$origin = str_replace( ' ', '', strtoupper( $this->settings['origin'] ) );

					$return_request = '<return-spec>
											<service-code>' . $serviceCode . '</service-code>
											<return-recipient>
												<name>' . $this->settings['sender_name'] . '</name>
												<company>' . $this->settings['sender_company_name'] . '</company>
												<address-details>
													<address-line-1>' . $this->settings['sender_address_line1'] . '</address-line-1>
													<city>' . $this->settings['sender_city'] . '</city>
													<prov-state>' . $this->settings['sender_state'] . '</prov-state>
													<postal-zip-code>' . $origin . '</postal-zip-code>
												</address-details>
											</return-recipient>
											<return-notification>' . $this->settings['sender_contact_email'] . '</return-notification>
										</return-spec>
										';
					$xmlRequest     = str_replace( '</shipment>', $return_request, $xmlRequest ) . '</shipment>';
				}

				$xmlRequest = apply_filters( 'wf_canadapost_request', $xmlRequest, $order_number );

				$zonos_id = '';

				// Get Zonos API Key if shipping to US.
				if (isset($this->settings['zonos_id']) && !empty($this->settings['zonos_id']) && 'US' === $shipping_country) {

					// Get Zonos API Key.
					$zonos_id = $this->settings['zonos_id'];
				}

				$response = wp_remote_post(
					$endpoint,
					array(
						'method'    => 'POST',
						'timeout'   => 70,
						'sslverify' => 0,
						'headers'   => PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], $accept, $contentType, $zonos_id ),
						'body'      => $xmlRequest,
					)
				);

				$wp_error_message = '';
				$response_status  = '';

				if ( is_wp_error( $response ) ) {
						$wp_error_message = $response->get_error_message();
						$response         = '';
				} elseif ( ! empty( $response['body'] ) ) {
					$response = $response['body'];
				} else {
					$response_status = 'Response Code : ' . $response['response']['code'] . PHP_EOL . 'Response Message : ' . $response['response']['message'];
					$response        = '';
				}

				// Add the logs to WC Logger
				PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment for Order #' . $order->get_order_number() . ' --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment Header Request --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( print_r( PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], $accept, $contentType, $zonos_id ), true ), $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment XML Request --------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $xmlRequest ), $this->settings['debug'] );

				if ( ! empty( $response ) ) {

					PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment XML Response --------------------', $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( PH_WC_CP_Common::ph_format_xml( $response ), $this->settings['debug'] );
				} else {

					PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment Response Status --------------------', $this->settings['debug'] );
					PH_WC_CP_Common::ph_add_debug_log( $response_status, $this->settings['debug'] );
				}

				PH_WC_CP_Common::ph_add_log_on_page( '<br/> CANADA POST HEADER REQUEST: <pre>' . print_r( PH_WC_CP_Common_Utils::ph_cp_get_request_header( $this->settings['merchant_username'], $this->settings['merchant_password'], $accept, $contentType, $zonos_id ), true ) . '</pre>', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_log_on_page( '<br/> CANADA POST SHIPMENT REQUEST: <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $xmlRequest ), true ) . '</pre>', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_log_on_page( '<br/> CANADA POST SHIPMENT RESPONSE: <pre>' . print_r( PH_WC_CP_Common::ph_format_xml( $response ), true ) . '</pre>', $this->settings['debug'] );

				$shipmentId       		= null;
				$shipmentStatus   		= null;
				$trackingPin      		= null;
				$shippingLabel    		= null;
				$shippingLabelAccept 	= null;
				$commercial_Label 		= null;
				$refund_link 			= null;
				$return_link 			= null;
				$public_key_info 		= null;
				$public_key_info_media 	= null;

				libxml_use_internal_errors( true );
				$xml = simplexml_load_string( '<root>' . preg_replace( '/<\?xml.*\?>/', '', $response ) . '</root>' );

				if ( ! $xml ) {
					$shipment_error_msg .= 'Failed loading XML' . "\n";
					$shipment_error_msg .= $response . "\n";
					foreach ( libxml_get_errors() as $error ) {
						$shipment_error_msg .= "\t" . $error->message;
					}
				} else {
					if ( $xml->{'shipment-info'} || $xml->{'non-contract-shipment-info'} ) {
						if ( $xml->{'shipment-info'} ) {
								$shipment = $xml->{'shipment-info'}->children( $this->namespace );
						} elseif ( $xml->{'non-contract-shipment-info'} ) {
							$shipment = $xml->{'non-contract-shipment-info'}->children( $this->namespace );
						}

						if ( $shipment->{'shipment-id'} ) {
							$shipmentStatus = (string) $shipment->{'shipment-status'};
							$shipmentId     = (string) $shipment->{'shipment-id'};

							$shipmentStatus = ( $shipment->{'shipment-status'} ) ? (string) $shipment->{'shipment-status'} : null;

							$trackingPin = (string) $shipment->{'tracking-pin'};
							foreach ( $shipment->{'links'}->{'link'} as $link ) {
								if ( $link->attributes()->{'rel'} == 'label' ) {
										$shippingLabel       = (string) $link->attributes()->{'href'};
										$shippingLabelAccept = (string) $link->attributes()->{'media-type'};
								}

								if ( $link->attributes()->{'rel'} == 'commercialInvoice' ) {
									$commercial_Label = (string) $link->attributes()->{'href'};
								}

								if ( $link->attributes()->{'rel'} == 'refund' ) {
									$refund_link = (string) $link->attributes()->{'href'};
								}

								if ( $link->attributes()->{'rel'} == 'returnLabel' ) {
									$return_link = (string) $link->attributes()->{'href'};
								}

								if ( $link->attributes()->{'rel'} == 'publicKeyInfo' ) {
									$public_key_info = (string) $link->attributes()->{'href'};
									$public_key_info_media = (string) $link->attributes()->{'media-type'};
								}
							}
						}
					}

					if ( $xml->{'messages'} ) {
						$messages = $xml->{'messages'}->children( 'http://www.canadapost.ca/ws/messages' );
						foreach ( $messages as $message ) {
							$shipment_error_msg .= 'Error Code: ' . $message->code . "\n";
							$shipment_error_msg .= 'Error Msg: ' . $message->description . "\n\n";

							PH_WC_CP_Common::ph_add_debug_log( '-------------------- Create Shipment Error --------------------', $this->settings['debug'] );
							PH_WC_CP_Common::ph_add_debug_log( $message->code, $this->settings['debug'] );
							PH_WC_CP_Common::ph_add_debug_log( $message->description, $this->settings['debug'] );
						}
					}
				}

				$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );

				if ( ! empty( $shipmentId ) && ! empty( $shippingLabel ) ) {
					$shipment_success = true;

					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shipmentId', $shipmentId );
					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shippingLabel_' . $shipmentId, $shippingLabel, true );
					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shippingLabel_accept_' . $shipmentId, $shippingLabelAccept, true );

					if ( ! empty( $commercial_Label ) ) {
						$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_commercial_Label_' . $shipmentId, $commercial_Label, true );
					}

					if ( ! empty( $refund_link ) ) {
						$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_refund_link_' . $shipmentId, $refund_link, true );
					}

					if ( ! empty( $return_link ) ) {
						$wc_storage_handler->ph_add_meta_data( 'ph_canadapost_return_shippingLabel_artifact_' . $shipmentId, $return_link );
					}

					if ( ! empty( $public_key_info ) ) {
						$wc_storage_handler->ph_add_meta_data( '_ph_woo_canadapost_shipping_qr_code_' . $shipmentId, $public_key_info );
						$wc_storage_handler->ph_add_meta_data( '_ph_woo_canadapost_shipping_qr_code_media_type_' . $shipmentId, $public_key_info_media );
					}

					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_shipmentStatus', $shipmentStatus );

					if ( ! empty( $trackingPin ) ) {
						$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_trackingPin', $shipmentId . '||' . $trackingPin );
					}

					$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_packageDetails_' . $shipmentId, $this->ph_get_parcel_details( $parcel_characteristics ), true );
					if ( ! empty( $boxID ) ) {
						$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_boxid_' . $shipmentId, $boxID, true );
					}
					
					// if( $this->settings['add_trackingpin_shipmentid'] && !empty($shipmentId) && !empty($trackingPin)){
					// 	$order->add_order_note( sprintf( __( 'Canada Post Shipment #: %s & Tracking-pin #: %s.', 'wf-shipping-canada-post' ), $shipmentId, $trackingPin) , true);
					// }

					if ( ! empty( $serviceCode ) ) {

						$wc_storage_handler->ph_add_meta_data( 'wf_woo_canadapost_service_code', $serviceCode, true );
						$wc_storage_handler->ph_add_meta_data( 'ph_canadapost_service_code_' . $shipmentId, $serviceCode, true );
					}

					if ( $packed_products ) {

						$wc_storage_handler->ph_add_meta_data( 'ph_canadapost_packed_products_' . $shipmentId, $packed_products );
					}

					$shipment_details = array(
						'shipment_id'			=> $shipmentId,
						'shipping_label'		=> $shippingLabel,
						'shipping_label_accept'	=> $shippingLabelAccept,
						'label_extension'		=> 'pdf',
						'public_key_info'		=> $public_key_info,
						'public_key_info_media'	=> $public_key_info_media,
					);

					// Send Label Via Email
					$this->email_shipping_label( $order, $shipment_details );
				} else {
					$shipment_success = false;
				}
			}
		}

		$wc_storage_handler->ph_update_meta_data( 'wf_woo_canadapost_shipment_error_msg', $shipment_error_msg );

		$wc_storage_handler->ph_save_meta_data();

		return $shipment_success;
	}

	public function ph_add_canada_post_metabox( $screen_id, $order ) {
		$is_hpo_enabled = class_exists( '\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController' ) ? wc_get_container()->get( CustomOrdersTableController::class )->custom_orders_table_usage_is_enabled() : false;
		$screen_type    = $is_hpo_enabled ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		$order          = ( $order instanceof WP_Post ) ? wc_get_order( $order->ID ) : ( ( $order instanceof WC_Order ) ? $order : '' );

		if ( ! $order instanceof WC_Order ) {
			return;
		}

		add_meta_box(
			'wfCanadaPost_metabox',
			__( 'Canada Post Package Details & Shipping Labels', 'wf-shipping-canada-post' ),
			array( $this, 'ph_canada_post_metabox_content' ),
			$screen_type,
			'advanced',
			'default'
		);
	}

	public function ph_canada_post_metabox_content( $order ) {
		$order = ( $order instanceof WP_Post ) ? wc_get_order( $order->ID ) : $order;

		if ( ! $order instanceof WC_Order ) {
			return;
		}

		// Hiding INT.SP.AIR and INT.SP.SURF services when total cart quantity is greater than 8
		$items          = $order->get_items();
		$order_quantity = 0;
		foreach ( $items as $item ) {
			$order_quantity += $item->get_quantity();
		}

		if ( $order_quantity > 8 ) {
			foreach ( $this->settings['services'] as $key => $value ) {
				if ( in_array( $key, array( 'INT.SP.AIR', 'INT.SP.SURF' ) ) ) {
					$this->settings['services'][ $key ]['enabled'] = false;
				}
			}
		}

		$order_id = $order->get_id();

		$shipmentIds       			 = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId', false );
		$shipment_void_ids 			 = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_void', false );
		$manifestLink      			 = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestLink', false );

		$manifestArtifactLinkList    = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestArtifactLink', false );
		$manifestArtifactAcceptList  = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestArtifactAccept', false );

		$shipment_error_msg          = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_error_msg' );
		$manifestErrorMessage        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_manifestErrorMessage' );
		$transmitErrorMessage        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_transmitErrorMessage' );
		$shipment_void_error_message = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_void_errormessage' );
		$printLabelErrorMessage      = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_printLabelErrorMessage' );

		if (!empty($shipmentIds)) {

			// To support Canada Post Integration with Shipment Tracking
			do_action( 'ph_canada_post_shipment_tracking_detail_ids', $shipmentIds, $order_id );
		}

		// Remove Duplicate Links
		$manifestLink             = array_unique( $manifestLink );
		$manifestArtifactLinkList = array_unique( $manifestArtifactLinkList );

		$shipping_country = '';

		if ( method_exists( $order, 'get_shipping_country' ) ) {
			$shipping_country = $order->get_shipping_country();
		}

		// Ship To Multiple Address
		$multiship = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_multiple_shipping' );

		// Only Display error message if the process is not complete. If the Invoice link available then Error Message is unnecessary

		if ( empty( $manifestArtifactLinkList ) ) {
			if ( ! empty( $transmitErrorMessage ) ) {
				echo '<div class="error"><p>' . sprintf( __( 'Canada Post Transmitting Error :%s', 'wf-shipping-canada-post' ), $transmitErrorMessage ) . '</p></div>';
			}

			if ( ! empty( $manifestErrorMessage ) ) {
				if ( ! empty( $manifestLink ) ) {
					// Common Error. User just need to Process again by clicking on Fetch Manifest Button.
					echo '<div class="error"><p>' . sprintf( __( 'Canada Post Fetching Manifest failed, Please click on Fetch Manifest :%s', 'wf-shipping-canada-post' ), $manifestErrorMessage ) . '</p></div>';
				} else {
					echo '<div class="error"><p>' . sprintf( __( 'Canada Post Fetching Manifest Error:%s', 'wf-shipping-canada-post' ), $manifestErrorMessage ) . '</p></div>';
				}
			}

			if ( ! empty( $shipment_error_msg ) ) {
				if ( str_contains( $shipment_error_msg, 'Error Code: E002' ) ) {

					$shipment_error_msg = $shipment_error_msg . '- This occurs when your Canada Post account is not synced properly with the plugin. Kindly re-sync your account within the plugin using <a target = "_blank" href="https://www.pluginhive.com/knowledge-base/setting-woocommerce-canada-post-shipping-plugin/?utm_source=canada_post&utm_medium=plugin_settings#Integrate">these steps</a>.';
				}

				echo '<div class="error"><p>' . sprintf( __( 'Canada Post Create Shipment Error: %s', 'wf-shipping-canada-post' ), $shipment_error_msg ) . '</p></div>';
			}
		} elseif ( ! empty( $manifestLink ) && ! empty( $manifestArtifactLinkList ) && count( $manifestArtifactLinkList ) != count( $manifestLink ) ) {
			echo '<div class="error"><p>' . __( 'All fetching Manifest not completed, Please click on Fetch Manifest.', 'wf-shipping-canada-post' ) . '</p></div>';
		}

		if ( ! empty( $shipment_void_error_message ) ) {
			echo '<div class="error"><p>' . sprintf( __( 'Void Shipment Error: %s', 'wf-shipping-canada-post' ), $shipment_void_error_message ) . '</p></div>';
		}

		if ( ! empty( $printLabelErrorMessage ) ) {
			echo '<div class="error"><p>' . sprintf( __( 'Print label Error: %s', 'wf-shipping-canada-post' ), $printLabelErrorMessage ) . '</p></div>';
		}
		echo '<ul>';

		$selected_sevice = $this->ph_get_shipping_service( $order, true );

		if ( ! empty( $shipmentIds ) ) {

			$transmit_url     = admin_url( '/post.php?ph_canadapost_transmit_shipment=' . $order_id );
			$manifestLink_url = admin_url( '/post.php?ph_canadapost_get_manifest=' . $order_id );

			foreach ( $shipmentIds as $package_key => $shipmentId ) {

				$shipping_service = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'ph_canadapost_service_code_' . $shipmentId );

				$selected_sevice = ! empty( $shipping_service ) ? $shipping_service : $selected_sevice;
				$service_name    = $selected_sevice;

				foreach ( $this->settings['services'] as $service_code => $service ) {

					if ( $selected_sevice == $service_code ) {

						$service_name = ! empty( $service['name'] ) ? $service_code . ' - ' . $service['name'] : $service_code . ' - ' . PH_WC_CP_Constants::CANADA_POST_SERVICES[ $service_code ];
						break;
					}
				}

				$packageDetailForTheshipment = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_packageDetails_' . $shipmentId );
				$packageBoxName              = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_boxid_' . $shipmentId );
				$package_products            = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'ph_canadapost_packed_products_' . $shipmentId );

				?>
					<table class="ph_canadapost_shipment_box_table" style="border:1px solid lightgray;margin: 5px;margin-top: 5px;box-shadow:.5px .5px 5px lightgrey; width:100%; text-align: center;">
						<tr>

				<?php

				if ( ! empty( $packageBoxName ) ) {
					echo "<th style = 'font-size:16px; font-weight: 500;'>" . __( 'Box Name', 'wf-shipping-canada-post' ) . '</th>';
				}

				?>
							<th style="font-size:16px; font-weight: 500;"><?php echo __( 'Weight', 'wf-shipping-canada-post' ); ?></th>
							<th style="font-size:16px; font-weight: 500;"><?php echo __( 'Length', 'wf-shipping-canada-post' ); ?></th>
							<th style="font-size:16px; font-weight: 500;"><?php echo __( 'Width', 'wf-shipping-canada-post' ); ?></th>
							<th style="font-size:16px; font-weight: 500;"><?php echo __( 'Height', 'wf-shipping-canada-post' ); ?></th>
							<th style="font-size:16px; font-weight: 500;"><?php echo __( 'Products ( Name x Quantity )', 'wf-shipping-canada-post' ); ?></th>
						</tr>


					<?php

					if ( ! empty( $packageDetailForTheshipment ) ) {

						echo '<tr>';

						if ( ! empty( $packageBoxName ) ) {
							echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>" . $packageBoxName . '</td>';
						}

						foreach ( $packageDetailForTheshipment as $dimentionKey => $dimentionValue ) {
							if ( empty( $dimentionValue ) ) {
								$dimentionValue = 0;
							}

							if ( $dimentionKey == 'Weight' ) {
									$unit = 'KG';
									echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>" . $dimentionValue . ' ' . $unit . '</td>';
							} else {
								$unit = 'CM';

								echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>" . $dimentionValue . ' ' . $unit . '</td>';
							}
						}

						$products_in_package = null;

						if ( ! empty( $package_products ) ) {

							foreach ( $package_products as $product_data ) {

								// To avoid conflicts with already generated packages on page load with previous versions.
								$product = is_object( $product_data[0] ) ? $product_data[0] : $product_data[0]['item_obj'];
								
								// Added to support orders where labels are generated with plugin version below 3.0.0 - Can be removed in future.
								if ( $product instanceof __PHP_Incomplete_Class ) {
									$product = (array) $product;

									if ( isset( $product['__PHP_Incomplete_Class_Name'] ) && $product['__PHP_Incomplete_Class_Name'] == 'wf_product' && isset( $product['id'] ) ) {
										$product_id = $product['id'];

										$product = wc_get_product( $product_id );
									}
								}

								$product_id       = $product instanceof WC_Product ? $product->get_id() : 0;
								$product_name     = $product instanceof WC_Product ? $product->get_name() : '';
								$product_quantity = ! empty( $product_data[1] ) ? $product_data[1] : 1;

								if ( ! empty( $products_in_package ) ) {

										$next_product_in_package = '<a style ="text-decoration:none;" href = "' . admin_url( "post.php?post=$product_id&action=edit" ) . '" >' . $product_name . '</a> x ' . $product_quantity;
										$products_in_package     = $products_in_package . ', ' . $next_product_in_package;
								} else {
									$products_in_package = '<a style ="text-decoration:none;" href = "' . admin_url( "post.php?post=$product_id&action=edit" ) . '" >' . $product_name . '</a> x ' . $product_quantity;
								}
							}

							echo "<td style='text-align:center; padding: 5px; font-size:16px; font-weight: 300;'>" . $products_in_package . '</td>';
						} else {
							echo '<td></td>';
						}

							echo '</tr>';
					}

					echo '</table><br/>';

					if ( ! empty( $service_name ) ) {

						echo '<li><b>' . __( 'Shipping Service', 'wf-shipping-canada-post' ) . ": </b> $service_name</li>";
					}

					echo '<li><b>' . __( 'Shipment Id', 'wf-shipping-canada-post' ) . ': </b> #' . $shipmentId;

					if ( ( is_array( $shipment_void_ids ) && in_array( $shipmentId, $shipment_void_ids ) ) ) {

						$shipment_void_ids = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_void', false );
						$refund_id         = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipment_refund_id_' . $shipmentId );
						if ( ! empty( $refund_id ) ) {
							echo '<br> ' . __( 'This shipment is <b>cancelled</b> and requested to refund.', 'wf-shipping-canada-post' );
							echo '<br> <strong>' . __( 'Refund reference id', 'wf-shipping-canada-post' ) . ": </strong> $refund_id";
						} else {
							echo '<br> ' . __( 'This shipment is <b>terminated</b>.', 'wf-shipping-canada-post' );
						}
					}

					echo '<br/><br/>';

					$shipping_label        	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_' . $shipmentId );
					$shipping_label_accept 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_accept_' . $shipmentId );
					$shipping_qr_code 		= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_woo_canadapost_shipping_qr_code_' . $shipmentId );

					if ($shipping_qr_code) {

						$shipping_qr_code_media_type 	= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, '_ph_woo_canadapost_shipping_qr_code_media_type_' . $shipmentId);
						$shipment_details 				= array(
							$shipmentId,
							$shipping_qr_code,
							$shipping_qr_code_media_type,
							$order_id
						);

						$qr_code_data =  $this->ph_get_public_key_info('view', $shipment_details);

						if( $qr_code_data ) {

							$qr_code_data_url 	= $qr_code_data['qr-code'];
							$qr_code_expiry 	= strtotime($qr_code_data['expiry-date']);
							$qr_code_expiry 	= date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $qr_code_expiry);

 							// Display the QR Code image
							echo '<div class="ph_cp_qr_code">';
							echo '<h4>' . __('Shipment QR Code', 'wf-shipping-canada-post') . '</h4>';
							echo '<img src="data:image/png;base64,' . ($qr_code_data_url) . '" alt="' . __('QR Code', 'wf-shipping-canada-post') . '" class="ph_cp_qr_code_img"/>';
							echo '<p><strong>' . __('QR Code Expires by:', 'wf-shipping-canada-post') . '</strong> ' . $qr_code_expiry . '</p>';
							echo '</div>';
						}
					}

					if ( ! empty( $shipping_label ) ) {
						$download_url = admin_url( '/post.php?ph_canadapost_view_label=' . base64_encode( $shipmentId . '|' . $shipping_label . '|' . $shipping_label_accept . '|' . $order_id ) );
						?>
							<a class="button button-primary tips" href="<?php echo $download_url; ?>" data-tip="<?php _e( 'Print Label', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Print Label', 'wf-shipping-canada-post' ); ?></a>
						<?php
					}

					if ( ! empty( $shipping_qr_code ) ) {

						$qr_code_url = admin_url( '/post.php?ph_get_public_key_info=' . base64_encode( $shipmentId . '|' . $shipping_qr_code . '|' . $shipping_qr_code_media_type . '|' . $order_id ) );
						
						?>
							<a class="button button-primary tips" href="<?php echo $qr_code_url; ?>" data-tip="<?php _e( 'Download QR Code', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Download QR Code', 'wf-shipping-canada-post' ); ?></a>
						<?php
					}

					$commercial_label = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_commercial_Label_' . $shipmentId );
					if ( ! empty( $commercial_label ) ) {
						$commercial_url = admin_url( '/post.php?ph_canadapost_view_label=' . base64_encode( $shipmentId . '|' . $commercial_label . '|' . $shipping_label_accept . '|' . $order_id ) );
						?>
							<a class="button button-primary tips" href="<?php echo $commercial_url; ?>" data-tip="<?php _e( 'Commercial Invoice', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Commercial Invoice', 'wf-shipping-canada-post' ); ?></a>
						<?php
					}

					if ( empty( $manifestArtifactLinkList ) && empty( $manifestLink ) && ( ! is_array( $shipment_void_ids ) || ! in_array( $shipmentId, $shipment_void_ids ) ) ) {
						if ( $this->service_type == 'contract' ) {
							$void_shipment_link = admin_url( '/post.php?ph_canadapost_void_shipment=' . base64_encode( $shipmentId . '||' . $order_id ) );
							?>
								<a class="button tips canada_post_void_shipment" href="<?php echo $void_shipment_link; ?>" data-tip="<?php _e( 'Void Shipment', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Void Shipment', 'wf-shipping-canada-post' ); ?></a>
							<?php
						} else {
							$refund_link          = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_refund_link_' . $shipmentId );
							$refund_shipment_link = admin_url( '/post.php?ph_canadapost_refund_shipment=' . base64_encode( $shipmentId . '||' . $refund_link . '||' . $order_id ) );
							?>
								<a class="button tips" href="<?php echo $refund_shipment_link; ?>" data-tip="<?php _e( 'Request refund Shipment', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Refund Shipment', 'wf-shipping-canada-post' ); ?></a>
																		<?php
						}
					}

					if ( $multiship == 'yes' ) {

						$shipping_address = apply_filters( 'ph_canada_post_filter_multiple_address', $order->get_address( 'shipping' ), $order_id, $package_key );

						if ( ! empty( $shipping_address ) ) {

							PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, 'ph_canada_post_multiple_shipping_address_' . $shipmentId, $shipping_address );

							$shipping_country = $shipping_address['country'];
						}
					}

					// Return Shipment Only Allowed for Canada
					if ( $shipping_country == 'CA' ) {

						// Return Shipment Button
						$return_shipment_label_artifact = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'ph_canadapost_return_shippingLabel_artifact_' . $shipmentId );
						if ( empty( $return_shipment_label_artifact ) ) {
							
							$create_return_shipment_link = admin_url( '/post.php?ph_canadapost_create_return_shipment=' . base64_encode( $shipmentId . '||' . $order_id ) );
							
							?>
								<a class="button button-primary tips" href="<?php echo $create_return_shipment_link; ?>" data-tip="<?php _e( 'Create Return Shipment', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Create Return Shipment', 'wf-shipping-canada-post' ); ?></a>
							<?php
						} else {
								$return_shipment_label_artifact_link 	= admin_url( '/post.php?ph_canadapost_print_return_shipment=' . base64_encode( $shipmentId . '||' . $return_shipment_label_artifact . '||' . $order_id ) );
								$return_qr_code__download_link 			= admin_url( '/post.php?ph_download_qr_code=' . base64_encode( $shipmentId . '|' . $order_id ) );
								
								// Get return code details
								$qr_code_data = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_woo_canadapost_shipping_return_qr_code_' . $shipmentId );
							?>
								<a class="button tips" href="<?php echo $return_shipment_label_artifact_link; ?>" data-tip="<?php _e( 'Print Return Label', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Print Return Label', 'wf-shipping-canada-post' ); ?></a>

							<?php if (!empty($qr_code_data)) { ?>
								<a class="button tips" href="<?php echo $return_qr_code__download_link; ?>" data-tip="<?php _e( 'Download Return QR Code', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Download Return QR Code', 'wf-shipping-canada-post' ); ?></a>
							<?php }
						}
					}

					echo '<hr style="border-color:#3f9dbc; margin:15px 0;"></li>';
			}
			?>
				<?php

				if ( ( empty( $manifestArtifactLinkList ) || empty( $manifestLink ) ) && count( $shipmentIds ) == count( $shipment_void_ids ) ) {
					$clear_history_link = admin_url( '/post.php?ph_clear_history=' . base64_encode( $order_id ) );
					?>
						<a class="button button-primary tips" href="<?php echo $clear_history_link; ?>" data-tip="<?php _e( 'Clear History', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Clear History', 'wf-shipping-canada-post' ); ?></a>
					<?php
				} elseif ( $this->service_type == 'contract' ) {
					if ( ! empty( $manifestArtifactLinkList ) ) {
						$i = 0;
						foreach ( $manifestArtifactLinkList as $manifestArtifactLink ) {
								$manifestArtifactdownloadLink = admin_url( '/post.php?ph_canadapost_view_manifest=' . base64_encode( $manifestArtifactLink . '||' . $manifestArtifactAcceptList[ $i ] . '||' . $order_id ) );
							?>
								<li>
									<a class="button button-primary tips" href="<?php echo $manifestArtifactdownloadLink; ?>" data-tip="<?php _e( 'Print Manifest', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Print Manifest', 'wf-shipping-canada-post' ); ?></a>
								</li>
							<?php
								++$i;
						}
						?>
							<li style="margin-top: 20px">
								Or, visit Manifest Dashboard to print manifest for all the orders&nbsp;&nbsp;
						<?php $dashboard_url = admin_url( '/admin.php?page=ph_canada_post' ); ?>
								<a href="<?php echo $dashboard_url; ?>" target="_blank"><b>Click here</b></a>
							</li>
						<?php
					} elseif ( ! empty( $manifestLink ) ) {
						?>
							<li><a class="button tips" href="<?php echo $manifestLink_url; ?>" data-tip="<?php _e( 'Fetch Manifest', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Fetch Manifest', 'wf-shipping-canada-post' ); ?></a></li>
						<?php
					} else {
						?>
							<li><a class="button button-primary tips transmit-button" href="<?php echo $transmit_url; ?>" data-tip="<?php _e( 'Transmit Shipment', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Transmit Shipment', 'wf-shipping-canada-post' ); ?></a></li>
						<?php
					}
				}

				if ( $this->service_type == 'contract' && ! empty( $manifestLink ) && ! empty( $manifestArtifactLinkList ) && count( $manifestArtifactLinkList ) != count( $manifestLink ) ) {
					?>
						<li><a class="button tips" href="<?php echo $manifestLink_url; ?>" data-tip="<?php _e( 'Fetch Manifest', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Fetch Manifest', 'wf-shipping-canada-post' ); ?></a></li>
					<?php
				}
		} else {
			$generate_url = admin_url( '/post.php?ph_canadapost_create_shipment=' . $order_id );

			$stored_packages = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_canada_post_stored_packages' );
			$enabled_options = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_ph_canada_post_enabled_options' );
			$weight_unit     = strtoupper( $this->store_weight_unit );
			$dimension_unit  = strtoupper( $this->store_dim_unit );

			$is_manual_enable = '';

			if ( ! empty( $stored_packages ) ) {

				$ph_manual_package_notes = array(
					'note'  => __( 'Note', 'wf-shipping-canada-post' ),
					'note1' => __( 'To go back to Auto Mode, click on Re-generate Packages.', 'wf-shipping-canada-post' ),
					'note2' => __( 'Enabling Manual Mode will override all the packages created by the plugin.', 'wf-shipping-canada-post' ),
					'note3' => __( 'For international orders, the package weight will be equally divided among every product.', 'wf-shipping-canada-post' ),

				);

				if ( $this->settings['default_manual_packing'] || (isset( $enabled_options['manual_package'] ) && $enabled_options['manual_package'] )) {

					$is_manual_enable = 'checked';
				}

				echo '<li>';

				echo '<p>' . __( '<b>Manual Packaging Mode </b>', 'wf-shipping-canada-post' ) . ' :&nbsp;<input type="checkbox" id="ph_canada_post_package_manual" ' . $is_manual_enable . ' name="ph_canada_post_package_manual" value="yes">';

				echo '&nbsp;<small>' . __( 'Enabling this option will allow you complete control over the packaging process. It will allow you to modify the weight, dimensions and number of packages for the order.', 'wf-shipping-canada-post' ) . '</small></p>';

				echo '<div class="ph-add-package" style="color:red"><p> ' . $ph_manual_package_notes['note'] . ' :<br> <ul><li>* ' . $ph_manual_package_notes['note1'] . '</li><li>* ' . $ph_manual_package_notes['note2'] . '</li><li>* ' . $ph_manual_package_notes['note3'] . '</li><ul></p></div>';

				echo "<p class='ph-add-package'><a class='button' disabled href='javascript:void(0)'>+</a> " . __( 'To add more package(s) to the shipment.', 'wf-shipping-canada-post' ) . " <a class='button' disabled href='javascript:void(0)'>-</a> " . __( 'To remove package(s) from the shipment.', 'wf-shipping-canada-post' ) . '</p>';

				echo '<div style="overflow: scroll; padding: 0 10px 15px 0;">';

				echo '<table id="ph_canada_post_package_list" class="ph-canada-post-shipment-package-meta-table woocommerce_order_items">';

				echo '<tr style="line-height: 2;">';

				if ( isset( $stored_packages[0] ) && isset( $stored_packages[0]['box-name'] ) ) {
					echo '<th id="ph_canada_post_manual_box_name" class="ph_canada_post_package_box_name">' . __( 'Box Name', 'wf-shipping-canada-post' ) . '</th>';
				}

					echo '<th>' . __( 'Weight', 'wf-shipping-canada-post' ) . '(' . $weight_unit . ')</th>';

					echo '<th colspan="3" scope="colgroup">';
						echo '<div class="shipment-package-dimensions">';
							echo __( 'Dimensions', 'wf-shipping-canada-post' ) . ' (' . $dimension_unit . ')';
							echo '<img class="help_tip" style="float:none; margin-left: 5px;" data-tip="' . __( 'Largest dimension will be taken as length of the package.', 'wf-shipping-canada-post' ) . '" src="' . WC()->plugin_url() . '/assets/images/help.png" height="16" width="16" />';
						echo '</div>';
					echo '</th>';
					
					// TODO PDS-243
					echo '<th style="width: 11%" class="ph-package-coverage">';
					echo __( 'Coverage (', 'wf-shipping-canada-post' ) . get_woocommerce_currency() . __( ')', 'wf-shipping-canada-post' );
					echo '<img class="help_tip" style="float:none;" data-tip="' . __( 'Please  enter coverage value in Store Currency ', 'wf-shipping-canada-post' ) . '" src="' . WC()->plugin_url() . '/assets/images/help.png" height="16" width="15" />';
					echo '</th>';

					echo '<th style="width: 10% !important; padding: 0px 0px 0px 14px;">';
					echo __( 'Products', 'wf-shipping-canada-post' );
					echo '</th>';

					echo '<th style="width: 15%">';
					echo __( 'Service Name', 'wf-shipping-canada-post' );
					echo '</th>';

					echo '<th style="width: 10% !important; text-align: center;" class="ph-add-package">';
					echo __( 'Actions', 'wf-shipping-canada-post' );
					echo '</th>';

					echo '</tr>';

					$ph_cp_stored_packages = array();
					$ph_cp_all_products    = array();
					$proofOfAge            = array();

				foreach ( $stored_packages as $stored_package_key => $stored_package ) {

					$ph_cp_stored_packages[ $stored_package_key ] = array();

					if ( isset( $stored_package['Package_request'][2] ) && ! empty( $stored_package['Package_request'][2] ) ) {

						foreach ( $stored_package['Package_request'][2] as $item_id => $product ) {
							
							// To avoid conflicts with already generated packages on page load with previous versions.
							$product_obj = is_object( $product[0] ) ? $product[0] : $product[0]['item_obj'];

							// Added to support orders where labels are generated with plugin version below 3.0.0 - Can be removed in future.
							if ( $product_obj instanceof __PHP_Incomplete_Class ) {
								$product_obj = (array) $product_obj;

								if ( isset( $product_obj['__PHP_Incomplete_Class_Name'] ) && $product_obj['__PHP_Incomplete_Class_Name'] == 'wf_product' && isset( $product_obj['id'] ) ) {
									$product_id = $product_obj['id'];

									$product_obj = wc_get_product( $product_id );
								}
							}

							$product_qty = isset( $product[1] ) ? $product[1] : 1;
							$product_id  = $product_obj->get_id();

							// Get parent ID in case of variable product
							$parentId = $product_obj->get_parent_id();
							$pid      = ! empty( $parentId ) ? $parentId : $product_id;

							$proofOfAge[] = get_post_meta( $pid, '_xa_canada_post_age_of_proof', true );

							$item_id_val = $item_id;

							$item_id_val 		= $item_id;
							$sub_product_id_val = '';
		
							$sub_product_id_arr = explode( '-', $item_id );
		
							if( ! empty( $sub_product_id_arr[1] ) ) {
								$sub_product_id_val = $item_id;
								$item_id 			= reset( $sub_product_id_arr );
							}

							$custom_name = $product_obj->get_name();
							$custom_name = $custom_name . '-' . ( ! empty( $sub_product_id_val ) ? $sub_product_id_val : $item_id );

							// Multipart addon compatibility
							$ph_multipart_addon = get_post_meta( $item_id, '_ph_canada_post_multi_part_product', true );						

							if ( $ph_multipart_addon ) {

								$additional_products = apply_filters( 'ph_canada_post_alter_products_list', array( array( 'data' => $product_obj ) ) );


								foreach( $additional_products as $values ) {

									$sub_product_id = !empty( $values['sub_product_id'] ) ? $values['sub_product_id'] : '';
									
									if( ! empty( $sub_product_id ) && $sub_product_id == $sub_product_id_val ) {
										$item_id = $sub_product_id;
		
									// Skip if sub-product ID doesn't match.
									} else if ( ! empty( $sub_product_id ) && $sub_product_id != $sub_product_id_val ) {
										continue;
									}
		
									// Skip if sub-product ID is empty and item_id doesn't match.
									if( empty( $sub_product_id ) && $item_id_val != $item_id ) {
										continue;
									}

									// To avoid weight from being displayed as an empty field when Products pop up is visited.
									$product_weight = $values['data']->get_weight() ? $values['data']->get_weight() : 0;

									$ph_cp_stored_packages[ $stored_package_key ][ $item_id ] = array(

										'productId'   		=> $values['data']->get_id(),
										'productName' 		=> isset( $custom_name ) ? $custom_name : $values['data']->get_name(),
										'quantity'    		=> $product_qty,
										'weight'      		=> $product_weight,
										'sub_product_id' 	=> $values['sub_product_id'] ?? '',
									);

									$ph_cp_all_products[ $item_id ] = array();
									$ph_cp_all_products[ $item_id ] = array(
	
										'productId'   		=> $values['data']->get_id(),
										'productName' 		=> isset( $custom_name ) ? $custom_name : $product_obj->get_name(),
										'quantity'    		=> 0,
										'weight'      		=> $product_weight,
										'sub_product_id' 	=> $values['sub_product_id'] ?? '',
									);
								}

							} else {

								if ( isset( $ph_cp_stored_packages[ $stored_package_key ][ $item_id ] ) ) {

									$ph_cp_stored_packages[ $stored_package_key ][ $item_id ]['quantity'] += $product_qty;
								} else {

									$ph_cp_stored_packages[ $stored_package_key ][ $item_id ]['quantity'] = $product_qty;
								}
								
								$product_weight = $product_obj->get_weight() ? $product_obj->get_weight() : 0;

								$ph_cp_stored_packages[ $stored_package_key ][ $item_id ] = array(

									'productId'   		=> $product_obj->get_id(),
									'productName' 		=> isset( $custom_name ) ? $custom_name : $product_obj->get_name(),
									'quantity'    		=> $product_qty,
									'weight'      		=> $product_weight,
									'sub_product_id' 	=> $stored_package['Package_request']['sub_product_id'] ?? '',
								);

								$ph_cp_all_products[ $item_id ] = array();
								$ph_cp_all_products[ $item_id ] = array(

									'productId'   		=> $product_obj->get_id(),
									'productName' 		=> isset( $custom_name ) ? $custom_name : $product_obj->get_name(),
									'quantity'    		=> 0,
									'weight'      		=> $product_weight,
									'sub_product_id' 	=> $stored_package['Package_request']['sub_product_id'] ?? '',
								);
							}
						}
					}
				}

				PH_WC_CP_Common::ph_add_debug_log( '---------------------------------------- Localized Stored Packages #' . $order_id . ' ----------------------------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( print_r( $ph_cp_stored_packages, 1 ), $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( '---------------------------------------- Localized All Products List #' . $order_id . ' ----------------------------------------', $this->settings['debug'] );
				PH_WC_CP_Common::ph_add_debug_log( print_r( $ph_cp_all_products, 1 ), $this->settings['debug'] );

				$tempname = null;

				if ( $this->settings['enable_manual_packages'] && ! empty( $this->settings['manual_packages'] ) ) {
					?>
						<div style="margin-bottom: 1em;">
							<?php

							foreach ( $this->settings['manual_packages'] as $manual_package_key => $manual_package ) {

								if ( empty( $manual_package['name'] ) || ! isset( $manual_package['name'] ) ) {

										$index                  = $manual_package_key + 1;
										$manual_package['name'] = 'Template' . ' ' . $index;
										$tempname               = $manual_package['name'];
										$this->settings['manual_packages'][ $manual_package_key ]['name'] = $tempname;
								}

								?>
									<a class="button package_action_button ph_canadapost_package_template" data-id="<?php echo $manual_package_key; ?>"><?php _e( $manual_package['name'], 'wf-shipping-canada-post' ); ?></a>
								<?php
							}
							?>
						</div>
					<?php
				}

				wp_localize_script(
					'ph-cp-package-admin',
					'ph_cp_stored_packages',
					array(
						'storedPackage'           => $ph_cp_stored_packages,
						'allProducts'             => $ph_cp_all_products,
						'packageEncryption'       => $this->settings['package_encryption'],
						'manual_package'          => $this->settings['manual_packages'],
						'temp'                    => $tempname,
						'ph_manual_package_notes' => $ph_manual_package_notes,
					)
				);
				wp_enqueue_script( 'ph-cp-package-admin', plugins_url( '/resources/js/ph-package-admin.js', __FILE__ ), array( 'jquery' ) );

				foreach ( $stored_packages as $stored_package_key => $stored_package ) {

					$multiship = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, '_multiple_shipping' );

					if ( $multiship == 'yes' ) {

						$selected_sevice = $this->ph_get_shipping_service( $order, false, $stored_package_key );
					}

					$package_items = isset( $stored_package['Package_request'][2] ) ? $stored_package['Package_request'][2] : array();

					$dimensions = $this->get_dimension_from_package( $stored_package );
					// PDS-123
					$package_coverage = isset( $stored_package['Coverage'] ) ? $stored_package['Coverage'] : 0;

					if ( is_array( $dimensions ) ) {
						?>
								<tr>
						<?php

						if ( isset( $stored_package['box-name'] ) ) {

							$box_name = ! empty( $stored_package['box-name'] ) ? $stored_package['box-name'] : 'Manual Box';

							?>

										<td><input type="text" id="phCanadaPostManualBoxName_<?php echo $stored_package_key; ?>" class="ph_canada_post_package_box_name ph_canadapost_package_details" size="10" value="<?php echo $box_name; ?>" readonly /></td>

							<?php } ?>

									<td><input type="text" id="phCanadaPostPackageWeight_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_weight ph_canadapost_package_details" size="5" value="<?php echo $dimensions['Weight']; ?>" /></td>
									<td><input type="text" id="phCanadaPostPackageLength_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_length ph_canadapost_package_details" size="3" value="<?php echo $dimensions['Length']; ?>" /></td>
									<td><input type="text" id="phCanadaPostPackageWidth_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_width ph_canadapost_package_details" size="3" value="<?php echo $dimensions['Width']; ?>" /></td>
									<td><input type="text" id="phCanadaPostPackageHeight_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_height ph_canadapost_package_details" size="3" value="<?php echo $dimensions['Height']; ?>" /></td>
									<td class="ph-package-coverage"><input type="text" id="phCanadaPostPackageCoverage_<?php echo $stored_package_key; ?>" class="ph_canadapost_package_coverage ph_canadapost_package_details" size="3" value="<?php echo $package_coverage; ?>" /></td>

									<td>
										<a href="javascript:void(0)" class="button package_product" data-id="<?php echo $stored_package_key; ?>"><?php _e( 'Products', 'wf-shipping-canada-post' ); ?></a>
									</td>

									<td>
										<select class="select ph_canadapost_package_service" id="phCanadaPostPackageService_<?php echo $stored_package_key; ?>" style="width: 50%">

							<?php

							$services_html = '';

							if ( ! $this->settings['ph_show_all_shipping_methods'] ) {

								foreach ( $this->settings['services'] as $service_code => $service ) {

									if ( $service['enabled'] == true && $this->ph_is_service_valid_for_country( $order, $service_code, $stored_package_key ) ) {

										$service_name = ! empty( $service['name'] ) ? $service_code . ' - ' . $service['name'] : $service_code . ' - ' . PH_WC_CP_Constants::CANADA_POST_SERVICES[ $service_code ];

										$services_html .= '<option value="' . $service_code . '" ' . selected( $selected_sevice, $service_code ) . ' >' . $service_name . '</option>';
									}
								}
							}

							if ( $this->settings['ph_show_all_shipping_methods'] || empty( $services_html ) ) {

								foreach ( PH_WC_CP_Constants::CANADA_POST_SERVICES as $service_code => $service_name ) {

									if ( $this->ph_is_service_valid_for_country( $order, $service_code, $stored_package_key ) ) {

										$services_html .= '<option value="' . $service_code . '" ' . selected( $selected_sevice, $service_code ) . ' >' . $service_code . ' - ' . $service_name . '</option>';
									}
								}
							}

							echo $services_html;

							?>

										</select>
									</td>

									<td style="text-align: center;" class="ph-add-package">
										<a class="button package_action_button ph_canadapost_package_line_add"><b>+</b></a>
										<a class="button package_action_button ph_canadapost_package_line_remove" data-id="<?php echo $stored_package_key; ?>"><b>-</b></a>
									</td>

								</tr>
							<?php

					}
				}

					echo '</table>';

					echo '</div>';

					echo '</li>';

				?>

						<li><a class="button tips ph_canada_post_generate_packages" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages=' . base64_encode( $order_id ) ); ?>" data-tip="<?php _e( 'Re-generate all the Packages', 'wf-shipping-canada-post' ); ?>"><?php _e( '<b>Re-generate Package(s)</b>', 'wf-shipping-canada-post' ); ?></a>
							<li />
					<?php

					echo '<hr style="margin-top:15px"/>';

					echo '<h4> ' . __( 'Canada Post Shipping Rates:', 'wf-shipping-canada-post' ) . ' </h4>';

					echo '<p>' . __( 'View the accurate shipping rates and select your preferred shipping services to get shipping labels.</br>Select the Special Services applicable to this order and click on Calculate Shipping Cost.<br/>(If the shipping rates are not displayed, visit', 'wf-shipping-canada-post' ) . ' <i><b>WooCommerce -> Status -> Logs -> PluginHive-Canada-Post-Order-Rate-Log</b></i> to see the logs).</p>';

					$sign = '';
					$pa18 = '';
					$pa19 = '';
					$cod  = '';
					$cov  = '';
					$hfp  = '';
					$dns  = '';
					// Get Zonos API Key if shipping to US.
					$us_declaration_id = $enabled_options['us_dec_id'] ?? '';

					if ( ! empty( $this->settings['options'] ) && is_array( $this->settings['options'] ) ) {

						if ( in_array( 'SO', $this->settings['options'] ) ) {
							$sign = 'checked';
						}

						if ( in_array( 'PA18', $this->settings['options'] ) ) {
							$pa18 = 'checked';
						}

						if ( in_array( 'PA19', $this->settings['options'] ) ) {
							$pa18 = '';
							$pa19 = 'checked';
						}

						if ( in_array( 'COV', $this->settings['options'] ) ) {
								$cov = 'checked';
						}
						if ( in_array( 'HFP', $this->settings['options'] ) ) {

							$hfp = 'checked';
						}
						if ( in_array( 'DNS', $this->settings['options'] ) ) {

									$dns = 'checked';
						}

						if ( in_array( 'COD', $this->settings['options'] ) ) {

									$cod = 'checked';
						}

						$order_payment_method = $order->get_payment_method();

						if ( empty( $cod ) && $order_payment_method == 'cod' ) {

								$cod = 'checked';
						}
					}

					// Checking if options are modified from edit order page
					if ( ! empty( $enabled_options ) && is_array( $enabled_options ) ) {
						if ( in_array( 'sign', $enabled_options ) && $enabled_options['sign'] ) {
							$sign = 'checked';
						} else {
							$sign = '';
						}

						if ( in_array( 'pa18', $enabled_options ) && $enabled_options['pa18'] ) {
							$pa18 = 'checked';
						} else {
							$pa18 = '';
						}

						if ( in_array( 'pa19', $enabled_options ) && $enabled_options['pa19'] ) {
							$pa19 = 'checked';
						} else {
							$pa19 = '';
						}

						if ( in_array( 'cod', $enabled_options ) && $enabled_options['cod'] ) {
							$cod = 'checked';
						} else {
							$cod = '';
						}

						if ( in_array( 'cov', $enabled_options ) && $enabled_options['cov'] ) {
							$cov = 'checked';
						} else {
							$cov = '';
						}

						if ( in_array( 'hfp', $enabled_options ) && $enabled_options['hfp'] ) {
							$hfp = 'checked';
						} else {
							$hfp = '';
						}

						if ( in_array( 'dns', $enabled_options ) && $enabled_options['dns'] ) {
							$dns = 'checked';
						} else {
							$dns = '';
						}
					}

					// Enable Proof of Age along with Signature if its setup in product level settings
					if ( ! empty( $proofOfAge ) && ( in_array( 'PA18', $proofOfAge ) || in_array( 'PA19', $proofOfAge ) ) ) {
						$pa19 = in_array( 'PA19', $proofOfAge ) ? 'checked' : '';
						$pa18 = ( in_array( 'PA18', $proofOfAge ) && $pa19 != 'checked' ) ? 'checked' : '';
						$sign = 'checked';
					}

					?>
						<li>
							<label for="ph_canadapost_cov">
								<input type="checkbox" style="" id="ph_canadapost_cov" <?php echo $cov; ?> name="ph_canadapost_cov" class="">
					<?php _e( 'Coverage', 'wf-shipping-canada-post' ); ?>
							</label>
						</li>
					<?php if ( ! empty( $shipping_country ) && $shipping_country == 'CA' ) { ?>
							<li>
								<label for="ph_canadapost_cod">
									<input type="checkbox" style="" id="ph_canadapost_cod" <?php echo $cod; ?> name="ph_canadapost_cod" class="">
						<?php _e( 'Collect on Delivery(COD)', 'wf-shipping-canada-post' ); ?>
								</label>
							</li>
					<?php } ?>
						<li>
							<label for="ph_canadapost_sign">
								<input type="checkbox" style="" id="ph_canadapost_sign" <?php echo $sign; ?> name="ph_canadapost_sign" class="">
					<?php _e( 'Signature', 'wf-shipping-canada-post' ); ?>
							</label>
						</li>
					<?php if ( ! empty( $shipping_country ) && $shipping_country == 'CA' ) { ?>
							<li>
								<label for="ph_canadapost_18_proof">
									<input type="checkbox" style="" id="ph_canadapost_18_proof" <?php echo $pa18; ?> name="ph_canadapost_18_proof" class="">
						<?php _e( 'Proof of Age Required - 18 years(PA18)', 'wf-shipping-canada-post' ); ?>
								</label>
							</li>
							<li>
								<label for="ph_canadapost_19_proof">
									<input type="checkbox" style="" id="ph_canadapost_19_proof" <?php echo $pa19; ?> name="ph_canadapost_19_proof" class="">
						<?php _e( 'Proof of Age Required - 19 years(PA19)', 'wf-shipping-canada-post' ); ?>
								</label>
							</li>
							<li>
								<label for="ph_canadapost_dns">
									<input type="checkbox" style="" id="ph_canadapost_dns" <?php echo $dns; ?> name="ph_canadapost_dns" class="">
						<?php _e( 'Do not safe drop(DNS)', 'wf-shipping-canada-post' ); ?>
								</label>
							</li>
							<li>
								<label for="ph_canadapost_hfp">
									<input type="checkbox" style="" id="ph_canadapost_hfp" <?php echo $hfp; ?> name="ph_canadapost_hfp" class="">
						<?php _e( 'Card for pickup(HFP)', 'wf-shipping-canada-post' ); ?>
								</label>
							</li>
					<?php }?>
					<!-- Get Zonos API Key if shipping to US. -->
					<?php if ( ! empty( $shipping_country ) && 'US' === $shipping_country) { ?>
							<li>
								<label for="ph_canada_post_us_declaration_id">
									<?php _e( 'US Declaration ID', 'wf-shipping-canada-post' ); ?>
									<img class="help_tip" style="float:none; margin-left: 5px;" data-tip="<?php _e( 'A declaration ID is required when shipping items to the US if a Zonos account key is not included in the header. Please provide your Zonos declaration id here when it is being generated directly from their APIs. Each declaration ID is unique to a single shipment(Alphanumeric String of up to 30 letters/digits).', 'wf-shipping-canada-post' ); ?>" src="<?php echo WC()->plugin_url(); ?>/assets/images/help.png" height="16" width="16" />
									<input type="text" style="" id="ph_canada_post_us_declaration_id" value="<?php echo $us_declaration_id; ?>" name="ph_canada_post_us_declaration_id" class="" maxlength="30">
								</label>
							</li>
					<?php } ?>
					</br>
					<?php
	
						// Display the Rates on Backend
						$calculated_rates = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'ph_canada_post_generate_packages_rates_response' );

						$this->display_rates_on_admin_order_page( $order_id, $calculated_rates );
					?>

						<!-- Button to Calculate Shipping Cost on Order Page -->
						<li><a class="button tips ph_canada_post_generate_packages_rates" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages_rates=' . base64_encode( $order_id ) ); ?>" data-tip="<?php _e( 'Calculate Shipping Cost.', 'wf-shipping-canada-post' ); ?>"><b><?php _e( 'Calculate Shipping Cost', 'wf-shipping-canada-post' ); ?></b></a></li>
						
						<br />
						<li><a class="button button-primary tips onclickdisable canadapost_create_shipment" href="<?php echo $generate_url; ?>" data-tip="<?php _e( 'Create Shipment', 'wf-shipping-canada-post' ); ?>"><?php _e( 'Create Shipment', 'wf-shipping-canada-post' ); ?></a></li>
					<?php
			} else {
				?>
						<a class="button tips ph_canada_post_generate_packages" href="<?php echo admin_url( '/post.php?ph_canada_post_generate_packages=' . base64_encode( $order_id ) ); ?>" data-tip="<?php _e( 'Generate All The Packages', 'wf-shipping-canada-post' ); ?>"><?php _e( '<b>Generate Package(s)</b>', 'wf-shipping-canada-post' ); ?></a>
						<li />
					<?php
			}

			?>

					<script type="text/javascript">
						jQuery(document).ready(function() {

							var dataId = 1000;

							jQuery(document).on('click', '.ph_canadapost_package_line_add', function() {

								var new_row = '<tr>';
								dataId += 1;

								let coverage = '';

								if (!jQuery('#ph_canadapost_cov').is(':checked')) {

									coverage = 'style="display: none;"';
								}

								if (jQuery('#ph_canada_post_package_list .ph_canada_post_package_box_name').length > 0) {
									new_row += '<td><input type="text" id="phCanadaPostManualBoxName_' + dataId + '" class="ph_canada_post_package_box_name ph_canadapost_package_details" size="10" value="Manual Box" readonly /></td>';
								}
								new_row += '<td><input type="text" id="phCanadaPostPackageWeight_' + dataId + '" class="ph_canadapost_package_weight ph_canadapost_package_details" size="5" value="0"></td>';
								new_row += '<td><input type="text" id="phCanadaPostPackageLength_' + dataId + '" class="ph_canadapost_package_length ph_canadapost_package_details" size="3" value="0"></td>';
								new_row += '<td><input type="text" id="phCanadaPostPackageWidth_' + dataId + '" class="ph_canadapost_package_width ph_canadapost_package_details" size="3" value="0"></td>';
								new_row += '<td><input type="text" id="phCanadaPostPackageHeight_' + dataId + '" class="ph_canadapost_package_height ph_canadapost_package_details" size="3" value="0"></td>';
								new_row += '<td class="ph-package-coverage"' + coverage + '><input type="text" id="phCanadaPostPackageCoverage_' + dataId + '" class="ph_canadapost_package_coverage ph_canadapost_package_details" size="3" value="0"></td>';
								new_row += '<td><a class="button package_product" href="javascript:void(0)" data-id="' + dataId + '">Products</td>';
								new_row += '<td>';
								new_row += '<select class="select ph_canadapost_package_service" id="phCanadaPostPackageService_' + dataId + '">';

			<?php
			foreach ( $this->settings['services'] as $service_code => $service ) {

				$service_name = ! empty( $service['name'] ) ? $service_code . ' - ' . $service['name'] : $service_code . ' - ' . PH_WC_CP_Constants::CANADA_POST_SERVICES[ $service_code ];

				if ( $service['enabled'] == true && $this->ph_is_service_valid_for_country( $order, $service_code ) == true ) {

					?>
										new_row += '<option value="<?php echo $service_code; ?>"><?php echo $service_name; ?></option>';
						<?php
				}
			}
			?>

								new_row += '</select>';
								new_row += '</td>';
								new_row += '<td style="text-align: center;" class="ph-add-package"><a class="button package_action_button ph_canadapost_package_line_add"><b>+</b></a>';
								new_row += '<a class="button package_action_button ph_canadapost_package_line_remove" data-id="' + dataId + '"><b>-</b></a></td>';
								new_row += '</tr>';

								jQuery(this).closest('tr').after(new_row);

								jQuery('.ph_no_package_message').remove();

								jQuery(".ph_canada_post_generate_packages_rates").attr("disabled", false);
								jQuery(".canadapost_create_shipment").attr("disabled", false);

							});
						});
					</script>

				<?php
		}
		echo '</ul>';
	}

	/**
	 * Display the rates on Admin Order Page.
	 *
	 * @param $order_id         integer Order Id.
	 * @param $calculated_rates array Array of Calculated rates.
	 */
	public function display_rates_on_admin_order_page( $order_id, $calculated_rates = array() ) {

		echo '<li>';

		echo '<table id="ph_canadapost_service_select" class="ph-canada-post-rates-table">';

		echo '<tr>';
		echo '<th style="width: 15%;">Select Service</th>';
		echo '<th>' . __( 'Service Name', 'wf-shipping-canada-post' ) . '</th>';

		if ( $this->settings['show_delivery_time'] ) {
			echo '<th>' . __( 'Delivery Time', 'wf-shipping-canada-post' ) . ' </th>';
		}
		echo '<th>' . __( 'Cost (', 'wf-shipping-canada-post' ) . get_woocommerce_currency_symbol() . __( ')', 'wf-shipping-canada-post' ) . ' </th>';
		echo '</tr>';

		echo '<tr>';
		echo "<td><input name='ph_canadapost_service_choosing_radio' class='ph_canadapost_service_choosing_radio' value='ph_canadapost_individual_service' type='radio' checked='true'></td>";

		if ( $this->settings['show_delivery_time'] ) {
			echo "<td colspan='3'>" . __( '<b>Choose Shipping Methods</b> - Select Canada Post Service for every Package.', 'wf-shipping-canada-post' ) . '</td>';
		} else {
			echo "<td colspan='2'>" . __( '<b>Choose Shipping Methods</b> - Select Canada Post Service for every Package.', 'wf-shipping-canada-post' ) . '</td>';
		}

		echo '</tr>';

		if ( ! empty( $calculated_rates ) ) {

			foreach ( $calculated_rates as $key => $rates ) {

				$order_object       = wc_get_order( $order_id );
				$canadapost_service = explode( ':', $rates['id'] );
				$shipping_cost      = PH_WC_CP_Common::ph_convert_rate( $rates['cost'], $this->settings['conversion_rate'] );
				$shipping_cost      = apply_filters( 'ph_canadapost_change_currency_to_order_currency', $shipping_cost, $order_object );

				echo '<tr>';
				echo "<td><input name='ph_canadapost_service_choosing_radio' class='ph_canadapost_service_choosing_radio' value='" . end( $canadapost_service ) . "' type='radio' ></td>";
				echo '<td>' . $rates['label'] . '</td>';

				if ( $this->settings['show_delivery_time'] ) {

					if ( isset( $rates['meta_data']['Est. Delivery'] ) ) {
						echo '<td>' . $rates['meta_data']['Est. Delivery'] . '</td>';
					} else {
						echo '<td></td>';
					}
				}
				echo '<td>' . $shipping_cost . '</td>';
				echo '</tr>';
			}
		}
			echo '</table>';
			echo '</li>';
	}

	/**
	 * Get dimension from packages.
	 */
	public function get_dimension_from_package( $package ) {
		$dimensions = array(
			'Length' => '',
			'Width'  => '',
			'Height' => '',
			'Weight' => '',
		);

		if ( ! is_array( $package ) ) { // Package is not valid
			return $dimensions;
		}

		$length = ! empty( $package['Dimensions']['Length'] ) ? $package['Dimensions']['Length'] : 0;
		$width  = ! empty( $package['Dimensions']['Width'] ) ? $package['Dimensions']['Width'] : 0;
		$height = ! empty( $package['Dimensions']['Height'] ) ? $package['Dimensions']['Height'] : 0;

		if ( isset( $package['Dimensions'] ) ) {

			$dimensions['Length'] = round( $length, 4 );
			$dimensions['Width']  = round( $width, 4 );
			$dimensions['Height'] = round( $height, 4 );
		}
		
		$dimensions['Weight'] = ! empty( $package['Weight']['Value'] ) ? $package['Weight']['Value'] : 0;

		return $dimensions;
	}

	private function ph_get_parcel_details( $package ) {
		
		$weight = $this->ph_get_string_between( $package, '<weight>', '</weight>' );
		$height = $this->ph_get_string_between( $package, '<height>', '</height>' );
		$width  = $this->ph_get_string_between( $package, '<width>', '</width>' );
		$length = $this->ph_get_string_between( $package, '<length>', '</length>' );
		return array(
			'Weight' => $weight,
			'Length' => $length,
			'Width'  => $width,
			'Height' => $height,
		);
	}

	private function ph_get_string_between( $string, $start, $end ) {
		$string = ' ' . $string;
		$ini    = strpos( $string, $start );
		if ( $ini == 0 ) {
			return '';
		}
		$ini += strlen( $start );
		$len  = strpos( $string, $end, $ini ) - $ini;
		return substr( $string, $ini, $len );
	}

	/**
	 * Calculate rates on Order Page
	 */
	public function ph_canada_post_generate_packages_rates() {

		$order_id = base64_decode( $_GET['ph_canada_post_generate_packages_rates'] );
		$order    = wc_get_order( $order_id );

		$enabled_custom_services = false;

		$package = $this->get_package_from_order( $order );

		if ( ! empty( $package['contents'] ) ) {

			if ( !class_exists('PH_WC_CP_Shipping_Controller' ) ) {
				require_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/utils/class-ph-wc-cp-shipping-controller.php';
			}
	
			$shipping_controller = new PH_WC_CP_Shipping_Controller( $this->settings );

			if ( $this->settings['package_encryption'] ) {

				$packages = isset( $_GET['packages'] ) ? base64_decode( $_GET['packages'] ) : array();

			} else {

				$packages = isset( $_GET['packages'] ) ? json_decode( stripslashes( $_GET['packages'] ) ) : array();
				$packages = json_encode( $packages );
			}

			// Convert into Array
			$packages = json_decode( $packages, true );

			PH_WC_CP_Common::ph_add_debug_log( '---------------------------------------- Manual Packages for Rate Request ----------------------------------------', $this->settings['debug'] );
			PH_WC_CP_Common::ph_add_debug_log( print_r( $packages, 1 ), $this->settings['debug'] );

			$package_requests = $this->ph_manual_package_generation_for_rate( $order_id, $packages );

			foreach ( $this->settings['services'] as $service_code => $service ) {

				if ( $service['enabled'] && $this->ph_is_service_valid_for_country( $order, $service_code ) ) {

					$enabled_custom_services = true;
					break;
				}
			}

			$ph_show_all_methods = ( $this->settings['ph_show_all_shipping_methods'] || ! $enabled_custom_services ) ? true : false;
	
			$found_rates = $shipping_controller->calculate_canadapost_shipping_rates( $package, $order_id, $package_requests, $ph_show_all_methods );

			// Update the found rates in order meta to display further.
			PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $order_id, 'ph_canada_post_generate_packages_rates_response', $found_rates );
	
		} else {
			
			WC_Admin_Meta_Boxes::add_error( __( 'Canada Post - No Shippable product found.', 'wf-shipping-canada-post' ) );
		}

		// If no headers sent then redirect back to the order page
		if ( ! headers_sent() ) {
			wp_redirect( admin_url( '/post.php?post=' . $order_id . '&action=edit#wfCanadaPost_metabox' ) );
			exit;
		}
	}

	public function ph_manual_package_generation_for_rate( $post_id, $packages ) {

		$package_to_store = array();
		$return_package   = array();

		if ( ! empty( $post_id ) && ! empty( $packages ) ) {

			$order               = wc_get_order( $post_id );
			$destination_country = $order->get_shipping_country();
			$wc_storage_handler  = new PH_WC_Canada_Post_Storage_Handler( $order );

			foreach ( $packages as $package_key => $package_data ) {

				$parcel        = array();
				$product_array = array();
				$package_price = 0;

				$weight           = $package_data['weight'];
				$length           = ! empty( $package_data['length'] ) ? $package_data['length'] : null;
				$width            = ! empty( $package_data['width'] ) ? $package_data['width'] : null;
				$height           = ! empty( $package_data['height'] ) ? $package_data['height'] : null;
				$current_box_name = ( isset( $package_data['boxName'] ) && ! empty( $package_data['boxName'] ) ) ? $package_data['boxName'] : null;
				// PDS-243
				$current_coverage = ( isset( $package_data['coverage_value'] ) && ! empty( $package_data['coverage_value'] ) ) ? $package_data['coverage_value'] : 0;
				$addOptions       = isset( $package_data['addOptions'] ) && ! empty( $package_data['addOptions'] ) ? $package_data['addOptions'] : array();

				$wc_storage_handler->ph_update_meta_data( '_ph_canada_post_enabled_options', $addOptions );

				if ( $current_coverage > 0 ) {
					$current_coverage = round( $current_coverage, 2 );
				}
				if ( $weight == 0 ) {
					$weight = 0.001;
				}

				// To Convert to KG - Rate Request
				$current_weight = wc_get_weight( $weight, 'kg', $this->store_weight_unit );

				$package_request  = '<parcel-characteristics>' . "\n";
				$package_request .= '	<weight>' . round( $current_weight, PH_WC_CP_Constants::ROUND_PROD_WEIGHT_DECIMAL_POINT ) . '</weight>' . "\n";

				if ( ! empty( $length ) && ! empty( $width ) && ! empty( $height ) ) {

					// To Convert to CM - Rate Request
					$current_length = wc_get_dimension( $length, 'cm', $this->store_dim_unit );
					$current_width  = wc_get_dimension( $width, 'cm', $this->store_dim_unit );
					$current_height = wc_get_dimension( $height, 'cm', $this->store_dim_unit );

					$dimensions = array( $current_length, $current_width, $current_height );

					sort( $dimensions );

					$ph_length 	= round($dimensions[2], 1);
					$ph_width 	= round($dimensions[1], 1);
					$ph_height 	= round($dimensions[0], 1);

					$ph_length 	= $ph_length > 0.1 ? $ph_length : 0.1 ;
					$ph_width 	= $ph_width > 0.1 ? $ph_width : 0.1 ;
					$ph_height 	= $ph_height > 0.1 ? $ph_height : 0.1 ;

					$package_request .= '	<dimensions>' . "\n";
					$package_request .= '		<height>' . $ph_height . '</height>' . "\n";
					$package_request .= '		<width>' . $ph_width . '</width>' . "\n";
					$package_request .= '		<length>' . $ph_length . '</length>' . "\n";
					$package_request .= '	</dimensions>' . "\n";
				}

					$package_request .= '</parcel-characteristics>' . "\n";

				foreach ( $package_data['products'] as $product_id => $product_data ) {

					if ( empty( $product_data['quantity'] ) ) {
						continue;
					}

					$product_id_val 	= $product_id;
					$sub_product_id_val = '';

					// Multipart addon compatibility
					$sub_product_id_arr = explode( '-', $product_id );

					if( ! empty( $sub_product_id_arr[1] ) ) {
						$sub_product_id_val = $product_id;
						$product_id 		= reset( $sub_product_id_arr );
					}

					$ph_multipart_addon = get_post_meta( $product_id, '_ph_canada_post_multi_part_product', true );

					if ( $ph_multipart_addon ) {

						$values 			 = array();
						$values['data']      = wc_get_product( $product_id );
						$additional_products = apply_filters( 'ph_canada_post_alter_products_list', array( $values ) );

						// $product_obj = new stdClass();
						$product = '';

						foreach ($additional_products as $key => $values ) {

							$sub_product_id = !empty( $values['sub_product_id'] ) ? $values['sub_product_id'] : '';

							if( ! empty( $sub_product_id ) && $sub_product_id == $sub_product_id_val ) {
								$product_id = $sub_product_id;

							// Skip if sub-product ID doesn't match.
							} else if ( ! empty( $sub_product_id ) && $sub_product_id != $sub_product_id_val ) {
								continue;
							}

							// Skip if sub-product ID is empty and item_id doesn't match.
							if( empty( $sub_product_id ) && $product_id_val != $product_id ) {
								continue;
							}

							$product = $values['data'];

							if ( empty( $product ) ) {
								$product = current( $additional_products )['data'];
							}

							if( empty( $sub_product_id ) ) {
								$sub_product_id = reset( $sub_product_id_arr );
							}
							
							$product_array[ $sub_product_id ][] = array(
								'item_obj'			=> $product,
								'sub_product_id'	=> $sub_product_id
							);
							$product_array[ $sub_product_id ][] = $product_data['quantity'];
							$product_price 						= $product->get_price();
							$ph_multipart_addon_count 			= get_post_meta( reset( $sub_product_id_arr ), '_ph_canada_post_multi_part_addon_count', true);
							$product_price 						= round( $product_price / $ph_multipart_addon_count, 2 );
						}

					} else {

						$product       					= wc_get_product( $product_id );
						$product_price 					= $product->get_price();
						$product_array[$product_id][] 	= array(
							'item_obj'	=> $product
						);
						$product_array[ $product_id ][] = $product_data['quantity'];
					}

					$package_price += ! empty( $product_price ) ? ( $product_price * $product_data['quantity'] ) : 0;
				}

				$po_detail = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $post_id, '_ph_canada_post_deliver_to_po' );

				if ( ! empty( $po_detail ) ) {

					$addOptions['d2po'] = true;
				}

				// PDS-243
				$package_request .= PH_WC_CP_Common_Utils::ph_get_additional_options_request( $this->settings, $package_price, $current_coverage, $addOptions, $destination_country );

				$return_package[] = $package_request;
				$parcel[]         = $package_request;
				$parcel[]         = $current_box_name;
				$parcel[]         = $product_array;

				$package_to_store[] = array(
					'Weight'          => array(
						'Value'		  => $weight,
					),
					'Dimensions'      => array(
						'Length'	=>	$length,
						'Width'		=>	$width,
						'Height'	=>	$height,
					),
					'Coverage'        => $current_coverage,
					'box-name'        => $current_box_name,
					'Package_request' => $parcel,
				);

				$wc_storage_handler->ph_update_meta_data( '_ph_canada_post_stored_packages', $package_to_store );

				$wc_storage_handler->ph_save_meta_data();
			}

			return $return_package;
		}
	}

	/**
	 * Get package from Order similar to cart package, it will contain only shippable items.
	 *
	 * @param  $order object WC_Order Order object.
	 * @return array Package.
	 */
	public function get_package_from_order( $order ) {

		$destination      = $order->get_address( 'shipping' );
		$order_items      = $order->get_items();
		$subtotal_cost    = null;
		$total_cost       = null;
		$package_contents = array();

		foreach ( $order_items as $order_item ) {

			$product = $order_item->get_product();

			if ( $product->needs_shipping() ) {

				$package_contents[] = array(
					'product_id'   => $product->is_type( 'variation' ) ? $product->get_parent_id() : $product->get_id(),
					'variation_id' => $product->get_id(),
					'quantity'     => $order_item->get_quantity(),
					'data'         => $product,
				);
				$subtotal_cost     += $order_item->get_subtotal();
				$total_cost        += $order_item->get_total();
			}
		}

		$package = array(
			'contents'        => $package_contents,
			'contents_cost'   => $total_cost,
			'applied_coupons' => array(),
			'user'            => array(
				'ID' => get_current_user_id(),
			),
			'destination'     => $destination,
			'cart_subtotal'   => $subtotal_cost,
			'rates'           => array(),
		);

		return $package;
	}

	/**
	 * Send Label Via Email
	 *
	 * @param object $order               WC_Order
	 * @param string $shipment_id         Shipment Id.
	 * @param string $shippingLabelUrl    Label link
	 * @param string $shippingLabelAccept
	 * @param string $label_extn_code     Extension of label.
	 */
	public function email_shipping_label($order, $shipment_details) {

		$label_recipients = ! empty($this->settings['auto_email_label']) ? $this->settings['auto_email_label'] : array();
		
		// Return if no recipients
		if (empty($label_recipients)) {
			return;
		}

		$billing_address = $order->get_address();
		$to_emails       = array();

		foreach ($label_recipients as $recipient) {

			if ($recipient == 'shipper' && ! empty($this->settings['sender_contact_email'])) {

				$to_emails[] = $this->settings['sender_contact_email'];
			} elseif ($recipient == 'recipient' && $billing_address['email']) {

				$to_emails[] = $billing_address['email'];
			}
		}

		$to_emails = apply_filters('ph_canada_post_shipping_label_email_recipients', $to_emails);

		// Return if no recipient email has been provided or not array
		if (empty($to_emails) || ! is_array($to_emails)) {
			return;
		}

		$shipment_id 			= $shipment_details['shipment_id'];
		$shippingLabelUrl 		= $shipment_details['shipping_label'];
		$shippingLabelAccept 	= $shipment_details['shipping_label_accept'];
		$label_extn_code 		= $shipment_details['label_extension'];
		$public_key_info 		= $shipment_details['public_key_info'];
		$public_key_info_media 	= $shipment_details['public_key_info_media'];
		$subject          		= ! empty($this->settings['email_subject']) ? $this->settings['email_subject'] : 'Shipment Label For Your Order';
		$body             		= ! empty($this->settings['email_content']) ? $this->settings['email_content'] : '<div>Please Download the Label</div>';
		$attachments 			= array();
		$qr_code_file 			= null;

		// Get Label
		$response = $this->get_artifact_response($shippingLabelUrl, $shippingLabelAccept);
		$label    = null;

		if (is_wp_error($response)) {
			return;
		} elseif (! empty($response['response']['code']) && (string) $response['response']['code'] == '400') {
			return;
		} else {
			$label = $response['body'];
		}

		$qr_code_expiry_date = '';

		if ($this->settings['create_qr_code']) {

			$shipment_details 				= array(
				$shipment_id,
				$public_key_info,
				$public_key_info_media,
				$order->get_id(),
			);

			$qr_code_data =  $this->ph_get_public_key_info('view', $shipment_details);

			if ($qr_code_data) {

				$qr_code_data_url 	= $qr_code_data['qr-code'];
				$qr_code_expiry 	= strtotime($qr_code_data['expiry-date']);
				$qr_code_expiry_date 	= date_i18n(get_option('date_format') . ' ' . get_option('time_format'), $qr_code_expiry);

				$qr_code_file = WP_CONTENT_DIR . "/uploads/Canada-Post-QR-Code-$shipment_id.png";

				file_put_contents($qr_code_file, base64_decode($qr_code_data_url));
			}
		}

		$tags_to_replace  = array('[ORDER_NO]', '[ORDER_AMOUNT]', '[QR_CODE_EXPIRY_DATE]');
		$tags_replacement = array($order->get_order_number(), $order->get_total(), $qr_code_expiry_date);

		$body             = str_replace($tags_to_replace, $tags_replacement, $body);

		$headers   = array('Content-Type: text/html; charset=UTF-8');
		$file_name = WP_CONTENT_DIR . "/uploads/canadapost_label_$shipment_id." . strtolower($label_extn_code);

		// Save the label to wp-content/uploads
		file_put_contents($file_name, $label);

		// Attach the label to mail
		$attachments[] = $file_name;

		if ($qr_code_file) {

			$attachments[] = $qr_code_file;
		}

		foreach ($to_emails as $to) {

			wp_mail($to, $subject, $body, $headers, $attachments);
		}

		// Delete the label
		unlink($file_name);

		if ($qr_code_file) {

			unlink($qr_code_file);
		}
	}

	// Bulk Label Printing
	function init_bulk_printing() {

		// New Screen (WC HPOS enabled)
		add_filter( 'bulk_actions-woocommerce_page_wc-orders', array( $this, 'ph_add_bulk_print_actions' ) );
		add_action( 'admin_init', array( $this, 'ph_handle_bulk_actions_new_screen' ) );

		// Old Screen
		add_filter( 'bulk_actions-edit-shop_order', array( $this, 'ph_add_bulk_print_actions' ) );
		add_filter( 'handle_bulk_actions-edit-shop_order', array( $this, 'ph_handle_bulk_actions_old_screen' ), 10, 3 );
	}

	public function ph_add_bulk_print_actions( $actions ) {
		if ( $this->settings['bulk_commercial_invoice'] ) {
			$printLabelName = __( 'Print Canada Post Label with Invoice', 'wf-shipping-canada-post' );
		} else {
			$printLabelName = __( 'Print Canada Post Label', 'wf-shipping-canada-post' );
		}

		// Generate Canada Post Label
		$actions['canadapost_generate_label'] = __( 'Generate Canada Post Label', 'wf-shipping-canada-post' );

		// Bulk label printing in PDF
		$actions['ph_canadapost_print_label_pdf'] = $printLabelName;

		return $actions;
	}

	/**
	 * Handle bulk actions for HPO's enabled store
	 */
	public function ph_handle_bulk_actions_new_screen() {
		$action    = isset( $_GET['action'] ) && ! empty( $_GET['action'] ) ? $_GET['action'] : '';
		$action    = empty( $action ) ? ( isset( $_GET['action2'] ) && ! empty( $_GET['action2'] ) ? $_GET['action2'] : '' ) : $action;
		$order_ids = isset( $_GET['id'] ) && is_array( $_GET['id'] ) ? $_GET['id'] : array();

		if ( ! empty( $order_ids ) && is_array( $order_ids ) ) {
			$this->ph_perform_bulk_label_actions( $action, $order_ids );
		}
	}

	/**
	 * Handle bulk actions in Post table screen
	 *
	 * @param  string $redirect_to
	 * @param  string $action
	 * @param  array  $post_ids
	 * @return string $redirect_to
	 */
	public function ph_handle_bulk_actions_old_screen( $redirect_to, $action, $post_ids ) {

		if ( ! empty( $post_ids ) && is_array( $post_ids ) ) {

			$this->ph_perform_bulk_label_actions( $action, $post_ids );
		}

		return $redirect_to;
	}

	/**
	 * Perform bulk actions
	 */
	public function ph_perform_bulk_label_actions( $action, $order_ids ) {
		if ( $action == 'canadapost_generate_label' ) {

			$failed_ids                 = '';
			$already_generated          = '';
			$shipment_created_order_ids = '';

			foreach ( $order_ids as $order_id ) {

				$label_generated = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId' );

				if ( ! empty( $label_generated ) ) {
					$already_generated .= $order_id . ', ';
					continue;
				}

				$bulk_label = true;
				$order      = wc_get_order( $order_id );

				$shipment_ids = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId' );

				$shipment_created = false;

				if ( empty( $shipment_ids ) ) {

					$shipment_created = $this->ph_create_shipment( $order, true );
				} else {

					if ( $this->settings['debug'] ) {

							_e( 'Canada Post label generation Suspended. Label has been already generated.', 'wf-shipping-canada-post' );
					}

					if ( class_exists( 'WC_Admin_Meta_Boxes' ) ) {

						WC_Admin_Meta_Boxes::add_error( 'Canada Post label generation Suspended. Label has been already generated.', 'wf-shipping-canada-post' );
					}
				}

				if ( $shipment_created ) {
					$shipment_created_order_ids .= $order_id . ', ';
				} else {
					$failed_ids .= $order_id . ', ';
				}

				if ( $shipment_created ) {
						$this->add_tracking_details( $order, $bulk_label );
				}
			}

			if ( ! empty( $shipment_created_order_ids ) ) {
				$shipment_created_order_ids = rtrim( $shipment_created_order_ids, ', ' );
				ph_canadapost_admin_notice::add_notice( __( 'Label successfully generated for: ' . $shipment_created_order_ids, 'wf-shipping-canada-post' ), 'success' );
			}

			if ( ! empty( $already_generated ) ) {

				$already_generated = rtrim( $already_generated, ', ' );
				ph_canadapost_admin_notice::add_notice( __( 'Labels are already generated for: ' . $already_generated, 'wf-shipping-canada-post' ), 'error' );
			}

			if ( ! empty( $failed_ids ) ) {

				$failed_ids = rtrim( $failed_ids, ', ' );
				ph_canadapost_admin_notice::add_notice( __( 'Failed to generate labels for:  ' . $failed_ids . '. Please visit the Edit order page or check the logs for more details.', 'wf-shipping-canada-post' ), 'error' );
			}
		} elseif ( $action == 'ph_canadapost_print_label_pdf' ) {     // Bulk Label Print as IMAGE

			$canadapost_label_data = $this->ph_create_canadapost_label_data( $order_ids );

			$this->ph_print_labels_in_bulk( $canadapost_label_data );
		}
	}

	protected function ph_create_canadapost_label_data( $order_ids ) {

		$label_array  = array();
		$empty_labels = '';

		foreach ( $order_ids as $order_id ) {

			$shipmentIds = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shipmentId', false );

			if ( empty( $shipmentIds ) ) {
				$empty_labels .= $order_id . ', ';
				continue;
			}

			if ( ! empty( $shipmentIds ) && is_array( $shipmentIds ) ) {
				foreach ( $shipmentIds as $shipmentId ) {

					$shipping_label        = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_' . $shipmentId );
					$shipping_label_accept = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_shippingLabel_accept_' . $shipmentId );
					$commercial_invoice    = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data( $order_id, 'wf_woo_canadapost_commercial_Label_' . $shipmentId );

					$label_array[] = array(
						'order_id'              => $order_id,
						'shipping_label'        => $shipping_label,
						'shipping_label_accept' => $shipping_label_accept,
						'shipment_id'           => $shipmentId,
					);

					if ( $this->settings['bulk_commercial_invoice'] && ! empty( $commercial_invoice ) ) {

						$label_array[] = array(
							'order_id'              => $order_id,
							'commercial_invoice'    => $commercial_invoice,
							'shipping_label_accept' => $shipping_label_accept,
							'shipment_id'           => $shipmentId,
						);
					}
				}
			}
		}

		if ( ! empty( $empty_labels ) ) {
			$empty_labels = rtrim( $empty_labels, ', ' );
			ph_canadapost_admin_notice::add_notice( __( 'No shipping labels found for: ' . $empty_labels . '. Please generate the labels and try again.', 'wf-shipping-canada-post' ), 'error' );
		}

		return ! empty( $label_array ) ? $label_array : array();
	}

	function ph_print_labels_in_bulk( $labels ) {

		include_once 'ph-merge-pdf-for-bulk-label/MergePdf.class.php';

		$path  = wp_upload_dir();
		$files = array();

		if ( ! empty( $labels ) ) {

			$failed_labels = array();

			foreach ( $labels as $label ) {

				if ( isset( $label['commercial_invoice'] ) ) {

					$fileName = 'Invoice';
					$response = $this->get_artifact_response( $label['commercial_invoice'], $label['shipping_label_accept'] );
				} else {

					$fileName = 'Label';
					$response = $this->get_artifact_response( $label['shipping_label'], $label['shipping_label_accept'] );
				}

				if ( is_wp_error( $response ) ) {
					$response = '';
				}

				if ( ! empty( $response['response']['code'] ) && (string) $response['response']['code'] == '400' ) {

					$printLabelErrorMessage = $response['response']['message'];

					PH_WC_Canada_Post_Storage_Handler::ph_update_and_save_meta_data( $label['order_id'], 'wf_woo_canadapost_printLabelErrorMessage', $printLabelErrorMessage );
				} else {

							$order              = wc_get_order( $label['order_id'] );
							$wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler( $order );
							$wc_storage_handler->ph_delete_meta_data( 'wf_woo_canadapost_printLabelErrorMessage' );
							$wc_storage_handler->ph_save_meta_data();

							$shipment_id = $label['shipment_id'];
							$file        = $path['path'] . "/ShipmentArtifact-$fileName-$shipment_id.pdf";

							file_put_contents( $file, $response['body'] );

							$files[] = $file;
				}
			}

			MergePdf::merge(
				$files,
				MergePdf::DESTINATION__DISK_INLINE
			);

			// Removing labels and commercial invoice from the uploads folder
			foreach ( $files as $file ) {

				wp_delete_file( $file );
			}

			die;
		}
	}
}

new wf_shipping_canada_post_admin();