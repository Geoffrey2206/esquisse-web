<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use WPCF7_ContactForm;

/**
 * Coupe la mise en forme automatique de Contact Form 7 sur les formulaires
 * dont le balisage est écrit à la main.
 *
 * CF7 passe le gabarit d'un formulaire dans une variante de l'autop de
 * WordPress : utile sur un formulaire saisi ligne par ligne, nuisible sur
 * un balisage écrit pour coller à une maquette. Il y ajoute des `<p>` et
 * des `<br>` que personne n'a écrits, qui deviennent des enfants de grille
 * ou de flex et cassent la mise en page.
 *
 * Le critère est la classe racine `esw-form` dans le gabarit, pas un titre
 * ni un identifiant : un formulaire dupliqué ou renommé dans l'admin garde
 * son comportement, et un formulaire créé par la cliente avec l'éditeur de
 * CF7 reste mis en forme comme elle s'y attend.
 */
final class BalisageManuel implements Hookable {

	private const MARQUEUR = 'esw-form';

	public function register(): void {
		add_filter( 'wpcf7_autop_or_not', [ $this, 'autopOuNon' ], 10, 2 );
	}

	/**
	 * CF7 ne passe pas le formulaire au filtre : on lit le formulaire en
	 * cours de rendu. L'autop des courriels (`for => mail`) n'est pas touché.
	 *
	 * @param bool         $autop   Verdict courant.
	 * @param array|string $options Contexte transmis par CF7.
	 */
	public function autopOuNon( $autop, $options = '' ) {
		if ( ! $autop || ( is_array( $options ) && 'mail' === ( $options['for'] ?? '' ) ) ) {
			return $autop;
		}

		$formulaire = class_exists( 'WPCF7_ContactForm' ) ? WPCF7_ContactForm::get_current() : null;

		if ( ! $formulaire instanceof WPCF7_ContactForm ) {
			return $autop;
		}

		return ! str_contains( (string) $formulaire->prop( 'form' ), 'class="' . self::MARQUEUR );
	}
}
