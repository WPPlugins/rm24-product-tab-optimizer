=== RM24 Product Tab Optimizer for WooCommerce ===
Contributors: agenturroth
Tags: woocommerce, product tabs, product description, headings, seo
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Clear tab names and a meaningful heading with the product title in the description tab of every WooCommerce product.

== Description ==

By default WooCommerce shows a tab called "Description" with the same heading "Description" on every product page. **RM24 Product Tab Optimizer** makes this tab clearer for your customers and more meaningful for search engines.

= Features =
* **Clear tab name:** the "Description" tab becomes "Product description" – or any title you choose.
* **Product title as heading:** the repeated "Description" heading is replaced with the product title. Alternatively use your own text with the {title} placeholder, keep the WooCommerce default or remove the heading.
* **Heading design:** font size, text color and underline color with live preview – or keep the design of your theme.
* **Lightweight:** no extra CSS file; a few lines of CSS are added on product pages only.
* **Translations:** German, French and Italian (English is the base language).

= RM24 Product Tab Optimizer PRO =
The separate PRO add-on (available at [rm24.ch](https://rm24.ch/produkt/rm24-product-tab-optimizer/)) lets you rename, hide and reorder all product tabs and adds your own tabs – for all products or only for selected categories, e.g. delivery information, safety data sheets or application tips. This free plugin is fully functional on its own.

== Installation ==

1. Install the plugin through Plugins → Add New, or upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin. WooCommerce must be active.
3. The improvements apply immediately on all product pages.
4. Optional: adjust the tab title, the heading and its design under RM24 → Product Tabs.

== Frequently Asked Questions ==

= Does it work with my theme? =
Yes. The plugin uses the standard WooCommerce filters for product tabs and the description heading, which are supported by all themes that use the WooCommerce tab templates.

= The heading still looks like before. =
Some themes style headings very specifically. Make sure "Apply the design below" is checked, or switch it off to keep the design of your theme.

= Are my settings from version 1.1 kept? =
Yes. Font size and colors are taken over automatically.

== Screenshots ==

1. Product page with the clear tab name "Product description" and the product title as heading.
2. Before and after: the WooCommerce default compared with RM24 Product Tab Optimizer.
3. Settings under RM24 → Product Tabs with live preview of the heading design.

== External services ==

The RM24 overview page (RM24 → Overview) can show a list of further RM24 plugins. Nothing is loaded until you click "Show more RM24 plugins". After this click the list is requested from https://rm24.ch/plugin_updates/modules.json, cached for 12 hours and refreshed when you open the overview page again later. No data about your site, your shop or its customers is sent; the request only contains the data every web request contains (such as your server's IP address).

The service is provided by RM24 | Roger Roth: [Terms and privacy policy](https://rm24.ch/datenschutzerklaerung/).

== Changelog ==

= 1.2.3 =
* German (Switzerland and Germany, formal and informal), French and Italian translations are bundled again, so the plugin is translated right away.

= 1.2.2 =
* Translations are now provided through translate.wordpress.org; bundled language files removed.

= 1.2.1 =
* Fix: shop managers can now save the settings (before, only administrators could).
* Fix: the heading design is no longer overridden by themes with more specific tab heading styles (e.g. Twenty Twenty-One).
* Tested with WordPress 7.1 and WooCommerce 11.3.

= 1.2.0 =
* Free title for the description tab and four heading options (product title, custom text with {title}, WooCommerce default, none).
* Design can be switched off to keep the theme design; CSS is now added on product pages only.
* New shared RM24 menu with an overview of all installed RM24 plugins.
* English base language with German, French and Italian translations.
* Prepared for the separate PRO add-on (tab manager and custom tabs).

= 1.1.3 =
* Updated author details and asset handling.

= 1.1.0 =
* Initial release.
