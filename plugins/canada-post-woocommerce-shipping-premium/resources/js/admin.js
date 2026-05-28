//phpcs:disable

/**
 * JQuery script for handling various admin actions related to Canada Post Shipping in WooCommerce.
 *
 * @package wf-shipping-canada-post
 */

// Redirect url?token_id to url&token_id
if( window.location.href.indexOf("wf_shipping_canada_post") > -1 && ( window.location.href.indexOf("%3Ftoken-id") > -1 || window.location.href.indexOf("?token-id") > -1 ) ) {
	let url = window.location.href;
	url = url.replace( "?token-id", "&token-id");
	url = url.replace( "%3Ftoken-id", "&token-id");
	location.href = url;
}

jQuery(document).ready(function(){

	/*************************************************** JS needed for both global and zone level **************************************************************/

	// Services bulk enable and disable checkbox.
	if (jQuery('.checkBoxClass:checked').length == jQuery('.checkBoxClass').length) {		
		jQuery("#ckbCheckAll").prop("checked",true);
	}
	jQuery("#ckbCheckAll").click(function () {
		jQuery(".checkBoxClass").prop('checked', jQuery(this).prop('checked'));
	});
	
	jQuery(".checkBoxClass").change(function(){
		if (!jQuery(this).prop("checked")){
			jQuery("#ckbCheckAll").prop("checked",false);
		}
		if (jQuery('.checkBoxClass:checked').length == jQuery('.checkBoxClass').length) {
			jQuery("#ckbCheckAll").prop("checked",true);
		}
	});

	// Ordering Services ( Drag and Drop feature ).
	jQuery('.canada_post_services tbody').sortable({
		items:'tr',
		cursor:'move',
		axis:'y',
		handle: '.sort',
		scrollSensitivity:40,
		forcePlaceholderSize: true,
		helper: 'clone',
		opacity: 0.65,
		placeholder: 'wc-metabox-sortable-placeholder',
		start:function(event,ui){
			ui.item.css('background-color','#f6f6f6');
		},
		stop:function(event,ui){
			ui.item.removeAttr('style');
			canada_post_services_row_indexes();
		}
	});
	function canada_post_services_row_indexes() {
		jQuery('.canada_post_services tbody tr').each(function(index, el){
			jQuery('input.order', el).val( parseInt( jQuery(el).index('.canada_post_services tr') ) );
		});
	};

	/*************************************************** Check for Canada Post ID **************************************************************/

	// Check to add js according to the location.
	if ( window.location.href.indexOf( 'wf_shipping_canada_post' ) == -1 )  {
		return;
	}

	/*************************************************** JS triggered only for Canada Post **************************************************************/

	// Define the ID PREFIX.
	CA_POST_PREFIX = '#woocommerce_wf_shipping_canada_post_';

	// Get the value of 'subtab' parameter from the URL.
	let active_subtab_value = ph_canada_post_get_url_parameter('subtab');
	
	// When active_subtab_value is empty.
	if ( ! active_subtab_value) {
		active_subtab_value = 'general';
	}

	// Activate the corresponding subtab.
	ph_canadapost_show_selected_tab( jQuery('.tab_' + active_subtab_value), active_subtab_value );


	jQuery(".tab_general").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"general");
	});
	jQuery(".tab_rates").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"rates");
	});
	jQuery(".tab_letter_mail_post").on("click",function(){
		return ph_canadapost_show_selected_tab(jQuery(this),"letter_mail_post");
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
		
		jQuery(".ph_canadapost_letter_mail_post_tab").closest("tr,h3").hide();
		jQuery(".ph_canadapost_letter_mail_post_tab").next("p").hide();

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

			ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "debug", CA_POST_PREFIX + "silent_debug" );
		}

		if( $tab == 'rates' ){
			ph_canada_post_load_availability_options();
			ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "show_delivery_time", CA_POST_PREFIX + "delivery_time_delay" );
			ph_canada_post_additional_options_display();
			ph_canada_post_handle_adjustment_code();
		}
		
		if ( $tab == 'letter_mail_post' ) {
			
			ph_canada_post_handle_lettermail_letterpost();
		}

		if( $tab == 'labels' ){
			ph_canada_post_export_reason_options();
			ph_canada_post_qr_code_option();
			ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "discounted_rate", CA_POST_PREFIX + "zero_discount_rate" );
			ph_canada_post_reverse_toggle_based_on_checkbox_status( CA_POST_PREFIX + "discounted_rate", CA_POST_PREFIX + "fixed_commercial_invoice" );
			ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "enable_usd_conversion", CA_POST_PREFIX + "usd_conversion_rate");
			ph_toggle_custom_tracking_message_option();
		}

		if( $tab == 'packaging' ){
			ph_canada_post_handle_packaging_display();
		}

		if( $tab == 'packages' ){
			ph_canada_post_handle_packages_display();
		}

		if( $tab == 'pickup' ){
			ph_canada_post_reverse_toggle_based_on_checkbox_status( CA_POST_PREFIX + "pickup", CA_POST_PREFIX + "pickup_point_id" );
		}

		if( $tab == 'help_support' ){
			jQuery(".woocommerce-save-button").hide();
		}else{
			jQuery(".woocommerce-save-button").show();	
		}

		ph_canada_post_update_subtab_to_url();
		
		return false;
	}

	// Handle Display of Packaging
	jQuery(CA_POST_PREFIX + "packing_method").change( function(){
		ph_canada_post_handle_packaging_display();
	})

	// Handle Display of Packages
	jQuery(CA_POST_PREFIX + "enable_manual_packages").change( function(){
		ph_canada_post_handle_packages_display();
	})

	// Handle Adjustment Code
	jQuery(CA_POST_PREFIX + "use_cost").change( function(){

		ph_canada_post_handle_adjustment_code();
	})

	// Handle Display of lettermail Packaging	
	jQuery(CA_POST_PREFIX + "lettermail").change( function(){
		ph_canada_post_handle_lettermail_letterpost();
	})

	// Handle Display of letterpost Packaging	
	jQuery(CA_POST_PREFIX + "letterpost").change( function(){
		ph_canada_post_handle_lettermail_letterpost();
	})


	// Handle Display of D2PO Limit
	jQuery(CA_POST_PREFIX + "options").change( function() {
		ph_canada_post_additional_options_display()
	});

	// Hide Silent Debug if Debug is not enabled
	jQuery(CA_POST_PREFIX + "debug").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "debug", CA_POST_PREFIX + "silent_debug" );
	})

	// Hide Delivery Delay if Delivery Time is not enabled
	jQuery(CA_POST_PREFIX + "show_delivery_time").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "show_delivery_time", CA_POST_PREFIX + "delivery_time_delay" );
	})

	// Hide Zero Selling Price if Discounted Price is not enabled
	jQuery(CA_POST_PREFIX + "discounted_rate").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "discounted_rate", CA_POST_PREFIX + "zero_discount_rate" );
	})

	// Hide Fixed Price if Discounted Price is enabled
	jQuery(CA_POST_PREFIX + "discounted_rate").change( function() {
		ph_canada_post_reverse_toggle_based_on_checkbox_status( CA_POST_PREFIX + "discounted_rate", CA_POST_PREFIX + "fixed_commercial_invoice" );
	})

	// Show CAD to USD Conversion rate field if CAD to USD Conversion for US Shipments in Commercial Invoice is enabled
	jQuery(CA_POST_PREFIX + "enable_usd_conversion").change( function() {
		ph_canada_post_toggle_based_on_checkbox_status( CA_POST_PREFIX + "enable_usd_conversion", CA_POST_PREFIX + "usd_conversion_rate");
	})

	// Hide Pickup Point Id if Pickup is enabled
	jQuery(CA_POST_PREFIX + "pickup").change( function() {
		ph_canada_post_reverse_toggle_based_on_checkbox_status( CA_POST_PREFIX + "pickup", CA_POST_PREFIX + "pickup_point_id" );
	})
	
	// Non-contract user can only use credit card
	jQuery(CA_POST_PREFIX + "contract_number").change(function(){
		if(this.value.length == 0 ) {
			jQuery(CA_POST_PREFIX + "payment_method").val("CreditCard");
			jQuery(CA_POST_PREFIX + "payment_method").closest('tr').hide();
		}
		else{
			jQuery(CA_POST_PREFIX + "payment_method").closest('tr').show();
		}
	});
	
	// Toggle Availability
	jQuery('#woocommerce_wf_shipping_canada_post_availability').change(function(){
		ph_canada_post_load_availability_options();
	});

	jQuery('#woocommerce_wf_shipping_canada_post_reason_for_export').change(function(){
		ph_canada_post_export_reason_options();

	});

	jQuery(CA_POST_PREFIX+"output_format").change(function(){
		ph_canada_post_qr_code_option();
	});

	// ph_canada_post_show_hide_registration_option();
	// jQuery(CA_POST_PREFIX + "merchant_username, #woocommerce_wf_shipping_canada_post_merchant_password").change( function(){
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
					// Show the main error message
					let error_message = response.Message;

					// Check if 'Details' exists and append all the details
					if (response.Details) {
						error_message += "\n\nDetails:\n";
		
						// Loop through all keys in the 'Details' object and append each key-value pair
						for (let key in response.Details) {
							if (response.Details.hasOwnProperty(key)) {
								error_message += key + ": " + response.Details[key] + "\n";
							}
						}
					}
		
					alert(error_message);  // Show the combined message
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

	// Prevent button click if already clicked
	jQuery('.canada_post_void_shipment').on('click', function(e) {
		jQuery(this).css('pointer-events', 'none');
		jQuery('.canada_post_void_shipment').attr('disabled', 'disabled');
		jQuery('.canada_post_void_shipment').css({"color": "#555", "background": "#f7f7f7", "opacity": ".45", "cursor": "not-allowed" });
	})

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


	/********************************************* Lettermail and Letterpost Box Settings ************************************************/


	jQuery('.ph_canada_post_lettermail_boxes').click(function(){

		jQuery(this).find('.canada_post_toggle_symbol').toggleClass('canada_post_toggle_symbol_click');

		// Check if .ph-lettermail-boxes is already hidden
		if (jQuery('.ph-lettermail-boxes').is(':visible')) {
			jQuery('.ph-lettermail-boxes').hide();
			jQuery('.ph-lettermail-boxes-info').hide();
			jQuery('#ph_lettermail_boxes .titledesc').css('padding-bottom', '0');
			jQuery(this).css('border-bottom', 'none');
		} else {
			jQuery('.ph-lettermail-boxes').show();
			jQuery('.ph-lettermail-boxes-info').show();
			jQuery('#ph_lettermail_boxes .titledesc').css('padding-bottom', '20px');
			jQuery(this).css('border-bottom', '1px solid #c3c4c7');
		}
	});

	
	jQuery('.ph_canada_post_letterpost_boxes').click(function(){

		jQuery(this).find('.canada_post_toggle_symbol').toggleClass('canada_post_toggle_symbol_click');

		// Check if .ph-letterpost-boxes is already hidden
		if (jQuery('.ph-letterpost-boxes').is(':visible')) {
			jQuery('.ph-letterpost-boxes').hide();
			jQuery('.ph-letterpost-boxes-info').hide();
			jQuery('#ph_letterpost_boxes .titledesc').css('padding-bottom', '0');
			jQuery(this).css('border-bottom', 'none');
		} else {
			jQuery('.ph-letterpost-boxes').show();
			jQuery('.ph-letterpost-boxes-info').show();
			jQuery('#ph_letterpost_boxes .titledesc').css('padding-bottom', '20px');
			jQuery(this).css('border-bottom', '1px solid #c3c4c7');
		}
	});

	/********************************************* Packaging Tab Settings ************************************************/

	// Add new box in box packing.
	jQuery('.canada_post_boxes .insert').click( function() {
		var $tbody = jQuery('.canada_post_boxes').find('tbody');
		var size = $tbody.find('tr').size();
		var code = '<tr class="new">\
			<td class="select-check-box check-column"><input type="checkbox" /></td>\
			<td><input type="text" size="10" name="boxes_name[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_outer_length[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_outer_width[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_outer_height[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_inner_length[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_inner_width[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_inner_height[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_box_weight[' + size + ']" /></td>\
			<td><input type="text" size="5" name="boxes_max_weight[' + size + ']" /></td>\
		</tr>';

		$tbody.append( code );

		return false;
	} );

	jQuery('.canada_post_boxes .remove').click(function() {
		var $tbody = jQuery('.canada_post_boxes').find('tbody');

		$tbody.find('.check-column input:checked').each(function() {
			jQuery(this).closest('tr').hide().find('input').val('');
		});

		return false;
	});

	/********************************************* Package Templates Tab Settings ************************************************/

	jQuery('.canada_post_packages .addnew').click(function() {

		var $tbody 	= jQuery('.canada_post_packages').find('tbody');
		var size 	= $tbody.find('tr').size();

		if(size < 20) {

			var code = '<tr class="newproduct">\
			<td class="select-check-box check-column"><input type="checkbox" /></td>\
			<td><input type="text" size="10" name="manual_boxes_name[' + size + ']" /></td>\
			<td><input type="text" size="5" name="manual_boxes_weight[' + size + ']" /></td>\
			<td><input type="text" size="5" name="manual_boxes_length[' + size + ']" /></td>\
			<td><input type="text" size="5" name="manual_boxes_width[' + size + ']" /></td>\
			<td><input type="text" size="5" name="manual_boxes_height[' + size + ']" /></td>\
			</tr>';

			$tbody.append( code );
		}

		if(size >= 19) {
			jQuery('.canada_post_packages .addnew').attr('disabled', true); 
		}

		return false;
	});

	jQuery('.canada_post_packages .delete').click(function() {

		var $tbody = jQuery('.canada_post_packages').find('tbody');
		$tbody.find('.check-column input:checked').each(function() {

			jQuery(this).closest('tr').remove();
			jQuery('.canada_post_packages .addnew').attr('disabled',false);
		});

		return false;
	});

	/********************************************* Help & Support Tab Settings ************************************************/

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

	jQuery('#woocommerce_wf_shipping_canada_post_ph_custom_message').on('change', function(e) {

		ph_validate_custom_tracking_message();
	});

	ph_validate_custom_tracking_message();

	jQuery('#woocommerce_wf_shipping_canada_post_add_trackingpin_shipmentid').on('click', function(e) {
		
		ph_toggle_custom_tracking_message_option();
	});
	
	// Canada Post Shipping Details Toggle
	jQuery('.ph_canada_post_other_details').next('.ph_canada_post_hide_show_product_fields').hide();
	
	jQuery('.ph_canada_post_other_details').click(function(event){
		event.stopImmediatePropagation();
		jQuery('.canada_post_toggle_symbol').toggleClass('canada_post_toggle_symbol_click');
		jQuery(this).next('.ph_canada_post_hide_show_product_fields').toggle();
	});

	/********************************************* Advanced Settings ************************************************/

	var phCPEmailPlaceholders = [
		{ placeholder: '[ORDER_NO]', label: 'Add [ORDER_NO]' },
		{ placeholder: '[ORDER_AMOUNT]', label: 'Add [ORDER_AMOUNT]' },
	];

	if (jQuery(CA_POST_PREFIX + "create_qr_code").is(":checked")) {

		phCPEmailPlaceholders.push({ placeholder: '[QR_CODE_EXPIRY_DATE]', label: 'Add [QR_CODE_EXPIRY_DATE]' });
	}

	var phCPEmailTextarea 	= jQuery('#woocommerce_wf_shipping_canada_post_email_content');
	var phCPButtonContainer = jQuery('<div class="ph-cp-copy-button-container"></div>');

	jQuery.each(phCPEmailPlaceholders, function(index, data) {
		
		var button = jQuery('<button>')
			.attr('type', 'button')
			.addClass('ph-cp-email-copy-btn button-secondary')
			.data('placeholder', data.placeholder)
			.text(data.label);

		phCPButtonContainer.append(button);
	});

	// Add a message element for copy feedback
	var phCPCopyMessage = jQuery('<div class="ph-cp-copy-message"><span class="tick">&#10003;</span>Copied!</div>');
	phCPEmailTextarea.after(phCPButtonContainer);
	phCPEmailTextarea.after(phCPCopyMessage);

	// Handle button click events for copying placeholders
	jQuery('.ph-cp-email-copy-btn').on('click', function() {
		
		let placeholderText = jQuery(this).data('placeholder');

		// Use the Clipboard API to copy text
		navigator.clipboard.writeText(placeholderText).then(function() {
			// Get the textarea and its selection start
			let textareaElem = phCPEmailTextarea[0];
			let start = textareaElem.selectionStart;
			let end = textareaElem.selectionEnd;
			let currentValue = textareaElem.value;

			// Insert text at the cursor position
			textareaElem.value = currentValue.slice(0, start) + placeholderText + currentValue.slice(end);

			// Move the cursor to the end of the inserted text
			textareaElem.selectionStart = textareaElem.selectionEnd = start + placeholderText.length;

			// Show the copied message
			let messageElement = jQuery('.ph-cp-copy-message');

			messageElement.show();

			if (jQuery('.woocommerce-save-button').is(':disabled')) {
				
				jQuery(textareaElem).trigger('change');
			}
			
			setTimeout(function() {
				messageElement.fadeOut();
			}, 2000); // Hide the message after 2 seconds

		}).catch(function(error) {

			console.error('Failed to copy text: ', error);
		});
	});

})

/********************************************* Common Functions ************************************************/

/**
 * Toggle Custom Tracking Message
 */
function ph_toggle_custom_tracking_message_option() {

	if ( jQuery('#woocommerce_wf_shipping_canada_post_add_trackingpin_shipmentid').is(':checked') ) {

		jQuery('#woocommerce_wf_shipping_canada_post_ph_custom_message').closest('tr').show();
	} else {

		jQuery('#woocommerce_wf_shipping_canada_post_ph_custom_message').closest('tr').hide();
	}
}

/**
 * Validate Custom Tracking Message
 */
function ph_validate_custom_tracking_message() {

	let custom_tracking_message = jQuery('#woocommerce_wf_shipping_canada_post_ph_custom_message').val();

	if ( jQuery.trim(custom_tracking_message) !='' && custom_tracking_message.indexOf('[ID]') == -1 ) {

		if( !jQuery( "#invalid_custom_message" ).length ) {

			jQuery('#woocommerce_wf_shipping_canada_post_ph_custom_message').after('<br><span id = "invalid_custom_message" style="color:red">'+Ph_Canada_Post_Platform.custom_tracking_message_error+'</span>');
		} else {
			jQuery('#invalid_custom_message').show();
		}
		jQuery('.woocommerce-save-button').attr('disabled', true);
	} else {
		if( jQuery( "#invalid_custom_message" ).length ) {
			
			jQuery('#invalid_custom_message').hide();
			jQuery('.woocommerce-save-button').attr('disabled', false);
		} 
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
				// Show the main error message
				let error_message = response.message;

				// Check if 'details' exists and append all the details
				if (response.details) {
					error_message += "\n\nDetails:\n";
	
					// Loop through all keys in the 'details' object and append each key-value pair
					for (let key in response.details) {
						if (response.details.hasOwnProperty(key)) {
							error_message += key + ": " + response.details[key] + "\n";
						}
					}
				} else {

					error_message = 'Code: ' +result.code+ '\nMessage: '+ result.message;
				}
	
				alert(error_message);  // Show the combined message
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
	// if( ! jQuery(CA_POST_PREFIX + "merchant_username").val() && ! jQuery(CA_POST_PREFIX + "merchant_password").val() ) {
	if( ! jQuery(CA_POST_PREFIX + "merchant_username").val() ) {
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

	let packing_method = jQuery(CA_POST_PREFIX + "packing_method").val()
	if( packing_method == "per_item" ) {
		
		jQuery(CA_POST_PREFIX + "volumetric_weight").closest('tr').hide();
		jQuery(CA_POST_PREFIX + "max_weight").closest('tr').hide();
		jQuery(CA_POST_PREFIX + "weight_packing_process").closest('tr').hide();
		jQuery(".canada_post_boxes").closest('tr').hide();
	}
	else if( packing_method == "weight" ) {

		jQuery(CA_POST_PREFIX + "volumetric_weight").closest('tr').show();
		jQuery(CA_POST_PREFIX + "max_weight").closest('tr').show();
		jQuery(CA_POST_PREFIX + "weight_packing_process").closest('tr').show();
		jQuery(".canada_post_boxes").closest('tr').hide();
	}
	else {
		jQuery(CA_POST_PREFIX + "volumetric_weight").closest('tr').hide();
		jQuery(CA_POST_PREFIX + "max_weight").closest('tr').hide();
		jQuery(CA_POST_PREFIX + "weight_packing_process").closest('tr').hide();
		jQuery(".canada_post_boxes").closest('tr').show();
	}
}

function ph_canada_post_handle_packages_display() {

	if(  jQuery(CA_POST_PREFIX + "enable_manual_packages").prop('checked') ) {
		jQuery(".canada_post_packages").closest('tr').show();
	} else {
		jQuery(".canada_post_packages").closest('tr').hide();
	}
}

function ph_canada_post_handle_adjustment_code() {

	let taxes_surcharges = jQuery(CA_POST_PREFIX + "use_cost").val();

	if(  taxes_surcharges == 'base' ) {
		jQuery(CA_POST_PREFIX + "adjustment_code").closest('tr').show();
	} else {
		jQuery(CA_POST_PREFIX + "adjustment_code").closest('tr').hide();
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
 * Display of Canada Post lettermail letterpost Packaging Method options
 */
function ph_canada_post_handle_lettermail_letterpost(){
	
	let lettermail = jQuery(CA_POST_PREFIX + "lettermail").val();
	let letterpost = jQuery(CA_POST_PREFIX + "letterpost").val();

	// Handle lettermail
	if ( !lettermail || lettermail.length === 0 ) {

		jQuery(".ph-lettermail-boxes").closest('tr').hide();
	} else {

		jQuery(".ph-lettermail-boxes").closest('tr').show();
	}
	
	// Handle letterpost
	if ( !letterpost || letterpost.length === 0 ) {
		
		jQuery(".ph-letterpost-boxes").closest('tr').hide();
	} else {

		jQuery(".ph-letterpost-boxes").closest('tr').show();
	}

	// Handle packaging method
	if ( (!lettermail || lettermail.length === 0) && (!letterpost || letterpost.length === 0 )) {

		jQuery(CA_POST_PREFIX + "lettermail_packing_method").closest('tr').hide();

	} else {

		jQuery(CA_POST_PREFIX + "lettermail_packing_method").closest('tr').show();
		//jQuery(".canada_post_boxes").closest('tr').show();
	}
}

/**
 * Display of settings (D2PO) based on Additional Options.
 */
function ph_canada_post_additional_options_display() {
	let additional_options = jQuery(CA_POST_PREFIX + "options").val();
	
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
				jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_d2pomsg'>"+d2pomsg+"</p>" );
				d2poer=1;
			} 
		}
		
	}
 if( additional_options == null || jQuery.inArray( 'D2PO', additional_options ) == -1 )
		jQuery(CA_POST_PREFIX + "d2po_max_limit").closest("tr").hide();
	else
		jQuery(CA_POST_PREFIX + "d2po_max_limit").closest("tr").show();

	if( jQuery.inArray( 'COD', additional_options ) != -1 )
	{


		if(jQuery.inArray( 'D2PO', additional_options ) !=-1 )

		{

			if(coder==0 && d2poer==0 && hfper==0)
			{
				jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_codmsg'>"+codmsg+"</p>" );
				coder=1
			}
		}
		else if(jQuery.inArray( 'DNS', additional_options) !=-1 )
		{
			if(coder==0 && d2poer==0 && hfper==0 && dnser ==0)
			{
				jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_codmsg'>"+coddnsmsg+"</p>" );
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

			jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_dnsmsg'>"+dnsmsg+"</p>" );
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
			  jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_hfpmsg'>"+hfpmsg+"</p>" );
				hfper=1;
				}		
			 }
		
 }   
 if(  jQuery.inArray( 'PA19', additional_options ) != -1 )
 {
	if(jQuery.inArray( 'SO', additional_options ) == -1)
	{

	 var a =jQuery( CA_POST_PREFIX + "options" );
	  a.after( "<p style='color:red; padding-right: 25px;'   class='ph_error_p19signmsg'>"+p19signmsg+"</p>" );

	}
	
			
			if(jQuery.inArray( 'PA18', additional_options ) !=-1 || jQuery.inArray( 'DNS', additional_options ) != -1)
			{
				if(p19er==0 && dnser==0 && p18er==0)
				{
			  jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_pa19msg'>"+pa19msg+"</p>" );
			   p19er=1;
			   }
			}
		
	
 }
 if(  jQuery.inArray( 'PA18', additional_options ) != -1)
 {
	if(jQuery.inArray( 'SO', additional_options ) == -1)
	{
	  
	  jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_p18signmsg'>"+p18signmsg+"</p>" );

	}
	if(jQuery.inArray( 'PA19', additional_options ) != -1 || jQuery.inArray( 'DNS', additional_options ) != -1 	)
			
			{
				
				if(p18er==0 && dnser==0 && p19er==0)
				{
				jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_pa18msg'>"+pa18msg+"</p>" );
				p18er=1;
				}
			}

 }
 
 if( jQuery.inArray( 'COV', additional_options ) != -1 ) 
 {
	jQuery( CA_POST_PREFIX + "options" ).after( "<p style='color:red;' class='ph_error_cov'>"+covmsg+"</p>" );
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
		jQuery('#doaction').css('pointer-events', 'none');
		jQuery('#doaction2').css('pointer-events', 'none');

		jQuery( "table" ).block({
			message: null,
			overlayCSS: {
				background: '#fff',
				opacity: 0.5
			}
		});
	}
}
/**
 * Function to get URL parameter by name
 */
function ph_canada_post_get_url_parameter(name) {
	name        = name.replace( /[\[]/, '\\[' ).replace( /[\]]/, '\\]' );
	let regex   = new RegExp( '[\\?&]' + name + '=([^&#]*)' );
	let results = regex.exec( location.search );
	return results === null ? '' : decodeURIComponent( results[1].replace( /\+/g, ' ' ) );
};

/**
 * Add subtab key value pair to the url
 */
function ph_canada_post_update_subtab_to_url() {
	// Check if you are on the UPS plugin page
	if (window.location.href.includes('wf_shipping_canada_post')) {
		let currentUrl = window.location.href;
		let separator = currentUrl.includes('?') ? '&' : '?';
		// Get the class name of the active subtab and extract the value
		let subtabName = jQuery('.ph-canadapost-tab.nav-tab-active').attr('class').match(/tab_([^\s]+)/)?.[1] || '';
		// Check if 'subtab' key is already present in the URL
		let newUrl = currentUrl.includes('subtab=')
			? subtabName ? currentUrl.replace(/(subtab=)[^\&]+/, '$1' + subtabName) : currentUrl.replace(/(\&?subtab=)[^\&]+/, '')
			: currentUrl + separator + 'subtab=' + subtabName;
		window.history.replaceState({}, null, newUrl);
	}
}

function ph_canada_post_qr_code_option() {

	selected = jQuery(CA_POST_PREFIX + 'output_format').val();

	if (selected == '8.5x11') {
		
		jQuery(CA_POST_PREFIX + "create_qr_code").closest('tr').show();
	} else {

		jQuery(CA_POST_PREFIX + "create_qr_code").closest('tr').hide();
	}
}