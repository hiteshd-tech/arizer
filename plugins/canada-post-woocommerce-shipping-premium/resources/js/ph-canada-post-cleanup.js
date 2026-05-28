jQuery(document).ready(
    function () {

        jQuery('#ph-clear-table-history').hide();
        jQuery('#ph_cleanup_cron_type').select2();

        jQuery("#ph_canada_post_cleanup_save").click(
            function () {

                if (!jQuery('#ph-canada-post-enabled-cleanup-cron').is(':checked')) {

                    return true;
                }
        
                if (jQuery("#ph_cleanup_older_day").val() < 90 ) {

                    jQuery("#ph_cleanup_older_day").css("border", "1px solid red");
                } else {

                    jQuery("#ph_cleanup_older_day").css("border", "1px solid black");

                    jQuery('#ph-confirmation-popup').fadeIn();
                }
        
                return false;
            }
        );

        jQuery('#ph-cleanup-proceed-btn').click(
            function () {
                jQuery('#ph-confirmation-popup').fadeOut();
                jQuery('#ph-canada-post-cleanup-settings-form').submit();
            }
        );

        jQuery('#ph-cleanup-cancel-btn').click(
            function () {
                jQuery('#ph-confirmation-popup').fadeOut();
            }
        );

        jQuery(".ph_canada_post_old_meta_delete_history").click(
            function () {
        
                jQuery('.canada_post_cleanup_toggle_symbol').toggleClass('canada_post_cleanup_toggle_symbol_click');
                jQuery('#ph-clear-table-history').toggle();
                jQuery('.ph_canada_post_old_meta_delete_history_table').toggle();
            }
        );

        jQuery(".ph-close-popup").click(
            function () {

                jQuery('#ph-popup-details').empty();
                jQuery('#ph-deleted-orders-popup').hide();
            }
        );

        jQuery(".ph_show_deleted_orders").click(
            function () {

                var ph_orders = jQuery(this).closest('td').find('.ph_cleanup_orders').val();

                jQuery("#ph-popup-details").append("<p>The data of the following order(s) was cleared in this cleanup:<br></p>"+ph_orders);
                jQuery('#ph-deleted-orders-popup').show();
            }
        );

        // Clear Delete Meta History Table
        jQuery("#ph-clear-table-history").click(
            function () {

                let key_data = {
                    action             : 'ph_canada_post_clear_history_of_cleanup_table',
                }
        
                jQuery.post(
                    ajaxurl, key_data, function ( result, status ) {

                        let response = JSON.parse(result);
                        if(response.status == true ) {
                            jQuery(".ph_canada_post_old_meta_delete_history_div").after(response.message);
                            jQuery(".ph_canada_post_old_meta_delete_history_div").remove();
                        }
                    }
                );
            }
        );

        // Toggle Cleanup settings
        ph_toggle_canada_post_cleanup_settings();

        jQuery('#ph-canada-post-enabled-cleanup-cron').click(
            function () {
                ph_toggle_canada_post_cleanup_settings();
            }
        );

        function ph_toggle_canada_post_cleanup_settings()
        {
            if (jQuery('#ph-canada-post-enabled-cleanup-cron').is(':checked')) {
    
                jQuery(".ph-canada-post-cleanup-settings").closest("tr").show();
            } else {
    
                jQuery(".ph-canada-post-cleanup-settings").closest("tr").hide();
            }
        }    

    }
);