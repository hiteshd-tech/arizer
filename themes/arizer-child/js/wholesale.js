/*jQuery(window).on('load', function($) {
  jQuery('#input_5_7, #input_3_7, #input_4_7').val(getRandom(6));
});*/

jQuery(document).ready(function($) {
  jQuery('#input_5_7, #input_3_7, #input_4_7').val(getRandom(6));

  function getRandom(length) {
    return Math.floor(Math.pow(10, length-1) + Math.random() * 9 * Math.pow(10, length-1));
  }
});
