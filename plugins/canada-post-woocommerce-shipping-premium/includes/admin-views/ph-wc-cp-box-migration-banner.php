<?php

defined('ABSPATH') || exit;

$dot = '<span style="font-size: 15px;text-align:center">●</span>';
$logo_url = plugins_url('canada-post-woocommerce-shipping-premium') . '/resources/images/canada-post-rounded-logo.png';

?>

<div class="notice notice-error" style="padding-bottom: 10px;">
	<div style="display: flex; align-items: center; gap: 2rem; padding: 1rem;">
		<img src="<?php echo $logo_url ?>" alt="canada-post-logo" style="width:130px;object-fit:contain">
		<div>
			<h2>
				<b><?php echo 'WooCommerce Canada Post Shipping Plugin [v.3.1.0] - ' . __('Now Supports Store Units Conversion', 'wf-shipping-canada-post') ?></b>
			</h2>
			<h4>
				<?php _e("We're pleased to announce an update to your Canada Post plugin, introducing support for store units conversion.", 'wf-shipping-canada-post') ?>
				</br>
				<?php _e("This enhancement allows you to utilize your preferred units of measurement and comes with the following changes", 'wf-shipping-canada-post') ?>
			</h4>

			<ul>
				<li>
					<?php echo $dot; ?>
					<?php _e("Existing boxes and default weight (KG & CM) can be effortlessly converted to your preferred store units (e.g., lbs & inches) through a single, streamlined migration process.", 'wf-shipping-canada-post'); ?>
				</li>
				<li>
					<?php echo $dot; ?>
					<?php _e("Subsequent changes to your store units will not impact previously migrated boxes and default weight.", 'wf-shipping-canada-post'); ?>
				</li>
				<li>
					<?php echo $dot; ?>
					<?php _e("This update enables a unified unit system throughout your shipping process, enhancing overall efficiency and reducing the potential for errors.", 'wf-shipping-canada-post'); ?>
				</li>
			</ul>
			<p><?php _e("Leverage the benefits of store unit support with a straightforward, one-click migration.", 'wf-shipping-canada-post') ?></p>
			<a href="<?php echo $current_url ?>" style="margin-top: 1rem; width:auto;" class="button-primary button-large"><?php _e('Migrate Today', 'wf-shipping-canada-post') ?></a>
		</div>
	</div>

</div>