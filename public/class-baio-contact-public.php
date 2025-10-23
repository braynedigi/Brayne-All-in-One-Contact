<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://braynedigital.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/public
 * @author     Isaac Ameyaw
 */
class Baio_Contact_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct($plugin_name, $version) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Baio_Contact_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Baio_Contact_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style('animate.css', plugin_dir_url(dirname(__FILE__)) . 'vendor/animate/animate.min.css', array(), $this->version, 'all');
		wp_enqueue_style('fontawesome-free', plugin_dir_url(dirname(__FILE__)) . 'vendor/fontawesome-free/all.min.css', array(), $this->version, 'all');
		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/baio-contact-public.css', array(), $this->version, 'all');
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Baio_Contact_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Baio_Contact_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . '/js/baio-contact-public.min.js', array(), $this->version, false);
	}

	public function load_baio() {

		global $wp;

		$items = get_option($this->plugin_name . '-items');
		//Remove Below 3 Lines in v2.0
		if (!is_array($items)) {
			$items = json_decode($items);
		}
		if ($items == null) {
			$items = array();
		}
		$settings = get_option($this->plugin_name . '-settings');

		//Setting Default Values
		if (!is_array($settings)) {
			$settings = array();
		}

		$default_settings = new \stdClass;
		$default_settings->auto_popup = '0';
		$default_settings->orientation = 'v';
		$default_settings->border = false;
		$default_settings->border_radius = '10';
		$default_settings->border_color = '#EEEEEE';
		$default_settings->text_color = '#111111';
		$default_settings->scale = '1';
		$default_settings->background_color = '#FFFFFF';
		$default_settings->box_shadow = true;
		$default_settings->hide_text = false;
		$default_settings->position = 'br';
		$default_settings->offset_x = '20';
		$default_settings->offset_y = '20';
		$default_settings->button_icon = 'fas fa-comment-alt';
		$default_settings->button_color = '#3047EC';
		$default_settings->button_icon_color = '#FFFFFF';
		$default_settings->button_box_shadow = true;
		$default_settings->hide_not_available_agents = true;
		$default_settings->show_dot_status = true;
		$default_settings->rounded_avatar = true;
		$default_settings->disable_animation = false;
		$default_settings->single_item = false;
		$default_settings->prompt_memo = [];
		$default_settings->prompt_memo_start_delay = 1;
		$default_settings->prompt_memo_message_delay = 3;
		$default_settings->prompt_memo_disable_if_open = false;
		$default_settings->hide_baio_urls = '';
		$default_settings->show_baio_urls = '';
		$default_settings->disable_button_icons_animation = false;
		$default_settings->helptext = '';

		foreach ($default_settings as $key => $value) {
			if (!isset($settings[$key])) {
				$settings[$key] = $value;
			}
		}

		$hide_baio_urls = [];
		foreach (explode("\n", $settings['hide_baio_urls']) as $url) {
			$url = trim($url);
			$url = trim($url, '/');
			if ($url) {
				array_push($hide_baio_urls, $url);
			}
		}
		if (in_array(home_url($wp->request), $hide_baio_urls)) {
			return '';
		}

		$show_baio_urls = [];
		foreach (explode("\n", $settings['show_baio_urls']) as $url) {
			$url = trim($url);
			$url = trim($url, '/');
			if ($url) {
				array_push($show_baio_urls, $url);
			}
		}
		if (count($show_baio_urls) > 0) {
			if (!in_array(home_url($wp->request), $show_baio_urls)) {
				return '';
			}
		}

		$baio_contact_floating_classes = '';
		$baio_contact_prompt_memo_classes = '';
		if (esc_attr($settings['show_dot_status'])) {
			$baio_contact_floating_classes .= ' baio-contact-show-dot-status';
		}
		if (esc_attr($settings['orientation'] == 'h')) {
			$baio_contact_floating_classes .= ' baio-contact-inline';
		}
		if (esc_attr($settings['border'])) {
			$baio_contact_floating_classes .= ' baio-contact-bordered';
		}
		if (esc_attr($settings['box_shadow'])) {
			$baio_contact_floating_classes .= ' baio-contact-box-shadow';
			$baio_contact_prompt_memo_classes .= ' baio-contact-box-shadow';
		}
		if (esc_attr($settings['hide_not_available_agents'])) {
			$baio_contact_floating_classes .= ' baio-contact-hide-not-available-agent';
		}
		if (esc_attr($settings['hide_text'])) {
			$baio_contact_floating_classes .= ' baio-contact-no-text';
		}
		if (esc_attr($settings['rounded_avatar'])) {
			$baio_contact_floating_classes .= ' baio-contact-rounded-avatar';
		}

		$baio_contact_trigger_classes = '';
		if (esc_attr($settings['button_box_shadow'])) {
			$baio_contact_trigger_classes .= ' baio-contact-box-shadow';
		}

		$scale_css = '';
		if($settings['scale'] != '1') {
			$scale_css = ".baio-contact-floating, .baio-prompt-memo, .baio-contact-trigger { transform: scale(" . esc_attr($settings['scale']) . ") !important; transform-origin: center; }";
		}
		$baio_custom_css = $scale_css ."
		.baio-contact-parent .baio-contact-floating { border-color: " . esc_attr($settings['border_color']) . " }
		.baio-contact-parent .baio-contact-floating { color: " . esc_attr($settings['text_color']) . " }
		.baio-contact-parent .baio-contact-floating .baio-contact-block-title { color: " . esc_attr($settings['text_color']) . " }
		.baio-contact-parent .baio-contact-floating { background: " . esc_attr($settings['background_color']) . " }
		.baio-contact-parent .baio-contact-floating { border-radius: " . esc_attr($settings['border_radius']) . "px }
		.baio-contact-parent .baio-contact-floating { bottom: calc(80px + " . esc_attr($settings['offset_y']) . "px) }
		.baio-contact-parent .baio-contact-helpdesk { bottom: " . esc_attr($settings['offset_y']) . "px }
		.baio-contact-parent .baio-contact-helpdesk { right: calc(60px + " . esc_attr($settings['offset_y']) . "px) }
		.baio-contact-parent .baio-contact-trigger { bottom: " . esc_attr($settings['offset_y']) . "px }
		.baio-contact-parent .baio-contact-trigger { right: " . esc_attr($settings['offset_x']) . "px }
		.baio-contact-parent .baio-contact-trigger .baio-contact-trigger-front .icons .icons-bg::after { background: " . esc_attr($settings['background_color']) . " }
		.baio-contact-parent .baio-contact-trigger .baio-contact-trigger-front .icons .icons-bg::before { border-color: " . esc_attr($settings['button_color']) . " }
		.baio-contact-parent .baio-contact-trigger { background: " . esc_attr($settings['button_color']) . " }
		.baio-contact-parent .baio-contact-trigger .baio-contact-trigger-front { background: " . esc_attr($settings['button_color']) . " }
		.baio-contact-parent .baio-contact-trigger .baio-contact-trigger-back { background: " . esc_attr($settings['button_color']) . " }
		.baio-contact-parent .baio-contact-trigger i { color: " . esc_attr($settings['button_icon_color']) . " }
		.baio-contact-parent .baio-contact-trigger .baio-prompt-memo ul li { background: " . esc_attr($settings['background_color']) . " }
		.baio-contact-parent .baio-contact-trigger .baio-prompt-memo ul li { color: " . esc_attr($settings['text_color']) . " }
		";

		if (esc_attr($settings['position']) == 'bl') {
			$baio_custom_css .= '
			.baio-contact-parent { transform-origin: bottom left; }
			.baio-contact-parent .baio-contact-trigger { left: ' . esc_attr($settings['offset_x']) . 'px; }
			.baio-contact-parent .baio-contact-floating { left: calc(10px + ' . esc_attr($settings['offset_x']) . 'px); right: unset; }
			.baio-contact-parent .baio-contact-floating.baio-contact-no-text { left: 7px; right: unset; }
			.baio-contact-parent .baio-contact-trigger .baio-prompt-memo ul li { float: left; }
			.baio-contact-parent .baio-contact-trigger .baio-prompt-memo { left: 5px; }
			.baio-contact-parent .baio-contact-trigger .baio-prompt-memo ul { float: left; }
			';
		}
		if (count($items) > 0) {
			include_once('partials/baio-contact-public-display.php');
		}
	}
}
