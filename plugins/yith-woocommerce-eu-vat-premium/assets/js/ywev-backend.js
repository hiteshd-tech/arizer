jQuery(function ($) {


  var date_select = $( '#ywev-tax-exemption-report-date-filter' );
  var filter_hidden_filter = $('#report_date_filter');

  date_select.val( filter_hidden_filter.val() );

  if ( date_select.val() == 'custom' ){
    $( '.start_date_custom_field_container' ).css( 'display', 'flex');
    $( '.end_date_custom_field_container' ).css( 'display', 'flex');
  }
  else{
    $( '#start_date_custom' ).val('');
    $( '#end_date_custom' ).val('');
  }

  date_select.on('change', function(){

    var selected_value = $(this).val();

    filter_hidden_filter.val( selected_value );

    if ( selected_value == 'custom' ){
      $( '.start_date_custom_field_container' ).css( 'display', 'flex');
      $( '.end_date_custom_field_container' ).css( 'display', 'flex');
    }
    else{
      $( '.start_date_custom_field_container' ).hide();
      $( '.end_date_custom_field_container' ).hide();
      $( '#start_date_custom' ).val('');
      $( '#end_date_custom' ).val('');
    }
  });

  /**
   * Dependencies threshold options
   * */
  $(function() {

    if ( $('input#ywev_monitor_oss_threshold').prop('checked') ) {
      $( '#ywev-oss-tresshold-section' ).parent().parent().parent().show();
    }
    else{
      $( '#ywev-oss-tresshold-section' ).parent().parent().parent().hide();
    }

  });


  $('input#ywev_monitor_oss_threshold').change(function() {

    if ( $( this ).hasClass( 'onoffchecked') && $(this).prop('checked') ){
      $( '#ywev-oss-tresshold-section' ).parent().parent().parent().show();
    }
    else{
      $( '#ywev-oss-tresshold-section' ).parent().parent().parent().hide();
    }

  });

  // Threshold update

  $(document).on('click', '.yweu-update-threshold-button', function (e) {
    e.preventDefault();
    yith_update_oss_threshold();
  });

  function yith_update_oss_threshold( limit, offset ) {

    if (typeof(offset) === 'undefined') offset = 0;
    if (typeof(limit) === 'undefined') limit = 0;

    var block_zone = $( '.ywev-oss-tresshold-section' );

    block_zone.block({message: null, overlayCSS: {background: "#f1f1f1", opacity: .7}});

    var data = {
      limit: limit,
      offset: offset,
      action: 'update_oss_threshold',
    };

    $.ajax({
      type: 'POST',
      url: ywev_data.ajax_url,
      data: data,
      dataType: 'html',
      success: function (response) {
        block_zone.unblock();

        response=$.parseJSON( response );

        if (response.loop == 1){
          console.log("Processing do not cancel, offset:" + response.offset );
          yith_update_oss_threshold(response.limit, response.offset);
        }
        if (response.loop == 0){
          $("#ywev-oss-tresshold-section").load(location.href + " #ywev-oss-tresshold-section");
          block_zone.unblock();
        }

      },
      error: function (response) {
        block_zone.unblock();
        console.log("ERROR");
        console.log(response);
      },
    });
  }

  // Import taxes Modal Handling
  $(document).on( 'click', 'a.yith-ywev-import-tax-rates', function(ev){
    ev.preventDefault();

    yith.ui.modal( {
      title  : ywev_data.import_taxes_modal.title,
      content: ywev_data.import_taxes_modal.content,
      footer: ywev_data.import_taxes_modal.footer,
      width: 600,
      allowWpMenu: false,
      closeWhenClickingOnOverlay: true,
      allowClosingWithEsc: true,
      classes: {
        title: 'yith-ywev-import-taxes-modal-title',
        content: 'yith-ywev-import-taxes-modal-content',
        footer: 'yith-ywev-import-taxes-modal-footer'
      }
    });
  });

  $(document).on('click', '#yith-ywev-import-modal-button', function(ev){
    ev.preventDefault();


    var reduced_rates = $( '#ywev-import-radio-modal-reduced' );

    var tax_type = 'standard';

    if ( reduced_rates.is(':checked') ){
      tax_type = 'reduced'
    }

    var block_zone = $( '#yith-ywev-import-modal-container' );

    block_zone.block({message: null, overlayCSS: {background: "#f1f1f1", opacity: .7}});

    var data = {
      tax_type: tax_type,
      action: 'import_tax_rates',
    };

    $.ajax({
      type: 'POST',
      url: ywev_data.ajax_url,
      data: data,
      dataType: 'html',
      success: function (response) {
        block_zone.unblock();
        $( '#yith-ywev-import-modal-container #step-select' ).css( 'display', 'none');
        $( '.yith-ywev-import-taxes-modal-title' ).css( 'display', 'none');
        $( '.yith-ywev-import-taxes-modal-footer' ).css( 'display', 'none');
        $( '.yith-ywev-import-modal-description' ).css( 'display', 'none');
        $( '#yith-ywev-import-modal-container #step-completed' ).css( 'display', 'block');
      },
    });

  });

  const closeModal = function(){
    $( '.yith-plugin-fw__modal__close' ).trigger( 'click' );
    location.reload();
  };

  $( document ).on( 'click', '#ywev-import-close-modal', closeModal );


  $(document).on('click', '#ywev-date-filter-submit', function(ev) {
    window.onbeforeunload = null;
  });

});

