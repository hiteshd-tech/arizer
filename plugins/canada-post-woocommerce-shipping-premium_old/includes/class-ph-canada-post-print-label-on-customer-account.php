<?php

if( ! defined('ABSPATH') )	exit();

if( ! class_exists('Ph_Canada_Post_Print_Label_On_Customer_Account') ) {
	class Ph_Canada_Post_Print_Label_On_Customer_Account{
		
		public function __construct(){
			add_action( 'woocommerce_view_order', array( $this, 'add_return_label_print_option_on_customer_account_order' ) );
		}

		/**
		 * Provide Print Return Label Button on Customer Myaccount Order Page.
		 */
		public function add_return_label_print_option_on_customer_account_order( $order_id ) {

			if( empty($this->settings) )
				$this->settings = get_option( 'woocommerce_'.WF_CANADAPOST_ID.'_settings', array() );
			$this->allow_print_return_label 	= ( ! empty($this->settings['allow_print_return_label_on_customer_order_page']) && $this->settings['allow_print_return_label_on_customer_order_page'] == 'yes' ) ? true : false;
			if( ! $this->allow_print_return_label)
				return;
			$order = wc_get_order($order_id);
			$shipment_ids = get_post_meta( $order_id, 'wf_woo_canadapost_shipmentId' );
			if( !empty($shipment_ids) ) {
				foreach( $shipment_ids as $shipmentId ) {
					// Return Shipment Button
					$return_shipment_label_artifact = get_post_meta( $order_id, 'ph_canadapost_return_shippingLabel_artifact_'.$shipmentId, true );
					if( ! empty($return_shipment_label_artifact) ) {
						$return_shipment_label_artifact_link = admin_url('/post.php?ph_canadapost_print_return_shipment=' . base64_encode($shipmentId.'||'.$return_shipment_label_artifact.'||'.$order_id));
						?>
							<a class="button tips" href="<?php echo $return_shipment_label_artifact_link; ?>" data-tip="<?php _e('Print Return Label', 'wf-shipping-canada-post'); ?>"><?php _e('Print Return Label', 'wf-shipping-canada-post'); ?></a>
						<?php
						echo '<strong>'.__( 'Shipment Id : ').'</strong>'.$shipmentId.'<br/>';
					}
				}
			}
		}
	}
}
new Ph_Canada_Post_Print_Label_On_Customer_Account();