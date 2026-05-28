<?php
class wf_shipping_canada_post extends WC_Shipping_Method {

	private $found_rates;
	private $services	= array();
	
	public function get_additional_options_request($option_price = false, $coverage = null, $addOptions = array(), $destinationCountry = '' )
	{
		/**
		 * Priority List [COV,COD,SO,D2PO,DNS,HFP,PA18,PA19]
		 * Following Flags to check whether particular option is blocked by any other options
		 **/
		$hfpBlocked 	= false;
		$d2poBlocked 	= false;
		$dnsBlocked 	= false;
		$pa18Blocked 	= false;
		$pa19Blocked 	= false;
		$soflag 		= false;

		$parcel 			= '';
		$addition_options 	= array();

		if (isset($_GET['ph_canada_post_generate_packages_rates']) && !empty($_GET['ph_canada_post_generate_packages_rates'])) {

			if (!empty($addOptions) && is_array($addOptions)) {

				if (isset($addOptions['cov']) && $addOptions['cov']) {

					$addition_options[] = 'COV';
				}

				if (isset($addOptions['cod']) && $addOptions['cod']) {

					$addition_options[] = 'COD';
				}

				if (isset($addOptions['sign']) && $addOptions['sign']) {

					$addition_options[] = 'SO';
				}

				if (isset($addOptions['d2po']) && $addOptions['d2po']) {

					$addition_options[] = 'D2PO';
				}

				if (isset($addOptions['dns']) && $addOptions['dns']) {

					$addition_options[] = 'DNS';
				}

				if (isset($addOptions['hfp']) && $addOptions['hfp']) {

					$addition_options[] = 'HFP';
				}

				if (isset($addOptions['pa18']) && $addOptions['pa18']) {

					$addition_options[] = 'PA18';
				}

				if (isset($addOptions['pa19']) && $addOptions['pa19']) {

					$addition_options[] = 'PA19';
				}
			}

			if (!empty($addition_options)) {

				$addition_options = array_intersect(array('COV', 'COD', 'SO', 'D2PO', 'DNS', 'HFP', 'PA18', 'PA19'), $addition_options);
			}
		} else if (!empty($this->options)) {

			$addition_options = array_intersect(array('COV', 'COD', 'SO', 'D2PO', 'DNS', 'HFP', 'PA18', 'PA19'), $this->options);
		}

		if (!empty($addition_options)) {

			$parcel_option = '';

			foreach ($addition_options as $option) {

				if ($option == 'COV') {

					if (isset($coverage)) {
						$converted_option_rate = $coverage ? wf_convert_rate($coverage, $this->conversion_rate, false) : 0;
					} else {
						$converted_option_rate = $option_price ? wf_convert_rate($option_price, $this->conversion_rate, false) : 0;
					}

					// Destination Canada supports Coverage upto 5000 only and other countries supports upto 1000
					$converted_option_rate = ( ( $destinationCountry == 'CA' ) && ( $converted_option_rate > 5000 ) ) ? 5000 : $converted_option_rate;
					$converted_option_rate = ( ( $destinationCountry != 'CA' ) && ( $converted_option_rate > 1000 ) ) ? 1000 : $converted_option_rate;

					if ($converted_option_rate > 0) {
						$parcel_option .= '		<option>' . "\n";
						$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
						$parcel_option .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
						$parcel_option .= '		</option>' . "\n";
					}
				} elseif ($option == 'COD') {

					$converted_option_rate = $option_price ? wf_convert_rate($option_price, $this->conversion_rate, false) : 0;
					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '			<option-amount>' . $converted_option_rate . '</option-amount>' . "\n";
					$parcel_option .= '		</option>' . "\n";

					$dnsBlocked = true;
					$d2poBlocked = true;
				} elseif ($option == 'SO') {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";

					$soflag = true;
				} elseif ($option == 'D2PO' && !$d2poBlocked) {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";

					$dnsBlocked = true;
					$hfpBlocked = true;
				} elseif ($option == 'DNS' && !$dnsBlocked) {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";

					$hfpBlocked = true;
					$pa18Blocked = true;
					$pa19Blocked = true;
				} elseif ($option == 'HFP' && !$hfpBlocked) {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";
				} elseif ($option == 'PA18' && $soflag && !$pa18Blocked) {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";

					$pa19Blocked = true;
				} elseif ($option == 'PA19' && $soflag && !$pa19Blocked ) {

					$parcel_option .= '		<option>' . "\n";
					$parcel_option .= '			<option-code>' . $option . '</option-code>' . "\n";
					$parcel_option .= '		</option>' . "\n";
				}
			}

			if (!empty($parcel_option)) {

				$parcel = '	<options>' . "\n";
				$parcel .= $parcel_option;
				$parcel .= '	</options>' . "\n";
			}
		}

		return $parcel;
	}

	const ROUND_PROD_WEIGHT_DECIMAL_POINT = '3';	

	private $lettermail_boxes = array(
		"standard"	 => array(
			"name"		=> "Standard Lettermail",
			"length"	  => "24.5",
			"width"	   => "15.6",
			"height"	  => "0.5",
			"weight"	  => "0.05",
			"costs"		=> array(
				"0.03" => '1.07',
				"0.05" => '1.30'
			)
		),
		"medium"	 => array(
			"name"		=> "Medium Lettermail",
			"length"	  => "23.5",
			"width"	   => "16.5",
			"height"	  => "0.5",
			"weight"	  => "0.05",
			"costs"		=> array(
				"0.03" => '1.07',
				"0.05" => '1.30'
			)
		),
		"non-standard"	 => array(
			"name"		=> "Non-standard Lettermail",
			"length"	  => "38",
			"width"	   => "27",
			"height"	  => "2",
			"weight"	  => "0.5",
			"costs"		=> array(
				"0.1" => '1.94',
				"0.2" => '3.19',
				"0.3" => '4.44',
				"0.4" => '5.09',
				"0.5" => '5.47'
			)
		)
	);

	private $letterpost_boxes = array(
		"envelopes"	 => array(
			"name" 			=> "Standard LetterPost Envelopes",
			"length"		=> "24.5",
			"width"	   		=> "15.6",
			"height"		=> "0.5",
			"weight" 		=> "0.05",
			"usa_costs"		=> array(
				"0.03"	=> '1.30',
				"0.05"	=> '1.94'
			),
			"int_costs"		=> array(
				"0.03"	=> '2.71',
				"0.05"	=> '3.88'
			)
		),
		"postcards"	 => array(
			"name"			=> "Standard LetterPost Postcards",
			"length"		=> "23.5",
			"width"			=> "16.5",
			"height"		=> "0.5",
			"weight"		=> "0.05",
			"usa_costs"		=> array(
				"0.03"	=> '1.30',
				"0.05"	=> '1.94'
			),
			"int_costs"		=> array(
				"0.03"	=> '2.71',
				"0.05"	=> '3.88'
			)
		),
		"non-standard"	 => array(
			"name"			=> "Non-standard LetterPost",
			"length"		=> "38",
			"width"			=> "27",
			"height"		=> "2",
			"weight"		=> "0.5",
			"usa_costs"		=> array(
				"0.1" 	=> '3.19',
				"0.2" 	=> '5.57',
				"0.5" 	=> '11.14'
			),
			"int_costs"		=> array(
				"0.1" 	=> '6.39',
				"0.2" 	=> '11.14',
				"0.5" 	=> '22.28'
			),
		)
	);

	public function __construct() {



		$this->services = array(
			'DOM.RP'		 => __( 'Regular Parcel', 'wf-shipping-canada-post' ),
			'DOM.EP'		 => __( 'Expedited Parcel', 'wf-shipping-canada-post' ),
			'DOM.XP'		 => __( 'Xpresspost', 'wf-shipping-canada-post' ),
			'DOM.PC'		 => __( 'Priority', 'wf-shipping-canada-post' ),
			'DOM.XP.CERT'	=> __( 'Xpresspost Certified', 'wf-shipping-canada-post' ),
			'USA.EP'		 => __( 'Expedited Parcel USA', 'wf-shipping-canada-post' ),
			'USA.TP'		 => __( 'Tracked Packet USA', 'wf-shipping-canada-post' ),
			'USA.TP.LVM'	 => __( 'Tracked Packet USA (LVM)', 'wf-shipping-canada-post' ),
			'USA.PW.ENV'	 => __( 'Priority Worldwide Envelope USA', 'wf-shipping-canada-post' ),
			'USA.PW.PAK'	 => __( 'Priority Worldwide pak USA', 'wf-shipping-canada-post' ),
			'USA.PW.PARCEL'  => __( 'Priority Worldwide Parcel USA', 'wf-shipping-canada-post' ),
			'USA.SP.AIR'	 => __( 'Small Packet USA Air', 'wf-shipping-canada-post' ),
			'USA.SP.AIR.LVM' => __( 'Small Packet USA Air (LVM)', 'wf-shipping-canada-post' ),
			'USA.SP.AIR.LVM' => __( 'Tracked Packet USA (LVM)', 'wf-shipping-canada-post' ),
			'USA.SP.SURF'	=> __( 'Small Packet USA Surface', 'wf-shipping-canada-post' ),
			'USA.XP'		 => __( 'Xpresspost USA', 'wf-shipping-canada-post' ),
			'INT.XP'		 => __( 'Xpresspost International', 'wf-shipping-canada-post' ),
			'INT.TP'		 => __( 'International Tracked Packet', 'wf-shipping-canada-post' ),
			'INT.IP.AIR'	 => __( 'International Parcel Air', 'wf-shipping-canada-post' ),
			'INT.IP.SURF'	=> __( 'International Parcel Surface', 'wf-shipping-canada-post' ),
			'INT.PW.ENV'	 => __( 'Priority Worldwide Envelope International', 'wf-shipping-canada-post' ),
			'INT.PW.PAK'	 => __( 'Priority Worldwide pak International', 'wf-shipping-canada-post' ),
			'INT.PW.PARCEL'  => __( 'Priority Worldwide parcel International', 'wf-shipping-canada-post' ),
			'INT.SP.AIR'	 => __( 'Small Packet International Air', 'wf-shipping-canada-post' ),
			'INT.SP.SURF'	=> __( 'Small Packet International Surface', 'wf-shipping-canada-post' )
		);

		$this->id				 = WF_CANADAPOST_ID;
		$this->method_title	   = __( 'Canada Post', 'wf-shipping-canada-post' );
		$this->method_description = __( 'Officially Certified WooCommerce Canada Post Shipping Plugin with Print Label by PluginHive', 'wf-shipping-canada-post' );

		$this->wf_init();
	}

	private function wf_init() {
		// Load the settings.
		$this->wf_init_form_fields();
		// Define user set variables
		$this->title			   = $this->get_option('title');
		$this->enabled		 	   = $this->get_option('enabled');
		$this->availability		= $this->get_option('availability');
		$this->countries		   = $this->get_option('countries');
		$this->origin			  = $this->get_option('origin');
		$this->packing_method	  = $this->get_option('packing_method');
		$this->boxes			   = $this->get_option('boxes');
		$this->manual_boxes        = $this->get_option('manual_packages');
		$this->enable_manual_packages  = isset($this->settings['enable_manual_packages']) && ($this->settings['enable_manual_packages'] == 'yes') ? true : false;
		$this->custom_services	 = $this->get_option('services');
		$this->offer_rates		 = $this->get_option('offer_rates');
		$this->quote_type		  = $this->get_option('quote_type');
		$this->use_cost			= $this->get_option('use_cost');
		$this->lettermail		  = $this->get_option('lettermail');
		$this->lettermail_packing_method = $this->get_option('lettermail_packing_method');

		$this->options			 = $this->get_option('options');
		if( empty($this->options) ) {
			$this->options = array();
		}

		$this->delivery_time_delay = $this->get_option('delivery_time_delay');
		$this->wf_debug			= isset($this->settings['debug']) && $this->settings['debug'] == 'yes' ? true : false;
		$this->show_delivery_time  = isset($this->settings['show_delivery_time']) && $this->settings['show_delivery_time'] == 'yes' ? true : false;
		
		// Get merchant credentials
		$this->customer_number = $this->get_option( 'customer_number' );
		$this->username		= $this->get_option( 'merchant_username' );
		$this->password		= $this->get_option( 'merchant_password' );
		$this->contract_id	 = $this->get_option( 'contract_number' );
		
		$this->merchant_array = array(
			'Merchant Username' => $this->username,
			'Merchant Password' => $this->password,
			'Customer Number' 	=> $this->customer_number,
			'Contract Number'	=> $this->contract_id,
		);

		$this->production   = isset($this->settings['production']) && $this->settings['production'] == 'yes' ? true : false;
		$this->endpoint	 = ($this->production) ? "https://soa-gw.canadapost.ca/rs/" : "https://ct.soa-gw.canadapost.ca/rs/";
		
		$this->letterpost 	= ( isset( $this->settings['letterpost'] ) && !empty( $this->settings['letterpost'] ) ) ? $this->settings['letterpost'] : array();

		$this->output_format   = $this->get_option( 'output_format');
		
		$this->conversion_rate   = $this->get_option( 'conversion_rate');
		
		$this->fallback		   	= ! empty( $this->settings['fallback'] ) ? $this->settings['fallback'] : '';

		// Box Packing
		$this->mode 			= ( isset( $this->settings['packing_algorithm'] ) && !empty( $this->settings['packing_algorithm'] ) ) ? $this->settings['packing_algorithm'] : 'volume_based';

		// Weight Based
		$this->weight_packing_process = ( isset( $this->settings['weight_packing_process'] ) && !empty( $this->settings['weight_packing_process'] ) ) ? $this->settings['weight_packing_process'] : '';

		// Used for weight based packing only
		$this->max_weight = ! empty( $this->settings['max_weight'] ) ? (float)$this->settings['max_weight'] : 30;
		$this->age_of_proof = array( 'PA18', 'PA19' );	// Ascending order priority i.e. PA19 > PA18

		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
		add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'wf_clear_transients' ) );
		
		$this->show_est_delivery_in_woocommerce_blocks = !empty( $this->settings['est_delivery_for_woocommerce_blocks'] ) && isset( $this->settings['est_delivery_for_woocommerce_blocks']) ? $this->settings['est_delivery_for_woocommerce_blocks'] : '';

		// Show Estimated Delivery
		if( $this->show_delivery_time ) {
			$this->wp_date_format	= get_option( 'date_format' );
			add_filter( 'woocommerce_cart_shipping_method_full_label', array($this, 'ph_add_est_delivery_time'), 10, 2 );
		}
	}

	public function wf_debug( $message, $type = 'notice' ) {
		
		// if ( $this->wf_debug ) {
		// 	if( ! is_admin() ) {
		// 		if ( version_compare( WOOCOMMERCE_VERSION, '2.1', '>=' ) ) {
		// 			wc_add_notice( $message, $type );
		// 		} 
		// 		else {
		// 			global $woocommerce;
		// 			$woocommerce->add_message( $message );
		// 		}
		// 	}
		// }
	}

	public function diagnostic_report( $data ) {

		if( function_exists("wc_get_logger") ) {

			$log = wc_get_logger();
			$log->debug( ($data).PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Error-Debug-Log'));
		}
	}

	private function wf_environment_check() {
		global $woocommerce;

		if ( get_woocommerce_currency() != "CAD" ) {
			echo '<div class="notice">
				<p>' . __( 'Please provide Conversion rate in the settings as Canada Post requires the currency in Canadian Dollars.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}

		if ( $woocommerce->countries->get_base_country() != "CA" ) {
			echo '<div class="error">
				<p>' . __( 'Canada Post requires that the base country/region is set to Canada.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}
		elseif ( ! $this->origin && $this->enabled == 'yes' ) {
			echo '<div class="error">
				<p>' . __( 'Canada Post is enabled, but the origin postcode has not been set.', 'wf-shipping-canada-post' ) . '</p>
			</div>';
		}
	}

	public function admin_options() {
		
		echo '<h3>' . ( ! empty( $this->method_title ) ? $this->method_title : __( 'Settings', 'wf-shipping-canada-post' ) ) . '</h3>';
		echo ( ! empty( $this->method_description ) ) ? wpautop( $this->method_description ) : '';

		// Check users environment supports this method
		$this->wf_environment_check();
		?>
		<table class="form-table">
			<?php $this->generate_settings_html(); ?>
		</table>
		<?php
	}

	function generate_services_html() {
		ob_start();
		?>
		<tr valign="top" id="service_options" class="ph_canadapost_rates_tab">
			<td class="titledesc" colspan="2" style="padding-left:0px">
				<strong><?php _e( 'Services', 'wf-shipping-canada-post' ); ?></strong><br><br>
				<table class="canada_post_services widefat">
					<thead>
						<th class="sort">&nbsp;</th>
						<th><?php _e( 'Service', 'wf-shipping-canada-post' ); ?></th>
						<th><?php _e( 'Service Name', 'wf-shipping-canada-post' ); ?></th>
						<!--<th><?php _e( 'Enabled', 'wf-shipping-canada-post' ); ?></th>-->
						<th class="check-column"><label for="ckbCheckAll"><input type="checkbox" id="ckbCheckAll" style="float: left; margin-top: 5px;"/><div style="margin-left: 30px;padding-top: 3px;"><?php _e('Enabled', 'wf-shipping-canada-post'); ?></div></label></th>
						<th><?php echo sprintf( __( 'Handling Charge(%s)', 'wf-shipping-canada-post' ), get_woocommerce_currency_symbol() ); ?><img class="help_tip" style="float:none;" data-tip="<?php _e( 'Please provide an amount you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -25.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
						</th>
						<th><?php _e( 'Handling Charge(%)', 'wf-shipping-canada-post' ); ?><img class="help_tip" style="float:none;" data-tip="<?php _e( 'Please provide a percentage you would like to add to the shipping rates. For providing discount use negative sign (-) ex: -3.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
						</th>
					</thead>
					<tbody>
						<?php
							$sort = 0;
							$this->ordered_services = array();
							$this->custom_services 	= isset( $this->settings['services'] ) ? $this->settings['services'] : array();

							foreach ( $this->services as $code => $name ) {

								if ( isset( $this->custom_services[ $code ]['order'] ) ) {
									$sort = $this->custom_services[ $code ]['order'];
								}

								while ( isset( $this->ordered_services[ $sort ] ) )
									$sort++;

								$this->ordered_services[ $sort ] = array( $code, $name );

								$sort++;
							}

							ksort( $this->ordered_services );

							foreach ( $this->ordered_services as $value ) {
								$code = $value[0];
								$name = $value[1];
								?>
								<tr>
									<td class="sort"><input type="hidden" class="order" name="canada_post_service[<?php echo $code; ?>][order]" value="<?php echo isset( $this->custom_services[ $code ]['order'] ) ? $this->custom_services[ $code ]['order'] : ''; ?>" /></td>
									<td><strong><?php echo $code; ?></strong></td>
									<td><input type="text" name="canada_post_service[<?php echo $code; ?>][name]" placeholder="<?php echo $name; ?>" value="<?php echo isset( $this->custom_services[ $code ]['name'] ) ? $this->custom_services[ $code ]['name'] : ''; ?>" size="50" /></td>
									<td><input type="checkbox" class="checkBoxClass" name="canada_post_service[<?php echo $code; ?>][enabled]" <?php checked( ( ! isset( $this->custom_services[ $code ]['enabled'] ) || ! empty( $this->custom_services[ $code ]['enabled'] ) ), true ); ?> /></td>
									<td><input type="text" name="canada_post_service[<?php echo $code; ?>][adjustment]" placeholder="N/A" value="<?php echo isset( $this->custom_services[ $code ]['adjustment'] ) ? $this->custom_services[ $code ]['adjustment'] : ''; ?>" size="4" /></td>
									<td><input type="text" name="canada_post_service[<?php echo $code; ?>][adjustment_percent]" placeholder="N/A" value="<?php echo isset( $this->custom_services[ $code ]['adjustment_percent'] ) ? $this->custom_services[ $code ]['adjustment_percent'] : ''; ?>" size="4" /></td>
								</tr>
								<?php
							}
						?>
					</tbody>
				</table>
				<script type="text/javascript">	
					jQuery(document).ready(function () {
						
						if (jQuery('.checkBoxClass:checked').length == jQuery('.checkBoxClass').length) {		
							jQuery("#ckbCheckAll").prop("checked",true);
						}
						jQuery("#ckbCheckAll").click(function () {
							jQuery(".checkBoxClass").prop('checked', jQuery(this).prop('checked'));
						});
						
						jQuery(".checkBoxClass").change(function(){
							if (!jQuery(this).prop("checked")){
								jQuery("#ckbCheckAll").prop("checked",false);
							}
							if (jQuery('.checkBoxClass:checked').length == jQuery('.checkBoxClass').length) {
								jQuery("#ckbCheckAll").prop("checked",true);
							}
						});
					});	
				</script>
			</td>
		</tr>
		<?php
		return ob_get_clean();
	}

	public function generate_box_packing_html() {
		ob_start();
		?>
		<tr valign="top" id="packing_options" class="ph_canadapost_packaging_tab">
			<td class="titledesc" colspan="2" style="padding-left:0px">
				<strong><?php _e( 'Box Sizes', 'wf-shipping-canada-post' ); ?></strong><br><br>
				<style type="text/css">
					.canada_post_boxes td, .canada_post_services td {
						vertical-align: middle;
							padding: 4px 7px;
					}
					.canada_post_boxes th, .canada_post_services th {
						padding: 9px 7px;
					}
					.canada_post_boxes td input {
						margin-right: 4px;
					}
					.canada_post_boxes .check-column {
						vertical-align: middle;
						text-align: left;
						padding: 0 7px;
					}
					.canada_post_services th.sort {
						width: 16px;
					}
					.canada_post_services td.sort {
						cursor: move;
						width: 16px;
						padding: 0 16px;
						cursor: move;
						background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAgAAAAICAYAAADED76LAAAAHUlEQVQYV2O8f//+fwY8gJGgAny6QXKETRgEVgAAXxAVsa5Xr3QAAAAASUVORK5CYII=) no-repeat center;
					}
				</style>
				<table class="canada_post_boxes widefat">
					<thead>
						<tr>
							<th class="check-column"><input type="checkbox" /></th>
							<th><?php _e( 'Box name', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Only alphanumeric characters are allowed for Box Name.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Outer Length', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Box length.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Outer Width', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Box width.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Outer Height', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Box height.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Inner Length', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Inner Length = Outer Length - filler length.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Inner Width', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Inner width = Outer width - filler width.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Inner Height', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Inner height = Outer height - filler height.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Box Weight', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Weight of the box. This weight will be added the product(s) weight to calculate the total weight', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
							<th><?php _e( 'Max Weight', 'wf-shipping-canada-post' ); ?>
							<img class="help_tip" style="float:none;" data-tip="<?php _e( 'Maximum weight allowed inside this box.', 'wf-shipping-canada-post' ); ?>" src="<?= WC()->plugin_url();?>/assets/images/help.png" height="16" width="16" /> 
							</th>
						</tr>
					</thead>
					<tfoot>
						<tr>
							<th colspan="3">
								<a href="#" class="button plus insert"><?php _e( 'Add Box', 'wf-shipping-canada-post' ); ?></a>
								<a href="#" class="button minus remove"><?php _e( 'Remove selected box(es)', 'wf-shipping-canada-post' ); ?></a>
							</th>
							<th colspan="7">
								<small class="description"><?php _e( 'Please fill the Item dimensions and weight correctly as the Items will be packed inside the box based on dimensions and volume. Canada Post will use Outer dimensions, whereas inner dimensions will be used to determine the right box. Items not fitting into boxes will be packed individually.', 'wf-shipping-canada-post' ); ?></small>
							</th>
						</tr>
					</tfoot>
					<tbody id="rates">
						<?php

							$this->boxes = isset( $this->settings['boxes'] ) ? $this->settings['boxes'] : array();

							if ( $this->boxes ) {
								foreach ( $this->boxes as $key => $box ) {
									?>
									<tr>
										<td class="check-column"><input type="checkbox" /></td>
										<td><input type="text" size="10" maxlength="20" name="boxes_name[<?php echo $key; ?>]" value="<?php echo isset( $box['name'] ) ? esc_attr( $box['name'] ) : ''; ?>" /></td>
										<td><input type="text" size="5" name="boxes_outer_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_length'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_outer_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_width'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_outer_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['outer_height'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_inner_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_length'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_inner_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_width'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_inner_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['inner_height'] ); ?>" />cm</td>
										<td><input type="text" size="5" name="boxes_box_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['box_weight'] ); ?>" />kg</td>
										<td><input type="text" size="5" name="boxes_max_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $box['max_weight'] ); ?>" />kg</td>
									</tr>
									<?php
								}
							}
						?>
					</tbody>
				</table>
				<script type="text/javascript">

					jQuery(window).load(function(){

						jQuery('#woocommerce_canada_post_packing_method').change(function(){

							if ( jQuery(this).val() == 'box_packing' )
								jQuery('#packing_options').show();
							else
								jQuery('#packing_options').hide();

							if ( jQuery(this).val() == 'weight' )
								jQuery('#woocommerce_canada_post_max_weight').closest('tr').show();
							else
								jQuery('#woocommerce_canada_post_max_weight').closest('tr').hide();

						}).change();

						jQuery('#woocommerce_canada_post_show_delivery_time').change(function(){

							if ( jQuery(this).is(':checked') )
								jQuery('#woocommerce_canada_post_delivery_time_delay').closest('tr').show();
							else
								jQuery('#woocommerce_canada_post_delivery_time_delay').closest('tr').hide();

						}).change();

						jQuery('.canada_post_boxes .insert').click( function() {
							var $tbody = jQuery('.canada_post_boxes').find('tbody');
							var size = $tbody.find('tr').size();
							var code = '<tr class="new">\
									<td class="check-column"><input type="checkbox" /></td>\
									<td><input type="text" size="10" name="boxes_name[' + size + ']" /></td>\
									<td><input type="text" size="5" name="boxes_outer_length[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_outer_width[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_outer_height[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_inner_length[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_inner_width[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_inner_height[' + size + ']" />cm</td>\
									<td><input type="text" size="5" name="boxes_box_weight[' + size + ']" />kg</td>\
									<td><input type="text" size="5" name="boxes_max_weight[' + size + ']" />kg</td>\
								</tr>';

							$tbody.append( code );

							return false;
						} );

						jQuery('.canada_post_boxes .remove').click(function() {
							var $tbody = jQuery('.canada_post_boxes').find('tbody');

							$tbody.find('.check-column input:checked').each(function() {
								jQuery(this).closest('tr').hide().find('input').val('');
							});

							return false;
						});

						// Ordering
						jQuery('.canada_post_services tbody').sortable({
							items:'tr',
							cursor:'move',
							axis:'y',
							handle: '.sort',
							scrollSensitivity:40,
							forcePlaceholderSize: true,
							helper: 'clone',
							opacity: 0.65,
							placeholder: 'wc-metabox-sortable-placeholder',
							start:function(event,ui){
								ui.item.css('background-color','#f6f6f6');
							},
							stop:function(event,ui){
								ui.item.removeAttr('style');
								canada_post_services_row_indexes();
							}
						});
						function canada_post_services_row_indexes() {
							jQuery('.canada_post_services tbody tr').each(function(index, el){
								jQuery('input.order', el).val( parseInt( jQuery(el).index('.canada_post_services tr') ) );
							});
						};

					});

				</script>
			</td>
		</tr>

		<?php
		return ob_get_clean();
	}

	public function generate_manual_packages_section_html() {
		
		ob_start();
		?>

		<tr valign="top" id="packages_options" class="ph_canadapost_packages_tab">

			<td class="title" colspan="2" style="padding-left:0px">

				<strong><?php _e( 'Create Package Templates', 'wf-shipping-canada-post' ); ?></strong><br><br>

				<?php _e( 'Enter custom weight and dimensions to create package templates (Max 20 templates are supported)', 'wf-shipping-canada-post' ); ?>
				<br><br>
				<style type="text/css">
					.canada_post_packages td {
						vertical-align: middle;
						padding: 4px 7px;
					}
					.canada_post_packages th {
						padding: 9px 7px;
					}
					.canada_post_packages td input {
						margin-right: 4px;
					}
					.canada_post_packages .check-column {
						vertical-align: middle;
						text-align: left;
						padding: 0 7px;
					}
				</style>

				<table class="canada_post_packages widefat">

					<thead>
						<tr>
							<th class="check-column"><input type="checkbox" /></th>
							<th><?php _e( 'Template Name', 'wf-shipping-canada-post' ); ?></th>
							<th><?php _e( 'Weight', 'wf-shipping-canada-post' ); ?></th>
							<th><?php _e( 'Length', 'wf-shipping-canada-post' ); ?></th>
							<th><?php _e( 'Width', 'wf-shipping-canada-post' ); ?></th>
							<th><?php _e( 'Height', 'wf-shipping-canada-post' ); ?></th>
						</tr>
					</thead>

					<tfoot>
						<tr>
							<th colspan="6">
								<a href="#" class="button plus addnew"><?php _e( 'Add New', 'wf-shipping-canada-post' ); ?></a>
								<a href="#" class="button minus delete"><?php _e( 'Remove Selected Template(s)', 'wf-shipping-canada-post' ); ?></a>
							</th>
						</tr>
					</tfoot>

					<tbody id="packages">

						<?php
						$dimunit 	= get_option( 'woocommerce_dimension_unit' );
						$wunit 		= get_option( 'woocommerce_weight_unit' );

						$dimunit 			= ' '. strtoupper($dimunit);
						$wunit 				= ' '. strtoupper($wunit);
						$this->manual_boxes = isset( $this->settings['manual_packages'] ) ? $this->settings['manual_packages'] : array();

						if ( $this->manual_boxes ) {

							foreach ( $this->manual_boxes as $key => $manual_boxes ) {

								?>
								<tr>
									<td class="check-column"><input type="checkbox" /></td>
									<td><input type="text" size="10" name="manual_boxes_name[<?php echo $key; ?>]" value="<?php echo isset( $manual_boxes['name'] ) ? esc_attr( $manual_boxes['name'] ) : ''; ?>" /></td>
									<td><input type="text" size="5" name="manual_boxes_weight[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Weight'] ); ?>" /><?php echo $wunit ?></td>
									<td><input type="text" size="5" name="manual_boxes_length[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Length'] ); ?>" /><?php echo $dimunit ?></td>
									<td><input type="text" size="5" name="manual_boxes_width[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Width'] ); ?>" /><?php echo $dimunit ?></td>
									<td><input type="text" size="5" name="manual_boxes_height[<?php echo $key; ?>]" value="<?php echo esc_attr( $manual_boxes['Height'] ); ?>" /><?php echo $dimunit ?></td>

								</tr>
								<?php
							}
						}
						?>
					</tbody>
				</table>
				<script type="text/javascript">

					jQuery(window).load(function() {

						jQuery('.canada_post_packages .addnew').click(function() {

							var $tbody 	= jQuery('.canada_post_packages').find('tbody');
							var size 	= $tbody.find('tr').size();

							if(size<20) {

								var code = '<tr class="newproduct">\
								<td class="check-column"><input type="checkbox" /></td>\
								<td><input type="text" size="10" name="manual_boxes_name[' + size + ']" /></td>\
								<td><input type="text" size="5" name="manual_boxes_weight[' + size + ']" /><?php echo $wunit ?></td>\
								<td><input type="text" size="5" name="manual_boxes_length[' + size + ']" /><?php echo $dimunit ?></td>\
								<td><input type="text" size="5" name="manual_boxes_width[' + size + ']" /><?php echo $dimunit ?></td>\
								<td><input type="text" size="5" name="manual_boxes_height[' + size + ']" /><?php echo $dimunit ?></td>\
								</tr>';

								$tbody.append( code );
							}

							if(size>=19) {
								jQuery('.canada_post_packages .addnew').attr('disabled', true); 
							}

							return false;
						});

						jQuery('.canada_post_packages .delete').click(function() {

							var $tbody = jQuery('.canada_post_packages').find('tbody');

							$tbody.find('.check-column input:checked').each(function() {

								jQuery(this).closest('tr').remove();
								jQuery('.canada_post_packages .addnew').attr('disabled',false);
							});

							return false;
						});

					});

				</script>
			</td>
		</tr>
		<?php

		return ob_get_clean();
	}

	public function validate_box_packing_field( $key ) {

		$boxes_name		 	= isset( $_POST['boxes_name'] ) ? $_POST['boxes_name'] : array();
		$boxes_outer_length = isset( $_POST['boxes_outer_length'] ) ? $_POST['boxes_outer_length'] : array();
		$boxes_outer_width  = isset( $_POST['boxes_outer_width'] ) ? $_POST['boxes_outer_width']  : array();
		$boxes_outer_height = isset( $_POST['boxes_outer_height'] ) ? $_POST['boxes_outer_height'] : array();
		$boxes_inner_length = isset( $_POST['boxes_inner_length'] ) ? $_POST['boxes_inner_length'] : array();
		$boxes_inner_width  = isset( $_POST['boxes_inner_width'] ) ? $_POST['boxes_inner_width'] : array();
		$boxes_inner_height = isset( $_POST['boxes_inner_height'] ) ? $_POST['boxes_inner_height'] : array();
		$boxes_box_weight   = isset( $_POST['boxes_box_weight'] ) ? $_POST['boxes_box_weight'] : array();
		$boxes_max_weight   = isset( $_POST['boxes_max_weight'] ) ? $_POST['boxes_max_weight'] : array();

		$boxes = array();

		for ( $i = 0; $i < sizeof( $boxes_outer_length ); $i ++ ) {

			if ( $boxes_outer_length[ $i ] && $boxes_outer_width[ $i ] && $boxes_outer_height[ $i ] && $boxes_inner_length[ $i ] && $boxes_inner_width[ $i ] && $boxes_inner_height[ $i ] ) {

				$boxes_name[ $i ] 	= preg_replace('/[^A-Za-z0-9 ]/', '', $boxes_name[ $i ]);

				$boxes[] = array(
					'name'		 	=> wc_clean( $boxes_name[ $i ] ),
					'outer_length' 	=> round(floatval( $boxes_outer_length[ $i ] ),4),
					'outer_width'  	=> round(floatval( $boxes_outer_width[ $i ] ),4),
					'outer_height' 	=> round(floatval( $boxes_outer_height[ $i ] ),4),
					'inner_length' 	=> round(floatval( $boxes_inner_length[ $i ] ),4),
					'inner_width'  	=> round(floatval( $boxes_inner_width[ $i ] ),4),
					'inner_height' 	=> round(floatval( $boxes_inner_height[ $i ] ),4),
					'box_weight'   	=> round(floatval( $boxes_box_weight[ $i ] ),4),
					'max_weight'   	=> round(floatval( $boxes_max_weight[ $i ] ),4),
				);

			}

		}

		return $boxes;
	}

	public function validate_manual_packages_section_field( $key ) {

		$manual_boxes 	= array();
		$boxes_name 	= isset( $_POST['manual_boxes_name'] ) ? $_POST['manual_boxes_name'] : array();
		$boxes_weight 	= isset( $_POST['manual_boxes_weight'] ) ? $_POST['manual_boxes_weight'] : array();
		$boxes_length  	= isset( $_POST['manual_boxes_length'] ) ? $_POST['manual_boxes_length']  : array();
		$boxes_width 	= isset( $_POST['manual_boxes_width'] ) ? $_POST['manual_boxes_width'] : array();
		$boxes_height 	= isset( $_POST['manual_boxes_height'] ) ? $_POST['manual_boxes_height'] : array();
		
		$boxes = array();

		for ( $i = 0; $i < sizeof( $boxes_weight ); $i ++ ) {

			if ( $boxes_weight[ $i ] && $boxes_length[ $i ] && $boxes_width[ $i ] && $boxes_height[ $i ] ) {

				$manual_boxes[] = array(
					'name' 		=> wc_clean( $boxes_name[ $i ] ),
					'Weight'	=> round(floatval( $boxes_weight[ $i ] ),4),
					'Length' 	=> round(floatval( $boxes_length[ $i ] ),4),
					'Width' 	=> round(floatval( $boxes_width[ $i ] ),4),
					'Height' 	=> round(floatval( $boxes_height[ $i ] ),4),
				);
			}
		}

		return $manual_boxes;
	}

	/**
	 * Generate the Settings For Canada Post Development Registration.
	 */
	public function generate_canada_post_dev_registration_html() {
		ob_start();
		$automated_registration_status=get_option('ph_canada_post_automatic_account_registration', false);
		if($automated_registration_status)
		{
			$button_text=__( "Resync Canada Post Account", "wf-shipping-canada-post");
		}
		else
		{
			$button_text=__( "Canada Post Account", "wf-shipping-canada-post");
		}
		?>
			<tr valign="top" id="canada_post_dev_registration" class="ph-canada-post-registration ph_canadapost_general_tab">
				<th scope="row" class="titledesc">
					<label for="canada_post_dev_registration"><?php _e( 'Registration', 'wf-shipping-canada-post' ); ?></label>
				</th>
				<td class="forminp">
					<button type="button" id="canada_post_prod_get_token" class="button-primary"><?php echo $button_text; ?> </button>
				</td>
			</tr>
		<?php
		return ob_get_clean();
	}

	public function validate_services_field( $key ) {

		$services 			= array();
		$posted_services 	= $_POST['canada_post_service'];

		foreach ( $posted_services as $code => $settings ) {

			do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$settings['name'], $settings['name'] );

			$services[ $code ] = array(
				'name' 				=> wc_clean( apply_filters('wpml_translate_single_string', $settings['name'], 'wf-shipping-canada-post', 'shipping-method-title_'.$settings['name'] ) ),
				'order' 			=> wc_clean( $settings['order'] ),
				'enabled' 			=> isset( $settings['enabled'] ) ? true : false,
				'adjustment' 		=> wc_clean( $settings['adjustment'] ),
				'adjustment_percent'=> str_replace( '%', '', wc_clean( $settings['adjustment_percent'] ) )
			);
		}

		return $services;
	}

	public function generate_help_support_section_html() {

		ob_start();
		include( 'html-ph-help-and-support.php' );
		return ob_get_clean();
	}

	public function generate_ph_canadapost_settings_tabs_html() {

		$current_tab = (!empty($_GET['subtab'])) ? esc_attr($_GET['subtab']) : 'general';

		echo '
		<div class="wrap">
		<style>
		.wrap {
			// min-height: 800px;
		}
		a.nav-tab{
			cursor: default;
		}
		.nav-tab-active{
			height: 24px;
		}
		</style>
		<hr class="wp-header-end">';

		$tabs = array(
			'general'		=> __("General", 'wf-shipping-canada-post'),
			'rates'			=> __("Rates & Services", 'wf-shipping-canada-post'),
			'labels'		=> __("Shipping Labels", 'wf-shipping-canada-post'),
			'packaging'		=> __("Packaging", 'wf-shipping-canada-post'),
			'packages'      => __("Package Templates", 'wf-shipping-canada-post'),
			'pickup'		=> __("Pickup", 'wf-shipping-canada-post'),
			'help_support'	=> __("Help & Support", 'wf-shipping-canada-post'),
		);

		$html = '<h2 class="nav-tab-wrapper">';

		foreach ($tabs as $stab => $name) {
			$class = ($stab == $current_tab) ? 'nav-tab-active' : '';
			$html .= '<a style="text-decoration:none !important;" class="nav-tab ph-canadapost-tab ' . $class." tab_".$stab . '" >' . $name . '</a>';
		}

		$html .= '</h2>';

		echo $html;
	}

	public function wf_clear_transients() {
		global $wpdb;

		$wpdb->query( "DELETE FROM `$wpdb->options` WHERE `option_name` LIKE ('_transient_cp_quote_%') OR `option_name` LIKE ('_transient_timeout_cp_quote_%')" );
	}

	public function wf_init_form_fields() {
		global $woocommerce;
		$wc_country_obj = new WC_Countries;

		// Checking if Woocommerce Blocks Plugin is active
		$active_plugins = apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) );
		
		if ( is_multisite() ) {
			$active_plugins = array_merge( $active_plugins, array_keys( get_site_option( 'active_sitewide_plugins', array() ) ) );
		}
		
		$woocommerce_blocks_active = in_array( 'woo-gutenberg-products-block/woocommerce-gutenberg-products-block.php', $active_plugins );
		
		$data = array('woocommerce_blocks_active' => $woocommerce_blocks_active);
		
		if( is_admin() ){
				 wp_enqueue_script( 'ph-canada-post-js', plugins_url('../resources/js/admin.js',__FILE__ ), array( 'jquery' ) );
				 wp_localize_script( 'ph-canada-post-js', 'Ph_woocommerce_plugin_status', $data );
		}

	$this->form_fields  = array(
			
			'tabs_wrapper'	=> array(
				'type'			=>'ph_canadapost_settings_tabs'
			),
			
			// Genearal Tab

			'api'					=> array(
				'title'			=> __( 'Canada Post Account & Address Settings', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Register at Canada Post website and obtain Canada Post Account Credentials.', 'wf-shipping-canada-post' ),
				'class' 		=> 'ph_canadapost_general_tab',
			),
			'canada_post_dev_registration'	=>	array(
				'type'			=> 'canada_post_dev_registration'
			),
			'production'	  => array(
			'title'				=> __( 'API Mode', 'wf-shipping-canada-post' ),
			'type'				=> 'select',
			'default'			=> 'no',
			'options'			=> array(
				'yes' 	=> __( 'Live', 'wf-shipping-canada-post' ),
				'no' 	=> __( 'Test', 'wf-shipping-canada-post' ),
			),
			'description'		=> __( 'Set as Test to switch to Canada Post api test servers. Transaction will be treated as sample transactions by Canada Post.', 'wf-shipping-canada-post' ),
			'desc_tip'			=> true,
			'class' 			=> 'ph_canadapost_general_tab'
			),
			'merchant_username' => array(
				'title'			=> __( 'Merchant User Name', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Canada Post API Merchant user name.', 'wf-shipping-canada-post' ),
				'default'		=> '6e93d53968881714',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),
			'customer_number' => array(
				'title' 		=> __( 'Customer Number', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Canada Post API Customer number.', 'wf-shipping-canada-post' ),
				'default'		=> '2004381',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),			
			'contract_number' => array(
				'title'			=> __( 'Contract Number', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Canada POST API Contract Number (only for Contract service).', 'wf-shipping-canada-post' ),
				'default'		=> '42708517',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),
			'payment_method'  => array(
				'title'			=> __( 'Payment Method', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'Account',
				'class'			=> 'payment_method',
				'options'		=> array(
					'Account'		=> __( 'Account', 'wf-shipping-canada-post' ),
					'CreditCard'	=> __( 'Credit Card', 'wf-shipping-canada-post' ),
				),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_general_tab'
			),
			'debug'	  => array(
				'title'			=> __( 'Debug Mode', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> __( 'Enable debug mode to show debugging information.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab'
			),
			'origin'		  => array(
				'title'			=> __( 'Origin Postcode', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Enter the postcode for the <strong>sender</strong>.', 'wf-shipping-canada-post' ),
				'default'		=> 'K6A 3H2',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),
			'sender_name' => array(
				'title'			=> __( 'Sender Name', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Person Name to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
				'default'		=> 'Sender Name',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),
			'sender_company_name' => array(
				'title'			=> __( 'Sender Company Name', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( "Company Name to be printed in the shipping label and invoice. If nothing provided '-' will be printed.", 'wf-shipping-canada-post' ),
				'default'		=> 'Sender Company Name',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),
			'sender_contact_phone' => array(
				'title'			=> __( 'Sender Contact Phone', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Contact phone to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
				'default'		=> '1-222-333-4444',
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_general_tab',
			),
			'sender_contact_email' => array(
				'title'			=> __( 'Sender Email Id', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Email address to send the shipping label.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab'
			),
			'sender_address_line1' => array(
				'title'			=> __( 'Sender Address Line1', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Address line1 to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
				'default'		=> '077 First Street',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab'
			),
			'sender_city' => array(
				'title' 		=> __( 'Sender City', 'wf-shipping-canada-post' ),
				'type' 			=> 'text',
				'description' 	=> __( 'City to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
				'default' 		=> 'Hawkesbury',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab'
			),
			'sender_state' => array(
				'title' 		=> __( 'Sender State Code', 'wf-shipping-canada-post' ),
				'type' 			=> 'select',
				'description' 	=> __( 'State to be printed in the shipping label and invoice', 'wf-shipping-canada-post' ),
				'default' 		=> 'ON',
				'options'		=>	$wc_country_obj->get_states('CA'),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),

			'package_encryption' => array(
				'title' 		=> 	__( 'Package Encryption', 'wf-shipping-canada-post' ),
				'label' 		=> 	__( 'Enable', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'default'		=>	'no',
				'description'	=> __( 'Enable this option when Calculate Shipping Cost and Create Shipment option fails and redirect to other pages', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_general_tab',
			),

			'legacy_data'	=> array(
				'title'			=> __( 'Canada Post Legacy Credentials', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'class'			=> 'ph_candapost_legacy_tab ph_canadapost_general_tab',
				'description'	=> __( 'Merchant Username & Password used to Print Shipping Labels upto v.2.1.0 (will be discontinued later)', 'wf-shipping-canada-post' ),
			),
			'legacy_merchant_username' => array(
				'title'			=> __( 'Legacy Merchant User Name', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'class'			=> 'ph_candapost_legacy_tab ph_canadapost_general_tab',
				'description'	=> __( 'Merchant User Name used with Canada Post Shipping plugin, up to v.2.1.0.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true
			),
			'legacy_merchant_password' => array(
				'title'			=> __( 'Legacy Merchant Password', 'wf-shipping-canada-post' ),
				'type'			=> 'password',
				'class'			=> 'ph_candapost_legacy_tab ph_canadapost_general_tab',
				'description'	=> __( 'Merchant Password used with Canada Post Shipping plugin, up to v.2.1.0.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
			),

			// Rates Tab

			'rates-title'		=> array(
				'title'			=> __( 'Shipping Rate Settings', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Configure the shipping rate related settings. You can enable the desired Canada Post shipping services and other rate options.', 'wf-shipping-canada-post' ),
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'enabled'			=> array(
				'title'			=> __( 'Realtime Rates', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
				'default'		=> 'no',
				'description'	=> __( 'Enable realtime rates on Cart/Checkout page.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'title'			=> array(
				'title'			=> __( 'Method Title', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'This controls the title which the user sees during checkout.', 'wf-shipping-canada-post' ),
				'default'		=> __( 'Canada Post', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'availability'  => array(
				'title'			=> __( 'Method Availability', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'all',
				'class'			=> 'availability ph_canadapost_rates_tab',
				'options'		=> array(
					'all'			=> __( 'All Countries', 'wf-shipping-canada-post' ),
					'specific'		=> __( 'Specific Countries', 'wf-shipping-canada-post' ),
				),
				'desc_tip'		=> true,
			),
			'countries'		=> array(
				'title'			=> __( 'Specific Countries', 'wf-shipping-canada-post' ),
				'type'			=> 'multiselect',
				'class'			=> 'chosen_select ph_canadapost_rates_tab',
				'default'		=> '',
				'options'		=> $woocommerce->countries->get_allowed_countries(),
			),
			'show_delivery_time'	  => array(
				'title'			=> __( 'Delivery Time', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Show estimated delivery time next to rate name.', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> __( 'Rates will be labelled, for example, Rate Name - approx. 2 days.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'delivery_time_delay'  => array(
				'title'			=> __( 'Delivery Delay', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'default'		=> '1',
				'description'	=> __( 'If showing delivery time, allow for a delay. e.g. a delay of 1 day for a method which ships in 2 days would be labelled: approx. 2-3 days', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab'
			),
			'est_delivery_for_woocommerce_blocks'	=> array(
				'title'			=> __( 'WooCommerce Blocks Integration', 'ups-woocommerce-shipping' ),
				'label'			=> __( 'Enabling this option will display the estimated delivery date for the Canada Post shipping methods</br>inside the blocks on WooCommerce cart & checkout page.' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> __( 'Enable it to display Estimated delivery in Woocommerce Blocks cart and checkout pages.', 'ups-woocommerce-shipping' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_rates_tab',
			),
			'lettermail'  => array(
				'title'			=> __( 'Lettermail Rates', 'wf-shipping-canada-post' ),
				'type'			=> 'multiselect',
				'class'			=> 'chosen_select ph_canadapost_rates_tab',
				'css'			=> 'width: 400px;',
				'default' 		=> '',
				'description'	=> __( 'Lettermail rates are defined in the plugin and not part of the Canada Post API. Printing Label and Invoice not possible for Lettermail', 'wf-shipping-canada-post' ),
				'options'		=> array(
					'standard'   => __( 'Standard Lettermail', 'wf-shipping-canada-post' ),
					'registered' => __( 'Registered Lettermail', 'wf-shipping-canada-post' )
				),
				'desc_tip'		=> true
			),

			'letterpost'  => array(
				'title' 		=> __( 'Letter-Post Rates', 'wf-shipping-canada-post' ),
				'type' 			=> 'multiselect',
				'class' 		=> 'chosen_select ph_canadapost_rates_tab',
				'css' 			=> 'width: 400px;',
				'default' 		=> '',
				'description' 	=> __( 'Letter-Post rates are defined in the plugin and not part of the Canada Post API. Printing Label and Invoice not possible for Letter-Post', 'wf-shipping-canada-post' ),
				'options' 		=> array(
					'usa_standard' 		=> __( 'U.S.A. Standard Letter-Post', 'wf-shipping-canada-post' ),				
					'int_standard' 		=> __( 'International Standard Letter-Post', 'wf-shipping-canada-post' ),
					'int_registered' 	=> __( 'International Registered Letter-Post', 'wf-shipping-canada-post' )
				),
				'desc_tip' 		=> true
			),

			'lettermail_packing_method'  => array(
				'title' 		=> __( 'Lettermail/Letter-Post Packing Method', 'wf-shipping-canada-post' ),
				'type' 			=> 'select',
				'default' 		=> 'per_item',
				'class' 		=> 'lettermail_packing_method ph_canadapost_rates_tab',
				'options' 		=> array(
					'per_item' 			=> __( 'Default: Allow Multiple Packages', 'wf-shipping-canada-post' ),
					'combine_items' 	=> __( 'Pack all items into single package', 'wf-shipping-canada-post' ),
				),
			),
			'options' => array(
				'title' 		=> __( 'Additional Options', 'woothemes' ),
				'type' 			=> 'multiselect',
				'class' 		=> 'chosen_select ph_canadapost_rates_tab',
				'css' 			=> 'width: 400px;',
				'default'  		=> '',
				'options' 		=> array(
					'COV'	=> __(	'Coverage', 'wf-shipping-canada-post' ),
					'COD'   => __( 'Collect on delivery(COD)','wf-shipping-canada-post'),
					'SO' 	=> __(	'Signature', 'wf-shipping-canada-post' ),
					'D2PO'	=> __(	'Deliver to Post Office(D2PO)', 'wf-shipping-canada-post' ),
					'DNS'	=> __(	'Do not safe drop(DNS)', 'wf-shipping-canada-post' ),
					'HFP'   => __(  'Card for pickup(HFP)' , 'wf-shipping-canada-post'),
					'PA18'	=> __(	'Proof of Age Required - 18 years' ,'wf-shipping-canada-post' ),
					'PA19'	=> __(	'Proof of Age Required - 19 years', 'wf-shipping-canada-post' ),

				),
				'description'	=> __( 'Additional options affect all rates.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
			),
			'd2po_max_limit'	=>	array(
				'title'			=>	__( 'D2PO Max Limit', 'wf-shipping-canada-post' ),
				'type'			=>	'text',
				'description'	=> __( 'Limit the Number of Delivery to Post Office Option shown on checkout page.', 'wf-shipping-canada-post' ),
				'desc_tip'		=>	true,
				'class'			=> 'ph_canadapost_rates_tab',
			),
			'quote_type'  => array(
				'title'			=> __( 'Quote Type', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'commercial',
				'options'		=> array(
					'commercial'	=> __( 'Commercial', 'wf-shipping-canada-post' ),
					'counter'		=> __( 'Counter', 'wf-shipping-canada-post' ),
				),
				'description'	=> __( 'Commercial: Discounted rates & Counter: Regular rates', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'use_cost' => array(
				'title'			=> __( 'Shipping Taxes & Surcharges', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'due',
				'options'		=> array( 
					// Version 2.7.7 Changes
					'new_base'	=> __( 'Shipping cost only', 'wf-shipping-canada-post' ), // New
					'base'		=> __( 'Shipping cost with surcharges only', 'wf-shipping-canada-post' ), // Existing
					'due'		=> __( 'Shipping cost with surcharges, taxes and additional charges', 'wf-shipping-canada-post' ), // Existing
					'excl_taxes'=> __( 'Shipping cost without tax only', 'wf-shipping-canada-post' ), // New
				),
				'description'	=> __( 'Select if you want to display the shipping rates with taxes and surcharges.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_rates_tab',
			),
			'offer_rates'   => array(
				'title'			=> __( 'Offer Rates', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'description'	=> '',
				'default'		=> 'all',
				'options'		=> array(
					'all'		=> __( 'Offer the customer all returned rates', 'wf-shipping-canada-post' ),
					'cheapest'	=> __( 'Offer the customer the cheapest rate only, anonymously', 'wf-shipping-canada-post' ),
				),
				'desc_tip'	=> true,
				'class'			=> 'ph_canadapost_rates_tab',
			),
			'services'  => array(
				'type'			=> 'services'
			),
			'conversion_rate' => array(
				'title'			=> __( 'Conversion Rate', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Please provide the conversion rate from CAD to base currency.', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'ex: Enter CAD to USD conversion rate 0.82 if your base currency is USD.', 'wf-shipping-canada-post' ),
				'default'		=> '1',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_rates_tab'
			),
			'fallback'			=> array(
				'title'			=> __( 'Fallback', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'If Canada Post returns no matching rates, offer this amount for shipping so that the user can still checkout. Leave blank to disable.', 'wf-shipping-canada-post' ),
				'default'		=> '',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_rates_tab',
			),

			// Label Settings

			'label-settings'		 => array(
				'title'			=> __( 'Canada Post Shipping Label Settings', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Configure the Canada Post shipping label related settings', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_labels_tab'
			),
			'output_format'   => array(
				'title'				=> __( 'Label Print Size', 'wf-shipping-canada-post' ),
				'type'				=> 'select',
				'description'		=> '8.5x11 indicates paper and 4x6 indicates thermal.',
				'default'			=> '8.5x11',
				'options'			=> array(
					'8.5x11'			=> __( '8.5x11', 'wf-shipping-canada-post'),
					'4x6'				=> __( '4x6', 'wf-shipping-canada-post')),
				'desc_tip'			=> true,
				'class'				=> 'ph_canadapost_labels_tab'
			),
			'reason_for_export'   => array(
				'title'				=> __( 'Reason for Export', 'wf-shipping-canada-post' ),
				'type'				=> 'select',
				'description'		=> 'Please provide reason for export, which will assists with border crossing.',
				'default'			=> 'SOG',
				'options'			=> array(
					'SOG'			=> __( 'Selling of goods', 'wf-shipping-canada-post'),
					'DOC'			=> __( 'Document', 'wf-shipping-canada-post'),
					'SAM'			=> __( 'Commercial sample', 'wf-shipping-canada-post'),
					'REP'			=> __( 'Repair of warranty', 'wf-shipping-canada-post'),
					'OTH'			=> __( 'Other', 'wf-shipping-canada-post')),
				'desc_tip'			=> true,
				'class'				=> 'ph_canadapost_labels_tab'
			),	
			'other_reason'   => array(
				'title'				=> __( 'Other Reason', 'wf-shipping-canada-post' ),
				'type'				=> 'text',
				'description'		=> 'Specify the reason for export (word limit 4 - 44 letters).',
				'class'				=> 'ph_canadapost_other_reason ph_canadapost_labels_tab'
			),			
			'forced_shipping_canada'  => array(
				'title'			=> __( 'Default Service for Canada', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'default'		=> 'DOM.EP',
				'description'	=> __('Default shipping method for Canada. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'forced_shipping_usa'  => array(
				'title'			=> __( 'Default Service for USA', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'default'		=> 'USA.EP',
				'description'	=> __('Default shipping method for USA. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'forced_international'  => array(
				'title'			=> __( 'Default Service for International', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'default'		=> 'INT.SP.AIR',
				'description'	=> __('Default shipping method for International. Useful to generate label when users have selected free shipping.', 'wf-shipping-canada-post'),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab'
			),
			'bulk_commercial_invoice' => array(
				'title' 		=> 	__( 'Print Commercial Invoice with Labels in Bulk', 'wf-shipping-canada-post' ),
				'label' 		=> 	__( 'Enable', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'description'	=> __( 'Enabling this option will let you print Commercial Invoice with labels in Bulk Printing option on the orders page', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'default'		=> 'no',
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'on_shipment' => array(
				'title' 		=> 	__( 'Tracking Notifications for Customers', 'wf-shipping-canada-post' ),
				'label' 		=> 	__( 'On Shipment', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'description'	=> __( 'Indicates whether you wish to receive an email notification upon shipment of the parcel. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'default'		=> 'yes',
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'on_exception' => array(
				'label' 		=> 	__( 'On Exception', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'description'	=> __( 'Indicates whether you wish to receive an email notification on exceptions. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'default'		=> 'no',
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'on_delivery' => array(
				'label' 		=> 	__( 'On Delivery', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'description'	=> __( 'Indicates whether you wish to receive an email notification upon delivery of the parcel. By default notification will be sent for Deliver to Post Office (D2PO) option', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'default'		=> 'yes',
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'create_return_label_automatically' => array(
				'title' 		=> 	__( 'Create Return Label Automatically', 'wf-shipping-canada-post' ),
				'type'			=>	'checkbox',
				'description'	=> __( 'Create Return Label Automatically at the time of Shipment Creation.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'allow_print_return_label_on_customer_order_page' => array(
				'title'			=> __( 'Allow customers to print shipping labels', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Customers can print labels from My Account -> Orders page', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> __('A button will be available for downloading the return label and printing on customer Myaccount Page.','wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab'
			),
			'add_trackingpin_shipmentid' => array(
				'title'			=> __( 'Shipment Tracking', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> 'Tracking & Shipment details will be added in Completed Order email. Also, Tracking & Shipment details will be added in the customer order view.',
				'desc_tip'		=> true,
				'class' 		=> 'ph_canadapost_labels_tab'
			),
			'discounted_rate'	  => array(
				'title' 		=> __( 'Discounted Price in Commercial Invoice', 'wf-shipping-canada-post' ),
				'label' 		=> __( 'Enable', 'wf-shipping-canada-post' ),
				'type' 			=> 'checkbox',
				'default'		=> 'no',
				'description'	=> __( 'Enabling this option will display discounted product price (if any) in Commercial Invoice.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab'
			),
			'zero_discount_rate' => array(
				'title' 		=> __( 'Fixed Price for Zero Selling Price', 'wf-shipping-canada-post' ),
				'type' 			=> 'text',
				'description' 	=> __( 'Enter the Fixed Price to display on Commercial Invoice when Selling Price is Zero. Default value is 1', 'wf-shipping-canada-post' ),
				'default'		=> '1',
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'fixed_commercial_invoice' => array(
				'title' 		=> __( 'Fixed Product Price in Commercial Invoice', 'wf-shipping-canada-post' ),
				'type' 			=> 'text',
				'description'	=> __( 'Enter the Fixed Product Price to display on Commercial Invoice. Leave blank to take default Product Price', 'wf-shipping-canada-post' ),
				'default' 		=> 0,
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_labels_tab',
			),
			'auto_email_label'	=> array(
				'title'			=> __( 'Send Shipping Label via email', 'wf-shipping-canada-post' ),
				'type'			=> 'multiselect',
				'class'			=> 'chosen_select ph_canadapost_labels_tab',
				'description'	=> __( 'Send label to the selected recipients when the label is printed for the first time by Store Owner.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'options'		=> array(
					'shipper' 		=> 'To Shipper',
					'recipient'		=> 'To Recipient',
				)
			),
			'email_subject'		=> array(
				'title'			=> __( 'Email Subject', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( 'Subject of email for Shipping Label.', 'wf-shipping-canada-post' ),
				'placeholder'	=> 'Shipment Label For Your Order',
				'default'		=> 'Shipment Label For Your Order',
				'desc_tip'		=> true,
				'class'			=>	'ph_canada_post_send_email_related_details ph_canadapost_labels_tab'
			),
			'email_content'	=> array(
				'title'		   	=> __( 'Content of Email With Label', 'wf-shipping-canada-post' ),
				'type'			=> 'textarea',
				'placeholder'	=> "<div>Please Download the Label</div>",
				'default'		=> "<div>Please Download the Label</div>",
				'css' 			=>		'width:70%;height: 150px;',
				'description'	=>	__( 'Define your own email html here. <br />[ORDER_NO] - Get order number. <br />[ORDER_AMOUNT] - Order total Cost.', 'wf-shipping-canada-post' ),
				'desc_tip'		=> true,
				'class'			=>	'ph_canada_post_send_email_related_details ph_canadapost_labels_tab'
			),

			// Packaging Tab

			'services_packaging'  => array(
				'title'			=> __( 'Canada Post Package Settings', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Choose the packing options suitable for your store', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_packaging_tab'
			),
			'packing_method'  => array(
				'title'			=> __( 'Parcel Packing Method', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'per_item',
				'class'			=> 'packing_method ph_canadapost_packaging_tab',
				'options'		=> array(
					'per_item'		=> __( 'Default: Pack items individually', 'wf-shipping-canada-post' ),
					'weight'		=> __( 'Weight of all items', 'wf-shipping-canada-post' ),
					'box_packing'	=> __( 'Recommended: Pack into boxes with weights and dimensions', 'wf-shipping-canada-post' ),
				),
			),
			'packing_algorithm'  	=> array(
				'title'			=> __( 'Packing Algorithm', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> 'volume_based',
				'class'			=> 'canada_post_boxes wc-enhanced-select ph_canadapost_packaging_tab',
				'options'		=> array(
					'volume_based'	=> __( 'Default: Volume Based Packing', 'wf-shipping-canada-post' ),
					'new_algorithm'	=> __( 'Based on Volume Used & Item Count', 'wf-shipping-canada-post' ),	
				),
			),
			'max_weight'  => array(
				'title'			=> __( 'Maximum Weight (kg)', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'default'		=> '30',
				'description'	=> __('Maximum weight per package. Default - 30.', 'wf-shipping-canada-post'),
				'desc_tip'		=> true,
				'class'			=> 'ph_canadapost_packaging_tab'
			),

			'weight_packing_process'   => array(
				'title'			=> __( 'Packing Process', 'wf-shipping-canada-post' ),
				'type'			=> 'select',
				'default'		=> '',
				'options'		=> array(
					'pack_descending'	=> __( 'Pack Heavier Items First', 'wf-shipping-canada-post' ),
					'pack_ascending'	=> __( 'Pack Lighter Items First', 'wf-shipping-canada-post' ),
				),
				'desc_tip'		=> true,
				'description'	=> __( 'Select your Packing Process.', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_packaging_tab',
			),

			'boxes'  => array(
				'type'			=> 'box_packing'
			),

			// Manual Package Templates

			'templates-settings'		 => array(
				'title'			=> __( 'Set Package Weight & Dimensions', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Set custom package weight & dimensions and choose from different package templates while generating Canada Post labels manually.', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_packages_tab'
			),
			'enable_manual_packages'	  => array(
				'title'			=> __( 'Enable Package Templates', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Enabling this option will allow you to chose from different package templates while generating Canada Post labels manually', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'no',
				'class'			=> 'ph_canadapost_packages_tab',
			),
			'manual_packages'  => array(
				'type'			=> 'manual_packages_section'
			),
			
			// Pickup Tab

			'pickup-title'		=> array(
				'title'			=> __( 'Canada Post Pickup Settings', 'wf-shipping-canada-post' ),
				'type'			=> 'title',
				'description'	=> __( 'Configure the Canada Post Pickup related settings', 'wf-shipping-canada-post' ),
				'class' 		=> 'ph_canadapost_pickup_tab',
			),
			'pickup'	  => array(
				'title'			=> __( 'Pickup', 'wf-shipping-canada-post' ),
				'label'			=> __( 'Enable', 'wf-shipping-canada-post' ),
				'type'			=> 'checkbox',
				'default'		=> 'yes',
				'description'	=> __( 'Enable this option if you want Canada Post to pickup the shipments from your store. Disable if you deposit your items at a Post Office or other Canada Post shipping facility', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_pickup_tab',
			),
			'pickup_point_id'	  => array(
				'title'			=> __( 'Pickup Point Id', 'wf-shipping-canada-post' ),
				'type'			=> 'text',
				'description'	=> __( '* Enter the 4 character alphanumeric site number of the deposit location. <br/> * To find the site number for your  deposit location, please <a href=“https://www.canadapost.ca/cpotools/apps/fdl/business/findDepositLocation?execution=e1s1” target=“_blank”>click here</a> <br/> * If Pickup Point Id value is empty, origin postal-code will sent as requested shipping point where you can deposit your shipments.', 'wf-shipping-canada-post' ),
				'class'			=> 'ph_canadapost_pickup_tab'
			),
			
			// Help & Support

			'help_and_support'  => array(
				'type'			=> 'help_support_section'
			),
		);
	}

	public function calculate_shipping( $package=array() ) {

		if ( empty($package) ) {
			return;
		}

		$this->calculate_canadapost_shipping_rates($package);

		// Add rates
		if ( !empty($this->found_rates) ) {

			// For Rate calculation on Order page
			if ( $this->offer_rates == 'all' ) {

				uasort( $this->found_rates, array( $this, 'wf_sort_rates' ) );

				foreach ( $this->found_rates as $key => $rate ) {
					$rate['cost'] = wf_convert_rate($rate['cost'],$this->conversion_rate);
					$this->add_rate( $rate );
				}

			} else {

				$cheapest_rate = '';

				foreach ( $this->found_rates as $key => $rate ) {
					if ( ! $cheapest_rate || $cheapest_rate['cost'] > $rate['cost'] )
						$cheapest_rate = $rate;
				}

				$cheapest_rate['label'] = $this->title;
				$cheapest_rate['cost'] = wf_convert_rate($cheapest_rate['cost'],$this->conversion_rate);
				$this->add_rate( $cheapest_rate );

			}
		} elseif ( $this->fallback ) {
			$this->add_rate( array(
				'id' 	=> $this->id . '_fallback',
				'label' => $this->title,
				'cost' 	=> $this->fallback,
				'sort'  => 0
			) );
			$this->wf_debug( __('Canada Post: Using Fallback setting.', 'wf-shipping-canada-post') );
		}
	}

	/**
	 * Calculate Shipping Cost for Canada Post for Woocommerce package.
	 * @param array $package Package.
	 * @return array $rates Array of Calculated Rates.
	 */
	public function calculate_canadapost_shipping_rates( $package = array(), $package_requests = array() ){
		global $woocommerce;

		$total_quantity = 0;
		foreach( $package['contents'] as $key => $content ) {
			$total_quantity += $content['quantity'];
		}

		$postal_code_countries = array( 'CA', 'US' );

		// Check for Postal Code for US & CA before triggering Calculate Shipping
		if( in_array( $package['destination']['country'], $postal_code_countries) && empty($package['destination']['postcode']) ) {

			return;
		}
		
		// Outside Canada only Signature (SO) and Coverage (COV) options are available
		if( $package['destination']['country'] != 'CA' ) {
			$this->options = array_intersect( $this->options, array( 'SO', 'COV' ) );
		}

		// Deliver to Post Office is available within Canada
		if(  $package['destination']['country'] == 'CA' && ! is_admin() ) {
			if( in_array( 'D2PO', $this->options ) ) {
				$deliver_to_PO_obj = new Ph_Canada_Post_Deliver_To_Post_Office($this->settings);
				$deliver_to_PO_obj->get_nearest_post_office( $package['destination'], $this->production, $this->settings );
			}
		}

		// If customer selects for Deliver to PO option then only send D2PO in rate request
		if( ! isset($package['ph_canada_post_deliver_to_po']) ){
			$d2po_key = array_search( 'D2PO', $this->options );
			if( $d2po_key !== false ) {
				unset($this->options[$d2po_key]);
			}
		}

		$this->rates	  = array();
		$this->found_rates = array();
		$headers		  = $this->wf_get_request_header();
		
		if( empty($package_requests) ) {
			$package_requests = $this->wf_get_package_requests( $package );
		}

		libxml_use_internal_errors( true );

		$this->wf_debug( 'Canada Post is in Development mode or WP DEBUG is on - note, returned services may not match those set in settings. Production mode will not have this problem. To hide these messages, turn off debug mode in the settings.' );

		if ( $package_requests ) {

			foreach ( $package_requests as $key => $package_request ) {

				$request  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
				$request .= '<mailing-scenario xmlns="http://www.canadapost.ca/ws/ship/rate">' . "\n";
				$request .= $package_request;
				$request .= $this->wf_get_request( $package );
				$request .= '</mailing-scenario>' . "\n";
				$request = apply_filters( 'xa_canadapost_rate_request', $request, $package );

					$transient	   = 'cp_quote_' . md5( $request );
					$cached_response = get_transient( $transient );
		
				if ( $cached_response !== false ) {

					$response = $cached_response;

					$this->wf_debug( 'Canada Post CACHED HEADER REQUEST: <pre>' . print_r( $headers , true ) . '</pre>' );
					$this->wf_debug( 'Canada Post CACHED REQUEST: <pre>' . print_r( htmlspecialchars( $request ), true ) . '</pre>' );
					$this->wf_debug( 'Canada Post CACHED RESPONSE: <pre>' . print_r( htmlspecialchars( $response ), true ) . '</pre>' );

					if( $this->wf_debug	) {

						$this->diagnostic_report( '----------------- Canada Post CACHED HEADER REQUEST -----------------' );
						$this->diagnostic_report( print_r($headers,1) );

						if( is_admin() ) {
							$this->diagnostic_report( '----------------- Canada Post CACHED ORDER RATE REQUEST -----------------' );
						} else{
							$this->diagnostic_report( '----------------- Canada Post CACHED RATE REQUEST -----------------' );
						}
						
						$this->diagnostic_report( $request );

						if( is_admin() ) {
							$this->diagnostic_report( '----------------- Canada Post CACHED ORDER RATE RESPONSE -----------------' );
						} else{
							$this->diagnostic_report( '----------------- Canada Post CACHED RATE RESPONSE -----------------' );
						}

						$this->diagnostic_report( $response );
					}

				} else {
					$response = wp_remote_post( $this->endpoint.'/ship/price',
					array(
							'method'		   => 'POST',
							'timeout'		  => 70,
							'sslverify'		=> 0,
							'headers'		  => $headers,
							'body'			 => $request
						)
					);
					
					if ( is_wp_error( $response ) ) {
						$this->wf_debug( 'Canada Post RESPONSE ERROR: <pre>' . print_r( $response , true ) . '</pre>' );
						$response = '';
					}
					// Store result in case the request is made again
					else if ( ! empty( $response['body'] ) ) {
						$response = $response['body'];
						set_transient( $transient, $response, YEAR_IN_SECONDS );
					} else {
						$response = '';
					}

					$this->wf_debug( 'Canada Post HEADER REQUEST: <pre>' . print_r( $headers , true ) . '</pre>' );
					$this->wf_debug( 'Canada Post REQUEST: <pre>' . print_r( htmlspecialchars( $request ), true ) . '</pre>' );
					$this->wf_debug( 'Canada Post RESPONSE: <pre>' . print_r( htmlspecialchars( $response ), true ) . '</pre>' );

					if( $this->wf_debug	) {

						$this->diagnostic_report( '----------------- Canada Post HEADER REQUEST -----------------' );
						$this->diagnostic_report( print_r($headers,1) );
						
						if( is_admin() ) {
							$this->diagnostic_report( '----------------- Canada Post ORDER RATE REQUEST -----------------' );
						} else{
							$this->diagnostic_report( '----------------- Canada Post RATE REQUEST -----------------' );
						}

						$this->diagnostic_report( $request );

						if( is_admin() ) {
							$this->diagnostic_report( '----------------- Canada Post ORDER RATE RESPONSE -----------------' );
						} else{
							$this->diagnostic_report( '----------------- Canada Post RATE RESPONSE -----------------' );
						}

						$this->diagnostic_report( $response );
					}
				}

				if( is_admin() && function_exists('wc_get_logger') ) {

					$log = wc_get_logger();
					$log->debug( '----------------- Canada Post Rate Request -----------------'.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
					$log->debug( $request.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
					$log->debug( '----------------- Canada Post Rate Response -----------------'.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
					$log->debug( $response.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
				}

					$xml = simplexml_load_string( '<root>' . preg_replace('/<\?xml.*\?>/','', $response ) . '</root>' );

					if ( ! $xml ) {
						$this->wf_debug( 'Failed loading XML', 'notice' );
					}

					if ( $xml && $xml->{'price-quotes'} ) {
						$price_quotes = $xml->{'price-quotes'}->children( 'http://www.canadapost.ca/ws/ship/rate' );

						if ( $price_quotes->{'price-quote'} ) {
							foreach ( $price_quotes as $quote ) {

								$rate_code = strval( $quote->{'service-code'} );

								// Skipping INT.SP.AIR and INT.SP.SURF services when total cart quantity is greater than 8
								if( $total_quantity > 8 && in_array( $rate_code, array('INT.SP.AIR','INT.SP.SURF') ) ) {
									continue;
								}
								
								$rate_id   = $this->id . ':' . $rate_code;
								$costType = ( $this->use_cost == 'new_base' ) ? 'base' : ( ( $this->use_cost == 'excl_taxes' ) ? 'due' : $this->use_cost );

								$rate_cost = (float) $quote->{'price-details'}->{$costType};

								// Add any adjustments
								if ( 'base' == $costType && $this->use_cost != 'new_base' ) {
									$adjustments = (array) $quote->{'price-details'}->{'adjustments'};
									
									if ( $adjustments ) {
										foreach ( $adjustments as $adjustment ) {

											if( is_array( $adjustment) ) {

												foreach( $adjustment as $adjustmentItem ) {
													$adjustmentItem = (array) $adjustmentItem;
													if ( ! empty( $adjustmentItem['adjustment-cost'] ) ) {
														$rate_cost += $adjustmentItem['adjustment-cost'];
													}
												}

											} else {

												$adjustment = (array) $adjustment;
												if ( ! empty( $adjustment['adjustment-cost'] ) ) {
													$rate_cost += $adjustment['adjustment-cost'];
												}
											}
										}
									}

								}

								// Deducting tax if rate cost is set as due and exclude tax is enabled
								$taxes = (array) $quote->{'price-details'}->{'taxes'};
								
								if( ( $this->use_cost == 'excl_taxes' ) && !empty( $taxes ) ) {

									foreach( $taxes as $taxAmount ) {
										$rate_cost -= $taxAmount;
									}
								}
								
								if ( ! empty( $this->services[ $rate_code ] ) ) {
									$rate_name = (string) $this->services[ $rate_code ];
								} else {
									$rate_name = (string) $quote->{'service-name'};
								}

								// Custom name for the service
								if ( ! empty( $this->custom_services[ $rate_code ]['name'] ) ) {
									$rate_name = $this->custom_services[ $rate_code ]['name'];
								}
								$est_delivery = '';
								
								// Get time
								if ( $this->show_delivery_time ) {
									$transmit_time = (string) $quote->{'service-standard'}->{'expected-delivery-date'};

									if ( $transmit_time ) {
										if ( $this->delivery_time_delay ) {
											$est_delivery =  sprintf( __( '%s - %s ', 'wf-shipping-canada-post' ), date_i18n($this->wp_date_format,strtotime($transmit_time)), date_i18n($this->wp_date_format,strtotime("+$this->delivery_time_delay day",strtotime($transmit_time))));
										} else {
											$est_delivery =  sprintf( __( ' %s', ' %s',  date_i18n($this->wp_date_format,strtotime($transmit_time)), 'wf-shipping-canada-post' ),  date_i18n($this->wp_date_format,strtotime($transmit_time)) );
										}
									}
								}
								
								$this->wf_prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost,$est_delivery );
							}
						}
					} else {
							// No rates
							if($xml && isset($xml->messages->message->description)){
								$this->wf_debug( (string)$xml->messages->message->description, 'notice' );

								$this->diagnostic_report( (string)$xml->messages->message->description );

								if( is_admin() && function_exists('wc_get_logger') ) {

									$log = wc_get_logger();
									$log->debug( '----------------- Canada Post Rate Error -----------------'.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
									$log->debug( (string)$xml->messages->message->description.PHP_EOL.PHP_EOL, array('source' => 'PluginHive-Canada-Post-Order-Rate-Log'));
								}

							}else{
								$this->wf_debug( 'Invalid request. Ensure a valid shipping destination has been chosen on the cart/checkout page.', 'notice' );
								$this->diagnostic_report( 'Invalid request. Ensure a valid shipping destination has been chosen on the cart/checkout page.' );
							}
					}
				}
			}

			// Ensure rates were found for all packages
			if ( $this->found_rates ) {
				foreach ( $this->found_rates as $key => $value ) {
					if ( $value['packages'] < sizeof( $package_requests ) )
						unset( $this->found_rates[ $key ] );
				}
			}

			if ( ! empty( $this->lettermail ) ) {
				if ( in_array( 'standard', $this->lettermail ) ) {
					$lettermail_rate = $this->wf_calculate_lettermail_rate( $package );
					if ( $lettermail_rate )
						$this->found_rates[ $lettermail_rate['id'] ] = $lettermail_rate;

				}
				if ( in_array( 'registered', $this->lettermail ) ) {
					$lettermail_rate = $this->wf_calculate_lettermail_rate( $package, true );
					if ( $lettermail_rate )
						$this->found_rates[ $lettermail_rate['id'] ] = $lettermail_rate;
				}
			}

			if ( !empty( $this->letterpost ) ) {

				if ( in_array( 'usa_standard', $this->letterpost ) && $package['destination']['country'] == 'US' ) {

					$letterpost_rate = $this->ph_calculate_letterpost_rate( $package, false, false );

					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;

				}

				if ( in_array( 'int_standard', $this->letterpost ) && $package['destination']['country'] != 'US' ) {

					$letterpost_rate = $this->ph_calculate_letterpost_rate( $package, true, false );

					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;
				}

				if ( in_array( 'int_registered', $this->letterpost ) && $package['destination']['country'] != 'US' ) {

					$letterpost_rate = $this->ph_calculate_letterpost_rate( $package, true, true );
					
					if ( $letterpost_rate )
						$this->found_rates[ $letterpost_rate['id'] ] = $letterpost_rate;
				}
			}

			return $this->found_rates;
	}

	public function wf_calculate_lettermail_rate( $package, $registered = false ) {
		global $woocommerce;

		$this->wf_debug( 'Calculating Lettermail Rates' );

		if( $this->wf_debug ) {
			$this->diagnostic_report( 'Calculating Lettermail Rates' );
		}

		$lettermail_cost = 0;

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) )
			include_once 'class-wf-packing.php' ;

		$boxpack = new PH_CanadaPost_Boxpack($this->mode);
		
		$domestic = $package['destination']['country'] == 'CA' ? true : false;

		if ( ! $domestic ) {

			$this->diagnostic_report( sprintf( 'Shipping Destination is %s. Aborting Lettermail Rate Calculation', $package['destination']['country'] ) );
			return false;
		}
		

		// Define boxes
		foreach ( $this->lettermail_boxes as $service_code => $box ) {

			$newbox = $boxpack->add_box( $box['length'], $box['width'], $box['height'] );
			$newbox->set_max_weight( $box['weight'] );
			$newbox->set_id( $service_code );
			
			$this->wf_debug( 'Adding box: ' . $service_code . ' - ' . $box['name'] . ' - ' . $box['length'] . 'x' . $box['width'] . 'x' . $box['height'] );
		}

		// Add items
		$max_length 	= 0;
		$max_breadth 	= 0;
		$total_height 	= 0;
		$total_weight 	= 0;
		$total_price  	= 0;

		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product($values['data']);			
			if ( ! $values['data']->needs_shipping() )
				continue;

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $package['contents']);

			if($skip_product) {

				$this->diagnostic_report( sprintf( 'Skipping the Product #%d from Lettermail Rate Calculation', $values['data']->id ) );
				continue;
			}
			
			if ( $values['data']->length && $values['data']->height && $values['data']->width && $values['data']->weight ) {

				$dimensions = array( $values['data']->length, $values['data']->width, $values['data']->height );

				sort($dimensions);

			} else {

				$this->wf_debug( sprintf( __( 'Product #%d is missing dimensions! Using 1x1x1.', 'wf-shipping-canada-post' ), $item_id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is missing dimensions! Using 1x1x1 Lettermail Rate Calculation.', $values['data']->id ) );
			
				$dimensions = array( 1, 1, 1 );
			}

			if($this->lettermail_packing_method == 'per_item'){

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], 'cm' ),
						wc_get_dimension( $dimensions[1], 'cm' ),
						wc_get_dimension( $dimensions[0], 'cm' ),
						wc_get_weight( $values['data']->get_weight(), 'kg' ),
						$values['data']->get_price()
					);
				}
			}
			else {
				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					if( wc_get_dimension( $dimensions[2], 'cm' ) > $max_length ) {
						$max_length = wc_get_dimension( $dimensions[2], 'cm' );

					}

					if( wc_get_dimension( $dimensions[1], 'cm' ) > $max_breadth ) {
						$max_breadth = wc_get_dimension( $dimensions[1], 'cm' );
					}

					$total_height += wc_get_dimension( $dimensions[0], 'cm' );
					$total_weight += wc_get_weight( $values['data']->get_weight(), 'kg' );
					$total_price  += $values['data']->get_price();
				}

			}
		}
		if( $this->lettermail_packing_method == 'combine_items' ) {
			$boxpack->add_item(
				$max_length,
				$max_breadth,
				$total_height,
				$total_weight,
				$total_price
			);
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$flat_packages = $boxpack->get_packages();

		if ( $flat_packages ) {
			foreach ( $flat_packages as $flat_package ) {
				if ( isset( $this->lettermail_boxes[ $flat_package->id ] ) ) {
					
					$this->wf_debug( 'Packed ' . $flat_package->id );

					$this_box = $this->lettermail_boxes[ $flat_package->id ];
					$costs	= $this_box['costs'];

					foreach ( $costs as $weight => $cost ) {
						if ( $flat_package->weight <= $weight ) {
							$lettermail_cost += $cost;
							break;
						}
					}

					if ( isset( $this->options['COV'] ) )
						$lettermail_cost += 1.95 * min( ceil( $this_box['value'] / 100 ), 50 );

					if ( $registered )
						$lettermail_cost += '9.75';

				} else {

					$this->diagnostic_report( 'Lettermail Boxes are not selected for the requested Package. Aborting Lettermail Shipping Rates' );

					return; // no match
				}
			}

			return array(
				'id' 	=> $this->id . ':' . ( $registered ? 'registered_' : '' ) . 'lettermail',
				'label' => __( 'Lettermail&trade;', 'wf-shipping-canada-post' ) . ( $registered ? ' (' . __( 'Registered', 'wf-shipping-canada-post' ) . ')' : '' ),
				'cost' 	=> $lettermail_cost,
				'sort'  => -1
			);
		}
	}

	public function ph_calculate_letterpost_rate( $package, $international = false, $registered = false ) {

		global $woocommerce;

		$this->wf_debug( 'Calculating Letter-Post Rates' );

		if( $this->wf_debug ) {
			$this->diagnostic_report( 'Calculating Letter-Post Rates' );
		}

		$domestic = $package['destination']['country'] == 'CA' ? true : false;

		if( $domestic ) {

			$this->diagnostic_report( sprintf( 'Shipping Destination is %s. Aborting Letter-Post Rate Calculation', $package['destination']['country'] ) );

			return false;
		}

		$letterpost_cost = 0;

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) ) {
			include_once 'class-wf-packing.php' ;
		}
		
		$boxpack 		= new PH_CanadaPost_Boxpack($this->mode);

		// Define boxes
		foreach ( $this->letterpost_boxes as $service_code => $box ) {

			$newbox = $boxpack->add_box( $box['length'], $box['width'], $box['height'] );
			$newbox->set_max_weight( $box['weight'] );
			$newbox->set_id( $service_code );
			
			$this->wf_debug( 'Adding box: ' . $service_code . ' - ' . $box['name'] . ' - ' . $box['length'] . 'x' . $box['width'] . 'x' . $box['height'] );
		}

		// Add items
		$max_length 	= 0;
		$max_breadth 	= 0;
		$total_height 	= 0;
		$total_weight 	= 0;
		$total_price 	= 0;

		foreach ( $package['contents'] as $item_id => $values ) {

			$values['data'] 	= $this->wf_load_product($values['data']);	

			if ( ! $values['data']->needs_shipping() ) {
				continue;
			}

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $package['contents']);

			if($skip_product) {

				$this->diagnostic_report( sprintf( 'Skipping the Product #%d from Letter-Post Rate Calculation', $values['data']->id ) );

				continue;
			}
			
			if ( $values['data']->length && $values['data']->height && $values['data']->width && $values['data']->weight ) {

				$dimensions = array( $values['data']->length, $values['data']->width, $values['data']->height );

				sort($dimensions);

			} else {

				$this->wf_debug( sprintf( __( 'Product #%d is missing dimensions! Using 1x1x1.', 'wf-shipping-canada-post' ), $item_id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is missing dimensions! Using 1x1x1 for Letter-Post Rate Calculation.', $values['data']->id ) );
			
				$dimensions = array( 1, 1, 1 );
			}

			if($this->lettermail_packing_method == 'per_item'){

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], 'cm' ),
						wc_get_dimension( $dimensions[1], 'cm' ),
						wc_get_dimension( $dimensions[0], 'cm' ),
						wc_get_weight( $values['data']->get_weight(), 'kg' ),
						$values['data']->get_price()
					);
				}
			} else {

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					if( wc_get_dimension( $dimensions[2], 'cm' ) > $max_length ) {
						$max_length = wc_get_dimension( $dimensions[2], 'cm' );

					}

					if( wc_get_dimension( $dimensions[1], 'cm' ) > $max_breadth ) {
						$max_breadth = wc_get_dimension( $dimensions[1], 'cm' );
					}

					$total_height += wc_get_dimension( $dimensions[0], 'cm' );
					$total_weight += wc_get_weight( $values['data']->get_weight(), 'kg' );
					$total_price  += $values['data']->get_price();
				}

			}
		}

		if( $this->lettermail_packing_method == 'combine_items' ) {

			$boxpack->add_item(
				$max_length,
				$max_breadth,
				$total_height,
				$total_weight,
				$total_price
			);
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$flat_packages = $boxpack->get_packages();

		if ( $flat_packages ) {

			foreach ( $flat_packages as $flat_package ) {

				if ( isset( $this->letterpost_boxes[ $flat_package->id ] ) ) {
					
					$this->wf_debug( 'Packed ' . $flat_package->id );

					$this_box = $this->letterpost_boxes[ $flat_package->id ];

					if( $international )
					{
						$costs	= $this_box['int_costs'];
					} else {
						$costs	= $this_box['usa_costs'];
					}

					foreach ( $costs as $weight => $cost ) {
						if ( $flat_package->weight <= $weight ) {
							$letterpost_cost += $cost;
							break;
						}
					}

					if ( isset( $this->options['COV'] ) )
						$letterpost_cost += 1.95 * min( ceil( $this_box['value'] / 100 ), 50 );

					if ( $registered )
						$letterpost_cost += '19.50';

				} else {

					$this->diagnostic_report( 'Letter-Post Boxes are not selected for the requested Package. Aborting Letter-Post Shipping Rates' );

					return; // No match
				}
			}

			if( $international ) {

				return array(
					'id' 	=> $this->id . ':int_' . ( $registered ? 'registered_' : '' ) . 'letterpost',
					'label' => __( 'Letter-post - International', 'wf-shipping-canada-post' ) . ( $registered ? ' (' . __( 'Registered', 'wf-shipping-canada-post' ) . ')' : '' ),
					'cost' 	=> $letterpost_cost,
					'sort'  => -1
				);

			} else {

				return array(
					'id' 	=> $this->id . ':usa_letterpost',
					'label' => __( 'Letter-post  - USA', 'wf-shipping-canada-post' ),
					'cost' 	=> $letterpost_cost,
					'sort'  => -1
				);
			}
		}
	}

	private function wf_prepare_rate( $rate_code, $rate_id, $rate_name, $rate_cost,$est_delivery='' ) {

		// Cost adjustment % & Don't apply rate adjustment on back end rates
		if ( ! empty( $this->custom_services[ $rate_code ]['adjustment_percent'] ) && ! isset($_GET['ph_canada_post_generate_packages_rates']) ) {
			$sign = substr( $this->custom_services[ $rate_code ]['adjustment_percent'], 0, 1 );

			if ( $sign == '-' ) {
				$rate_cost = $rate_cost - ( $rate_cost * ( floatval( substr( $this->custom_services[ $rate_code ]['adjustment_percent'], 1 ) ) / 100 ) );
			} else {
				$rate_cost = $rate_cost + ( $rate_cost * ( floatval( $this->custom_services[ $rate_code ]['adjustment_percent'] ) / 100 ) );
			}

			if ( $rate_cost < 0 )
				$rate_cost = 0;
		}

		// Cost adjustment & Don't apply rate adjustment on back end rates
		if ( ! empty( $this->custom_services[ $rate_code ]['adjustment'] ) && ! isset($_GET['ph_canada_post_generate_packages_rates']) ) {
			$sign = substr( $this->custom_services[ $rate_code ]['adjustment'], 0, 1 );

			if ( $sign == '-' ) {
				$rate_cost = $rate_cost - floatval( substr( $this->custom_services[ $rate_code ]['adjustment'], 1 ) );
			} else {
				$rate_cost = $rate_cost + floatval( $this->custom_services[ $rate_code ]['adjustment'] );
			}

			if ( $rate_cost < 0 )
				$rate_cost = 0;
		}

		// Enabled check
		if ( isset( $this->custom_services[ $rate_code ] ) && empty( $this->custom_services[ $rate_code ]['enabled'] ) )
			return;

		// Merging
		if ( isset( $this->found_rates[ $rate_id ] ) ) {
			$rate_cost = $rate_cost + $this->found_rates[ $rate_id ]['cost'];
			$packages  = 1 + $this->found_rates[ $rate_id ]['packages'];
		} else {
			$packages = 1;
		}

		// Sort
		if ( isset( $this->custom_services[ $rate_code ]['order'] ) ) {
			$sort = $this->custom_services[ $rate_code ]['order'];
		} else {
			$sort = 999;
		}

		do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$rate_name, $rate_name );

		$label = apply_filters('wpml_translate_single_string', $rate_name, 'wf-shipping-canada-post', 'shipping-method-title_'.$rate_name );
		
		if( !empty($this->show_est_delivery_in_woocommerce_blocks) && $this->show_est_delivery_in_woocommerce_blocks == 'yes' ){
			$label = apply_filters('ph_canada_post_estimated_delivery_html',$label, $est_delivery);
		}

		$this->found_rates[ $rate_id ] = array(
			'id'	   => $rate_id,
			'label'	=> $label,
			'cost'	 => $rate_cost,
			'sort'	 => $sort,
			'packages' => $packages,
			'meta_data'	=>	array(
				'phive_shipping_method'	=>	array(
					'id'	=>	$rate_id,
					'est_delivery'=> $est_delivery,
				),
				__( 'Est. Delivery', 'wf-shipping-canada-post' ) => $est_delivery,
			)
		);
	}

	/**
	 * Add Estimated Delivery to Canada Post Rates.
	 */
	public function ph_add_est_delivery_time( $label, $method ) {
		//Older versoin of WC is not supporting get_meta_data() on method.
		if( !is_object($method) || !method_exists($method,'get_meta_data') )	return $label;
		// Return if Shipping Method is not canada post
		$shipping_method_id = $method->get_method_id();
		if( $shipping_method_id != 'wf_shipping_canada_post' )	return $label;
		
		$shipping_method_meta_data = $method->get_meta_data();
		if( ! empty($shipping_method_meta_data['phive_shipping_method']['est_delivery']) && strpos( $label, __('Est delivery: ', 'wf-shipping-canada-post') ) == false ){
			
			$label_est = 'Est delivery: ';
			do_action( 'wpml_register_single_string', 'wf-shipping-canada-post', 'shipping-method-title_'.$label_est, $label_est );
			$label_est = apply_filters('wpml_translate_single_string', $label_est, 'wf-shipping-canada-post', 'shipping-method-title_'.$label_est );

			$label .= "<br /><small>".__($label_est, 'wf-shipping-canada-post'). $shipping_method_meta_data['phive_shipping_method']['est_delivery'].'</small>';
		}
		
		return $label;
	}
	public function wf_sort_rates( $a, $b ) {
		if ( $a['sort'] == $b['sort'] ) return 0;
		return ( $a['sort'] < $b['sort'] ) ? -1 : 1;
	}

	private function wf_get_request_header() {
	   $header = array(
			'Accept'		  => 'application/vnd.cpc.ship.rate+xml',
			'Content-Type'	=> 'application/vnd.cpc.ship.rate+xml',
			'Authorization'   => 'Basic ' . base64_encode( $this->username . ':' . $this->password ),
			'Accept-language' => 'en-CA'
		);
		
		if( ! empty(wf_canada_post_woocommerce_shipping_setup::$automated_registration) ) $header['platform-id'] = PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;		// Platform Id is not required for manual entered credentials
		return $header;
	}

	private function wf_get_request( $package ) {

		$request  = '	<origin-postal-code>' . apply_filters( 'wc_shipping_canada_post_origin', str_replace( ' ', '', strtoupper( $this->origin ) ), $package, $this ) . '</origin-postal-code>' . "\n";

		if ( $this->quote_type == 'counter' ) {
			$request .= '	<quote-type>' . $this->quote_type . '</quote-type>' . "\n";
		} else {
		$request .= '	<customer-number>' . $this->customer_number . '</customer-number>' . "\n";

		if ( $this->contract_id ) {
				$request .= '	<contract-id>' . $this->contract_id . '</contract-id>' . "\n";
			}
		}

		$request .= '	<destination>' . "\n";

		// The destination
		switch ( $package['destination']['country'] ) {
			case "CA" :
				$request .= '		<domestic>' . "\n";
				$request .= '			<postal-code>' . str_replace( ' ', '', strtoupper( $package['destination']['postcode'] ) ) . '</postal-code>' . "\n";
				$request .= '		</domestic>' . "\n";
			break;
			case "US" :
				$request .= '		<united-states>' . "\n";
				$request .= '			<zip-code>' . str_replace( ' ', '', strtoupper( $package['destination']['postcode'] ) ) . '</zip-code>' . "\n";
				$request .= '		</united-states>' . "\n";
			break;
			default :
				$request .= '		<international>' . "\n";
				$request .= '			<country-code>' . $package['destination']['country'] . '</country-code>' . "\n";
				$request .= '		</international>' . "\n";
			break;
		}

		$request .= '	</destination>' . "\n";
		// End destination

		return $request;
	}

	private function wf_get_package_requests( $package ) {
		// Choose selected packing
	switch ( $this->packing_method ) {
		case 'weight' :
			$requests = $this->wf_weight_only_shipping( $package );
		break;
		case 'box_packing' :
			$requests = $this->wf_box_shipping( $package );
		break;
		case 'per_item' :
		default :
			$requests = $this->wf_per_item_shipping( $package );
		break;
	}
	return $requests;
	}

	private function wf_per_item_shipping( $package ) {
		global $woocommerce;

		$requests = array();
		$destinationCountry = ( isset( $package['destination'] ) && isset( $package['destination']['country'] ) && !empty( $package['destination']['country'] ) ) ? $package['destination']['country'] : '';

	// Get weight of order
	foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product($values['data']);

        // To support shipping modular products addon
		$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

		foreach( $additional_products as $values ) {
		if ( ! $values['data']->needs_shipping() ) {
			$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

			$this->diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Rate Calculation', $values['data']->id ) );

			continue;
		}

		$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $package['contents']);

		if($skip_product)
		{
			$this->wf_debug( sprintf( __( 'Product #%d is Skipped', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

			$this->diagnostic_report( sprintf( 'Product #%d is skipped. Skipping from Rate Calculation', $values['data']->id ) );

			continue;
		}

		if ( ! $values['data']->get_weight() ) {
			$this->wf_debug( sprintf( __( 'Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

			$this->diagnostic_report( sprintf( 'Product #%d is missing weight.Aborting Rate Calculation', $values['data']->id ) );

			return;
		}

		$parcel  = '	<parcel-characteristics>' . "\n";
		$item_weight = round( wc_get_weight( $values['data']->get_weight(), 'kg' ), self::ROUND_PROD_WEIGHT_DECIMAL_POINT );

		//set weight to minimum kg became it became 0 post round
		if($item_weight == 0){
			$item_weight = 0.001;
		}
		
			$parcel .= '		<weight>' . $item_weight . '</weight>' . "\n";

			if ( $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				sort( $dimensions );

				$parcel .= '		<dimensions>' . "\n";
				$parcel .= '			<height>' . round( wc_get_dimension( $dimensions[0], 'cm' ), 1 ) . '</height>' . "\n";
				$parcel .= '			<width>' . round( wc_get_dimension( $dimensions[1], 'cm' ), 1 ) . '</width>' . "\n";
				$parcel .= '			<length>' . round( wc_get_dimension( $dimensions[2], 'cm' ), 1 ) . '</length>' . "\n";
				$parcel .= '		</dimensions>' . "\n";
			}

			$parcel .= '	</parcel-characteristics>' . "\n";

			// Package options
			$per_item_price =$values['data']->get_price();

			$age_proof = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
			if( ! empty($age_proof) && ! in_array( $age_proof, $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}
			
			$parcel .= $this->get_additional_options_request( $per_item_price, null, array(), $destinationCountry );
			if( ! empty($this->options['age_proof']) ) {
				unset($this->options['age_proof']);
			}

			for ( $i = 0; $i < $values['quantity']; $i ++ )
				$requests[] = $parcel;
		}
	}

		return $requests;
	}

	/**
	 * Get meta key .
	 * @param $item obj WC_Product or WC_Order object.
	 * @param $key string Meta key to retreive.
	 * @param $single boolean True to retreive single value or false to retreive array of values.
	 * @return mixed Single meta key values array of meta key values.
	 */
	private function xa_get_meta_key( $item, $key, $single = false ) {
		return get_post_meta( $item->get_id(), $key, $single );
	}
	
	private function wf_weight_only_shipping( $package ) {

		global $woocommerce;
		$destinationCountry = ( isset( $package['destination'] ) && isset( $package['destination']['country'] ) && !empty( $package['destination']['country'] ) ) ? $package['destination']['country'] : '';

		// Return if Package maimum weight set to zero in settings
		if( empty($this->max_weight) ) {

			$this->wf_debug( sprintf( __( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.', 'wf-shipping-canada-post' ) ), 'notice' );

			$this->diagnostic_report( 'Canada Post Error : Package maximum weight set to 0, It must be greater than 0.' );
			return;
		}

		if( ! class_exists( 'Ph_CanadaPost_WeightPack' ) ) {
			include_once 'weight_pack/class-wf-weight-packing.php';
		}

		$pre_packed_contents 	= array();
		$requests 				= array();
		$weight   				= 0;
		$value					= 0;
		$age_proof 				= array();
		
		$weight_pack 	= new Ph_CanadaPost_WeightPack($this->weight_packing_process);
		$weight_pack->set_max_weight($this->max_weight);

		// Get weight of order
		foreach ( $package['contents'] as $item_id => $values ) {

			$values['data'] = $this->wf_load_product($values['data']);

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {

			if ( ! $values['data']->needs_shipping() ) {

				$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is virtual.Skipping from Rate Calculation', $values['data']->id ) );

				continue;
			}

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $package['contents']);

			if($skip_product) {

				$this->wf_debug( sprintf( __( 'Product #%d is Skipped', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is Skipped.Skipping from Rate Calculation', $values['data']->id ) );

				continue;
			}

			if ( ! $values['data']->get_weight() ) {

				$this->wf_debug( sprintf( __( 'Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is missing weight.Aborting Rate Calculation', $values['data']->id ) );

				return;
			}

			$pre_packed = get_post_meta($values['data']->id , '_wf_pre_packed_product_var', 1);

			if( empty( $pre_packed ) || $pre_packed == 'no' ) {
				$parent_product_id = wp_get_post_parent_id($values['data']->id);
				$pre_packed = get_post_meta( !empty( $parent_product_id ) ? $parent_product_id : $values['data']->id , '_wf_pre_packed_product', 1 );
			}

			$pre_packed = apply_filters( 'ph_canada_post_is_pre_packed', $pre_packed, $values );

			if( !empty( $pre_packed ) && $pre_packed == 'yes' ) { 

				$pre_packed_contents[] = $values;

				$this->wf_debug( sprintf( __( 'Pre Packed product. Skipping the product '.$values['data']->id, 'wf-shipping-canada-post' ), $values['data']->id ) );

				$this->diagnostic_report( 'Pre Packed product. Skipping the product #'.$values['data']->id );
				
				continue;
			}

			// Convert to KG
			$weight 	= wc_get_weight( $values['data']->get_weight(), 'kg' );

			$weight_pack->add_item( $weight, $values['data'], $values['quantity'] );

			// $weight += wc_get_weight( $values['data']->get_weight(), 'kg' ) * $values['quantity'];

			$value  += $values['data']->get_price() * $values['quantity'];
			$age_proof[] = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
		    }
		}

		$age_proof = $this->xa_get_max_value( $age_proof, 'age_of_proof' );

		// Age of proof
		if( ! empty($age_proof) && ! in_array( $age_proof , $this->options) ) {
			$this->options['age_proof'] = $age_proof;
		}

		// Package options
		$options_request 	 = '';
		$options_request 	.= $this->get_additional_options_request( $value, null, array(), $destinationCountry );

		if( !empty($this->options['age_proof']) ) {
			unset($this->options['age_proof']);
		}

		$pack		=	$weight_pack->pack_items();
		$errors		=	$pack->get_errors();

		if( !empty($errors) ) {
			//do nothing
			return;
		} else {

			$boxes			=	$pack->get_packed_boxes();
			$unpacked_items	=	$pack->get_unpacked_items();
			
			$request  				= 	array();
			$current_weight			= 	0;
			
			$packages	=	array_merge( $boxes,	$unpacked_items ); // merge items if unpacked are allowed
			
			foreach($packages as $package){

				$current_weight  = round( $package['weight'], self::ROUND_PROD_WEIGHT_DECIMAL_POINT );

				if( $current_weight == 0 ) {
					$current_weight = 0.001;
				}

				$request 	 =	'	<parcel-characteristics>' . "\n";
				$request 	.=	'		<weight>' . $current_weight . '</weight>' . "\n";
				$request 	.=	'	</parcel-characteristics>' . "\n";

				$request 	.=	$options_request;

				$requests[]  = $request;
			}
		}

		// Add Pre-packed item with the Package
		if( !empty($pre_packed_contents) ) {

			$prepacked_requests 	= $this->wf_add_pre_packed_product( $pre_packed_contents, $destinationCountry );
			if( is_array( $prepacked_requests ) ) {
				$requests 	= array_merge($requests, $prepacked_requests);
			}
		}

		return $requests;
	}

	/**
	 * To get maximum priority data .
	 * @param $array array Array of values
	 * @param $key string To identify against which the maxinmum has to be returned.
	 * @return mixed Maximum of the given array.
	 */
	public function xa_get_max_value( $array, $key='' ) {
		
		switch($key) {
			case 'age_of_proof' : 	$result 		= null;
									$array_to_comp 	= array_flip($this->age_of_proof);
									$array 			= array_unique($array);
									foreach( $array as $value ) {
										if( ! empty($value) && ( empty($result) || ( $array_to_comp[$value] > $array_to_comp[$result] ) ) ) {
											$result = $value;
										}
									}
									return $result;

			default 			:	break;
		}
	}

	private function wf_box_shipping( $package ) {
		global $woocommerce;
		$pre_packed_contents = array();
		$requests = array();
		$destinationCountry	= ( isset( $package['destination'] ) && isset( $package['destination']['country'] ) && !empty( $package['destination']['country'] ) ) ? $package['destination']['country'] : '';


		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) )
			include_once 'class-wf-packing.php' ;

		$boxpack = new PH_CanadaPost_Boxpack($this->mode);

		// Define boxes
		foreach ( $this->boxes as $box ) {

			$newbox = $boxpack->add_box( $box['outer_length'], $box['outer_width'], $box['outer_height'], $box['box_weight'] );

			$newbox->set_inner_dimensions( $box['inner_length'], $box['inner_width'], $box['inner_height'] );

			if ( $box['max_weight'] )
				$newbox->set_max_weight( $box['max_weight'] );

			if ( $box['name'] )
				$newbox->set_id( $box['name'] );
		}


		// Add items
		foreach ( $package['contents'] as $item_id => $values ) {
			$values['data'] = $this->wf_load_product($values['data']);

			// To support shipping modular products addon
			$additional_products = apply_filters('ph_canada_post_alter_products_list', array( $values ) );

			foreach( $additional_products as $values ) {
			if ( ! $values['data']->needs_shipping() ) {
				$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $values['data']->id ) );

				$this->diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Rate Calculation', $values['data']->id ) );

				continue;
			}

			$skip_product = apply_filters('wf_shipping_skip_product',false, $values, $package['contents']);

			if($skip_product)
			{
				$this->wf_debug( sprintf( __( 'Product #%d is Skipped', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is Skipped. Skipping from Rate Calculation', $values['data']->id ) );

				continue;
			}

			$pre_packed = get_post_meta($values['data']->id , '_wf_pre_packed_product_var', 1);

			if( empty( $pre_packed ) || $pre_packed == 'no' ) {
				$parent_product_id = wp_get_post_parent_id($values['data']->id);
				$pre_packed = get_post_meta( !empty( $parent_product_id ) ? $parent_product_id : $values['data']->id , '_wf_pre_packed_product', 1 );
			}

			$pre_packed = apply_filters( 'ph_canada_post_is_pre_packed', $pre_packed, $values );

			if( !empty( $pre_packed ) && $pre_packed == 'yes' ) {
				$pre_packed_contents[] = $values;
				
				$this->wf_debug( sprintf( __( 'Pre Packed product. Skipping the product '.$values['data']->id, 'wf-shipping-canada-post' ), $values['data']->id ) );

				$this->diagnostic_report( 'Pre Packed product. Skipping the product #'.$values['data']->id );

				continue;
			}

			if ( $values['data']->length && $values['data']->height && $values['data']->width && $values['data']->weight ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {
					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], 'cm' ),
						wc_get_dimension( $dimensions[1], 'cm' ),
						wc_get_dimension( $dimensions[0], 'cm' ),
						wc_get_weight( $values['data']->get_weight(), 'kg' ),
						$values['data']->get_price(),
						array(
							'data' => $values['data']
						)
					);
				}

			} else {
				$this->wf_debug( sprintf( __( 'Product # is missing dimensions. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is missing dimensions. Aborting Rate Calculation', $values['data']->id ) );

				return;
			}
		  }
		}

		// Pack it
		$boxpack->pack();

		// Get packages
		$packages = $boxpack->get_packages();

		foreach ( $packages as $package ) {

			$dimensions = array( $package->length, $package->width, $package->height );

			sort( $dimensions );
			$current_weight = round( $package->weight, self::ROUND_PROD_WEIGHT_DECIMAL_POINT );
			if( $current_weight == 0 ) {
				$current_weight = 0.001;
			}
			$request  = '	<parcel-characteristics>' . "\n";
			$request .= '		<weight>' . $current_weight . '</weight>' . "\n";
			$request .= '		<dimensions>' . "\n";
			$request .= '			<height>' . round( $dimensions[0], 1 ) . '</height>' . "\n";
			$request .= '			<width>' . round( $dimensions[1], 1 ) . '</width>' . "\n";
			$request .= '			<length>' . round( $dimensions[2], 1 ) . '</length>' . "\n";
			$request .= '		</dimensions>' . "\n";
			$request .= '	</parcel-characteristics>' . "\n";
			// Package options
			$wf_box_price = $package->value;

			$age_proof = array();

			if( isset($package->packed) && !empty($package->packed) && is_array($package->packed) ) {

				foreach ( $package->packed as $packed ) {

					$wf_product 	= $packed->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->variation_id) ? $wf_product->variation_id : $wf_product->id);
					$age_proof[] 	= $this->xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	// age proof
				}

			}elseif( isset($package->unpacked_product) && !empty($package->unpacked_product) && is_array($package->unpacked_product) ) {

				$this->diagnostic_report( "Unpacked Package" );

				foreach ( $package->unpacked_product as $unpacked ) {

					$this->diagnostic_report( sprintf( 'Package Details - Length: %s ,Width: %s ,Height: %s and Weight: %s', $unpacked->length, $unpacked->width, $unpacked->height, $unpacked->weight ) );

					$wf_product 	= $unpacked->get_meta( 'data' );
					$item 			= ! empty($wf_product->obj) ? $wf_product->obj : wc_get_product( ! empty($wf_product->variation_id) ? $wf_product->variation_id : $wf_product->id);
					$age_proof[] 	= $this->xa_get_meta_key( $item, '_xa_canada_post_age_of_proof', true);	//age proof
				}
			}

			$age_proof = $this->xa_get_max_value( $age_proof, 'age_of_proof' );
			// Age of proof
			if( ! empty($age_proof) && ! in_array( $age_proof , $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}

			$request .= $this->get_additional_options_request( $wf_box_price, null, array(), $destinationCountry );
			if( ! empty($this->options['age_proof']) ) {
				unset($this->options['age_proof']);
			}
			$requests[] = $request;
		}

		//add pre packed item with the package
		if( !empty($pre_packed_contents) ){
			$prepacked_requests = $this->wf_add_pre_packed_product( $pre_packed_contents, $destinationCountry );
			if( is_array( $prepacked_requests ) ) {
				$requests = array_merge($requests, $prepacked_requests);
			}
		}
		return $requests;
	}
	
	/**
	 * Get parent id if it is variable product else get product id
	 * @param object $product wc_product object or wf_product object
	 * @return int Parent product id or product id
	 */
	public function get_parent_product_id( $product ) {
		if( WC()->version > 2.7 ) {
			$parent_id = $product->get_parent_id();
			$product_id = ! empty($parent_id) ? $parent_id : $product->get_id();
		}
		else {
			$product_id = ($product instanceof WC_Product_Variable) ? $product->parent->id : $product->id ;
		}
		return $product_id;
	}

	private function wf_add_pre_packed_product( $pre_packed_contents, $destinationCountry ) {
		$requests = array();
		// Get weight of order
		foreach ( $pre_packed_contents as $item_id => $values ) {

			if ( ! $values['data']->needs_shipping() ) {
				$this->wf_debug( sprintf( __( 'Product #%d is virtual. Skipping.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is virtual. Skipping from Rate Calculation', $values['data']->id ) );

				continue;
			}

			if ( ! $values['data']->get_weight() ) {
				$this->wf_debug( sprintf( __( 'Product #%d is missing weight. Aborting.', 'wf-shipping-canada-post' ), $values['data']->id ), 'notice' );

				$this->diagnostic_report( sprintf( 'Product #%d is missing weight. Aborting Rate Calculation', $values['data']->id ) );

				return;
			}

			$parcel  = '	<parcel-characteristics>' . "\n";
			$item_weight = round( wc_get_weight( $values['data']->get_weight(), 'kg' ), self::ROUND_PROD_WEIGHT_DECIMAL_POINT );
			if($item_weight == 0){
				$item_weight = 0.001;
			}
			$parcel .= '		<weight>' . $item_weight . '</weight>' . "\n";
			
			if ( $this->packing_method != 'weight' && $values['data']->length && $values['data']->height && $values['data']->width ) {

				$dimensions = array( $values['data']->length, $values['data']->height, $values['data']->width );

				sort( $dimensions );

				$parcel .= '		<dimensions>' . "\n";
				$parcel .= '			<height>' . round( wc_get_dimension( $dimensions[0], 'cm' ), 1 ) . '</height>' . "\n";
				$parcel .= '			<width>' . round( wc_get_dimension( $dimensions[1], 'cm' ), 1 ) . '</width>' . "\n";
				$parcel .= '			<length>' . round( wc_get_dimension( $dimensions[2], 'cm' ), 1 ) . '</length>' . "\n";
				$parcel .= '		</dimensions>' . "\n";
			}

			$parcel .= '	</parcel-characteristics>' . "\n";

			// Package options
			$per_item_price =$values['data']->get_price();

			// Get Age proof from product
			$age_proof = $this->xa_get_meta_key( $values['data'], '_xa_canada_post_age_of_proof', true);
			if( ! empty($age_proof) && ! in_array( $age_proof, $this->options) ) {
				$this->options['age_proof'] = $age_proof;
			}
			$parcel .= $this->get_additional_options_request( $per_item_price, null, array(), $destinationCountry );
			if( ! empty($this->options['age_proof']) ) {
				unset($this->options['age_proof']);
			}
			for ( $i = 0; $i < $values['quantity']; $i ++ )
				$requests[] = $parcel;
		}

		return $requests;
	}

	private function wf_load_product( $product ){
		if( !$product ){
			return false;
		}
		if( !class_exists('wf_product') ){
			include_once('class-wf-legacy.php');
		}

		if( WC()->version < '2.7.0' ){
			if( is_object($product) ){
				return $product;
			}elseif( class_exists('WC_Product') ){
				return new WC_Product( $product );
			}
			else return false;
		}else{
			return new wf_product( $product );
		}
	}	
}