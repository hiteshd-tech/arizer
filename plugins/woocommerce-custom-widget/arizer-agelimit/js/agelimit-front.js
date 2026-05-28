jQuery(document).ready(function($) {

    var currentRequest = null;  
	
    jQuery('#billing_country, #billing_state, #date_of_birth').on('change', function() {
        var billing_country = jQuery('#billing_country option:selected').val();
		var billing_state = jQuery('#billing_state option:selected').val();		
	    var birthdate = jQuery('input#date_of_birth').val();
        var lan = jQuery('.current_language').val();

        currentRequest = $.ajax({
            //url: wc_checkout_params.ajax_url ,
            url: agelimit.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'agelimitcheck',
                country: billing_country,
                state: billing_state,
                birthdate: birthdate
            },
            beforeSend : function(){           
                if(currentRequest != null) {
                    currentRequest.abort();
                }
            },
        })
        .done(function(response) {
            jQuery(document.body).trigger('update_checkout');
            if(response.age != ''){
                if(lan == "en"){
                    jQuery('#date_of_birth_field').find('label').text('Please enter Birth Date(Purchase restricted to '+response.age+' and Older)');
                } else if(lan == "fr"){
                    jQuery('#date_of_birth_field').find('label').text('Veuillez saisir la date de naissance (achat limité '+response.age+' à et plus)');
                } else if(lan == "de"){
                    jQuery('#date_of_birth_field').find('label').text('Bitte geben Sie Ihr Geburtsdatum ein (Kaufbeschränkung für Personen  '+response.age+' ab diesem Alter)');
                } else if(lan == "it"){
                    jQuery('#date_of_birth_field').find('label').text('Si prega di inserire la data di nascita (acquisto limitato a '+response.age+' e più anziani)');
                } else if(lan == "es"){
                    jQuery('#date_of_birth_field').find('label').text('Por favor, introduzca la Fecha de Nacimiento(Compra restringida '+response.age+' a y Mayores)');
                }
                else{
                    jQuery('#date_of_birth_field').find('label').text('Please enter Birth Date(Purchase restricted to '+response.age+' and Older)');
                }
            }
            if( response.status == false ){
                $('#date_of_birth').attr('data-status', 'false');
                $('#date_of_birth').attr('data-age', response.age);
            }
        })
        .fail(function() {
            jQuery(document.body).trigger('update_checkout');
        })
        .always(function(response) {
            if( response.status == false ){
                $('#date_of_birth').attr('data-status', 'false');
                $('#date_of_birth').attr('data-age', response.age);
            } else {
                $('#date_of_birth').attr('data-status', 'true');
            }
        });
        
	});
    
    /*jQuery('#date_of_birth').mask('99/99/9999',{ placeholder:"dd/mm/yyyy"});*/



});

var calculateAge = function(birthday, limit) {
    var now = new Date(limit);
    var past = new Date(birthday);
    var nowYear = now.getFullYear();
    var pastYear = past.getFullYear();
    var age = nowYear - pastYear;

    return age;
};


var readCookie = function(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split('; ');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }
