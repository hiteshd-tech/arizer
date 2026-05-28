<?php
/**
 * Letterpost Rates for WooCommerce Canada Post Shipping Plugin.
 *
 * @package wf-shipping-canada-post
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Class PH_WC_CP_Letterpost_Rate
 *
 * Generates Letterpost Rates for Canada Post Shipping.
 */
class PH_WC_CP_Letterpost_Rate {

	/**
	 * General variables.
	 *
	 * @var array
	 */
	public $id, $settings, $instance_id, $shipping_method_instance_id;

	/**
	 * Constructor method for PH_WC_CP_Letterpost_Rate Class.
	 */
	public function __construct( $settings, $instance_id = '', $shipping_method_instance_id = false ) {

		$this->settings     = $settings;
		$this->instance_id  = $instance_id;
		$this->id 			= !empty( $instance_id ) ? PH_WC_CP_SHIPPING_ZONE : WF_CANADAPOST_ID;
		$this->shipping_method_instance_id = $shipping_method_instance_id;
	}

	/**
	 * Calculate Letter-Post shipping rate for Canada Post.
	 *
	 * @param array $package Array of package contents and destination information.
	 * @param bool $international Whether the shipment is international (default false).
	 * @param bool $registered Whether the shipment is registered mail (default false).
	 * 
	 * @return array|void Array containing shipping rate details or void if calculation fails.
	 */
	public function ph_calculate_letterpost_rate( $package, $international = false, $registered = false ) {

		global $woocommerce;

		PH_WC_CP_Common::ph_add_notice( __( 'Canada Post - Calculating Letter-Post Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'], $this->settings['silent_debug'] );
		PH_WC_CP_Common::ph_add_debug_log( __( 'Calculating Letter-Post Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'] );
		
		$domestic = 'CA' === $package['destination']['country'] ? true : false;

		if( $domestic ) {

			PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Shipping Destination is %s. Aborting Letter-Post Rate Calculation.', 'wf-shipping-canada-post' ), $package['destination']['country'] ), $this->settings['debug'] );
			return false;
		}

		$letterpost_cost = 0;

		if ( ! class_exists( 'PH_CanadaPost_Boxpack' ) ) {
			include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/package-handler/box-pack/class-ph-wc-cp-volume-packing.php';
		}

		$boxpack = new PH_CanadaPost_Boxpack( $this->settings['packing_algorithm'] );

		// Define boxes
		foreach ( PH_WC_CP_Constants::LETTER_POST_BOXES as $service_code => $box ) {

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
		$total_price 	= 0;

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

				PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Product #%d is missing dimensions! Using 1x1x1.', 'wf-shipping-canada-post' ), $item_id ), $settings['debug'], $settings['silent_debug'] );
				PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Product #%d is missing dimensions! Using 1x1x1 Letter-Post Rate Calculation.', 'wf-shipping-canada-post' ), $item_id ), $settings['debug'] );
			
				$dimensions = array( 1, 1, 1 );
			}

			$weight = $values['data']->get_weight();

			if( 'per_item' === $this->settings['lettermail_packing_method'] ){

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

				if ( isset( PH_WC_CP_Constants::LETTER_POST_BOXES[ $flat_package->id ] ) ) {

					PH_WC_CP_Common::ph_add_notice( sprintf( __( 'Canada Post - Packed: "%s"', 'wf-shipping-canada-post' ), $flat_package->id ), $this->settings['debug'], $this->settings['silent_debug'] );
					PH_WC_CP_Common::ph_add_debug_log( sprintf( __( 'Canada Post - Packed: "%s"', 'wf-shipping-canada-post' ), $flat_package->id ), $this->settings['debug'] );

					$this_box = PH_WC_CP_Constants::LETTER_POST_BOXES[ $flat_package->id ];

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

					if ( isset( $this->settings['options']['COV'] ) )
						$letterpost_cost += 1.95 * min( ceil( $this_box['value'] / 100 ), 50 );

					if ( $registered )
						$letterpost_cost += PH_WC_CP_Constants::LETTER_POST_REGISTERED_MAIL_PRICE;

					// Apply letterpost cost adjustments
					$letterpost_cost = $this->ph_add_letterpost_price_adjustment($letterpost_cost, $flat_package->id, $flat_package->weight, $international);
				} else {

					PH_WC_CP_Common::ph_add_debug_log( __( 'Letter-Post Boxes are not selected for the requested Package. Aborting Letter-Post Shipping Rates.', 'wf-shipping-canada-post' ), $this->settings['debug'] );
					return; // No match
				}
			}

			// If instance_id is not empty then check for shipping_method_instance_id setting under matched zone and add instance_id accordingly.
			if( $this->instance_id && $this->shipping_method_instance_id ) {

				$int_rate_id = $this->id . ':int_' . ( $registered ? 'registered_' : '' ) . 'letterpost' . ':' . $this->instance_id;
				$dom_rate_id = $this->id . ':usa_letterpost' . ':' . $this->instance_id;
			} else {
				
				$int_rate_id = $this->id . ':int_' . ( $registered ? 'registered_' : '' ) . 'letterpost';
				$dom_rate_id = $this->id . ':usa_letterpost';
			}

			if( $international ) {

				return array(
					'id' 	=> $int_rate_id,
					'label' => __( 'Letter-post - International', 'wf-shipping-canada-post' ) . ( $registered ? ' (' . __( 'Registered', 'wf-shipping-canada-post' ) . ')' : '' ),
					'cost' 	=> $letterpost_cost,
					'sort'  => -1
				);

			} else {

				return array(
					'id' 	=> $dom_rate_id,
					'label' => __( 'Letter-post  - USA', 'wf-shipping-canada-post' ),
					'cost' 	=> $letterpost_cost,
					'sort'  => -1
				);
			}
		}
	}

	/**
	 * Adjusts the letterpost cost based on saved settings for either international or domestic shipments.
	 *
	 * This function applies both flat amount and percentage adjustments to the base letterpost cost
	 * depending on whether the shipment is international or domestic and based on settings for the specified box ID.
	 *
	 * @param float  $letterpost_cost   The original letterpost cost.
	 * @param int    $box_id            The ID of the letterpost box.
	 * @param float  $package_weight    The weight of the package.
	 * @param bool   $international     Whether the shipment is international.
	 * @return float                    The adjusted letterpost cost.
	 */
	public function ph_add_letterpost_price_adjustment($letterpost_cost, $box_id, $package_weight, $international) {

		// Retrieve saved letterpost box adjustments from settings.
		$saved_boxes = isset($this->settings['letterpost_boxes']) ? $this->settings['letterpost_boxes'] : [];

		// Determine adjustment settings based on shipment type.
		if ( isset($saved_boxes[$box_id]) ) {
			
			if ( $international ) {
				
				$adjustments_costs 			= $saved_boxes[$box_id]['int_adjustment'];
				$adjustments_percent_costs 	= $saved_boxes[$box_id]['int_adjustment_percent'];
			} else {

				$adjustments_costs 			= $saved_boxes[$box_id]['usa_adjustment'];
				$adjustments_percent_costs 	= $saved_boxes[$box_id]['usa_adjustment_percent'];
			}

			// Apply adjustments
			foreach ($adjustments_costs as $weight_threshold => $flat_adjustment) {

				if ($package_weight <= $weight_threshold) {

					// Apply flat amount adjustment.
					$letterpost_cost += (float) $flat_adjustment;
	
					// Apply percentage adjustment if available.
					$percent_adjustment = $adjustments_percent_costs[$weight_threshold] ?? 0;

					$letterpost_cost += ($letterpost_cost * (float) $percent_adjustment / 100);

					break;
				}
			}
		}

		return $letterpost_cost;
	}
}