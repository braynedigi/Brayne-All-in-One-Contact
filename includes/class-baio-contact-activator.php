<?php

/**
 * Fired during plugin activation
 *
 * @link       https://braynedigital.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Baio_Contact
 * @subpackage Baio_Contact/includes
 * @author     Isaac Ameyaw
 */
class Baio_Contact_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		$role = get_role( 'administrator' );
		$role->add_cap( 'baio_contact' );
	}

}
