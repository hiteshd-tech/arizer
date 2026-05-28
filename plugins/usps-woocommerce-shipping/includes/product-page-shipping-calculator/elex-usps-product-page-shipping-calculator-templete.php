<?php
/**
 * Shipping Calculator
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/shipping-calculator.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.0.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="elex-product-page-shipping-calculator-templete-container">
<form class="elex-product-page-shipping-calculator-form" action="<?php echo esc_url_raw( admin_url( 'admin-ajax.php' ) ); ?>" method="post">

	<a href="javascript:void(0);" class="button elex-product-page-shipping-calculator-check-shipping-rate-btn"> <?php esc_html_e( $show_rates_title, 'wf-usps-woocommerce-shipping' ); ?> </a> 

	

	<section class="elex-product-page-shipping-calculator-form-section" style="display:none;">
	<?php
	/**
	* adding action hook to show shipping rates
	*@since 2002
	*/ 
	do_action( 'elex_product_page_shipping_calculator_show_shipping_rates' ); 
	?>
	<div id="elex-product-page-shipping-calculator-error-div"></div>
		<?php 
		/**
		* fire a filter for check whether country enabled in shipping calculator 
		* @since 2002
		*/
		if ( apply_filters( 'woocommerce_shipping_calculator_enable_country', true ) && apply_filters( 'elex_usps_product_page_shipping_calculator_enable_country', true ) ) : 
			?>
			<p class="form-row form-row-wide" id="calc_shipping_country_field">
				<select name="calc_shipping_country" id="calc_shipping_country" class="country_to_state country_select select2 select2-hidden-accessible" rel="calc_shipping_state">
					<option value="default"><?php esc_html_e( 'Select a country / region&hellip;', 'wf-usps-woocommerce-shipping' ); ?></option>
					<?php
					foreach ( WC()->countries->get_shipping_countries() as $key => $value ) {
						echo '<option value="' . esc_attr( $key ) . '"' . selected( WC()->customer->get_shipping_country(), esc_attr( $key ), false ) . '>' . esc_html( $value ) . '</option>';
					}
					?>
				</select>
			</p>
		<?php endif; ?>

			<?php 
			/**
			* fire a filter for check whether state enabled in shipping calculator 
			* @since 2002
			*/
			if ( apply_filters( 'woocommerce_shipping_calculator_enable_state', true ) && apply_filters( 'elex_usps_product_page_shipping_calculator_enable_state', false ) ) :
				?>
			<p class="form-row form-row-wide" id="calc_shipping_state_field">
				<?php
				$current_cc = WC()->customer->get_shipping_country();
				$current_r  = WC()->customer->get_shipping_state();
				$states     = WC()->countries->get_states( $current_cc );

				if ( is_array( $states ) && empty( $states ) ) {
					?>
					<input type="hidden" name="calc_shipping_state" id="calc_shipping_state" placeholder="<?php esc_attr_e( 'State / County', 'wf-usps-woocommerce-shipping' ); ?>" />
					<?php
				} elseif ( is_array( $states ) ) {
					?>
					<span>
						<select name="calc_shipping_state" class="state_select" id="calc_shipping_state" data-placeholder="<?php esc_attr_e( 'State / County', 'wf-usps-woocommerce-shipping' ); ?>">
							<option value=""><?php esc_html_e( 'Select an option&hellip;', 'wf-usps-woocommerce-shipping' ); ?></option>
							<?php
							foreach ( $states as $ckey => $cvalue ) {
								echo '<option value="' . esc_attr( $ckey ) . '" ' . selected( $current_r, $ckey, false ) . '>' . esc_html( $cvalue ) . '</option>';
							}
							?>
						</select>
					</span>
					<?php
				} else {
					?>
					<input type="text" class="input-text" value="<?php echo esc_attr( $current_r ); ?>" placeholder="<?php esc_attr_e( 'State / County', 'wf-usps-woocommerce-shipping' ); ?>" name="calc_shipping_state" id="calc_shipping_state" />
					<?php
				}
				?>
			</p>
		<?php endif; ?>

		<?php
		/**
		* fire a filter for check whether city enabled in shipping calculator 
		* @since 2002
		*/
		if ( apply_filters( 'woocommerce_shipping_calculator_enable_city', true ) && apply_filters( 'elex_usps_product_page_shipping_calculator_enable_city', false ) ) : 
			?>
			<p class="form-row form-row-wide" id="calc_shipping_city_field">
				<input type="text" class="input-text" value="<?php echo esc_attr( WC()->customer->get_shipping_city() ); ?>" placeholder="<?php esc_attr_e( 'City', 'wf-usps-woocommerce-shipping' ); ?>" name="calc_shipping_city" id="calc_shipping_city" />
			</p>
		<?php endif; ?>

		<?php 
		/**
		* fire a filter for check whether postcode enabled in shipping calculator 
		* @since 2002
		*/
		if ( apply_filters( 'woocommerce_shipping_calculator_enable_postcode', true ) && apply_filters( 'elex_usps_product_page_shipping_calculator_enable_postcode', true ) ) :
			?>
			<p class="form-row form-row-wide" id="calc_shipping_postcode_field">
				<input type="text" class="input-text" value="<?php echo esc_attr( WC()->customer->get_shipping_postcode() ); ?>" placeholder="<?php esc_attr_e( 'Postcode / ZIP', 'wf-usps-woocommerce-shipping' ); ?>" name="calc_shipping_postcode" id="calc_shipping_postcode" />
			</p>
		<?php endif; ?>

		<p><button type="submit" name="calc_shipping" id="elex_usps_product_shipping_calculater_submit" value="1" class="button elex-product-page-shipping-calculator-show-rate-btn"><?php esc_html_e( $show_rates_btn ); ?></button></p>
		<?php wp_nonce_field( '_elex-product-page-shipping-calculator-request-nonce', 'elex-product-page-shipping-calculator-request-nonce' ); ?>
	</section>
	<?php if ( ! empty( $product_id ) ) : ?>
		<input type="hidden" name="product_id" value="<?php echo esc_attr( $product_id ); ?>">
		<input type="hidden" name="quantity" value="1">
		<?php if ( is_object( $product ) && $product->is_type( 'variable' ) ) : ?>
			<input type="hidden" name="variation_id" value="0" id="elex-product-page-shipping-calculator-product-variation-id">
		<?php endif; ?>
	<?php endif; ?>
	<input type="hidden" name="calc_shipping" value="x">
	<input type="hidden" name="action" value="elex_product_page_calculate_shipping">
</form>
</div>
