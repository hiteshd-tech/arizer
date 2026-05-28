(function ($) {
  "use strict";

  function addressFormHandler() {
    this.init = function () {
      this.submissionEvent();
      this.badgeOpenEvent();
    };


    

    this.addressFormSubmission = function (form) {
      var url = form.attr("action");
      this.blockUi();
      return jQuery.ajax({
        url: url,
        type: "POST",
        data: form.serialize(),
      });
    };

    

    this.badgeOpenEvent = function () {
      var parent = this;
      $(document).on(
        "click",
        "#elex-product-page-shipping-calculator-badge",
        function () {
          parent.open();
        }
      );
    };

    this.open = function () {
      $.magnificPopup.open({
        tLoading:
          elex_product_page_shipping_calculator_address_form_script_obj.loading,
        items: {
          src:
            elex_product_page_shipping_calculator_address_form_script_obj.ajaxUrl +
            "?action=elex_product_page_shipping_calculator_popup_action",
          type: "ajax",
          showCloseBtn: true,
          closeOnContentClick: false,
          mainClass: "mfp-fade",
          removalDelay: 300,
        },
        closeOnBgClick: false,
        callbacks: {
          ajaxContentAdded: function () {
            jQuery("select.country_to_state, input.country_to_state").trigger(
              "change"
            );
          },
        },
      });
    };
  }

  jQuery(function ($) {
    var addressFormHandler_obj = new addressFormHandler();
    addressFormHandler_obj.init();
  });
})(jQuery);
