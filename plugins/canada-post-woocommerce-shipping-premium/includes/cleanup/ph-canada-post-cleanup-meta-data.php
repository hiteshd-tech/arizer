<?php

if (!defined('ABSPATH')) {
    exit;
}

// Define PH_CANADA_POST_MAX_CLEANUP_ORDER
if (!defined('PH_CANADA_POST_MAX_CLEANUP_ORDER')) {

    define('PH_CANADA_POST_MAX_CLEANUP_ORDER', 100);
}

// Define PH_CANADA_POST_MAX_CLEANUP_HISTORY
if (!defined('PH_CANADA_POST_MAX_CLEANUP_HISTORY')) {

    define('PH_CANADA_POST_MAX_CLEANUP_HISTORY', 10);
}

class PH_Canada_Post_Delete_Old_Meta_Data
{

    public $ph_cleanup_settings;

    /**
     * Constructor
     */
    public function __construct()
    {

        if (isset($_POST['ph_cleanup_cron_type'])) {

            $this->ph_canada_post_save_cleanup_settings();
        }

        // Cron 
        add_action('ph_canada_post_cleanup_older_order_meta', array($this, 'ph_get_and_save_orders_for_delete_meta'), 20);

        add_action('ph_canada_post_cleanup_meta', array($this, 'ph_canada_post_run_cleanup_meta'), 20);

        // Clear history Table
        add_action('wp_ajax_ph_canada_post_clear_history_of_cleanup_table', array($this, 'ph_canada_post_clear_history_of_cleanup_table'));
    }

    /**
     * Save Cleanup Settings
     */
    public function ph_canada_post_save_cleanup_settings()
    {

        $ph_cleanup_cron_type           = isset($_POST['ph_cleanup_cron_type']) ? $_POST['ph_cleanup_cron_type'] : '';
        $ph_cleanup_older_day           = isset($_POST['ph_cleanup_older_day']) && !empty($_POST['ph_cleanup_older_day']) ? $_POST['ph_cleanup_older_day'] : 120;
        $ph_include_processed_orders    = isset($_POST['ph_include_processed_orders']) ? $_POST['ph_include_processed_orders'] : 'initial';
        $ph_enabled_cleanup_cron        = isset($_POST['ph_enabled_cleanup_cron']) ? $_POST['ph_enabled_cleanup_cron'] : 'no';

        $ph_cleanup_meta_settings = array(

            'ph_cleanup_cron_type'          => $ph_cleanup_cron_type,
            'ph_cleanup_older_day'          => $ph_cleanup_older_day,
            'ph_include_processed_orders'   => $ph_include_processed_orders,
            'ph_enabled_cleanup_cron'       => $ph_enabled_cleanup_cron,
        );

        update_option('woocommerce_ph_canada_post_cleanup_meta_settings', $ph_cleanup_meta_settings);

        // Check if cleanup cron is disabled
        if ('yes' != $ph_enabled_cleanup_cron) {

            $timestamp = wp_next_scheduled('ph_canada_post_cleanup_older_order_meta');

            if ($timestamp) {

                wp_unschedule_event($timestamp, 'ph_canada_post_cleanup_older_order_meta'); // Remove scheduled event
            }

            $timestamp = wp_next_scheduled('ph_canada_post_cleanup_meta');

            if ($timestamp) {

                wp_unschedule_event($timestamp, 'ph_canada_post_cleanup_meta'); // Remove scheduled event
            }

            return; // Exit function
        }

        if ($ph_cleanup_cron_type == 'day') {

            $recurrence = 'daily';
        } else if ($ph_cleanup_cron_type == 'week') {

            $recurrence = 'weekly';
        } else {

            $recurrence = 'monthly';
        }

        try {

            $start_time_stamp = strtotime('now');

            $timestamp = wp_next_scheduled('ph_canada_post_cleanup_older_order_meta');

            if ($timestamp) {
                wp_unschedule_event($timestamp, 'ph_canada_post_cleanup_older_order_meta');
            }

            wp_schedule_event($start_time_stamp, $recurrence, 'ph_canada_post_cleanup_older_order_meta');
        } catch (Exception $e) {

            PH_Canada_Post_Settings_Menu::$ph_shedule_event_notice = __('Failed to schedule event. Please try again.', 'wf-shipping-canada-post');
        }
    }

    public function ph_get_and_save_orders_for_delete_meta()
    {

        $ph_cleanup_settings = get_option('woocommerce_ph_canada_post_cleanup_meta_settings', []);

        $ph_cleanup_cron_type           = isset($ph_cleanup_settings['ph_cleanup_cron_type']) ? $ph_cleanup_settings['ph_cleanup_cron_type'] : '';
        $ph_cleanup_older_day           = isset($ph_cleanup_settings['ph_cleanup_older_day']) && !empty($ph_cleanup_settings['ph_cleanup_older_day']) ? $ph_cleanup_settings['ph_cleanup_older_day'] : '';
        $ph_include_processed_orders    = isset($ph_cleanup_settings['ph_include_processed_orders']) ? $ph_cleanup_settings['ph_include_processed_orders'] : 'off';
        $ph_enabled_cleanup_cron        = isset($ph_cleanup_settings['ph_enabled_cleanup_cron']) ? $ph_cleanup_settings['ph_enabled_cleanup_cron'] : 'no';

        if ($ph_cleanup_cron_type == 'day') {

            $cron_for = 1;
        } else if ($ph_cleanup_cron_type == 'week') {

            $cron_for = 7;
        } else {

            $cron_for = 30;
        }

        $from     = $ph_include_processed_orders == 'off' ? date('Y-m-d', strtotime("now -" . ($ph_cleanup_older_day + $cron_for) . " day")) : '';
        $to        = date('Y-m-d', strtotime("now -" . ($ph_cleanup_older_day) . " day"));

        // Load WooCommerce
        if (!function_exists('wc_get_orders')) {
            // Include WooCommerce initialization file
            include_once ABSPATH . 'wp-content/plugins/woocommerce/woocommerce.php';
        }

        $ph_args = array(
            'post_type'      => 'shop_order',
            'posts_per_page' => -1,
            'date_before'    => $to,
            'return'         => 'ids'
        );

        if (!empty($from)) {

            $ph_args['date_after'] = $from;
        }

        $orders = wc_get_orders($ph_args);

        $ph_cleanup_meta_settings = array(

            'ph_cleanup_cron_type'          => $ph_cleanup_cron_type,
            'ph_cleanup_older_day'          => $ph_cleanup_older_day,
            'ph_include_processed_orders'   => $ph_include_processed_orders == 'initial' ? 'off' : $ph_include_processed_orders, // Set the "Include Processed Orders" option to "off" to avoid including orders that have already been processed.
            'ph_enabled_cleanup_cron'       => $ph_enabled_cleanup_cron,
            'ph_from_date'                  => $from,
            'ph_to_date'                    => $to,
            'ph_order_ids'                  => $orders,
            'ph_order_ids_left'             => $orders,
            'ph_order_ids_migrated'         => array(),
            'ph_needed_migrated'            => true,
            'ph_migrated_started'           => !empty($orders) ? true : false,
        );

        update_option('woocommerce_ph_canada_post_cleanup_meta_settings', $ph_cleanup_meta_settings);

        if (!empty($orders)) {

            $this->ph_schedule_cleanup_meta_event();
        }
    }

    /**
     * Schedule Cleanup
     */
    private function ph_schedule_cleanup_meta_event()
    {

        try {

            $start_time_stamp = strtotime("now +5 minutes");
            wp_schedule_single_event($start_time_stamp, 'ph_canada_post_cleanup_meta');
        } catch (Exception $e) {

            PH_Canada_Post_Settings_Menu::$ph_shedule_event_notice = __('Failed to schedule event. Please try again.', 'wf-shipping-canada-post');
        }
    }

    /**
     * Cleanup Details
     */
    public function ph_canada_post_run_cleanup_meta()
    {

        $this->ph_cleanup_settings = get_option('woocommerce_ph_canada_post_cleanup_meta_settings', array());

        if (!empty($this->ph_cleanup_settings['ph_order_ids_left'])) {

            $ph_cleanup_order_ids = $this->ph_canada_post_delete_meta_data();
        }


        if (!empty($ph_cleanup_order_ids)) {

            $this->ph_cleanup_settings['ph_order_ids_migrated'] = array_merge($this->ph_cleanup_settings['ph_order_ids_migrated'], $ph_cleanup_order_ids);
        }

        if (!empty($this->ph_cleanup_settings['ph_order_ids_left'])) {

            $this->ph_schedule_cleanup_meta_event();
        } else {

            $this->ph_cleanup_settings['ph_migrated_started'] = false;
        }

        update_option('woocommerce_ph_canada_post_cleanup_meta_settings', $this->ph_cleanup_settings);
    }

    /**
     * Delete Selected Meta
     */
    public function ph_canada_post_delete_meta_data()
    {

        // Including wf_product class file for backward compatibility for Cleanup Process
        if (!class_exists('wf_product')) {
            include_once PH_WC_CP_PLUGIN_DIR_PATH . 'includes/backward_compatibility/class-wf-legacy.php';
        }

        // Load WooCommerce
        if (!function_exists('wc_get_orders')) {
            // Include WooCommerce initialization file
            include_once ABSPATH . 'wp-content/plugins/woocommerce/woocommerce.php';
        }

        $cleanup_order_ids = array();
        $num_of_cleanup_orders  = 0;
        $order_no_string        = '';

        $ph_max_cleanup_count = PH_CANADA_POST_MAX_CLEANUP_ORDER;

        foreach ($this->ph_cleanup_settings['ph_order_ids_left'] as $key => $order_id) {

            $order = wc_get_order($order_id);

            if ($order instanceof WC_Order && ($order->get_meta('_ph_canada_post_stored_packages', true) || $order->get_meta('wf_woo_canadapost_shipmentId', true))) {

                $wc_storage_handler = new PH_WC_Canada_Post_Storage_Handler($order);

                $shipment_ids = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_shipmentId', true);

                if (!empty($shipment_ids) && is_array($shipment_ids)) {

                    foreach ($shipment_ids as $shipment_id) {

                        $wc_storage_handler->ph_delete_meta_data('ph_canada_post_return_tracking_id_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canadapost_return_shippingLabel_artifact_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipmentId');
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_accept_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_commercial_Label_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_refund_link_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_packageDetails_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_boxid_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canadapost_service_code_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canadapost_packed_products_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_refund_id_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_media_type_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_' . $shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $shipment_id);
                    }
                }

                if (!empty($shipment_ids) && !is_array($shipment_ids)) {

                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipmentId');
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_accept_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_commercial_Label_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_refund_link_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('ph_canada_post_return_tracking_id_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('ph_canadapost_return_shippingLabel_artifact_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_packageDetails_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_boxid_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('ph_canadapost_service_code_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('ph_canadapost_packed_products_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_refund_id_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_media_type_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_' . $shipment_ids);
                    $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $shipment_ids);
                }

                $void_shipments = PH_WC_Canada_Post_Storage_Handler::ph_get_meta_data($order_id, 'wf_woo_canadapost_shipment_void', true);

                if (!empty($void_shipments) && is_array($void_shipments)) {

                    foreach ($void_shipments as $void_shipment_id) {

                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_refund_link_' . $void_shipment_id);

                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_packageDetails_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_boxid_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shippingLabel_accept_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_commercial_Label_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipmentId', $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_void', $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canadapost_service_code_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canada_post_return_tracking_id_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('ph_canadapost_return_shippingLabel_artifact_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_refund_id_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_qr_code_media_type_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_' . $void_shipment_id);
                        $wc_storage_handler->ph_delete_meta_data('_ph_woo_canadapost_shipping_return_qr_code_expiry_' . $void_shipment_id);
                    }
                }

                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_void_errormessage');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_printLabelErrorMessage');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipment_error_msg');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_shipmentStatus');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_trackingPin');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_service_code');

                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_manifestArtifactLink');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_manifestArtifactAccept');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_manifestLink');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_manifestErrorMessage');
                $wc_storage_handler->ph_delete_meta_data('wf_woo_canadapost_transmitErrorMessage');

                $wc_storage_handler->ph_delete_meta_data('_ph_canada_post_stored_packages');

                $wc_storage_handler->ph_save_meta_data();

                $cleanup_order_ids[] = $order_id;

                $order_no_string .= empty($order_no_string) ? $order_id : ', ' . $order_id;

                $num_of_cleanup_orders++;
            }

            unset($this->ph_cleanup_settings['ph_order_ids_left'][$key]);

            if (--$ph_max_cleanup_count < 1) {
                break;
            }
        }

        if (!empty($cleanup_order_ids)) {

            $delete_order_meta_history  = get_option('woocommerce_ph_canada_post_delete_order_meta_history', []);

            $ph_meta_history_key = $this->ph_cleanup_settings['ph_from_date'] . "_to_" . $this->ph_cleanup_settings['ph_to_date'];

            if (isset($delete_order_meta_history[$ph_meta_history_key])) {

                $delete_order_meta_history[$ph_meta_history_key]['ph_cleanup_orders']           = array_merge($delete_order_meta_history[$ph_meta_history_key]['ph_cleanup_orders'], $cleanup_order_ids);
                $delete_order_meta_history[$ph_meta_history_key]['order_no_string']             .= ", " . $order_no_string;
                $delete_order_meta_history[$ph_meta_history_key]['ph_num_of_cleanup_orders']    += $num_of_cleanup_orders;
            } else {

                $delete_order_meta_history[$ph_meta_history_key] = array(
                    'ph_date_of_cleanup'        => date('Y-m-d'),
                    'ph_num_of_cleanup_orders'    => $num_of_cleanup_orders,
                    'ph_to_date'                => $this->ph_cleanup_settings['ph_to_date'],
                    'ph_from_date'                => $this->ph_cleanup_settings['ph_from_date'],
                    'ph_cleanup_orders'            => $cleanup_order_ids,
                    'order_no_string'            => $order_no_string,
                );
            }

            $ph_history_count = count($delete_order_meta_history);

            if ($ph_history_count > 10) {

                foreach ($delete_order_meta_history as $key => $val) {


                    unset($delete_order_meta_history[$key]);

                    if (--$ph_history_count <= 10) {

                        break;
                    }
                }
            }

            update_option('woocommerce_ph_canada_post_delete_order_meta_history', $delete_order_meta_history);
        }

        return $cleanup_order_ids;
    }

    /**
     * Clear Cleanup Details Table
     */
    public function ph_canada_post_clear_history_of_cleanup_table()
    {

        $result        = array(
            'status'    =>    false,
            'message'    => __('<p>Cleanup Meta History Table is empty.No need to delete again</p>', 'wf-shipping-canada-post'),
        );

        $delete_order_meta_history  = get_option('woocommerce_ph_canada_post_delete_order_meta_history', []);

        if (!empty($delete_order_meta_history)) {

            update_option('woocommerce_ph_canada_post_delete_order_meta_history', []);

            $result        = array(
                'status'    =>    true,
                'message'    =>     __('<p><b>Cleanup Meta History Table is deleted.</b></p>', 'wf-shipping-canada-post'),
            );
        }

        echo print_r(json_encode($result), true);

        exit;
    }
}

new PH_Canada_Post_Delete_Old_Meta_Data();
