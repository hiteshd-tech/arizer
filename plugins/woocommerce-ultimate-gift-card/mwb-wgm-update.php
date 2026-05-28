<?php
/**
 * Update file .
 *
 * @package woocommerce ultimate gift card.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'MWB_WGM_Update' ) ) {
	/**
	 * Update class.
	 */
	class MWB_WGM_Update {
		/**
		 * Contructor.
		 */
		public function __construct() {
			register_activation_hook( MWB_WGM_FILE, array( $this, 'mwb_wgm_check_activation' ) );
			add_action( 'mwb_wgm_check_event', array( $this, 'mwb_wgm_check_update' ) );
			add_filter( 'http_request_args', array( $this, 'mwb_wgm_updates_exclude' ), 5, 2 );
			add_action( 'install_plugins_pre_plugin-information', array( $this, 'mwb_plugin_details' ) );
			register_deactivation_hook( MWB_WGM_FILE, array( $this, 'mwb_wgm_check_deactivation' ) );
		}
		/**
		 * Deactivation .
		 */
		public function mwb_wgm_check_deactivation() {
			wp_clear_scheduled_hook( 'mwb_wgm_check_event' );
		}
		/**
		 * Activation .
		 */
		public function mwb_wgm_check_activation() {
			wp_schedule_event( time(), 'daily', 'mwb_wgm_check_event' );
		}
		/**
		 * Check update.
		 */
		public function mwb_wgm_check_update() {
			global $wp_version;
			global $mwb_wgm_update_check;
			$plugin_folder = plugin_basename( dirname( MWB_WGM_FILE ) );
			$plugin_file = basename( ( MWB_WGM_FILE ) );
			if ( defined( 'WP_INSTALLING' ) ) {
				return false;
			}
			$postdata = array(
				'action' => 'check_update',
				'current_version' => MWB_WGM_PLUGIN_VERSION,
				'purchase_code' => MWB_WGM_LICENSE_KEY,
			);

			$args = array(
				'method' => 'POST',
				'body' => $postdata,
			);

			$response = wp_remote_post( $mwb_wgm_update_check, $args );
			if ( is_wp_error( $response ) ) {
				return false;
			} else {
				if ( empty( $response['body'] ) ) {
					return false;
				} else {
					list($version, $url) = explode( '~', $response['body'] );

					if ( $this->mwb_plugin_get( 'Version' ) >= $version ) {
						return false;
					}
		
					$plugin_transient = get_site_transient( 'update_plugins' );
					$a = array(
						'slug' => $plugin_folder,
						'new_version' => $version,
						'url' => $this->mwb_plugin_get( 'AuthorURI' ),
						'package' => $url,
					);
					$o = (object) $a;
					$plugin_transient->response[ $plugin_folder . '/' . $plugin_file ] = $o;
					set_site_transient( 'update_plugins', $plugin_transient );
				}
			}
		}
		/**
		 * Updates excludes.
		 *
		 * @param string $r r.
		 * @param string $url url .
		 */
		public function mwb_wgm_updates_exclude( $r, $url ) {
			if ( 0 !== strpos( $url, 'http://api.wordpress.org/plugins/update-check' ) ) {
				return $r;
			}
			$plugins = unserialize( $r['body']['plugins'] );

			unset( $plugins->plugins[ plugin_basename( __FILE__ ) ] );
			unset( $plugins->active[ array_search( plugin_basename( __FILE__ ), $plugins->active ) ] );
			$r['body']['plugins'] = serialize( $plugins );
			return $r;
		}
		/**
		 * Returns current plugin info.
		 *
		 * @param string $i i .
		 */
		public function mwb_plugin_get( $i ) {
			if ( ! function_exists( 'get_plugins' ) ) {
				require_once( ABSPATH . 'wp-admin/includes/plugin.php' );
			}
			$plugin_folder = get_plugins( '/' . plugin_basename( dirname( MWB_WGM_FILE ) ) );
			$plugin_file = basename( ( MWB_WGM_FILE ) );
			return $plugin_folder[ $plugin_file ][ $i ];
		}
		/**
		 * Plugin detils.
		 */
		public function mwb_plugin_details() {
			global $tab;
			$current_plugin = isset( $_REQUEST['plugin'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['plugin'] ) ) : '';
			if ( 'plugin-information' == $tab && 'woocommerce-ultimate-gift-card' == $current_plugin ) {

				$url = 'https://wpswings.com/pluginupdates/codecanyon/woocommerce-ultimate-gift-card/update.php';

				$postdata = array(
					'action' => 'check_update',
					'license_code' => MWB_WGM_LICENSE_KEY,
				);

				$args = array(
					'method' => 'POST',
					'body' => $postdata,
				);

				$data = wp_remote_post( $url, $args );
				if ( is_wp_error( $data ) ) {
					return;
				}

				if ( isset( $data['body'] ) ) {
					$all_data = json_decode( $data['body'], true );

					if ( is_array( $all_data ) && ! empty( $all_data ) ) {
						$this->create_html_data( $all_data );
						wp_die();
					}
				}
			}
		}
		/**
		 * Html data.
		 *
		 * @param string $all_data all_data.
		 */
		public function create_html_data( $all_data ) {
			?>
			<style>
				#TB_window{
					top : 4% !important;
				}
				.mwb_plugin_banner > img {
					height: 55%;
					width: 100%;
					border: 1px solid;
					border-radius: 7px;
				}
				.mwb_plugin_description > h4 {
					background-color: #3779B5;
					padding: 5px;
					color: #ffffff;
					border-radius: 5px;
				}
				.mwb_plugin_requirement > h4 {
					background-color: #3779B5;
					padding: 5px;
					color: #ffffff;
					border-radius: 5px;
				}
				#error-page > p {
					display: none;
				}
			</style>
			<div class="mwb_plugin_details_wrapper">
				<div class="mwb_plugin_banner">
					<img src="<?php echo esc_html( $all_data['banners']['low'] ); ?>">	
				</div>
				<div class="mwb_plugin_description">
					<h4><?php esc_html_e( 'Plugin Description', 'woocommerce-ultimate-gift-card' ); ?></h4>
					<span><?php echo esc_html( $all_data['sections']['description'] ); ?></span>
				</div>
				<div class="mwb_plugin_requirement">
					<h4><?php esc_html_e( 'Plugin Change Log', 'woocommerce-ultimate-gift-card' ); ?></h4>
					<span><?php echo wp_kses_post( $all_data['sections']['changelog'] ); ?></span>
				</div> 
			</div>
			<?php
		}
	}
	new MWB_WGM_Update();
}
?>
