<?php
/**
 * Builds Elementor's Markdown version of a page without the elements that have a condition.
 * It replaces Elementor's own extractor and gives the same result for pages without conditions.
 * Loaded only when Elementor's Markdown feature (and its extractor interface) exists.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Zakiadworks_Display_Rules_Markdown_Extractor implements \Elementor\Modules\Agents\Components\Readability\Extractors\Extractor_Interface {

	public function can_handle( \WP_Post $post ): bool {
		$document = \Elementor\Plugin::$instance->documents->get( $post->ID );

		return $document && $document->is_built_with_elementor();
	}

	public function extract( \WP_Post $post ): string {
		try {
			$document = \Elementor\Plugin::$instance->documents->get( $post->ID );
			if ( ! $document ) {
				return '';
			}

			$elements = Zakiadworks_Display_Rules_Public_Copy::strip( $document->get_elements_data() );
			$render   = static function () use ( $elements ) {
				return ( new \Elementor\Modules\MarkdownRender\Markdown_Renderer() )->render_elements_data( $elements );
			};

			if ( class_exists( '\Elementor\Modules\MarkdownRender\Module' ) && method_exists( '\Elementor\Modules\MarkdownRender\Module', 'execute_while_rendering_markdown' ) ) {
				return (string) \Elementor\Modules\MarkdownRender\Module::execute_while_rendering_markdown( $render );
			}

			return (string) $render();
		} catch ( \Throwable $e ) {
			return '';
		}
	}

	public function get_id(): string {
		// Same id as the extractor it replaces, so Elementor's "elementor_only" setting keeps working.
		return 'elementor';
	}

	public function get_priority(): int {
		return 10;
	}
}
