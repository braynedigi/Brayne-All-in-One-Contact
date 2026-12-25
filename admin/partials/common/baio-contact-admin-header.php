<?php

/**
 * Brayne All in One Contact Common Header Section
 *
 * @link       https://braynesmartsolutions.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/admin/partials
 */
?>

<div class="baio-contact baio-contact-header">
    <div class="baio-contact-logo">
        <img src="<?php echo esc_url($this->plugin_admin_dir() . 'images/logo.svg'); ?>" alt="<?php echo esc_attr__('BAIO Contact Logo', 'baio-contact'); ?>">
    </div>
    <div class="baio-contact-menu">
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . $this->plugin_name)); ?>" class="baio-contact-menu-item"><?php esc_html_e('Items', 'baio-contact'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . $this->plugin_name . '-settings')); ?>" class="baio-contact-menu-item"><?php esc_html_e('Settings', 'baio-contact'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . $this->plugin_name . '-import-export')); ?>" class="baio-contact-menu-item"><?php esc_html_e('Import / Export', 'baio-contact'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=' . $this->plugin_name . '-instructions')); ?>" class="baio-contact-menu-item"><?php esc_html_e('Instructions', 'baio-contact'); ?></a>
    </div>	
</div>