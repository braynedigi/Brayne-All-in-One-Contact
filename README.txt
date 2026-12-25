=== Brayne All in One Contact ===
Contributors: Isaac Ameyaw
Author: Isaac Ameyaw
Author URI: https://braynesmartsolutions.com
Plugin URI: https://braynesmartsolutions.com
Tags: contact, chat, communication, support, live chat
Requires at least: 5.8
Tested up to: 6.8.1
Requires PHP: 7.4
Stable tag: 3.2.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Brayne All in One Contact adds a floating contact widget so visitors can reach you through chat apps, live chat tools, Contact Form 7, and custom shortcodes.

== Description ==

Brayne All in One Contact is a WordPress plugin from Brayne Smart Solutions Corp. It places a floating contact button on the site and lets you offer several contact channels from one widget.

You can add:

* Direct contact links with optional agents, availability hours, and avatars
* Contact Form 7 forms
* Custom shortcodes
* Live chat integrations, including Messenger, Tawk.to, Zendesk or Zopim, Crisp, Tidio, JivoChat, Paldesk, and Support Board

The widget can run in multi-item mode or single-item mode. Single-item mode works with links, Contact Form 7, shortcodes, and live chat items.

== Installation ==

1. Download the plugin zip from GitHub Releases, or copy the plugin folder into `/wp-content/plugins/`.
2. Activate **Brayne All in One Contact** from the Plugins screen in WordPress.
3. Open **BAIO Contact** in the WordPress admin menu.
4. Add contact items on the Items page.
5. Adjust appearance, position, and visibility on the Settings page.

The plugin works when the folder is named `baio-contact` or when it is installed from a GitHub archive such as `Brayne-All-in-One-Contact-master`.

== Frequently Asked Questions ==

= Does the plugin require Contact Form 7? =

No. Contact Form 7 is optional. You can use links, shortcodes, and live chat integrations without it.

= Can I show only one contact option? =

Yes. Enable **Single Item ONLY** on the Settings page. The floating button then opens the first item, including live chat items.

= How do I hide the widget on some pages? =

Use **Hide on Specific URLs** or **Show only on Specific URLs** on the Settings page. Enter one URL per line.

= Where do I get support? =

Visit [https://braynesmartsolutions.com](https://braynesmartsolutions.com).

== Changelog ==

= 3.2.0 =
* Added nonce protection to the items AJAX save endpoint and kept capability checks on state-changing actions.
* Escaped front-end prompt memo messages and other user or option output.
* Replaced deprecated `FILTER_SANITIZE_STRING` usage with WordPress sanitization for PHP 8.1 through 8.4.
* Fixed Tawk.to and Zendesk or Zopim widget rendering so each integration uses its own widget ID.
* Added live chat support to single-item mode.
* Resolved plugin asset URLs with `plugin_dir_url()` so custom install folder names work.
* Aligned plugin metadata, documentation, and release packaging.

= 3.1.1 =
* Fixed vendor CSS and JavaScript asset paths that returned 404 errors.
