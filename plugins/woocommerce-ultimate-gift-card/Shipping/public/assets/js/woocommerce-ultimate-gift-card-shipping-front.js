jQuery(document).ready(function(){

	if ( mwb_custom.pricing_type == 'mwb_wgm_variable_price' ) {
        var price = jQuery( '#mwb_wgm_price option:selected' ).val();
        var currency = mwb_custom.currency;
        jQuery( '.mwb-cgc-pro-price' ).html( currency + price);
    }

    jQuery( '#mwb_wgm_send_date' ).change( function(){
        var send_date = jQuery("#mwb_wgm_send_date").val();
        jQuery.ajax({
            method: "POST",
            url: mwb_custom.ajaxurl,
            data: {
                'action': 'mwb_cgc_get_expiry_date_format',
                'send_date': send_date
            },
            success: function(response) {
             jQuery( '.mwb-cgc-expiry' ).html( '<label>ED: </label>' + response );
            }
        });
    });
  
    // Append Image Src to the Preview
    jQuery('.mwb_cgc_choose_img').click(function(){
      
        var img_src = jQuery(this).prop('src');
        jQuery('.mwb_cgc_preview_image').attr('src', img_src);
        var selected_img = jQuery(this).data('img');
        jQuery('#selected_image').val(selected_img);
        jQuery("#uploaded_image_value").val(selected_img);
                jQuery.ajax({
                method: "POST",
                url: mwb_custom.ajaxurl,
                data: {
                    'action': 'mwb_cgc_admin_uploads_name',
                    'image_name': img_src
                },
                success: function(response) {
                 console.log("image name reached");
                }
             });
    });

    jQuery( document ).on(
        'change',
        '.mwb_wgm_price',
        function(){
            var price = jQuery( '.mwb_wgm_price' ).val();
            var decimal_price = price;
            var currency = mwb_custom.currency;
            jQuery( '.mwb-cgc-pro-price' ).html( currency + decimal_price );
        }
    );

    //Append Gift Mesage to the Email Template's Preview
    jQuery(document).on('change','#mwb_wgm_message',function(){
        var message = jQuery('#mwb_wgm_message').val();
        jQuery('.mwb-cgc-gift-content').html(message);
    });

    //Append From Name to the Email Template's Preview
    jQuery('#mwb_wgm_from_name').change(function(){
        var from = jQuery('#mwb_wgm_from_name').val();
        jQuery('.mwb_cgc_from_name').html(from);
    });

    //Append the value of select price to one input hidden field
    jQuery('.mwb_cgc_price_button').click(function(){
        jQuery('.mwb_wgm_price_select').val(jQuery(this).val());
        var price = jQuery( this ).val();
        var decimal_price = price;
        var currency = mwb_custom.currency;
        jQuery( '.mwb-cgc-pro-price' ).html( currency + decimal_price );

        //add active class to curreent button and remove same class from other siblings
        jQuery(this).siblings('input').removeClass('active').end().addClass('active');

    });

    //Append uploaded image to the Required DIV
    jQuery('#mwb_cgc_upload_img').change(function(){
    var formData = new FormData();
    formData.append('file', jQuery('input[type=file]')[0].files[0]);
    formData.append('action', 'mwb_cgc_upload_own_img');
    var img_name = jQuery('input[type=file]')[0].files[0]['name'];
    var img_path = jQuery('#upload_path').val();
    console.log(img_name+" "+img_path);

    jQuery.ajax({
        url: mwb_custom.ajaxurl, 
        type: "POST",  
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if(response.result == true){
                jQuery('.mwb_cgc_preview_image').attr('src', img_path+'/cgw_own_img/'+img_name);
            }
        }
    });
  });
});
