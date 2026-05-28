jQuery(document).ready(function ($) {
    //After update cart ajax call back function
    $( document.body ).on( 'updated_cart_totals', function(){
        $('.woo-wsc-coupon-trigger').hide();
        $(".cws-cart").css("bottom", jQuery(".cart-collaterals").height());
    });
    //After update cart ajax call back function

    // On add to cart
    $(document.body).on('added_to_cart', function () {
        if ($('.cws-cart').find('.elementor-widget-woocommerce-menu-cart').length) {
            $('#mySidebar .cart-empty.woocommerce-info').hide();
        } else {
            $('#mySidebar .cart-empty.woocommerce-info').show();
        }        
    });

    //Start apply coupon code ajax function
    jQuery(document).on('click','.woo-wsc-coupon-submit',function($form){
        var coupon      = $('#coupon_code');
        var coupon_code = (coupon.val()).trim();
        var $text_field = $( '#coupon_code' );
        var cart = this;
        if(!coupon_code.length){
            return;
        }
        $('.woo-wsc-coupon-trigger').trigger('click');
        $(this).addClass('active');
        var data = {
            security: cart_qty_ajax.apply_coupon_nonce,
            coupon_code: coupon_code
        }
        $.ajax({
            url: wc_cart_fragments_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'apply_coupon' ),
            type: 'POST',
            data: data,
            dataType: 'html',
            success: function(response){
                $( '.woocommerce-error, .woocommerce-message, .woocommerce-info' ).remove();
                show_notice( response );
                $('#coupon_code').val('');
                $('.woo-wsc-coupon').removeClass('active');
                    
                setTimeout(function(){
                    update_cart();
                },2000);
            },
            complete: function(){
                $('.xoo-wsc-block-cart').hide();
                $text_field.val( '' );
            }
        });
    });
    //End apply coupon code ajax function

    //Start remove coupon code using ajax function
    $(document).on('click','.xoo-wsc-remove-coupon',function(e){
        var coupon = $(this).attr('data-coupon');
        var $wrapper = $( e.currentTarget ).closest( '.cart_totals' );
        var $text_field = $( '#coupon_code' );
        var cart     = this;
        if(!coupon.length){
            e.preventDefault();
        }
        $(this).css("pointer-events","none");
        block( $wrapper );
        var data = {
            security: cart_qty_ajax.remove_coupon_nonce,
            coupon: coupon
        }
        $.ajax({
            url: wc_cart_fragments_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'remove_coupon' ),
            type: 'POST',
            data: data,
            success: function(response){
                $( '.woocommerce-error, .woocommerce-message, .woocommerce-info' ).remove();
                show_notice( response );
                $('#coupon_code').val('');
                setTimeout(function(){
                    update_cart();
                },2000);
            },
            complete: function(){
                $('.xoo-wsc-block-cart').hide();
                $text_field.val( '' );
            }
        });
    });
    //End remove coupon code using ajax function

    //Start function for remove single item from sidebar cart using ajax
    jQuery(document).on('click','.woo_remove_item',function(e){
        block_cart_load();
        e.stopPropagation();
        var product_id = $(this).data('product_id');
        var item_key = $(this).attr('data-item_key');
        var lan = jQuery('.current_language').val();
        $('#quantity_'+item_key).val(0);
        jQuery.ajax({
            type: 'POST',
            dataType: 'json',
            url: wc_add_to_cart_params.ajax_url,
            data: {
                action: "product_remove",
                product_id: product_id,
                cart_item_key: item_key
            },
            success: function(response) {
                if(lan == "en"){
                    $msg = '<div class="woocommerce-message" role="alert">Cart item removed successfully.</div>';
                } else if(lan == "fr"){
                    $msg = "<div class='woocommerce-message' role='alert'>L'article du panier a été supprimé avec succès.</div>";
                }  else if(lan == "de"){
                    $msg = '<div class="woocommerce-message" role="alert">Warenkorbartikel erfolgreich entfernt.</div>';
                }  else if(lan == "it"){
                    $msg = '<div class="woocommerce-message" role="alert">Cart item removed successfully.</div>';
                }  else if(lan == "es"){
                    $msg = '<div class="woocommerce-message" role="alert">Artículo del carrito eliminado exitosamente.</div>';
                }else {
                    $msg = '<div class="woocommerce-message" role="alert">Cart item removed successfully.</div>';
                }
                show_notice($msg);
                $('#cart_item_'+product_id).fadeOut('slow');
                //BOGO
                if(localStorage.getItem("bogo_product_id") != null) {
                    if( jQuery("#cart_item_"+localStorage.getItem('bogo_product_id')).length > 0 && localStorage.getItem("bogo_product_id") == product_id ) {
                        localStorage.removeItem('bogo_product_id');
                        jQuery('#fixedElement_pro').removeClass('block').addClass('none');
                        jQuery('#claim_free_product').removeClass('block').addClass('none');
                    }
                }
                //BOGO
                setTimeout(function(){
                    jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                    if($('.woocommerce-checkout').length > 0){
                        jQuery( 'body' ).trigger( 'update_checkout' );
                    }
                    unblock_cart_load();
                },2000);
            }
        });
        setTimeout(function(){
            $('.woocommerce-message').delay(2000).fadeOut();
        },3000);
    });
    //End function for remove single item from sidebar cart using ajax

    var show_notice = function( html_element, $target ) {
        if ( ! $target ) {
            $target = $( '.woocommerce-notices-wrapper:first' ) || $( '.cart-empty' ).closest( '.woocommerce' ) || $( '.woocommerce-cart-form' );
        }
        console.log($target);
        $target.prepend( html_element );
    };

    var unblock = function( $node ) {
        $node.removeClass( 'processing' ).unblock();
    };

    var block = function( $node ) {
        if ( ! is_blocked( $node ) ) {
            $node.addClass( 'processing' ).block( {
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            } );
        }
    };

    var update_cart = function(){
        $("[name='update_cart']").prop("disabled", false);
        $( "[name='update_cart']" ).trigger( "click" );
        // return true;
    }

    var is_blocked = function( $node ) {
        return $node.is( '.processing' ) || $node.parents( '.processing' ).length;
    };

    //Block Cart
    function block_cart_load(){
        $('.cws-cart').addClass('woo-wsc-updating');
    }

    //Unblock cart
    function unblock_cart_load(){
        $('.cws-cart').removeClass('woo-wsc-updating');
    }

});//End function

//Start function for update cart quentity using ajax
jQuery( function( $ ) {
    if ( ! String.prototype.getDecimals ) {
        String.prototype.getDecimals = function() {
            var num = this,
                match = ('' + num).match(/(?:\.(\d+))?(?:[eE]([+-]?\d+))?$/);
            if ( ! match ) {
                return 0;
            }
            return Math.max( 0, ( match[1] ? match[1].length : 0 ) - ( match[2] ? +match[2] : 0 ) );
        }
    }
    // Quantity "plus" and "minus" buttons
    $( document.body ).on( 'click', '.plus, .minus', function() {
        var $qty        = $( this ).closest( '.quantity' ).find( '.qty'),
            currentVal  = parseFloat( $qty.val() ),
            max         = parseFloat( $qty.attr( 'max' ) ),
            min         = parseFloat( $qty.attr( 'min' ) ),
            step        = $qty.attr( 'step' );
        var lan = jQuery('.current_language').val();
        //console.log("currrent Language:-" + lan);
        
        // Format values
        if ( ! currentVal || currentVal === '' || currentVal === 'NaN' ) currentVal = 0;
        if ( max === '' || max === 'NaN' ) max = '';
        if ( min === '' || min === 'NaN' ) min = 0;
        if ( step === 'any' || step === '' || step === undefined || parseFloat( step ) === 'NaN' ) step = 1;

        // Change the value
        if ( $( this ).is( '.plus' ) ) {
            if ( max && ( currentVal >= max ) ) {
                $qty.val( max );
            } else {
                $qty.val( ( currentVal + parseFloat( step )).toFixed( step.getDecimals() ) );
            }
        } else {
            if ( min && ( currentVal <= min ) ) {
                $qty.val( min );
            } else if ( currentVal > 0 ) {
                $qty.val( ( currentVal - parseFloat( step )).toFixed( step.getDecimals() ) );
            }
        }
        var qty = $( this ).closest( '.quantity' ).find( '.qty').val();
        var c_key = jQuery(this).attr('c_key');
        // jQuery('.single-product').find('.qty').val(qty);
        //$('.fixedElement').find('.qty').val(qty);
        var product_id = jQuery(this).attr('proid');//BOGO
        var free_product = jQuery(this).attr('freeid');//BOGO
        if(c_key != '') {
            block_cart();
            jQuery.ajax({
                url:ajax_object.ajax_url,
                type:'POST',
                data:'action=change_qty&c_key='+c_key+'&qty='+qty+'&product_id='+product_id+'&free_product='+free_product,//BOGO
                success : function(response) {
                    console.log("lan"+lan);
                    if(lan == "en"){
                        $msg = '<div class="woocommerce-message" role="alert">Cart updated successfully.</div>';    
                    } else if(lan == "fr"){
                        $msg = '<div class="woocommerce-message" role="alert">Panier mis à jour avec succès.</div>';   
                    } else if(lan == "de"){
                        $msg = '<div class="woocommerce-message" role="alert">Warenkorb wurde erfolgreich aktualisiert.</div>';   
                    } else if(lan == "it"){
                        $msg = '<div class="woocommerce-message" role="alert">Carrello aggiornato con successo.</div>';   
                    } else if(lan == "es"){
                        $msg = '<div class="woocommerce-message" role="alert">Carrito actualizado exitosamente.</div>';   
                    } else{
                        $msg = '<div class="woocommerce-message" role="alert">Cart updated successfully.</div>';
                    }
                    
                    show_notice($msg);
                    setTimeout(function(){
                        if($('.woocommerce-checkout').length > 0){
                            jQuery( 'body' ).trigger( 'update_checkout' );
                        }
                        jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                    },1000);
                    setTimeout(function(){
                        unblock_cart();
                        $('.woocommerce-message').delay(2000).fadeOut();
                    },3000);
                }
            });
        }//End if
    });

    //Cart loader enable
    function block_cart(){
        $('.cws-cart').addClass('woo-wsc-updating');
    }

    //Cart loader disable
    function unblock_cart(){
        $('.cws-cart').removeClass('woo-wsc-updating');
    }
    var show_notice = function( html_element, $target ) {
        if ( ! $target ) {
            $target = $( '.woocommerce-notices-wrapper:first' ) || $( '.cart-empty' ).closest( '.woocommerce' ) || $( '.woocommerce-cart-form' );
        }
        console.log($target);
        $target.prepend( html_element );
    };
});
//End function for update cart quentity using ajax