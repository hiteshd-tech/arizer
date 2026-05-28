jQuery(window).load(function () {
    if (jQuery('body').hasClass('home') || jQuery('body').hasClass('page-id-20210139244') || jQuery('body').hasClass('page-id-20210466827') || jQuery('body').hasClass('page-id-20211039016') || jQuery('body').hasClass('page-template-compare-tempalate'))  { 
        if (location.href.indexOf("#") != -1) {
            jQuery(window).trigger('resize');
            var menuHeight = jQuery('.elementor-location-header').height();
            var secMenuHeight = jQuery('.top-div').height();
            jQuery('html, body').animate({ scrollTop: jQuery(location.hash).offset().top - (menuHeight + secMenuHeight) });
        }
    } else {
        if (location.href.indexOf("#") == -1) {
            jQuery(window).trigger('resize');
            var menuHeight = jQuery('.elementor-location-header').height();
            var secMenuHeight = jQuery('.top-div').height();
            jQuery('html, body').animate({ scrollTop: jQuery(location.hash).offset().top - (menuHeight + secMenuHeight) });
        }
    }
});
jQuery(document).ready(function ($) {
    // Show coupon code
    jQuery("button#reveal-code").click(function () {
        jQuery('div.code-reveled').show();
        jQuery(this).hide();
    });

    /*setTimeout(function() {
        var main_section = jQuery("#main_product_section").height();
        if(jQuery(window).width() <= 480){
            var mobile_hgt = main_section + 200;
            jQuery(".banner_top_column").css('top',-mobile_hgt);
        } else if(jQuery(window).width() <= 680) {
            var mobile_hgt = main_section + 120;
            jQuery(".banner_top_column").css('top',-mobile_hgt);
        } else if (jQuery(window).width() <= 767){
            var mobile_hgt = main_section + 330;
            jQuery(".banner_top_column").css('top',-mobile_hgt);
        } else {
            jQuery(".banner_top_column").css('top',-main_section);
        }
    }, 2000);*/

    // Accessories Kit page on change event - START
    jQuery(".select_kit").on('change', function () { 
        var kit_id = jQuery(this).val();
        jQuery(".accessories_kit_main").css('display','none');
        jQuery(".kit_loader").css('display','block');
        jQuery.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action  : 'select_accessory_kit_product',
                kit_id : kit_id,
            },
            success : function( response ) {
                jQuery(".kit_loader").css('display','none');
                jQuery(".accessories_kit_main").css('display','block');
                jQuery('.kits_accessories').html(response);
            }
        })
        
    });
    // Accessories Kit page on change event - END

    // Vaporizer & Bundle Single product gallery, video, 360, What's include section tab START
    setTimeout(function() {
        jQuery('.gallery_img a').addClass("activeinfo");
        jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").addClass("product_image_tab");

        jQuery('.gallery_img a').on('click', function(){
            jQuery(this).addClass("activeinfo");
            jQuery('.360_img a').removeClass("activeinfo");
            jQuery('.video_gallery a').removeClass("activeinfo");
            jQuery('.other_img a').removeClass("activeinfo");
            jQuery('.infoplus').css('display','none');
            jQuery('.single_video').css('display','none');
            jQuery('.last_gallery').css('display','none');
            jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").addClass("product_image_tab");
            jQuery('.flex-control-nav.flex-control-thumbs').css('display','block');
            jQuery('.woocommerce-product-gallery__image').css('display','block');
            jQuery('.flex-control-nav.flex-control-paging').css('display','block');
            jQuery('.flex-viewport').css('display','block');
            jQuery('.flex-direction-nav').css('display','block');
        });

        jQuery('.360_img a').on('click', function(){
            jQuery(this).addClass("activeinfo");
            jQuery('.gallery_img a').removeClass("activeinfo");
            jQuery('.video_gallery a').removeClass("activeinfo");
            jQuery('.other_img a').removeClass("activeinfo");
            jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
            jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
            jQuery('.woocommerce-product-gallery__image').css('display','none');
            jQuery('.single_video').css('display','none');
            jQuery('.last_gallery').css('display','none');
            jQuery('.flex-viewport').css('display','none');
            jQuery('.flex-control-nav.flex-control-paging').css('display','none');
            jQuery('.woocommerce-product-gallery .infoplus').css('display','block');
            jQuery('.flex-direction-nav').css('display','none');
        });

        jQuery('.video_gallery a').on('click', function(){
            jQuery(this).addClass("activeinfo");
            jQuery('.gallery_img a').removeClass("activeinfo");
            jQuery('.360_img a').removeClass("activeinfo");
            jQuery('.other_img a').removeClass("activeinfo");
            jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
            jQuery('.flex-viewport').css('display','none');
            jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
            jQuery('.woocommerce-product-gallery__image').css('display','none');
            jQuery('.woocommerce-product-gallery .infoplus').css('display','none');
            jQuery('.last_gallery').css('display','none');
            jQuery('.flex-control-nav.flex-control-paging').css('display','none');
            jQuery('.single_video').css('display','flex');
            jQuery('.flex-direction-nav').css('display','none');
        });

        jQuery('.other_img a').on('click', function(){
            jQuery(this).addClass("activeinfo");
            jQuery('.gallery_img a').removeClass("activeinfo");
            jQuery('.360_img a').removeClass("activeinfo");
            jQuery('.video_gallery a').removeClass("activeinfo");
            jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
            jQuery('.flex-viewport').css('display','none');
            jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
            jQuery('.woocommerce-product-gallery__image').css('display','none');
            jQuery('.woocommerce-product-gallery .infoplus').css('display','none');
            jQuery('.last_gallery').css('display','none');
            jQuery('.single_video').css('display','none');
            jQuery('.flex-control-nav.flex-control-paging').css('display','none');
            jQuery('.last_gallery').css('display','block');
            jQuery('.flex-direction-nav').css('display','none');
        });
        jQuery('.bundle_items').on('click', function(){
            jQuery('.bundle_img').css('display','none');
            var abc = jQuery(this).data("id");
            jQuery('.'+abc).css('display','block'); 
        });
        // variation based selection
        var variation_id = jQuery('input.variation_id').val();
        jQuery('div.whats_included_variation_item img.'+variation_id+'').css("display","block");
        jQuery('div.img_rotate_variation_item.'+variation_id+'').css("display","inline-block");

        jQuery( 'input.variation_id' ).change( function(){
            if( '' != jQuery(this).val() ) {
                var var_id = jQuery(this).val();
                var whats_inc_img = 'div.whats_included_variation_item img.'+var_id;
                jQuery('div.whats_included_variation_item img').css("display", "none");

                var img_360 = 'div.img_rotate_variation_item.'+var_id;
                jQuery('div.img_rotate_variation_item').css("display", "none");
                
                if(jQuery(whats_inc_img).hasClass(var_id)){
                    jQuery(whats_inc_img).css("display","inline-block");
                }
                if(jQuery(img_360).hasClass(var_id)){
                    jQuery(img_360).css("display","inline-block");
                }
            }
        });
    }, 2000);
    // Vaporizer & Bundle Single product gallery, video, 360, What's include section tab END

    //Faq
    var faq_height = 0;
    $(".faq-text-left-col .elementor-element-populated .elementor-element").each(function () {
        faq_height = faq_height + $(this).height() + parseInt(jQuery(this).css('padding-bottom')) + parseInt(jQuery(this).css('margin-bottom'));
    });
    $('.faq-ans-right-col').css({ 'height': (faq_height + 20) + 'px' });

    if ($(window).width() <= 768) {
        $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").click(function (e) {
            e.preventDefault();
            //$('.xq2-dropdown select').val('');
            var show_id = $(this).find('img').data('href');
            var selected_val = $('.' + show_id).find('select option').first().val();
            $('.' + show_id).find('select').val(selected_val).trigger('change');
            $('.xq2-dropdown').hide();
            $(this).parents('.xq-new-img-option-col').find('.xq-new-right-col section').hide();
            $('.eqtwo-img').hide();
            //$('.'+show_id).find('.eqtwo-img').first().show();
            $('.' + show_id).show();
            $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").removeClass('active');
            $(this).addClass('active');
        });

        $(".xq2-dropdown select").on('change', function (e) {
            e.preventDefault();
            var show_div = $(this).val();
            $('.xq2-defult-decription').hide();
            $('.eqtwo-img').hide();
            $('.product-option-content .product-option-detils').hide();
            $('.' + show_div).show();
        });
    } else {
        $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").click(function (e) {
            e.preventDefault();
            var show_id = $(this).find('img').data('href');
            $(this).parents('.xq-new-img-option-col').find('.xq-new-right-col section').hide();
            $(show_id).find('.eqtwo-img').hide();
            $(show_id).find('.eqtwo-img').first().show();
            $('.xq-new-right-col ' + show_id).show();
            $(this).parents(".xq-new-img-option-col").find(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").removeClass('active');
            $(this).addClass('active');
            $('.product-option-content > div').removeClass('active');
            $('.product-option-content .product-option-detils').hide();
        });
    }

    if ($(window).width() <= 768) {
        $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").click(function (e) {
            e.preventDefault();
            //$('.xq2-dropdown select').val('');
            var show_id = $(this).find('img').data('href');
            var selected_val = $('.' + show_id).find('select option').first().val();
            $('.' + show_id).find('select').val(selected_val).trigger('change');
            $('.xq2-dropdown').hide();
            $(this).parents('.xq-new-img-option-col').find('.xq-new-right-col section').hide();
            $('.eqtwo-img').hide();
            //$('.'+show_id).find('.eqtwo-img').first().show();
            $('.' + show_id).show();
            $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").removeClass('active');
            $(this).addClass('active');
        });

        $(".xq2-dropdown select").on('change', function (e) {
            e.preventDefault();
            var show_div = $(this).val();
            $('.xq2-defult-decription').hide();
            $('.eqtwo-img').hide();
            $('.product-option-content .product-option-detils').hide();
            $('.' + show_div).show();
        });
    } else {
        $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").click(function (e) {
            e.preventDefault();
            var show_id = $(this).find('img').data('href');
            $(this).parents('.air-max-360-view-section').find('.air-max-option-content-col section').hide();
            $(show_id).find('.eqtwo-img').hide();
            $(show_id).find('.eqtwo-img').first().show();
            $('.air-max-option-content-col ' + show_id).show();
            $(this).parents(".air-max-360-view-section").find(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").removeClass('active');
            $(this).addClass('active');
            $('.product-option-content > div').removeClass('active');
            $('.product-option-content .product-option-detils').hide();
        });
    }

    $(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").click(function (e) {
        if (!window.matchMedia("(pointer: coarse)").matches) {
            $(this).parents(".xq-new-img-option-col").find(".main-extreme-q-option-img-wrap .main-extreme-q-option-img").removeClass('olclass');
            $(this).addClass('olclass');
            //Added by montu
            $(".product-option-content").find("a").removeClass('activeclass');
        }
    });


    //Faq
    $(".faq-quation-list li a").click(function (e) {
        e.preventDefault();
        var show_id = $(this).data('href');
        $('.quation-list').removeClass('active');
        $(this).addClass('active');
        $('.faq-ans-details').removeClass('active');
        $(show_id).addClass('active');
    });

    //Added by montu
    $(".product-option-content a").click(function (e) {
        e.preventDefault();
        if (!window.matchMedia("(pointer: coarse)").matches) {
            var show_id = $(this).data('href');
            $('.product-option-content > div').removeClass('active');
            $('.eqtwo-img-col .eqtwo-img').hide();
            $(this).parent().addClass('active');
            $('.eqtwo-img-col ' + show_id).show();
            $(this).parents(".product-option-content").find("a").removeClass('activeclass');
            $(this).addClass('activeclass');
            $('.product-option-detils').hide();
            $(this).find('.product-option-detils').show();
        }
    });

    if ($('.icon-box-slider').length > 0) {

        $(".icon-box-slider ul li").each(function (index) {
            var href = $(this).find('a').attr('href');
            $(this).find('a').attr("href", "javascript:void(0)");
            $(this).find('a').attr("data-href", href);
            //icon_box_slider.children().each( function( index ) {
            $(this).attr('data-position', index); // NB: .attr() instead of .data()
            //});
        });
        $('.icon-box-slider .owl-item.active.center').addClass('list-active');
        $('.whats-include-content').first().addClass('active');

        //$('.icon-box-slider ul li a').on('click', function (e) {
        $(document).on('click', '.icon-box-slider ul li a', function (e) {
            e.preventDefault();
            var menuHeight = jQuery('.elementor-location-header').height();
            var secMenuHeight = jQuery('.top-div').height();
            $('html, body').animate({ scrollTop: $(".custom-slider-content-section").offset().top - (menuHeight + secMenuHeight) });
            $('.icon-box-slider ul li').removeClass('list-active');
            $(this).parent().addClass('list-active');
            var shown_content = $(this).data('href');
            $('.whats-include-content').removeClass('active');
            $(shown_content).addClass('active');
            var $speed = 300;  // in ms
            icon_box_slider.trigger('to.owl.carousel', [$(this).parent().data('position'), $speed]);
        });
    }

    $("#image-map area").each(function () {
        var coords = $(this).attr('coords').split(',');
        var width = $('.eqtwo-img').width();
        var height = $('.eqtwo-img').height();
        var area_width = coords[2] - coords[0];
        var area_height = coords[3] - coords[1];
        $(this).css({
            'left': coords[0] + 'px',
            'top': coords[1] + 'px',
            'right': width - coords[2],
            'bottom': height - coords[3],
            'width': area_width,
            'height': area_height
        });
    });

    $("#image-map area").hover(function (e) {
        e.preventDefault();
        var hover_active = $(this).attr('href');
        $(this).parents('.eq2-img-section').find('.product-option-content div').removeClass('active');
        $(this).parents('.eq2-img-section').find(hover_active).addClass('active');
        return false;
    }, function () {
        $(this).parents('.eq2-img-section').find('.product-option-content div').removeClass('active');
        return false;
    });
    

    $(window).scroll(function () {
        var windowTop = jQuery(window).scrollTop();
        if (windowTop >= 5) {
            $('.main-navigation').addClass('sticky');
        } else {
            $('.main-navigation').removeClass('sticky');
        }
    });

    if ($('.argo-second-menu.current-menu-item').length > 0) {
        $('.menu-item-657831').addClass('current-menu-item');
        $('.menu-item-657831 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.air-2-second-menu.current-menu-item').length > 0) {
        $('.menu-item-3559').addClass('current-menu-item');
        $('.menu-item-3559 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-657832').addClass('current-menu-item');
        $('.menu-item-657832 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.air-second-menu.current-menu-item').length > 0) {
        $('.menu-item-3559').addClass('current-menu-item');
        $('.menu-item-3559 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-657833').addClass('current-menu-item');
        $('.menu-item-657833 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-2-second-menu.current-menu-item').length > 0) {
        $('.menu-item-3601').addClass('current-menu-item');
        $('.menu-item-3601 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-657834').addClass('current-menu-item');
        $('.menu-item-657834 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-second-menu.current-menu-item').length > 0) {
        $('.menu-item-3601').addClass('current-menu-item');
        $('.menu-item-3601 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-657835').addClass('current-menu-item');
        $('.menu-item-657835 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-le-second-menu.current-menu-item').length > 0) {
        $('.menu-item-3601').addClass('current-menu-item');
        $('.menu-item-3601 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-2020021539').addClass('current-menu-item');
        $('.menu-item-2020021539 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.extreame-q-second-menu.current-menu-item').length > 0) {
        $('.menu-item-2020021541').addClass('current-menu-item');
        $('.menu-item-2020021541 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-657836').addClass('current-menu-item');
        $('.menu-item-657836 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.extreame-q-le-second-menu.current-menu-item').length > 0) {
        $('.menu-item-2020021541').addClass('current-menu-item');
        $('.menu-item-2020021541 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-2020021540').addClass('current-menu-item');
        $('.menu-item-2020021540 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.v-tower-second-menu.current-menu-item').length > 0) {
        $('.menu-item-657837').addClass('current-menu-item');
        $('.menu-item-657837 > .elementor-item').addClass('elementor-item-active');
    }

    //For .ca site

    if ($('.argo-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-656341').addClass('current-menu-item');
        $('.menu-item-656341 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.air-2-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-4537').addClass('current-menu-item');
        $('.menu-item-4537 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-656342').addClass('current-menu-item');
        $('.menu-item-656342 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.air-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-4537').addClass('current-menu-item');
        $('.menu-item-4537 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-656344').addClass('current-menu-item');
        $('.menu-item-656344 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-2-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-4538').addClass('current-menu-item');
        $('.menu-item-4538 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-656346').addClass('current-menu-item');
        $('.menu-item-656346 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-4538').addClass('current-menu-item');
        $('.menu-item-4538 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-656348').addClass('current-menu-item');
        $('.menu-item-656348 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.solo-le-second-menu.current-menu-item').length > 0) {
        $('.menu-item-4538').addClass('current-menu-item');
        $('.menu-item-4538 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-2020006851').addClass('current-menu-item');
        $('.menu-item-2020006851 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.extreame-q-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-2020006853').addClass('current-menu-item');
        $('.menu-item-2020006853 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-656350').addClass('current-menu-item');
        $('.menu-item-656350 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.extreame-q-le-second-menu.current-menu-item').length > 0) {
        $('.menu-item-2020006853').addClass('current-menu-item');
        $('.menu-item-2020006853 > .elementor-item').addClass('elementor-item-active');
        $('.menu-item-2020006852').addClass('current-menu-item');
        $('.menu-item-2020006852 > .elementor-item').addClass('elementor-item-active');
    }
    if ($('.v-tower-second-menu-ca.current-menu-item').length > 0) {
        $('.menu-item-656338').addClass('current-menu-item');
        $('.menu-item-656338 > .elementor-item').addClass('elementor-item-active');
    }
    //Hide right sidebar cart when click on outside cart in body
    const $menu = $('.sidebar');
    $(document).mousedown(function (e) {
        if (!$menu.is(e.target) && $menu.has(e.target).length === 0) // ... nor a descendant of the container
        {
            $menu.removeClass('cart-sidebar');
            $('body').removeClass('no-scroll');
            $('#cart__container').hide();
        }
    });
    //Hide right sidebar cart when click on outside cart in body

    //Start script for display message on checkout page if CA/US country not selected
    if ($('body').hasClass('woocommerce-checkout')) {
        $('#billing_country_field select').change(function (event) {
            var countryCode = $(this).val();
            if (countryCode != 'CA' && countryCode != 'US') {
                if ($('#countryConflict').length > 0) {

                } else {
                    $('.order-total').after('<tr class="x-alert x-alert-info x-alert-block" id="countryConflict"><td colspan="3"><b>Please Note:</b> Your country may charge import duties, taxes and fees.</td></tr>');
                }

            } else {
                $('#countryConflict').remove();
            }
        });

        var countryCode = $('#billing_country_field select').val();
        if (countryCode != 'CA' && countryCode != 'US') {
            if ($('#countryConflict').length > 0) {

            } else {
                $('.order-total').after('<tr class="x-alert x-alert-info x-alert-block" id="countryConflict"><td colspan="3"><b>Please Note:</b> Your country may charge import duties, taxes and fees.</td></tr>');
            }

        } else {
            $('#countryConflict').remove();
        }
    }
    //End script for display message on checkout page if CA/US country not selected

    //Start script to change product attribute on product single page and stick
    $('.entry-summary #pa_color').on('click', function () {
        $('.fixedElement #pa_color').val($(this).val()).change();
    });
    $('.fixedElement #pa_color').on('click', function () {
        $('.entry-summary #pa_color').val($(this).val()).change();
    });
    $('.entry-summary #pa_power-options').on('click', function () {
        $('.fixedElement #pa_power-options').val($(this).val()).change();
    });
    $('.fixedElement #pa_power-options').on('click', function () {
        $('.entry-summary #pa_power-options').val($(this).val()).change();
    });
    $('.entry-summary .reset_variations').on('click', function () {
        $('.reset_variations').closest('.fixedElement').find('.variations select').val('').change();
    });
    //End script to change product attribute on product single page and stick

    //Start script for open/close right sidebar cart section
    $('.cartopen').on('click', function () {
        $('.sidebar').addClass('cart-sidebar');
        $('body').addClass('no-scroll');
        $('#cart__container').show();
    });
    $('.cartclose').on('click', function () {
        $('.sidebar').removeClass('cart-sidebar');
        $('body').removeClass('no-scroll');
        $('#cart__container').hide();
    });
    //End script for open/close right sidebar cart section


    if ($(window).width() < 1200 && $(window).width() > 767 && $('div').hasClass('popup-wrp')) {
        var contentWidth = $('.popup-content-wrp').width();
        var availableWidth = $(window).width();
        var contentHeight = $('.popup-content-wrp').height();
        var availableHeight = $(window).height();
        var scale = Math.min(
            availableWidth / contentWidth,
            availableHeight / contentHeight
        );

        $('.popup-content-wrp').css({ "transform": "unset", "left": "unset" });
    } else {
        $('.popup-content-wrp').css({ "transform": "", "left": "" });
    }

    $(window).resize(function () {
        if ($(window).width() <= 991) {
            if ($('.product_title_mobile').length < 1) {
                $('.cp-popup').css('bottom', '0');
            }
        }

        if ($(window).width() < 1200 && $(window).width() > 767 && $('div').hasClass('popup-wrp')) {
            var contentWidth = $('.popup-content-wrp').width();
            var availableWidth = $(window).width();
            var contentHeight = $('.popup-content-wrp').height();
            var availableHeight = $(window).height();
            var scale = Math.min(
                availableWidth / contentWidth,
                availableHeight / contentHeight
            );

            $('.popup-content-wrp').css({ "transform": "unset", "left": "unset" });
        } else {
            $('.popup-content-wrp').css({ "transform": "", "left": "" });
        }
    });

    //Start script for add/remove sticky-menu calss on product single page and accessories page
    //if($(".woocommerce-tabs")[0]) {
    if ($(".top-div")[0]) {
        var bannerHeight = 0;
        var store_height = $('.demo_store').outerHeight();
        var hero_top = parseInt($('.hero-image').css('marginTop'));
        var accessories_top = parseInt($('.accessories_banner').css('marginTop'));
        if ($(".secondary-menu-class").length == 0) {

            if ($("#wpadminbar").length > 0) {

                var wpMenuHeight = jQuery('#wpadminbar').height();
            } else {
                var wpMenuHeight = 0;
            }
            var menuHeight = jQuery('.elementor-location-header').height();
            $('.top-div').addClass('sticky-menu');
            $('.top-div').css('top', wpMenuHeight + menuHeight);
            if ($(window).width() > 991) {
                $('.woocommerce-tabs').css({ 'margin-top': hero_top });
            } else {
                $('.woocommerce-tabs').css({ 'margin-top': hero_top });
            }
            if ($('.accessories_sub_menu').length != 0) {

                var accessories_menuheight = jQuery('.accessories_sub_menu').innerHeight();
                $('.accessories_sub_menu').addClass('sticky-menu');
                $('.accessories_banner,.accessories_banner_mobile').css({ 'top': accessories_menuheight - 4 });
            }
        }

        $(window).scroll(function () {

            

            if ($(".secondary-menu-class").length == 0) {
                return;
            }
            var windowTop = jQuery(window).scrollTop();
            var m = $(".secondary-menu-class").position();
            var menuHeight = jQuery('.elementor-location-header').height();
            var secMenuHeight = jQuery('.secondary-menu-class').innerHeight();

            if (!jQuery('.top-div').hasClass('sticky-menu')) {
                var secondary_nav = jQuery('.top-div').height();
            } else {
                var secondary_nav = bannerHeight;
            }
            var totalHeight = parseInt(menuHeight) + parseInt(secMenuHeight);
            var finaHeight = totalHeight;
            if ($("#wpadminbar").length > 0) {
                var wpMenuHeight = jQuery('#wpadminbar').height();
                var totalHeight = parseInt(menuHeight) + parseInt(secMenuHeight) + parseInt(wpMenuHeight);
                topHeight = menuHeight + wpMenuHeight;
            } else {
                topHeight = menuHeight;
            }

            if (secondary_nav != 'null') {
                bannerHeight = secondary_nav;
            }
            if ($(window).width() >= 991) {
                finaHeight = finaHeight + parseInt(menuHeight) + $('.fixedElement').outerHeight();
            }

            if ($('.demo_store:visible').length == 0) {
                finaHeight = finaHeight + store_height;
                $('.demo_store').remove();
            }
            if (windowTop >= 85) {
                $('.top-div').addClass('sticky-menu');
                $('.top-div').css('top', topHeight);
                $('.accessories_sub_menu').css('top', (totalHeight + parseInt(0)));
                $('.accessories_sub_menu').addClass('sticky-menu');
                //$('.fixedElement').addClass('sticky-product');
                $('.fixedElement').css('top', totalHeight);

                if ($(window).width() >= 767) {
                    //if(  $('.revslider-initialised').length > 0 ){
                    $('.hero-image,.revslider-initialised,.single-product rs-fullwidth-wrap + .product,.accessories_banner').css('margin-top', bannerHeight + 18);
                    /*$('.cw-review-section').css('margin-bottom',finaHeight - parseInt(10) );
                } else {
                    $('.revslider-initialised,.accessories_banner').css('top',finaHeight - parseInt(10) );
                }*/
                } else {
                    //if(  $('.revslider-initialised').length > 0 ){
                    $('.revslider-initialised,.accessories_banner,.single-product rs-fullwidth-wrap + .product').css('margin-top', finaHeight);
                    $('.hero-image').css('margin-top', bannerHeight + 18);
                    /*$('.cw-review-section').css('margin-bottom',finaHeight );
                } else {
                    $('.revslider-initialised,.accessories_banner').css('top',finaHeight + parseInt(12) );
                }*/
                }
                $('.accessories_banner_mobile').css('top', bannerHeight + 20);

            } else {
                $('.top-div').removeClass('sticky-menu');
                $('.top-div').css('top', parseInt(0));
                $('.accessories_sub_menu').css('top', (parseInt(0)));
                $('.accessories_sub_menu').removeClass('sticky-menu');
                //$('.fixedElement').removeClass('sticky-product');
                $('.fixedElement').css('top', (totalHeight - windowTop));
                $('.hero-image,.revslider-initialised,.single-product rs-fullwidth-wrap + .product, .special-bundle + section').css('margin-top', parseInt(0));
                $('.accessories_banner,.accessories_banner_mobile').css('margin-top', accessories_top + parseInt(0));
                 
                $('.accessories_banner_mobile').css('top', parseInt(0));
                //$('.cw-review-section').css('margin-bottom',parseInt(0));
            }
            var p = $(".woocommerce-tabs").position();
            
        });
    }
    //End script for add/remove sticky-menu class on product single page and accessories page


    //Enable cart section in mobile
    $('.product_title_mobile').on('click', function () {
        $('.fixedElement').addClass('active_mobile');
        $('.fixedElement_pro').addClass('none');//BOGO
    });
    //Enable cart section in mobile
    //Disable cart section in mobile
    $('.close_cart_mobile').on('click', function () {
        $('.fixedElement').removeClass('active_mobile');
        $('.fixedElement_pro').removeClass('block');//BOGO
        $('.fixedElement_pro').addClass('none');//BOGO
    });
    //Disable cart section in mobile
    //BOGO
    $('.close_cart_free').on('click', function () {
        $('.fixedElement').removeClass('active_mobile');
        $('.fixedElement_pro').removeClass('block');//BOGO
        $('.fixedElement_pro').addClass('none');//BOGO
        $('#claim_free_product').removeClass('none');//BOGO
        $('#claim_free_product').addClass('block');//BOGO
    });//BOGO

    //BOGO 12-01-2021
    jQuery(".variations_form").on("woocommerce_variation_select_change", function () {
        //console.log(jQuery('.variation_id').val());
        $('#custom_parent_id').val(jQuery('.variation_id').val());
    });
    //BOGO

    //When click on update shippin calculate button
    setTimeout(function () {
        jQuery('.woocommerce-shipping-calculator .button').on('click', function () {
            $('.shipping-calculator-button').trigger('click');
        });
        //Auto play video when scroll page reach video section
        

    }, 1500);

    //Start script for opne vimeo video on popup
    /**
    *   JS module for open elements in lightbox
    *
    * @dependencies MagnificPopup
    **/
    var SlampLightbox = (function ($) {
        var mp; //store Magnific Popup global object
        var mp_exixts = function () {
            if ($.fn.magnificPopup) {
                mp = $.magnificPopup.instance
                return true;
            } else {
                return false;
            }
        }
        var open_from_hash = function () {
            var hash = window.location.hash.slice(1); //cache hash
            if (hash.length > 1 && hash != '#!') {
                var mark_pos = hash.indexOf('?');
                if (mark_pos != -1)
                    hash = hash.substring(0, mark_pos);
                var selector = 'a[name=' + hash + ']';
                $(selector).click(); //trigger click event on the element to open magnificPopup
            }
        }
        var open = function ($element) {
            $element.magnificPopup({
                delegate: 'a',
                type: 'iframe',
                tLoading: '',
                iframe: {
                    markup: '<div class="slamp-mfp-iframe-scaler"><button title="Close (Esc)" type="button" class="slamp-mfp-close"></button><iframe id="vimeoplayer" class="mfp-iframe mfp-iframe-vimeoplayer" frameborder="0" allowfullscreen></iframe></div>',
                    patterns: {
                        vimeo: {
                            index: 'vimeo.com/',
                            id: '/',
                            src: '//player.vimeo.com/video/%id%?autoplay=1&api=1&player_id=vimeoplayer'
                        }
                    }
                },
                callbacks: {
                    markupParse: function (template, values, item) {
                        setTimeout(function () {
                            _attachVideoEvent(template, values, item);
                        });
                    },
                    elementParse: function (item) {
                        var $item = item.el; //opened jQuery object

                        if ($item.hasClass("video-thumb")) { //google analytics track event
                            var video_name = $item.attr("name");

                            if (history.pushState)
                                history.pushState(null, null, '#' + video_name);
                            else
                                location.replace(('' + window.location).split('#')[0] + '#' + video_name);

                            if (typeof ga != 'undefined')
                                ga('send', 'event', 'Lightbox open', 'Video page', video_name);


                        }
                    },
                    close: function () {
                        if (window.location.hash != '') {
                            if (history.pushState)
                                history.pushState(null, null, '#!');
                            else
                                location.replace(('' + window.location).split('#')[0] + '#!');
                        }
                    }

                }
            })
        }
        var _close = function () {
            mp.close();
        }
        var _attachVideoEvent = function (template, values, item) {
            var playerOrigin = '*';
            var player = $f(template.find("iframe")[0]);
            if (player.length == 0)
                return;
            var onFinish = function () {
                _close();
            }
            player.addEvent('ready', function () {
                player.addEvent('finish', onFinish);
            });
        }
        return {
            init: function ($element) {//input must be a jQuery object
                if (mp_exixts()) {
                    open($element);
                    if ($element.length == 0)
                        return;
                    open_from_hash(); //open a video specified in the hash, if any
                    $(document.body).on('click', '.slamp-mfp-close', _close);
                } else {
                    //console.log("MagnificPopup doesn't exists");
                    return false;
                }
            },
            mp: mp
        }
    })(jQuery);
    window.SlampLightbox = SlampLightbox; //global function
    jQuery(document).ready(function ($) {
        SlampLightbox.init($('.video_header'));
    });
    //End script for opne vimeo video on popup


    $('.tab').click(function () {
        $(".tab").removeClass("active");
        $(this).addClass("active");
        jQuery('.tab-content').hide();
        jQuery('html, body').animate({ scrollTop: 0 }, 'slow');
        jQuery('#' + $(this).attr('data-tab')).show();
    });

    //Script for disabled product image link for bundle peoducts
    $(function () {
        $('.bundled_product_image a.image.zoom').click(function (e) {
            e.preventDefault();
        });
    });
    //Script for disabled product image link for bundle peoducts

    //COVID-19 message
    $('#get-started').on('click', function () {
        $sidenav = $('#popup-container');
        return $sidenav.addClass('open');
    });
    $('#popup-container').find('.close').on('click', function () {
        return $('#popup-container').removeClass('open');
    });
    var windowwidth = jQuery(window).width();
    if (jQuery('body').hasClass('page-id-658125') && windowwidth <= 767) {
        jQuery(function () {
            jQuery("<div id='secondary_nav_select' class='dropdown-custom'><select class='form-control dropdown-custom status_tabs' style='width:100%'></select>").insertAfter(".secondary-menu-class");
            jQuery("<option />", {
                "value": '',
                "text": 'Select Bundles'
            }).appendTo("#secondary_nav_select select");

            jQuery(".secondary-menu-class li a").each(function () {
                var el = jQuery(this);
                jQuery("<option />", {
                    "value": el.attr('href'),
                    "text": el.find('.menu-image-title').text()
                }).appendTo("#secondary_nav_select select");
            });
        });
        setTimeout(function () {
            var seldd = jQuery('body.page-id-658125 #secondary_nav_select select');
            seldd.on('change', function (event) {
                event.preventDefault();
                var t = jQuery(this).val();
                // console.log(window.location.protocol + '//' + window.location.hostname + '/'+ t);
                window.location.href = t;
                return false;
            });
        }, 500);
    }
    if (jQuery('body').hasClass('page-id-352') && windowwidth <= 767) {
        jQuery(function () {
            jQuery("<div id='secondary_nav_select' class='dropdown-custom'><select class='form-control dropdown-custom status_tabs' style='width:100%'></select>").insertAfter(".secondary-menu-class");
            jQuery("<option />", {
                "value": '',
                "text": 'Select Bundles'
            }).appendTo("#secondary_nav_select select");

            jQuery(".secondary-menu-class li a").each(function () {
                var el = jQuery(this);
                jQuery("<option />", {
                    "value": el.attr('href'),
                    "text": el.find('.menu-image-title').text()
                }).appendTo("#secondary_nav_select select");
            });
        });
        setTimeout(function () {
            var seldd = jQuery('body.page-id-352 #secondary_nav_select select');
            seldd.on('change', function (event) {
                event.preventDefault();
                var t = jQuery(this).val();
                // console.log(window.location.protocol + '//' + window.location.hostname + '/'+ t);
                window.location.href = t;
                return false;
            });
        }, 500);
    }

    //cm-custom-script.js
    //Review valition and submit using AJAX
    if (jQuery('form[name=cmr_new_review]').length > 0) {
        jQuery('.cmr_addReview_button, .cmr_formContainer span.close, .cmr_review_form_headline').hide();
        jQuery('input[name=cmr_add_new_review]').after('<div class="cm_custom_notice" style="display:none;"></div>');
        jQuery('input[name=cmr_add_new_review]').after('<div id="cm_loader"><div class="loader" style="display:none;"></div></div>');
        jQuery('#cmr_review_title').attr('placeholder', 'Review Title');
        jQuery('#cmr_review_content').attr('placeholder', 'Review Content');
        jQuery('#cmr_user_name').attr('placeholder', 'First name and Last name');
        jQuery('label[for=cmr_user_name]').html('Username');
        jQuery('label[for=cmr_review_content]').html('Review Content');

        var i = jQuery('#primary main.site-main > article').attr('id');
        var res = i.split("-");
        jQuery('input[type=hidden].crm_postid').val(res[1]);
    }

    jQuery('form[name=cmr_new_review]').submit(function (event) {
        event.preventDefault();
        var t = jQuery(this);
        var form = jQuery(this).serialize();
        jQuery('#cm_loader > div.loader').show();
        jQuery('.cm_custom_notice').hide();
        jQuery.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: form,
        })
            .done(function (response) {
                if (response.status == true) {
                    jQuery('.cm_custom_notice').html('Thank you for leaving your valuable feedback!');
                    jQuery('.cm_custom_notice').removeClass('cm_error');
                    jQuery('.cm_custom_notice').addClass('cm_success');
                    t.find("input[type=text], input[type=email], textarea").val("");
                    t.find('input[type=radio]').prop("checked", false);
                    t.find('div.rating-stars').children('label').removeClass('checked');
                } else {
                    alert('Please verify captcha');
                    jQuery('.cm_custom_notice').removeClass('cm_success');
                    jQuery('.cm_custom_notice').addClass('cm_error');
                }
                jQuery('#cm_loader').hide();
                jQuery('.cm_custom_notice').show();
            })
            .fail(function (response) {
                jQuery('.cm_custom_notice').removeClass('cm_success');
                jQuery('.cm_custom_notice').addClass('cm_error');
                jQuery('.cm_custom_notice').html('Something went wrong.');
                jQuery('#cm_loader').hide();
                jQuery('.cm_custom_notice').show();
            })
            .always(function (response) {
                jQuery('#cm_loader').hide();
            });
        return false;
    });
    //Review valition and submit using AJAX

    //Product single page review pagination using AJAX
    jQuery(document).on('click', '.cmr-pagination a.page-numbers', function (event) {
        var reqdiv = false;
        var i = jQuery('#primary main.site-main > article').attr('id');
        var res = i.split("-");
        var product_id = res[1];
        if (product_id == 150140) {
            product_id = jQuery(this).parents('ul').data('pid');
            var parentdiv = jQuery(this).parents('div.cmr_reviews_cust_container');
            reqdiv = true;
        } else {
            var parentdiv = jQuery('#cmr_reviews_list_' + product_id).parent('div');
        }
        var page_no = jQuery(this).data('page_no');
        jQuery.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: { action: 'pagination_cust', postid: product_id, cmr_page: page_no, reqdiv: reqdiv },
        })
            .done(function (response) {
                parentdiv.html(response.html);
            })
            .fail(function () {
            })
            .always(function () {
            });
        return false;
    });
    //Product single page review pagination using AJAX

    //Page review pagination using AJAX
    //$('#product-review-custom .cmr-pagination a.page-numbers').on('click', function(event) {
    jQuery(document).on('click', '#product-review-custom .cmr-pagination a.page-numbers', function (event) {
        var reqdiv = false;
        var i = $(this).parents('div.cmr-pagination').attr('id');
        var res = i.split("_");
        var product_id = res[1];
        if (product_id == 150140) {
            product_id = jQuery(this).parents('ul').data('pid');
            var parentdiv = jQuery(this).parents('div.cmr_reviews_cust_container');
            reqdiv = true;
        } else {
            var parentdiv = jQuery('#cmr_reviews_list_' + product_id).parent('div');
        }
        var page_no = jQuery(this).data('page_no');
        jQuery.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: { action: 'pagination_cust', postid: product_id, cmr_page: page_no, reqdiv: reqdiv },
        })
            .done(function (response) {
                parentdiv.html(response.html);
            })
            .fail(function () {
            })
            .always(function () {
            });
        return false;
    });


    var aromatherapy = jQuery('.aromatherapy-main');
    aromatherapy.owlCarousel({
        center: true,
        items: 1,
        loop: true,
        margin: 70,
        nav: true,
        dots: false,
        navText: ["<i class='fas fa-caret-left'></i>", "<i class='fas fa-caret-right'></i>"],
        responsive: {
            1350: {
                items: 3
            },
            991: {
                items: 2
            }
        }
    });

    // The Arixer Way New Page - Best Sellling Owl Slider
    var best_seeling = jQuery('.best-seeling ul');
    best_seeling.owlCarousel({
        center: false,
        items: 4,
        loop: true,
        margin: 20,
        autoplay:true,
        autoplayTimeout:3000,
        nav: true,
        dots: false,
        navText: ["<i class='fas fa-caret-left'></i>", "<i class='fas fa-caret-right'></i>"],
        responsive: {
            1350: {
                items: 4
            },
            991: {
                items: 3
            },
            767: {
                items: 2
            }
        }
    });

    var icon_box_slider = jQuery('.icon-box-slider ul');
    icon_box_slider.owlCarousel({
        center: true,
        items: 3,
        loop: true,
        margin: 10,
        nav: true,
        dots: false,
        navText: ["<i class='fas fa-caret-left'></i>", "<i class='fas fa-caret-right'></i>"],
        responsive: {
            1350: {
                items: 8
            },
            991: {
                items: 6
            },
            767: {
                items: 3
            }
        }
    });
    //Page review pagination using AJAX
    //cm-custom-script.js

    setTimeout(function () {
        jQuery('.support-toggle .elementor-toggle-item:first > div').trigger('click');
    }, 100);

    var advance_design_wrp = jQuery('.advance-design-wrp.owl-carousel > .elementor-container > .elementor-row > .elementor-column > .elementor-element-populated > .elementor-widget-wrap, .advance-design-wrp.owl-carousel > .elementor-container > .elementor-column > .elementor-element-populated');
    advance_design_wrp.owlCarousel({
        center: true,
        autoHeight: true,
        items: 1,
        loop: true,
        nav: false,
        dots: true,
        navText: ["<img src='/wp-content/themes/arizer-child/images/prev-wh.png'>", "<img src='/wp-content/themes/arizer-child/images/next-wh.png'>"],
    });


    

});




//After page load calculate sticky menu on product and accessories page
jQuery(window).on('load', function ($) {
    // jQuery('#custom_parent_id').val(jQuery('.variation_id').val());//BOGO 12-01-2021
    // console.log(jQuery('.variation_id').val());
     
    function free_product_id(){
        jQuery('#custom_parent_id').val(jQuery('.variation_id').val());
        //console.log(jQuery('.variation_id').val());
    }
    setTimeout(free_product_id, 50);


    if (jQuery(window).width() <= 991) {
        if (jQuery('.product_title_mobile').length < 1) {
            jQuery('.cp-popup').css('bottom', '0');
        }
    }
    var menuHeight = jQuery('.elementor-location-header').height();
    var secMenuHeight = jQuery('.secondary-menu-class').height();
    var totalHeight = parseInt(menuHeight) + parseInt(secMenuHeight);
    if (jQuery("#wpadminbar")[0]) {
        var wpMenuHeight = jQuery('#wpadminbar').height();
        var totalHeight = parseInt(menuHeight) + parseInt(secMenuHeight) + parseInt(wpMenuHeight);
    }
    jQuery('.fixedElement').css('top', (totalHeight + parseInt(30)));
    var windowTop = jQuery(window).scrollTop();
    if (windowTop >= 100) {
        jQuery('.accessories_sub_menu').css('top', (totalHeight + parseInt(30)));
    }

    jQuery(".expand-button.close_cart_mobile").click(function () {
        //console.log('click1');
        jQuery(".woocommerce.single-line-product .summary1.entry-summary1").css("display", "-webkit-inline-box");
        jQuery(".woocommerce.single-line-product .variations").css("display", "-webkit-inline-box");
        jQuery(".woocommerce.single-line-product .variations_form.cart .variations tbody").css("display", "-webkit-inline-box");
        jQuery(".woocommerce.single-line-product .summary1.entry-summary1.bundles_oneline .starting_from").css("display", "block");
        jQuery(".woocommerce.single-line-product .single_variation_wrap").css("visibility", "hidden");
        jQuery(".woocommerce.single-line-product .single_variation_wrap").css("display", "-webkit-inline-box");
        jQuery(".woocommerce.single-line-product .variations_form.cart").css("display", "none");
        jQuery(".woocommerce.single-line-product .product").css("text-align", "center");
        jQuery(".expand-button.open_cart_mobile").css("display", "block");
        jQuery(".expand-button.close_cart_mobile").css("display", "none");

        jQuery(".woocommerce.single-line-product .bundles_oneline form.cart div.cart.bundle_data").css("display", "none");
        jQuery(".woocommerce.single-line-product .bundles_oneline form.cart").css("display", "none");
        jQuery(".woocommerce.single-line-product .bundles_oneline .viewSubBundleProductModal ").css("display", "none");
        jQuery(".woocommerce.single-line-product .bundles_oneline .popup_mobile_add_to_cart ").css("display", "none");
        jQuery(".woocommerce.single-line-product").css('background-color', '');

    });
    if (jQuery(window).width() <= 1025) {

        const $menu = jQuery('.woocommerce.single-line-product');
        jQuery(document).mousedown(function (e) {
            if (!$menu.is(e.target) && $menu.has(e.target).length === 0) // ... nor a descendant of the container
            {
                //console.log('click2');
                jQuery(".woocommerce.single-line-product").css('background-color', '');
                jQuery(".woocommerce.single-line-product .summary1.entry-summary1").css("display", "-webkit-inline-box");
                jQuery(".woocommerce.single-line-product .variations").css("display", "-webkit-inline-box");
                jQuery(".woocommerce.single-line-product .variations_form.cart .variations tbody").css("display", "-webkit-inline-box");
                jQuery(".woocommerce.single-line-product .single_variation_wrap").css("visibility", "hidden");
                jQuery(".woocommerce.single-line-product .single_variation_wrap").css("display", "-webkit-inline-box");
                jQuery(".woocommerce.single-line-product .variations_form.cart").css("display", "none");
                jQuery(".woocommerce.single-line-product .product").css("text-align", "center");
                jQuery(".expand-button.open_cart_mobile").css("display", "block");
                jQuery(".expand-button.close_cart_mobile").css("display", "none");
                jQuery(".woocommerce.single-line-product .bundles_oneline form.cart div.cart.bundle_data").css("display", "none");
                jQuery(".woocommerce.single-line-product .bundles_oneline form.cart").css("display", "none");
                jQuery(".woocommerce.single-line-product .bundles_oneline .viewSubBundleProductModal ").css("display", "none");
                jQuery(".woocommerce.single-line-product .bundles_oneline .popup_mobile_add_to_cart ").css("display", "none");
                jQuery(".woocommerce.single-line-product").css('background-color', '');
            }
        });
        jQuery(".woocommerce.single-line-product .product, .expand-button.open_cart_mobile").click(function (event) {
            //console.log('click3');
            jQuery(".woocommerce.single-line-product").css('background-color', '#232323');
            jQuery(".woocommerce.single-line-product .summary1.entry-summary1").css("display", "block");
            jQuery(".woocommerce.single-line-product .summary1.entry-summary1.bundles_oneline .starting_from").css("display", "none");
            jQuery(".woocommerce.single-line-product .variations").css("display", "block");
            jQuery(".woocommerce.single-line-product .variations_form.cart .variations tbody").css("display", "-webkit-inline-box");
            jQuery(".woocommerce.single-line-product .product").css("text-align", "center");
            jQuery(".woocommerce.single-line-product .single_variation_wrap").css("visibility", "visible");
            jQuery(".woocommerce.single-line-product .single_variation_wrap").css("display", "block");
            jQuery(".woocommerce.single-line-product .variations_form.cart").css("display", "block");
            jQuery(".expand-button.open_cart_mobile").css("display", "none");
            jQuery(".expand-button.close_cart_mobile").css("display", "block");
            jQuery(".woocommerce.single-line-product .bundles_oneline form.cart div.cart.bundle_data").css("display", "block");
            jQuery(".woocommerce.single-line-product .bundles_oneline form.cart").css("display", "block");
            jQuery(".woocommerce.single-line-product .bundles_oneline .viewSubBundleProductModal ").css("display", "block");
            jQuery(".woocommerce.single-line-product .bundles_oneline .popup_mobile_add_to_cart ").css("display", "block");
            //event.stopPropagation();
        });
    }

    //cm-custom-script
    if (jQuery('form[name=cmr_new_review]').length > 0) {
        jQuery('form[name=cmr_new_review]').append('<input type="hidden" name="action" value="cm_addreview">');
    }
    jQuery('.cmr_addReview_button').click();
    //cm-custom-script

    //BOGO
    if (localStorage.getItem("bogo_product_id") != null) {
        if (jQuery('#is_bogo_product').val() == 1 && jQuery("body").hasClass("postid-" + localStorage.getItem('bogo_product_id'))) {
            jQuery('#fixedElement_pro').addClass('block');
            jQuery('#claim_free_product').addClass('block');
        }
    }
    //BOGO
});
//After page load calculate sticky menu on product and accessories page


function productFirstTabSlide(allPanels) {
    jQuery(allPanels).each(function () {
        if (!jQuery(this).children('.variations_form')[0]) {
            jQuery(this).first().parent().find('.item_suffix').removeClass('item_suffix');
        }
    });
}

function refreshSidebarCartSection() {
    jQuery('#cartopen').on('click', function () {
        jQuery('body').addClass('no-scroll');
        jQuery('#mySidebar').show();
        jQuery('.sidebar').addClass('cart-sidebar');
        jQuery('#cart__container').show();
        jQuery(".cws-cart").css("bottom", jQuery(".cart-collaterals").height());
        var tariff_height = jQuery(".cart_tariff_free").height()+55;
        //console.log("tariff_height"+tariff_height);
        //jQuery('.sidebar.cart-sidebar .cws-cart').css("top",tariff_height);
    });
    jQuery('.open_view_cart, .added_to_cart').on('click', function () {
        jQuery(".dialog-form.ui-dialog-content").dialog('close');
        jQuery('.remodal-close').trigger('click');
        jQuery('#cartopen').trigger('click');
    });
    jQuery(".cws-cart").css("bottom", jQuery(".cart-collaterals").height());
}



//Hide / Show apply coupon and shipping calculation
function refreshCouponShippingAddress() {
    jQuery('.shipping-calculator-button').on('click', function (e) {
        e.stopPropagation();
        //jQuery('.shipping-calculator-form').slideToggle( 1000 );
        jQuery('.woo-wsc-coupon').hide();
        //jQuery( document.body ).trigger( 'country_to_state_changed' );
        return false;
    });
    jQuery('.woo-wsc-coupon-trigger').on('click', function (e) {
        e.stopPropagation();
        jQuery('.woo-wsc-coupon').slideToggle('slow');
        //jQuery( '.shipping-calculator-form' ).hide();
        return false;
    });
}

/* Review page pagination - START */
jQuery(document).on('click', '.device_review .wcpr-page-numbers', function () {
//jQuery(".device_review .wcpr-page-numbers").on('click', function () { 
    var device_icon = jQuery('.device_icon').val();
    var device_selected_title = jQuery('.device_selected_title').val();
    setTimeout(function() {
        jQuery('.cm_single_review_zero_selection').append("<div class='device_icon'><span><img src='"+device_icon+"'></span><h3>"+device_selected_title+"</h3></div>");
    }, 4000);
});
/* Review page pagination - END */

/* Solo2 title equal height - START */
jQuery(window).on('elementor/frontend/init', function () {
    elementorFrontend.hooks.addAction('frontend/element_ready/global', function () {

        function equalHeight() {
            var maxHeight = 0;

            jQuery('.title-equal-height').css('height', 'auto').each(function () {
                maxHeight = Math.max(maxHeight, jQuery(this).outerHeight());
            });

            jQuery('.title-equal-height').height(maxHeight);
        }

        equalHeight();
        jQuery(window).on('resize', equalHeight);
    });
});
/* Solo2 title equal height - END */