<?php
/**
 * Exit if accessed directly
 *
 * @package woocommerce ultimate gift card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$generaltab = '';
$producttab = '';
$tabss = '';
$emailtab = '';
$offlinetab = '';
$exporttab = '';
$additionaltab = '';
$discounttab = '';
$thankyouordertab = '';
$redeem_tab = '';
$exportcoupontabactive = false;
$generaltabactive = false;
$producttabactive = false;
$emailtabactive = false;
$offlinepaymenttabactive = false;
$additionalsettingtabactive = false;
$discounttabactive = false;
$thankyouordertabactive = false;
$redeem_tab_active = false;

if ( isset( $_GET['tab'] ) && ! empty( $_GET['tab'] ) ) {
	$tabss = sanitize_text_field( wp_unslash( $_GET['tab'] ) );
	if ( 'general-setting' == $tabss ) {
		$generaltab = 'nav-tab-active';
		$generaltabactive = true;
	}
	if ( 'product-setting' == $tabss ) {
		$producttab = 'nav-tab-active';
		$producttabactive = true;
	}
	if ( 'email-setting' == $tabss ) {
		$emailtab = 'nav-tab-active';
		$emailtabactive = true;
	}

	if ( 'offline-giftcard' == $tabss ) {
		$offlinetab = 'nav-tab-active';
		$offlinepaymenttabactive = true;
	}
	if ( 'export-coupon' == $tabss ) {
		$exporttab = 'nav-tab-active';
		$exportcoupontabactive = true;
	}
	if ( 'other-additional-setting' == $tabss ) {
		$additionaltab = 'nav-tab-active';
		$additionalsettingtabactive = true;
	}
	if ( 'discount-tab' == $tabss ) {
		$discounttab = 'nav-tab-active';
		$discounttabactive = true;
	}
	if ( 'thankyou-tab' == $tabss ) {
		$thankyouordertab = 'nav-tab-active';
		$thankyouordertabactive = true;
	}
	if ( 'redeem_section' == $tabss ) {
		$redeem_tab = 'nav-tab-active';
		$redeem_tab_active = true;
	}

	do_action( 'mwb_wgm_setting_tab_active' );
}
if ( empty( $tabss ) ) {
	$generaltab = 'nav-tab-active';
	$generaltabactive = true;
}
$host_server = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
if ( strpos( $host_server, 'www.' ) == 0 ) {

	$host_server = str_replace( 'www.', '', $host_server );
}
$mwb_wgm_activated_time = get_option( 'mwb_wgm_activation_date_time', false );
$mwb_wgm_after_month = strtotime( '+ 30 days', $mwb_wgm_activated_time );
$mwb_wgm_currenttime = current_time( 'timestamp' );
$mwb_wgm_time_difference = $mwb_wgm_after_month - $mwb_wgm_currenttime;
$mwb_wgm_days_left = floor( $mwb_wgm_time_difference / ( 60 * 60 * 24 ) );
$mwb_wgm_plugin_verified_pre = get_option( 'mwb_wgm_plugin_verified', false );
if ( ! get_option( 'mwb_wgm_plugin_verified' . $host_server, $mwb_wgm_plugin_verified_pre ) ) {
	$mwb_wgm_msg = __( 'Activate the License Key before ', 'woocommerce-ultimate-gift-card' );
	?>
	<div class="update-nag">
		<?php echo '<strong>' . esc_html( $mwb_wgm_msg ); ?><a href="<?php get_admin_url(); ?>admin.php?page=mwb-wgc-setting&tab=validate_license"><?php echo esc_html( $mwb_wgm_days_left ); ?></a><?php esc_html_e( ' days of activation - You might risk losing data by then, and you will not be able to use the plugin !', 'woocommerce-ultimate-gift-card' ); ?><a href="<?php get_admin_url(); ?>admin.php?page=mwb-wgc-setting&tab=validate_license"><?php esc_html_e( ' Activate now ', 'woocommerce-ultimate-gift-card' ); ?></strong></a>
	</div>
	<?php
}
?>
<div class="wrap woocommerce" id="mwb_wgm_setting_wrapper">
	<div style="display: none;" class="loading-style-bg" id="mwb_wgm_loader">
		<img src="<?php esc_html_e( MWB_WGM_URL ); ?>/assets/images/loading.gif">
	</div>
	<form enctype="multipart/form-data" action="" id="mainform" method="post">
		<h1 class="mwb_wgm_setting_title"><?php esc_html_e( 'Gift Card Settings', 'woocommerce-ultimate-gift-card' ); ?></h1>
		<br/>
		<nav class="nav-tab-wrapper woo-nav-tab-wrapper">
			<a class="nav-tab <?php echo esc_html( $generaltab ); ?>" href="?page=mwb-wgc-setting&tab=general-setting"><?php esc_html_e( 'General', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $producttab ); ?>" href="?page=mwb-wgc-setting&tab=product-setting"><?php esc_html_e( 'Products', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $emailtab ); ?>" href="?page=mwb-wgc-setting&tab=email-setting"><?php esc_html_e( 'Email Template', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $offlinetab ); ?>" href="?page=mwb-wgc-setting&tab=offline-giftcard"><?php esc_html_e( 'Offline Gift Card', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $exporttab ); ?>" href="?page=mwb-wgc-setting&tab=export-coupon"><?php esc_html_e( 'Import/Export', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $additionaltab ); ?>" href="?page=mwb-wgc-setting&tab=other-additional-setting"><?php esc_html_e( 'Other Setting', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $discounttab ); ?>" href="?page=mwb-wgc-setting&tab=discount-tab"><?php esc_html_e( 'Discount', 'woocommerce-ultimate-gift-card' ); ?></a>
			<a class="nav-tab <?php echo esc_html( $thankyouordertab ); ?>" href="?page=mwb-wgc-setting&tab=thankyou-tab"><?php esc_html_e( 'Thank You Order', 'woocommerce-ultimate-gift-card' ); ?></a>	
			<a class="nav-tab <?php echo esc_html( $redeem_tab ); ?>" href="?page=mwb-wgc-setting&tab=redeem_section"><?php esc_html_e( 'Gift Card Redeem', 'woocommerce-ultimate-gift-card' ); ?><span class="mwb_gw_new_badge"><?php esc_html_e( 'New', 'woocommerce-ultimate-gift-card' ); ?></span></a>
			<?php
			do_action( 'mwb_wgm_setting_tab' );
			?>

		</nav>
		<?php
		if ( true == $generaltabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/general-setting.php';
		}
		if ( true == $producttabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/product-setting.php';
		}
		if ( true == $emailtabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/email-setting.php';
		}
		if ( true == $offlinepaymenttabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/offline-gift.php';
		}
		if ( true == $exportcoupontabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/export-coupon.php';
		}
		if ( true == $additionalsettingtabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/other-additional-setting.php';
		}
		if ( true == $discounttabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/discount-setting.php';
		}
		if ( true == $thankyouordertabactive ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/thankyou-order-setting.php';
		}
		if ( true == $redeem_tab_active ) {
			include_once MWB_WGM_DIRPATH . '/admin/template/redeem-giftcard-settings.php';
		}
		do_action( 'mwb_wgm_setting_tab_html' );
		?>

	</form>
</div>
