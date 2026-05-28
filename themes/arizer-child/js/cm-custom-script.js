var country = '';
jQuery(document).ready(function($) {
	//Review valition and submit using AJAX
	if(jQuery('form[name=cmr_new_review]').length > 0){
		jQuery('.cmr_addReview_button, .cmr_formContainer span.close, .cmr_review_form_headline').hide();		
		jQuery('input[name=cmr_add_new_review]').after('<div class="cm_custom_notice" style="display:none;"></div>');
		jQuery('input[name=cmr_add_new_review]').after('<div id="cm_loader"><div class="loader" style="display:none;"></div></div>');
		jQuery('#cmr_review_title').attr('placeholder', 'Review Title');
		jQuery('#cmr_review_content').attr('placeholder', 'Review Content');		
		jQuery('#cmr_user_name').attr('placeholder', 'First name and Last name');
		jQuery('label[for=cmr_user_name]').html('Username');
		jQuery('label[for=cmr_review_content]').html('Review Content');
		
		var i = jQuery('#primary main.site-main > article').attr('id');
		var res = i.split("-");
		jQuery('input[type=hidden].crm_postid').val(res[1]);
	}

	jQuery('form[name=cmr_new_review]').submit(function(event) {
		event.preventDefault();
		var t = jQuery(this);
		var form = jQuery(this).serialize();
		jQuery('#cm_loader > div.loader').show();
		jQuery('.cm_custom_notice').hide();
		jQuery.ajax({
			url: ajax_object.ajax_url,
			type: 'POST',
			dataType: 'json',
			data: form,
		})
		.done(function(response) {
			if(response.status == true){
				jQuery('.cm_custom_notice').html('Thank you for leaving your valuable feedback!');
				jQuery('.cm_custom_notice').removeClass('cm_error');
				jQuery('.cm_custom_notice').addClass('cm_success');
				t.find("input[type=text], input[type=email], textarea").val("");
				t.find('input[type=radio]').prop("checked", false);
				t.find('div.rating-stars').children('label').removeClass('checked');
			}else{
				alert('Please verify captcha');
				jQuery('.cm_custom_notice').removeClass('cm_success');
				jQuery('.cm_custom_notice').addClass('cm_error');
			}
			jQuery('#cm_loader').hide();
			jQuery('.cm_custom_notice').show();
		})
		.fail(function(response) {
			jQuery('.cm_custom_notice').removeClass('cm_success');
			jQuery('.cm_custom_notice').addClass('cm_error');
			jQuery('.cm_custom_notice').html('Something went wrong.');
			jQuery('#cm_loader').hide();
			jQuery('.cm_custom_notice').show();
		})
		.always(function(response) {
			jQuery('#cm_loader').hide();
		});
		return false;
	});
	//Review valition and submit using AJAX
	
	//Product single page review pagination using AJAX
	$('.single-product .cmr-pagination a.page-numbers').on('click', function(event) {
		var reqdiv = false;
		var i = jQuery('#primary main.site-main > article').attr('id');
		var res = i.split("-");
		var product_id = res[1];
		if(product_id == 150140){
			product_id = $(this).parents('ul').data('pid');
			var parentdiv = $(this).parents('div.cmr_reviews_cust_container');
			reqdiv = true;
		}else{
			var parentdiv = $('#cmr_reviews_list_'+product_id).parent('div');
		}
		var page_no = $(this).data('page_no');
		$.ajax({
			url: ajax_object.ajax_url,
			type: 'POST',
			dataType: 'json',
			data: {action: 'pagination_cust', postid: product_id, cmr_page: page_no, reqdiv: reqdiv},
		})
		.done(function(response) {
			parentdiv.html(response.html);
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
	//Product single page review pagination using AJAX

	//Page review pagination using AJAX
	$('#product-review-custom .cmr-pagination a.page-numbers').on('click', function(event) {
		var reqdiv = false;
		var i = $(this).parents('div.cmr-pagination').attr('id');
		var res = i.split("_");
		var product_id = res[1];
		if(product_id == 150140){
			product_id = $(this).parents('ul').data('pid');
			var parentdiv = $(this).parents('div.cmr_reviews_cust_container');
			reqdiv = true;
		}else{
			var parentdiv = $('#cmr_reviews_list_'+product_id).parent('div');
		}
		var page_no = $(this).data('page_no');
		$.ajax({
			url: ajax_object.ajax_url,
			type: 'POST',
			dataType: 'json',
			data: {action: 'pagination_cust', postid: product_id, cmr_page: page_no, reqdiv: reqdiv},
		})
		.done(function(response) {
			parentdiv.html(response.html);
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
	//Page review pagination using AJAX
});

jQuery(window).load(function() {
	if(jQuery('form[name=cmr_new_review]').length > 0){
		jQuery('form[name=cmr_new_review]').append('<input type="hidden" name="action" value="cm_addreview">');
	}
	jQuery('.cmr_addReview_button').click();
});