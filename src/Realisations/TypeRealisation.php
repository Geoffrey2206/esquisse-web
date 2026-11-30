<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Type de contenu « Réalisation » et ses deux taxonomies.
 *
 * Une réalisation se saisit une fois et sert partout : carrousel de
 * l'accueil, page Réalisations, page du projet. Ce qui se partage entre
 * projets et servira de filtre est une taxonomie (type de projet,
 * technologies) ; ce qui est propre au projet est un champ (Champs).
 *
 * Correspondance avec la maquette : titre = nom, extrait = description
 * courte, image mise en avant = photo, attribut « Ordre » = rang.
 *
 * Trois adresses : la page Elementor « Réalisations » (/realisations/, un
 * groupe par type), l'archive d'un type (/realisations/categorie/{type}/,
 * gabarit du thème) et les pages projet (/realisations/{slug}/). Pas
 * d'archive de tous les projets.
 *
 * Le type de projet est enregistré avant les réalisations : ses règles
 * passent ainsi avant celles des pages projet, dont la règle des fichiers
 * joints (realisations/{projet}/{fichier}/) capterait
 * /realisations/categorie/{type}/. Un projet nommé « categorie » serait
 * inaccessible.
 */
final class TypeRealisation implements Hookable {

	public const TYPE = 'esw_realisation';

	public const TAXONOMIE_TYPE = 'esw_type_realisation';

	public const TAXONOMIE_TECHNO = 'esw_technologie';

	/** Adresse des pages projet : /realisations/{slug}/, celle de la page Réalisations. */
	private const SLUG = 'realisations';

	/** Adresse des archives par type, sous la même page. */
	private const SLUG_TYPE = self::SLUG . '/categorie';

	/** Méta de terme : rang du type sur la page Réalisations et dans le menu. */
	public const ORDRE = 'esw_ordre';

	/** Plafond des types lus : trois attendus. */
	private const PLAFOND_TYPES = 20;

	/** Projets par page de l'archive : la requête reste bornée. */
	public const PAR_PAGE = 24;

	/**
	 * À incrémenter quand les règles de réécriture changent (slug, type) :
	 * elles sont alors régénérées une fois, au premier passage.
	 */
	private const VERSION_REECRITURE = '3';

	private const OPTION_REECRITURE = 'esw_reecriture_realisations';

	public function register(): void {
		add_action( 'init', [ $this, 'enregistrer' ] );
		add_action( 'init', [ $this, 'regenererReecriture' ], 99 );
		add_action( 'pre_get_posts', [ $this, 'ordonnerArchive' ] );
	}

	public function enregistrer(): void {
		// Avant le type de contenu : voir la note de la classe.
		register_taxonomy(
			self::TAXONOMIE_TYPE,
			self::TYPE,
			[
				'labels'            => [
					'name'          => __( 'Types de projet', 'esquisse-web' ),
					'singular_name' => __( 'Type de projet', 'esquisse-web' ),
					'add_new_item'  => __( 'Ajouter un type de projet', 'esquisse-web' ),
					'edit_item'     => __( 'Modifier le type de projet', 'esquisse-web' ),
					'all_items'     => __( 'Tous les types', 'esquisse-web' ),
				],
				// Hiérarchique pour l'interface à cases à cocher, sans arborescence.
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => [
					'slug'         => self::SLUG_TYPE,
					'with_front'   => false,
					'hierarchical' => false,
				],
			]
		);

		register_post_type(
			self::TYPE,
			[
				'labels'        => [
					'name'                   => __( 'Réalisations', 'esquisse-web' ),
					'singular_name'          => __( 'Réalisation', 'esquisse-web' ),
					'add_new'                => __( 'Ajouter', 'esquisse-web' ),
					'add_new_item'           => __( 'Ajouter une réalisation', 'esquisse-web' ),
					'edit_item'              => __( 'Modifier la réalisation', 'esquisse-web' ),
					'new_item'               => __( 'Nouvelle réalisation', 'esquisse-web' ),
					'view_item'              => __( 'Voir la réalisation', 'esquisse-web' ),
					'search_items'           => __( 'Rechercher une réalisation', 'esquisse-web' ),
					'not_found'              => __( 'Aucune réalisation', 'esquisse-web' ),
					'not_found_in_trash'     => __( 'Aucune réalisation dans la corbeille', 'esquisse-web' ),
					'all_items'              => __( 'Toutes les réalisations', 'esquisse-web' ),
					'featured_image'         => __( 'Photo du projet', 'esquisse-web' ),
					'set_featured_image'     => __( 'Choisir la photo du projet', 'esquisse-web' ),
					'remove_featured_image'  => __( 'Retirer la photo du projet', 'esquisse-web' ),
					'use_featured_image'     => __( 'Utiliser comme photo du projet', 'esquisse-web' ),
					'menu_name'              => __( 'Réalisations', 'esquisse-web' ),
					'name_admin_bar'         => __( 'Réalisation', 'esquisse-web' ),
					'item_published'         => __( 'Réalisation publiée.', 'esquisse-web' ),
					'item_updated'           => __( 'Réalisation mise à jour.', 'esquisse-web' ),
					'item_reverted_to_draft' => __( 'Réalisation repassée en brouillon.', 'esquisse-web' ),
					'item_scheduled'         => __( 'Réalisation planifiée.', 'esquisse-web' ),
				],
				'public'        => true,
				// La page Elementor « Réalisations » garde /realisations/.
				'has_archive'   => false,
				'rewrite'       => [
					'slug'       => self::SLUG,
					'with_front' => false,
				],
				'show_in_rest'  => true,
				'menu_position' => 21,
				'menu_icon'     => 'dashicons-portfolio',
				'supports'      => [ 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ],
			]
		);

		register_taxonomy(
			self::TAXONOMIE_TECHNO,
			self::TYPE,
			[
				'labels'            => [
					'name'          => __( 'Technologies', 'esquisse-web' ),
					'singular_name' => __( 'Technologie', 'esquisse-web' ),
					'add_new_item'  => __( 'Ajouter une technologie', 'esquisse-web' ),
					'edit_item'     => __( 'Modifier la technologie', 'esquisse-web' ),
					'all_items'     => __( 'Toutes les technologies', 'esquisse-web' ),
				],
				'hierarchical'      => false,
				// L'ordre de saisie fait foi (« WordPress et WooCommerce ») :
				// sans lui, get_the_terms() trie par nom.
				'sort'              => true,
				'args'              => [ 'orderby' => 'term_order' ],
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => false,
			]
		);
	}

	/**
	 * Les types de projet, vides compris, dans l'ordre de leur champ
	 * « Rang » ; les types sans rang suivent, par nom.
	 *
	 * @return \WP_Term[]
	 */
	public static function types(): array {
		$termes = get_terms(
			[
				'taxonomy'   => self::TAXONOMIE_TYPE,
				'hide_empty' => false,
				'number'     => self::PLAFOND_TYPES,
				'orderby'    => 'name',
			]
		);

		if ( ! is_array( $termes ) ) {
			return [];
		}

		// Tri stable : à rang égal, l'ordre alphabétique de la requête reste.
		usort( $termes, static fn( \WP_Term $a, \WP_Term $b ): int => self::rang( $a ) <=> self::rang( $b ) );

		return $termes;
	}

	/**
	 * Le type d'un projet : le premier par nom s'il en a plusieurs, comme
	 * le badge (Realisation).
	 *
	 * @param int $id Projet.
	 */
	public static function typeDe( int $id ): ?\WP_Term {
		$termes = get_the_terms( $id, self::TAXONOMIE_TYPE );

		return is_array( $termes ) && [] !== $termes ? array_values( $termes )[0] : null;
	}

	private static function rang( \WP_Term $terme ): int {
		$rang = (int) get_term_meta( $terme->term_id, self::ORDRE, true );

		return $rang > 0 ? $rang : PHP_INT_MAX;
	}

	/**
	 * L'adresse de la page Réalisations, que l'archive d'un type et les
	 * pages projet proposent en retour.
	 */
	public static function lienPage(): string {
		return home_url( user_trailingslashit( self::SLUG ) );
	}

	/**
	 * L'archive d'un type dans l'ordre choisi par la cliente (attribut
	 * « Ordre »), puis les plus récents, par pages de PAR_PAGE.
	 *
	 * @param \WP_Query $requete Requête en préparation.
	 */
	public function ordonnerArchive( \WP_Query $requete ): void {
		if ( is_admin() || ! $requete->is_main_query() || ! $requete->is_tax( self::TAXONOMIE_TYPE ) ) {
			return;
		}

		$requete->set(
			'orderby',
			[
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			]
		);
		$requete->set( 'posts_per_page', self::PAR_PAGE );
		// Un projet protégé montrerait son résumé dans la liste.
		$requete->set( 'has_password', false );
	}

	/**
	 * Régénère les règles de réécriture une seule fois par version : sans
	 * elles, /realisations/{slug}/ et /realisations/categorie/{type}/
	 * répondent 404. Le changement de thème ne
	 * suffit pas : en préproduction, le thème est déjà actif quand il arrive.
	 */
	public function regenererReecriture(): void {
		if ( self::VERSION_REECRITURE === get_option( self::OPTION_REECRITURE ) ) {
			return;
		}

		flush_rewrite_rules( false );
		update_option( self::OPTION_REECRITURE, self::VERSION_REECRITURE, true );
	}
}
