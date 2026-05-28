<?php

use Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController;

// WF: Shipping Label: Admin and related code.

define( 'SHIPPING_METHOD_USPS_TYPE_FLAT_RATE', 'flat_rate' );

class WF_Shipping_USPS_Admin {

	protected $usps_evs_services        = array(
		'PRIORITY'             => 'Priority',
		'PRIORITY EXPRESS'     => 'Priority Mail Express',
		'FIRST CLASS'          => 'First-Class',
		'GROUND ADVANTAGE'     => 'USPS Ground Advantage',
		'MEDIA'                => 'Media Mail',
		'LIBRARY'              => 'Library Mail',
		'BPM'                  => 'Bound Printed Matter',
	);
	protected $usps_evs_int_services    = array(
		'ExpressMailIntl'    => 'Priority Mail Express International',
		'PriorityMailIntl'   => 'Priority Mail International',
		'FirstClassMailIntl' => 'First-Class Mail',
	);

	protected $usps_extra_service_value = array(
		'480' => 'Tracking Plus 6 months',
		'481'  => 'Tracking Plus 1 year',
		'482'  => 'Tracking Plus 3 year',
		'483'  => 'Tracking Plus 5 year',
		'484'  => 'Tracking Plus 7 year',
		'485'  => 'Tracking Plus 10 year',
		'486'  => 'Tracking Plus Signature 3 year',
		'487'  => 'Tracking Plus Signature 5 year',
		'488'  => 'Tracking Plus Signature 7 year',
		'489'  => 'Tracking Plus Signature 10 year',
		'910' => 'Certified Mail',
		'911'  => 'Certified Mail Restricted Delivery',
		'912'  => 'Certified Mail Adult Signature Required',
		'921' => 'Signature Confirmation',
		'922'  => 'Adult Signature Required',
		'923'  => 'Adult Signature Required Delivery',
		'924'  => 'Signature Confirmation Restricted Delivery',
		'930' => 'Insurance',
		'934'  => 'Insurance Restricted Delivery',
		'955' => 'Return Receipt',
		'957'  => 'Return Receipt Electronic',
		'415' => 'USPS Label Delivery Service',
		'991' => 'Sunday Delivery',
		'920' => 'USPS Tracking Electronic',
	);
	protected $domestic                 = array( 'US', 'PR', 'MP', 'VI', 'GU', 'AS' );
	protected $european_union_countries = array( 'AT', 'BE', 'BG', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI', 'FR', 'GR', 'HU', 'HR', 'IE', 'IT', 'LT', 'LU', 'LV', 'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK' );
	protected $debug;
	public $elex_multi_vendor_usps_enable;

	public $tracking_data;

	public $deliveryconfirmationv4_requests;

	public $us_territories_code;
	public $us_associated_states;
	public $flat_rate_boxes;


	public $settings;
	


	public $disblePrintLabel;
	public $defaultPrintInternationalService;
	public $defaultPrintService;
	public $weight_unit;
	public $dim_unit;
	public $bulk_label;
	public $dimension_unit;

	

	public function __construct() {

		$this->wf_shipping_usps_init();
		$this->weight_unit                  = strtolower( get_option( 'woocommerce_weight_unit' ) );
	

		//Print Shipping Label.
		if ( is_admin() ) {

			add_action( 'add_meta_boxes', array( $this, 'wf_add_usps_evs_metabox' ), 15 );
			add_action( 'admin_notices', array( $this, 'wf_admin_notice' ), 15 );

			if ( isset( $_GET['page'] ) && 'wc-orders' == $_GET['page'] ) {
				add_action( 'admin_init', array( $this, 'wf_usps_orders_bulk_action' ) ); //to handle post id for bulk actions     
			}
				add_action( 'load-edit.php', array( $this, 'wf_usps_orders_bulk_action' ) ); //to handle post id for bulk actions     
				add_action( 'admin_notices', array( $this, 'bulk_label_admin_notices' ) );
		}

		if ( isset( $_GET['wf_usps_generate_packages'] ) ) {
		//	$wf_usps_generate_packages =  $_GET['wf_usps_generate_packages'];
			add_action( 'init', array( $this, 'wf_usps_generate_packages' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_generate_packages'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_generate_packages' ), 15 );
		} elseif ( isset( $_GET['wf_usps_getlabel'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_getlabel' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_getlabel'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_getlabel' ), 15 );
		} elseif ( isset( $_GET['wf_usps_reset_labels'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_reset_labels' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_reset_labels'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_reset_labels' ), 15 );
		} elseif ( isset( $_GET['wf_usps_printlabel'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_printlabel' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_printlabel'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_printlabel' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_print_CIImage'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_print_CIImage' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_print_CIImagePage4'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_print_CIImagePage4' ), 15 );
		} elseif ( isset( $_GET['wf_usps_fill_tracking_ids'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_fill_tracking_ids' ), 15 );
		} elseif ( isset( $_GET['wf_usps_evs_cancelshipment'] ) ) {
			add_action( 'init', array( $this, 'wf_usps_evs_cancelshipment' ), 15 );
		}

		global $post;

		if ( isset( $_POST['tracking_nonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tracking_nonce'] ) ), 'usps_tracking_nonce' ) ) {
			return;
		}
		$post_id = isset( $_POST['post_ID'] ) && ! empty( $_POST['post_ID'] ) ? sanitize_text_field( wp_unslash( $_POST['post_ID'] ) ) : ( isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '' );
		
		$order_data      = wc_get_order( $post_id );


		if ( isset( $_POST['elex_usps_track'] ) && ! empty( $_POST['elex_usps_track'] ) ) {
			
			if ( isset( $post_id ) ) {

				$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' , true );
				if ( ! ( $usps_label_details_array ) ) {
					$usps_label_details_array = array();
				}
				$usps_live_tracking_ids = explode( ',', sanitize_text_field( wp_unslash( $_POST['elex_usps_track'] ) ) );
				foreach ( $usps_live_tracking_ids as $key => $value ) {
					$usps_label_details_array[ $value ] = array( 'ShipmentId' => $value );
				}
		


				$order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );
				$order_data->save();
				
			}
		} elseif ( isset( $_POST['delete'] ) ) {

    // Make sure you have an order ID in context (from request or loop)
    $order_id = isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0;

    // Get order object
    $order_data = wc_get_order( $order_id );

    if ( $order_data && is_a( $order_data, 'WC_Order' ) ) {

        $usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );

        if ( isset( $usps_label_details_array[ $_POST['delete'] ] ) ) {
            unset( $usps_label_details_array[ $_POST['delete'] ] );

            $order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );
            $order_data->save();
        }

    } else {
        error_log("USPS Plugin: Invalid order ID in delete request: " . $order_id);
    }
}

		

		$this->flat_rate_boxes = include  'data-wf-flat-rate-boxes.php' ;
		/** 
		 * Fire a filter hook for flate rate boxes
		 *
		 * @since 2002
		 * @param $flat_rate_boxes
		 */
		$this->flat_rate_boxes = apply_filters( 'usps_flat_rate_boxes', $this->flat_rate_boxes );
	
	}


	public  function wf_usps_evs_generate_packages() {

		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		
		$post_id = isset( $_GET['wf_usps_evs_generate_packages'] ) ? base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_generate_packages'] ) ) ) : '';
		$order   = $this->wf_load_order( $post_id );
		
		if ( ! $order ) {
			return;
		}

		$order_data = wc_get_order( $post_id );
		$package             = $this->wf_evs_create_package( $order );
		$usps_packing_method = isset( $this->settings['packing_method'] ) ? $this->settings['packing_method'] : 'per_item';

		$package_data_array = $this->wf_get_package_data_array( $package, $usps_packing_method );
		$order_data->update_meta_data( '_wf_usps_evs_stored_packages', $package_data_array );
		$order_data->save();
		wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit' ) );
		exit;
	}

	public function wf_usps_generate_packages() {

		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}

		$post_id = isset( $_GET['wf_usps_generate_packages'] ) ? base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_generate_packages'] ) ) ) : '';

		$order = $this->wf_load_order( $post_id );
		if ( ! $order ) {
			return;
		}

		$order_data = wc_get_order( $post_id );
		$package             = $this->wf_create_package( $order );
		$usps_packing_method = isset( $this->settings['packing_method'] ) ? $this->settings['packing_method'] : 'per_item';


		$stored_packages          = $order_data->get_meta( '_wf_usps_evs_stored_packages', true );

		$package_data_array = $this->wf_get_package_data_array( $package, $usps_packing_method );
		$order_data->update_meta_data( '_wf_usps_stored_packages', $package_data_array );
		$order_data->save();
		wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit' ) );
		exit;
	}

	public function wf_get_package_data_array( $package, $packing_method ) {

		if ( ! class_exists( 'WF_Shipping_USPS' ) ) {
			include_once 'class-wf-shipping-usps.php';
		}
		$this->dimension_unit               = strtolower( get_option( 'woocommerce_dimension_unit' ) );
		$this->weight_unit                  = strtolower( get_option( 'woocommerce_weight_unit' ) );
		$package_data_array = array();     
		/** 
		 * Fire a filter hook for shipping package
		 *
		 * @since 2002
		 * @param $package
		 */  
		$package            = apply_filters( 'elex_custom_shipping_packages', $package );

		if ( isset( $package['contents'] ) ) {
			
				$wfsusps  = new WF_Shipping_USPS();
				$requests = $wfsusps->get_package_requests( $package, $packing_method, 'label' ); 
				$id = [];
			if ( $requests ) {
				foreach ( $requests as $key => $request ) {
					$package_data           = array();
					// $ids = isset($request['package_info']['items']) && ? array_push( array_keys($request['package_info']['items']) ) : '';
					if ( isset( $request['package_info']['items'] ) ) {
						$id = array_keys( $request['package_info']['items'] );
					}

					if ( count( $request['package_info'] ) !== 0 ) {
						
						$package_data['Weight'] = $request['package_info']['dimension']['weight'];
						$package_data['Length'] = $request['package_info']['dimension']['length'];
						$package_data['Width']  = $request['package_info']['dimension']['width'];
						$package_data['Height'] = $request['package_info']['dimension']['height'];
						$package_data['PackageInfo'] = $request['package_info'] ? $request['package_info'] : array();
						$package_data_array[]        = $package_data;

					} else {
						foreach ( $package['contents'] as $item_id => $values ) {
							$unpacked_items = array();

							if ( ! in_array( $item_id, $id ) ) {
									$wfsusps  = new WF_Shipping_USPS();

								$values['data'] = $wfsusps->wf_load_product( $values['data'] );

								$item_data = wc_get_product( $item_id );
								if ( $item_data ) {
									// Front-end price call doesn't need this data
									$var_id = '';
									if ( version_compare( WC()->version, '2.7.0', '<' ) ) {
										$var_id  = $item_data->variation_id;
										$item_id = ! empty( $var_id ) ? $var_id : $item_data->id;
									} else {
										$item_id = $item_data->get_id();
									}

									$unpacked_items[ $item_id ] = array(
										'product_name' => $item_data->get_title(),
										'qty'          => 1,
									);
									if ( $var_id ) {
										$unpacked_items[ $item_id ]['variation_text'] = $wfsusps->wf_get_variation_data_from_variation_id( $item_data->variation_id );
									}
								}
										
									$package_info = array(
										'pack_id'  => $item_data->get_title(),
										'items'     => $unpacked_items,
										'dimension' => array(
											'length' => $values['data']->length,
											'width'  => $values['data']->width,
											'height' => $values['data']->height,
											'weight' => $values['data']->weight,
										),
										'units'     => array(
											'dimension' => $this->dimension_unit,
											'weight'    => $this->weight_unit,
										),
									);


									$package_data['Weight'] = $values['data']->weight;
									$package_data['Length'] = $values['data']->length;
									$package_data['Width']  = $values['data']->width;
									$package_data['Height'] = $values['data']->height;
									$package_data['PackageInfo'] = $package_info;
									$package_data_array[]        = $package_data;
									array_push( $id, $item_id );
								
							}                       
						}                   
					}               
				}
			}
		} else {
			foreach ( $package as $item ) {
				$wfsusps  = new WF_Shipping_USPS();
				$requests = $wfsusps->get_package_requests( $item, $packing_method, 'label' );        
				if ( $requests ) {
					foreach ( $requests as $key => $request ) {
						$package_data           = array();
						$package_data['Weight'] = $request['package_info']['dimension']['weight'];
						$package_data['Length'] = $request['package_info']['dimension']['length'];
						$package_data['Width']  = $request['package_info']['dimension']['width'];
						$package_data['Height'] = $request['package_info']['dimension']['height'];
						// $package_data[ 'Size' ]          = $request['package_info']['dimension']['weight'];
						$package_data['PackageInfo'] = $request['package_info'] ? $request['package_info'] : array();
						// Compatibility with ELEX Multivendor Addon.
						if ( isset( $item['seller_id'] ) && ! empty( $item['seller_id'] ) ) {
							$package_data['seller_id'] = $item['seller_id'];
						}                        
						$package_data_array[] = $package_data;
					}
				}
			}
		}       
		return $package_data_array;
	}

	public function wf_usps_orders_bulk_action() {
		$action        = isset( $_REQUEST['action'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ) : '';
		if ( '' == $action ) {
			return;
		}
		$this->debug   = false;
		$orders = array();
		
		$orders = isset( $_REQUEST['post'] ) ? map_deep( wp_unslash( $_REQUEST['post'] ) , 'sanitize_text_field' ) : ( isset( $_REQUEST['order'] ) ? map_deep( wp_unslash( $_REQUEST['order'] ) , 'sanitize_text_field' ) : '' );

		if ( isset( $_REQUEST['id'] ) ) {
			$orders = map_deep( wp_unslash( $_REQUEST['id'] ) , 'sanitize_text_field' );
		}
		if ( empty( $orders ) ) {
			return;
		}

		if ( 'create_shipment_usps' == $action ) {
			$label_exist_for = '';
			$post_ids        = [];
			if ( isset( $orders ) ) {
				for ( $index = 0;$index < count( $orders );$index++ ) {
					$post_id = $orders[ $index ];
					array_push( $post_ids, $post_id );
					$order_data = wc_get_order( $post_id );

					$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
					
					if ( ! empty( $usps_label_details_array ) ) {
						$label_exist_for .= $post_id . ', ';
					} else {
						$this->bulk_label = true;
						$this->wf_evs_create_shipment( $post_id );
					}               
				}           
			}

			$this->bulk_label = false;
			if ( isset( $_REQUEST['post'] ) ) {
				$url = admin_url( 'edit.php?post_type=shop_order' );
			} else {
				$url = admin_url( 'admin.php?page=wc-orders' );

			}

			$sendback = add_query_arg(
				array(
					'bulk_label'    => 1,
					'ids'           => join( ',', $post_ids ),
					'already_exist' => rtrim( $label_exist_for, ', ' ),
				),
				$url
			);

			wp_redirect( $sendback );
			exit();
		}
	}

	public function bulk_label_admin_notices() {
		
		global $post_type, $pagenow;
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		// $nonce = isset( $_POST['nounce_verify'] ) ? sanitize_text_field( wp_unslash( $_POST['nounce_verify'] ) ) : '';
		// $verify = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nounce_verify'] ) ), 'form_data' );

		if ( ( ( 'edit.php' == $pagenow && 'shop_order' == $post_type ) || ( 'wc-orders' == $page ) ) && isset( $_REQUEST['bulk_label'] ) ) {
		
			if ( isset( $_REQUEST['ids'] ) ) {
			$order_ids       = explode( ',', sanitize_text_field( wp_unslash( $_REQUEST['ids'] ) ) );
			$faild_ids_str   = '';
			$success_ids_str = '';
				if ( isset( $_REQUEST['already_exist'] ) ) {
					$already_exist_arr = explode( ',', sanitize_text_field( wp_unslash( $_REQUEST['already_exist'] ) ) );

				}
				foreach ( $order_ids as $key => $id ) {
					$order_data = wc_get_order( $id );
					
					$usps_shipment = $order_data->get_meta( 'usps_evs_label_details_array', true );
					if ( empty( $usps_shipment ) ) {
						$faild_ids_str .= $id . ', ';
					} elseif ( ! in_array( $id, $already_exist_arr ) ) {
						$success_ids_str .= $id . ', ';
					}
				}

			$faild_ids_str   = rtrim( $faild_ids_str, ', ' );
			$success_ids_str = rtrim( $success_ids_str, ', ' );
			$allowed         = array(
				'a'  => array(
					'title' => array(),
				),
				'br' => array(),
				
			);

			$no_default_print_label_service = get_option( 'no_default_print_label_service' );
			$wf_usps_label_settings_url     = get_site_url() . '/wp-admin/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps';
				if ( 'yes' == $no_default_print_label_service ) {
					echo '<div class="error"><p>' . wp_kses( 'No default service selected. Please select a default service to print the label in the <a href="' . $wf_usps_label_settings_url . '">settings</a>', 'wf-usps-woocommerce-shipping', $allowed ) . '</p></div>';
					update_option( 'no_default_print_label_service', 'no' );
				}

				if ( '' != $faild_ids_str ) {
					echo '<div class="error"><p>' . esc_html( 'Create shipment is failed for following order(s) ' . $faild_ids_str, 'wf-usps-woocommerce-shipping' ) . '</p></div>';
				}

				if ( '' != $success_ids_str ) {
					echo '<div class="updated"><p>' . esc_html( 'Successfully created shipment for following order(s) ' . $success_ids_str, 'wf-usps-woocommerce-shipping' ) . '</p></div>';
				}

				if ( isset( $_REQUEST['already_exist'] ) && '' != $_REQUEST['already_exist'] ) {
					echo '<div class="notice notice-success"><p>' . esc_html( 'Shipment already exist for following order(s) ' . sanitize_text_field( wp_unslash( $_REQUEST['already_exist'] ) ), 'wf-usps-woocommerce-shipping' ) . '</p></div>';
				}
			}
		}
	}

	public function wf_admin_notice() {
		global $pagenow;
		global $post;

		//Global variable can not be overriden so assign the post variable to new variable.
		$post_data = $post;
		
	
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( sanitize_text_field( wp_unslash( $_GET['id'] ) ) );
		}

		if ( ! isset( $_GET['wfuspsmsg'] ) && empty( $_GET['wfuspsmsg'] ) ) {
			return;
		}
		$wfuspsmsg = sanitize_text_field( wp_unslash( $_GET['wfuspsmsg'] ) );
		$order_data = wc_get_order( $post_data->ID );

		switch ( $wfuspsmsg ) {

			case '0':
				echo '<div class="error"><p>USPS: Sorry, Unable to proceed.</p></div>';
				break;
			case '1':
			case '2':
				$wfuspsmsg = $order_data->get_meta( 'wfuspsmsg', true );
				//echo '<div class="error"><p>' . esc_attr( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				echo '<div class="error"><p>' . wp_kses_post( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				break;
			case '3':
				$wfuspsmsg = $order_data->get_meta( 'wfuspsmsg', true );
				//echo '<div class="updated"><p>' . esc_attr( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				echo '<div class="updated"><p>' . wp_kses_post( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				break;
			case '4':
				echo '<div class="error"><p>USPS: Unable to track the shipment. Please cross check shipment id or try after some time.</p></div>';
				break;
			case '5':
				$wfuspsmsg = $order_data->get_meta( 'wfuspsmsg', true );
				//echo '<div class="updated"><p>' . esc_attr( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				echo '<div class="updated"><p>' . wp_kses_post( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				break;
			case '6':
				echo '<div class="updated"><p>USPS: Shipment tracking IDs are empty.</p></div>';
				break;
			case '7':
				echo '<div class="updated"><p>USPS: Labels are now ready for printing.</p></div>';
				break;
			case '8':
				echo '<div class="updated"><p>USPS: Unfortunately, unable to create labels this time.</p></div>';
				break;
			case '9':
				echo '<div class="updated"><p>USPS: All labels for this order is reset. You can re-create shipment now.</p></div>';
				break;
			case '10':
				echo '<div class="updated"><p>USPS: Shipment Label Tracking Numbers updated to Shipment Tracking Field.</p></div>';
				break;
			case '11':
				echo '<div class="error"><p>USPS: Sorry. International label printing for multiple packages are not supported currently.</p></div>';
				break;
			case '12':
				echo '<div class="error"><p>USPS: Unable to show tracking info. Please check the IDs and ensure those are properly formatted using comma.</p></div>';
				break;
			case '13':
				$wfuspsmsg = $order_data->get_meta( 'wfuspsmsg', true );
				//echo '<div class="error"><p>' . esc_attr( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				echo '<div class="error"><p>' . wp_kses_post( $wfuspsmsg ) . '</p></div>'; // Simplior Edit
				break;
			default:
				break;
		}
	}

	public function wf_shipping_usps_init() {
		// Load USPS Settings.
		$this->settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		// $settings_custom_services               = get_option('custom_services');
		// $this->custom_services = !empty($settings_custom_services)? $settings_custom_services: (($this->settings['services'] ) ? $this->settings['services'] : array());
		

		$this->disblePrintLabel                 = isset( $this->settings['disblePrintLabel'] ) ? $this->settings['disblePrintLabel'] : '';
		$this->defaultPrintInternationalService = isset( $this->settings['defaultPrintInternationalService'] ) ? $this->settings['defaultPrintInternationalService'] : 'ExpressMailIntl';
		$this->defaultPrintService              = isset( $this->settings['defaultPrintService'] ) ? $this->settings['defaultPrintService'] : 'PRIORITY';
		$this->weight_unit                      = 'LBS';
		$this->dim_unit                         = 'IN';
		$this->debug                            = isset( $this->settings['debug_mode'] ) && 'yes' == $this->settings['debug_mode'] ? true : false;
		$this->bulk_label                       = false;
		$this->dimension_unit                   = strtolower( get_option( 'woocommerce_dimension_unit' ) );
		$this->weight_unit                      = strtolower( get_option( 'woocommerce_weight_unit' ) );


		
		/* Shipments between US and US Territories, US ASSOCIATED STATES should be treated as domestic  */
		/*
		* US Territories
		* PUERTO RICO - PR, AMERICAN SOMOA - AS, U.S. VIRGIN ISLANDS - VI, GUAM - GU
		*/
		$this->us_territories_code = array( 'PR', 'AS', 'GU', 'VI' );

		/*
		* US ASSOCIATED STATES
		* MARSHALL ISLANDS - MH, NORTHERN MARIANA ISLANDS - MP, PALAU - PW, MICRONESIA, FED. STATES OF - FM
		*/
		$this->us_associated_states = array( 'MH', 'MP', 'PW', 'FM' );
	}


	public function debug( $message, $type = 'notice' ) {
		if ( $this->debug ) {
			echo  wp_kses_post( $message );
		}
	}

	public function wf_process_order_meta_fields_save( $post_id ) {
		global $wpdb, $woocommerce;

		if ( isset( $_POST['usps_shipment_ids'] ) ) {
			$order_data = wc_get_order( $post_id );

			$shipment_ids = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['usps_shipment_ids'] ) ) );
			$order_data->update_meta_data( 'usps_shipment_ids', $shipment_ids );
			$order_data->save();
		}
	}

	public function wf_add_usps_evs_metabox() {

		global $post;
		global $theorder;

		$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		if ( ! $post && '' === $id ) {
			return;
		}
		$post_data = $post;
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( $id );
		}
		if ( 'shop_order' !== $post_data->post_type ) {
			return;
		}

			$order = $this->wf_load_order( $post_data->ID );
		if ( ! $order ) {
		return;
		}

				$shipping_service_data = $this->wf_get_shipping_service_data( $order );
		if ( $shipping_service_data ) {
			if ( 'yes' != $this->disblePrintLabel ) {

				$screen = wc_get_container()->get( CustomOrdersTableController::class )->custom_orders_table_usage_is_enabled() ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';     
						
				add_meta_box( 'CyDUSPSevs_metabox', __( 'USPS Shipment Label ' , 'wf-usps-woocommerce-shipping' ), array( $this, 'wf_usps_evs_metabox_content' ), $screen, 'advanced', 'default' );
				add_meta_box( 'CyDUSPSevs_metabox_', __( 'USPS Shipment Tracking ' , 'wf-usps-woocommerce-shipping' ), array( $this, 'wf_usps_live_tracking' ), $screen, 'advanced', 'default' );
			}
		}
				
	}
	

	public function wf_get_trackv2_response( $shipment_ids, $usps_user_id, $usps_password ) {
		$tracking_api_uri = 'https://production.shippingapis.com/ShippingAPI.dll';
		$request          = $this->wf_trackv2_request( $tracking_api_uri, $shipment_ids, $usps_user_id, $usps_password );

		$response = wp_remote_post(
			$tracking_api_uri,
			array(
				'timeout'   => 70,
				'sslverify' => 0,
				'body'      => $request,
			)
		);

		return $response;
	}

	public function wf_trackv2_request( $tracking_api_uri, $shipment_ids, $usps_user_id, $usps_password ) {
		$xml_request  = '<?xml version="1.0" encoding="UTF-8" ?>';
		$xml_request .= '<TrackRequest USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';

		foreach ( $shipment_ids as $shipment_id ) {
			$xml_request .= '<TrackID ID="' . $shipment_id . '"></TrackID>';
		}

		$xml_request .= '</TrackRequest>';
		$request      = $tracking_api_uri . '&API=TrackV2&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request );

		return $request;
	}

	public function get_dimension_from_package( $package ) {

		$dimensions   = array(
			'Length'      => 0,
			'Width'       => 0,
			'Height'      => 0,
			'Weight'      => 0,
			'ItemsWeight' => 0,
		);
		$items_weight = 0;
		if ( ! is_array( $package ) ) { // Package is not valid
			return $dimensions;
		}
		if ( isset( $package['Length'] ) ) {
			$dimensions['Length'] = $package['Length'];
			$dimensions['Width']  = $package['Width'];
			$dimensions['Height'] = $package['Height'];
		}
		$dimensions['Weight'] = $package['Weight'];
		if ( isset( $package['PackageInfo'] ) && isset( $package['PackageInfo']['items'] ) && is_array( $package['PackageInfo']['items'] ) ) {
			foreach ( $package['PackageInfo']['items'] as $key => $item ) {
				$product_data  = wc_get_product( $key );
				if ( is_bool( $product_data ) ) {
					continue;
				}
				$item_qty      = isset( $item->qty ) ? $item->qty : ( isset( $item->quantity ) ? $item->quantity : 1 ) ;
				$items_weight += wc_get_weight( $product_data->get_weight(), 'lbs' ) * $item_qty;
			}
		}
		$dimensions['ItemsWeight'] = round( $items_weight, 3 );

		return $dimensions;

	}

	public function wf_usps_live_tracking() {
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		require_once 'class-elex-backend-api-request.php';

		$backend_request_object = new ELEX_Shipping_Backend_API_Request();

		if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
			$backend_request_object->elex_evs_live_tracking();
		} else {
			$backend_request_object->elex_auth_live_tracking();
		}
		
	}

	public function wf_usps_evs_metabox_content() {

		global $post;
		$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
		if ( ! $post && '' === $id ) {
			return;
		}

		if ( $post ) {
			$post_data = $post;
		}
		if ( isset( $_GET['id'] ) ) {
			$post_data = get_post( $id );
		}

		$shipmentId               = '';
		 include  'data-wf-get-service.php' ;
		$order_data = wc_get_order( $post_data->ID );
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' , true );
		$shipment_id  = isset( $usps_label_details_array['ShipmentId'] ) ? $usps_label_details_array['ShipmentId'] : '';
		$stored_labels = get_option( 'usps_evs_label_image', array() );
		$label = array_key_exists( $post_data->ID , $stored_labels );
		if ( $label ) {
			$usps_label_image = $stored_labels[ $post_data->ID ];
		}

		
		

		if ( empty( $usps_label_details_array ) ) {

			$stored_packages = $order_data->get_meta( '_wf_usps_evs_stored_packages', true );
			if ( empty( $stored_packages ) ) {
				echo '<strong>' . esc_attr_e( 'Auto generate packages.', 'wf-usps-woocommerce-shipping' ) . '</strong></br>';
			} else {
				$stored_packages = $order_data->get_meta( '_wf_usps_evs_stored_packages', true );

			
				$href_url               = admin_url( '/?wf_usps_evs_getlabel=' . base64_encode( $post_data->ID ) );
				$order                  = $this->wf_load_order( $post_data->ID );
				$shipping_method        = $order->get_shipping_method();

				$order_shipping_country = $order->shipping_country;
				$service_code = null;
				$package_extra = false;
				foreach ( $order->get_items( 'shipping' ) as $shipping ) {
						
					if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
						$service_id = ( empty( $service_id ) ) ? $shipping->get_meta( 'Service_ID' , true ) : false;
					} else {
						$service_id = ( empty( $service_id ) ) ? $shipping->get_meta( 'package_sku' , true ) : false;
						$package_extra = ( empty( $package_extra ) ) ? $shipping->get_meta( 'package_data', true ) : false;
					}
					
					
					$service_code = ( isset( $service_id ) && ( true !== $service_id ) ) ? $service_id : null;

				}

				if ( empty( $order_shipping_country ) ) {
					$order_shipping_country = 'US';
				}
				if ( 'US' != $order_shipping_country ) {
					if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
					$default_service_type = $this->wf_get_usps_evs_int_shipping_service_type( $shipping_method, $post_data->ID );
					} else {
						$default_service_type = $this->wf_get_usps_auth_int_shipping_service_type( $shipping_method, $post_data->ID );
					}               
				} else {
					
					if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
					$default_service_type = $this->wf_get_usps_evs_shipping_service_type( $shipping_method, $post_data->ID );
					} else {
						
						$default_service_type = $this->wf_get_usps_auth_shipping_service_type( $shipping_method, $post_data->ID );
					}
				}


				?>
				<strong style="float: left;">Select Preferred Service:</strong>
				<img class="help_tip" style="float:left;" data-tip="<?php esc_attr_e( 'Select a valid service for your shipment. To know details about the available services for required location/product contact USPS.', 'wf-usps-woocommerce-shipping' ); ?>" src="<?php echo esc_url( WC()->plugin_url() ); ?>/assets/images/help.png" height="16" width="16" />
				<br>
				<div class="elex-usps-package-table">
					<?php
					if ( ( 'US' != $order_shipping_country ) && ! in_array( $order_shipping_country, $this->us_territories_code ) && ! in_array( $order_shipping_country, $this->us_associated_states ) ) {
						$this->usps_evs_services = $this->usps_evs_int_services;
					}
					$count_package = 0;
					// Compatibility with ELEX Multivendor Addon.
					$this->elex_multi_vendor_usps_enable = isset( $this->settings['elex_multi_vendor_usps_enable'] ) ? $this->settings['elex_multi_vendor_usps_enable'] : false;
					if ( $this->elex_multi_vendor_usps_enable ) {
						$vendor_shipping_service = array();
						$line_items_shipping     = $order->get_items( 'shipping' );
						foreach ( $line_items_shipping as $item ) {
							$meta_data = $item->get_meta( 'seller_id' );
							if ( $meta_data ) {
								$vendor_shipping_service[ $meta_data ] = array(
									'seller_id'        => $meta_data,
									'shipping_service' => $item->get_name(),
								);
							}
						}
					}
					$package_index = 1;
					foreach ( $stored_packages as $stored_package_key => $stored_package ) {
						if ( isset( $vendor_shipping_service ) && isset( $stored_package['seller_id'] ) && isset( $vendor_shipping_service[ $stored_package['seller_id'] ] ) && isset( $vendor_shipping_service[ $stored_package['seller_id'] ]['shipping_service'] ) && ! empty( $vendor_shipping_service[ $stored_package['seller_id'] ]['shipping_service'] ) ) {
							$shipping_method = $vendor_shipping_service[ $stored_package['seller_id'] ]['shipping_service'];
						}
						echo '<div class="wf-shipment-usps-package-table-wrapper wf-shipment-usps-package-table-div " style="overflow-x: auto;">';
						echo '<table class="wf-shipment-usps-package-table" >';
						echo '<tr style="padding-top: 30px;padding-bottom:30px;">
                                            <th>Package</th>';
						if ( $this->elex_multi_vendor_usps_enable && isset( $stored_package['seller_id'] ) && ! empty( $stored_package['seller_id'] ) ) {
							echo '<th>Vendor</th>';
						}
						echo    '<th></th>
                                    <th>Service Name</th>
                                    <th>Container</th>
                                    <th>Weight(' . esc_attr( $this->weight_unit ) . ')</th>
                                    <th>Height(in)</th>
                                    <th>Width(in)</th>
                                    <th>Length(in)</th>
                                    <th>Actions</th>
                                </tr>';
						$all_dimensions           = array();

						echo '<tr class="row_' . esc_attr( $stored_package_key ) . '">';
						$allowed_html = array(
							'input' => array(
								'id' => array(),
								'class' => array(),
								'type' => array(),
								'value' => array(),
								'readonly' => array(),
							),
						); 
						$get_service = new WF_Get_Service_Data();
						if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
							if ( ( 'US' != $order_shipping_country ) && ! in_array( $order_shipping_country, $this->us_territories_code ) && ! in_array( $order_shipping_country, $this->us_associated_states ) ) {
							
								$service_value = $get_service->get_service_international( $service_code );
							} else {
	
								$service_value = $get_service->get_service_domestic( $service_code );
							}
						} else {
							$service_value = $get_service->get_services_auth( $service_code );
						}

						
						if ( null == $service_value ) {

								$service_code = $default_service_type;
								$service_value = $get_service->get_services_auth( $service_code );
							
						}
	


						if ( null !== $service_value ) {
							$service_name = '<input type="text" class="elex_usps_service" value="' . $service_value['service'] . '" id="usps_evs_manual_service" readonly />';

							$service_codes = '<input type="hidden" class="elex_usps_service_code" value="' . $service_code . '" id="usps_evs_manual_service_code" readonly/>';

							$container_name = '<input type="text" class="usps_evs_container_name" id="usps_evs_container_name" value="' . $service_value['container'] . '" readonly />';
							
						} else {
								$service_name = '<input type="text" class="elex_usps_service" value="' . $default_service_type . '" id="usps_evs_manual_service" readonly />';

								$service_codes = '<input type="hidden" class="elex_usps_service_code" value="' . $service_code . '" id="usps_evs_manual_service_code" readonly/>';
							if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
								$container_name = '<input type="text" class="usps_evs_container_name" id="usps_evs_container_name" value="VARIABLE" readonly />';
							} else {
								$container_name = '<input type="text" class="usps_evs_container_name" id="usps_evs_container_name" value="Single Piece" readonly />';
							}
						}

							$dimensions                            = $this->get_dimension_from_package( $stored_package );

							$all_dimensions[ $stored_package_key ] = $dimensions;
							$items_in_package                      = '';
							$count_items                           = 0;
							$package_string                        = '';
						if ( isset( $stored_package['PackageInfo']['items'] ) ) {
							foreach ( $stored_package['PackageInfo']['items'] as  $item ) {
								++$count_items;
								if ( is_array( $item ) ) {
									$items_in_package = $items_in_package . $count_items . '. ' . $item['product_name'] . ' x Qty ' . $item['qty'] . '<br>';
									$package_string   = $item['product_name'] . ' x Qty ' . $item['qty'];
								} else {
									if ( ! empty( $item ) ) {
										$product = wc_get_product( $item->id );
										$items_in_package = $items_in_package . $count_items . '. ' . $product->get_name() . ' x Qty ' . $item->quantity . '<br>';
									}                               
								}
							}
						}
						$count_package++;
						$url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/get_rates.png';
					   
						if ( isset( $this->settings['packing_method'] ) && 'weight_based' == $this->settings['packing_method'] || 'weight_based_improve' == $this->settings['packing_method'] ) {
							$package_string = ''; 
							?>
							
							<td><strong><?php echo  wp_kses_post( $items_in_package ); ?> : <img class="help_tip" style="float:none;" data-tip="<?php esc_html_e( 'Items:<br>' . $items_in_package , 'wf-usps-woocommerce-shipping' ); ?>" src="<?php echo esc_url( WC()->plugin_url() ); ?>/assets/images/help.png" height="16" width="16" /></strong></td>
							<?php 
							if ( $this->elex_multi_vendor_usps_enable && isset( $stored_package['seller_id'] ) && ! empty( $stored_package['seller_id'] ) ) {
								echo '<td align="center" style="padding-left: 5px;padding-right: 5px;"> <p>' . esc_html( get_user_by( 'id', $stored_package['seller_id'] )->first_name ) . ' </p> </td>';
							} 
							
							?>
							
							<td> <a class="elex_usps_preferred_services button help_tip" href="#" data-tip="<?php esc_attr_e( 'Show Available Services/Rates', 'wf-usps-woocommerce-shipping' ); ?>" style="float: right;overflow: hidden; display:flex; align-items:center;">
									<img  src="<?php echo  esc_url( $url ); ?> " style='height:16px'>
								</a>
							</td>
							<?php 
							$allowed_html = array(
								'input' => array(
									'id' => array(),
									'class' => array(),
									'type' => array(),
									'value' => array(),
									'readonly' => array(),
								),
							); 
					
							?>
							<td> <?php echo  wp_kses( $service_name, $allowed_html ); ?></td>
							<td> <?php echo  wp_kses( $container_name, $allowed_html ) . wp_kses( $service_codes, $allowed_html ); ?></td>
							<td><input type="text" id="usps_evs_manual_weight" class="usps_evs_manual_weight" name="usps_evs_manual_weight[]" value="<?php echo esc_attr( 'oz' == $this->weight_unit && 'weight_based' == $this->settings['packing_method'] ) ? esc_attr( round( wc_get_weight( $dimensions['Weight'], $this->weight_unit , 'lbs' ), 2 ) ) : esc_attr( $dimensions['Weight'] ); ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_height" class="usps_evs_manual_height" name="usps_evs_manual_height[]" value="<?php echo  ''; ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_width" class="usps_evs_manual_width" name="usps_evs_manual_width[]" value="<?php echo  ''; ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_length" class="usps_evs_manual_length" name="usps_evs_manual_length[]" size="3" value="<?php echo ''; ?>" /></td>
							<td><span class="dashicons dashicons-no-alt elex_usps_package_remove_row" style="color: red; cursor: pointer; font-size: 30px;" id="<?php echo esc_attr( $stored_package_key ); ?>"></span></td>
							<?php
							if ( false !== $package_extra && isset( $package_extra[ 'package_' . $package_index ]['extra_ids'] ) ) {                             
								$pack_extra = $package_extra[ 'package_' . $package_index ]['extra_ids'];
								?>
								<tr class="" id="">
								<td colspan="9" > 
									<div class='usps_evs_manual_extra_service'>
									<?php
									foreach ( $pack_extra as $key => $val ) {
										?>
									
										<div ><input type="checkbox" value="<?php echo esc_attr( $val ); ?>" checked><?php echo esc_attr( $this->usps_extra_service_value[ $val ] ) . ' (' . esc_attr( $val ) . ')'; ?></div>
									
									<?php
									}
									?>
									</div>
								</td>
								</tr>
								<?php
							}
							$package_index++;
							?>
						<?php
						} else { 
							if ( isset( $stored_package['PackageInfo']['items'] ) ) {
								$package_name = count( $stored_package['PackageInfo']['items'] ) == 1 ? esc_html( $package_string ) : $items_in_package ;
							} else {
								$package_name = 'Package: ' . $count_package;

							}
							?>
							<td>
								<strong><?php echo wp_kses_post( $package_name ); ?> :</strong>
								 <img class="help_tip" style="float:none;" data-tip="<?php esc_attr_e( 'Items:<br>' . $items_in_package , 'wf-usps-woocommerce-shipping' ); ?>" src="<?php echo esc_url( WC()->plugin_url() ); ?>/assets/images/help.png" height="16" width="16" />
								</td>
							<?php 
							if ( $this->elex_multi_vendor_usps_enable && isset( $stored_package['seller_id'] ) && ! empty( $stored_package['seller_id'] ) ) {
								echo '<td align="center" style="padding-left: 5px;padding-right: 5px;"> <p>' . esc_html( get_user_by( 'id', $stored_package['seller_id'] )->first_name ) . ' </p> </td>';
							} 
							?>
							<td> <a class="elex_usps_preferred_services button help_tip" href="#" data-tip="<?php esc_attr_e( 'Show Available Services/Rates', 'wf-usps-woocommerce-shipping' ); ?>" style="float: right; display:flex; align-items:center;">
									<img src="<?php echo  esc_url( $url ); ?> " style='height:14px;  '>
								</a>
							</td>
							<?php 
							$allowed_html = array(
								'input' => array(
									'id' => array(),
									'class' => array(),
									'type' => array(),
									'value' => array(),
									'readonly' => array(),
								),
							); 
							?>
							<td> <?php echo wp_kses( $service_name, $allowed_html ); ?> </td>
							<td> 
							<?php 
							echo  wp_kses( $container_name, $allowed_html ) .
							wp_kses( $service_codes, $allowed_html );
							?>
							 </td>
							<td><input type="text" id="usps_evs_manual_weight" class="usps_evs_manual_weight" name="usps_evs_manual_weight[]" value="<?php echo esc_attr( 'oz' == $this->weight_unit && 'weight_based' == $this->settings['packing_method'] ) ? esc_attr( round( wc_get_weight( $dimensions['Weight'], $this->weight_unit , 'lbs' ), 2 ) ) : esc_attr( $dimensions['Weight'] ); ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_height" class="usps_evs_manual_height" name="usps_evs_manual_height[]" value="<?php echo ! empty( $dimensions['Height'] ) ? esc_html_e( round( $dimensions['Height'], 2 ) ) : ''; ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_width" class="usps_evs_manual_width" name="usps_evs_manual_width[]" value="<?php echo ! empty( $dimensions['Width'] ) ? esc_html_e( round( $dimensions['Width'], 2 ) ) : ''; ?>" size="3" /></td>
							<td><input type="text" id="usps_evs_manual_length" class="usps_evs_manual_length" name="usps_evs_manual_length[]" size="3" value="<?php echo ! empty( $dimensions['Length'] ) ? esc_html_e( round( $dimensions['Length'], 2 ) ) : ''; ?>" /></td>
							<td><span class="dashicons dashicons-no-alt elex_usps_package_remove_row" style="color: red; cursor: pointer; font-size: 30px;" id="<?php echo esc_html_e( $stored_package_key ); ?>"></span></td>
							<?php
							if ( false !== $package_extra && isset( $package_extra[ 'package_' . $package_index ]['extra_ids'] ) ) {                             
								$pack_extra = $package_extra[ 'package_' . $package_index ]['extra_ids'];
								?>
								<tr class="" id="">
								<td colspan="9" > 
									<div class='usps_evs_manual_extra_service'>
									<?php
									foreach ( $pack_extra as $key => $val ) {
										?>
									
										<div ><input type="checkbox" value='<?php echo esc_attr( $val ); ?>' checked><?php echo esc_attr( $this->usps_extra_service_value[ $val ] ) . ' (' . esc_attr( $val ) . ')'; ?></div>
									
									<?php
									}
									?>
									</div>
								</td>
								</tr>
								<?php
							}
							$package_index++;
							?>
						<?php
						}

						echo '</tr>';

						?>

						</table>
						<div class="elex_usps_available_services" style="display: block; margin-bottom: 20px;">

						</div>
						</div>

						<?php
					}
					?>
					</div>
					<?php
						$order_shipping_country = $order->shipping_country;
					if ( empty( $order_shipping_country ) ) {
						$order_shipping_country = 'US';
					}
					if ( 'US' == $order_shipping_country || in_array( $order_shipping_country, $this->us_territories_code ) || in_array( $order_shipping_country, $this->us_associated_states ) ) {
						?>
								<span class="button button-default add-new-row" style="margin-top: 15px;"> Add New Package</span>
						<?php
					}
					?>
					<br>
					<br>
					<li style="clear: both; display: table;" class="wide"><a class="button button-primary tips evs_usps_create_shipment" href="<?php echo esc_html_e( $href_url ); ?>" data-tip="<?php esc_html_e( 'Create Shipment Label ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Create Shipment Label ', 'wf-usps-woocommerce-shipping' ); ?></a></li>
					<hr style="border-color:#0074a2">
					
					<script type="text/javascript">
						jQuery(".delete_usps").click(function() {
							var result = confirm("Want to delete?");
							if (result) {
								return true;
							}
						});
						jQuery(document).on('click', '.elex_usps_package_remove_row', function(e) {
							jQuery(this).closest("table").remove();
						});
						var stored_package_key = <?php echo  esc_html( $stored_package_key ); ?>;

						jQuery(".add-new-row").on('click', function(e) {
							stored_package_key++;
							var weight_unit = '<?php echo  esc_attr( $this->weight_unit ); ?>';
							var row = `<div class="wf-shipment-usps-package-table-wrapper" style="overflow-x: auto;">
											<table class="wf-shipment-usps-package-table" >
											<tr>
												<th>Package</th>
												<th></th>
												<th>Service Name</th>
												<th>Container</th>
												<th>Weight(` + weight_unit + `)</th>
												<th>Height(in)</th>
												<th>Width(in)</th>
												<th>Length(in)</th>
												<th>Actions</th>
											</tr>`;
							row += '<tr class="row_' + stored_package_key + '">';
							row += '<td>Package ' + stored_package_key + '</td>';
							row += `<td> <a class="elex_usps_preferred_services button help_tip" href="#" data-tip="<?php esc_attr_e( 'Show Available Services/Rates', 'wf-usps-woocommerce-shipping' ); ?>" style="float: right;overflow: hidden; display:flex; align-items:center;">
													<img  src="<?php echo  esc_url( $url ); ?> " style='height:16px'>
												</a>
											</td>`;
							row += '<td><?php echo wp_kses( $service_name, $allowed_html ); ?></td>';
							row += '<td><?php echo wp_kses( $container_name, $allowed_html ) . wp_kses( $service_codes, $allowed_html ); ?></td>';
							row += ' <td><input type="text" class="usps_evs_manual_weight" id="usps_evs_manual_weight" name="usps_evs_manual_weight[]" value="" size="3" /></td>';
							row += '<td><input type="text" class="usps_evs_manual_height" id="usps_evs_manual_height" name="usps_evs_manual_height[]" value="" size="3" /></td>';
							row += '<td><input type="text"  class="usps_evs_manual_width" id="usps_evs_manual_width" name="usps_evs_manual_width[]" value="" size="3" /></td>';
							row += '<td><input type="text" class="usps_evs_manual_length" id="usps_evs_manual_length" name="usps_evs_manual_length[]" size="3" value="" /></td>';
							row += '<td><span class="dashicons dashicons-no-alt elex_usps_package_remove_row" style="color: red; cursor: pointer; font-size: 30px;" id="' + stored_package_key + '"></span></td>';
							row += '</tr>';
							row += `</table>                                 
										<div class="elex_usps_available_services"  style="display: block; margin-bottom: 20px;">     
										</div>
										</div>`;
							jQuery(".elex-usps-package-table").append(row);
						});
						jQuery("a.evs_usps_create_shipment").on("click", function() {
						
							var manual_weight_arr = jQuery("input[id='usps_evs_manual_weight']").map(function() {
								return jQuery(this).val();
							}).get();
							
							var manual_weight = JSON.stringify(manual_weight_arr);
							
							var inputValues = jQuery('.usps_evs_manual_extra_service');
							var manual_extra_service=0;
							if(inputValues.length>0){
								var manual_extra_service_arr = {};
								inputValues.each(function(index, divElement) {
								var inputValues = jQuery(divElement).find("input:checkbox:checked").map(function() {
									return jQuery(this).val();
								});
								manual_extra_service_arr[index] = inputValues;
								});
								manual_extra_service=JSON.stringify(manual_extra_service_arr);
							}

							var manual_height_arr = jQuery("input[id='usps_evs_manual_height']").map(function() {
								return jQuery(this).val();
							}).get();
							var manual_height = JSON.stringify(manual_height_arr);

							var manual_width_arr = jQuery("input[id='usps_evs_manual_width']").map(function() {
								return jQuery(this).val();
							}).get();
							var manual_width = JSON.stringify(manual_width_arr);

							var manual_length_arr = jQuery("input[id='usps_evs_manual_length']").map(function() {
								return jQuery(this).val();
							}).get();
							var manual_length = JSON.stringify(manual_length_arr);

							var manual_service_arr = jQuery("input[id='usps_evs_manual_service']").map(function() {
								return jQuery(this).val();
							}).get();
							var manual_service = JSON.stringify(manual_service_arr);

							var manual_service_code_arr=jQuery("input[id='usps_evs_manual_service_code']").map(function(){
								return jQuery(this).val();
							}).get();
							var manual_service_code=JSON.stringify(manual_service_code_arr);

							var manual_container_arr = jQuery("input[id='usps_evs_container_name']").map(function() {
								return jQuery(this).val();
							}).get();
							var manual_container_arr = JSON.stringify(manual_container_arr);
							
							var xa_data_send_with_url_usps = '&weight=' + manual_weight +
								'&length=' + manual_length +
								'&width=' + manual_width +
								'&height=' + manual_height +
								'&container=' + manual_container_arr +
								'&service_code='+ manual_service_code +
								'&extra_service_code='+manual_extra_service+
								'&wf_evs_usps_acting_service=' + manual_service;
							var xa_encoded_data_usps = encodeURI(xa_data_send_with_url_usps);
							location.href = this.href + xa_encoded_data_usps;
							return false;
						});
						jQuery(document).on('click', ".elex_usps_preferred_services", function(e) {
							e.preventDefault();
							var id = jQuery(this).closest('tr').attr('class');
							id = id.split("_")[1];
							var stored_packages = <?php echo json_encode( $stored_packages ); ?>;
							var stored_package = stored_packages[id];
							var order_id = <?php echo json_encode( $order->get_id() ); ?>;
							var currentRow = jQuery(this).closest("tr");
							var parent_div = jQuery(this).closest('div');
							var rates_loader_img_html = `<img src=" <?php echo  esc_url( untrailingslashit( plugins_url() ) ) . '/usps-woocommerce-shipping/resources/images/load.gif'; ?>"  align="center" style=" display:block;margin-left:auto;margin-right:auto;width:30%;" id="rates_loader_img" class="rates_loader_img">`;
							jQuery(parent_div).children('.elex_usps_available_services').html(rates_loader_img_html);
							var usps_evs_manual_weight = jQuery(currentRow).find('.usps_evs_manual_weight').val();
							var usps_evs_manual_height = jQuery(currentRow).find('.usps_evs_manual_height').val();
							var usps_evs_manual_width = jQuery(currentRow).find('.usps_evs_manual_width').val();
							var usps_evs_manual_length = jQuery(currentRow).find('.usps_evs_manual_length').val();
							var inputValues = jQuery('.usps_evs_manual_extra_service');
							var manual_extra_service=0;
							if(inputValues.length>0){
								var manual_extra_service_arr = {};
								inputValues.each(function(index, divElement) {
								var inputValues = jQuery(divElement).find("input:checkbox:checked").map(function() {
									return jQuery(this).val();
								});
								manual_extra_service_arr[index] = inputValues;
								});
								manual_extra_service=JSON.stringify(manual_extra_service_arr);
							}
							const data = JSON.parse(manual_extra_service);
							const nestedObject = data["0"];
							const values = [];
							if (nestedObject && typeof nestedObject === 'object'){
								delete nestedObject.prevObject;
							delete nestedObject.length;

							
							for (let i = 0; i < Object.keys(nestedObject).length; i++) {
								if (nestedObject.hasOwnProperty(i.toString())) {
									values.push(nestedObject[i]);
								}
							}
							}
							
							jQuery.ajax({
								type: 'post',
								url: ajaxurl,
								data: {
									action: 'wf_elex_usps_get_preferred_services',
									usps_evs_manual_weight: usps_evs_manual_weight,
									usps_evs_manual_height: usps_evs_manual_height,
									usps_evs_manual_width: usps_evs_manual_width,
									usps_evs_manual_length: usps_evs_manual_length,
									usps_evs_manual_extra_service:values,
									stored_package: stored_package,
									order_id: order_id,
								},
								success: function(response) {

									response = JSON.parse(response);
									if (response.status == 'failed') {
										alert(response.message);
										jQuery(parent_div).children('.elex_usps_available_services').html('');
									} else if (response.status == 'success') {
										var data = response.shipping_services;

										var usps_service_table_html = `  <span id="elex_usps_available_services_table_title" style="font-weight:bold;">Available Service/Rates:</span>
																				<span class="arrow-down-usps-elex dashicons dashicons-arrow-down" style="display: none;"></span>
																				<span class="arrow-up-usps-elex dashicons dashicons-arrow-up" style="display: inline-block;"></span>
																				<div class="elex-usps-shipment-package-div" >
																				<table  class="wf-usps-preffered-service-table" style="margin-top: 20px; width: 100%;">
																					<tbody>`;
										jQuery.each(data, function(index, value) {
											var code = <?php echo json_encode( $service_code ); ?>;
											let enable = code == value.code ? 'checked ' :'';
											
											usps_service_table_html += `<tr>
																				<tr style="padding:10px;">
																					<td></td>
																				</tr>
																				<td>
																					<input code="`+value.code+`" type="radio"` + enable + `name="service_radio_button_usps_elex" class="service_radio_button_usps_elex"  style="align:right"  data-service-type="` + value.service_type + `" data-container="` + value.container +`" data-service-code="`+value.code+`" >
																				</td>
																				<td>
																					<input type="hidden" class="data" />
																				</td>
																				<td>
																					<small>` + value.name + `</small>
																				</td>
																				<td style="text-align:center">
																					<small> $` + value.cost.toFixed(2) + `</small>
																				</td>
																			</tr>`;
										});
										usps_service_table_html += `</tbody>
																		</table>
																		</div>`;
										jQuery(parent_div).children('.elex_usps_available_services').html(usps_service_table_html);
									}
								},
								error: function(jqXHR, textStatus, errorThrown) {
								
								}
							});
						});
						jQuery(document).on('click', '.arrow-up-usps-elex', function() {
							jQuery(this).siblings('div').slideUp("slow");
							jQuery(this).hide();
							jQuery(this).siblings('.arrow-down-usps-elex').show();
						});
						jQuery(document).on('click', '.arrow-down-usps-elex', function() {
							jQuery(this).hide();
							jQuery(this).siblings('.arrow-up-usps-elex').show();
							jQuery(this).siblings('div').slideDown("slow");
						});
						jQuery(document).on('click', '.service_radio_button_usps_elex', function() {
							var service_code = jQuery(this).data("service-code");
							var service_id = jQuery(this).val();
							var service_type=jQuery(this).data("service-type");
							var service_container=jQuery(this).data("container");
							
							var parent_div = jQuery(this).closest('.wf-shipment-usps-package-table-wrapper');
							jQuery(parent_div).find('.elex_usps_service_code').val(service_code);
							jQuery(parent_div).find('.elex_usps_service').val(service_type);
							jQuery(parent_div).find('.usps_evs_container_name').val(service_container);


							
							var id = jQuery(parent_div).find('.elex_usps_service').closest('tr').attr('class');
							id = id.split("_")[1];

								jQuery('.row_' + id).find('#usps_evs_manual_weight').prop('disabled', true);
								jQuery('.row_' + id).find('#usps_evs_manual_height').prop('disabled', true);
								jQuery('.row_' + id).find('#usps_evs_manual_length').prop('disabled', true);
								jQuery('.row_' + id).find('#usps_evs_manual_width').prop('disabled', true);
							}

						);
					</script>

				<?php
			}
			?>
		<a class="button button-primary tips usps_generate_packages" href="<?php echo  esc_url( admin_url( '/?wf_usps_evs_generate_packages=' . base64_encode( $post_data->ID ) ) ); ?>" data-tip="<?php esc_html_e( 'Generate Packages', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Generate Packages', 'wf-usps-woocommerce-shipping' ); ?></a>
		<hr style="border-color:#0074a2">
		<script type="text/javascript">
			jQuery("a.usps_generate_packages").on("click", function() {
				location.href = this.href;
			});
		</script>

		<?php
		} else {
			$order_data      = wc_get_order( $post_data->ID );
			
			$stored_packages = $order_data->get_meta( '_wf_usps_evs_stored_packages', true );
			$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array' , true );
			$key             = 0;
			
			

			foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
				if ( ! isset( $usps_label_details['package_info'] ) ) {
					continue;
				}
				$key++;
				if ( ! is_array( $usps_label_details['ShipmentId'] ) && ! isset( $usps_label_details['ShipmentId'] ) ) {
					continue;
				}
				$download_url = admin_url( '/?wf_usps_evs_printlabel=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
				$cancel_url   = admin_url( '/?wf_usps_evs_cancelshipment=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
				
				?>
				
			<strong><?php esc_attr_e( 'Tracking No: ', 'wf-usps-woocommerce-shipping' ); ?></strong><a href="https://tools.usps.com/go/TrackConfirmAction.action?tRef=fullpage&tLc=1&text28777=&tLabels=<?php echo esc_html_e( $shipment_id ); ?>" target="_blank"><?php echo esc_attr( $usps_label_details['ShipmentId'] ); ?></a>
			<th>
				<?php $url = untrailingslashit( plugins_url() ) . '/usps-woocommerce-shipping/resources/images/usps_tracking.jpg'; ?>


			</th><br />
			<?php
			
				if ( isset( $usps_label_details['package_info'] ) && is_array( $usps_label_details['package_info'] ) && ! empty( $usps_label_details['package_info'] ) ) {
					$package_info = $usps_label_details['package_info'];

					$pack_items   = isset( $package_info['items'] ) ? $package_info['items'] : array();
			
					?>
				</br><strong><?php ( 'Package Info' ); ?></strong>
				<hr>
				<?php if ( isset( $package_info['pack_id'] ) ) { ?>
					<?php printf( esc_html( 'Box Name: %s', 'wf-usps-woocommerce-shipping' ), esc_html( $package_info['pack_id'] ) ); ?></br>
				<?php 
					} else { 
						$product_data = array();
						$quantity = 1;
						foreach ( $pack_items as $val ) {
							if ( is_array( $val ) ) {
								array_push(
									$product_data ,
									array(
										'name' => $val['product_name'], 
										'qty' => $val['qty'],
									) 
								);
							}                       
						}
						for ( $i = 0;$i < count( $product_data );$i++ ) {
							printf( esc_html( 'Product Info: %s', 'wf-usps-woocommerce-shipping' ), esc_html( $product_data[ $i ]['name'] . ' , Qty:' . $product_data[ $i ]['qty'] ) );
							?>
						</br>
						<?php 
						} 
					} 
					?>
				<?php 
				
					printf( esc_html( 'Dimension: %1$s X %2$s X %3$s %4$s', 'wf-usps-woocommerce-shipping' ), esc_html( $package_info['dimension']['length'] ), esc_html( $package_info['dimension']['width'] ), esc_html( $package_info['dimension']['height'] ), esc_html( $package_info['units']['dimension'] ) );       

					
					?>
				</br>
				<?php
					if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
						printf( esc_html( 'Weight: %1$s %2$s', 'wf-usps-woocommerce-shipping' ), esc_html( ceil( $package_info['dimension']['weight'] ) ), esc_html( $package_info['units']['weight'] ) );
					} else {
						if ( 'lbs' === $this->weight_unit ) {
							printf( esc_html( 'Weight: %1$s %2$s', 'wf-usps-woocommerce-shipping' ), esc_html( ceil( $package_info['dimension']['weight'] ) ), 'lbs' );
					
						} else {
							printf( esc_html( 'Weight: %1$s %2$s', 'wf-usps-woocommerce-shipping' ), esc_html( ceil( wc_get_weight( $package_info['dimension']['weight'], $this->weight_unit , 'lbs' ) ) ), esc_html( $this->weight_unit ) ); 
						}
					}
					
					?>
				<?php
					if ( 'per_item' !== $this->settings['packing_method'] ) {
						if ( isset( $pack_items ) && is_array( $pack_items ) && count( $pack_items ) ) {
							?>
						</br><strong><?php __( 'Items' ); ?></strong>
						<?php 
						$allowed_html = array(
							'img' => array(),
							'br'  => array(),
							
						); 
							foreach ( $pack_items as $pack_item ) {

								if ( ! is_array( $pack_item ) ) {
									$pack_item_obj_node = $pack_item->obj;
									$pack_item_data     = $pack_item_obj_node->get_data();
									$product_name       = $pack_item->get_name();
									$product_name = isset( $product_name ) ? $product_name . '<img class="help_tip" style="float:none;" data-tip="' . $product_name . '" src="' . WC()->plugin_url() . '/assets/images/help.png" height="16" width="16" />' : '';
									printf( esc_html( 'Product: %1$s Qty: %2$s  ', 'wf-usps-woocommerce-shipping' ), wp_kses( $product_name, $allowed_html ) , esc_html( $pack_item->quantity ) ); 


								} else {
								
								printf( esc_html( 'Product: %1$s Qty: %2$s  ', 'wf-usps-woocommerce-shipping' ), esc_html( $pack_item['product_name'] ), esc_html( $pack_item['qty'] ) ); 
								}
							}
							?>
							<br>
			<?php
						}
					}
				}


				?>
			<?php 
				if ( ! isset( $usps_label_details['ApiName'] ) ) {
					return;
				}
				if ( ( 'eVSGXGGetLabel' == $usps_label_details['ApiName'] || 'eVSGXGGetLabelCertify' == $usps_label_details['ApiName'] ) && isset( $usps_label_details['barcode_data'] ) && ! empty( $usps_label_details['barcode_data'] ) ) { 
					$window_print = '"window.print()"';
					$barcode      = $usps_label_details['barcode_data'];
					$label        = "
                    <script type='text/javascript'>    
                        function PrintBarcodeDiv() {    
                        var divToBarcodePrint = document.getElementById('divToBarcodePrint');
                        var popupWin = window.open('', '_blank', 'height=75%');
                        popupWin.document.open();
                        popupWin.document.write('<html><body onload=$window_print>' + divToBarcodePrint.innerHTML + '</html>');
                            popupWin.document.close();
                                }
                    </script>
                    <div  id='divToBarcodePrint' style='display: none;'> 
                        <div class='container' style='width: 6in; height: 4in; position: relative;'>
                            <div class='gxg_logo' style='float:left;'>
                            <img style='height: 10%' src='https://mark.trademarkia.com/logo-images/united-states-postal-service/global-express-guaranteed-77338849.jpg' alt='Global Express Guaranteed'>
                            </div>
                            <div class='barcode' style='position: absolute; bottom: 0; width: 100%;'>
                                <img src='data:image/png;base64, $barcode' alt='' />
                            </div>
                        </div>
                    </div>";
					echo esc_attr( $label );
			
					if ( isset( $usps_label_details['CIImage'] ) && ! empty( $usps_label_details['CIImage'] ) ) {
						$download_CIImage_url = admin_url( '/?wf_usps_evs_print_CIImage=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
						?>
							<a class="button button-primary tips" href="<?php echo esc_html_e( $download_CIImage_url ); ?>" data-tip="<?php esc_html_e( 'Download CI Image ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Download CI Image', 'wf-usps-woocommerce-shipping' ); ?></a>
						<?php 
					}
					if ( isset( $usps_label_details['CIImagePage4'] ) && ! empty( $usps_label_details['CIImagePage4'] ) ) {
						$download_CIImagePage4_url = admin_url( '/?wf_usps_evs_print_CIImagePage4=' . base64_encode( $post_data->ID . '|' . $shipment_id ) );
						?>
							<a class="button button-primary tips" href="<?php echo esc_html_e( $download_CIImagePage4_url ); ?>" data-tip="<?php esc_html_e( 'Download CI Image Page2 ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Download CI Image Page2 ', 'wf-usps-woocommerce-shipping' ); ?></a>
						<?php } ?>                     
						
						 <a class="button button-primary tips" href="<?php echo esc_html_e( $download_url ); ?>" data-tip="<?php esc_html_e( 'Download Barcode PNG ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Download Barcode PNG', 'wf-usps-woocommerce-shipping' ); ?></a>
					  <a class="button button-primary tips" href="#" onclick="PrintBarcodeDiv();" data-tip="<?php esc_html_e( 'Print Barcode ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Print Barcode ', 'wf-usps-woocommerce-shipping' ); ?></a>
					 
				 <?php } else { ?>
					
				<a class="button button-primary tips" href="<?php echo  esc_url( $download_url ); ?>" data-tip="<?php esc_html_e( 'Print Label ', 'wf-usps-woocommerce-shipping' ); ?>"><?php esc_html_e( 'Print Label ', 'wf-usps-woocommerce-shipping' ); ?></a>
		   <?php } ?>
		   
			<a class="button tips" href="#" data-tip="<?php esc_html_e( 'Your shipment will be cancelled.', 'wf-usps-woocommerce-shipping' ); ?>" onclick="window.location.href=confirm('This is an irreversible action. Generated labels will become invalid. Are you sure you want to continue?')?'<?php echo esc_html_e( $cancel_url ); ?>':'#';"><?php esc_html_e( 'Cancel Shipment ', 'wf-usps-woocommerce-shipping' ); ?></a>
			<hr style="border-color:#0074a2">
		<?php
			}

			
				
			?>
			
		<?php
			

			$href_url               = admin_url( '/?wf_usps_evs_getlabel=' . base64_encode( $post_data->ID ) );
			$order                  = $this->wf_load_order( $post_data->ID );
			$shipping_method        = $order->get_shipping_method();
			$order_shipping_country = $order->shipping_country;
			if ( empty( $order_shipping_country ) ) {
				$order_shipping_country = 'US';
			}
			if ( 'US' != $order_shipping_country ) {
				if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
				$default_service_type = $this->wf_get_usps_evs_int_shipping_service_type( $shipping_method, $post_data->ID );
				} else {
					$default_service_type = $this->wf_get_usps_auth_int_shipping_service_type( $shipping_method, $post_data->ID );
				}           
			} else {
				if ( isset( $this->settings['api_mode'] ) && 'old_api' == $this->settings['api_mode'] ) {
				$default_service_type = $this->wf_get_usps_evs_shipping_service_type( $shipping_method, $post_data->ID );
				} else {
					$default_service_type = $this->wf_get_usps_auth_shipping_service_type( $shipping_method, $post_data->ID );
				}
			}
		}
	}

	public function wf_get_usps_auth_int_shipping_service_type( $shipping_method, $order_id = '' ) {
		$usps_settings            = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_defaultPrintService = isset( $usps_settings['authDefaultPrintInternationalService'] ) ? ( $usps_settings['authDefaultPrintInternationalService'] ) : 'None';
		$wf_usps_acting_service   = '';
		if ( '' != $order_id ) {
			$order_data = wc_get_order( $order_id );
			$wf_usps_acting_service = $order_data->get_meta( 'wf_evs_usps_acting_service', true );
		}
		if ( '' != $wf_usps_acting_service ) {
			$shipping_method = $wf_usps_acting_service;
		}
		if ( 'IEXX0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority Mail Express' ) ) {
			return 'IEXX0XXXX';
		} elseif ( 'IPXX0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority Mail International' ) ) {
			return 'IPXX0XXXX';
		} else if ( 'IFXP0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'First Class Mail' ) ) {
			return 'IFXP0XXXX';
		} else {
			return 'IEXX0XXXX';
		}
	}

	public function wf_get_usps_auth_shipping_service_type( $shipping_method, $order_id = '' ) {
		$usps_settings            = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_defaultPrintService = isset( $usps_settings['authDefaultPrintService'] ) ? $usps_settings['authDefaultPrintService'] : 'None';
		$wf_usps_acting_service   = '';
		$shipping_method          = strtoupper( $shipping_method );

		if ( 'DEXX0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority Mail Express' ) ) {
			$service_type = 'DEXX0XXXX';
		} elseif ( 'DPXX0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority' ) ) {
			$service_type = 'DPXX0XXXX';
		} elseif ( 'DUXP0XXXX' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'USPS Ground Advantage' ) ) {
			$service_type = 'DUXP0XXXX';
		} elseif ( 'DMXX0XXX5' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Media' ) ) {
			$service_type = 'DMXX0XXX5';
		} elseif ( 'DLXX0XXX5' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Library' ) ) {
			$service_type = 'DLXX0XXX5';
		} else {
			// TODO: Improve by presenting combo box.
			$service_type = 'DPXX0XXXX';
		}
		return $service_type;
	}

	public function wf_usps_fill_tracking_ids() {
		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		if ( isset( $_GET['wf_usps_fill_tracking_ids'] ) ) {
			$query_string = explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_fill_tracking_ids'] ) ) ) );
			$post_id      = $query_string[0];
		}
		
		$shipment_id_cs           = '';
		$order_data = wc_get_order( $post_id );

		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );

		foreach ( $usps_label_details_array as $shipment_id => $usps_label_details ) {
			$shipment_id_cs .= $shipment_id . ',';
		}

		$shipment_id_cs = rtrim( $shipment_id_cs, ',' );
		try {
			$admin_notice = WfTrackingUtil::update_tracking_data( $post_id, $shipment_id_cs, 'united-states-postal-service-usps', 'wf_usps_shipment_source', 'wf_usps_shipment_result' );
		} catch ( Exception $e ) {
			$admin_notice = '';
			// Do nothing.
		}
		// Shipment Tracking 
		if ( '' != $admin_notice ) {
			$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
			if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
				WF_Tracking_Admin_Usps::display_admin_notification_message( $post_id, $admin_notice );
			} else {
				WF_Tracking_Auth_Admin_Usps::display_admin_notification_message( $post_id, $admin_notice );
			}
		}
		wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wf_usps_track_shipment=' . $shipment_id_cs ) );

		exit;
	}
	public function wf_usps_evs_printlabel() {
		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}

		$query_string             = isset( $_GET['wf_usps_evs_printlabel'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_printlabel'] ) ) ) ) : '';
		$post_id                  = $query_string[0];
		$shipment_id              = $query_string[1];
		$order_data = wc_get_order( $post_id );

		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		$stored_labels = get_option( 'usps_evs_label_image', array() );
		$usps_label_image = array_key_exists( $shipment_id , $stored_labels );
		if ( $usps_label_image ) {
			$label = $stored_labels[ $shipment_id ];
		}

		$acting_service     = $order_data->get_meta( 'wf_evs_usps_acting_service', true );
		$usps_label_details = $usps_label_details_array[ $shipment_id ];
		if ( 'eVSGXGGetLabel' == $usps_label_details['ApiName'] ) {
			header( 'Content-Type: image/tif' );
				header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-CIImage-' . $post_id . '-' . $shipment_id . '.png"' );
			
			$binary_label = base64_decode( sanitize_text_field( wp_unslash( $usps_label_details['barcode_data'] ) ) );

			print( esc_attr( $binary_label ) );
			exit;
		}

		if ( empty( $usps_label_details_array ) && ! defined( 'HPOS' ) ) {
			$wfuspsmsg = 0;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}

		
		if ( empty( $usps_label_details ) && ! defined( 'HPOS' ) ) {
			$wfuspsmsg = 0;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}

		if ( ! isset( $usps_label_details['LabelImage'] ) && ! defined( 'HPOS' ) || ! isset( $usps_label_details['LabelType'] ) ) {
			$wfuspsmsg = 0;
			wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
			exit;
		}

		if ( 'TIF' == $usps_label_details['LabelType'] || 'TIFF' == $usps_label_details['LabelType'] ) {
			header( 'Content-Type: image/tif' );
			header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-' . $post_id . '-' . $shipment_id . '.tif"' );
		} else {
			header( 'Content-Type: application/pdf' );
			header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-' . $post_id . '-' . $shipment_id . '.pdf"' );
		}

		$binary_label = defined( 'HPOS' ) ? base64_decode( $label['LabelImage'] ) : base64_decode( sanitize_text_field( wp_unslash( $usps_label_details['LabelImage'] ) ) );
		//$binary_label = base64_decode( sanitize_text_field( wp_unslash( $usps_label_details['LabelImage'] ) ) );
		print filter_var( $binary_label );
		exit;
	}
	public function wf_usps_evs_print_CIImage() {
		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		if ( isset( $_GET['wf_usps_evs_print_CIImage'] ) ) {
			$query_string = explode( '|', base64_decode( esc_html_e( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_print_CIImage'] ) ) ) ) );
			$post_id      = $query_string[0];
			$shipment_id  = $query_string[1];
		}
		$order_data = isset( $post_id ) ? wc_get_order( $post_id ) : '';


	
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );
		$usps_label_details       = $usps_label_details_array[ $shipment_id ];
		if ( 'eVSGXGGetLabel' == $usps_label_details['ApiName'] ) {
			if ( isset( $usps_label_details['CIImage'] ) && ! empty( $usps_label_details['CIImage'] ) ) {
				if ( 'TIF' == $usps_label_details['LabelType'] || 'TIFF' == $usps_label_details['LabelType'] ) {
					header( 'Content-Type: image/tif' );
					header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-CIImage-' . esc_attr( $post_id ) . '-' . esc_attr( $shipment_id ) . '.tif"' );
				} else {
					header( 'Content-Type: application/pdf' );
					header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-CIImage-' . esc_attr( $post_id ) . '-' . esc_attr( $shipment_id ) . '.pdf"' );
				}
				$CIImage = base64_decode( sanitize_text_field( wp_unslash( $usps_label_details['CIImage'] ) ) );
				print esc_attr( $CIImage );
			   
			}
		}
		exit;
	}
	public function wf_usps_evs_print_CIImagePage4() {
		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		if ( isset( $_GET['wf_usps_evs_print_CIImagePage4'] ) ) {
			$query_string = explode( '|', base64_decode( esc_html_e( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_print_CIImagePage4'] ) ) ) ) );
			$post_id      = $query_string[0];
			$shipment_id  = $query_string[1];
		}
		$order_data = isset( $post_id ) ? wc_get_order( $post_id ) : '';

		
		$usps_label_details_array = $order_data->get_meta( 'usps_evs_label_details_array', true );

		
		$usps_label_details = $usps_label_details_array[ $shipment_id ];
		if ( 'eVSGXGGetLabel' == $usps_label_details['ApiName'] ) {

			if ( isset( $usps_label_details['CIImagePage4'] ) && ! empty( $usps_label_details['CIImagePage4'] ) ) {
				if ( 'TIF' == $usps_label_details['LabelType'] || 'TIFF' == $usps_label_details['LabelType'] ) {
					header( 'Content-Type: image/tif' );
					header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-CIImagePage2-' . $post_id . '-' . $shipment_id . '.tif"' );
				} else {
					header( 'Content-Type: application/pdf' );
					header( 'Content-disposition: attachment; filename="USPS-ShippingLabel-CIImagePage2-' . $post_id . '-' . $shipment_id . '.pdf"' );
				}
				$CIImagePage4 = base64_decode( sanitize_text_field( wp_unslash( $usps_label_details['CIImagePage4'] ) ) );
				print esc_attr( $CIImagePage4 );
			}
		}
		exit;
	}

	public function wf_usps_evs_reset_labels() {
		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		if ( isset( $_GET['wf_usps_evs_reset_labels'] ) ) {
			$query_string = explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_reset_labels'] ) ) ) );
			$post_id      = $query_string[0];
			$order_data = wc_get_order( $post_id );
		}
		
		$usps_label_details_array = '';
		$client_side_reset        = false;

		$order_data->update_meta_data( 'usps_evs_label_details_array', $usps_label_details_array );
		$order_data->update_meta_data( 'wf_evs_usps_acting_service', '' );
		$order_data->save();

		$wfuspsmsg = 9;
		wp_redirect( admin_url( '/post.php?post=' . $post_id . '&action=edit&wfuspsmsg=' . $wfuspsmsg ) );
		exit;
	}
	public function wf_usps_evs_cancelshipment() {


		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		require_once 'class-elex-backend-api-request.php';

		$backend_request_object = new ELEX_Shipping_Backend_API_Request();

		if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
			$backend_request_object->elex_evs_cancel_shipment();
		} else {
			$backend_request_object->elex_auth_cancel_shipment();
		}

		
	}

	public function wf_usps_evs_getlabel() {
		

		if ( ! $this->wf_user_check() ) {
			echo "You don't have admin privileges to view this page.";
			exit;
		}
		
		if ( session_status() === PHP_SESSION_NONE ) {
			session_start();
		}

		
		$query_string = isset( $_GET['wf_usps_evs_getlabel'] ) ? explode( '|', base64_decode( sanitize_text_field( wp_unslash( $_GET['wf_usps_evs_getlabel'] ) ) ) ) : '';
		$post_id      = $query_string[0];
		if ( isset( $_SESSION['wf_usps_evs_processed'] ) && true === $_SESSION['wf_usps_evs_processed'] ) {
			unset( $_SESSION['wf_usps_evs_processed'] );
			wp_redirect( admin_url( 'admin.php?page=wc-orders&action=edit&id=' . $post_id ) );
			exit();
		}
		$this->wf_evs_create_shipment( $post_id );

			$_SESSION['wf_usps_evs_processed'] = true;

		exit();
	}

	/**
	 *  function to provide default shipment service if any elex usps service is not selected 
	 *  while creating the order
	 */
	public function provide_default_usps_service( $service_type, $default_print_label_service ) {
		$shipping_service_to_print_label = '';

		if ( 'international' == $service_type ) {
			foreach ( $this->usps_evs_int_services as $usps_service_key => $usps_service_value ) {
				if ( strpos( $usps_service_key, $default_print_label_service ) >= 0 ) {
					$shipping_service_to_print_label = $usps_service_key;
				}
			}
		} elseif ( 'domestic' == $service_type ) {
			foreach ( $this->usps_evs_services as $usps_service_key => $usps_service_value ) {
				if ( strpos( $usps_service_key, $default_print_label_service ) >= 0 ) {
					$shipping_service_to_print_label = $usps_service_key;
				}
			}
		}

		return $shipping_service_to_print_label;
	}

	/**
	 * function provide shipment packages based on the user selected packing type
	 * @param WC_Order, shipping_service_selected
	 * @return shipment_packages
	 */
	public function generate_evs_shipping_requests( $order, $shipping_service_to_print_label ) {
	
		$default_print_label_service = '';
		$order_id                    = $order->get_order_number();

		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		if ( empty( $shipping_service_to_print_label ) ) {
			$default_print_label_service = $this->settings['defaultPrintService'];
			if ( 'None' == $default_print_label_service ) {
				update_option( 'no_default_print_label_service', 'yes' );
				return;
			} else {
				if ( 'US' == $order_shipping_country ) {
					$shipping_service_to_print_label = $this->provide_default_usps_service( 'domestic', $default_print_label_service );
				} else {
					$shipping_service_to_print_label = $this->provide_default_usps_service( 'international', $default_print_label_service );
				}
			}
		}
	
		$order_data = wc_get_order( $order_id );

		$order_data->update_meta_data( 'wf_evs_usps_acting_service', (string) $shipping_service_to_print_label );
		$order_data->save();
		if ( 'US' == $order_shipping_country ) {
			$requests = $this->wf_evs_request( $order );
		} else {
			if ( in_array( $order_shipping_country, $this->us_territories_code ) || in_array( $order_shipping_country, $this->us_associated_states ) ) {
				$requests = $this->wf_evs_request( $order );
			} else {
				$requests = $this->wf_evsexpressmailintl_request( $order );
			}
		}
		return $requests;
	}

	/**
	 * function to create shipment and generate label for provided order id
	 * @param $order_id
	 */
	public function wf_evs_create_shipment( $post_id ) {
		// Load USPS Settings.
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
;

		require_once 'class-elex-backend-api-request.php';

		$backend_request_object = new ELEX_Shipping_Backend_API_Request();

		if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
			$backend_request_object->elex_evs_create_shipment( $post_id );
		} else {
			$backend_request_object->elex_auth_create_shipment( $post_id );
		}
		
	}

	public function wf_create_gxg_label( $barcode ) {
		$window_print = '"window.print()"';
		$label        = "
         <script type='text/javascript'>     
            function PrintDiv() {    
               var divToPrint = document.getElementById('divToPrint');
               var popupWin = window.open('', '_blank', 'height=75%');
               popupWin.document.open();
               popupWin.document.write('<html><body onload=$window_print>' + divToPrint.innerHTML + '</html>');
                popupWin.document.close();
                    }
         </script>
        <div  id='divToPrint'> 
            <div class='container' style='width: 6in; height: 4in; position: relative;'>
                <div class='gxg_logo' style='float:left;'>
                <img style='height: 10%' src='https://mark.trademarkia.com/logo-images/united-states-postal-service/global-express-guaranteed-77338849.jpg' alt='Global Express Guaranteed'>
                </div>
                <div class='barcode' style='position: absolute; bottom: 0; width: 100%;'>
                    <img src='data:image/png;base64, $barcode' alt='' />
                </div>
            </div>
        </div>
        <br>
        <br>
        <div>
          <input type='button' value='Print' onclick='PrintDiv();' />
        </div>"; //".ABSPATH."wp-content/usps-woocommerce-shipping/resources/images/global-express-guaranteed.png
		return base64_encode( $label );
	}

	protected function wf_redirect( $url ) {
		if ( ! $this->debug && ! $this->bulk_label ) {
			wp_redirect( $url );
			exit;
		}
		return false;
	}

	public function get_api_name( $request ) {
		$parts = parse_url( $request );

		if ( isset( $parts['path'] ) ) {
			parse_str( $parts['path'], $query );
		}

		if ( isset( $query['API'] ) ) {
			return $query['API'];
		} else {
			return '';
		}
	}

	public function wf_GXG_DPID( $country, $city, $postalCode, $stg, $state = null ) {
		$gxg_api_uri = 'https://' . $stg . 'production.shippingapis.com/ShippingAPI.dll';

		$requests     = array();
		$xml_request  = '<GXGGetDeliveryPointRequest USERID="570CYDTE1766" PASSWORD="592PG80EY428">';
		$xml_request .= "<Country>$country</Country>";
		$xml_request .= "<DestinationCity>$city</DestinationCity>";
		$xml_request .= "<PostalCode>$postalCode</PostalCode>";
		$xml_request .= '<POBoxFlag>N</POBoxFlag>';
		$xml_request .= '<GiftFlag>N</GiftFlag>';
		$xml_request .= '</GXGGetDeliveryPointRequest>';
		$xml_request  = htmlspecialchars_decode( $xml_request );

		$requests[] = array( 'request_data' => htmlspecialchars_decode( $gxg_api_uri . '&API=GXGGetDeliveryPoint&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ) ) );
		foreach ( $requests as $request_arr ) {
			$request  = $request_arr['request_data'];
			$response = wp_remote_post(
				$gxg_api_uri,
				array(
					'timeout'   => 70,
					'sslverify' => 0,
					'body'      => $request,
				)
			);
			$xml      = simplexml_load_string( $response['body'] );
			$this->debug( 'GXGGetDeliveryPoint Request: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;"><xmp>' . print_r( $request, true ) . '</xmp></pre>' );
			$this->debug( 'GXGGetDeliveryPoint Response: <pre class="debug_info" style="background:#EEE;border:1px solid #DDD;padding:5px;">' . htmlspecialchars( print_r( $response, true ), ENT_IGNORE ) . '</pre>' );
			foreach ( $xml->City as $cityXML ) {
				$city_name_arr = explode( ', ', $cityXML->CityName );
				$city          = strtoupper( $city );
				$response_city = strtoupper( $city_name_arr[0] );
				if ( $response_city == $city && $cityXML->PostalCode == $postalCode ) {
					return (string) $cityXML->DestinationPoint;
				}
			}
		}
	}

	public function intl_service_name_change( $service_type ) {
		switch ( $service_type ) {

			case 'PRIORITY EXPRESS INTERNATIONAL':
				return 'ExpressMailIntl';
				break;
			case 'PRIORITY INTERNATIONAL':
				return 'PriorityMailIntl';
				break;
			case 'FIRST CLASS MAIL':
				return 'FirstClassMailIntl';
				break;
			default:
				return null;
				break;
										
		}
	}

	public function wf_evsexpressmailintl_request( $order ) {
		// Load USPS Settings.
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$test_mode              = '';
		$stg                    = '';
		$my_flat_rate_boxes     = include  'data-wf-flat-rate-boxes.php' ;
		$order_items            = $order->get_items();
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		// The printing of the shipping label using e-VS is not certified for our plug-in integration. So, we are redirecting all live mode
		// API calls to the test staging mode APIs. This will be revoked after obtaining the certification.
		if ( 'enable_certify' == $usps_settings['test_mode'] ) {
			$test_mode = 'Certify';
			$stg       = 'stg-';
		} elseif ( 'enable_no_certify' == $usps_settings['test_mode'] ) {
			$stg = 'stg-';
		}

		$usps_api_uri = 'https://' . $stg . 'secure.shippingapis.com/ShippingAPI.dll';
		
		$gross_weight        = 0;
		$shipping_first_name = $order->shipping_first_name;
		$shipping_last_name  = $order->shipping_last_name;
		$shipping_company    = $order->shipping_company;
		$shipping_address_1  = $order->shipping_address_1;
		$shipping_address_2  = $order->shipping_address_2;
		$shipping_city       = $order->shipping_city;
		$shipping_postcode   = $order->shipping_postcode;
		$shipping_country    = $order_shipping_country;
		$shipping_state      = $order->shipping_state;
		$billing_email       = $order->billing_email;
		$billing_phone       = $order->billing_phone;

		//$shipping_country_name    = isset( WC()->countries->countries[$order_shipping_country ] ) ? WC()->countries->countries[ $order->shipping_country ] : $order->shipping_country;
		if ( ! class_exists( 'WF_Shipping_USPS' ) ) {
			include_once 'class-wf-shipping-usps.php';
		}

		$wfsusps                     = new WF_Shipping_USPS();
		$shipping_country_name       = $wfsusps->get_country_name( $order_shipping_country );
		$usps_user_id                = ! empty( $usps_settings['user_id'] ) ? $usps_settings['user_id'] : '570CYDTE1766';
		$usps_password                = ! empty( $usps_settings['password'] ) ? $usps_settings['password'] : '#cwCWRaJ2HH@';

		$usps_origin                 = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
	
		$usps_disblePrintLabel       = isset( $usps_settings['disblePrintLabel'] ) ? $usps_settings['disblePrintLabel'] : '';
		$usps_defaultPrintService    = isset( $usps_settings['defaultPrintService'] ) ? $usps_settings['defaultPrintService'] : 'None';
		$usps_printLabelSize         = isset( $usps_settings['printLabelSize'] ) ? $usps_settings['printLabelSize'] : 'Default';
		$usps_printLabelType         = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';
		$usps_senderName             = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
		$usps_senderCompanyName      = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
		$usps_senderAddressLine1     = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
		$usps_senderAddressLine2     = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
		$usps_senderCity             = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
		$usps_senderState            = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
		$usps_senderEmail            = isset( $usps_settings['senderEmail'] ) ? $usps_settings['senderEmail'] : '';
		$usps_senderPhone            = isset( $usps_settings['senderPhone'] ) ? $usps_settings['senderPhone'] : '';
		$usps_packing_method         = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';
		$usps_hold_for_manifest      = isset( $usps_settings['hold_for_manifest'] ) ? $usps_settings['hold_for_manifest'] : 'N';

		$sendername_parts     = explode( ' ', $usps_senderName );
		$sender_lastname      = array_pop( $sendername_parts );
		$sender_firstname     = implode( ' ', $sendername_parts );
		$shipmentErrorMessage = '';
		$request_type         = '';
		// This api call is for international (outside US) shipping.
		if ( 'US' == $order_shipping_country ) {
			return false;
		}

		
		$package_data_array = $this->wf_get_package_data( $order );
		$package_data_array = $this->manual_packages( $package_data_array );    // Override by posted values (dimensions and weight)
		if ( empty( $package_data_array ) ) {
			return false;
		}
		$requests = array();
		$index    = 0;
		foreach ( $package_data_array as $package_data ) {
			$service_type = '';
			$request_type = '';
			
			
			if ( isset( $_GET['wf_evs_usps_acting_service'] ) ) {
				$service_manual = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) ) );
				$service = isset( $service_manual[ $index ] ) ? $service_manual[ $index ] : '';

				$service_type = $this->intl_service_name_change( $service );
				$request_type = $service_type;
			} else {
				// bulk labe printing
				$service_type = $order->get_shipping_method();
				$service_type = explode( '&', $service_type );
				foreach ( $this->usps_evs_int_services as $key => $value ) {
					if ( isset( $service_type[ $index ] ) && $service_type[ $index ] == $value ) {
						$request_type = $key;
						$service_type = $request_type;
					}
				}                
			}
			
			$index++;
			if ( empty( $request_type ) ) {
				$request_type = $this->defaultPrintInternationalService;
				$service_type = $request_type;
			}  
	
			if ( 'GXGGetLabel' == $service_type ) {
				$shipping_address_1 = $order->shipping_address_1;
				$shipping_address_2 = $order->shipping_address_2;
			}
			/** Compatibility with Multivendor Addon.
			 * fire a filter hook for shipping user id
			 * 
			 * @since 2002
			*/
			$usps_user_id = apply_filters( 'elex_usps_shipping_user_id', $usps_user_id, $package_data );           
			
			if ( isset( $package_data['origin'] ) && ! empty( $package_data['origin'] ) ) {
				$usps_origin             = isset( $package_data['origin']['postcode'] ) ? $package_data['origin']['postcode'] : '';            
				$usps_senderName         = isset( $package_data['origin']['first_name'] ) ? $package_data['origin']['first_name'] : '';
				$usps_senderCompanyName  = isset( $package_data['origin']['company'] ) ? $package_data['origin']['company'] : '';
				$usps_senderAddressLine1 = isset( $package_data['origin']['address_1'] ) ? $package_data['origin']['address_1'] : '';
				$usps_senderAddressLine2 = isset( $package_data['origin']['address_2'] ) ? $package_data['origin']['address_2'] : '';
				$usps_senderCity         = isset( $package_data['origin']['city'] ) ? $package_data['origin']['city'] : '';
				$usps_senderState        = isset( $package_data['origin']['state'] ) ? $package_data['origin']['state'] : '';
				$usps_senderEmail        = isset( $package_data['origin']['email'] ) ? $package_data['origin']['email'] : '';
				$usps_senderPhone        = isset( $package_data['origin']['phone'] ) ? $package_data['origin']['phone'] : '';
			}

			$package_data['Length'] = ! empty( $package_data['Length'] ) ? (string) $package_data['Length'] : 0;
			$package_data['Width']  = ! empty( $package_data['Width'] ) ? (string) $package_data['Width'] : 0;
			$package_data['Height'] = ! empty( $package_data['Height'] ) ? (string) $package_data['Height'] : 0;

			$count_package = null;
			if ( isset( $_GET['wf_evs_usps_acting_service'] ) ) {
				$service = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) ) );
				$count_package = count( $service );
			}

			
				$gross_weight = 0;
			if ( 'GXGGetLabel' == $request_type ) {
					
				$DPID                = $this->wf_GXG_DPID( $shipping_country_name, $shipping_city, $shipping_postcode, $stg, $shipping_state );                  
				$xml_request         = '<eVS' . $request_type . $test_mode . 'Request USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
				$xml_request        .= '<Option /><Revision>2</Revision>'; 
				if ( 'Compact' == $usps_printLabelSize ) {
					$xml_request .= '<ImageParameters>';
					$xml_request .= '<ImageParameter>' . '4BY6LABEL' . '</ImageParameter>';
					$xml_request .= '</ImageParameters>';
				} else {
					$xml_request .= '<ImageParameters />';
				}
				$xml_request        .= '<FromFirstName>' . $sender_firstname . '</FromFirstName>';
				$xml_request        .= '<FromMiddleInitial>' . '' . '</FromMiddleInitial>';
				$xml_request        .= '<FromLastName>' . $sender_lastname . '</FromLastName>';
				$xml_request        .= '<FromFirm />';
				$xml_request        .= '<FromAddress1>' . $usps_senderAddressLine1 . '</FromAddress1>';
				$xml_request        .= '<FromAddress2>' . $usps_senderAddressLine2 . '</FromAddress2>';
				$xml_request        .= '<FromCity>' . $usps_senderCity . '</FromCity>';
				$xml_request        .= '<FromState>' . $usps_senderState . '</FromState>';
				$xml_request        .= '<FromZIP5>' . $usps_origin . '</FromZIP5>';
				$xml_request        .= '<FromZIP4/>';
				$xml_request        .= '<FromPhone>' . $usps_senderPhone . '</FromPhone>';
				$xml_request        .= '<ToFirstName>' . $shipping_first_name . '</ToFirstName>';
				$xml_request        .= '<ToLastName>' . $shipping_last_name . '</ToLastName>';
				$xml_request        .= '<ToFirm></ToFirm>';
				$xml_request        .= '<ToAddress1>' . $shipping_address_1 . '</ToAddress1>';
				$xml_request        .= '<ToAddress2>' . $shipping_address_2 . '</ToAddress2>';
				$xml_request        .= '<ToAddress3></ToAddress3>';
				$xml_request        .= '<ToPostalCode>' . $shipping_postcode . '</ToPostalCode>';
				$xml_request        .= '<ToPhone>' . $billing_phone . '</ToPhone>';
				$xml_request        .= '<ToDPID>' . $DPID . '</ToDPID>'; //hardcoded
				$xml_request        .= '<Container>PACKAGE</Container>';
				$xml_request        .= '<ContentType>DOCUMENTS</ContentType>'; //hardcoded
				$xml_request        .= '<ShippingContents>';
				$package_total_value = 0;

				if ( isset( $package_data['Items'] ) ) {
						
					$item_quantity_map = $package_data['Items'];
					foreach ( $item_quantity_map as $item_id => $quantity ) {
							
						if ( 'per_item' == $usps_packing_method ) {
							$quantity = 1;
						}
						$product_data         = wc_get_product( $item_id );
						$item_description     = $product_data->post->post_excerpt ? $product_data->post->post_excerpt : $product_data->post->post_title;
							
						$item_price           = $product_data->get_price();
						$package_total_value += ( $item_price * $quantity );
						if ( 'lbs' === $this->weight_unit ) {
							$item_weight_lbs      = $product_data->get_weight();

						} else {
							$item_weight_lbs      = wc_get_weight( $product_data->get_weight(), 'lbs' );

						}
						if ( 'oz' === $this->weight_unit ) {
							$item_net_ounces     = $product_data->get_weight();
						} else {
							$item_net_ounces      = wc_get_weight( $product_data->get_weight(), 'oz' );

						}
						// $item_net_ounces      = wc_get_weight( $product_data->get_weight(), 'oz' );
						$gross_weight         = $gross_weight + $item_net_ounces;
						$product_parent_id    = $product_data->get_parent_id();
						if ( $product_parent_id ) {
							$parent_product_data = wc_get_product( $product_parent_id );
							$hst                    = $parent_product_data->get_meta( '_elex_usps_hs_code', true );
							$country_of_manufacture = $parent_product_data->get_meta( '_elex_usps_manufacture_country', true );
							$commodity              = $parent_product_data->get_meta( '_elex_usps_commodity', true );
						} else {

							$hst                    = $product_data->get_meta( '_elex_usps_hs_code', true );
							$country_of_manufacture = $product_data->get_meta( '_elex_usps_manufacture_country', true );
							$commodity              = $product_data->get_meta( '_elex_usps_commodity', true );
						}
						$xml_request .= '<ItemDetail>';
						$xml_request .= '<Description><![CDATA[' . ( 'GXGGetLabel' == $service_type ) ? substr( $item_description, 0, 34 ) : $item_description . ']]></Description>';
						$xml_request .= '<Commodity>' . $commodity . '</Commodity>';
						$xml_request .= '<Restriction>';
						$xml_request .= '<FootnoteNumber>196</FootnoteNumber>'; //hardcoded
						$xml_request .= '<Response>y</Response>'; //hardcoded
						$xml_request .= '</Restriction>';
						$xml_request .= '<Quantity>' . $quantity . '</Quantity>';
						$xml_request .= '<UnitValue>' . ( $item_price * $quantity ) . '</UnitValue>';
						$xml_request .= '<NetPounds></NetPounds>';
						$xml_request .= '<NetOunces>' . round( $item_net_ounces ) . '</NetOunces>';
						$xml_request .= '<HSTariffNumber>' . $hst . '</HSTariffNumber>';
						$xml_request .= '<CountryOfOrigin>' . $country_of_manufacture . '</CountryOfOrigin>';
						$xml_request .= '</ItemDetail>';
					}
				} else {
					// TODO: All items will be part of show in case of API.
					$orderItems = $order->get_items();
					foreach ( $orderItems as $orderItem ) {
						$package_data_info       = $package_data['PackageInfo'];
						$package_data_info_items = $package_data_info['items'];
						foreach ( $package_data_info_items as $package_data_info_items_key => $package_data_info_item ) {
							if ( ( $orderItem['product_id'] == $package_data_info_items_key ) || ( $orderItem['variation_id'] == $package_data_info_items_key ) ) {

								$item_id = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
								if ( 'per_item' == $usps_packing_method ) {
									$quantity = 1;
								} else {
									$quantity = $orderItem['qty'];
								}
								$product_data         = wc_get_product( $item_id );
								$item_description     = $product_data->get_title();
								$item_description     = str_replace( '&', '', $item_description );
								$weight               = $package_data['WeightInOunces'];
								$item_price           = $product_data->get_price();
								$package_total_value += $item_price ;
								$item_weight_lbs      = wc_get_weight( $product_data->get_weight(), 'lbs' );

								$item_net_ounces   = ( $item_weight_lbs * $quantity * 16 );
								$product_parent_id = $product_data->get_parent_id();
								if ( $product_parent_id ) {

									$parent_product_data = wc_get_product( $product_parent_id );
									$hst                    = $parent_product_data->get_meta( '_elex_usps_hs_code', true );
									$country_of_manufacture = $parent_product_data->get_meta( '_elex_usps_manufacture_country', true );
									$commodity              = $parent_product_data->get_meta( '_elex_usps_commodity', true );
									
								} else {
									$hst                    = $product_data->get_meta( $item_id, '_elex_usps_hs_code', true );
									$country_of_manufacture = $product_data->get_meta( '_elex_usps_manufacture_country', true );
									$commodity              = $product_data->get_meta( '_elex_usps_commodity', true );
								}
								$gross_weight = $gross_weight + $package_data['WeightInOunces'];
								$xml_request .= '<ItemDetail>';                                       
								$xml_request .= '<Description><![CDATA[' . substr( $item_description, 0, 34 ) . ']]></Description>';
								$xml_request .= '<Commodity>' . $commodity . '</Commodity>';
								$xml_request .= '<Quantity>' . $quantity . '</Quantity>';                                        
								$xml_request .= '<UnitValue>' . $item_price . '</UnitValue>';
								$xml_request .= '<NetPounds></NetPounds>';
								// $xml_request .= '<NetOunces>' . round( wc_get_weight( $package_data['WeightInOunces'], $this->weight_unit ) ) . '</NetOunces>';
								$xml_request .= '<NetOunces>' . $package_data['WeightInOunces'] . '</NetOunces>';
								$xml_request .= '<HSTariffNumber>' . $hst . '</HSTariffNumber>';
								$xml_request .= '<CountryofManufacture>' . $country_of_manufacture . '</CountryofManufacture>';
								$xml_request .= '</ItemDetail>';
									
							}
						}
					}
				}
				$xml_request        .= '</ShippingContents>';
				$order_data = wc_get_order( $order->id );
				$elex_usps_insurance = $order_data->get_meta( 'elex_usps_insurance', true );
				if ( $elex_usps_insurance && $package_total_value > 0 ) {                        
					$insured_value = round( (float) $package_total_value );
				} else {
					$insured_value = '';
				}                    
				$xml_request .= '<PurposeOfShipment>Business</PurposeOfShipment>'; //hardcoded
				$xml_request .= '<Agreement>Y</Agreement>';
				$xml_request .= '<InsuredValue>' . $insured_value . '</InsuredValue>';
				$xml_request .= '<GrossPounds>0</GrossPounds>';
				$xml_request .= '<GrossOunces>' . round( $gross_weight ) . '</GrossOunces>';
				$xml_request .= '<Length>' . $package_data['Length'] . '</Length>';
				$xml_request .= '<Width>' . $package_data['Width'] . '</Width>';
				$xml_request .= '<Height>' . $package_data['Height'] . '</Height>';
				$xml_request .= '<Girth>' . ( floatval( $package_data['Length'] ) + floatval( $package_data['Width'] ) + floatval( $package_data['Height'] ) ) . '</Girth>';
				$xml_request .= '<CIRequired>true</CIRequired>';
				$xml_request .= "<CountryUltDest>$shipping_country_name</CountryUltDest>";
				$xml_request .= '<CIAgreement>true</CIAgreement>';
				$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';
				$xml_request .= '<ShipDate></ShipDate>';
				$xml_request .= '<HoldForManifest>' . $usps_hold_for_manifest . '</HoldForManifest>';
				$xml_request .= '<DestinationRateIndicator>N</DestinationRateIndicator>';
				if ( defined( 'CERTIFICATION' ) && defined( 'VendorCode' ) && defined( 'VendorProductVersionNumber' ) ) { //certification purpose
					if ( true == CERTIFICATION ) {
						$xml_request .= '<VendorCode>' . $VendorCode . '</VendorCode>';
						$xml_request .= '<VendorProductVersionNumber>' . $VendorProductVersionNumber . '</VendorProductVersionNumber>';
					}
				}
				$xml_request .= '</eVS' . $request_type . $test_mode . 'Request>';
				// Compatibility with Multivendor Addon.
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=eVS' . $request_type . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'seller_id'    => $seller_id,
					);
				} else {
					$requests[] = array( 'request_data' => $usps_api_uri . '&API=eVS' . $request_type . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ) );
				}               
			} else {
				if ( isset( $_GET['wf_evs_usps_acting_service'] ) && in_array( $_GET['wf_evs_usps_acting_service'], array_keys( $my_flat_rate_boxes ) ) ) {
					switch ( $my_flat_rate_boxes[ $_GET['wf_evs_usps_acting_service'] ]['box_type'] ) {
						case 'express':
							$request_type = 'ExpressMailIntl';
							break;
						case 'priority':
							$request_type = 'PriorityMailIntl';
					}
				}
				$xml_request  = '<eVS' . $request_type . $test_mode . 'Request USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
				$xml_request .= '<Option /><Revision>2</Revision>';

				$xml_request .= $this->elex_usps_image_parameters( $usps_printLabelSize , '4BY6LABEL' );
									  
				$xml_request .= '<FromFirstName>' . $sender_firstname . '</FromFirstName>';
				$xml_request .= '<FromMiddleInitial>' . '' . '</FromMiddleInitial>';
				$xml_request .= '<FromLastName>' . $sender_lastname . '</FromLastName>';
				$xml_request .= '<FromFirm />';
				$xml_request .= '<FromAddress1>' . $usps_senderAddressLine1 . '</FromAddress1>';
				$xml_request .= '<FromAddress2>' . $usps_senderAddressLine2 . '</FromAddress2>';
				$xml_request .= '<FromCity>' . $usps_senderCity . '</FromCity>';
				$xml_request .= '<FromState>' . $usps_senderState . '</FromState>';
				$xml_request .= '<FromZip5>' . $usps_origin . '</FromZip5>';
				$xml_request .= '<FromZip4/>';
				$xml_request .= '<FromPhone>' . $usps_senderPhone . '</FromPhone>';
				$xml_request .= '<ToFirstName>' . $shipping_first_name . '</ToFirstName>';
				$xml_request .= '<ToLastName>' . $shipping_last_name . '</ToLastName>';
				$xml_request .= '<ToFirm></ToFirm>';
				$xml_request .= '<ToAddress1>' . $shipping_address_1 . '</ToAddress1>';
				$xml_request .= '<ToAddress2>' . $shipping_address_2 . '</ToAddress2>';
				$xml_request .= '<ToAddress3></ToAddress3>';
				$xml_request .= '<ToCity>' . $shipping_city . '</ToCity>';
				$xml_request .= '<ToProvince></ToProvince>';
				$xml_request .= '<ToCountry>' . $shipping_country_name . '</ToCountry>';
				$xml_request .= '<ToPostalCode>' . $shipping_postcode . '</ToPostalCode>';
				$xml_request .= '<ToPOBoxFlag>N</ToPOBoxFlag>';
				$xml_request .= '<ToFax></ToFax>';
				$xml_request .= '<ToEmail>' . $billing_email . '</ToEmail>';

				if ( ( 'PriorityMailIntl' == $request_type || 'ExpressMailIntl' == $request_type ) && in_array( $order_shipping_country, $this->european_union_countries ) && isset( $this->settings['importers_reference_number'] ) && ! empty( $this->settings['importers_reference_number'] ) ) {

					$xml_request .= '<ImportersReferenceNumber>' . substr( $this->settings['importers_reference_number'], 0, 28 ) . '</ImportersReferenceNumber>';
						
				}
				if ( 'FirstClassMailIntl' == $service_type ) {
					$xml_request .= '<FirstClassMailType>PACKAGE SERVICE</FirstClassMailType>';
				}

				if ( isset( $_GET['wf_evs_usps_acting_service'] ) && in_array( $_GET['wf_evs_usps_acting_service'], array_keys( $my_flat_rate_boxes ) ) ) {
					$flat_rate_service = wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) );
					$xml_request      .= '<Container>' . $my_flat_rate_boxes[ $flat_rate_service ]['container'] . '</Container>';
				}
				$package_total_value = 0;
				$xml_request        .= '<ShippingContents>';

				if ( isset( $package_data['Items'] ) ) {
					$item_quantity_map = $package_data['Items'];
					foreach ( $item_quantity_map as $item_id => $quantity ) {
						if ( 'per_item' == $usps_packing_method ) {
							$quantity = 1;
						}
						$product_data     = wc_get_product( $item_id );
						$item_description = $product_data->post->post_excerpt ? $product_data->post->post_excerpt : $product_data->post->post_title;
						$item_description     = str_replace( '&', '', $item_description );
							
						$item_price       = $product_data->get_price();
						$item_weight_lbs  = wc_get_weight( $product_data->get_weight(), 'lbs' );

						$item_net_ounces      = wc_get_weight( $product_data->get_weight(), 'oz' ) * $quantity ;
						$gross_weight         = $gross_weight + $item_net_ounces;
						$xml_request         .= '<ItemDetail>';
						$xml_request         .= '<Description><![CDATA[' . ( 'GXGGetLabel' == $service_type ) ? substr( $item_description, 0, 34 ) : $item_description . ']]></Description>';
						$xml_request         .= '<Quantity>' . $quantity . '</Quantity>';
						$xml_request         .= '<Value>' . ( round( $item_price * $quantity ) ) . '</Value>';
						$xml_request         .= '<NetPounds></NetPounds>';
						$xml_request         .= '<NetOunces>' . round( $item_net_ounces ) . '</NetOunces>';
						$xml_request         .= '<HSTariffNumber></HSTariffNumber>';
						$xml_request         .= '<CountryOfOrigin></CountryOfOrigin>';
						$xml_request         .= '</ItemDetail>';
						$package_total_value += $item_price * $quantity;
					}
				} else {
					// TODO: All items will be part of show in case of API.
					$orderItems = $order->get_items();
					foreach ( $orderItems as $orderItem ) {
						$orderItem_data          = $orderItem->get_data();
						$package_data_info       = $package_data['PackageInfo'];
						$package_data_info_items = $package_data['PackageInfo']['items'];
						if ( 'weight_based' == $this->settings['packing_method'] ) {
							$item_id              = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
							$quantity             = $orderItem['qty'];
							$package_product      = wc_get_product( $item_id );
							$package_product_data = $package_product->get_data();
							$item_description     = $package_product->get_title();
							$item_description     = str_replace( '&', '', $item_description );
							$weight               = ( isset( $package_data_info_item->weight ) && ! empty( $package_data_info_item->weight ) ) ? $package_data_info_item->weight : $package_product_data['weight'];
							$item_price           = $package_product->get_price();
							$item_weight_lbs      = wc_get_weight( $package_product->get_weight(), 'lbs' );
							$item_net_ounces      = wc_get_weight( $package_product->get_weight(), 'oz' ) * $quantity ;
							$gross_weight         = $gross_weight + $item_net_ounces;
							$xml_request         .= '<ItemDetail>';
							$item_description     = ( 'GXGGetLabel' == $service_type ) ? substr( $item_description, 0, 34 ) : $item_description;
							$xml_request         .= '<Description><![CDATA[' . $item_description . ']]></Description>';
							$xml_request         .= '<Quantity>' . $quantity . '</Quantity>';
							$xml_request         .= '<Value>' . ( $item_price * $quantity ) . '</Value>';
							$xml_request         .= '<NetPounds></NetPounds>';
							$xml_request         .= '<NetOunces>' . round( $item_net_ounces ) . '</NetOunces>';
							$xml_request         .= '<HSTariffNumber></HSTariffNumber>';
							$xml_request         .= '<CountryOfOrigin></CountryOfOrigin>';
							$xml_request         .= '</ItemDetail>';
							$package_total_value += $item_price * $quantity;
						} else {
							foreach ( $package_data_info_items as $package_data_info_items_key => $package_data_info_item ) {
								if ( ( $orderItem_data['product_id'] == $package_data_info_items_key ) || ( $orderItem_data['variation_id'] == $package_data_info_items_key ) ) {

									$item_id = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
									if ( 'per_item' == $usps_packing_method ) {
										$quantity = 1;
									} else {
										$quantity = $orderItem['qty'];
									}
									$package_product      = wc_get_product( $item_id );
									$package_product_data = $package_product->get_data();
									$item_description     = $package_product->get_title();
									$item_description     = str_replace( '&', '', $item_description );
									$weight               = ( isset( $package_data_info_item->weight ) && ! empty( $package_data_info_item->weight ) ) ? $package_data_info_item->weight : $package_product_data['weight'];
									$item_price           = $package_product->get_price();
									$item_weight_lbs      = wc_get_weight( $package_product->get_weight(), 'lbs' );
									$item_net_ounces      = wc_get_weight( $package_product->get_weight(), 'oz' ) * $quantity ;
									$gross_weight         = $gross_weight + $item_net_ounces;
									$xml_request         .= '<ItemDetail>';
									$item_description     = ( 'GXGGetLabel' == $service_type ) ? substr( $item_description, 0, 34 ) : $item_description;
									$xml_request         .= '<Description><![CDATA[' . $item_description . ']]></Description>';
									$xml_request         .= '<Quantity>' . $quantity . '</Quantity>';
									$xml_request         .= '<Value>' . ( $item_price * $quantity ) . '</Value>';
									$xml_request         .= '<NetPounds></NetPounds>';
									$xml_request         .= '<NetOunces>' . round( $item_net_ounces ) . '</NetOunces>';
									$xml_request         .= '<HSTariffNumber></HSTariffNumber>';
									$xml_request         .= '<CountryOfOrigin></CountryOfOrigin>';
									$xml_request         .= '</ItemDetail>';
									$package_total_value += $item_price * $quantity;
								}
							}
						}
					}
				}
				$xml_request        .= '</ShippingContents>';
				$order_data = wc_get_order( $order->id );
				$elex_usps_insurance = $order_data->get_meta( 'elex_usps_insurance', true );

				if ( $elex_usps_insurance && $package_total_value > 0 && ( 'ExpressMailIntl' == $request_type || 'PriorityMailIntl' == $request_type ) ) {                        
					$xml_request .= '<InsuredAmount>' . round( $package_total_value, 2 ) . '</InsuredAmount>';
				}
				$xml_request .= '<GrossPounds>0</GrossPounds>';
				$xml_request .= '<GrossOunces>' . round( $gross_weight ) . '</GrossOunces>';
				$xml_request .= '<ContentType>Documents</ContentType>';
				$xml_request .= '<Agreement>Y</Agreement>';
				$xml_request .= '<Comments></Comments>';
				$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';
				$xml_request .= '<ImageLayout>ALLINONEFILE</ImageLayout>';
				/*$xml_request .= '<POZipCode>'.$usps_origin.'</POZipCode>';*/
				$xml_request .= '<LabelDate />';
				$xml_request .= '<HoldForManifest>' . $usps_hold_for_manifest . '</HoldForManifest>';

				if ( 'FirstClassMailIntl' == $service_type ) {
					$xml_request .= '<Container>RECTANGULAR</Container>';
				}
				if ( isset( $_GET['wf_evs_usps_acting_service'] ) && in_array( $_GET['wf_evs_usps_acting_service'], array_keys( $my_flat_rate_boxes ) ) ) {
					if ( 'FirstClassMailIntl' == $service_type ) {
						$girth = '';
					} else {
						$girth = round( ( $my_flat_rate_boxes[ $flat_rate_service ]['length'] + $my_flat_rate_boxes[ $flat_rate_service ]['width'] + $my_flat_rate_boxes[ $flat_rate_service ]['height'] ), 1 );
					}
					$flat_rate_service = esc_html_e( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) );
					$xml_request      .= '<Length>' . $my_flat_rate_boxes[ $flat_rate_service ]['length'] . '</Length>';
					$xml_request      .= '<Width>' . $my_flat_rate_boxes[ $flat_rate_service ]['width'] . '</Width>';
					$xml_request      .= '<Height>' . $my_flat_rate_boxes[ $flat_rate_service ]['height'] . '</Height>';
					$xml_request      .= '<Girth>' . $girth . '</Girth>';
				} else {
					if ( 'FirstClassMailIntl' == $service_type ) {
						$girth = '';
					} else {
							
						$girth = round( ( intval( $package_data['Length'] ) + intval( $package_data['Width'] ) + intval( $package_data['Height'] ) ), 1 );
					}

					$xml_request .= '<Length>' . $package_data['Length'] . '</Length>';
					$xml_request .= '<Width>' . $package_data['Width'] . '</Width>';
					$xml_request .= '<Height>' . $package_data['Height'] . '</Height>';
					$xml_request .= '<Girth>' . $girth . '</Girth>';
				}

				if ( 'GXGGetLabel' == $service_type ) {
					$xml_request .= "<CountryUltDest>$shipping_country_name</CountryUltDest>";

					$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';

					$xml_request .= '<ShipDate></ShipDate>';
				}

				$package_data['PackageInfo']['dimension']['width']  = $package_data['Width'];
				$package_data['PackageInfo']['dimension']['length'] = $package_data['Length'];
				$package_data['PackageInfo']['dimension']['height'] = $package_data['Height'];
				$package_data['PackageInfo']['dimension']['weightInOunces'] = $package_data['WeightInOunces'];
				$package_data['PackageInfo']['dimension']['weight'] = $package_data['Weight'];

					
				if ( ( 'PriorityMailIntl' == $request_type || 'ExpressMailIntl' == $request_type ) && in_array( $order_shipping_country, $this->european_union_countries ) && isset( $this->settings['importers_reference_number'] ) && ! empty( $this->settings['importers_reference_number'] ) && isset( $this->settings['importers_telephone_number'] ) && ! empty( $this->settings['importers_telephone_number'] ) ) {

					$xml_request .= '<ImportersReferenceType>VAT</ImportersReferenceType>';    
					$xml_request .= '<ImportersTelephoneNumber>' . $this->settings['importers_telephone_number'] . '</ImportersTelephoneNumber>';                   
					
				}
				$xml_request .= '<DestinationRateIndicator>N</DestinationRateIndicator>';
				if ( defined( 'CERTIFICATION' ) && defined( 'VendorCode' ) && defined( 'VendorProductVersionNumber' ) ) { //certification purpose
					if ( CERTIFICATION == true ) {
						$xml_request .= '<VendorCode>' . VendorCode . '</VendorCode>';
						$xml_request .= '<VendorProductVersionNumber>' . VendorProductVersionNumber . '</VendorProductVersionNumber>';
					}
				}
				$xml_request .= '</eVS' . $request_type . $test_mode . 'Request>';
				 // Compatibility with Multivendor Addon.
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=eVS' . $request_type . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
						'seller_id'    => $seller_id, 
					);
				} else {
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=eVS' . $request_type . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
					);
				}               
			}       
		}
		
		return $requests;
	}

	public function wf_evs_request( $order ) {

		// Load USPS Settings.
		$usps_settings          = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$test_mode              = '';
		$stg                    = '';
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		// The printing of the shipping label using e-VS is not certified for our plug-in integration. So, we are redirecting all live mode
		// API calls to the test staging mode APIs. This will be revoked after obtaining the certification.
		if ( 'enable_certify' == $usps_settings['test_mode'] ) {
			$test_mode = 'Certify';
			$stg       = 'stg-';
		} elseif ( 'enable_no_certify' == $usps_settings['test_mode'] ) {
			$stg = 'stg-';
		}

		$usps_api_uri = 'https://' . $stg . 'secure.shippingapis.com/ShippingAPI.dll';

		$my_flat_rate_boxes = include  'data-wf-flat-rate-boxes.php' ;

		$shipping_first_name         = $order->shipping_first_name;
		$shipping_last_name          = $order->shipping_last_name;
		$shipping_company            = $order->shipping_company;
		$shipping_address_1          = $order->shipping_address_1;
		$shipping_address_2          = $order->shipping_address_2;
		$shipping_city               = $order->shipping_city;
		$shipping_postcode           = $this->getZip4and5( $order->shipping_postcode );
		$shipping_country            = $order_shipping_country;
		$shipping_state              = $order->shipping_state;
		$billing_email               = $order->billing_email;
		$billing_phone               = $order->billing_phone;
		$order_total                 = $order->get_subtotal();
		$shipmentErrorMessage        = '';
		$usps_user_id                = ! empty( $usps_settings['user_id'] ) ? $usps_settings['user_id'] : '570CYDTE1766';
		$usps_password               = ! empty( $usps_settings['password'] ) ? $usps_settings['password'] : '#cwCWRaJ2HH@';

		$usps_origin                 = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';
	
		$usps_disblePrintLabel       = isset( $usps_settings['disblePrintLabel'] ) ? $usps_settings['disblePrintLabel'] : '';
		$usps_defaultPrintService    = isset( $usps_settings['defaultPrintService'] ) ? $usps_settings['defaultPrintService'] : 'None';
		$usps_printLabelSize         = isset( $usps_settings['printLabelSize'] ) ? $usps_settings['printLabelSize'] : 'Default';
		$usps_printLabelType         = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';
		$usps_senderName             = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
		$usps_senderCompanyName      = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
		$usps_senderAddressLine1     = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
		$usps_senderAddressLine2     = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
		$usps_senderCity             = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
		$usps_senderState            = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
		$usps_senderEmail            = isset( $usps_settings['senderEmail'] ) ? $usps_settings['senderEmail'] : '';
		$usps_senderPhone            = isset( $usps_settings['senderPhone'] ) ? $usps_settings['senderPhone'] : '';
		$usps_packing_method         = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';
		$usps_hold_for_manifest      = isset( $usps_settings['hold_for_manifest'] ) ? $usps_settings['hold_for_manifest'] : 'N';
		$usps_extra_services         = isset( $usps_settings['extra_services'] ) ? $usps_settings['extra_services'] : '';
		$customs_content_type        = isset( $usps_settings['customs_content_type'] ) ? $usps_settings['customs_content_type'] : 'DOCUMENTS';


		$shipping_method = $order->get_shipping_method();
		$package_data_array = $this->wf_get_package_data( $order );

		$package_data_array = $this->manual_packages( $package_data_array );  // Override by posted values (dimensions and weight)
		if ( empty( $package_data_array ) ) {
			return false;
		}

		$address1 = isset( $shipping_address_1 ) && ! empty( $shipping_address_1 ) ? $shipping_address_1 : $shipping_address_2;
		$address2 = isset( $shipping_address_2 ) && ! empty( $shipping_address_2 ) ? $shipping_address_2 : $shipping_address_1;

		$requests = array();
		$index = 0;

		foreach ( $package_data_array as $package_data ) {
			  /** Compatibility with Multivendor Addon.
			  * fire a filter hook for shipping user id
			  * 
			  * @since 2002
			  */
			$usps_user_id = apply_filters( 'elex_usps_shipping_user_id', $usps_user_id, $package_data );           
			
			if ( isset( $package_data['origin'] ) && ! empty( $package_data['origin'] ) ) {
				$usps_origin             = isset( $package_data['origin']['postcode'] ) ? $package_data['origin']['postcode'] : '';            
				$usps_senderName         = isset( $package_data['origin']['first_name'] ) ? $package_data['origin']['first_name'] : '';
				$usps_senderCompanyName  = isset( $package_data['origin']['company'] ) ? $package_data['origin']['company'] : '';
				$usps_senderAddressLine1 = isset( $package_data['origin']['address_1'] ) ? $package_data['origin']['address_1'] : '';
				$usps_senderAddressLine2 = isset( $package_data['origin']['address_2'] ) ? $package_data['origin']['address_2'] : '';
				$usps_senderCity         = isset( $package_data['origin']['city'] ) ? $package_data['origin']['city'] : '';
				$usps_senderState        = isset( $package_data['origin']['state'] ) ? $package_data['origin']['state'] : '';
				$usps_senderEmail        = isset( $package_data['origin']['email'] ) ? $package_data['origin']['email'] : '';
				$usps_senderPhone        = isset( $package_data['origin']['phone'] ) ? $package_data['origin']['phone'] : '';
			}
			for ( $i = 0; $i < $package_data['BoxCount']; $i++ ) {
				$service_type = '';
				if ( isset( $_GET['wf_evs_usps_acting_service'] ) ) {
					$service_manual = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) ) );
					$service_type = isset( $service_manual[ $index ] ) ? $service_manual[ $index ] : '';
					$service_type = strtoupper( $service_type );
				}
				if ( '' === $service_type ) {
					$service_type = $this->wf_get_usps_evs_shipping_service_type( $shipping_method, $order->id );              
					if ( '' === $service_type || empty( $service_type ) ) {
						
						if ( 'US' !== $order_shipping_country && ! in_array( $order_shipping_country, $this->us_territories_code ) && ! in_array( $order_shipping_country, $this->us_associated_states ) ) {
							$service_type = $this->defaultPrintInternationalService ;
							
						} else {
							$service_type = $this->defaultPrintService ;
						}
					}
					$service_type = strtoupper( $service_type );
				}
				update_option( 'wf_usps_shipping_service', $service_type );
				$xml_request  = '<?xml version="1.0" encoding="UTF-8" ?>';
				$xml_request .= '<eVS' . $test_mode . 'Request USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
				$xml_request .= '<Revision>2</Revision>';

				$xml_request .= $this->elex_usps_image_parameters( $usps_printLabelSize , 'Barcode Only' );                
				
				$xml_request        .= '<FromName>' . $usps_senderName . '</FromName>';
				$xml_request        .= '<FromFirm>' . $usps_senderCompanyName . '</FromFirm>';
				$sender_addressline2 = trim( $usps_senderAddressLine2 );
				$xml_request        .= '<FromAddress1>' . $usps_senderAddressLine1 . '</FromAddress1>';
				$xml_request        .= '<FromAddress2>' . $usps_senderAddressLine2 . '</FromAddress2>';
				$xml_request        .= '<FromCity>' . $usps_senderCity . '</FromCity>';
				$xml_request        .= '<FromState>' . $usps_senderState . '</FromState>';
				$xml_request        .= '<FromZip5>' . $usps_origin . '</FromZip5>';
				$xml_request        .= '<FromZip4/>';
				$xml_request        .= '<FromPhone>' . $usps_senderPhone . '</FromPhone>';
				$xml_request        .= '<POZipCode>' . $usps_origin . '</POZipCode>';

				$xml_request .= '<ToName>' . $shipping_first_name . ' ' . $shipping_last_name . '</ToName>';
				$xml_request .= '<ToFirm>' . $shipping_company . '</ToFirm>';
				$xml_request .= '<ToAddress1>' . $address1 . '</ToAddress1>';
				$xml_request .= '<ToAddress2>' . $address2 . '</ToAddress2>';
				$xml_request .= '<ToCity>' . $shipping_city . '</ToCity>';
				$xml_request .= '<ToState>' . $shipping_state . '</ToState>';
				$xml_request .= '<ToZip5>' . $shipping_postcode[0] . '</ToZip5>';
				$xml_request .= ( ! empty( $shipping_postcode[1] ) ) ? '<ToZip4>' . $shipping_postcode[1] . '</ToZip4>' : '<ToZip4 />';
				$xml_request .= '<ToPhone>' . $billing_phone . '</ToPhone>';

				$xml_request .= '<WeightInOunces>' . $package_data['WeightInOunces'] . '</WeightInOunces>';
				if ( isset( $_GET['wf_evs_usps_acting_service'] ) && in_array( $_GET['wf_evs_usps_acting_service'], array_keys( $my_flat_rate_boxes ) ) ) {
					$flat_rate_service = esc_html_e( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) );
					switch ( $my_flat_rate_boxes[ $flat_rate_service ]['box_type'] ) {
						case 'express':
							$xml_request .= '<ServiceType>PRIORITY EXPRESS</ServiceType>';
							break;
						case 'priority':
							$xml_request .= '<ServiceType>PRIORITY</ServiceType>';
					}
					$xml_request .= '<Container>' . $my_flat_rate_boxes[ $flat_rate_service ]['container'] . '</Container>';
					$xml_request .= '<Width>' . $my_flat_rate_boxes[ $flat_rate_service ]['width'] . '</Width>';
					$xml_request .= '<Length>' . $my_flat_rate_boxes[ $flat_rate_service ]['length'] . '</Length>';
					$xml_request .= '<Height>' . $my_flat_rate_boxes[ $flat_rate_service ]['height'] . '</Height>';
				} else {
					$xml_request .= '<ServiceType>' . $service_type . '</ServiceType>';
					
					if ( 'PRIORITY' == $service_type ) {
						$xml_request .= '<Container>' . $package_data['Container'] . '</Container>';
					} elseif ( 'FIRST CLASS' == $service_type ) { // VARIABLE container type is used for Domestic First call services and as default
						$xml_request .= '<Container>VARIABLE</Container>';
					} else {
					$xml_request .= '<Container>' . $package_data['Container'] . '</Container>';
					}

					$xml_request .= '<Width>' . $package_data['Width'] . '</Width>';
					$xml_request .= '<Length>' . $package_data['Length'] . '</Length>';
					$xml_request .= '<Height>' . $package_data['Height'] . '</Height>';
				}
				$order_data = wc_get_order( $order->get_id() );
				$elex_usps_insurance = $order_data->get_meta( 'elex_usps_insurance', true );
				if ( 'signature_confirmation_with_insurance' == $usps_extra_services || $elex_usps_insurance ) {
					if ( $order_total > 5000 ) {
						$order_total = 5000;
					}
					$xml_request .= '<InsuredAmount>' . $order_total . '</InsuredAmount>';
				}
				$xml_request .= '<AddressServiceRequested>False</AddressServiceRequested>';
				if ( 'signature_requested' == $usps_extra_services && 'PRIORITY EXPRESS' === $service_type ) {
					$xml_request .= '<ExpressMailOptions><WaiverOfSignature>FALSE</WaiverOfSignature></ExpressMailOptions>';
				}
				if ( '' != $usps_extra_services || $elex_usps_insurance ) {
					$xml_request .= '<ExtraServices>';
					if ( '' != $usps_extra_services ) {                        
						if ( 'certified_mail_rre' == $usps_extra_services ) {
							$xml_request .= '<ExtraService>105</ExtraService>';
						}
						$xml_request .= '<ExtraService>';
						switch ( $usps_extra_services ) {
							case 'usps_tracking':
								if ( 'PRIORITY EXPRESS' != $service_type ) {
									$xml_request .= '155';
								}
								break;
							case 'signature_confirmation':
							case 'signature_confirmation_with_insurance':
								$xml_request .= '156';
								break;
							case 'certified_mail':
								$xml_request .= '105';
								break;
							case 'certified_mail_rre':
								$xml_request .= '110';
								break;
							case '10_30_am_delivery':
								$xml_request .= '161';
								break;
							case 'adult_signature_required':
								$xml_request .= '119';
								break;
							case 'adult_signature_restricted_delivery':
								$xml_request .= '120';
								break;
						}
						$xml_request .= '</ExtraService>';
					}
					if ( $elex_usps_insurance ) {
						$xml_request .= '<ExtraService>';
						if ( 'PRIORITY EXPRESS' == $service_type ) {
							$xml_request .= '101';
						} elseif ( 'PRIORITY' == $service_type ) {
							$xml_request .= '125';
						} else {
							$xml_request .= '100';
						}
						$xml_request .= '</ExtraService>';
					}
					$xml_request .= '</ExtraServices>';
				}
				$package_data['PackageInfo']['dimension']['width']  = (string) $package_data['Width'];
				$package_data['PackageInfo']['dimension']['length'] = (string) $package_data['Length'];
				$package_data['PackageInfo']['dimension']['height'] = (string) $package_data['Height'];
				$package_data['PackageInfo']['dimension']['weightInOunces'] = (string) $package_data['WeightInOunces'];
				$package_data['PackageInfo']['dimension']['weight'] = (string) $package_data['Weight'];
				if ( defined( 'CERTIFICATION' ) && defined( 'VendorCode' ) && defined( 'VendorProductVersionNumber' ) ) { //certification purpose
					if ( true == CERTIFICATION ) {
						$xml_request .= '<VendorCode>' . VendorCode . '</VendorCode>';
						$xml_request .= '<VendorProductVersionNumber>' . VendorProductVersionNumber . '</VendorProductVersionNumber>';
					}
				}
				// Email Notifications.
				if ( is_email( $usps_senderEmail ) ) {
					$xml_request .= '<SenderEMail>' . $usps_senderEmail . '</SenderEMail>';
					if ( is_email( $billing_email ) ) {
						$xml_request .= '<RecipientEMail>' . $billing_email . '</RecipientEMail>';
					}
				}
				$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';
				$xml_request .= '<HoldForManifest>' . $usps_hold_for_manifest . '</HoldForManifest>';
				$xml_request .= '<ReturnCommitments>true</ReturnCommitments>';
				//if($order_shipping_country != 'US') { //removed code since could not find any use

				$xml_request .= '<ShippingContents>';
				
				if ( ! empty( $package_data['PackageInfo']['items'] ) ) {
					$item_quantity_map = $package_data['PackageInfo']['items'];
					foreach ( $item_quantity_map as $item_id => $item_details ) {
						$product_data  = wc_get_product( $item_id );
						if ( $product_data ) {
							$product_title = $product_data->get_data();
							if ( is_array( $product_title ) ) {
								$item_description = $product_title['name'];
								$item_description     = str_replace( '&', '', $item_description );
								$item_price       = $product_data->get_price();
							}
						}


						if ( is_object( $product_title ) ) {
							$item_description = $item_details->get_name();
							$item_description     = str_replace( '&', '', $item_description );
							$item_price       = $item_details->get_price();
						}

						//$item_weight_lbs  = wc_get_weight( $product_data->get_weight(), 'lbs' );

						$xml_request .= '<ItemDetail>';
						$xml_request .= '<Description><![CDATA[' . $item_description . ']]></Description>';


						if ( is_array( $item_details ) ) {
							$xml_request .= '<Quantity>' . $item_details['qty'] . '</Quantity>';
							$xml_request .= '<Value>' . ( $item_price * $item_details['qty'] ) . '</Value>';
						}

						if ( is_object( $item_details ) ) {
							$xml_request .= '<Quantity>' . $item_details->quantity . '</Quantity>';
							$xml_request .= '<Value>' . ( $item_price * $item_details->quantity ) . '</Value>';
						}

						$xml_request .= '<NetPounds></NetPounds>';
						$xml_request .= '<NetOunces>' . $package_data['WeightInOunces'] . '</NetOunces>';
						$xml_request .= '<HSTariffNumber></HSTariffNumber>';
						$xml_request .= '<CountryOfOrigin></CountryOfOrigin>';
						$xml_request .= '</ItemDetail>';
					}
				} else {
					$xml_request .= '<ItemDetail>';
					$xml_request .= '<Description>NA</Description>';
					$xml_request .= '<Quantity>1</Quantity>';
					$xml_request .= '<Value>0</Value>';
					$xml_request .= '<NetPounds></NetPounds>';
					$xml_request .= '<NetOunces>' . round( $package_data['WeightInOunces'] ) . '</NetOunces>';
					$xml_request .= '<HSTariffNumber></HSTariffNumber>';
					$xml_request .= '<CountryOfOrigin></CountryOfOrigin>';
					$xml_request .= '</ItemDetail>';
				}
				$xml_request .= '</ShippingContents>';
				$xml_request .= '<CustomsContentType>' . $customs_content_type . '</CustomsContentType>';
				//}
				$xml_request .= '</eVS' . $test_mode . 'Request>';
				// Compatibility with Multivendor Addon.
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=eVS' . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
						'seller_id'    => $seller_id,
					);
				} else {                   
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=eVS' . $test_mode . '&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
					);
				}
			}
			++$index;
		}

		return $requests;
	}

	public function wf_deliveryconfirmationv4_request( $order ) {
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		$usps_api_uri = 'https://secure.shippingapis.com/ShippingAPI.dll';

		$shipping_first_name  = $order->shipping_first_name;
		$shipping_last_name   = $order->shipping_last_name;
		$shipping_company     = $order->shipping_company;
		$shipping_address_1   = $order->shipping_address_1;
		$shipping_address_2   = $order->shipping_address_2;
		$shipping_city        = $order->shipping_city;
		$shipping_postcode    = $this->getZip4and5( $order->shipping_postcode );
		$shipping_country     = $order_shipping_country;
		$shipping_state       = $order->shipping_state;
		$billing_email        = $order->billing_email;
		$billing_phone        = $order->billing_phone;
		$shipmentErrorMessage = '';
		// Load USPS Settings.
		$usps_settings               = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_user_id                = ! empty( $usps_settings['user_id'] ) ? $usps_settings['user_id'] : '570CYDTE1766';
		$usps_password                = ! empty( $usps_settings['password'] ) ? $usps_settings['password'] : '#cwCWRaJ2HH@';

		$usps_origin                 = isset( $usps_settings['origin'] ) ? $usps_settings['origin'] : '';

		$usps_disblePrintLabel       = isset( $usps_settings['disblePrintLabel'] ) ? $usps_settings['disblePrintLabel'] : '';
		$usps_defaultPrintService    = isset( $usps_settings['defaultPrintService'] ) ? $usps_settings['defaultPrintService'] : 'None';
		$usps_printLabelSize         = isset( $usps_settings['printLabelSize'] ) ? $usps_settings['printLabelSize'] : 'Default';
		$usps_printLabelType         = isset( $usps_settings['printLabelType'] ) ? $usps_settings['printLabelType'] : 'PDF';
		$usps_senderName             = isset( $usps_settings['senderName'] ) ? $usps_settings['senderName'] : '';
		$usps_senderCompanyName      = isset( $usps_settings['senderCompanyName'] ) ? $usps_settings['senderCompanyName'] : '';
		$usps_senderAddressLine1     = isset( $usps_settings['senderAddressLine1'] ) ? $usps_settings['senderAddressLine1'] : '';
		$usps_senderAddressLine2     = isset( $usps_settings['senderAddressLine2'] ) ? $usps_settings['senderAddressLine2'] : '';
		$usps_senderCity             = isset( $usps_settings['senderCity'] ) ? $usps_settings['senderCity'] : '';
		$usps_senderState            = isset( $usps_settings['senderState'] ) ? $usps_settings['senderState'] : '';
		$usps_senderEmail            = isset( $usps_settings['senderEmail'] ) ? $usps_settings['senderEmail'] : '';
		$usps_senderPhone            = isset( $usps_settings['senderPhone'] ) ? $usps_settings['senderPhone'] : '';
		$usps_packing_method         = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';

		// This api call is meant to be for US domestic shipping.
		if ( 'US' !== $order_shipping_country ) {
			return false;
		}

		$shipping_method = $order->get_shipping_method();
		//$service_type_array = explode(' ',$shipping_method);
		$service_type = $this->wf_get_usps_shipping_service_type( $shipping_method, $order->id );
		$service_type = strtoupper( $service_type );

		if ( ! $service_type ) {
			return false;
		}

		$package_data_array = $this->wf_get_package_data( $order );
		$package_data_array = $this->manual_packages( $package_data_array );  // Override by posted values (dimensions and weight)        

		if ( empty( $package_data_array ) ) {
			return false;
		}

		$requests = array();
		foreach ( $package_data_array as $package_data ) {
			/** Compatibility with Multivendor Addon.
			 * fire filter hook for shipping user id
			 * @since 2002
			 * @param $user id and package data
			*/
			$usps_user_id = apply_filters( 'elex_usps_shipping_user_id', $usps_user_id, $package_data );           
			
			if ( isset( $package_data['origin'] ) && ! empty( $package_data['origin'] ) ) {
				$usps_origin             = isset( $package_data['origin']['postcode'] ) ? $package_data['origin']['postcode'] : '';            
				$usps_senderName         = isset( $package_data['origin']['first_name'] ) ? $package_data['origin']['first_name'] : '';
				$usps_senderCompanyName  = isset( $package_data['origin']['company'] ) ? $package_data['origin']['company'] : '';
				$usps_senderAddressLine1 = isset( $package_data['origin']['address_1'] ) ? $package_data['origin']['address_1'] : '';
				$usps_senderAddressLine2 = isset( $package_data['origin']['address_2'] ) ? $package_data['origin']['address_2'] : '';
				$usps_senderCity         = isset( $package_data['origin']['city'] ) ? $package_data['origin']['city'] : '';
				$usps_senderState        = isset( $package_data['origin']['state'] ) ? $package_data['origin']['state'] : '';
				$usps_senderEmail        = isset( $package_data['origin']['email'] ) ? $package_data['origin']['email'] : '';
				$usps_senderPhone        = isset( $package_data['origin']['phone'] ) ? $package_data['origin']['phone'] : '';
			}
			for ( $i = 0; $i < $package_data['BoxCount']; $i++ ) {
				$xml_request  = '<?xml version="1.0" encoding="UTF-8" ?>';
				$xml_request .= '<DeliveryConfirmationV4.0Request USERID="' . $usps_user_id . '" PASSWORD="' . $usps_password . '">';
				$xml_request .= '<Revision>2</Revision>';

				$xml_request .= $this->elex_usps_image_parameters( $usps_printLabelSize , 'Barcode Only' ); 
			   
				$xml_request        .= '<FromName>' . $usps_senderName . '</FromName>';
				$xml_request        .= '<FromFirm>' . $usps_senderCompanyName . '</FromFirm>';
				$sender_addressline2 = trim( $usps_senderAddressLine2 );
				$xml_request        .= '<FromAddress1>' . $usps_senderAddressLine1 . '</FromAddress1>';
				$xml_request        .= '<FromAddress2>' . $usps_senderAddressLine2 . '</FromAddress2>';
				$xml_request        .= '<FromCity>' . $usps_senderCity . '</FromCity>';
				$xml_request        .= '<FromState>' . $usps_senderState . '</FromState>';
				$xml_request        .= '<FromZip5>' . $usps_origin . '</FromZip5>';
				$xml_request        .= '<FromZip4/>';

				$xml_request .= '<ToName>' . $shipping_first_name . ' ' . $shipping_last_name . '</ToName>';
				$xml_request .= '<ToFirm>' . $shipping_company . '</ToFirm>';
				$xml_request .= '<ToAddress1>' . $shipping_address_1 . '</ToAddress1>';
				$xml_request .= '<ToAddress2>' . $shipping_address_2 . '</ToAddress2>';
				$xml_request .= '<ToCity>' . $shipping_city . '</ToCity>';
				$xml_request .= '<ToState>' . $shipping_state . '</ToState>';
				$xml_request .= '<ToZip5>' . $shipping_postcode[0] . '</ToZip5>';
				$xml_request .= ( ! empty( $shipping_postcode[1] ) ) ? '<ToZip4>' . $shipping_postcode[1] . '</ToZip4>' : '<ToZip4 />';
				$xml_request .= '<ToPOBoxFlag></ToPOBoxFlag>';

				$xml_request .= '<WeightInOunces>' . round( $package_data['WeightInOunces'], 2 ) . '</WeightInOunces>';
				$xml_request .= '<ServiceType>' . $service_type . '</ServiceType>';
				$xml_request .= '<SeparateReceiptPage>False</SeparateReceiptPage>';
				$xml_request .= '<POZipCode>' . $usps_origin . '</POZipCode>';
				$xml_request .= '<ImageType>' . $usps_printLabelType . '</ImageType>';
				$xml_request .= '<AddressServiceRequested>False</AddressServiceRequested>';
				// Email Notifications.
				if ( is_email( $usps_senderEmail ) ) {
					$xml_request .= '<SenderEMail>' . $usps_senderEmail . '</SenderEMail>';
					if ( is_email( $billing_email ) ) {
						$xml_request .= '<RecipientEMail>' . $billing_email . '</RecipientEMail>';
					}
				}

				if ( 'RECTANGULAR' == $package_data['Container'] ) {
					$girth = '';
				} else {
					$girth = round( ( $package_data['Girth'] ), 1 );
				}
				$xml_request .= '<HoldForManifest>N</HoldForManifest>';
				$xml_request .= '<Container>' . $package_data['Container'] . '</Container>';
				$xml_request .= '<Width>' . $package_data['Width'] . '</Width>';
				$xml_request .= '<Length>' . $package_data['Length'] . '</Length>';
				$xml_request .= '<Height>' . $package_data['Height'] . '</Height>';
				$xml_request .= '<Girth>' . $girth . '</Girth>';
				$xml_request .= '<ReturnCommitments>true</ReturnCommitments>';
				$xml_request .= '</DeliveryConfirmationV4.0Request>';
				
				// Compatibility with Multivendor Addon.
				if ( isset( $package_data['seller_id'] ) && ! empty( $package_data['seller_id'] ) ) {
					$seller_id  = $package_data['seller_id'];
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=DeliveryConfirmationV4&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
						'seller_id'    => $seller_id, 
					);
				} else {                   
					$requests[] = array(
						'request_data' => $usps_api_uri . '&API=DeliveryConfirmationV4&XML=' . str_replace( array( "\n", "\r" ), '', $xml_request ),
						'package_info' => isset( $package_data['PackageInfo'] ) ? $package_data['PackageInfo'] : array(),
					);
				}
			}
		}
		return $requests;
	}

	public function manual_packages( $packages ) {

		if ( ! isset( $_GET['weight'] ) ) {
			return $packages;
		}
		if ( isset( $_GET['length'] ) ) {
			$length_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['length'] ) ) ) ) );
		
		}
		if ( isset( $_GET['width'] ) ) {
			$width_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['width'] ) ) ) ) );
	
		}
		if ( isset( $_GET['height'] ) ) {
			$height_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['height'] ) ) ) ) );
	
	
		}
		if ( isset( $_GET['weight'] ) ) {
			$weight_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['weight'] ) ) ) ) );
	
	
		}
		if ( isset( $_GET['container'] ) ) {
		$container_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['container'] ) ) ) ) );
	
	
		}
		if ( isset( $_GET['service_code'] ) ) {
			$service_code_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['service_code'] ) ) ) ) );
		}
	
		if ( isset( $_GET['wf_evs_usps_acting_service'] ) ) {
			$service_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['wf_evs_usps_acting_service'] ) ) ) ) );
	
	
		}
		if ( isset( $_GET['extra_service_code'] ) ) {
			$extra_service_arr = json_decode( stripslashes( html_entity_decode( sanitize_text_field( wp_unslash( $_GET['extra_service_code'] ) ) ) ) );
			if ( is_array( $extra_service_arr ) || is_object( $extra_service_arr ) ) {
				foreach ( $extra_service_arr as $arr ) {
					unset( $arr->prevObject );
					unset( $arr->length );
				} 
			}       
		}
		
		if ( is_array( $packages ) ) {
			foreach ( $packages as $key => $package ) {
				if ( isset( $length_arr[ $key ] ) ) { // If not available in GET then don't overwrite.
					$packages[ $key ]['Length'] = $length_arr[ $key ];
				}
				if ( isset( $width_arr[ $key ] ) ) { // If not available in GET then don't overwrite.
					$packages[ $key ]['Width'] = $width_arr[ $key ];
				}
				if ( isset( $height_arr[ $key ] ) ) { // If not available in GET then don't overwrite.
					$packages[ $key ]['Height'] = $height_arr[ $key ];
				}
				if ( isset( $weight_arr[ $key ] ) ) { // If not available in GET then don't overwrite.
					$packages[ $key ]['WeightInOunces'] = ceil( floatval( wc_get_weight( $weight_arr[ $key ], 'oz', $this->weight_unit ) ) );
					$packages[ $key ]['Weight'] = ceil( $weight_arr[ $key ] );
					
					
				}
				if ( isset( $service_code_arr[ $key ] ) ) {
					$packages[ $key ]['Service_code'] = $service_code_arr[ $key ];
				}
				if ( isset( $extra_service_arr->$key ) ) {
					$packages[ $key ]['Extra_service_code'] = $extra_service_arr-> $key ;
				}
				if ( isset( $service_arr[ $key ] ) ) {
					$packages[ $key ]['Service'] = $service_arr[ $key ];
				}
				if ( isset( $container_arr[ $key ] ) ) {
					$packages[ $key ]['Container'] = $container_arr[ $key ];
				}
			}
		}
		foreach ( $length_arr as $length_arr_key => $length_arr_value ) {
			if ( ! isset( $packages[ $length_arr_key ] ) ) {
				$height = wc_get_dimension( $height_arr[ $length_arr_key ], 'in' );
				$width  = wc_get_dimension( $width_arr[ $length_arr_key ], 'in' );
				$length = wc_get_dimension( $length_arr_value, 'in' );
				$girth  = 2 * ( $height + $width );
	
				$packages[ $length_arr_key ]['BoxCount'] = 1;
				$weight                                  = $weight_arr[ $length_arr_key ];
				
				$weight_oz = ceil( (int) $weight ) * 16;
				$packages[ $length_arr_key ]['Weight'] = ceil( $weight );
				$packages[ $length_arr_key ]['WeightInOunces'] = ceil( $weight_oz );
				$packages[ $length_arr_key ]['Container']      = $container_arr[ $length_arr_key ];
				$packages[ $length_arr_key ]['Length']         = $length;
				$packages[ $length_arr_key ]['Width']          = $width_arr[ $length_arr_key ];
				$packages[ $length_arr_key ]['Height']         = $height_arr[ $length_arr_key ];
				$packages[ $length_arr_key ]['Girth']          = $girth;
				$packages[ $length_arr_key ]['Service']        = $service_arr[ $length_arr_key ];
				$packages[ $length_arr_key ]['Service_code']   = $service_code_arr[ $length_arr_key ];
				$packages[ $length_arr_key ]['Extra_service_code'] = isset( $extra_service_arr->$length_arr_key ) ? $extra_service_arr->$length_arr_key : '';
			}
		}

		return $packages;
	}

	public function wf_get_package_data( $order ) {
		$package = $this->wf_create_package( $order );
		
		$shipping_service_data = $this->wf_get_shipping_service_data( $order );
		
		$usps_settings         = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_packing_method   = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';

		if ( ! $shipping_service_data ) {
			return false;
		}
		if ( ! class_exists( 'WF_Shipping_USPS' ) ) {
			include_once 'class-wf-shipping-usps.php';
		}
		$wfsusps = new WF_Shipping_USPS();
		if ( SHIPPING_METHOD_USPS_TYPE_FLAT_RATE == substr( $shipping_service_data['shipping_service'], 0, 9 ) ) { // Flat rate case.
			

			$flat_rate_boxes = include  'data-wf-flat-rate-boxes.php' ;
			/** 
			 * Fire a filter hook for custom shipping package
			 *
			 * @since 2002
			 * @param $package
			 */
			$package         = apply_filters( 'elex_custom_shipping_packages', $package );
			if ( isset( $package['contents'] ) && ! empty( $package['contents'] ) ) {
				$package_data_array = $wfsusps->wf_get_flat_rate_box_data( $package, $flat_rate_boxes, $shipping_service_data['box_type'], 'label' );
			} else {
				$package_data_array = array();
				foreach ( $package as $item ) {
					$package_datas = $wfsusps->wf_get_flat_rate_box_data( $item, $flat_rate_boxes, $shipping_service_data['box_type'], 'label' );
					foreach ( $package_datas as $package_data ) {
						$package_data['seller_id'] = isset( $item['seller_id'] ) ? $item['seller_id'] : '';
						$package_data['origin']    = isset( $item['origin'] ) ? $item['origin'] : '';
						$package_data_array[]      = $package_data;
					}
				}
			}       
		} else { // Api rate case.
			
			$package_data_array = $wfsusps->wf_get_api_rate_box_data( $package, $usps_packing_method );
		}
		
		return $package_data_array;
	}

	public function wf_get_package_data_manual( $order ) {
		$package               = $this->wf_create_package( $order );
		$shipping_service_data = $this->wf_get_shipping_service_data( $order );

		if ( ! $shipping_service_data ) {
			return false;
		}

		$usps_settings       = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_packing_method = isset( $usps_settings['packing_method'] ) ? $usps_settings['packing_method'] : 'per_item';

		$weight_unit = 'LBS';
		$dim_unit    = 'IN';

		$weight = isset( $_GET['weight'] ) ? wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['weight'] ) ) ) : false;
		$height = isset( $_GET['height'] ) ? wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['height'] ) ) ) : false;
		$width  = isset( $_GET['width'] ) ? wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['width'] ) ) ) : false;
		$length = isset( $_GET['length'] ) ? wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['length'] ) ) ) : false;
		$size   = 'REGULAR';

		if ( $height && $width && $length ) {
			$dimensions = array( $height, $width, $length );
			sort( $dimensions );

			if ( max( $dimensions ) > 12 ) {
				$size = 'LARGE';
			}
			$girth = $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];
		} else {
			$dimensions = array( 0, 0, 0 );
			$girth      = 0;
		}

		$package_data_array = array();
		$package_data       = array();

		$package_data['BoxCount']       = 1;
		$package_data['WeightInOunces'] = $weight * 16;
		/* $package_data['POZipCode']           = $package['destination']['postcode']; */
		$package_data['Container'] = '';
		$package_data['Size']      = $size;
		$package_data['Length']    = $dimensions[2];
		$package_data['Width']     = $dimensions[1];
		$package_data['Height']    = $dimensions[0];
		$package_data['Girth']     = $girth;

		$package_data_array[] = $package_data;
		return $package_data_array;
	}
	public function wf_get_usps_evs_int_shipping_service_type( $shipping_method, $order_id = '' ) {
		$usps_settings            = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_defaultPrintService = isset( $usps_settings['defaultPrintInternationalService'] ) ? ( $usps_settings['defaultPrintInternationalService'] ) : 'None';
		$wf_usps_acting_service   = '';
		if ( '' != $order_id ) {
			$order_data = wc_get_order( $order_id );
			$wf_usps_acting_service = $order_data->get_meta( 'wf_evs_usps_acting_service', true );
		}
		if ( '' != $wf_usps_acting_service ) {
			$shipping_method = $wf_usps_acting_service;
		}
	
		if ( 'ExpressMailIntl' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority Mail Express' ) ) {
			return 'PRIORITY EXPRESS INTERNATIONAL';
		} elseif ( 'PriorityMailIntl' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'Priority Mail International' ) ) {
			return 'PRIORITY INTERNATIONAL';
		} else if ( 'FirstClassMailIntl' == $usps_defaultPrintService || 0 === strpos( $shipping_method, 'First Class Mail' ) ) {
			return 'FIRST CLASS MAIL';
		} else {
			return 'PRIORITY EXPRESS INTERNATIONAL';
		}
		
	}

	public function wf_get_usps_evs_shipping_service_type( $shipping_method, $order_id = '' ) {
		$usps_settings            = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_defaultPrintService = isset( $usps_settings['defaultPrintService'] ) ? $usps_settings['defaultPrintService'] : 'None';
		$wf_usps_acting_service   = '';
		$shipping_method          = strtoupper( $shipping_method );

		if ( 0 === strpos( $shipping_method, 'PRIORITY MAIL EXPRESS' ) ) {
			$service_type = 'Priority Express';
		} elseif ( 0 === strpos( $shipping_method, 'PRIORITY' ) ) {
			$service_type = 'Priority';
		} elseif ( 0 === strpos( $shipping_method, 'First-Class' ) || 0 === strpos( $shipping_method, 'First Class' ) ) {
			$service_type = 'First Class';
		} elseif ( 0 === strpos( $shipping_method, 'USPS GROUND ADVANTAGE' ) ) {
			$service_type = 'ground advantage';
		} elseif ( 0 === strpos( $shipping_method, 'FIRST CLASS' ) ) {
			$service_type = 'First Class';
		} elseif ( 0 === strpos( $shipping_method, 'MEDIA' ) ) {
			$service_type = 'Media';
		} elseif ( 0 === strpos( $shipping_method, 'LIBRARY' ) ) {
			$service_type = 'Library';
		} elseif ( 0 === strpos( $shipping_method, 'BPM' ) ) {
			$service_type = 'BPM';
		} elseif ( 'None' != $usps_defaultPrintService ) {
			$service_type = $usps_defaultPrintService;
		} else {
			// TODO: Improve by presenting combo box.
			$service_type = 'Priority';
		}
		return $service_type;
	}
	public function wf_get_usps_shipping_service_type( $shipping_method, $order_id = '' ) {
		$usps_settings            = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		$usps_defaultPrintService = isset( $usps_settings['defaultPrintService'] ) ? $usps_settings['defaultPrintService'] : 'None';
		$wf_usps_acting_service   = '';

		if ( '' != $order_id ) {
			$order_data = wc_get_order( $order_id );
			$wf_usps_acting_service = $order_data->get_meta( 'wf_usps_acting_service', true );
		}

		if ( '' != $wf_usps_acting_service ) {
			$shipping_method = $wf_usps_acting_service;
		}

		if ( 'None' != $usps_defaultPrintService ) {
			$service_type = $usps_defaultPrintService;
		} elseif ( 0 === strpos( $shipping_method, 'Priority' ) ) {
			$service_type = 'Priority';
		} elseif ( 0 === strpos( $shipping_method, 'USPS Ground Advantage' ) ) {
			$service_type = 'Ground Advantage';
		} elseif ( 0 === strpos( $shipping_method, 'Standard Post' ) ) {
			$service_type = 'Standard Post';
		} elseif ( 0 === strpos( $shipping_method, 'Media Mail' ) ) {
			$service_type = 'Media Mail';
		} elseif ( 0 === strpos( $shipping_method, 'Library Mail' ) ) {
			$service_type = 'Library Mail';
		} else {
			// TODO: Improve by presenting combo box.
			$service_type = 'Priority';
		}

		return $service_type;
	}

	public function wf_get_shipping_service_data( $order ) {
		//TODO: Take the first shipping method. The use case of multiple shipping method for single order is not handled.
		$shipping_methods = $order->get_shipping_methods();
		if ( ! $shipping_methods ) {
			return false;
		}

		$shipping_method           = array_shift( $shipping_methods );
		$shipping_service_tmp_data = explode( ':', $shipping_method['method_id'] );

		if ( ( count( $shipping_service_tmp_data ) < 2 ) ) {
			$shipping_service_data['shipping_method']  = WF_USPS_ID;
			$shipping_service_data['shipping_service'] = '';
		} else {
			$shipping_service_data['shipping_method']  = $shipping_service_tmp_data[0];
			$shipping_service_data['shipping_service'] = $shipping_service_tmp_data[1];

			if ( false !== strpos( $shipping_method['method_id'], 'express' ) ) {
				$shipping_service_data['box_type'] = 'express';
			} else {
				$shipping_service_data['box_type'] = 'priority';
			}
		}
		return $shipping_service_data;
	}

	public function wf_evs_create_package( $order ) {
		$orderItems = $order->get_items();
		$seller_id = $order->get_meta( 'elex_vendor_id' ) ? $order->get_meta( 'elex_vendor_id' ) : '';
		if ( '' != $seller_id ) {
			// To make it compatible with multivendor add on.
			/** 
			 * Fire a filter hook for selex_get_vendor_address
			 *To make it compatible with multivendor add on.
			 * @since
			 * @param $seller_id
			 */
			$vendor_address = apply_filters( 'elex_get_vendor_address', $seller_id );
			$package['origin']['postcode'] = isset( $vendor_address['vendor_zip'] ) ? $vendor_address['vendor_zip'] : '';    
			$package['origin']['first_name'] = isset( $vendor_address['vendor_fname'] ) ? $vendor_address['vendor_fname'] : '';    
			$package['origin']['last_name'] = isset( $vendor_address['vendor_lname'] ) ? $vendor_address['vendor_lname'] : '';    

			$package['origin']['company'] = isset( $vendor_address['vendor_company'] ) ? $vendor_address['vendor_company'] : '';    
			$package['origin']['address_1'] = isset( $vendor_address['vendor_address1'] ) ? $vendor_address['vendor_address1'] : '';    
			$package['origin']['address_2'] = isset( $vendor_address['vendor_address2'] ) ? $vendor_address['vendor_address2'] : '';    
			$package['origin']['city'] = isset( $vendor_address['vendor_city'] ) ? $vendor_address['vendor_city'] : '';    
			$package['origin']['state'] = isset( $vendor_address['vendor_state'] ) ? $vendor_address['vendor_state'] : '';    
			$package['origin']['email'] = isset( $vendor_address['email'] ) ? $vendor_address['email'] : '';    
			$package['origin']['phone'] = isset( $vendor_address['vendor_phone'] ) ? $vendor_address['vendor_phone'] : '';    
			$package['origin']['country'] = isset( $vendor_address['vendor_country'] ) ? $vendor_address['vendor_country'] : '';    

		}
		foreach ( $orderItems as $orderItem ) {
			$item_id           = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
			$product_data      = wc_get_product( $item_id );
			$items[ $item_id ] = array(
				'data'     => $product_data,
				'quantity' => $orderItem['qty'],
			);
		}
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		$package['contents']    = $items;
		$package['destination'] = array(
			'country'   => $order_shipping_country,
			'state'     => $order->shipping_state,
			'postcode'  => $order->shipping_postcode,
			'city'      => $order->shipping_city,
			'address'   => $order->shipping_address_1,
			'address_2' => $order->shipping_address_2,
		);

		return $package;
	}
	public function wf_create_package( $order ) {
		$orderItems = $order->get_items();
		$seller_id = $order->get_meta( 'elex_vendor_id' ) ? $order->get_meta( 'elex_vendor_id' ) : '';

		if ( '' != $seller_id ) {
				// To make it compatible with multivendor add on.
			/** 
			 * Fire a filter hook for selex_get_vendor_address
			 *To make it compatible with multivendor add on.
			 * @since
			 * @param $seller_id
			 */
			$vendor_address = apply_filters( 'elex_get_vendor_address', $seller_id );
			$package['origin']['postcode'] = isset( $vendor_address['vendor_zip'] ) ? $vendor_address['vendor_zip'] : '';    
			$package['origin']['first_name'] = isset( $vendor_address['vendor_fname'] ) ? $vendor_address['vendor_fname'] : '';    
			$package['origin']['last_name'] = isset( $vendor_address['vendor_lname'] ) ? $vendor_address['vendor_lname'] : '';    

			$package['origin']['company'] = isset( $vendor_address['vendor_company'] ) ? $vendor_address['vendor_company'] : '';    
			$package['origin']['address_1'] = isset( $vendor_address['vendor_address1'] ) ? $vendor_address['vendor_address1'] : '';    
			$package['origin']['address_2'] = isset( $vendor_address['vendor_address2'] ) ? $vendor_address['vendor_address2'] : '';    
			$package['origin']['city'] = isset( $vendor_address['vendor_city'] ) ? $vendor_address['vendor_city'] : '';    
			$package['origin']['state'] = isset( $vendor_address['vendor_state'] ) ? $vendor_address['vendor_state'] : '';    
			$package['origin']['email'] = isset( $vendor_address['email'] ) ? $vendor_address['email'] : '';    
			$package['origin']['phone'] = isset( $vendor_address['vendor_phone'] ) ? $vendor_address['vendor_phone'] : '';    
			$package['origin']['country'] = isset( $vendor_address['vendor_country'] ) ? $vendor_address['vendor_country'] : '';    

		}
		foreach ( $orderItems as $orderItem ) {
			$item_id           = $orderItem['variation_id'] ? $orderItem['variation_id'] : $orderItem['product_id'];
			$product_data      = wc_get_product( $item_id );
			$items[ $item_id ] = array(
				'data'     => $product_data,
				'quantity' => $orderItem['qty'],
			);
		}
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		$package['contents']    = $items;
		$package['destination'] = array(
			'country'   => $order_shipping_country,
			'state'     => $order->shipping_state,
			'postcode'  => $order->shipping_postcode,
			'city'      => $order->shipping_city,
			'address'   => $order->shipping_address_1,
			'address_2' => $order->shipping_address_2,
		);

		return $package;
	}

	public function wf_load_order( $orderId ) {
		if ( ! class_exists( 'WC_Order' ) ) {
			return false;
		}
		return ( version_compare( WC()->version, '2.7.0', '<' ) ) ? new WC_Order( $orderId ) : new wf_order( $orderId );
	}

	public function wf_user_check() {
		if ( is_admin() ) {
			return true;
		}
		return false;
	}

	public function getZip4and5( $ToZip ) {
		$Tozip_parts = array_map( 'trim', explode( '-', $ToZip ) );
		return $Tozip_parts;
	}
	public static function wf_usps_get_flat_rate_dimensions() {
		$id                 = isset( $_POST['service'] ) ? esc_html_e( wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['service'] ) ) ) ) : die();
		$flat_rate_services = include  'data-wf-flat-rate-boxes.php' ;
		die( json_encode( $flat_rate_services[ $id ] ) );
	}
	public static function wf_elex_usps_get_preferred_services() {
		isset( $_POST['elex_usps_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['elex_usps_nonce'] ) )  , 'elex_woocommerce_usps_nonce' );
		$package        = array(
			'weight'         => isset( $_POST['usps_evs_manual_weight'] ) ? ( sanitize_text_field( wp_unslash( $_POST['usps_evs_manual_weight'] ) ) ) : '',
			'height'         => isset( $_POST['usps_evs_manual_height'] ) ? ( sanitize_text_field( wp_unslash( $_POST['usps_evs_manual_height'] ) ) ) : '',
			'width'          => isset( $_POST['usps_evs_manual_width'] ) ? ( sanitize_text_field( wp_unslash( $_POST['usps_evs_manual_width'] ) ) ) : '',
			'length'         => isset( $_POST['usps_evs_manual_length'] ) ? ( sanitize_text_field( wp_unslash( $_POST['usps_evs_manual_length'] ) ) ) : [],
			'exra_services' => isset( $_POST['usps_evs_manual_extra_service'] ) ? ( map_deep( wp_unslash( $_POST['usps_evs_manual_extra_service'] ), 'sanitize_text_field' ) ) : array(),
			'order_id'       => isset( $_POST['order_id'] ) ? ( sanitize_text_field( wp_unslash( $_POST['order_id'] ) ) ) : '',
			
		);
		$package['exra_services'] = array_map( 'intval', $package['exra_services'] );

		
		$stored_package = isset( $_POST['stored_package'] ) ? sanitize_text_field( wp_unslash( $_POST['stored_package'] ) ) : array();
		
		( new self() )->wf_elex_usps_get_services( $package, $stored_package , 'package' );

		$response = array(
			'status'  => 'failed',
			'message' => 'Something went wrong try again later.',
		);
	
		die( json_encode( $response ) );
	}
	public function wf_elex_usps_get_services( $package, $stored_package = array() ) {
		require_once 'class-elex-backend-api-request.php';
		$backend_request_object = new ELEX_Shipping_Backend_API_Request();
		if ( 'old_api' === $this->settings['api_mode'] ) {
			$backend_request_object->elex_usps_evs_get_service( $package, $stored_package = array() );
		} else {
			$backend_request_object->elex_usps_auth_get_service( $package, $stored_package = array() );
		}

		
	}
	
	protected function wf_load_product( $product ) {
		if ( ! $product ) {
			return false;
		}
		return ( version_compare( WC()->version, '2.7.0', '<' ) ) ? $product : new wf_product( $product );
	}

	public function get_package_requests( $package ) {
		$girth = '';
		$weight     = $package['weight'];
		$dimensions = array( $package['height'], $package['width'], $package['length'] );
		$size       = 'REGULAR';
		if ( max( $dimensions ) > 12 ) {
			$size = 'LARGE';
		}
		if ( isset( $package['container_name'] ) ) {
			if ( 'RECTANGULAR' == $package['container_name'] ) {
				$girth = '';
			} elseif ( ! empty( $dimensions ) && isset( $dimensions[0] ) && ! empty( $dimensions[0] ) && isset( $dimensions[1] ) && ! empty( $dimensions[1] ) ) {
				$girth = round( ( $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1] ), 1 );
			} else {
				$girth = '';
			}
		}
		$order                  = $this->wf_load_order( $package['order_id'] );
		$order_shipping_country = $order->shipping_country;
		if ( empty( $order_shipping_country ) ) {
			$order_shipping_country = 'US';
		}
		$domestic = in_array( $order_shipping_country, $this->domestic ) ? true : false;
		if ( $domestic ) {
			$request  = '<Package ID="' . $this->generate_package_id( 1, 1, $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
			$request .= '   <Service>' . ( ! $this->settings['shippingrates'] ? 'ONLINE' : $this->settings['shippingrates'] ) . '</Service>' . "\n";
			$request .= '   <ZipOrigination>' . str_replace( ' ', '', strtoupper( $this->settings['origin'] ) ) . '</ZipOrigination>' . "\n";
			$request .= '   <ZipDestination>' . strtoupper( substr( $order->shipping_postcode, 0, 5 ) ) . '</ZipDestination>' . "\n";
			$request .= '   <Pounds>' . floor( 0 ) . '</Pounds>' . "\n";
			$request .= '   <Ounces>' . number_format( $weight , 2 ) . '</Ounces>' . "\n";
			$request .= '   <Container></Container>' . "\n";
			$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
			$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
			$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
			$request .= '   <Girth>' . $girth . '</Girth>' . "\n";
			$request .= '   <Machinable>true</Machinable> ' . "\n";
			$request .= '</Package>' . "\n";
		} else {
			$request  = '<Package ID="' . $this->generate_package_id( 1, 1, $dimensions[2], $dimensions[1], $dimensions[0], $weight ) . '">' . "\n";
			$request .= '   <Pounds>' . floor( 0 ) . '</Pounds>' . "\n";
			$request .= '   <Ounces>' . number_format( $weight , 2 ) . '</Ounces>' . "\n";
			$request .= '   <Machinable>true</Machinable> ' . "\n";
			$request .= '   <MailType>ALL</MailType>' . "\n";
			$request .= '   <ValueOfContents>' . 0 . '</ValueOfContents>' . "\n";
			$request .= '   <Country>' . $this->get_country_name( $order_shipping_country ) . '</Country>' . "\n";

			$request .= '   <Container></Container>' . "\n";
			$request .= '   <Width>' . $dimensions[1] . '</Width>' . "\n";
			$request .= '   <Length>' . $dimensions[2] . '</Length>' . "\n";
			$request .= '   <Height>' . $dimensions[0] . '</Height>' . "\n";
			$request .= '   <Girth>' . $girth . '</Girth>' . "\n";
			$request .= '   <OriginZip>' . str_replace( ' ', '', strtoupper( $this->settings['origin'] ) ) . '</OriginZip>' . "\n";
			$request .= '   <CommercialFlag>' . ( 'ONLINE' == $this->settings['shippingrates'] ? 'Y' : 'N' ) . '</CommercialFlag>' . "\n";
			$request .= '</Package>' . "\n";
		}
		// Compatibility with Multivendor Addon.
		if ( isset( $package['seller_id'] ) && ! empty( $package['seller_id'] ) ) {
			$seller_id  = $package['seller_id'];
			$requests[] = array(
				'request_data' => $request,
				'domestic'     => $domestic,
				'seller_id'    => $seller_id, 
			);
		} else {                 
			$requests[] = array(
				'request_data' => $request,
				'domestic'     => $domestic,
			);
		}
		return $requests;
	}
	public function generate_package_id( $id, $qty, $length, $width, $height, $weight ) {
		return implode( ':', array( $id, $qty, $length, $width, $height, $weight ) );
	}
	public function get_country_name( $code ) {
		/** 
		 * Fire a filter hook for usps_countries
		 *
		 * @since 2002
		 * @param array with country code
		 */
		$countries = apply_filters(
			'usps_countries',
			array(
				'AF' => 'Afghanistan',
				'AX' => '&#197;land Islands',
				'AL' => 'Albania',
				'DZ' => 'Algeria',
				'AD' => 'Andorra',
				'AO' => 'Angola',
				'AI' => 'Anguilla',
				'AQ' => 'Antarctica',
				'AG' => 'Antigua and Barbuda',
				'AR' => 'Argentina',
				'AM' => 'Armenia',
				'AW' => 'Aruba',
				'AU' => 'Australia',
				'AT' => 'Austria',
				'AZ' => 'Azerbaijan',
				'BS' => 'Bahamas',
				'BH' => 'Bahrain',
				'BD' => 'Bangladesh',
				'BB' => 'Barbados',
				'BY' => 'Belarus',
				'BE' => 'Belgium',
				'PW' => 'Belau',
				'BZ' => 'Belize',
				'BJ' => 'Benin',
				'BM' => 'Bermuda',
				'BT' => 'Bhutan',
				'BO' => 'Bolivia',
				'BQ' => 'Bonaire, Saint Eustatius and Saba',
				'BA' => 'Bosnia and Herzegovina',
				'BW' => 'Botswana',
				'BV' => 'Bouvet Island',
				'BR' => 'Brazil',
				'IO' => 'British Indian Ocean Territory',
				'VG' => 'British Virgin Islands',
				'BN' => 'Brunei',
				'BG' => 'Bulgaria',
				'BF' => 'Burkina Faso',
				'BI' => 'Burundi',
				'KH' => 'Cambodia',
				'CM' => 'Cameroon',
				'CA' => 'Canada',
				'CV' => 'Cape Verde',
				'KY' => 'Cayman Islands',
				'CF' => 'Central African Republic',
				'TD' => 'Chad',
				'CL' => 'Chile',
				'CN' => 'China',
				'CX' => 'Christmas Island',
				'CC' => 'Cocos (Keeling) Islands',
				'CO' => 'Colombia',
				'KM' => 'Comoros',
				'CG' => 'Congo (Brazzaville)',
				'CD' => 'Congo (Kinshasa)',
				'CK' => 'Cook Islands',
				'CR' => 'Costa Rica',
				'HR' => 'Croatia',
				'CU' => 'Cuba',
				'CW' => 'Cura&Ccedil;ao',
				'CY' => 'Cyprus',
				'CZ' => 'Czech Republic',
				'DK' => 'Denmark',
				'DJ' => 'Djibouti',
				'DM' => 'Dominica',
				'DO' => 'Dominican Republic',
				'EC' => 'Ecuador',
				'EG' => 'Egypt',
				'SV' => 'El Salvador',
				'GQ' => 'Equatorial Guinea',
				'ER' => 'Eritrea',
				'EE' => 'Estonia',
				'ET' => 'Ethiopia',
				'FK' => 'Falkland Islands',
				'FO' => 'Faroe Islands',
				'FJ' => 'Fiji',
				'FI' => 'Finland',
				'FR' => 'France',
				'GF' => 'French Guiana',
				'PF' => 'French Polynesia',
				'TF' => 'French Southern Territories',
				'GA' => 'Gabon',
				'GM' => 'Gambia',
				'GE' => 'Georgia',
				'DE' => 'Germany',
				'GH' => 'Ghana',
				'GI' => 'Gibraltar',
				'GR' => 'Greece',
				'GL' => 'Greenland',
				'GD' => 'Grenada',
				'GP' => 'Guadeloupe',
				'GT' => 'Guatemala',
				'GG' => 'Guernsey',
				'GN' => 'Guinea',
				'GW' => 'Guinea-Bissau',
				'GY' => 'Guyana',
				'HT' => 'Haiti',
				'HM' => 'Heard Island and McDonald Islands',
				'HN' => 'Honduras',
				'HK' => 'Hong Kong',
				'HU' => 'Hungary',
				'IS' => 'Iceland',
				'IN' => 'India',
				'ID' => 'Indonesia',
				'IR' => 'Iran',
				'IQ' => 'Iraq',
				'IE' => 'Ireland',
				'IM' => 'Isle of Man',
				'IL' => 'Israel',
				'IT' => 'Italy',
				'CI' => 'Ivory Coast',
				'JM' => 'Jamaica',
				'JP' => 'Japan',
				'JE' => 'Jersey',
				'JO' => 'Jordan',
				'KZ' => 'Kazakhstan',
				'KE' => 'Kenya',
				'KI' => 'Kiribati',
				'KW' => 'Kuwait',
				'KG' => 'Kyrgyzstan',
				'LA' => 'Laos',
				'LV' => 'Latvia',
				'LB' => 'Lebanon',
				'LS' => 'Lesotho',
				'LR' => 'Liberia',
				'LY' => 'Libya',
				'LI' => 'Liechtenstein',
				'LT' => 'Lithuania',
				'LU' => 'Luxembourg',
				'MO' => 'Macao S.A.R., China',
				'MK' => 'Macedonia',
				'MG' => 'Madagascar',
				'MW' => 'Malawi',
				'MY' => 'Malaysia',
				'MV' => 'Maldives',
				'ML' => 'Mali',
				'MT' => 'Malta',
				'MH' => 'Marshall Islands',
				'MQ' => 'Martinique',
				'MR' => 'Mauritania',
				'MU' => 'Mauritius',
				'YT' => 'Mayotte',
				'MX' => 'Mexico',
				'FM' => 'Micronesia',
				'MD' => 'Moldova',
				'MC' => 'Monaco',
				'MN' => 'Mongolia',
				'ME' => 'Montenegro',
				'MS' => 'Montserrat',
				'MA' => 'Morocco',
				'MZ' => 'Mozambique',
				'MM' => 'Myanmar',
				'NA' => 'Namibia',
				'NR' => 'Nauru',
				'NP' => 'Nepal',
				'NL' => 'Netherlands',
				'AN' => 'Netherlands Antilles',
				'NC' => 'New Caledonia',
				'NZ' => 'New Zealand',
				'NI' => 'Nicaragua',
				'NE' => 'Niger',
				'NG' => 'Nigeria',
				'NU' => 'Niue',
				'NF' => 'Norfolk Island',
				'KP' => 'North Korea',
				'NO' => 'Norway',
				'OM' => 'Oman',
				'PK' => 'Pakistan',
				'PS' => 'Palestinian Territory',
				'PA' => 'Panama',
				'PG' => 'Papua New Guinea',
				'PY' => 'Paraguay',
				'PE' => 'Peru',
				'PH' => 'Philippines',
				'PN' => 'Pitcairn',
				'PL' => 'Poland',
				'PT' => 'Portugal',
				'QA' => 'Qatar',
				'RE' => 'Reunion',
				'RO' => 'Romania',
				'RU' => 'Russia',
				'RW' => 'Rwanda',
				'BL' => 'Saint Barth&eacute;lemy',
				'SH' => 'Saint Helena',
				'KN' => 'Saint Kitts and Nevis',
				'LC' => 'Saint Lucia',
				'MF' => 'Saint Martin (French part)',
				'SX' => 'Saint Martin (Dutch part)',
				'PM' => 'Saint Pierre and Miquelon',
				'VC' => 'Saint Vincent and the Grenadines',
				'SM' => 'San Marino',
				'ST' => 'S&atilde;o Tom&eacute; and Pr&iacute;ncipe',
				'SA' => 'Saudi Arabia',
				'SN' => 'Senegal',
				'RS' => 'Serbia',
				'SC' => 'Seychelles',
				'SL' => 'Sierra Leone',
				'SG' => 'Singapore',
				'SK' => 'Slovakia',
				'SI' => 'Slovenia',
				'SB' => 'Solomon Islands',
				'SO' => 'Somalia',
				'ZA' => 'South Africa',
				'GS' => 'South Georgia/Sandwich Islands',
				'KR' => 'South Korea',
				'SS' => 'South Sudan',
				'ES' => 'Spain',
				'LK' => 'Sri Lanka',
				'SD' => 'Sudan',
				'SR' => 'Suriname',
				'SJ' => 'Svalbard and Jan Mayen',
				'SZ' => 'Swaziland',
				'SE' => 'Sweden',
				'CH' => 'Switzerland',
				'SY' => 'Syria',
				'TW' => 'Taiwan',
				'TJ' => 'Tajikistan',
				'TZ' => 'Tanzania',
				'TH' => 'Thailand',
				'TL' => 'Timor-Leste',
				'TG' => 'Togo',
				'TK' => 'Tokelau',
				'TO' => 'Tonga',
				'TT' => 'Trinidad and Tobago',
				'TN' => 'Tunisia',
				'TR' => 'Turkey',
				'TM' => 'Turkmenistan',
				'TC' => 'Turks and Caicos Islands',
				'TV' => 'Tuvalu',
				'UG' => 'Uganda',
				'UA' => 'Ukraine',
				'AE' => 'United Arab Emirates',
				'GB' => 'United Kingdom',
				'US' => 'United States',
				'UY' => 'Uruguay',
				'UZ' => 'Uzbekistan',
				'VU' => 'Vanuatu',
				'VA' => 'Vatican',
				'VE' => 'Venezuela',
				'VN' => 'Vietnam',
				'WF' => 'Wallis and Futuna',
				'EH' => 'Western Sahara',
				'WS' => 'Western Samoa',
				'YE' => 'Yemen',
				'ZM' => 'Zambia',
				'ZW' => 'Zimbabwe',
			)
		);

		if ( isset( $countries[ $code ] ) ) {
			return strtoupper( $countries[ $code ] );
		} else {
			return false;
		}
	}
	protected function get_parsed_xml( $xml ) {
		if ( ! class_exists( 'Wf_Safe_DOMDocument' ) ) {
			include_once  'class-wf-safe-domdocument.php' ;
		}

		libxml_use_internal_errors( true );

		$dom     = new Wf_Safe_DOMDocument();
		$success = $dom->loadXML( $xml );

		if ( ! $success ) {

			return false;
		}

		if ( isset( $dom->doctype ) ) {

			return false;
		}

		return simplexml_import_dom( $dom, 'SimpleXMLElement' );
	}
	public function elex_usps_image_parameters( $usps_printLabelSize, $comact ) {
		$xml_request = '';
		switch ( $usps_printLabelSize ) {
			case 'Compact': 
				$xml_request .= '<ImageParameters>';
				$xml_request .= '<ImageParameter>' . $comact . '</ImageParameter>';
				$xml_request .= '</ImageParameters>';
				break;
			case '4X6LABEL': 
				$xml_request .= '<ImageParameters>';
				$xml_request .= '<ImageParameter>' . '4X6LABEL' . '</ImageParameter>';
				$xml_request .= '</ImageParameters>';
				break;
			case '4X6LABELL': 
				$xml_request .= '<ImageParameters>';
				$xml_request .= '<ImageParameter>' . '4X6LABELL' . '</ImageParameter>';
				$xml_request .= '</ImageParameters>';
				break;
			case '4X6LABELP': 
				$xml_request .= '<ImageParameters>';
				$xml_request .= '<ImageParameter>' . '4X6LABELP' . '</ImageParameter>';
				$xml_request .= '</ImageParameters>';
				break;
			case 'Default':    
			default: 
				$xml_request .= '<ImageParameters />';
				break;
		}
		return $xml_request;
	}
}

new WF_Shipping_USPS_Admin();
