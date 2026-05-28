<?php
/**
 * This file belongs to the YIT Plugin Framework.
 *
 * This source file is subject to the GNU GENERAL PUBLIC LICENSE (GPL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://www.gnu.org/licenses/gpl-3.0.txt
 */

if (!defined('ABSPATH')) {
    exit;
} // Exit if accessed directly

$tax_settings = array(
    'tax' => array(
        array(
            'id' => 'ywev_eu_vat_tax_list',
            'std' => 'no',
            'default' => 'no',
            'type' => 'ywev_eu_vat_tax_list'
        ),
    )
);

return apply_filters('yith_ywev_tax_settings_options', $tax_settings);
