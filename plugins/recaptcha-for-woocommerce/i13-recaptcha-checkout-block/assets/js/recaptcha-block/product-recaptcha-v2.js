const CAPTCHA_LABEL = RecaptchaSettings.captcha_lable;
const REFRESH_LABEL = RecaptchaSettings.refresh_lable;
const IS_ENTERPRISE_CAPTCHA = RecaptchaSettings.i13_is_enterprise_captcha;
const CAPTCHA_BLANK = RecaptchaSettings.recapcha_error_msg_captcha_blank;
let captchaResponse = '';
let captchaWidget = '';
let overlayAdded = false;



function positionOverlay() {
	const targets = document.querySelectorAll('.wcpay-express-checkout-wrapper, .ppc-button-wrapper,.wc_stripe_product_payment_methods');
	if (targets.length<=0 || document.querySelectorAll('.recaptcha-overlay').length>0) return;


	for (var i = 0, len = targets.length; i < len; i++) {

		 overlay = document.createElement('div');
		overlay.id = 'recaptcha-overlay-'+i;
		overlay.classList.add('recaptcha-overlay') ;
		overlay.style.position = 'absolute';
		overlay.style.top = '0';
		overlay.style.left = '0';
		overlay.style.width = '100%';
		overlay.style.height = '100%';
		overlay.style.background = 'rgba(255, 255, 255, 0.5)';
		overlay.style.zIndex = '9999';
		overlay.style.cursor = 'not-allowed';
		overlay.title = CAPTCHA_BLANK;

		targets[i].style.position = 'relative';
		targets[i].appendChild(overlay);

	}


	overlayAdded = true;

}


window.removeRecaptchaOverlay= function() {

	 const overlay = document.querySelectorAll('.recaptcha-overlay');
	if (overlay) {

		for (var i = 0, len = overlay.length; i < len; i++) {

			overlay[i].remove();
		}
		overlayAdded = false;
		/*console.log('✅ Overlay removed');*/
	}
}



let _recap_val = null; /* backing variable*/

Object.defineProperty(window, 'recap_val', {
	set(value) {
		_recap_val = value;

		if (value == null || !value) {
			positionOverlay();
		} else {
			removeRecaptchaOverlay();
		}
	},
	get() {
		return _recap_val;
	}
});

recap_val = null;



/*code for express checkout buttons*/

	const maxWaitTime = 3 * 60 * 1000;
	const startTime = Date.now();

	const intervalId = setInterval(() => {
	const expressBtn = document.querySelector('.wc-block-components-express-payment__event-buttons');

	const targets = document.querySelectorAll('.wcpay-express-checkout-wrapper, .ppc-button-wrapper,.wc_stripe_product_payment_methods');
	if (targets.length>0) {
		clearInterval(intervalId);

		if ((!window.recap_val || window.recap_val === null) && !document.getElementById('recaptcha-overlay')) {
			positionOverlay();
		}

		return;
	}


	if (Date.now() - startTime > maxWaitTime) {
		clearInterval(intervalId);

	}
	}, 200);




(() => {
    const originalFetch = window.fetch;

    window.fetch = async function(input, init) {
        try {
            /* Only apply to Store API checkout endpoint */
            const isStoreCheckout =
                typeof input === 'string' &&
                input.includes('/store/v1/checkout') &&
                init &&
                typeof init.body === 'string';

            if (isStoreCheckout) {
                const clonedBody = JSON.parse(init.body);

				 const recaptchaToken = window.recap_val;
				if (!recaptchaToken) {
                    alert(CAPTCHA_BLANK);
                   /* console.warn('❌ reCAPTCHA token is missing. Request blocked.');*/
                    /* Prevent request*/
                    return Promise.reject(CAPTCHA_BLANK);




                }


                /* Avoid mutation if already added*/
                if (!clonedBody.extensions) {
                    clonedBody.extensions = {};
                }

                 if (!clonedBody.extensions['i13-recaptcha-checkout-block']) {
                    clonedBody.extensions['i13-recaptcha-checkout-block'] = {
                        'g-recaptcha-response-v2': window.recap_val || ''
                    };
                }

                init.body = JSON.stringify(clonedBody);
                /*console.log('✅ Injected universal_data into checkout request');*/
            }
        } catch (err) {
            console.warn('⚠️ Failed to safely inject universal_data:', err);
        }

        return originalFetch.apply(this, arguments);
    };
})();






