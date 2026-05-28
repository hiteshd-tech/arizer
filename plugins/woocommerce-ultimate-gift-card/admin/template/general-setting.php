<?php
/**
 * Exit if accessed directly\
 *
 * @package woocommerce ultimate gift card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $_GET['action'] ) && 'not_now' == $_GET['action'] ) {
	$url = admin_url( 'admin.php?page=mwb-wgc-setting' );
	header( "Location: $url" );
}
$value_check = isset( $_POST['message-expiration-setting'] ) ? sanitize_text_field( wp_unslash( $_POST['message-expiration-setting'] ) ) : '';

if ( isset( $_POST['mwb_wgm_general_setting_save'] ) && wp_verify_nonce( $value_check, 'point-expiration-setings' ) ) {

	unset( $_POST['mwb_wgm_general_setting_save'] );
	if ( ! isset( $_POST['mwb_wgm_general_setting_enable'] ) ) {
		$_POST['mwb_wgm_general_setting_enable'] = 'off';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_tax_cal_enable'] ) ) {
		$_POST['mwb_wgm_general_setting_tax_cal_enable'] = 'off';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_shop_page_enable'] ) ) {
		$_POST['mwb_wgm_general_setting_shop_page_enable'] = 'off';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_giftcard_individual_use'] ) ) {
		$_POST['mwb_wgm_general_setting_giftcard_individual_use'] = 'no';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_giftcard_freeshipping'] ) ) {
		$_POST['mwb_wgm_general_setting_giftcard_freeshipping'] = 'no';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_giftcard_applybeforetx'] ) ) {
		$_POST['mwb_wgm_general_setting_giftcard_applybeforetx'] = 'no';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_giftcard_payment'] ) ) {
		$_POST['mwb_wgm_general_setting_giftcard_payment'] = '';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_giftcard_minspend'] ) ) {
		$_POST['mwb_wgm_general_setting_giftcard_minspend'] = '';
	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_enable_selected_date'] ) ) {
		$_POST['mwb_wgm_general_setting_enable_selected_date'] = 'off';

	}
	if ( ! isset( $_POST['mwb_wgm_general_setting_categ_enable'] ) ) {
		$_POST['mwb_wgm_general_setting_categ_enable'] = 'off';
	}
	do_action( 'mwb_wgm_general_setting_save' );
	$data_1 = '';
	$postdata = $_POST;

	foreach ( $postdata as $key => $data ) {
		if ( isset( $data ) && null != $data ) {
			if ( 'mwb_wgm_general_setting_enable_selected_format' == $key ) {
				if ( 'yy/mm/dd' == $data ) {
					$data_1 = 'Y/m/d';
				} elseif ( 'mm/dd/yy' == $data ) {
					$data_1 = 'm/d/Y';
				} elseif ( 'd M, yy' == $data ) {
					$data_1 = 'd M, Y';
				} elseif ( 'DD, d MM, yy' == $data ) {
					$data_1 = 'l, d F, Y';
				} elseif ( 'yy-mm-dd' == $data ) {
					$data_1 = 'Y-m-d';
				} elseif ( 'dd/mm/yy' == $data ) {
					$data_1 = 'd/m/Y';
				} elseif ( 'd.m.Y' == $data ) {
					$data_1 = 'd.m.Y';
				}
				update_option( $key . '_1', $data_1 );
			}
			update_option( $key, $data );
		} elseif ( null == $data ) {
			update_option( $key, $data );
			update_option( $key . '_1', '' );
		}
	}
	?>
	<div class="notice notice-success is-dismissible"> 
		<p><strong><?php esc_html_e( 'Settings saved', 'woocommerce-ultimate-gift-card' ); ?></strong></p>
		<button type="button" class="notice-dismiss">
			<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice', 'woocommerce-ultimate-gift-card' ); ?></span>
		</button>
	</div>
	<?php
}

$giftcard_selected_date = get_option( 'mwb_wgm_general_setting_enable_selected_date', false );
$selected_date = get_option( 'mwb_wgm_general_setting_enable_selected_format', false );

$giftcard_enable = get_option( 'mwb_wgm_general_setting_enable', false );
$giftcard_tax_cal_enable = get_option( 'mwb_wgm_general_setting_tax_cal_enable', false );
$giftcard_individual_use = get_option( 'mwb_wgm_general_setting_giftcard_individual_use', false );
$giftcard_freeshipping = get_option( 'mwb_wgm_general_setting_giftcard_freeshipping', false );
$giftcard_prefix = get_option( 'mwb_wgm_general_setting_giftcard_prefix', false );
$giftcard_expiry = get_option( 'mwb_wgm_general_setting_giftcard_expiry', 0 );
$giftcard_use = get_option( 'mwb_wgm_general_setting_giftcard_use', 0 );

$giftcard_tax = get_option( 'mwb_wgm_general_setting_giftcard_applybeforetx', false );
$giftcard_minspend = get_option( 'mwb_wgm_general_setting_giftcard_minspend', false );
$giftcard_maxspend = get_option( 'mwb_wgm_general_setting_giftcard_maxspend', false );
$giftcard_shop_page = get_option( 'mwb_wgm_general_setting_shop_page_enable', false );

$giftcard_payment_gateways = get_option( 'mwb_wgm_general_setting_giftcard_payment', array() );
$giftcard_coupon_length = get_option( 'mwb_wgm_general_setting_giftcard_coupon_length', false );

$gift_categ_enable = get_option( 'mwb_wgm_general_setting_categ_enable', false );
$giftcard_available_gateways = array();
$available_gateways = WC()->payment_gateways->get_available_payment_gateways();
if ( isset( $available_gateways ) ) {
	foreach ( $available_gateways as $key => $available_gateway ) {
		$giftcard_available_gateways[ $key ] = $available_gateway->title;
	}
}

?>

<div class="mwb_table">
<table class="form-table mwb_wgm_general_setting">
	<tbody>
		<tr valign="top">

			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_enable"><?php esc_html_e( 'Enable', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribut_description = __( 'Check this box to enable Gift Card', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribut_description ) );
				?>
				<label for="mwb_wgm_general_setting_enable">
					<input type="checkbox" <?php echo ( 'on' == $giftcard_enable ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_enable" id="mwb_wgm_general_setting_enable" class="input-text"> <?php esc_html_e( 'Enable WooCommerce Gift Card', 'woocommerce-ultimate-gift-card' ); ?>
				</label>						
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_tax_cal_enable"><?php esc_html_e( 'Enable Tax', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box to enable tax for Gift Card product.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_tax_cal_enable">
					<input type="checkbox" <?php echo ( 'on' == $giftcard_tax_cal_enable ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_tax_cal_enable" id="mwb_wgm_general_setting_tax_cal_enable" class="input-text"> <?php esc_html_e( 'Enable Tax Calculation for Gift Card', 'woocommerce-ultimate-gift-card' ); ?>
				</label>						
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_tax_cal_enable"><?php esc_html_e( 'Enable Date feature', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box to enable Gift Card send to the receiver on selected date.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_enable_selected_date">
					<input type="checkbox" <?php echo ( 'on' == $giftcard_selected_date ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_enable_selected_date" id="mwb_wgm_general_setting_enable_selected_date" class="input-text"> <?php esc_html_e( 'Enable Gift Card Product send on selected date', 'woocommerce-ultimate-gift-card' ); ?>
				</label>						
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_enable_selected_format"><?php esc_html_e( 'Date format', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Select the date format which is used on the front end.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_enable_selected_format">
					<select name="mwb_wgm_general_setting_enable_selected_format" class="mwb_wgm_new_woo_ver_style_select">
						<option value=""><?php esc_html_e( 'Select Date Format', 'woocommerce-ultimate-gift-card' ); ?></option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'yy/mm/dd' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
								value="yy/mm/dd">yyyy/mm/dd</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'mm/dd/yy' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
								value="mm/dd/yy">mm/dd/yyyy</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'd M, yy' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
								value="d M, yy">d M, yy</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'DD, d MM, yy' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
								value="DD, d MM, yy">DD, d MM, yy</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'yy-mm-dd' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
								value="yy-mm-dd">yy-mm-dd</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'dd/mm/yy' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
							value="dd/mm/yy">dd/mm/yyyy</option>
						<option 
						<?php
						if ( isset( $selected_date ) ) {
							if ( 'd.m.Y' == $selected_date ) {
								?>
							selected="selected"
								<?php
							}
						}
						?>
							value="d.m.Y">d.m.Y</option>
					</select>
				</label>						
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_shop_page_enable"><?php esc_html_e( 'Enable Listing Shop Page', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box to enable Gift Card product listing on shop page.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_shop_page_enable">
					<input type="checkbox" <?php echo ( 'on' == $giftcard_shop_page ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_shop_page_enable" id="mwb_wgm_general_setting_shop_page_enable" class="input-text"> <?php esc_html_e( 'Enable Gift Card Product listing on shop page', 'woocommerce-ultimate-gift-card' ); ?>
				</label>						
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_individual_use"><?php esc_html_e( 'Individual Use', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box if the Gift Card Coupon cannot be used in conjunction with other Gift Cards/Coupons.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_giftcard_individual_use">
					<input type="checkbox" <?php echo ( 'yes' == $giftcard_individual_use ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_giftcard_individual_use" id="mwb_wgm_general_setting_giftcard_individual_use" class="input-text" value="yes"> <?php esc_html_e( 'Allow Gift Card to use Individually', 'woocommerce-ultimate-gift-card' ); ?>
				</label>

			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_freeshipping"><?php esc_html_e( 'Free Shipping', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box if the coupon grants free shipping. A free shipping method must be enabled in your shipping zone and be set to require "a valid free shipping coupon" (see the "Free Shipping Requires" setting).', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_giftcard_freeshipping">
					<input type="checkbox" <?php echo ( 'yes' == $giftcard_freeshipping ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_giftcard_freeshipping" id="mwb_wgm_general_setting_giftcard_freeshipping" class="input-text" value="yes"> <?php esc_html_e( 'Allow Gift Card on Free Shipping', 'woocommerce-ultimate-gift-card' ); ?>
				</label>
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_applybeforetx"><?php esc_html_e( 'Gift Card Before Tax Calculation ', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box if Gift Card Coupon is applied after amount calculation.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_giftcard_applybeforetx">
					<input type="checkbox" <?php echo ( 'yes' == $giftcard_tax ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_giftcard_applybeforetx" id="mwb_wgm_general_setting_giftcard_applybeforetx" class="input-text" value="yes"> <?php esc_html_e( 'Apply Gift Card Before Tax', 'woocommerce-ultimate-gift-card' ); ?>
				</label>
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_coupon_length"><?php esc_html_e( 'Gift Card Coupon Length', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Enter Gift Card coupon length excluding the prefix.(Minimum length is set to 5)', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="number" min="5" max="10" value="<?php echo esc_html( $giftcard_coupon_length ); ?>" name="mwb_wgm_general_setting_giftcard_coupon_length" id="mwb_wgm_general_setting_giftcard_coupon_length" class="input-text mwb_wgm_new_woo_ver_style_text" > 	
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_prefix"><?php esc_html_e( 'Gift Card Prefix', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Enter Gift Card Prefix. Ex: PREFIX_CODE', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="text" value="<?php echo esc_html( $giftcard_prefix ); ?>" name="mwb_wgm_general_setting_giftcard_prefix" id="mwb_wgm_general_setting_giftcard_prefix" class="input-text mwb_wgm_new_woo_ver_style_text" style="width:160px"> 	
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_expiry"><?php esc_html_e( 'Gift Card Expiry After Days', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Enter number of days after purchased Gift Card is expired. Keep value "1" for one day expiry when order is completed. Keep value "0" for no expiry.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="number" min="0" value="<?php echo esc_html( $giftcard_expiry ); ?>" name="mwb_wgm_general_setting_giftcard_expiry" id="mwb_wgm_general_setting_giftcard_expiry" class="input-text mwb_wgm_new_woo_ver_style_text" > 	
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_minspend"><?php esc_html_e( 'Minimum Spend', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'This field allows you to set the minimum spend (subtotal, including taxes) allowed to use the Gift Card coupon.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="number" min="0" value="<?php echo esc_html( $giftcard_minspend ); ?>" name="mwb_wgm_general_setting_giftcard_minspend" id="mwb_wgm_general_setting_giftcard_minspend" class="input-text mwb_wgm_new_woo_ver_style_text" > 	
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_maxspend"><?php esc_html_e( 'Maximum Spend', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'This field allows you to set the maximum spend (subtotal, including taxes) allowed when using the Gift Card coupon.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="number" min="0" value="<?php echo esc_html( $giftcard_maxspend ); ?>" name="mwb_wgm_general_setting_giftcard_maxspend" id="mwb_wgm_general_setting_giftcard_maxspend " class="input-text mwb_wgm_new_woo_ver_style_text" > 	
			</td>
		</tr>
		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_use"><?php esc_html_e( 'Gift Card No of time usage', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'How many times this coupon can be used before Gift Card is void.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<input type="number"  min="0" value="<?php echo esc_html( $giftcard_use ); ?>" name="mwb_wgm_general_setting_giftcard_use" id="mwb_wgm_general_setting_giftcard_use" class="input-text mwb_wgm_new_woo_ver_style_text" > 	
			</td>
		</tr>

		<tr valign="top">
			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_giftcard_payment"><?php esc_html_e( 'Enable Payment Gateways for Gift Card', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php

				$attribute_description = __( 'If you want to enable selected payment gateways then choose those payment gateways here Otherwise default payment gateways is enabled for Gift Card.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				if ( isset( $giftcard_available_gateways ) && ! empty( $giftcard_available_gateways ) ) {
					?>
					<select name="mwb_wgm_general_setting_giftcard_payment[]" id="mwb_wgm_general_setting_giftcard_payment" multiple>
					<?php
					foreach ( $giftcard_available_gateways as $key => $giftcard_available_gateway ) {
							$selected = '';
						if ( is_array( $giftcard_payment_gateways ) && in_array( $key, $giftcard_payment_gateways ) ) {

							$selected = "selected='selected'";
						}
						if ( 'cod' == $key ) {
							$giftcard_available_gateway .= '[Testing Purpose]';
						}
						?>
							<option <?php echo esc_html( $selected ); ?> value="<?php echo esc_html( $key ); ?>"><?php echo esc_html( $giftcard_available_gateway ); ?></option>
							<?php
					}
					?>
					</select>
					<p><?php esc_html_e( 'Note: Enabling COD is just for testing purpose for Shipping functionality, Try to avoid it if Shipping functionality is not enable', 'woocommerce-ultimate-gift-card' ); ?></p>
					<?php
				}
				?>
			</td>
		</tr>
		<tr valign="top" class="mwb_categ_field">

			<th scope="row" class="titledesc">
				<label for="mwb_wgm_general_setting_categ_enable"><?php esc_html_e( 'Disable Category', 'woocommerce-ultimate-gift-card' ); ?></label>
			</th>
			<td class="forminp forminp-text">
				<?php
				$attribute_description = __( 'Check this box to do not assign Gift Card categories to Gift Card products forcefully.', 'woocommerce-ultimate-gift-card' );
				echo wp_kses_post( wc_help_tip( $attribute_description ) );
				?>
				<label for="mwb_wgm_general_setting_categ_enable">
					<input type="checkbox" <?php echo ( 'on' == $gift_categ_enable ) ? "checked='checked'" : ''; ?> name="mwb_wgm_general_setting_categ_enable" id="mwb_wgm_general_setting_categ_enable" class="input-text"> <?php esc_html_e( 'Enable it for changing the Gift Card category', 'woocommerce-ultimate-gift-card' ); ?>
				</label>
				<p><?php esc_html_e( 'Note: Check this box only if you want to change the category for Gift Card Product.You have to select the category everytime you create a Gift Card product. Default Gift Card category will not be assigned automatically.', 'woocommerce-ultimate-gift-card' ); ?></p>						
			</td>
		</tr>		
		<?php
		do_action( 'mwb_wgm_general_setting' );
		?>

	</tbody>
</table>
</div>
<div class="clear"></div>
<p class="submit">
<?php $nonce = wp_create_nonce( 'point-expiration-setings' ); ?>
<input type="hidden" name="message-expiration-setting" value="<?php echo esc_attr( $nonce ); ?>" />
	<input type="submit" value="<?php esc_html_e( 'Save changes', 'woocommerce-ultimate-gift-card' ); ?>" class="button-primary woocommerce-save-button" name="mwb_wgm_general_setting_save" id="mwb_wgm_general_setting_save" >
</p>
