/*jQuery(document).ready(function($) {
	$('.order_line_items').bind('contentchanged', function() {
  // do something after the div content has changed
  alert('woo');
  jQuery('.order_line_items .item').sortable();
	jQuery('.order_line_items .item').disableSelection();
  
});
});*/
jQuery( document ).ajaxComplete(function() {
 jQuery('#order_line_items').sortable();
jQuery('#order_line_items').disableSelection();
jQuery('#edit-all').on('click', function(event) {
		event.preventDefault();
		jQuery('.edit-order-item').click();
		/* Act on the event */
	});
});


jQuery(window).load(function($) {
	/* Act on the event */
	jQuery('#order_line_items').sortable();
	jQuery('#order_line_items').disableSelection();

	jQuery('#order_line_items').bind('DOMSubtreeModified', function() {
  // do something after the div content has changed
  jQuery('#order_line_items').sortable();
	jQuery('#order_line_items').disableSelection();
  
});
	jQuery('#edit-all').on('click', function(event) {
		event.preventDefault();
		jQuery('.edit-order-item').click();
		/* Act on the event */
	});

});

// jQuery(document).ready(function($) {
// 	window.onbeforeunload = null;
// });