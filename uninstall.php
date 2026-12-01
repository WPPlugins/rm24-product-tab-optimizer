<?php
/**
 * Remove the settings on uninstall.
 *
 * @package RM24_Product_Tab_Optimizer
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'rm24_pto_options' );
