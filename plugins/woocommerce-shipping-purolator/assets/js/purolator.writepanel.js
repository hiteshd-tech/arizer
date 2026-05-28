jQuery(function(){
	
	/*
	jQuery('.order_actions .button.tips img[alt="' + purolabel + '"]').parent("a").attr('target','_blank');
	
	jQuery('.order_actions .button.tips img[alt="' + purolabel + '"]').parent("a").click(function(){
		
		setTimeout("location.reload();", 3000);
		
	});
	
	jQuery('.order_actions .button.tips img[alt="' + purotracking + '"]').parent("a").click(function( event ){
		
		tb_show( "Purolator tracking", jQuery( this ).attr( "href" ) );
		
		event.preventDefault();
		
	});
	
	jQuery('.order_actions .button.tips img[alt="' + purovoid + '"]').parent("a").click(function( event ){
		
		tb_show( "Void Purolator shipment", jQuery( this ).attr( "href" ) );
		
		jQuery("#TB_closeWindowButton, #TB_overlay").click(function(){
			location.reload();
		});
		
		event.preventDefault();
		
	});
	
	jQuery('.track_package').click(function( event ){
		
		tb_show( "Purolator tracking", jQuery( this ).attr( "href" ) );
		
		event.preventDefault();
		
	});
	
	jQuery('.void_shipment').click(function( event ){
		
		tb_show( "Void Purolator shipment", jQuery( this ).attr( "href" ) );
		
		jQuery("#TB_closeWindowButton, #TB_overlay").click(function(){
			location.reload();
		});
		
		event.preventDefault();
		
	});
	
	jQuery('.select_all_purolator_shipping').on('click', function(){
		jQuery('#woocommerce_purolator_shipping_methods option').attr('selected','selected');
		jQuery('#woocommerce_purolator_shipping_methods').trigger('liszt:updated');
		jQuery('#woocommerce_purolator_shipping_methods').trigger('chosen:updated');
		return false;
	});
	
	jQuery('.select_none_purolator_shipping').on('click', function(){
		jQuery('#woocommerce_purolator_shipping_methods option').removeAttr('selected');
		jQuery('#woocommerce_purolator_shipping_methods').trigger('liszt:updated');
		jQuery('#woocommerce_purolator_shipping_methods').trigger('chosen:updated');
		return false;
	}); */
	
	jQuery('.track_package').on('click', function(){
		if (jQuery("#purolator-poup-div").length == 0){
			var href = jQuery(this).attr('href');
			var txt1 = "<div id='purolator-poup-div'><div id='puro-internal-div'><a id='closePurolatorPop'></a><h3 style='text-align: center;margin-top: 40px;'>Track Purolator Package</h3><p id='loading-puro-pop'>Loading ...</p></div></div>";
			jQuery("body").append(txt1);
			jQuery.ajax({
				method : 'GET',
				url : href,
				success : function(data){ //console.log(data);
					jQuery('#loading-puro-pop').html(data);
				}
			});
		}
		return false;
	});
	
	jQuery('.void_shipment').on('click', function(){
		var href = jQuery(this).attr('href');
		var txt1 = "<div id='purolator-poup-div'><div id='puro-internal-div'><a id='closePurolatorPop'></a><h3 style='text-align: center;margin-top: 40px;'>Void Purolator shipment</h3><p id='loading-puro-pop'>Loading ...</p></div></div>";
		jQuery("body").append(txt1);
		jQuery.ajax({
			method : 'GET',
			url : href,
			success : function(data){ //console.log(data);
				jQuery('#loading-puro-pop').html(data);
			}
		});
		return false;
	});
	
	jQuery(document).on('click','#closePurolatorPop',function(){
		jQuery('#purolator-poup-div').remove();
	});	
	
	jQuery('#woocommerce_purolator_download_xml').removeClass('input-text regular-input');
	jQuery('#woocommerce_purolator_download_xml').attr('value', 'Download');
	jQuery(document).on('click','#woocommerce_purolator_download_xml',function(e){
		e.preventDefault(); // Prevent default action
        window.location.href = purolator_ajax.downloadUrl;
	});
});