<?php

defined('ABSPATH') || exit;

use Automattic\WooCommerce\Utilities\OrderUtil;

class PH_WC_Canada_Post_Storage_Handler
{
    /**
     * @var WC_Order $order
     */
    public $order;

    /**
     * @var int $order_id
     */
    public $order_id = null;

    /**
     * Constructor
     *
     * @param object $order
     */
    public function __construct($order)
    {
        $this->order    = $order;
        $this->order_id = $order->get_id();
    }

    /**
     * Add meta data to order instance
     *
     * @param string $meta_key
     * @param mixed $meta_data
     * @param bool $unique Should this be a unique key?
     */
    public function ph_add_meta_data($meta_key, $meta_data, $unique = false)
    {
        $this->order->add_meta_data($meta_key, $meta_data, $unique);
    }

    /**
     * Add meta data to order instance
     *
     * @param string $meta_key
     * @param mixed $meta_data
     */
    public function ph_update_meta_data($meta_key, $meta_data)
    {
        $this->order->update_meta_data($meta_key, $meta_data);
    }

    /**
     * Delete meta data from within the order instance
     *
     * @param string $meta_key
     */
    public function ph_delete_meta_data($meta_key)
    {
        $this->order->delete_meta_data($meta_key);
    }

    /**
     * Save meta data to the order instance
     */
    public function ph_save_meta_data()
    {
        $this->order->save();
    }

    /**
     * Check if WooCommerce HPOS enabled in the store
     *
     * @return bool Returns true if HPOS is enabled else returns false
     */
    public static function ph_check_if_hpo_enabled()
    {
        return OrderUtil::custom_orders_table_usage_is_enabled();
    }

    /**
     * Update meta data to order and save
     *
     * @param int $order_id
     * @param string $meta_key
     * @param mixed $meta_data
     */
    public static function ph_update_and_save_meta_data($order_id, $meta_key, $meta_data)
    {
        $order = wc_get_order($order_id);
        $order->update_meta_data($meta_key, $meta_data);
        $order->save();
    }

    /**
     * Add meta data to order and save
     *
     * @param int $order_id
     * @param string $meta_key
     * @param mixed $meta_data
     */
    public static function ph_add_and_save_meta_data($order_id, $meta_key, $meta_data, $unique = false)
    {
        $order = wc_get_order($order_id);
        $order->add_meta_data($meta_key, $meta_data, $unique);
        $order->save();
    }

    /**
     * Get Meta Data by Key
     *
     * @param int $order_id Order Id
     * @param string $meta_key Meta Key
     * @param bool $single Return first found meta with key, or all with $key
     * @return mixed
     */
    public static function ph_get_meta_data($order_id, $meta_key, $single = true)
    {
        $order = wc_get_order($order_id);

        // Verify if the order object is a valid instance of WC_Order
        if (!$order instanceof WC_Order) {
            return '';
        }

        $meta_data = $order->get_meta($meta_key, $single);

        return apply_filters(
            'ph_wc_canada_post_order_metadata',
            $meta_data,
            $order_id
        );
    }
}
