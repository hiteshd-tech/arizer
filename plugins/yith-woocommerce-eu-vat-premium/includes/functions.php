<?php

if ( ! function_exists( 'yith_ywev_get_view' ) ) {
	/**
	 * Get the view
	 *
	 * @param string $file_name Name of the file to get in views.
	 * @param array  $args      Arguments.
	 */
	function yith_ywev_get_view( $file_name, $args = array() ) {
		$file_path = YITH_YWEV_VIEWS_PATH . $file_name;
		if ( file_exists( $file_path ) ) {
			extract( $args ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract
			include $file_path;
		}
	}
}

if ( ! function_exists( 'yith_ywev_get_view_html' ) ) {
	/**
	 * Get a view HTML
	 *
	 * @param string $view The view.
	 * @param array  $args Arguments.
	 *
	 * @return string
	 * @since 2.0.0
	 */
	function yith_ywev_get_view_html( $view, $args = array() ): string {
		ob_start();

		yith_ywev_get_view( $view, $args );

		return ob_get_clean();
	}
}


if ( ! function_exists( 'yith_ywev_get_oss_orders' ) ) {
	/**
	 * Query to get the orders included in the OSS
	 *
	 * @param string $start_date Start date
	 * @param string  $end_date   End date
	 *
	 * @return array WC_Order
	 */
	function yith_ywev_get_oss_orders( $start_date, $end_date ) {

		$eu_vat_countries = WC()->countries->get_european_union_countries( 'eu_vat' );

		if ( ( $key = array_search( YITH_YWEV()->base_country, $eu_vat_countries ) ) !== false ) {
			unset( $eu_vat_countries[ $key ] );
		}

		/**
		 * APPLY_FILTERS: yith_ywev_get_oss_orders_from_order_status
		 *
		 * Filters the order statuses required to show the OSS orders.
		 *
		 * @param array Array of order statuses.
		 *
		 * @return array
		 *
		 */
		$orders = wc_get_orders(
			array(
				'limit'            => -1,
				'post_status'      => apply_filters( 'yith_ywev_get_oss_orders_from_order_status', array( 'wc-completed' ) ),
				'billing_country' => $eu_vat_countries,
				'date_created'     => $start_date . '...' . $end_date,
				'return'           => 'ids',
			)
		);

		$oss_orders = array();
		$threshold  = 0;

		foreach ( $orders as $order_id ) {

			$order = wc_get_order( $order_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride

			if ( ! is_object( $order ) ){
				continue;
			}

			if ( $order instanceof \Automattic\WooCommerce\Admin\Overrides\OrderRefund || $order instanceof WC_Order_Refund ) {
				continue;
			}

			if ( $order->get_total_tax() == 0 || '' !== $order->get_billing_company() ){
				continue;
			}

			// Only add to the report the orders when the threshold is reached
			$threshold += $order->get_total();

			if ( 'no' === get_option( 'ywev_oss_force', 'no' ) && $threshold < apply_filters( 'yith_ywev_oss_threshold_value', 10000 ) ){
				continue;
			}

			$oss_orders[] = $order_id;

		}

		return $oss_orders;

	}
}

if ( ! function_exists( 'yith_ywev_get_ioss_orders' ) ) {
	/**
	 * Query to get the orders included in the OSS
	 *
	 * @param string $start_dayith_ywev_get_oss_orderste Start date
	 * @param array  $end_date   End date
	 *
	 * @return array WC_Order
	 */
	function yith_ywev_get_ioss_orders( $start_date, $end_date ) {

		//The IOSS is only for countries outside EU
		if ( apply_filters( 'yith_yweu_get_ioss_orders_only_for_non_eu_countries', false ) && YITH_YWEV()->is_eu_country_code( YITH_YWEV()->base_country ) ) {
			return array();
		}

		$eu_vat_countries = WC()->countries->get_european_union_countries( 'eu_vat' );

		/**
		 * APPLY_FILTERS: yith_ywev_get_ioss_orders_from_order_status
		 *
		 * Filters the order statuses required to show the IOSS orders.
		 *
		 * @param array Array of order statuses.
		 *
		 * @return array
		 *
		 */
		$orders = wc_get_orders(
			array(
				'limit'            => -1,
				'post_status'      => apply_filters( 'yith_ywev_get_ioss_orders_from_order_status', array( 'wc-completed' ) ),
				'shipping_country' => $eu_vat_countries,
				'date_created'     => $start_date . '...' . $end_date,
				'return'           => 'ids',
			)
		);

		return $orders;

	}
}

if ( ! function_exists( 'ywev_get_tax_location' ) ) {
	/**
	 * Get tax location for this order.
	 *
	 * @param array $args array Override the location.
	 *
	 * @return array
	 * @since 3.2.0
	 */
	function ywev_get_tax_location( $order, $args = array() ) {
		$tax_based_on = get_option( 'woocommerce_tax_based_on' );

		if ( 'shipping' === $tax_based_on && ! $order->get_shipping_country() ) {
			$tax_based_on = 'billing';
		}

		$args = wp_parse_args(
			$args,
			array(
				'country' => 'billing' === $tax_based_on ? $order->get_billing_country() : $order->get_shipping_country(),
			)
		);

		// Default to base.
		if ( 'base' === $tax_based_on || empty( $args['country'] ) ) {
			$args['country'] = WC()->countries->get_base_country();
		}

		return $args;
	}
}

if ( ! function_exists( 'yith_ywev_filter_options' ) ) {
	/**
	 * Filter options based on active modules and versions.
	 *
	 * @param array $options The options to filter.
	 * @param array $args    Arguments.
	 *
	 * @return array
	 * @since 4.0.0
	 */
	function yith_ywev_filter_options( array $options, array $args = array() ): array {
		$defaults = array(
			'sort'             => false,
			'default_priority' => '',
		);
		$args     = wp_parse_args( $args, $defaults );

		$sort             = $args['sort'];
		$default_priority = $args['default_priority'];
		$should_sort      = ! ! $sort;

		$module_key      = 'yith-ywev-module';
		$version_key     = 'yith-ywev-version';
		$min_version_key = 'yith-ywev-min-version';
		$priority_key    = is_string( $sort ) ? $sort : 'yith-ywev-priority';

		if ( $should_sort ) {
			yith_ywev_array_sort( $options, $priority_key, $default_priority );
		}

		foreach ( $options as $key => $option ) {
			$required_module      = $option[ $module_key ] ?? false;
			$required_version     = $option[ $version_key ] ?? false;
			$required_min_version = $option[ $min_version_key ] ?? false;
			$available            = true;

			if ( $required_module && ! yith_ywev_is_module_active( $required_module ) ) {
				$available = false;
			}

			if ( ! $available ) {
				unset( $options[ $key ] );
			} else {
				unset( $options[ $key ][ $module_key ] );
				unset( $options[ $key ][ $version_key ] );
				unset( $options[ $key ][ $min_version_key ] );

				if ( $should_sort ) {
					unset( $options[ $key ][ $priority_key ] );
				}
			}
		}

		return $options;
	}
}


if ( ! function_exists( 'yith_ywev_array_sort' ) ) {
	/**
	 * Sort array of arrays.
	 *
	 * @param array      $array            The array.
	 * @param string|int $field            The field used for sorting.
	 * @param string|int $default_priority Default priority.
	 *
	 * @since 4.0.0
	 */
	function yith_ywev_array_sort( array &$array, $field = 'priority', $default_priority = '' ) { // phpcs:ignore Universal.NamingConventions.NoReservedKeywordParameterNames.arrayFound
		uasort(
			$array,
			function ( $a, $b ) use ( $field, $default_priority ) {
				$a_field = $a[ $field ] ?? $default_priority;
				$b_field = $b[ $field ] ?? $default_priority;

				return $a_field <=> $b_field;
			}
		);
	}
}

if ( ! function_exists( 'yith_ywev_is_module_active' ) ) {
	/**
	 * Is this module active?
	 *
	 * @param string $module_key The module key.
	 *
	 * @return bool
	 */
	function yith_ywev_is_module_active( string $module_key ): bool {
		$modules_class = YITH_YWEV_Modules::get_instance();

		return $modules_class->is_module_active( $module_key );
	}
}