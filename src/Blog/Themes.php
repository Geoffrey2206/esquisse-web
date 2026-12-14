<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

/**
 * Les thèmes du blog : les catégories WordPress.
 *
 * Leur ordre (pastilles de la page Blog, thème affiché d'un article qui en a
 * plusieurs) suit le champ « Rang » de la catégorie, puis le nom. La
 * catégorie par défaut (« Non classé ») n'est jamais montrée : c'est celle
 * d'un article qu'on a oublié de ranger.
 */
final class Themes {

	/** Méta de terme du rang, saisie par le champ ACF « Rang » (Champs). */
	public const ORDRE = 'esw_ordre';

	/**
	 * Plafond de la requête, appliqué avant le tri par rang : au-delà de 20
	 * thèmes, le rang ne décide plus lesquels restent. Un thème dont tous les
	 * articles sont protégés par mot de passe compte comme non vide.
	 */
	private const PLAFOND = 20;

	private function __construct() {}

	/**
	 * Les thèmes qui ont au moins un article publié, dans l'ordre des rangs.
	 *
	 * @return \WP_Term[]
	 */
	public static function liste(): array {
		$termes = get_terms(
			[
				'taxonomy'   => 'category',
				'hide_empty' => true,
				'number'     => self::PLAFOND,
				'orderby'    => 'name',
				'exclude'    => [ (int) get_option( 'default_category' ) ],
			]
		);

		if ( ! is_array( $termes ) ) {
			return [];
		}

		return self::trier( $termes );
	}

	/**
	 * Le thème affiché d'un article : le premier par rang, hors catégorie
	 * par défaut ; null s'il n'en a pas d'autre.
	 *
	 * @param int $post_id Article.
	 */
	public static function de( int $post_id ): ?\WP_Term {
		$defaut = (int) get_option( 'default_category' );
		$termes = array_values(
			array_filter(
				get_the_category( $post_id ),
				static fn( \WP_Term $t ): bool => $t->term_id !== $defaut
			)
		);

		return self::trier( $termes )[0] ?? null;
	}

	/**
	 * @param \WP_Term[] $termes Catégories.
	 *
	 * @return \WP_Term[]
	 */
	private static function trier( array $termes ): array {
		// Tri stable : à rang égal, l'ordre alphabétique de la requête reste.
		usort( $termes, static fn( \WP_Term $a, \WP_Term $b ): int => self::rang( $a ) <=> self::rang( $b ) );

		return $termes;
	}

	private static function rang( \WP_Term $terme ): int {
		$rang = (int) get_term_meta( $terme->term_id, self::ORDRE, true );

		return $rang > 0 ? $rang : PHP_INT_MAX;
	}
}
