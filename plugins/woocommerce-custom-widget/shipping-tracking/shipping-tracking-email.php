<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Add/Edit Email Settings
 *
 * Handle Add / Edit Email Settings
 * 
 * @package Woocommerce Membership Addons
 * @since 1.0.0
 */
global $wpdb;
$cws_setting = get_option('cws_email_setting');
?>
<div class="wrap">
    <h1>Track Shipping Code</h1>
    <h2 class="nav-tab-wrapper woo-nav-tab-wrapper">
        <a class="nav-tab" title="General" href="<?php echo admin_url( 'admin.php?page=tracking-code' ); ?>"><?php _e('General','woo-veritiv') ?></a>
        <a class="nav-tab nav-tab-active" title="Email Settings" href="<?php echo admin_url( 'admin.php?page=tracking-addon-email-settings' );?>"><?php _e('Email Settings','woo-veritiv') ?></a>
    </h2>
    <form method="POST" id="cws-api-data" action="options.php">
        <?php
            // This prints out all hidden setting fields
            settings_fields( 'cws-email-settings' );
        ?>
        <table class="form-table cws-setting-box"> 
            <tbody>
                <tr>
                    <th scope="row" style="width: 150px">
                        <label><?php echo esc_html__( 'To Email:', 'woocommerce-memberships-addons' ) ?></label>
                    </th>
                    <td>
                        <input type="text" name="cws_email_setting[from_email]" id="cws-source" value="<?php echo ( isset( $cws_setting['from_email'] ) && !empty( $cws_setting['from_email'] ) ) ? $cws_setting['from_email'] : '' ?>" style="width:45%"/>
                    </td>
                </tr>
                <tr>
                    <th scope="row" style="width: 150px">
                        <label><?php echo esc_html__( 'Subject:', 'woocommerce-memberships-addons' ) ?></label>
                    </th>
                    <td>
                        <input type="text" name="cws_email_setting[on_request_subject]" id="cws-source" value="<?php echo ( isset( $cws_setting['on_request_subject'] ) && !empty( $cws_setting['on_request_subject'] ) ) ? $cws_setting['on_request_subject'] : '' ?>" style="width:45%"/>
                    </td>
                </tr>
                <tr>
                    <th scope="row" style="width: 150px">
                        <label><?php echo esc_html__( 'Body:', 'woocommerce-memberships-addons' ) ?></label>
                    </th>
                    <td>
                        <!-- <P>Please used this <strong>{FILE}</strong> shortcode for download file.</P> -->
                        <?php
                        $on_request = ( isset( $cws_setting['on_request'] ) && !empty( $cws_setting['on_request'] ) ) ? $cws_setting['on_request'] : '';
                        wp_editor( $on_request , 'cw_editor_request', array(
                            'wpautop'       => true,
                            'media_buttons' => false,
                            'textarea_name' => 'cws_email_setting[on_request]',
                            'textarea_rows' => 10
                        ) );
                        ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding-left: 0">
                        <p class="submit"><input type="submit" class="button-primary margin_button" name="cws_api_save" value="Save Settings" /></p>
                    </td>
                </tr>
            </tbody>
        </table>

    </form>
</div>