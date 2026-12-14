<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

/**
 * Un menu WordPress (Apparence > Menus) lu par un widget du thème.
 *
 * Nav Menu est réservé à Elementor Pro. Passer par wp_nav_menu() plutôt que
 * par un répéteur de liens donne aria-current="page" sur la page en cours,
 * sans code, et un même menu partagé entre plusieurs widgets.
 */
trait MenuWordPress {

	/**
	 * Options du contrôle de choix du menu : l'emplacement par défaut, puis
	 * chaque menu du site.
	 *
	 * @param string $libelle_emplacement Libellé de l'option « emplacement ».
	 * @return array<string, string>
	 */
	private function optionsMenu( string $libelle_emplacement ): array {
		$options = [ '' => $libelle_emplacement ];

		foreach ( wp_get_nav_menus() as $menu ) {
			$options[ (string) $menu->term_id ] = $menu->name;
		}

		return $options;
	}

	/**
	 * Le menu choisi dans le réglage `menu`, ou celui de l'emplacement, au
	 * premier niveau. Chaîne vide s'il n'y en a pas.
	 *
	 * Les identifiants menu-item-{ID} des <li> sont retirés : un même menu
	 * peut être rendu deux fois dans la page (barre et menu mobile, en-tête
	 * et pied de page), ils seraient en double.
	 *
	 * @param array<string, mixed> $s           Réglages du widget.
	 * @param string               $emplacement Emplacement de menu par défaut.
	 * @param string               $items_wrap  Balise enveloppe, %3$s pour les éléments.
	 * @param array<string, mixed> $extra       Arguments de wp_nav_menu() en plus.
	 */
	private function menuWordPress( array $s, string $emplacement, string $items_wrap, array $extra = [] ): string {
		$args = [
			'container'   => false,
			'depth'       => 1,
			'fallback_cb' => false,
			'echo'        => false,
			'items_wrap'  => $items_wrap,
		] + $extra;

		$menu = absint( $s['menu'] ?? 0 );

		if ( $menu > 0 ) {
			$args['menu'] = $menu;
		} else {
			$args['theme_location'] = $emplacement;
		}

		add_filter( 'nav_menu_item_id', '__return_empty_string' );
		$html = wp_nav_menu( $args );
		remove_filter( 'nav_menu_item_id', '__return_empty_string' );

		return is_string( $html ) ? $html : '';
	}
}
