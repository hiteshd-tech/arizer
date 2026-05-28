<?php // phpcs:ignore WordPress.NamingConventions

/**
 * Premium version class
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\yith-woocommerce-eu-vat\lib
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'YITH_YWEV_Backend' ) ) {
	/**
	 * Admin class.
	 * The class manage all the admin behaviors.
	 *
	 * @since 1.0.0
	 */
	class YITH_YWEV_Backend {

		/**
		 * Single instance of the class
		 *
		 * @var instance
		 * @since 1.0.0
		 */
		protected static $instance;

		/**
		 * Returns single instance of the class
		 *
		 * @since 1.0.0
		 */
		public static function get_instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor
		 *
		 * @access public
		 * @since  1.0.0
		 */
		public function __construct() {
			$this->includes();
			$this->init_hooks();
		}

		/**
		 * Includes
		 *
		 * @return void
		 */
		public function includes() {

		}

		/**
		 * Init_hooks
		 *
		 * @return void
		 */
		public function init_hooks() {
			// Actions.
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_style', ) );

			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts', ) );

			/**
			 * On plugin init check query vars for commands to import default tax rates
			 */
			add_action( 'admin_init', array( $this, 'check_import_actions', ) );

			add_action( 'wp_ajax_import_tax_rates', array( $this, 'check_import_actions' ) );
			add_action( 'wp_ajax_nopriv_import_tax_rates', array( $this, 'check_import_actions' ) );

			add_action( 'yit_framework_after_print_wc_panel_content', array( $this, 'add_import_taxes_button' ) );

			/**
			 * Add metabox on order, to let vendor add order tracking code and carrier
			 */
			add_action( 'add_meta_boxes', array( $this, 'add_eu_vat_metabox' ) );

			add_filter( 'woocommerce_maxmind_geolocation_update_database_periodically', array( $this, 'download_maxmind_db' ) );

			add_filter( 'woocommerce_customer_meta_fields', array( $this, 'customize_admin_user_fields' ) );

			add_filter( 'woocommerce_ajax_get_customer_details', array( $this, 'get_eu_vat_admin_user_fields' ), 10, 3 );

			add_filter( 'ywev_is_not_vat_number_data', array( $this, 'ywev_is_not_vat_number_data' ), 10, 2 );

			add_action( 'yith_ywev_print_threshold_field', array( $this, 'print_threshold_field' ) );

			add_action( 'yith_ywev_reports_panel_oss', array( $this, 'get_oss_report' ) );

			add_action( 'yith_ywev_reports_panel_ioss', array( $this, 'get_ioss_report' ) );

			add_action( 'admin_action_ywev_export_oss_report', array( $this, 'export_csv_oss_report' ) );
			add_action( 'admin_action_ywev_export_oss_report_by_order', array( $this, 'export_csv_oss_report_by_order' ) );

			add_action( 'admin_action_ywev_export_ioss_report', array( $this, 'export_csv_ioss_report' ) );
			add_action( 'admin_action_ywev_export_ioss_report_by_order', array( $this, 'export_csv_ioss_report_by_order' ) );

			add_action( 'ywev_empty_table_state_action', array( $this, 'display_empty_table_state_view' ) );

			add_action( 'ywev_empty_tax_table_state_action', array( $this, 'display_empty_tax_table_state_view' ) );

			add_action( 'woocommerce_order_status_completed', array( $this, 'update_oss_threshold_option' ) );

			add_action( 'woocommerce_order_status_refunded', array( $this, 'update_oss_threshold_option_order_refund' ) );

			add_action( 'woocommerce_order_partially_refunded', array( $this, 'update_oss_threshold_option_partial_refund' ), 10, 2 );

			add_action( 'wp_ajax_update_oss_threshold', array( $this, 'force_update_oss_threshold_option_ajax' ) );
			add_action( 'wp_ajax_nopriv_update_oss_threshold', array( $this, 'force_update_oss_threshold_option_ajax' ) );

		}

		/**
		 * Enqueue_style
		 * Enqueue admin styles and scripts
		 *
		 * @param hook_suffix mixed $hook_suffix hook_suffix.
		 * @access public
		 * @return void
		 * @since  1.0.0
		 */
		public function enqueue_style( $hook_suffix ) {

			if ( 'yith-plugins_page_yith_woocommerce_eu_vat' !== $hook_suffix ) {
				return;
			}

			wp_enqueue_style( 'ywev-admin', YITH_YWEV_ASSETS_URL . '/css/ywev-admin.css', array(), '1.0' );
		}

		/**
		 * Enqueue_scripts
		 *
		 * @param hook_suffix mixed $hook_suffix hook_suffix.
		 * @return void
		 */
		public function enqueue_scripts( $hook_suffix ) {
			if ( 'yith-plugins_page_yith_woocommerce_eu_vat' !== $hook_suffix ) {
				return;
			}

			wp_register_script ( "ywev-backend",
				YITH_YWEV_SCRIPT_URL . yit_load_js_file ( 'ywev-backend.js' ),
				array(
					'jquery',
					'jquery-blockui',
				),
				YITH_YWEV_VERSION,
				true );

			wp_localize_script ( 'ywev-backend', 'ywev_data',
				array(
					'ajax_url' => admin_url( 'admin-ajax.php' ),
					'import_taxes_modal'                => array(
						'title'   => esc_html__( 'Import tax rates', 'yith-woocommerce-eu-vat' ),
						'content' => yith_ywev_get_view_html( 'modals/import-taxes/content.php' ),
						'footer'  => yith_ywev_get_view_html( 'modals/import-taxes/footer.php' ),
					),
			) );

			wp_enqueue_script ( "ywev-backend" );

			if ( ( isset( $_REQUEST['page'] ) && 'yith_woocommerce_eu_vat' === $_REQUEST['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				wp_register_script(
					'ywev-modules',
					YITH_YWEV_SCRIPT_URL . yit_load_js_file( 'ywev-modules.js' ),
					array(
						'jquery',
					),
					YITH_YWEV_VERSION,
					true
				);

				wp_localize_script(
					'ywev-modules',
					'ywev_modules_data',
					array(
						'ajaxurl'     => admin_url( 'admin-ajax.php' ),
						'nonces'      => array(
							'modulesAction' => wp_create_nonce( YITH_YWEV_Modules::AJAX_ACTION ),
						),
						'blockParams' => array(
							'message'         => '',
							'blockMsgClass'   => 'yith-ywev-block-ui-element',
							'css'             => array(
								'border'     => 'none',
								'background' => 'transparent',
							),
							'overlayCSS'      => array(
								'background' => '#ffffff',
								'opacity'    => '0.7',
							),
							'ignoreIfBlocked' => false,
						),
					)
				);

				wp_enqueue_script( 'ywev-modules' );
			}

		}

		/**
		 * Check_import_actions
		 * On plugin init check query vars for commands to import default tax rates
		 */
		public function check_import_actions() {

			if ( ! isset( $_POST['tax_type'] ) ) { //phpcs:ignore WordPress.Security.NonceVerification
				return;
			}

			if ( 'standard' === $_POST['tax_type'] ) { //phpcs:ignore WordPress.Security.NonceVerification
				YITH_Tax_Rates::get_instance()->install_standard_rates();
			}

			if ( 'reduced' === $_POST['tax_type'] ) { //phpcs:ignore WordPress.Security.NonceVerification
				YITH_Tax_Rates::get_instance()->install_reduced_rates();
			}

			wp_send_json_success();
		}

		/**
		 * Adds "Create rule" button in the table
		 */
		public function add_import_taxes_button() {
			global $current_screen;

			if ( ! isset( $_GET['tab'] ) || 'tax' !== $_GET['tab'] || 'yith-plugins_page_yith_woocommerce_eu_vat' !== $current_screen->id ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}

			?>
			<script type="text/javascript">
                jQuery(function () {
                    jQuery('#yith_woocommerce_eu_vat_tax h1.yith-plugin-fw__panel__content__page__title').after("<a class='button yith-plugin-fw__button--primary yith-ywev-import-tax-rates' href='#'><?php echo esc_html_x( 'Import tax rates', '[ADMIN] Import tax rates button in the tax table', 'yith-woocommerce-eu-vat' ); ?></a>");
                });
			</script>
			<?php
		}

		/**
		 *  Add a metabox on backend order page to display the EU VAT info
		 *
		 * @since  1.0
		 * @access public
		 * @return void
		 */
		public function add_eu_vat_metabox( $post_type ) {
			if ( in_array( $post_type, array( wc_get_page_screen_id( 'shop-order' ), 'shop_order' ), true ) ) {
				add_meta_box(
					'ywev-order-data',
					esc_html__( 'EU VAT', 'yith-woocommerce-eu-vat' ),
					array(
						$this,
						'show_eu_vat_metabox',
					),
					$post_type,
					'side',
					'high'
				);
			}
		}

		/**
		 * Show data stored during che checkout process
		 *
		 * @param WP_Post $post the order object that is currently shown.
		 *
		 * @since  1.0
		 * @access public
		 * @return void
		 */
		public function show_eu_vat_metabox( $post ) {

			$post_id       = $post instanceof WP_Post ? $post->ID : $post->get_id();
			$order         = wc_get_order( $post_id );
			$eu_vat_data   = array();
			$is_vat_exempt = is_object( $order ) ? $order->get_meta( 'is_vat_exempt' ) : '';

			if ( 'yes' === $is_vat_exempt ) {

				$eu_vat_data['eu_vat_amount']     = $order->get_meta( 'ywev_vat_exemption_amount', true );
				$eu_vat_data['vat_number']        = $order->get_meta( 'yweu_billing_vat', true );
				$eu_vat_data['country_confirmed'] = $order->get_meta( 'ywev_country_confirmed', true );

				$eu_vat_data['Localization']                = array();
				$eu_vat_data['Localization']['COUNTRY']     = $order->get_meta( '_billing_country', true );
				$eu_vat_data['Localization']['GEO_COUNTRY'] = $order->get_meta( 'ywev_GEO_COUNTRY', true );
				$eu_vat_data['Localization']['IP_ADDRESS']  = $order->get_meta( 'ywev_IP_ADDRESS', true );
				$eu_vat_data['Localization']['STATE']       = $order->get_meta( 'ywev_STATE', true );
				$eu_vat_data['Localization']['POST_CODE']   = $order->get_meta( 'ywev_POST_CODE', true );
				$eu_vat_data['Localization']['IP_ADDRESS']  = $order->get_meta( 'ywev_IP_ADDRESS', true );

				$reverse_charge_amount = ( ! empty( $eu_vat_data['eu_vat_amount'] ) && ( $eu_vat_data['eu_vat_amount'] > 0 ) ) ? $eu_vat_data['eu_vat_amount'] : 0;
				/**
				 * APPLY_FILTERS: ywev_is_not_vat_number_data
				 *
				 * Filters the order VAT number.
				 *
				 * @param string   VAT number
				 * @param WC_Order $order The order.
				 *
				 * @return string
				 *
				 */
				$vat_number = $eu_vat_data['vat_number'] ? $eu_vat_data['vat_number'] : apply_filters( 'ywev_is_not_vat_number_data', '', $order );

				if ( $order->get_meta( 'ywev_vat_ioss_exemption_amount', true ) ) {
					$vat_number = esc_html__( 'Exempted by IOSS', 'yith-woocommerce-eu-vat' );
				}

				$customer_country = $eu_vat_data['Localization']['COUNTRY'] ? $eu_vat_data['Localization']['COUNTRY'] : '';
				$geo_country      = $eu_vat_data['Localization']['GEO_COUNTRY'] ? $eu_vat_data['Localization']['GEO_COUNTRY'] : '';
				$ip_address       = $eu_vat_data['Localization']['IP_ADDRESS'] ? $eu_vat_data['Localization']['IP_ADDRESS'] : '';

				$country_confirmed = $eu_vat_data['country_confirmed'] ? $eu_vat_data['country_confirmed'] : '';

				$user = $order->get_user();

				// Store the vat number in the user account.
				if ( is_object( $user ) && $user->ID ) {

					$user_stored_vat_number = get_user_meta( $user->ID, 'billing_yweu_vat', true );

					if ( ! $user_stored_vat_number ) {
						update_user_meta( $user->ID, 'billing_yweu_vat', $vat_number );
					}
				}

				?>

				<div class="eu-vat-information">
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'VAT number: ', 'yith-woocommerce-eu-vat' ); ?></span>
						<span style="float:right"><?php echo esc_attr( $vat_number ); ?></span>
					</div>
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'Reverse charge amount: ', 'yith-woocommerce-eu-vat' ); ?></span>
						<span style="float:right"><?php echo wp_kses( wc_price( $reverse_charge_amount ), 'post' ); ?></span>
					</div>
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'Customer country: ', 'yith-woocommerce-eu-vat' ); ?></span>
						<span style="float:right"><?php echo ( isset( WC()->countries->countries[ $customer_country ] ) ? esc_attr( WC()->countries->countries[ $customer_country ] ) : '' ); ?></span>
					</div>
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'Geolocalized country: ', 'yith-woocommerce-eu-vat' ); ?></span>
						<span style="float:right">
							<?php
							if ( isset( WC()->countries->countries[ $geo_country ] ) ) {
								echo esc_attr( WC()->countries->countries[ $geo_country ] );
							}
							?>
								</span>
					</div>
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'Customer IP address: ', 'yith-woocommerce-eu-vat' ); ?></span>
						<span style="float:right"><?php echo esc_attr( $ip_address ); ?></span>
					</div>
					<?php if ( $country_confirmed ) : ?>
						<div style="overflow: hidden; padding: 5px 0">
							<span
								style="float:left"><?php esc_html_e( 'The customer manually confirmed his/her country', 'yith-woocommerce-eu-vat' ); ?></span>
						</div>
					<?php else : ?>
						<div style="overflow: hidden; padding: 5px 0">
							<span
								style="float:left"><?php esc_html_e( 'The customer did NOT confirm his/her country', 'yith-woocommerce-eu-vat' ); ?></span>
						</div>
					<?php endif; ?>
				</div>
				<?php
			} else {
				// We copy anyway the non valid VAT number to the default field
				$vat_number = $order->get_meta( '_billing_yweu_vat', true );
				$order->update_meta_data( 'yweu_billing_vat', $vat_number );
				$order->save();
				?>
				<div class="eu-vat-information">
					<div style="overflow: hidden; padding: 5px 0">
						<span style="float:left"><?php esc_html_e( 'Reverse charge not applied.', 'yith-woocommerce-eu-vat' ); ?></span>
					</div>
				</div>
				<?php
			}
		}

		/**
		 * Force the download of Maxmind DB for geolocation
		 *
		 * @return bool
		 */
		public function download_maxmind_db( ) {
			return true;
		}

		/**
		 * Show the VAT Number field in the customer billing fields from admin side
		 *
		 * @param meta_fields $meta_fields array meta_fields.
		 * @return mixed array
		 */
		public function customize_admin_user_fields( $meta_fields ) {
			$meta_fields['billing']['fields']['billing_yweu_vat'] = array(
				'label'       => esc_html__( 'VAT Number', 'yith-woocommerce-eu-vat' ),
				'description' => '',
			);
			return $meta_fields;
		}

		/**
		 * Get the vat number of the customer in the billing fields of the order page
		 *
		 * @param data     $data array with all user fields.
		 * @param customer $customer object customer.
		 * @param user_id  $user_id the user id user_id.
		 * @return mixed array
		 */
		public function get_eu_vat_admin_user_fields( $data, $customer, $user_id ) {

			$data['billing']['yweu_vat'] = get_user_meta( $user_id, 'billing_yweu_vat', true );

			return $data;

		}

		/**
		 * Ywev_is_not_vat_number_data
		 * If the VAT number is not appearing in the metabox, use the additional meta and update the main one
		 *
		 * @param vat_number mixed $vat_number vat_number.
		 * @param order mixed      $order order.
		 * @return vat_number void
		 */
		public function ywev_is_not_vat_number_data( $vat_number, $order ) {

			$vat_number = $order->get_meta( '_billing_yweu_vat', true );
			$order->update_meta_data( 'yweu_billing_vat', $vat_number );
			$order->save();

			return $vat_number;
		}

		/**
		 * Print the OSS threshold field in the plugin settings
		 *
		 * @param array $args Field Arguments.
		 */
		public function print_threshold_field( $args = array() ) {

			yith_ywev_get_view( 'general-settings/oss-threshold-field.php', compact( 'args' ) );

		}

		/**
		 * Get OSS Report
		 *
		 */
		public function get_oss_report( $args = array() ) {

			if ( 'by_order' === get_option( 'ywev_get_oss_report_type', 'by_order' ) ) {
				yith_ywev_get_view( 'reports/oss.php', compact( 'args' ) );
			} else {
				yith_ywev_get_view( 'reports/oss-by-country.php', compact( 'args' ) );
			}

		}

		/**
		 * Get IOSS Report
		 *
		 */
		public function get_ioss_report( $args = array() ) {

			if ( 'by_order' === get_option( 'ywev_get_ioss_report_type', 'by_order' ) ) {
				yith_ywev_get_view( 'reports/ioss.php', compact( 'args' ) );
			} else {
				yith_ywev_get_view( 'reports/ioss-by-country.php', compact( 'args' ) );
			}

		}

		/**
		 * Manage the CSV export action
		 */
		public function export_csv_oss_report() {

			$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) );
			$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : gmdate( 'Y-m-d', strtotime( 'today' ) );

			$orders = yith_ywev_get_oss_orders( $start_date, $end_date );

			if ( ! empty( $orders ) ) {

				$formatted_taxes     = array();
				$taxes_by_countries  = array();
				$orders_by_countries = array();

				foreach ( $orders as $order_id ) {

					$order = wc_get_order( $order_id );

					$country = $order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country();

					if ( isset( $orders_by_countries[ $country ] ) ) {
						$orders_by_countries[ $country ] = $orders_by_countries[ $country ] + 1;
					} else {
						$orders_by_countries[ $country ] = 1;
					}

					if ( ! isset( $taxes_by_countries[ $country ] ) ) {
						$taxes_by_countries[ $country ] = 0;
					}

					$taxes_by_countries[ $country ] += $order->get_total_tax();

					if ( sizeof( $order->get_refunds() ) > 0 ) {
						$refund_orders_array = $order->get_refunds();

						foreach ( $refund_orders_array as $refund_item ) {
							$taxes_by_countries[ $country ] += $refund_item->get_total_tax();

						}
					}
				}

				foreach ( $taxes_by_countries as $key => $value ) {

					$formatted_taxes[ $key ] = array(
						$key, // Country
						$orders_by_countries[ $key ], //Number of orders
						$value, //Total tax amount (€
					);
				}

				if ( ! empty( $formatted_taxes ) ) {
					$sitename  = sanitize_key( get_bloginfo( 'name' ) );
					$sitename .= ( ! empty( $sitename ) ) ? '-' : '';
					$filename  = $sitename . '-ywev-oss-report-' . gmdate( 'Y-m-d-H-i' ) . '.csv';

					// Add Labels to CSV.
					$formatted_labels[] = array(
						__( 'Country', 'yith-woocommerce-eu-vat' ),
						__( 'Number of orders', 'yith-woocommerce-eu-vat' ),
						__( 'Total tax amount (€)', 'yith-woocommerce-eu-vat' ),
					);

					$formatted_taxes = array_merge( $formatted_labels, $formatted_taxes );

					header( 'Content-Description: File Transfer' );
					header( 'Content-Disposition: attachment; filename=' . $filename );
					header( 'Content-Type: text/xml; charset=' . get_option( 'blog_charset' ), true );

					$df = fopen( 'php://output', 'w' );

					foreach ( $formatted_taxes as $row ) {
						fputcsv( $df, $row, ';' );
					}

					fclose( $df ); //phpcs:ignore
				}
			}

			die();

		}

		/**
		 * Manage the CSV export action
		 */
		public function export_csv_oss_report_by_order() {

			$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) );
			$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : gmdate( 'Y-m-d', strtotime( 'today' ) );

			$oss_orders = yith_ywev_get_oss_orders( $start_date, $end_date );

			if ( ! empty( $oss_orders ) ) {

				foreach ( $oss_orders as $key => $order_id ) {

					$order   = wc_get_order( $order_id );

					$rate_percent = '-';
					if ( is_object( $order ) ) {
						foreach ( $order->get_items( 'tax' ) as $item ) {
							$rate_percent = $item->get_rate_percent();
						}

						if ( 0 == $rate_percent ) {
							$base_amount  = $order->get_total() - $order->get_total_tax();
							$rate_percent = ( $order->get_total_tax() / $base_amount ) * 100;
						}
					}

					$formatted_values[ $key ] = apply_filters( 'yith_ywev_oss_csv_row', array(
						$order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country(),
						$order->get_id(),
						$order->get_total() - $order->get_total_refunded(),
						round ( $rate_percent, 1 ),
						$order->get_total_tax() - $order->get_total_tax_refunded(),
						$order->get_currency(),
						$order->get_date_created(),
					), $order );
				}

				if ( ! empty( $formatted_values ) ) {
					$sitename  = sanitize_key( get_bloginfo( 'name' ) );
					$sitename .= ( ! empty( $sitename ) ) ? '-' : '';
					$filename  = $sitename . '-ywev-oss-report-' . gmdate( 'Y-m-d-H-i' ) . '.csv';

					// Add Labels to CSV.
					$formatted_labels[] = apply_filters( 'yith_ywev_oss_csv_columns', array(
						__( 'Country', 'yith-woocommerce-eu-vat' ),
						__( 'Order ID', 'yith-woocommerce-eu-vat' ),
						__( 'Order total', 'yith-woocommerce-eu-vat' ),
						__( 'Tax rate (%)', 'yith-woocommerce-eu-vat' ),
						__( 'Tax amount', 'yith-woocommerce-eu-vat' ),
						__( 'Currency', 'yith-woocommerce-eu-vat' ),
						__( 'Date', 'yith-woocommerce-eu-vat' ),
					) );

					$formatted_values = array_merge( $formatted_labels, $formatted_values );

					header( 'Content-Description: File Transfer' );
					header( 'Content-Disposition: attachment; filename=' . $filename );
					header( 'Content-Type: text/xml; charset=' . get_option( 'blog_charset' ), true );

					$df = fopen( 'php://output', 'w' );

					foreach ( $formatted_values as $row ) {
						fputcsv( $df, $row, ';' );
					}

					fclose( $df ); //phpcs:ignore
				}
			}

			die();

		}


		/**
		 * Manage the CSV IOSS export action
		 */
		public function export_csv_ioss_report() {

			$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) );
			$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : gmdate( 'Y-m-d', strtotime( 'today' ) );

			$orders = yith_ywev_get_ioss_orders( $start_date, $end_date );

			if ( ! empty( $orders ) ) {

				$taxes_by_countries  = array();
				$orders_by_countries = array();

				foreach ( $orders as $order_id ) {

					$order = wc_get_order( $order_id );

					if ( $order instanceof \Automattic\WooCommerce\Admin\Overrides\OrderRefund || $order instanceof WC_Order_Refund ) {
						continue;
					}

					$country = $order->get_shipping_country();

					$item_subtotals = 0;

					foreach ( $order->get_items() as $order_item ) {
						$item = wc_get_product( $order_item->get_product_id() );
						if ( ! $item->is_virtual() ) {
							$item_data       = $order_item->get_data();
							$item_subtotals += $item_data['subtotal'];
						}
					}

					/**
					 * APPLY_FILTERS: ywev_register_tax_ioss_condition
					 *
					 * Filters register IOSS tax.
					 *
					 * @param bool Default value: true.
					 * @param WC_order $order The order.
					 *
					 * @return string
					 *
					 */
					if ( apply_filters( 'ywev_register_tax_ioss_condition', true, $order ) && $item_subtotals < '150' && $item_subtotals != 0 && $order->get_total_tax() > 0 ) {

						if ( isset( $orders_by_countries[ $country ] ) ) {
							$orders_by_countries[ $country ] = $orders_by_countries[ $country ] + 1;
						} else {
							$orders_by_countries[ $country ] = 1;
						}

						if ( ! isset( $taxes_by_countries[ $country ] ) ) {
							$taxes_by_countries[ $country ] = 0;
						}

						$taxes_by_countries[ $country ] += $order->get_total_tax();

						if ( sizeof( $order->get_refunds() ) > 0 ) {
							$refund_orders_array = $order->get_refunds();

							foreach ( $refund_orders_array as $refund_item ) {
								$taxes_by_countries[ $country ] += $refund_item->get_total_tax() - $refund_item->get_shipping_tax();

							}
						}
					}
				}

				foreach ( $taxes_by_countries as $key => $value ) {

					$formatted_taxes[ $key ] = array(
						$key, // Country
						$orders_by_countries[ $key ], //Number of orders
						$value, //Total tax amount (€
					);
				}

				if ( ! empty( $formatted_taxes ) ) {
					$sitename  = sanitize_key( get_bloginfo( 'name' ) );
					$sitename .= ( ! empty( $sitename ) ) ? '-' : '';
					$filename  = $sitename . '-ywev-ioss-report-' . gmdate( 'Y-m-d-H-i' ) . '.csv';

					// Add Labels to CSV.
					$formatted_labels[] = array(
						__( 'Country', 'yith-woocommerce-eu-vat' ),
						__( 'Number of orders', 'yith-woocommerce-eu-vat' ),
						__( 'Exempted tax amount', 'yith-woocommerce-eu-vat' ),
					);

					$formatted_taxes = array_merge( $formatted_labels, $formatted_taxes );

					header( 'Content-Description: File Transfer' );
					header( 'Content-Disposition: attachment; filename=' . $filename );
					header( 'Content-Type: text/xml; charset=' . get_option( 'blog_charset' ), true );

					$df = fopen( 'php://output', 'w' );

					foreach ( $formatted_taxes as $row ) {
						fputcsv( $df, $row, ';' );
					}

					fclose( $df ); //phpcs:ignore
				}
			}

			die();

		}

		/**
		 * Manage the CSV IOSS export action
		 */
		public function export_csv_ioss_report_by_order() {

			$start_date = isset( $_GET['start_date'] ) ? $_GET['start_date'] : gmdate( 'Y-m-d', strtotime( 'first day of january this year' ) );
			$end_date   = isset( $_GET['end_date'] ) ? $_GET['end_date'] : gmdate( 'Y-m-d', strtotime( 'today' ) );

			$orders = yith_ywev_get_ioss_orders( $start_date, $end_date );

			if ( ! empty( $orders ) ) {

				$ioss_orders = array();

				foreach ( $orders as $order_id ) {

					$order = wc_get_order( $order_id );

					if ( $order instanceof \Automattic\WooCommerce\Admin\Overrides\OrderRefund || $order instanceof WC_Order_Refund ) {
						continue;
					}

					$item_subtotals = 0;

					foreach ( $order->get_items() as $order_item ) {
						$item = wc_get_product( $order_item->get_product_id() );

						if ( ! $item || ! $item instanceof WC_Product ) {
							continue;
						}

						if ( ! $item->is_virtual() ) {
							$item_data       = $order_item->get_data();
							$item_subtotals += $item_data['subtotal'];
						}
					}

					/**
					 * APPLY_FILTERS: ywev_register_tax_ioss_condition
					 *
					 * Filters register IOSS tax.
					 *
					 * @param bool Default value: true.
					 * @param WC_order $order The order.
					 *
					 * @return string
					 *
					 */
					if ( apply_filters( 'ywev_register_tax_ioss_condition', true, $order ) && $item_subtotals < '150' && $item_subtotals != 0 && $order->get_total_tax() > 0 ) {

						$ioss_orders[] = $order_id;
					}
				}

				foreach ( $ioss_orders as $key => $order_id ) {

					$order   = wc_get_order( $order_id );
					$order_rates = '';
					foreach ( $order->get_items( 'tax' ) as $item ) {

						$item_data    = $item->get_data();
						$rate_percent = $item_data['rate_percent'];
						$order_rates .= $rate_percent . '%, ';
					}

					$formatted_values[ $key ] = apply_filters( 'yith_ywev_ioss_csv_row', array(
						$order->get_shipping_country(),
						$order->get_id(),
						$order->get_date_completed()->format( get_option( 'date_format' ) ),
						$order->get_subtotal() - $order->get_total_refunded(),
						substr( $order_rates, 0, -2 ),
						$order->get_total_tax() - $order->get_total_tax_refunded(),
						$order->get_currency(),
						$order->get_date_created(),
					), $order );
				}

				if ( ! empty( $formatted_values ) ) {
					$sitename  = sanitize_key( get_bloginfo( 'name' ) );
					$sitename .= ( ! empty( $sitename ) ) ? '-' : '';
					$filename  = $sitename . '-ywev-ioss-report-' . gmdate( 'Y-m-d-H-i' ) . '.csv';

					// Add Labels to CSV.
					$formatted_labels[] = apply_filters( 'yith_ywev_ioss_csv_columns', array(
						__( 'Country', 'yith-woocommerce-eu-vat' ),
						__( 'Order ID', 'yith-woocommerce-eu-vat' ),
						__( 'Date', 'yith-woocommerce-eu-vat' ),
						__( 'Items total', 'yith-woocommerce-eu-vat' ),
						__( 'Tax rate (%)', 'yith-woocommerce-eu-vat' ),
						__( 'Tax amount', 'yith-woocommerce-eu-vat' ),
						__( 'Currency', 'yith-woocommerce-eu-vat' ),
						__( 'Date', 'yith-woocommerce-eu-vat' ),
					) );

					$formatted_values = array_merge( $formatted_labels, $formatted_values );

					header( 'Content-Description: File Transfer' );
					header( 'Content-Disposition: attachment; filename=' . $filename );
					header( 'Content-Type: text/xml; charset=' . get_option( 'blog_charset' ), true );

					$df = fopen( 'php://output', 'w' );

					foreach ( $formatted_values as $row ) {
						fputcsv( $df, $row, ';' );
					}

					fclose( $df ); //phpcs:ignore
				}
			}

			die();

		}


		/**
		 * Display empty table state view
		 *
		 * @param array $args Field Arguments.
		 */
		public function display_empty_table_state_view( $args = array() ) {

			yith_ywev_get_view( 'reports/empty-table-state.php', compact( 'args' ) );

		}

		/**
		 * Display empty tax table state view
		 *
		 * @param array $args Field Arguments.
		 */
		public function display_empty_tax_table_state_view( $args = array() ) {

			yith_ywev_get_view( 'tax-settings/empty-tax-table-state.php', compact( 'args' ) );

		}

		/**
		 * Update the OSS threshold when an order is completed
		 *
		 * @param int $order_id Order ID
		 */
		public function update_oss_threshold_option( $order_id ) {

			$shop_base_location = YITH_YWEV()->base_country;

			$order = wc_get_order( $order_id );

			$shipping_country = $order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country();

			if ( is_array( $shop_base_location ) && in_array( $shipping_country, $shop_base_location ) || $shop_base_location === $shipping_country ) {
				return;
			}

			$vat_exemption_amount = $order->get_meta( 'ywev_vat_exemption_amount', true );
			$vat_exemption_amount = $vat_exemption_amount == '' ? 0 : $vat_exemption_amount;

			/**
			 * If it's a B2C, the order has taxes, and the customer country is from EU, but not from the base country, include the net value of the order to the total
			 */
			if ( YITH_YWEV()->is_eu_country_code( $shipping_country ) && $vat_exemption_amount == '0' && $order->get_total_tax() > 0 && '' === $order->get_billing_company() ) {

				$order_total_without_tax = $order->get_total() - $order->get_total_tax();

				$total = get_option( 'yith_ywev_oss_threshold' );

				$new_total = $total + $order_total_without_tax;

				update_option( 'yith_ywev_oss_threshold', $new_total );

			}

		}

		/**
		 * Update the OSS threshold transient when an order is refunded
		 *
		 * @param int $order_id Order ID
		 */
		public function update_oss_threshold_option_order_refund( $order_id ) {
			$shop_base_location = YITH_YWEV()->base_country;

			$order = wc_get_order( $order_id );

			$shipping_country = $order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country();

			if ( is_array( $shop_base_location ) && in_array( $shipping_country, $shop_base_location ) || $shop_base_location === $shipping_country ) {
				return;
			}

			$vat_exemption_amount = $order->get_meta( 'ywev_vat_exemption_amount', true );
			$vat_exemption_amount = $vat_exemption_amount == '' ? 0 : $vat_exemption_amount;

			/**
			 * If it's a B2C, the order has taxes, and the customer country is from EU, but not from the base country, include the net value of the order to the total
			 */
			if ( YITH_YWEV()->is_eu_country_code( $shipping_country ) && $vat_exemption_amount == '0' && $order->get_total_tax() > 0 && '' === $order->get_billing_company() ) {

				$order_subtotal          = $order->get_subtotal() + $order->get_shipping_total();
				$actual_threshold = get_option( 'yith_ywev_oss_threshold' );
				$new_threshold    = $actual_threshold + $order_subtotal;

				update_option( 'yith_ywev_oss_threshold', $new_threshold );
			}
		}

		/**
		 * Update the OSS threshold transient when an order is partially refunded
		 *
		 * @param int $order_id  Order ID
		 * @param int $refund_id Refund ID
		 */
		public function update_oss_threshold_option_partial_refund( $order_id, $refund_id ) {
			$shop_base_location = YITH_YWEV()->base_country;

			$order = wc_get_order( $order_id );

			$shipping_country = $order->get_shipping_country() != '' ? $order->get_shipping_country() : $order->get_billing_country();

			if ( is_array( $shop_base_location ) && in_array( $shipping_country, $shop_base_location ) || $shop_base_location === $shipping_country ) {
				return;
			}

			$vat_exemption_amount = $order->get_meta( 'ywev_vat_exemption_amount', true );
			$vat_exemption_amount = $vat_exemption_amount == '' ? 0 : $vat_exemption_amount;

			$refund = new WC_Order_Refund( $refund_id );

			/**
			 * If it's a B2C, the order has taxes, and the customer country is from EU, but not from the base country, include the net value of the order to the total
			 */
			if ( YITH_YWEV()->is_eu_country_code( $shipping_country ) && $vat_exemption_amount == '0' && $order->get_total_tax() > 0 && '' === $order->get_billing_company() ) {

				$refund_total_without_tax = abs( $refund->get_total() - $refund->get_total_tax() );

				$total = get_option( 'yith_ywev_oss_threshold' );

				$new_total = $total - $refund_total_without_tax;

				update_option( 'yith_ywev_oss_threshold', $new_total );
			}
		}

		/**
		 * Force the update the OSS threshold option
		 */
		public function force_update_oss_threshold_option_ajax() {

			global $wpdb;

			$offset = intval( $_POST['offset'] );//phpcs:ignore WordPress.Security.NonceVerification
			$limit  = intval( $_POST['limit'] );//phpcs:ignore WordPress.Security.NonceVerification

			if ( 0 == $offset ) {
				update_option( 'yith_ywev_oss_threshold', 0 );
			}

			if ( 0 == $limit ){
				$limit = 100;
			}

			$start_date = gmdate( 'Y-m-d 00:00:00', strtotime( 'first day of january last year' ) );
			$end_date   = gmdate( 'Y-m-d 23:59:59', strtotime( 'today' ) );

			$eu_vat_countries = WC()->countries->get_european_union_countries( 'eu_vat' );

			if ( ( $key = array_search( YITH_YWEV()->base_country, $eu_vat_countries ) ) !== false ) {
				unset( $eu_vat_countries[ $key ] );
			}

			$eu_vat_countries = "('" . join( "','", array_values( $eu_vat_countries ) ) . "')";

			$orders = $wpdb->get_col( "
			SELECT ID FROM {$wpdb->posts} AS posts 
			LEFT JOIN {$wpdb->postmeta} AS postmeta ON posts.ID = postmeta.post_id
			WHERE 1=1 
			AND posts.post_type = 'shop_order'
			AND posts.post_status = 'wc-completed'
			AND posts.post_date >= '{$start_date}' 
			AND posts.post_date <= '{$end_date}' 
			AND postmeta.meta_key = '_billing_country'
			AND postmeta.meta_value IN {$eu_vat_countries}
			LIMIT {$limit}
			OFFSET {$offset}
			");

			$threshold = get_option( 'yith_ywev_oss_threshold', 0 );

			foreach ( $orders as $order_id ) {

				$order = wc_get_order( $order_id );

				if ( $order->get_total_tax() == 0 || '' !== $order->get_billing_company() ){
					continue;
				}

				$order_subtotal          = $order->get_subtotal() + $order->get_shipping_total();
				$order_subtotal_refunded = $order->get_total_refunded() - $order->get_total_tax_refunded();

				$threshold += $order_subtotal - $order_subtotal_refunded;
			}

			update_option( 'yith_ywev_oss_threshold', $threshold );

			$new_offset = $offset + $limit;

			if ( ! empty( $orders ) ) {
				$data = array(
					'limit'  => $limit,
					'offset' => $new_offset,
					'loop'   => 1,
				);

				wp_send_json( $data );
			} else {
				$data = array(
					'limit'  => $limit,
					'offset' => $new_offset,
					'loop'   => 0,
				);
				wp_send_json( $data );
			}

		}
	}
}
