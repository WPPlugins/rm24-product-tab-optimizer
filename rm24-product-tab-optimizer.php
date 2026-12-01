<?php
/**
 * Plugin Name:          RM24 Product Tab Optimizer for WooCommerce
 * Plugin URI:           https://rm24.ch/produkt/rm24-product-tab-optimizer/
 * Description:          Optimizes the WooCommerce product tabs: renames the description tab, replaces the static "Description" heading with the product title and styles the heading to match your shop.
 * Version:              1.2.3
 * Requires at least:    6.2
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * WC requires at least: 7.0
 * WC tested up to:      11.3
 * Author:               RM24 | Roger Roth (rm24.ch)
 * Author URI:           https://rm24.ch
 * License:              GPL-2.0+
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          rm24-product-tab-optimizer
 * Domain Path:          /languages
 *
 * @package RM24_Product_Tab_Optimizer
 */

defined( 'ABSPATH' ) || exit;

define( 'RM24_PTO_VERSION', '1.2.3' );
define( 'RM24_PTO_FILE', __FILE__ );
define( 'RM24_PTO_URL', plugin_dir_url( __FILE__ ) );
define( 'RM24_PTO_PRO_URL', 'https://rm24.ch/produkt/rm24-product-tab-optimizer/' );
define( 'RM24_PTO_OPTION', 'rm24_pto_options' );
define( 'RM24_PTO_PAGE', 'rm24-product-tab-optimizer' );

require_once __DIR__ . '/lib/rm24-hub/loader.php';
require_once __DIR__ . '/includes/class-rm24-pto.php';
require_once __DIR__ . '/includes/class-rm24-pto-admin.php';

/**
 * Translations.
 */
function rm24_pto_load_textdomain() {
	load_plugin_textdomain( 'rm24-product-tab-optimizer', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' ); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Bundled translations.
}
add_action( 'init', 'rm24_pto_load_textdomain' );

/**
 * The plugin does not touch orders; declare HPOS compatibility.
 */
function rm24_pto_declare_compatibility() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}
add_action( 'before_woocommerce_init', 'rm24_pto_declare_compatibility' );

RM24_PTO::init();
if ( is_admin() ) {
	RM24_PTO_Admin::init();
}
