<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Support\Anneau;
use EsquisseWeb\Theme\Support\Fleche;
use EsquisseWeb\Theme\Support\PhotoRognee;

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

	/** Côté de la photo ronde sur mobile, en px : cercle de 250 px, marge de 9 % de chaque côté (services.css). */
	private const PHOTO_MOBILE = 205;

	private function __construct() {}

	/**
	 * @param Service[] $services   Services, dans l'ordre.
	 * @param string    $lien_texte Texte du lien, suivi d'une flèche ; vide pour aucun.
	 */
	public static function rendre( array $services, string $lien_texte ): string {
		if ( [] === $services ) {
			return '';
		}

		$cartes = '';

		foreach ( array_values( $services ) as $rang => $service ) {
			$cartes .= self::carte( $service, $rang, $lien_texte );
		}

		return '<div class="esw-services">' . $cartes . '</div>';
	}

	/**
	 * Une carte : un lien entier vers la page du service.
	 *
	 * @param Service $service    Le service.
	 * @param int     $rang       Position dans la grille, à partir de 0.
	 * @param string  $lien_texte Texte du lien.
	 */
	private static function carte( Service $service, int $rang, string $lien_texte ): string {
		$cadrage = sprintf(
			'--esw-services-x: %1$s%%; --esw-services-y: %2$s%%; --esw-services-zoom: %3$s;',
			self::nombre( $service->mobile_x ),
			self::nombre( $service->mobile_y ),
			self::nombre( $service->mobile_zoom )
		);

		$aller = '' === $lien_texte
			? ''
			: '<span class="esw-services__aller">' . esc_html( $lien_texte ) . ' <span aria-hidden="true">' . Fleche::DROITE . '</span></span>';

		$pied = '' === $service->mention && '' === $aller
			? ''
			: sprintf( '<span class="esw-services__pied"><span class="esw-services__meta">%1$s</span>%2$s</span>', esc_html( $service->mention ), $aller );

		// Un <a> ne contient que du contenu « phrasé » ou des titres : les
		// blocs sont des <span> mis en forme, pas des <div> ni des <p>.
		return sprintf(
			'<a class="esw-services__carte esw-apparition" href="%1$s" style="%2$s" data-esw-delai="%3$d"><span class="esw-services__cercle">%4$s<span class="esw-services__photo">%5$s</span></span>%6$s<h3 class="esw-services__titre">%7$s</h3>%8$s%9$s</a>',
			esc_url( $service->lien ),
			esc_attr( $cadrage ),
			$rang * self::DECALAGE,
			Anneau::svg( 'esw-services' ),
			self::photo( $service ),
			'' === $service->mot_cle ? '' : '<span class="esw-services__mot-cle">' . esc_html( $service->mot_cle ) . '</span>',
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

		// La photo remplit un cercle : en paysage, il en faut plus large que lui.
		$ratio = PhotoRognee::coefficient( $service->image_id );

		// Sur mobile, le zoom du service fixe la largeur de la photo.
		$mobile = (int) ceil( self::PHOTO_MOBILE * $service->mobile_zoom );

		$img = wp_get_attachment_image(
			$service->image_id,
			'medium_large',
			false,
			[
				'class'   => 'esw-services__image',
				// Cercle de 210 à 300 px en grille.
				'sizes'   => sprintf( '(max-width: 767px) %1$dpx, %2$dpx', (int) ceil( $mobile * $ratio ), (int) ceil( 300 * $ratio ) ),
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
			'<picture><source media="%1$s" srcset="%2$s" sizes="%4$dpx">%3$s</picture>',
			esc_attr( self::MEDIA_MOBILE ),
			esc_attr( (string) $srcset ),
			$img,
			$mobile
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
