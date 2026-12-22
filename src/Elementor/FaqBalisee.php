<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Elementor\Widgets\Faq;
use EsquisseWeb\Theme\Support\BalisageFaq;

/**
 * Balisage FAQPage d'une page Elementor qui porte le widget « Questions
 * fréquentes » (page Services, ou toute page où la cliente le pose).
 *
 * Le graphe Yoast se construit dans le <head>, avant le rendu du contenu,
 * et la page sort souvent du cache d'Elementor : les questions se lisent
 * donc dans les données du document, pas dans le rendu du widget. Un widget
 * dont le répéteur n'a jamais été touché affiche ses questions par défaut :
 * elles sont reprises de la même source.
 *
 * Priorité 20 : un balisage déjà posé (questions propres d'un projet ou d'un
 * service) est gardé. Limites acceptées : un widget posé dans un template
 * ou en widget global n'est pas lu ; un widget masqué à une largeur reste
 * balisé (il est dans la page).
 */
final class FaqBalisee implements Hookable {

	private const PRIORITE = 20;

	public function register(): void {
		add_filter( 'wpseo_schema_webpage', [ $this, 'baliser' ], self::PRIORITE );
	}

	/**
	 * @param mixed $data Nœud WebPage du graphe Yoast.
	 *
	 * @return mixed
	 */
	public function baliser( $data ) {
		// Une entité principale déjà posée par un autre filtre est gardée.
		if ( ! is_array( $data ) || isset( $data['mainEntity'] ) || ! is_singular() || ! class_exists( \Elementor\Plugin::class ) ) {
			return $data;
		}

		$id = (int) get_queried_object_id();

		// Lecture brute (cache objet) avant tout décodage : la plupart des
		// pages n'ont pas de FAQ, et l'arbre Elementor coûte à décoder.
		$brut = get_post_meta( $id, '_elementor_data', true );

		if ( post_password_required( $id ) || ! is_string( $brut ) || ! str_contains( $brut, '"esw-faq"' ) ) {
			return $data;
		}

		$document = \Elementor\Plugin::$instance->documents->get( $id );

		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return $data;
		}

		return BalisageFaq::ajouter( $data, self::questions( (array) $document->get_elements_data() ) );
	}

	/**
	 * Les questions de tous les widgets FAQ de l'arbre, dans l'ordre de la page.
	 *
	 * @param array<int, array<string, mixed>> $elements Éléments Elementor.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function questions( array $elements ): array {
		$questions = [];

		foreach ( $elements as $element ) {
			if ( 'esw-faq' === ( $element['widgetType'] ?? '' ) ) {
				$questions = array_merge( $questions, array_values( (array) ( $element['settings']['questions'] ?? Faq::parDefaut() ) ) );
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$questions = array_merge( $questions, self::questions( $element['elements'] ) );
			}
		}

		return $questions;
	}
}
