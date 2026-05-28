jQuery(document).ready(function ($) {

	/*jQuery('#run_now_button').on('click', function(event) {
		var file_no = jQuery(this).attr('file_no');
		var file_name = jQuery(this).attr('file_name');
		$('#file_name').val(file_name);
		if(confirm("Are you sure you want to run this file?"))
		{
			$('.process_msg_'+file_no).show();
			$( "#target" ).submit();
			jQuery(this).hide();
		} else {
			return false;
		}
	});*/

	//New
	jQuery('.tracking_view_file').on('click', function (event) {
		var filename = jQuery(this).attr('file_data');
		$('#f_name').val(filename);
		// $('#tracking_list').html('<tr><td colspan="2">No data found.</td></tr>');
		$('#tracking_list').html('');
		$.ajax({
			url: ajax_object.ajax_url,
			type: 'POST',
			dataType: 'json',
			data: { action: 'wc_get_order_id_by_filename', filename: filename },
			success: function (response) {
				console.log(response.data);
				var i = 1;
				$.each(response.data, function (key, value) {
					//For example
					console.log(value.order_id);
					console.log(value.tracking_code);
					// $('#tracking_list').append('<tr><td>'+value.order_id+'</td><td>'+value.tracking_code+'dasd'+i+'</td></tr>');
					$('#tracking_list').append('<tr><td>' + value.order_id + '</td><td>' + value.tracking_code + '</td></tr>');
					i = i + 1;
				});
				$('#tracking_dialog').trigger('click');
			}
		});
	});
	jQuery('#denite_button').on('click', function (event) {
		var f_name = $('#f_name').val();
		$('.delete_button_' + f_name).trigger('click');
	});
	jQuery('#accept_now_button').on('click', function (event) {
		if (confirm("Are you sure you want to accept this file?")) {
			$("#acceptfrm").submit();
		} else {
			return false;
		}
	});
	jQuery('#accept_run_now_button').on('click', function (event) {
		$('.tb-close-icon').trigger('click');
		var f_name = $('#f_name').val();
		setTimeout(function () {
			$('.tracking_run_now_' + f_name).trigger('click');
		}, 1500);
	});
	//New

	jQuery('.delete_now_button').on('click', function (event) {
		var file_no = jQuery(this).attr('file_no');
		var file_name = jQuery(this).attr('file_name');
		$('#file_name').val(file_name);
		if (confirm("Are you sure you want to delete this file?")) {
			$("#target").submit();
			jQuery(this).hide();
		} else {
			return false;
		}
	});

	jQuery('.tracking_run_now').on('click', function (event) {
		if (confirm("Are you sure you want to run this file?")) {
			var file_no = jQuery(this).attr('file_no');
			var file_count = jQuery(this).attr('file_count');
			$('.count_down').html('<span class="count_up">0</span>' + ' / ' + file_count);
			$('.action_' + file_no).html('<span class="process_msg">Processing...</span>');
			var file = jQuery(this).attr('file_data');
			var filename = jQuery(this).attr('file_data');
			var id = jQuery('#order_id_' + file_no).val();
			console.log(id);
			var idarray = id.split(",");
			$('#status_list').html('<tr><td colspan="3">No data found.</td></tr>');
			$('#message_dialog').trigger('click');
			var j = 1;
			$.each(idarray, function (i) {
				setTimeout(function () {
					$.ajax({
						url: ajax_object.ajax_url,
						type: 'POST',
						dataType: 'json',
						data: { action: 'wc_run_tracking_code', id: idarray[i], file: file, filename: filename },
						success: function (response) {
							console.log(response.status);
							if (j > 1) { file = ''; } else { $('#status_list').html(''); }
							$('.count_up').html(i + 1);
							if (response.status == 'Success') {
								$('#status_list').append('<tr><td>' + response.msg + '</td><td>Shipped</td><td><span class="dashicons dashicons-yes"></span></td></tr>');
								//$('#success_html').append('<p style="color:#29b320;"><span class="dashicons dashicons-yes"></span> '+response.msg+'</p>');
							} else {
								//$('#success_html').append('<p style="color:#ff0000;"><span class="dashicons dashicons-no"></span> '+response.msg+'</p>');
								$('#status_list').append('<tr><td>' + response.msg + '</td><td>Failed</td><td><span class="dashicons dashicons-no"></span></td></tr>');
							}
							j++;
							console.log(j);
							if (j > Object.keys(idarray).length) {
								$('.success_message').html('File successfully run, please check your email.');
								var path = window.location.origin + '/wp-content/plugins/woocommerce-custom-widget/shipping-tracking/csv/' + filename + '.csv';
								$('.action_' + file_no).html('<a class="button" href="' + path + '">Download File</span>');
								$('.action_' + file_no).append('<span class="completed_msg"> Completed</span>');
								callbackTrackingURL(filename, path);
							}
						}
					});
				}, (i + 1) * 4000);
			});//End each loop
		}
	});


	callbackTrackingURL = function (file, path) {
		console.log('call');
		$.ajax({
			url: ajax_object.ajax_url,
			type: 'POST',
			dataType: 'text/html',
			data: { action: 'wc_track_send_email', file: file, fullpath: path },
			success: function (data) {
				console.log(data);
				//alert('File run successfully, Please check email.');
				// return;
			}
		});
	};
});