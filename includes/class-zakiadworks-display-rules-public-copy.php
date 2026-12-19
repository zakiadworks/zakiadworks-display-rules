<?php
/**
 * Elementor keeps extra copies of a page's text outside the rendered page: a plain-text copy in
 * post_content (used by excerpts, search, feeds and the REST API) and, when enabled, a Markdown
 * version. Those copies are the same for every visitor, so an element with a condition is left
 * out of them altogether.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Public_Copy {

	private static $busy = false;

	public static function register() {
		add_action( 'elementor/document/after_save', array( __CLASS__, 'rewrite_plain_text' ), 99, 1 );
		add_filter( 'elementor/agents/markdown/extractors', array( __CLASS__, 'add_markdown_extractor' ) );
	}

	/**
	 * True when the element itself carries a condition (ours, or one saved by Dynamic Conditions).
	 */
	public static function element_has_condition( $element ) {
		if ( ! is_array( $element ) || empty( $element['settings'] ) || ! is_array( $element['settings'] ) ) {
			return false;
		}

		$settings = $element['settings'];

		if ( isset( $settings['zakiadworks_dr_enabled'] ) ) {
			$enabled = $settings['zakiadworks_dr_enabled'];
			if ( is_array( $enabled ) && isset( $enabled['$$type'] ) ) {
				$enabled = isset( $enabled['value'] ) ? $enabled['value'] : '';
			}
			if ( 'yes' === $enabled ) {
				return true;
			}
		}

		return Zakiadworks_Display_Rules_Legacy::enabled() && ! empty( $settings['__dynamic__']['dynamicconditions_dynamic'] );
	}

	public static function has_condition( $elements ) {
		foreach ( (array) $elements as $element ) {
			if ( self::element_has_condition( $element ) ) {
				return true;
			}
			if ( ! empty( $element['elements'] ) && self::has_condition( $element['elements'] ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Returns the elements without any element that has a condition (and without its children).
	 */
	public static function strip( $elements ) {
		$kept = array();
		foreach ( (array) $elements as $element ) {
			if ( ! is_array( $element ) || self::element_has_condition( $element ) ) {
				continue;
			}
			if ( ! empty( $element['elements'] ) ) {
				$element['elements'] = self::strip( $element['elements'] );
			}
			$kept[] = $element;
		}
		return $kept;
	}

	public static function rewrite_plain_text( $document ) {
		if ( self::$busy || ! is_object( $document ) || ! method_exists( $document, 'get_elements_data' ) ) {
			return;
		}

		$post = $document->get_post();
		if ( ! $post ) {
			return;
		}

		$elements = $document->get_elements_data();
		if ( ! self::has_condition( $elements ) ) {
			return;
		}

		$plugin = \Elementor\Plugin::$instance;
		$tags   = $plugin->dynamic_tags;
		$mode   = $tags->get_parsing_mode();
		$tags->set_parsing_mode( \Elementor\Core\DynamicTags\Manager::MODE_REMOVE );
		$text = $plugin->db->get_plain_text_from_data( self::strip( $elements ) );
		$tags->set_parsing_mode( $mode );

		// Read the stored copy afresh: the document's own post object can predate this save.
		if ( $text === get_post_field( 'post_content', $post->ID, 'raw' ) ) {
			return;
		}

		self::$busy = true;
		$revisions  = has_action( 'post_updated', 'wp_save_post_revision' );
		if ( false !== $revisions ) {
			remove_action( 'post_updated', 'wp_save_post_revision', $revisions );
		}

		wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => wp_slash( $text ),
			)
		);

		if ( false !== $revisions ) {
			add_action( 'post_updated', 'wp_save_post_revision', $revisions, 1 );
		}
		self::$busy = false;
	}

	public static function add_markdown_extractor( $extractors ) {
		if ( ! is_array( $extractors ) || ! interface_exists( '\Elementor\Modules\Agents\Components\Readability\Extractors\Extractor_Interface' ) ) {
			return $extractors;
		}

		require_once ZAKIADWORKS_DISPLAY_RULES_DIR . 'includes/class-zakiadworks-display-rules-markdown-extractor.php';

		// Take the place of Elementor's own extractor. If it stayed in the list, a page whose
		// public part is very short would fall through to it and expose the hidden elements.
		$kept = array();
		foreach ( $extractors as $extractor ) {
			if ( is_object( $extractor ) && method_exists( $extractor, 'get_id' ) && 'elementor' === $extractor->get_id() ) {
				continue;
			}
			$kept[] = $extractor;
		}
		$kept[] = new Zakiadworks_Display_Rules_Markdown_Extractor();

		return $kept;
	}
}
