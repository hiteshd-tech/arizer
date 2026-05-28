jQuery(document).ready(function($) {
    $('._select_menu_field').hide();
    $('._banner_slider_shortcode_field').hide();
    if ($(".enable_secondary_menu").is(':checked'))
    {
    	$('._select_menu_field').show();
    }
    $('.enable_secondary_menu').change(function() {
        if(this.checked) {
        	$('._select_menu_field').show();
        } else {
        	$('._select_menu_field').hide();
        }
	});

	if ($(".product_page_slider").is(':checked'))
    {
    	$('._banner_slider_shortcode_field').show();
    }
	$('.product_page_slider').change(function() {
        if(this.checked) {
        	$('._banner_slider_shortcode_field').show();
        } else {
        	$('._banner_slider_shortcode_field').hide();
        }
	});

});