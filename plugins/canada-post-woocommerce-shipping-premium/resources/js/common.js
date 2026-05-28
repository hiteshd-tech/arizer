// Common JQuery
jQuery(document).ready(function(){
	// Toggle declaration Statement for Commercial Invoice
	ph_canda_post_toggle_send_email_options( '#woocommerce_wf_shipping_canada_post_auto_email_label', '.ph_canada_post_send_email_related_details');
	jQuery("#woocommerce_wf_shipping_canada_post_auto_email_label").on("change",function(){
		ph_canda_post_toggle_send_email_options( '#woocommerce_wf_shipping_canada_post_auto_email_label', '.ph_canada_post_send_email_related_details');
	})
})


// Toggle based on checkbox status
function ph_canda_post_toggle_send_email_options( tocheck, to_toggle ){
	let label_recipient = jQuery(tocheck).val()
	if(  label_recipient == null ) {
		jQuery(to_toggle).closest('tr').hide();
	}
	else{
		jQuery(to_toggle).closest('tr').show();
	}
}