/**/
(function ($) {
	$('.change_product').change(function () {
        var ajax_url =  ajax_object.ajax_url;
		var proArr = [];//Selected product array
        var catArr = [];//Selected category array
        $.each($("input[name='wpf_cat']:checked"), function() {
            catArr.push($(this).val());
        });
        if(catArr.length>0)
        {
            $.each( catArr, function( key, value ) {
                $.each($("input[name='wpf_pro']:checked"), function() {
                    proArr.push(value+'-'+$(this).val());
                    console.log(value+'-'+$(this).val());
                });
            });
        }
        
        if(catArr.length>0 && proArr.length==0) {
            var catArr = [];//Selected category array
            $.each($("input[name='wpf_cat']:checked"), function() {
                catArr.push($(this).val()+'-'+'air');
                catArr.push($(this).val()+'-'+'air-ii');
                catArr.push($(this).val()+'-'+'solo');
                catArr.push($(this).val()+'-'+'solo-ii');
                catArr.push($(this).val()+'-'+'argo');
                catArr.push($(this).val()+'-'+'extreme-q');
                catArr.push($(this).val()+'-'+'v-tower');
            });
            proArr = catArr;
        }

        if(proArr.length==0) {
            $.each($("input[name='wpf_pro']:checked"), function() {
                // proArr.push($(this).val());
                proArr.push('botanicals-'+$(this).val());
                proArr.push('merch-'+$(this).val());
                proArr.push('power-'+$(this).val());
                proArr.push('parts-accessories-'+$(this).val());
                proArr.push('cases-containers-'+$(this).val());
            });
        }
        $('#filter_accessory').val(proArr);
        // $('.rander_product2').next().find('.rander_product').html('');
        jQuery('.rander_product2').find('.elementor-widget-container').html('');
    	$.ajax({
			url: ajax_url,
			type: 'POST',
			dataType: 'html',
			data: {action: 'custom_cat_product_filter', catarr: proArr, paged: 1, ppp: 10},
			success:function(response){
                // console.log(response);
				// $('.rander_product').html(response);
                $('.rander_product2').find('.elementor-widget-container').html(response);
                $('.rander_product').scrollTop(0);
                jQuery.getScript("/wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js");
                resetScrollpageFunction();
                callbackAjaxAddCart();
                jQuery( '.woocommerce-product-gallery').each( function() {
                    jQuery( this ).wc_product_gallery();
                });
			}
		});
	});

    $('.change_category').change(function () {
        var ajax_url =  ajax_object.ajax_url;
        //Main product array
        var proArr = [];
        var catArr = [];
        $.each($("input[name='wpf_pro']:checked"), function() {
            proArr.push($(this).val());
        });
        console.log('proArr');
        console.log(proArr);
        if(proArr.length>0)
        {
            $.each( proArr, function( key, value ) {
                $.each($("input[name='wpf_cat']:checked"), function() {
                    catArr.push($(this).val()+'-'+value);
                    console.log($(this).val()+'-'+value);
                });
            });
        }
        
        /*if(catArr.length==0) {
            var tempArr = ['argo','air','solo'];
            // $.each( tempArr, function( key, val ) {
                $.each($("input[name='wpf_pro']:checked"), function() {
                    catArr.push($(this).val());
                    console.log($(this).val());
                });
            // });
        }*/

        if(proArr.length==0) {
            $.each($("input[name='wpf_cat']:checked"), function() {
                catArr.push($(this).val()+'-'+'air');
                catArr.push($(this).val()+'-'+'air-ii');
                catArr.push($(this).val()+'-'+'solo');
                catArr.push($(this).val()+'-'+'solo-ii');
                catArr.push($(this).val()+'-'+'argo');
                catArr.push($(this).val()+'-'+'extreme-q');
                catArr.push($(this).val()+'-'+'v-tower');
                console.log($(this).val());
            });
        }

        if(proArr.length>0 && catArr.length==0) {
            console.log('only product');
            catArr = proArr;
        }
        $('#filter_accessory').val(catArr);

        $.ajax({
            url: ajax_url,
            type: 'POST',
            dataType: 'html',
            data: {action: 'custom_cat_product_filter', catarr: catArr, paged: 1, ppp: 10},
            success:function(response){
                // console.log(response);
                $('.rander_product').html(response);
                $('.rander_product2').find('.elementor-widget-container').html(response);
                $('.rander_product').scrollTop(0);
                jQuery.getScript("/wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js");
                resetScrollpageFunction();
                callbackAjaxAddCart();
                jQuery( '.woocommerce-product-gallery').each( function() {
                    jQuery( this ).wc_product_gallery();
                });
            }
        });
    });

	//Start script for add to cart product using ajax
    // var $warp_fragment_refresh = {
    //     url: wc_cart_fragments_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'get_refreshed_fragments' ),
    //     type: 'POST',
    //     success: function( data ) {
    //         if ( data && data.fragments ) {

    //             $.each( data.fragments, function( key, value ) {
    //                 $( key ).replaceWith( value );
    //             });

    //             $( document.body ).trigger( 'wc_fragments_refreshed' );
    //         }
    //     }
    // };
    $('.rander_product form.cart').on('submit', function (e)
    {
    	e.preventDefault();
        var $button = $(this);
        $('.entry-summary').block({
            message: null,
            overlayCSS: {
                cursor: 'none'
            }
        });
        var product_url = window.location,
            form = $(this);

        $.post(product_url, form.serialize() + '&_wp_http_referer=' + product_url, function (result)
        {
            var cart_dropdown = $('.widget_shopping_cart', result)
            // update dropdown cart
            $('.widget_shopping_cart').replaceWith(cart_dropdown);
            // update fragments
            $.ajax($warp_fragment_refresh);
            //After added product to cart add View Cart link after Add to cart button
            if ($button.parent().find('.added_to_cart').size() === 0) {
                $button.after(' <a href="' + window.location.protocol + '//' + window.location.hostname + '/checkout/" class="added_to_cart view-cart-wc wc-forward" title="cart">View Cart</a>');
            }
            $('.rander_product ').unblock();
        });
    });
    //End script for add to cart product using ajax
}(jQuery));

//After load more products recall add to cart ajax function
function callbackAjaxAddCart() {
    jQuery('button.single_add_to_cart_button').click(function(e) {

        e.preventDefault();

        var $button = jQuery(this);

        if( $button.hasClass('loading') ) return;

        var $form = $button.closest("form"),

            var_id = $form.find('input[name=variation_id]').val(),

            item = {},

            post_data = {},

            is_valid = true,

            has_item = false;

        jQuery('.ajaxerrors').remove();

        if( $form.hasClass("variations_form") ){

            $form.find('select[name^=attribute],input[name^=attribute]:checked').each(function() {

                var $this = jQuery(this);

                $this.removeClass('error');

                if ( !$this.val() ) {

                    $this.addClass('required error')

                    is_valid = false;

                } else {

                    item[$this.attr('name')] = $this.val();

                    has_item = true;

                }

            });

        }

        if( $form.hasClass("bundle_form") ){

            $form.find("select[name^='bundle_attribute_']").each(function(){

                var $input = jQuery(this);

                post_data[$input.attr("name")] = $input.val();

                if( !post_data[$input.attr("name")] ){

                    is_valid = false;

                }

            });

        }

        if (!is_valid) {

            console.log( post_data )

            return;

        }

        $button.removeClass('added');

        // $button.addClass('loading');

        $button.append('<span class="loader"></div>');

        var product_id = Number( $form.find("[name='add-to-cart']").val() );

        var variation_id =  Number( $form.find("input[name='variation_id']").val() );

        if( isNaN(variation_id)) variation_id = 0;

        var quantity = Number( $form.find("input[name='quantity']").val() );

        post_data["action"] = variation_id ? "bodycommerce_ajax_add_to_cart_woo" : "bodycommerce_ajax_add_to_cart_woo_single";

        post_data["product_id"] = product_id;

        post_data["variation_id"] = variation_id;

        post_data["quantity"] = quantity;

        if( has_item ){

            post_data["variation"] = item;

        }

        $form.find("input[name^='bundle_variation_id_'],input[name^='bundle_quantity_']").each(function(){

            var $input = jQuery(this);

            post_data[$input.attr("name")] = $input.val();

        });

        jQuery('body').trigger( 'adding_to_cart', [$button, post_data] );

        console.log( post_data )

        jQuery.post( ajax_object.ajax_url, post_data, function(response) {

            if (!response)

                return;

            var this_page = window.location.toString();

            this_page = this_page.replace('add-to-cart', 'added-to-cart');

            if (response.error && response.product_url) {

                window.location = response.product_url;

                return;

            }

            if (wc_add_to_cart_params.cart_redirect_after_add === 'yes') {

                window.location = wc_add_to_cart_params.cart_url;

                return;

            } else {

                $button.find('span').remove();

                $button.removeClass('loading');

                var fragments = response.fragments;

                var cart_hash = response.cart_hash;

                if (fragments) {

                    jQuery.each(fragments, function(key) {

                        jQuery(key).addClass('updating');

                    });

                }

                

                jQuery('.shop_table.cart, .updating, .cart_totals').fadeTo('400', '0.6').block({

                    message: null,

                    overlayCSS: {

                        opacity: 0.6

                    }

                });

                $button.addClass('added');

                if ($button.parent().find('.added_to_cart').size() === 0) {

                    // $button.after(' <a href="' + window.location.protocol + '//' + window.location.hostname + '/checkout/" class="added_to_cart view-cart-wc wc-forward" title="cart">View Cart</a>');
                    $button.after(' <a href="JAVASCRIPT:;" class="added_to_cart view-cart-wc wc-forward open_view_cart" title="cart">View Cart</a>');
                    refreshOpenCartSection();
                }

                if (fragments) {

                    jQuery.each(fragments, function(key, value) {

                        jQuery(key).replaceWith(value);

                    });

                }

                jQuery('.widget_shopping_cart, .updating').stop(true).css('opacity', '1').unblock();

                jQuery('.shop_table.cart').load(this_page + ' .shop_table.cart:eq(0) > *', function() {

                    jQuery('.shop_table.cart').stop(true).css('opacity', '1').unblock();

                    jQuery(document.body).trigger('cart_page_refreshed');

                });

                jQuery('.cart_totals').load(this_page + ' .cart_totals:eq(0) > *', function() {

                    jQuery('.cart_totals').stop(true).css('opacity', '1').unblock();

                });

            }

        });

    });
}