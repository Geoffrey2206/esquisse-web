<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

/**
 * Blocs de la page d'un service : remarques sous les formules, ce qui est
 * inclus. Le composant les dessine par ses propres classes
 * (« {bloc}__remarques »…), dans sa feuille.
 */
final class Blocs {

	private function __construct() {}

	/**
	 * Les remarques sous les formules, une par ligne.
	 *
	 * @param Service $service Le service.
	 * @param string  $bloc    Classe du composant.
	 */
	public static function remarques( Service $service, string $bloc ): string {
		if ( [] === $service->remarques ) {
			return '';
		}

		return sprintf(
			'<p class="%1$s__remarques">%2$s</p>',
			esc_attr( $bloc ),
			implode( '<br>', array_map( 'esc_html', $service->remarques ) )
		);
	}

	/**
	 * Ce qui est inclus : un intitulé, puis la liste.
	 *
	 * @param Service $service Le service.
	 * @param string  $bloc    Classe du composant.
	 */
	public static function inclus( Service $service, string $bloc ): string {
		if ( [] === $service->inclus ) {
			return '';
		}

		return sprintf(
			'<p class="%1$s__inclus-titre">%2$s</p><ul class="%1$s__inclus" role="list">%3$s</ul>',
			esc_attr( $bloc ),
			esc_html( $service->inclus_titre ),
			implode( '', array_map( static fn( string $i ): string => '<li>' . esc_html( $i ) . '</li>', $service->inclus ) )
		);
	}
}
