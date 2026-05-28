/**
 * All of the code for notices on your admin-facing JavaScript source
 * should reside in this file.
 *
 * @package          Ultimate Woocommerce Gift Cards
 */

(function( $ ) {
	'use strict';

	$( document ).ready(
		function(){
			
		
			if ( wps_custom.pricing_type == 'wps_wgm_variable_price' ) {
				var price = $( '#wps_wgm_price option:selected' ).val();
				var currency = wps_custom.currency;
				$( '.wps-cgw-pro-price' ).html( currency + price);
			}
			/////////////////////////////// for the select change date on chnge event ////////////////
			jQuery( '#wps_uwgc_send_date' ).change( function(){
				var send_date = jQuery("#wps_uwgc_send_date").val();
				var product_id = wps_custom.product_id;
			
				jQuery.ajax({
					method: "POST",
					url: wps_custom.ajaxurl,
					data: {
						'action': 'wps_cgc_get_expiry_date_format',
						'send_date': send_date,
						'product_id': product_id,
					},
					success: function(response) {
					 jQuery( '.wps-cgw-expiry' ).html( '<label>ED: </label>' + response );
					
					}
				});
			});
			//////////////////////////////////////////////////////////////////////////////////////
			// Append Image Src to the Preview.
			$( '.wps_cgw_choose_img' ).click(
				function(){
					var img_src = $( this ).prop( 'src' );
					$( '.wps_cgw_preview_image' ).attr( 'src', img_src );
					var selected_img = $( this ).data( 'img' );
					$( '#selected_image' ).val( selected_img );
					$( "#uploaded_image_value" ).val( selected_img );
						$.ajax(
							{
								method: "POST",
								url: wps_custom.ajaxurl,
								data: {
									'action': 'wps_cgc_admin_uploads_name',
									'image_name': img_src,
									'wps_nonce' : wps_custom.wps_nonce 
								},
								success: function(response) {
								}
							}
						);
				}
			);

			// Append Price Value to the Email Template's Price.
			$( document ).on(
				'change',
				'.wps_wgm_price',
				function(){
					var price = $( '.wps_wgm_price' ).val();
					var decimal_price = price;
					var currency = wps_custom.currency;
					$( '.wps-cgw-pro-price' ).html( currency + decimal_price );
				}
			);

			// Append Gift Mesage to the Email Template's Preview.
			$( document ).on(
				'change',
				'#wps_wgm_message',
				function(){
					var message = $( '#wps_wgm_message' ).val();
					$( '.wps-cgw-gift-content' ).text( message );
				}
			);

			// Append From Name to the Email Template's Preview.
			$( '#wps_wgm_from_name' ).change(
				function(){
					var from = $( '#wps_wgm_from_name' ).val();
					$( '.wps_wgm_from_name' ).text( from );
				}
			);

			// Append the value of select price to one input hidden field.
			$('.wps_cgc_price_button').click(function () {
				var full_price = $(this).val();
				var numeric_price = full_price.replace(/[^0-9.,]/g, '');
				numeric_price = numeric_price.replace(',', '.');
				$('.wps_wgm_price_select').val(numeric_price);
				$('.wps-cgw-pro-price').html(full_price);
				$(this).siblings('input').removeClass('active').end().addClass('active');
			});			

			// Append uploaded image to the Required DIV.
			$( '#wps_cgw_upload_img' ).change(
				function(){
					var error = false;
					var html = "<ul>";
					var image_br = jQuery(this).val();
					var extension = image_br.substring(image_br.lastIndexOf('.') + 1).toLowerCase();
					var all_ext = ["gif", "png", "jpeg", "jpg", "pjpeg", "x-png"];
					var exists = all_ext.indexOf(extension);
					if (exists == -1) {
						$("#wps_wgm_error_notice").hide();
						error = true;
						$("#wps_wgm_to_email").addClass("wps_wgm_error");
						html += "<li><b>";
						html += 'Please browse image files only';
						html += "</li>";
						$(this).val("");
					}
					if (error) {
						$("#wps_wgm_error_notice").html(html);
						$("#wps_wgm_error_notice").show();
						jQuery('html, body').animate(
							{
								scrollTop: jQuery(".woocommerce-page").offset().top
							},
							800
						);
					} else {
						$("#wps_wgm_error_notice").hide();
						$(this).removeClass("wps_wgm_error");
						$( "#wps_wgm_loader" ).show();
						var formData = new FormData();
						formData.append( 'file', $( 'input[type=file]' )[0].files[0] );
						formData.append( 'action', 'wps_cgc_upload_own_img' );
						formData.append( 'wps_nonce', wps_custom.wps_nonce );
						var img_name = $( 'input[type=file]' )[0].files[0]['name'];
						var img_path = $( '#upload_path' ).val();
						$.ajax(
							{
								url: wps_custom.ajaxurl,
								type: "POST",
								data: formData,
								processData: false,
								contentType: false,
								dataType: 'json',
								success: function(response) {
									$( "#wps_wgm_loader" ).hide();
									if (response.result == true) {
										$( '.wps_cgw_preview_image' ).attr( 'src', img_path + '/cgw_own_img/' + img_name );
									}
								}
							}
						);
					}
				}
			);

			$( '.wps_uwgc_price_button').on( 'click', function() {
				$( '.wps-cgw-pro-price' ).html($(this).val());
			});

			// expiry extension.
			$('.wps_uwgc_expiry_extension_price').change(function(){
				var wps_wgm_price = $(this).val();
				var wps_wgm_text = $(this).find('option:selected').data('expiry-days');
				var wps_uwgc_expiry_price = $('#wps_uwgc_expiry_extension_price').val();
				$( '#wps_uwgc_expiry_extension_days' ).val( wps_wgm_text );
				$( '#wps_expiry_extension_currency' ).text( wps_custom.currency + wps_uwgc_expiry_price );
			});
		}
	);

	// New layout 05-05-25

	jQuery('#wps-cgw-wrapper_temp_01 .wps-cgw-wrapper-row .wps-cgw-product-image ul li').on('click',function(){
		jQuery('.wps-cgw-image').removeClass('wps-cgw-image--active');
		jQuery(this).find('.wps-cgw-image').addClass('wps-cgw-image--active');
	})

})( jQuery );
