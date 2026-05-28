<?php
namespace Aelia\WC\Blacklister;
if(!defined('ABSPATH')) exit; // Exit if accessed directly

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

	/*** Settings sections ***/
	const SECTION_BLACKLISTS = 'blacklists_section';
	const SECTION_MESSAGES = 'messages_section';
	const SECTION_SUPPORT = 'support_section';

	/**
	 * Sets the tabs to be used to render the Settings page.
	 */
	protected function add_settings_tabs() {
		// General settings
		$this->add_settings_tab($this->_settings_key,
														self::TAB_BLACKLISTS,
														__('Blacklisting Rules', $this->_textdomain));
		// Messages
		$this->add_settings_tab($this->_settings_key,
														self::TAB_MESSAGES,
														__('Messages', $this->_textdomain));
		// Support tab
		$this->add_settings_tab($this->_settings_key,
														self::TAB_SUPPORT,
														__('Contact Aelia', $this->_textdomain));
	}

	/**
	 * Configures the plugin settings sections.
	 */
	protected function add_settings_sections() {
		// Add Blacklists section
		$this->add_settings_section(
				self::SECTION_BLACKLISTS,
				__('Blacklisting Rules', $this->_textdomain),
				array($this, 'blacklists_settings_section_callback'),
				$this->_settings_key,
				self::TAB_BLACKLISTS
		);

		// Add Messages section
		$this->add_settings_section(
				self::SECTION_MESSAGES,
				__('Messages', $this->_textdomain),
				array($this, 'messages_settings_section_callback'),
				$this->_settings_key,
				self::TAB_MESSAGES
		);

		// Add Support section
		$this->add_settings_section(
				self::SECTION_SUPPORT,
				__('Support Information', $this->_textdomain),
				array($this, 'support_section_callback'),
				$this->_settings_key,
				self::TAB_SUPPORT
		);
	}

	/**
	 * Configures the plugin settings fields.
	 */
	protected function add_settings_fields() {
		// Blacklists
		// Load currently blacklisted email addresses
		$blacklisted_emails = $this->_settings_controller->get_blacklisted_emails();

		// Add "Blacklisted emails" field
		$this->render_text_field(self::SECTION_BLACKLISTS,
			Settings::FIELD_BLACKLISTED_EMAILS,
			__('Blacklisted email addresses', $this->_textdomain),
			__('Enter the email addresses that you would like to blacklist (one per line).', $this->_textdomain) . ' ' .
			__('You can enter regular expressions by wrapping it with slashes.', $this->_textdomain) . ' <br />' .
			'<span class="label">' . __('Example', $this->_textdomain) . '</span>: ' .
			'<code>/some_email.*@domain(x|y|z)\.com/</code>',
			'blacklist',
			array(
				'multiline' => true,
				'rows' => 10,
				'cols' => 35,
			)
		);

		// Add "Blacklisted IP addresses" field
		$this->render_text_field(self::SECTION_BLACKLISTS,
			Settings::FIELD_BLACKLISTED_IP_ADDRESSES,
			__('Blacklisted IP addresses', $this->_textdomain),
	    __('Enter the IP addresses that you would like to blacklist (one per line).', $this->_textdomain) .
			' ' .
			__('You can enter ranges, as follows:', $this->_textdomain) .
			' ' .
			'<ul class="description">' .
			'<li>' . __('CIDR', $this->_textdomain) . ': <code>123.123.123.0/24</code></li>' .
			'<li>' . __('Wildcard', $this->_textdomain) . ': <code>123.123.123.*</code></li>' .
			'<li>' . __('Range', $this->_textdomain) . ': <code>123.123.123.1-123.123.123.254</code></li>' .
			'</ul>',
			'blacklist',
			array(
				'multiline' => true,
				'rows' => 10,
				'cols' => 35,
			)
		);

		// Add "Blacklisted phone numbers" field
		$this->render_text_field(self::SECTION_BLACKLISTS,
			Settings::FIELD_BLACKLISTED_PHONE_NUMBERS,
			__('Blacklisted phone numbers', $this->_textdomain),
	    __('Enter the phone numbers that you would like to blacklist (one per line).', $this->_textdomain) .
			__('You can enter regular expressions by wrapping it with slashes.', $this->_textdomain) . ' <br />' .
			'<span class="label">' . __('Example', $this->_textdomain) . '</span>: ' .
			'<code>/012345(101|102|103)/</code>',
			'blacklist',
			array(
				'multiline' => true,
				'rows' => 10,
				'cols' => 35,
			)
		);

		// Add "Blacklisted customer names" field
		$this->render_text_field(self::SECTION_BLACKLISTS,
			Settings::FIELD_BLACKLISTED_CUSTOMER_NAMES,
			__('Blacklisted customer names', $this->_textdomain),
	    __('Enter the customer names that you would like to blacklist (one per line).', $this->_textdomain) .
			' ' .
	    __('You can separate the address parts with a double pipe, in the following order: ', $this->_textdomain) .
			'<br /><code>' .
			__('FIRST NAME||SURNAME', $this->_textdomain) .
			'</code><br />' .
			__('You can enter regular expressions by wrapping it with slashes.', $this->_textdomain) . ' <br />' .
			'<span class="label">' . __('Examples', $this->_textdomain) . '</span> ' .
			'<ul class="description">' .
			'<li><code>/John|Jonathan|Johnny/||Smith</code> ' .
			__('Blacklist any John, Jonathan or Johnny Smith.', $this->_textdomain) . '</li>' .
			'<li><code>/John|Jonathan|Johnny/||/Smith.*/</code> ' .
			__('Blacklist any John, Jonathan or Johnny, whose surname starts with Smith.', $this->_textdomain) . '</li>' .
			'<li><code>/John|Jonathan|Johnny/||/Smith|Doe/</code> ' .
			__('Blacklist any John, Jonathan or Johnny, whose surname is Smith or Doe.', $this->_textdomain) . '</li>' .
			'</ul>',
			'blacklist',
			array(
				'multiline' => true,
				'rows' => 10,
				'cols' => 35,
			)
		);

		// Add "Blacklisted addresses" field
		$this->render_text_field(self::SECTION_BLACKLISTS,
			Settings::FIELD_BLACKLISTED_ADDRESSES,
			__('Blacklisted addresses', $this->_textdomain),
	    __('Enter the addresses that you would like to blacklist (one per line).', $this->_textdomain) .
			' ' .
	    __('You can separate the address parts with a double pipe, in the following order: ', $this->_textdomain) .
			'<br /><code>' .
			__('ADDRESS 1||ADDRESS 2||CITY||COUNTY/PROVINCE/STATE CODE||COUNTRY||POSTCODE', $this->_textdomain) .
			'</code><br />' .
			__('You can enter regular expressions by wrapping it with slashes.', $this->_textdomain) . ' <br />' .
			'<span class="label">' . __('Examples', $this->_textdomain) . '</span> ' .
			'<ul class="description">' .
			'<li><code>/10[0-9] Windsor Road/</code> ' .
			__('Blacklist 101 to 109 Windsor Road anywhere in the world.', $this->_textdomain) . '</li>' .
			'<li><code>/10[0-9] Windsor Road/||/.*/||London</code> ' .
			__('Blacklist 101 to 109 Windsor Road in London. Notice how the "Address 2" element ' .
				 'has been entered as /.*/, to indicate that any "Address 2" should match the blacklist criteria.', $this->_textdomain) . '</li>' .
			'<li><code>/10[0-9] Windsor Road/||/Sussex.*/||London||GB</code></li> ' .
			__('Blacklist 101 to 109 Windsor Road in Sussex Borough, London, UK.', $this->_textdomain) .
			' <strong>' .
			__('Please make sure that you use ISO2 country codes for the COUNTRY element.', $this->_textdomain) .
			'</strong>' .
			'</li>' .
			'</ul>',
			'blacklist',
			array(
				'multiline' => true,
				'rows' => 10,
				'cols' => 35,
			)
		);

		// Messages
		// Add "Message when email is blacklisted" field
		$this->render_text_field(self::SECTION_MESSAGES,
			Settings::FIELD_BLACKLISTED_EMAIL_MESSAGE,
			__('Blacklisted email address message', $this->_textdomain),
			__('This message is displayed when the billing email address entered by a visitor ' .
				 'is blacklisted.', $this->_textdomain) . ' ' .
			sprintf(__('Use the <i>%s</i> placeholder to display the blocked email address ' .
								 'within the message.', $this->_textdomain),
							Definitions::PLACEHOLDER_EMAIL),
			'blacklist_message',
			array(
				'multiline' => true,
				'rows' => 5,
				'cols' => 45,
			)
		);

		// Add "Message when IP address is blacklisted" field
		$this->render_text_field(self::SECTION_MESSAGES,
			Settings::FIELD_BLACKLISTED_IP_MESSAGE,
			__('Blacklisted IP address message', $this->_textdomain),
			__("This message is displayed when customer's IP address is blacklisted.", $this->_textdomain) . ' ' .
			sprintf(__('Use the <i>%s</i> placeholder to display the blocked IP address ' .
								 'within the message.', $this->_textdomain),
							Definitions::PLACEHOLDER_IP_ADDR),
			'blacklist_message',
			array(
				'multiline' => true,
				'rows' => 5,
				'cols' => 45,
			)
		);

		// Add "Message when phne number is blacklisted" field
		$this->render_text_field(self::SECTION_MESSAGES,
			Settings::FIELD_BLACKLISTED_PHONE_NUMBER_MESSAGE,
			__('Blacklisted phone number message', $this->_textdomain),
			__("This message is displayed when customer's phone number is blacklisted.", $this->_textdomain) . ' ' .
			sprintf(__('Use the <i>%s</i> placeholder to display the blocked phone number ' .
								 'within the message.', $this->_textdomain),
							Definitions::PLACEHOLDER_PHONE_NUMBER),
			'blacklist_message',
			array(
				'multiline' => true,
				'rows' => 5,
				'cols' => 45,
			)
		);

		// Add "Message when customer's name is blacklisted" field
		$this->render_text_field(self::SECTION_MESSAGES,
			Settings::FIELD_BLACKLISTED_CUSTOMER_NAME_MESSAGE,
			__('Blacklisted customer name message', $this->_textdomain),
			__("This message is displayed when customer's name is blacklisted.", $this->_textdomain) . ' ' .
			sprintf(__('Use the <i>%s</i> placeholder to display the blocked name ' .
								 'within the message.', $this->_textdomain),
							Definitions::PLACEHOLDER_CUSTOMER_NAME),
			'blacklist_message',
			array(
				'multiline' => true,
				'rows' => 5,
				'cols' => 45,
			)
		);

		// Add "Message when customer's address is blacklisted" field
		$this->render_text_field(self::SECTION_MESSAGES,
			Settings::FIELD_BLACKLISTED_ADDRESS_MESSAGE,
			__('Blacklisted address message', $this->_textdomain),
			__("This message is displayed when customer's address is blacklisted.", $this->_textdomain) . ' ' .
			sprintf(__('Use the <i>%s</i> placeholder to display the blocked address ' .
								 'within the message.', $this->_textdomain),
							Definitions::PLACEHOLDER_ADDRESS),
			'blacklist_message',
			array(
				'multiline' => true,
				'rows' => 5,
				'cols' => 45,
			)
		);
	}

	/**
	 * Returns` the title for the menu item that will bring to the plugin's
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
		return __('In this page you can configure the settings for the Blacklister. ' .
							'By entering some blacklisting criteria, visitors matching it will not ' .
							'be able to place orders. This will help reducing the amount of bogus ' .
							'orders placed by rogue users, as well as the amount of chargebacks ' .
							'and refunds caused by them.' .
							$this->_textdomain);
	}

	/*** Settings sections callbacks ***/
	public function blacklists_settings_section_callback() {
		echo '<p>';
		echo __('In this section you can configure the blacklists that will prevent ' .
						'a visitor from placing an order.', $this->_textdomain);
		echo ' ';
		echo __('You can enter comments in the rules box by starting the line with a ' .
						'hash symbol.', $this->_textdomain) . ' ' .
				 '<strong>' . __('Example', $this->_textdomain) . '</strong>: ' .
				 '<code>' . __('# This is a comment', $this->_textdomain) . '</code>.';
		echo '</p>';
		// Premium feature removed
		?>
		<?php
			// { WordPress.org-Feature-Start }
		?>
		<div class="request_consultation">
			<h4 class="title"><?php
				echo __('Need help setting up your rules?', $this->_textdomain);
			?></h4>
			<p><?php
				echo sprintf(__('If you are using the free version of the Blacklister and need help to configure ' .
												'your rules, you can <a href="%s">find us on Codeable</a>.' , $this->_textdomain),
										 self::CODEABLE_URL);
				echo ' ' . __('For a small fee, we will review your requirements and prepare the rules that you need to protect your shop.', $this->_textdomain);
			?></p>
		</div>
		<?php
			// { WordPress.org-Feature-End }
		?>
		<?php
	}

	public function messages_settings_section_callback() {
		echo __('In this section you can configure the messages that will be presented ' .
						'to a visitor when he has been blocked by one of the blacklists.', $this->_textdomain);
	}

	public function support_section_callback() {
		?>
		<div class="support_information">
			<p><?php
				echo __('We designed this plugin to be robust and effective, ' .
								'as well as intuitive and easy to use. However, ' .
								'writing flexible blacklisting rules takes practice. At Aelia, ' .
								'we are ready to assist you configuring the Blacklister, to ' .
								'get the best out of it.',
								$this->_textdomain);
				echo ' ';
				echo __('If you wish to get in touch with us, please use one of the links below.',
								$this->_textdomain);
			?></p>

		<!-- Contact links -->
		<div id="contact_links">
			<span class="label"><?php
			 echo __('General feedback', $this->_textdomain);
			?></span>
			<p><?php
				echo sprintf(__('For feedback, suggestions, or enquiries, please use ' .
												'the <a href="%s">contact form on our website.</a>',
												$this->_textdomain),
										 self::CONTACT_URL);
			?></p>
			<span class="label"><?php
			 echo __('Support and consultation', $this->_textdomain);
			?></span>
			<ul class="support_terms">
				<li><?php
					echo sprintf(__('If you need assistance configuring your blacklisting rules, ' .
													'you can request a consultation <a href="%s">on Codeable</a>.',
													$this->_textdomain),
											 self::CODEABLE_URL);
				?></li>
				<li><?php
				echo sprintf(__('If you encounter an error, please feel free to report it ' .
												'by using <a href="%s">our contact form</a>. We will get ' .
												'back to you if we need more information to review the issue.', $this->_textdomain),
										 self::CONTACT_URL);
				?></li>
			</ul>
			<p><?php
				echo __('We will do our best to reply in a timely manner. Please note ' .
								'that this plugins is provided free of charge, ' .
								'and it\'s outside the scope of our standard support service.', $this->_textdomain);
				echo ' ';
				echo __('If you need urgent assistance, you can avail of our paid ' .
								'support service, which guarantees a reply within one ' .
								'working days (usually, just a couple of hours).', $this->_textdomain);
				echo ' ';
				echo __('Simply indicate in your request that you wish to avail of such ' .
								'service, and we will get back to you as soon as possible.', $this->_textdomain);
			?></p>
		</div>
		<?php
	}

	/*** Rendering methods ***/
}
