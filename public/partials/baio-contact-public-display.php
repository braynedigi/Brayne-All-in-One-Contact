<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://braynesmartsolutions.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/public/partials
 */

$integrations = array();
$baio_animation_class = !empty($settings["disable_animation"]) ? '' : 'animate__animated';
?>

<style><?php echo $baio_custom_css; ?></style>
<div class="baio-contact-parent">
    <div class="baio-contact-floating <?php echo esc_attr($baio_contact_floating_classes); ?> <?php echo esc_attr($baio_animation_class); ?> animate__fadeInUp">
        <div class="baio-contact">
            <?php if(!$settings['single_item']) { ?>
            <div class="baio-contact-back mb-4 <?php echo esc_attr($baio_animation_class); ?> animate__fadeInDown">
                <div class="baio-contact-back-icon mr-2">
                    <i class="fas fa-angle-left"></i>
                </div>
                <div class="baio-contact-back-title">
                    <?php esc_html_e('Back', 'baio-contact'); ?>
                </div>
            </div>
            <div class="baio-contact-blocks baio-contact-items">
                <?php foreach($items as $item_id => $item) { ?>
                    <?php if(isset($item->agents)) { ?>
                        <div class="baio-contact-block <?php echo esc_attr($baio_animation_class); ?> animate__fadeInUp" data-url="<?php echo esc_attr(isset($item->url) ? $item->url : ''); ?>" data-agents='<?php echo esc_attr(wp_json_encode($item->agents)); ?>'>
                    <?php } else if(isset($item->form)) { ?>
                        <div class="baio-contact-block <?php echo esc_attr($baio_animation_class); ?> animate__fadeInUp" data-id="<?php echo esc_attr($item_id); ?>" data-form="<?php echo esc_attr($item->form); ?>">
                    <?php } else if(isset($item->shortcode)) { ?>
                        <div class="baio-contact-block <?php echo esc_attr($baio_animation_class); ?> animate__fadeInUp" data-id="<?php echo esc_attr($item_id); ?>" data-shortcode="<?php echo esc_attr($item->shortcode); ?>">
                    <?php } else if(isset($item->integration)) { ?>
                        <div class="baio-contact-block <?php echo esc_attr($baio_animation_class); ?> animate__fadeInUp" data-id="<?php echo esc_attr($item_id); ?>" data-integration="<?php echo esc_attr(wp_json_encode($item->integration)); ?>">
                    <?php } ?>
                    <?php if(isset($item->agents) || isset($item->form) || isset($item->shortcode) || isset($item->integration)) { ?>
                        <?php if(isset($item->integration)) { ?>
                            <div class="baio-contact-block-icon">
                                <i class="integration-<?php echo esc_attr(isset($item->integration->type) ? $item->integration->type : ''); ?>"></i>
                            </div>
                        <?php } else { ?>
                            <div class="baio-contact-block-icon" style="color: <?php echo esc_attr(isset($item->color) ? $item->color : ''); ?>">
                                <i class="<?php echo esc_attr(isset($item->icon) ? $item->icon : ''); ?>"></i>
                            </div>
                        <?php } ?>
                            <div class="baio-contact-block-details">
                                <div class="baio-contact-block-title">
                                    <?php echo esc_html(isset($item->title) ? $item->title : ''); ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
            <?php } ?>
            <div class="baio-contact-blocks baio-contact-agents"></div>
            <?php foreach($items as $item_id => $item) { ?>
                <?php if(isset($item->form)) { ?>
                    <div class="baio-contact-forms <?php echo esc_attr($baio_animation_class); ?> animate__fadeIn" id="baio-contact-form-<?php echo esc_attr($item_id); ?>"><?php echo do_shortcode('[contact-form-7 id="' . absint($item->form) . '"]'); ?></div>
                <?php } else if(isset($item->shortcode)) { ?>
                    <div class="baio-contact-shortcodes <?php echo esc_attr($baio_animation_class); ?> animate__fadeIn" id="baio-contact-shortcode-<?php echo esc_attr($item_id); ?>"><?php echo do_shortcode($item->shortcode); ?></div>
                <?php } else if(isset($item->integration)) { $integrations[$item_id] = $item; } ?>
            <?php } ?>
        </div>
    </div>
    <div class="baio-contact-trigger <?php echo esc_attr($baio_contact_floating_classes); ?> <?php echo esc_attr($baio_animation_class); ?> animate__fadeInRight">
        <div class="baio-prompt-memo">
            <ul>
                <?php foreach($settings['prompt_memo'] as $i => $msg) { ?>
                <li data-id="<?php echo esc_attr($i); ?>" id="baio_prompt_msg_<?php echo esc_attr($i); ?>" class="<?php echo esc_attr($baio_contact_prompt_memo_classes); ?>  hidden">
                    <div class="typing">
                        <div class="type-loader">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    <div class="text hidden">
                        <p><?php echo esc_html($msg); ?></p>
                        <span class="baio_prompt_close"><i class="fas fa-times-circle"></i></span>
                    </div>
                </li>
                <?php } ?>
            </ul>
        </div>
        <?php if($settings['single_item'] && isset($items[0])) { ?>
            <?php
            $single_item = $items[0];
            $single_icon = isset($single_item->icon) ? $single_item->icon : 'fas fa-comment-alt';
            ?>
            <?php if(isset($single_item->agents)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger <?php echo (strlen((string) (isset($single_item->url) ? $single_item->url : '')) > 0 && count($single_item->agents) == 0) ? 'baio-contact-single-trigger-no-agents' : ''; ?>" data-url="<?php echo esc_attr(isset($single_item->url) ? $single_item->url : ''); ?>" data-agents='<?php echo esc_attr(wp_json_encode($single_item->agents)); ?>'>
                <i class="<?php echo esc_attr($single_icon); ?>"></i>
            <?php } else if(isset($single_item->form)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0" data-form="<?php echo esc_attr($single_item->form); ?>">
                <i class="<?php echo esc_attr($single_icon); ?>"></i>
            <?php } else if(isset($single_item->shortcode)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0" data-shortcode="<?php echo esc_attr($single_item->shortcode); ?>">
                <i class="<?php echo esc_attr($single_icon); ?>"></i>
            <?php } else if(isset($single_item->integration)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0" data-integration="<?php echo esc_attr(wp_json_encode($single_item->integration)); ?>">
                <i class="integration-<?php echo esc_attr(isset($single_item->integration->type) ? $single_item->integration->type : ''); ?>"></i>
            <?php } else { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0">
                <i class="<?php echo esc_attr($single_icon); ?>"></i>
            <?php } ?>
            </div>
        <?php } else { ?>
            <?php if(!empty($settings["helptext"])) { ?>
            <div class="baio-contact-helptext">
                <?php echo esc_html($settings["helptext"]); ?>
            </div>
            <?php } ?>
            <div class="baio-contact-trigger-front">
                <i class="animate__animated <?php echo esc_attr($settings['button_icon']); ?>"></i>
                <?php if(!$settings["disable_animation"] && !$settings["disable_button_icons_animation"]) { ?>
                <div class="icons animate__animated hide">
                    <div class="icons-bg">
                        <div class="icons-list">
                        <?php foreach($items as $item_id => $item) { ?>
                            <?php if(isset($item->integration)) { ?>
                                <i class="integration-<?php echo esc_attr(isset($item->integration->type) ? $item->integration->type : ''); ?>"></i>
                            <?php } else { ?>
                                <i class="<?php echo esc_attr(isset($item->icon) ? $item->icon : ''); ?>" style="color: <?php echo esc_attr(isset($item->color) ? $item->color : ''); ?>"></i>
                            <?php } ?>
                        <?php } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="baio-contact-trigger-back">
            <i class="fas fa-times"></i>
        </div>
    </div>
</div>
<?php foreach($integrations as $id => $integration) { ?>
    <?php
    $integration_data = isset($integration->integration) ? $integration->integration : null;
    $integration_type = ($integration_data && isset($integration_data->type)) ? $integration_data->type : '';
    $widget_id = ($integration_data && isset($integration_data->widget_id)) ? (string) $integration_data->widget_id : '';
    $page_id = ($integration_data && isset($integration_data->page_id)) ? (string) $integration_data->page_id : '';
    ?>
    <div class="baio-contact-integration" id="baio-contact-integration-<?php echo esc_attr($id); ?>">
        <?php if($integration_type === 'messenger') { ?>
            <div id="fb-root"></div><script>window.fbAsyncInit=function(){FB.init({xfbml : true, version : 'v8.0'});}; (function(d, s, id){var js, fjs=d.getElementsByTagName(s)[0]; if (d.getElementById(id)) return; js=d.createElement(s); js.id=id; js.src='https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js'; fjs.parentNode.insertBefore(js, fjs);}(document, 'script', 'facebook-jssdk'));</script> <div class="fb-customerchat" attribution="setup_tool" page_id="<?php echo esc_attr($page_id); ?>"></div>
        <?php } else if($integration_type === 'tawk') { ?>
            <?php if(strpos($widget_id, '/') !== false) { ?>
            <script type="text/javascript">(function(){var s1=document.createElement("script"),s0=document.querySelector('#baio-contact-integration-<?php echo esc_attr($id); ?>');s1.async=true;s1.src='https://embed.tawk.to/<?php echo esc_attr($widget_id); ?>';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script>
            <?php } else { ?>
            <script type="text/javascript">(function(){var s1=document.createElement("script"),s0=document.querySelector('#baio-contact-integration-<?php echo esc_attr($id); ?>');s1.async=true;s1.src='https://embed.tawk.to/<?php echo esc_attr($widget_id); ?>/default';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script>
            <?php } ?>
        <?php } else if($integration_type === 'zendesk') { ?>
            <?php if(strpos($widget_id, '-') !== false) { ?>
            <script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=<?php echo esc_attr($widget_id); ?>"> </script>
            <?php } else { ?>
            <script type="text/javascript">window.$zopim||function(t,e){var s=$zopim=function(t){s._.push(t)},n=s.s=t.createElement(e),c=t.getElementsByTagName(e)[0];s.set=function(t){s.set._.push(t)},s._=[],s.set._=[],n.async=!0,n.setAttribute("charset","utf-8"),n.src="https://v2.zopim.com/?<?php echo esc_attr($widget_id); ?>",s.t=+new Date,n.type="text/javascript",c.parentNode.insertBefore(n,c)}(document,"script");</script>
            <?php } ?>
        <?php } else if($integration_type === 'crisp') { ?>
            <script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="<?php echo esc_js($widget_id); ?>";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>
        <?php } else if($integration_type === 'tidio') { ?>
            <script src="//code.tidio.co/<?php echo esc_attr($widget_id); ?>.js" async></script>
        <?php } else if($integration_type === 'jivochat') { ?>
            <script src="//code.jivosite.com/widget/<?php echo esc_attr($widget_id); ?>.js" async></script>
        <?php } else if($integration_type === 'paldesk') { ?>
            <script>if("undefined"!==typeof requirejs)window.onload=function(e){requirejs(["//paldesk.io/api/widget-client?apiKey=<?php echo esc_js($widget_id); ?>"],function(e){"undefined"!==typeof custom_user_data&&(beebeeate_config.user_data=custom_user_data),BeeBeeate.widget.new(beebeeate_config)})}; else{var s=document.createElement("script");s.async=!0,s.src="//paldesk.io/api/widget-client?apiKey=<?php echo esc_js($widget_id); ?>",s.onload=function(){"undefined"!==typeof custom_user_data&&(beebeeate_config.user_data=custom_user_data),BeeBeeate.widget.new(beebeeate_config)}; if(document.body){document.body.appendChild(s)}else if(document.head){document.head.appendChild(s)}}</script>
        <?php } else if($integration_type === 'board') {
            $embed_code = ($integration_data && isset($integration_data->embed_code)) ? base64_decode($integration_data->embed_code, true) : '';
            if ($embed_code === false) {
                $embed_code = '';
            }
            echo wp_kses(str_replace('src=', 'data-src=', $embed_code), ['script' => ['id' => [], 'data-src' => []]]);
        } ?>
    </div>
<?php } ?>
<?php if($settings['auto_popup']) { ?>
<script defer>
    setTimeout(() => {
        document.querySelector('.baio-contact-trigger').classList.toggle('open')
        document.querySelector('.baio-contact-floating').classList.toggle('open')
    }, <?php echo absint($settings['auto_popup']); ?> * 1000);
</script>
<?php } ?>
<script>
    window.BAIO_CONTACT_PROMPT_MEMO_SETTINGS = {
        'start_delay': <?php echo absint($settings['prompt_memo_start_delay']); ?>,
        'message_delay': <?php echo absint($settings['prompt_memo_message_delay']); ?>,
        'disable_if_open': '<?php echo !empty($settings['prompt_memo_disable_if_open']) ? 'yes' : 'no'; ?>',
    }
</script>
