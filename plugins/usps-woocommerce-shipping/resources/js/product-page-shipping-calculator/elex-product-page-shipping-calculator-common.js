(function ($) {
  "use strict";

  function managingCalculator() {
    this.init = function () {
      this.calculatorOpen();
      this.submitDetect();
      this.onloadShippingMethod(true);
      this.variationChange();
    };

    this.variationChange = function () {
      var parent = this;
      $(document).on(
        "show_variation reset_data",
        "form.variations_form",
        function (event, data) {
          if (data != undefined) {
            if (data.is_in_stock && !data.is_virtual) {
              parent.showCalculator();
              parent.setVariation(data);
            } else {
              parent.hideCalculator();
            }
          } else {
            parent.hideCalculator();
          }
        }
      );
    };

    this.hideCalculator = function () {
      jQuery(
        ".elex-product-page-shipping-calculator-templete-container"
      ).fadeOut();
    };

    this.showCalculator = function () {
      jQuery(
        ".elex-product-page-shipping-calculator-templete-container"
      ).fadeIn();
    };

    this.setVariation = function (data) {
      if (data == undefined) {
        var var_id = 0;
      } else {
        var var_id = data.variation_id;
      }
      jQuery(
        ".elex-product-page-shipping-calculator-form input[name='variation_id']"
      ).val(var_id);
      this.onloadShippingMethod(true);
    };

    this.submitDetect = function () {
      var parent = this;
      jQuery(document).on(
        "submit",
        "form.elex-product-page-shipping-calculator-form",
        { parent: parent },
        parent.shipping_calculator_submit
      );
    };

    this.calculatorOpen = function () {
      jQuery(document).on(
        "click",
        ".elex-product-page-shipping-calculator-check-shipping-rate-btn",
        function () {
          jQuery(
            ".elex-product-page-shipping-calculator-form-section"
          ).toggle();
        }
      );
    };

    this.shipping_calculator_submit = function (t) {
      t.preventDefault();
      var n = jQuery;
      var e = jQuery(t.currentTarget);
      var data = t.data;
      data.parent.onloadShippingMethod();
    };

    this.loading = function () {
      jQuery("body").addClass(
        "elex-product-page-shipping-calculator-templete-processing"
      );
    };

    this.removeLoading = function () {
      jQuery("body").removeClass(
        "elex-product-page-shipping-calculator-templete-processing"
      );
    };

    this.onloadShippingMethod = function (auto_load) {
      var e = jQuery("form.elex-product-page-shipping-calculator-form");
      var parent = this;
      if (
        jQuery("#elex-product-page-shipping-calculator-product-variation-id")
          .length &&
        jQuery(
          "#elex-product-page-shipping-calculator-product-variation-id"
        ).val() == 0
      ) {
        jQuery(
          "#elex-product-page-shipping-calculator-shipping-rates-container"
        ).html(
          '<div class="elex-product-page-shipping-calculator-methods-content">' +
            elex_product_page_shipping_calculator_common_script_obj.select_variation +
            "</div>"
        );
      } else {
        this.getMethods(e, auto_load);
      }
    };

    this.getMethods = function (e, auto_load) {
      var parent = this;
      this.loading();
      var auto_load_variable = "";
      if (auto_load) {
        auto_load_variable = "&action_auto_load=true";
      }

      this.updateQuantity(e);

      jQuery
        .ajax({
          type: e.attr("method"),
          url: e.attr("action"),
          data: e.serialize() + auto_load_variable,
          dataType: "json",
          success: function (t) {
            jQuery(
              "#elex-product-page-shipping-calculator-shipping-rates-container"
            ).html(t.shipping_methods);
            jQuery("#elex-product-page-shipping-calculator-error-div").html(
              t.error
            );
          },
        })
        .always(function () {
          parent.removeLoading();
        });
    };

    this.updateQuantity = function (e) {
      var product_id = jQuery('input[name="product_id"]', e).val();
      var selected_qty = jQuery("#quantity_" + product_id).val();
      jQuery('input[name="quantity"]', e).val(selected_qty);
    };
  }

  jQuery(function ($) {
    var managingCalculatorObj = new managingCalculator();
    managingCalculatorObj.init();
  });
})(jQuery);
