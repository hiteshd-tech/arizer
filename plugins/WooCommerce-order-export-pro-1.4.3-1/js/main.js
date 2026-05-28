 
var $j = jQuery.noConflict();

jQuery(document).ready(function() {

	
	jQuery('.jemexp-datepicker').datepicker({
		dateFormat: 'yy-mm-dd'
	});
	
	jQuery('.jem-datetimepicker').datetimepicker({
		dateFormat: 'yy-mm-dd'
	});
	
	//Vertical tabs on export tab
    //jQuery( "#export-tabs" ).tabs().addClass( "ui-tabs-vertical ui-helper-clearfix" );
    //jQuery( "#export-tabs li" ).removeClass( "ui-corner-top" ).addClass( "ui-corner-left" );

    
	
	//Vertical Tabs
	jQuery('div.vert-tabs-container').each(function(){
		jQuery(this).find('div.jemex-panel:not(:first)').hide();
	});
	
	jQuery('ul.jemex-vert-tabs a').click(function(){
		var outer_panel =  jQuery(this).closest('div.vert-tabs-container');
		jQuery('ul.jemex-vert-tabs li', outer_panel).removeClass('active');
		jQuery(this).parent().addClass('active');
		jQuery('div.jemex-panel', outer_panel).hide();
		jQuery( jQuery(this).attr('href') ).show();
		return false;
	});
	
	
	//Lets handle the clicks when a new export type is selected
	jQuery("input[type=radio][name=datatype]").on('change', function(){
		
		
		
		$entity = jQuery(this).attr("value") + '-div';
		
		//we need to load the field, labels & filter tabs with the appropriate data...
		
		//FIELDS
		//first hide all fields
		jQuery(".export-fields").css("display", "none");
		
		//and display our one
		jQuery('#' + $entity).css("display", "block");
		
		//do the same for the LABELS
		//first hide all labels
		jQuery(".export-labels").css("display", "none");
		
		//and display our one
		$entity = jQuery(this).attr("value") + '-labels-div';
		jQuery('#' + $entity).css("display", "block");
		
		//do the same for the FILTERS
		//first hide all labels
		jQuery(".export-filters").css("display", "none");
		
		//and display our one
		$entity = jQuery(this).attr("value") + '-filters-div';
		jQuery('#' + $entity).css("display", "block");
		

		//do the same for the SCHEDULED
		//first hide all labels
		jQuery(".export-scheduled").css("display", "none");
		
		//and display our one
		$entity = jQuery(this).attr("value") + '-scheduled-div';
		jQuery('#' + $entity).css("display", "block");
		
		
		//and change the title!
		jQuery('#entity-type-title').text(jQuery(this).attr("value"));
		
		//update the hidden field with the name of the entity
		jQuery('#entity-being-edited').val(jQuery(this).attr("value"));
		
		//update the hidden field for the export
		jQuery('#entity-to-export').val(jQuery(this).attr("value"));
		
		//update the Submit Buttons
		jQuery('#submit-export').val('Export ' +  jQuery(this).attr("value") );
		jQuery('#submit2-export').val('Export ' +  jQuery(this).attr("value") );
		
		
	});
	

	tab = $j('#current-tab').html();

	//if we are not editing an existing entity default it
	entity = $j('#current-entity').html();
	
	//Lets default on first load to selecting the first datatype
	if(entity == ''){
		//if for some reason we have a blank entity then default to the first one
		jQuery('input[name=datatype]:first').attr("checked", true).trigger('change');
	} else {
		//other wise we have an entity  lets seacrh for it an activate it, the id is simply the entity value e.g. Order, Product etc
		jQuery('#' + entity).attr("checked", true).trigger('change');

		
	}

	//lets handle the export select all and select none
	
	//Select ALL
	$j("#export-select-all").click(function(){
		
		//first we find the labels that are visible - these are the active ones, then the input fields
		$j('.export-fields:visible input').prop('checked', true);
	});

	//Select NONE
	$j("#export-select-none").click(function(){
		
		//first we find the labels that are visible - these are the active ones, then the input fields
		$j('.export-fields:visible input').prop('checked', false);
	});

	
	//*****************
	//FILTER STUFF ORDERS
	//*****************
	
	//Handle select ALL & NONE on order filter
	
	//Select ALL
	$j("#order-filter-select-all-status").click(function(){
		
		$j('.jem-order-status input').prop('checked', true);
		return false;
	});

	$j("#order-filter-select-none-status").click(function(){
		
		$j('.jem-order-status input').prop('checked', false);
		return false;
	});

	
	//******************************************
	//ORDER DATE FILTER RADIO CHANGES
	// Handles when the radio button is changed
	//******************************************
	$j('.jemex-order-date-filter').change(function(){
		
		//if it is a custom date change then lets enable the custom dat efields otherwise disable
		val = $j(this).val();
		
		if(val == 'custom'){
			$j(this).closest('.jemex-order-filters-holder').find('.jemexp-datepicker').prop('disabled', false);
			
		} else {
			$j(this).closest('.jemex-order-filters-holder').find('.jemexp-datepicker').prop('disabled', true);
			
		}
		
	});
	
	//Now set the default
	//$j('.jemex-order-date-filter:radio[value=all]').prop('checked', true);
	
	//******************************************************
	//generic select all/none 
	//just add the class jem-select-all or jem-select-none
	//it wil select all/none of all checxkboxes in parent 
	//******************************************************
	$j('.jem-select-all').click(function(){
		
		//get the PARENT div
		div = $j(this).closest('div');
		$j(div).find('input').prop('checked', true);
		return false;
	});
	
	$j('.jem-select-none').click(function(){
		
		//get the PARENT div
		div = $j(this).closest('div');
		$j(div).find('input').prop('checked', false);
		return false;
	});
	
	//Lets set the correct tab
	tab = $j('#current-tab').html();
	subTab = $j('#current-sub-tab').html();
	console.log('we are here ' + tab + 'sub ' + subTab);
	selectTab(tab, subTab);

	//LETS SET THE DEFAULTS
	//$j('.export-fields input[type=checkbox]').prop('checked', true);
	//$j('.jem-order-status input[type=checkbox]').prop('checked', true);
	
	//************************************
	// Handle clicks on SAVE AS DEFAULT
	//************************************
	$j('.jemxp_save_defaults').click(function(){
		//change the destination to save default
		$j("[name='action']").attr('value', 'save_defaults');
		
	});
	
	//************************************
	// Handle clicks on SAVE SCHEDULE
	//************************************
	$j('.schedule-submit').click(function(){
		//check if the user has entered the correct data!
		
		//alert('it worky');

		//first did they select a custom frequency
		div = $j(this).closest('div');
		val = $j(div).find('input[name=freq]:checked').val();
		if(val == 'custom'){
			//they must have entered a time
			t = $j(div).find('input[name=custom_time]').val();
			
			if( isNaN(t) || t==""){
				//not a number entrered
				alert('Please enter a frequency time');
				return false;
			} 
			
			
		}

		//no see if they entered an email address
		val = $j(div).find('input[name=delivery]:checked').val();
		if(val == 'email'){
			//they must have entered a time
			t = $j(div).find('input[name=email]').val();
			
			if( t == ""){
				//blank 
				//at some point do a full email check
				alert('Please enter an email for delivery');
				return false;
			} 
			
			
		}
		
		
		
		return;

	});
	
	//********************************************
	//Enable/disbale fields on the SCHEDULED tab
	//********************************************

	//FREQUENCY
	$j('.jemxp-every').change(function(){

		//enable the custom_time input field
		$j(this).siblings('input[name=custom_time]').prop('disabled', false);
	});

	$j('.jemxp-not-every').change(function(){
		//disable the custom_time input field
		$j(this).siblings('input[name=custom_time]').prop('disabled', true);
	});

	//START TIME
	$j('.jemxp-start-time').change(function(){

		//enable the custom_time input field
		$j(this).siblings('input[name=when]').prop('disabled', false);
	});

	$j('.jemxp-not-start-time').change(function(){
		//disable the custom_time input field
		$j(this).siblings('input[name=when]').prop('disabled', true);
	});

	//DELIVERY METHID
	$j('.jemxp-email').change(function(){

		//enable the custom_time input field
		$j(this).siblings('input[name=email]').prop('disabled', false);
	});

	$j('.jemxp-not-email').change(function(){
		//disable the custom_time input field
		$j(this).siblings('input[name=email]').prop('disabled', true);
	});
	
	
	//Now trigger the radio buttons on the schedule page that are checked - will cause the show/hide behaviour to be called
	$j('.jemex-scheduled input[type=radio]:checked').change();
	
	//TURN ON SELECT2 
	/*$j('.select2-product').select2();*/
	
	
	//This hooks into the filter SUBMIT button. We share a form with fields so it doesn't know which one was pressed
	//we set a value if it is the filter buttin
	$j('.jemex-filter-submit').click(function(){
		//and set the var
		$j(this.form).find('[name=filter-override]').val('filters');
	});


	//************************************
	// Handle clicks on TEST EMAIL button
	//************************************
	$j('.jemex_test_email').click(function(){

		//OK get the headers, then make an ajax call

		var toAddr = $j('#jemex_export_to_address').val();
		var mime = $j('#jemex_export_mime_version').val();
		var contentType = $j('#jemex_export_content_type').val();
		var fromAddr = $j('#jemex_export_email_from').val();
		var lineBreak = $j("input[type='radio'][name='jemex_export_line_break']:checked").val();


		var msg = toAddr+ ":" + mime + ":" + contentType + ":" + fromAddr +":" + lineBreak;
		//alert(msg);

		//clear any previous message
		$j('.jemex-email-result-text').text('');
		$j('.jemex-email-headers').text('');

		//show spinner
		$j('.jemex-email-spinner').addClass('is-active');
		$j('.jemex-email-spinner').show();
		$j('.jemex-email-result').show();

		var data = {
			'action': 'jemex_test_email',
			'mime': mime,
			'contenttype': contentType,
			'fromaddr': fromAddr,
			'linebreak': lineBreak,
			'toaddr': toAddr

		};

		// since 2.8 ajaxurl is always defined in the admin header and points to admin-ajax.php
		jQuery.post(ajaxurl, data, function(response) {

			//remove spinner
			$j('.jemex-email-result .spinner').removeClass('is-active');
			$j('.jemex-email-spinner').hide();

			if(response.result == true){
				$j('.jemex-email-result-text').text('Email sent successfully');
			} else {
				$j('.jemex-email-result-text').text('FAILED TO SEND EMAIL');

			}

			$j('.jemex-email-headers').text(response.headers);

			//alert('Got this from the server: ' + response);
		});
	});

});




//Selects the right tabs & also the entity
function selectTab(tab, subTab){
	console.log('got a tab' + tab + 'with sub ' + subTab);
	
	
	//lets activate the apropriate tab
	//we fake a click and the rest takes place automagically
	switch(tab){
	
		//EXPORT TAB
		case "export" :
			switch(subTab){
			case "fields":
				$j("#vert-field-tab").trigger("click");
				break;
				
			case "labels":
				$j("#vert-label-tab").trigger("click");
				break;
				
			case "filters":
				$j("#vert-filter-tab").trigger("click");
				break;
				
			case "schedule":
				$j("#vert-scheduled-tab").trigger("click");
				break;
				

			}
			break;
			
		//SETTINGS TAB
		case "settings" :
			break;
	}
	
	
}


