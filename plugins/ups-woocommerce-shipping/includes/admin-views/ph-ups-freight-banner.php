<style>
    .ph-ups-freight-banner-section{
        z-index:1;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: white;
        padding: 10px;
        font-size: 14px;
    }

    .ph-ups-tforce-freight-details {
        width: 75%;
        float: right;
    }

    .ph-ups-tforce-logo {
        width: 25%;
        float: left;

    }
    .ph-ups-tforce-logo img{
        max-width: 95%;
    }
</style>

<div class="ph-ups-freight-banner-section">

    <?php 
        $ups_logo_url = plugins_url('ups-woocommerce-shipping') . '/resources/images/ph_tforce_logo.jpg';
    ?>
    <div class="ph-ups-tforce-logo">
        <a href="https://www.pluginhive.com/product/woocommerce-tforce-freight-shipping-plugin-with-print-label/?utm_source=ups&utm_medium=plugin_settings" target="_blank">
            <img src="<?php echo $ups_logo_url ?>"/>
        </a>
    </div>
    
    <div class="ph-ups-tforce-freight-details">

        <strong><p style="margin: 0px; font-size: 15px"><?php echo __("TForce Freight Update!", "ups-woocommerce-shipping") ?></p></strong>

        <p>
            <?php echo __("As of May 1st, 2024, TForce Freight shipping is no longer supported through UPS. Being a UPS Ready plugin, this plugin will support the changes and will remove the support for TForce Freight services in the upcoming versions.<br>To know more about the plugin changes, reach out to us at support@pluginhive.com.","ups-woocommerce-shipping") ?>
        </p>
        
        <br><strong><p style="margin: 0px; font-size: 15px"><?php echo __("Switch to PluginHive TForce Freight Shipping Plugin for your LTL needs", "ups-woocommerce-shipping") ?></p></strong>
        
        <p>
            <?php echo __("We're excited to announce our new TForce Freight plugin for WooCommerce, designed to streamline your shipping process. Enjoy accurate rates, one-click shipping label printing, real-time tracking, and more!","ups-woocommerce-shipping") ?>
        </p>

        <ul class="dotted-list">
            <li>&#8226;&nbsp;<?php echo __("Get real-time TForce Freight shipping rates on WooCommerce cart & checkout page", "ups-woocommerce-shipping") ?></li>
            <li>&#8226;&nbsp;<?php echo __("Download & print TForce Freight shipping labels automatically as soon as the order is placed", "ups-woocommerce-shipping") ?></li>
            <li>&#8226;&nbsp;<?php echo __("Track your shipments from within WooCommerce & notify your customers via TForce Freight tracking email alerts", "ups-woocommerce-shipping") ?></li>
            <li>&#8226;&nbsp;<?php echo __("Bulk-generate TForce Freight shipping labels with a single click for multiple WooCommerce orders", "ups-woocommerce-shipping") ?></li>
            <li>&#8226;&nbsp;<?php echo __("Schedule TForce Freight pickups for your shipments", "ups-woocommerce-shipping") ?></li>
            <li>&#8226;&nbsp;<?php echo __("Supports TForce Freight domestic and international shipping", "ups-woocommerce-shipping") ?></li>
        </ul>

        <a href="https://www.pluginhive.com/cart/?add-to-cart=172070&variation_id=172077&attribute_pa_subscriptions-options=singe-site-subscription&utm_source=ups&utm_medium=plugin_settings" class="wc-update-now button-primary" target="_blank"><?php echo __("Buy Tforce",'ups-woocommerce-shipping'); ?></a>
        <a href="https://www.pluginhive.com/support/?utm_source=ups&utm_medium=plugin_settings" class="button-secondary" target="_blank"><?php echo __("Contact Our Team",'ups-woocommerce-shipping'); ?></a>
    </div>
    <div style="clear: both;"></div>
</div>