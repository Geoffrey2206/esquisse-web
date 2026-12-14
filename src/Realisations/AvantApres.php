<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

/**
 * L'avant / après de la page projet : l'ancien site et le nouveau, l'un
 * sur l'autre, séparés par une poignée qu'on fait glisser. Sur ordinateur
 * dans un cadre de navigateur, sur téléphone dans un cadre d'écran ; les
 * deux légendes sont communes.
 *
 * La poignée est un <input type="range"> étendu sur toute la capture :
 * clavier, souris, doigt et lecteurs d'écran sans code de plus. Le script
 * (realisation.js) le révèle et reporte sa valeur dans --esw-position ;
 * sans JS, la séparation reste au milieu.
 */
final class AvantApres {

	private function __construct() {}

	public static function rendre( Realisation $projet, Fiche $fiche ): string {
		if ( [] === $fiche->avant_apres ) {
			return '';
		}

		$comparaisons = '';

		foreach ( $fiche->avant_apres as $paire ) {
			$comparaisons .= self::comparaison( $projet, $paire );
		}

		$legendes = '';

		foreach (
			[
				[ __( 'Avant', 'esquisse-web' ), $fiche->avant_apres_legendes['avant'] ],
				[ __( 'Après', 'esquisse-web' ), $fiche->avant_apres_legendes['apres'] ],
			] as [ $terme, $legende ]
		) {
			if ( '' !== $legende ) {
				$legendes .= '<p class="esw-realisation__comparaison-legende"><strong>' . esc_html( $terme ) . '</strong> ' . esc_html( $legende ) . '</p>';
			}
		}

		return sprintf(
			'<section class="esw-realisation__avant-apres" aria-labelledby="esw-realisation-avant-apres-titre"><h2 class="screen-reader-text" id="esw-realisation-avant-apres-titre">%1$s</h2><p class="esw-realisation__surtitre esw-apparition" aria-hidden="true">%1$s</p><figure class="esw-realisation__comparaisons esw-apparition" data-esw-delai="120"><div class="esw-realisation__comparaisons-grille">%2$s</div>%3$s</figure></section>',
			esc_html__( 'Avant / après', 'esquisse-web' ),
			$comparaisons,
			'' === $legendes ? '' : '<figcaption class="esw-realisation__comparaisons-legendes">' . $legendes . '</figcaption>'
		);
	}

	/**
	 * Une paire : le nouveau site dessous, l'ancien dessus, rogné à droite
	 * de la poignée.
	 *
	 * @param Realisation                                $projet Le projet.
	 * @param array{vue: string, avant: int, apres: int} $paire  Les deux captures.
	 */
	private static function comparaison( Realisation $projet, array $paire ): string {
		$telephone = 'telephone' === $paire['vue'];
		$sizes     = $telephone ? '(max-width: 759px) 280px, 260px' : '(max-width: 759px) 92vw, 900px';

		$alt_avant = $telephone
			/* translators: %s: nom du projet. */
			? sprintf( __( 'Ancien site de %s, sur téléphone', 'esquisse-web' ), $projet->nom )
			/* translators: %s: nom du projet. */
			: sprintf( __( 'Ancien site de %s, sur ordinateur', 'esquisse-web' ), $projet->nom );
		$alt_apres = $telephone
			/* translators: %s: nom du projet. */
			? sprintf( __( 'Nouveau site de %s, sur téléphone', 'esquisse-web' ), $projet->nom )
			/* translators: %s: nom du projet. */
			: sprintf( __( 'Nouveau site de %s, sur ordinateur', 'esquisse-web' ), $projet->nom );

		return sprintf(
			'<div class="esw-comparaison esw-comparaison--%1$s"%2$s><div class="esw-comparaison__cadre">%3$s<div class="esw-comparaison__vue">%4$s<div class="esw-comparaison__avant">%5$s</div><span class="esw-comparaison__etiquette esw-comparaison__etiquette--avant" aria-hidden="true">%6$s</span><span class="esw-comparaison__etiquette esw-comparaison__etiquette--apres" aria-hidden="true">%7$s</span><span class="esw-comparaison__poignee" aria-hidden="true"></span><input class="esw-comparaison__curseur" type="range" min="0" max="100" value="50" aria-label="%8$s" data-esw-modele="%9$s" hidden></div></div></div>',
			esc_attr( $paire['vue'] ),
			self::ratio( $paire['apres'] ),
			$telephone ? '<span class="esw-comparaison__encoche" aria-hidden="true"></span>' : '<span class="esw-realisation__barre" aria-hidden="true"><span></span><span></span><span></span></span>',
			self::image( $paire['apres'], $alt_apres, $sizes ),
			self::image( $paire['avant'], $alt_avant, $sizes ),
			esc_html__( 'Avant', 'esquisse-web' ),
			esc_html__( 'Après', 'esquisse-web' ),
			$telephone
				? esc_attr__( 'Comparer l\'ancien et le nouveau site, sur téléphone', 'esquisse-web' )
				: esc_attr__( 'Comparer l\'ancien et le nouveau site, sur ordinateur', 'esquisse-web' ),
			/* translators: %s: part de la capture occupée par l'ancien site, de 0 à 100. Remplacé par le script. */
			esc_attr__( 'Ancien site : %s pour cent', 'esquisse-web' )
		);
	}

	/**
	 * Le rapport de la capture « après » : les deux d'une paire ont la même
	 * taille, sinon la poignée ne sépare pas les mêmes endroits. Attribut
	 * style complet ; rien sans dimensions connues (repli de la feuille).
	 *
	 * @param int $image Pièce jointe.
	 */
	private static function ratio( int $image ): string {
		$meta = wp_get_attachment_metadata( $image );

		if ( ! is_array( $meta ) || empty( $meta['width'] ) || empty( $meta['height'] ) ) {
			return '';
		}

		return sprintf( ' style="--esw-comparaison-ratio: %1$d / %2$d;"', (int) $meta['width'], (int) $meta['height'] );
	}

	/**
	 * @param int    $image Pièce jointe.
	 * @param string $alt   Texte de remplacement.
	 * @param string $sizes Attribut sizes.
	 */
	private static function image( int $image, string $alt, string $sizes ): string {
		return (string) wp_get_attachment_image(
			$image,
			'full',
			false,
			[
				'class'         => 'esw-comparaison__image',
				'alt'           => $alt,
				'sizes'         => $sizes,
				'loading'       => 'lazy',
				'fetchpriority' => 'auto',
				'draggable'     => 'false',
			]
		);
	}
}
