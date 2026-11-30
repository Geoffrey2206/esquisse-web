<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Type de contenu « Service » : une prestation d'Esquisse Web.
 *
 * Un service se saisit une fois et sert partout : cartes de l'accueil,
 * page Services, page du service. Correspondance avec la maquette : titre
 * = nom, extrait = texte court de la carte de l'accueil, image mise en
 * avant = photo, attribut « Ordre » = rang ; le reste est en champs
 * (Champs).
 *
 * Deux adresses : la page Elementor « Services » (/services/, tous les
 * services) et la page de chaque service (/services/{slug}/, gabarit du
 * thème). Pas d'archive du type : la page Elementor garde /services/,
 * éditable. Une page enfant de « Services » prendrait l'adresse d'un
 * service du même nom.
 */
final class TypeService implements Hookable {

	public const TYPE = 'esw_service';

	/** Adresse des pages de service : /services/{slug}/, celle de la page Services. */
	private const SLUG = 'services';

	/** Plafond des services lus : quatre attendus. */
	private const PLAFOND = 20;

	/**
	 * À incrémenter quand les règles de réécriture changent (slug, type) :
	 * elles sont alors régénérées une fois, au premier passage.
	 */
	private const VERSION_REECRITURE = '1';

	private const OPTION_REECRITURE = 'esw_reecriture_services';

	public function register(): void {
		add_action( 'init', [ $this, 'enregistrer' ] );
		add_action( 'init', [ $this, 'regenererReecriture' ], 99 );
	}

	public function enregistrer(): void {
		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'                   => __( 'Services', 'esquisse-web' ),
					'singular_name'          => __( 'Service', 'esquisse-web' ),
					'add_new'                => __( 'Ajouter', 'esquisse-web' ),
					'add_new_item'           => __( 'Ajouter un service', 'esquisse-web' ),
					'edit_item'              => __( 'Modifier le service', 'esquisse-web' ),
					'new_item'               => __( 'Nouveau service', 'esquisse-web' ),
					'view_item'              => __( 'Voir le service', 'esquisse-web' ),
					'search_items'           => __( 'Rechercher un service', 'esquisse-web' ),
					'not_found'              => __( 'Aucun service', 'esquisse-web' ),
					'not_found_in_trash'     => __( 'Aucun service dans la corbeille', 'esquisse-web' ),
					'all_items'              => __( 'Tous les services', 'esquisse-web' ),
					'featured_image'         => __( 'Photo du service', 'esquisse-web' ),
					'set_featured_image'     => __( 'Choisir la photo du service', 'esquisse-web' ),
					'remove_featured_image'  => __( 'Retirer la photo du service', 'esquisse-web' ),
					'use_featured_image'     => __( 'Utiliser comme photo du service', 'esquisse-web' ),
					'menu_name'              => __( 'Services', 'esquisse-web' ),
					'name_admin_bar'         => __( 'Service', 'esquisse-web' ),
					'item_published'         => __( 'Service publié.', 'esquisse-web' ),
					'item_updated'           => __( 'Service mis à jour.', 'esquisse-web' ),
					'item_reverted_to_draft' => __( 'Service repassé en brouillon.', 'esquisse-web' ),
					'item_scheduled'         => __( 'Service planifié.', 'esquisse-web' ),
				],
				'public'        => true,
				// La page Elementor « Services » garde /services/.
				'has_archive'   => false,
				'rewrite'       => [
					'slug'       => self::SLUG,
					'with_front' => false,
				],
				'show_in_rest'  => true,
				'menu_position' => 22,
				'menu_icon'     => 'dashicons-admin-tools',
				'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ],
			]
		);
	}

	/**
	 * Les services publiés, dans l'ordre choisi par la cliente (attribut
	 * « Ordre »), puis par nom. Avec $ids : ceux-là seulement, dans cet ordre.
	 *
	 * @param int[] $ids Services à garder, dans l'ordre voulu ; vide pour tous.
	 *
	 * @return Service[]
	 */
	public static function services( array $ids = [] ): array {
		$ids = array_values( array_filter( array_map( 'intval', $ids ) ) );

		$args = [
			'post_type'              => self::TYPE,
			'post_status'            => 'publish',
			'posts_per_page'         => self::PLAFOND,
			'has_password'           => false,
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		];

		if ( [] === $ids ) {
			$args['orderby'] = [
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			];
		} else {
			$args['post__in'] = $ids;
			$args['orderby']  = 'post__in';
		}

		$requete = new \WP_Query( $args );

		return array_map( [ Service::class, 'depuis' ], $requete->posts );
	}

	/**
	 * Les services pour une liste de choix (réglage d'un widget) :
	 * identifiant => nom, brouillons compris, pour les préparer.
	 *
	 * @return array<int, string>
	 */
	public static function choix(): array {
		$posts = get_posts(
			[
				'post_type'              => self::TYPE,
				'post_status'            => [ 'publish', 'draft', 'future', 'private' ],
				'posts_per_page'         => self::PLAFOND,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
				'orderby'                => [
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				],
			]
		);

		$choix = [];

		foreach ( $posts as $post ) {
			$choix[ $post->ID ] = get_the_title( $post );
		}

		return $choix;
	}

	/**
	 * L'adresse de la page Services, que la page d'un service propose en
	 * retour.
	 */
	public static function lienPage(): string {
		return home_url( user_trailingslashit( self::SLUG ) );
	}

	/**
	 * Régénère les règles de réécriture une seule fois par version : sans
	 * elles, /services/{slug}/ répond 404. Le changement de thème ne suffit
	 * pas : en préproduction, le thème est déjà actif quand il arrive.
	 */
	public function regenererReecriture(): void {
		if ( self::VERSION_REECRITURE === get_option( self::OPTION_REECRITURE ) ) {
			return;
		}

		flush_rewrite_rules( false );
		update_option( self::OPTION_REECRITURE, self::VERSION_REECRITURE, true );
	}
}
