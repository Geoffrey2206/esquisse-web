<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\BalisageFaq;

/**
 * Balisage FAQPage de la page d'un service, depuis ses questions propres
 * (onglet « Questions » de la fiche), comme la page d'un projet. Sans
 * question remplie, rien n'est balisé ; une page protégée par mot de passe
 * n'affiche rien, et ne balise rien.
 */
final class Questions implements Hookable {

	public function register(): void {
		add_filter( 'wpseo_schema_webpage', [ $this, 'baliser' ] );
	}

	/**
	 * @param mixed $data Nœud WebPage du graphe Yoast.
	 *
	 * @return mixed
	 */
	public function baliser( $data ) {
		$post = is_singular( TypeService::TYPE ) ? get_queried_object() : null;

		// Une entité principale déjà posée par un autre filtre est gardée.
		if ( ! is_array( $data ) || isset( $data['mainEntity'] ) || ! $post instanceof \WP_Post || post_password_required( $post ) ) {
			return $data;
		}

		return BalisageFaq::ajouter( $data, Service::depuis( $post )->questions );
	}
}
