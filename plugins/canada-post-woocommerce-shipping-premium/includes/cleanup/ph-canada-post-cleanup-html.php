<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery library -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <!-- jQuery UI library -->
    <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
</head>

<?php

$ph_cleanup_settings = get_option('woocommerce_ph_canada_post_cleanup_meta_settings', []);

$ph_cleanup_cron_type         = isset($ph_cleanup_settings['ph_cleanup_cron_type']) ? $ph_cleanup_settings['ph_cleanup_cron_type'] : '';
$ph_cleanup_older_day         = isset($ph_cleanup_settings['ph_cleanup_older_day']) ? $ph_cleanup_settings['ph_cleanup_older_day'] : '';
$ph_include_processed_orders  = isset($ph_cleanup_settings['ph_include_processed_orders']) ? $ph_cleanup_settings['ph_include_processed_orders'] : 'off';
$ph_enabled_cleanup           = (!isset($ph_cleanup_settings['ph_enabled_cleanup_cron']) && !empty($ph_cleanup_settings['ph_cleanup_cron_type'])) || (!empty($ph_cleanup_settings['ph_enabled_cleanup_cron']) && 'yes' == $ph_cleanup_settings['ph_enabled_cleanup_cron']) ? 'yes' : 'no';

?>
<div class="ph_canada_post_cleanup_settings">
    <?php if (!empty(PH_Canada_Post_Settings_Menu::$ph_shedule_event_notice)) { ?>
        <div class="ph-cleanup-event-notice">
            <p style="color:red"><?php echo PH_Canada_Post_Settings_Menu::$ph_shedule_event_notice ?></p>
        </div>
    <?php } ?>
    <h3><?php echo __('Cleanup Canada Post Shipment Details', 'wf-shipping-canada-post'); ?></h3>
    <p><?php echo __('Improve efficiency & performance by clearing outdated data from WooCommerce Orders.', 'wf-shipping-canada-post'); ?></p>
    <div class="ph_cleanup_warning_div">
        <h4 style="font-size:15px"><?php echo __('Please note that this action will permanently erase Canada Post shipping details like', 'wf-shipping-canada-post'); ?></h4>
        <ol>
            <li><?php echo __('Shipping Labels', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Return Labels', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Commercial Invoices', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Tracking Details', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Manifests', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Packages Created', 'wf-shipping-canada-post'); ?></li>
        </ol>

    </div>
    <br>
    <div class="ph_canada_post_old_meta_delete_history_div">
        <h3 class="ph_canada_post_auto_clean"><?php echo __('Cleanup Settings', 'wf-shipping-canada-post'); ?></h3>
        <p><b><?php echo __('Steps to initiate Cleanup', 'wf-shipping-canada-post'); ?></b>
        <ol>
            <li><?php echo __('Pick a date range for clearing Canada Post data (Please note: We recommend avoiding data from the last month)', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Choose the Order Status to filter data for cleanup', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Click the "Cleanup" button to start the process, then click "Proceed"', 'wf-shipping-canada-post'); ?></li>
            <li><?php echo __('Check the Cleanup History table to review the cleared data', 'wf-shipping-canada-post'); ?></li>
        </ol>
        </p>

        <form method="post" id="ph-canada-post-cleanup-settings-form">
            <hr>
            <table class="ph_canada_post_advanced_table">
                <tr>
                    <th><?php _e('Enable Cleanup', 'wf-shipping-canada-post'); ?></th>
                    <td>
                        <input type="checkbox" name="ph_enabled_cleanup_cron" id="ph-canada-post-enabled-cleanup-cron" value="yes" <?php checked($ph_enabled_cleanup, 'yes'); ?>>
                        <label><?php _e('Check this to enabled the cleanup.', 'wf-shipping-canada-post'); ?></label>
                    </td>
                </tr>
                <tr>
                    <th><?php echo __('Cleanup Period', 'wf-shipping-canada-post'); ?></th>
                    <td>
                        <select name="ph_cleanup_cron_type" class="ph-canada-post-cleanup-settings" id="ph_cleanup_cron_type" style="width: 100%" class="select2 ph-cleanup-select">
                            <option value="day" <?php echo $ph_cleanup_cron_type == 'day' ? 'selected' : ''  ?>><?php echo __('Every Day', 'wf-shipping-canada-post') ?></option>
                            <option value="week" <?php echo $ph_cleanup_cron_type == 'week' ? 'selected' : ''  ?>><?php echo __('Every Week', 'wf-shipping-canada-post') ?></option>
                            <option value="month" <?php echo $ph_cleanup_cron_type == 'month' ? 'selected' : ''  ?>><?php echo __('Every Month', 'wf-shipping-canada-post') ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><?php echo __('Order Meta Data Deletion Age (Days)', 'wf-shipping-canada-post'); ?></th>
                    <td>
                        <input style="width: 100%" type="number" class="ph-canada-post-cleanup-settings" name="ph_cleanup_older_day" id="ph_cleanup_older_day" placeholder="Default 120" value="<?php echo $ph_cleanup_older_day ?>" min="90">
                        <br><small><?php echo __('Default Value: 120 days (if no value is selected) <br>Minimum Value: 90 days (orders older than 90 days will be deleted)', 'wf-shipping-canada-post'); ?></small>
                    </td>
                </tr>
                <?php if (!empty($ph_cleanup_settings)) { ?>
                    <tr>
                        <th><?php echo __('Include Processed Orders', 'wf-shipping-canada-post'); ?></th>
                        <td>
                            <input type="checkbox" class="ph-canada-post-cleanup-settings" name="ph_include_processed_orders" id="ph_include_processed_orders" <?php echo $ph_include_processed_orders == 'on' ? 'checked' : ''; ?>>
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <br>
            <input type="submit" name="ph_canada_post_cleanup_save" id="ph_canada_post_cleanup_save" class="button button-primary" value="<?php echo __('Save', 'wf-shipping-canada-post'); ?>">
        </form>
    </div>
    <br>
    <?php if (!empty($ph_cleanup_settings)) { ?>
        <div class="ph_cleanup_status">
        <?php if (isset($ph_cleanup_settings['ph_migrated_started'])) { ?>

                <h3><?php echo __('Cleanup Status', 'wf-shipping-canada-post'); ?></h3>
                <table class="ph_cleanup_status_table">
                    <tr>
                        <th><?php echo __('Orders Cleared:', 'wf-shipping-canada-post'); ?></th>
                        <td><?php echo count($ph_cleanup_settings['ph_order_ids_migrated']) ?></td>
                    </tr>
                    <tr>
                        <th><?php echo __('Orders Pending:', 'wf-shipping-canada-post'); ?></th>
                        <td><?php echo count($ph_cleanup_settings['ph_order_ids_left']) ?></td>
                    </tr>
                    <tr>
                        <th><?php echo __('Status:', 'wf-shipping-canada-post'); ?></th>
                        <td style="color: <?php echo $ph_cleanup_settings['ph_migrated_started'] ? 'blue' : 'green' ?>;"><?php echo __($ph_cleanup_settings['ph_migrated_started'] ? "Running" : "Completed", 'wf-shipping-canada-post') ?></td>
                    </tr>
                </table>
        <?php } ?>
            <br>

        <?php

        $ph_history_details = get_option('woocommerce_ph_canada_post_delete_order_meta_history', []);

        if (!empty($ph_history_details)) {
            ?>
                <hr>
                <button name="ph-clear-table-history" id="ph-clear-table-history" class="button button-primary ph_clear_history_button" style="margin-right: 20px; float: right; margin-top: 0.3%"><?php echo __('Clear Table', 'wf-shipping-canada-post');  ?></button>
                <h3 class="ph_canada_post_old_meta_delete_history"><?php echo __('Cleanup History', 'wf-shipping-canada-post');  ?>
                    <span class="canada_post_cleanup_toggle_symbol" aria-hidden="true"></span>
                </h3>
                <div class="ph_canada_post_old_meta_delete_history_table" hidden>
                    <hr>
                    <table style="width: 100%;">
                        <tr>
                            <th><?php echo __('Sl no', 'wf-shipping-canada-post');  ?></th>
                            <th><?php echo __('Cleanup Date', 'wf-shipping-canada-post');  ?></th>
                            <th><?php echo __('Orders Cleared', 'wf-shipping-canada-post');  ?></th>
                            <th><?php echo __('From Date', 'wf-shipping-canada-post');  ?></th>
                            <th><?php echo __('To Date', 'wf-shipping-canada-post');  ?></th>
                            <th><?php echo __('Actions', 'wf-shipping-canada-post');  ?></th>
                        </tr>
            <?php
            $ph_sl_no = 1;
            foreach ($ph_history_details as $key => $data) { ?>
                            <tr style="text-align: center;">
                                <td><?php echo $ph_sl_no++ ?></td>
                                <td><?php echo $data['ph_date_of_cleanup'] ?></td>
                                <td><?php echo $data['ph_num_of_cleanup_orders'] ?></td>
                                <td><?php echo !empty($data['ph_from_date']) ? $data['ph_from_date'] : '-' ?></td>
                                <td><?php echo $data['ph_to_date'] ?></td>
                                <td>
                                    <input type="text" id="ph_cleanup_orders" class="ph_cleanup_orders" value="<?php echo $data['order_no_string'] ?>" hidden />
                                    <input type="button" id="ph_show_deleted_orders" class="button button-primary ph_show_deleted_orders ph_canada_post_cleanup_meta_button" style="width: auto;" value="<?php echo __('More Details', 'wf-shipping-canada-post'); ?>">
                                </td>
                            </tr>
            <?php } ?>
                    </table>
                </div>
                <div id="ph-deleted-orders-popup" class="ph_popup-modal" hidden>
                    <div class="popup-content">
                        <span class="ph-close-popup">&times;</span>
                        <h2><?php echo __('Orders Cleared', 'wf-shipping-canada-post');  ?></h2>
                        <hr>
                        <div id="ph-popup-details">
                        </div>
                    </div>
                </div>
        <?php } ?>
        </div>
    <?php } ?>
</div>

<div id="ph-confirmation-popup" class="ph-conf-popup">
    <div class="ph-conf-popup-content">
        <h4><?php echo __('This action is not reversible. Do you want to proceed?', 'wf-shipping-canada-post');  ?></h4>
        <div class="button-container">
            <button id="ph-cleanup-proceed-btn" class="button button-primary ph-cleanup-proceed-btn"><?php echo __('Proceed', 'wf-shipping-canada-post');  ?></button>
            <button id="ph-cleanup-cancel-btn" class="button button-primary ph-cleanup-cancel-btn"><?php echo __('Cancel', 'wf-shipping-canada-post');  ?></button>
        </div>
    </div>
</div>