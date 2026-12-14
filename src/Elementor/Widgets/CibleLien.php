<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

/**
 * Les attributs `target` et `rel` d'un lien saisi dans un contrôle URL d'Elementor.
 *
 * Un lien ouvert dans un nouvel onglet porte toujours `noopener noreferrer` :
 * sans eux, la page ouverte reçoit `window.opener` et peut rediriger l'onglet
 * d'origine vers une copie du site (tabnabbing). Les navigateurs récents
 * l'appliquent d'eux-mêmes, pas les anciens.
 *
 * add_link_attributes() d'Elementor n'a pas servi : il n'ajoute pas noopener
 * non plus, et rendrait les attributs personnalisés du champ, que ces widgets
 * n'affichent volontairement pas.
 */
trait CibleLien {

	/**
	 * Les attributs, prêts à être insérés dans la balise `<a>`.
	 *
	 * @param array<string, mixed> $lien Valeur du contrôle URL.
	 * @return string Chaîne vide, ou attributs précédés d'une espace.
	 */
	private function attributsCibleLien( array $lien ): string {
		$attributs = '';
		$rel       = [];

		if ( ! empty( $lien['is_external'] ) ) {
			$attributs .= ' target="_blank"';
			$rel[]      = 'noopener';
			$rel[]      = 'noreferrer';
		}

		if ( ! empty( $lien['nofollow'] ) ) {
			$rel[] = 'nofollow';
		}

		if ( $rel ) {
			$attributs .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
		}

		return $attributs;
	}
}
