<?php

/**
 * The is the factory which creates shipment tracking objects
 */
class PHCanadaPostTrackingFactory {
	public static function init() {
		PHCanadaPostTrackingFactory::ph_cp_include_once( 'PHCanadaPostTrackingAbstract', 'class-wf-tracking-common.php' );
		PHCanadaPostTrackingFactory::ph_cp_include_once( 'PHCanadaPostTrackingAbstract', 'class-wf-tracking-abstract.php' );
	}

	public static function create( $shipment_source_obj ) {
		switch ( $shipment_source_obj->shipping_service ) {
			case '':
				$tracking_obj = null;
				break;
			case 'united-states-postal-service-usps':
				PHCanadaPostTrackingFactory::ph_cp_include_once( 'PHCanadaPostTrackingUSPS', 'class-wf-tracking-usps.php' );
				$tracking_obj = new PHCanadaPostTrackingUSPS();
				break;
			case 'canada-post':
				PHCanadaPostTrackingFactory::ph_cp_include_once( 'PHTrackingCanadaPost', 'class-wf-tracking-canadapost.php' );
				$tracking_obj = new PHTrackingCanadaPost();
				break;
			default:
				PHCanadaPostTrackingFactory::ph_cp_include_once( 'PHCanadaPostTrackingDefault', 'class-wf-tracking-default.php' );
				$tracking_obj = new PHCanadaPostTrackingDefault();
				break;
		}

		if( null != $tracking_obj ) {
			$tracking_obj->init ( $shipment_source_obj );
		}

		return $tracking_obj;
	}

	private static function ph_cp_include_once( $class_name, $file_name ) {
		if ( ! class_exists( $class_name ) ) {
			include_once ( $file_name );
		}
	}
}

?>