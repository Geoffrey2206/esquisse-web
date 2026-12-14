<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

/**
 * Balise <img> d'un logo réglé dans un contrôle MEDIA : image de la
 * médiathèque (avec srcset), ou fichier du thème par défaut.
 *
 * Les logos par défaut sont des SVG du thème, texte vectorisé : les SVG
 * d'origine de la charte écrivent le texte en <text> sans embarquer Alex
 * Brush ni EB Garamond, et chargés en <img> ils sortent dans une police de
 * repli. La médiathèque refuse les SVG : d'où un réglage par défaut qui
 * pointe vers le thème, que la cliente remplace au besoin par une image.
 *
 * fetchpriority="auto" sur chaque logo : l'optimiseur d'images d'Elementor
 * donne sinon la priorité haute au premier <img> de plus de 50 000 px²,
 * qui est le wordmark de l'en-tête (460 x 124), même masqué. Un attribut
 * déjà posé le fait passer à l'image suivante : la photo de tête de page,
 * vraie plus grande image de l'écran d'arrivée.
 */
trait LogoTheme {

	/**
	 * @param array<string, mixed> $media   Valeur du contrôle MEDIA.
	 * @param string               $defaut  Chemin du logo par défaut dans le thème.
	 * @param array{int, int}      $dims    Largeur et hauteur du logo par défaut.
	 * @param string               $classe  Classe de l'image.
	 * @param string               $alt     Texte alternatif.
	 * @param string               $loading eager, lazy, ou vide pour ne rien poser
	 *                                      (l'optimiseur d'images de WordPress en
	 *                                      ajoute alors un, sans doublon).
	 * @param string               $sizes   Largeur affichée, pour le srcset.
	 */
	private function logo( array $media, string $defaut, array $dims, string $classe, string $alt, string $loading, string $sizes ): string {
		$id = absint( $media['id'] ?? 0 );

		if ( $id > 0 ) {
			return wp_get_attachment_image(
				$id,
				'medium_large',
				false,
				[
					'class'         => $classe,
					'alt'           => $alt,
					'loading'       => '' === $loading ? false : $loading,
					'decoding'      => 'async',
					'fetchpriority' => 'auto',
					'sizes'         => $sizes,
				]
			);
		}

		$url_defaut = get_stylesheet_directory_uri() . '/' . $defaut;
		$url        = (string) ( $media['url'] ?? '' );
		$url        = '' === $url ? $url_defaut : $url;
		$attr_dims  = $url === $url_defaut ? sprintf( ' width="%d" height="%d"', $dims[0], $dims[1] ) : '';

		return sprintf(
			'<img class="%1$s" src="%2$s" alt="%3$s"%4$s%5$s decoding="async" fetchpriority="auto">',
			esc_attr( $classe ),
			esc_url( $url ),
			esc_attr( $alt ),
			$attr_dims,
			'' === $loading ? '' : ' loading="' . esc_attr( $loading ) . '"'
		);
	}
}
