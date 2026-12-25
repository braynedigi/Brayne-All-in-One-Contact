<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://braynesmartsolutions.com
 * @since             1.0.0
 * @package           Baio_Contact
 *
 * @wordpress-plugin
 * Plugin Name:       Brayne All in One Contact
 * Plugin URI:        https://braynesmartsolutions.com
 * Description:       The All-in-One Contact is a simple yet super useful plugin which allows you to add multiple contact options for your end users
 * Version:           3.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Tested up to:      6.8.1
 * Author:            Isaac Ameyaw
 * Author URI:        https://braynesmartsolutions.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       baio-contact
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('BAIO_CONTACT_VERSION', '3.2.0');

/**
 * Absolute path to the plugin directory.
 */
define('BAIO_CONTACT_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * URL to the plugin directory. Works regardless of the installed folder name.
 */
define('BAIO_CONTACT_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-baio-contact-activator.php
 */
function baio_contact_activate() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-baio-contact-activator.php';
	Baio_Contact_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-baio-contact-deactivator.php
 */
function baio_contact_deactivate() {
	require_once plugin_dir_path(__FILE__) . 'includes/class-baio-contact-deactivator.php';
	Baio_Contact_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'baio_contact_activate');
register_deactivation_hook(__FILE__, 'baio_contact_deactivate');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-baio-contact.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function baio_contact_run() {

	$plugin = new Baio_Contact();
	$plugin->run();
}
baio_contact_run();
