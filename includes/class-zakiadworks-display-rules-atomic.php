<?php
/**
 * Adds the same condition settings to Elementor's Atomic elements (Elementor 4 editor),
 * which do not use the classic Advanced tab.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Modules\AtomicWidgets\Controls\Section;
use Elementor\Modules\AtomicWidgets\Controls\Types\Select_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Text_Control;
use Elementor\Modules\AtomicWidgets\PropTypes\Primitives\String_Prop_Type;

class Zakiadworks_Display_Rules_Atomic {

	public static function register() {
		if ( ! self::available() ) {
			return;
		}
		add_filter( 'elementor/atomic-widgets/props-schema', array( __CLASS__, 'add_props' ) );
		add_filter( 'elementor/atomic-widgets/controls', array( __CLASS__, 'add_controls' ), 20, 1 );
	}

	private static function available() {
		return class_exists( Section::class )
			&& class_exists( Select_Control::class )
			&& class_exists( Text_Control::class )
			&& class_exists( String_Prop_Type::class );
	}

	/**
	 * Atomic container types whose rendering can be skipped. Atomic widgets use the "widget" type.
	 */
	public static function container_types() {
		return (array) apply_filters( 'zakiadworks_display_rules_atomic_container_types', array( 'e-div-block', 'e-flexbox' ) );
	}

	public static function add_props( $schema ) {
		if ( ! is_array( $schema ) ) {
			return $schema;
		}

		$props = array(
			'zakiadworks_dr_enabled'  => String_Prop_Type::make()->enum( array( 'no', 'yes' ) )->default( 'no' ),
			'zakiadworks_dr_action'   => String_Prop_Type::make()->enum( array( 'show', 'hide' ) )->default( 'show' ),
			'zakiadworks_dr_source'   => String_Prop_Type::make()->enum( self::atomic_sources() )->default( 'meta' ),
			'zakiadworks_dr_key'      => String_Prop_Type::make()->default( '' ),
			'zakiadworks_dr_operator' => String_Prop_Type::make()->enum( array_keys( Zakiadworks_Display_Rules_Controls::operators() ) )->default( 'not_empty' ),
			'zakiadworks_dr_type'     => String_Prop_Type::make()->enum( array( 'text', 'number', 'date' ) )->default( 'text' ),
			'zakiadworks_dr_value'    => String_Prop_Type::make()->default( '' ),
			'zakiadworks_dr_value2'   => String_Prop_Type::make()->default( '' ),
		);

		foreach ( $props as $key => $prop ) {
			if ( ! isset( $schema[ $key ] ) ) {
				$schema[ $key ] = $prop;
			}
		}

		return $schema;
	}

	public static function add_controls( $controls ) {
		if ( ! is_array( $controls ) ) {
			return $controls;
		}

		$sources = Zakiadworks_Display_Rules_Controls::sources();
		unset( $sources['tag'] );

		$controls[] = Section::make()
			->set_label( __( 'Display Rules', 'zakiadworks-display-rules' ) )
			->set_id( 'zakiadworks-display-rules' )
			->set_items(
				array(
					Select_Control::bind_to( 'zakiadworks_dr_enabled' )
						->set_options(
							self::options(
								array(
									'no'  => __( 'Off', 'zakiadworks-display-rules' ),
									'yes' => __( 'On', 'zakiadworks-display-rules' ),
								)
							)
						)
						->set_label( __( 'Use a condition', 'zakiadworks-display-rules' ) ),
					Select_Control::bind_to( 'zakiadworks_dr_action' )
						->set_options(
							self::options(
								array(
									'show' => __( 'Show', 'zakiadworks-display-rules' ),
									'hide' => __( 'Hide', 'zakiadworks-display-rules' ),
								)
							)
						)
						->set_label( __( 'When the condition is met', 'zakiadworks-display-rules' ) ),
					Select_Control::bind_to( 'zakiadworks_dr_source' )
						->set_options( self::options( $sources ) )
						->set_label( __( 'Check', 'zakiadworks-display-rules' ) ),
					Text_Control::bind_to( 'zakiadworks_dr_key' )
						->set_placeholder( 'price' )
						->set_label( __( 'Field or parameter name', 'zakiadworks-display-rules' ) ),
					Select_Control::bind_to( 'zakiadworks_dr_operator' )
						->set_options( self::options( Zakiadworks_Display_Rules_Controls::operators() ) )
						->set_label( __( 'Condition', 'zakiadworks-display-rules' ) ),
					Select_Control::bind_to( 'zakiadworks_dr_type' )
						->set_options(
							self::options(
								array(
									'text'   => __( 'Text', 'zakiadworks-display-rules' ),
									'number' => __( 'Number', 'zakiadworks-display-rules' ),
									'date'   => __( 'Date', 'zakiadworks-display-rules' ),
								)
							)
						)
						->set_label( __( 'Compare as', 'zakiadworks-display-rules' ) ),
					Text_Control::bind_to( 'zakiadworks_dr_value' )
						->set_label( __( 'Value', 'zakiadworks-display-rules' ) ),
					Text_Control::bind_to( 'zakiadworks_dr_value2' )
						->set_label( __( 'Second value (for "between")', 'zakiadworks-display-rules' ) ),
				)
			);

		return $controls;
	}

	private static function atomic_sources() {
		$sources = Zakiadworks_Display_Rules_Controls::sources();
		unset( $sources['tag'] );
		return array_keys( $sources );
	}

	private static function options( array $pairs ) {
		$options = array();
		foreach ( $pairs as $value => $label ) {
			$options[] = array(
				'value' => (string) $value,
				'label' => $label,
			);
		}
		return $options;
	}
}
