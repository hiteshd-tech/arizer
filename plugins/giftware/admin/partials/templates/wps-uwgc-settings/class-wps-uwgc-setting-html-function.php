<?php
/**
 * Exit if accessed directly
 *
 * @package    Ultimate Woocommerce Gift Cards
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

if ( ! class_exists( 'Wps_Uwgc_Setting_Html_Function' ) ) {
	/**This class is for generating the html for the settings.
	 *
	 * This file use to display the function fot the html
	 *
	 * @package    Ultimate Woocommerce Gift Cards
	 * @author     WP Swings <webmaster@wpswings.com>
	 */
	class Wps_Uwgc_Setting_Html_Function {

		/**
		 * Function to generate single selct drop down
		 *
		 * @since 1.0.0
		 * @name wps_uwgc_generate_single_select_dropdown().
		 * @param array $value Array of html.
		 * @param array $saved_settings Array of html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_uwgc_generate_single_select_dropdown( $value, $saved_settings ) {
			$selectedvalue = isset( $saved_settings[ $value['id'] ] ) ? ( $saved_settings[ $value['id'] ] ) : array();
			if ( '' == $selectedvalue ) {
				$selectedvalue = '';
			}
			?>
			<select name="<?php echo esc_attr( array_key_exists( 'id', $value ) ? $value['id'] : '' ); ?>" class="<?php echo esc_attr( array_key_exists( 'class', $value ) ? $value['class'] : '' ); ?>">
				<?php
				if ( ! empty( $value['custom_attribute'] ) && is_array( $value['custom_attribute'] ) ) {
					foreach ( $value['custom_attribute'] as $option ) {
						$select = 0;
						if ( $selectedvalue == $option ) {
							$select = 1;
						}
						?>
						<option value="<?php echo esc_attr( $option ); ?>" <?php echo selected( 1, $select ); ?> ><?php echo esc_attr( $option ); ?></option>
						<?php
					}
				}
				?>
					 
			</select>
			<?php
		}

		/**
		 * This function is used to generate additional html fields.
		 *
		 * @name wps_uwgc_generate_additional_info_field
		 * @param String $text text to display.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_generate_additional_info_field( $text ) {
			?>
			<p class="wps_uwgc_additional_info">
				<?php echo esc_html( $text ); ?>
			</p>
			<?php
		}

		/**
		 * This function is used to generate email html
		 *
		 * @name wps_wgm_generate_email_html
		 * @param array $value Array of html.
		 * @param array $saved_settings Array of html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_wgm_generate_email_html( $value, $saved_settings ) {
			$wps_wgm_value = isset( $saved_settings[ $value ['id'] ] ) ? $saved_settings[ $value['id'] ] : '';
			?>
			<label for="<?php echo esc_attr( array_key_exists( 'id', $value ) ? $value['id'] : '' ); ?>">
				<input type="email" 
				<?php
				if ( array_key_exists( 'custom_attribute', $value ) ) {

					foreach ( $value['custom_attribute'] as $attribute_name => $attribute_val ) {
						echo wp_kses_post( $attribute_name . '=' . $attribute_val );
					}
				}
				?>
				value="<?php echo esc_attr( $wps_wgm_value ); ?>" name="<?php echo esc_attr( array_key_exists( 'id', $value ) ? $value['id'] : '' ); ?>" id="<?php echo esc_attr( array_key_exists( 'id', $value ) ? $value['id'] : '' ); ?>"
				class="<?php echo esc_attr( array_key_exists( 'class', $value ) ? $value['class'] : '' ); ?>"><?php echo esc_attr( array_key_exists( 'desc', $value ) ? $value['desc'] : '' ); ?>
			</label>
			<?php
		}

		/**
		 * This function is used to get available payment methods for giftcard
		 *
		 * @name wps_uwgc_payment_method
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_payment_method() {
			$giftcard_available_gateways = array();
			$available_gateways = WC()->payment_gateways->get_available_payment_gateways();
			if ( isset( $available_gateways ) ) {
				foreach ( $available_gateways as $key => $available_gateway ) {
					$giftcard_available_gateways[] = array(
						'id' => $key,
						'name' => $available_gateway->title,
					);
				}
			}
			return $giftcard_available_gateways;
		}

		/**
		 * This function is used to create the mail notification template to show the amount left
		 *
		 * @name wps_uwgc_mail_notification_to_show_amount_left
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_mail_notification_to_show_amount_left() {
			$wps_uwgc_mail_settings = get_option( 'wps_wgm_mail_settings', array() );
			if ( array_key_exists( 'wps_wgm_mail_setting_receive_coupon_message', $wps_uwgc_mail_settings ) ) {
				$giftcard_receive_coupon_message = $wps_uwgc_mail_settings['wps_wgm_mail_setting_receive_coupon_message'];
			}
			if ( empty( $giftcard_receive_coupon_message ) || null == $giftcard_receive_coupon_message ) {
				$giftcard_receive_coupon_message = '<center style="width: 100%;">
				<table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="100%" style="max-width: 600px; background-color:#0467A2;">
				<tr>
				<td style="padding: 20px 0; text-align: center">
				<p style="font-size: 20px; color: #fff; font-family: sans-serif; text-align: center;">[SITENAME]</p>
				</td>
				</tr>
				</table>
				<table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="100%" style="max-width: 600px;">
				<tr>
				<td style="padding: 40px 10px;width: 100%;font-size: 12px; font-family: sans-serif; mso-height-rule: exactly; line-height:18px; text-align: center; color: #888888;">
				<p style="font-size: 18px; color: #575757; text-align: center; font-family: sans-serif;">' . __( 'Hello, This is the notification for your coupon amount. ', 'giftware' ) . '<br/>' . __( 'You have left with amount of ', 'giftware' ) . '[COUPONAMOUNT] ' . __( 'With coupon code. ', 'giftware' ) . '[COUPONCODE]</p>
				<span style="font-size: 16px; color: #575757; text-align: center; font-family: sans-serif;">' . __( 'Thank You', 'giftware' ) . '</span>
				</td>
				</tr>
				</table>
				<!-- Email Header : END -->
				<!-- Email Footer : BEGIN -->
				<table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="100%" style="max-width: 600px; background-color: #FCD347;">
				<tr>
				<td style="padding: 10px 10px;width: 100%;font-size: 12px; font-family: sans-serif; mso-height-rule: exactly; line-height:18px; text-align: center; color: #888888;">
				<p style="font-size: 14px; font-family: sans-serif; color: #fff; text-align: center;">[DISCLAIMER]</p>
				</td>
				</tr>
				</table>
				</div>
				</center>';
			}
			return $giftcard_receive_coupon_message;
		}

		/**
		 * This function is used to create the mail notification template to reminder the user about the coupon expiry
		 *
		 * @name wps_uwgc_mail_notification_reminder_email_body
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_mail_notification_reminder_email_body() {
			$wps_uwgc_mail_settings = get_option( 'wps_wgm_mail_settings', array() );
			if ( array_key_exists( 'wps_wgm_reminder_mail_body', $wps_uwgc_mail_settings ) ) {
				$wps_wgm_reminder_mail_body = $wps_uwgc_mail_settings['wps_wgm_reminder_mail_body'];
			}
			if ( empty( $wps_wgm_reminder_mail_body ) || null == $wps_wgm_reminder_mail_body ) {
				$wps_wgm_reminder_mail_body = '<table style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;" border="0" width="100%" cellspacing="0" cellpadding="0">
					<tbody>
						<tr>
							<td align="center">
								<table style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1);" border="0" width="600" cellspacing="0" cellpadding="20">
									<tbody>
										<tr>
											<td style="font-size: 16px; color: #333333;">
												<p style="font-size: 18px; font-family: sans-serif;">Hello,</p>
												<p style="font-size: 18px; font-family: sans-serif;">This is a friendly reminder from <strong>[SITENAME]</strong> – your gift card is about to expire!</p>

												<table style="width: 100%; background-color: #f2f2f2; border-radius: 5px; margin: 20px 0;" border="0" cellspacing="0" cellpadding="10">
													<tbody>
														<tr>
															<td><strong>Gift Card Code:</strong></td>
															<td><span style="font-family: monospace;">[COUPONCODE]</span></td>
														</tr>
														<tr>
															<td><strong>Remaining Value:</strong></td>
															<td>[COUPONAMOUNT]</td>
														</tr>
													</tbody>
												</table>
												Please redeem it before the expiry date. Don’t miss your chance to use this value on your next order!
												<p style="text-align: center; margin: 30px 0;">
													<a style="display: inline-block; padding: 12px 25px; background-color: #0073aa; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold;" href="[SITEURL]">
														Use Your Gift Card Now
													</a>
												</p>
												<hr style="border: none; border-top: 1px solid #dddddd; margin: 40px 0;" />
												<p style="font-size: 14px; color: #666666;">[DISCLAIMER]</p>
												Thank you,
												The <strong>[SITENAME]</strong> Team
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
					</tbody>
				</table>';
			}
			return $wps_wgm_reminder_mail_body;
		}

		/**
		 * This function is used to create custom posts
		 *
		 * @name wps_uwgc_get_custom_pages
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_get_custom_pages() {
			$args = array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
			);

			$loop = new WP_Query( $args );
			$wps_uwgc_custom_pages = array();
			if ( $loop->have_posts() ) :
				global $product;
				while ( $loop->have_posts() ) :
					$loop->the_post();
					$wps_uwgc_custom_pages[] = array(
						'id' => $loop->post->ID,
						'name' => $loop->post->post_title,
					);
				endwhile;
			endif;
			return $wps_uwgc_custom_pages;
		}

		/**
		 * This function is used to create custom posts
		 *
		 * @name wps_uwgc_additional_common_settings_generate_html
		 * @param array $value Array of html.
		 * @param array $saved_settings Array of saved html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link http://www.wpswings.com/
		 */
		public function wps_uwgc_additional_common_settings_generate_html( $value, $saved_settings ) {
			$wps_uwgc_html = new WPS_UWGC_SETTING_HTML_FUNCTION();
			if ( 'singleSelectDropDown' == $value['type'] ) {
				$wps_uwgc_html->wps_uwgc_generate_single_select_dropdown( $value, $saved_settings );
			} elseif ( 'email' == $value['type'] ) {
				$this->wps_wgm_generate_email_html( $value, $saved_settings );
			} elseif ( 'button' == $value['type'] ) {
				$this->wps_wgm_generate_button_html( $value, $saved_settings );
			} elseif ( 'DiscountBox' == $value['type'] ) {
				$this->wps_wgm_generate_discount_box_html( $saved_settings );
			} elseif ( 'thankyouBox' == $value['type'] ) {
				$this->wps_uwgc_create_thankyou_box_html();
			} elseif ( 'textWithButtonForMultipleUpload' == $value['type'] ) {
				$this->wps_uwgc_text_with_button_for_multiple_upload( $value, $saved_settings );
			} elseif ( 'search&selectWithDesc' == $value['type'] ) {
				$settings_obj = new Woocommerce_Giftcard_Admin_Settings();
				$settings_obj->wps_wgm_generate_search_select_html( $value, $saved_settings );
				$wps_uwgc_html->wps_uwgc_generate_additional_info_field( 'Note: Enabling COD is just for testing purpose for Shipping functionality, Try to avoid it if Shipping functionality is not enable' );
			} elseif ( 'checkboxWithDesc' == $value['type'] ) {
				$settings_obj = new Woocommerce_Giftcard_Admin_Settings();
				$settings_obj->wps_wgm_generate_checkbox_html( $value, $saved_settings );
				$wps_uwgc_html->wps_uwgc_generate_additional_info_field( 'Note: Check this box only if you want to change the category for Giftcard Product.You have to select the category everytime you create a Gift Card product Default Gift Card category will not be assigned automatically' );
			} elseif ( 'multipleCheckbox' == $value['type'] ) {
				$this->wps_wgm_generate_multiple_checkbox_html( $saved_settings );
			} elseif ( 'TwilioDetailBox' == $value['type'] ) {
				$this->wps_wgm_generate_twilio_detail_box_html( $saved_settings );
			} elseif ( 'multipleCheckboxCheck' == $value['type'] ) {
				$this->wps_wgm_generate_multiple_checkbox_check_html( $saved_settings );
			} elseif ( 'multipleRadioButton' == $value['type'] ) {
				$this->wps_wgm_generate_multiple_radio_button_html( $saved_settings );
				echo '<p class = "wps_uwgc_additional_info">Note (Old Users): On Enabling MPDF library ( Import new <a href="' . esc_url( admin_url( 'edit.php?post_type=giftcard&page=uwgc-import-giftcard-templates' ) ) . '">templates</a>, Old ones will not be supported )</p>';
			} elseif ( 'WhatsappDetailBox' == $value['type'] ) {
				$this->wps_wgm_generate_whatsapp_detail_box_html( $saved_settings );
			}

		}

		/**
		 * Wps_wgm_generate_multiple_radio_button_html
		 *
		 * @param array $saved_settings setting.
		 * @return void
		 */
		public function wps_wgm_generate_multiple_radio_button_html( $saved_settings ) {
			if ( isset( $saved_settings ) ) {
				$wps_wgm_select_library     = isset( $saved_settings['wps_wgm_select_library'] ) ? $saved_settings['wps_wgm_select_library'] : '';

				if ( 'mpdf' == $wps_wgm_select_library ) {

				} else {
					$wps_wgm_select_library = 'wkhtmltopdf';
				}
				?>
				<label for="wps_wgm_enable_mpdf_library">
					<input type="radio" <?php checked( $wps_wgm_select_library, 'mpdf' ); ?> value="mpdf" name="wps_wgm_select_library" id="wps_wgm_enable_mpdf_library" class="input-text"><?php esc_html_e( 'MPdf', 'giftware' ); ?>
				</label>
				<label for="wps_wgm_enable_wkhtmltopdf_library">
					<input type="radio" <?php checked( $wps_wgm_select_library, 'wkhtmltopdf' ); ?> value="wkhtmltopdf" name="wps_wgm_select_library" id="wps_wgm_enable_wkhtmltopdf_library" class="input-text"><?php esc_html_e( 'WKHTMLTOPDF', 'giftware' ); ?>
				</label>
				<?php
			}
		}

		/**
		 * Wps_wgm_generate_multiple_checkbox_check_html
		 *
		 * @param array $saved_settings setting.
		 * @return void
		 */
		public function wps_wgm_generate_multiple_checkbox_check_html( $saved_settings ) {
			if ( isset( $saved_settings ) ) {
				$wps_wgm_from_field     = isset( $saved_settings['wps_wgm_from_field'] ) ? 1 : 0;
				$wps_wgm_message_field  = isset( $saved_settings['wps_wgm_message_field'] ) ? 1 : 0;
				$wps_wgm_to_email_field = isset( $saved_settings['wps_wgm_to_email_field'] ) ? 1 : 0;
				?>
				<label for="wps_wgm_from_field">
					<input type="checkbox" <?php checked( $wps_wgm_from_field, 1 ); ?> name="wps_wgm_from_field" id="wps_wgm_from_field" class="input-text"><?php esc_html_e( 'From', 'giftware' ); ?>
				</label>
				<label for="wps_wgm_message_field">
					<input type="checkbox" <?php checked( $wps_wgm_message_field, 1 ); ?> name="wps_wgm_message_field" id="wps_wgm_message_field" class="input-text"><?php esc_html_e( 'Message', 'giftware' ); ?>
				</label>
				<label for="wps_wgm_to_email_field">
					<input type="checkbox" <?php checked( $wps_wgm_to_email_field, 1 ); ?> name="wps_wgm_to_email_field" id="wps_wgm_to_email_field" class="input-text"><?php esc_html_e( 'Email and Name', 'giftware' ); ?>
				</label>
				<?php
			}
		}

		/**
		 * Function to generate multiple checkbox
		 *
		 * @since 1.0.0
		 * @name wps_wgm_generate_multiple_checkbox_html()
		 * @param array $saved_settings Array for generating mutiple checkbox.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_wgm_generate_multiple_checkbox_html( $saved_settings ) {
			if ( isset( $saved_settings ) ) {
				$wps_wgm_email_to_recipient = isset( $saved_settings['wps_wgm_email_to_recipient'] ) ? 1 : 0;
				$wps_wgm_downloadable = isset( $saved_settings['wps_wgm_downloadable'] ) ? 1 : 0;
				$wps_wgm_shipping = isset( $saved_settings['wps_wgm_shipping'] ) ? 1 : 0;
				if ( array_key_exists( 'wps_wgm_send_giftcard', $saved_settings ) && 'customer_choose' == $saved_settings['wps_wgm_send_giftcard'] ) {
					if ( array_key_exists( 'wps_wgm_customer_select_setting_enable', $saved_settings ) && is_array( $saved_settings['wps_wgm_customer_select_setting_enable'] ) ) {
						$wps_wgm_email_to_recipient = isset( $saved_settings['wps_wgm_customer_select_setting_enable']['Email_to_recipient'] ) ? $saved_settings['wps_wgm_customer_select_setting_enable']['Email_to_recipient'] : 0;
						$wps_wgm_downloadable = isset( $saved_settings['wps_wgm_customer_select_setting_enable']['Downloadable'] ) ? $saved_settings['wps_wgm_customer_select_setting_enable']['Downloadable'] : 0;
						$wps_wgm_shipping = isset( $saved_settings['wps_wgm_customer_select_setting_enable']['Shipping'] ) ? $saved_settings['wps_wgm_customer_select_setting_enable']['Shipping'] : 0;
					}
					if ( '0' == $wps_wgm_email_to_recipient && '0' == $wps_wgm_shipping && '0' == $wps_wgm_downloadable ) {
						$wps_wgm_email_to_recipient = 1;
					}
				} else {
					$wps_wgm_email_to_recipient = 0;
					$wps_wgm_shipping = 0;
					$wps_wgm_downloadable = 0;
				}
				?>
				<label for="wps_wgm_email_to_recipient">
					<input type="checkbox" <?php checked( $wps_wgm_email_to_recipient, 1 ); ?> name="wps_wgm_email_to_recipient" id="wps_wgm_email_to_recipient" class="input-text"><?php esc_html_e( 'Email To Recipient', 'giftware' ); ?>
				</label>
				<label for="wps_wgm_downloadable">
					<input type="checkbox" <?php checked( $wps_wgm_downloadable, 1 ); ?> name="wps_wgm_downloadable" id="wps_wgm_downloadable" class="input-text"><?php esc_html_e( 'Downloadable', 'giftware' ); ?>
				</label>
				<label for="wps_wgm_shipping">
					<input type="checkbox" <?php checked( $wps_wgm_shipping, 1 ); ?> name="wps_wgm_shipping" id="wps_wgm_shipping" class="input-text"><?php esc_html_e( 'Shipping', 'giftware' ); ?>
				</label>					
				<?php
			}
		}

		/**
		 * Function to generate normal button html
		 *
		 * @since 1.0.0
		 * @name wps_wgm_generate_button_html()
		 * @param array $value Array of buttons.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_wgm_generate_button_html( $value ) {
			?>
			<input type="button" name="<?php echo esc_attr( array_key_exists( 'name', $value ) ? $value['name'] : '' ); ?>" class="button-primary" id="<?php echo esc_attr( array_key_exists( 'id', $value ) ? $value['id'] : '' ); ?>" value="<?php echo esc_attr( array_key_exists( 'value', $value ) ? $value['value'] : '' ); ?>">
			<?php
			$setting_obj = new Woocommerce_Giftcard_Admin_Settings();
			$setting_obj->wps_wgm_generate_bottom_description_field( $value );
		}

		/**
		 * Function to generate Discount boc for discount tab
		 *
		 * @since 1.0.0
		 * @name wps_wgm_generate_discount_box_html()
		 * @param array $saved_settings Array of html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_wgm_generate_discount_box_html( $saved_settings ) {
			if ( isset( $saved_settings ) && ! empty( $saved_settings ) ) {
				if ( array_key_exists( 'wps_wgm_discount_type', $saved_settings ) && ! empty( $saved_settings['wps_wgm_discount_type'] ) ) {
					$wps_wgm_discount_type = $saved_settings['wps_wgm_discount_type'];
				}
			} else {
				$wps_wgm_discount_type = 'Fixed';
			}

			?>
			<tr valign="top" class="wps_wgm_discount_row" style="display: none;" id="DiscountBox">
				<th>
					<label for="wps_wgm_discount_fields"><?php esc_html_e( 'Enter Discount within Price Range', 'giftware' ); ?></label>
				</th>
				<td class="forminp forminp-text">
					<table class="form-table wp-list-table widefat fixed striped wps_wgm_discount_table">
					<tbody class="wps_wgm_discount_tbody">	
							<tr valign="top">
								<th><?php esc_html_e( 'Minimum', 'giftware' ); ?></th>
								<th><?php esc_html_e( 'Maximum', 'giftware' ); ?></th>
								<?php
								if ( 'Fixed' == $wps_wgm_discount_type ) {
									?>
									<th><?php esc_html_e( 'Discount Amount', 'giftware' ); ?></th>
									<?php
								} elseif ( 'Percentage' == $wps_wgm_discount_type ) {
									?>
									<th><?php esc_html_e( 'Discount Percentage(%)', 'giftware' ); ?></th>
									<?php
								}
								?>
								<th class="wps_wgm_remove_discount_content"><?php esc_html_e( 'Action', 'giftware' ); ?></th>
							</tr>
							<?php
				
							if ( isset( $saved_settings['wps_wgm_discount_minimum'] ) && null !== $saved_settings['wps_wgm_discount_minimum'] && isset( $saved_settings['wps_wgm_discount_maximum'] ) && null !== $saved_settings['wps_wgm_discount_maximum'] && isset( $saved_settings['wps_wgm_discount_current_type'] ) && null !== $saved_settings['wps_wgm_discount_current_type'] ) {
								if ( count( $saved_settings['wps_wgm_discount_minimum'] ) == count( $saved_settings['wps_wgm_discount_maximum'] ) && count( $saved_settings['wps_wgm_discount_maximum'] ) == count( $saved_settings['wps_wgm_discount_current_type'] ) ) {
									foreach ( $saved_settings['wps_wgm_discount_minimum'] as $key => $value ) {
										?>
										<tr valign="top">
											<td class="forminp forminp-text">
												<label for="wps_wgm_discount_minimum">
													<input type="text" name="wps_wgm_discount_minimum[]" class="wps_wgm_discount_minimum input-text wc_input_price wps_price_range" required="" value="<?php echo esc_attr( $saved_settings['wps_wgm_discount_minimum'][ $key ] ); ?>">
												</label>
											</td>
											<td class="forminp forminp-text">
												<label for="wps_wgm_discount_maximum">
													<input type="text" name="wps_wgm_discount_maximum[]" class="wps_wgm_discount_maximum input-text wc_input_price wps_price_range" required="" value="<?php echo esc_attr( $saved_settings['wps_wgm_discount_maximum'][ $key ] ); ?>">
												</label>
											</td>
											<td class="forminp forminp-text">
												<label for="wps_wgm_discount_current_type">
													<input type="text" name="wps_wgm_discount_current_type[]" class="wps_wgm_discount_current_type input-text wc_input_price wps_price_range <?php echo ( 'Percentage' == $wps_wgm_discount_type ) ? 'wps_wgm_discount_percent_range' : ''; ?>" required=""  value="<?php echo esc_attr( $saved_settings['wps_wgm_discount_current_type'][ $key ] ); ?>">
												</label>
											</td>							
											<td class="wps_wgm_remove_discount_content forminp forminp-text">
												<input type="button" value="<?php esc_html_e( 'Remove', 'giftware' ); ?>" class="wps_wgm_remove_discount button" >
											</td>
										</tr>
										<?php
									}
								}
							} else {
								
								?>
								<tr valign="top">
									<td class="forminp forminp-text">
										<label for="wps_wgm_discount_minimum">
											<input type="text" name="wps_wgm_discount_minimum[]" class="wps_wgm_discount_minimum input-text wc_input_price wps_price_range" required="">
										</label>
									</td>
									<td class="forminp forminp-text">
										<label for="wps_wgm_discount_maximum">
											<input type="text" name="wps_wgm_discount_maximum[]" class="wps_wgm_discount_maximum input-text wc_input_price wps_price_range" required="">
										</label>
									</td>
									<td class="forminp forminp-text">
										<label for="wps_wgm_discount_current_type">
											<input type="text" name="wps_wgm_discount_current_type[]" class="wps_wgm_discount_current_type input-text wc_input_price wps_price_range <?php echo ( 'Percentage' == $wps_wgm_discount_type ) ? 'wps_wgm_discount_percent_range' : ''; ?>" required="">
										</label>
									</td>							
									<td class="wps_wgm_remove_discount_content forminp forminp-text">
										<input type="button" value="<?php esc_html_e( 'Remove', 'giftware' ); ?>" class="wps_wgm_remove_discount button" >
									</td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
					<input type="button" value="<?php esc_html_e( 'Add More', 'giftware' ); ?>" class="wps_wgm_add_more button wps_ml-35" id="wps_wgm_add_more">
				</td>
			</tr>
			<?php
		}

		/**
		 * Function to generate input text with button with add more feature
		 *
		 * @since 1.0.0
		 * @name wps_uwgc_text_with_button_for_multiple_upload()
		 * @param array $array_html Array of html.
		 * @param array $general_settings Array of general settings.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_uwgc_text_with_button_for_multiple_upload( $array_html, $general_settings ) {
			$wps_public_obj = new Woocommerce_Gift_Cards_Common_Function();
			?>
				<td class="forminp forminp-text">
				 <div id="browse_img_section">
					<?php
					$upload_dir_path = wp_upload_dir()['baseurl'] . '/cgc_admin_own_img';
					$count = 0;
					$wps_wgm_customize_email_template_image = $wps_public_obj->wps_wgm_get_template_data( $general_settings, 'wps_wgm_customize_email_template_image' );
					if ( isset( $wps_wgm_customize_email_template_image ) && ! empty( $wps_wgm_customize_email_template_image[0] ) ) {

						foreach ( $wps_wgm_customize_email_template_image as $value ) {
							?>

							<div class='<?php echo 'wps_wgm_addon_bulk_image_div wps_add_on_class_' . $count; ?>'>
						
								<input class="<?php echo 'wps_wgm_image_upload'; ?>" data-count='<?php echo $count; ?>' type="file" name="<?php echo 'wps_cgc_admin_custom_img'; ?>" style="display: none;">
								
								<input type="button" data-count="<?php echo $count; ?>" style="display:none" class='button cgm_upload_image_for_email' value='Upload'>
								<span class="wps_cgc_error_file_type"></span>
								<input type="hidden" name="upload_path" id="upload_path" value="<?php echo wp_upload_dir()['baseurl']; ?>">
								<input type="hidden" name="uploaded_image_value" id="uploaded_image_value" value="Giftcard">
								<p id="<?php echo 'wps_wgm_email_template_background_' . $count; ?>">
									<span class="wps_wgm_other_setting_remove_background wcgc_remove_img">
										<img src="<?php echo $upload_dir_path . '/' . $value; ?>" id="<?php echo 'wps_wgm_email_template_image_' . $count; ?>" width="150px" height="150px">
										<span id='<?php echo 'wps_wgm_remove_background_span_' . $count; ?>' class="wps_wgm_other_setting_remove_background_span wps_wgm_remove_background_span" data-value="<?php echo $count; ?>">X</span>
									</span>
								</p>
							</div>
							<?php
							$count++;
						}
						?>
							<input class="button wps_wgm_add_more_image image_upload_button"  id="<?php echo 'wps_wgm_add_more_image_' . $count; ?>" type="button" data-count='<?php echo $count; ?>' value="Add more">
							<?php
					} else {
						?>
						<?php
						$count = 0;
						?>
						<div class="wps_wgm_addon_bulk_image_div wps_add_on_class_<?php echo $count; ?>" >
							<input class="<?php echo 'wps_wgm_image_upload_' . esc_html( $count ); ?>" data-count="0"  type="file" name="<?php echo 'wps_cgc_admin_custom_img'; ?>">
							<input type="button" data-count="<?php echo esc_html( $count ); ?>" class='button cgm_upload_image_for_email' value='Upload'>
							<p class="description"><?php esc_html_e( 'Note: Suggested Dimension is (600*400)', 'giftware' ); ?></p>
							<span class="wps_cgc_error_file_type"></span>
							<input type="hidden" name="upload_path" id="upload_path" value="<?php echo wp_upload_dir()['baseurl']; ?>">
							<input type="hidden" name="uploaded_image_value" id="uploaded_image_value" value="Giftcard">
							<p id="<?php echo 'wps_wgm_email_template_background_' . esc_html( $count ); ?>" style="display: none;">
								<span class="wps_wgm_other_setting_remove_background wcgc_remove_img">
								<img src="" id="<?php echo 'wps_wgm_email_template_image_' . esc_html( $count ); ?>" width="150px" height="150px">
								<span id='<?php echo 'wps_wgm_remove_background_span_' . esc_html( $count ); ?>' style="display: none;" class="wps_wgm_other_setting_remove_background_span wps_wgm_remove_background_span" data-value="0">X</span>
								</span>
							</p>
						</div>
						<?php
					}
					?>
						</div>
					<input type="hidden" value="0">
				</td>
			<?php
		}

		/**
		 * Function to generate input text with button with add more feature
		 *
		 * @since 1.0.0
		 * @name wps_uwgc_create_thankyou_box_html()
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_uwgc_create_thankyou_box_html() {
			$wps_uwgc_thankyou_settings = get_option( 'wps_wgm_thankyou_order_settings', array() );
			if ( ! empty( $wps_uwgc_thankyou_settings ) ) {
				if ( array_key_exists( 'wps_wgm_thankyouorder_type', $wps_uwgc_thankyou_settings ) ) {
					$thankyouorder_type = isset( $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_type'] ) ? $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_type'] : 'wps_wgm_fixed_thankyou';
				}
				if ( array_key_exists( 'wps_wgm_thankyouorder_minimum', $wps_uwgc_thankyou_settings ) ) {
					$thankyouorder_min = isset( $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_minimum'] ) ? $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_minimum'] : array();
				}
				if ( array_key_exists( 'wps_wgm_thankyouorder_maximum', $wps_uwgc_thankyou_settings ) ) {
					$thankyouorder_max = isset( $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_maximum'] ) ? $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_maximum'] : array();
				}
				if ( array_key_exists( 'wps_wgm_thankyouorder_current_type', $wps_uwgc_thankyou_settings ) ) {
					$thankyouorder_value = isset( $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_current_type'] ) ? $wps_uwgc_thankyou_settings['wps_wgm_thankyouorder_current_type'] : array();
				}
			} else {
				$thankyouorder_type = 'wps_wgm_fixed_thankyou';
			}
			?>
			<tr valign="top" class="wps_uwgc_thankyouorder_row" id="thankyou_box" style="display: none;">
				<th>
					<label for="wps_uwgc_thankyouorder_fields"><?php esc_html_e( 'Enter Coupon Amount within Order Range', 'giftware' ); ?></label>
				</th>
				<td class="forminp forminp-text">
					<table class="form-table wp-list-table widefat fixed striped">
						<tbody class="wps_uwgc_thankyouorder_tbody">	
							<tr valign="top">
								<th><?php esc_html_e( 'Minimum', 'giftware' ); ?></th>
								<th><?php esc_html_e( 'Maximum', 'giftware' ); ?></th>
								<?php
								if ( isset( $thankyouorder_type ) && 'wps_wgm_fixed_thankyou' == $thankyouorder_type ) {
									?>
											<th><?php esc_html_e( 'ThankYou Gift Coupon Amount', 'giftware' ); ?></th>
										<?php
								} elseif ( isset( $thankyouorder_type ) && 'wps_wgm_percentage_thankyou' == $thankyouorder_type ) {
									?>
											<th><?php esc_html_e( 'ThankYou Gift Coupon Percentage(%)', 'giftware' ); ?></th>
										<?php
								}
								?>
								<th class="wps_uwgc_remove_thankyouorder_content"><?php esc_html_e( 'Action', 'giftware' ); ?></th>
							</tr>
							<?php
							if ( isset( $thankyouorder_min ) && null !== $thankyouorder_min && isset( $thankyouorder_max ) && null !== $thankyouorder_max && isset( $thankyouorder_value ) && null !== $thankyouorder_value ) {
								if ( count( $thankyouorder_min ) == count( $thankyouorder_max ) && count( $thankyouorder_max ) == count( $thankyouorder_value ) ) {
									foreach ( $thankyouorder_min as $key => $value ) {
										?>
												<tr valign="top">
													<td class="forminp forminp-text">
														<label for="wps_wgm_thankyouorder_minimum">
															<input type="text" name="wps_wgm_thankyouorder_minimum[]" class="wps_wgm_thankyouorder_minimum input-text wc_input_price" required="" placeholder = "No minimum" value="<?php echo esc_attr( $thankyouorder_min[ $key ] ); ?>">
														</label>
													</td>
													<td class="forminp forminp-text">
														<label for="wps_wgm_thankyouorder_maximum">
															<input type="text" name="wps_wgm_thankyouorder_maximum[]" class="wps_wgm_thankyouorder_maximum input-text wc_input_price" required="" placeholder = "No maximum" value="<?php echo esc_attr( $thankyouorder_max[ $key ] ); ?>">
														</label>
													</td>
													<td class="forminp forminp-text">
														<label for="wps_wgm_thankyouorder_current_type">
															<input type="text" name="wps_wgm_thankyouorder_current_type[]" class="wps_wgm_thankyouorder_current_type input-text wc_input_price" required=""  value="<?php echo esc_attr( $thankyouorder_value[ $key ] ); ?>">
														</label>
													</td>							
													<td class="wps_uwgc_remove_thankyouorder_content forminp forminp-text">
														<input type="button" value="<?php esc_attr_e( 'Remove', 'giftware' ); ?>" class="wps_uwgc_remove_thankyouorder button" >
													</td>
												</tr>
											<?php
									}
								}
							} else {
								?>
										<tr valign="top">
											<td class="forminp forminp-text">
												<label for="wps_wgm_thankyouorder_minimum">
													<input type="text" name="wps_wgm_thankyouorder_minimum[]" class="wps_wgm_thankyouorder_minimum input-text wc_input_price" required="">
												</label>
											</td>
											<td class="forminp forminp-text">
												<label for="wps_wgm_thankyouorder_maximum">
													<input type="text" name="wps_wgm_thankyouorder_maximum[]" class="wps_wgm_thankyouorder_maximum input-text wc_input_price" required="">
												</label>
											</td>
											<td class="forminp forminp-text">
												<label for="wps_wgm_thankyouorder_current_type">
													<input type="text" name="wps_wgm_thankyouorder_current_type[]" class="wps_wgm_thankyouorder_current_type input-text wc_input_price" required="">
												</label>
											</td>							
											<td class="wps_uwgc_remove_thankyouorder_content forminp forminp-text">
												<input type="button" value="<?php esc_attr_e( 'Remove', 'giftware' ); ?>" class="wps_uwgc_remove_thankyouorder button" >
											</td>
										</tr>
									<?php
							}
							?>
						</tbody>
					</table>
					<input type="button" value="<?php esc_attr_e( 'Add More', 'giftware' ); ?>" class="wps_uwgc_add_more button" id="wps_uwgc_add_more">
				</td>
			</tr>			
			<?php
		}

		/**
		 * Function to generate input text with button with add more feature
		 *
		 * @since 1.0.0
		 * @name wps_uwgc_create_thankyou_box_html()
		 * @param array $saved_settings Array of seeting html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_wgm_generate_twilio_detail_box_html( $saved_settings ) {
			$wps_wgm_enable_sms_notification = '';
			$wps_wgm_account_sid = '';
			$wps_wgm_auth_token = '';
			$wps_wgm_twilio_number = '';
			if ( isset( $saved_settings ) && ! empty( $saved_settings && is_array( $saved_settings ) ) ) {
				if ( array_key_exists( 'wps_wgm_enable_sms_notification', $saved_settings ) && ! empty( $saved_settings['wps_wgm_enable_sms_notification'] ) ) {
					$wps_wgm_enable_sms_notification = $saved_settings['wps_wgm_enable_sms_notification'];
				}
				if ( array_key_exists( 'wps_wgm_account_sid', $saved_settings ) && ! empty( $saved_settings['wps_wgm_account_sid'] ) ) {
					$wps_wgm_account_sid = $saved_settings['wps_wgm_account_sid'];
				}
				if ( array_key_exists( 'wps_wgm_auth_token', $saved_settings ) && ! empty( $saved_settings['wps_wgm_auth_token'] ) ) {
					$wps_wgm_auth_token = $saved_settings['wps_wgm_auth_token'];
				}
				if ( array_key_exists( 'wps_wgm_twilio_number', $saved_settings ) && ! empty( $saved_settings['wps_wgm_twilio_number'] ) ) {
					$wps_wgm_twilio_number = $saved_settings['wps_wgm_twilio_number'];
				}
			}
			?>
			<tr valign="top">
				<table class="form-table wp-list-table widefat fixed striped">
					<tr valign="top">
						<th scope="row" class="titledesc">
							<label for="wps_wgm_enable_sms_notification"><?php esc_attr_e( 'Enable SMS Notification', 'giftware' ); ?></label>
						</th>
						<td class="forminp forminp-text">
							<?php
							$attribute_description = __( 'Check this box to enable SMS Notification', 'giftware' );
							echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
							?>
							<input type="checkbox" value="yes" <?php checked( $wps_wgm_enable_sms_notification, 'yes' ); ?> name="wps_wgm_enable_sms_notification" id="wps_wgm_enable_sms_notification" class="input-text wps_gw_new_woo_ver_style_text" > 	
							<label class="on-boarding-field-label"><?php esc_html_e( 'Enable SMS Notification on Phone', 'giftware' ); ?></label>
						</td> 
					</tr>
					<tbody class="twilo_credentials" style="display: none;">	
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_gw_notice"><?php esc_attr_e( 'Notice ', 'giftware' ); ?></label>
							</th>
							<td>
								<p><?php echo wp_kses_post( 'To view Twilio API credentials visit&nbsp;<a href="https://www.twilio.com/user/account/voice-sms-mms">Twilio Website</a>', 'giftware' ); ?></p>						
							</td>
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_account_sid"><?php esc_html_e( 'Account SID', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter a valid Twilio Account SID', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_account_sid ); ?>" name="wps_wgm_account_sid" id="wps_wgm_account_sid" class="input-text wps_gw_new_woo_ver_style_text" > 	
							</td> 
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_auth_token"><?php esc_html_e( 'Account Auth Token', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter valid Auth Token', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */

								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_auth_token ); ?>" name="wps_wgm_auth_token" id="wps_wgm_auth_token" class="input-text wps_gw_new_woo_ver_style_text" > 	
							</td>
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_twilio_number"><?php esc_html_e( 'Twilio Number', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter a valid Twilio number to send messages from.', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_twilio_number ); ?>" name="wps_wgm_twilio_number" id="wps_wgm_twilio_number" class="input-text wps_gw_new_woo_ver_style_text" > 	
								<p><?php echo wp_kses_post( 'Enter a valid twilio number to send messages from. To Buy a Twilio Number&nbsp;<a href="https://www.twilio.com/console/phone-numbers/search">Click</a>&nbsp;Here', 'giftware' ); ?></p>	
							</td>
						</tr>
					</tbody>
				</table>
			</tr>
			<?php
		}

		/**
		 * Function to generate input text with button with add more feature
		 *
		 * @since 1.0.0
		 * @name wps_uwgc_create_thankyou_box_html()
		 * @param array $saved_settings Array of seeting html.
		 * @author WP Swings <webmaster@wpswings.com>
		 * @link https://www.wpswings.com/
		 */
		public function wps_wgm_generate_whatsapp_detail_box_html( $saved_settings ) {
			$wps_wgm_enable_whatsapp_notification = '';
			$wps_wgm_whatsapp_phone_number_id = '';
			$wps_wgm_whatsapp_access_token = '';
			$wps_wgm_whatsapp_template_name = '';
			if ( isset( $saved_settings ) && ! empty( $saved_settings && is_array( $saved_settings ) ) ) {
				if ( array_key_exists( 'wps_wgm_enable_whatsapp_notification', $saved_settings ) && ! empty( $saved_settings['wps_wgm_enable_whatsapp_notification'] ) ) {
					$wps_wgm_enable_whatsapp_notification = $saved_settings['wps_wgm_enable_whatsapp_notification'];
				}
				if ( array_key_exists( 'wps_wgm_whatsapp_phone_number_id', $saved_settings ) && ! empty( $saved_settings['wps_wgm_whatsapp_phone_number_id'] ) ) {
					$wps_wgm_whatsapp_phone_number_id = $saved_settings['wps_wgm_whatsapp_phone_number_id'];
				}
				if ( array_key_exists( 'wps_wgm_whatsapp_access_token', $saved_settings ) && ! empty( $saved_settings['wps_wgm_whatsapp_access_token'] ) ) {
					$wps_wgm_whatsapp_access_token = $saved_settings['wps_wgm_whatsapp_access_token'];
				}
				if ( array_key_exists( 'wps_wgm_whatsapp_template_name', $saved_settings ) && ! empty( $saved_settings['wps_wgm_whatsapp_template_name'] ) ) {
					$wps_wgm_whatsapp_template_name = $saved_settings['wps_wgm_whatsapp_template_name'];
				}
			}
			?>
			<tr valign="top">
				<table class="form-table wp-list-table widefat fixed striped">
					<tr valign="top">
						<th scope="row" class="titledesc">
							<label for="wps_wgm_enable_whatsapp_notification"><?php esc_attr_e( 'Enable Whatsapp Notification', 'giftware' ); ?></label>
						</th>
						<td class="forminp forminp-text">
							<?php
							$attribute_description = __( 'Check this box to Enable Whatsapp Notification', 'giftware' );
							echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
							?>
							<input type="checkbox" value="yes" <?php checked( $wps_wgm_enable_whatsapp_notification, 'yes' ); ?> name="wps_wgm_enable_whatsapp_notification" id="wps_wgm_enable_whatsapp_notification" class="input-text wps_gw_new_woo_ver_style_text" > 	
							<label class="on-boarding-field-label"><?php esc_html_e( 'Enable Whatsapp Notification', 'giftware' ); ?></label>
						</td> 
					</tr>
					<tbody class="whatsapp_credentials" style="display:none;">
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_gw_notice"><?php esc_attr_e( 'Notice ', 'giftware' ); ?></label>
							</th>
							<td>
								<p><?php echo wp_kses_post( 
									sprintf( 
										__( 'To create Access Token, Phone Number ID, and Messaging Template, first create an app from <a href="%s" target="_blank">here</a>.', 'giftware' ), 
										esc_url( 'https://developers.facebook.com/apps/' ) 
									)
								);  ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_whatsapp_phone_number_id"><?php esc_html_e( 'Phone Number ID', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter a Whatsapp Phone Number ID', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_whatsapp_phone_number_id ); ?>" name="wps_wgm_whatsapp_phone_number_id" id="wps_wgm_whatsapp_phone_number_id" class="input-text wps_gw_new_woo_ver_style_text" > 	
							</td> 
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_whatsapp_access_token"><?php esc_html_e( 'Enter a valid Access Token', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter a valid Access Token', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_whatsapp_access_token ); ?>" name="wps_wgm_whatsapp_access_token" id="wps_wgm_whatsapp_access_token" class="input-text wps_gw_new_woo_ver_style_text" > 	
							</td>
						</tr>
						<tr valign="top">
							<th scope="row" class="titledesc">
								<label for="wps_wgm_whatsapp_template_name"><?php esc_html_e( 'Messaging Template Name', 'giftware' ); ?></label>
							</th>
							<td class="forminp forminp-text">
								<?php
								$attribute_description = __( 'Enter a Messaging Template Name Created on Whatapp Manager', 'giftware' );
								echo wp_kses_post( wc_help_tip( $attribute_description ) );/* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */
								?>
								<input type="text" value="<?php echo esc_attr( $wps_wgm_whatsapp_template_name ); ?>" name="wps_wgm_whatsapp_template_name" id="wps_wgm_whatsapp_template_name" class="input-text wps_gw_new_woo_ver_style_text" >	
								<p><?php echo wp_kses_post(
									sprintf(
										__( 'Make sure your messaging template name matches the WhatsApp messaging template <a href="%s" target="_blank" class="wps_wgm_preview_whatsapp_sample">Preview Sample Template</a>', 'giftware' ),
										esc_url( '#' )
									)
								); ?></p>
							</td>
						</tr>
					</tbody>
				</table>
			</tr>
			<!-- Whatsapp Sample template -->
			<div class="wps_wgm_preview_whatsapp_template_img" style="display: none;">
				<img src='<?php echo esc_url( WPS_UWGC_URL ) . 'assets/images/whatspp-template-sample.png'; ?>'>
			</div>
			<?php
		}
	}
}
?>
