=== WooCommerce Blacklister ===
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=F8ND89AA8B8QJ
Tags: woocommerce, blacklist, blacklister
Requires at least: 4.0
Tested up to: 5.5
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html
WC requires at least: 2.6
WC tested up to: 4.3
Adds a set of convenience classes that can simplify the development of other plugins for WooCommerce.

Allows WooCommerce to refuse orders from specific visitors, based on blacklisting criteria.

== Description ==
The plugin adds a new menu in WooCommerce backend, where you can specify a list of email addresses or IP addresses that will be blacklisted. When a visitor will try to place an order using one of the blacklisted email or IP addresses, the checkout will be interrupted and the visitor will be notified of the reason why the operation was blocked.

= Key Features of Blacklister plugin =
* Allows to blacklist customer’s name, address, phone number and email addresses, using exact matches or regular expressions.
* Allows to blacklist IP addresses, using exact matches or IP ranges.
* Customisable error messages to notify the user why they were not allowed to complete the checkout.

= Requirements =
* WordPress 4.0+
* PHP 5.3+
* WooCommerce 2.6.x+
* [AFC plugin for WooCommerce](https://aelia.co/downloads/wc-aelia-foundation-classes.zip) 1.9.4.170202 or later.

== Installation ==
1. Extract the zip file and drop the contents in the wp-content/plugins/ directory of your WordPress installation.
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to WooCommerce > Blacklister Options to configure the plugin.

== Changelog ==

= 1.0.5.200727 =
* UI - Removed display of the "request a consultation" box on the settings page for the premium plugin.

= 1.0.4.200625 =
* Updated supported WooCommerce versions.

= 1.0.4.200603 =
* Updated supported WooCommerce versions.

= 1.0.3.200428 =
* Updated requirement checking class.
* Updated requirements.
* Updated supported WooCommerce versions.

= 1.0.2.200318 =
* Updated supported WordPress and WooCommerce versions.

= 1.0.1.190129 =
* Tweak - Added filter `wc_aelia_blacklister_error_message` in validator.

= 1.0.0.181108 =
* Added logic to handle free and premium versions of the plugin.

= 0.9.10.181015 =
* Updated supported WooCommerce versions.
* Improvement - Hooked the plugin to the new auto-updates system.

= 0.9.9.170925 =
* Bug fix - Fixed condition in which some comments were interpreted as blacklist rules.

= 0.9.8.170525 =
* Added support for comments.

= 0.9.7.170517 =
* WC 3.0.x Compatibility - Added logic to use $_POST data directly, if WC_Checkout::$posted_data is not accessible.

= 0.9.6.170512 =
* Bug fix - Added workaround to fetch posted data at Checkout in WooCommerce 3.0.6 and later.
* Bug fix - Fixed logic used to save the custom messages for blacklisted customer names, phone numbers and addresses.
* Bug fix - Fixed logic to check for blacklisted addresses, to ensure that all address elements match the blacklist rule.

= 0.9.5.170424 =
* Improved compatibility with WooCommerce 3.0.x:
	* Refactored `Blacklist_Validator` class to use the new methods provided by the `WC_Checkout` class in WC 3.0.

= 0.9.4.170410 =
* Fixed notice in settings page, due to incorrect format of default settings. The default value for blacklisted email and IP addresses and now an empty string.

= 0.9.3.170306 =
* Fixed minor notices while checking the blacklist rules for customer's address.

= 0.9.2.170302 =
* Improved Admin UI:
	* Improved description of support terms.
	* Added links to contact form and Codeable.

= 0.9.1.170222 =
* Added support for blacklisting of customer addresses.

= 0.9.0.170220 =
* Added support for blacklisting of phone numbers and customer names.
* Refactored plugin code to bring it up to speed with other plugins:
	* Rewritten logic used to render plugin's settings page.
	* Renamed main class to `WC_Aelia_Blacklister`.
	* Changed text domain to `wc-aelia-blacklister`.
	* Added support for auto-updates.
