				jQuery('.gallery_img a').addClass("activeinfo");
				jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").addClass("product_image_tab");

				jQuery('.gallery_img a').on('click', function(){
					jQuery(this).addClass("activeinfo");
					jQuery('.360_img a').removeClass("activeinfo");
					jQuery('.video_gallery a').removeClass("activeinfo");
					jQuery('.other_img a').removeClass("activeinfo");
					jQuery('.infoplus').css('display','none');
					jQuery('.single_video').css('display','none');
					jQuery('.last_gallery').css('display','none');
					jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").addClass("product_image_tab");
					jQuery('.flex-control-nav.flex-control-thumbs').css('display','block');
					jQuery('.woocommerce-product-gallery__image').css('display','block');
					jQuery('.flex-control-nav.flex-control-paging').css('display','block');
					jQuery('.flex-viewport').css('display','block');
					jQuery('.flex-direction-nav').css('display','block');
				});

				jQuery('.360_img a').on('click', function(){
					jQuery(this).addClass("activeinfo");
					jQuery('.gallery_img a').removeClass("activeinfo");
					jQuery('.video_gallery a').removeClass("activeinfo");
					jQuery('.other_img a').removeClass("activeinfo");
					jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
					jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
					jQuery('.woocommerce-product-gallery__image').css('display','none');
					jQuery('.single_video').css('display','none');
					jQuery('.last_gallery').css('display','none');
					jQuery('.flex-viewport').css('display','none');
					jQuery('.flex-control-nav.flex-control-paging').css('display','none');
					jQuery('.woocommerce-product-gallery .infoplus').css('display','block');
					jQuery('.flex-direction-nav').css('display','none');
				});

				jQuery('.video_gallery a').on('click', function(){
					jQuery(this).addClass("activeinfo");
					jQuery('.gallery_img a').removeClass("activeinfo");
					jQuery('.360_img a').removeClass("activeinfo");
					jQuery('.other_img a').removeClass("activeinfo");
					jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
					jQuery('.flex-viewport').css('display','none');
					jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
					jQuery('.woocommerce-product-gallery__image').css('display','none');
					jQuery('.woocommerce-product-gallery .infoplus').css('display','none');
					jQuery('.last_gallery').css('display','none');
					jQuery('.flex-control-nav.flex-control-paging').css('display','none');
					jQuery('.single_video').css('display','flex');
					jQuery('.flex-direction-nav').css('display','none');
				});

				jQuery('.other_img a').on('click', function(){
					jQuery(this).addClass("activeinfo");
					jQuery('.gallery_img a').removeClass("activeinfo");
					jQuery('.360_img a').removeClass("activeinfo");
					jQuery('.video_gallery a').removeClass("activeinfo");
					jQuery(".woocommerce-product-gallery.woocommerce-product-gallery--with-images").removeClass("product_image_tab");
					jQuery('.flex-viewport').css('display','none');
					jQuery('.flex-control-nav.flex-control-thumbs').css('display','none');
					jQuery('.woocommerce-product-gallery__image').css('display','none');
					jQuery('.woocommerce-product-gallery .infoplus').css('display','none');
					jQuery('.last_gallery').css('display','none');
					jQuery('.single_video').css('display','none');
					jQuery('.flex-control-nav.flex-control-paging').css('display','none');
					jQuery('.last_gallery').css('display','block');
					jQuery('.flex-direction-nav').css('display','none');
				});
				jQuery('.bundle_items').on('click', function(){
					jQuery('.bundle_img').css('display','none');
					var abc = jQuery(this).data("id");
					jQuery('.'+abc).css('display','block'); 
				});
				// variation based selection
				var variation_id = jQuery('input.variation_id').val();
				jQuery('div.whats_included_variation_item img.'+variation_id+'').css("display","block");
				jQuery('div.img_rotate_variation_item.'+variation_id+'').css("display","inline-block");

				jQuery( 'input.variation_id' ).change( function(){
					if( '' != jQuery(this).val() ) {
						var var_id = jQuery(this).val();
						var whats_inc_img = 'div.whats_included_variation_item img.'+var_id;
						jQuery('div.whats_included_variation_item img').css("display", "none");

						var img_360 = 'div.img_rotate_variation_item.'+var_id;
						jQuery('div.img_rotate_variation_item').css("display", "none");
						
						if(jQuery(whats_inc_img).hasClass(var_id)){
							jQuery(whats_inc_img).css("display","inline-block");
						}
						if(jQuery(img_360).hasClass(var_id)){
							jQuery(img_360).css("display","inline-block");
						}
					}
				});
