jQuery(document).ready(function($){

	$("#bogo-from,#bogo-to").datepicker({ dateFormat: 'yy-mm-dd' });

	$("#bogo-discount-add").on("click",function(){

		var $new_item = $( $("#bogo-item-template").html() );
		$("#bogo-items").append( $new_item );
		$new_item.find("select").trigger("change");

		reindex();
	});

	$("html").on("click",".bogo-discount-delete",function(){

		if( confirm( "Delete this discount ? ") ){
			$(this).closest(".bogo-item").remove();
			reindex();
		}
	});

	$("html").on("click",".bogo-condition-add",function(){

		var $new_condition = $( $("#bogo-condition-template").html() );
		$(this).closest("tbody").find(".bogo-condition-tr").last().after( $new_condition );
		$new_condition.find("select").trigger("change");

		reindex();
	});

	$("html").on("click",".bogo-condition-delete",function(){

		var count = $(this).closest("tbody").find(".bogo-condition-tr").length;

		if( count === 1 ){
			alert("Can't delete last condition.");
			return;
		}

		if( confirm( "Delete this condition ? ") ){
			$(this).closest("tr").remove();
			reindex();
		}
	});

	$("html").on("change",".condition-type",function(){

		var type = $(this).val(),
			$select = $(this).closest("tr").find(".condition-object");

		$select.empty();

		var items = type == "product" ? condition_products : categories;

		$.each( items, function( i, item ){

			$("<option></option>").val( item.id ).html( item.title ).appendTo( $select );

		});

	});

	$("html").on("change",".target-type",function(){

		var type = $(this).val(),
			$select = $(this).closest("tr").find(".target-object");

		$select.empty();

		var items = type == "product" ? target_products : categories;

		$.each( items, function( i, item ){

			$("<option></option>").val( item.id ).html( item.title ).appendTo( $select );

		});

	});

	function reindex(){

		$(".bogo-item").each(function(i){

			var $item = $(this);

			$item.find(".bogo-condition-tr").each(function(j){

				var $condition = $(this);

				$(this).find("select").each(function(k){

					var name = "";

					switch( k ){

						case 0 :
							name = "settings["+i+"][condition]["+j+"][type]";
						break;

						case 1 :
							name = "settings["+i+"][condition]["+j+"][object]";
						break;

					}

					if( name ) this.name = name;

				})

			});

			$item.find(".bogo-target-tr").each(function(){

				var $target = $(this);
				$target.find('input.input').attr('name', 'settings['+i+'][target][quantity]');
				$(this).find("select").each(function(k){

					var name = "";

					switch( k ){

						case 0 :
							name = "settings["+i+"][target][type]";
						break;

						case 1 :
							name = "settings["+i+"][target][object]";
						break;

					}

					if( name ) this.name = name;

				})

			});

			$item.find(".bogo-popup-tr").each(function(){

				var $target = $(this);
				$target.find('input.input').attr('name', 'settings['+i+'][target][bogopopup_olm]');

			});

		});

	}

});