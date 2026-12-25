# Brayne All in One Contact

Brayne All in One Contact is a WordPress plugin from [Brayne Smart Solutions Corp](https://braynesmartsolutions.com). It adds a floating contact widget so visitors can reach you through messaging apps, live chat tools, Contact Form 7 forms, and custom shortcodes.

## Features

- Floating contact button with multi-item or single-item mode
- Contact links with optional agents, avatars, and availability hours
- Contact Form 7 and shortcode items
- Live chat integrations: Messenger, Tawk.to, Zendesk or Zopim, Crisp, Tidio, JivoChat, Paldesk, and Support Board
- Appearance, position, prompt memo, and URL visibility settings
- JSON import and export

## Installation from a GitHub Release

1. Open the [Releases](https://github.com/braynedigi/Brayne-All-in-One-Contact/releases) page.
2. Download `baio-contact.zip` from the latest release.
3. In WordPress, go to **Plugins > Add New > Upload Plugin**.
4. Upload `baio-contact.zip` and activate **Brayne All in One Contact**.

You can also copy the plugin folder into `wp-content/plugins/`. Asset URLs are resolved from the plugin directory, so the folder name does not have to be `baio-contact`.

## Configuration

1. Open **BAIO Contact > Items** and add the contact options you want to show.
2. Open **BAIO Contact > Settings** to set colors, position, animation, prompt messages, and page visibility.
3. Use **BAIO Contact > Import / Export** to move items and settings between sites.

Single-item mode uses the first item in the list. That mode supports links, Contact Form 7, shortcodes, and live chat items.

## Development

Requirements:

- PHP 7.4 or later
- WordPress 5.8 or later

Useful files:

- `baio-contact.php`: plugin bootstrap, version constant, and plugin URL constant
- `admin/js/baio-contact-admin.js`: readable admin script
- `admin/js/baio-contact-admin.min.js`: minified admin script loaded by WordPress
- `bin/build-zip.sh`: builds a WordPress-installable `baio-contact.zip`

After editing `admin/js/baio-contact-admin.js`, regenerate the minified file before release.

## Release workflow

1. Update the version in `baio-contact.php` and `README.txt` so the plugin header, `BAIO_CONTACT_VERSION`, and `Stable tag` match.
2. Push the version commit to `master`.
3. Tag the release as `vX.Y.Z` and push the tag.
4. The release workflow builds `baio-contact.zip` with a single top-level `baio-contact/` folder and attaches it to the GitHub Release.

You can also run the release workflow manually with `workflow_dispatch` to produce the zip as a workflow artifact.
