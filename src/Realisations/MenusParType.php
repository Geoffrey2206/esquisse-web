<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Un sous-menu par type de projet sous « Réalisations » : la liste des
 * réalisations filtrée sur ce type, un groupe de la page Réalisations.
 *
 * Pas d'écran à soi : le sous-menu mène à edit.php filtré par la
 * taxonomie, avec sa colonne « Favori » (Favori). Dans ces listes, les
 * projets suivent l'attribut « Ordre », comme sur la page.
 *
 * Les sous-menus suivent le rang des types (TypeRealisation::types()) et
 * se placent après « Toutes les réalisations ».
 */
final class MenusParType implements Hookable {

	private const PARENT = 'edit.php?post_type=' . TypeRealisation::TYPE;

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'ajouter' ] );
		add_filter( 'submenu_file', [ $this, 'surligner' ], 10, 2 );
		add_action( 'pre_get_posts', [ $this, 'ordonner' ] );
	}

	public function ajouter(): void {
		$type = get_post_type_object( TypeRealisation::TYPE );

		if ( null === $type ) {
			return;
		}

		foreach ( TypeRealisation::types() as $rang => $terme ) {
			add_submenu_page( self::PARENT, $terme->name, $terme->name, $type->cap->edit_posts, self::adresse( $terme ), '', 1 + $rang );
		}
	}

	/**
	 * Le sous-menu du type filtré, plutôt que « Toutes les réalisations ».
	 *
	 * @param string|null $sous_menu Sous-menu courant.
	 * @param string      $menu      Menu courant.
	 */
	public function surligner( ?string $sous_menu, string $menu ): ?string {
		$slug = self::typeFiltre();

		if ( self::PARENT !== $menu || '' === $slug ) {
			return $sous_menu;
		}

		$terme = get_term_by( 'slug', $slug, TypeRealisation::TAXONOMIE_TYPE );

		return $terme instanceof \WP_Term ? self::adresse( $terme ) : $sous_menu;
	}

	/**
	 * La liste d'un type dans l'ordre de la page (attribut « Ordre », puis
	 * les plus récents), tant que la cliente n'a pas trié une colonne.
	 *
	 * @param \WP_Query $requete Requête en préparation.
	 */
	public function ordonner( \WP_Query $requete ): void {
		if ( ! is_admin() || ! $requete->is_main_query() || '' === self::typeFiltre() || TypeRealisation::TYPE !== $requete->get( 'post_type' ) || '' !== $requete->get( 'orderby' ) ) {
			return;
		}

		$requete->set(
			'orderby',
			[
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			]
		);
	}

	private static function adresse( \WP_Term $terme ): string {
		return self::PARENT . '&' . TypeRealisation::TAXONOMIE_TYPE . '=' . $terme->slug;
	}

	/**
	 * Le type sur lequel la liste est filtrée, vide sinon. Lecture seule
	 * de l'adresse : pas de nonce.
	 */
	private static function typeFiltre(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtre d'affichage.
		return isset( $_GET[ TypeRealisation::TAXONOMIE_TYPE ] ) ? sanitize_title( wp_unslash( $_GET[ TypeRealisation::TAXONOMIE_TYPE ] ) ) : '';
	}
}
