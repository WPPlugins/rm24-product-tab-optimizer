<?php
/**
 * Options and storefront output.
 *
 * @package RM24_Product_Tab_Optimizer
 */

defined( 'ABSPATH' ) || exit;

/**
 * RM24 Product Tab Optimizer – frontend.
 */
class RM24_PTO {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'woocommerce_product_tabs', array( __CLASS__, 'tabs' ), 20 );
		add_filter( 'woocommerce_product_description_heading', array( __CLASS__, 'heading' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'styles' ), 20 );
	}

	/**
	 * Default settings. Existing 1.1.x settings (font size and colors) keep working.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'tab_title'    => '',
			'heading'      => 'title',
			'heading_text' => '',
			'style'        => 1,
			'font_size'    => 18,
			'text_color'   => '#0f2733',
			'border_color' => '#e6f6f9',
		);
	}

	/**
	 * Current settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function options() {
		$stored = get_option( RM24_PTO_OPTION, array() );
		return wp_parse_args( is_array( $stored ) ? $stored : array(), self::defaults() );
	}

	/**
	 * Title of the description tab.
	 *
	 * @return string
	 */
	public static function tab_title() {
		$o = self::options();
		return '' !== $o['tab_title'] ? $o['tab_title'] : __( 'Product description', 'rm24-product-tab-optimizer' );
	}

	/**
	 * Rename the description tab.
	 *
	 * @param array $tabs Product tabs.
	 * @return array
	 */
	public static function tabs( $tabs ) {
		if ( is_array( $tabs ) && isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = self::tab_title();
		}
		return $tabs;
	}

	/**
	 * Name of the current product.
	 *
	 * @return string
	 */
	public static function product_name() {
		global $product;
		if ( is_object( $product ) && method_exists( $product, 'get_name' ) ) {
			return (string) $product->get_name();
		}
		return (string) get_the_title();
	}

	/**
	 * Heading inside the description tab.
	 *
	 * @param string $heading Default heading ("Description").
	 * @return string Empty string hides the heading.
	 */
	public static function heading( $heading ) {
		$o = self::options();
		switch ( $o['heading'] ) {
			case 'none':
				return '';
			case 'default':
				return $heading;
			case 'custom':
				if ( '' !== trim( $o['heading_text'] ) ) {
					return str_replace( '{title}', self::product_name(), $o['heading_text'] );
				}
				return self::product_name();
			default:
				return self::product_name();
		}
	}

	/**
	 * CSS for the headings.
	 *
	 * @return string
	 */
	public static function css() {
		$o = self::options();
		if ( empty( $o['style'] ) ) {
			return '';
		}
		$selectors = array();
		if ( 'none' !== $o['heading'] ) {
			// Two classes on the panel, so theme rules like ".woocommerce-tabs .panel h2:first-of-type" do not win.
			$selectors[] = '.woocommerce-tabs .woocommerce-Tabs-panel.woocommerce-Tabs-panel--description > h2:first-child';
		}
		/**
		 * Further headings that get the same design (RM24 Product Tab Optimizer PRO: custom tabs).
		 *
		 * @param string[] $selectors CSS selectors.
		 */
		$selectors = array_filter( (array) apply_filters( 'rm24_pto_heading_selectors', $selectors ) );
		if ( empty( $selectors ) ) {
			return '';
		}
		$size   = min( 48, max( 12, absint( $o['font_size'] ) ) );
		$color  = sanitize_hex_color( $o['text_color'] ) ? $o['text_color'] : '#0f2733';
		$border = sanitize_hex_color( $o['border_color'] ) ? $o['border_color'] : '#e6f6f9';
		return implode( ',', $selectors ) . '{font-size:' . $size . 'px;line-height:1.3;color:' . $color . ';padding-bottom:8px;margin-bottom:.8em;border-bottom:2px solid ' . $border . ';}';
	}

	/**
	 * Inline CSS on product pages only – no extra file is loaded.
	 */
	public static function styles() {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		$css = self::css();
		if ( '' === $css ) {
			return;
		}
		wp_register_style( 'rm24-pto', false, array(), RM24_PTO_VERSION );
		wp_enqueue_style( 'rm24-pto' );
		wp_add_inline_style( 'rm24-pto', $css );
	}
}
