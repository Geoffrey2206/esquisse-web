<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Realisations\Liste;
use EsquisseWeb\Theme\Realisations\TypeRealisation;
use EsquisseWeb\Theme\Support\ElementorTemplate;
use EsquisseWeb\Theme\Support\Accordeon;

/**
 * Feuilles et scripts de la page d'un service (single-esw_service.php).
 * Elementor gratuit n'a pas de Theme Builder : la page est rendue par le
 * thème, et rien ne charge ses assets à sa place.
 *
 * Elle emprunte les feuilles des blocs qu'elle reprend : cartes de
 * l'accueil (autres services), rangées de la page Réalisations (projets
 * du type), accordéon de la FAQ.
 */
final class Gabarits implements Hookable {

	public function register(): void {
		// Après WidgetsManager (10), qui enregistre les handles, et Hello (20).
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 22 );
	}

	public function enqueue(): void {
		$post = is_singular( TypeService::TYPE ) ? get_queried_object() : null;

		// Protégée par mot de passe : la page n'affiche que le formulaire.
		if ( ! $post instanceof \WP_Post || post_password_required( $post ) ) {
			return;
		}

		ElementorTemplate::enqueueStyles( Page::TEMPLATE_APPEL );
		wp_enqueue_style( Page::STYLE );
		wp_enqueue_style( Cartes::STYLE );
		wp_enqueue_script( 'esw-apparition' );

		// Lu une fois ici, une seconde au rendu : métadonnées en cache.
		$service = Service::depuis( $post );

		if ( $service->type_projet && get_term( $service->type_projet, TypeRealisation::TAXONOMIE_TYPE ) instanceof \WP_Term ) {
			wp_enqueue_style( Liste::STYLE );
			wp_enqueue_script( Liste::SCRIPT );
		}

		if ( [] !== $service->formules ) {
			wp_enqueue_script( Page::SCRIPT );
		}

		if ( [] !== $service->questions ) {
			wp_enqueue_style( Accordeon::STYLE );
			wp_enqueue_script( Accordeon::SCRIPT );
		}
	}
}
