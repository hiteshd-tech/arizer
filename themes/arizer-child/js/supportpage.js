jQuery(window).on('load', function($) {
  var windowwidth = jQuery( window ).width();
    var windowTop = jQuery(window).scrollTop();

    if ( windowTop >= 100) {

        jQuery('#secondary-nav').addClass('sticky-menu');

    }
    var bannerHeight = 0;
    jQuery(window).scroll(function() {

    	var windowTop = jQuery(window).scrollTop();

    	var topHeight = 0;
      var menuHeight = jQuery('.elementor-location-header').height();

      if( ! jQuery('#secondary-nav').hasClass('sticky-menu') ){
          var secondary_nav = jQuery('#secondary-nav').not('.sticky-menu').height();
        } else {
          var secondary_nav = bannerHeight;
        }

      if ( jQuery("#wpadminbar").length > 0 ){
          var wpMenuHeight = jQuery('#wpadminbar').height();
          topHeight = menuHeight + wpMenuHeight;
          if( secondary_nav != 'null' ){
            bannerHeight = secondary_nav;
          }
      } else {
          topHeight = menuHeight;
          if( secondary_nav != 'null' ){
            bannerHeight = secondary_nav;
          }
      }

      if(windowwidth >= 1025){
          if ( windowTop >= 250) {

            jQuery('#secondary-nav').addClass('sticky-menu');
            jQuery('#secondary-nav').css('top',topHeight );
            jQuery('#secondary-nav + section, #secondary-nav > section').css('margin-top',bannerHeight );

          } else {

            jQuery('#secondary-nav').removeClass('sticky-menu');
            jQuery('#secondary-nav').css('top',parseInt(0) );
            jQuery('#secondary-nav + section, #secondary-nav > section').css('margin-top',parseInt(0) );

          }
        } else if( windowwidth >= 767 && windowwidth <= 1024 ){

          if (windowTop >= 200){

            jQuery('#secondary-nav').addClass('sticky-menu');
            jQuery('#secondary-nav').css('top',topHeight );
            jQuery('#secondary-nav + section, #secondary-nav > section').css('margin-top',bannerHeight );

          } else {

            jQuery('#secondary-nav').removeClass('sticky-menu');
            jQuery('#secondary-nav').css('top',parseInt(0) );
            jQuery('#secondary-nav + section, #secondary-nav > section').css('margin-top',parseInt(0) );

          }
        } else {
          if (windowTop >= 170){

            jQuery('#secondary_nav_select').addClass('sticky-menu');
            jQuery('#secondary_nav_select').css('top',topHeight );

          } else {

            jQuery('#secondary_nav_select').removeClass('sticky-menu');
            jQuery('#secondary_nav_select').css('top',parseInt(0) );

          }
        }

    });
    
});



//Start script for create dropdown on mobile for support category

jQuery(document).ready(function($) {

    var classes = ['argo','airii','soloii','air','solo','extremeq','vtower','policies','shopping'];

    var windowwidth = jQuery( window ).width();

    if(windowwidth <= 767){

        jQuery(function() {

          jQuery("<div id='secondary_nav_select' class='dropdown-custom'><select class='form-control dropdown-custom status_tabs' id='secondary_menu_select' style='width:100%'></select>").insertAfter("#secondary-nav");

          jQuery("<option />", {

              "value"   : '#',
              "text"    : 'Select Support',

            }).appendTo("#secondary_nav_select select");

          jQuery("#secondary-nav li a").each(function() {

            var el = jQuery(this);

            jQuery("<option />", {

              "value"   : el.attr('href'),

              "text"    : el.attr('data-text'),

              "data-tab"      : el.attr('data-tab'),

            }).appendTo("#secondary_nav_select select");

          });

        });

        var seldd = jQuery('#secondary_nav_select select');

        //Start category dropdown change event
        setTimeout(function(){
          jQuery('#secondary_menu_select').on('change', function(event) {

              event.preventDefault();

              var t = jQuery(this).val();

              window.location.href = t;

              /*jQuery('.tab-content').hide();

              jQuery('#'+t).show();

              jQuery('html, body').animate({scrollTop:0}, 'slow');

              return false;*/

          });
        },1000);

        //End category dropdown change event

    }

    jQuery('#input_3_11, #input_1_11, #input_6_11, #input_15_15, #input_9_14, #input_5_14, #input_7_14, #input_2_7').val(getRandom(6)); 
    function getRandom(length) {
      //console.log("length");
      var site_prefix = 'US';
      if( support_ajax.site_id == 2 ){
         site_prefix = 'CA';
      } else if( support_ajax.site_id == 5 ){
        site_prefix = 'INT';
      } else if( support_ajax.site_id == 8 ){
        site_prefix = 'EU';
      } else if( support_ajax.site_id == 9 ){
        site_prefix = 'UK';
      }
      //console.log("side_id"+support_ajax.site_id);
      return site_prefix+Math.floor(Math.pow(10, length-1) + Math.random() * 9 * Math.pow(10, length-1));
      //console.log(site_prefix+Math.floor(Math.pow(10, length-1) + Math.random() * 9 * Math.pow(10, length-1)));
    }
});

//End script for create dropdown on mobile for support category