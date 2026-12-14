<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

/**
 * Le sommaire d'un article : ses titres de niveau 2.
 *
 * L'article est écrit dans Elementor (widgets Titre ou Éditeur de texte) :
 * le sommaire se lit sur le HTML rendu, pas sur les données, pour suivre
 * tout widget qui rend un <h2>. Chaque <h2> sans identifiant en reçoit un,
 * tiré de son texte ; un identifiant posé à la main est gardé (en double,
 * le titre n'entre pas au sommaire).
 */
final class Sommaire {

	/** En dessous, un sommaire n'aide pas à se repérer : il n'est pas rendu. */
	public const MINIMUM = 2;

	/** Les identifiants déjà pris dans la page autour de l'article. */
	private const RESERVES = [ 'esw-contenu', 'appel', 'contact' ];

	/**
	 * Le contenu avec ses ancres, et les entrées du sommaire.
	 *
	 * @param string $html Contenu rendu de l'article.
	 *
	 * @return array{0: string, 1: array<int, array{id: string, titre: string}>}
	 */
	public static function traiter( string $html ): array {
		$entrees = [];
		$pris    = array_fill_keys( self::RESERVES, true );

		$html = (string) preg_replace_callback(
			'#<h2\b([^>]*)>(.*?)</h2>#is',
			static function ( array $m ) use ( &$entrees, &$pris ): string {
				$titre = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );

				if ( '' === $titre ) {
					return $m[0];
				}

				$attributs = $m[1];

				// « id » seul, pas data-id ni aria-… ; avec ou sans guillemets.
				if ( preg_match( '#(?<![\w-])id\s*=\s*(?:(["\'])(.*?)\1|([^\s"\'>]+))#i', $attributs, $id ) ) {
					$ancre = '' !== ( $id[3] ?? '' ) ? $id[3] : $id[2];

					// Un identifiant posé à la main deux fois : la seconde entrée mènerait à la première.
					if ( isset( $pris[ $ancre ] ) ) {
						return $m[0];
					}
				} else {
					$base  = sanitize_title( $titre );
					$base  = '' === $base ? 'section' : $base;
					$ancre = $base;

					for ( $n = 2; isset( $pris[ $ancre ] ); $n++ ) {
						$ancre = $base . '-' . $n;
					}

					$attributs .= ' id="' . esc_attr( $ancre ) . '"';
				}

				$pris[ $ancre ] = true;
				$entrees[]      = [
					'id'    => $ancre,
					'titre' => $titre,
				];

				return '<h2' . $attributs . '>' . $m[2] . '</h2>';
			},
			$html
		);

		return [ $html, $entrees ];
	}
}
