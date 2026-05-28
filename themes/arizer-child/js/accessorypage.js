//Reset global variable value after filter data
function resetScrollpageFunction() {
    window.stopCalling = false;
    window.page = 2;
    return;
}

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