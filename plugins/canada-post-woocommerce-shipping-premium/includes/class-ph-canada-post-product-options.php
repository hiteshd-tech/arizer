<?php
/**
 * Woocommerce product page settings.
 */
if ( !class_exists('PH_Canada_Post_Product_Options') ) {
	
	class PH_Canada_Post_Product_Options {

		/**
		 * Constructor of the class.
		 */
		public function __construct() {
			add_action( 'woocommerce_product_options_shipping', array($this,'ph_additional_product_shipping_options')  );
			add_action( 'woocommerce_process_product_meta', array( $this, 'ph_save_additional_product_shipping_options') );
		}

		/**
		 * Get Product fields
		 */
		private function get_product_option($opt_name){
			switch ($opt_name) {
				case 'customs_title':
					return array(
						'id' => '_wf_canadapost_costoms_title',
						'label' => __('Customs Title', 'wf-shipping-canada-post'),
						'description' => __('This title will take for customs description on international shipment', 'wf-shipping-canada-post' ),
						'desc_tip' => 'true',
						'placeholder' => 'Customs title'
					);
					break;
				case 'hst':
					return array(
						'id' => '_wf_canadapost_hs_code',
						'label' => __('HS Tariff Number', 'wf-shipping-canada-post'),
						'description' => __('HS is a standardized system of names and numbers to classify products.'),
						'desc_tip' => 'true',
						'placeholder' => 'HTS Code for canadapost'
					);
					break;
				case 'made_in_country':
					return array(
						'id' => '_wf_canadapost_manufacture_country',
						'label' => __('Country of manufacture', 'wf-shipping-canada-post'),
						'description' => __('Country of manufacture (Enter 2-character valid country code)'),
						'desc_tip' => 'true',
						'placeholder' => 'Country of manufacture for canadapost'
					);
					break;
				case 'made_in_province':
					return array(
						'id' => '_wf_canadapost_manufacture_province',
						'label' => __('Province of manufacture', 'wf-shipping-canada-post'),
						'description' => __('Province of manufacture (Enter 2-character valid province code)'),
						'desc_tip' => 'true',
						'placeholder' => 'Province of manufacture for canadapost'
					);
					break;
				case 'age_of_proof':
					return array(
						'id'		=> '_xa_canada_post_age_of_proof',
						'label'		=> __( 'Age of Proof', 'wf-shipping-canada-post'),
						'description'	=> __( 'Select if any.', 'wf-shipping-canada-post').'<br />'.__( 'ALCOHOL - Select it, if this product is alcohal.', 'wf-shipping-canada-post' ),
						'desc_tip'	=> true,
						'options'	=> array(
								''			=> __( 'Select Anyone', 'wf-shipping-canada-post' ),
								'PA18'		=> __( 'Age proof Required - 18', 'wf-shipping-canada-post' ),
								'PA19'		=> __( 'Age proof Required - 19', 'wf-shipping-canada-post' )
							)
						);
					break;
				case 'pre_packed':
					return array(
						'id' => '_wf_pre_packed_product',
						'label' => 'Pre packed product',
						'description' => __('Check this if the item comes in boxes. It will consider as a separate package and ship in its own box.'),
						'desc_tip' => 'true',
					);
					break;
				default:
					return false;
					break;
			}
		}

		/**
		 * To create custom settings in shipping field of woocommerce Product .
		 */
		public function ph_additional_product_shipping_options(){

			?><hr style="border-top: 1px solid #eee;" /><p class="ph_canada_post_other_details">Canada Post Shipping Details<span class="canada_post_toggle_symbol" aria-hidden="true"></span></p><div class="ph_canada_post_hide_show_product_fields"><?php

			woocommerce_wp_checkbox($this->get_product_option('pre_packed'));
			woocommerce_wp_select($this->get_product_option('age_of_proof'));

			woocommerce_wp_text_input( $this->get_product_option('customs_title') );
			woocommerce_wp_text_input( $this->get_product_option('hst') );
			woocommerce_wp_text_input( $this->get_product_option('made_in_country') );
			woocommerce_wp_text_input( $this->get_product_option('made_in_province') );

			?></div><?php
		}

		/**
		 * To save the custom settings of the product not applicable for variations.
		 */
		public function ph_save_additional_product_shipping_options($post_id) {

			if ( isset( $_POST['_wf_canadapost_costoms_title'] ) ) {
				update_post_meta( $post_id, '_wf_canadapost_costoms_title', esc_attr( $_POST['_wf_canadapost_costoms_title'] ) );
			}
			
			if ( isset( $_POST['_wf_canadapost_hs_code'] ) ) {
				update_post_meta( $post_id, '_wf_canadapost_hs_code', esc_attr( $_POST['_wf_canadapost_hs_code'] ) );
			}

			if ( isset( $_POST['_wf_canadapost_manufacture_country'] ) ) {
				update_post_meta( $post_id, '_wf_canadapost_manufacture_country', esc_attr( $_POST['_wf_canadapost_manufacture_country'] ) );
			}

			if ( isset( $_POST['_wf_canadapost_manufacture_province'] ) ) {
				update_post_meta( $post_id, '_wf_canadapost_manufacture_province', esc_attr( $_POST['_wf_canadapost_manufacture_province'] ) );
			}

			// To save age proof
			$age_proof = filter_input( INPUT_POST, '_xa_canada_post_age_of_proof');		//similar to $_POST['_xa_canada_post_age_of_proof']

			if( $age_proof !== false && $age_proof !== null ) {
				update_post_meta( $post_id, '_xa_canada_post_age_of_proof', $age_proof );
			}

			// To save Pre Packed
			$is_pre_packed = ( isset($_POST['_wf_pre_packed_product']) && esc_attr( $_POST['_wf_pre_packed_product'] ) == 'yes') ? 'yes' : false;
			update_post_meta( $post_id, '_wf_pre_packed_product',  $is_pre_packed );
		}
	}
	new PH_Canada_Post_Product_Options();
}