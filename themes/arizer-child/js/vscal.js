jQuery(document).ready(function ($) {
/* V-scale onchange - START */
    jQuery(".vscale_list").on('change', function () { 
        var vscale_name = jQuery(this).val();
        var vscale_cat = jQuery('.vscale_cat').val();
        console.log("vscale_postid"+vscale_cat);
        jQuery(".vscale_loader").css('display','block');
        jQuery.ajax({
            url: vscale_shorting.ajax_url,
            type: 'POST',
            data: {
                action  : 'vscale_shorting',
                vscale_name : vscale_name,
                vscale_cat : vscale_cat,
            },
            success : function( response ) {
                jQuery(".vscale_loader").css('display','none');
                jQuery('.vap_image_output').html(response);
            }
        })
    });
    /* V-scale onchange - END */
});