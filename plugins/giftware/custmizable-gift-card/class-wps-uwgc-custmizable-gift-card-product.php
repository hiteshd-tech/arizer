<?php
/**
 * Exit if accessed directly
 *
 * @package     Ultimate Woocommerce Gift Cards
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Wps_Uwgc_Custmizable_Gift_Card_Product' ) ) {

	/**
	 * This is class for Creating and Managing The Custmizable Giftcard product.
	 *
	 * @name    WPS_UWGC_Custmizable_Gift_Card_Product
	 * @category Class
	 * @author   WP Swings <webmaster@wpswings.com>
	 */
	class Wps_Uwgc_Custmizable_Gift_Card_Product {

		/**
		 * Constructor.
		 */
		public function __construct() {
			add_action( 'wp_enqueue_scripts', array( $this, 'wps_cgc_enqueue_styles' ), 10, 1 );
			add_action( 'wp_enqueue_scripts', array( $this, 'wps_cgc_enqueue_scripts' ) );
			add_action( 'wp_ajax_wps_cgc_get_expiry_date_format', array( $this, 'wps_cgc_get_expiry_date_format' ) );
			add_action( 'wp_ajax_nopriv_wps_cgc_get_expiry_date_format', array( $this, 'wps_cgc_get_expiry_date_format' ) );
			add_action( 'wp_ajax_cgc_submit_per_upload_image', array( $this, 'wps_uwgc_cgc_submit_per_upload_image' ) );
			add_action( 'wp_ajax_nopriv_cgc_submit_per_upload_image', array( $this, 'wps_uwgc_cgc_submit_per_upload_image' ) );
			add_action( 'wp_ajax_wps_wgm_remove_image_name', array( $this, 'wps_wgm_remove_image_name' ) );
			add_action( 'wp_ajax_nopriv_wps_wgm_remove_image_name', array( $this, 'wps_wgm_remove_image_name' ) );
		}

		/**
		 * This is function is used to enqueue CSS for  Custmizable Giftcard template.
		 *
		 * @name wps_cgc_enqueue_styles
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_cgc_enqueue_styles() {
			if ( is_product() || apply_filters( 'wps_wgm_load_product_script', false ) ) {
				global $post;
				$product_id = $post->ID;

				$is_customizable = get_post_meta( $product_id, 'woocommerce_customizable_giftware', true );
				if ( ( isset( $is_customizable ) && ! empty( $is_customizable ) && 'yes' == $is_customizable ) || apply_filters( 'wps_wgm_load_product_script', false ) ) {
					wp_enqueue_style( 'customized_css', WPS_UWGC_URL . 'custmizable-gift-card/css/wps_customized_temp.css', array(), WPS_UWGC_PLUGIN_VERSION, 'all' );
				}
			}

		}

		/**
		 * This is function is used to enqueue JS for  Custmizable Giftcard template.
		 *
		 * @name wps_cgc_enqueue_scripts
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_cgc_enqueue_scripts() {
			if ( is_product() || apply_filters( 'wps_wgm_load_product_script', false ) ) {
				global $post;
				$product_id      = $post->ID;
				$page_content    = $post->post_content;

				if ( str_contains( $page_content, 'product_page id' ) ) {
					if ( preg_match( '/product_page id="?(\d+)"?/', $page_content, $matches ) ) {
						if ( ! empty( $matches[1] ) ) {
							$product_id = (int) $matches[1];
						}
					}
				}
				$product_pricing = get_post_meta( $product_id, 'wps_wgm_pricing', true );

				$wps_custom                 = array();
				$wps_custom['pricing_type'] = isset( $product_pricing['type'] ) ? $product_pricing['type'] : '';
				$wps_custom['ajaxurl']      = admin_url( 'admin-ajax.php' );
				$wps_custom['currency']     = get_woocommerce_currency_symbol();
				$wps_custom['wps_nonce']    = wp_create_nonce( 'wps-cgc-verify-nonce' );
				$wps_custom['product_id']   = $product_id;

				wp_enqueue_script( 'custmizable-temp-js', WPS_UWGC_URL . 'custmizable-gift-card/js/woocommerce-customizable-giftcard-public.js', array( 'jquery' ), WPS_UWGC_PLUGIN_VERSION, 'all' );
				wp_localize_script( 'custmizable-temp-js', 'wps_custom', $wps_custom );
			}
		}

		/**
		 * This is function is used to Locate The Custmizable Giftcard template.
		 *
		 * @name wps_uwgc_create_custmizable_gift_template
		 * @param mixed $template Template.
		 * @param mixed $template_name Template name.
		 * @param mixed $template_path Template path.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_create_custmizable_gift_template( $template, $template_name, $template_path ) {
			if ( ! is_admin() ) {
				global $woocommerce;
				$_template = $template;

				if ( ! $template_path ) {
					$template_path = $woocommerce->template_url;
				}

				$plugin_path  = untrailingslashit( WPS_UWGC_URL ) . '/custmizable-gift-card/woocommerce/';

				$template = locate_template(
					array(
						$template_path . $template_name,
						$template_name,
					)
				);

				// Modification: Get the template from this plugin, if it exists.
				if ( ! $template && file_exists( $plugin_path . $template_name ) ) {
					$template = $plugin_path . $template_name;
				}

				// Use default template.
				if ( ! $template ) {
					$template = $_template;
				}
			}
			return $template;
		}

		/**
		 * This is function is used to Include The Custmizable Giftcard template.
		 *
		 * @name wps_uwgc_include_custmizable_gift_template
		 * @param mixed $template template.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_include_custmizable_gift_template( $template ) {
			global $post;
		
			if ( ! is_a( $post, 'WP_Post' ) ) {
				return $template;
			}
		
			$product_id   = null;
			$page_content = $post->post_content;

            if ( is_singular( 'product' ) ) {
                $product_id = $post->ID;
            }

			$other_settings = get_option( 'wps_wgm_other_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$wps_wgm_gc_custom_page = $wps_public_obj->wps_wgm_get_template_data( $other_settings, 'wps_wgm_render_product_custom_page' );

			if ( 'on' == $wps_wgm_gc_custom_page && str_contains( $page_content, 'product_page id' ) ) {
				if ( preg_match( '/product_page id="?(\d+)"?/', $page_content, $matches ) ) {
					if ( ! empty( $matches[1] ) ) {
						$product_id = (int) $matches[1];
					}
				}
			}
		
			$is_customizable = get_post_meta( $product_id, 'woocommerce_customizable_giftware', true );
		
			if ( 'yes' === $is_customizable ) {
				$custom_template_path = WPS_UWGC_DIRPATH . 'custmizable-gift-card/woocommerce/customized-temp.php';
		
				if ( is_readable( $custom_template_path ) ) {
					return $custom_template_path;
				}
			}
		
			return $template;
		}		

		/**
		 * This is function is used to Add Price for Custmizable Giftcard template.
		 *
		 * @name wps_uwgc_get_custmizable_price_type
		 * @param mixed $product_pricing Product pricing.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_get_custmizable_price_type( $product_pricing ) {
			$price_html = '';
			if ( isset( $product_pricing ) && ! empty( $product_pricing ) ) {

				if ( isset( $product_pricing['type'] ) ) {

					$product_pricing_type = $product_pricing['type'];

					if ( 'wps_wgm_default_price' == $product_pricing_type ) {

						if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {  // for price based on country.
							$default_price = $product_pricing['default_price'];
							if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
								$default_price = wcpbc_the_zone()->get_exchange_rate_price( $default_price );
							}
						} elseif ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) ) {
							$default_price = $product_pricing['default_price'];
							$default_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $default_price );
						} else {
							$default_price = $product_pricing['default_price'];
						}
						$price_html .= '<ins><span class="woocommerce-Price-amount amount">' . wc_price( $default_price ) . '</span></ins>';
					}
					if ( 'wps_wgm_range_price' == $product_pricing_type ) {

						$price_html = '';
						$from_price = $product_pricing['from'];
						$to_price = $product_pricing['to'];

						if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {  // for price based on country.
							if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
								$from_price = wcpbc_the_zone()->get_exchange_rate_price( $from_price );
								$to_price   = wcpbc_the_zone()->get_exchange_rate_price( $to_price );
							}
						} elseif ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) ) {
							$from_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $from_price );
							$to_price   = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $to_price );
						}
						$price_html .= '<ins><span class="woocommerce-Price-amount amount">' . wc_price( $from_price ) . ' - ' . wc_price( $to_price ) . '</span></ins>';
					}
					if ( 'wps_wgm_selected_price' == $product_pricing_type ) {

						$selected_price = $product_pricing['price'];
						if ( ! empty( $selected_price ) ) {
							$selected_prices = explode( '|', $selected_price );
							$price_html = __( 'Select your Gift Card Value', 'giftware' );
						}
					}
					if ( 'wps_wgm_user_price' == $product_pricing_type ) {
						$price_html = apply_filters( 'wps_wgm_user_price_text', __( 'Enter Gift Card Value ', 'giftware' ), $product_pricing );
					}
					if ( 'wps_wgm_variable_price' == $product_pricing_type ) {
						$price_html = apply_filters( 'wps_wgm_variable_price_text', __( 'Select Gift Card Price ', 'giftware' ), $product_pricing );
					}
					if ( 'wps_wgm_selected_with_price_range' == $product_pricing_type ) {
						$price_html = '';
						$from_price     = $product_pricing['from'];
						$to_price       = $product_pricing['to'];

						$price_html .= '<ins><span class="woocommerce-Price-amount amount">' . wc_price( $from_price ) . ' - ' . wc_price( $to_price ) . '</span></ins>';
					}
				}
			}
			return $price_html;
		}

		/**
		 * This is function is used to add price html for custmizable giftcard.
		 *
		 * @param mixed $product_pricing product pricing.
		 */
		public function wps_uwgc_get_custmizable_price_html( $product_pricing ) {
			$price_html = '';
			if ( isset( $product_pricing ) && ! empty( $product_pricing ) ) {

				if ( isset( $product_pricing['type'] ) ) {
					$product_pricing_type = $product_pricing['type'];
					$default_price = $product_pricing['default_price'];

					if ( 'wps_wgm_range_price' == $product_pricing_type ) {
						$from_price = $product_pricing['from'];
						$to_price = $product_pricing['to'];
						$text_box_price = ( $default_price >= $from_price && $default_price <= $to_price ) ? $default_price : $from_price;

						if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {  // for price based on country.
							if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
								$from_price = wcpbc_the_zone()->get_exchange_rate_price( $from_price );
								$to_price = wcpbc_the_zone()->get_exchange_rate_price( $to_price );
								$text_box_price = wcpbc_the_zone()->get_exchange_rate_price( $text_box_price );
							}
						} elseif ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) ) {
							$from_price     = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $from_price );
							$to_price       = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $to_price );
							$text_box_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $text_box_price );
						}
						$price_html = '<p class="wps_wgm_section"><input type="number" class="input-text wps_wgm_price" id="wps_wgm_price" name="wps_wgm_price" value="' . $text_box_price . '" max="' . $to_price . '" min="' . $from_price . '"></p>';
					} elseif ( 'wps_wgm_default_price' == $product_pricing_type ) {
						$price_html = '<input type="hidden" class="wps_wgm_price" id="wps_wgm_price" name="wps_wgm_price" value="' . $default_price . '">';
					} elseif ( 'wps_wgm_selected_price' == $product_pricing_type ) {
						$selected_price = $product_pricing['price'];
						if ( ! empty( $selected_price ) ) {
							$selected_prices = explode( '|', $selected_price );
							foreach ( $selected_prices as $price ) {

								if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {  // for price based on country.
									if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
										$prices      = wcpbc_the_zone()->get_exchange_rate_price( $price );
										$price_html .= '<input type="button" class="wps_cgc_price_button" value="' . $prices . '">';
									}
								} elseif ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) ) {
									$prices      = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $price );
									$price_html .= '<input type="button" class="wps_cgc_price_button" value="' . $prices . '">';
								} else {
									$price_html .= '<input type="button" class="wps_cgc_price_button" value="' . get_woocommerce_currency_symbol() . $price . '">';
								}
							}
							$price_html .= '<input type="hidden" class="wps_wgm_price_select" id="wps_wgm_price" name="wps_wgm_price" value="' . $default_price . '">';
						}
					} elseif ( 'wps_wgm_user_price' == $product_pricing_type ) {
						$min_user_price = $product_pricing['min_user_price'];
						if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {  // for price based on country.
							if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
								$default_price = wcpbc_the_zone()->get_exchange_rate_price( $default_price );

							}
						} elseif ( function_exists( 'wps_mmcsfw_admin_fetch_currency_rates_from_base_currency' ) ) {
							$default_price = wps_mmcsfw_admin_fetch_currency_rates_from_base_currency( '', $default_price );
						}
						$price_html = '<p class="wps_wgm_section"><input type="number" class="wps_wgm_price" id="wps_wgm_price" name="wps_wgm_price" min="1" value="' . $default_price . '"><span class="wps_wgm_min_user_price">' . __( 'Minimum Price is : ', 'giftware' ) . $min_user_price . '</span></p>';
					} elseif ( 'wps_wgm_variable_price' == $product_pricing_type ) {
						$wps_variation_price = $product_pricing['wps_wgm_variation_price'];
						$decimal_separator   = get_option( 'woocommerce_price_decimal_sep' );
						foreach ( $wps_variation_price as $key => $value ) {
							$value                       = floatval( str_replace( $decimal_separator, '.', $value ) );
							$wps_variation_price[ $key ] = $value;
						}
						if ( isset( $wps_variation_price ) && ! empty( $wps_variation_price ) && is_array( $wps_variation_price ) ) {
							$start_price = min( $wps_variation_price );
							$end_price = ( max( $wps_variation_price ) == '' ) ? $start_price : max( $wps_variation_price );
							if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {
								if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
									$start_price = wcpbc_the_zone()->get_exchange_rate_price( $start_price );
									$end_price = wcpbc_the_zone()->get_exchange_rate_price( $end_price );
								}
							}
							$start_price = floatval( str_replace( $decimal_separator, '.', $start_price ) );
							$end_price = floatval( str_replace( $decimal_separator, '.', $end_price ) );
							$price_html  = '<span class="wps_wgm_variable_range">' . wc_price( $start_price ) . ' - ' . wc_price( $end_price ) . '</span><br class="wps_wgm_variable_range">';
						}
						$variation_amount = $product_pricing['wps_wgm_variation_price'];
						$varable_text     = $product_pricing['wps_wgm_variation_text'];

						if ( isset( $variation_amount ) && is_array( $variation_amount ) && ! empty( $variation_amount ) ) {
							$wps_price = ( '' != $variation_amount[0] ) ? $variation_amount[0] : 0;
							if ( class_exists( 'WCPBC_Pricing_Zone' ) ) {
								if ( wcpbc_the_zone() != null && wcpbc_the_zone() ) {
									$wps_price = wcpbc_the_zone()->get_exchange_rate_price( $wps_price );
								}
							}
							$decimal_separator = get_option( 'woocommerce_price_decimal_sep' );
							$wps_price        .= floatval( str_replace( $decimal_separator, '.', $wps_price ) );
							?>
												<p class="wps_wgm_section">
							<?php $price_html .= '<span id="wps_wgm_text" class="wps_variable_currency">' . wc_price( $wps_price ) . '</span>'; ?>

												</p>
												<p class="wps_wgm_section">
							<?php
							$price_html .= '<select name="wps_wgm_price" class="wps_wgm_price" id="wps_wgm_price">';

							foreach ( $variation_amount as $key => $value ) {
								if ( isset( $value ) && ! empty( $value ) ) {
									?>
									<?php $price_html .= ' <option value="' . $value . '">' . $varable_text[ $key ] . '</option>'; ?>
									<?php
								}
							}
							?>
							<?php
							$price_html .= '	</select>';
							$price_html .= '<input type="hidden" id="wps_wgm_variable_price_description" name="wps_wgm_variable_price_description" value="' .  $varable_text[0] . '">';
							?>
							</p>
							<?php
							$price_html = apply_filters( 'wps_wgm_get_custmizable_price_html', $price_html );
						}
					} elseif ( 'wps_wgm_selected_with_price_range' == $product_pricing_type ) {
						$default_price  = $product_pricing['default_price'];
						$from_price     = $product_pricing['from'];
						$to_price       = $product_pricing['to'];
						$selected_price = $product_pricing['price'];
						$text_box_price = ( $default_price >= $from_price && $default_price <= $to_price ) ? $default_price : $from_price;

						$price_html .= '<p class="wps_wgm_section selected_price_type">
							<label>' . __( 'Set your own Amount within above range', 'giftware' ) . '</label>	
							<input type="text" class="input-text wps_wgm_price" id="wps_wgm_price" name="wps_wgm_price" value="' . $text_box_price . '" max="' . $to_price . '" min="' . $from_price . '">
							</p>';

						if ( ! empty( $selected_price ) ) {
							$selected_prices = explode( '|', $selected_price );
							$price_html .= '<p class="wps-uwgc-choose-amount" style="padding-bottom: 5px;">
															<label class="wps_uwgc_label">' . __( 'or Select from popular amounts', 'giftware' ) . '</label><br>';
							foreach ( $selected_prices as $price ) {
								$price_html .= '<input type="button" class="wps_uwgc_price_button" value="' . get_woocommerce_currency_symbol() . $price.'">';
							}
							$price_html .= '</p>';
						}
					}
				}
			}
			return $price_html;
		}

		/**
		 * This is function is used to get the prefix on customizable coupon.
		 */
		public function wps_uwgc_get_custmizable_coupon_prefix() {
			$general_settings = get_option( 'wps_wgm_general_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			return $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_giftcard_prefix' );
		}

		/**
		 * This is function is used to get Expriey date format.
		 * @param mixed $product_id Product ID.
		 * @return string Expiry date format.
		 */
		public function wps_uwgc_get_custmizable_expiry_date_format( $product_id ) {
			$general_settings = get_option( 'wps_wgm_general_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			//////////////////////////////////////////
			
			$local_expiry_day = get_post_meta($product_id  ,'wps_wgm_local_setting_giftcard_expiry',true);
				if ( empty($local_expiry_day) || 0 == $local_expiry_day ){
					$expiry_date = $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_giftcard_expiry' );
				}else {
					$expiry_date = $local_expiry_day;
				}
			/////////////////////////////////////////
		
			$expiry_date = $this->wps_cgc_get_expiry_date_format( $expiry_date, $product_id );
			return $expiry_date;
		}

		/**
		 * This is function is used to add disclaimer for custmizable giftcard.
		 */
		public function wps_uwgc_get_custmizable_disclaimer() {
			$mail_settings = get_option( 'wps_wgm_mail_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$disclaimer_text = $wps_public_obj->wps_wgm_get_template_data( $mail_settings, 'wps_wgm_mail_setting_disclaimer' );
			return $disclaimer_text;
		}

		/**
		 * This is function is used to check if schedules date is enabled.
		 */
		public function wps_uwgc_check_custmizable_schedule_date_enable() {
			$general_settings = get_option( 'wps_wgm_general_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$gift_card_schedule_date = $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_enable_selected_date' );
			return $gift_card_schedule_date;

		}

		/**
		 * This is function is used to Add Delivery Method for Custmizable Giftcard.
		 *
		 * @name wps_uwgc_custmizable_giftcard_delivery_methods_html
		 * @param mixed $product_id Product Id.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_custmizable_giftcard_delivery_methods_html( $product_id ) {
			$delivery_settings = get_option( 'wps_wgm_delivery_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$selected_method = $wps_public_obj->wps_wgm_get_template_data( $delivery_settings, 'wps_wgm_send_giftcard' );

			$overwrite = get_post_meta( $product_id, 'wps_wgm_overwrite', true );
			$email_enabled = 'yes' === get_post_meta( $product_id, 'wps_wgm_email_to_recipient', true );
			$download_enabled = 'yes' === get_post_meta( $product_id, 'wps_wgm_download', true );
			$shipping_enabled = 'yes' === get_post_meta( $product_id, 'wps_wgm_shipping', true );

			if ( 'customer_choose' === $selected_method ) {
				if ( 'yes' === $overwrite ) {
					$email = $email_enabled;
					$download = $download_enabled;
					$ship = $shipping_enabled;
				} else {
					$email = ! empty( $delivery_settings['wps_wgm_email_to_recipient'] );
					$download = ! empty( $delivery_settings['wps_wgm_downloadable'] );
					$ship = ! empty( $delivery_settings['wps_wgm_shipping'] );
				}
			} else {
				$email = 'Mail to recipient' === $selected_method;
				$download = 'Downloadable' === $selected_method;
				$ship = 'shipping' === $selected_method;
			}

			$default_checked = '';
			if ( 'customer_choose' === $selected_method ) {
				if ( $email ) {
					$default_checked = 'Mail to recipient';
				} elseif ( $download ) {
					$default_checked = 'Downloadable';
				} elseif ( $ship ) {
					$default_checked = 'shipping';
				}
			}

			if ( $email ) {
				?>
				<p class="wps-cgw-radio">
					<input type="radio" name="wps_wgm_send_giftcard" class="wps_wgm_send_giftcard" id="wps_wgm_to_email_send" value="Mail to recipient"
					<?php checked( $selected_method, 'Mail to recipient' ) || checked( $default_checked, 'Mail to recipient' ); ?>>
					<label for="wps_wgm_to_email_send"><?php esc_html_e( 'Email To Recipient', 'giftware' ); ?></label>
					<input type="email" name="wps_wgm_to_email" id="wps_wgm_to_email" class="wps-cgw-text" placeholder="<?php esc_attr_e( "Receiver's Email", 'giftware' ); ?>">
				</p>
				<?php
			}

			if ( $download ) {
				?>
				<p class="wps-cgw-radio">
					<input type="radio" name="wps_wgm_send_giftcard" class="wps_wgm_send_giftcard" id="wps_wgm_send_giftcard_download" value="Downloadable"
					<?php checked( $selected_method, 'Downloadable' ) || checked( $default_checked, 'Downloadable' ); ?>>
					<label for="wps_wgm_send_giftcard_download"><?php esc_html_e( 'You Print & Give To Recipient', 'giftware' ); ?></label>
					<input type="text" name="wps_wgm_to_email_name" id="wps_wgm_to_download" class="wps-cgw-text" placeholder="<?php esc_attr_e( "Receiver's Name", 'giftware' ); ?>">
				</p>
				<?php
			}

			if ( $ship ) {
				?>
				<p class="wps-cgw-radio">
					<input type="radio" name="wps_wgm_send_giftcard" class="wps_wgm_send_giftcard" id="wps_wgm_send_giftcard_ship" value="shipping"
					<?php checked( $selected_method, 'shipping' ) || checked( $default_checked, 'shipping' ); ?>>
					<label for="wps_wgm_send_giftcard_ship"><?php esc_html_e( 'We will ship your card', 'giftware' ); ?></label>
					<input type="text" name="wps_wgm_to_email_ship" id="wps_wgm_to_ship" class="wps-cgw-text" placeholder="<?php esc_attr_e( "Receiver's Name", 'giftware' ); ?>">
				</p>
				<?php
			}
		}		

		/**
		 * Display Customizable gift section.
		 */
		public function wps_uwgc_custmizable_before_main_content_html() {
			?>
			<div class="woocommerce-error" id="wps_wgm_error_notice" style="display:none;">

			</div>
			<?php
		}

		/**
		 * This is function is used to Add Email Template for  Custmizable Giftcard.
		 *
		 * @name wps_uwgc_customized_giftcard_email_template
		 * @param array $args Arguments.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_customized_giftcard_email_template( $args ) {

			$wps_public_obj                     = new Woocommerce_Gift_Cards_Common_Function();
			$custmizable_giftcard_settings = get_option( 'wps_wgm_customizable_settings', array() );
			$wps_wgm_customize_default_giftcard = $wps_public_obj->wps_wgm_get_template_data( $custmizable_giftcard_settings, 'wps_wgm_customize_default_giftcard' );
			if ( isset( $wps_wgm_customize_default_giftcard ) && ! empty( $wps_wgm_customize_default_giftcard ) ) {
				$defaultimage = $wps_wgm_customize_default_giftcard;
			} else {
				$defaultimage = WPS_UWGC_URL . 'custmizable-gift-card/images/gift-card-1.jpg';
			}
			$html = '';
			if ( ! empty( $args ) ) {

				$disclaimer = $this->wps_uwgc_get_custmizable_disclaimer();
				if ( isset( $args['choosen_image'] ) && ! empty( $args['choosen_image'] ) ) {
					if ( 'Giftcard' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_URL . 'custmizable-gift-card/images/gift-card-1.jpg';
					} elseif ( 'Christmas' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_URL . 'custmizable-gift-card/images/christmas.jpg';
					} elseif ( 'Newyear' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_URL . 'custmizable-gift-card/images/new-year.jpg';
					} elseif ( 'Anniversary' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_URL . 'custmizable-gift-card/images/anniversary.jpg';
					} elseif ( 'Birthday' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_URL . 'custmizable-gift-card/images/happy-birthday.jpg';
					} elseif ( 'Default' == $args['choosen_image'] ) {
						$featured_image = $defaultimage;
					} elseif ( 'Custom' == $args['choosen_image'] ) {
						$featured_image = WPS_UWGC_UPLOAD_URL . '/cgc_own_img/' . $args['cgc_file_name'];
					} else {
						$featured_image = WPS_UWGC_UPLOAD_URL . '/cgc_admin_own_img/' . $args['choosen_image'];
					}
				}

				$other_settings              = get_option( 'wps_wgm_other_settings', array() );
				$wps_obj                     = new Woocommerce_Gift_Cards_Common_Function();
				$wps_wgm_select_library      = $wps_obj->wps_wgm_get_template_data( $other_settings, 'wps_wgm_select_library' );

				if ( 'mpdf' == $wps_wgm_select_library ) {

					$html = "<style>@page{ margin: 20px}
					</style><center><div style='max-width:600px;margin:auto'><div style='display:none;font-size:1px;line-height:1px;max-height:0px;max-width:0px;opacity:0;overflow:hidden;mso-hide:all;font-family: sans-serif;'>(Optional) This text will appear in the inbox preview, but not the email body.</div><table class='featured-image-container' style='margin: auto;width: 100%;' role='presentation' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td style='text-align: center;padding: 0;width:100%;background:#fff;'><img src='[FEATUREDIMAGE]' style='margin:auto;width:100%;'></td></tr></tbody></table><table class='coupon-code-container' style='margin: auto;width: 100%;' role='presentation' border='0' cellspacing='0' cellpadding='0' align='center'><tbody><tr><td dir='ltr' style='padding:20px 0;width: 100%;background: [BGCOLOR];' valign='top'><table role='presentation' border='0' cellspacing='0' cellpadding='0' align='center' style='width:60%;margin: auto;'><tbody><tr><td dir='ltr' style='font-size: 24px;padding: 15px 25px;border-radius:10px;background: #fff;text-align: center;font-weight: bold; font-family: sans-serif; color: #000;' valign='top'>[COUPONCODE] </td></tr></tbody></table></td></tr><tr><td class='wps-woo-email-left' style='padding:0 0 20px;background:[BGCOLOR];'><table role='presentation' border='0' cellspacing='0' cellpadding='0' align='left' style='width: 100%;'><tbody><tr><td dir='ltr' style='text-align: left;padding: 0 0 0 20px;font-family: sans-serif; font-size: 18px; line-height: 24px; color: #fff; word-wrap: break-word;' valign='top'><strong>" . __( 'ED-', 'giftware' ) . "</strong>[EXPIRYDATE] </td><td dir='ltr' style='text-align: right;padding: 0 20px 0 0;font-family: sans-serif;color: #fff; word-wrap: break-word;line-height: 24px;' valign='top'><span style='display: inline-block; font-size: 18px; vertical-align: top;'>[AMOUNT]</span></td></tr></tbody></table></td></tr></tbody></table><table class='disclaimer-container' role='presentation' border='0' style='width: 100%;' cellspacing='0' cellpadding='0'><tbody><tr><td style='text-align: center;padding: 20px; font-family: sans-serif; font-size: 16px; mso-height-rule: exactly; line-height: 20px; color: #000; background: [MIDDLECOLOR];'>[MESSAGE]</td></tr><tr><td class='wps-woo-email-left' style='padding:0 0 20px;background:[MIDDLECOLOR];'><table role='presentation' border='0' cellspacing='0' cellpadding='0' align='left' style='width: 100%;'><tbody><tr><td dir='ltr' style='text-align: left;padding: 0 0 0 20px;font-family: sans-serif; font-size: 18px; line-height: 24px; color: #000; word-wrap: break-word;' valign='top'></td><td dir='ltr' style='text-align: right;padding: 0 20px 0 0;font-family: sans-serif;color: #000; word-wrap: break-word;font-size: 16px;line-height: 22px;' valign='top'><strong>" . __( 'From:', 'giftware' ) . "</strong>[FROM]</td></tr></tbody></table></td></tr></tbody></table><table class='disclaimer-container' role='presentation' border='0' style='width: 100%;' cellspacing='0' cellpadding='0'><tbody><tr><td style='text-align: center;padding: 20px; font-family: sans-serif; font-size: 16px; mso-height-rule: exactly; line-height: 20px; color: #fff; background: [DESCLAIMERCOLOR];'>[DISCLAIMERTEXT] </td></tr></tbody></table></div></center>";
				} else {
					$featured_image = "<img src='$featured_image'  class='center-on-narrow' style='width: 100%; margin: 0 auto; line-height: 1.5;font-family: Helvetica;box-sizing: border-box;border-collapse: collapse';>";
					
					$html = '<div class="main-container" width="600px" style="width: 600px; margin: 0 auto;line-height: 1.5;font-family: Helvetica;background-color: #FFFFFF;box-shadow: 2px 3px 10px rgba(0,0,0,0.22);padding: 15px 20px;border: 1px solid #E4DADA;box-sizing: border-box;"><table class="main-container" width="100%" cellpadding="0" cellpadding="0" style="width: 100%; margin: 0 auto;line-height: 1.5;font-family: Helvetica;box-sizing: border-box;border-collapse: collapse;"><tbody><tr><td>[FEATUREDIMAGE]</td></tr><tr style="background-color: [BGCOLOR];color: #FFFFFF;"><td style="padding:20px 15px;"><p style="text-align: center;margin: 0;"><span style="font-size: 30px;font-weight: bold;border: 2px solid #fff;padding: 8px 40px;display: inline-block;background-color: #FFFFFF;border-radius: 5px;color: #000000;">[COUPONCODE]</span></p><div style="font-size:22px; clear:both; display: block;margin-top: 20px;"><div style="float: left;"><span style="font-weight: bold;">' . __( 'ED-', 'giftware' ) . '</span> [EXPIRYDATE]</div><div style="float: right;font-weight: bold;">[AMOUNT]</div></div></td></tr><tr><td style="text-align: center;background-color: [MIDDLECOLOR];padding: 20px 10px;font-size: 16px;"><div>[MESSAGE]</div><div style="text-align: center;font-size: 22px;padding-top: 10px;"><span style="font-weight: bold;">' . __( 'From:', 'giftware' ) . '</span>[FROM]</div></td></tr><tr style="background-color: [DESCLAIMERCOLOR];color: #FFFFFF;;text-align: center;margin-top: 15px;"><td style="padding: 30px 10px;">[DISCLAIMERTEXT]</td></tr></tbody></table></div><style>@media screen and (max-width: 600px){.main-container{width: 100% !important;}}</style>';
				}

				// expiry date issue in customizable gc.
				$general_settings = get_option( 'wps_wgm_general_settings', array() );

				$selected_date = $wps_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_enable_selected_format' );

				if ( '' != $selected_date || ! empty( $selected_date ) ) {
					$giftcard_selected_date  = $wps_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_enable_selected_date' );

					if ( __( 'No Expiration', 'giftware' ) != $args['expirydate'] ) {
						if ( 'd/m/Y' == $selected_date ) {
							$date = $args['expirydate'];
							$date = str_replace( '/', '-', $date );
							$new_date = gmdate( 'Y-m-d', strtotime( $date ) );
							$new_format = gmdate( 'Y-m-d', strtotime( '-1 day', strtotime( $new_date ) ) );
							$new_formatt = gmdate( 'd/m/Y', strtotime( $new_format ) );
							$args['expirydate'] = $new_formatt;

						} else {

							$args['expirydate'] = gmdate( $selected_date, strtotime( '-1 day', strtotime( $args['expirydate'] ) ) );

						}
					}
				} else {
					$args['expirydate'] = gmdate( 'Y-m-d', strtotime( '-1 day', strtotime( $args['expirydate'] ) ) );
				}

				$html = str_replace( '[FEATUREDIMAGE]', $featured_image, $html );
				$html = str_replace( '[EXPIRYDATE]', $args['expirydate'], $html );
				$html = str_replace( '[AMOUNT]', $args['amount'], $html );
				$html = str_replace( '[MESSAGE]', nl2br( $args['message'] ), $html );
				$html = str_replace( '[FROM]', $args['from'], $html );
				$html = str_replace( '[DISCLAIMERTEXT]', $disclaimer, $html );
				$html = str_replace( '[COUPONCODE]', $args['coupon'], $html );

				if ( ! empty( $custmizable_giftcard_settings['wps_wgm_custom_giftcard_bg_color'] ) ) {
					$html = str_replace( '[BGCOLOR]', $custmizable_giftcard_settings['wps_wgm_custom_giftcard_bg_color'], $html );
				} else {
					$html = str_replace( '[BGCOLOR]', '#e33b3b', $html );
				}

				if ( ! empty( $custmizable_giftcard_settings['wps_wgm_custom_giftcard_middle_color'] ) ) {
					$html = str_replace( '[MIDDLECOLOR]', $custmizable_giftcard_settings['wps_wgm_custom_giftcard_middle_color'], $html );
				} else {
					$html = str_replace( '[MIDDLECOLOR]', '#f1f1f1', $html );
				}

				if ( ! empty( $custmizable_giftcard_settings['wps_wgm_custom_giftcard_desclaimer_color'] ) ) {
					$html = str_replace( '[DESCLAIMERCOLOR]', $custmizable_giftcard_settings['wps_wgm_custom_giftcard_desclaimer_color'], $html );
				} else {
					$html = str_replace( '[DESCLAIMERCOLOR]', '#9b9090', $html );
				}

				$html = apply_filters( 'wps_cgc_customized_giftcard_email_template', $html, $disclaimer, $featured_image, $args );
			}
			return $html;
		}

		/**
		 * Upload images for customizable giftcard.
		 */
		public function wps_cgc_custmizable_upload_own_img() {
			check_ajax_referer( 'wps-cgc-verify-nonce', 'wps_nonce' );
			$response['result'] = false;
			$response['message'] = __( 'Image cannot upload right now, please try later!', 'giftware' );
			$upload_dir_path = WPS_UWGC_UPLOAD_DIR . '/cgw_own_img';
			if ( ! is_dir( $upload_dir_path ) ) {
				wp_mkdir_p( $upload_dir_path );
				chmod( $upload_dir_path, 0775 );
			}
			$wps_file_type = isset( $_FILES['file']['type'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['type'] ) ) : '';
			$wps_file_type = isset( $_FILES['file']['type'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['type'] ) ) : '';
			if ( ( 'image/gif' == $wps_file_type ) || ( 'image/jpeg' == $wps_file_type ) || ( 'image/jpg' == $wps_file_type ) || ( 'image/pjpeg' == $wps_file_type ) || ( 'image/x-png' == $wps_file_type ) || ( 'image/png' == $wps_file_type ) ) {
				$file_name = isset( $_FILES['file']['name'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['name'] ) ) : '';
				if ( ! file_exists( WPS_UWGC_UPLOAD_DIR . '/cgw_own_img/' . $file_name ) ) {
					$wps_temp_name = isset( $_FILES['file']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['tmp_name'] ) ) : '';
					move_uploaded_file( $wps_temp_name, WPS_UWGC_UPLOAD_DIR . '/cgw_own_img/' . $file_name );
				}
				$response['result'] = true;
				$response['message'] = __( 'Successfully Uploaded!', 'giftware' );
			}
			echo json_encode( $response );
			wp_die();
		}

		/**
		 * Upload images for customizable giftcard.
		 */
		public function wps_cgc_custmizable_admin_uploads_name() {
			check_ajax_referer( 'wps-cgc-verify-nonce', 'wps_nonce' );
			$image = isset( $_POST['image_name'] ) ? sanitize_text_field( wp_unslash( $_POST['image_name'] ) ) : '';
			if ( isset( $image ) && ! empty( $image ) ) {
				print_r( $image );
				wp_die();
			}
		}

		/**
		 * Item meta data for customizable giftcard.
		 *
		 * @param array $item_meta Item meta.
		 * @param mixed $product_id Product id.
		 */
		public function wps_cgc_custmizable_item_meta_data( $item_meta, $product_id ) {

			// phpcs:disable WordPress.Security.NonceVerification.Missing
			// check_admin_referer( 'wps_wgm_single_nonce', 'wps_wgm_single_nonce_field' );
			if ( isset( $_POST['selected_image'] ) && ! empty( $_POST['selected_image'] ) ) {
				$image_entire_url = sanitize_text_field( wp_unslash( $_POST['selected_image'] ) );
				$item_meta['wps_cgc_image'] = $image_entire_url;
				if ( 'Custom' == $_POST['selected_image'] ) {
					$upload_dir_path = WPS_UWGC_UPLOAD_DIR . '/cgc_own_img';
					if ( ! is_dir( $upload_dir_path ) ) {
						wp_mkdir_p( $upload_dir_path );
						chmod( $upload_dir_path, 0775 );
					}
					$wps_file_custom_type = isset( $_FILES['wps_cgc_custom_img']['type'] ) ? sanitize_text_field( wp_unslash( $_FILES['wps_cgc_custom_img']['type'] ) ) : '';
					if ( ( 'image/gif' == $wps_file_custom_type ) || ( 'image/jpeg' == $wps_file_custom_type ) || ( 'image/jpg' == $wps_file_custom_type ) || ( 'image/pjpeg' == $wps_file_custom_type ) || ( 'image/x-png' == $wps_file_custom_type ) || ( 'image/png' == $wps_file_custom_type ) ) {
						$file_name = isset( $_FILES['wps_cgc_custom_img']['name'] ) ? sanitize_text_field( wp_unslash( $_FILES['wps_cgc_custom_img']['name'] ) ) : '';
						if ( ! file_exists( WPS_UWGC_UPLOAD_DIR . '/cgc_own_img/' . $file_name ) ) {
							$wps_temp_name = isset( $_FILES['wps_cgc_custom_img']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['wps_cgc_custom_img']['tmp_name'] ) ) : '';
							move_uploaded_file( $wps_temp_name, WPS_UWGC_UPLOAD_DIR . '/cgc_own_img/' . $file_name );
						}
						$item_meta['wps_cgc_custom_img'] = $file_name;
					}
				}
			}
			$item_meta = apply_filters( 'wps_cgc_item_meta_data', $item_meta, $product_id );
			return $item_meta;
			// phpcs:enable WordPress.Security.NonceVerification.Missing
		}

		/**
		 * Item meta data for customizable giftcard.
		 *
		 * @param array $wps_cgc_common_arr Instance.
		 * @param array $item Item.
		 * @param array $order Order.
		 */
		public function wps_cgc_custmizable_gift_common_arr( $wps_cgc_common_arr, $item, $order ) {

			$product_id = $wps_cgc_common_arr['product_id'];
			$is_customizable = get_post_meta( $product_id, 'woocommerce_customizable_giftware', true );
			$cgc_file_name = '';
			$choosen_image = '';
			if ( isset( $is_customizable ) && ! empty( $is_customizable ) && 'yes' == $is_customizable ) {

				$item_meta_data = $item->get_meta_data();

				foreach ( $item_meta_data as $key => $value ) {
					if ( isset( $value->key ) && 'Choosen Image' == $value->key && ! empty( $value->value ) ) {

						$choosen_image = $value->value;
					}
					if ( isset( $value->key ) && 'File Name' == $value->key && ! empty( $value->value ) ) {

						$cgc_file_name = $value->value;
					}
				}
				$wps_cgc_common_arr['choosen_image'] = $choosen_image;
				$wps_cgc_common_arr['cgc_file_name'] = $cgc_file_name;

				$wps_cgc_common_arr = apply_filters( 'wps_cgc_customizable_gc_common_arr', $wps_cgc_common_arr, $item, $order );
				return $wps_cgc_common_arr;
			} else {
				return $wps_cgc_common_arr;
			}
		}

		/**
		 * Item meta data for customizable giftcard.
		 *
		 * @param array $args Argument.
		 * @param array $item Item.
		 */
		public function wps_cgc_custmizable_resend_mail_arr_update( $args, $item ) {
			$product_id = $args['product_id'];
			$is_customizable = get_post_meta( $product_id, 'woocommerce_customizable_giftware', true );
			$cgc_file_name = '';
			$choosen_image = '';
			$cgc_uploaded_file_name = '';
			if ( isset( $is_customizable ) && ! empty( $is_customizable ) && 'yes' == $is_customizable ) {

				$item_meta_data = $item->get_meta_data();
				if ( isset( $item_meta_data ) && ! empty( $item_meta_data ) && is_array( $item_meta_data ) ) {
					foreach ( $item_meta_data as $key => $value ) {
						if ( isset( $value->key ) && 'Choosen Image' == $value->key && ! empty( $value->value ) ) {

							$choosen_image = $value->value;
						}
						if ( isset( $value->key ) && 'File Name' == $value->key && ! empty( $value->value ) ) {

							$cgc_file_name = $value->value;
						}
						if ( isset( $value->key ) && 'Uploaded File Name' == $value->key && ! empty( $value->value ) ) {

							$cgc_uploaded_file_name = $value->value;
						}
					}
				}
				$args['choosen_image'] = $choosen_image;
				$args['cgc_file_name'] = $cgc_file_name;
				$args['cgc_uploaded_file_name'] = $cgc_uploaded_file_name;

				$args = apply_filters( 'wps_cgc_customizable_gc_common_arr', $args, $item, '' );

				return $args;
			} else {
				return $args;
			}
		}
		/**
		 * This function is used to get the expiry date format for customizable gift card.
		 * @param string $exp_date Expiry date.
		 * @param string $product_id Product ID.
		 * @return string Expiry date format.
		 */
		public function wps_cgc_get_expiry_date_format( $exp_date = '', $product_id = '' ) {

			$general_settings = get_option( 'wps_wgm_general_settings', array() );
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			
			/////////////////////////////////////////.
			$product_id = isset( $_POST['product_id'] ) ? $_POST['product_id'] : $product_id;
			
			$local_expiry_day = get_post_meta($product_id  ,'wps_wgm_local_setting_giftcard_expiry',true);
			if ( empty($local_expiry_day) || 0 == $local_expiry_day ){
				$expiry_date = $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_giftcard_expiry' );
			}else {
				$expiry_date = $local_expiry_day;
			}
			////////////////////////////////////////.
		
			$selected_date = $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_general_setting_enable_selected_format' );
			$todaydate = date_i18n( 'Y-m-d' );
			if ( isset( $expiry_date ) && ! empty( $expiry_date ) ) {
				if ( 0 < $expiry_date || 0 === $expiry_date ) {

					if ( isset( $_POST['send_date'] ) && null != $_POST['send_date'] && '' != $_POST['send_date'] && 'undefined' != $_POST['send_date'] ) {
						$todaydate = sanitize_text_field( wp_unslash( $_POST['send_date'] ) );
						if ( is_string( $todaydate ) ) {
							if ( isset( $selected_date ) && null != $selected_date && '' != $selected_date ) {
								if ( 'd/m/Y' == $selected_date ) {
									$todaydate = str_replace( '/', '-', $todaydate );
								}
							}
						}
					}
					if ( isset( $selected_date ) && null != $selected_date && '' != $selected_date && wps_uwgc_pro_active() ) {
						$selected_date = apply_filters( 'wps_wgm_selected_date_format', $selected_date );
						$expirydate_format = date_i18n( $selected_date, strtotime( "$todaydate +$expiry_date day" ) );
					} else {
						$expirydate_format = date_i18n( 'Y-m-d', strtotime( "$todaydate +$expiry_date day" ) );
					}
					if ('d/m/Y' == $selected_date ) {
						$date = $expirydate_format;
						$date = str_replace( '/', '-', $date );
						$new_date = gmdate( 'Y-m-d', strtotime( $date ) );
						$new_format = gmdate( 'Y-m-d', strtotime( '-1 day', strtotime( $new_date ) ) );
						$new_formatt = gmdate( 'd/m/Y', strtotime( $new_format ) );
						$expirydate_format = $new_formatt;
					} else {
						$expirydate_format = gmdate( $selected_date, strtotime( '-1 day', strtotime( $expirydate_format ) ) );
					}
				}
			} else {
				$expirydate_format = __( 'No Expiration', 'giftware' );
			}
			if ( '' != $exp_date ) {
				return $expirydate_format;
			}
			echo $expirydate_format;
			wp_die();
		}

		/**
		 * This function is used to upload image for customizable gift card.
		 * @return void
		 */
		public function wps_uwgc_cgc_submit_per_upload_image() {
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$response['result'] = false;
			$response['message'] = __( 'Image cannot upload right now, please try later!', 'giftware' );
			$upload_dir_path = WPS_UWGC_UPLOAD_DIR . '/cgc_admin_own_img';
			if ( ! is_dir( $upload_dir_path ) ) {
				wp_mkdir_p( $upload_dir_path );
				chmod( $upload_dir_path, 0775 );
			}
			$wps_file_type = isset( $_FILES['file']['type'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['type'] ) ) : '';
			if ( ( 'image/gif' == $wps_file_type ) || ( 'image/jpeg' == $wps_file_type ) || ( 'image/jpg' == $wps_file_type ) || ( 'image/pjpeg' == $wps_file_type ) || ( 'image/x-png' == $wps_file_type ) || ( 'image/png' == $wps_file_type ) ) {
				$file_name = isset( $_FILES['file']['name'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['name'] ) ) : '';
				if ( ! file_exists( WPS_UWGC_UPLOAD_DIR . '/cgc_admin_own_img/' . $file_name ) ) {
					$wps_temp_name = isset( $_FILES['file']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['file']['tmp_name'] ) ) : '';
					move_uploaded_file( $wps_temp_name, WPS_UWGC_UPLOAD_DIR . '/cgc_admin_own_img/' . $file_name );
				}
				$wps_wgm_customizable_settings = get_option( 'wps_wgm_customizable_settings', true );
				if ( ! is_array( $wps_wgm_customizable_settings ) ) {
					$wps_wgm_customizable_settings = array();
				}

				$wps_wgm_customize_email_template_image = isset( $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] ) && is_array( $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] )
					? $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image']
					: array();

				$wps_wgm_customize_email_template_image[] = $file_name;

				$wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] = $wps_wgm_customize_email_template_image;

				update_option( 'wps_wgm_customizable_settings', $wps_wgm_customizable_settings );

				$response['result'] = true;
				$response['message'] = __( 'Successfully Uploaded!', 'giftware' );

			} else {
				$response['result'] = false;
				$response['message'] = __( 'Invalid file type.', 'giftware' );
			}
			echo json_encode( $response );
			wp_die();
		}

		/**
		 * This function is used to remove image name for customizable gift card.
		 * @return void
		 */
		public function wps_wgm_remove_image_name() {
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			$wps_wgm_customizable_settings = get_option( 'wps_wgm_customizable_settings', true );
			if ( ! is_array( $wps_wgm_customizable_settings ) ) {
				$wps_wgm_customizable_settings = array();
			}
			$wps_wgm_customize_email_template_image = isset( $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] ) && is_array( $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] )
				? $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image']
				: array();

			$remove_index = isset($_POST['remove_image']) ? intval($_POST['remove_image']) : -1;
			if ( isset( $wps_wgm_customize_email_template_image[ $remove_index ] ) ) {
				unset( $wps_wgm_customize_email_template_image[ $remove_index ] );
				$wps_wgm_customize_email_template_image = array_values( $wps_wgm_customize_email_template_image );
			}

			if ( ! empty( $wps_wgm_customize_email_template_image ) ) {
				$wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] = $wps_wgm_customize_email_template_image;
			} else {
				unset( $wps_wgm_customizable_settings['wps_wgm_customize_email_template_image'] );
			}
			update_option( 'wps_wgm_customizable_settings', $wps_wgm_customizable_settings );
			wp_die();
		}		
	}
}
