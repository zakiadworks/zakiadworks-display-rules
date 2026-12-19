<?php
/**
 * Reads conditions that were saved on a page by the "Dynamic Conditions" plugin (setting keys
 * prefixed with dynamicconditions_), so those pages keep working after switching.
 *
 * Only the saved setting names and values are read. Nothing is written back.
 * Not covered in 0.1: the "days" and "months" compare types, and the layout extras
 * (hide wrapper, hide other elements, resize columns). Elements using those render normally.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Legacy {

	/**
	 * Off unless a site switches it on:
	 * add_filter( 'zakiadworks_display_rules_read_dynamic_conditions', '__return_true' );
	 */
	public static function enabled() {
		return (bool) apply_filters( 'zakiadworks_display_rules_read_dynamic_conditions', false );
	}

	/**
	 * @return bool|null True = render, false = do not render, null = no legacy condition here.
	 */
	public static function decide( $element ) {
		if ( ! self::enabled() ) {
			return null;
		}

		// While the original plugin is active it handles its own conditions.
		if ( defined( 'DynamicConditions_VERSION' ) || defined( 'DYNAMICCONDITIONS_VERSION' ) || class_exists( '\DynamicConditions\Lib\DynamicConditions' ) ) {
			return null;
		}

		$raw     = (array) $element->get_data( 'settings' );
		$dynamic = isset( $raw['__dynamic__']['dynamicconditions_dynamic'] ) ? $raw['__dynamic__']['dynamicconditions_dynamic'] : '';
		if ( '' === $dynamic ) {
			return null;
		}

		$type = isset( $raw['dynamicconditions_type'] ) ? $raw['dynamicconditions_type'] : 'default';
		$map  = array(
			'default'   => 'text',
			'int'       => 'number',
			'date'      => 'date',
			'strtotime' => 'date',
		);
		if ( ! isset( $map[ $type ] ) ) {
			return null;
		}

		$operator = isset( $raw['dynamicconditions_condition'] ) ? $raw['dynamicconditions_condition'] : 'empty';
		if ( is_array( $operator ) ) {
			$operator = (string) reset( $operator );
		}
		if ( 'in_array' === $operator ) {
			$operator = 'in_list';
		}
		if ( 'in_array_contains' === $operator ) {
			return null;
		}

		$actual = self::resolve_tag( $dynamic );
		if ( null === $actual ) {
			return null;
		}

		$value  = isset( $raw['dynamicconditions_value'] ) ? $raw['dynamicconditions_value'] : '';
		$value2 = isset( $raw['dynamicconditions_value2'] ) ? $raw['dynamicconditions_value2'] : '';
		if ( 'date' === $type ) {
			$value  = isset( $raw['dynamicconditions_date_value'] ) ? $raw['dynamicconditions_date_value'] : $value;
			$value2 = isset( $raw['dynamicconditions_date_value2'] ) ? $raw['dynamicconditions_date_value2'] : $value2;
		}

		$met  = Zakiadworks_Display_Rules_Evaluator::matches( $actual, $operator, $value, $value2, $map[ $type ] );
		$hide = ! isset( $raw['dynamicconditions_visibility'] ) || 'hide' === $raw['dynamicconditions_visibility'];

		return $hide ? ! $met : $met;
	}

	/**
	 * Asks Elementor to turn a saved dynamic tag into its current value.
	 *
	 * @return mixed|null Null when the tag cannot be resolved (for example Elementor Pro is not active).
	 */
	private static function resolve_tag( $tag_text ) {
		$manager = \Elementor\Plugin::$instance->dynamic_tags;
		if ( ! $manager || ! is_string( $tag_text ) ) {
			return null;
		}

		try {
			$data = $manager->tag_text_to_tag_data( $tag_text );
			if ( ! $data || ! $manager->get_tag_info( $data['name'] ) ) {
				return null;
			}
			return $manager->get_tag_data_content( $data['id'], $data['name'], $data['settings'] );
		} catch ( \Throwable $e ) {
			return null;
		}
	}
}
