// Redirect url?token_id to url&token_id
if( window.location.href.indexOf("wf_shipping_canada_post") > -1 && ( window.location.href.indexOf("%3Ftoken-id") > -1 || window.location.href.indexOf("?token-id") > -1 ) ) {
	let url = window.location.href;
	url = url.replace( "?token-id", "&token-id");
	url = url.replace( "%3Ftoken-id", "&token-id");
	location.href = url;
}

jQuery(document).ready(function(){

	ph_canadapost_show_selected_tab(jQuery(".tab_general"),"general");

	jQuery(".tab_general").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"general");
	});
	jQuery(".tab_rates").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"rates");
	});
	jQuery(".tab_labels").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"labels");
	});
	jQuery(".tab_packaging").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"packaging");
	});
	jQuery(".tab_packages").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"packages");
	});
	jQuery(".tab_pickup").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"pickup");
	});
	jQuery(".tab_help_support").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"help_support");
	});

	function ph_canadapost_show_selected_tab($element,$tab)
	{
		jQuery(".ph-canadapost-tab").removeClass("nav-tab-active");
		$element.addClass("nav-tab-active");
			   
		jQuery(".ph_canadapost_rates_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_rates_tab").next("p").hide();

		jQuery(".ph_canadapost_general_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_general_tab").next("p").hide();

		jQuery(".ph_canadapost_labels_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_labels_tab").next("p").hide();

		jQuery(".ph_canadapost_packaging_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_packaging_tab").next("p").hide();

		jQuery(".ph_canadapost_packages_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_packages_tab").next("p").hide();

		jQuery(".ph_canadapost_pickup_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_pickup_tab").next("p").hide();

		jQuery(".ph_canadapost_help_support_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_help_support_tab").next("p").hide();

		jQuery(".ph_canadapost_"+$tab+"_tab").closest("tr,h3").show();
		jQuery(".ph_canadapost_"+$tab+"_tab").next("p").show();

		if( $tab == 'general' ){
			
			jQuery('.ph_candapost_legacy_tab').next('p').next('table').hide();
			jQuery('.ph_candapost_legacy_tab').next('p').hide();
			jQuery("#woocommerce_wf_shipping_canada_post_merchant_username").closest('tr').hide();		// Hide Merchant UserName
			jQuery("#woocommerce_wf_shipping_canada_post_customer_number").closest('tr').hide();		// Hide Customer Number
		}

		if( $tab == 'rates' ){
			ph_canada_post_load_availability_options();
			ph_canada_post_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_show_delivery_time", "#woocommerce_wf_shipping_canada_post_delivery_time_delay" );
			ph_canada_post_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_show_delivery_time", "#woocommerce_wf_shipping_canada_post_est_delivery_for_woocommerce_blocks");
			ph_canada_post_handle_lettermail();
			ph_canada_post_additional_options_display();
			ph_ups_woocommerce_blocks();
		}

		if( $tab == 'labels' ){
			ph_canada_post_export_reason_options();
			ph_canada_post_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_discounted_rate", "#woocommerce_wf_shipping_canada_post_zero_discount_rate" );
			ph_canada_post_reverse_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_discounted_rate", "#woocommerce_wf_shipping_canada_post_fixed_commercial_invoice" );
		}

		if( $tab == 'packaging' ){
			ph_canada_post_handle_packaging_display();
		}

		if( $tab == 'packages' ){
			ph_canada_post_handle_packages_display();
		}

		if( $tab == 'pickup' ){
			ph_canada_post_reverse_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_pickup", "#woocommerce_wf_shipping_canada_post_pickup_point_id" );
		}

		if( $tab == 'help_support' ){
			jQuery(".woocommerce-save-button").hide();
		}else{
			jQuery(".woocommerce-save-button").show();	
		}
		
		return false;
	}

	// Legacy settings tab
	jQuery('.ph_candapost_legacy_tab').click(function(event){
		event.stopImmediatePropagation();
		jQuery('.ph_candapost_legacy_tab').toggleClass('ph_candapost_legacy_tab_click');
		jQuery(this).next('p').next('table').toggle();
		jQuery(this).next('p').toggle();
	});

	// Handle Display of Packaging
	jQuery("#woocommerce_wf_shipping_canada_post_packing_method").change( function(){
		ph_canada_post_handle_packaging_display();
	})

	// Handle Display of Packages
	jQuery("#woocommerce_wf_shipping_canada_post_enable_manual_packages").change( function(){
		ph_canada_post_handle_packages_display();
	})

	// Handle Display of lettermail Packaging	
	jQuery("#woocommerce_wf_shipping_canada_post_lettermail").change( function(){
		ph_canada_post_handle_lettermail();
	})

	// Handle Display of D2PO Limit
	jQuery("#woocommerce_wf_shipping_canada_post_options").change( function() {
		ph_canada_post_additional_options_display()
	});

	// Hide Delivery Delay if Delivery Time is not enabled
	jQuery("#woocommerce_wf_shipping_canada_post_show_delivery_time").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_show_delivery_time", "#woocommerce_wf_shipping_canada_post_delivery_time_delay" );
		ph_ups_woocommerce_blocks();
	})

	// Hide Zero Selling Price if Discounted Price is not enabled
	jQuery("#woocommerce_wf_shipping_canada_post_discounted_rate").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_discounted_rate", "#woocommerce_wf_shipping_canada_post_zero_discount_rate" );
	})

	// Hide Fixed Price if Discounted Price is enabled
	jQuery("#woocommerce_wf_shipping_canada_post_discounted_rate").change( function() {
		ph_canada_post_reverse_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_discounted_rate", "#woocommerce_wf_shipping_canada_post_fixed_commercial_invoice" );
	})

	// Hide Pickup Point Id if Pickup is enabled
	jQuery("#woocommerce_wf_shipping_canada_post_pickup").change( function() {
		ph_canada_post_reverse_toggle_based_on_checkbox_status( "#woocommerce_wf_shipping_canada_post_pickup", "#woocommerce_wf_shipping_canada_post_pickup_point_id" );
	})
	
	// Non-contract user can only use credit card
	jQuery("#woocommerce_wf_shipping_canada_post_contract_number").change(function(){
		if(this.value.length == 0 ) {
			jQuery("#woocommerce_wf_shipping_canada_post_payment_method").val("CreditCard");
			jQuery("#woocommerce_wf_shipping_canada_post_payment_method").closest('tr').hide();
		}
		else{
			jQuery("#woocommerce_wf_shipping_canada_post_payment_method").closest('tr').show();
		}
	});
	
	// Toggle Availability
	jQuery('#woocommerce_wf_shipping_canada_post_availability').change(function(){
		ph_canada_post_load_availability_options();
	});

	jQuery('#woocommerce_wf_shipping_canada_post_reason_for_export').change(function(){
		ph_canada_post_export_reason_options();

	});

	// ph_canada_post_show_hide_registration_option();
	// jQuery("#woocommerce_wf_shipping_canada_post_merchant_username, #woocommerce_wf_shipping_canada_post_merchant_password").change( function(){
	// 	ph_canada_post_show_hide_registration_option();
	// });

	// Get Canada Post Development Registration Token
	// jQuery("#canada_post_dev_get_token").click( function(){
	// 	// Disabled Both the Buttons
	// 	jQuery("#canada_post_dev_get_token").attr( 'disabled', 'disabled');
	// 	// jQuery("#canada_post_prod_get_token").attr( 'disabled', 'disabled');
	// 	let data = {
	// 		action	:	'ph_canada_post_get_registration_token',
	// 		mode	:	'dev'
	// 	}

	// 	jQuery.post( ajaxurl, data, function( result, status ){
	// 		console.log(result);
	// 		try{
	// 			let response = JSON.parse(result);
	// 			if( response.Status == true ) {
					
	// 				canada_post_registration( 'dev', response.TokenId );
	// 				// jQuery("#canada_post_dev_get_token").replaceWith("<span style='color:green;'> Token Id: <span id='canada_post_dev_token_number'>"+response.TokenId+"</span></span>");
	// 				// jQuery("#canada_post_dev_acc_registration").removeAttr("disabled");
	// 			}
	// 			else{
	// 				alert(response.Message);
	// 			}
	// 		}
	// 		catch(err) {
	// 			alert(err.message);
	// 		}
			
	// 	})
	// })

	// Get Canada Post Production Registration Token
	jQuery("#canada_post_prod_get_token").click( function(){
		// Disabled Both the Buttons
		jQuery("#canada_post_dev_get_token").attr( 'disabled', 'disabled');
		jQuery("#canada_post_prod_get_token").attr( 'disabled', 'disabled');
		let data = {
			action	:	'ph_canada_post_get_registration_token',
			mode	:	'prod'
		}

		jQuery.post( ajaxurl, data, function( result, status ){
			console.log(result);
			try{
				let response = JSON.parse(result);
				if( response.Status == true ) {
					canada_post_registration( 'prod', response.TokenId );
					// jQuery("#canada_post_prod_get_token").replaceWith("<span style='color:green;'> Token Id: <span id='canada_post_prod_token_number'>"+response.TokenId+"</span></span>");
					// jQuery("#canada_post_prod_acc_registration").removeAttr("disabled");
				}
				else{
					alert(response.Message);
				}
			}
			catch(err) {
				alert(err.message);
			}
			
		})
	})

	// Launch Developer Account Registration Process
	// jQuery("#canada_post_dev_acc_registration").click( function() {
	// 	canada_post_registration("dev");
	// })

	// // Launch Production Account Registration Process
	// jQuery("#canada_post_prod_acc_registration").click( function() {
	// 	canada_post_registration("prod");
	// })

	//Activate the Get Account Info Button
	
	if( ph_getUrlParameter('token-id') != undefined && ph_getUrlParameter('registration-status') ) {
		jQuery("<div id='message' class='updated inline is-dismissible ph-canadapost-retrieve-message'><p style='margin:10px;'><strong>Please wait while your canada post details are being retrieved.</strong></p></div>").insertAfter("br.clear");
		let mode = (ph_getUrlParameter('token-id') == '1111111111111111111111') ? "dev" : "prod";
		let data = {
			action		:	'ph_canada_post_get_user_account_info',
			token_id	:	ph_getUrlParameter('token-id'),
			mode		:	mode,
		}
		get_canada_post_user_account_info( data, mode );
	}

	// Get Developer Account Information
	// jQuery("#canada_post_dev_get_acc_info").click( function() {
		
	// 	let mode  = "dev";
	// 	let data = {
	// 		action		:	'ph_canada_post_get_user_account_info',
	// 		token_id	:	ph_getUrlParameter('token-id'),
	// 		mode		:	mode,
	// 	}

	// 	get_canada_post_user_account_info( data, mode );
	// })

	// Get Production Account Information
	// jQuery("#canada_post_prod_get_acc_info").click( function() {
		
	// 	let mode  = "prod";
	// 	let data = {
	// 		action		:	'ph_canada_post_get_user_account_info',
	// 		token_id	:	ph_getUrlParameter('token-id'),
	// 		mode		:	mode,
	// 	}

	// 	get_canada_post_user_account_info( data, mode );
	// })

	// Launch Production Account Registration Process
	// jQuery("#canada_post_prod_acc_registration").click( function() {
	// 	canada_post_registration("prod");
	// })
	
	var isAlreadyClicked = false;
	jQuery('.transmit-button').on('click',function(e) {

		if (isAlreadyClicked == false) {
			isAlreadyClicked = true;
			return true;
		}

		if (isAlreadyClicked) {	
			e.preventDefault();
			jQuery('.transmit-button').attr('disabled', 'disabled');
			jQuery('.transmit-button').css({"color": "#555", "background": "#f7f7f7", "opacity": ".45", "cursor": "not-allowed" });
		}

	});

	// Top Bulk Action
	jQuery("#doaction").click( function() 
	{
		selected = jQuery("#bulk-action-selector-top option:selected").val();

		ph_block_table(selected); 
	});

	// Bottom Bulk Action
	jQuery("#doaction2").click( function() 
	{
		selected = jQuery("#bulk-action-selector-bottom option:selected").val();

		ph_block_table(selected); 
	});

	/********************************************* Help & Support Send Report Settings ************************************************/

	jQuery('#ph_canada_post_ticket_number').keyup( function(){
		jQuery('#ph_canada_post_ticket_number').removeClass('required_field');
		jQuery('.ph_canada_post_ticket_number_error').hide();
	});

	jQuery("#ph_canada_post_consent").click( function() {
		jQuery('#ph_canada_post_consent').removeClass('required_field');
		jQuery('.ph_canada_post_consent_error').hide();
	});

	jQuery("#ph_canada_post_submit_ticket").click( function() {

		jQuery('.ph_error_message').remove();

		var required 	= false;
		var ticket_num 	= jQuery('#ph_canada_post_ticket_number').val();
		var consent 	= jQuery('#ph_canada_post_consent').is(':checked');

		if( !ticket_num ) {
			jQuery('#ph_canada_post_ticket_number').addClass('required_field');
			jQuery('.ph_canada_post_ticket_number_error').show();
			required 	= true;
		}

		if( !consent ) {
			jQuery('#ph_canada_post_consent').addClass('required_field');
			jQuery('.ph_canada_post_consent_error').show();
			required 	= true;
		}

		if( required ) {
			return false;
		}
		// Change Text and Disable the Button
		jQuery("#ph_canada_post_submit_ticket").prop("value", "Please Wait...");
		jQuery("#ph_canada_post_submit_ticket").attr( 'disabled', 'disabled');
		
		let key_data = {
			action 		: 'ph_get_canada_post_log_data',
		}

		jQuery.post( ajaxurl, key_data, function( result, status ) {

			console.log(result);

			try{

				let response = JSON.parse(result);

				if( response.status == true ) {

						let key_data = {
							action 		: 'ph_canada_post_submit_support_ticket',
							ticket_num 	: ticket_num,
							log_file	: response.file_path
						}

						jQuery.post( ajaxurl, key_data, function( result, status ) {

							let response2 = JSON.parse(result);

							if( response2.status == true ) {
								message = "<b>Diagnostic report sent successfully.</b> PluginHive Support Team will contact you shortly via email."
								jQuery( ".ph_canada_post_help_table" ).after( "<p style='color:green;' class='ph_error_message'>"+message+"</p>" );

								// Add original text and enable the button
								jQuery("#ph_canada_post_submit_ticket").prop("value", "Send Report");
								jQuery("#ph_canada_post_submit_ticket").removeAttr("disabled");
							} else {

								// Add original text and enable the button
								jQuery("#ph_canada_post_submit_ticket").prop("value", "Send Report");
								jQuery("#ph_canada_post_submit_ticket").removeAttr("disabled");
							}
							
						});

				}else{
					message = response.message;
					jQuery( ".ph_canada_post_help_table" ).after( "<p style='color:red;' class='ph_error_message'>"+message+"</p>" );

					// Add original text and enable the button
					jQuery("#ph_canada_post_submit_ticket").prop("value", "Send Report");
					jQuery("#ph_canada_post_submit_ticket").removeAttr("disabled");
				}

			} catch(err) {
				alert(err.message);

				// Add original text and enable the button
				jQuery("#ph_canada_post_submit_ticket").prop("value", "Send Report");
				jQuery("#ph_canada_post_submit_ticket").removeAttr("disabled");
			}
			
		});
	});
	jQuery('.woocommerce-save-button').click(function(e) {
		
		jQuery(".ph_error_msg").remove();
		jQuery(".ph_error_on_save").remove();

		var reason    = jQuery('.ph_canadapost_other_reason').val();
		var expor     = jQuery('#woocommerce_wf_shipping_canada_post_reason_for_export').val();
		var errorMsg  = '<div class="ph_error_msg" style="color:red;">Please make sure Reason for export is enetered correctly.<br/><br/></div>';
		
		if( expor=='OTH')
		{
			if( reason.length < 4 ) {
				
				jQuery(this).closest('td').addClass("ph_required_field");
				if( jQuery('.ph_error_msg').length == 0 ) 
				{
					jQuery('.ph_canadapost_other_reason').after(errorMsg);
				}
				e.preventDefault();
			}else{
				jQuery(this).closest('td').removeClass("ph_required_field");
			}
			
			if( jQuery('.ph_error_msg').length > 0 ) {
				saveError = '<div class="ph_error_on_save" style="color:red;"><br/>Please make sure Reason for export is enetered correctly.</div>';
				if( jQuery('.ph_error_on_save').length == 0 ) {
					jQuery('.woocommerce-save-button').after(saveError);
				}
			}else{
				jQuery(".ph_error_on_save").remove();
			}
		}
	});

	/*********************** Manifest Dashboard Click Get Manifest ******************************/

	jQuery('#api_manifest_from_date').keyup( function(){
		jQuery('#api_manifest_from_date').removeClass('required_field');
		jQuery('.api_manifest_from_date_error').hide();
	});

	jQuery('#api_manifest_to_date').keyup( function(){
		jQuery('#api_manifest_to_date').removeClass('required_field');
		jQuery('.api_manifest_from_date_error').hide();
	});

	jQuery("#ph_get_api_manifests").click( function() {

		var required 	= false;
		var from_date 	= jQuery('#api_manifest_from_date').val();
		var to_date 	= jQuery('#api_manifest_to_date').val();
		console.log(to_date);

		if( !from_date ) {
			jQuery('#api_manifest_from_date').addClass('required_field');
			jQuery('.api_manifest_from_date_error').show();
			required 	= true;
		}
		if( !to_date ) {
			jQuery('#api_manifest_to_date').addClass('required_field');
			jQuery('.api_manifest_from_date_error').show();
			required 	= true;
		}

		if( required ) {
			return false;
		}
		
	});

	jQuery('#store_manifest_from_date').keyup( function(){
		jQuery('#store_manifest_from_date').removeClass('required_field');
		jQuery('.store_manifest_from_date_error').hide();
	});
	jQuery('#store_manifest_to_date').keyup( function(){
		jQuery('#store_manifest_to_date').removeClass('required_field');
		jQuery('.store_manifest_from_date_error').hide();
	});
	jQuery('#manifest_from_order_status').keyup( function(){
		jQuery('#manifest_from_order_status').removeClass('required_field');
		jQuery('.store_manifest_from_date_error').hide();
	});

	jQuery("#ph_get_store_manifests").click( function() {

		var required 	= false;
		var from_date 	= jQuery('#store_manifest_from_date').val();
		var to_date 	= jQuery('#store_manifest_to_date').val();
		var order_status 	= jQuery('#manifest_from_order_status').val();

		if( !from_date ) {
			jQuery('#store_manifest_from_date').addClass('required_field');
			jQuery('.store_manifest_from_date_error').show();
			required 	= true;
		}
		if( !to_date ) {
			jQuery('#store_manifest_to_date').addClass('required_field');
			jQuery('.store_manifest_from_date_error').show();
			required 	= true;
		}
		if( order_status == '' ) {
			jQuery('#store_manifest_to_date').addClass('required_field');
			jQuery('.store_manifest_from_date_error').show();
			required 	= true;
		}
		if( required ) {
			return false;
		}
	});

	jQuery('#_wf_canadapost_manufacture_country,#_wf_canadapost_manufacture_province').attr( 'maxlength', '2' );
})

function ph_ups_woocommerce_blocks() {

	if( jQuery('#woocommerce_wf_shipping_canada_post_show_delivery_time').is(':checked')) { 
		if( Ph_woocommerce_plugin_status.woocommerce_blocks_active ) {
			jQuery('#woocommerce_wf_shipping_canada_post_est_delivery_for_woocommerce_blocks').closest('tr').show();
		} 
		else{ 
			jQuery('#woocommerce_wf_shipping_canada_post_est_delivery_for_woocommerce_blocks').closest('tr').hide();
		}
	}
	else{
		jQuery('#woocommerce_wf_shipping_canada_post_est_delivery_for_woocommerce_blocks').closest('tr').hide();
	}
}

/**
 * Canada Post Registration.
 * @param {string} mode 
 */
function canada_post_registration( mode, token_id = '' ) {

	if( ! token_id ) {
		alert("Token Id not Found.");
		return;
	}

	var phCanadaPostAccRegForm 		= document.createElement("form");
	phCanadaPostAccRegForm.target	= "_self";	// Open in same Window
	phCanadaPostAccRegForm.method 	= "POST";
	// Canada Post Account Registration link
	phCanadaPostAccRegForm.action 	= mode == 'prod' ? Ph_Canada_Post_Platform.Prod_Account_Registration_Link : Ph_Canada_Post_Platform.Dev_Account_Registration_Link;

	// Return Url
	let phCanadaPostAccRegInput 	= document.createElement("input");
	phCanadaPostAccRegInput.type 	= "text";
	phCanadaPostAccRegInput.name 	= "return-url";
	phCanadaPostAccRegInput.value 	= Ph_Canada_Post_Platform.RedirectUrl;																// Redirect Url After registration
	phCanadaPostAccRegForm.appendChild(phCanadaPostAccRegInput);

	// Token Id
	let phCanadaPostAccRegInput1 	= document.createElement("input");
	phCanadaPostAccRegInput1.type 	= "text";
	phCanadaPostAccRegInput1.name 	= "token-id";
	phCanadaPostAccRegInput1.value 	= token_id;													// Token Id Received from Get Token
	phCanadaPostAccRegForm.appendChild(phCanadaPostAccRegInput1);

	// Platform Id
	let phCanadaPostAccRegInput2 	= document.createElement("input");
	phCanadaPostAccRegInput2.type 	= "text";
	phCanadaPostAccRegInput2.name 	= "platform-id";
	phCanadaPostAccRegInput2.value 	= Ph_Canada_Post_Platform.PH_CANADAPOST_PLATFORM_CUSTOMER_NUMBER;			// Customer number
	phCanadaPostAccRegForm.appendChild(phCanadaPostAccRegInput2);

	// Submit the form to the registration link
	document.body.appendChild(phCanadaPostAccRegForm);
	phCanadaPostAccRegForm.submit();
}

/**
 * Get Canada Post Accout Information.
 * @param {object} data 
 * @param {string} mode 
 */
function get_canada_post_user_account_info( data, mode ) {

	jQuery.post( ajaxurl, data, function(response){
		console.log( 'Get Account Information Response :' + response );
		try{
			result = JSON.parse(response);
			if( result.status == true ) {
				let updated = false;
				let updated_fields = "Following Fields has been updated:\n";
				// Update Merchant user Name
				if( result.merchant_username != "" ) {
					jQuery('#woocommerce_wf_shipping_canada_post_merchant_username').val(result.merchant_username);
					updated_fields += "* Merchant User Name \n";
					updated = true;
				}
				// Update Merchant Password
				if( result.merchant_password != "" ) {
					// jQuery('#woocommerce_wf_shipping_canada_post_merchant_password').val(result.merchant_password);
					updated_fields += "* Merchant Password \n";
					updated = true;
				}
				// Update Customer Number
				if( result.customer_number != "" ) {
					jQuery('#woocommerce_wf_shipping_canada_post_customer_number').val(result.customer_number);
					updated_fields += "* Customer Number \n";
					updated = true;
				}
				// Update Contract Number
				if( result.contract_number != "" ) {
					jQuery('#woocommerce_wf_shipping_canada_post_contract_number').val(result.contract_number);
					updated_fields += "* Contract Number \n";
					updated = true;
				}

				if( updated ) {
					// Update Payment Method					
					if( result.default_credit_card == 'true' ) {
						jQuery('#woocommerce_wf_shipping_canada_post_payment_method').val('CreditCard');
					}
					else{
						jQuery('#woocommerce_wf_shipping_canada_post_payment_method').val('Account');
					}

					// Update API Mode
					// if( mode == 'dev' ) {
					// 	jQuery('#woocommerce_wf_shipping_canada_post_production').val('no');
					// }
					// else{
					// 	jQuery('#woocommerce_wf_shipping_canada_post_production').val('yes');
					// }

					updated_fields = "Your settings has been saved.\n\n" + updated_fields + "* Payment Method";
					alert(updated_fields);
					console.log(updated_fields);
					jQuery(".ph-canadapost-retrieve-message").replaceWith( "<div id='message' class='updated inline is-dismissible ph-canadapost-retrieve-message'><p><strong>Settings has been saved.</strong></p></div>");
					jQuery("#canada_post_dev_registration").hide();
				}
			}
			else{
				alert( 'Code: ' +result.code+ '\nMessage: '+ result.message );
			}
		}
		catch(err) {
			alert( "Unable to parse the response." + err.message );
		}
		// Handle the Url so refresh should not be triggered to avoid multiple calls
		let link = window.location.href.split("wf_shipping_canada_post")[0] + "wf_shipping_canada_post";
		window.history.pushState( history.state, jQuery(document).find("title").text(), link );
	})
}

/**
 * Get parameter value.
 * @param {string} sParam Parameter value to get
 * @return {mixed} undefined | string
 */
function ph_getUrlParameter(sParam) {
	var sPageURL = window.location.search.substring(1),
		sURLVariables = sPageURL.split('&'),
		sParameterName,
		i;

	for (i = 0; i < sURLVariables.length; i++) {
		sParameterName = sURLVariables[i].split('=');

		if (sParameterName[0] === sParam) {
			return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
		}
	}
}

/**
 * Hide Canada Post Account Registration button
 */
function ph_canada_post_show_hide_registration_option() {
	// if( ! jQuery("#woocommerce_wf_shipping_canada_post_merchant_username").val() && ! jQuery("#woocommerce_wf_shipping_canada_post_merchant_password").val() ) {
	if( ! jQuery("#woocommerce_wf_shipping_canada_post_merchant_username").val() ) {
		jQuery(".ph-canada-post-registration").show();
	}
	else{
		jQuery(".ph-canada-post-registration").hide();
	}
}

/**
 * Display of Canada Post Packaging Method options based on Parcel Packing Method.
 */
function ph_canada_post_handle_packaging_display() {

	let packing_method = jQuery("#woocommerce_wf_shipping_canada_post_packing_method").val()
	if( packing_method == "per_item" ) {
		jQuery("#woocommerce_wf_shipping_canada_post_max_weight").closest('tr').hide();
		jQuery("#woocommerce_wf_shipping_canada_post_weight_packing_process").closest('tr').hide();
		jQuery(".canada_post_boxes").closest('tr').hide();
	}
	else if( packing_method == "weight" ) {
		jQuery("#woocommerce_wf_shipping_canada_post_max_weight").closest('tr').show();
		jQuery("#woocommerce_wf_shipping_canada_post_weight_packing_process").closest('tr').show();
		jQuery(".canada_post_boxes").closest('tr').hide();
	}
	else {
		jQuery("#woocommerce_wf_shipping_canada_post_max_weight").closest('tr').hide();
		jQuery("#woocommerce_wf_shipping_canada_post_weight_packing_process").closest('tr').hide();
		jQuery(".canada_post_boxes").closest('tr').show();
	}
}

function ph_canada_post_handle_packages_display() {

	if(  jQuery("#woocommerce_wf_shipping_canada_post_enable_manual_packages").prop('checked') ) {
		jQuery(".canada_post_packages").closest('tr').show();
	} else {
		jQuery(".canada_post_packages").closest('tr').hide();
	}
}

function ph_canada_post_load_availability_options() {
	available = jQuery('#woocommerce_wf_shipping_canada_post_availability');
	if( available.val() =='all' ){
		jQuery('#woocommerce_wf_shipping_canada_post_countries').closest('tr').hide();
	}else{
		jQuery('#woocommerce_wf_shipping_canada_post_countries').closest('tr').show();
	}
}
function ph_canada_post_export_reason_options()
{
	reason = jQuery('#woocommerce_wf_shipping_canada_post_reason_for_export');
	if( reason.val() =='OTH' ){
		jQuery('.ph_canadapost_other_reason').attr({'maxlength':44, 'rows':2});
		//jQuery('.ph_canadapost_other_reason').attr("minlength","4");
		jQuery('#woocommerce_wf_shipping_canada_post_other_reason').closest('tr').show();
	}else{
		jQuery('#woocommerce_wf_shipping_canada_post_other_reason').closest('tr').hide();

	}
}

/**
 * Display of Canada Post lettermail Packaging Method options based on Parcel Packing Method.
 */
function ph_canada_post_handle_lettermail(){
	let packing_method = jQuery("#woocommerce_wf_shipping_canada_post_lettermail").val();
	
	if( !packing_method ) {
		jQuery("#woocommerce_wf_shipping_canada_post_lettermail_packing_method").closest('tr').hide();
	}
	
	else {
		jQuery("#woocommerce_wf_shipping_canada_post_lettermail_packing_method").closest('tr').show();
		//jQuery(".canada_post_boxes").closest('tr').show();
	}
}


/**
 * Display of settings (D2PO) based on Additional Options.
 */
function ph_canada_post_additional_options_display() {
	let additional_options = jQuery("#woocommerce_wf_shipping_canada_post_options").val();
	
	var d2poer=0;
	var coder=0
	var dnser=0;
	var hfper=0;
	var p19er=0;
	var p18er=0;
		jQuery( ".ph_error_d2pomsg").hide();
		jQuery( ".ph_error_codmsg").hide();
		jQuery( ".ph_error_dnsmsg").hide();
		jQuery( ".ph_error_hfpmsg").hide();
		jQuery( ".ph_error_pa19msg").hide();
		jQuery( ".ph_error_pa18msg").hide();
		jQuery( ".ph_error_p18signmsg").hide();
		jQuery( ".ph_error_p19signmsg").hide();
		jQuery( ".ph_error_cov").hide();

	d2pomsg = "Canada Post does not support D2PO with HFP,COD or DNS. Please select the appropriate options and try again!";
	codmsg = "Canada Post does not support COD with D2PO. Please select the appropriate options and try again!";
	dnsmsg = "Canada Post does not support DNS with PA19,PA18,HFP or D2PO. Please select the appropriate options and try again!"; 
	hfpmsg = "Canada Post does not support HFP with DNS or D2PO. Please select the appropriate options and try again!"; 
	pa19msg = "Canada Post does not support PA19 with PA18 or DNS. Please select the appropriate options and try again!";
	pa18msg = "Canada Post does not support PA18 with PA19 or DNS. Please select the appropriate options and try again!";
	p19signmsg="Canada Post does not support PA19 without Signature. Please select the appropriate options and try again!";
	p18signmsg="Canada Post does not support PA18 without Signature. Please select the appropriate options and try again!";
	coddnsmsg = "Canada Post consider COD by default as HFP and does not support HFP with DNS. Please select the appropriate options and try again!";
	covmsg = "Canada Post supports Coverage Value upto 5000 for Domestic and upto 1000 for International Shipments.";
   
	if(jQuery.inArray( 'D2PO', additional_options ) != -1 )
	{

		if(jQuery.inArray( 'HFP', additional_options ) !=-1 || jQuery.inArray( 'COD', additional_options ) !=-1|| jQuery.inArray( 'DNS', additional_options )!=-1 )

		{ 		
			if(d2poer==0 && coder==0 && dnser==0 && hfper==0)
			{
				jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_d2pomsg'>"+d2pomsg+"</p>" );
				d2poer=1;
			} 
		}
		
	}
 if( additional_options == null || jQuery.inArray( 'D2PO', additional_options ) == -1 )
		jQuery("#woocommerce_wf_shipping_canada_post_d2po_max_limit").closest("tr").hide();
	else
		jQuery("#woocommerce_wf_shipping_canada_post_d2po_max_limit").closest("tr").show();

	if( jQuery.inArray( 'COD', additional_options ) != -1 )
	{


		if(jQuery.inArray( 'D2PO', additional_options ) !=-1 )

		{

			if(coder==0 && d2poer==0 && hfper==0)
			{
				jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_codmsg'>"+codmsg+"</p>" );
				coder=1
			}
		}
		else if(jQuery.inArray( 'DNS', additional_options) !=-1 )
		{
			if(coder==0 && d2poer==0 && hfper==0 && dnser ==0)
			{
				jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_codmsg'>"+coddnsmsg+"</p>" );
				coder=1
			}	
		}
		

	} 
 if( jQuery.inArray( 'DNS', additional_options ) != -1 )
 {
	
	
	if(jQuery.inArray( 'PA19', additional_options ) !=-1 || jQuery.inArray( 'HFP', additional_options ) != -1 || jQuery.inArray( 'PA18', additional_options ) != -1 || jQuery.inArray( 'D2PO', additional_options ) !=-1)
	{
		if(dnser==0 && d2poer==0 && p18er==0 && p19er==0)
		{

			jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_dnsmsg'>"+dnsmsg+"</p>" );
			dnser=1;
		}
	}

	
 } 
 var k =jQuery.inArray( 'HFP', additional_options );
   
 if(jQuery.inArray( 'HFP', additional_options )!=-1 )
 {
	
			if(jQuery.inArray( 'D2PO', additional_options ) != -1 || jQuery.inArray( 'DNS', additional_options ) != -1)
			 {
				if(hfper==0 && d2poer==0 && dnser==0)
				{
			  jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_hfpmsg'>"+hfpmsg+"</p>" );
				hfper=1;
				}		
			 }
		
 }   
 if(  jQuery.inArray( 'PA19', additional_options ) != -1 )
 {
	if(jQuery.inArray( 'SO', additional_options ) == -1)
	{

	 var a =jQuery( "#woocommerce_wf_shipping_canada_post_options" );
	  a.after( "<p style='color:red; padding-right: 25px;'   class='ph_error_p19signmsg'>"+p19signmsg+"</p>" );

	}
	
			
			if(jQuery.inArray( 'PA18', additional_options ) !=-1 || jQuery.inArray( 'DNS', additional_options ) != -1)
			{
				if(p19er==0 && dnser==0 && p18er==0)
				{
			  jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_pa19msg'>"+pa19msg+"</p>" );
			   p19er=1;
			   }
			}
		
	
 }
 if(  jQuery.inArray( 'PA18', additional_options ) != -1)
 {
	if(jQuery.inArray( 'SO', additional_options ) == -1)
	{
	  
	  jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_p18signmsg'>"+p18signmsg+"</p>" );

	}
	if(jQuery.inArray( 'PA19', additional_options ) != -1 || jQuery.inArray( 'DNS', additional_options ) != -1 	)
			
			{
				
				if(p18er==0 && dnser==0 && p19er==0)
				{
				jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_pa18msg'>"+pa18msg+"</p>" );
				p18er=1;
				}
			}

 }
 
 if( jQuery.inArray( 'COV', additional_options ) != -1 ) 
 {
	jQuery( "#woocommerce_wf_shipping_canada_post_options" ).after( "<p style='color:red;' class='ph_error_cov'>"+covmsg+"</p>" );
 }
}


/**
 * 
 * @param {string} tocheck Checkbox id with #
 * @param {string} to_toggle Element id or class which need to be hidden if checkbox is now checked use # with id and . with class
 */
function ph_canada_post_toggle_based_on_checkbox_status( tocheck, to_toggle ){
	if(  jQuery(tocheck).prop('checked') ) {
		jQuery(to_toggle).closest('tr').show();
	}
	else{
		jQuery(to_toggle).closest('tr').hide();
	}
}

function ph_canada_post_reverse_toggle_based_on_checkbox_status( tocheck, to_toggle ){
	if(  jQuery(tocheck).prop('checked') ) {
		jQuery(to_toggle).closest('tr').hide();
	}
	else{
		jQuery(to_toggle).closest('tr').show();
	}
}

function ph_block_table( selected )
{
	if( selected == 'ph_canadapost_print_label_pdf' || selected == 'canadapost_generate_label' )
	{
		jQuery( "table" ).block({
			message: null,
			overlayCSS: {
				background: '#fff',
				opacity: 0.5
			}
		});
	}
}