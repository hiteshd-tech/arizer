<?php

defined('ABSPATH') || exit;

class PH_Candapost_Box_Migration {

	/**
	 * @var array Plugin Settings
	 */
	private static $settings;

	/**
	 * @var string Box migration meta
	 */
	private const BOX_MIGRATION_META = 'ph_canada_post_box_migration_status';

	/**
	 * @var string Settings meta
	 */
	private const SETTINGS_META = 'woocommerce_wf_shipping_canada_post_settings';

	/**
	 * @var string Store weight Unit
	 */
	private $store_weight_unit;

	/**
	 * @var string Store Dimension Unit
	 */
	private $store_dim_unit;

	/**
	 * @var bool Migration status
	 */
	private static $migration_status;

	/**
	 * PH_Candapost_Box_Migration constructor
	 */
	public function __construct()
	{
		if (empty(self::$settings)) {
			self::$settings = get_option(self::SETTINGS_META);
		}

		$this->store_dim_unit = get_option('woocommerce_dimension_unit');
		$this->store_weight_unit = get_option('woocommerce_weight_unit');

		self::$migration_status = get_option(self::BOX_MIGRATION_META, false);

		if ($this->check_if_migration_required()) {
			$this->migrate_data();
		}
	}

	/**
	 * Check if migration is required
	 *
	 * @return bool
	 */
	private function check_if_migration_required() {
		// Migrate if store units are other than KG or CM
		if (
			($this->store_dim_unit !== 'cm' || $this->store_weight_unit !== 'kg')
			&& !self::$migration_status
		) {
			return true;
		}


		return false;
	}

	/**
	 * Migrate configured data
	 */
	private function migrate_data() {

		$migrate_weight = $this->store_weight_unit !== 'kg';
		$migrate_dim = $this->store_dim_unit !== 'cm';
		$to_migrate = 'all';

		if ($migrate_weight && $migrate_dim) {
			$to_migrate = 'all';
		} elseif ($migrate_weight) {
			$to_migrate = 'weight';
		} elseif ($migrate_dim) {
			$to_migrate = 'dimensions';
		}

		$this->convert_box_data($to_migrate);
		// Migrating max weight for weight based packing.
		$this->migrate_max_weight();

		// Set migration status as true and redirect to same page to remove query param.
		update_option(self::BOX_MIGRATION_META, true);
		wp_redirect(admin_url('/admin.php?page=wc-settings&tab=shipping&section=wf_shipping_canada_post'));
		exit;
	}

	/**
	 * Conver weight and dimensions
	 *
	 * @param string $to_migrate
	 */
	private function convert_box_data($to_migrate) {

		$boxes = self::$settings['boxes'];

		// For new installations boxes will be empty, hence updating as migrated.
		if (empty($boxes)) {
			update_option(self::BOX_MIGRATION_META, true);
			return;
		}

		$converted_boxes = array();

		foreach( $boxes as $key => $box ) {

			$converted_box = $box;

			if (in_array($to_migrate, array('dimensions', 'all'))) {
				
				$converted_box['outer_length'] 	= $this->get_converted_dimension($box['outer_length'], $this->store_dim_unit);
				$converted_box['outer_width'] 	= $this->get_converted_dimension($box['outer_width'], $this->store_dim_unit);
				$converted_box['outer_height'] 	= $this->get_converted_dimension($box['outer_height'], $this->store_dim_unit);
				$converted_box['inner_length'] 	= $this->get_converted_dimension($box['inner_length'], $this->store_dim_unit);
				$converted_box['inner_width'] 	= $this->get_converted_dimension($box['inner_width'], $this->store_dim_unit);
				$converted_box['inner_height'] 	= $this->get_converted_dimension($box['inner_height'], $this->store_dim_unit);
			}

			if (in_array($to_migrate, array('weight', 'all'))) {
				
					$converted_box['box_weight'] = $this->get_converted_weight($box['box_weight'], $this->store_weight_unit);
					$converted_box['max_weight'] = $this->get_converted_weight($box['max_weight'], $this->store_weight_unit);
			}

			$converted_boxes[$key] = $converted_box;
		}

		self::$settings['boxes'] = $converted_boxes;

		// Updating box data
		update_option(self::SETTINGS_META, self::$settings);
	}

	/**
	 * Convert max weight for weight based packing
	 */
	private function migrate_max_weight() {
		self::$settings['max_weight'] = $this->get_converted_weight(self::$settings['max_weight'], $this->store_weight_unit);
		update_option(self::SETTINGS_META, self::$settings);
	}

	/**
	 * Convert and round the given dimension
	 *
	 * @param double $value
	 * @param string $to_unit
	 * @param string $from_unit
	 * @return double
	 */
	private function get_converted_dimension($value, $to_unit, $from_unit = 'cm') {
		return round(wc_get_dimension($value, $to_unit, $from_unit), 2);
	}

	/**
	 * Convert and round the given weight
	 *
	 * @param double $value
	 * @param string $to_unit
	 * @param string $from_unit
	 * @return double
	 */
	private function get_converted_weight($value, $to_unit, $from_unit = 'kg') {
		return round((wc_get_weight($value, $to_unit, $from_unit)),2);
	}
}