jQuery(function ($) {

        var timeout;

        /**
         * Do the check when the page is loaded.
         */
        show_and_check_eu_vat_number();

    /**
         * If the country selected by the customer is an EU country,
         * verify if the VAT number inserted is a valid EU VAT number and if
         * there is a mismatch between the country selected by the customer and the country detected from IP address
         */
        function verify_eu_vat_number() {
            doing_vat_check = true;
            var vat_number = $("input#billing_yweu_vat").val();
            var selected_country = $('select#billing_country').val();
            if (!selected_country){
                selected_country = $('input#billing_country').val();
            }
            //  check VAT number and show a message
            var data = {
                'action'          : 'check_eu_vat_number',
                'vat_number'      : vat_number,
                'selected_country': selected_country,
                'confirm'         : $('#eu_vat_confirm_country').attr('checked') ? true : false,
                'billing_company' : $('#billing_company').val(),
                'shipping_country': $('#shipping_country').val()
            };

            $("#billing_yweu_vat_field").block({
                message   : null,
                overlayCSS: {
                    background: "#fff url(" + ywev.loader + ") no-repeat center",
                    opacity   : .6
                }
            });

            $.post(woocommerce_params.ajax_url, data, function (response) {
                $('.eu-vat-message').remove();

                if (1 == response.code) {
                    $('#billing_yweu_vat_field').append('<p style="color:#6dc22e;font-size: 12px" class="eu-vat-message">' + response.value + '</p>');
                    $('#billing_yweu_vat_field').removeClass('woocommerce-invalid');
                    $('#billing_yweu_vat_field').addClass('woocommerce-validated');
                    $(document.body).trigger('yith_eu_vat_number_valid');
                }else if ((-1 == response.code) && vat_number && vat_number.trim().length) {
                    $('#billing_yweu_vat_field').append('<p style="color:#a00;font-size: 12px" class="eu-vat-message">' + response.value + '</p>');
                    $('#billing_yweu_vat_field').removeClass('woocommerce-validated');
                    $('#billing_yweu_vat_field').addClass('woocommerce-invalid');
                    $(document.body).trigger('yith_eu_vat_number_invalid');
                }else if ((-2 == response.code) ) {
                    $('#billing_yweu_vat_field').append('<p style="color:#a00;font-size: 12px" class="eu-vat-message">' + response.value + '</p>');
                    $('#billing_yweu_vat_field').removeClass('woocommerce-validated');
                    $('#billing_yweu_vat_field').addClass('woocommerce-invalid');
                    $(document.body).trigger('yith_eu_vat_number_invalid');
                }else if ((-3 == response.code) ) {
                    $('#billing_yweu_vat_field').hide();
                }

                $("#billing_yweu_vat_field").unblock();
                $(document.body).trigger('update_checkout');
                $(document.body).trigger('yith_eu_vat_number_processed');
            });
        }


        $('input#billing_yweu_vat').on('keyup click', function () {

            if (timeout) {
                clearTimeout(timeout);
            }
            if( disable_vat_exception_for_same_country() ){
                timeout = setTimeout(verify_eu_vat_number, 1000);
            }
        });

        //Check the EU VAT number if the field have value
        if ( $("input#billing_yweu_vat").val() != '' ){

            if (timeout) {
                clearTimeout(timeout);
            }
            if( disable_vat_exception_for_same_country() ){
                timeout = setTimeout(verify_eu_vat_number, 1000);
            }
        }


        /**
         * Check if the billing country and the geo localized country is EU and it's different
         */
        $('select#billing_country').on('change', function () {
            show_and_check_eu_vat_number();
        });


        function disable_vat_exception_for_same_country(){
            var response = true;
            var base_country = ywev.base_countries;
            var billing_country = $('select#billing_country').val();
            if( billing_country == base_country  && ywev.disable_vat_exception_same_country ){
                response = false;
                $('.eu-vat-message').remove();
            }
            return response;
        }


        /**
         * Verify if the geo localized country or the billing country is an EU country and if they don't match, show the field for country confirmation
         */
        function show_vat_number_field() {

            $('#billing_yweu_vat_field').hide();

            var selected_country_code = $('select#billing_country').val();
            if (selected_country_code == null) {
                selected_country_code = $('input#billing_country').val();
            }
            if (selected_country_code) {
                if (ywev.eu_vat_field_enabled_countries.indexOf(selected_country_code) >= 0) {
                    $('#billing_yweu_vat_field').show();
                    return true;
                }else if ( ywev.eu_vat_input_add_hyphen ){
                    //Clear the input if the customer is in the same shop location. In this way, we avoid to apply the vat with the input as hidden (or it will get the value from my account)
                    $('#billing_yweu_vat').val('-');
                }
            }

            return false;
        }

        /**
         * Check and show the VAT Number field if the selected country is in the list of countries and check if the option 'Disable VAT exception in same country' is selected
         */
        function show_and_check_eu_vat_number() {

            if (show_vat_number_field() && disable_vat_exception_for_same_country() ) {
                    verify_eu_vat_number();
                }
        }

});
