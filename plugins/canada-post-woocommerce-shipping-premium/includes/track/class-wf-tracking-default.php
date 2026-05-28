<?php

/**
 * Default
 */
class PHCanadaPostTrackingDefault extends PHCanadaPostTrackingAbstract {
	protected function ph_cp_get_api_tracking_status( $shipment_id, $api_uri ) { return new ApiTracking(); }
}