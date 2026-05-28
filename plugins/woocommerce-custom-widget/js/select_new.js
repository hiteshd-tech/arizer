var stopCalling = false;
var page = 2;

/**/
(function ($) {
    //Start function for accessories page filter product on main categories
	$('.change_product_new').change(function () {
        block_cart();
        clear_modal();
        loader_show();
        var ajax_url =  ajax_object.ajax_url;
		var proArr = [];//Selected product array
        var catArr = [];//Selected category array
        $.each($("input[name='wpf_cat_new']:checked"), function() {
            catArr.push($(this).val());
        });
        //Tags
        if($(this).is(":checked")) {
            var tag = '<span class="tag_delete" id="tag_'+$(this).data('cat_id')+'">'+$(this).data('cat_name')+' <a href="javascript:;" class="delete_tags" data-tag_name="'+$(this).data('cat_id')+'"><i class="fas fa-times"></i></a></span>';
            $('.dynamic_tags').append(tag);
        } else {
            console.log('Unchecked');
            var tag = $(this).data('cat_id');
            $('#tag_'+tag).hide();
        }
        delete_tags();
        if(catArr.length>0)
        {
            $.each( catArr, function( key, value ) {
                $.each($("input[name='wpf_pro_new']:checked"), function() {
                    proArr.push($(this).val()+'-'+value);
                    console.log($(this).val()+'-'+value);
                });
            });
        }
        if(catArr.length>0 && proArr.length==0) {
            var catArr = [];//Selected category array
            $.each($("input[name='wpf_cat_new']:checked"), function() {
                catArr.push('arizer-air-'+$(this).val());
                catArr.push('air2-'+$(this).val());
                catArr.push('solo-'+$(this).val());
                catArr.push('solo2-'+$(this).val());
                catArr.push('argo-'+$(this).val());
                catArr.push('extreme-q-'+$(this).val());
                catArr.push('v-tower-'+$(this).val());
            });
            proArr = catArr;
        }
        if(proArr.length==0) {
            $.each($("input[name='wpf_pro_new']:checked"), function() {
                proArr.push($(this).val()+'-parts');
                proArr.push($(this).val()+'-power');
                proArr.push($(this).val()+'-cases-containers');
                proArr.push($(this).val()+'-merch');
                proArr.push($(this).val()+'-botanicals');
            });
        }
        $('#filter_accessory_new').val(proArr);
        jQuery('.rander_product2').find('.elementor-widget-container').html('');
        $.ajax({
			url: ajax_url,
			type: 'POST',
			dataType: 'html',
			data: {action: 'custom_cat_product_load', catarr: proArr, paged: 1, ppp: 20},
			success:function(response){
                loader_hide();
                $('.rander_product').html('');
                $(".rander_product").html(response);
                window.page = 2;
                if(response == '') {
                    $('.rander_product').html('<p>No more product available.</p>');
                }
                unblock_cart();
			}
		});
	});
    //End function for accessories page filter product on main categories

    //Start function for accessories page filter product on sub main categories
    $('.change_category_new').change(function () {
        block_cart();
        clear_modal();
        loader_show();
        var ajax_url =  ajax_object.ajax_url;
        var proArr = [];
        var catArr = [];
        $.each($("input[name='wpf_pro_new']:checked"), function() {
            proArr.push($(this).val());
        });
        //Tags
        if($(this).is(":checked")) {
            var tag = '<span class="tag_delete" id="tag_'+$(this).data('cat_id')+'">'+$(this).data('cat_name')+' <a href="javascript:;" class="delete_tags" data-tag_name="'+$(this).data('cat_id')+'"><i class="fas fa-times"></i></a></span>';
            $('.dynamic_tags').append(tag);
        } else {
            var tag = $(this).data('cat_id');
            $('#tag_'+tag).hide();
        }
        delete_tags();
        if(proArr.length>0)
        {
            $.each( proArr, function( key, value ) {
                $.each($("input[name='wpf_cat_new']:checked"), function() {
                    catArr.push(value+'-'+$(this).val());
                    console.log(value+'-'+$(this).val());
                });
            });
        }
        if(proArr.length==0) {
            $.each($("input[name='wpf_cat_new']:checked"), function() {
                catArr.push('arizer-air-'+$(this).val());
                catArr.push('air2-'+$(this).val());
                catArr.push('solo-'+$(this).val());
                catArr.push('solo2-'+$(this).val());
                catArr.push('argo-'+$(this).val());
                catArr.push('extreme-q-'+$(this).val());
                catArr.push('v-tower-'+$(this).val());
            });
        }
        if(catArr.length==0) {
            var proArr = [];
            $.each($("input[name='wpf_pro_new']:checked"), function() {
                proArr.push($(this).val()+'-parts');
                proArr.push($(this).val()+'-power');
                proArr.push($(this).val()+'-cases-containers');
                proArr.push($(this).val()+'-merch');
                proArr.push($(this).val()+'-botanicals');
            });
        }
        if(proArr.length>0 && catArr.length==0) {
            console.log('only product');
            catArr = proArr;
        }
        $('#filter_accessory_new').val(catArr);
        $('.new_layout').html('');
        $.ajax({
            url: ajax_url,
            type: 'POST',
            dataType: 'html',
            data: {action: 'custom_cat_product_load', catarr: catArr, paged: 1, ppp: 20},
            success:function(response){
                loader_hide();
                $(".rander_product").html(response);
                window.page = 2;
                if(response == '') {
                    $('.rander_product').html('<p>No more product available.</p>');
                }
                unblock_cart();
            }
        });
    });
    //End function for accessories page filter product on sub main categories

    var loader_show = function(){
        jQuery('.rander_product').parent().addClass('woo-wsc-updating');
    }
    var loader_hide = function(){
        jQuery('.rander_product').parent().removeClass('woo-wsc-updating');
    }
    var block_cart = function(){
        jQuery('.loader_ajax').show();
        $('.load_more_products').show();
        jQuery('.no_more_product').hide();
        return true;
    }
    var unblock_cart = function(){
        jQuery('.loader_ajax').hide();
        $('.rander_product').scrollTop(0);
        setTimeout(function(){
            jQuery.getScript("/wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart-variation.min.js");
            jQuery('.woocommerce-product-gallery').each( function() {
                jQuery( this ).wc_product_gallery();
            });
            console.log('Hide1');
        },2000);
        callbackAjaxAddCart();
    }
    var clear_modal = function() {
        jQuery('.variable_products').html('');
    }
    //Open product details modal on click Select options
    $(document).on('click', ".product_type_variable", function() {
        var product_id = $(this).data('product_id');
        var dialog;
        dialog = jQuery( "#dialog-form-"+product_id ).dialog({
            autoOpen: false,
            width: '60%',
            modal: true,
            responsive: true,
            draggable: false,
            responsive: true,
            close: function() {
                dialog.dialog( "close" );
            }
        });
        dialog.dialog( "open" );
        return false;
    });
    //Start script for load more product when click on load more button
    $(document).on('click', '.load_more_products', function() {
        block_cart();
        var ppp = 20;
        var catString = jQuery('#filter_accessory_new').val();
        var catArr = catString.split(',');
        jQuery.post(ajax_object.ajax_url, {
            action: 'custom_cat_product_load',
            paged: window.page,
            ppp: ppp,
            catarr: catArr,
        })
        .success(function(posts) {
            jQuery(".rander_product").append(posts);
            unblock_cart();
            if(posts == '') {
                $('.no_more_product').show();
                $('.no_more_product').html('<p>No more product available.</p>');
                $('.load_more_products').hide();
            }
            window.page++;
        });//End ajax
    });//End function
    //End script for load more product when click on load more button

    //Start script for reset product when uncheck category filter checkbox
    var delete_tags = function() {
        jQuery(".accessories-sidebar").hide();
        $('.delete_tags').on('click', function(){
            block_cart();
            console.log($(this).data('tag_name'));
            $('#tag_'+$(this).data('tag_name')).hide();
            $('#tag_'+$(this).data('tag_name')).removeAttr('id');
            $('#wpf_'+$(this).data('tag_name')).attr('checked', false);
            $('#wpf_'+$(this).data('tag_name')).trigger('change');
        });
    }
    //End script for reset product when uncheck category filter checkbox
}(jQuery));

//Start function to get cat slug from URL and fitler based on that
jQuery(window).on('load', function($) {
    var sPageURL = window.location.href;
    var sURLVariables = sPageURL.split('#');
    var  proSlug = '';
    if(sURLVariables[1] != undefined)
    {
        if(sURLVariables[1] == 'argo')//Argo
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        } else if(sURLVariables[1] == 'arizer-air-2')//Air II
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        } else if(sURLVariables[1] == 'arizer-air')//Air
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        } else if(sURLVariables[1] == 'arizer-solo-2')//Solo II
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        } else if(sURLVariables[1] == 'arizer-solo')//Solo
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        }  else if(sURLVariables[1] == 'arizer-extreme-q')//Extreme Q
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        }   else if(sURLVariables[1] == 'arizer-v-tower')//V-Tower
        {
            jQuery('.cat_'+sURLVariables[1]).trigger('click');
            return false;
        } else {
            jQuery('.rander_product').parent().addClass('woo-wsc-updating');
            var proSlug = sURLVariables[1];
            var ajax_url =  ajax_object.ajax_url;
            var catArr = [];
            jQuery.ajax({
                url: ajax_url,
                type: 'POST',
                dataType: 'html',
                data: {action: 'custom_cat_product_new_layout_view', slug: proSlug, paged: 1, ppp: 20, catarr: catArr },
                success:function(response){
                    jQuery('.rander_product').parent().parent().html(response);
                    jQuery('.rander_product').parent().removeClass('woo-wsc-updating');
                    jQuery('.loader_ajax').hide();
                    jQuery('.load_more_products').hide();
                    jQuery('.rander_product').scrollTop(0);
                }
            });
        }//End if
    }
});
//End function to get cat slug from URL and fitler based on that

//Start function for after load more products recall add to cart ajax function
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
        if( $form.hasClass("variations_form") ) {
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
//End function for after load more products recall add to cart ajax function