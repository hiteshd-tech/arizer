jQuery(document).ready(function($){

$( '.mwb_wgm_send_giftcard' ).change( function(){

		var radioVal = $(this).val();
		if(radioVal == "normal_mail"){
				
         	$('.mwb_name_fieldss').hide();
	     }
	     else if( radioVal == "download" ){
	     	$('.mwb_name_fieldss').show(); 
	     }
	     else if( radioVal == "shipping" ){
	     	$('.mwb_name_fieldss').show();
	     }
	     else if( radioVal == "customer_choose" ){
	     	$('.mwb_name_fieldss').show();
	     }
		
	} );
});
//////////////////////////////////////  Addon js ////////////////////////////////////////////////////////
	
var upload_imageurls=[];
jQuery(document).ready(function() {
var count;
var mwb_localize_url = mwb_wgm_shipping_obj.reloadurl;

var saved_imageurl = mwb_wgm_shipping_obj.imageurl;

var saved_imageurl_length=0;
if(upload_imageurls=='')
{
   //imageurl
   for (var i = saved_imageurl.length - 1; i >= 0; i--) {
	   upload_imageurls.push(saved_imageurl[i]);
	   saved_imageurl_length++;
   }
}   
for (var i = 0; i < (saved_imageurl_length-1) ; i++) {
	
	jQuery(document).find('#mwb_wgm_add_more_image_'+i).hide();

}   	

  jQuery(document).on("click","#cgc_custom_giftcard",function(){

	  var data = { action:'wcgc_create_gift_cards' };
	  jQuery("#mwb_wgm_loader").show();
	   jQuery.ajax({
			url:mwb_wgm_shipping_obj.ajaxurl,
			data: data,
			type: "POST", 
			dataType :'json',
			success: function(response) {
				jQuery("#mwb_wgm_loader").hide();
				if(response.result == true){
					window.location = response.redirect_url;
				}
			}
		});

  });

   jQuery(document).on("click",".mwb_wgm_remove_background_span",function(){
	  
	   jQuery("#mwb_wgm_loader").show();
		 var value=jQuery(this).data('value');
		 jQuery(".mwb_add_on_class_"+value).remove();

		 jQuery.ajax({
				method: "POST",
				url:mwb_wgm_shipping_obj.ajaxurl,
				data: {
					'action': 'mwb_wgm_remove_image_name',
					'security': mwb_wgm_shipping_obj.license_nonce,
					'remove_image': value
				},
				success: function(response) {
				jQuery("#mwb_wgm_loader").hide();
				 window.location = mwb_localize_url;
				}
			});
   });

	 jQuery(document).on("click",".mwb_wgm_add_more_image",function(){

		  var count=jQuery(this).data('count');
		  var prev_count=count;
		  count++;
		jQuery("#mwb_wgm_add_more_image_"+prev_count).hide();
		  var browse_html='<div class="mwb_wgm_new_section mwb_add_on_class_'+count+'"><input type="file" class="mwb_wgm_image_upload" name="mwb_cgc_admin_custom_img" data-count='+count+'>';
		browse_html+='<input type="submit" name="cgc_submit_per_upload_image" data-count='+count+' class="button cgm_upload_image_for_email" value="upload">';
		browse_html+='<input type="hidden" name="upload_path" id="upload_path">';
		browse_html+='<input type="hidden" name="uploaded_image_value" id="uploaded_image_value" value="Giftcard">';
		browse_html+='<p id="mwb_wgm_email_template_background_'+count+'" style="display: none;">';
		browse_html+='<span class="mwb_wgm_other_setting_remove_background">';
		browse_html+='<img  id="mwb_wgm_email_template_image_'+count+'" width="150px" height="150px">';
		browse_html+='<span class="mwb_wgm_other_setting_remove_background_span mwb_wgm_remove_background_span" id="mwb_wgm_remove_background_span_'+count+'" data-value="'+count+'">X</span></span>';
		browse_html+='</p></div>';
		browse_html+='<input class="button mwb_wgm_add_more_image image_upload_button" id="mwb_wgm_add_more_image_'+count+'" type="button" data-count="'+count+'" value="Add more"><input type="hidden" value='+count+'>';
		  jQuery("#browse_img_section").append(browse_html);
				
	});
	

	/*default giftcard image*/
	var imageurl = jQuery( "#mwb_wgm_customize_default_giftcard" ).val();
	if (imageurl != null && imageurl != "") {
		jQuery( "#mwb_wgm_custamize_upload_giftcard_image" ).attr( "src",imageurl );
		jQuery( "#mwb_wgm_customize_remove_giftcard_para" ).show();

	}

	/*Upload Default Gift Card image*/
	jQuery( '.mwb_wgm_customize_default_giftcard' ).click(
		function(){
			var imageurl = jQuery( "#mwb_wgm_customize_default_giftcard" ).val();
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
					jQuery( "#mwb_wgm_customize_default_giftcard" ).val( imageurl );
					jQuery( "#mwb_wgm_custamize_upload_giftcard_image" ).attr( "src",imageurl );
					jQuery( "#mwb_wgm_customize_remove_giftcard_para" ).show();
					tb_remove();
			};
			return false;
		}
	);

	/*Hide the image on X button*/
	jQuery( ".mwb_wgm_customize_remove_giftcard_span" ).click(
		function(){
			jQuery( "#mwb_wgm_customize_remove_giftcard_para" ).hide();
			jQuery( "#mwb_wgm_customize_default_giftcard" ).val( "" );
		}
	);


	// On License form submit.
	

	// License Ajax request.


});
//////////////////////////////////////////////////////////////////////////////////////


