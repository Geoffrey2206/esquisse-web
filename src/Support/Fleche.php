<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Les flèches des boutons et des liens, tracées : le caractère « → »
 * changeait de dessin et de hauteur avec la police. Taille et couleur du
 * texte voisin (.esw-fleche, global.css). À placer dans un élément
 * aria-hidden, ou à côté d'un texte qui dit l'action.
 *
 * Constantes, pas méthodes : du balisage fixe, sans rien à échapper.
 */
final class Fleche {

	public const DROITE = '<svg class="esw-fleche" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h16M13.5 5.5L20 12l-6.5 6.5"/></svg>';

	public const GAUCHE = '<svg class="esw-fleche" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 12H4M10.5 5.5L4 12l6.5 6.5"/></svg>';

	private function __construct() {}
}
