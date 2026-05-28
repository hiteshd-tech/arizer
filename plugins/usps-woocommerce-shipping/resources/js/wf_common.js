jQuery(document).ready(function () {
  // Toggle Packing Methods

  wf_load_packing_method_options();
  jQuery(".packing_method").change(function () {
    wf_load_packing_method_options();
  });

  // Advance settings tab
  jQuery(".wf_settings_heading_tab").next("table").hide();
  jQuery(".wf_settings_heading_tab").click(function () {
    jQuery(this).next("table").toggle();
  });

  //hide show specific countries
  jQuery("#woocommerce_wf_shipping_usps_availability").change(function () {
    var value = document.getElementById(
      "woocommerce_wf_shipping_usps_availability"
    ).value;
    if (value == "specific") {
      jQuery("#woocommerce_wf_shipping_usps_countries").closest("tr").show();
    } else {
      jQuery("#woocommerce_wf_shipping_usps_countries").closest("tr").hide();
    }
  });
  //To show or hide Estimated Delivery Date & Cut-off time.
  jQuery("#woocommerce_wf_shipping_usps_usps_est_delivery").change(function () {
    if (
      document.getElementById("woocommerce_wf_shipping_usps_usps_est_delivery")
        .checked
    ) {
      jQuery("#woocommerce_wf_shipping_usps_usps_cut_off_time")
        .closest("tr")
        .show();
      jQuery("#woocommerce_wf_shipping_usps_usps_working_days")
        .closest("tr")
        .show();
      jQuery("#woocommerce_wf_shipping_usps_usps_lead_time")
        .closest("tr")
        .show();
    } else {
      jQuery("#woocommerce_wf_shipping_usps_usps_cut_off_time")
        .closest("tr")
        .hide();
      jQuery("#woocommerce_wf_shipping_usps_usps_working_days")
        .closest("tr")
        .hide();
      jQuery("#woocommerce_wf_shipping_usps_usps_lead_time")
        .closest("tr")
        .hide();
    }
  });
  jQuery(window).on('load',function () {
    if(location.pathname.includes('/post.php')===true){
      return;
    }
    var urlParams = new URLSearchParams(window.location.search);

    var page = urlParams.get('page');
    if(page==="wc-orders"){
      return;
    }
		const ele = document.getElementById(
		  "woocommerce_wf_shipping_usps_api_mode"
		);
	  if(ele){
		   var val = ele.value;
	  }
    if(ele != null){
     var val=document.getElementById(
        "woocommerce_wf_shipping_usps_api_mode"
      ).value;
    }
    if(val != null){
      if(val=='old_api'){
        jQuery(document).find(".new_api_field").closest("tr").hide();
        jQuery(document).find(".old_api_field").closest("tr").show();
      }else{
        jQuery(document).find(".new_api_field").closest("tr").show();
        jQuery(document).find(".old_api_field").closest("tr").hide();
      }
    }
		

		jQuery(".tab_general").on("click",function(){
			var value = jQuery('#woocommerce_wf_shipping_usps_api_mode').val();
			  if (value === "new_api") {
				  jQuery(document).find(".new_api_field").closest("tr").show();
				  jQuery(document).find(".old_api_field").closest("tr").hide();	
				  			 
			  } else {
				  jQuery(document).find(".new_api_field").closest("tr").hide();
				  jQuery(document).find(".old_api_field").closest("tr").show();
			  }


		});
    jQuery(".tab_labels").on("click",function(){
			var value = jQuery('#woocommerce_wf_shipping_usps_api_mode').val();
			  if (value === "new_api") {
				  jQuery(document).find(".new_api_label").closest("tr").show();
				  jQuery(document).find(".old_api_label").closest("tr").hide();

	  
			  } else {
				  jQuery(document).find(".new_api_label").closest("tr").hide();
				  jQuery(document).find(".old_api_label").closest("tr").show();
	  
			  }
		});
		jQuery(".tab_rates").on("click",function(){
			var value = jQuery('#woocommerce_wf_shipping_usps_api_mode').val();
			  if (value === "new_api") {
				  jQuery(document).find(".new_api_rates").closest("tr").show();
				  jQuery(document).find(".old_api_rates").closest("tr").hide();
          jQuery(document).find(".old_api_rates").hide();
          jQuery(document).find(".new_api_rates").show();


	  
			  } else {
				  jQuery(document).find(".new_api_rates").closest("tr").hide();
				  jQuery(document).find(".old_api_rates").closest("tr").show();
          jQuery(document).find(".old_api_rates").show();
          jQuery(document).find(".new_api_rates").hide();
	  
			  }

			  if (
				document.getElementById("woocommerce_wf_shipping_usps_usps_est_delivery")
				  .checked
			  ) {
				jQuery("#woocommerce_wf_shipping_usps_usps_cut_off_time")
				  .closest("tr")
				  .show();
				jQuery("#woocommerce_wf_shipping_usps_usps_working_days")
				  .closest("tr")
				  .show();
        jQuery("#woocommerce_wf_shipping_usps_usps_lead_time")
          .closest("tr")
          .show();
			  } else {
				jQuery("#woocommerce_wf_shipping_usps_usps_cut_off_time")
				  .closest("tr")
				  .hide();
				jQuery("#woocommerce_wf_shipping_usps_usps_working_days")
				  .closest("tr")
				  .hide();
        jQuery("#woocommerce_wf_shipping_usps_usps_lead_time")
          .closest("tr")
          .hide();
			  }
		});
	  });

    jQuery("#woocommerce_wf_shipping_usps_api_mode").change(function () {
      var value = document.getElementById(
        "woocommerce_wf_shipping_usps_api_mode"
      ).value;
      if (value == "new_api") {
        jQuery(document).find(".new_api_field").closest("tr").show();
        jQuery(document).find(".old_api_field").closest("tr").hide();

      } else {
        jQuery(document).find(".new_api_field").closest("tr").hide();
        jQuery(document).find(".old_api_field").closest("tr").show();

      }
    });
});

function wf_load_packing_method_options() {
  pack_method = jQuery(".packing_method").val();
  jQuery("#packing_options").hide();
  jQuery(".weight_based_option").closest("tr").hide();
  jQuery(".weight_based_new_option").closest("tr").hide();
  switch (pack_method) {
    case "box_packing":
      jQuery("#packing_options").show();
      break;

    case "weight_based":
      jQuery(".weight_based_option").closest("tr").show();
      break;

    case "weight_based_improve":
      jQuery(".weight_based_new_option").closest("tr").show();
      break;

    case "per_item":
      break;
    default:
      break;
  }
}