<?php
/**
 * Settings page under RM24 → Product Tabs.
 *
 * @package RM24_Product_Tab_Optimizer
 */

defined( 'ABSPATH' ) || exit;

/**
 * RM24 Product Tab Optimizer – admin.
 */
class RM24_PTO_Admin {

	/**
	 * Hook suffix of the settings page.
	 *
	 * @var string
	 */
	public static $hook = '';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 20 );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'option_page_capability_rm24_pto_settings_group', array( __CLASS__, 'capability' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'rm24_hub_settings_url', array( __CLASS__, 'hub_settings_url' ), 10, 2 );
		add_filter( 'rm24_hub_pro_url', array( __CLASS__, 'hub_pro_url' ), 10, 2 );
		add_filter( 'plugin_action_links_' . plugin_basename( RM24_PTO_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Capability for the settings.
	 *
	 * @return string
	 */
	public static function capability() {
		return class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options';
	}

	/**
	 * Settings URL.
	 *
	 * @return string
	 */
	public static function url() {
		return admin_url( 'admin.php?page=' . RM24_PTO_PAGE );
	}

	/**
	 * RM24 → Product Tabs.
	 */
	public static function menu() {
		self::$hook = (string) add_submenu_page(
			'rm24-hub',
			__( 'RM24 Product Tab Optimizer', 'rm24-product-tab-optimizer' ),
			__( 'Product Tabs', 'rm24-product-tab-optimizer' ),
			self::capability(),
			RM24_PTO_PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * Settings link in the RM24 overview.
	 *
	 * @param string $url  URL.
	 * @param string $file Plugin file.
	 * @return string
	 */
	public static function hub_settings_url( $url, $file ) {
		return plugin_basename( RM24_PTO_FILE ) === $file ? self::url() : $url;
	}

	/**
	 * "Get PRO" link in the RM24 overview.
	 *
	 * @param string $url  URL.
	 * @param string $file Plugin file.
	 * @return string
	 */
	public static function hub_pro_url( $url, $file ) {
		return plugin_basename( RM24_PTO_FILE ) === $file ? RM24_PTO_PRO_URL : $url;
	}

	/**
	 * Settings link in the plugin list.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( self::url() ) . '">' . esc_html__( 'Settings', 'rm24-product-tab-optimizer' ) . '</a>' );
		return $links;
	}

	/**
	 * Register the option. RM24 Product Tab Optimizer PRO registers its option in the same group.
	 */
	public static function register() {
		register_setting(
			'rm24_pto_settings_group',
			RM24_PTO_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => RM24_PTO::defaults(),
			)
		);
	}

	/**
	 * Sanitize the settings.
	 *
	 * @param mixed $input Raw input.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$d     = RM24_PTO::defaults();
		$input = is_array( $input ) ? wp_unslash( $input ) : array();
		$size  = isset( $input['font_size'] ) ? absint( $input['font_size'] ) : $d['font_size'];
		$text  = isset( $input['text_color'] ) ? sanitize_hex_color( $input['text_color'] ) : '';
		$line  = isset( $input['border_color'] ) ? sanitize_hex_color( $input['border_color'] ) : '';
		$mode  = isset( $input['heading'] ) ? sanitize_key( $input['heading'] ) : $d['heading'];
		return array(
			'tab_title'    => isset( $input['tab_title'] ) ? sanitize_text_field( $input['tab_title'] ) : '',
			'heading'      => in_array( $mode, array( 'title', 'custom', 'default', 'none' ), true ) ? $mode : $d['heading'],
			'heading_text' => isset( $input['heading_text'] ) ? sanitize_text_field( $input['heading_text'] ) : '',
			'style'        => empty( $input['style'] ) ? 0 : 1,
			'font_size'    => ( $size >= 12 && $size <= 48 ) ? $size : $d['font_size'],
			'text_color'   => $text ? $text : $d['text_color'],
			'border_color' => $line ? $line : $d['border_color'],
		);
	}

	/**
	 * Assets, only on the settings page.
	 *
	 * @param string $hook_suffix Current screen.
	 */
	public static function assets( $hook_suffix ) {
		if ( '' === self::$hook || $hook_suffix !== self::$hook ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'rm24-pto-admin', RM24_PTO_URL . 'assets/admin.css', array(), RM24_PTO_VERSION );
		wp_enqueue_script( 'rm24-pto-admin', RM24_PTO_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker' ), RM24_PTO_VERSION, true );
	}

	/**
	 * Locked preview of the PRO features.
	 */
	public static function pro_preview() {
		$tabs = array(
			__( 'Description', 'rm24-product-tab-optimizer' ),
			__( 'Additional information', 'rm24-product-tab-optimizer' ),
			__( 'Reviews', 'rm24-product-tab-optimizer' ),
		);
		?>
		<div class="rm24-card">
			<h2><?php esc_html_e( 'Tab manager and custom tabs', 'rm24-product-tab-optimizer' ); ?> <?php echo class_exists( 'RM24_Hub' ) ? RM24_Hub::pro_badge() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup. ?></h2>
			<?php
			if ( class_exists( 'RM24_Hub' ) ) {
				RM24_Hub::pro_notice( RM24_PTO_PRO_URL, __( 'RM24 Product Tab Optimizer PRO lets you rename, hide and reorder all tabs and adds your own tabs – for all products or only for selected categories, e.g. delivery, safety data sheets or application tips.', 'rm24-product-tab-optimizer' ) );
			}
			?>
			<table class="widefat rm24-pto-table rm24-pro-locked" aria-disabled="true">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Tab', 'rm24-product-tab-optimizer' ); ?></th>
						<th><?php esc_html_e( 'New title', 'rm24-product-tab-optimizer' ); ?></th>
						<th><?php esc_html_e( 'Order', 'rm24-product-tab-optimizer' ); ?></th>
						<th><?php esc_html_e( 'Hide', 'rm24-product-tab-optimizer' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $tabs as $i => $label ) : ?>
						<tr>
							<td><?php echo esc_html( $label ); ?></td>
							<td><input type="text" disabled></td>
							<td><input type="number" class="small-text" value="<?php echo esc_attr( ( $i + 1 ) * 10 ); ?>" disabled></td>
							<td><input type="checkbox" disabled></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="rm24-pro-locked"><button type="button" class="button" disabled>+ <?php esc_html_e( 'Add custom tab', 'rm24-product-tab-optimizer' ); ?></button></p>
		</div>
		<?php
	}

	/**
	 * Settings page.
	 */
	public static function render() {
		if ( ! current_user_can( self::capability() ) ) {
			return;
		}
		$o    = RM24_PTO::options();
		$name = RM24_PTO_OPTION;
		?>
		<div class="wrap rm24-wrap rm24-pto">
			<?php
			if ( class_exists( 'RM24_Hub' ) ) {
				RM24_Hub::page_header( __( 'RM24 Product Tab Optimizer', 'rm24-product-tab-optimizer' ), RM24_PTO_VERSION, __( 'Clear tab names and a meaningful heading with the product title on every product page.', 'rm24-product-tab-optimizer' ) );
			} else {
				echo '<h1>' . esc_html__( 'RM24 Product Tab Optimizer', 'rm24-product-tab-optimizer' ) . '</h1>';
			}
			settings_errors();

			/**
			 * Top of the settings page (RM24 Product Tab Optimizer PRO: license).
			 */
			do_action( 'rm24_pto_settings_top' );
			?>
			<form method="post" action="options.php">
				<?php settings_fields( 'rm24_pto_settings_group' ); ?>

				<div class="rm24-card">
					<h2><?php esc_html_e( 'Description tab', 'rm24-product-tab-optimizer' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="rm24-pto-tab-title"><?php esc_html_e( 'Tab title', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td>
								<input type="text" class="regular-text" id="rm24-pto-tab-title" name="<?php echo esc_attr( $name ); ?>[tab_title]" value="<?php echo esc_attr( $o['tab_title'] ); ?>" placeholder="<?php esc_attr_e( 'Product description', 'rm24-product-tab-optimizer' ); ?>">
								<p class="description"><?php esc_html_e( 'Leave empty to use "Product description" in the language of the shop.', 'rm24-product-tab-optimizer' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="rm24-pto-heading"><?php esc_html_e( 'Heading in the tab', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td>
								<select id="rm24-pto-heading" name="<?php echo esc_attr( $name ); ?>[heading]">
									<option value="title" <?php selected( $o['heading'], 'title' ); ?>><?php esc_html_e( 'Product title (recommended)', 'rm24-product-tab-optimizer' ); ?></option>
									<option value="custom" <?php selected( $o['heading'], 'custom' ); ?>><?php esc_html_e( 'Custom text', 'rm24-product-tab-optimizer' ); ?></option>
									<option value="default" <?php selected( $o['heading'], 'default' ); ?>><?php esc_html_e( 'WooCommerce default ("Description")', 'rm24-product-tab-optimizer' ); ?></option>
									<option value="none" <?php selected( $o['heading'], 'none' ); ?>><?php esc_html_e( 'No heading', 'rm24-product-tab-optimizer' ); ?></option>
								</select>
								<p class="description"><?php esc_html_e( 'The product title as heading avoids the same "Description" heading on every page and helps search engines.', 'rm24-product-tab-optimizer' ); ?></p>
							</td>
						</tr>
						<tr class="rm24-pto-custom-row"<?php echo 'custom' === $o['heading'] ? '' : ' hidden'; ?>>
							<th scope="row"><label for="rm24-pto-heading-text"><?php esc_html_e( 'Custom heading', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td>
								<input type="text" class="regular-text" id="rm24-pto-heading-text" name="<?php echo esc_attr( $name ); ?>[heading_text]" value="<?php echo esc_attr( $o['heading_text'] ); ?>">
								<p class="description"><?php esc_html_e( 'Use {title} for the product title, e.g. "About {title}".', 'rm24-product-tab-optimizer' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<div class="rm24-card">
					<h2><?php esc_html_e( 'Heading design', 'rm24-product-tab-optimizer' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Design', 'rm24-product-tab-optimizer' ); ?></th>
							<td><label><input type="checkbox" id="rm24-pto-style" name="<?php echo esc_attr( $name ); ?>[style]" value="1" <?php checked( ! empty( $o['style'] ) ); ?>> <?php esc_html_e( 'Apply the design below (otherwise the theme design is used)', 'rm24-product-tab-optimizer' ); ?></label></td>
						</tr>
						<tr>
							<th scope="row"><label for="rm24-pto-font-size"><?php esc_html_e( 'Font size (px)', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td><input type="number" class="small-text" id="rm24-pto-font-size" name="<?php echo esc_attr( $name ); ?>[font_size]" value="<?php echo esc_attr( $o['font_size'] ); ?>" min="12" max="48" step="1"> <span class="description"><?php esc_html_e( 'Default: 18', 'rm24-product-tab-optimizer' ); ?></span></td>
						</tr>
						<tr>
							<th scope="row"><label for="rm24-pto-text-color"><?php esc_html_e( 'Text color', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td><input type="text" class="rm24-pto-color" id="rm24-pto-text-color" name="<?php echo esc_attr( $name ); ?>[text_color]" value="<?php echo esc_attr( $o['text_color'] ); ?>" data-default-color="#0f2733"></td>
						</tr>
						<tr>
							<th scope="row"><label for="rm24-pto-border-color"><?php esc_html_e( 'Underline color', 'rm24-product-tab-optimizer' ); ?></label></th>
							<td><input type="text" class="rm24-pto-color" id="rm24-pto-border-color" name="<?php echo esc_attr( $name ); ?>[border_color]" value="<?php echo esc_attr( $o['border_color'] ); ?>" data-default-color="#e6f6f9"></td>
						</tr>
					</table>
					<div class="rm24-pto-preview">
						<span class="rm24-pto-preview-label"><?php esc_html_e( 'Preview', 'rm24-product-tab-optimizer' ); ?></span>
						<h2 id="rm24-pto-preview-heading" style="<?php echo esc_attr( 'font-size:' . absint( $o['font_size'] ) . 'px;color:' . $o['text_color'] . ';border-bottom-color:' . $o['border_color'] ); ?>"><?php esc_html_e( 'Professional microfibre cloth 40 x 40 cm', 'rm24-product-tab-optimizer' ); ?></h2>
					</div>
				</div>

				<?php
				if ( has_action( 'rm24_pto_pro_settings' ) ) {
					/**
					 * PRO settings inside the form (RM24 Product Tab Optimizer PRO).
					 */
					do_action( 'rm24_pto_pro_settings' );
				} else {
					self::pro_preview();
				}
				?>
				<p class="submit"><?php submit_button( __( 'Save changes', 'rm24-product-tab-optimizer' ), 'primary', 'submit', false ); ?></p>
			</form>
		</div>
		<?php
	}
}
