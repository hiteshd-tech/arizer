jQuery(document).ready(function($) {
	//get_fb();

	jQuery('.close-slide').on('click', function(event) {
		var slide = jQuery('#floating-container').data('slide');
		if(slide == 'open'){
			jQuery('#floating-container').css('right', '-300px');
			jQuery('#floating-container').data('slide', 'close');
			jQuery(this).addClass('rotate360');
			jQuery(this).html('<span><</span>');
		}else{
			jQuery('#floating-container').css('right', '0px');
			jQuery('#floating-container').data('slide', 'open');
			jQuery(this).removeClass('rotate360');
			jQuery(this).html('<span>></span>');
		}
		
	});
});

function get_fb(){
	jQuery.ajax({
		url: ajax_object.ajax_url,
		type: 'POST',
		dataType: 'json',
		data: {action: 'get_bogo_flash'},
	})
	.done(function(response) {
		if(response.status == true){
			jQuery('.floating-box').html(response.html);
			var slide = jQuery('#floating-container').data('slide');
			if(slide == 'open'){
				jQuery('.close-slide').removeClass('rotate360');
				jQuery('.close-slide').html('<span>></span>');
			}else{
				jQuery('.close-slide').addClass('rotate360');	
				jQuery('.close-slide').html('<span><</span>');			
			}
			jQuery('#floating-container').show();
		}else{
			jQuery('.floating-box').remove();
		}
	})
	.fail(function() {
	})
	.always(function() {
	});
}