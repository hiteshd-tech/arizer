jQuery(document).ready(function ($) {
    jQuery('.on-clear-selection').css("display", "none");

    jQuery('.rtwpvs-term').on('click', function () {
        jQuery('.on-clear-selection').css("display", "none");
    });

    jQuery('.reset_variations').on('click', function () {
        jQuery('.on-clear-selection').css("display", "block");
    });
    
    var prod_id = jQuery('.select_compare').val();
    var prod_id2 = jQuery('.select_compare2').val();
    
    jQuery("#second-compare-box option").removeAttr("disabled");
    if(jQuery('.select_compare').val() != 0) {
        jQuery("#second-compare-box option[value="+ jQuery('.select_compare').val() + "]").attr("disabled", true); 
    }
    //jQuery('.first-select-box-text').hide();
    jQuery('.first-select-box-text').css({"visibility":"hidden"});
    jQuery(this).removeClass('first-without-select');
    if(prod_id){
        jQuery.ajax({
            url : first_compare_box.ajax_url,
            type: 'POST',
            data: {
                action  : 'first_compare_box',
                prod_id : prod_id,
            },
            success : function( response ) {
                var buy_now_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>'; 
                var product_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>'; 
                jQuery('.first-image-box').html(response.product_image);
                jQuery('.first-price').html(response.product_price);
                jQuery('.first-add-to-cart').html(buy_now_link);
                jQuery('.first-device-type').html(response.device_type);
                jQuery('.first-device-weight').html(response.compare_weight);
                jQuery('.first-device-height').html(response.compare_height);
                jQuery('.first-runtime').html(response.device_runtime);
                jQuery('.first-wpa-compatibility').html(response.device_wpa);
                jQuery('.first-glass-pod-system').html(response.glass_pod_system);
                jQuery('.first-isolated-airpath').html(response.isolated_airpath);
                jQuery('.first-oven').html(response.oven);
                jQuery('.first-heating-element').html(response.heating_element);
                jQuery('.first-heatup-time').html(response.heatup_time);
                jQuery('.first-temprature-display').html(response.temprature_display);
                jQuery('.first-temprature-control').html(response.temprature_control);
                jQuery('.first-temprature-range').html(response.temprature_range);
                jQuery('.first-power').html(response.power);
                jQuery('.first-charging').html(response.charging);
                jQuery('.first-use-while-charging').html(response.use_while_charging);
                jQuery('.first-power-on-delay').html(response.power_on_delay);
                jQuery('.first-custom-session-settings').html(response.custom_session_settings);
                jQuery('.first-automatic-screen-inversion').html(response.automatic_screen_inversion);
                jQuery('.first-dark-mode').html(response.dark_mode);
                jQuery('.first-auto-shut-off-timer').html(response.auto_shut_off_timer);
                jQuery('.first-charging-dock').html(response.charging_dock);
                jQuery('.first-max-bowl-size').html(response.max_bowl_size);
                jQuery('.first-push-top-protection').html(response.push_top_protection);
                jQuery('.first-arizer-cartridge-system').html(response.arizer_cartridge_system);
                jQuery('.first-leds').html(response.leds);
                jQuery('.first-remote-control').html(response.remote_control);
                jQuery('.first-quite-speed-fan').html(response.quiet_speed_fan);
                jQuery('.first-air-filter').html(response.air_filter);
                jQuery('.first-whip-attachment').html(response.whip_attachment);
                jQuery('.first-bad-attachment').html(response.bag_attachment);
                jQuery('.first-product-link').html(product_link);
                //jQuery('.first-variation-html').html(response.product_variation);
            },
            error : function(response)
            {
                jQuery('#first-compare-box').addClass('first-without-select');
                //jQuery('.first-select-box-text').show();
                jQuery('.first-select-box-text').css({"visibility":"visible"});
                jQuery('.first-image-box').html('');
                jQuery('.first-price').html('');
                jQuery('.first-add-to-cart').html('');
                jQuery('.first-device-type').html('');
                jQuery('.first-device-weight').html('');
                jQuery('.first-device-height').html('');
                jQuery('.first-runtime').html('');
                jQuery('.first-wpa-compatibility').html('');
                jQuery('.first-glass-pod-system').html('');
                jQuery('.first-isolated-airpath').html('');
                jQuery('.first-oven').html('');
                jQuery('.first-heating-element').html('');
                jQuery('.first-heatup-time').html('');
                jQuery('.first-temprature-display').html('');
                jQuery('.first-temprature-control').html('');
                jQuery('.first-temprature-range').html('');
                jQuery('.first-power').html('');
                jQuery('.first-charging').html('');
                jQuery('.first-use-while-charging').html('');
                jQuery('.first-power-on-delay').html('');
                jQuery('.first-custom-session-settings').html();
                jQuery('.first-automatic-screen-inversion').html();
                jQuery('.first-dark-mode').html();
                jQuery('.first-auto-shut-off-timer').html();
                jQuery('.first-charging-dock').html();
                jQuery('.first-max-bowl-size').html();
                jQuery('.first-push-top-protection').html();
                jQuery('.first-arizer-cartridge-system').html();
                jQuery('.first-leds').html();
                jQuery('.first-remote-control').html();
                jQuery('.first-quite-speed-fan').html();
                jQuery('.first-air-filter').html();
                jQuery('.first-whip-attachment').html();
                jQuery('.first-bad-attachment').html();
                //jQuery('.first-variation-html').html('');
            }
        });
    }


    /*  Second comare box start */
    jQuery("#first-compare-box option").removeAttr("disabled");
    //if (jQuery(this).val() != 0) {
        if(jQuery('.select_compare2').val() != 0) {
            jQuery("#first-compare-box option[value="+ jQuery('.select_compare2').val() + "]").attr("disabled", true);
        } 
        //jQuery('.second-select-box-text').hide();
        jQuery('.second-select-box-text').css({"visibility":"hidden"});
        jQuery(this).removeClass('second-without-select');
        if(prod_id2){
            jQuery.ajax({
                url : second_compare_box.ajax_url,
                type: 'POST',
                data: {
                    action  : 'second_compare_box',
                    prod_id : prod_id2,
                },
                success : function( response ) {
                    var buy_now_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>';
                    var product_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>';
                    jQuery('.second-image-box').html(response.product_image);
                    jQuery('.second-price').html(response.product_price);
                    jQuery('.second-add-to-cart').html(buy_now_link);
                    jQuery('.second-device-type').html(response.device_type);
                    jQuery('.second-device-weight').html(response.compare_weight);
                    jQuery('.second-device-height').html(response.compare_height);
                    jQuery('.second-runtime').html(response.device_runtime);
                    jQuery('.second-wpa-compatibility').html(response.device_wpa);
                    jQuery('.second-glass-pod-system').html(response.glass_pod_system);
                    jQuery('.second-isolated-airpath').html(response.isolated_airpath);
                    jQuery('.second-oven').html(response.oven);
                    jQuery('.second-heating-element').html(response.heating_element);
                    jQuery('.second-heatup-time').html(response.heatup_time);
                    jQuery('.second-temprature-display').html(response.temprature_display);
                    jQuery('.second-temprature-control').html(response.temprature_control);
                    jQuery('.second-temprature-range').html(response.temprature_range);
                    jQuery('.second-power').html(response.power);
                    jQuery('.second-charging').html(response.charging);
                    jQuery('.second-use-while-charging').html(response.use_while_charging);
                    jQuery('.second-power-on-delay').html(response.power_on_delay);
                    jQuery('.second-custom-session-settings').html(response.custom_session_settings);
                    jQuery('.second-automatic-screen-inversion').html(response.automatic_screen_inversion);
                    jQuery('.second-dark-mode').html(response.dark_mode);
                    jQuery('.second-auto-shut-off-timer').html(response.auto_shut_off_timer);
                    jQuery('.second-charging-dock').html(response.charging_dock);
                    jQuery('.second-max-bowl-size').html(response.max_bowl_size);
                    jQuery('.second-push-top-protection').html(response.push_top_protection);
                    jQuery('.second-arizer-cartridge-system').html(response.arizer_cartridge_system);
                    jQuery('.second-leds').html(response.leds);
                    jQuery('.second-remote-control').html(response.remote_control);
                    jQuery('.second-quite-speed-fan').html(response.quiet_speed_fan);
                    jQuery('.second-air-filter').html(response.air_filter);
                    jQuery('.second-whip-attachment').html(response.whip_attachment);
                    jQuery('.second-bad-attachment').html(response.bag_attachment);
                    jQuery('.second-product-link').html(product_link);
                    //jQuery('.second-variation-html').html(response.product_variation);
                },
                error : function(response)
                {
                    jQuery('#second-compare-box').addClass('second-without-select');
                    jQuery('.second-select-box-text').css({"visibility":"visible"});
                    jQuery('.second-select-box-text').show();
                    jQuery('.second-image-box').html('');
                    jQuery('.second-price').html('');
                    jQuery('.second-add-to-cart').html('');
                    jQuery('.second-device-type').html('');
                    jQuery('.second-device-weight').html('');
                    jQuery('.second-device-height').html('');
                    jQuery('.second-runtime').html('');
                    jQuery('.second-wpa-compatibility').html('');
                    jQuery('.second-glass-pod-system').html('');
                    jQuery('.second-isolated-airpath').html('');
                    jQuery('.second-oven').html('');
                    jQuery('.second-heating-element').html('');
                    jQuery('.second-heatup-time').html('');
                    jQuery('.second-temprature-display').html('');
                    jQuery('.second-temprature-control').html('');
                    jQuery('.second-temprature-range').html('');
                    jQuery('.second-power').html('');
                    jQuery('.second-charging').html('');
                    jQuery('.second-use-while-charging').html('');
                    jQuery('.second-power-on-delay').html('');
                    jQuery('.second-custom-session-settings').html();
                    jQuery('.second-automatic-screen-inversion').html();
                    jQuery('.second-dark-mode').html();
                    jQuery('.second-auto-shut-off-timer').html();
                    jQuery('.second-charging-dock').html();
                    jQuery('.second-max-bowl-size').html();
                    jQuery('.second-push-top-protection').html();
                    jQuery('.second-arizer-cartridge-system').html();
                    jQuery('.second-leds').html();
                    jQuery('.second-remote-control').html();
                    jQuery('.second-quite-speed-fan').html();
                    jQuery('.second-air-filter').html();
                    jQuery('.second-whip-attachment').html();
                    jQuery('.second-bad-attachment').html();
                    //jQuery('.second-variation-html').html('');
                }
            });
        }
    /* Second compare box end */
    /* Product compare on load end */

    jQuery(window).bind("load", function($) {
        var popup_val = $.cookie('custom_popup_' + function_ajax.site_id);
        if (popup_val == 'yes') {
            $('.popup-wrp').addClass('popup-hide');
        }
    });

    $('.popup-close').on('click', function (e) {
        e.preventDefault();
        $.cookie('custom_popup_' + function_ajax.site_id, 'yes', { expires: 30, path: '/' });
        $('.popup-wrp').addClass('popup-hide');
    });
    setTimeout(function () { $(".popup-wrp").addClass("animate"); }, 3000);

    // welcome popup setting start
    jQuery(window).bind("load", function($) {
                var popup_val = $.cookie('welcome_custom_popup_' + function_ajax.site_id);
                if (popup_val == 'yes') {
                    jQuery('.welcome_coupon_wrapper').addClass('popup-hide');
                    jQuery('.popup-hide').hide();
                } else { 
                    jQuery('.welcome_coupon_wrapper').removeClass('popup-hide');
                    setTimeout(function () {
                        jQuery('.welcome_coupon_wrapper').fadeIn(500);
                    }, 5000);
                }
            });

    $('.popup-close').on('click', function (e) {
        e.preventDefault();
        $.cookie('welcome_custom_popup_' + function_ajax.site_id, 'yes', { expires: 30, path: '/' });
        $('.popup-wrp').addClass('popup-hide');
    });
    setTimeout(function () { $(".popup-wrp").addClass("animate"); }, 3000);
    // welcome popup setting end

    // Show coupon code
    jQuery("button#reveal-code").click(function () {
        jQuery('div.code-reveled').show();
        jQuery(this).hide();
    });
    
});