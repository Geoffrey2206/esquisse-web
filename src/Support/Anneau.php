<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * L'anneau de la charte : un cercle fin et un arc orange, décoratifs. Le
 * composant le dessine par ses propres classes (« {bloc}__anneau »,
 * « {bloc}__trait », « {bloc}__arc ») et fait tourner l'arc en CSS.
 */
final class Anneau {

	private function __construct() {}

	/**
	 * @param string $bloc Classe du composant, « esw-services » par exemple.
	 */
	public static function svg( string $bloc ): string {
		return sprintf(
			'<svg class="%1$s__anneau" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><circle class="%1$s__trait" cx="100" cy="100" r="99"></circle><path class="%1$s__arc" d="M 100 4 A 96 96 0 0 1 183 52"></path></svg>',
			esc_attr( $bloc )
		);
	}
}
