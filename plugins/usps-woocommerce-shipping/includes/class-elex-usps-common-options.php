<?php
class ELEX_USPS_Common_Options { 

	public function __construct() {
		$this->init();
	}
	public function init() {   
		if ( is_admin() ) {
			add_action( 'woocommerce_product_options_shipping', array( $this, 'elex_additional_product_shipping_options' ), 1 );
			add_action( 'woocommerce_process_product_meta', array( $this, 'elex_save_additional_product_shipping_options' ), 1 );
		}

	}
	public function elex_additional_product_shipping_options() {
		global $woocommerce;
		$woocommerce_countries = $woocommerce->countries->get_countries();
		unset( $woocommerce_countries['US'] );
		$countries = array( 'US' => __( 'United States (US)', 'wf-usps-woocommerce-shipping' ) ) + $woocommerce_countries;
		$usps_settings = get_option( 'woocommerce_' . WF_USPS_ID . '_settings', null );
		//HS code field
		woocommerce_wp_text_input(
			array(
				'id'          => '_elex_usps_hs_code',
				'label'       => __( 'HS Tariff Number (USPS)', 'wf-usps-woocommerce-shipping' ),
				'description' => __( 'HS is a standardized system of names and numbers to classify products.', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => 'true',
				'placeholder' => __( 'HTS Code', 'wf-usps-woocommerce-shipping' ),
			) 
		);

		//Country of manufacture
		woocommerce_wp_select(
			array(
				'id'          => '_elex_usps_manufacture_country',
				'label'       => __( 'Country of manufacture (USPS)', 'wf-usps-woocommerce-shipping' ),
				'options'     => $countries,
				'description' => __( 'Country of manufacture', 'wf-usps-woocommerce-shipping' ),
				'desc_tip'    => 'true',
				'default'     => $countries['US'],
				'placeholder' => __( 'Country of manufacture', 'wf-usps-woocommerce-shipping' ),
			) 
		);
		if ( 'old_api' == $usps_settings['api_mode'] ) {
			//Commodity Name
			woocommerce_wp_text_input(
				array(
					'id'          => '_elex_usps_commodity',
					'label'       => __( 'Commodity Name (USPS)', 'wf-usps-woocommerce-shipping' ),
					'description' => __( 'Commodity shall be a text String matching Commodity Name from GXGGetCommodityInfo.', 'wf-usps-woocommerce-shipping' ),
					'desc_tip'    => 'true',
					'placeholder' => __( 'Commodity Name', 'wf-usps-woocommerce-shipping' ),
				) 
			);
		} else {
		echo '<div>';
		echo '<h4 style="text-align: left;">Extra Services</h4>';
			woocommerce_wp_checkbox(
				array(
					'id'       => __( '_USPS_Label_Delivery_Service', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'checkbox',
					'label'       => __( 'USPS Label Delivery Service', 'wf-usps-woocommerce-shipping' ),
					'default'     => 'no',
				)
			);

			woocommerce_wp_checkbox(  
				array(
					'id'       => __( '_USPS_Tracking_Electronic ', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'checkbox',
					'label'       => __( 'USPS Tracking Electronic', 'wf-usps-woocommerce-shipping' ),
					'default'     => 'no',
				)
			);

			woocommerce_wp_checkbox( 
				array(
					'id'       => __( '_Sunday_Delivery', 'wf-usps-woocommerce-shipping' ),
					'type'        => 'checkbox',
					'label'       => __( 'Sunday Delivery', 'wf-usps-woocommerce-shipping' ),
					'default'     => 'no',
				)
			);

			woocommerce_wp_select(
				array(
					'id'       => __( '_Tracking_Service', 'wf-usps-woocommerce-shipping' ),
					'label'       => __( 'Tracking Service', 'wf-usps-woocommerce-shipping' ),
					'default'     => '',
					'options'     => array(
						'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
						'480' => __( 'Tracking Plus 6 months', 'wf-usps-woocommerce-shipping' ),
						'481'  => __( 'Tracking Plus 1 year', 'wf-usps-woocommerce-shipping' ),
						'482'  => __( 'Tracking Plus 3 year', 'wf-usps-woocommerce-shipping' ),
						'483'  => __( 'Tracking Plus 5 year', 'wf-usps-woocommerce-shipping' ),
						'484'  => __( 'Tracking Plus 7 year', 'wf-usps-woocommerce-shipping' ),
						'485'  => __( 'Tracking Plus 10 year', 'wf-usps-woocommerce-shipping' ),
						'486'  => __( 'Tracking Plus Signature 3 year', 'wf-usps-woocommerce-shipping' ),
						'487'  => __( 'Tracking Plus Signature 5 year', 'wf-usps-woocommerce-shipping' ),
						'488'  => __( 'Tracking Plus Signature 7 year', 'wf-usps-woocommerce-shipping' ),
						'489'  => __( 'Tracking Plus Signature 10 year', 'wf-usps-woocommerce-shipping' ),
	
					),
				)
			);

			woocommerce_wp_select( 
				array(
					'id'       => __( '_Certified_Mail_Service', 'wf-usps-woocommerce-shipping' ),
					'label'       => __( 'Certified Mail Service', 'wf-usps-woocommerce-shipping' ),
					'default'     => '',
					'options'     => array(
						'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
						'910' => __( 'Certified Mail', 'wf-usps-woocommerce-shipping' ),
						'911'  => __( 'Certified Mail Restricted Delivery', 'wf-usps-woocommerce-shipping' ),
						'912'  => __( 'Certified Mail Adult Signature Required', 'wf-usps-woocommerce-shipping' ),
	
					),
				)
			);

			woocommerce_wp_select( 
				array(
					'id'       => __( '_Signature_Service', 'wf-usps-woocommerce-shipping' ),
					'label'       => __( 'Signature Service', 'wf-usps-woocommerce-shipping' ),
					'default'     => '',
					'options'     => array(
						'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
						'921' => __( 'Signature Confirmation', 'wf-usps-woocommerce-shipping' ),
						'922'  => __( 'Adult Signature Required', 'wf-usps-woocommerce-shipping' ),
						'923'  => __( 'Adult Signature Required Delivery', 'wf-usps-woocommerce-shipping' ),
						'924'  => __( 'Signature Confirmation Restricted Delivery', 'wf-usps-woocommerce-shipping' ),
					),
				)
			);

			woocommerce_wp_select( 
				array(
					'id'       => __( '_Insurance_Service', 'wf-usps-woocommerce-shipping' ),
					'label'       => __( 'Insurance Service', 'wf-usps-woocommerce-shipping' ),
					'default'     => '',
					'options'     => array(
						'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
						'930' => __( 'Insurance', 'wf-usps-woocommerce-shipping' ),
						'934'  => __( 'Insurance Restricted Delivery', 'wf-usps-woocommerce-shipping' ),
					),
				)
			);

				woocommerce_wp_select( 
					array(
						'id'       => __( '_Return_Receipt_Service', 'wf-usps-woocommerce-shipping' ),
						'label'       => __( 'Return Receipt Service', 'wf-usps-woocommerce-shipping' ),
						'default'     => '',
						'options'     => array(
							'no' => __( 'None', 'wf-usps-woocommerce-shipping' ),
							'955' => __( 'Return Receipt', 'wf-usps-woocommerce-shipping' ),
							'957'  => __( 'Return Receipt Electronic', 'wf-usps-woocommerce-shipping' ),
		
						),
					)
				);
				echo '</div>';
		}
		
		
	}

	public function elex_save_additional_product_shipping_options( $post_id ) {
		
		if ( ! ( isset( $_POST['woocommerce_meta_nonce'] ) || wp_verify_nonce( sanitize_key( $_POST['woocommerce_meta_nonce'] ), 'woocommerce_save_data' ) ) ) { // Input var okay.
			return false;
		}
		$product_data = wc_get_product( $post_id );
		//HS code value
		if ( isset( $_POST['_elex_usps_hs_code'] ) ) {
			$product_data->update_meta_data( '_elex_usps_hs_code', sanitize_text_field( wp_unslash( $_POST['_elex_usps_hs_code'] ) ) );
		}
		//Country of manufacture
		if ( isset( $_POST['_elex_usps_manufacture_country'] ) ) {
			$product_data->update_meta_data( '_elex_usps_manufacture_country', sanitize_text_field( wp_unslash( $_POST['_elex_usps_manufacture_country'] ) ) );
		}
		// Commodity name
		if ( isset( $_POST['_elex_usps_commodity'] ) ) {
			$product_data->update_meta_data( '_elex_usps_commodity', sanitize_text_field( wp_unslash( $_POST['_elex_usps_commodity'] ) ) );
		}
		if ( isset( $_POST['_USPS_Label_Delivery_Service'] ) ) {
			$product_data->update_meta_data( '_USPS_Label_Delivery_Service', sanitize_text_field( wp_unslash( $_POST['_USPS_Label_Delivery_Service'] ) ) );
		}
		if ( isset( $_POST['_USPS_Tracking_Electronic'] ) ) {
			$product_data->update_meta_data( '_USPS_Tracking_Electronic', sanitize_text_field( wp_unslash( $_POST['_USPS_Tracking_Electronic'] ) ) );
		}
		if ( isset( $_POST['_Sunday_Delivery'] ) ) {
			$product_data->update_meta_data( '_Sunday_Delivery', sanitize_text_field( wp_unslash( $_POST['_Sunday_Delivery'] ) ) );
		}
		if ( isset( $_POST['_Tracking_Service'] ) ) {
			$product_data->update_meta_data( '_Tracking_Service', sanitize_text_field( wp_unslash( $_POST['_Tracking_Service'] ) ) );
		}
		if ( isset( $_POST['_Certified_Mail_Service'] ) ) {
			$product_data->update_meta_data( '_Certified_Mail_Service', sanitize_text_field( wp_unslash( $_POST['_Certified_Mail_Service'] ) ) );
		}
		if ( isset( $_POST['_Signature_Service'] ) ) {
			$product_data->update_meta_data( '_Signature_Service', sanitize_text_field( wp_unslash( $_POST['_Signature_Service'] ) ) );
		}
		if ( isset( $_POST['_Insurance_Service'] ) ) {
			$product_data->update_meta_data( '_Insurance_Service', sanitize_text_field( wp_unslash( $_POST['_Insurance_Service'] ) ) );
		}
		if ( isset( $_POST['_Return_Receipt_Service'] ) ) {
			$product_data->update_meta_data( '_Return_Receipt_Service', sanitize_text_field( wp_unslash( $_POST['_Return_Receipt_Service'] ) ) );
		}
		$product_data->save();
	}
}
new ELEX_USPS_Common_Options();
	
