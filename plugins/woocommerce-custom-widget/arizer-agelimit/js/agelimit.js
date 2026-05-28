jQuery(document).ready(function($) {


	jQuery('#age_limit_form').submit(function() { 
		var form = $(this).serialize();
		$.ajax({
			url: agelimit_ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: form,
		})
		.done(function(response) {
			jQuery('#age_limit_table tbody').html(response.html);
			if(response.update_flag == true){
				var html = '<p>Record updated successfully!</p>';
			}else{
				var html = '<p>Record added successfully!</p>';
			}
			jQuery('#agelimit_notice').html(html);
			jQuery('#agelimit_notice').addClass('notice-success').show();
			jQuery('#agelimit_notice').delay(5000).fadeOut();
			//location.reload();
			//window.location.reload()
			console.log("success");
		})
		.fail(function() {
			console.log("error");
		})
		.always(function() {
			console.log("complete");
		});
		return false; 
	});
	jQuery('.agelimit_delete').on('click', function(event) {
		var table = jQuery(this);
		var form = jQuery(this).parent('form').serialize();
		$.ajax({
			url: agelimit_ajaxurl,
			type: 'POST',
			dataType: 'html',
			data: form,
		})
		.done(function() {
			table.parents('tr').remove();
			jQuery('#agelimit_notice').html('<p> Record removed successfully!</p>');
			jQuery('#agelimit_notice').addClass('notice-success').show();
			jQuery('#agelimit_notice').delay(1500).fadeOut();

		})
		.fail(function() {
			console.log("error");
		})
		.always(function() {
			console.log("complete");
		});
		
	});

	jQuery('#age_limit_country').on('change', function() {

		var action = 'getstates';
		var country = jQuery(this).val(); 
		$.ajax({
			url: agelimit_ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {action: action, country: country},
		})
		.done(function(response) {
			if(response.states){
				jQuery('p#age_limit_state_field').html(response.states);
			}
			console.log("success");
		})
		.fail(function() {
			console.log("error");
		})
		.always(function() {
			console.log("complete");
		});
		return false; 
	});
});