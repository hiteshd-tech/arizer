/*
* CUSTOMER FUNCTION
*/
(function ($) {
    //Open bundle product popup when click on add to cart button
    $('.viewSubBundleProductModal').on('click',function () {
        var proID = $(this).attr('data-id');
        console.log(proID);
        var $info = $("#modal_bundle_product_"+proID);
        $info.dialog({
            'dialogClass'   : 'wp-dialog',
            'modal'         : true,
            'autoOpen'      : false,
            'closeOnEscape' : true,
            'width': 'auto',
        });
        $info.dialog('open');
    });
    $('.bundle_option').on('click', function(){
        var id = $(this).val();
        $('.viewSubBundleProductModal').attr('data-id', id);
        $('.single-line-product').hide();
        $('.bundle_option').val(id);
        $('#single_line_product_view_'+id).show();
    });
    //Open bundle product popup when click on add to cart button

    $(".input-text.qty.text").bind('keyup mouseup', function() {
        var value = $(this).val();
        $("#product_quantity").val(value)
    });

    //Start script for add to cart using AJAX on bundle page
    $('button.single_add_to_cart_button').click(function(e) {
        e.preventDefault();
        var $button = $(this);
        if( $button.hasClass('loading') ) return;
        var $form = $button.closest("form"),
            var_id = $form.find('input[name=variation_id]').val(),
            item = {},
            post_data = {},
            is_valid = true,
            has_item = false;
        $('.ajaxerrors').remove();
        if( $form.hasClass("variations_form") ){
            $form.find('select[name^=attribute],input[name^=attribute]:checked').each(function() {
                var $this = $(this);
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
                var $input = $(this);
                post_data[$input.attr("name")] = $input.val();
                if( !post_data[$input.attr("name")] ){
                    is_valid = false;
                }
            });
        }
        if (!is_valid) {
            //console.log( post_data )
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
            var $input = $(this);
            post_data[$input.attr("name")] = $input.val();
        });
        $('body').trigger( 'adding_to_cart', [$button, post_data] );
        $.post( ajax_object.ajax_url, post_data, function(response) {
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
                /*jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                if ($button.parent().find('.added_to_cart').size() === 0) {
                    $button.after(' <a href="javascript:;" class="added_to_cart view-cart-wc wc-forward open_view_cart" title="cart">View Cart</a>');
                }*/
                $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
                //BOGO
                if($('#is_bogo_product').val() == 1) {
                    localStorage.setItem('bogo_product_id', variation_id);
                    //jQuery('#fixedElement_pro').slideDown('slow');
                    $('.fixedElement_pro').removeClass('none');
                    $('.fixedElement_pro').addClass('block');
                    jQuery('#claim_free_product').addClass('block');//BOGO
                }//BOGO
            }
        });
    });
    //End script for add to cart using AJAX on bundle page

    //BOGO
    $('#claim_free_product').on('click', function(e) {//BOGO
        $('.fixedElement').removeClass('active_mobile');
        $('.fixedElement_pro').removeClass('none');
        $('.fixedElement_pro').addClass('block');
    });

    //BOGO
    $('button.single_add_to_cart_button2').click(function(e) {
        e.preventDefault();
        var $button = $(this);
        if( $button.hasClass('loading') ) return;
        var $form = $button.closest("form"),
            var_id = $form.find('input[name=variation_id]').val(),
            item = {},
            post_data = {},
            is_valid = true,
            has_item = false;
        $('.ajaxerrors').remove();
        if( $form.hasClass("variations_form") ){
            $form.find('select[name^=attribute],input[name^=attribute]:checked').each(function() {
                var $this = $(this);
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
                var $input = $(this);
                post_data[$input.attr("name")] = $input.val();
                if( !post_data[$input.attr("name")] ){
                    is_valid = false;
                }
            });
        }
        if (!is_valid) {
            //console.log( post_data )
            return;
        }
        $button.removeClass('added');
        $button.append('<span class="loader"></div>');
        var product_id = Number( $form.find("[name='add-to-cart']").val() );
        var variation_id =  Number( $form.find("input[name='variation_id']").val() );
        var parent_id = $('#parent_id').val();
        var custom_parent_id = $('#custom_parent_id').val();
        if( isNaN(variation_id)) variation_id = 0;
        var quantity = Number( $form.find("input[name='quantity']").val() );
        post_data["action"] = variation_id ? "bodycommerce_ajax_add_to_cart_woo_bogo" : "bodycommerce_ajax_add_to_cart_woo_bogo";
        post_data["product_id"] = product_id;
        post_data["variation_id"] = variation_id;
        post_data["parent_id"] = parent_id;
        post_data["custom_parent_id"] = custom_parent_id;
        post_data["quantity"] = quantity;
        if( has_item ){
            post_data["variation"] = item;
        }
        $form.find("input[name^='bundle_variation_id_'],input[name^='bundle_quantity_']").each(function(){
            var $input = $(this);
            post_data[$input.attr("name")] = $input.val();
        });
        $('body').trigger( 'adding_to_cart', [$button, post_data] );
        $.post( ajax_object.ajax_url, post_data, function(response) {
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
                $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
            }
        });


    });
    //BOGO

    //Bundle products script
    $('.bundle_option_new').on('change', function(){
        var proId = $(this).val();
        $('.bundle_product').hide();
        $('#single_line_product_view_'+proId).show();
    });

    $('.viewSubBundleProductModal2').on('click', function(){
        var proId = $(this).attr('data_pro_id');
        console.log(proId);
        $('.wcqv_contend2_'+proId).find('form').show();
        $('.wcqv_contend2_'+proId).find('.variations_form').show();
        $('.wcqv_contend2_'+proId).find('.bundle_data_'+proId).show();
        $('.wcqv_contend2_'+proId).show();
        //open modal 
        var inst  = $('[data-remodal-id=modal2_'+proId+']').remodal();
        var state = inst.getState();
        if(state == 'closed'){
            inst.open();
        }
        $('.remodal3_'+proId).show();
    });
    $('.bundle_option_modal').on('change', function(){
        var proId = $(this).val();
        $('.bundle_option').val(proId);
        $('.bundle_option').trigger('change');
        $('.bundle_option_modal').val(proId);
        $('#add_to_Cat_btn_'+proId).trigger('click');
    });
    //Bundle products script
    
}(jQuery));

function refreshOpenCartSection() {
    console.log('Recall Cart Custom js');
    jQuery('.open_view_cart').on('click', function(){
        jQuery(".dialog-form.ui-dialog-content").dialog('close');
        jQuery('.remodal-close').trigger('click');
        jQuery('#cartopen').trigger('click');
    });
}

//Hide / Show apply coupon and shipping calculation
function refreshCouponShippingAddressCustom() {
    console.log('Apply Coupon Custom js');
    jQuery('.shipping-calculator-button').on('click', function(e){
        e.stopPropagation();
        jQuery('.shipping-calculator-form').slideToggle( 1000 );
        jQuery( '.woo-wsc-coupon' ).hide();
        jQuery( document.body ).trigger( 'country_to_state_changed' );
    });
    jQuery('.woo-wsc-coupon-trigger').on('click', function(e){
        e.stopPropagation();
        jQuery( '.woo-wsc-coupon' ).slideToggle( 'slow' );
        jQuery( '.shipping-calculator-form' ).hide();
    });
}