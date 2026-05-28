jQuery(document).ready(function () {
// Product single page  gallery - START
    setTimeout(function () {
        jQuery('.woocommerce-product-gallery').trigger( 'click' );
    }, 1500);
    setTimeout(function(){
        var infoplus = jQuery(".infoplus_main")[0].outerHTML;
        jQuery(".infoplus_main").remove();
        jQuery('.woocommerce-product-gallery').append(infoplus);
    },100);

    jQuery(".disable_compare").after('<a href="/product-compare/" class="view-compare">View Compare</a>');
    // Product single page gallery - END
});