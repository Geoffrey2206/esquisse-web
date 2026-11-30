<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\Pilule;

/**
 * Balise Contact Form 7 `[esw_envoi "Texte" "Second texte"]` : le bouton
 * d'envoi en pilule d'appel, comme le bouton du pied de page.
 *
 * La balise `[submit]` de CF7 rend un <input>, qui ne peut rien contenir :
 * ni pastille, ni second texte. Les deux textes restent saisis dans le
 * gabarit du formulaire, donc modifiables dans l'admin de CF7.
 *
 * La feuille et le script de la pilule (esw-bouton-appel) sont déclarés par
 * le widget Formulaire de contact, qui rend le formulaire.
 */
final class BoutonEnvoi implements Hookable {

	public const BALISE = 'esw_envoi';

	public function register(): void {
		add_action( 'wpcf7_init', [ $this, 'enregistrer' ] );
	}

	public function enregistrer(): void {
		wpcf7_add_form_tag( self::BALISE, [ $this, 'rendre' ] );
	}

	/**
	 * @param \WPCF7_FormTag $balise Balise analysée.
	 */
	public function rendre( $balise ): string {
		$valeurs = array_values( (array) $balise->values );
		$texte   = trim( (string) ( $valeurs[0] ?? '' ) );
		$survol  = trim( (string) ( $valeurs[1] ?? '' ) );

		if ( '' === $texte ) {
			$texte = __( 'Envoyer', 'esquisse-web' );
		}

		return sprintf(
			'<button type="submit" class="%1$s">%2$s</button>',
			esc_attr( $balise->get_class_option( 'wpcf7-submit esw-bouton-appel esw-bouton-appel--envoi' ) ),
			Pilule::contenu( esc_html( $texte ), '' === $survol ? '' : esc_html( $survol ) )
		);
	}
}
