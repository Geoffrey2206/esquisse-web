<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Feuilles et scripts des deux gabarits du thème qui montrent des
 * réalisations : l'archive d'un type (taxonomy-esw_type_realisation.php)
 * et la page projet (single-esw_realisation.php). Elementor gratuit n'a pas de Theme Builder :
 * ces pages sont rendues par le thème, pas par un document Elementor, et
 * rien ne charge leurs assets à leur place.
 *
 * Ce que la cliente doit pouvoir réécrire reste éditable : l'en-tête de
 * l'archive est le nom et la description du type (Réalisations > Types de
 * projet), l'appel de la page projet un template Elementor, retrouvé par
 * son titre comme Header et Footer.
 */
final class Gabarits implements Hookable {

	public function register(): void {
		// Après WidgetsManager (10), qui enregistre les handles, et Hello (20).
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 22 );
	}

	public function enqueue(): void {
		if ( is_tax( TypeRealisation::TAXONOMIE_TYPE ) ) {
			wp_enqueue_style( Liste::STYLE );
			wp_enqueue_script( Liste::SCRIPT );
			wp_enqueue_script( 'esw-apparition' );
			return;
		}

		if ( is_singular( TypeRealisation::TYPE ) ) {
			ElementorTemplate::enqueueStyles( Page::TEMPLATE_APPEL );
			wp_enqueue_style( Page::STYLE );
			wp_enqueue_script( Page::SCRIPT );
			wp_enqueue_script( 'esw-apparition' );
		}
	}
}
