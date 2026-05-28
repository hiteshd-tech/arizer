<?php
/**
 * OSS threshold field
 *
 * @var array $args Field Args.
 *
 */

$total = get_option( 'yith_ywev_oss_threshold' );

if ( $total >= '5000' && $total < '8000' ){
	$color_class = 'ywev-oss-tresshold-orange';
}
else if ( $total >= '8000'){
	$color_class = 'ywev-oss-tresshold-red';
}
else{
	$color_class = 'ywev-oss-tresshold-green';
}

?>
<p id="ywev-oss-tresshold-section">
	<span class="ywev-oss-tresshold-section <?php echo $color_class ?>"><?php echo wc_price ( $total ) ?></span>
	<span><?php echo __( 'of 10.000 €', 'yith-woocommerce-eu-vat' ) ?></span>
	<button class="button-primary yweu-update-threshold-button" style="padding: 6px;"><?php echo __( 'Update threshold', 'yith-woocommerce-eu-vat' ) ?></button>
</p>
