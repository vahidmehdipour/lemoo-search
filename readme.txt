=== Lemoo Search ===
Contributors: vahid_tnt
Tags: woocommerce, search, ajax, live search, persian
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 3.1.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional live search for WooCommerce with Persian language support.

== Description ==

Lemoo Search is a fast and lightweight replacement for the default WooCommerce search. This plugin uses AJAX technology to display live results instantly, enhancing the user experience for your customers.

Supports searching across WooCommerce products, blog posts, pages, and any public custom post type.

== Installation ==

1. Upload the plugin zip file via the WordPress admin dashboard.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Use the shortcode `[lemoo_search]` in your pages or widgets.

== Frequently Asked Questions ==

= How do I display the search bar? =
Use the shortcode `[lemoo_search]` anywhere on your site.

= Which content types can I search? =
By default, only WooCommerce products are searched. You can enable posts, pages, and any other public post type from the plugin settings.

= Does it require WooCommerce? =
No, WooCommerce is optional since version 3.1.0. Without it, the search works on posts and pages only.

== Changelog ==

= 3.1.0 =
* Added support for custom post types (posts, pages, and other public types).
* Excluded system pages (front page, shop, cart, checkout, etc.) from search results.
* Improved security with proper client-side output escaping.
* Improved performance by filtering exclusions in PHP instead of SQL.
* Conditional loading of CSS/JS assets only on pages using the shortcode.
* Internationalization (i18n) support for all user-facing strings.
* Added settings link on the Plugins page.
* Added uninstall.php to clean up settings.
* Added translation of AJAX URL to work in subdirectory installations.

= 3.0.0 =
* Initial release.