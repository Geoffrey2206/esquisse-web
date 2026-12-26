<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Support\Fleche;

/**
 * La visionneuse de la galerie « En images » : une capture en plein écran,
 * agrandie d'un appui. Un <dialog> modal natif : Échap et le geste retour du
 * téléphone le ferment, le focus y reste et revient au bouton d'ouverture.
 *
 * Rien n'est visible sans JS : le bouton est rendu masqué, visionneuse.js
 * le révèle et lit les captures dans la galerie (data-esw-grande).
 */
final class Visionneuse {

	public const STYLE = 'esw-visionneuse';

	public const SCRIPT = 'esw-visionneuse';

	private function __construct() {}

	/** Le bouton posé sur la capture ; un appui sur la capture fait de même. */
	public static function bouton(): string {
		return sprintf(
			'<button type="button" class="esw-visionneuse-ouvrir" aria-haspopup="dialog" hidden>%1$s<span class="screen-reader-text">%2$s</span></button>',
			self::icone( '<path d="M14 4h6v6M20 4l-7 7M10 20H4v-6M4 20l7-7"/>' ),
			esc_html__( 'Voir la capture en grand', 'esquisse-web' )
		);
	}

	/**
	 * Attributs d'une capture : son image d'origine et ses dimensions.
	 *
	 * @param int $image Média.
	 */
	public static function attributs( int $image ): string {
		$source = wp_get_attachment_image_src( $image, 'full' );

		if ( ! $source ) {
			return '';
		}

		return sprintf(
			' data-esw-grande="%1$s" data-esw-largeur="%2$d" data-esw-hauteur="%3$d"',
			esc_url( $source[0] ),
			(int) $source[1],
			(int) $source[2]
		);
	}

	/**
	 * @param int $n Nombre de captures : une seule, pas de flèches.
	 */
	public static function rendre( int $n ): string {
		$fleches = $n < 2 ? '' : sprintf(
			'<div class="esw-visionneuse__fleches"><button type="button" class="esw-visionneuse__bouton" data-esw-pas="-1"><span aria-hidden="true">' . Fleche::GAUCHE . '</span><span class="screen-reader-text">%1$s</span></button><button type="button" class="esw-visionneuse__bouton" data-esw-pas="1"><span aria-hidden="true">' . Fleche::DROITE . '</span><span class="screen-reader-text">%2$s</span></button></div>',
			esc_html__( 'Capture précédente', 'esquisse-web' ),
			esc_html__( 'Capture suivante', 'esquisse-web' )
		);

		return sprintf(
			'<dialog class="esw-visionneuse" aria-label="%1$s"><div class="esw-visionneuse__haut"><span class="esw-visionneuse__compte"></span><button type="button" class="esw-visionneuse__bouton esw-visionneuse__zoom" aria-pressed="false">%2$s<span class="screen-reader-text">%3$s</span></button><button type="button" class="esw-visionneuse__bouton esw-visionneuse__fermer">%4$s<span class="screen-reader-text">%5$s</span></button></div><div class="esw-visionneuse__scene" role="group" aria-label="%7$s"><img class="esw-visionneuse__image" alt="" decoding="async"></div><div class="esw-visionneuse__bas"><p class="esw-visionneuse__legende" role="status"></p>%6$s</div></dialog>',
			esc_attr__( 'Capture en grand', 'esquisse-web' ),
			self::icone( '<circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21M7.5 10.5h6"/><path class="esw-visionneuse__plus" d="M10.5 7.5v6"/>' ),
			esc_html__( 'Agrandir', 'esquisse-web' ),
			self::icone( '<path d="M5 5l14 14M19 5L5 19"/>' ),
			esc_html__( 'Fermer', 'esquisse-web' ),
			$fleches,
			esc_attr__( 'Capture, à déplacer avec les flèches une fois agrandie', 'esquisse-web' )
		);
	}

	/**
	 * @param string $traces Tracés du thème, jamais une saisie.
	 */
	private static function icone( string $traces ): string {
		return '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">' . $traces . '</svg>';
	}
}
