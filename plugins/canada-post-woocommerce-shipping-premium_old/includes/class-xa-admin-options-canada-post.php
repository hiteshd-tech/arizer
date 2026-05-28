<?php

/**
 * Woocommerce product page settings.
 */
if( ! class_exists('XA_Admin_Options_Canada_Post') ) {
	class XA_Admin_Options_Canada_Post {

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			add_action( 'woocommerce_product_options_shipping', array($this,'wf_additional_product_shipping_options')  );
			add_action( 'woocommerce_process_product_meta', array( $this, 'wf_save_additional_product_shipping_options') );
		}

		/**
		 * To create custom settings in shipping field of woocommerce Product .
		 */
		public function wf_additional_product_shipping_options(){

			// Age Proof settings
			woocommerce_wp_select( array(
				'id'		=> '_xa_canada_post_age_of_proof',
				'label'		=> __( 'Age of Proof (Canada Post)', 'wf-shipping-canada-post'),
				'description'	=> __( 'Select if any.', 'wf-shipping-canada-post').'<br />'.__( 'ALCOHOL - Select it, if this product is alcohal.', 'wf-shipping-canada-post' ),
				'desc_tip'	=> true,
				'options'	=> array(
						''			=> __( 'Select Anyone', 'wf-shipping-canada-post' ),
						'PA18'		=> __( 'Age proof Required - 18', 'wf-shipping-canada-post' ),
						'PA19'		=> __( 'Age proof Required - 19', 'wf-shipping-canada-post' ),
				),
		    ));

		}

		/**
		 * To save the custom settings of the product not applicable for variations.
		 */
		public function wf_save_additional_product_shipping_options( $post_id ) {

			// To save age proof
			$age_proof = filter_input( INPUT_POST, '_xa_canada_post_age_of_proof');		//similar to $_POST['_xa_canada_post_age_of_proof']
			if( $age_proof !== false && $age_proof !== null ) {
				update_post_meta( $post_id, '_xa_canada_post_age_of_proof', $age_proof );
			}
		}
	}
	new XA_Admin_Options_Canada_Post();
}