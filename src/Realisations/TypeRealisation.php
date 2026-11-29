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
 */
final class TypeRealisation implements Hookable {

	public const TYPE = 'esw_realisation';

	public const TAXONOMIE_TYPE = 'esw_type_realisation';

	public const TAXONOMIE_TECHNO = 'esw_technologie';

	/** Adresse des pages projet : /realisations/{slug}/, sous la page Réalisations. */
	private const SLUG = 'realisations';

	/**
	 * À incrémenter quand les règles de réécriture changent (slug, type) :
	 * elles sont alors régénérées une fois, au premier passage.
	 */
	private const VERSION_REECRITURE = '1';

	private const OPTION_REECRITURE = 'esw_reecriture_realisations';

	public function register(): void {
		add_action( 'init', [ $this, 'enregistrer' ] );
		add_action( 'init', [ $this, 'regenererReecriture' ], 99 );
	}

	public function enregistrer(): void {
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
				// La liste est une page Elementor (« Réalisations ») : pas
				// d'archive, qui lui prendrait son adresse.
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
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => false,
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
	 * Régénère les règles de réécriture une seule fois par version : sans
	 * elles, /realisations/{slug}/ répond 404. Le changement de thème ne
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
