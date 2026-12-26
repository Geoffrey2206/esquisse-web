<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Intérieur de la pilule d'appel (bouton-appel.css) : texte, pastille
 * orange fléchée, second texte révélé au survol et au focus.
 *
 * Le même intérieur sert au lien des widgets (trait PiluleAppel) et au
 * bouton d'envoi du formulaire de contact (Formulaires\BoutonEnvoi).
 */
final class Pilule {

	private function __construct() {}

	/**
	 * @param string $texte  Texte, déjà échappé.
	 * @param string $survol Second texte, déjà échappé ; vide sans survol.
	 */
	public static function contenu( string $texte, string $survol ): string {
		return sprintf(
			'<span class="esw-bouton-appel__contenu"><span class="esw-bouton-appel__texte">%1$s</span><span class="esw-bouton-appel__pastille" aria-hidden="true"><span class="esw-bouton-appel__fond"></span><span class="esw-bouton-appel__fleche">' . Fleche::DROITE . '</span></span>%2$s</span>',
			$texte,
			'' === $survol ? '' : sprintf( '<span class="esw-bouton-appel__survol"><span class="screen-reader-text"> — </span>%s</span>', $survol )
		);
	}
}
