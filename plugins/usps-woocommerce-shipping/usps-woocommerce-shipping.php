<?php
/*
	Plugin Name: ELEX USPS WooCommerce Shipping
	Plugin URI: https://elextensions.com/plugin/woocommerce-usps-shipping-plugin-with-print-label/
	Description: Obtain real time Shipping Rates, Print Shipping labels and Track Shipment via the USPS Shipping API.
	Version: 6.1.2
	WC requires at least: 2.6.0
	WC tested up to: 10.0
	Author: ELEXtensions
	Author URI: https://elextensions.com/
	Copyright: 2018 ELEX.
	https://www.usps.com/webtools/htm/Rate-Calculators-v1-5.htm
	https://www.usps.com/business/web-tools-apis/delivery-confirmation-domestic-shipping-label-api.htm
*/

define( 'CERTIFICATION', false );
define( 'VENDORCODE', '7690' );
define( 'HPOS', true );
define( 'VENDORPRODUCTVERSIONNUMBER', '4.2.7' );

if ( ! defined( 'EH_CRM_MAIN_URL_USPS' ) ) {
	define( 'EH_CRM_MAIN_URL_USPS', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'USPS_PLUGIN_PATH' ) ) {
	define( 'USPS_PLUGIN_PATH', dirname( __FILE__ ) );
}
if ( ! defined( 'EH_CRM_MAIN_CSS_USPS' ) ) {
	define( 'EH_CRM_MAIN_CSS_USPS', EH_CRM_MAIN_URL_USPS . 'resources/css/' );
}
if ( ! defined( 'ELEX_USPS_MAIN_PLUGIN_DIR_PATH' ) ) {
	define( 'ELEX_USPS_MAIN_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'ELEX_USPS_MAIN_PLUGIN_DIR_URL' ) ) {
	define( 'ELEX_USPS_MAIN_PLUGIN_DIR_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'ELEX_USPS_MAIN_PLUGIN_CSS' ) ) {
	define( 'ELEX_USPS_MAIN_PLUGIN_CSS', ELEX_USPS_MAIN_PLUGIN_DIR_URL . 'resources/css/' );
}
if ( ! defined( 'ELEX_USPS_MAIN_PLUGIN_JS' ) ) {
	define( 'ELEX_USPS_MAIN_PLUGIN_JS', ELEX_USPS_MAIN_PLUGIN_DIR_URL . 'resources/js/' );
}

function elex_usps_pre_activation_check() {
	 //check if basic version is there
	if ( is_plugin_active( 'elex-usps-shipping-method/usps-woocommerce-shipping.php' ) ) {
		deactivate_plugins( basename( __FILE__ ) );
		wp_die( esc_html( 'Oops! You tried installing the premium version without deactivating and deleting the basic version. Kindly deactivate and delete USPS(Basic) Woocommerce Extension and then try again', 'wf-usps-woocommerce-shipping' ), '', array( 'back_link' => 1 ) );
	}
}
register_activation_hook( __FILE__, 'elex_usps_pre_activation_check' );


if ( ! defined( 'WF_USPS_ID' ) ) {
	define( 'WF_USPS_ID', 'wf_shipping_usps' );
}

// review component

if ( ! function_exists( 'get_plugin_data' ) ) {
	require_once  ABSPATH . 'wp-admin/includes/plugin.php' ;
}
include_once 'review_and_troubleshoot_notify/review-and-troubleshoot-notify-class.php';
$data                      = get_plugin_data( WP_PLUGIN_DIR . '/' . plugin_basename( __FILE__ ), false, false );
$data['name']              = $data['Name'];
$data['basename']          = plugin_basename( __FILE__ );
$data['rating_url']        = 'https://elextensions.com/plugin/woocommerce-usps-shipping-plugin-with-print-label/#7';
$data['documentation_url'] = 'https://elextensions.com/knowledge-base/set-up-elex-woocommerce-usps-shipping-plugin-with-print-label/';
$data['support_url']       = 'https://support.elextensions.com/';

new Elex_Review_Components( $data );

// new \Elex_Review_Components( $data );

/**
 * Check if WooCommerce is active
 * @since
 */
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) || ( is_multisite() && is_plugin_active_for_network( 'woocommerce/woocommerce.php' ) ) ) {

	/**
	 * WC_USPS class
	 */

	if ( ! class_exists( 'USPS_WooCommerce_Shipping' ) ) {

		class USPS_WooCommerce_Shipping {
		
			const VERSION = '2.0.0';
			const USPS_MIGRATION_KEY = 'USPS_Batch';
			/**
			 * Constructor
			 */
			public function __construct() {
				add_action( 'init', array( self::class, 'elex_usps_migration' ) );
				 add_action( 'init', array( $this, 'init' ) );
				add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'plugin_action_links' ) );
				add_action( 'woocommerce_shipping_init', array( $this, 'shipping_init' ) );
				add_filter( 'woocommerce_shipping_methods', array( $this, 'add_method' ) );
				add_action( 'admin_enqueue_scripts', array( $this, 'scripts' ) );
				add_filter( 'admin_notices', array( $this, 'wf_usps_key_check' ), 99 );
				add_action( 'wp_ajax_elex_usps_get_debug_logs', array( $this, 'elex_usps_get_debug_logs' ) );
				add_action( 'wp_enqueue_scripts', array( $this, 'elex_usps_console_message' ) );
				if ( is_admin() ) {
					$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
					
					add_action( 'admin_footer', array( $this, 'wf_add_bulk_action_links' ), 10 ); //to add bulk option to orders page
					
					add_action( 'woocommerce_admin_order_actions_end', array( $this, 'wf_add_print_label_buttons' ) ); //to add print option at the end of each orders in orders page
					

				}
			}

			public static function elex_usps_migration() {
				$usps_current_batch = 1;
				$usps_batch_no = get_option( self::USPS_MIGRATION_KEY, 0 );
				while ( $usps_batch_no < $usps_current_batch ) {
					$usps_batch_no++;
					$usps_method = 'usps_upgrade_' . $usps_batch_no;

					if ( method_exists( self::class, $usps_method ) ) {
						self::{$usps_method}();
					}
					update_option( self::USPS_MIGRATION_KEY, $usps_current_batch );
				}

			}

			public static function usps_upgrade_1() {
					$usps_options = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
				if ( isset( $usps_options['boxes'] ) ) {
					$count_value = count( $usps_options['boxes'] );
					for ( $i = 0;$i < $count_value;$i++ ) {
						if ( isset( $usps_options['boxes'][ $i ]['box_type'] ) && 'pre' === $usps_options['boxes'][ $i ]['box_type'] ) {
							unset( $usps_options['boxes'][ $i ] );
						}
					}
					update_option( 'woocommerce_' . WF_USPS_ID . '_settings', $usps_options );
				}
				if ( null !== $usps_options ) {
					$usps_options['api_mode'] = 'old_api';
				}
				$flate_rate_boxes = array(
					array(
						'name' => 'Flat Rate Envelope',
						'outer_length' => 12.5,
						'outer_width' => 9.5,
						'outer_height' => 0.5,
						'inner_length' => 12.5,
						'inner_width' => 9.5,
						'inner_height' => 0.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Legal Flat Rate Envelope',
						'outer_length' => 15,
						'outer_width' => 9.5,
						'outer_height' => 0.5,
						'inner_length' => 15,
						'inner_width' => 9.5,
						'inner_height' => 0.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Padded Flat Rate Envelope',
						'outer_length' => 12.5,
						'outer_width' => 9.5,
						'outer_height' => 0.5,
						'inner_length' => 12.5,
						'inner_width' => 9.5,
						'inner_height' => 0.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Small Flat Rate Box',
						'outer_length' => 8.625,
						'outer_width' => 5.375,
						'outer_height' => 1.625,
						'inner_length' => 8.625,
						'inner_width' => 5.375,
						'inner_height' => 1.625,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Medium Flat Rate Box-A',
						'outer_length' => 11,
						'outer_width' => 8.5,
						'outer_height' => 5.5,
						'inner_length' => 11,
						'inner_width' => 8.5,
						'inner_height' => 5.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Medium Flat Rate Box-B',
						'outer_length' => 13.625,
						'outer_width' => 11.875,
						'outer_height' => 3.375,
						'inner_length' => 13.625,
						'inner_width' => 11.875,
						'inner_height' => 3.375,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Large Flat Rate Box',
						'outer_length' => 11.75,
						'outer_width' => 12,
						'outer_height' => 5.5,
						'inner_length' => 11.75,
						'inner_width' => 12,
						'inner_height' => 5.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'APO/FPO/DPO Flat Rate Box',
						'outer_length' => 11.75,
						'outer_width' => 12,
						'outer_height' => 5.5,
						'inner_length' => 11.75,
						'inner_width' => 12,
						'inner_height' => 5.5,
						'box_weight' => 1,
						'max_weight' => 70,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'dom',
					),
					array(
						'name' => 'Flat Rate Envelope (Intl)',
						'outer_length' => 12.5,
						'outer_width' => 9.5,
						'outer_height' => 0.5,
						'inner_length' => 12.5,
						'inner_width' => 9.5,
						'inner_height' => 0.5,
						'box_weight' => 1,
						'max_weight' => 4,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
					array(
						'name' => 'Small Flat Rate Box (Intl)',
						'outer_length' => 8.625,
						'outer_width' => 5.375,
						'outer_height' => 1.625,
						'inner_length' => 8.625,
						'inner_width' => 5.375,
						'inner_height' => 1.625,
						'box_weight' => 1,
						'max_weight' => 4,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
					array(
						'name' => 'Medium Flat Rate Box-A (Intl)',
						'outer_length' => 11,
						'outer_width' => 8.5,
						'outer_height' => 5.5,
						'inner_length' => 11,
						'inner_width' => 8.5,
						'inner_height' => 5.5,
						'box_weight' => 1,
						'max_weight' => 20,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
					array(
						'name' => 'Medium Flat Rate Box-B (Intl)',
						'outer_length' => 13.625,
						'outer_width' => 11.875,
						'outer_height' => 3.375,
						'inner_length' => 13.625,
						'inner_width' => 11.875,
						'inner_height' => 3.375,
						'box_weight' => 1,
						'max_weight' => 20,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
					array(
						'name' => 'Large Flat Rate Box (Intl)',
						'outer_length' => 11.75,
						'outer_width' => 12,
						'outer_height' => 5.5,
						'inner_length' => 11.75,
						'inner_width' => 12,
						'inner_height' => 5.5,
						'box_weight' => 1,
						'max_weight' => 20,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
					array(
						'name' => 'Large Flat Rate Box-B (Intl)',
						'outer_length' => 23.6875,
						'outer_width' => 11.75,
						'outer_height' => 3,
						'inner_length' => 23.6875,
						'inner_width' => 11.75,
						'inner_height' => 3,
						'box_weight' => 1,
						'max_weight' => 20,
						'is_enabled' => false,
						'is_letter' => false,
						'box_type' => 'pre',
						'type' => 'int',
					),
				);
				if ( ! empty( $usps_options['boxes'] ) ) {
					foreach ( $usps_options['boxes'] as &$value ) {
						$value['box_type'] = 'user_define';
						$value['is_enabled'] = true;
						$value['type'] = 'none';
					}
					$usps_options['boxes'] = array_merge( $flate_rate_boxes, $usps_options['boxes'] );
				} else {
					$usps_options['boxes'] = $flate_rate_boxes;
				}
				
				if ( isset( $usps_options['selected_flat_rate_boxes'] ) && is_array( $usps_options['selected_flat_rate_boxes'] ) ) {
					foreach ( $usps_options['selected_flat_rate_boxes'] as $key => $box ) {
						if ( 'd13' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_EXPRESS_MAIL']['13']['enabled'] = true;
						} elseif ( 'd30' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Legal Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_EXPRESS_MAIL']['30']['enabled'] = true;
						} elseif ( 'd62' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Padded Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_EXPRESS_MAIL']['62']['enabled'] = true;
						} elseif ( 'd16' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['16']['enabled'] = true;
						} elseif ( 'd28' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Small Flat Rate Box' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['28']['enabled'] = true;
						} elseif ( 'd17' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Medium Flat Rate Box-B' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['17']['enabled'] = true;
						} elseif ( 'd22' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Large Flat Rate Box' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['22']['enabled'] = true;
						} elseif ( 'd29' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Padded Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['29']['enabled'] = true;
						} elseif ( 'd38' == $box ) {
							$usps_options['services']['D_PRIORITY_MAIL']['38']['enabled'] = true;
						} elseif ( 'd40' == $box ) {
							$usps_options['services']['D_PRIORITY_MAIL']['40']['enabled'] = true;
						} elseif ( 'd42' == $box ) {
							$usps_options['services']['D_PRIORITY_MAIL']['42']['enabled'] = true;
						} elseif ( 'd44' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Legal Flat Rate Envelope' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['D_PRIORITY_MAIL']['44']['enabled'] = true;
						} elseif ( 'i17' == $box ) {
							$usps_options['services']['I_EXPRESS_MAIL']['17']['enabled'] = true;
						} elseif ( 'i10' == $box ) {
							$usps_options['services']['I_EXPRESS_MAIL']['10']['enabled'] = true;
						} elseif ( 'i8' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Flat Rate Envelope (Intl)' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['I_PRIORITY_MAIL']['8']['enabled'] = true;
						} elseif ( 'i29' == $box ) {
							$usps_options['services']['I_PRIORITY_MAIL']['29']['enabled'] = true;
						} elseif ( 'i16' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Small Flat Rate Box (Intl)' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['I_PRIORITY_MAIL']['16']['enabled'] = true;
						} elseif ( 'i9' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Medium Flat Rate Box-B (Intl)' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['I_PRIORITY_MAIL']['9']['enabled'] = true;
						} elseif ( 'i11' == $box ) {
							foreach ( $usps_options['boxes'] as &$value ) {
								if ( 'Large Flat Rate Box (Intl)' == $value['name'] ) {
									$value['is_enabled'] = true;
								}
							}
							$usps_options['services']['I_PRIORITY_MAIL']['11']['enabled'] = true;
						}       
					}   
				}

				
				update_option( 'woocommerce_' . WF_USPS_ID . '_settings', $usps_options );
			}

			/**
			 * Localisation
			 */
			public function init() {
				if ( ! class_exists( 'Wf_Order' ) ) {
					include_once 'includes/class-wf-legacy.php';
				}
				$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
				if ( is_admin() ) {
					
					if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
						include_once  'includes/class-wf-tracking-admin.php' ;
					} else {
						include_once  'includes/class-auth-tracking-admin.php' ;
					}
						
					

					// WF Print Shipping Label.
					include_once  'includes/class-wf-shipping-usps-admin.php' ;

					include_once  'includes/class-elex-usps-common-options.php' ;

					//include api manager
					include_once  'includes/wf_api_manager/wf-api-manager-config.php' ;
					load_plugin_textdomain( 'wf-usps-woocommerce-shipping', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
				}
				if ( isset( $usps_settings['product_page_shipping_calculator_position'] ) && 'none' !== $usps_settings['product_page_shipping_calculator_position'] ) {
			   
					  include_once 'includes/product-page-shipping-calculator/class-elex-usps-product-page-shipping-calculator.php' ;
			   
				}
			}

			public function elex_usps_console_message() {
				wp_enqueue_script( 'elex_usps_console_debug_logs', plugins_url( '/resources/js/debug_notice.js', __FILE__ ), array( 'jquery', 'react', 'react-dom', 'wp-util', 'wp-element' ), self::VERSION, true );
				wp_localize_script( 
					'elex_usps_console_debug_logs', 
					'elex_usps_console', 
					array(
						'ajax_url' => admin_url( 'admin-ajax.php' ),
						'nonce'    => wp_create_nonce( 'elex_usps_console_nonce' ),
					) 
				);
			}

			public function elex_usps_get_debug_logs() {
				try {
					check_ajax_referer( 'elex_usps_console_nonce', '_ajax_nonce' );
					$logs_array = array();
					$usps_settings_value = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
					if ( null !== $usps_settings_value && 'yes' === $usps_settings_value['debug_mode'] ) {
						$logs_array = array(
							'elex_usps_debug_logs' => wc()->session->get( 'elex_usps_debug_message' ),
						);
						wc()->session->set( 'elex_usps_debug_message', null );
					}
					wp_send_json_success( $logs_array );

				} catch ( Exception $e ) {
					wp_send_json_error();
				}
			}
			public function wf_add_bulk_action_links() {
				global $post_type;
				$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
				
				if ( 'wc-orders' == $page || 'shop_order' === $post_type ) {
					?>
					<script type="text/javascript">
						jQuery(document).ready(function() {
							jQuery('<option>').val('create_shipment_usps').text('<?php esc_html_e( 'Create USPS Shipment', 'wf-usps-woocommerce-shipping' ); ?>').appendTo("select[name='action']");
							jQuery('<option>').val('create_shipment_usps').text('<?php esc_html_e( 'Create USPS Shipment', 'wf-usps-woocommerce-shipping' ); ?>').appendTo("select[name='action2']");
						});
					</script>
					<?php
				}
			}

			public  function wf_load_order( $orderId ) {
				if ( ! class_exists( 'WC_Order' ) ) {
					return false;
				}
				return ( version_compare( WC()->version, '2.7.0', '<' ) ) ? new WC_Order( $orderId ) : new Wf_Order( $orderId );
			}


			public  function wf_add_print_label_buttons( $order ) {
				$order = $this->wf_load_order( $order );
				$order_data      = wc_get_order( $order->id );
				global $post;
				$shipmentIds   = $order_data->get_meta( 'wf_woo_usps_shipmentId', false );
				$usps_shipment = $order_data->get_meta( 'usps_label_details_array', true );
				if ( ! empty( $usps_shipment ) ) {
					$i = 0;
					foreach ( $usps_shipment as $shipment_id => $usps_label_details ) {
						$download_url = admin_url( '/?wf_usps_printlabel=' . base64_encode( $order_data->get_id() . '|' . $shipment_id ) );
						$i++;
						?>
						<a disabled class="button tips " target="_blank" data-tip="<?php esc_attr_e( 'Download usps Label', 'wf-usps-woocommerce-shipping' ); ?>" href="<?php echo esc_html( $download_url ); ?>">
							<img src="<?php echo  esc_html_e( untrailingslashit( plugins_url( '/', __FILE__ ) ) ) . '/resources/images/usps.png'; ?>" alt="<?php esc_attr_e( 'Print Shipping Label', 'wf-woocommerce-packing-list' ); ?>" width="14" />
						</a>
						<?php
					}
				}
			}


				/**
				 * Plugin page links
				 */
			public function plugin_action_links( $links ) {
				$plugin_links = array(
					'<a href="' . admin_url( 'admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' ) . '">' . __( 'Settings', 'wf-usps-woocommerce-shipping' ) . '</a>',
					'<a href="https://elextensions.com/documentation/#elex-usps" target="_blank">' . __( 'Documentation', 'wf-usps-woocommerce-shipping' ) . '</a>',
					'<a href="https://elextensions.com/support/" target="_blank">' . __( 'Support', 'wf-usps-woocommerce-shipping' ) . '</a>',
				);
				return array_merge( $plugin_links, $links );
			}

				/**
				 * Load gateway class
				 */
			public function shipping_init() { 
				wp_enqueue_style( 'wf-common-style', plugins_url( '/resources/css/wf_usps_common_style.css', __FILE__ ), array(), '1.0' );
				$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
				
				if ( isset( $usps_settings['api_mode'] ) && 'old_api' == $usps_settings['api_mode'] ) {
					include_once  'includes/class-wf-tracking-admin.php' ;
				} else {
					include_once  'includes/class-auth-tracking-admin.php' ;
				}
				
				include_once  'includes/class-elex-api-request.php' ;
				include_once  'includes/class-wf-shipping-usps.php' ;
			}

				/**
				 * Add method to WC
				 */
			public function add_method( $methods ) {
				$methods[] = 'WF_Shipping_USPS';
				return $methods;
			}

				/**
				 * Enqueue scripts
				 */
			public function scripts() {
				 wp_enqueue_script( 'jquery' );
				wp_enqueue_script( 'jquery-ui-sortable' );
				wp_enqueue_script( 'common-script', plugins_url( '/resources/js/wf_common.js', __FILE__ ), array( 'jquery' ), '1.0' );
				wp_localize_script(
					'common-script',
					'elex_usps_ajaxurl_object',
					array(
						'ajax_url' => admin_url( 'admin-ajax.php' ),
						'nonce'    => wp_create_nonce( 'elex_usps_nonce' ),
					)
				);
				wp_enqueue_style( 'wf-common-style', plugins_url( '/resources/css/wf_usps_common_style.css', __FILE__ ), array(), '1.0' );
			}

			public function wf_usps_key_check() {
				$activation_check = get_option( 'usps_activation_status', 'no_key' );
				if ( empty( $activation_check ) || 'active' !== $activation_check ) {
				$text1 = __( 'license key', 'wf-usps-woocommerce-shipping' );
				$url   = admin_url( 'admin.php?page=wc-settings&tab=shipping&section=wf_shipping_usps' );
			
				$plugin = __( 'ELEX USPS WooCommerce Shipping plugin', 'wf-usps-woocommerce-shipping' );
			
					?>
				<div id="message" class="error notice  is-dismissible" style=" background-color: #FFE4E5 !important; border-color: #ED1F24 !important;">
					<p>
						<?php /* Translators: %s: ELEXtensions Support URL */ ?>    
						<?php printf( esc_html__( '%1$s - Your license may have expired or not been activated. Please update your %2$s to enjoy the benefits of latest updates and stability improvements.', 'wf-usps-woocommerce-shipping' ), '<b>' . esc_html( $plugin ) . '</b>' , '<a  target="_blank" href="' . esc_url( $url ) . '">' . esc_html( $text1 ) . '</a>' ); ?>
					</p>
				</div>
				<?php
				}
				
			}
		}
			new USPS_WooCommerce_Shipping();
	}

	// High performance order tables compatibility.
	add_action(
		'before_woocommerce_init',
		function() {
			if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			}
		} 
	);
}
	//USPS SCAN Form
	add_action( 'admin_menu', 'register_elex_usps_scan_form_page' );

function register_elex_usps_scan_form_page() {
	add_submenu_page( 'woocommerce', 'USPS Scan Form', 'USPS SCAN Form', 'manage_woocommerce', 'usps_scan_form', 'elex_usps_scan_form_callback' );
}
function elex_usps_scan_form_callback() {
	$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
	if ( 'old_api' == $usps_settings['api_mode'] ) {
	include_once  'includes/html-scan-form.php' ;

	} else {
		include_once 'includes/html-auth-scan-form.php';
	}
	


}


	add_action( 'wp_ajax_wf_usps_get_flat_rate_dimensions', array( 'WF_Shipping_USPS_Admin', 'wf_usps_get_flat_rate_dimensions' ) );
	add_action( 'wp_ajax_wf_elex_usps_get_preferred_services', array( 'WF_Shipping_USPS_Admin', 'wf_elex_usps_get_preferred_services' ) );
			
				// delete_option('usps_evs_label_image');
