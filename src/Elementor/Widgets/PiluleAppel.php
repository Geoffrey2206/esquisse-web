<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use EsquisseWeb\Theme\Support\Pilule;

/**
 * Balisage de la pilule d'appel (bouton-appel.css) : texte, pastille orange
 * fléchée, second texte révélé au survol.
 *
 * Partagé par le widget Bouton d'appel et le hero, qui en reprend une
 * version agrandie : un seul balisage, une seule feuille. L'intérieur
 * (Support\Pilule) sert aussi au bouton d'envoi du formulaire de contact.
 *
 * Texte et second texte peuvent avoir une version courte, affichée sous
 * 480 px à la place de la longue (bouton-appel.css) : l'autre est masquée
 * par display: none, donc absente pour les lecteurs d'écran aussi.
 */
trait PiluleAppel {

	use CibleLien;

	/**
	 * Clés de $options : `texte` (obligatoire), `survol`, `texte_court`,
	 * `survol_court` — textes bruts, échappés ici ; `classes`, ajoutées à
	 * celle du lien ; `avant`, balisage déjà sûr placé en tête du lien
	 * (décor propre au widget appelant).
	 *
	 * @param array<string, mixed>  $lien    Valeur d'un contrôle URL d'Elementor.
	 * @param array<string, string> $options Textes et options, voir ci-dessus.
	 * @return string Lien prêt à imprimer, ou chaîne vide sans texte ni adresse.
	 */
	protected function piluleAppel( array $lien, array $options ): string {
		$url   = (string) ( $lien['url'] ?? '' );
		$texte = $this->variantesTexte( $options['texte'], $options['texte_court'] ?? '' );

		if ( '' === $url || '' === $texte ) {
			return '';
		}

		$survol = $this->variantesTexte( $options['survol'] ?? '', $options['survol_court'] ?? '' );

		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
			esc_attr( trim( 'esw-bouton-appel ' . ( $options['classes'] ?? '' ) ) ),
			esc_url( $url ),
			$this->attributsCibleLien( $lien ),
			$options['avant'] ?? '',
			Pilule::contenu( $texte, $survol )
		);
	}

	/**
	 * Texte échappé, doublé d'une version courte si elle est renseignée.
	 *
	 * @param string $long  Texte affiché à partir de 480 px.
	 * @param string $court Texte affiché en dessous, facultatif.
	 */
	private function variantesTexte( string $long, string $court ): string {
		$long  = trim( $long );
		$court = trim( $court );

		if ( '' === $long ) {
			return '';
		}

		if ( '' === $court ) {
			return esc_html( $long );
		}

		return sprintf(
			'<span class="esw-bouton-appel__long">%s</span><span class="esw-bouton-appel__court">%s</span>',
			esc_html( $long ),
			esc_html( $court )
		);
	}
}
