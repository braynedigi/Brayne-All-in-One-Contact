<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://braynesmartsolutions.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/admin
 * @author     Isaac Ameyaw
 */
class Baio_Contact_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		$screen = get_current_screen();
		if ($screen && strpos($screen->id, $this->plugin_name) !== false) {
			wp_enqueue_style('wp-color-picker');
			wp_enqueue_style('bootstrap', $this->plugin_url() . 'vendor/bootstrap/bootstrap.min.css', array(), $this->version, 'all');
			wp_enqueue_style('bootstrap-iconpicker', $this->plugin_url() . 'vendor/bootstrap-iconpicker/bootstrap-iconpicker.min.css', array(), $this->version, 'all');
			wp_enqueue_style('fontawesome-free', $this->plugin_url() . 'vendor/fontawesome-free/all.min.css', array(), $this->version, 'all');
			wp_enqueue_style('hover', $this->plugin_url() . 'vendor/hover/hover.min.css', array(), $this->version, 'all');
			wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/baio-contact-admin.css', array(), $this->version, 'all');
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		$screen = get_current_screen();
		if ($screen && strpos($screen->id, $this->plugin_name) !== false) {
			wp_enqueue_media();
			wp_enqueue_script('wp-color-picker');
			wp_enqueue_script('bootstrap-bundle', $this->plugin_url() . 'vendor/bootstrap/bootstrap.bundle.min.js#defer', array('jquery'), $this->version, false);
			wp_enqueue_script('bootstrap-iconpicker-bundle', $this->plugin_url() . 'vendor/bootstrap-iconpicker/bootstrap-iconpicker.bundle.min.js#defer', array('jquery'), $this->version, false);
			wp_enqueue_script('sweetalert2', $this->plugin_url() . 'vendor/sweetalert2/sweetalert2.all.min.js', array('jquery'), $this->version, false);
			wp_enqueue_script('jquery-ui', $this->plugin_url() . 'vendor/jquery-ui/jquery-ui-1.12.1.min.js', array('jquery'), $this->version, false);
			wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/baio-contact-admin.min.js', array(), $this->version, false);
			wp_localize_script($this->plugin_name, 'ajax_object', array(
				'ajax_url' => admin_url('admin-ajax.php'),
				'nonce'    => wp_create_nonce('save_baio_contact_items'),
			));
			wp_enqueue_script($this->plugin_name . '-jquery', plugin_dir_url(__FILE__) . 'js/baio-contact-admin-jquery.min.js', array('jquery'), $this->version, false);
		}
	}

	/**
	 * Add the BAIO Contact Pages
	 *
	 * @since	1.0.0
	 */
	public function add_plugin_admin_menu() {
		add_menu_page('BAIO Contact', 'BAIO Contact', 'baio_contact', $this->plugin_name, array($this, 'display_baio_contact_items_page'), 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGZpbGw9IiM5ZWEzYTgiIHdpZHRoPSI2NCIgaGVpZ2h0PSI2NCIgdmlld0JveD0iMCAwIDI1IDI1Ij48cGF0aCBkPSJNMTcuMDE2IDE3LjAxNnYtMS41cTAtMS4xMjUtMS43MTEtMS44Mjh0LTMuMzA1LTAuNzAzLTMuMzA1IDAuNzAzLTEuNzExIDEuODI4djEuNWgxMC4wMzF6TTEyIDYuNzVxLTAuOTM4IDAtMS41OTQgMC42NTZ0LTAuNjU2IDEuNTk0IDAuNjU2IDEuNTk0IDEuNTk0IDAuNjU2IDEuNTk0LTAuNjU2IDAuNjU2LTEuNTk0LTAuNjU2LTEuNTk0LTEuNTk0LTAuNjU2ek0yMC4wMTYgMy45ODRxMC43OTcgMCAxLjM4MyAwLjYwOXQwLjU4NiAxLjQwNnYxMnEwIDAuNzk3LTAuNTg2IDEuNDA2dC0xLjM4MyAwLjYwOWgtMTYuMDMxcS0wLjc5NyAwLTEuMzgzLTAuNjA5dC0wLjU4Ni0xLjQwNnYtMTJxMC0wLjc5NyAwLjU4Ni0xLjQwNnQxLjM4My0wLjYwOWgxNi4wMzF6TTMuOTg0IDI0di0yLjAxNmgxNi4wMzF2Mi4wMTZoLTE2LjAzMXpNMjAuMDE2IDB2Mi4wMTZoLTE2LjAzMXYtMi4wMTZoMTYuMDMxeiI+PC9wYXRoPjwvc3ZnPg==');
		add_submenu_page($this->plugin_name, 'Items', 'Items', 'baio_contact', $this->plugin_name, array($this, 'display_baio_contact_items_page'));
		add_submenu_page($this->plugin_name, 'Settings', 'Settings', 'baio_contact', $this->plugin_name . '-settings', array($this, 'display_baio_contact_settings_page'));
		add_submenu_page($this->plugin_name, 'Import / Export', 'Import / Export', 'baio_contact', $this->plugin_name . '-import-export', array($this, 'display_baio_contact_import_export_page'));
		add_submenu_page($this->plugin_name, 'Instructions', 'Instructions', 'baio_contact', $this->plugin_name . '-instructions', array($this, 'display_baio_contact_instructions_page'));
	}

	/**
	 * Render the Instructions Page
	 *
	 * @since	1.0.0
	 */
	public function display_baio_contact_instructions_page() {
		include_once('partials/baio-contact-admin-instructions.php');
	}

	/**
	 * Render the Import Export Page
	 *
	 * @since	1.1.0
	 */
	public function display_baio_contact_import_export_page() {
		include_once('partials/baio-contact-admin-import-export.php');
	}

	/**
	 * Importing the File
	 *
	 * @since	1.1.0
	 */
	public function import_baio_contact_data() {
		if (!isset($_POST['import_data'])) {
			return;
		}

		if (!current_user_can('baio_contact')) {
			return;
		}

		check_admin_referer('baio-contact-import');

		$file = isset($_FILES['file']['tmp_name']) ? $_FILES['file']['tmp_name'] : '';
		if (empty($file) || !is_uploaded_file($file)) {
			add_action('admin_notices', function () {
				echo $this->show_admin_notice('error', __('Please choose a file to import', 'baio-contact'));
			});
			return;
		}

		$raw = file_get_contents($file);
		$data = json_decode($raw);
		if (!is_object($data) && !is_array($data)) {
			add_action('admin_notices', function () {
				echo $this->show_admin_notice('error', __('The selected file is not valid JSON.', 'baio-contact'));
			});
			return;
		}

		if (isset($data->items)) {
			update_option($this->plugin_name . '-items', $this->sanitize_baio_contact_items($data->items));
		}
		if (isset($data->settings)) {
			$settings_input = is_object($data->settings) ? (array) $data->settings : $data->settings;
			if (is_array($settings_input)) {
				update_option($this->plugin_name . '-settings', $this->sanitize_baio_contact_settings_array($settings_input));
			}
		}
		add_action('admin_notices', function () {
			echo $this->show_admin_notice('success', __('Successfully Imported!', 'baio-contact'));
		});
	}

	/**
	 * Show Success Message
	 *
	 * @since	1.1.0
	 */
	public function show_admin_notice($type = 'success', $message = '') {
		$type = sanitize_html_class($type);
		?>
		<div id="setting-error-settings_updated" class="notice notice-<?php echo esc_attr($type); ?> is-dismissible">
			<p><?php echo esc_html($message); ?></p>
		</div>
		<?php
	}

	/**
	 * Render the Items Page for BAIO Contact
	 *
	 * @since	1.0.0
	 */
	public function display_baio_contact_items_page() {
		$is_subscriber = true;
		if (current_user_can('upload_files')) {
			$is_subscriber = false;
		}
		include_once('partials/baio-contact-admin-items.php');
	}

	/**
	 * Saving Items Data
	 *
	 * @since	1.0.0
	 */
	public function save_baio_contact_items() {
		if (!check_ajax_referer('save_baio_contact_items', 'nonce', false)) {
			wp_send_json_error(array('message' => 'Invalid nonce'), 403);
		}

		if (!current_user_can('baio_contact')) {
			wp_send_json_error(array('message' => 'Forbidden'), 403);
		}

		$raw = isset($_POST['data']) ? wp_unslash($_POST['data']) : '';
		$data = json_decode($raw);

		if (!is_array($data) && !is_object($data)) {
			wp_send_json_error(array('message' => 'Invalid data'), 400);
		}

		update_option($this->plugin_name . '-items', $this->sanitize_baio_contact_items($data));
		wp_send_json_success();
	}

	/**
	 * Render the Settings Page for BAIO Contact
	 *
	 * @since	1.0.0
	 */
	public function display_baio_contact_settings_page() {
		include_once('partials/baio-contact-admin-settings.php');
	}

	/**
	 * Register settings with the WordPress Settings API.
	 *
	 * Settings are registered on every admin_init so options.php can save them.
	 * The form uses settings_fields() for nonce handling. A second custom nonce
	 * is not used, which avoids a conflict with the Settings API nonce field.
	 *
	 * @since	1.0.0
	 */
	public function save_baio_contact_settings() {
		register_setting(
			$this->plugin_name,
			$this->plugin_name . '-settings',
			array(
				'sanitize_callback' => array($this, 'validate_baio_contact_settings'),
				'default'           => array(),
			)
		);
	}

	/**
	 * Allow users with the plugin capability to save settings.
	 *
	 * @since 3.2.0
	 * @return string
	 */
	public function settings_capability() {
		return 'baio_contact';
	}

	/**
	 * Validating Settings Data
	 *
	 * The settings form posts individual fields rather than a nested option
	 * array, so this callback reads from the request when needed.
	 *
	 * @since	1.0.0
	 * @param	mixed $input Settings API input. Unused because fields are not nested.
	 * @return	array
	 */
	public function validate_baio_contact_settings($input = null) {
		if (!current_user_can('baio_contact')) {
			$existing = get_option($this->plugin_name . '-settings');
			return is_array($existing) ? $existing : array();
		}

		$posted = wp_unslash($_POST);
		if (!is_array($posted)) {
			$posted = array();
		}

		return $this->sanitize_baio_contact_settings_array($posted);
	}

	/**
	 * Sanitize a settings array from form POST data or imported JSON.
	 *
	 * @since 3.2.0
	 * @param array $input Raw settings values.
	 * @return array
	 */
	public function sanitize_baio_contact_settings_array($input) {
		if (!is_array($input)) {
			$input = array();
		}

		$bool_options = array('prompt_memo_disable_if_open', 'border', 'hide_text', 'button_box_shadow', 'box_shadow', 'hide_not_available_agents', 'show_dot_status', 'rounded_avatar', 'disable_animation', 'single_item', 'clear_at_uninstall', 'disable_button_icons_animation');
		$text_options = array('helptext', 'button_icon');
		$color_options = array('button_icon_color', 'button_color', 'text_color', 'border_color', 'background_color');
		$int_options = array('prompt_memo_start_delay', 'prompt_memo_message_delay', 'auto_popup', 'border_radius', 'offset_x', 'offset_y');
		$textarea_options = array('hide_baio_urls', 'show_baio_urls');
		$data = array();

		foreach ($bool_options as $bool_option) {
			$data[$bool_option] = !empty($input[$bool_option]) ? 1 : 0;
		}

		foreach ($text_options as $option) {
			$data[$option] = isset($input[$option]) ? sanitize_text_field($input[$option]) : '';
		}

		foreach ($color_options as $option) {
			$value = isset($input[$option]) ? sanitize_text_field($input[$option]) : '';
			$hex = sanitize_hex_color($value);
			$data[$option] = $hex ? $hex : $value;
		}

		foreach ($int_options as $option) {
			$data[$option] = isset($input[$option]) ? (string) absint($input[$option]) : '0';
		}

		$orientation = isset($input['orientation']) ? sanitize_text_field($input['orientation']) : 'v';
		$data['orientation'] = in_array($orientation, array('v', 'h'), true) ? $orientation : 'v';

		$position = isset($input['position']) ? sanitize_text_field($input['position']) : 'br';
		$data['position'] = in_array($position, array('bl', 'br'), true) ? $position : 'br';

		$scale = isset($input['scale']) ? (float) $input['scale'] : 1;
		if ($scale < 0.10) {
			$scale = 0.10;
		}
		if ($scale > 2.00) {
			$scale = 2.00;
		}
		$data['scale'] = (string) $scale;

		foreach ($textarea_options as $option) {
			$data[$option] = isset($input[$option]) ? sanitize_textarea_field($input[$option]) : '';
		}

		$prompt_memo = array();
		if (isset($input['prompt_memo']) && is_array($input['prompt_memo'])) {
			foreach ($input['prompt_memo'] as $memo) {
				$memo = sanitize_text_field($memo);
				if ($memo !== '') {
					$prompt_memo[] = $memo;
				}
			}
		}
		$data['prompt_memo'] = $prompt_memo;

		return $data;
	}

	/**
	 * Sanitize contact items from AJAX or import payloads.
	 *
	 * @since 3.2.0
	 * @param mixed $items Raw items payload.
	 * @return array
	 */
	public function sanitize_baio_contact_items($items) {
		if (is_object($items)) {
			$items = array_values((array) $items);
		}
		if (!is_array($items)) {
			return array();
		}

		$clean = array();
		foreach ($items as $item) {
			if (is_array($item)) {
				$item = (object) $item;
			}
			if (!is_object($item)) {
				continue;
			}

			$sanitized = new \stdClass();
			$sanitized->title = isset($item->title) ? sanitize_text_field($item->title) : '';
			$sanitized->icon = isset($item->icon) ? sanitize_text_field($item->icon) : 'fas fa-stop';
			$sanitized->color = isset($item->color) ? sanitize_text_field($item->color) : '';

			if (isset($item->agents)) {
				$sanitized->url = isset($item->url) ? sanitize_text_field($item->url) : '';
				$sanitized->agents = $this->sanitize_baio_contact_agents($item->agents);
			} elseif (isset($item->form)) {
				$sanitized->form = sanitize_text_field($item->form);
			} elseif (isset($item->shortcode)) {
				$sanitized->shortcode = sanitize_text_field($item->shortcode);
			} elseif (isset($item->integration)) {
				$sanitized->integration = $this->sanitize_baio_contact_integration($item->integration);
			} else {
				continue;
			}

			$clean[] = $sanitized;
		}

		return $clean;
	}

	/**
	 * Sanitize agent records attached to a contact item.
	 *
	 * @since 3.2.0
	 * @param mixed $agents Raw agents payload.
	 * @return array
	 */
	private function sanitize_baio_contact_agents($agents) {
		if (is_object($agents)) {
			$agents = array_values((array) $agents);
		}
		if (!is_array($agents)) {
			return array();
		}

		$clean = array();
		foreach ($agents as $agent) {
			if (is_array($agent)) {
				$agent = (object) $agent;
			}
			if (!is_object($agent)) {
				continue;
			}

			$sanitized = new \stdClass();
			$sanitized->name = isset($agent->name) ? sanitize_text_field($agent->name) : '';
			$sanitized->avatar = isset($agent->avatar) ? esc_url_raw($agent->avatar) : '';
			$sanitized->avatar_id = isset($agent->avatar_id) ? sanitize_text_field($agent->avatar_id) : '';
			$sanitized->url = isset($agent->url) ? sanitize_text_field($agent->url) : '';

			$availability = isset($agent->availability) ? $agent->availability : null;
			if (is_array($availability)) {
				$availability = (object) $availability;
			}
			$sanitized_availability = new \stdClass();
			$days = array();
			if (is_object($availability) && isset($availability->days)) {
				$raw_days = is_array($availability->days) ? $availability->days : (array) $availability->days;
				$allowed_days = array('mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun');
				foreach ($raw_days as $day) {
					$day = sanitize_key($day);
					if (in_array($day, $allowed_days, true)) {
						$days[] = $day;
					}
				}
			}
			$sanitized_availability->days = $days;
			$sanitized_availability->start = (is_object($availability) && isset($availability->start)) ? sanitize_text_field($availability->start) : '';
			$sanitized_availability->end = (is_object($availability) && isset($availability->end)) ? sanitize_text_field($availability->end) : '';
			$sanitized_availability->timezone = (is_object($availability) && isset($availability->timezone)) ? sanitize_text_field($availability->timezone) : '';
			$sanitized->availability = $sanitized_availability;

			$clean[] = $sanitized;
		}

		return $clean;
	}

	/**
	 * Sanitize a live chat integration payload.
	 *
	 * @since 3.2.0
	 * @param mixed $integration Raw integration payload.
	 * @return object
	 */
	private function sanitize_baio_contact_integration($integration) {
		if (is_array($integration)) {
			$integration = (object) $integration;
		}
		if (!is_object($integration)) {
			$integration = new \stdClass();
		}

		$allowed_types = array('messenger', 'tawk', 'zendesk', 'crisp', 'tidio', 'jivochat', 'paldesk', 'board');
		$type = isset($integration->type) ? sanitize_key($integration->type) : '';
		if (!in_array($type, $allowed_types, true)) {
			$type = '';
		}

		$sanitized = new \stdClass();
		$sanitized->type = $type;

		if ($type === 'messenger') {
			$sanitized->page_id = isset($integration->page_id) ? sanitize_text_field($integration->page_id) : '';
		} elseif ($type === 'board') {
			$sanitized->embed_code = isset($integration->embed_code) ? sanitize_text_field($integration->embed_code) : '';
		} else {
			$sanitized->widget_id = isset($integration->widget_id) ? sanitize_text_field($integration->widget_id) : '';
		}

		return $sanitized;
	}

	/**
	 * Check if current page is a BAIO Contact Plugin Page
	 *
	 * @since	1.0.0
	 */
	public function is_plugin_page() {
		$current_page_slug = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
		if (strpos($current_page_slug, 'baio-contact') !== false) {
			return true;
		}
		return false;
	}

	/**
	 * Get Admin Plugin directory
	 *
	 * @since	1.0.0
	 */
	public function plugin_admin_dir() {
		return plugin_dir_url(__FILE__);
	}

	/**
	 * Plugin root URL, independent of the installed folder name.
	 *
	 * @since 3.2.0
	 * @return string
	 */
	public function plugin_url() {
		if (defined('BAIO_CONTACT_PLUGIN_URL')) {
			return BAIO_CONTACT_PLUGIN_URL;
		}
		return plugin_dir_url(dirname(__FILE__));
	}

	/**
	 * Adding Plugin Header
	 *
	 * @since	1.0.0
	 */
	public function add_plugin_header() {
		if ($this->is_plugin_page()) {
			include_once('partials/common/baio-contact-admin-header.php');
		}
	}

	/**
	 * Changing the Footer Text for Plugin Pages
	 *
	 * @since	1.0.0
	 */

	public function change_plugin_footer() {
		$text = '';
		if ($this->is_plugin_page()) {
			$text = sprintf(
				wp_kses(
					__('<span class="baio-contact">Thank you for using <strong>Brayne All in One Contact</strong> by Brayne Smart Solutions Corp.</span>', $this->plugin_name),
					array(
						'strong' => array(),
						'span' => array(
							'class' => array(),
						),
					)
				)
			);
		}
		return $text;
	}

	/**
	 * Adding DEFER to script
	 *
	 * @since	1.0.0
	 */
	public function add_defer($link) {
		if (strpos($link, '#defer') === false) {
			return $link;
		}
		return str_replace('#defer', '', $link) . '\' defer=\'true';
	}
}
