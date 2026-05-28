
jQuery( document ).ready(function( $ ) {

    jQuery(document).on('change', '#ar_admin_order_ups_delivery_confirmation', function(e) {
        e.preventDefault();
        var val = jQuery(this).val();
        var url_string = window.location.href;
        var url = new URL(url_string);
        var pass_order_id = url.searchParams.get("post");
        jQuery.ajax({
            url : ar_change_ups_signature_option.ajax_url,
            dataType: 'json',
            type: 'POST',
            data: {
                action: 'ar_change_ups_signature_option',
                value: val,
                pass_order_id : pass_order_id,
            },
            success : function( response ) {
                // alert('updated');
            },
        });
    });

    jQuery(document).on('click', '#signature-submit', function(e) {
        e.preventDefault();
        jQuery('.form-message').text();
        var value = jQuery('#signature-price').val();
        
        jQuery.ajax({
            url : add_signature_shipping_price.ajax_url,
            dataType: 'json',
            type: 'POST',
            data: {
                action: 'add_signature_shipping_price',
                value: value,
            },
            success : function( response ) {
                jQuery('.form-message').show();
                jQuery('.form-message').text('Price added successfully');
                console.log(response);
            },
        });
    });
    
    jQuery(document).on('change', '#second-compare-box', function(e) {
        //console.log("second-compare-box");
        e.preventDefault();
        var prod_id = jQuery(this).val();
        jQuery("#first-compare-box option").removeAttr("disabled");
        if(jQuery(this).val() != 0) {
            jQuery("#first-compare-box option[value="+ jQuery(this).val() + "]").attr("disabled", true);
        } 
        //jQuery('.second-select-box-text').hide();
        jQuery('.second-select-box-text').css({"visibility":"hidden"});
        jQuery(this).removeClass('second-without-select');
        jQuery.ajax({
            url : second_compare_box.ajax_url,
            type: 'POST',
            data: {
                action  : 'second_compare_box',
                prod_id : prod_id,
            },
            success : function( response ) {
                var buy_now_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>';
                var product_link = '<p class="product woocommerce add_to_cart_inline"><a class="button" href="'+response.product_link+'">Buy Now</a></p>';
                jQuery('.second-image-box').html(response.product_image);
                jQuery('.second-price').html(response.product_price);
                jQuery('.second-add-to-cart').html(buy_now_link);
                jQuery('.second-device-type').html(response.device_type);
                jQuery('.second-heat-mode').html(response.heat_mode);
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
                // jQuery('.second-arizer-cartridge-system').html(response.arizer_cartridge_system);
                jQuery('.second-leds').html(response.leds);
                jQuery('.second-remote-control').html(response.remote_control);
                jQuery('.second-quite-speed-fan').html(response.quiet_speed_fan);
                jQuery('.second-air-filter').html(response.air_filter);
                jQuery('.second-whip-attachment').html(response.whip_attachment);
                jQuery('.second-bad-attachment').html(response.bag_attachment);
                jQuery('.second-product-link').html(product_link);
                // jQuery('.second-what-our-customer-says-attachment').html(response.diwp_custom_editor);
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
                jQuery('.second-heat-mode').html('');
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
                // jQuery('.second-arizer-cartridge-system').html();
                jQuery('.second-leds').html();
                jQuery('.second-remote-control').html();
                jQuery('.second-quite-speed-fan').html();
                jQuery('.second-air-filter').html();
                jQuery('.second-whip-attachment').html();
                jQuery('.second-bad-attachment').html();
            }
        });
        jQuery.ajax({
            url : second_compare_box_review.ajax_url,
            type: 'POST',
            data: {
                action  : 'second_compare_box_review',
                prod_id : prod_id,
            },
            success : function( response ) {
                console.log("second"+response);
                jQuery('.second-what-our-customer-says-attachment').html(response);
            },
            error : function( response ){
                jQuery('.second-what-our-customer-says-attachment').html();
            }
        });
        //Review carousel
        setTimeout(function(){
            jQuery('.review-carousel.second').slick({
                infinite: true,
                dots: true,
                speed: 300,
                slidesToShow: 1,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 5000,
                prevArrow: '<button class="slide-arrow prev-arrow"></button>',
                nextArrow: '<button class="slide-arrow next-arrow"></button>'
            });
            console.log(2);
        }, 2000);
        
    });


    jQuery(document).on('change', '#first-compare-box', function(e) {
        //console.log("first-compare-box");
        e.preventDefault();
        var prod_id = jQuery(this).val();
        jQuery("#second-compare-box option").removeAttr("disabled");
        if(jQuery(this).val() != 0) {
            jQuery("#second-compare-box option[value="+ jQuery(this).val() + "]").attr("disabled", true); 
        }
        jQuery('.first-select-box-text').css({"visibility":"hidden"});
        jQuery(this).removeClass('first-without-select');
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
                jQuery('.first-heat-mode').html(response.heat_mode);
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
                // jQuery('.first-arizer-cartridge-system').html(response.arizer_cartridge_system);
                jQuery('.first-leds').html(response.leds);
                jQuery('.first-remote-control').html(response.remote_control);
                jQuery('.first-quite-speed-fan').html(response.quiet_speed_fan);
                jQuery('.first-air-filter').html(response.air_filter);
                jQuery('.first-whip-attachment').html(response.whip_attachment);
                jQuery('.first-bad-attachment').html(response.bag_attachment);
                jQuery('.first-product-link').html(product_link);
            },
            error : function(response)
            {
                jQuery('#first-compare-box').addClass('first-without-select');
                jQuery('.first-select-box-text').css({"visibility":"visible"});
                jQuery('.first-image-box').html('');
                jQuery('.first-price').html('');
                jQuery('.first-add-to-cart').html('');
                jQuery('.first-device-type').html('');
                jQuery('.first-heat-mode').html('');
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
                // jQuery('.first-arizer-cartridge-system').html();
                jQuery('.first-leds').html();
                jQuery('.first-remote-control').html();
                jQuery('.first-quite-speed-fan').html();
                jQuery('.first-air-filter').html();
                jQuery('.first-whip-attachment').html();
                jQuery('.first-bad-attachment').html();
            }
        });
        /*jQuery.ajax({
            url : first_compare_box_review.ajax_url,
            type: 'POST',
            data: {
                action  : 'first_compare_box_review',
                prod_id : prod_id,
            },
            success : function( response ) {
                jQuery('.first-what-our-customer-says-attachment').html(response);
            }
        });*/
        //Review carousel
        setTimeout(function(){
            jQuery('.review-carousel.first').slick({
                infinite: true,
                dots: true,
                speed: 300,
                slidesToShow: 1,
                adaptiveHeight: true,
                autoplay: true,
                autoplaySpeed: 5000,
                prevArrow: '<button class="slide-arrow prev-arrow"></button>',
                nextArrow: '<button class="slide-arrow next-arrow"></button>'
            });
            console.log(1);
        }, 2000);
    });

    // Device Type Blank For Both Products
    $('.first-device-type, .second-device-type').bind('DOMSubtreeModified', function () {

        var firstdevicetype = jQuery('.first-device-type').text();
        var seconddevicetype = jQuery('.second-device-type').text();

        if((firstdevicetype == '') && (seconddevicetype == '') ){
            jQuery('.device-type.blank').hide();
        }
        else{
            jQuery('.device-type.blank').show();
        }
    });

    // Heat Mode Blank For Both Products
    $('.first-heat-mode, .second-heat-mode').bind('DOMSubtreeModified', function () {

        var firstheatmode = jQuery('.first-heat-mode').text();
        var secondheatmode = jQuery('.second-heat-mode').text();

        if((firstheatmode == '') && (secondheatmode == '') ){
            jQuery('.heat-mode.blank').hide();
        }
        else{
            jQuery('.heat-mode.blank').show();
        }
    });

    // Device Weight Blank For Both Products
    $('.first-device-weight, .second-device-weight').bind('DOMSubtreeModified', function () {

        var firstdeviceweight = jQuery('.first-device-weight').text();
        var seconddeviceweight = jQuery('.second-device-weight').text();

        if((firstdeviceweight == '') && (seconddeviceweight == '') ){
            jQuery('.device-weight.blank').hide();
        }
        else{
            jQuery('.device-weight.blank').show();
        }
    });

    // Device height Blank For Both Products
    $('.first-device-height, .second-device-height').bind('DOMSubtreeModified', function () {

        var firstdeviceheight = jQuery('.first-device-height').text();
        var seconddeviceheight = jQuery('.second-device-height').text();

        if((firstdeviceheight == '') && (seconddeviceheight == '') ){
            jQuery('.device-height.blank').hide();
        }
        else{
            jQuery('.device-height.blank').show();
        }
    });

    // Runtime Blank For Both Products
    $('.first-runtime, .second-runtime').bind('DOMSubtreeModified', function () {

        var firstruntime = jQuery('.first-runtime').text();
        var secondruntime = jQuery('.second-runtime').text();

        if((firstruntime == '') && (secondruntime == '') ){
            jQuery('.device-runtime.blank').hide();
        }
        else{
            jQuery('.device-runtime.blank').show();
        }
    });

    // WPA Compatibility Blank For Both Products
    $('.first-wpa-compatibility, .second-wpa-compatibility').bind('DOMSubtreeModified', function () {

        var firstwpacompatibility = jQuery('.first-wpa-compatibility').text();
        var secondwpacompatibility = jQuery('.second-wpa-compatibility').text();

        if((firstwpacompatibility == '') && (secondwpacompatibility == '') ){
            jQuery('.device-wpa-compatibility.blank').hide();
        }
        else{
            jQuery('.device-wpa-compatibility.blank').show();
        }
    });

    // Glass POD System Blank For Both Products
    $('.first-glass-pod-system, .second-glass-pod-system').bind('DOMSubtreeModified', function () {

        var firstglasspodsystem = jQuery('.first-glass-pod-system').text();
        var secondglasspodsystem = jQuery('.second-glass-pod-system').text();

        if((firstglasspodsystem == '') && (secondglasspodsystem == '') ){
            jQuery('.glass-pod-system.blank').hide();
        }
        else{
            jQuery('.glass-pod-system.blank').show();
        }
    });

    // Isolated Airpath Blank For Both Products
    $('.first-isolated-airpath, .second-isolated-airpath').bind('DOMSubtreeModified', function () {

        var firstisolatedairpath = jQuery('.first-isolated-airpath').text();
        var secondisolatedairpath = jQuery('.second-isolated-airpath').text();

        if((firstisolatedairpath == '') && (secondisolatedairpath == '') ){
            jQuery('.isolated-airpath.blank').hide();
        }
        else{
            jQuery('.isolated-airpath.blank').show();
        }
    });

    // Oven Blank For Both Products
    $('.first-oven, .second-oven').bind('DOMSubtreeModified', function () {

        var firstoven = jQuery('.first-oven').text();
        var secondoven = jQuery('.second-oven').text();

        if((firstoven == '') && (secondoven == '') ){
            jQuery('.oven.blank').hide();
        }
        else{
            jQuery('.oven.blank').show();
        }
    });

    // Heating Element Blank For Both Products
    $('.first-heating-element, .second-heating-element').bind('DOMSubtreeModified', function () {

        var firstheatingelement = jQuery('.first-heating-element').text();
        var secondheatingelement = jQuery('.second-heating-element').text();

        if((firstheatingelement == '') && (secondheatingelement == '') ){
            jQuery('.heating-element.blank').hide();
        }
        else{
            jQuery('.heating-element.blank').show();
        }
    });

    // Heatup Time Blank For Both Products
    $('.first-heatup-time, .second-heatup-time').bind('DOMSubtreeModified', function () {

        var firstheatuptime = jQuery('.first-heatup-time').text();
        var secondheatuptime = jQuery('.second-heatup-time').text();

        if((firstheatuptime == '') && (secondheatuptime == '') ){
            jQuery('.heatup-time.blank').hide();
        }
        else{
            jQuery('.heatup-time.blank').show();
        }
    });

    // Temprature Display Blank For Both Products
    $('.first-temprature-display, .second-temprature-display').bind('DOMSubtreeModified', function () {

        var firsttempraturedisplay = jQuery('.first-temprature-display').text();
        var secondtempraturedisplay = jQuery('.second-temprature-display').text();

        if((firsttempraturedisplay == '') && (secondtempraturedisplay == '') ){
            jQuery('.temprature-display.blank').hide();
        }
        else{
            jQuery('.temprature-display.blank').show();
        }
    });

    // Temprature Control Blank For Both Products
    $('.first-temprature-control, .second-temprature-control').bind('DOMSubtreeModified', function () {

        var firsttempraturecontrol = jQuery('.first-temprature-control').text();
        var secondtempraturecontrol = jQuery('.second-temprature-control').text();

        if((firsttempraturecontrol == '') && (secondtempraturecontrol == '') ){
            jQuery('.temprature-control.blank').hide();
        }
        else{
            jQuery('.temprature-control.blank').show();
        }
    });

    // Temprature Range Blank For Both Products
    $('.first-temprature-range, .second-temprature-range').bind('DOMSubtreeModified', function () {

        var firsttempraturerange = jQuery('.first-temprature-range').text();
        var secondtempraturerange = jQuery('.second-temprature-range').text();

        if((firsttempraturerange == '') && (secondtempraturerange == '') ){
            jQuery('.temprature-range.blank').hide();
        }
        else{
            jQuery('.temprature-range.blank').show();
        }
    });

    // Power Blank For Both Products
    $('.first-power, .second-power').bind('DOMSubtreeModified', function () {

        var firstpower = jQuery('.first-power').text();
        var secondpower = jQuery('.second-power').text();

        if((firstpower == '') && (secondpower == '') ){
            jQuery('.power.blank').hide();
        }
        else{
            jQuery('.power.blank').show();
        }
    });

    // Charging Blank For Both Products
    $('.first-charging, .second-charging').bind('DOMSubtreeModified', function () {

        var firstcharging = jQuery('.first-charging').text();
        var secondcharging = jQuery('.second-charging').text();

        if((firstcharging == '') && (secondcharging == '') ){
            jQuery('.charging.blank').hide();
        }
        else{
            jQuery('.charging.blank').show();
        }
    });

    // Use While Charging Blank For Both Products
    $('.first-use-while-charging, .second-use-while-charging').bind('DOMSubtreeModified', function () {

        var firstusewhilecharging = jQuery('.first-use-while-charging').text();
        var secondusewhilecharging = jQuery('.second-use-while-charging').text();

        if((firstusewhilecharging == '') && (secondusewhilecharging == '') ){
            jQuery('.use-while-charging.blank').hide();
        }
        else{
            jQuery('.use-while-charging.blank').show();
        }
    });

    // Power On Delay Blank For Both Products
    $('.first-power-on-delay, .second-power-on-delay').bind('DOMSubtreeModified', function () {

        var firstpowerondelay = jQuery('.first-power-on-delay').text();
        var secondpowerondelay = jQuery('.second-power-on-delay').text();

        if((firstpowerondelay == '') && (secondpowerondelay == '') ){
            jQuery('.power-on-delay.blank').hide();
        }
        else{
            jQuery('.power-on-delay.blank').show();
        }
    });

    // Custom Session Settings Blank For Both Products
    $('.first-custom-session-settings, .second-custom-session-settings').bind('DOMSubtreeModified', function () {

        var firstcustomsessionsettings = jQuery('.first-custom-session-settings').text();
        var secondcustomsessionsettings = jQuery('.second-custom-session-settings').text();

        if((firstcustomsessionsettings == '') && (secondcustomsessionsettings == '') ){
            jQuery('.session-settings.blank').hide();
        }
        else{
            jQuery('.session-settings.blank').show();
        }
    });

    // Automatic Screen Inversion Blank For Both Products
    $('.first-automatic-screen-inversion, .second-automatic-screen-inversion').bind('DOMSubtreeModified', function () {

        var firstautomaticscreeninversion = jQuery('.first-automatic-screen-inversion').text();
        var secondautomaticscreeninversion = jQuery('.second-automatic-screen-inversion').text();

        if((firstautomaticscreeninversion == '') && (secondautomaticscreeninversion == '') ){
            jQuery('.automatic-screen-inversion.blank').hide();
        }
        else{
            jQuery('.automatic-screen-inversion.blank').show();
        }
    });

    // Dark Mode Blank For Both Products
    $('.first-dark-mode, .second-dark-mode').bind('DOMSubtreeModified', function () {

        var firstdarkmode = jQuery('.first-dark-mode').text();
        var seconddarkmode = jQuery('.second-dark-mode').text();

        if((firstdarkmode == '') && (seconddarkmode == '') ){
            jQuery('.dark-mode.blank').hide();
        }
        else{
            jQuery('.dark-mode.blank').show();
        }
    });

    // Auto Shut Off Timer Blank For Both Products
    $('.first-auto-shut-off-timer, .second-auto-shut-off-timer').bind('DOMSubtreeModified', function () {

        var firstautoshutofftimer = jQuery('.first-auto-shut-off-timer').text();
        var secondautoshutofftimer = jQuery('.second-auto-shut-off-timer').text();

        if((firstautoshutofftimer == '') && (secondautoshutofftimer == '') ){
            jQuery('.auto-shut-off-timer.blank').hide();
        }
        else{
            jQuery('.auto-shut-off-timer.blank').show();
        }
    });

    // Charging Dock Blank For Both Products
    $('.first-charging-dock, .second-charging-dock').bind('DOMSubtreeModified', function () {

        var firstchargingdock = jQuery('.first-charging-dock').text();
        var secondchargingdock = jQuery('.second-charging-dock').text();

        if((firstchargingdock == '') && (secondchargingdock == '') ){
            jQuery('.charging-dock.blank').hide();
        }
        else{
            jQuery('.charging-dock.blank').show();
        }
    });

    // Max Bowl Size Blank For Both Products
    $('.first-max-bowl-size, .second-max-bowl-size').bind('DOMSubtreeModified', function () {

        var firstmaxbowlsize = jQuery('.first-max-bowl-size').text();
        var secondmaxbowlsize = jQuery('.second-max-bowl-size').text();

        if((firstmaxbowlsize == '') && (secondmaxbowlsize == '') ){
            jQuery('.max-bowl-size.blank').hide();
        }
        else{
            jQuery('.max-bowl-size.blank').show();
        }
    });

    // Push-top Protection Blank For Both Products
    $('.first-push-top-protection, .second-push-top-protection').bind('DOMSubtreeModified', function () {

        var firstpushtopprotection = jQuery('.first-push-top-protection').text();
        var secondpushtopprotection = jQuery('.second-push-top-protection').text();

        if((firstpushtopprotection == '') && (secondpushtopprotection == '') ){
            jQuery('.push-top-protection.blank').hide();
        }
        else{
            jQuery('.push-top-protection.blank').show();
        }
    });

    // Arizer Cartridge System(s) Blank For Both Products
    // $('.first-arizer-cartridge-system, .second-arizer-cartridge-system').bind('DOMSubtreeModified', function () {

    //     var firstarizercartridgesystem = jQuery('.first-arizer-cartridge-system').text();
    //     var secondarizercartridgesystem = jQuery('.second-arizer-cartridge-system').text();

    //     if((firstarizercartridgesystem == '') && (secondarizercartridgesystem == '') ){
    //         jQuery('.arizer-cartridge-system.blank').hide();
    //     }
    //     else{
    //         jQuery('.arizer-cartridge-system.blank').show();
    //     }
    // });

    // LEDs Blank For Both Products
    $('.first-leds, .second-leds').bind('DOMSubtreeModified', function () {

        var firstleds = jQuery('.first-leds').text();
        var secondleds = jQuery('.second-leds').text();

        if((firstleds == '') && (secondleds == '') ){
            jQuery('.leds.blank').hide();
        }
        else{
            jQuery('.leds.blank').show();
        }
    });

    // Remote Control Blank For Both Products
    $('.first-remote-control, .second-remote-control').bind('DOMSubtreeModified', function () {

        var firstremotecontrol = jQuery('.first-remote-control').text();
        var secondremotecontrol = jQuery('.second-remote-control').text();

        if((firstremotecontrol == '') && (secondremotecontrol == '') ){
            jQuery('.remote-control.blank').hide();
        }
        else{
            jQuery('.remote-control.blank').show();
        }
    });

    // Quiet 3 Speed Fan Blank For Both Products
    $('.first-quite-speed-fan, .second-quite-speed-fan').bind('DOMSubtreeModified', function () {

        var firstquitespeedfan = jQuery('.first-quite-speed-fan').text();
        var secondquitespeedfan = jQuery('.second-quite-speed-fan').text();

        if((firstquitespeedfan == '') && (secondquitespeedfan == '') ){
            jQuery('.quite-speed-fan.blank').hide();
        }
        else{
            jQuery('.quite-speed-fan.blank').show();
        }
    });

    // Air Filter Blank For Both Products
    $('.first-air-filter, .second-air-filter').bind('DOMSubtreeModified', function () {

        var firstairfilter = jQuery('.first-air-filter').text();
        var secondairfilter = jQuery('.second-air-filter').text();

        if((firstairfilter == '') && (secondairfilter == '') ){
            jQuery('.air-filter.blank').hide();
        }
        else{
            jQuery('.air-filter.blank').show();
        }
    });

    // Whip Attachment Blank For Both Products
    $('.first-whip-attachment, .second-whip-attachment').bind('DOMSubtreeModified', function () {

        var firstwhipattachment = jQuery('.first-whip-attachment').text();
        var secondwhipattachment = jQuery('.second-whip-attachment').text();

        if((firstwhipattachment == '') && (secondwhipattachment == '') ){
            jQuery('.whip-attachment.blank').hide();
        }
        else{
            jQuery('.whip-attachment.blank').show();
        }
    });

    //  Bad Attachment Blank For Both Products
    $('.first-bad-attachment, .second-bad-attachment').bind('DOMSubtreeModified', function () {

        var firstbadattachment = jQuery('.first-bad-attachment').text();
        var secondbadattachment = jQuery('.second-bad-attachment').text();

        if((firstbadattachment == '') && (secondbadattachment == '') ){
            jQuery('.bad-attachment.blank').hide();
        }
        else{
            jQuery('.bad-attachment.blank').show();
        }
    });

    jQuery(document).on('change', '#first-compare-box, #second-compare-box', function(e) {
        e.preventDefault();
        var secondcomparebox = jQuery('#second-compare-box').val();
        var firstcomparebox  = jQuery('#first-compare-box').val();

        if ( (firstcomparebox == 0) && (secondcomparebox == 0) ) {
            jQuery('.hide-information').hide();
        } else {
            jQuery('.hide-information').show();
        }
    });

    jQuery(document).on('click', '#compare-product-list-btn', function(e) { 
        e.preventDefault();
        var selected_product = jQuery('.js-example-basic-multiple').val();
        
        jQuery.ajax({
            url : compare_product_list.ajax_url,
            type: 'POST',
            data: {
                action           : 'compare_product_list',
                selected_product : selected_product,
            },
            success : function( response ) {
                jQuery('.compare-product-success').show();
                jQuery('.compare-product-success').text('Products Saved Successfully!');
            }
        });
    });

    jQuery(document).on('click', '.left-compare-icon-img', function(e) { 
        e.preventDefault();
        jQuery(this).addClass('highlight-compare-icon');
        jQuery('.right-compare-icon-img').removeClass('highlight-compare-icon');

        jQuery('.left-compare-col').addClass('highlight-left-compare-col');
        jQuery('.left-compare-col').removeClass('opacity-down');
        jQuery('.right-compare-col').addClass('opacity-down');
        jQuery('.right-compare-col').removeClass('highlight-right-compare-col');
    });

    jQuery(document).on('click', '.right-compare-icon-img', function(e) { 
        e.preventDefault();
        jQuery(this).addClass('highlight-compare-icon');
        jQuery('.left-compare-icon-img').removeClass('highlight-compare-icon');
        jQuery('.right-compare-col').addClass('highlight-right-compare-col');
        jQuery('.right-compare-col').removeClass('opacity-down');
        jQuery('.left-compare-col').addClass('opacity-down');
        jQuery('.left-compare-col').removeClass('highlight-left-compare-col');
    });

});