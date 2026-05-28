<?php
/**
 * Create Gift Card Code modal content
 *
 * @package YITH\GiftCards\Views
 */

$desc           = esc_html__( 'Import the EU tax rates required by the plugin.', 'yith-woocommerce-eu-vat' );
$radio_field    = array(
	'id'      => 'ywev-import-radio-modal',
	'name'    => 'ywev-import-radio-modal',
	'type'    => 'radio',
	'options' => array(
		'standard'  => esc_html__( 'Import standard tax rates', 'yith-woocommerce-eu-vat' ),
		'reduced' => esc_html__( 'Import reduced tax rates', 'yith-woocommerce-eu-vat' ),
	),
	'value'   => 'standard',
);


?>
<div class="yith-ywev-import-modal-content yith-plugin-ui">
	<p class="yith-ywev-import-modal-description"><?php echo esc_html( $desc ); ?></p>
	<div id="yith-ywev-import-modal-container" class="yith-plugin-fw-metabox-field-row">
		<div class="steps-content">
			<!-- Step 1  -->
			<div id="step-select" data-step="1" class="single-step active">
				<?php yith_plugin_fw_get_field( $radio_field, true ); ?>
			</div>
			<!-- Step 2  -->
			<div id="step-completed" data-step="2" class="single-step completed">
				<img src="<?php echo esc_url( YITH_YWEV_ASSETS_URL . '/images/import-done.svg' ); ?>">
				<p class="yith-ywev-import-done"><?php echo esc_html_x( 'Tax rates imported successfully', 'message that appear after the tax import is done', 'yith-woocommerce-eu-vat' ); ?></p>
				<button class="yith-plugin-fw__button--close" id="ywev-import-close-modal"><?php echo esc_html_x( 'Close', 'button to close the import', 'yith-woocommerce-eu-vat' ); ?></button>
			</div>
		</div>
	</div>
</div>
