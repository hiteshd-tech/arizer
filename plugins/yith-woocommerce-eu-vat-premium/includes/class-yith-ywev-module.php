<?php
/**
 * Class YITH_YWEV_Module
 * Handle a single module.
 *
 * @author  YITH <plugins@yithemes.com>
 * @package YITH\GiftCards\Classes
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'YITH_YWEV_Module' ) ) {
	/**
	 * YITH_YWEV_Module class.
	 */
	abstract class YITH_YWEV_Module {

		/**
		 * The instances of the classes.
		 *
		 * @var self
		 */
		private static $instances = array();

		/**
		 * Returns single instance of the class
		 *
		 * @return instance|YITH_YWEV_Module
		 * @since 1.0.0
		 */
		final public static function get_instance() {
			self::$instances[ static::class ] = self::$instances[ static::class ] ?? new static();

			return self::$instances[ static::class ];
		}

		const KEY = '';

		/**
		 * YITH_YWEV_Module constructor.
		 */
		private function __construct() {
			if ( empty( static::KEY ) ) {
				$error = sprintf( 'Error: The class "%s" must define the constant KEY.', get_called_class() );
				wp_die( esc_html( $error ) );
			}

			$this->maybe_add_action( 'yith_ywev_loaded', array( $this, 'on_load' ), 0 );

//			$this->maybe_add_action( "yith_ywev_modules_module_{$this->get_key()}_activated", array( $this, 'on_activate' ) );
//			$this->maybe_add_action( "yith_ywev_modules_module_{$this->get_key()}_deactivated", array( $this, 'on_deactivate' ) );
		}


		protected function on_load() {
			die();
		}

		/**
		 * Maybe add action if the callback exists.
		 *
		 * @param string   $action        The action.
		 * @param callable $callback      The callback.
		 * @param int      $priority      Optional. The priority. Default 10.
		 * @param int      $accepted_args Optional. The number of arguments the function accepts. Default 1.
		 */
		private function maybe_add_action( string $action, array $callback, int $priority = 10, int $accepted_args = 1 ) {
			is_callable( $callback ) && add_action( $action, $callback, $priority, $accepted_args );
		}

		/**
		 * Maybe add filter if the callback exists.
		 *
		 * @param string   $filter        The filter.
		 * @param callable $callback      The callback.
		 * @param int      $priority      Optional. The priority. Default 10.
		 * @param int      $accepted_args Optional. The number of arguments the function accepts. Default 1.
		 */
		private function maybe_add_filter( $filter, $callback, $priority = 10, $accepted_args = 1 ) {
			is_callable( $callback ) && add_filter( $filter, $callback, $priority, $accepted_args );
		}

		/**
		 * Get the key.
		 *
		 * @return string
		 */
		public function get_key(): string {
			return static::KEY;
		}

		/**
		 * Get the active option.
		 *
		 * @return string
		 */
		protected function get_active_option(): string {
			return YITH_YWEV_Modules::get_module_active_option( $this->get_key() );
		}

		/**
		 * Get a path related to the module.
		 *
		 * @param string $path The path.
		 *
		 * @return string
		 */
		protected function get_path( string $path = '' ): string {
			return YITH_YWEV_Modules::get_module_path( $this->get_key(), $path );
		}

		/**
		 * Get a URL related to the module.
		 *
		 * @param string $url The URL.
		 *
		 * @return string
		 */
		protected function get_url( string $url = '' ): string {
			return YITH_YWEV_Modules::get_module_url( $this->get_key(), $url );
		}
	}
}
