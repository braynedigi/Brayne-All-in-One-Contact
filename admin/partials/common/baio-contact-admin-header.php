<?php

/**
 * Brayne All in One Contact Common Header Section
 *
 * @link       https://braynedigital.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/admin/partials
 */
?>

<div class="baio-contact baio-contact-header">
    <div class="baio-contact-logo">
        <img src="<?php echo $this->plugin_admin_dir() . 'images/logo.svg' ?>" alt="BAIO Contact Logo">	
    </div>
    <div class="baio-contact-menu">
        <a href="<?php echo admin_url( 'admin.php?page=' . $this->plugin_name ) ?>" class="baio-contact-menu-item"><?php _e('Items') ?></a>
        <a href="<?php echo admin_url( 'admin.php?page=' . $this->plugin_name . '-settings' ) ?>" class="baio-contact-menu-item"><?php _e('Settings') ?></a>
        <a href="<?php echo admin_url( 'admin.php?page=' . $this->plugin_name . '-import-export' ) ?>" class="baio-contact-menu-item"><?php _e('Import / Export') ?></a>
        <a href="<?php echo admin_url( 'admin.php?page=' . $this->plugin_name . '-instructions' ) ?>" class="baio-contact-menu-item"><?php _e('Instructions') ?></a>
    </div>	
</div>