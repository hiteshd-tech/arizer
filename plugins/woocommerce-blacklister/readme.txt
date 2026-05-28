=== WooCommerce Blacklister ===
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=F8ND89AA8B8QJ
Tags: woocommerce, blacklist, blacklister
Requires at least: 4.0
Tested up to: 6.8.9
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Adds a set of convenience classes that can simplify the development of other plugins for WooCommerce.

Allows WooCommerce to refuse orders from specific visitors, based on blacklisting criteria.

== Description ==
The plugin adds a new menu in WooCommerce backend, where you can specify a list of email addresses or IP addresses that will be blacklisted. When a visitor will try to place an order using one of the blacklisted email or IP addresses, the checkout will be interrupted and the visitor will be notified of the reason why the operation was blocked.

= Key Features of Blacklister plugin =
* Allows to blacklist customer’s name, address, phone number and email addresses, using exact matches or regular expressions.
* Allows to blacklist IP addresses, using exact matches or IP ranges.
* Customisable error messages to notify the user why they were not allowed to complete the checkout.

== Requirements ==
* WordPress 4.0+
* PHP 7.1+
* WooCommerce 3.6+
* [AFC plugin for WooCommerce](https://aelia.co/downloads/wc-aelia-foundation-classes.zip) 1.9.4.170202 or later.

== Installation ==
1. Extract the zip file and drop the contents in the wp-content/plugins/ directory of your WordPress installation.
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to WooCommerce > Blacklister Options to configure the plugin.

== Changelog ==

= 2.2.24.251024 =
* Declared compatibility with WooCommerce 10.3.

= 2.2.23.250918 =
* Declared compatibility with WooCommerce 10.2.

= 2.2.22.250806 =
* Declared compatibility with WooCommerce 10.1.

= 2.2.21.250714 =
* Declared compatibility with WooCommerce 10.0.
* Declared compatibility with Cost of Goods feature.

= 2.2.20.250617 =
* Declared compatibility with WooCommerce 9.9.

= 2.2.19.250414 =
* Declared compatibility with WooCommerce 9.8.
* Declared compatibility with WordPress 6.8.9.

= 2.2.18.250224 =
* Declared compatibility with WooCommerce 9.7.

= 2.2.17.250106 =
* Declared compatibility with WooCommerce 9.6.

= 2.2.16.241202 =
* Declared compatibility with WooCommerce 9.5.
* Declared compatibility with WordPress 6.7.9.

= 2.2.15.241007 =
* Declared compatibility with WooCommerce 9.4.

= 2.2.14.240910 =
* Declared compatibility with WooCommerce 9.3.

= 2.2.13.240807 =
* Declared compatibility with WooCommerce 9.2.

= 2.2.12.240709 =
* Declared compatibility with WooCommerce 9.1.

= 2.2.11.240606 =
* Declared compatibility with WooCommerce 9.0.

= 2.2.10.240514 =
* Declared compatibility with WooCommerce 8.9.

= 2.2.9.240414 =
* Declared compatibility with WooCommerce 8.8.

= 2.2.8.240307 =
* Declared compatibility with WooCommerce 8.7.
* Declared compatibility with WordPress 6.5.9.

= 2.2.7.240205 =
* Declared compatibility with WooCommerce 8.6.

= 2.2.6.240109 =
* Declared compatibility with WooCommerce 8.5.

= 2.2.5.231213 =
* Declared compatibility with WooCommerce 8.4.

= 2.2.4.231115 =
* Updated 3rd party dependencies.
* Fixed condition that could generate a duplicate Composer class name and trigger a fatal error.

= 2.2.4.231102 =
* Declared compatibility with WooCommerce 8.3.
* Declared compatibility with WordPress 6.4.x.

= 2.2.3.231003 =
* Updated supported WooCommerce versions.

= 2.2.2.230905 =
* Updated supported WooCommerce versions.

= 2.2.1.230809 =
* Updated supported WordPress versions.

= 2.2.0.230714 =
* Feature - Improved support for the checkout block, to ensure that the validation logic runs as expected.

= 2.1.1.230712 =
* Tweak - Handled edge case where the AFC is disabled, preventing the plugin from declaring support for the HPOS feature.

= 2.1.0.230704 =
* Tweak - The logic used to process regular expression rules now uses case-insensitive matching.
* Tweak - Declared compatibility with the HPOS feature.
* Updated supported WooCommerce versions.

= 2.0.7.230524 =
* Updated supported WooCommerce versions.

= 2.0.6.230503 =
* Updated supported WooCommerce versions.

= 2.0.5.230406 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 2.0.4.230315 =
* Updated supported WooCommerce versions.

= 2.0.3.230214 =
* Updated supported WooCommerce versions.

= 2.0.2.230109 =
* Updated supported WooCommerce versions.

= 2.0.1.221218 =
* Fix - Fixed bug that caused the Blacklister to block all orders if the "Customer Address" field was left empty.

= 2.0.0.221209 =
* Refactor - Rewritten the validation logic to make it more modular and extensible.
* Feature - The Blacklister now generates a log entry when the data entered bya customer at checkout matches a blacklist rule.
* Feature - Added action `wc_aelia_blacklister_rule_match`, to allow 3rd party to act when a rule match is found.
* Feature - Added "debug mode" option in the plugin's settings page.
* Updated requirements. The plugin now requires WooCommerce 3.6 or newer.

= 1.1.19.221203 =
* Updated supported WooCommerce versions.

= 1.1.18.221110 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.1.17.221012 =
* Updated supported WooCommerce versions.

= 1.1.16.220830 =
* Updated supported WooCommerce versions.

= 1.1.15.220804 =
* Updated supported WooCommerce versions.

= 1.1.14.220704 =
* Updated supported WooCommerce versions.

= 1.1.13.220607 =
* Updated supported WooCommerce versions.

= 1.1.12.220502 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.1.11.220330 =
* Updated supported WooCommerce versions.

= 1.1.10.220224 =
* Updated supported WooCommerce versions.

= 1.1.9.220124 =
* Updated supported WooCommerce versions.

= 1.1.8.220104 =
* Updated supported WooCommerce versions.

= 1.1.7.211208 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.1.6.211102 =
* Updated supported WooCommerce versions.

= 1.1.5.211005 =
* Updated supported WooCommerce versions.

= 1.1.4.210906 =
* Updated supported WooCommerce versions.

= 1.1.3.210816 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.1.2.210622 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.1.1.210607 =
* Tweak - Renamed plugin, for naming consistency.

= 1.1.0.210531 =
* Feature - Added Freemius integration.
* Updated requirements.
* Updated supported WooCommerce versions.

= 1.0.14.210513 =
* Updated supported WooCommerce versions.

= 1.0.13.210406 =
* Updated supported WooCommerce and WordPress versions.

= 1.0.11.210128 =
* Updated supported WooCommerce and WordPress versions.

= 1.0.10.201207 =
* Updated supported WooCommerce and WordPress versions.

= 1.0.9.201103 =
* Updated supported WooCommerce versions.

= 1.0.8.200904 =
* Updated supported WooCommerce versions.

= 1.0.7.201005 =
* Updated supported WooCommerce versions.
* Updated supported WordPress versions.

= 1.0.6.200904 =
* Updated supported WooCommerce versions.

= 1.0.5.200813 =
* Updated supported WordPress and WooCommerce versions.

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
	* Changed text domain to `woocommerce-blacklister`.
	* Added support for auto-updates.
