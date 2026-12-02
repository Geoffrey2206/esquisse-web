<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

/**
 * Le fil d'Ariane des pages du blog : « Accueil / Blog / Thème ».
 *
 * Une étape sans adresse est la page courante (aria-current). Les barres
 * obliques sont un décor, masqué aux lecteurs d'écran : la liste suffit.
 */
final class FilAriane {

	private function __construct() {}

	/**
	 * @param array<int, array{0: string, 1: string}> $etapes Libellé (texte brut) et adresse ; adresse vide pour la page courante.
	 */
	public static function rendre( array $etapes ): string {
		$items = [];

		foreach ( $etapes as [ $libelle, $url ] ) {
			$items[] = '' === $url
				? '<li class="esw-fil__etape"><span aria-current="page">' . esc_html( $libelle ) . '</span></li>'
				: sprintf( '<li class="esw-fil__etape"><a class="esw-fil__lien" href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $libelle ) );
		}

		return sprintf(
			'<nav class="esw-fil esw-apparition" aria-label="%1$s"><ol class="esw-fil__liste">%2$s</ol></nav>',
			esc_attr__( 'Fil d\'Ariane', 'esquisse-web' ),
			implode( '', $items )
		);
	}

	/**
	 * Les deux premières étapes : l'accueil, puis le blog.
	 *
	 * @param bool $blog_courant Le blog est la page courante.
	 *
	 * @return array<int, array{0: string, 1: string}>
	 */
	public static function debut( bool $blog_courant = false ): array {
		return [
			[ __( 'Accueil', 'esquisse-web' ), home_url( '/' ) ],
			[ __( 'Blog', 'esquisse-web' ), $blog_courant ? '' : Requetes::lienBlog() ],
		];
	}
}
