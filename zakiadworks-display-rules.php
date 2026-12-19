<?php
/**
 * Plugin Name:       ZAKI AD WORKS Display Rules for Elementor
 * Description:       Show or hide any Elementor widget, section, column, container or Atomic element when a condition is met.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            ZAKI AD WORKS
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zakiadworks-display-rules
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZAKIADWORKS_DISPLAY_RULES_VERSION', '0.1.0' );
define( 'ZAKIADWORKS_DISPLAY_RULES_DIR', plugin_dir_path( __FILE__ ) );

register_activation_hook(
	__FILE__,
	static function () {
		// Pages rendered before activation sit in Elementor's cache. Ask for one clean-up after load.
		set_transient( 'zakiadworks_display_rules_clear_cache', 1, HOUR_IN_SECONDS );
	}
);

add_action(
	'elementor/init',
	static function () {
		if ( ! get_transient( 'zakiadworks_display_rules_clear_cache' ) ) {
			return;
		}
		delete_transient( 'zakiadworks_display_rules_clear_cache' );
		if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}

		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-evaluator.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-legacy.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-controls.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-renderer.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-atomic.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-public-copy.php';
		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-page-cache.php';

		Zakiadworks_Display_Rules_Controls::register();
		Zakiadworks_Display_Rules_Atomic::register();
		Zakiadworks_Display_Rules_Renderer::register();
		Zakiadworks_Display_Rules_Public_Copy::register();
		Zakiadworks_Display_Rules_Page_Cache::register();
	}
);
