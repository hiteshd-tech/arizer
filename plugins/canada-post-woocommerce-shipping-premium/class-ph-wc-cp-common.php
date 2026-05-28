<?php
/**
 * Common file for WooCommerce Canada Post Shipping Plugin with Print Label
 *
 * @package wf-shipping-canada-post
 */

defined( 'ABSPATH' ) || exit;

/**
 * PH_WC_CP_Common Class
 */
class PH_WC_CP_Common {

	/**
	 * The migration status of the box.
	 *
	 * @var bool $is_box_migrated
	 */
	public static $is_box_migrated;

	/**
	 * Check if the box has been migrated.
	 *
	 * @return bool The migration status of the box. Returns `true` if the box
	 *              has been migrated, `false` otherwise.
	 */
	public static function ph_is_box_migrated() {

		if( !self::$is_box_migrated ) {
			self::$is_box_migrated = get_option('ph_canada_post_box_migration_status', false);
		}
		
		return self::$is_box_migrated;
	}

	/**
	 * Convert a rate based on a given conversion rate.
	 *
	 * @param float $actual_rate       The actual rate to be converted.
	 * @param float $conversion_rate   The conversion rate to be used for the conversion. Default is 1.
	 * @param bool  $convert_to_base   Optional. Whether to convert to the base rate or from the base rate. Default is true.
	 *
	 * @return float The converted rate, rounded to the number of decimal places specified in the WooCommerce settings.
	 */
	public static function ph_convert_rate( $actual_rate, $conversion_rate, $convert_to_base = true ) {

        if (empty( $actual_rate )) $actual_rate = 0;

        if (empty( $conversion_rate )) $conversion_rate = 1; //Default conversion rate is 1;

        $conversion_rate = apply_filters('ph_canada_post_currency_conversion_rate', $conversion_rate);   //currency switcher.

        if ($convert_to_base) {
            return round( $actual_rate * $conversion_rate, absint(get_option('woocommerce_price_num_decimals')) );
        } else {
            return round( $actual_rate / $conversion_rate, absint(get_option('woocommerce_price_num_decimals')) );
        }
    }

	/**
	 * Get options array with translated values.
	 *
	 * @param array $options_array The options array to be translated.
	 * @return array The translated options array.
	 */
	public static function ph_get_translated_options( array $options_array ) {
		$options = array();

		foreach ( $options_array as $key => $value ) {
			$options[ $key ] = __( $value, 'wf-shipping-canada-post' ); //phpcs:ignore
		}

		return $options;
	}

	/**
	 * Adds a notice.
	 *
	 * @param string $message The notice message.
	 * @param bool   $debug Optional. Whether to add the notice only in debug mode. Default is false.
	 * @param bool   $silent_debug Optional. Whether to suppress the notice in silent debug mode. Default is false.
	 * @param string $type Optional. The type of notice. Default is 'notice'.
	 * @return void
	 */
	public static function ph_add_notice( $message, $debug = false, $silent_debug = false, $type = 'notice' ) {
		
		if ( $debug && function_exists( 'wc_add_notice' ) && ! $silent_debug ) {
			wc_add_notice( $message, $type );
		}
	}

	/**
	 * Add info to WC-logs.
	 *
	 * @param string $data Debug data.
	 * @param bool   $debug_mode Debug mode flag.
	 */
	public static function ph_add_debug_log( $data, $debug_mode = false ) { // phpcs:ignore
		
		if ( function_exists( 'wc_get_logger' ) && $debug_mode ) {

			$log = wc_get_logger();

			if ($data instanceof WP_Error) {
					
				$data = $data->get_error_message();
			} else if (is_object($data)) {
				
				// JSON encode the object and log it
				$data = json_encode($data);
			}

			$log->debug( ( $data ) . PHP_EOL . PHP_EOL, array( 'source' => PH_CANADA_POST_DEBUG_LOG_FILE_NAME ) );
		}
	}

	/**
	 * Logs a message to the page if debug mode is enabled.
	 *
	 * @param string $message   The message to be logged on the page.
	 * @param bool   $debug_mode Optional. Whether the debug mode is enabled. Default is false.
	 */
	public static function ph_add_log_on_page( $message, $debug_mode = false ) { // phpcs:ignore
        
		if ( $debug_mode ) echo ($message);
    }

	/**
	 * Format XML and convert special characters to HTML entities.
	 *
	 * @param string $xml The XML string to format.
	 * @return string The formatted XML string with special characters converted to HTML entities.
	 */
	public static function ph_format_xml( $xml ) {

		if( empty( $xml )) return;

		$dom = new DOMDocument();
		$dom->preserveWhiteSpace = false;
		$dom->formatOutput = true;

		if ($dom->loadXML( $xml )) {
			return htmlspecialchars( $dom->saveXML() );
		} else {
			return htmlspecialchars( $xml );
		}
	}

}