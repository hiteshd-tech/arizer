<?php

/**
 * USPS Services and subservices
 */
return array(
	// Domestic

	'D_FIRST_CLASS'          => array(
		// Name of the service shown to the user
		'name'     => 'First-Class Mail&#0174;',
		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'0'  => array(
				'01' => 'First-Class Mail&#174; Stamped Letter',
				'02' => 'First-Class Mail&#174; Large Envelope',
				'03' => 'First-Class Mail&#174; Postcards',
			),
			'15' => 'First-Class&#8482; Large Postcards',
			'78' => 'First-Class Mail&#0174; Metered Letter',
		),
	),
	'D_GROUND_ADVANTAGE'          => array(
		// Name of the service shown to the user
		'name'     => 'USPS Ground Advantage&#8482;',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'1058' => 'USPS Ground Advantage&#8482;',
			'2058' => 'USPS Ground Advantage&#8482; Hold For Pickup',
			'6058' => 'USPS Ground Advantage&#8482; Parcel Locker',
			'1096' => 'USPS Ground Advantage&#8482; Cubic',
			'2096' => 'USPS Ground Advantage&#8482; Cubic Hold For Pickup',
			'6096' => 'USPS Ground Advantage&#8482; Cubic Parcel Locker',
		),
	),
	'D_EXPRESS_MAIL'         => array(
		// Name of the service shown to the user
		'name'     => 'Priority Mail Express&#8482;',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'2'  => 'Priority Mail Express&#8482; Hold for Pickup',
			'3'  => 'Priority Mail Express&#8482;',
			'23' => 'Priority Mail Express&#8482; Sunday/Holiday',
			'13' => 'Priority Mail Express 2-Day&#174; Flat Rate Envelope',
			'30' => 'Priority Mail Express 2-Day&#174; Legal Flat Rate Envelope',
			'62' => 'Priority Mail Express 2-Day&#174; Padded Flat Rate Envelope',

		),
	),
	'D_MEDIA_MAIL'           => array(
		// Name of the service shown to the user
		'name'     => 'Media Mail',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'6' => 'Media Mail',
		),
	),
	'D_CONNECT_LOCAL'         => array(
		// Name of the service shown to the user
		'name'     => 'USPS Connect Local',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'88' => 'USPS Connect Local DDU',
			'89' => 'USPS Connect Local Flat Rate Bag Small DDU',
			'90' => 'USPS Connect Local Flat Rate Bag Large DDU',
			'91' => 'USPS Connect Local Flat Rate Box DDU',
		),
	),
	'D_LIBRARY_MAIL'         => array(
		// Name of the service shown to the user
		'name'     => 'Library Mail',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'7' => 'Library Mail',
		),
	),
	'D_PRIORITY_MAIL'        => array(
		// Name of the service shown to the user
		'name'     => 'Priority Mail&#0174;',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'1'  => 'Priority Mail&#0174;',
			'16' => 'Priority Mail Flat Rate&#174; Envelope',
			'33' => 'Priority Mail&#0174; Hold For Pickup',
			'17' => 'Priority Mail&#174; Medium Flat Rate Box',
			'22' => 'Priority Mail&#174; Large Flat Rate Box',
			'28' => 'Priority Mail&#174; Small Flat Rate Box',
			'29' => 'Priority Mail&#174; Padded Flat Rate Envelope',
			'38' => 'Priority Mail&#174; Gift Card Flat Rate Envelope',
			'40' => 'Priority Mail&#174; Window Flat Rate Envelope',
			'42' => 'Priority Mail&#174; Small Flat Rate Envelope',
			'44' => 'Priority Mail&#174; Legal Flat Rate Envelope',
			
		),
	),
	// International
	'I_EXPRESS_MAIL'         => array(
		// Name of the service shown to the user
		'name'     => 'Priority Mail Express International&#8482;',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'1' => 'Priority Mail Express International&#8482;',
			'10' => 'Priority Mail Express International&#8482; Flat Rate Envelope',
			'17' => 'Priority Mail Express International&#8482; Legal Flat Rate Envelope',
		),
	),
	'I_PRIORITY_MAIL'        => array(
		// Name of the service shown to the user
		'name'     => 'Priority Mail International&#0174;',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'2' => 'Priority Mail International&#0174;',
			'8' => 'Priority Mail International&#0174; Flat Rate Envelope',
			'9' => 'Priority Mail International&#0174; Medium Flat Rate Box',
			'11' => 'Priority Mail International&#0174; Large Flat Rate Box',
			'16' => 'Priority Mail International&#0174; Small Flat Rate Box',
			'18' => 'Priority Mail International&#0174; Gift Card Flat Rate Envelope',
			'19' => 'Priority Mail International&#0174; Window Flat Rate Envelope',
			'20' => 'Priority Mail International&#0174; Small Flat Rate Envelope',
		),
	),
	'I_FIRST_CLASS'          => array(
		// Name of the service shown to the user
		'name'     => 'First-Class Mail&#0174; International',

		// Services which costs are merged if returned (cheapest is used). This gives us the best possible rate.
		'services' => array(
			'13' => 'First-Class Mail&#0174; International Letters',
			'14' => 'First-Class Mail&#0174; International Large Envelope',
			'15' => 'First-Class Package International Service&#8482;',
		),
	),

);
