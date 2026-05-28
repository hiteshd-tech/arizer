const SITE_KEY = RecaptchaSettings.siteKey;
const THEME = RecaptchaSettings.theme;
const SIZE = RecaptchaSettings.size;
const CAPTCHA_LABEL = RecaptchaSettings.captcha_lable;
const REFRESH_LABEL = RecaptchaSettings.refresh_lable;
const IS_ENTERPRISE_CAPTCHA = RecaptchaSettings.i13_is_enterprise_captcha;
const CAPTCHA_BLANK = RecaptchaSettings.recapcha_error_msg_captcha_blank;
let captchaResponse = '';
let captchaWidget = '';
let overlayAdded = false;



function positionOverlay() {
	const target = document.querySelector('.wc-block-cart__payment-options');
	if (!target || document.getElementById('recaptcha-overlay')) return;

	const overlay = document.createElement('div');
	overlay.id = 'recaptcha-overlay';
	overlay.style.position = 'absolute';
	overlay.style.top = '0';
	overlay.style.left = '0';
	overlay.style.width = '100%';
	overlay.style.height = '100%';
	overlay.style.background = 'rgba(255, 255, 255, 0.5)';
	overlay.style.zIndex = '9999';
	overlay.style.cursor = 'not-allowed';
	overlay.title = CAPTCHA_BLANK;

	target.style.position = 'relative';
	target.appendChild(overlay);
	overlayAdded = true;

}


function removeRecaptchaOverlay() {

	 const overlay = document.getElementById('recaptcha-overlay');
	if (overlay) {
		overlay.remove();
		overlayAdded = false;
		/*console.log('✅ Overlay removed');*/
	}
}




let _myRecaptchaTokenI13 = null;

Object.defineProperty(window, 'myRecaptchaTokenI13', {
	set(value) {
		_myRecaptchaTokenI13 = value;

		if (value == null || !value) {
			positionOverlay();
		} else {
			removeRecaptchaOverlay();
		}
	},
	get() {
		return _myRecaptchaTokenI13;
	}
});

myRecaptchaTokenI13 = null;




/*code for express checkout buttons*/

	const maxWaitTime = 3 * 60 * 1000;
	const startTime = Date.now();

	const intervalId = setInterval(() => {
	const expressBtn = document.querySelector('.wc-block-components-express-payment__event-buttons');

	if (expressBtn) {
		clearInterval(intervalId);

		if ((!window.myRecaptchaTokenI13 || window.myRecaptchaTokenI13 === null) && !document.getElementById('recaptcha-overlay')) {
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
            /* Only apply to Store API checkout endpoint*/
            const isStoreCheckout =
                typeof input === 'string' &&
                input.includes('/store/v1/checkout') &&
                init &&
                typeof init.body === 'string';

            if (isStoreCheckout) {
                const clonedBody = JSON.parse(init.body);

				 const recaptchaToken = window.myRecaptchaTokenI13;
				if (!recaptchaToken) {
                    alert(CAPTCHA_BLANK);
                   /* console.warn('❌ reCAPTCHA token is missing. Request blocked.');*/
                    /* Prevent request*/
                    return Promise.reject(CAPTCHA_BLANK);




                }


                /*Avoid mutation if already added*/
                if (!clonedBody.extensions) {
                    clonedBody.extensions = {};
                }

                 if (!clonedBody.extensions['i13-recaptcha-checkout-block']) {
                    clonedBody.extensions['i13-recaptcha-checkout-block'] = {
                        'g-recaptcha-response-v2': window.myRecaptchaTokenI13 || ''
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






function renderNormalRecaptchaWhenReady() {
	const maxAttempts = 20;
	let attempts = 0;

	const tryRender = () => {
		attempts++;
		if (
			typeof window.grecaptcha !== 'undefined' &&
			typeof window.grecaptcha.render === 'function'
		) {
			/*console.log('✅ grecaptcha.render is ready, rendering now');*/
			captchaWidget=window.grecaptcha.render('recaptcha-block', {
				sitekey: SITE_KEY,
				callback: function (response) {
					window.myRecaptchaTokenI13 = response;
					removeRecaptchaOverlay();
				},
				'expired-callback': function (response) {

					window.myRecaptchaTokenI13=null;
				},
				'error-callback':function (response) {

					window.myRecaptchaTokenI13=null;
				}
			});
		} else if (attempts < maxAttempts) {
			/*console.log(`⏳ Waiting for grecaptcha.render... (${attempts})`);*/
			setTimeout(tryRender, 500);
		} else {
			console.error('❌ Failed to load grecaptcha.render after retries');
		}
	};

	tryRender();
}

function renderEnterpriseRecaptchaWhenReady() {
	const maxAttempts = 20;
	let attempts = 0;

	const tryRender = () => {
		attempts++;
		if (
			typeof window.grecaptcha !== 'undefined' &&
			typeof window.grecaptcha.enterprise.render === 'function'
		) {
			/*console.log('✅ grecaptcha.render is ready, rendering now');*/
			captchaWidget=window.grecaptcha.enterprise.render('recaptcha-block', {
				sitekey: SITE_KEY,
				callback: function (response) {
					window.myRecaptchaTokenI13 = response;
					removeRecaptchaOverlay();
				},
				'expired-callback': function (response) {

					window.myRecaptchaTokenI13=null;
				},
				'error-callback':function (response) {

					window.myRecaptchaTokenI13=null;
				}
			});
		} else if (attempts < maxAttempts) {
			/*console.log(`⏳ Waiting for grecaptcha.render... (${attempts})`);*/
			setTimeout(tryRender, 500);
		} else {
			console.error('❌ Failed to load grecaptcha.render after retries');
		}
	};

	tryRender();
}


window.onRecaptchaLoadCallback = function () {
	/*console.log('✅ reCAPTCHA script loaded');*/
	initCartCaptcha();
};

function i13_onRecaptchaVerified(token) {

	window.myRecaptchaTokenI13 = token;
	removeRecaptchaOverlay();
}

function initCartCaptcha() {
	const checkInterval = setInterval(() => {
		/*Look for Express Checkout block (adjust selector if needed)*/
		const expressContainer = document.querySelector('.wc-block-cart__payment-options');

		if (expressContainer && !document.getElementById('recaptcha-block')) {
			/*console.log('✅ Injecting reCAPTCHA above Express Checkout');*/



			const label = document.createElement('p');
			label.textContent = CAPTCHA_LABEL;
			label.style.fontWeight = 'bold';
			label.style.marginBottom = '8px';

			expressContainer.parentNode.insertBefore(label, expressContainer);

			const captchaDiv = document.createElement('div');
			captchaDiv.id = 'recaptcha-block';
			captchaDiv.style.marginBottom = '15px';
			captchaDiv.setAttribute("data-theme", THEME);
			captchaDiv.setAttribute("data-size", SIZE);
			/*captchaDiv.setAttribute("data-callback", 'i13_onRecaptchaVerified');*/

			/* Insert before the express checkout buttons*/
			expressContainer.parentNode.insertBefore(captchaDiv, expressContainer);

			const captchaRef = document.createElement('a');
			captchaRef.id = 'ref-captcha-v2-i13';
			captchaRef.href = 'javascript:void(0)';
			captchaRef.textContent = REFRESH_LABEL;

			expressContainer.parentNode.insertBefore(captchaRef, expressContainer);



			if(IS_ENTERPRISE_CAPTCHA=='1'){

				renderEnterpriseRecaptchaWhenReady();

				document.getElementById('ref-captcha-v2-i13').addEventListener('click', function () {
				window.grecaptcha.enterprise.reset(captchaWidget);
				window.myRecaptchaTokenI13=null;
			});
			}
			else{

				renderNormalRecaptchaWhenReady();

				document.getElementById('ref-captcha-v2-i13').addEventListener('click', function () {
				window.grecaptcha.reset(captchaWidget);
				window.myRecaptchaTokenI13=null;
			});

			}
			clearInterval(checkInterval);




		}
	}, 300);
}



