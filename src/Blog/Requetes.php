<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Les listes du blog : page Blog (home.php), archive d'un thème
 * (category.php) et recherche (search.php).
 *
 * Neuf articles par page, la grille de trois colonnes tombe juste. Sur la
 * page Blog, l'article « À la une » est sorti de la grille, à toutes les
 * pages : il n'apparaît qu'une fois, en tête de la première. Les articles
 * épinglés (« Mettre en avant ») ne remontent pas en tête de liste : le
 * plus récent d'entre eux devient l'article « À la une ».
 *
 * Les articles protégés par mot de passe restent hors des listes, comme les
 * projets : leur carte n'aurait ni extrait ni image à montrer.
 */
final class Requetes implements Hookable {

	/** Articles par page : trois rangées de trois. */
	public const PAR_PAGE = 9;

	/**
	 * Article « À la une », lu une fois par requête HTTP.
	 *
	 * @var \WP_Post|null
	 */
	private static ?\WP_Post $une = null;

	/**
	 * L'article « À la une » a été cherché (il peut ne pas y en avoir).
	 *
	 * @var bool
	 */
	private static bool $une_lue = false;

	public function register(): void {
		add_action( 'pre_get_posts', [ $this, 'ajuster' ] );
		add_action( 'template_redirect', [ $this, 'rechercheVide' ] );
	}

	/**
	 * Le champ de recherche envoyé vide (/?s=) : WordPress listerait tout
	 * sous un titre « Résultats pour «  » ». Retour à la page Blog.
	 */
	public function rechercheVide(): void {
		if ( is_search() && ! is_feed() && '' === trim( get_search_query( false ) ) ) {
			wp_safe_redirect( self::lienBlog() );
			exit;
		}
	}

	public function ajuster( \WP_Query $query ): void {
		// Le flux garde le réglage de WordPress et tous les articles, « À la une » compris.
		if ( is_admin() || ! $query->is_main_query() || $query->is_feed() ) {
			return;
		}

		if ( ! $query->is_home() && ! $query->is_category() && ! $query->is_search() ) {
			return;
		}

		$query->set( 'posts_per_page', self::PAR_PAGE );
		$query->set( 'ignore_sticky_posts', true );
		$query->set( 'has_password', false );

		// La seule recherche du site est celle du blog.
		if ( $query->is_search() ) {
			$query->set( 'post_type', 'post' );
		}

		$une = $query->is_home() ? self::une() : null;

		if ( $une instanceof \WP_Post ) {
			$query->set( 'post__not_in', array_merge( array_map( 'intval', (array) $query->get( 'post__not_in' ) ), [ $une->ID ] ) );
		}
	}

	/**
	 * L'article « À la une » de la page Blog : le plus récent des articles
	 * épinglés, à défaut le plus récent de tous.
	 */
	public static function une(): ?\WP_Post {
		if ( self::$une_lue ) {
			return self::$une;
		}

		self::$une_lue = true;

		$epingles = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', [] ) ) );
		$base     = [
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'has_password'        => false,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		];

		if ( [] !== $epingles ) {
			$posts = ( new \WP_Query( $base + [ 'post__in' => $epingles ] ) )->posts;

			if ( isset( $posts[0] ) && $posts[0] instanceof \WP_Post ) {
				self::$une = $posts[0];

				return self::$une;
			}
		}

		$posts     = ( new \WP_Query( $base ) )->posts;
		self::$une = isset( $posts[0] ) && $posts[0] instanceof \WP_Post ? $posts[0] : null;

		return self::$une;
	}

	/**
	 * Le blog compte au moins deux articles : en dessous, rien à trier ni à
	 * chercher.
	 */
	public static function plusieurs(): bool {
		$query = new \WP_Query(
			[
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 2,
				'has_password'        => false,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'fields'              => 'ids',
			]
		);

		return count( $query->posts ) > 1;
	}

	/**
	 * L'adresse de la page Blog (Réglages > Lecture > Page des articles),
	 * à défaut l'accueil du site.
	 */
	public static function lienBlog(): string {
		$page = (int) get_option( 'page_for_posts' );
		$lien = $page ? get_permalink( $page ) : false;

		return is_string( $lien ) ? $lien : home_url( '/' );
	}
}
