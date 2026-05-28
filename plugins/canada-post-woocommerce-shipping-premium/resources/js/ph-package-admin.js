var unpackedItems;
var storedPackages;
var manual;

jQuery(document).ready(function() {

	unpackedItems 	= ph_cp_stored_packages.allProducts;
	storedPackages 	= ph_cp_stored_packages.storedPackage;
	manual   		= ph_cp_stored_packages.manual_package;

	jQuery(document).on('click','.ph_canadapost_package_template',function() {

		var btid 	= parseInt( jQuery(this).data("id") );
		name  		= manual[btid].name;
		weight 		= manual[btid].Weight;
		length 		= manual[btid].Length;
		width 		= manual[btid].Width;
		height 		= manual[btid].Height;

		jQuery('.ph_canada_post_package_box_name').val(name);
		jQuery('.ph_canadapost_package_weight').val(weight);
		jQuery('.ph_canadapost_package_length').val(length);
		jQuery('.ph_canadapost_package_width').val(width);
		jQuery('.ph_canadapost_package_height').val(height);

	});

	jQuery(document).on('click', '.ph_canadapost_package_line_remove', function() {

		var removingPackage 	= parseInt( jQuery(this).data("id") );

		if( storedPackages[removingPackage] ) {

			jQuery.each(storedPackages[removingPackage], function( productId, available ){

				unpackedItems[productId].quantity = parseInt(unpackedItems[productId].quantity) + parseInt(available.quantity);
			});

			delete storedPackages[removingPackage];
		}

		jQuery(this).closest('tr').remove();

		if( jQuery('#ph_canada_post_package_list .ph_canadapost_package_line_remove').length == 0 && jQuery('#ph_canada_post_package_list .ph_no_package_message').length == 0 ) {

			// Patch: Adding 2 because Dimensions Column has 3 Columns Merged together
			var columns = jQuery('#ph_canada_post_package_list tr th:visible').length + 2;
			var spanCol = columns - 1;

			var new_row  = '<tr class="ph_no_package_message">';
			new_row 	+= '<td colspan="'+spanCol+'" style="text-align: center;"><b>Atleast one package required for Label Generation</b></td>';
			new_row 	+= '<td style="text-align: center;"><a class="button package_action_button ph_canadapost_package_line_add"><b>+</b></a></td>';
			new_row 	+= '</tr>';

			jQuery('#ph_canada_post_package_list tr:last').after(new_row);

			jQuery(".ph_canada_post_generate_packages_rates").attr("disabled", true);
			jQuery(".canadapost_create_shipment").attr("disabled", true);
		}
	});

	// Show Package Products
	jQuery(document).on('click', '.package_product', function() {

		var tableData;

		var editingPackage 	= parseInt( jQuery(this).data("id") );
		var thisRow 		= jQuery(this).closest('tr');
		let ph_dialog_btn_name 	= 'Save';

		jQuery(thisRow).removeClass('error_package_row');
		jQuery(".error_package_message").remove();

		tableData  = `<table class='ph_canadapost_package_products'><tr><th>Product Name</th><th>Available Quantity</th><th>Weight</th><th>Add to Package</th></tr>`;

		let total_no_quantity 		= 0;

		jQuery.each(unpackedItems, function( productId, available ){

			if( storedPackages[editingPackage] && storedPackages[editingPackage][productId] ) {

				total_no_quantity 		 += storedPackages[editingPackage][productId].quantity;
			}

		});

		if ( total_no_quantity > 1 ) {

			ph_equal_weight_unit = parseFloat( Math.floor( jQuery('#phCanadaPostPackageWeight_'+editingPackage).val() / total_no_quantity * 1000) / 1000);
		} else {
			ph_equal_weight_unit = parseFloat(  Math.floor( jQuery('#phCanadaPostPackageWeight_'+editingPackage).val()* 1000) / 1000);
		}

		jQuery.each(unpackedItems, function( productId, available ){

	        let quantity 		= 0;

	        let cAvailable = Object.assign({},available);

			let productName 	= cAvailable.productName;
			let availableQty 	= parseInt(cAvailable.quantity);
			let weight_unit  	= parseFloat(cAvailable.weight);

			if( storedPackages[editingPackage] && storedPackages[editingPackage][productId] ) {
				weight_unit 	= parseFloat(storedPackages[editingPackage][productId].weight);
				quantity 		= storedPackages[editingPackage][productId].quantity;
			}

			if ( parseInt(quantity) == 0 ) {
				weight_unit = 0;
			} else {
				weight_unit = ph_equal_weight_unit
			}

			let is_readonly 		= '';

			if ( !jQuery('#ph_canada_post_package_manual').is(':checked') ) {

				is_readonly 		= 'readonly';
				ph_dialog_btn_name 	= 'Close';

				if ( storedPackages[editingPackage].hasOwnProperty(productId) ) {
					
					weight_unit = storedPackages[editingPackage][productId].weight;

				} else {

					weight_unit = 0;
				}
			}

			let checkNumber = parseInt(availableQty) + parseInt(quantity);

			tableData += `<tr>`;
			tableData += `	<td>`;
			tableData += `		<input id="productname_`+productId+`" type="text" class="cp_product_name" value="`+productName+`" readonly>`;
			tableData += `	</td>`;
			tableData += `	<td>`;
			tableData += `		<input id="productavailQty_`+productId+`" type="text" class="cp_product_availQty" value="`+availableQty+`" readonly>`;
			tableData += `	</td>`;
			tableData += `	<td>`;
			tableData += `		<input id="productweight_`+productId+`" type="number" class="cp_product_weight" value="`+weight_unit+`" readonly>`;
			tableData += `	</td>`;
			tableData += `	<td>`;
			tableData += `		<input id="productqty_`+productId+`" type="number" class="cp_product_qty" value="`+quantity+`" min="0" max="`+checkNumber+`" step="1" style="width: 100%" `+is_readonly+`> `;
			tableData += `		<input id="originalQty_`+productId+`" type="hidden" class="cp_origqty" value="`+quantity+`">`;
			tableData += `	</td>`;
			tableData += `</tr>`;

		});

		jQuery( function() {

			jQuery( tableData ).dialog({

				title: "Package Products",
				modal: true,
				closeText: "",
				buttons: [{
					text: ph_dialog_btn_name,
					click: function() {

						jQuery("input[class='cp_product_qty']").map(function(index, item){

							let textBoxId 	= jQuery(item).attr('id');
							let ids 		= textBoxId.split('_');
							// Multipart addon compatibility - removed parseInt to handle product id with suffix.
							let product_id = ids[1];
							let qty 		= parseInt( jQuery(this).val() );

							let productNameTextBoxId 	= 'productname_' + product_id;
							let productName 			= jQuery("input[id="+productNameTextBoxId+"]").val();

							let productWeightId 		= 'productweight_' + product_id;
							let weightValue 			= jQuery("#" + productWeightId).val();

							let originalQtyTextBoxId 	= 'originalQty_' + product_id;
							let origalQtyValue 			= jQuery("input[id="+originalQtyTextBoxId+"]").val();
							let availablityChange 		= parseInt(origalQtyValue) - parseInt(qty);

							unpackedItems[product_id].quantity  = parseInt(unpackedItems[product_id].quantity) + parseInt(availablityChange);

							if( unpackedItems[product_id].quantity < 0 ) {

								unpackedItems[product_id].quantity = 0;
							}
							
							if (storedPackages[editingPackage]) {

								if (storedPackages[editingPackage][product_id]) {

									storedPackages[editingPackage][product_id].quantity =  parseInt(qty);	
								} else{
									storedPackages[editingPackage][product_id] = { 'productId' : product_id, 'productName' : productName, 'quantity' : parseInt(qty), 'weight': weightValue }
								}

							} else {
								storedPackages[editingPackage] = {};

								storedPackages[editingPackage][product_id] = { 'productId' : product_id, 'productName' : productName, 'quantity' : parseInt(qty), 'weight': weightValue }
							}
							
						});				

						jQuery( this ).dialog( "close" );
						jQuery('.ph_canadapost_package_products').remove();
						
					},
					style:"padding:2px",
				}],
				create: function( event, ui ) {

					jQuery('input[type="number"]').on('keyup',function(){

						value 	= parseInt(jQuery(this).val());
						min 	= parseInt(jQuery(this).attr('min'));
						max 	= parseInt(jQuery(this).attr('max'));

						if (value < min || !value || isNaN(value) ) {
							jQuery(this).val(min);
						} else if (value > max){
							jQuery(this).val(max);
						}

					});
				},
				beforeClose: function( event, ui ) {
					jQuery('.ph_canadapost_package_products').remove();
				},
				minWidth: 750,
				minHeight: 200,
			});
		});

	});

	// To get rates on order page
	jQuery("a.ph_canada_post_generate_packages_rates").on("click", function(e) {

		e.preventDefault();

		jQuery('tr').removeClass('error_package_row');
		jQuery(".error_package_message").remove();
		jQuery(".error_add_options_message").remove();


		var packageResult = ph_get_order_packages();

		if (packageResult.error || jQuery.isEmptyObject(packageResult.orderPackage) ) {

			var errorAddOptionsDiv = addOptionErrorMessage(packageResult);

			var errorPackageDiv = '<div class="error_package_message">Please check if the packages have weight and products are assigned to them.</div>';

			if( !packageResult.addOptionsError ) {
				jQuery.each(packageResult.errorPackages, function( key, packageID ){

					jQuery('#phCanadaPostPackageWeight_'+packageID).closest('tr').addClass('error_package_row')

				});
			}

			if( jQuery('.error_package_message').length == 0 && !packageResult.addOptionsError ) {

				jQuery('#ph_canada_post_package_list').after(errorPackageDiv);
			}
			if( jQuery('.error_add_options_message').length == 0 && packageResult.addOptionsError ) {

				jQuery('.ph_canada_post_generate_packages_rates').before(errorAddOptionsDiv);
				isshipmentAlreadyClicked = false;
			}

		} else {

			var packages = JSON.stringify( packageResult.orderPackage );

			if(  ph_cp_stored_packages.packageEncryption ) {
				
				var Base64 = {
					_keyStr:"ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",
					encode:function(e){var t="";var n,r,i,s,o,u,a;var f=0;e=Base64._utf8_encode(e);while(f<e.length){n=e.charCodeAt(f++);r=e.charCodeAt(f++);i=e.charCodeAt(f++);s=n>>2;o=(n&3)<<4|r>>4;u=(r&15)<<2|i>>6;a=i&63;if(isNaN(r)){u=a=64}else if(isNaN(i)){a=64}t=t+this._keyStr.charAt(s)+this._keyStr.charAt(o)+this._keyStr.charAt(u)+this._keyStr.charAt(a)}return t},
					decode:function(e){var t="";var n,r,i;var s,o,u,a;var f=0;e=e.replace("/++[++^A-Za-z0-9+/=]/g","");while(f<e.length){s=this._keyStr.indexOf(e.charAt(f++));o=this._keyStr.indexOf(e.charAt(f++));u=this._keyStr.indexOf(e.charAt(f++));a=this._keyStr.indexOf(e.charAt(f++));n=s<<2|o>>4;r=(o&15)<<4|u>>2;i=(u&3)<<6|a;t=t+String.fromCharCode(n);if(u!=64){t=t+String.fromCharCode(r)}if(a!=64){t=t+String.fromCharCode(i)}}t=Base64._utf8_decode(t);return t},
					_utf8_encode:function(e){e=e.replace("/\r\n/g","n");var t="";for(var n=0;n<e.length;n++){var r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r)}else if(r>127&&r<2048){t+=String.fromCharCode(r>>6|192);t+=String.fromCharCode(r&63|128)}else{t+=String.fromCharCode(r>>12|224);t+=String.fromCharCode(r>>6&63|128);t+=String.fromCharCode(r&63|128)}}return t},
					_utf8_decode:function(e){var t="";var n=0;var r=c1=c2=0;while(n<e.length){r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r);n++}else if(r>191&&r<224){c2=e.charCodeAt(n+1);t+=String.fromCharCode((r&31)<<6|c2&63);n+=2}else{c2=e.charCodeAt(n+1);c3=e.charCodeAt(n+2);t+=String.fromCharCode((r&15)<<12|(c2&63)<<6|c3&63);n+=3}}return t}
				}

				packages 	= Base64.encode(packages);
			}

			location.href = this.href + '&packages=' + packages;

		}

		return false;
	});
	// End for get rates on order page

	function addOptionErrorMessage(packageResult) {
		errorAddOptionsDiv = '';
		if (packageResult.addOptionsname == 'cod') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post does not support COD with D2P0. Please select the appropriate options and try again!</div>';
		}
		else if (packageResult.addOptionsname == 'd2po') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post does not support DNS with Age proof,HFP or D2P0. Please select the appropriate options and try again!</div>';
		}
		else if (packageResult.addOptionsname == 'coddns') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post consider COD by default as HFP and does not support HFP with DNS. Please select the appropriate options and try again!</div>';
		}
		else if (packageResult.addOptionsname == 'hfp') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post does not support HFP with D2P0 or DNS. Please select the appropriate options and try again!</div>';

		}
		else if (packageResult.addOptionsname == 'padns') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post does not support Age proof with DNS. Please select the appropriate options and try again!</div>';
		}
		else if (packageResult.addOptionsname == 'pa1819') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Select any one of the Age Proof and try again!</div>';
		}
		else if (packageResult.addOptionsname == 'pasign') {
			errorAddOptionsDiv = '<div class="error_add_options_message">Canada Post does not support Age proof without signature option. Please select the appropriate options and try again!</div>';
		}


		return errorAddOptionsDiv;

	}

	var isshipmentAlreadyClicked = false;

	// To create shipment
	jQuery("a.canadapost_create_shipment").on("click", function(e) {

		if (isshipmentAlreadyClicked == false) {

			isshipmentAlreadyClicked = true;

			e.preventDefault();

			jQuery('tr').removeClass('error_package_row');
			jQuery(".error_package_message").remove();
			jQuery(".error_add_options_message").remove();

			var packageResult = ph_get_order_packages( true );

			if (packageResult.error || jQuery.isEmptyObject(packageResult.orderPackage) ) {

				var errorAddOptionsDiv = addOptionErrorMessage(packageResult);
				var errorPackageDiv 	= '<div class="error_package_message">Please check if the packages have weight and products are assigned to them.</div>';
				if( !packageResult.addOptionsError ) {
					jQuery.each(packageResult.errorPackages, function( key, packageID ){

						jQuery('#phCanadaPostPackageWeight_'+packageID).closest('tr').addClass('error_package_row')

					});
				}
				if( jQuery('.error_package_message').length == 0 && !packageResult.addOptionsError ) {

					jQuery('#ph_canada_post_package_list').after(errorPackageDiv);
				}

				if( jQuery('.error_add_options_message').length == 0 && packageResult.addOptionsError ) {

					jQuery('.canadapost_create_shipment').before(errorAddOptionsDiv);
					isshipmentAlreadyClicked = false;
				}

			} else {

				var packages = JSON.stringify( packageResult.orderPackage );

				if(  ph_cp_stored_packages.packageEncryption ) {

					var Base64 = {
						_keyStr:"ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",
						encode:function(e){var t="";var n,r,i,s,o,u,a;var f=0;e=Base64._utf8_encode(e);while(f<e.length){n=e.charCodeAt(f++);r=e.charCodeAt(f++);i=e.charCodeAt(f++);s=n>>2;o=(n&3)<<4|r>>4;u=(r&15)<<2|i>>6;a=i&63;if(isNaN(r)){u=a=64}else if(isNaN(i)){a=64}t=t+this._keyStr.charAt(s)+this._keyStr.charAt(o)+this._keyStr.charAt(u)+this._keyStr.charAt(a)}return t},
						decode:function(e){var t="";var n,r,i;var s,o,u,a;var f=0;e=e.replace("/++[++^A-Za-z0-9+/=]/g","");while(f<e.length){s=this._keyStr.indexOf(e.charAt(f++));o=this._keyStr.indexOf(e.charAt(f++));u=this._keyStr.indexOf(e.charAt(f++));a=this._keyStr.indexOf(e.charAt(f++));n=s<<2|o>>4;r=(o&15)<<4|u>>2;i=(u&3)<<6|a;t=t+String.fromCharCode(n);if(u!=64){t=t+String.fromCharCode(r)}if(a!=64){t=t+String.fromCharCode(i)}}t=Base64._utf8_decode(t);return t},
						_utf8_encode:function(e){e=e.replace("/\r\n/g","n");var t="";for(var n=0;n<e.length;n++){var r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r)}else if(r>127&&r<2048){t+=String.fromCharCode(r>>6|192);t+=String.fromCharCode(r&63|128)}else{t+=String.fromCharCode(r>>12|224);t+=String.fromCharCode(r>>6&63|128);t+=String.fromCharCode(r&63|128)}}return t},
						_utf8_decode:function(e){var t="";var n=0;var r=c1=c2=0;while(n<e.length){r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r);n++}else if(r>191&&r<224){c2=e.charCodeAt(n+1);t+=String.fromCharCode((r&31)<<6|c2&63);n+=2}else{c2=e.charCodeAt(n+1);c3=e.charCodeAt(n+2);t+=String.fromCharCode((r&15)<<12|(c2&63)<<6|c3&63);n+=3}}return t}
					}

					packages 	= Base64.encode(packages);
				}

				location.href = this.href + '&packages=' + packages;
			}

			return false;
		}

		if (isshipmentAlreadyClicked) {	

			e.preventDefault();
			jQuery('.canadapost_create_shipment').attr('disabled', 'disabled');
			jQuery('.canadapost_create_shipment').css({"color": "#555", "background": "#f7f7f7", "opacity": ".45", "cursor": "not-allowed" });
			return false;
		}

	});
	// End for create shipment

	// For disable Services for every generated packages when service selected from Get Rates
	jQuery(document).on("change", ".ph_canadapost_service_choosing_radio", function(){

		if (jQuery(".ph_canadapost_service_choosing_radio:checked").val() == 'ph_canadapost_individual_service') {
			jQuery(".ph_canadapost_package_service").prop("disabled", false);
		} else {
			jQuery(".ph_canadapost_package_service").val(jQuery(".ph_canadapost_service_choosing_radio:checked").val()).change();
			jQuery(".ph_canadapost_package_service").prop("disabled", true);  
		}
	});
	// End for disable Services for every generated packages when service selected from Get Rates
    
	// For disable Coverage based on selection
	ph_toggle_edit_option_for_coverage();
	
	jQuery(document).on("change", "#ph_canadapost_cov", function(){
		
		ph_toggle_edit_option_for_coverage();
	});


	jQuery("#ph_canada_post_package_manual").on("change",  function() {

		if ( jQuery(this).is(':checked') ) {

			let ph_alert_message = ph_cp_stored_packages.ph_manual_package_notes['note'] +'\n\n* '+ph_cp_stored_packages.ph_manual_package_notes['note1']+'\n* '+ph_cp_stored_packages.ph_manual_package_notes['note2']+'\n* '+ph_cp_stored_packages.ph_manual_package_notes['note3'];

			if ( !confirm(ph_alert_message) ) {

				jQuery(this).prop('checked', false);
			}

		}

		ph_toggle_package_details();

	});
	
	ph_toggle_package_details();
});

/*
* Toggle package details
*/
function ph_toggle_package_details(){

	if ( jQuery('#ph_canada_post_package_manual').is(':checked') ) {

		jQuery(".ph_canadapost_package_details").prop("readonly",false);
		jQuery(".ph_canadapost_package_template").show();
		jQuery(".ph-add-package").show();		
		jQuery('#ph_canada_post_package_manual').attr("disabled", true);
	} else {

		jQuery(".ph_canadapost_package_details").prop("readonly",true);
		jQuery(".ph_canadapost_package_template").hide();
		jQuery(".ph-add-package").hide();
		jQuery('#ph_canada_post_package_manual').removeAttr("disabled");
	}
}

function ph_get_order_packages( shipment = false ) {

	let returnObject = { error: false, errorPackages : [], orderPackage : {}, addOptionsError: false };
	let orderPackage = {};

	jQuery("input[class='ph_canadapost_package_weight ph_canadapost_package_details']").map(function(index, item){

		let packageBoxId 	= jQuery(item).attr('id');
		let pids 			= packageBoxId.split('_');
		let packageId 		= parseInt( pids[1] );

		let products 			= {};
		orderPackage[packageId] = {};

		let lengthTextBoxId 	= 'phCanadaPostPackageLength_' + packageId;
		let widthTextBoxId 		= 'phCanadaPostPackageWidth_' + packageId;
		let heightTextBoxId 	= 'phCanadaPostPackageHeight_' + packageId;
		let boxNameTextBoxId 	= 'phCanadaPostManualBoxName_' + packageId;
		//PDS-123
		let coverageTextBoxId 	= 'phCanadaPostPackageCoverage_' + packageId;
		
		let weight 	= parseFloat( jQuery(this).val() );
		let length 	= parseFloat( jQuery("input[id="+lengthTextBoxId+"]").val() );
		let width 	= parseFloat( jQuery("input[id="+widthTextBoxId+"]").val() );
		let height 	= parseFloat( jQuery("input[id="+heightTextBoxId+"]").val() );
		let coverage_value	= parseFloat( jQuery("input[id="+coverageTextBoxId+"]").val() );
		let boxName = jQuery("input[id="+boxNameTextBoxId+"]").val();
		let serviceTextBoxId 	= 'phCanadaPostPackageService_' + packageId;
		let serviceName 		= jQuery("select[id="+serviceTextBoxId+"]").val();
		let sign 				= jQuery('#ph_canadapost_sign').is(':checked');
		let pa18 				= jQuery('#ph_canadapost_18_proof').is(':checked');
		let pa19 				= jQuery('#ph_canadapost_19_proof').is(':checked');
		let cod			    	= jQuery('#ph_canadapost_cod').is(':checked');
		let cov			    	= jQuery('#ph_canadapost_cov').is(':checked');
		let hfp			    	= jQuery('#ph_canadapost_hfp').is(':checked');
		let dns			    	= jQuery('#ph_canadapost_dns').is(':checked');
		let us_dec_id		    = jQuery('#ph_canada_post_us_declaration_id').val();

		let ph_manual_package   = false;
		let product_quantity = 0;

		if ( jQuery('#ph_canada_post_package_manual').is(':checked') ) {

			ph_manual_package = true;
		}

		if( !weight || weight == 0 ) {

			returnObject.error = true;	
			returnObject.errorPackages.push(packageId);
		}

		if( storedPackages[packageId] ) {
			
			flag = 1;
			jQuery.each(storedPackages[packageId], function( productId, packageData ){

				if( packageData.quantity ) {

					flag = 0;

					return false;
				}
			});

			if( flag ) {

				returnObject.error = true;	
				returnObject.errorPackages.push(packageId);
			}else{

				products 				= storedPackages[packageId];

				jQuery.each(products, function( productId, packageData ) {

					product_quantity += parseInt(packageData.quantity);
				});

				// Remove Product Name Before appending it to URL
				jQuery.each(products, function( productId, packageData ) {

					packageData.productName = '';

					if ( ph_manual_package ) {

						products[productId]['weight'] = parseFloat(  Math.floor( (weight/product_quantity) * 1000) / 1000);
					}
				});
			}

		}else{

			returnObject.error = true;	
			returnObject.errorPackages.push(packageId);
		}

			var d2po                =jQuery('#ph_canada_post_deliver_to_po').val();
			if(typeof d2po == 'undefined')
			{
				var d2po='';
			}

			if( cod && d2po!='')
			{
			returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='cod';
			returnObject.errorPackages.push(packageId);
			}
			else if(d2po!='' && dns)
			{
				returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='d2po';
			returnObject.errorPackages.push(packageId);
			}
			else if(cod && dns)
			{
				returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='coddns';
			returnObject.errorPackages.push(packageId);
			}
			else if((hfp && d2po!='') || (hfp && dns) )
			{
				returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='hfp';
			returnObject.errorPackages.push(packageId);	
			}
			else if((pa18 && dns) ||(pa19 && dns))
			{
				returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='padns';
			returnObject.errorPackages.push(packageId);	
			}
			else if((pa18 && !sign) || (pa19 && !sign))
			{
				returnObject.error = true;
			returnObject.addOptionsError = true;
			returnObject.addOptionsname ='pasign';
			returnObject.errorPackages.push(packageId);
			}
				
			if( pa18 && pa19 ) {

				returnObject.error = true;
				returnObject.addOptionsError = true;
				returnObject.addOptionsname ='pa1819';
				returnObject.errorPackages.push(packageId);

			}
			
			 else {

				let signature 	= false;
				let proof_18 	= false;
				let proof_19 	= false;
				let codmode     = false;
				let coverage = false;
				let pickupcard = false;
				let donotsafedrop = false;


				if( sign ) {  signature = true; }
				if( pa18 ) {  proof_18 = true; }
				if( pa19 ) {  proof_19 = true; }	
				if( cod )  {  codmode = true; }
				if( cov )  {  coverage = true; }
				if( hfp )  {  pickupcard = true; }
				if( dns )  {  donotsafedrop= true; }

				let addOptions = { 'sign' : signature, 'pa18' : proof_18, 'pa19' : proof_19 , 'cod' : codmode , 'cov': coverage , 'hfp': pickupcard ,'dns':donotsafedrop, 'manual_package':ph_manual_package, 'us_dec_id': us_dec_id };

				orderPackage[packageId] = { 'weight' : weight, 'length' : length, 'width' : width, 'height' : height, 'products' : products,'coverage_value' : coverage_value, 'serviceName' : serviceName, 'boxName' : boxName, 'addOptions' : addOptions };
			}		
	});	

	returnObject.orderPackage = orderPackage;

	return returnObject;
}
//PDS-123
function ph_toggle_edit_option_for_coverage() {
	
	if( jQuery('#ph_canadapost_cov').is(':checked') ) {

		jQuery('.ph-package-coverage').show();
	} else {

		jQuery('.ph-package-coverage').hide();
	}
}