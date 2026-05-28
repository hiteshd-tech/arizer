<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) exit; // Exit if accessed directly

use Aelia\WC\Integrations\Freemius\Freemius_Plugin_Integration;

/**
 * Implements a class that will render the settings page.
 */
class Settings_Renderer extends \Aelia\WC\Settings_Renderer {
	// @var string The URL to the support portal.
	const SUPPORT_URL = 'https://aelia.co/contact';
	// @var string The URL to the contact form for general enquiries.
	const CONTACT_URL = 'https://aelia.co/contact';
	// @var string The URL to the Codeable page to hire us.
	const CODEABLE_URL = 'https://aelia.co/hire_us';

	/*** Settings Tabs ***/
	const TAB_BLACKLISTS = 'blacklists';
	const TAB_MESSAGES = 'messages';
	const TAB_SUPPORT = 'support';
	// @since 1.1.0.210531
	const TAB_LICENSE = 'license';

	/*** Settings sections ***/
	const SECTION_BLACKLISTS = 'blacklists_section';
	const SECTION_MESSAGES = 'messages_section';
	const SECTION_SUPPORT = 'support_section';

	
	// @since 1.1.0.210531
	const SECTION_FREEMIUS_ACCOUNT = 'freemius_account_section';
	const SECTION_FREEMIUS_PRICING = 'freemius_pricing_section';
	const SECTION_FREEMIUS_CONTACT = 'freemius_contact_section';
	

	/**
	 * Returns the tabs to be used to render the Settings page.
	 *
	 * @since 2.0.0.221209
	 */
	protected function get_settings_tabs() {
		return [
			// Blacklisting rules
			self::TAB_BLACKLISTS => [
				'id' => self::TAB_BLACKLISTS,
				'label' => __('Blacklisting Rules', Definitions::TEXT_DOMAIN),
				'priority' => 100,
			],
			// Messages
			self::TAB_MESSAGES => [
				'id' => self::TAB_MESSAGES,
				'label' => __('Messages', Definitions::TEXT_DOMAIN),
				'priority' => 110,
			],
			// Support
			self::TAB_SUPPORT => [
				'id' => self::TAB_SUPPORT,
				'label' => __('Support', Definitions::TEXT_DOMAIN),
				'priority' => 120,
			],
			
			// Freemius License tab
			self::TAB_LICENSE => [
				'id' => self::TAB_LICENSE,
				'label' => __('License', Definitions::TEXT_DOMAIN),
				'priority' => 160,
			],
			
		];
	}

	/**
	 * Returns the plugin settings sections.
	 *
	 * @since 2.0.0.221209
	 */
	protected function get_settings_sections() {
		$settings_sections = [ // NOSONAR
			self::TAB_BLACKLISTS => [
				// Blacklist rules section
				[
					'id' => self::SECTION_BLACKLISTS,
					'label' => __('Blacklisting Rules', Definitions::TEXT_DOMAIN),
					'callback' => array($this, 'blacklists_settings_section_callback'),
					'priority' => 100,
				],
			],
			self::TAB_MESSAGES => [
				// Messages section
				[
					'id' => self::SECTION_MESSAGES,
					'label' => __('Messages', Definitions::TEXT_DOMAIN),
					'callback' => array($this, 'messages_settings_section_callback'),
					'priority' => 140,
				],
			],
			self::TAB_SUPPORT => [
				// Legacy Licensing feature removed

				
				// Freemius Support section
				// @since 4.11.1.210520
				[
					'id' => self::SECTION_SUPPORT,
					'label' => __('Troubleshooting', Definitions::TEXT_DOMAIN),
					'callback' => array($this, 'freemius_support_section_callback'),
					'priority' => 180,
				],
				// Freemius Contact section
				// @since 4.11.1.210520
				[
					'id' => self::SECTION_FREEMIUS_CONTACT,
					'label' => __('Contact', Definitions::TEXT_DOMAIN),
					'callback' => array($this, 'freemius_contact_section_callback'),
					'priority' => 190,
				],
				
			],
			
			self::TAB_LICENSE => [
				// Account section
				// @since 4.11.1.210520
				[
					'id' => self::SECTION_FREEMIUS_ACCOUNT,
					'label' => __('Account and licence', Definitions::TEXT_DOMAIN),
					'callback' => array($this, 'freemius_account_section_callback'),
					'priority' => 300,
				],
			],
			
		];

		return $settings_sections;
	}

	/**
	 * Configures the plugin settings fields.
	 *
	 * @return array
	 * @since 2.0.0.221209
	 */
	protected function get_settings_fields(): array { // NOSONAR
		return [
			self::SECTION_BLACKLISTS => [
				// Email rules field
				[
					'id' => Settings::FIELD_BLACKLISTED_EMAILS,
					'label' => __('Blacklisted email addresses', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('Enter the email addresses that you would like to blacklist (one per line).', Definitions::TEXT_DOMAIN),
						__('You can enter a regular expressions by wrapping it with slashes.', Definitions::TEXT_DOMAIN),
						'<br />',
						'<span class="label">',
						__('Example', Definitions::TEXT_DOMAIN),
						'</span>:',
						'<code>/some_email.*@domain(x|y|z)\.com/</code>'
					])),
					'css_class' => 'blacklist',
					'attributes' => [
						'multiline' => true,
						'rows' => 10,
						'cols' => 35,
					],
					'type' => 'text'
				],
				// IP addresses rules field
				[
					'id' => Settings::FIELD_BLACKLISTED_IP_ADDRESSES,
					'label' => __('Blacklisted IP addresses', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('Enter the IP addresses that you would like to blacklist (one per line).', Definitions::TEXT_DOMAIN),
						__('You can enter ranges, as follows:', Definitions::TEXT_DOMAIN),
						'<ul class="description">',
						'<li>',
						__('CIDR', Definitions::TEXT_DOMAIN),
						': <code>123.123.123.0/24</code>',
						'</li>',
						'<li>',
						__('Wildcard', Definitions::TEXT_DOMAIN),
						': <code>123.123.123.*</code>',
						'</li>',
						'<li>',
						__('Range', Definitions::TEXT_DOMAIN),
						': <code>123.123.123.1-123.123.123.254</code>',
						'</li>',
						'</ul>',
					])),
					'css_class' => 'blacklist',
					'attributes' => [
						'multiline' => true,
						'rows' => 10,
						'cols' => 35,
					],
					'type' => 'text'
				],
				// Phone numbers rules field
				[
					'id' => Settings::FIELD_BLACKLISTED_PHONE_NUMBERS,
					'label' => __('Blacklisted phone numbers', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('Enter the phone numbers that you would like to blacklist (one per line).', Definitions::TEXT_DOMAIN),
						__('You can enter a regular expression by wrapping it with slashes.', Definitions::TEXT_DOMAIN),
						'<br />',
						'<span class="label">',
						__('Example', Definitions::TEXT_DOMAIN),
						'</span>:',
						'<code>/012345(101|102|103)/</code>',
					])),
					'css_class' => 'blacklist',
					'attributes' => [
						'multiline' => true,
						'rows' => 10,
						'cols' => 35,
					],
					'type' => 'text'
				],
				// Customer names rules field
				[
					'id' => Settings::FIELD_BLACKLISTED_CUSTOMER_NAMES,
					'label' => __('Blacklisted customer names', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('Enter the customer names that you would like to blacklist (one per line).', Definitions::TEXT_DOMAIN),
						__('You can separate the address parts with a double pipe, in the following order:', Definitions::TEXT_DOMAIN),
						'<br />',
						'<code>',
						__('FIRST NAME||SURNAME', $this->_textdomain),
						'</code>',
						'<br />',
						__('You can enter a regular expression by wrapping it with slashes.', $this->_textdomain),
						'<br />',
						'<span class="label">',
						__('Examples', $this->_textdomain),
						'</span>',
						'<ul class="description">',
						'<li>',
						'<code>/John|Jonathan|Johnny/||Smith</code>',
						__('Blacklist any John, Jonathan or Johnny Smith.', $this->_textdomain),
						'</li>',
						'<li>',
						'<code>/John|Jonathan|Johnny/||/Smith.*/</code>',
						__('Blacklist any John, Jonathan or Johnny, whose surname starts with Smith.', $this->_textdomain),
						'</li>',
						'<li>',
						'<code>/John|Jonathan|Johnny/||/Smith|Doe/</code>',
						__('Blacklist any John, Jonathan or Johnny, whose surname is Smith or Doe.', $this->_textdomain),
						'</li>',
						'</ul>',
					])),
					'css_class' => 'blacklist',
					'attributes' => [
						'multiline' => true,
						'rows' => 10,
						'cols' => 35,
					],
					'type' => 'text'
				],
				// Customer addresses rules field
				[
					'id' => Settings::FIELD_BLACKLISTED_ADDRESSES,
					'label' => __('Blacklisted addresses', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('Enter the addresses that you would like to blacklist (one per line).', Definitions::TEXT_DOMAIN),
						__('You can separate the address parts with a double pipe, in the following order:', Definitions::TEXT_DOMAIN),
						'<br />',
						'<code>',
						__('ADDRESS 1||ADDRESS 2||CITY||COUNTY/PROVINCE/STATE CODE||COUNTRY||POSTCODE', $this->_textdomain),
						'</code>',
						'<br />',
						__('You can enter a regular expression by wrapping it with slashes.', $this->_textdomain),
						'<br />',
						'<span class="label">',
						__('Examples', $this->_textdomain),
						'</span>',
						'<ul class="description">',
						'<li>',
						'<code>/10[0-9] Windsor Road/</code>',
						__('Blacklist 101 to 109 Windsor Road anywhere in the world.', $this->_textdomain),
						'</li>',
						'<li>',
						'<code>/10[0-9] Windsor Road/||/.*/||London</code>',
						__('Blacklist 101 to 109 Windsor Road in London.', $this->_textdomain),
						__('Notice how the "Address 2" element has been entered as /.*/, to indicate that any "Address 2" should match the blacklist criteria.', $this->_textdomain),
						'</li>',
						'<li>',
						'<code>/10[0-9] Windsor Road/||/Sussex.*/||London||GB</code>',
						__('Blacklist 101 to 109 Windsor Road in Sussex Borough, London, UK.', $this->_textdomain),
						'<strong>',
						__('Please make sure that you use the correct ISO2 country codes for the COUNTRY element.', $this->_textdomain),
						'</strong>',
						'</li>',
						'</ul>',
					])),
					'css_class' => 'blacklist',
					'attributes' => [
						'multiline' => true,
						'rows' => 10,
						'cols' => 35,
					],
					'type' => 'text'
				],
			],
			// Messages
			self::SECTION_MESSAGES => [
				// "Email is blacklisted" message field
				[
					'id' => Settings::FIELD_BLACKLISTED_EMAIL_MESSAGE,
					'label' => __('Blacklisted email address message', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('This message is displayed when a customer enters a blacklisted billing email address at checkout.', Definitions::TEXT_DOMAIN),
						sprintf(__('You can use the <i>%1$s</i> placeholder to display the blocked email address within the message.', $this->_textdomain),
										Definitions::PLACEHOLDER_EMAIL),
					])),
					'css_class' => 'blacklist_message',
					'attributes' => [
						'multiline' => true,
						'rows' => 5,
						'cols' => 45,
					],
					'type' => 'text'
				],
				// "IP address is blacklisted" message field
				[
					'id' => Settings::FIELD_BLACKLISTED_IP_MESSAGE,
					'label' => __('Blacklisted IP address message', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__("This message is displayed when customer's IP address is blacklisted.", Definitions::TEXT_DOMAIN),
						sprintf(__('You can use the <i>%1$s</i> placeholder to display the blocked IP address within the message.', $this->_textdomain),
										Definitions::PLACEHOLDER_IP_ADDR),
					])),
					'css_class' => 'blacklist_message',
					'attributes' => [
						'multiline' => true,
						'rows' => 5,
						'cols' => 45,
					],
					'type' => 'text'
				],
				// "Phone number is blacklisted" message field
				[
					'id' => Settings::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE,
					'label' => __('Blacklisted phone number message', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('This message is displayed when a customer enters a blacklisted phone number at checkout.', Definitions::TEXT_DOMAIN),
						sprintf(__('You can use the <i>%1$s</i> placeholder to display the blocked blocked phone number within the message.', $this->_textdomain),
										Definitions::PLACEHOLDER_PHONE_NUMBER),
					])),
					'css_class' => 'blacklist_message',
					'attributes' => [
						'multiline' => true,
						'rows' => 5,
						'cols' => 45,
					],
					'type' => 'text'
				],
				// "Customer's name is blacklisted" message field
				[
					'id' => Settings::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE,
					'label' => __('Blacklisted customer name message', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('This message is displayed when a customer enters a blacklisted name and surname at checkout.', Definitions::TEXT_DOMAIN),
						sprintf(__('You can use the <i>%1$s</i> placeholder to display the blocked blocked name and surname within the message.', $this->_textdomain),
										Definitions::PLACEHOLDER_CUSTOMER_NAME),
					])),
					'css_class' => 'blacklist_message',
					'attributes' => [
						'multiline' => true,
						'rows' => 5,
						'cols' => 45,
					],
					'type' => 'text'
				],
				// "Customer's address is blacklisted" message field
				[
					'id' => Settings::FIELD_BLACKLISTED_ADDRESS_MESSAGE,
					'label' => __('Blacklisted address message', Definitions::TEXT_DOMAIN),
					'description' => wp_kses_post(implode(' ', [
						__('This message is displayed when a customer enters a blacklisted billing or shipping address at checkout.', Definitions::TEXT_DOMAIN),
						sprintf(__('You can use the <i>%1$s</i> placeholder to display the blocked blocked address within the message.', $this->_textdomain),
										Definitions::PLACEHOLDER_ADDRESS),
					])),
					'css_class' => 'blacklist_message',
					'attributes' => [
						'multiline' => true,
						'rows' => 5,
						'cols' => 45,
					],
					'type' => 'text'
				],
			],
			// Support section
			self::SECTION_SUPPORT => [
				// Debug mode setting
				[
					'id' => Settings::FIELD_DEBUG_MODE_ENABLED,
					'label' => __('Enable debug mode', Definitions::TEXT_DOMAIN),
					'description' => implode(' ', [
						// Show the new name of log files, to indicate that they contain a timestamp
						sprintf(__('When the debug mode is enabled, the plugin will log events to a file named <code>%s</code>', Definitions::TEXT_DOMAIN),
										str_replace('.log', '-[TIMESTAMP].log', \Aelia\WC\Logger::get_log_file_name(Definitions::PLUGIN_SLUG))),
						'<strong>' . __('Note', Definitions::TEXT_DOMAIN) . '</strong>:',
						__('depending on the configuration, the file name might be slightly different and could contain a date/time.', Definitions::TEXT_DOMAIN),
					]),
					'css_class' => '',
					'attributes' => [],
					'type' => 'checkbox',
				],
			],
		];
	}

	/**
	 * Returns the title for the menu item that will bring to the plugin's
	 * settings page.
	 *
	 * @return string
	 */
	protected function menu_title() {
		return __('Blacklister', $this->_textdomain);
	}

	/**
	 * Returns the slug for the menu item that will bring to the plugin's
	 * settings page.
	 *
	 * @return string
	 */
	protected function menu_slug() {
		return Definitions::MENU_SLUG;
	}

	/**
	 * Returns the title for the settings page.
	 *
	 * @return string
	 */
	protected function page_title() {
		return __('Blacklister', $this->_textdomain) .
					 sprintf('&nbsp;(v. %s)', WC_Aelia_Blacklister::$version);
	}

	/**
	 * Returns the description for the settings page.
	 *
	 * @return string
	 */
	protected function page_description() {
		return wp_kses_post(implode(' ', [
			__('In this page you can configure the settings for the Blacklister.', Definitions::TEXT_DOMAIN),
			__('By entering the appropriate blacklisting criteria, you can block checkout attempts by malicious users.', Definitions::TEXT_DOMAIN),
			__('This will help reducing the amount of bogus orders, as well as the chargebacks and refunds caused by them.', Definitions::TEXT_DOMAIN),
		]));
	}

	/*** Settings sections callbacks ***/
	/**
	 * Callback for the Blacklists section.
	 *
	 * @return void
	 */
	public function blacklists_settings_section_callback(): void {
		?>
		<p><?php
			echo wp_kses_post(implode(' ', [
				__('In this section you can configure the blacklists to block bogus orders.', $this->_textdomain),
				__('You can enter comments in the rules box by starting the line with a hash symbol.', $this->_textdomain),
				'<strong>',
				__('Example', $this->_textdomain),
				'</strong>:',
				'<code>',
				__('# This is a comment', $this->_textdomain),
				'</code>',
			]));
		?></p>
		<p class="contact_support"><?php
			echo wp_kses_post(implode(' ', [
				sprintf(__('If you purchased a licence for the Blacklister, and you have any questions about the ' .
									 'rules and their configuration please feel free to <a href="%s" target="_blank">get in touch</a>.', $this->_textdomain),
								self::CONTACT_URL
							 ),
				__('We will be happy to review your requirements and help you prepare the necessary rules.', $this->_textdomain),
			]));
		?></p>
		<?php
	}

	/**
	 * Callback for the Messages section.
	 *
	 * @return void
	 */
	public function messages_settings_section_callback(): void {
		echo wp_kses_post(__('In this section you can configure the messages that will be presented ' .
												 'to a visitor when he has been blocked by one of the blacklists.', $this->_textdomain));
	}

	// Legacy Licensing feature removed

	
	/**
	 * Support section (Freemius)
	 *
	 * @return void
	 * @since 1.1.0.210531
	 */
	public function freemius_support_section_callback(): void {
		?>
		<div class="troubleshooting">
			<p><?php
				echo wp_kses_post(implode(' ', array(
					__('We designed our solutions to be robust and effective, as well as intuitive and easy to use.', $this->_textdomain),
					__('The options in this section can help you troubleshooting any issue that you might encounter while using our solution.', $this->_textdomain),
				)));
			?></p>
		</div>
		<?php
	}

	/**
	 * Freemius Contact page.
	 *
	 * @return void
	 * @since 1.1.0.210531
	 */
	public function freemius_contact_section_callback(): void {
		?>
		<div class="support_information">
			<p><?php
				echo wp_kses_post(__('Should you need assistance, or if you just would like to get in touch with us, please feel free to use the form below.', $this->_textdomain));
			?></p>
			<div class="contact_form"><?php
				echo do_shortcode(sprintf('[aelia_freemius_contact_form plugin_slug="%1$s"]', Definitions::PLUGIN_SLUG));
			?></div>
		</div>
		<?php
	}

	/**
	 * Account section. Shows the Freemius account details.
	 *
	 * @return void
	 * @since 1.1.0.210531
	 */
	public function freemius_account_section_callback(): void {
		?>
		<div class="freemius_account"><?php
		if(Freemius_Plugin_Integration::is_plugin_license_activated(Definitions::PLUGIN_SLUG)) {
			echo implode(' ', array(
				__('This plugin is distributed via the Freemius platform, which also handles the customer accounts and the licences.', $this->_textdomain),
				sprintf(
					__('You can review the account settings for this plugin <a class="freemius_account_link" href="%1$s" target="_blank">in the dedicated account page</a>.', $this->_textdomain),
					Freemius_Plugin_Integration::get_account_page_url(Definitions::PLUGIN_SLUG)
				),
			));
		}
		else {
			$fs_integration = Freemius_Plugin_Integration::get_freemius_integration(Definitions::PLUGIN_SLUG);
			echo implode(' ', [
				__('It looks like this site is not covered by an active licence.', Definitions::TEXT_DOMAIN),
				sprintf(
					__('Please <a class="freemius_activation_link" href="%1$s">complete the activation</a> to receive updates and support for the product.', Definitions::TEXT_DOMAIN),
					$fs_integration->get_activation_url(array(), !$fs_integration->is_delegated_connection())
				),
			]);
		}
		?></div>
		<?php
	}

	

	/*** Rendering methods ***/
}
