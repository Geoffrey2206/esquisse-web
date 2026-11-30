<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Support\Anneau;

/**
 * Cartes de services à photo ronde (maquette Accueil v5, section
 * #services) : la grille du widget « Services de l'accueil », reprise sous
 * « Les autres services » sur la page d'un service. Feuille services.css.
 *
 * Chaque carte est un lien vers la page du service, et apparaît au
 * défilement (apparition.js), décalée de 100 ms sur la précédente. Le
 * cadrage mobile de la photo (champs du service) est posé en propriétés
 * CSS sur la carte.
 */
final class Cartes {

	public const STYLE = 'esw-services';

	/** Point de rupture mobile d'Elementor : cartes en liste, photo à moitié sortie. */
	private const MEDIA_MOBILE = '(max-width: 767px)';

	/** Décalage d'apparition entre deux cartes, en millisecondes. */
	private const DECALAGE = 100;

	private function __construct() {}

	/**
	 * @param Service[] $services   Services, dans l'ordre.
	 * @param string    $lien_texte Texte du lien, suivi d'une flèche ; vide pour aucun.
	 * @param string    $titre      Balise du nom : h3 sous un h2 de section.
	 */
	public static function rendre( array $services, string $lien_texte, string $titre = 'h3' ): string {
		if ( [] === $services ) {
			return '';
		}

		$titre  = in_array( $titre, [ 'h2', 'h3', 'h4' ], true ) ? $titre : 'h3';
		$cartes = '';

		foreach ( array_values( $services ) as $rang => $service ) {
			$cartes .= self::carte( $service, $rang, $lien_texte, $titre );
		}

		return '<div class="esw-services">' . $cartes . '</div>';
	}

	/**
	 * Une carte : un lien entier vers la page du service.
	 *
	 * @param Service $service    Le service.
	 * @param int     $rang       Position dans la grille, à partir de 0.
	 * @param string  $lien_texte Texte du lien.
	 * @param string  $titre      Balise du nom.
	 */
	private static function carte( Service $service, int $rang, string $lien_texte, string $titre ): string {
		$cadrage = sprintf(
			'--esw-services-x: %1$s%%; --esw-services-y: %2$s%%; --esw-services-zoom: %3$s;',
			self::nombre( $service->mobile_x ),
			self::nombre( $service->mobile_y ),
			self::nombre( $service->mobile_zoom )
		);

		$aller = '' === $lien_texte
			? ''
			: '<span class="esw-services__aller">' . esc_html( $lien_texte ) . ' <span aria-hidden="true">→</span></span>';

		$pied = '' === $service->mention && '' === $aller
			? ''
			: sprintf( '<span class="esw-services__pied"><span class="esw-services__meta">%1$s</span>%2$s</span>', esc_html( $service->mention ), $aller );

		// Un <a> ne contient que du contenu « phrasé » ou des titres : les
		// blocs sont des <span> mis en forme, pas des <div> ni des <p>.
		return sprintf(
			'<a class="esw-services__carte esw-apparition" href="%1$s" style="%2$s" data-esw-delai="%3$d"><span class="esw-services__cercle">%4$s<span class="esw-services__photo">%5$s</span></span>%6$s<%7$s class="esw-services__titre">%8$s</%7$s>%9$s%10$s</a>',
			esc_url( $service->lien ),
			esc_attr( $cadrage ),
			$rang * self::DECALAGE,
			Anneau::svg( 'esw-services' ),
			self::photo( $service ),
			'' === $service->mot_cle ? '' : '<span class="esw-services__mot-cle">' . esc_html( $service->mot_cle ) . '</span>',
			$titre,
			esc_html( $service->nom ),
			'' === $service->resume ? '' : '<span class="esw-services__texte">' . esc_html( $service->resume ) . '</span>',
			$pied
		);
	}

	/**
	 * Photo de la carte, et sa version mobile en <source>. Toujours sous la
	 * ligne de flottaison : chargement différé, forcé.
	 *
	 * @param Service $service Le service.
	 */
	private static function photo( Service $service ): string {
		if ( ! $service->image_id ) {
			return '';
		}

		$img = wp_get_attachment_image(
			$service->image_id,
			'medium_large',
			false,
			[
				'class'   => 'esw-services__image',
				// Cercle de 210 px environ en grille, photo de 250 px agrandie sur mobile.
				'sizes'   => '(max-width: 767px) 320px, 260px',
				// Décorative : le nom, dans le même lien, la nomme déjà.
				'alt'     => '',
				// WordPress épargnerait la première, la prenant pour une image de tête.
				'loading' => 'lazy',
			]
		);

		$srcset = $service->image_mobile ? wp_get_attachment_image_srcset( $service->image_mobile, 'medium_large' ) : '';

		if ( $service->image_mobile && ! $srcset ) {
			$srcset = wp_get_attachment_image_url( $service->image_mobile, 'medium_large' );
		}

		if ( ! $srcset ) {
			return $img;
		}

		return sprintf(
			'<picture><source media="%1$s" srcset="%2$s" sizes="320px">%3$s</picture>',
			esc_attr( self::MEDIA_MOBILE ),
			esc_attr( (string) $srcset ),
			$img
		);
	}

	/**
	 * Un nombre pour une propriété CSS : point décimal, sans zéros inutiles.
	 *
	 * @param float $valeur Valeur.
	 */
	private static function nombre( float $valeur ): string {
		return rtrim( rtrim( number_format( $valeur, 2, '.', '' ), '0' ), '.' );
	}
}
