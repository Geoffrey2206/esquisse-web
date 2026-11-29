<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * La police de la charte, EB Garamond, servie par le thème et non par Google.
 *
 * Les @font-face vivent dans assets/css/fonts.css, mis en file par
 * AssetsManager. Ce service fait le reste :
 *
 * - il range la famille dans un groupe propre à Elementor : une police d'un
 *   groupe inconnu n'est jamais demandée à Google (Frontend::enqueue_fonts()
 *   ne charge que les types « googlefonts » et « earlyaccess ») ;
 * - il précharge les deux fichiers lus dès le premier écran.
 */
final class BrandFonts implements Hookable {

	private const FAMILY = 'EB Garamond';

	private const GROUP = 'esw';

	/** Fichiers à précharger : texte courant et titres. L'italique attend. */
	private const PRELOAD = [
		'assets/fonts/eb-garamond-latin-400-normal.woff2',
		'assets/fonts/eb-garamond-latin-700-normal.woff2',
	];

	public function register(): void {
		add_filter( 'elementor/fonts/groups', [ $this, 'addGroup' ] );
		add_filter( 'elementor/fonts/additional_fonts', [ $this, 'declareFamily' ] );
		add_filter( 'wp_preload_resources', [ $this, 'preload' ] );
	}

	/**
	 * @param array<string, string> $groups Groupes de polices d'Elementor.
	 * @return array<string, string>
	 */
	public function addGroup( array $groups ): array {
		return [ self::GROUP => 'Esquisse Web' ] + $groups;
	}

	/**
	 * Remplace l'entrée Google d'EB Garamond : Fonts::get_fonts() fusionne par
	 * array_replace(), la clé du thème l'emporte.
	 *
	 * @param array<string, string> $fonts Polices ajoutées, famille => groupe.
	 * @return array<string, string>
	 */
	public function declareFamily( array $fonts ): array {
		$fonts[ self::FAMILY ] = self::GROUP;

		return $fonts;
	}

	/**
	 * @param array<int, array<string, string>> $resources Ressources à précharger.
	 * @return array<int, array<string, string>>
	 */
	public function preload( array $resources ): array {
		foreach ( self::PRELOAD as $chemin ) {
			$resources[] = [
				'href'        => get_stylesheet_directory_uri() . '/' . $chemin,
				'as'          => 'font',
				'type'        => 'font/woff2',
				'crossorigin' => 'anonymous',
			];
		}

		return $resources;
	}
}
