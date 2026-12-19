<?php
/**
 * Keeps pages with conditions out of full-page caches.
 *
 * A condition is decided for each visitor (login, role, URL parameter, date and so on).
 * If a page cache stored the result, one visitor's version could be served to others.
 * So a page that uses a condition tells page caches not to store it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Page_Cache {

	private static $done = false;

	public static function register() {
		add_action( 'template_redirect', array( __CLASS__, 'check_queried_page' ), 0 );
	}

	/**
	 * Runs before any output, so the no-cache headers can still be sent.
	 */
	public static function check_queried_page() {
		if ( ! is_singular() ) {
			return;
		}

		$post_id = get_queried_object_id();
		$plugin  = \Elementor\Plugin::$instance;

		if ( ! $post_id || ! isset( $plugin->documents ) ) {
			return;
		}

		$document = $plugin->documents->get( $post_id );

		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return;
		}

		if ( Zakiadworks_Display_Rules_Public_Copy::has_condition( $document->get_elements_data() ) ) {
			self::prevent();
		}
	}

	/**
	 * Also called whenever a condition is checked on the front end. This covers conditions
	 * in templates such as headers, footers and popups, which are not part of the page itself.
	 */
	public static function prevent() {
		if ( self::$done ) {
			return;
		}
		self::$done = true;

		/**
		 * Return false to let page caches store pages that use conditions,
		 * for example when every condition gives the same result for all visitors.
		 */
		if ( ! apply_filters( 'zakiadworks_display_rules_prevent_page_cache', true ) ) {
			return;
		}

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Shared signal read by page cache plugins.
			define( 'DONOTCACHEPAGE', true );
		}

		if ( ! headers_sent() ) {
			nocache_headers();
		}
	}
}
