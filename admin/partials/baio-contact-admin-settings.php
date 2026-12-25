<?php

/**
 * Brayne All in One Contact Settings Page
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
$default_settings->button_icon_color = '#FFFFFF';
$default_settings->button_color = '#3047EC';
$default_settings->button_box_shadow = true;
$default_settings->hide_not_available_agents = true;
$default_settings->show_dot_status = true;
$default_settings->rounded_avatar = true;
$default_settings->disable_animation = false;
$default_settings->single_item = false;
$default_settings->clear_at_uninstall = false;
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
?>
<?php settings_errors(); ?>
<div class="baio-contact baio-contact-body">
    <div class="baio-contact-section">
        <div class="baio-contact-section-title">
            <h2><?php _e('Appearance') ?></h2>
            <p class="baio-h-italic-text baio-h-dim-text"><?php _e('You can tweak the settings here to change the look and feel of BAIO Contact.') ?></p>
        </div>
        <div class="baio-contact-fields">
            <form action="options.php" method="post">
                <?php
                // Settings API nonce only. A second custom nonce would collide with
                // the _wpnonce field that settings_fields() prints.
                settings_fields($this->plugin_name);
                ?>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="helptext" class="mb-0"><?php _e('Helptext') ?></label>
                        <br><span class="badge badge-primary"><?php _e('New') ?></span>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="text" name="helptext" id="helptext" value="<?php esc_attr_e($settings['helptext']) ?>" placeholder="eg. We're available 24x7" />
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text">
                            <?php _e('Helptext is shown next to the trigger either for catching user attention or helping user to connect.') ?>
                        </p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="orientation"><?php _e('Orientation') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <select name="orientation" id="orientation">
                            <option value="v" <?php esc_attr_e(($settings['orientation'] == 'v') ? 'selected' : '') ?>><?php _e('Vertical') ?></option>
                            <option value="h" <?php esc_attr_e(($settings['orientation'] == 'h') ? 'selected' : '') ?>><?php _e('Horizontal') ?></option>
                        </select>
                        <br>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="disable_animation" name="disable_animation" value="1" <?php esc_attr_e(($settings['disable_animation']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="disable_animation"><?php _e('Disable Animation') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="text_color"><?php _e('Auto Popup') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="input-group mb-2">
                            <input type="number" name="auto_popup" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['auto_popup']) ?>" id="border_radius_value">
                            <div class="input-group-append">
                                <div class="input-group-text"><?php _e('seconds') ?></div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('You can enable the auto-popup of List of all Contact Options after X seconds. Keep it 0 to disable it.') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="scale"><?php _e('Scale') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="form-row align-items-center">
                            <div class="col-auto">
                                <input type="range" class="custom-range" min="0.10" max="2.00" step="0.01" value="<?php esc_attr_e($settings['scale']) ?>" id="scale">
                            </div>
                            <div class="col-auto">
                                <div class="input-group mb-2">
                                    <input type="number" name="scale" class="baio-h-number-hide-arrows" min="0.10" max="2.00" step="0.01" value="<?php esc_attr_e($settings['scale']) ?>" id="scale_value">
                                    <div class="input-group-append">
                                        <div class="input-group-text"><?php _e('x') ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('Increase or decrease overall size of your BAIO Contact Widget.') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="text_color"><?php _e('Text Color') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="text" class="color-picker" name="text_color" id="text_color" value="<?php esc_attr_e($settings['text_color']) ?>">
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('This is the text color shown in contact widget') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="background_color"><?php _e('Background Color') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="text" class="color-picker" name="background_color" id="background_color" value="<?php esc_attr_e($settings['background_color']) ?>">
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('This is the background color where all the items and agents are shown') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="box_shadow" name="box_shadow" value="1" <?php esc_attr_e(($settings['box_shadow']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="box_shadow"><?php _e('Show Box Shadow') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="border"><?php _e('Border') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="border" name="border" value="1" <?php esc_attr_e(($settings['border']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="border"><?php _e('Show Border') ?></label>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('Adds a border to items and BAIO Contact') ?></p>
                        <div class="baio-h-divider"></div>
                        <label class="d-block" for="border_color"><?php _e('Border Color') ?></label>
                        <input type="text" class="form-control color-picker" name="border_color" id="border_color" value="<?php esc_attr_e($settings['border_color']) ?>">
                        <div class="baio-h-divider"></div>
                        <div class="form-group">
                            <label for="border_radius"><?php _e('Border Radius') ?></label>
                            <div class="form-row align-items-center">
                                <div class="col-auto">
                                    <input type="range" class="custom-range" min="0" max="30" step="1" value="<?php esc_attr_e($settings['border_radius']) ?>" id="border_radius">
                                </div>
                                <div class="col-auto">
                                    <div class="input-group mb-2">
                                        <input type="number" name="border_radius" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['border_radius']) ?>" id="border_radius_value">
                                        <div class="input-group-append">
                                            <div class="input-group-text"><?php _e('px') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="hide_text"><?php _e('Title and Name') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="hide_text" name="hide_text" value="1" <?php esc_attr_e(($settings['hide_text']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="hide_text"><?php _e('Hide Text') ?></label>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('If enabled both Item Title and Agent Name will be hidden') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="position"><?php _e('Position') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <select name="position" id="position">
                            <option value="bl" <?php esc_attr_e(($settings['position'] == 'bl') ? 'selected' : '') ?>><?php _e('Bottom Left') ?></option>
                            <option value="br" <?php esc_attr_e(($settings['position'] == 'br') ? 'selected' : '') ?>><?php _e('Bottom Right') ?></option>
                        </select>
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('You can change the position of the BAIO Contact button') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="position"><?php _e('Offset') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="form-group">
                            <label for="border_radius"><?php _e('X Axis') ?></label>
                            <div class="form-row align-items-center">
                                <div class="col-auto">
                                    <input type="range" class="custom-range" min="0" max="500" step="1" value="<?php esc_attr_e($settings['offset_x']) ?>" id="offset_x">
                                </div>
                                <div class="col-auto">
                                    <div class="input-group mb-2">
                                        <input type="number" name="offset_x" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['offset_x']) ?>" id="offset_x_value">
                                        <div class="input-group-append">
                                            <div class="input-group-text"><?php _e('px') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('Offset on X Axis is for spacing on left/right side of the BAIO Widget depending upon your selected position.') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="form-group">
                            <label for="border_radius"><?php _e('Y Axis') ?></label>
                            <div class="form-row align-items-center">
                                <div class="col-auto">
                                    <input type="range" class="custom-range" min="0" max="500" step="1" value="<?php esc_attr_e($settings['offset_y']) ?>" id="offset_y">
                                </div>
                                <div class="col-auto">
                                    <div class="input-group mb-2">
                                        <input type="number" name="offset_y" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['offset_y']) ?>" id="offset_y_value">
                                        <div class="input-group-append">
                                            <div class="input-group-text"><?php _e('px') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('Offset on Y Axis is for spacing on bottom side of the BAIO Widget.') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label class="mb-0"><?php _e('Prompt Memo') ?></label>
                    </div>
                    <div class="baio-contact-field-input" id="prompt_memo">
                        <div class="add_here">
                            <?php foreach ($settings['prompt_memo'] as $i => $memo) { ?>
                                <div id="prompt_memo_<?php esc_attr_e($i) ?>" class="input-group mb-2">
                                    <input class="mb-1" type="text" name="prompt_memo[]" value="<?php esc_attr_e($memo) ?>" placeholder="Enter your Message">
                                    <div class="input-group-append">
                                        <button onclick="this.parentElement.parentElement.after(this.parentElement.parentElement.previousElementSibling)" type="button" class="mb-1 btn btn-success prompt_memo_up"><i class="fas fa-arrow-circle-up"></i></button>
                                        <button onclick="this.parentElement.parentElement.before(this.parentElement.parentElement.nextElementSibling)" type="button" class="mb-1 btn btn-success prompt_memo_down"><i class="fas fa-arrow-circle-down"></i></button>
                                        <button onclick="this.parentElement.parentElement.remove()" type="button" class="mb-1 btn btn-danger"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <button type="button" class="add btn btn-primary btn-sm"><?php _e('Add') ?></button>
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('You can add Prompt Messages that will be shown to your site visitor just like someone is typing') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="form-group">
                            <label for="prompt_memo_start_delay"><?php _e('Start Delay') ?></label>
                            <div class="form-row align-items-center">
                                <div class="col-auto">
                                    <input type="range" class="custom-range" min="0" max="30" step="1" value="<?php esc_attr_e($settings['prompt_memo_start_delay']) ?>" id="prompt_memo_start_delay">
                                </div>
                                <div class="col-auto">
                                    <div class="input-group mb-2">
                                        <input type="number" name="prompt_memo_start_delay" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['prompt_memo_start_delay']) ?>" id="prompt_memo_start_delay_value">
                                        <div class="input-group-append">
                                            <div class="input-group-text"><?php _e('seconds') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('You can add a start delay where the prompt memo will start showing after X seconds') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="form-group">
                            <label for="prompt_memo_message_delay"><?php _e('Message Delay') ?></label>
                            <div class="form-row align-items-center">
                                <div class="col-auto">
                                    <input type="range" class="custom-range" min="2" max="30" step="1" value="<?php esc_attr_e($settings['prompt_memo_message_delay']) ?>" id="prompt_memo_message_delay">
                                </div>
                                <div class="col-auto">
                                    <div class="input-group mb-2">
                                        <input type="number" name="prompt_memo_message_delay" class="baio-h-number-hide-arrows" value="<?php esc_attr_e($settings['prompt_memo_message_delay']) ?>" id="prompt_memo_message_delay_value">
                                        <div class="input-group-append">
                                            <div class="input-group-text"><?php _e('seconds') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('This will be the duration between the multiple messages') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="prompt_memo_disable_if_open" name="prompt_memo_disable_if_open" value="1" <?php esc_attr_e(($settings['prompt_memo_disable_if_open']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="prompt_memo_disable_if_open"><?php _e('Disable Prompt Memo once BAIO  is opened') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="button_icon"><?php _e('Button Icon') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <button class="btn btn-secondary" id="button_icon" name="button_icon" role="iconpicker" data-icon="<?php esc_attr_e($settings['button_icon']) ?>"></button>
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('This is the icon which will be shown the trigger button') ?></p>
                        <div class="baio-h-divider"></div>
                        <input type="text" class="color-picker" name="button_icon_color" id="button_icon_color" value="<?php esc_attr_e($settings['button_icon_color']) ?>">
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('You can set the button icon color') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="disable_button_icons_animation" name="disable_button_icons_animation" value="1" <?php esc_attr_e(($settings['disable_button_icons_animation']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="disable_button_icons_animation"><?php _e('Disable Icons animation on Button') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="button_color"><?php _e('Button Color') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <input type="text" class="color-picker" name="button_color" id="button_color" value="<?php esc_attr_e($settings['button_color']) ?>">
                        <br>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('This is the color of the trigger button') ?></p>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="button_box_shadow" name="button_box_shadow" value="1" <?php esc_attr_e(($settings['button_box_shadow']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="button_box_shadow"><?php _e('Show Button Box Shadow') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label><?php _e('Agents') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="hide_not_available_agents" name="hide_not_available_agents" value="1" <?php esc_attr_e(($settings['hide_not_available_agents']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="hide_not_available_agents"><?php _e('Hide NOT Available Agents') ?></label>
                        </div>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="show_dot_status" name="show_dot_status" value="1" <?php esc_attr_e(($settings['show_dot_status']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="show_dot_status"><?php _e('Show DOT Status in Avatar') ?></label>
                        </div>
                        <div class="baio-h-divider"></div>
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="rounded_avatar" name="rounded_avatar" value="1" <?php esc_attr_e(($settings['rounded_avatar']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="rounded_avatar"><?php _e('Enable Rounded Avatars') ?></label>
                        </div>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="single_item"><?php _e('Single Item') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="single_item" name="single_item" value="1" <?php esc_attr_e(($settings['single_item']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="single_item"><?php _e('Enable Single Item ONLY') ?></label>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text"><?php _e('If this option is enabled then only the first item of the list will be shown with relevant details') ?></p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="hide_baio_urls" class="mb-0"><?php _e('Hide on Specific URLs') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <textarea name="hide_baio_urls" id="hide_baio_urls" rows="5"><?php echo esc_textarea($settings['hide_baio_urls']); ?></textarea>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text">
                            <?php _e('Add one URL every line. BAIO Contact widget will be disabled on all the above URLs of your website.') ?>
                        </p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="show_baio_urls" class="mb-0"><?php _e('Show only on Specific URLs') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <textarea name="show_baio_urls" id="show_baio_urls" rows="5"><?php echo esc_textarea($settings['show_baio_urls']); ?></textarea>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text">
                            <?php _e('Keep it blank to show it on whole website, if you add any link here, it will only show on that specific URL.') ?>
                        </p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <div class="baio-contact-field-label">
                        <label for="clear_at_uninstall"><?php _e('Clear All Data') ?></label>
                    </div>
                    <div class="baio-contact-field-input">
                        <div class="baio-contact-extra-field">
                            <input type="checkbox" id="clear_at_uninstall" name="clear_at_uninstall" value="1" <?php esc_attr_e(($settings['clear_at_uninstall']) ? 'checked' : '') ?>>
                            <label class="form-check-label" for="clear_at_uninstall"><?php _e('Clear All Data at Uninstall') ?></label>
                        </div>
                        <p class="baio-field-description baio-h-italic-text baio-h-dim-text">
                            <?php _e('If this option is enabled, then when you delete this Plugin, all the BAIO Contact Data including Items and Settings related to it will be DELETED from your website.') ?>
                        </p>
                    </div>
                </div>
                <div class="baio-contact-field">
                    <?php
                    do_settings_sections($this->plugin_name);
                    submit_button(esc_html__('Save Settings', $this->plugin_name), 'primary', 'settings', TRUE);
                    ?>
                </div>
            </form>
        </div>
    </div>
</div>