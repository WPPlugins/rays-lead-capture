<?php
/**
 * Lazy template definition loader.
 *
 * @package RaysLead
 */

namespace RaysLead\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Loads full template definitions only when a specific template is requested.
 */
final class TemplateDefinitionLoader {

	/**
	 * Catalogue index.
	 *
	 * @var TemplateCatalogIndex
	 */
	private TemplateCatalogIndex $catalog;

	/**
	 * Loaded definition batches.
	 *
	 * @var array<string, array<array-key, mixed>>
	 */
	private array $batches = array();

	/**
	 * Constructor.
	 *
	 * @param TemplateCatalogIndex $catalog Catalogue index.
	 */
	public function __construct(
		TemplateCatalogIndex $catalog
	) {

		$this->catalog = $catalog;
	}

	/**
	 * Load one full template definition.
	 *
	 * @param string $template_id Template ID.
	 * @return array<array-key, mixed>|null
	 */
	public function load(
		string $template_id
	): ?array {

		$template_id = sanitize_key(
			$template_id
		);

		if ( '' === $template_id ) {
			return null;
		}

		$item = $this->catalog->get(
			$template_id
		);

		if ( null === $item ) {
			return null;
		}

		/*
		 * Graphics templates use template.json as their source of truth.
		 *
		 * The adapter translates that JSON into the existing Template model
		 * shape so the Campaign Builder can continue using the same content
		 * override and persistence APIs.
		 */
		if ( ! empty( $item['config_file'] ) ) {

			$relative_config = ltrim(
				\RaysLead\Core\InputValue::text( $item['config_file'] ),
				'/\\'
			);

			$config_file = RAYSLEAD_PLUGIN_PATH . $relative_config;

			return \RaysLead\Templates\Graphics\GraphicTemplateDefinitionAdapter::load(
				$config_file,
				$item,
				$template_id
			);
		}

		if ( empty( $item['definition_file'] ) ) {
			return null;
		}

		$relative_file = ltrim(
			\RaysLead\Core\InputValue::text( $item['definition_file'] ),
			'/\\'
		);

		$file = __DIR__ . '/Data/' . $relative_file;

		if ( ! isset( $this->batches[ $file ] ) ) {

			if ( ! file_exists( $file ) ) {
				return null;
			}

			$definitions = require $file;

			$this->batches[ $file ] = is_array( $definitions )
				? $definitions
				: array();
		}

		if (
			! isset( $this->batches[ $file ][ $template_id ] )
			|| ! is_array(
				$this->batches[ $file ][ $template_id ]
			)
		) {
			return null;
		}

		$definition = $this->batches[ $file ][ $template_id ];

		$definition_id = isset( $definition['id'] )
			? sanitize_key(
				\RaysLead\Core\InputValue::text( $definition['id'] )
			)
			: '';

		if ( $template_id !== $definition_id ) {
			return null;
		}

		return $definition;
	}
}
