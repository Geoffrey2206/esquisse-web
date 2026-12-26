<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

/**
 * Lien vers la page Contact qui emporte le service d'où il part :
 * `/contact/?service=site-vitrine`. ChoixServices coche alors ce service
 * dans le formulaire.
 *
 * Seuls les liens vers la page Contact reçoivent le paramètre : la cliente
 * peut faire pointer un appel ailleurs, il reste alors intact.
 */
final class LienService {

	/** Paramètre d'adresse lu par ChoixServices. */
	public const PARAMETRE = 'service';

	/** Slug de la page Contact. La renommer coupe la présélection, sans erreur. */
	private const PAGE = 'contact';

	private function __construct() {}

	/**
	 * @param string $url  Adresse d'un lien.
	 * @param string $slug Slug du service.
	 */
	private static function pourService( string $url, string $slug ): string {
		if ( '' === $slug || ! self::versContact( $url ) ) {
			return $url;
		}

		return add_query_arg( self::PARAMETRE, rawurlencode( $slug ), $url );
	}

	/**
	 * Même chose pour tous les liens d'un fragment HTML (template d'appel
	 * rendu par Elementor, commun à tous les services).
	 *
	 * @param string $html Balisage.
	 * @param string $slug Slug du service.
	 */
	public static function dansHtml( string $html, string $slug ): string {
		if ( '' === $html || '' === $slug ) {
			return $html;
		}

		$balisage = new \WP_HTML_Tag_Processor( $html );

		while ( $balisage->next_tag( 'a' ) ) {
			$href = $balisage->get_attribute( 'href' );

			if ( is_string( $href ) && self::versContact( $href ) ) {
				// set_attribute() échappe la valeur : esc_url() la doublerait (&#038; → &amp;#038;).
				$balisage->set_attribute( 'href', self::pourService( $href, $slug ) );
			}
		}

		return $balisage->get_updated_html();
	}

	/**
	 * L'adresse mène à la page Contact du site : même hôte (ou adresse
	 * relative), chemin du site suivi du slug, avec ou sans barre finale.
	 *
	 * @param string $url Adresse.
	 */
	private static function versContact( string $url ): bool {
		$cible = wp_parse_url( $url );
		$site  = wp_parse_url( home_url( '/' ) );

		if ( ! is_array( $cible ) || ! is_array( $site ) ) {
			return false;
		}

		if ( isset( $cible['host'] ) && strtolower( $cible['host'] ) !== strtolower( (string) ( $site['host'] ?? '' ) ) ) {
			return false;
		}

		$attendu = trim( ( $site['path'] ?? '' ) . '/' . self::PAGE, '/' );

		return trim( (string) ( $cible['path'] ?? '' ), '/' ) === $attendu;
	}
}
