<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Support\ElementorTemplate;
use EsquisseWeb\Theme\Support\ImagePrioritaire;

/**
 * Les listes du blog (maquette Blog), rendues par home.php, category.php
 * et search.php sur la requête principale (Requetes).
 *
 * De haut en bas : fil d'Ariane et en-tête, l'article « À la une » (page
 * Blog, première page), la barre des thèmes et de la recherche, le nombre
 * d'articles, la grille, les pages.
 *
 * L'en-tête de la page Blog est le template Elementor « Blog — en-tête »,
 * modifiable par la cliente ; celui d'un thème, son nom et sa description
 * (Articles > Catégories) ; celui d'une recherche, les termes cherchés.
 * Thèmes et recherche rechargent la page : le filtre porte sur tous les
 * articles, et chaque thème a son adresse.
 */
final class Archive {

	/** Template Elementor de l'en-tête de la page Blog. */
	public const TEMPLATE_ENTETE = 'Blog — en-tête';

	private function __construct() {}

	public static function rendre( \WP_Query $query ): string {
		// Les images de la liste ne passent plus par l'optimiseur d'Elementor,
		// même sans photo de tête (ImagePrioritaire::rendre() vide aussi).
		ImagePrioritaire::vider();

		$premiere = max( 1, (int) $query->get( 'paged' ) ) === 1;
		$une      = $query->is_home() && $premiere ? Requetes::une() : null;
		$total    = (int) $query->found_posts + ( $query->is_home() && Requetes::une() ? 1 : 0 );

		return '<main class="esw-blog">'
			. self::entete( $query )
			. ( $une ? '<div class="esw-blog__une">' . Cartes::une( Article::depuis( $une ) ) . '</div>' : '' )
			. self::filtres( $query, $total )
			. '<div class="esw-blog__liste">'
			. ( $query->have_posts() ? Cartes::grille( $query->posts, 'h2', null === $une ) : self::vide( $query, null !== $une ) )
			. self::pages( $query )
			. '</div></main>';
	}

	private static function entete( \WP_Query $query ): string {
		$decor = '<svg class="esw-blog__anneaux" viewBox="0 0 400 400" aria-hidden="true" focusable="false"><circle class="esw-blog__anneau-1" cx="200" cy="200" r="198"/><circle class="esw-blog__anneau-2" cx="230" cy="180" r="160"/><path class="esw-blog__arc" d="M 200 2 A 198 198 0 0 1 370 100"/></svg>';

		if ( $query->is_category() ) {
			$theme = $query->get_queried_object();
			$nom   = $theme instanceof \WP_Term ? $theme->name : '';
			$texte = $theme instanceof \WP_Term ? term_description( $theme ) : '';

			if ( '' === trim( wp_strip_all_tags( $texte ) ) ) {
				/* translators: %s: thème du blog, « Site vitrine ». */
				$texte = '<p>' . esc_html( sprintf( __( 'Tous les articles « %s ».', 'esquisse-web' ), $nom ) ) . '</p>';
			}

			$fil   = FilAriane::rendre( [ ...FilAriane::debut(), [ $nom, '' ] ] );
			$titre = self::titraille( __( 'Le carnet d\'atelier', 'esquisse-web' ), esc_html( $nom ), wp_kses_post( $texte ) );
		} elseif ( $query->is_search() ) {
			$fil   = FilAriane::rendre( [ ...FilAriane::debut(), [ __( 'Recherche', 'esquisse-web' ), '' ] ] );
			$titre = self::titraille(
				__( 'Recherche', 'esquisse-web' ),
				/* translators: %s: termes recherchés. */
				esc_html( sprintf( __( 'Résultats pour « %s »', 'esquisse-web' ), get_search_query( false ) ) ),
				''
			);
		} else {
			$fil      = FilAriane::rendre( FilAriane::debut( true ) );
			$template = ElementorTemplate::wrapped( self::TEMPLATE_ENTETE, 'div', 'esw-blog__titraille esw-apparition' );
			// Sans template, un titre tout de même : la page en garde un.
			$titre = '' !== $template ? $template : self::titraille( '', esc_html__( 'Blog', 'esquisse-web' ), '' );
		}

		return '<header class="esw-blog__entete">' . $decor . $fil . $titre . '</header>';
	}

	/**
	 * Surtitre, titre et introduction, dans l'habit du template de la page
	 * Blog (classes de l'en-tête de section).
	 *
	 * @param string $surtitre Surtitre, texte brut ; vide pour aucun.
	 * @param string $titre    Titre, échappé.
	 * @param string $intro    Introduction, HTML échappé ; vide pour aucune.
	 */
	private static function titraille( string $surtitre, string $titre, string $intro ): string {
		return sprintf(
			'<div class="esw-blog__titraille esw-apparition">%1$s<h1 class="esw-blog__titre">%2$s</h1>%3$s</div>',
			'' === $surtitre ? '' : '<p class="esw-blog__surtitre">' . esc_html( $surtitre ) . '</p>',
			$titre,
			'' === $intro ? '' : '<div class="esw-blog__intro">' . $intro . '</div>'
		);
	}

	/**
	 * Pastilles des thèmes, champ de recherche et nombre d'articles.
	 *
	 * @param \WP_Query $query Requête principale.
	 * @param int       $total Articles de la liste, « À la une » compris.
	 */
	private static function filtres( \WP_Query $query, int $total ): string {
		$courant  = $query->is_category() ? (int) $query->get_queried_object_id() : 0;
		$pastille = static fn( string $libelle, string $url, bool $actif ): string => sprintf(
			'<li><a class="esw-blog__theme" href="%1$s"%2$s>%3$s</a></li>',
			esc_url( $url ),
			$actif ? ' aria-current="page"' : '',
			esc_html( $libelle )
		);

		$pastilles = $pastille( __( 'Tous les articles', 'esquisse-web' ), Requetes::lienBlog(), $query->is_home() );

		foreach ( Themes::liste() as $theme ) {
			$lien = get_term_link( $theme );

			if ( ! is_wp_error( $lien ) ) {
				$pastilles .= $pastille( $theme->name, $lien, $theme->term_id === $courant );
			}
		}

		return sprintf(
			'<div class="esw-blog__filtres"><div class="esw-blog__barre esw-apparition"><nav class="esw-blog__themes" aria-label="%1$s"><ul class="esw-blog__pastilles">%2$s</ul></nav><form class="esw-blog__recherche" role="search" method="get" action="%3$s"><label class="screen-reader-text" for="esw-blog-recherche">%4$s</label><svg class="esw-blog__loupe" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/></svg><input class="esw-blog__champ" id="esw-blog-recherche" type="search" name="s" value="%5$s" placeholder="%4$s"><button class="esw-blog__chercher screen-reader-text" type="submit">%6$s</button></form></div><p class="esw-blog__compte">%7$s</p></div>',
			esc_attr__( 'Thèmes du blog', 'esquisse-web' ),
			$pastilles,
			esc_url( home_url( '/' ) ),
			esc_html__( 'Rechercher un article', 'esquisse-web' ),
			esc_attr( get_search_query( false ) ),
			esc_html__( 'Rechercher', 'esquisse-web' ),
			/* translators: %d: nombre d'articles. */
			esc_html( sprintf( _n( '%d article', '%d articles', $total, 'esquisse-web' ), $total ) )
		);
	}

	/**
	 * @param \WP_Query $query Requête principale.
	 * @param bool      $une   L'article « À la une » est affiché au-dessus.
	 */
	private static function vide( \WP_Query $query, bool $une ): string {
		if ( $une ) {
			return '';
		}

		if ( $query->is_search() ) {
			$texte = __( 'Aucun article ne correspond à cette recherche pour l\'instant.', 'esquisse-web' );
		} elseif ( $query->is_category() ) {
			$texte = __( 'Aucun article dans ce thème pour l\'instant.', 'esquisse-web' );
		} else {
			$texte = __( 'Aucun article pour l\'instant.', 'esquisse-web' );
		}

		return '<p class="esw-blog__vide">' . esc_html( $texte ) . '</p>';
	}

	private static function pages( \WP_Query $query ): string {
		$liens = paginate_links(
			[
				'total'              => (int) $query->max_num_pages,
				'current'            => max( 1, (int) $query->get( 'paged' ) ),
				'type'               => 'array',
				'mid_size'           => 1,
				'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'esquisse-web' ) . ' </span>',
				'prev_text'          => '<span aria-hidden="true">←</span> ' . esc_html__( 'Précédent', 'esquisse-web' ),
				'next_text'          => esc_html__( 'Suivant', 'esquisse-web' ) . ' <span aria-hidden="true">→</span>',
			]
		);

		if ( ! is_array( $liens ) || [] === $liens ) {
			return '';
		}

		return sprintf(
			'<nav class="esw-blog__pages" aria-label="%1$s"><ul class="esw-blog__pages-liste"><li>%2$s</li></ul></nav>',
			esc_attr__( 'Pages du blog', 'esquisse-web' ),
			implode( '</li><li>', $liens )
		);
	}
}
