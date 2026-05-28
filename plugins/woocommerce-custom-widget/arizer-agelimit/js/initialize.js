jQuery(document).ready(function ($) {
	
	// display age based on the coockie on the checkout page start
	var agegate_birthdate_cookie = ($.cookie("agegate_birthdate_cookie"));
	jQuery('#date_of_birth_field label span.age_response').html(agegate_birthdate_cookie);
	// display age based on the coockie on the checkout page end

	//If cookie not set open DOB popup
	// if ( document.cookie.indexOf( "agc_verified_" + agc.age + "=" ) == -1) {
	setTimeout(function(){
		if ( document.cookie.indexOf( "agc_verified=" ) == -1) {
			$( 'body' ).append( agc.screen );
		}
		$('#agc_verify_form select').change( function() {
			var flag = false;
			$('#agc_verify_form select').each(function(){
			   	var val = $(this).val();

			   	if( val == null || val == '' || typeof val == 'undefined'){
			   		flag = true;
			   	}
			});
			if( flag == false ){
				$('.agc_verify_button').removeAttr('disabled');
			} else {
				$('.agc_verify_button').attr('disabled','disabled');
			}
		});
		//When change country
		$('#age_limit_country').change( function() {
			$('.agc_result').remove();
			var pathName = '';
			if( top.location.pathname ){
				pathName = top.location.pathname;
			}
			if($(this).val() == 'CA')
			{
				$( '#agc_verify_submit' ).append( '<div class="agc_result redirect">Redirecting you to https://arizer.ca...</div>' );
				window.location = 'https://arizer.ca'+pathName;
			} else if( $(this).val() == 'US') {
				$( '#agc_verify_submit' ).append( '<div class="agc_result redirect">Redirecting you to https://arizer.com...</div>' );
				window.location = 'https://arizer.com'+pathName;
			} else if( $(this).val() == 'AT') {
				$( '#agc_verify_submit' ).append( '<div class="agc_result redirect">Redirecting you to https://arizer.eu/de...</div>' );
				window.location = 'https://arizer.eu/de'+pathName;
			} else if( $(this).val() == 'GB') {
				$( '#agc_verify_submit' ).append( '<div class="agc_result redirect">Redirecting you to https://arizeruk.com...</div>' );
				window.location = 'https://arizeruk.com'+pathName;
			} else {
				$( '#agc_verify_submit' ).append( '<div class="agc_result redirect">Redirecting you to https://arizer.net...</div>' );
				window.location = 'https://arizer.net'+pathName;
			}
			
		});

		//On change of state display DOB and submit fields
		$('#age_limit_state').change( function(e){
			if($(this).val() == 'allstates')
			{
				$('.age-gate__info').hide();
			} else {
				$('.age-gate__info').show();
			}
		});

		// On state change age validation on .CA site start
		jQuery(".agegate_check_validation").change(function() {
			if(this.checked) {
				jQuery('.agc_verify_button').removeAttr('disabled');
			} else {
				jQuery('.agc_verify_button').attr('disabled','disabled');
			}
		});
		
		$('#age_limit_state').change( function(e){
			if($(this).val() == 'allstates')
			{
				$('.age-gate__info').hide();
			} else {
				$('.age-gate__info').show();
				var site_id = jQuery(".current_site_id").val();
				var selected_country = jQuery('#age_limit_country').find(":selected").val();
				var selected_state = jQuery('#age_limit_state').find(":selected").val();
				jQuery('.agc_verify_button').attr('disabled', 'disabled');
				jQuery('.agegate_check_validation').prop('checked', false);

				
				if(site_id == 2 ) {
					jQuery.ajax({
						url : check_age_limit.ajax_url,
						dataType: 'json',
						type: 'POST',
						data: {
							action: 'check_age_limit',
							selected_country: selected_country,
							selected_state: selected_state,
							site_id: site_id,
						},
						success : function( response ) {
							jQuery( '#agc_dob .agegate_state_validation .age_response' ).html(response);
							Cookies.set('agegate_birthdate_cookie', response);
						}
					});
				}
			}
		});

		var site_id = jQuery(".current_site_id").val();
		var selected_country = jQuery('#age_limit_country').find(":selected").val();
		
		jQuery.ajax({
			url: check_age_limit.ajax_url,
			dataType: 'json',
			type: 'POST',
			data: {
				action: 'check_age_limit',
				selected_country: selected_country,
				site_id: site_id,
			},
			success: function (response) {
				jQuery('#agc_dob .agegate_state_validation .age_response').html(response);
				Cookies.set('agegate_birthdate_cookie', response);
			}
		});
		// On state change age validation on .CA site end

	}, 1000);

	$( 'body' ).on( 'submit', '#agc_verify_form', function(event) {
		event.preventDefault();
		var form = $( this );
		form.find( '.agc_result' ).remove();
		$.ajax({
			type: "POST",
			url: agc.admin_ajax,
			data: form.serialize(),
			cache: false,
			success: function (result) {
				try {
					result = jQuery.parseJSON( result );
					if ( result['result'] == 'success' ) {
						$( 'html, body' ).removeClass( 'agc_no_scroll' );
						$( '.agc_screen' ).remove();
					}
					else if ( result['result'] == 'validate' ) {
						$( '#agc_verify_submit' ).append( '<div class="agc_result"><span class="agc_icon_exclamation_circle"></span> ' + result['output'] + '</div>' );
					}
					else {
						throw 0;
					}
				}
				catch(err) {
					$( '#agc_verify_submit' ).append( '<div class="agc_result"><span class="agc_icon_exclamation_circle"></span> Failed, please try again.</div>' );
				}
			}
		});
	});
});