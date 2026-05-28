/**
 * All of the code for customizable giftcard JavaScript source
 * should reside in this file.
 *
 * @package           Ultimate Woocommerce Gift Cards
 */

jQuery( document ).ready(
	function(){
		jQuery( document ).on(
			"click",
			"#wps_wgm_custom_giftcard",
			function() {
				var data = { action:'wps_uwgc_show_customizable_dialog' };
				jQuery( "#wps_uwgc_loader" ).show();
				jQuery.ajax(
					{
						url:ajax_object.ajaxurl,
						data: data,
						type: "POST",
						dataType :'json',
						success: function(response) {
							jQuery( "#wps_uwgc_loader" ).hide();
							if (response.result == true) {
								window.location = response.redirect_url;
							}
						}
					}
				);
			}
		);

		/*default giftcard image*/
		var imageurl = jQuery( "#wps_wgm_customize_default_giftcard" ).val();
		if (imageurl != null && imageurl != "") {
			jQuery( "#wps_wgm_custamize_upload_giftcard_image" ).attr( "src",imageurl );
			jQuery( "#wps_wgm_customize_remove_giftcard_para" ).show();

		}

		/*Upload Default Gift Card image*/
		jQuery( '.wps_wgm_customize_default_giftcard' ).click(
			function(){
				var imageurl = jQuery( "#wps_wgm_customize_default_giftcard" ).val();
				tb_show( '', 'media-upload.php?TB_iframe=true' );
				window.send_to_editor = function(html)
			{
							var imageurl = jQuery( html ).attr( 'href' );
					if (typeof imageurl == 'undefined') {
						imageurl = jQuery( html ).attr( 'src' );
					}
						var last_index = imageurl.lastIndexOf( '/' );
						var url_last_part = imageurl.substr( last_index + 1 );
					if ( url_last_part == '' ) {

						imageurl = jQuery( html ).children( "img" ).attr( "src" );
					}
						jQuery( "#wps_wgm_customize_default_giftcard" ).val( imageurl );
						jQuery( "#wps_wgm_custamize_upload_giftcard_image" ).attr( "src",imageurl );
						jQuery( "#wps_wgm_customize_remove_giftcard_para" ).show();
						tb_remove();
				};
				return false;
			}
		);

		/*Hide the image on X button*/
		jQuery( ".wps_wgm_customize_remove_giftcard_span" ).click(
			function(){
				jQuery( "#wps_wgm_customize_remove_giftcard_para" ).hide();
				jQuery( "#wps_wgm_customize_default_giftcard" ).val( "" );
			}
		);

		jQuery(document).on("click",".wps_wgm_add_more_image",function(){

			var count=jQuery(this).data('count');
			var prev_count=count;
			count++;
			jQuery("#wps_wgm_add_more_image_"+prev_count).hide();
				var browse_html='<div class="wps_wgm_new_section wps_add_on_class_'+count+'"><input type="file" class="wps_wgm_image_upload" name="wps_cgc_admin_custom_img" data-count='+count+'>';
				browse_html+='<input type="button" data-count='+count+' class="button cgm_upload_image_for_email" value="Upload">';
				browse_html+='<span class="wps_cgc_error_file_type"></span>';
				browse_html+='<input type="hidden" name="upload_path" id="upload_path">';
				browse_html+='<input type="hidden" name="uploaded_image_value" id="uploaded_image_value" value="Giftcard">';
				browse_html+='<p id="wps_wgm_email_template_background_'+count+'" style="display: none;">';
				browse_html+='<span class="wps_wgm_other_setting_remove_background">';
				browse_html+='<img  id="wps_wgm_email_template_image_'+count+'" width="150px" height="150px">';
				browse_html+='<span class="wps_wgm_other_setting_remove_background_span wps_wgm_remove_background_span" id="wps_wgm_remove_background_span_'+count+'" data-value="'+count+'">X</span></span>';
				browse_html+='</p></div>';
				browse_html+='<input class="button wps_wgm_add_more_image image_upload_button" id="wps_wgm_add_more_image_'+count+'" type="button" data-count="'+count+'" value="Add more"><input type="hidden" value='+count+'>';
			jQuery("#browse_img_section").append(browse_html);
				  
	  	});

		jQuery(document).on('click', '.cgm_upload_image_for_email', function() {
			var uploadbutton = jQuery(this);
			var count = jQuery(this).data('count');
			console.log('Upload button clicked for count:', count);
			var fileInput = jQuery('input[type="file"][data-count="' + count + '"]')[0];
			console.log('File input:', fileInput);
			if (!fileInput || !fileInput.files.length) {
				console.log('No file selected.');
				return;
			}
		
			var formData = new FormData();
			formData.append('file', fileInput.files[0]);
			formData.append('action', 'cgc_submit_per_upload_image');
		
			jQuery.ajax({
				url: ajax_object.ajaxurl,
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				dataType: 'json',
				success: function(response) {
					if (response.result === true) {
						window.location = ajax_object.reloadurl;
					} else if( response.result === false ) {
						uploadbutton.parent().find('.wps_cgc_error_file_type').text(response.message);
					} else {
						console.log('Upload failed:', response.message);
					}
				}
			});
		});		

		jQuery(document).on("click",".wps_wgm_remove_background_span",function(){
			var value=jQuery(this).data('value');
			jQuery(".wps_add_on_class_"+value).remove();
	
			jQuery.ajax({
				method: "POST",
				url:ajax_object.ajaxurl,
				data: {
					'action': 'wps_wgm_remove_image_name',
					'remove_image': value
				},
				success: function(response) {
					window.location = ajax_object.reloadurl;
				}
			});
		});
	}
);
