<?php

/**
 * Brayne All in One Contact Import/Export Page
 *
 * @link       https://braynesmartsolutions.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/admin/partials
 */

$settings = get_option($this->plugin_name . '-settings');
if (!is_array($settings)) {
    $settings = array();
}
$items = get_option($this->plugin_name . '-items');
if (is_string($items) && $items !== '') {
    $items = json_decode($items);
}
if (is_object($items)) {
    $items = array_values((array) $items);
}
if ($items == null || !is_array($items)) {
    $items = array();
}
?>

<div class="baio-contact baio-contact-body">
    <div class="baio-contact-section">
        <div class="baio-contact-section-title">
            <h2><?php _e('Import or Export') ?></h2>
            <p class="baio-h-italic-text baio-h-dim-text"><?php _e('You can use this section to import or export your BAIO Contact Data') ?></p>
        </div>
        <div class="baio-contact-fields">
            <form method="post" enctype="multipart/form-data">
                <?php wp_nonce_field('baio-contact-import') ?>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="import"><?php _e('Import JSON File') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="file" name="file" id="import">
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text mb-3"><?php _e('PROCEED WITH CAUTION! This action will ERASE all the current data.') ?></p>
                        <?php
                        submit_button(esc_html__('Import Data', $this->plugin_name), 'primary', 'import_data', TRUE);
                        ?>
                    </div>
                </div>
            </form>
            <form>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label><?php _e('Export as JSON File') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="checkbox" id="export_items" name="export" value="items">
                        <label class="form-check-label" for="export_items"><?php _e('Items') ?></label>
                        <br>
                        <input type="checkbox" id="export_settings" name="export" value="settings">
                        <label class="form-check-label" for="export_settings"><?php _e('Settings') ?></label>
                        <br>
                        <button type="button" name="export" id="export" class="button button-primary btn-sm mt-3"><?php _e('Export Data') ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<span id="data_items" class="d-none"><?php echo esc_html(wp_json_encode($items)); ?></span>
<span id="data_settings" class="d-none"><?php echo esc_html(wp_json_encode($settings)); ?></span>