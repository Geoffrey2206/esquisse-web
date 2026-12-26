<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\Accordeon;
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
 * son titre comme Header et Footer. Cet appel remplace celui du pied de
 * page, qui n'est pas rendu sous lui (filtre esw_footer_sans_appel).
 */
final class Gabarits implements Hookable {

	public function register(): void {
		// Après WidgetsManager (10), qui enregistre les handles, et Hello (20).
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 22 );
		add_filter( 'esw_footer_sans_appel', [ $this, 'sansAppelDuPied' ] );
	}

	/**
	 * Pas d'appel du pied de page sous « Un projet similaire ? » ; sans ce
	 * template (supprimé, renommé, en brouillon), le pied de page garde le
	 * sien : la page n'est jamais sans appel.
	 *
	 * @param bool $sans_appel Décision du réglage de la page.
	 */
	public function sansAppelDuPied( bool $sans_appel ): bool {
		return $sans_appel
			|| ( is_singular( TypeRealisation::TYPE ) && null !== ElementorTemplate::findIdByTitle( Page::TEMPLATE_APPEL ) );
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

			$fiche = Fiche::depuis( (int) get_queried_object_id() );

			if ( [] !== $fiche->questions ) {
				wp_enqueue_style( Accordeon::STYLE );
				wp_enqueue_script( Accordeon::SCRIPT );
			}

			if ( [] !== $fiche->captures ) {
				wp_enqueue_style( Visionneuse::STYLE );
				wp_enqueue_script( Visionneuse::SCRIPT );
			}
		}
	}
}
