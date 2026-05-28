<?php
/**
 * Lettermail Rates for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class PH_WC_CP_Lettermail_Rate
 *
 * Generates Lettermail Rates for Canada Post Shipping.
 */
class PH_WC_CP_Lettermail_Rate {

	/**
	 * General variables.
	 *
	 * @var array
	 */
	public $id, $settings, $instance_id, $shipping_method_instance_id;
	
	/**
	 * Constructor method for PH_WC_CP_Lettermail_Rate Class.
	 */
	public function __construct( $settings, $instance_id = '', $shipping_method_instance_id = false ) {

		$this->settings     			   = $settings;
		$this->instance_id  			   = $instance_id;
		$this->id 						   = !empty( $instance_id ) ? PH_WC_CP_SHIPPING_ZONE : WF_CANADAPOST_ID;
		$this->shipping_method_instance_id = $shipping_method_instance_id;
	}

	/**
	 * Calculate Lettermail shipping rate for Canada Post.
	 *
	 * @param array $package Array of package contents and destination information.
	 * @param bool $registered Whether the shipment is registered mail (default false).
	 * 
	 * @return array|void Array containing shipping rate details or void if calculation fails.
	 */
	public function ph_calculate_lettermail_rate( $package, $registered = false ) {

		global $woocommerce;

		PH_WC_CP_Common::ph_add_notice( __( 'Canada Post - Calculating Lettermail Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'], $this->settings['silent_debug'] );
		PH_WC_CP_Common::ph_add_debug_log( __( 'Calculating Lettermail Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'] );

		$lettermail_cost = 0;

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) ) {
			include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/package-handler/box-pack/class-ph-wc-cp-volume-packing.php';
		}

		$boxpack = new PH_CanadaPost_Boxpack( $this->settings['packing_algorithm'] );
		
		$domestic = 'CA' === $package['destination']['country'] ? true : false;

		if ( ! $domestic ) {

			PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Shipping Destination is %s. Aborting Lettermail Rate Calculation.', 'wf-shipping-canada-post' ), $package['destination']['country'] ), $this->settings['debug'] );
			return false;
		}
		
		// Define boxes
		foreach ( PH_WC_CP_Constants::LETTER_MAIL_BOXES as $service_code => $box ) {

			$newbox = $boxpack->add_box( $box['length'], $box['width'], $box['height'] );
			$newbox->set_max_weight( $box['weight'] );
			$newbox->set_id( $service_code );
		
			PH_WC_CP_Common::ph_add_notice( sprintf( __('Canada Post - Adding box: %s - %s - %sx%sx%s', 'wf-shipping-canada-post'), $service_code, $box['name'], $box['length'], $box['width'], $box['height'] ), $this->settings['debug'], $this->settings['silent_debug'] );
			PH_WC_CP_Common::ph_add_debug_log( sprintf( __('Canada Post - Adding box: %s - %s - %sx%sx%s', 'wf-shipping-canada-post'), $service_code, $box['name'], $box['length'], $box['width'], $box['height'] ), $this->settings['debug'] );
		}

		// Add items
		$max_length 	= 0;
		$max_breadth 	= 0;
		$total_height 	= 0;
		$total_weight 	= 0;
		$total_price  	= 0;

		foreach ( $package['contents'] as $item_id => $values ) {

			// Validating products before packaging.
			$product_validation = PH_WC_CP_Common_Utils::ph_validate_for_letter_mail_and_post( $values, $this->settings, $package );
			
			if ( false === $product_validation ) {
				continue;
			}
			// When product weight is missing.
			elseif( 'abort' === $product_validation ) {
				return;
			}

			if ( $values['data']->get_length() && $values['data']->get_height() && $values['data']->get_width() && $values['data']->get_weight() ) {

				$dimensions = array( $values['data']->get_length(), $values['data']->get_width(), $values['data']->get_height() );

				sort($dimensions);

			} else {

				PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is missing dimensions! Using 1x1x1.', 'wf-shipping-canada-post' ), $item_id ), $this->settings['debug'], $this->settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is missing dimensions! Using 1x1x1 Lettermail Rate Calculation.', 'wf-shipping-canada-post' ), $item_id ), $this->settings['debug'] );
			
				$dimensions = array( 1, 1, 1 );
			}

			$weight = $values['data']->get_weight();

			if( 'per_item' === $this->settings['lettermail_packing_method'] ) {

				for ( $i = 0; $i < $values['quantity']; $i ++ ) {

					$boxpack->add_item(
						wc_get_dimension( $dimensions[2], 'cm' ),
						wc_get_dimension( $dimensions[1], 'cm' ),
						wc_get_dimension( $dimensions[0], 'cm' ),
						wc_get_weight( $weight, 'kg' ),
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
					$total_weight += wc_get_weight( $weight, 'kg' );
					$total_price  += $values['data']->get_price();
				}

			}
		}

		if( 'combine_items' === $this->settings['lettermail_packing_method'] ) {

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

				if ( isset( PH_WC_CP_Constants::LETTER_MAIL_BOXES[ $flat_package->id ] ) ) {

					PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Packed: "%s"', 'wf-shipping-canada-post' ), $flat_package->id ), $this->settings['debug'], $this->settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Canada Post - Packed: "%s"', 'wf-shipping-canada-post' ), $flat_package->id ), $this->settings['debug'] );

					$this_box = PH_WC_CP_Constants::LETTER_MAIL_BOXES[ $flat_package->id ];
					$costs	= $this_box['costs'];

					foreach ( $costs as $weight => $cost ) {
						if ( $flat_package->weight <= $weight ) {
							$lettermail_cost += $cost;
							break;
						}
					}

					if ( isset( $this->settings['options']['COV'] ) )
						$lettermail_cost += 1.95 * min( ceil( $this_box['value'] / 100 ), 50 );

					if ( $registered )
						$lettermail_cost += PH_WC_CP_Constants::LETTER_MAIL_REGISTERED_MAIL_PRICE;

					// Apply lettermail cost adjustments
					$lettermail_cost = $this->ph_add_lettermail_price_adjustment($lettermail_cost, $flat_package->id, $flat_package->weight);
				} else {

					PH_WC_CP_Common::ph_add_debug_log( __( 'Lettermail Boxes are not selected for the requested Package. Aborting Lettermail Shipping Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'] );
					return; // no match
				}
			}

			// If instance_id is not empty then check for shipping_method_instance_id setting under matched zone and add instance_id accordingly.
			if( $this->instance_id && $this->shipping_method_instance_id ) {

				$rate_id = $this->id . ':' . ( $registered ? 'registered_' : '' ) . 'lettermail' . ':' . $this->instance_id;
			} else {

				$rate_id = $this->id . ':' . ( $registered ? 'registered_' : '' ) . 'lettermail';
			}

			return array(
				'id' 	=> $rate_id,
				'label' => __( 'Lettermail&trade;', 'wf-shipping-canada-post' ) . ( $registered ? ' (' . __( 'Registered', 'wf-shipping-canada-post' ) . ')' : '' ),
				'cost' 	=> $lettermail_cost,
				'sort'  => -1
			);
		}
	}

	/**
	 * Adjusts the lettermail cost based on saved settings.
	 *
	 * This function applies both flat amount and percentage adjustments to the base lettermail cost
	 * based on settings for the specified box ID and the weight of the package.
	 *
	 * @param float  $lettermail_cost   The original lettermail cost.
	 * @param int    $box_id            The ID of the lettermail box.
	 * @param float  $package_weight    The weight of the package.
	 * @return float                    The adjusted lettermail cost.
	 */
	public function ph_add_lettermail_price_adjustment($lettermail_cost, $box_id, $package_weight) {

		// Retrieve saved lettermail box adjustments from settings.
		$saved_boxes = isset($this->settings['lettermail_boxes']) ? $this->settings['lettermail_boxes'] : [];

		// Check if adjustments exist for the given box ID.
		if (isset($saved_boxes[$box_id])) {

			// Get the adjustment settings for the specified box ID.
			$adjustments_costs 			= $saved_boxes[$box_id]['adjustment'];
			$adjustments_percent_costs 	= $saved_boxes[$box_id]['adjustment_percent'];

			// Apply adjustments based on package weight.
			foreach ($adjustments_costs as $weight_threshold => $flat_adjustment) {

				if ($package_weight <= $weight_threshold) {

					// Apply flat amount adjustment.
					$lettermail_cost += (float) $flat_adjustment;

					// Apply percentage adjustment if available.
					$percent_adjustment = $adjustments_percent_costs[$weight_threshold] ?? 0;

					$lettermail_cost += ($lettermail_cost * (float) $percent_adjustment / 100);

					break; // Exit loop after applying adjustments for the applicable weight threshold.
				}
			}
		}

		return $lettermail_cost;
	}


}