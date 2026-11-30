<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

/**
 * Blocs d'un service communs à la page Services (widget Liste des
 * services) et à la page du service : formules, remarques, ce qui est
 * inclus. Chaque composant les dessine par ses propres classes
 * (« {bloc}__formule »…), dans sa feuille.
 */
final class Blocs {

	private function __construct() {}

	/**
	 * Les formules, en cartes : nom, texte, délai et prix.
	 *
	 * @param Service $service Le service.
	 * @param string  $bloc    Classe du composant.
	 */
	public static function formules( Service $service, string $bloc ): string {
		if ( [] === $service->formules ) {
			return '';
		}

		$cartes = '';

		foreach ( $service->formules as $formule ) {
			$pied = '' === $formule['delai'] && '' === $formule['prix']
				? ''
				: sprintf(
					'<p class="%1$s__formule-pied">%2$s%3$s</p>',
					esc_attr( $bloc ),
					'' === $formule['delai'] ? '' : '<span>' . esc_html( $formule['delai'] ) . '</span>',
					'' === $formule['prix'] ? '' : '<strong>' . esc_html( $formule['prix'] ) . '</strong>'
				);

			$cartes .= sprintf(
				'<li class="%1$s__formule"><h3 class="%1$s__formule-nom">%2$s</h3>%3$s%4$s</li>',
				esc_attr( $bloc ),
				esc_html( $formule['nom'] ),
				'' === $formule['texte'] ? '' : '<p class="' . esc_attr( $bloc ) . '__formule-texte">' . esc_html( $formule['texte'] ) . '</p>',
				$pied
			);
		}

		return sprintf( '<ul class="%1$s__formules" role="list">%2$s</ul>', esc_attr( $bloc ), $cartes );
	}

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
