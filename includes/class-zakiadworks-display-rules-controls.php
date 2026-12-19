<?php
/**
 * Adds the "Display Rules" panel to the Advanced tab of widgets, sections, columns and containers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Zakiadworks_Display_Rules_Controls {

	public static function register() {
		$hooks = array(
			'elementor/element/common/_section_style/after_section_end',
			'elementor/element/section/section_advanced/after_section_end',
			'elementor/element/column/section_advanced/after_section_end',
			'elementor/element/container/section_layout/after_section_end',
		);
		foreach ( $hooks as $hook ) {
			add_action( $hook, array( __CLASS__, 'add_controls' ), 10, 1 );
		}
	}

	public static function sources() {
		return array(
			'tag'     => __( 'Dynamic tag (Elementor Pro)', 'zakiadworks-display-rules' ),
			'meta'    => __( 'Custom field of this post', 'zakiadworks-display-rules' ),
			'login'   => __( 'Visitor is logged in', 'zakiadworks-display-rules' ),
			'role'    => __( 'User role', 'zakiadworks-display-rules' ),
			'query'   => __( 'URL parameter', 'zakiadworks-display-rules' ),
			'date'    => __( 'Current date and time', 'zakiadworks-display-rules' ),
			'weekday' => __( 'Day of the week (1 = Monday)', 'zakiadworks-display-rules' ),
		);
	}

	public static function operators() {
		return array(
			'not_empty'    => __( 'Is not empty', 'zakiadworks-display-rules' ),
			'empty'        => __( 'Is empty', 'zakiadworks-display-rules' ),
			'equal'        => __( 'Is equal to', 'zakiadworks-display-rules' ),
			'not_equal'    => __( 'Is not equal to', 'zakiadworks-display-rules' ),
			'contains'     => __( 'Contains', 'zakiadworks-display-rules' ),
			'not_contains' => __( 'Does not contain', 'zakiadworks-display-rules' ),
			'in_list'      => __( 'Is one of (comma separated)', 'zakiadworks-display-rules' ),
			'less'         => __( 'Is less than / before', 'zakiadworks-display-rules' ),
			'greater'      => __( 'Is greater than / after', 'zakiadworks-display-rules' ),
			'between'      => __( 'Is between', 'zakiadworks-display-rules' ),
		);
	}

	public static function add_controls( $element ) {
		$element->start_controls_section(
			'zakiadworks_dr_section',
			array(
				'label' => __( 'Display Rules', 'zakiadworks-display-rules' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);

		$element->add_control(
			'zakiadworks_dr_enabled',
			array(
				'label'        => __( 'Use a condition', 'zakiadworks-display-rules' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$on = array( 'zakiadworks_dr_enabled' => 'yes' );

		$element->add_control(
			'zakiadworks_dr_action',
			array(
				'label'     => __( 'When the condition is met', 'zakiadworks-display-rules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'show',
				'options'   => array(
					'show' => __( 'Show', 'zakiadworks-display-rules' ),
					'hide' => __( 'Hide', 'zakiadworks-display-rules' ),
				),
				'condition' => $on,
			)
		);

		$element->add_control(
			'zakiadworks_dr_source',
			array(
				'label'     => __( 'Check', 'zakiadworks-display-rules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'meta',
				'options'   => self::sources(),
				'condition' => $on,
			)
		);

		$element->add_control(
			'zakiadworks_dr_tag',
			array(
				'label'       => __( 'Dynamic tag', 'zakiadworks-display-rules' ),
				'ai'          => array( 'active' => false ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'label_block' => true,
				'condition'   => $on + array( 'zakiadworks_dr_source' => 'tag' ),
			)
		);

		$element->add_control(
			'zakiadworks_dr_key',
			array(
				'label'       => __( 'Field or parameter name', 'zakiadworks-display-rules' ),
				'ai'          => array( 'active' => false ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'price',
				'condition'   => $on + array( 'zakiadworks_dr_source' => array( 'meta', 'query' ) ),
			)
		);

		$element->add_control(
			'zakiadworks_dr_operator',
			array(
				'label'     => __( 'Condition', 'zakiadworks-display-rules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'not_empty',
				'options'   => self::operators(),
				'condition' => $on,
			)
		);

		$element->add_control(
			'zakiadworks_dr_type',
			array(
				'label'     => __( 'Compare as', 'zakiadworks-display-rules' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'text',
				'options'   => array(
					'text'   => __( 'Text', 'zakiadworks-display-rules' ),
					'number' => __( 'Number', 'zakiadworks-display-rules' ),
					'date'   => __( 'Date', 'zakiadworks-display-rules' ),
				),
				'condition' => $on + array( 'zakiadworks_dr_operator' => array( 'equal', 'not_equal', 'less', 'greater', 'between' ) ),
			)
		);

		$element->add_control(
			'zakiadworks_dr_value',
			array(
				'label'       => __( 'Value', 'zakiadworks-display-rules' ),
				'ai'          => array( 'active' => false ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'condition'   => $on + array( 'zakiadworks_dr_operator!' => array( 'empty', 'not_empty' ) ),
			)
		);

		$element->add_control(
			'zakiadworks_dr_value2',
			array(
				'label'       => __( 'Second value', 'zakiadworks-display-rules' ),
				'ai'          => array( 'active' => false ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'condition'   => $on + array( 'zakiadworks_dr_operator' => 'between' ),
			)
		);

		$element->end_controls_section();
	}
}
