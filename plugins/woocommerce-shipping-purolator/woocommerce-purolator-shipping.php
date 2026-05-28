<?php
$active_plugins = get_option( 'active_plugins', array() );
foreach ( $active_plugins as $key => $active_plugin ) {
	if ( strstr( $active_plugin, '/woocommerce-purolator-shipping.php' ) ) {
		$active_plugins[ $key ] = str_replace( '/woocommerce-purolator-shipping.php', '/woocommerce-shipping-purolator.php', $active_plugin );
	}
}
update_option( 'active_plugins', $active_plugins );
