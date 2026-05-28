jQuery(document).ready(function($) {
	if($( '#order_review' ).length > 0 ){

		$('.shipping_address').hide();

		$('#ship-to-different-address .input-checkbox').change(function () {
			if($(this).val() == '1'){
				$('.shipping_address').slideDown(300);
			}else{
				$('.shipping_address').slideUp(300);
			}
		});
		
		//alert('1');
		var order_id = $( '#order_review' ).find('input[name="custom_order_id"]').val();
		$.ajax({
			type:'POST',
			async: 		false,
			url:		wc_add_to_cart_params.ajax_url,
			data:		{action: 'get_user_details_for_order', order_id : order_id},
			dataType:   'json',
		})
		.done(function(data) {
			if(data.billing_first_name !='') {$('#order_review input[name="billing_first_name"]').val(data.billing_first_name);}
			if(data.billing_last_name !='') {$('#order_review input[name="billing_last_name"]').val(data.billing_last_name);}
			if(data.billing_company !='') {$('#order_review input[name="billing_company"]').val(data.billing_company);}
			if(data.billing_address_1 !='') {$('#order_review input[name="billing_address_1"]').val(data.billing_address_1);}
			if(data.billing_address_2 !='') {$('#order_review input[name="billing_address_2"]').val(data.billing_address_2);}
			if(data.billing_city !='') {$('#order_review input[name="billing_city"]').val(data.billing_city);}
			if(data.billing_state !='') {$('#order_review select[name="billing_state"]').val(data.billing_state);}
			if(data.billing_postcode !='') {$('#order_review input[name="billing_postcode"]').val(data.billing_postcode);}
			if(data.billing_country !='') {$('#order_review select[name="billing_country"]').val(data.billing_country);}
			if(data.billing_email !='') {$('#order_review input[name="billing_email"]').val(data.billing_email);}
			if(data.billing_phone !='') {$('#order_review input[name="billing_phone"]').val(data.billing_phone);}
			if(data.billing_birth_date !='') {$('#order_review input[name="date_of_birth"]').val(data.billing_birth_date);}

			if(data.shipping_first_name !='') {$('#order_review input[name="shipping_first_name"]').val(data.shipping_first_name);}
			if(data.shipping_last_name !='') {$('#order_review input[name="shipping_last_name"]').val(data.shipping_last_name);}
			if(data.shipping_company !='') {$('#order_review input[name="shipping_company"]').val(data.shipping_company);}
			if(data.shipping_address_1 !='') {$('#order_review input[name="shipping_address_1"]').val(data.shipping_address_1);}
			if(data.shipping_address_2 !='') {$('#order_review input[name="shipping_address_2"]').val(data.shipping_address_2);}
			if(data.shipping_city !='') {$('#order_review input[name="shipping_city"]').val(data.shipping_city);}
			if(data.shipping_state !='') {$('#order_review select[name="shipping_state"]').val(data.shipping_state);}
			if(data.shipping_postcode !='') {$('#order_review input[name="shipping_postcode"]').val(data.shipping_postcode);}
			if(data.shipping_country !='') {$('#order_review select[name="shipping_country"]').val(data.shipping_country);}
			console.log("success");
		})
		.fail(function() {
			console.log("error");
		})
		.always(function() {
			console.log("complete");
		});
		
	}
});