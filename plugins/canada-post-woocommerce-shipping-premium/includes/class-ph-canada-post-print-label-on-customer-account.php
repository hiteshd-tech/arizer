<?php

if (! defined('ABSPATH'))	exit();

if (! class_exists('Ph_Canada_Post_Print_Label_On_Customer_Account')) {

	class Ph_Canada_Post_Print_Label_On_Customer_Account {

		public $settings, $allow_print_return_label;

		public function __construct() {

			add_action('woocommerce_view_order', array($this, 'add_return_label_print_option_on_customer_account_order'));
		}

		/**
		 * Provide Print Return Label Button on Customer Myaccount Order Page.
		 */
		public function add_return_label_print_option_on_customer_account_order($order_id) {

			if (empty($this->settings)) {

				$this->settings = get_option('woocommerce_' . WF_CANADAPOST_ID . '_settings', array());
			}

			$this->allow_print_return_label 	= (! empty($this->settings['allow_print_return_label_on_customer_order_page']) && $this->settings['allow_print_return_label_on_customer_order_page'] == 'yes') ? true : false;

			if (! $this->allow_print_return_label) {

				return;
			}

			$shipment_ids = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_shipmentId', false);

			if (!empty($shipment_ids)) {

				foreach ($shipment_ids as $shipmentId) {

					// Return Shipment Button
					$return_shipment_label_artifact = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'ph_canadapost_return_shippingLabel_artifact_' . $shipmentId);
					$qr_code_data 					= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, '_ph_woo_canadapost_shipping_return_qr_code_' . $shipmentId);
					$qr_code_expiry 				= PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, '_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $shipmentId);
					$qr_code_expiry 				= date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($qr_code_expiry));

					if (! empty($return_shipment_label_artifact)) {

						echo '<strong>' . __('Shipment Id : ', 'wf-shipping-canada-post') . '</strong>' . $shipmentId . '<br/><br/>';

						if( $qr_code_data ) {

							// Display the QR Code image
							echo '<div class="ph_cp_qr_code">';
							echo '<h4>' . __('Shipment QR Code', 'wf-shipping-canada-post') . '</h4>';
							echo '<img src="data:image/png;base64,' . ($qr_code_data) . '" alt="' . __('QR Code', 'wf-shipping-canada-post') . '" style="max-width: 150px; height: auto; border: 1px solid #000; box-sizing: border-box;"/>';
							echo '<p><strong>' . __('QR Code Expires by:', 'wf-shipping-canada-post') . '</strong> ' . $qr_code_expiry . '</p>';
							echo '</div>';
						}

						$return_shipment_label_artifact_link 	= admin_url('/post.php?ph_canadapost_print_return_shipment=' . base64_encode($shipmentId . '||' . $return_shipment_label_artifact . '||' . $order_id));
						$return_qr_code__download_link 			= admin_url('/post.php?ph_download_qr_code=' . base64_encode($shipmentId . '|' . $order_id));
?>
						<br />
						
						<a class="button tips" href="<?php echo $return_shipment_label_artifact_link; ?>" data-tip="<?php _e('Print Return Label', 'wf-shipping-canada-post'); ?>"><?php _e('Print Return Label', 'wf-shipping-canada-post'); ?></a>
						<a class="button tips" href="<?php echo $return_qr_code__download_link; ?>" data-tip="<?php _e('Download QR Code', 'wf-shipping-canada-post'); ?>"><?php _e('Download QR Code', 'wf-shipping-canada-post'); ?></a>

						<br /><br />
<?php
					}
				}
			}
		}
	}
}
new Ph_Canada_Post_Print_Label_On_Customer_Account();
