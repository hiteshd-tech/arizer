<?php
/**
 * Email Footer
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-footer.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 10.0.0
 */

defined('ABSPATH') || exit; ?>


<?php

global $admin_arr, $email_heading_admin;
$site_id = get_current_blog_id();
if ($email_heading_admin && in_array($email_heading_admin, $admin_arr)) {
    ?>
    <div style="text-align: center;margin-top: 0px;"><?php echo wp_kses_post(wpautop(wptexturize(apply_filters('woocommerce_email_footer_text', get_option('woocommerce_email_footer_text'))))); ?>
                                                                </div>
                                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                                    <tbody>
                                                                        <tr style="background: #dddcdb;padding: 12px;padding-top: 0px;padding-bottom: 0px;overflow: hidden;background-color: #ddd;">
                                                                            <td id="templateBody" valign="top" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                                <table width="100%" style="width:100%;margin:0 auto;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                                    <tr>
                                                                                        <td style="text-align: right;padding: 15px 5px 0px 20px;">
                                                                                            <a href="http://www.youtube.com/c/Arizertech" target="_blank" title="" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;" ><img alt="Youtube" class="mcnImage" src="<?php echo esc_url(get_stylesheet_directory_uri()) ?>/images/emailsocial/youtube.png" style="max-width:80px;padding-bottom:0px;width:60px;-ms-interpolation-mode:bicubic;border-width:0;height:auto;outline-style:none;text-decoration:none;vertical-align:bottom;" /> </a>
                                                                                        </td>
                                                                                        <td style="    padding: 15px 10px 0px 5px;">      
                                                                                            <a href="https://www.instagram.com/arizertech/" target="_blank" title="" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;" ><img alt="Instagram" class="mcnImage" src="<?php echo esc_url(get_stylesheet_directory_uri()) ?>/images/emailsocial/insta.png" style="max-width:80px;padding-bottom:0px;width:60px;-ms-interpolation-mode:bicubic;border-width:0;height:auto;outline-style:none;text-decoration:none;vertical-align:bottom;" /> </a>
                                                                                        </td>
                                                                                    </tr>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                        <tr style="background: #dddcdb;padding: 12px;padding-top: 0px;padding-bottom: 0px;overflow: hidden;background-color: #ddd;">
                                                                            <td id="templateBody" valign="top" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                                <table width="100%" style="width:100%;margin:0 auto;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                                    <tr>
                                                                                        <td>
                                                                                        <?Php 
                                                                                        if ($site_id==8) { 
                                                                                            ?>
                                                                                            <p style="font-family: 'Manrope',sans-serif;margin: 0;font-size: 13px;text-align: center;">Copyright © 2025 Arizer | All Rights Reserved. This website is operated by Reinhart GmbH & Co. KG under license from Arizer. All trademarks, product names, and logos are the property of 7111495 Canada Inc. and are used under authorized license. <a href="https://arizer.eu/shipping-policies/" style="font-weight:normal;font-family:'Manrope',sans-serif;text-decoration:underline;color:#225fac" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://arizer.eu/shipping-policies/&amp;source=gmail&amp;ust=1654928509879000&amp;usg=AOvVaw1TFgy1X20FtgEGmF6iwv0w">Shipping Policies</a> | <a href="https://arizer.eu/sales-and-refunds/" style="font-weight:normal;font-family:'Manrope',sans-serif;text-decoration:underline;color:#165bad" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://arizer.eu/sales-and-refunds/&amp;source=gmail&amp;ust=1654928509879000&amp;usg=AOvVaw2a64Zw1DyRLsyMwSoqRGha">Sales &amp; Refunds Policies</a></p>
                                                                                            <?php } ?>
                                                                                        </td>
                                                                                    </tr>
                                                                                </table>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>                                                                
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <!-- End Content -->
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- End Body -->
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    
            </table>
        </div>
    </body>
</html>
    <?php
} else {
    ?>                                                          
                                                                <div style="text-align: center;margin-top: 0px;"><?php echo wp_kses_post(wpautop(wptexturize(apply_filters('woocommerce_email_footer_text', get_option('woocommerce_email_footer_text'))))); ?>
                                                                </div>
                                                                <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                                                    <tbody>
                                                                <tr style="background: #dddcdb;padding: 12px;padding-top: 0px;padding-bottom: 0px;overflow: hidden;background-color: #ddd;">
                                                                    <td id="templateBody" valign="top" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                        <table width="100%" style="width:100%;margin:0 auto;mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;">
                                                                            <tr>
                                                                                <td style="text-align: right;    padding: 30px 20px 0px 20px;">
                                                                                    <a href="http://www.youtube.com/c/Arizertech" target="_blank" title="" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;" ><img alt="Youtube" class="mcnImage" src="<?php echo esc_url(get_stylesheet_directory_uri()) ?>/images/emailsocial/youtube.png" style="max-width:80px;padding-bottom:0px;width:60px;-ms-interpolation-mode:bicubic;border-width:0;height:auto;outline-style:none;text-decoration:none;vertical-align:bottom;" /> </a>
                                                                                </td>
                                                                                <td style="padding: 30px 20px 0px 20px;">      
                                                                                    <a href="https://www.instagram.com/arizertech/" target="_blank" title="" style="mso-line-height-rule:exactly;-ms-text-size-adjust:100%;-webkit-text-size-adjust:100%;" ><img alt="Instagram" class="mcnImage" src="<?php echo esc_url(get_stylesheet_directory_uri()) ?>/images/emailsocial/insta.png" style="max-width:80px;padding-bottom:0px;width:60px;-ms-interpolation-mode:bicubic;border-width:0;height:auto;outline-style:none;text-decoration:none;vertical-align:bottom;" /> </a>
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                </tbody>
                                                                </table> 
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <!-- End Content -->
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- End Body -->
                                    <?Php 
                                        if ($site_id==8) { 
                                            ?>
                                            <p style="font-family: 'Manrope',sans-serif;margin: 0;font-size: 13px;text-align: center;">Copyright © 2025 Arizer | All Rights Reserved. This website is operated by Reinhart GmbH & Co. KG under license from Arizer. All trademarks, product names, and logos are the property of 7111495 Canada Inc. and are used under authorized license. <a href="https://arizer.eu/shipping-policies/" style="font-weight:normal;font-family:'Manrope',sans-serif;text-decoration:underline;color:#225fac" target="_blank" data-saferedirecturl="https://www.google.com/url?q=hhttps://arizer.eu/shipping-policies/&amp;source=gmail&amp;ust=1654928509879000&amp;usg=AOvVaw1TFgy1X20FtgEGmF6iwv0w">Shipping Policies</a> | <a href="https://arizer.eu/sales-and-refunds/" style="font-weight:normal;font-family:'Manrope',sans-serif;text-decoration:underline;color:#165bad" target="_blank" data-saferedirecturl="https://www.google.com/url?q=https://arizer.com/support/policies/sales-and-refunds/&amp;source=gmail&amp;ust=1654928509879000&amp;usg=AOvVaw2a64Zw1DyRLsyMwSoqRGha">Sales &amp; Refunds Policies</a></p>
                                            <?php } 
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    
            </table>
        </div>
    </body>
</html>
<?php } ?>