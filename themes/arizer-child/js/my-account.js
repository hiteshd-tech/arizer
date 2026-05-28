//Start - New checkout page script
jQuery(document).ready(function($) {
    
    //Start function for AJAX customer login
    jQuery(document).on("submit", '.woocommerce-form-login', function(e){
        var form = jQuery(this);
        var error;
        var username = form.find("#username");
        var password = form.find("#password");
        // var login_captcha = form.find("#login_captcha");
        
        if( username.val() === '' ){
            form.find(".login_msg.fail").text(login_reg_ajax_object.required_message).show();
            showerror( username );error = true;
        } else{
            hideerror(username);
        }   
        if(password.val() == '' ){
            form.find(".login_msg.fail").text(login_reg_ajax_object.required_message).show();
            showerror(password);error = true;
        } else {
            hideerror(password);
        }
        if(error == true){
            return false;
        }
        form.find(".login_loader").show();
        form.find(".login_msg").hide();
        jQuery.ajax({
            type: 'POST',
            dataType: 'json',
            url: login_reg_ajax_object.ajax_url,
            data: form.serialize(),
            success: function(data){
                form.find(".login_loader").hide();

                if (data.loggedin == true){
                    form.find(".login_msg.success").html(data.message).show();
                    if ( data.redirect != false ) {
                        window.location = data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    if(data.invalid_username == true){
                        showerror( username );
                        username.removeClass('input-success-icon');
                        username.addClass('input-failure-icon');
                    } else{
                        hideerror(username);
                        username.addClass('input-success-icon');
                        username.removeClass('input-failure-icon');
                    }
                    if(data.incorrect_password == true){
                        showerror( password );
                        password.removeClass('input-success-icon');
                        password.addClass('input-failure-icon');
                    } else{
                        hideerror(password);
                        password.addClass('input-success-icon');
                        password.removeClass('input-failure-icon');
                    }
                    form.find(".login_msg.fail").html(data.message).show();
                }
            },
            error: function (jqXHR, exception) {
                
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = 'Not connect.\n Verify Network.';
                } else if (jqXHR.status == 404) {
                    msg = 'Requested page not found. [404]';
                } else if (jqXHR.status == 500) {
                    msg = 'Internal Server Error [500].';
                } else if (exception === 'parsererror') {
                    msg = 'Requested JSON parse failed.';
                } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                } else if (jqXHR.responseText === '-1') {
                    msg = 'Please refresh page and try again.';
                } else {
                    msg = 'Uncaught Error.\n' + jqXHR.responseText;
                }
                form.find(".login_loader").hide();
                form.find(".login_msg.fail").hide();
                form.find(".login_msg.fail").html(msg).show();
            },
        });
        e.preventDefault();
    });
    //End function for AJAX customer login

    //Start function for AJAX registration
    jQuery(document).on("submit", '.woocommerce-form-register', function(e){
        var form = jQuery(this);
        var error;
        var reg_email = form.find("#reg_email");
        var reg_password = form.find("#reg_password");
        var register_captcha = form.find("#register_captcha");
        if( reg_email.val() === '' ){
            form.find(".register_msg.fail").text(login_reg_ajax_object.required_message).show();
            showerror( reg_email );error = true;        
        } else {
            if( validateEmail( reg_email.val() ) ){
                hideerror( reg_email );                     
            } else {
                form.find(".register_msg.fail").text(login_reg_ajax_object.valid_email).show();
                showerror( reg_email );error = true;            
            }
        }
        if(register_captcha.val() == '' ){form.find(".login_msg.fail").text(login_reg_ajax_object.required_message).show();showerror(register_captcha);error = true;} else {hideerror(register_captcha);}
        if(reg_password.val() == '' ){
            form.find(".register_msg.fail").text(login_reg_ajax_object.required_message).show();
            showerror(reg_password);error = true;       
        } else {
            hideerror(reg_password);        
        }
        if(error == true){
            return false;
        }
        form.find(".register_loader").show();
        form.find(".register_msg").hide();
        jQuery.ajax({
            type: 'POST',
            dataType: 'json',
            url: login_reg_ajax_object.ajax_url,
            data: form.serialize(),
            success: function(data){
                form.find(".register_loader").hide();

                if ( data.code === 200 ){
                    form.find(".register_msg.success").text(data.message).show();
                    if ( data.redirect != false ) {
                        window.location = data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    if(data.invalid_captcha == true){
                        showerror( register_captcha );
                        register_captcha.removeClass('input-success-icon');
                        register_captcha.addClass('input-failure-icon');
                    } else{
                        hideerror(register_captcha);
                        register_captcha.addClass('input-success-icon');
                        register_captcha.removeClass('input-failure-icon');
                    }   
                    form.find(".register_msg.fail").text(data.message).show();
                }
            },
            error: function (jqXHR, exception) {
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = 'Not connect.\n Verify Network.';
                } else if (jqXHR.status === 404) {
                    msg = 'Requested page not found. [404]';
                } else if (jqXHR.status === 500) {
                    msg = 'Internal Server Error [500].';
                } else if (exception === 'parsererror') {
                    msg = 'Requested JSON parse failed.';
                } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                } else if (jqXHR.responseText === '-1') {
                    msg = 'Please refresh page and try again.';
                } else {
                    msg = 'Uncaught Error.\n' + jqXHR.responseText;
                }
                form.find(".register_loader").hide();
                form.find(".register_msg.fail").hide();
                form.find(".register_msg.fail").html(msg).show();
            },
        });
        e.preventDefault();
    });
    //End function for AJAX registration

    //Start function for AJAX Reset Password
    jQuery(document).on("submit", '.woocommerce-ResetPassword', function(e){    
        var form = jQuery(this);
        var reset_key = form.find("input[name='reset_key']").val();
        if(!reset_key){
        jQuery('.woocommerce-Button').prop("disabled", false);
        
        var error;  
        var username = form.find("#user_login");
        if( username.val() === '' ){
            form.find(".login_msg.fail").text(login_reg_ajax_object.required_message).show();
            showerror( username );error = true;
        } else{
            hideerror(username);
        }
        if(error == true){
            return false;
        }
        form.find(".login_loader").show();
        form.find(".login_msg").hide();

        jQuery.ajax({
            type: 'POST',
            dataType: 'json',
            url: login_reg_ajax_object.ajax_url,
            data: form.serialize(),
            success: function(data){
                form.find(".login_loader").hide();
                if (data.lost_password == true){
                    form.find(".login_msg.success").text(data.message).show();
                } else {
                    form.find(".login_msg.fail").text(data.message).show();
                }
            },
            error: function (jqXHR, exception) {
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = 'Not connect.\n Verify Network.';
                } else if (jqXHR.status === 404) {
                    msg = 'Requested page not found. [404]';
                } else if (jqXHR.status === 500) {
                    msg = 'Internal Server Error [500].';
                } else if (exception === 'parsererror') {
                    msg = "If an account exists an email has been sent for password reset. If you don't get an email please contact support.";
                } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                } else if (jqXHR.responseText === '-1') {
                    msg = 'Please refresh page and try again.';
                } else {
                    msg = 'Uncaught Error.\n' + jqXHR.responseText;
                }
                form.find(".login_loader").hide();
                form.find(".login_msg.fail").hide();
                form.find(".login_msg.fail").html(msg).show();
            },
        });
        e.preventDefault();
        }
    });
    //End function for AJAX Reset Password

    //Start function for AJAX Edit account details
    jQuery(document).on("submit", '.woocommerce-EditAccountForm', function(e){
        var error;
        if(jQuery("#account_first_name").val() == '' ){
            jQuery("#account_first_name").addClass('swp-email-valid-error');
            jQuery("#account_first_name").focus();
            return false;
        } else {
            jQuery("#account_first_name").removeClass('swp-email-valid-error');
        }
        if(jQuery("#account_last_name").val() == '' ){
            jQuery("#account_last_name").addClass('swp-email-valid-error');
            jQuery("#account_last_name").focus();
            return false;
        } else {
            jQuery("#account_last_name").removeClass('swp-email-valid-error');
        }
        if(jQuery("#account_display_name").val() == '' ){
            jQuery("#account_display_name").addClass('swp-email-valid-error');
            jQuery("#account_display_name").focus();
            return false;
        } else {
            jQuery("#account_display_name").removeClass('swp-email-valid-error');
        }
        if( jQuery("#account_email").val() === '' ){
            jQuery("#account_email").addClass('swp-email-valid-error');
            jQuery("#account_email").focus();
            return false;
        } else {
            if( validateEmail( jQuery("#account_email").val() ) ){
                jQuery("#account_email").removeClass('swp-email-valid-error');
            } else {
                jQuery("#account_email").addClass('swp-email-valid-error');
                jQuery("#account_email").focus();
                return false;
            }
        }
    });
    //End funciton for AJAX Edit account details
});
//End - New checkout page script

function showerror(element){
    element.css("border-color","red");
}
function hideerror(element){
    element.css("border-color","");
}
//Check registartion form email validation
function validateEmail(value){
    var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
    if (reg.test(value) == false) {
        return false;
    }
    return true;
}