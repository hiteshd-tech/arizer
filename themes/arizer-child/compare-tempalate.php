<?php /* Template Name: Compare Template */  ?>

<?php get_header(); ?>
<script>
    var Compare_URL = localStorage.getItem("Compare_URL");
    console.log("Compare_URL"+Compare_URL);
    var separatedArray = Compare_URL.split(',');
    
    var Product_ID = [];
    i = 0;
    jQuery.each( separatedArray, function( i, val ) {
        var vars = [], hash;
        Product_ID[i++] = val.slice(val.indexOf('?') + 9);
    });

    
</script>

<div id="sep_array"></div>
<script>
    jQuery("#sep_array").html("<input type='hidden' class='sep_array' name='sep_array[]' value='"+Product_ID+"' />");
    var output = jQuery('.sep_array').val().split(/[, ]+/);
    //console.log("output"+output);
    var SecondLast_Val = output[output.length-2];
    var Last_Val = output[output.length-1];
    //console.log("Last_Val"+Last_Val);
    var new_url = window.location.href.split('?')[0];
    //console.log("New URL"+new_url);
    var url = window.location.href; 
    if (window.location.href.indexOf('p1')==-1) {
        if(SecondLast_Val != undefined) {
            //console.log("if");
            //window.location.href = url+'&p1='+Last_Val+'&p2='+SecondLast_Val;
            window.location.href = new_url+'?p1='+SecondLast_Val+'&p2='+Last_Val;
        } else {
            //console.log("else");
            //window.location.href = url+'&p1='+Last_Val;
            window.location.href = new_url+'?p1='+Last_Val;
        }
        
    }
    window.onbeforeunload = function (e) {
        window.onunload = function () {
                window.localStorage.isMySessionActive = "false";
        }
        return undefined;
    };

    window.onload = function () {
        window.localStorage.isMySessionActive = "true";
    };
     
</script>
<?php
    $selected_item  = isset($_GET['p1']) ? sanitize_text_field($_GET['p1']) : '';
    $selected_item2 = isset($_GET['p2']) ? sanitize_text_field($_GET['p2']) : '';

    $get_product_option = get_option('compare_product_list', true);
    //echo "<pre>".print_r($get_product_option, true)."</pre>";
    $products = get_posts( array(
        'post_type'   => 'product',
        'numberposts' => -1,
        'post__in'    => $get_product_option,
        'post_status' => 'publish',
    ) );
?>
<input type="hidden" name ="select_compare" class="select_compare" value="<?php echo $selected_item;?>">
<input type="hidden" name ="select_compare2" class="select_compare2" value="<?php echo $selected_item2;?>">
<div class="custom-container entry-content">
    <div class="compare-main-title"><img src="/wp-content/themes/arizer-child/images/compare-icon.svg"><h1>*Compare Arizer Vaporizers</h1></div>
    <div class="custom-product-information">

        <!-- image with title and selectbox -->
        <div class="custom-compare-product-image-info compare-inline-col col-2">
            <div class="custom-single-custom-image product-col left-compare-col"><div class="product-img-with-title"><label class="first-select-box-text">Select an Arizer Vaporizer</br> from the list below</label><br><div class="image-box first-image-box"></div><div class="selectbox-wrap"><select class="compare-select-option first-without-select" name="first-compare-box" id="first-compare-box"><option class="compare-drop-option" data-id="0" value="0">Select a Vaporizer</option><?php foreach($products as $product) { ?><option class="compare-drop-option" data-id="<?php echo $product->ID; ?>" <?php if($selected_item == $product->ID){?> selected ="selected"; <?php }?>  value="<?php echo $product->ID; ?>"><?php echo $product->post_title; ?></option><?php } ?></select></div><div class="product-name-wrap"><div class="comparision-product-name first-product-name"></div></div></div></div>
            <div class="comparision-product-name compare-label compare-icon">
                <img src="/wp-content/themes/arizer-child/images/compare-icon.svg">
            </div>
            <div class="custom-single-custom-image product-col right-compare-col">
                <div class="product-img-with-title">
                    <label class="second-select-box-text">Select an Arizer Vaporizer</br> from the list below</label><br>
                    <div class="image-box second-image-box"></div>
                    <div class="selectbox-wrap">
                        <select class="compare-select-option second-without-select" name="second-compare-box" id="second-compare-box">
                            <option class="compare-drop-option" data-id="0" value="0">Select a Vaporizer</option>
                            <?php foreach($products as $product) { ?>
                                <option class="compare-drop-option" data-id="<?php echo $product->ID; ?>" <?php if($selected_item2 == $product->ID){?> selected ="selected"; <?php }?> value="<?php echo $product->ID; ?>"><?php echo $product->post_title; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="product-name-wrap">
                        <div class="comparision-product-name second-product-name"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hide-information" <?php if($selected_item){?> style="display:block;" <?php } else {?>style="display:none;" <?php }?>>

             <!-- price html -->
             <div class="custom-compare-product-price-info compare-inline-col col-2">
                <div class="custom-single-custom-price product-col first-price left-compare-col"></div>
                <div class="compare-single-price compare-label"></div>
                <div class="custom-single-custom-price product-col second-price right-compare-col"></div>
            </div>

            <!-- Add to cart button -->
            <div class="compare-inline-col col-2">
                <div class="comparision-product-add-to-cart product-col first-add-to-cart left-compare-col"></div>
                <div class="compare-single-add-to-cart compare-label"></div>
                <div class="comparision-product-add-to-cart product-col second-add-to-cart right-compare-col"></div>
            </div>

            <!-- Device Type -->
            <div class="device-type custom-compare-product-csfield-info compare-inline-col col-2 custome-field-section blank">
                <div class="custom-single-custom-csfield product-col first-device-type left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Device Type</div>
                <div class="custom-single-custom-csfield product-col second-device-type right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Heat Mode -->
            <div class="heat-mode custom-compare-product-csfield-info compare-inline-col col-2 custome-field-section blank">
                <div class="custom-single-custom-csfield product-col first-heat-mode left-compare-col "><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Heat Mode</div>
                <div class="custom-single-custom-csfield product-col second-heat-mode right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Device Weight -->
            <div class="device-weight compare-inline-col compare-gray col-2 custome-field-section blank">
                <div class="custom-single-custom-csfield product-col first-device-weight left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Device Weight</div>
                <div class="custom-single-custom-csfield product-col second-device-weight right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Device height -->
            <div class="device-height compare-inline-col col-2 custome-field-section blank">
                <div class="custom-single-custom-csfield product-col first-device-height left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Device Height</div>
                <div class="custom-single-custom-csfield product-col second-device-height right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Runtime -->
            <div class="device-runtime compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-runtime left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Run time</div>
                <div class="custom-single-custom-csfield product-col second-runtime right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- WPA Compatibility -->
            <div class="device-wpa-compatibility compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-wpa-compatibility left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">WPA Compatibility</div>
                <div class="custom-single-custom-csfield product-col second-wpa-compatibility right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Glass POD System -->
            <div class="glass-pod-system compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-glass-pod-system left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Glass POD System</div>
                <div class="custom-single-custom-csfield product-col second-glass-pod-system right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Isolated Airpath -->
            <div class="isolated-airpath compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-isolated-airpath left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">ISOLATED AIR PATH</div>
                <div class="custom-single-custom-csfield product-col second-isolated-airpath right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Oven -->
            <div class="oven compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-oven left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Oven</div>
                <div class="custom-single-custom-csfield product-col second-oven right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Heating Element -->
            <div class="heating-element compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-heating-element left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Heating Element</div>
                <div class="custom-single-custom-csfield product-col second-heating-element right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Heatup Time -->
            <div class="heatup-time compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-heatup-time left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Heat Up Time</div>
                <div class="custom-single-custom-csfield product-col second-heatup-time right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Temprature Display -->
            <div class="temprature-display compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-temprature-display left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Temperature Display</div>
                <div class="custom-single-custom-csfield product-col second-temprature-display right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Temprature Control -->
            <div class="temprature-control compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-temprature-control left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Temperature Control</div>
                <div class="custom-single-custom-csfield product-col second-temprature-control right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Temprature Range -->
            <div class="temprature-range compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-temprature-range left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Temperature Range</div>
                <div class="custom-single-custom-csfield product-col second-temprature-range right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Power -->
            <div class="power compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-power left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Power</div>
                <div class="custom-single-custom-csfield product-col second-power right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Charging -->
            <div class="charging compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-charging left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Charging</div>
                <div class="custom-single-custom-csfield product-col second-charging right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Use While Charging -->
            <div class="use-while-charging compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-use-while-charging left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Use While Charging</div>
                <div class="custom-single-custom-csfield product-col second-use-while-charging right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Power On Delay -->
            <div class="power-on-delay compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-power-on-delay left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Power-On Delay</div>
                <div class="custom-single-custom-csfield product-col second-power-on-delay right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

             <!-- Custom Session Settings -->
             <div class="session-settings compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-custom-session-settings left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Custom Session Settings</div>
                <div class="custom-single-custom-csfield product-col second-custom-session-settings right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Automatic Screen Inversion -->
            <div class="automatic-screen-inversion compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-automatic-screen-inversion left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Automatic Screen Inversion</div>
                <div class="custom-single-custom-csfield product-col second-automatic-screen-inversion right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Dark Mode -->
            <div class="dark-mode compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-dark-mode left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Dark Mode</div>
                <div class="custom-single-custom-csfield product-col second-dark-mode right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Auto Shut Off Timer -->
            <div class="auto-shut-off-timer compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-auto-shut-off-timer left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Auto Shut Off Timer</div>
                <div class="custom-single-custom-csfield product-col second-auto-shut-off-timer right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Charging Dock -->
            <div class="charging-dock compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-charging-dock left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Charging Dock</div>
                <div class="custom-single-custom-csfield product-col second-charging-dock right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Max Bowl Size -->
            <div class="max-bowl-size compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-max-bowl-size left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Max Bowl Size</div>
                <div class="custom-single-custom-csfield product-col second-max-bowl-size right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Push-top Protection -->
            <div class="push-top-protection compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-push-top-protection left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Push-top Protection</div>
                <div class="custom-single-custom-csfield product-col second-push-top-protection right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Arizer Cartridge System(s) -->
            <!-- <div class="arizer-cartridge-system compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-arizer-cartridge-system left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Arizer Cartridge System(s)</div>
                <div class="custom-single-custom-csfield product-col second-arizer-cartridge-system right-compare-col"><div class="on-page-load-text">-</div></div>
            </div> -->

            <!-- LEDs -->
            <div class="leds compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-leds left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">LEDs</div>
                <div class="custom-single-custom-csfield product-col second-leds right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Remote Control -->
            <div class="remote-control compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-remote-control left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Remote Control</div>
                <div class="custom-single-custom-csfield product-col second-remote-control right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Quiet 3 Speed Fan -->
            <div class="quite-speed-fan compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-quite-speed-fan left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Quiet 3 Speed Fan</div>
                <div class="custom-single-custom-csfield product-col second-quite-speed-fan right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Air Filter -->
            <div class="air-filter compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-air-filter left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Air Filter</div>
                <div class="custom-single-custom-csfield product-col second-air-filter right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Whip Attachment -->
            <div class="whip-attachment compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-whip-attachment left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Whip System</div>
                <div class="custom-single-custom-csfield product-col second-whip-attachment right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- Bag Attachment -->
            <div class="bad-attachment compare-inline-col compare-gray custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-bad-attachment left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">Bag System</div>
                <div class="custom-single-custom-csfield product-col second-bad-attachment right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

            <!-- what our customer says -->
            <!--<div class="what-our-customer-says compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-what-our-customer-says-attachment left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label">what our customers say</div>
                <div class="custom-single-custom-csfield product-col second-what-our-customer-says-attachment right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>-->

            <!-- Product Link -->
            <div class="bad-attachment compare-inline-col custome-field-section col-2 blank">
                <div class="custom-single-custom-csfield product-col first-product-link left-compare-col"><div class="on-page-load-text">-</div></div>
                <div class="compare-single-csfield compare-label"></div>
                <div class="custom-single-custom-csfield product-col second-product-link right-compare-col"><div class="on-page-load-text">-</div></div>
            </div>

        </div>

    </div>
</div>
<!-- Compare blog section start -->
<?php 
$site_id = get_current_blog_id(); 
if ($site_id==1) { 
    ?>
    <section id="compare-product-recent-posts">
    <?php echo do_shortcode( '[elementor-template id="20210593159"]' ); ?>
</section>
<?php
}
?>
<!-- Compare blog section end -->

<?php get_footer(); ?>

