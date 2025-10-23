<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://braynedigital.com
 * @since      1.0.0
 *
 * @package    Baio_Contact
 * @subpackage Baio_Contact/public/partials
 */

$integrations = array();
?>

<style><?php echo $baio_custom_css ?></style>
<div class="baio-contact-parent">
    <div class="baio-contact-floating <?php esc_attr_e($baio_contact_floating_classes) ?> <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInUp">
        <div class="baio-contact">
            <?php if(!$settings['single_item']) { ?>
            <div class="baio-contact-back mb-4 <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInDown">
                <div class="baio-contact-back-icon mr-2">
                    <i class="fas fa-angle-left"></i>
                </div>
                <div class="baio-contact-back-title">
                    <?php _e('Back') ?>
                </div>
            </div>
            <div class="baio-contact-blocks baio-contact-items">
                <?php foreach($items as $item_id => $item) { ?>
                    <?php if(isset($item->agents)) { ?>
                        <div class="baio-contact-block <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInUp" data-url="<?php esc_attr_e($item->url) ?>" data-agents='<?php esc_attr_e(json_encode($item->agents)) ?>'>
                    <?php } else if(isset($item->form)) { ?>
                        <div class="baio-contact-block <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInUp" data-id="<?php esc_attr_e($item_id) ?>" data-form="<?php esc_attr_e($item->form) ?>">
                    <?php } else if(isset($item->shortcode)) { ?>
                        <div class="baio-contact-block <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInUp" data-id="<?php esc_attr_e($item_id) ?>" data-shortcode="<?php esc_attr_e($item->shortcode) ?>">
                    <?php } else if(isset($item->integration)) { ?>
                        <div class="baio-contact-block <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInUp" data-id="<?php esc_attr_e($item_id) ?>" data-integration="<?php esc_attr_e(json_encode($item->integration)) ?>">
                    <?php } ?>
                    <?php if(isset($item->agents) || isset($item->form) || isset($item->shortcode) || isset($item->integration)) { ?>
                        <?php if(isset($item->integration)) { ?>
                            <div class="baio-contact-block-icon">
                                <i class="integration-<?php _e($item->integration->type) ?>"></i>
                            </div>
                        <?php } else { ?>
                            <div class="baio-contact-block-icon" style="color: <?php esc_attr_e($item->color) ?>">
                                <i class="<?php esc_attr_e($item->icon) ?>"></i>
                            </div>
                        <?php } ?>
                            <div class="baio-contact-block-details">
                                <div class="baio-contact-block-title">
                                    <?php esc_html_e($item->title) ?>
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
                    <div class="baio-contact-forms <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeIn" id="baio-contact-form-<?php esc_attr_e($item_id) ?>"><?php echo do_shortcode('[contact-form-7 id="'.$item->form.'"]') ?></div>
                <?php } else if(isset($item->shortcode)) { ?>
                    <div class="baio-contact-shortcodes <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeIn" id="baio-contact-shortcode-<?php esc_attr_e($item_id) ?>"><?php echo do_shortcode($item->shortcode) ?></div>
                <?php } else if(isset($item->integration)) { $integrations[$item_id] = $item; } ?>
            <?php } ?>
        </div>
    </div>
    <div class="baio-contact-trigger <?php esc_attr_e($baio_contact_floating_classes) ?> <?php echo (esc_attr($settings["disable_animation"]) ? '' : 'animate__animated') ?> animate__fadeInRight">
        <div class="baio-prompt-memo">
            <ul>
                <?php foreach($settings['prompt_memo'] as $i => $msg) { ?>
                <li data-id="<?php echo $i ?>" id="baio_prompt_msg_<?php echo $i ?>" class="<?php esc_attr_e($baio_contact_prompt_memo_classes) ?>  hidden">
                    <div class="typing">
                        <div class="type-loader">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    <div class="text hidden">
                        <p><?php echo $msg ?></p>
                        <span class="baio_prompt_close"><i class="fas fa-times-circle"></i></span>
                    </div>
                </li>
                <?php } ?>
            </ul>
        </div>
        <?php if($settings['single_item']) { ?>
            <?php if(isset($items[0]->agents)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger <?php echo (strlen($items[0]->url) > 0 && count($items[0]->agents) == 0) ? 'baio-contact-single-trigger-no-agents' : '' ?>" data-url="<?php esc_attr_e($items[0]->url) ?>" data-agents='<?php esc_attr_e(json_encode($items[0]->agents)) ?>'>
            <?php } else if(isset($items[0]->form)) { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0" data-form="<?php esc_attr_e($items[0]->form) ?>">
            <?php } else { ?>
                <div class="baio-contact-trigger-front baio-contact-single-trigger" data-id="0" data-shortcode="<?php esc_attr_e($items[0]->shortcode) ?>">
            <?php } ?>
                <i class="<?php esc_attr_e($items[0]->icon) ?>"></i>
            </div>
        <?php } else { ?>
            <?php if($settings["helptext"]) { ?>
            <div class="baio-contact-helptext">
                <?php esc_attr_e($settings["helptext"]) ?>
            </div>
            <?php } ?>
            <div class="baio-contact-trigger-front">
                <i class="animate__animated <?php esc_attr_e( $settings['button_icon'] ) ?>"></i>
                <?php if(!$settings["disable_animation"] && !$settings["disable_button_icons_animation"]) { ?>
                <div class="icons animate__animated hide">
                    <div class="icons-bg">
                        <div class="icons-list">
                        <?php foreach($items as $item_id => $item) { ?>
                            <?php if(isset($item->integration)) { ?>
                                <i class="integration-<?php _e($item->integration->type) ?>"></i>
                            <?php } else { ?>
                                <i class="<?php esc_attr_e($item->icon) ?>" style="color: <?php esc_attr_e($item->color) ?>"></i>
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
    <div class="baio-contact-integration" id="baio-contact-integration-<?php esc_attr_e($id) ?>">
        <?php if($integration->integration->type === 'messenger') { ?>
            <div id="fb-root"></div><script>window.fbAsyncInit=function(){FB.init({xfbml : true, version : 'v8.0'});}; (function(d, s, id){var js, fjs=d.getElementsByTagName(s)[0]; if (d.getElementById(id)) return; js=d.createElement(s); js.id=id; js.src='https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js'; fjs.parentNode.insertBefore(js, fjs);}(document, 'script', 'facebook-jssdk'));</script> <div class="fb-customerchat" attribution="setup_tool" page_id="<?php esc_attr_e($integration->integration->page_id) ?>"></div>
        <?php } else if($integration->integration->type === 'tawk') { ?>
            <?php if(strpos($item->integration->widget_id, '/')) { ?>
            <script type="text/javascript">(function(){var s1=document.createElement("script"),s0=document.querySelector('#baio-contact-integration-<?php esc_attr_e($id) ?>');s1.async=true;s1.src='https://embed.tawk.to/<?php esc_attr_e($integration->integration->widget_id) ?>';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script>
            <?php } else { ?>
            <script type="text/javascript">(function(){var s1=document.createElement("script"),s0=document.querySelector('#baio-contact-integration-<?php esc_attr_e($id) ?>');s1.async=true;s1.src='https://embed.tawk.to/<?php esc_attr_e($integration->integration->widget_id) ?>/default';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script>
            <?php } ?>
        <?php } else if($integration->integration->type === 'zendesk') { ?>
            <?php if(strpos($item->integration->widget_id, '-')) { ?>
            <script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=<?php esc_attr_e($integration->integration->widget_id) ?>"> </script>
            <?php } else { ?>
            <script type="text/javascript">window.$zopim||function(t,e){var s=$zopim=function(t){s._.push(t)},n=s.s=t.createElement(e),c=t.getElementsByTagName(e)[0];s.set=function(t){s.set._.push(t)},s._=[],s.set._=[],n.async=!0,n.setAttribute("charset","utf-8"),n.src="https://v2.zopim.com/?<?php esc_attr_e($integration->integration->widget_id) ?>",s.t=+new Date,n.type="text/javascript",c.parentNode.insertBefore(n,c)}(document,"script");</script>
            <?php } ?>
        <?php } else if($integration->integration->type === 'crisp') { ?> 
            <script type="text/javascript">window.$crisp=[];window.CRISP_WEBSITE_ID="<?php esc_attr_e($integration->integration->widget_id) ?>";(function(){d=document;s=d.createElement("script");s.src="https://client.crisp.chat/l.js";s.async=1;d.getElementsByTagName("head")[0].appendChild(s);})();</script>
        <?php } else if($integration->integration->type === 'tidio') { ?> 
            <script src="//code.tidio.co/<?php esc_attr_e($integration->integration->widget_id) ?>.js" async></script>
        <?php } else if($integration->integration->type === 'jivochat') { ?> 
            <script src="//code.jivosite.com/widget/<?php esc_attr_e($integration->integration->widget_id) ?>.js" async></script>
        <?php } else if($integration->integration->type === 'paldesk') { ?>
            <script>if("undefined"!==typeof requirejs)window.onload=function(e){requirejs(["//paldesk.io/api/widget-client?apiKey=<?php esc_attr_e($integration->integration->widget_id) ?>"],function(e){"undefined"!==typeof custom_user_data&&(beebeeate_config.user_data=custom_user_data),BeeBeeate.widget.new(beebeeate_config)})}; else{var s=document.createElement("script");s.async=!0,s.src="//paldesk.io/api/widget-client?apiKey=<?php esc_attr_e($integration->integration->widget_id) ?>",s.onload=function(){"undefined"!==typeof custom_user_data&&(beebeeate_config.user_data=custom_user_data),BeeBeeate.widget.new(beebeeate_config)}; if(document.body){document.body.appendChild(s)}else if(document.head){document.head.appendChild(s)}}</script>
        <?php } else if($integration->integration->type === 'board') {
            echo wp_kses(str_replace('src=', 'data-src=', base64_decode($integration->integration->embed_code)), ['script' => ['id' => [], 'data-src' => []]]);
        } ?>
    </div>
<?php } ?>
<?php if($settings['auto_popup']) { ?>
<script defer>
    setTimeout(() => {
        document.querySelector('.baio-contact-trigger').classList.toggle('open')
        document.querySelector('.baio-contact-floating').classList.toggle('open')
    }, <?php esc_attr_e( $settings['auto_popup'] ) ?> * 1000);
</script>
<?php } ?>
<script>
    window.BAIO_CONTACT_PROMPT_MEMO_SETTINGS = {
        'start_delay': <?php esc_attr_e( $settings['prompt_memo_start_delay'] ) ?>,
        'message_delay': <?php esc_attr_e( $settings['prompt_memo_message_delay'] ) ?>,
        'disable_if_open': '<?php esc_attr_e( $settings['prompt_memo_disable_if_open'] ? 'yes' : 'no' ) ?>',
    }
</script>