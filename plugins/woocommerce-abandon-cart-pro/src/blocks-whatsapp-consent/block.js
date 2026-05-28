/**
 * External dependencies
 */
import { useEffect, useState } from '@wordpress/element';
import { CheckboxControl } from '@woocommerce/blocks-checkout';
import { getSetting } from '@woocommerce/settings';

const { wcap_whatsapp_consent, is_logged_in, optInDefaultText } = getSetting('wcap_whatsapp_consent_data', '');

const WcapBlock = ({ children, checkoutExtensionData }) => {
	const [isChecked, setChecked] = useState(false);
	const { setExtensionData } = checkoutExtensionData;

	useEffect(() => {
		if ( is_logged_in ) {
			setChecked( toBool(wcap_whatsapp_consent) );
			updateLocalStorage( 'wcap_whatsapp_consent', toBool(wcap_whatsapp_consent) );
		} else if ( !is_logged_in && localStorage.getItem('wcap_whatsapp_consent') ) {
			const stored = toBool(localStorage.getItem('wcap_whatsapp_consent'));
			setChecked(stored);
			updateLocalStorage('wcap_whatsapp_consent', stored);
		}				

		setExtensionData('woocommerce-ac', 'optin', isChecked);
		
	}, [setExtensionData]);

	const toBool = (val) => {
		if (val === true || val === 'true' || val === 1 || val === '1') return true;
		return false;
	};

	const updateLocalStorage = (key, newValue) => {
		const oldValue = localStorage.getItem(key);
		localStorage.setItem(key, newValue);
	  
		const storageEvent = new StorageEvent('storage', {
		  key: key,
		  oldValue: oldValue,
		  newValue: newValue,
		  url: window.location.href,
		  storageArea: localStorage
		});
	  
		window.dispatchEvent(storageEvent);
	}

	const updateConsent = ( value ) => {
		setChecked(value);
		updateLocalStorage('wcap_whatsapp_consent', value);
		setExtensionData('woocommerce-ac', 'optin', isChecked);
	}
	return (
		<>
			<CheckboxControl
				id="wcap_whatsapp_consent"
				checked={isChecked} 
				onChange={updateConsent}
			>
				{children || optInDefaultText}
			</CheckboxControl>

		</>
	);
};

export default WcapBlock;
