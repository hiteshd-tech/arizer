1.0.29
- Bug fix: remove stray "\n" that is output if "Use server side visitor ID" option is enabled.

1.0.28
- Bug fix: allow configuring the WordPress plugin to track to any Matomo site when there are more than 100 sites in Matomo.

1.0.27
- New feature: new setting that allows generating a temporary visitor ID server side when visitor ID cookies are missing.

1.0.26
- New feature: allow the PHP tracker in the WordPress plugin to be modified via a WordPress filter.

1.0.25
- Handle tracking failures better without propagating.
- Improved debug logging to help diagnose tracking issues.

1.0.24
- Better logging and a new diagnostic tool to lookup order metadata.
- Avoid fatal error when a product for an order item cannot be found.

1.0.23
- Add automatic tracking for product views.

1.0.22
- Update embedded Matomo PHP tracker library.

1.0.21
- Updated supported WooCommerce version
- Compatibility with WooCommerce's HPOS feature
- Provide more details when settings are invalid
- More precise method of detecting if an order was created from the back office or not
- Allow disabling server side tracking if client side cookies are absent (for use with consent managers)

1.0.20
- Updated supported WooCommerce version

1.0.19
- Updated supported WooCommerce version

1.0.18
- Add option to disable cookies

1.0.17
- Update plugin update checker

1.0.16
- Compatibility with Matomo 4

1.0.15
- Fix product cart coupon might not be applied when using WooCommerce Subscriptions 

1.0.13
- Make sure there is no error should Woocommerce not be installed
- Remove potential double slashes in a URL
- Update tested to version number

1.0.12
- Compatibility with Protect idSite

1.0.11
- Update tested up to Woocommerce version

1.0.10
- Renamed some more Piwik wordings to Matomo
- Updated log file name from Piwik to Matomo

1.0.9
- Updated compatibility with WooCommerce 3.3.0

1.0.8
- Renamed Piwik to Matomo 

1.0.7
- Respect a configured user role tracking filter in WP-Piwik plugin.
- Track order number instead of order id if they are different

1.0.6
- Better compatibility with "Subscribe all the things" and possibly other plugins.
- Anonymize token_auth in log

1.0.5
- Support for WPML
- List compatible WooCommerce versions

1.0.4
- Validate Piwik configuration and API token daily

1.0.3
- Better compatibility with some payment providers that redirect to complete payment

1.0.2
- Make sure to track orders that don't need a payment eg when they are paid via cheque or cash on pick up
- Easier token auth configuration when copying the token directly from Piwik

1.0.1
- Remove unneeded re-calculation of total values after an order

1.0.0
- Initial version
