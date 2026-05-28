//Start - New checkout page script
jQuery(document).ready(function($) {

    if($('#billing_country_field .woocommerce-input-wrapper').find('select').length != '1'){
        $('#billing_country_field').addClass('single-country');
    }

    jQuery( "#date_of_birth" ).on('focus',function(){
        jQuery(this).attr('autocomplete', 'off');
    });

    var newDate = readCookie('agc_birth_date');
    var fullDate  = '';
    if(newDate != '' && newDate != null)
    {
        var dateAr = newDate.split('%2F');
        fullDate = dateAr[0] + '/' + dateAr[1] + '/' + dateAr[2];
    }

    jQuery( "#date_of_birth" ).datepicker({
        dateFormat: "dd/mm/yy",
        altFormat: "dd/mm/yy",
        constrainInput: true,
        hideIfNoPrevNext: true,
        navigationAsDateFormat: true,
        maxDate: new Date(),
        changeMonth: true,
        changeYear: true,
        yearRange: "-100:+0",
    }).datepicker("setDate", fullDate);

    jQuery('#date_of_birth').mask('99/99/9999',{ placeholder:"dd/mm/yyyy"});

    var greenColor = '#4e842a';//Green color code
    var redColor = '#FF0000';//Red color code
    //Start - billing form validation
    jQuery("#billing_first_name").focusout(function () {
        var first_names = jQuery("#billing_first_name").val();
        var first_name = jQuery.trim(first_names);
        if(first_name =='')
        {
            jQuery("#billing_first_name").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_first_name").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_last_name").focusout(function () {
        var last_names = jQuery("#billing_last_name").val();
        var last_name = jQuery.trim(last_names);
        if(last_name =='')
        {
            jQuery("#billing_last_name").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_last_name").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_email").focusout(function () {
        var email_id = jQuery("#billing_email").val();
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        var email_checked = regex.test(email_id);
        if(email_checked =='')
        {
            jQuery("#billing_email").css("border-bottom-color", redColor);
        }else{
            $('#section_1').addClass('loading');
            $('.email_error').html('');
            $('.email_error').hide();
            $("#billing_email").css("border-bottom-color", greenColor);
            $('#section_1').removeClass('loading');
        }
    });
    jQuery('#billing_country').focusout(function(){
        var billing_countryss = jQuery("#billing_country").val();
        var billing_countrys = jQuery.trim(billing_countryss);
        if(billing_countrys =='')
        {
            jQuery("#billing_country_field .select2-selection").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_country_field .select2-selection").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_address_1").focusout(function () {
        var billing_addresss = jQuery("#billing_address_1").val();
        var billing_address = jQuery.trim(billing_addresss);
        if(billing_address =='')
        {
            jQuery("#billing_address_1").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_address_1").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_city").focusout(function () {
        var billing_cityss = jQuery("#billing_city").val();
        var billing_citys = jQuery.trim(billing_cityss);
        if(billing_citys =='')
        {
            jQuery("#billing_city").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_city").css("border-bottom-color", greenColor);
        }
    });
    jQuery('#billing_state').focusout(function(){
        console.log('focusout');
        var billing_statess = jQuery("#billing_state").val();
        var billing_states = jQuery.trim(billing_statess);
        if(billing_states =='')
        {
            jQuery("#billing_state_field .select2-selection").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_state_field .select2-selection").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_postcode").focusout(function () {
        var billing_postcodes = jQuery("#billing_postcode").val();
        var checked_postcodes_numberRegex = jQuery.trim(billing_postcodes);
        if(checked_postcodes_numberRegex == '')
        {
            jQuery("#billing_postcode").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_postcode").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#billing_phone").focusout(function () {
        var phoen_number = jQuery("#billing_phone").val();
        var checked_number = jQuery.trim(phoen_number);
        if(checked_number == '' || phoen_number.length < 10)
        {
            jQuery("#billing_phone").css("border-bottom-color", redColor);
        }else{
            jQuery("#billing_phone").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#date_of_birth").focusout(function () {
        var date_of_birthss = jQuery("#date_of_birth").val();
        var date_of_births = jQuery.trim(date_of_birthss);
        if(date_of_births == '')
        {
            jQuery("#date_of_birth").css("border-bottom-color", redColor);
        }else{
            jQuery("#date_of_birth").css("border-bottom-color", greenColor);
        }
    });
    //End - billing form validation

    //Start - shipping form validation
    jQuery("#shipping_first_name").focusout(function () {
        var s_first_names = jQuery("#shipping_first_name").val();
        var s_first_name = jQuery.trim(s_first_names);
        if(s_first_name =='')
        {
            jQuery("#shipping_first_name").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_first_name").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#shipping_last_name").focusout(function () {
        var s_last_names = jQuery("#shipping_last_name").val();
        var s_last_name = jQuery.trim(s_last_names);
        if(s_last_name =='')
        {
            jQuery("#shipping_last_name").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_last_name").css("border-bottom-color", greenColor);
        }
    });
    jQuery('#shipping_country').focusout(function(){
        var shipping_countryss = jQuery("#shipping_country").val();
        var shipping_countrys = jQuery.trim(shipping_countryss);
        if(shipping_countrys == 'Select a country…' || shipping_countrys =='')
        {
            jQuery("#shipping_country_field .select2-selection").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_country_field .select2-selection").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#shipping_address_1").focusout(function () {
        var shipping_addresss = jQuery("#shipping_address_1").val();
        var shipping_address = jQuery.trim(shipping_addresss);
        if(shipping_address =='')
        {
            jQuery("#shipping_address_1").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_address_1").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#shipping_city").focusout(function () {
        var shipping_cityss = jQuery("#shipping_city").val();
        var shipping_citys = jQuery.trim(shipping_cityss);
        if(shipping_citys =='')
        {
            jQuery("#shipping_city").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_city").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#shipping_state").focusout(function () {
        var s_billing_statess = jQuery( "#shipping_state option:selected" ).text();
        var s_billing_states = jQuery.trim(s_billing_statess);
        console.log(s_billing_states);
        if(s_billing_states == 'Select an option…' || s_billing_states =='')
        {
            jQuery("#shipping_state_field .select2-selection").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_state_field .select2-selection").css("border-bottom-color", greenColor);
        }
    });
    jQuery("#shipping_postcode").focusout(function () {
        var shipping_postcodess = jQuery("#shipping_postcode").val();
        var shipping_postcodes = jQuery.trim(shipping_postcodess);
        if(shipping_postcodes == '')
        {
            jQuery("#shipping_postcode").css("border-bottom-color", redColor);
        }else{
            jQuery("#shipping_postcode").css("border-bottom-color", greenColor);
        }
    });
    //End - shipping form validation

    $(".next_step2, .next_step3, .prev_step2, .prev_step3, .prev_step4").hide();
    //Step 1
    $('.next_step1').on( 'click', function(e)
    {
        var billing_country_select = jQuery( "#billing_country" ).val();
        if( billing_country_select == 'CA' ){
            var currUrl = window.location.href;
            var selectedCountry = $('select#billing_country').val();
            if( (currUrl == 'https://arizer.com/checkout/' || currUrl == 'https://www.arizer.com/checkout/') || (currUrl == 'https://arizer.net/checkout/' || currUrl == 'https://www.arizer.net/checkout/') )
            {
                if(confirm('You must need to use our Canada Store! Click here to redirected on https://arizer.ca/')) {
                    window.location = 'https://arizer.ca';
                } else {
                    $('select#billing_country').val(billing_country_select);
                    alert('You must need to change billing country to place order');
                    return false;
                }
            }
        } else if( billing_country_select == 'US' || billing_country_select == 'PR' ){
            var currUrl = window.location.href;
            var selectedCountry = $('select#billing_country').val();
            if( (currUrl == 'https://arizer.ca/checkout/' || currUrl == 'https://www.arizer.ca/checkout/') || (currUrl == 'https://arizer.net/checkout/' || currUrl == 'https://www.arizer.net/checkout/') )
            {
                if(confirm('You must need to use our US Store! Click here to redirected on https://arizer.com/')) {
                    window.location = 'https://arizer.com/';
                } else {
                    $('select#billing_country').val(billing_country_select);
                    alert('You must need to change billing country to place order');
                    return false;
                }
            }
        } else if( billing_country_select == 'AU' || billing_country_select == 'GB' || billing_country_select == 'VA' || billing_country_select == 'UA' || billing_country_select == 'TR' || billing_country_select == 'CH' || billing_country_select == 'SE' || billing_country_select == 'ES' || billing_country_select == 'SI' || billing_country_select == 'SK' || billing_country_select == 'RS' || billing_country_select == 'SM' || billing_country_select == 'RO' || billing_country_select == 'PT' || billing_country_select == 'PL' || billing_country_select == 'NO' || billing_country_select == 'MK' || billing_country_select == 'NL' || billing_country_select == 'ME' || billing_country_select == 'AL' || billing_country_select == 'AD' || billing_country_select == 'AM' || billing_country_select == 'AT' || billing_country_select == 'BY' || billing_country_select == 'BE' || billing_country_select == 'BA' || billing_country_select == 'BG' || billing_country_select == 'HR' || billing_country_select == 'CY' || billing_country_select == 'CZ' || billing_country_select == 'DK' || billing_country_select == 'EE' || billing_country_select == 'FI' || billing_country_select == 'FR' || billing_country_select == 'DE' || billing_country_select == 'GR' || billing_country_select == 'HU' || billing_country_select == 'IS' || billing_country_select == 'IE' || billing_country_select == 'IT' || billing_country_select == 'LV' || billing_country_select == 'LI' || billing_country_select == 'LT' || billing_country_select == 'LU' || billing_country_select == 'MT' || billing_country_select == 'MD' || billing_country_select == 'MC'|| billing_country_select == 'ME' ){
            var currUrl = window.location.href;
            var selectedCountry = $('select#billing_country').val();
            if( ( currUrl == 'https://arizer.ca/checkout/' || currUrl == 'https://www.arizer.ca/checkout/') || ( currUrl == 'https://arizer.com/checkout/' || currUrl == 'https://www.arizer.com/checkout/') )
            {
                if(confirm('You must need to use our International Store! Click here to redirected on https://arizer.net/')) {
                    window.location = 'https://arizer.net/';
                } else {
                    $('select#billing_country').val(billing_country_select);
                    alert('You must need to change billing country to place order');
                    return false;
                }
            }
        }

        var first_names = jQuery("#billing_first_name").val();
        var first_name = jQuery.trim(first_names);
        if(first_name =='')
        {
            jQuery("#billing_first_name").css("border-bottom-color", redColor);
            jQuery("#billing_first_name").focus();
            return false;
        }else{
            jQuery("#billing_first_name").css("border-bottom-color", greenColor);
        }
        
        var last_names = jQuery("#billing_last_name").val();
        var last_name = jQuery.trim(last_names);
        if(last_name =='')
        {
            jQuery("#billing_last_name").css("border-bottom-color", redColor);
            jQuery("#billing_last_name").focus();
            return false;
        }else{
            jQuery("#billing_last_name").css("border-bottom-color", greenColor);
        }

        //var billing_countryss = jQuery( "#billing_country option:selected" ).text();
        var billing_countryss  = jQuery("#billing_country").val();
        var billing_countrys = jQuery.trim(billing_countryss);
        if(billing_countrys == 'Select a country…' || billing_countrys =='')
        {
            jQuery("#billing_country_field .select2-selection").css("border-bottom-color", redColor);
            jQuery("#billing_country").focus();
            return false;
        }else{
            jQuery("#billing_country_field .select2-selection").css("border-bottom-color", greenColor);
        }

        var billing_addresss = jQuery("#billing_address_1").val();
        var billing_address = jQuery.trim(billing_addresss);
        if(billing_address =='')
        {
            jQuery("#billing_address_1").css("border-bottom-color", redColor);
            jQuery("#billing_address_1").focus();
            return false;
        }else{
            jQuery("#billing_address_1").css("border-bottom-color", greenColor);
        }
        
        var billing_cityss = jQuery("#billing_city").val();
        var billing_city_len = jQuery("#billing_city:visible").length;
        var billing_citys = jQuery.trim(billing_cityss);
        if(billing_citys =='' && billing_city_len>0)
        {
            jQuery("#billing_city").css("border-bottom-color", redColor);
            jQuery("#billing_city").focus();
            return false;
        }else{
            jQuery("#billing_city").css("border-bottom-color", greenColor);
        }

        var billing_statess = jQuery( "#billing_state" ).val();
        var billing_states = jQuery.trim(billing_statess);
        if(billing_states == 'Select an option…' || billing_states =='')
        {
            jQuery("#billing_state_field .select2-selection").css("border-bottom-color", redColor);
            jQuery("#billing_state").focus();
            if( billing_country_select == 'US' || billing_country_select == 'CA'){
                return false;
            }
        }else{
            jQuery("#billing_state_field .select2-selection").css("border-bottom-color", greenColor);
        }

        var billing_postcodes = jQuery("#billing_postcode").val();
        var billing_postcodesss = jQuery.trim(billing_postcodes);
        if(billing_postcodesss == '')
        {
            jQuery("#billing_postcode").css("border-bottom-color", redColor);
            jQuery("#billing_postcode").focus();
            return false;
        }else{
            jQuery("#billing_postcode").css("border-bottom-color", greenColor);
        }

        var phoen_number = jQuery("#billing_phone").val();
        var checked_number = jQuery.trim(phoen_number);
        if(checked_number == '' || phoen_number.length < 10)
        {
            jQuery("#billing_phone").css("border-bottom-color", redColor);
            jQuery("#billing_phone").focus();
            return false;
        }else{
            jQuery("#billing_phone").css("border-bottom-color", greenColor);
        }

        var email_id = jQuery("#billing_email").val();
        var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        var email_checked = regex.test(email_id);
        if(email_checked =='')
        {
            jQuery("#billing_email").css("border-bottom-color", redColor);
            jQuery("#billing_email").focus();
            return false;
        }else{
            jQuery("#billing_email").css("border-bottom-color", greenColor);
        }

        // Check date is above the defined number or not for canada panel start
        var userDOB = jQuery("#date_of_birth").val();
        
        var userDOBYear = userDOB.substr(userDOB.length - 4);
        var userAge = Cookies.get('agegate_birthdate_cookie');
        var today = new Date();
        var todayFormatted = moment(jQuery(today)).format('DD/MM/YYYY');
        var todayYear = todayFormatted.substr(todayFormatted.length - 4);
        var CalculatedYear = parseInt(todayYear) - parseInt(userDOBYear);

        if (parseInt(CalculatedYear) < parseInt(userAge)) {
            jQuery("#date_of_birth").css("border-bottom-color", redColor);
            jQuery("#date_of_birth").focus();
            return false;
        }
        // Check date is above the defined number or not for canada panel end

        var date_status = jQuery("#date_of_birth").attr('data-status');
        var date_age = jQuery("#date_of_birth").data('age');
        
        var date_of_births = jQuery.trim(userDOB);
        if(date_of_births == '')
        {
            jQuery("#date_of_birth").css("border-bottom-color", redColor);
            jQuery("#date_of_birth").focus();
            return false;
        }else{
            if ( date_status === 'false' ) {
                jQuery("#date_of_birth").css("border-bottom-color", redColor);
                jQuery("#date_of_birth").focus();
                return false;
            }
            jQuery("#date_of_birth").css("border-bottom-color", greenColor);
        }
        //If create account checked
        if($("#createaccount").is(':checked'))
        {
            var account_passwordss = jQuery("#account_password").val();
            var account_password = jQuery.trim(account_passwordss);
            if(account_password == '')
            {
                jQuery("#account_password").css("border-bottom-color", redColor);
                jQuery("#account_password").focus();
                return false;
            }else{
                jQuery("#account_password").css("border-bottom-color", greenColor);
            }
        }
        if((first_name !='') && (last_name !='') && (billing_address !='') && (email_checked!='') && (billing_address!='') && (billing_citys !='' || billing_city_len==0) && (checked_number!='') && (billing_postcodesss!='') )
        {
            //$('#section_1').addClass('loading');
            //$('#section_1').removeClass('loading');
            $(".next_step2, .prev_step2").show();
            $(".next_step1").hide();
            $('#section_1').removeClass('active');
            $('#section_2').addClass('active');
            scrollSection('section_2');

            /*setTimeout(function(){ remove this feature for the HI and AK shipping state 
                jQuery("#shipping_country").val(jQuery('#billing_country').val());
                jQuery("#shipping_country").trigger('click');
                
                jQuery("#shipping_address_1").val(jQuery('#billing_address_1').val());
                jQuery("#shipping_city").val(jQuery('#billing_city').val());
                jQuery("#shipping_state").val(jQuery('#billing_state').val());
                jQuery("#shipping_postcode").val(jQuery('#billing_postcode').val());
                
                jQuery('#ship-to-different-address-checkbox').trigger('click');
                var error_text = jQuery.trim($('.woocommerce-error').find('li').first().text());
                console.log(error_text);*/
                //if($('ul.woocommerce-error li').length == 0 || error_text=='Please read and accept the terms and conditions to proceed with your order.')
                //{
                    /*$('#section_1').removeClass('loading');
                    $(".next_step2, .prev_step2").show();
                    $(".next_step1").hide();
                    $('#section_1').removeClass('active');
                    $('#section_2').addClass('active');
                    scrollSection('section_2');*/
                /*} else {
                    $('#section_1').removeClass('loading');
                    jQuery('html,body').animate({
                        scrollTop:jQuery(".woocommerce-error").offset().top-120
                    }, 'slow');
                    return false;
                }*/
                /*jQuery('#ship-to-same-address-checkbox').trigger('click'); remove this feature for the HI and AK shipping state 
            },2500);*/
        } else {
            return false;
        }

        // if( billing_country_select != 'US' && billing_country_select != 'CA' && billing_country_select != 'PR' && billing_country_select != 'AU' && billing_country_select != 'GB' ){
        //     $("#ship-to-different-address-checkbox").prop('checked', true);
        //     $(".ship-different-address1 input[type=radio]").attr('disabled', true);
        //     $("#ship-to-different-address-checkbox").trigger('change');
        //     $('#shipping_country').val('');
        //     $('#shipping_address_1').val('');
        //     $('#shipping_address_2').val('');
        //     $('#shipping_city').val('');
        //     $('#shipping_state').val('');
        //     $('#shipping_postcode').val('');

        // } else {
            /* remove this feature for the HI and AK shipping state 
            $(".ship-different-address1 input[type=radio]").attr('disabled', false);
            $(".ship-different-address1 input[type=radio]").prop('checked', true);
            $(".ship-different-address1 input[type=radio]").trigger('change');
            $('#shipping_country').val(billing_country_select);
             $('#shipping_country').trigger('change');
            $('#shipping_state').val(jQuery( "#billing_state" ).val());*/
        //}
        jQuery('#ship-to-same-address-checkbox').trigger('click'); // Shipping Address = Billing Address is selected by default
    });

    //Step 2
    $('.next_step2').on( 'click', function(e){
        //If checked ship to different address?
        if($("#ship-to-different-address-checkbox").is(':checked'))
        {
            var s_first_names = jQuery("#shipping_first_name").val();
            var s_first_name = jQuery.trim(s_first_names);
            if(s_first_name =='')
            {
                jQuery("#shipping_first_name").css("border-bottom-color", redColor);
                jQuery("#shipping_first_name").focus();
                return false;
            } else {
                jQuery("#shipping_first_name").css("border-bottom-color", greenColor);
            }
            var s_last_names = jQuery("#shipping_last_name").val();
            var s_last_name = jQuery.trim(s_last_names);
            if(s_last_name =='')
            {
                jQuery("#shipping_last_name").css("border-bottom-color", redColor);
                jQuery("#shipping_last_name").focus();
                return false;
            }else{
                jQuery("#shipping_last_name").css("border-bottom-color", greenColor);
            }
            if(jQuery("#shipping_country").attr('type')=='hidden')
            {
                var shipping_countryss='';
                var shipping_countrys = jQuery("#shipping_country").val();
            } else {
                var shipping_countryss  = jQuery("#shipping_country").val();
                // var shipping_countryss = jQuery( "#shipping_country option:selected" ).text();
                var shipping_countrys = jQuery.trim(shipping_countryss);
            }
            if(shipping_countrys == 'Select a country…' || shipping_countrys =='')
            {
                jQuery("#shipping_country_field .select2-selection").css("border-bottom-color", redColor);
                jQuery("#shipping_country").css("border-bottom-color", redColor);
                jQuery("#shipping_country").focus();
                return false;
            }else{
                jQuery("#shipping_country_field .select2-selection").css("border-bottom-color", greenColor);
            }
            var s_billing_addresss = jQuery("#shipping_address_1").val();
            var s_billing_address = jQuery.trim(s_billing_addresss);
            if(s_billing_address =='')
            {
                jQuery("#shipping_address_1").css("border-bottom-color", redColor);
                jQuery("#shipping_address_1").focus();
                return false;
            }else{
                jQuery("#shipping_address_1").css("border-bottom-color", greenColor);
            }
            var s_billing_cityss = jQuery("#shipping_city").val();
            var s_billing_city_len = jQuery("#shipping_city:visible").length;
            var s_billing_citys = jQuery.trim(s_billing_cityss);
            if(s_billing_citys =='' && s_billing_city_len>0)
            {
                jQuery("#shipping_city").css("border-bottom-color", redColor);
                jQuery("#shipping_city").focus();
                return false;
            }else{
                jQuery("#shipping_city").css("border-bottom-color", greenColor);
            }
            var s_billing_statess = jQuery( "#shipping_state" ).val();
            var s_billing_states = jQuery.trim(s_billing_statess);
            if(s_billing_states == 'Select an option…' || s_billing_states =='')
            {
                jQuery("#shipping_state_field .select2-selection").css("border-bottom-color", redColor);
                jQuery("#shipping_state").css("border-bottom-color", redColor);
                jQuery("#shipping_state").focus();
                if( shipping_countrys == 'US' || shipping_countrys == 'CA'){
                    return false;
                }
            }else{
                jQuery("#shipping_state_field .select2-selection").css("border-bottom-color", greenColor);
            }
            var s_billing_postcodes = jQuery("#shipping_postcode").val();
            var s_billing_postcodesss = jQuery.trim(s_billing_postcodes);
            if(s_billing_postcodesss == '')
            {
                jQuery("#shipping_postcode").css("border-bottom-color", redColor);
                jQuery("#shipping_postcode").focus();
                return false;
            }else{
                jQuery("#shipping_postcode").css("border-bottom-color", greenColor);
            }
            if(shipping_countrys=='PR'){
                if((s_first_name !='') && (s_last_name !='') && (s_billing_address!='') && (s_billing_citys!='' || s_billing_city_len==0) && (s_billing_postcodesss!=''))
                {
                    $(".next_step3, .prev_step4").show();
                    $(".next_step2, .prev_step2").hide();
                    $('#section_2').removeClass('active');
                    $('#section_4').addClass('active');
                    scrollSection('section_4');
                } else {
                    return false;
                }
            } else {
                if((s_first_name !='') && (s_last_name !='') && (s_billing_address!='') && (s_billing_citys!='' || s_billing_city_len==0) && (s_billing_states!='') && (s_billing_postcodesss!=''))
                {
                    $(".next_step3, .prev_step4").show();
                    $(".next_step2, .prev_step2").hide();
                    $('#section_2').removeClass('active');
                    $('#section_2').show();
                    $('#section_4').addClass('active');
                    scrollSection('section_4');
                } else {
                    return false;
                }
            }
        } else {
            $(".next_step3, .prev_step4").show();
            $(".next_step2, .prev_step2").hide();
            $('#section_2').removeClass('active');
            $('#section_2').show();
            $('#section_4').addClass('active');
            scrollSection('section_4');
        }
    });
    $('.prev_step2').on( 'click', function(e){
        $(".next_step2, .prev_step2").hide();
        $(".next_step1").show();
        $('#section_1').addClass('active');
        $('#section_2, #section_4').removeClass('active');
        $('#section_2').hide();
        scrollSection('section_1');
    });

    //Step 3
    $('.next_step3').on( 'click', function(e){
      $(".next_step3, .prev_step3").hide();
      $(".prev_step4").show();
      $('#section_2, #section_3').removeClass('active');
      $('#section_4').removeClass('order_review');
      $('#section_4').addClass('active');
      scrollSection('section_4');
    });
    $('.prev_step3').on( 'click', function(e){
        $(".next_step2, .prev_step2").show();
        $(".next_step3, .prev_step3").hide();
        $('#section_2').addClass('active');
        $('#section_1, #section_3').removeClass('active');
        scrollSection('section_2');
    });

    //Step4
    $('.prev_step4').on( 'click', function(e){
      /*$(".next_step3, .prev_step3").show();
      $(".prev_step4").hide();
      $('#section_4').removeClass('active');
      $('#section_3').addClass('active');
      $('#section_4').addClass('order_review');
      scrollSection('section_3');*/

        $(".next_step2, .prev_step2").show();
        $(".prev_step4").hide();
        $('#section_4').removeClass('active');
        $('#section_2').addClass('active');
        $('#section_4').addClass('order_review');
        scrollSection('section_2');
    });

    $("input:radio[name=ship_to_different_address]").change(function() {
        if($(this).val() == 1)
        {
            return true;
        } else {
            $( 'div.shipping_address' ).slideUp();
            $( 'div.shipping_address' ).hide();
            return false;
        }
    });

    var prevSelect = '';
    var thisSelect = $('select#billing_country').val();
    $('select#billing_country').change(function(){
        prevSelect = thisSelect;
        var currUrl = window.location.href;
        var selectedCountry = $('select#billing_country').val();
        if(currUrl == 'https://arizer.com/checkout/' || currUrl == 'https://www.arizer.com/checkout/' )
        {
            if(selectedCountry == 'CA')
            {
                if(confirm('Are you sure you want to redirect to https://arizer.ca ?'))
                {
                    window.location = 'https://arizer.ca';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            } else if(selectedCountry == 'AU' || selectedCountry == 'GB' || selectedCountry == 'VA' || selectedCountry == 'UA' || selectedCountry == 'TR' || selectedCountry == 'CH' || selectedCountry == 'SE' || selectedCountry == 'ES' || selectedCountry == 'SI' || selectedCountry == 'SK' || selectedCountry == 'RS' || selectedCountry == 'SM' || selectedCountry == 'RO' || selectedCountry == 'PT' || selectedCountry == 'PL' || selectedCountry == 'NO' || selectedCountry == 'MK' || selectedCountry == 'NL' || selectedCountry == 'ME' || selectedCountry == 'AL' || selectedCountry == 'AD' || selectedCountry == 'AM' || selectedCountry == 'AT' || selectedCountry == 'BY' || selectedCountry == 'BE' || selectedCountry == 'BA' || selectedCountry == 'BG' || selectedCountry == 'HR' || selectedCountry == 'CY' || selectedCountry == 'CZ' || selectedCountry == 'DK' || selectedCountry == 'EE' || selectedCountry == 'FI' || selectedCountry == 'FR' || selectedCountry == 'DE' || selectedCountry == 'GR' || selectedCountry == 'HU' || selectedCountry == 'IS' || selectedCountry == 'IE' || selectedCountry == 'IT' || selectedCountry == 'LV' || selectedCountry == 'LI' || selectedCountry == 'LT' || selectedCountry == 'LU' || selectedCountry == 'MT' || selectedCountry == 'MD' || selectedCountry == 'MC'|| selectedCountry == 'ME'){
                if(confirm('Are you sure you want to redirect to https://arizer.net ?'))
                {
                    window.location = 'https://arizer.net';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            }
        } else if(currUrl == 'https://arizer.ca/checkout/' || currUrl == 'https://www.arizer.ca/checkout/') {
            if(selectedCountry == 'US')
            {
                if(confirm('Are you sure you want to redirect to https://arizer.com ?'))
                {
                    window.location = 'https://arizer.com';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            } else if(selectedCountry == 'AU' || selectedCountry == 'GB' || selectedCountry == 'VA' || selectedCountry == 'UA' || selectedCountry == 'TR' || selectedCountry == 'CH' || selectedCountry == 'SE' || selectedCountry == 'ES' || selectedCountry == 'SI' || selectedCountry == 'SK' || selectedCountry == 'RS' || selectedCountry == 'SM' || selectedCountry == 'RO' || selectedCountry == 'PT' || selectedCountry == 'PL' || selectedCountry == 'NO' || selectedCountry == 'MK' || selectedCountry == 'NL' || selectedCountry == 'ME' || selectedCountry == 'AL' || selectedCountry == 'AD' || selectedCountry == 'AM' || selectedCountry == 'AT' || selectedCountry == 'BY' || selectedCountry == 'BE' || selectedCountry == 'BA' || selectedCountry == 'BG' || selectedCountry == 'HR' || selectedCountry == 'CY' || selectedCountry == 'CZ' || selectedCountry == 'DK' || selectedCountry == 'EE' || selectedCountry == 'FI' || selectedCountry == 'FR' || selectedCountry == 'DE' || selectedCountry == 'GR' || selectedCountry == 'HU' || selectedCountry == 'IS' || selectedCountry == 'IE' || selectedCountry == 'IT' || selectedCountry == 'LV' || selectedCountry == 'LI' || selectedCountry == 'LT' || selectedCountry == 'LU' || selectedCountry == 'MT' || selectedCountry == 'MD' || selectedCountry == 'MC'|| selectedCountry == 'ME'){
                if(confirm('Are you sure you want to redirect to https://arizer.net ?'))
                {
                    window.location = 'https://arizer.net';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            }
        } else if(currUrl == 'https://arizer.net/checkout/' || currUrl == 'https://www.arizer.net/checkout/') {
            if(selectedCountry == 'US')
            {
                if(confirm('Are you sure you want to redirect to https://arizer.com ?'))
                {
                    window.location = 'https://arizer.com';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            } else if(selectedCountry == 'CA') {
                if(confirm('Are you sure you want to redirect to https://arizer.ca ?'))
                {
                    window.location = 'https://arizer.ca';
                } else {
                    $('select#billing_country').val(prevSelect);
                    return false;
                }
            }
        }
        
    });

});
//End - New checkout page script

function scrollSection(id)
{
    jQuery('html,body').animate({
        scrollTop: jQuery("#"+id).offset().top-110
    }, 'slow');
}
