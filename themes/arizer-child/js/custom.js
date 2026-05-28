jQuery(document).ready(function ($) {

    $('.wps-uwgc-choose-amount input.wps_uwgc_price_button').each(function () {

        // Avoid double-wrapping (skip if already inside label)
        if ($(this).parent().hasClass('select_custom_amt')) {
            return; // do nothing
        }

        var val = $(this).val();

        // Build correct label
        var newLabel = $('<label class="select_custom_amt"><span>$</span></label>');
        var newInput = $('<input type="button" class="wps_uwgc_price_button" value="' + val + '">');

        // Insert input into label
        newLabel.append(newInput);

        // Replace old input with new label
        $(this).replaceWith(newLabel);

    });

});

jQuery(document).ready(function($){

    var site_id = $('.global_site_id').val(); // read hidden input

    if (site_id == 9) { // only for site 9

        var img = $('.tpl_featured_img');

        if (img.length && (!img.attr('src') || img.attr('src').trim() === '')) {
            img.attr('src', 'https://arizeruk.com/wp-content/uploads/sites/9/2025/12/Arizer-B-DAY.webp');
        }

    }

});

jQuery(document).ready(function ($) {  
    jQuery(document.body).on('added_to_cart', function(){
       // console.log("Product Added");
        setTimeout(function(){
            jQuery('.cart-empty, .woocommerce-info').hide();
        //console.log(1);
        }, 2000);
    });
    // Solo3 add to cart validations start
    // if (jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20210582355' || jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20210175610' || jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20211046774' || jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20211047690' || jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20211047691' || jQuery('.woocommerce-cart-form__cart-item').attr("id") == 'cart_item_20211047692') {
        
        // if( jQuery('body.page-id-20210456278').length || jQuery('body.page-id-20210139232').length || jQuery('body.page-id-20211039050').length ){
        //     jQuery(".add_Cart_validation_msg").append("<p>Solo III can only be ordered by itself until late April</p>");
        // }
    //     jQuery('a.add_to_cart_button').on('click', function (e) {
    //         jQuery('.loader').css('display', 'none')
    //         jQuery(".add_Cart_validation_msg p").remove();
    //         jQuery(".add_Cart_validation_msg").append("<p>Solo III can only be ordered by itself until late April</p>");
    //         jQuery('.button.single_add_to_cart_button').attr('disabled', 'disabled');
    //     });
        // jQuery('button.single_add_to_cart_button').on('click', function (e) {
        //     jQuery('.loader').css('display', 'none')
        //     jQuery(".add_Cart_validation_msg p").remove();
        //     jQuery(".add_Cart_validation_msg").append("<p>Solo III Shipping from 24 May.</p>");
        //     jQuery('.button.single_add_to_cart_button').attr('disabled', 'disabled');
        // });
    //     jQuery('.bundle_add_to_cart_button').on('click', function (e) {
    //         jQuery('.loader').css('display', 'none')
    //         jQuery(".add_Cart_validation_msg p").remove();
    //         jQuery(".add_Cart_validation_msg").append("<p>Solo III can only be ordered by itself until late April</p>");
    //         jQuery('.button.single_add_to_cart_button').attr('disabled', 'disabled');
    //     });
    // }
    // Solo3 add to cart validations end

    if (jQuery('.on-clear-selection').parent().hasClass('cart_full_section')) {
        jQuery('.on-clear-selection').css("display", "none");
    }
    jQuery('.on-clear-selection').css("display", "none");

    jQuery('.rtwpvs-term').on('click', function () {
        jQuery('.on-clear-selection').css("display", "none");
    });

    jQuery('.reset_variations').on('click', function () {
        jQuery('.on-clear-selection').css("display", "block");
    });
    
    /* Compare product start */
    //e.preventDefault();
    var prod_id = jQuery('.select_compare').val();
    var prod_id2 = jQuery('.select_compare2').val();
    
    if(prod_id){
        //console.log("prod_id"+prod_id);
        jQuery("#second-compare-box option").removeAttr("disabled");
        if(jQuery(".select_compare").val() != 0) {
            jQuery("#second-compare-box option[value="+ jQuery('.select_compare').val() + "]").attr("disabled", true); 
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
                jQuery('.first-heat-mode').html();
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
            //console.log(1);
        }, 2000);
    }
    /* First Compare product end */

    /*  Second comare box start */
    if(prod_id2){
        jQuery("#first-compare-box option").removeAttr("disabled");
        if(jQuery('.select_compare2').val() != 0) {
            jQuery("#first-compare-box option[value="+ jQuery('.select_compare2').val() + "]").attr("disabled", true);
        } 
        //jQuery('.second-select-box-text').hide();
        jQuery('.second-select-box-text').css({"visibility":"hidden"});
        jQuery(this).removeClass('second-without-select');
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
                jQuery('.second-heat-mode').html();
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
    
    //on load check cookies
    $(window).bind("load", function() {
        var popup_val = $.cookie('custom_popup_' + function_ajax.site_id);
        if (popup_val == 'yes') {
            $('.popup-wrp').addClass('popup-hide');
        }

        //owl carousel
        var owl = $('.owl-carousel.home');
        owl.owlCarousel({
            items:1,
            loop:true,
            margin:10,
            autoplay:true,
            autoplayTimeout:6000,
            nav:true,
            dots:true,
            autoplayHoverPause:true
        });
        // On before slide change
        $('.owl-carousel.home').on('beforeChange', function(){
            $('.owl-dots span').html('<svg class="progress-svg" width="40" height="40"><g transform="translate(20,20)"><circle class="circle-go" r="19" cx="0" cy="0"></circle><text class="circle-tx" x="0" y="4" alignment-baseline="middle" stroke-width="0" text-anchor="middle">A</text></g></svg>');
        }).trigger('beforeChange');

        // On after slide change
        $('.owl-carousel.home').on('afterChange', function(){
            $('.owl-dots span.owl-dot.active').html('<svg class="progress-svg" width="40" height="40"><g transform="translate(20,20)"><circle class="circle-go" r="19" cx="0" cy="0"></circle><text class="circle-tx" x="0" y="4" alignment-baseline="middle" stroke-width="0" text-anchor="middle">A</text></g></svg>');
        }).trigger('afterChange');

        $('.owl-carousel.home').on('click',function(speed){
            //console.log ('askhdg');
            $('.owl-carousel.home').trigger('next.owl.autoplay',[5000])
        })

        

        // Deal page slider - START
        //owl carousel
        var owl = jQuery('.owl-carousel.kit');
        owl.owlCarousel({
            items:1,
            loop:true,
            margin:10,
            autoplay:true,
            autoplayTimeout:6000,
            nav:true,
            dots:true,
            autoplayHoverPause:true
        });
        // On before slide change
        jQuery('.owl-carousel.kit').on('beforeChange', function(){
            jQuery('.owl-dots span').html('<svg class="progress-svg" width="40" height="40"><g transform="translate(20,20)"><circle class="circle-go" r="19" cx="0" cy="0"></circle><text class="circle-tx" x="0" y="4" alignment-baseline="middle" stroke-width="0" text-anchor="middle">A</text></g></svg>');
        }).trigger('beforeChange');

        // On after slide change
        jQuery('.owl-carousel.kit').on('afterChange', function(){
            jQuery('.owl-dots span.owl-dot.active').html('<svg class="progress-svg" width="40" height="40"><g transform="translate(20,20)"><circle class="circle-go" r="19" cx="0" cy="0"></circle><text class="circle-tx" x="0" y="4" alignment-baseline="middle" stroke-width="0" text-anchor="middle">A</text></g></svg>');
        }).trigger('afterChange');

        jQuery('.owl-carousel.kit').on('click',function(speed){
            jQuery('.owl-carousel.kit').trigger('next.owl.autoplay',[5000])
        })
        // Deal page slider - END
    });

    //on click set cookies
    $('.popup-close').on('click', function (e) {
        e.preventDefault();
        $.cookie('custom_popup_' + function_ajax.site_id, 'yes', { expires: 30, path: '/' });
        $('.popup-wrp').addClass('popup-hide');
    });
    setTimeout(function () { $(".popup-wrp").addClass("animate"); }, 3000);


    /* Accessories product filter - START */
    jQuery(".product_cat_list").on('change', function () { 
        var cat_id = jQuery(this).val();
        jQuery(".accessories_listing").css('display','none');
        jQuery.ajax({
            url: accessories_shorting.ajax_url,
            type: 'POST',
            data: {
                action  : 'accessories_shorting',
                cat_id : cat_id,
            },
            success : function( response ) {
                jQuery('.filter_product_list').html(response);
            }
        })
    });
    /* Accessories product filter - END */

    /* Support Portal onchange event - START */
    jQuery(".support_portal").on('change', function () { 
        var support_id = jQuery(this).val();
        jQuery(".filter_support_content").css('display','none');
        jQuery(".support_"+support_id).css('display','block');
        jQuery(".supportcontactform").css('display','block');
    });
    /* Support Portal onchange event - END */
    
    
});


jQuery(document).ready(function ($) {
    jQuery(".airmaxaccessories").css('display','none');
    jQuery(".airseaccessories").css('display','none');
    jQuery(".xq2accessories").css('display','none');
    jQuery(".solo2accessories").css('display','none');
    jQuery(".solo3accessories").css('display','none');
    jQuery(".argoaccessories").css('display','none');
    jQuery(".extremeqaccessories").css('display','none');
    jQuery(".vtoweraccessories").css('display','none');
    jQuery(".product_cat_list_new").on('change', function () { 
        var support_name = jQuery(this).val();
        //console.log("support_name 111"+support_name);
        if(support_name == 'Air Max Accessories'){
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".airmaxaccessories").css('display','block');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'Air SE Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','block');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'XQ2 Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','block');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'Solo II Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','block');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'Solo III Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".solo3accessories").css('display','block');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'ArGo Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','block');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'Extreme Q Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".extremeqaccessories").css('display','block');
            jQuery(".vtoweraccessories").css('display','none');
        } else if (support_name == 'V-Tower Accessories') {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','block');
        } 
        else {
            jQuery(".airmaxaccessories").css('display','none');
            jQuery(".solo2accessories").css('display','none');
            jQuery(".airseaccessories").css('display','none');
            jQuery(".xq2accessories").css('display','none');
            jQuery(".solo3accessories").css('display','none');
            jQuery(".argoaccessories").css('display','none');
            jQuery(".extremeqaccessories").css('display','none');
            jQuery(".vtoweraccessories").css('display','none');
        }
    });

});

function equalheight() {
    if (jQuery(window).width() > 768) {
        jQuery('.equal_series_product_box').each(function (index) {
            var maxHeight = 0;
            jQuery(this).find('.equal_series_content_box').height('auto');
            jQuery(this).find('.equal_series_content_box').each(function (index) {
                if (jQuery(this).height() > maxHeight)
                    maxHeight = jQuery(this).height();
            });
            jQuery(this).find('.equal_series_content_box').height(maxHeight);
            
            jQuery(this).find('.equal_series_content_main_box').height('auto');
            jQuery(this).find('.equal_series_content_main_box').each(function (index) {
                if (jQuery(this).height() > maxHeight)
                    maxHeight = jQuery(this).height();
            });

            jQuery(this).find('.equal_series_content_main_box').height(maxHeight);

            jQuery(this).find('.series_top_image_box').height('auto');
            jQuery(this).find('.series_top_image_box').each(function (index) {
                if (jQuery(this).height() > maxHeight)
                    maxHeight = jQuery(this).height();
            });

            jQuery(this).find('.series_top_image_box').height(maxHeight);
        });
    }
}
jQuery(document).ready(function () {
    if (jQuery(window).width() > 768) {
        equalheight();

    }

    // Medi-kit page #tag logic - START
    var hash = window.location.hash;
    if(hash){
        jQuery(".inner").css("display", "none");
        jQuery("#media_accordion").addClass( "show" );
        jQuery("#media_accordion").css("display", "block");

        //var select_vap = "#"
        jQuery(hash).addClass( "show" );
        jQuery(hash).css("display", "block");
        //console.log("hash"+hash);
    }
    // Medi-kit page #tag logic - END
});
jQuery(window).bind("resize", equalheight);

jQuery(document).ready(function () {
    /*setTimeout(function () {
        jQuery('.woocommerce-product-gallery').trigger( 'click' );
    }, 1500);
    setTimeout(function(){
        var infoplus = jQuery(".infoplus_main")[0].outerHTML;
        jQuery(".infoplus_main").remove();
        jQuery('.woocommerce-product-gallery').append(infoplus);
    },100);

    jQuery(".disable_compare").after('<a href="/product-compare/" class="view-compare">View Compare</a>');*/

    /*var site_id = jQuery('.global_site_id').val();
    if(site_id == 8){
        jQuery( 'input.variation_id' ).change( function(){
            var var_id = jQuery('.variation_id').val();
            if( '' != jQuery(this).val() ) {
                var var_id = jQuery(this).val();
            }
            
            if(var_id == '20220669485' || var_id == '20220669472' || var_id == '20220669483' || var_id == '20220669486' || var_id == '20220669484' || var_id == '20220670076' || var_id == '20220670120' || var_id == '20220670118' || var_id == '20220670121' || var_id == '20220670119'){
                setTimeout(function(){
                    //console.log("var_id"+var_id);
                    jQuery('.single_add_to_cart_button').html("Pre-order now");
                },2000);
            }
        });
    }*/
    
});

/* Review page on change the vaporizer name - START */
jQuery("#review_vaporizer_name").on('change', function () { 
    var vap_name = jQuery(this).val();

    jQuery(".woocommerce-message").css('display','none');
    jQuery(".review_listig_loader").css('display','block');
    jQuery('.review_listing').addClass('review_loader');
    jQuery.ajax({
        url: vap_review.ajax_url,
        type: 'POST',
        data: {
            action  : 'vap_review',
            vap_name : vap_name,
        },
        success : function( response ) {
            jQuery(".review_listig_loader").css('display','none');
            jQuery('.vap_read_review').html(response);
            var device_icon = jQuery('.device_icon').val();
            jQuery('.cm_single_review_zero_selection').append("<div class='device_icon'><span><img src='"+device_icon+"'></span><h3>"+vap_name+"</h3></div>");
            jQuery(".product-write-review-custom div.woocommerce-photo-reviews-form-product").remove();
            setTimeout(function(){
                //jQuery('div.hidden_review_form').remove();
            },1000);
        }
    })
});
/* Review page on change the vaporizer name - END */
