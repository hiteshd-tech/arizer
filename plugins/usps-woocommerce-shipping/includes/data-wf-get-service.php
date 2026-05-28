<?php

class WF_Get_Service_Data {


	public function get_service_domestic( $code ) {
		$service_data = array();
		switch ( $code ) {

			case 0:
			case 12:
			case 15:
			case 19:
			case 61:
			case 78:
			case 53:
				$service_data = array(
					'name' => 'First-Class',
					'service' => 'FIRST CLASS',
					'container' => 'VARIABLE',
				);
				return $service_data;
			case 1058:
				$service_data = array(
					'name' => 'USPS Ground Advantage',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 4058:
				$service_data = array(
					'name' => 'USPS Ground Advantage HAZMAT',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 2058:
				$service_data = array(
					'name' => 'USPS Ground Advantage Hold For Pickup',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 6058:
				$service_data = array(
					'name' => 'USPS Ground Advantage Parcel Locker',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 4096:
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic HAZMAT',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 1096:
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 2096:
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Hold For Pickup',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 6096:
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Parcel Locker',
					'service' => 'GROUND ADVANTAGE',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 2:
				$service_data = array(
					'name' => 'Priority Mail Express Hold For Pickup',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 3:
			case 23:
				$service_data = array(
					'name' => 'Priority Mail Express',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 77:
				$service_data = array(
					'name' => 'Parcel Select Ground',
					'service' => 'PARCEL SELECT GROUND',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 6:
				$service_data = array(
					'name' => 'Media Mail',
					'service' => 'MEDIA',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 7:
				$service_data = array(
					'name' => 'Library Mail',
					'service' => 'LIBRARY',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 1:
				$service_data = array(
					'name' => 'Priority Mail ',
					'service' => 'PRIORITY',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 33:
				$service_data = array(
					'name' => 'Priority Mail Hold For Pickup ',
					'service' => 'PRIORITY',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 5:
				$service_data = array(
					'name' => 'Bound Printed Matter',
					'service' => 'BPM',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 13:
				$service_data = array(
					'name' => 'Priority Mail Express-Flat Rate Evelope',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 27:
				$service_data = array(
					'name' => 'Priority Mail Express-Flat Rate Evelope Hold For Pickup',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 16:
				$service_data = array(
					'name' => 'Priority Mail-Flat Rate Envelope ',
					'service' => 'PRIORITY',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 37:
				$service_data = array(
					'name' => 'Priority Mail-Flat Rate Envelope Hold For Pickup ',
					'service' => 'PRIORITY',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 17:
				$service_data = array(
					'name' => 'Priority Mail-Medium Flat Rate Box',
					'service' => 'PRIORITY',
					'container' => 'MD FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 35:
				$service_data = array(
					'name' => 'Priority Mail-Medium Flat Rate Box Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'MD FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 22:
				$service_data = array(
					'name' => 'Priority Mail-Large Flat Rate Box',
					'service' => 'PRIORITY',
					'container' => 'LG FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 34:
				$service_data = array(
					'name' => 'Priority Mail-Large Flat Rate Box Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'LG FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 28:
				$service_data = array(
					'name' => 'Priority Mail-Small Flat Rate Box ',
					'service' => 'PRIORITY',
					'container' => 'SM FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 36:
				$service_data = array(
					'name' => 'Priority Mail-Small Flat Rate Box Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'SM FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 29:
				$service_data = array(
					'name' => 'Priority Mail-Padded Flat Rate Envelope',
					'service' => 'PRIORITY',
					'container' => 'PADDED FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 46:
				$service_data = array(
					'name' => 'Priority Mail-Padded Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'PADDED FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 30:
				$service_data = array(
					'name' => 'Priority Mail Express-Legal Flat Rate Envelope',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'LEGAL FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 31:
				$service_data = array(
					'name' => 'Priority Mail Express-Legal Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'LEGAL FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 38:
				$service_data = array(
					'name' => 'Priority Mail-Gift Card Flat Rate Envelope',
					'service' => 'PRIORITY',
					'container' => 'GIFT CARD FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 39:
				$service_data = array(
					'name' => 'Priority Mail-Gift Card Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'GIFT CARD FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 40:
				$service_data = array(
					'name' => 'Priority Mail-Window Flat Rate Envelope',
					'service' => 'PRIORITY',
					'container' => 'WINDOW FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 41:
				$service_data = array(
					'name' => 'Priority Mail-Window Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'WINDOW FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 42:
				$service_data = array(
					'name' => 'Priority Mail-Small Flat Rate Envelope',
					'service' => 'PRIORITY',
					'container' => 'SM FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 43:
				$service_data = array(
					'name' => 'Priority Mail-Small Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'SM FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 44:
				$service_data = array(
					'name' => 'Priority Mail-Legal Flat Rate Envelope',
					'service' => 'PRIORITY',
					'container' => 'LEGAL FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 45:
				$service_data = array(
					'name' => 'Priority Mail-Legal Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'LEGAL FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 47:
				$service_data = array(
					'name' => 'Priority Mail-Regional Rate Box A',
					'service' => 'PRIORITY',
					'container' => 'REGIONAL FLAT RATE BOX A',
				);
				return $service_data;
				break;
			case 48:
				$service_data = array(
					'name' => 'Priority Mail-Regional Rate Box A Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'REGIONAL FLAT RATE BOX A',
				);
				return $service_data;
				break;
			case 49:
				$service_data = array(
					'name' => 'Priority Mail-Regional Rate Box B',
					'service' => 'PRIORITY',
					'container' => 'REGIONAL FLAT RATE BOX B',
				);
				return $service_data;
				break;
			case 50:
				$service_data = array(
					'name' => 'Priority Mail-Regional Rate Box B Hold For Pickup',
					'service' => 'PRIORITY',
					'container' => 'REGIONAL FLAT RATE BOX B',
				);
				return $service_data;
				break;
			case 55:
			case 57:
				$service_data = array(
					'name' => 'Priority Mail Express-Flat Rate Boxes',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 56:
				$service_data = array(
					'name' => 'Priority Mail Express-Flat Rate Boxes Hold For Pickup',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 62:
				$service_data = array(
					'name' => 'Priority Mail Express-Padded Flat Rate Envelope',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'PADDED FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 88:
				$service_data = array(
					'name' => 'USPS Connect Local DDU',
					'service' => 'CONNECT LOCAL',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 89:
				$service_data = array(
					'name' => 'USPS Connect Local Flat Rate Bag Small DDU',
					'service' => 'CONNECT LOCAL',
					'container' => 'SM FLAT RATE BAG',
				);
				return $service_data;
				break;
			case 90:
				$service_data = array(
					'name' => 'USPS Connect Local Flat Rate Bag Large DDU',
					'service' => 'CONNECT LOCAL',
					'container' => 'LG FLAT RATE BAG',
				);
				return $service_data;
				break;
			case 91:
				$service_data = array(
					'name' => 'USPS Connect Local Flat Rate Box DDU',
					'service' => 'CONNECT LOCAL',
					'container' => 'FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 63:
				$service_data = array(
					'name' => 'Priority Mail Express-Padded Flat Rate Envelope Hold For Pickup',
					'service' => 'PRIORITY EXPRESS',
					'container' => 'PADDED FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			default:
				return null;
				break;
			
		}
	}

	public function get_service_international( $code ) {

		$service_data = array();
		switch ( $code ) {
		
			case 13:
			case 14:
			case 15:
				$service_data = array(
					'name' => 'First Class Mail International',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 1:
				$service_data = array(
					'name' => 'Priority Mail Express International',
					'service' => 'PRIORITY EXPRESS INTERNATIONAL',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 2:
				$service_data = array(
					'name' => 'Priority Mail International',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'VARIABLE',
				);
				return $service_data;
				break;
			case 8:
				$service_data = array(
					'name' => 'Priority Mail International Flat Rate Envelope',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 9:
				$service_data = array(
					'name' => 'Priority Mail International Medium Flat Rate Box',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'MD FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 10:
				$service_data = array(
					'name' => 'Priority Mail Express International Flat Rate Envelope',
					'service' => 'PRIORITY EXPRESS INTERNATIONAL',
					'container' => 'FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 11:
				$service_data = array(
					'name' => 'Priority Mail International Large Flat Rate Box',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'LG FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 16:
				$service_data = array(
					'name' => 'Priority Mail International Small Flat Rate Box',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'SM FLAT RATE BOX',
				);
				return $service_data;
				break;
			case 17:
				$service_data = array(
					'name' => 'Priority Mail Express International Legal Flat Rate Envelope',
					'service' => 'PRIORITY EXPRESS INTERNATIONAL',
					'container' => 'LEGAL FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 18:
				$service_data = array(
					'name' => 'Priority Mail International Gift Card Flat Rate Envelope ',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'GIFT CARD FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 19:
				$service_data = array(
					'name' => 'Priority Mail International Window Flat Rate Envelope ',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'WINDOW FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;
			case 20:
				$service_data = array(
					'name' => 'Priority Mail International Small Flat Rate Envelope ',
					'service' => 'PRIORITY INTERNATIONAL',
					'container' => 'SM FLAT RATE ENVELOPE',
				);
				return $service_data;
				break;   
			default:
				return null;
				break;

		}
	}

	public function get_services_auth( $code ) {
		$service_data = array();
		switch ( $code ) {
			case 'DUXP0XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Single-piece',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUUP6XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Soft Pack Tier 6',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Cubic Soft Pack Tier 6',
					'container_code' => 'Q6',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUXR0XXXX_2':
				$service_data = array(
					'name' => 'USPS Ground Advantage Dimensional Rectangular',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => ' Dimensional Rectangular',
					'container_code' => 'DR',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUXR0XXXX_1':
				$service_data = array(
					'name' => 'USPS Ground Advantage Dimensional Nonrectangular',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => ' Dimensional Nonrectangular',
					'container_code' => 'DN',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUXO0XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Oversized',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUUP2XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Soft Pack Tier 2',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Cubic Soft Pack Tier 2',
					'container_code' => 'P6',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;  
			case 'DUUP1XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Soft Pack Tier 1',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Cubic Soft Pack Tier 1',
					'container_code' => 'P5',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DUUP3XXXX':
				$service_data = array(
					'name' => 'USPS Ground Advantage Cubic Non-Soft Pack Tier 3',
					'service' => 'USPS GROUND ADVANTAGE',
					'container' => 'Cubic Non-Soft Pack Tier 3',
					'container_code' => 'P7',
					'mail_class' => 'USPS_GROUND_ADVANTAGE',
					'rate_code' => 'D_GROUND_ADVANTAGE',
				);
				return $service_data;
				break;
			case 'DFXL0XXXX':
				$service_data = array(
					'name' => 'First Class Mail Letter(Stamped)',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',
				);
				return $service_data;
				break;  
			case 'DFLL0XXXX':
				$service_data = array(
					'name' => 'First Class Mail Letter(Metered)',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',

				);
				return $service_data;
				break;
			case 'DFXF0XXXX':
				$service_data = array(
					'name' => 'First Class Mail Large Envelopes(Flats)',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Flat Rate Envelope',
					'container_code' => 'FE',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',

				);
				return $service_data;
				break;  
			case 'DDXF0XXNS':
				$service_data = array(
					'name' => 'First Class Mail EDDM',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',

				);
				return $service_data;
				break;  
			case 'DFXC0XXXX':
				$service_data = array(
					'name' => 'First Class Mail Postcards',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',

				);
				return $service_data;
				break;  
			case 'DFXXSXXXU':
				$service_data = array(
					'name' => 'First Class Mail Semipostal Stamps',
					'service' => 'FIRST CLASS MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_SERVICE',
					'rate_code' => 'D_FIRST_CLASS_MAIL',

				);
				return $service_data;
				break;  
			case 'DVXP0XOUX':
				$service_data = array(
					'name' => 'Parcel Select DDU Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XXUX':
				$service_data = array(
					'name' => 'Parcel Select DDU Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXO0XXCX':
				$service_data = array(
					'name' => 'Parcel Select DNDC Oversized',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXO0XXUX':
				$service_data = array(
					'name' => 'Parcel Select DDU Oversized',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXO0XXFX':
				$service_data = array(
					'name' => 'Parcel Select DSCF Oversized',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXO0XXBX':
				$service_data = array(
					'name' => 'Parcel Select DHUB Oversized',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break; 
			case 'DEFE0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => 'Flat Rate Envelope',
					'container_code' => 'FE',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',
					
				);
				return $service_data;
				break;  
			case 'DEXR0XXXX_2':
				$service_data = array(
					'name' => 'Priority Mail Express Dimensional Rectangular',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => 'Dimensional Rectangular',
					'container_code' => 'DR',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',
					
				);
				return $service_data;
				break;  
			case 'DEXR0XXXX_1':
				$service_data = array(
					'name' => 'Priority Mail Express Dimensional Nonrectangular',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => ' Dimensional Nonrectangular',
					'container_code' => 'DN',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',
					
				);
				return $service_data;
				break;  
			case 'DEFE2XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express Padded Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => 'Padded Flat Rate Envelope',
					'container_code' => 'FP',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',
					
				);
				return $service_data;
				break;  
			case 'DEFE1XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express Legal Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => 'Legal Flat Rate Envelope',
					'container_code' => 'E6',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',

				);
				return $service_data;
				break;  
			case 'DEXX0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express Single-piece',
					'service' => 'PRIORITY MAIL EXPRESS',
					'container' => 'Single Piece',
					'container_code' => 'PA',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS',
					'rate_code' => 'D_EXPRESS_MAIL',

				);
				return $service_data;
				break;
			case 'DMXX0XXXB':
				$service_data = array(
					'name' => 'Media Mail Basic',
					'service' => 'MEDIA MAIL',
					'container' => 'Basic',
					'container_code' => 'BA',
					'mail_class' => 'MEDIA_MAIL',
					'rate_code' => 'D_MEDIA_MAIL',

				);
				return $service_data;
				break;
			case 'DMXX0XXX5':
				$service_data = array(
					'name' => 'Media Mail 5-digit',
					'service' => 'MEDIA MAIL',
					'container' => '5-Digit',
					'container_code' => '5D',
					'mail_class' => 'MEDIA_MAIL',
					'rate_code' => 'D_MEDIA_MAIL',
					
				);
				return $service_data;
				break;
			case 'DMXX0XXXU':
				$service_data = array(
					'name' => 'Media Mail Large Envelopes & Parcels',
					'service' => 'MEDIA MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'MEDIA_MAIL',
					'rate_code' => 'D_MEDIA_MAIL',
				
				);
				return $service_data;
				break;  
			case 'DVXP0XXCX':
				$service_data = array(
					'name' => 'Parcel Select DNDC Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XXFX':
				$service_data = array(
					'name' => 'Parcel Select DSCF SCF',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'SCF',
					'container_code' => 'DE',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XXBX':
				$service_data = array(
					'name' => 'Parcel Select DHUB Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XOCX':
				$service_data = array(
					'name' => 'Parcel Select DNDC Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XOFX':
				$service_data = array(
					'name' => 'Parcel Select DSCF SCF',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'SCF',
					'container_code' => 'DE',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DVXP0XOBX':
				$service_data = array(
					'name' => 'Parcel Select DHUB Single-piece',
					'service' => 'USPS CONNECT REGIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_REGIONAL',
					'rate_code' => 'D_USPS_CONNECT_REGIONAL',

				);
				return $service_data;
				break;
			case 'DFOFXXXUX':
				$service_data = array(
					'name' => 'Connect Local Mail',
					'service' => 'USPS CONNECT MAIL',
					'container' => 'Connect Local Mail',
					'container_code' => 'CM',
					'mail_class' => 'USPS_CONNECT_MAIL',
					'rate_code' => 'D_USPS_CONNECT_MAIL',

				);
				return $service_data;
				break;
			case 'DVOA0XXXX':
				$service_data = array(
					'name' => 'Connect Local DDU Small Flat Rate Bag',
					'service' => 'USPS CONNECT LOCAL',
					'container' => 'Small Flat Rate Bag',
					'container_code' => 'LS',
					'mail_class' => 'USPS_CONNECT_LOCAL',
					'rate_code' => 'D_USPS_CONNECT_LOCAL',

				);
				return $service_data;
				break;
			case 'DVGO0XXUX':
				$service_data = array(
					'name' => 'Connect Local DDU Oversized',
					'service' => 'USPS CONNECT LOCAL',
					'container' => 'Oversized',
					'container_code' => 'OS',
					'mail_class' => 'USPS_CONNECT_LOCAL',
					'rate_code' => 'D_USPS_CONNECT_LOCAL',

				);
				return $service_data;
				break;
			case 'DVOA1XXXX':
				$service_data = array(
					'name' => 'Connect Local DDU Large Flat Rate Bag',
					'service' => 'USPS CONNECT LOCAL',
					'container' => 'Large Flat Rate Bag',
					'container_code' => 'LL',
					'mail_class' => 'USPS_CONNECT_LOCAL',
					'rate_code' => 'D_USPS_CONNECT_LOCAL',

				);
				return $service_data;
				break;
			case 'DVOB0XXXX':
				$service_data = array(
					'name' => 'Connect Local DDU Flat Rate Box',
					'service' => 'USPS CONNECT LOCAL',
					'container' => 'Flat Rate Box',
					'container_code' => 'LF',
					'mail_class' => 'USPS_CONNECT_LOCAL',
					'rate_code' => 'D_USPS_CONNECT_LOCAL',

				);
				return $service_data;
				break;
			case 'DVGXXXXUX':
				$service_data = array(
					'name' => 'Connect Local DDU',
					'service' => 'USPS CONNECT LOCAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'USPS_CONNECT_LOCAL',
					'rate_code' => 'D_USPS_CONNECT_LOCAL',

				);
				return $service_data;
				break;
			case 'DBPP0XXCX':
				$service_data = array(
					'name' => 'Bound Printed Matter DNDC Presorted',
					'service' => 'BOUND PRINTED MATTER',
					'container' => 'Presorted',
					'container_code' => 'PR',
					'mail_class' => 'BOUND_PRINTED_MATTER',
					'rate_code' => 'D_BOUND_PRINTED_MATTER',

				);
				return $service_data;
				break;
			case 'DBPP0XXUX':
				$service_data = array(
					'name' => 'Bound Printed Matter DDU Presorted',
					'service' => 'BOUND PRINTED MATTER',
					'container' => 'Presorted',
					'container_code' => 'PR',
					'mail_class' => 'BOUND_PRINTED_MATTER',
					'rate_code' => 'D_BOUND_PRINTED_MATTER',

				);
				return $service_data;
				break;
			case 'DBPP0XXNX':
				$service_data = array(
					'name' => 'Bound Printed Matter Presorted',
					'service' => 'BOUND PRINTED MATTER',
					'container' => 'Presorted',
					'container_code' => 'PR',
					'mail_class' => 'BOUND_PRINTED_MATTER',
					'rate_code' => 'D_BOUND_PRINTED_MATTER',

				);
				return $service_data;
				break;
			case 'DBPP0XXFX':
				$service_data = array(
					'name' => 'Bound Printed Matter DSCF Presorted',
					'service' => 'BOUND PRINTED MATTER',
					'container' => 'Presorted',
					'container_code' => 'PR',
					'mail_class' => 'BOUND_PRINTED_MATTER',
					'rate_code' => 'D_BOUND_PRINTED_MATTER',

				);
				return $service_data;
				break;
			case 'DLXX0XXXB':
				$service_data = array(
					'name' => 'Library Mail Basic',
					'service' => 'LIBRARY MAIL',
					'container' => 'Basic',
					'container_code' => 'BA',
					'mail_class' => 'LIBRARY_MAIL',
					'rate_code' => 'D_LIBRARY_MAIL',

				);
				return $service_data;
				break;
			case 'DLXX0XXX5':
				$service_data = array(
					'name' => 'Library Mail 5-digit',
					'service' => 'LIBRARY MAIL',
					'container' => '5-Digit',
					'container_code' => '5D',
					'mail_class' => 'LIBRARY_MAIL',
					'rate_code' => 'D_LIBRARY_MAIL',

				);
				return $service_data;
				break;
			case 'DLXX0XXXU':
				$service_data = array(
					'name' => 'Library Mail Large Envelopes & Parcels',
					'service' => 'LIBRARY MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'LIBRARY_MAIL',
					'rate_code' => 'D_LIBRARY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFE2XXXX':
				$service_data = array(
					'name' => 'Priority Mail Padded Flat Rate Envelope',
					'service' => 'PRIORITY MAIL',
					'container' => 'Padded Flat Rate Envelope',
					'container_code' => 'FP',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFE0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Flat Rate Envelope',
					'service' => 'PRIORITY MAIL',
					'container' => 'Flat Rate Envelope',
					'container_code' => 'FE',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPXR0XXXX_2':
				$service_data = array(
					'name' => 'Priority Mail Dimensional Rectangular',
					'service' => 'PRIORITY MAIL',
					'container' => ' Dimensional Rectangular',
					'container_code' => 'DR',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPXR0XXXX_1':
				$service_data = array(
					'name' => 'Priority Mail Dimensional Nonrectangular',
					'service' => 'PRIORITY MAIL',
					'container' => ' Dimensional Nonrectangular',
					'container_code' => 'DN',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFE1XXXX':
				$service_data = array(
					'name' => 'Priority Mail Legal Flat Rate Envelope',
					'service' => 'PRIORITY MAIL',
					'container' => 'Legal Flat Rate Envelope',
					'container_code' => 'FA',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFB1XXXX':
				$service_data = array(
					'name' => 'Priority Mail Medium Flat Rate Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Medium Flat Rate Box',
					'container_code' => 'FB',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFB0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Large Flat Rate Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Large Flat Rate Box',
					'container_code' => 'PL',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPXX0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Single-piece',
					'service' => 'PRIORITY MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFB2XXXX':
				$service_data = array(
					'name' => 'Priority Mail Small Flat Rate Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Small Flat Rate Box',
					'container_code' => 'FS',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPFB3XXXX':
				$service_data = array(
					'name' => 'Priority Mail APO/FPO/DPO Flat Rate Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Large Flat Rate Box APO/FPO/DPO',
					'container_code' => 'PM',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'DPUX1XXXX':
				$service_data = array(
					'name' => 'Priority Mail Cubic Soft Pack Tier 1',
					'service' => 'PRIORITY MAIL',
					'container' => 'Cubic Soft Pack Tier 1',
					'container_code' => 'P5',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
	
				);
				return $service_data;
				break;
			case 'DPUX3XXXX':
				$service_data = array(
					'name' => 'Priority Mail Cubic Non-Soft Pack Tier 3',
					'service' => 'PRIORITY MAIL',
					'container' => 'Cubic Non-Soft Pack Tier 3',
					'container_code' => 'P7',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
	
				);
				return $service_data;
				break;
			case 'DOXX0XXXX':
				$service_data = array(
					'name' => 'PMOD ADC Single-piece',
					'service' => 'PRIORITY MAIL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXI0XXXX':
				$service_data = array(
					'name' => 'PMOD ADC Full Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Full Tray Box',
					'container_code' => '01',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXI0XXUX':
				$service_data = array(
					'name' => 'PMOD DDU Full Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Full Tray Box',
					'container_code' => '01',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXH0XXXX':
				$service_data = array(
					'name' => 'PMOD ADC Half Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Half Tray Box',
					'container_code' => '02',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXH0XXUX':
				$service_data = array(
					'name' => 'PMOD DDU Half Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Half Tray Box',
					'container_code' => '02',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXJ0XXXX':
				$service_data = array(
					'name' => 'PMOD ADC Extended Managed Mail Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Extended Managed Mail Tray Box',
					'container_code' => '03',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXJ0XXUX':
				$service_data = array(
					'name' => 'PMOD DDU Extended Managed Mail Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Extended Managed Mail Tray Box',
					'container_code' => '03',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXK0XXXX':
				$service_data = array(
					'name' => 'PMOD ADC Flat Tub Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Flat Tub Tray Box',
					'container_code' => '04',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'DOXK0XXUX':
				$service_data = array(
					'name' => 'PMOD DDU Flat Tub Tray Box',
					'service' => 'PRIORITY MAIL',
					'container' => 'Flat Tub Tray Box',
					'container_code' => '04',
					'mail_class' => 'PRIORITY_MAIL',
					'rate_code' => 'D_PRIORITY_MAIL',
		
				);
				return $service_data;
				break;
			case 'IEXX0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express International ISC Single-piece',
					'service' => 'PRIORITY MAIL EXPRESS INTERNATIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS_INTERNATIONAL',
					'rate_code' => 'I_EXPRESS_MAIL',

				);
				return $service_data;
				break;
			case 'IEFE0XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express International ISC Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS INTERNATIONAL',
					'container' => 'Flat Rate Envelope',
					'container_code' => 'FE',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS_INTERNATIONAL',
					'rate_code' => 'I_EXPRESS_MAIL',

				);
				return $service_data;
				break;
			case 'IEFE1XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express International ISC Legal Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS INTERNATIONAL',
					'container' => 'Legal Flat Rate Envelope',
					'container_code' => 'FA',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS_INTERNATIONAL',
					'rate_code' => 'I_EXPRESS_MAIL',

				);
				return $service_data;
				break;
			case 'IEFE2XXXX':
				$service_data = array(
					'name' => 'Priority Mail Express International ISC Padded Flat Rate Envelope',
					'service' => 'PRIORITY MAIL EXPRESS INTERNATIONAL',
					'container' => 'Padded Flat Rate Envelope',
					'container_code' => 'FP',
					'mail_class' => 'PRIORITY_MAIL_EXPRESS_INTERNATIONAL',
					'rate_code' => 'I_EXPRESS_MAIL',

				);
				return $service_data;
				break;
			case 'IPXX0XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Single-piece',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFE0XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Flat Rate Envelope',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Flat Rate Envelope',
					'container_code' => 'FE',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFB0XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Large Flat Rate Box',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Large Flat Rate Box',
					'container_code' => 'PL',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFB1XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Medium Flat Rate Box',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Medium Flat Rate Box',
					'container_code' => 'FB',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFE2XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Padded Flat Rate Envelope',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Padded Flat Rate Envelope',
					'container_code' => 'FP',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFE1XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Legal Flat Rate Envelope',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Legal Flat Rate Envelope',
					'container_code' => 'FA',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFB2XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Small Flat Rate Box',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Small Flat Rate Box',
					'container_code' => 'FS',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFB4XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC DVD Flat Rate Box',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Small Flat Rate Box',
					'container_code' => 'FS',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			case 'IPFB5XXXX':
				$service_data = array(
					'name' => 'Priority Mail International ISC Large Video Flat Rate Box',
					'service' => 'PRIORITY MAIL INTERNATIONAL',
					'container' => 'Large Flat Rate Box',
					'container_code' => 'PL',
					'mail_class' => 'PRIORITY_MAIL_INTERNATIONAL',
					'rate_code' => 'I_PRIORITY_MAIL',

				);
				return $service_data;
				break;
			
			case 'IFXP0XXXX':
				$service_data = array(
					'name' => 'First-Class Package International Service  ISC Single-piece',
					'service' => 'FIRST-CLASS PACKAGE INTERNATIONAL SERVICE',
					'container' => 'Single Piece',
					'container_code' => 'SP',
					'mail_class' => 'FIRST-CLASS_PACKAGE_INTERNATIONAL_SERVICE',
					'rate_code' => 'I_FIRST_CLASS_PACKAGE',

				);
				return $service_data;
				break;
	

		}
	}

	public function get_dimension_data( $container_code ) {
		$dim_data = array();
		switch ( $container_code ) {
			case 'FE':
				$dim_data = array(
					'length' => '12.5',
					'width' => '9.5',
					'height' => '0.5',
				);
				return $dim_data;
				break;
			case 'FP':
				$dim_data = array(
					'length' => '12.5',
					'width' => '9.5',
					'height' => '0.5',
				);
				return $dim_data;
				break;
			case 'FA':
				$dim_data = array(
					'length' => '15',
					'width' => '9.5',
					'height' => '0.5',
				);
				return $dim_data;
				break;
			case 'FB':
				$dim_data = array(
					'length' => '14',
					'width' => '12',
					'height' => '3.5',
				);
				return $dim_data;
				break;
			case 'PL':
				$dim_data = array(
					'length' => '12.25',
					'width' => '12.25',
					'height' => '6',
				);
				return $dim_data;
				break;
			case 'FS':
				$dim_data = array(
					'length' => '8.6875',
					'width' => '5.4375',
					'height' => '1.75',
				);
				return $dim_data;
				break;
			case 'PM':
				$dim_data = array(
					'length' => '12.25',
					'width' => '12.25',
					'height' => '6',
				);
				return $dim_data;
				break;
			case 'E6':
				$dim_data = array(
					'length' => '15',
					'width' => '9.5',
					'height' => '0.5',
				);
				return $dim_data;
				break;

		}
	}
}
