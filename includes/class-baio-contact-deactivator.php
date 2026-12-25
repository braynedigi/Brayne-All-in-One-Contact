<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://braynesmartsolutions.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Baio_Contact
 * @subpackage Baio_Contact/includes
 * @author     Isaac Ameyaw
 */
class Baio_Contact_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		$role = get_role( 'administrator' );
		if ( $role ) {
			$role->remove_cap( 'baio_contact' );
		}
	}

}
