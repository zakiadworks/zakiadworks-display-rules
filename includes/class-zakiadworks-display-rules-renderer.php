<?php
/**
 * Decides on the front end whether an element is rendered.
 * Nothing about the visitor is stored or sent anywhere.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Renderer {

	public static function register() {
		add_action( 'elementor/frontend/before_render', array( __CLASS__, 'watch_type' ), 1 );
		add_filter( 'elementor/element/is_dynamic_content', array( __CLASS__, 'is_dynamic_content' ), 10, 2 );
	}

	/**
	 * Elementor names its "should render" filter after the element type, and every Atomic container
	 * (grid, tabs, list, accordion and so on) has its own type. This runs just before that filter,
	 * so any type is covered, including types added by later Elementor versions.
	 */
	public static function watch_type( $element ) {
		$hook = 'elementor/frontend/' . $element->get_type() . '/should_render';
		if ( false === has_filter( $hook, array( __CLASS__, 'should_render' ) ) ) {
			add_filter( $hook, array( __CLASS__, 'should_render' ), 10, 2 );
		}
	}

	/**
	 * Elementor stores the rendered page in its element cache. An element with a condition
	 * must be decided again on every page view, so it is kept out of that cache.
	 */
	public static function is_dynamic_content( $is_dynamic, $raw_data = array() ) {
		if ( $is_dynamic || ! is_array( $raw_data ) || empty( $raw_data['settings'] ) || ! is_array( $raw_data['settings'] ) ) {
			return $is_dynamic;
		}

		$settings = $raw_data['settings'];

		if ( isset( $settings['zakiadworks_dr_enabled'] ) && 'yes' === self::plain( $settings['zakiadworks_dr_enabled'] ) ) {
			return true;
		}

		return Zakiadworks_Display_Rules_Legacy::enabled() && ! empty( $settings['__dynamic__']['dynamicconditions_dynamic'] );
	}

	public static function should_render( $should_render, $element ) {
		if ( ! $should_render || self::is_editing() ) {
			return $should_render;
		}

		$settings = self::settings( $element );

		if ( empty( $settings['zakiadworks_dr_enabled'] ) || 'yes' !== $settings['zakiadworks_dr_enabled'] ) {
			$legacy = Zakiadworks_Display_Rules_Legacy::decide( $element );
			if ( null === $legacy ) {
				return $should_render;
			}
			Zakiadworks_Display_Rules_Page_Cache::prevent();
			return $legacy;
		}

		Zakiadworks_Display_Rules_Page_Cache::prevent();

		$source   = isset( $settings['zakiadworks_dr_source'] ) ? $settings['zakiadworks_dr_source'] : 'meta';
		$operator = isset( $settings['zakiadworks_dr_operator'] ) ? $settings['zakiadworks_dr_operator'] : 'not_empty';
		$type     = isset( $settings['zakiadworks_dr_type'] ) ? $settings['zakiadworks_dr_type'] : 'text';
		$value    = isset( $settings['zakiadworks_dr_value'] ) ? $settings['zakiadworks_dr_value'] : '';
		$value2   = isset( $settings['zakiadworks_dr_value2'] ) ? $settings['zakiadworks_dr_value2'] : '';

		if ( 'date' === $source ) {
			$type = 'date';
		} elseif ( 'weekday' === $source ) {
			$type = 'number';
		}

		$met = Zakiadworks_Display_Rules_Evaluator::matches( self::read( $source, $settings ), $operator, $value, $value2, $type );

		$action = isset( $settings['zakiadworks_dr_action'] ) ? $settings['zakiadworks_dr_action'] : 'show';

		return 'hide' === $action ? ! $met : $met;
	}

	private static function read( $source, array $settings ) {
		$key = isset( $settings['zakiadworks_dr_key'] ) ? trim( (string) $settings['zakiadworks_dr_key'] ) : '';

		switch ( $source ) {
			case 'tag':
				return isset( $settings['zakiadworks_dr_tag'] ) ? $settings['zakiadworks_dr_tag'] : '';

			case 'meta':
				$post_id = get_the_ID();
				return ( $post_id && '' !== $key ) ? get_post_meta( $post_id, $key, false ) : '';

			case 'login':
				return is_user_logged_in() ? 'yes' : '';

			case 'role':
				return is_user_logged_in() ? (array) wp_get_current_user()->roles : '';

			case 'query':
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display condition.
				if ( '' === $key || ! isset( $_GET[ $key ] ) || ! is_scalar( $_GET[ $key ] ) ) {
					return '';
				}
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return sanitize_text_field( wp_unslash( $_GET[ $key ] ) );

			case 'date':
				return (string) current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp

			case 'weekday':
				return wp_date( 'N' );
		}

		return '';
	}

	/**
	 * Classic elements store plain values. Atomic elements wrap each value as
	 * array( '$$type' => ..., 'value' => ... ). Both are returned here as plain values.
	 */
	private static function settings( $element ) {
		$settings = (array) $element->get_settings_for_display();
		$raw      = (array) $element->get_data( 'settings' );

		foreach ( $raw as $key => $value ) {
			if ( 0 === strpos( (string) $key, 'zakiadworks_dr_' ) && 'zakiadworks_dr_tag' !== $key ) {
				$settings[ $key ] = self::plain( $value );
			}
		}

		return $settings;
	}

	private static function plain( $value ) {
		if ( is_array( $value ) && isset( $value['$$type'] ) ) {
			return array_key_exists( 'value', $value ) ? $value['value'] : '';
		}
		return $value;
	}

	private static function is_editing() {
		$plugin = \Elementor\Plugin::$instance;
		return ( $plugin->editor && $plugin->editor->is_edit_mode() ) || ( $plugin->preview && $plugin->preview->is_preview_mode() );
	}
}
