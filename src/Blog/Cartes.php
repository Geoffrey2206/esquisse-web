<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Support\Fleche;
use EsquisseWeb\Theme\Support\ImagePrioritaire;

/**
 * Les cartes d'article (maquettes Blog et Article) : grille de la page Blog,
 * « D'autres articles à lire » sous un article, et la grande carte « À la une ».
 * Feuille blog.css.
 *
 * Toute la carte est cliquable, mais le lien est le titre : son nom
 * accessible est le titre seul, et un ::after l'étend à la carte. « Lire
 * l'article » n'est qu'un repère visuel.
 */
final class Cartes {

	public const STYLE = 'esw-blog';

	/** Barre des thèmes et de la recherche (Archive). */
	public const SCRIPT = 'esw-blog';

	/** Délai d'apparition entre deux cartes d'une rangée, en ms. */
	private const DELAI = 110;

	/** Cartes par rangée de la grille, pour le délai d'apparition. */
	private const PAR_RANGEE = 3;

	private function __construct() {}

	/**
	 * Une grille de cartes.
	 *
	 * @param \WP_Post[] $posts       Articles.
	 * @param string     $titre       Balise des titres : h2 sous le h1, h3 sous un h2 de section.
	 * @param bool       $prioritaire La première carte ouvre la page : son image est chargée en priorité.
	 */
	public static function grille( array $posts, string $titre, bool $prioritaire = false ): string {
		if ( [] === $posts ) {
			return '';
		}

		self::prechargerImages( $posts );

		$cartes = '';

		foreach ( array_values( $posts ) as $rang => $post ) {
			$cartes .= self::carte( Article::depuis( $post ), $titre, ( $rang % self::PAR_RANGEE ) * self::DELAI, $prioritaire && 0 === $rang );
		}

		return '<div class="esw-blog-grille">' . $cartes . '</div>';
	}

	/**
	 * @param Article $article     Article.
	 * @param string  $titre       Balise du titre.
	 * @param int     $delai       Délai d'apparition, en ms.
	 * @param bool    $prioritaire Image chargée en priorité, sinon différée.
	 */
	public static function carte( Article $article, string $titre, int $delai = 0, bool $prioritaire = false ): string {
		$titre     = in_array( $titre, [ 'h2', 'h3' ], true ) ? $titre : 'h2';
		$attributs = [
			'class' => 'esw-carte-article__image',
			'sizes' => '(max-width: 759px) calc(100vw - 40px), 380px',
			'alt'   => '',
		];

		if ( ! $article->image_id ) {
			$image = '';
		} elseif ( $prioritaire ) {
			$image = ImagePrioritaire::rendre( $article->image_id, 'medium_large', $attributs );
		} else {
			$image = wp_get_attachment_image( $article->image_id, 'medium_large', false, [ 'loading' => 'lazy' ] + $attributs );
		}

		return sprintf(
			'<article class="esw-carte-article esw-apparition"%1$s><div class="esw-carte-article__visuel">%2$s%3$s</div><div class="esw-carte-article__texte"><p class="esw-carte-article__meta">%4$s</p><%5$s class="esw-carte-article__titre"><a class="esw-carte-article__lien" href="%6$s">%7$s</a></%5$s>%8$s<p class="esw-carte-article__suite" aria-hidden="true">%9$s <span class="esw-carte-article__fleche">' . Fleche::DROITE . '</span></p></div></article>',
			$delai ? ' data-esw-delai="' . esc_attr( (string) $delai ) . '"' : '',
			$image,
			$article->theme ? '<span class="esw-carte-article__theme">' . esc_html( $article->theme->name ) . '</span>' : '',
			$article->meta(),
			$titre,
			esc_url( $article->lien ),
			esc_html( $article->titre ),
			'' === $article->extrait ? '' : '<p class="esw-carte-article__extrait">' . esc_html( $article->extrait ) . '</p>',
			esc_html__( 'Lire l\'article', 'esquisse-web' )
		);
	}

	/**
	 * La grande carte « À la une » de la page Blog : photo, puis texte sur le
	 * teal, l'arc orange de l'anneau tourne au survol.
	 *
	 * @param Article $article Article.
	 */
	public static function une( Article $article ): string {
		// Première image de la page, au-dessus de la ligne de flottaison.
		$image = $article->image_id
			? ImagePrioritaire::rendre(
				$article->image_id,
				'large',
				[
					'class' => 'esw-une__image',
					'sizes' => '(max-width: 899px) calc(100vw - 40px), 620px',
					'alt'   => '',
				]
			)
			: '';

		return sprintf(
			'<article class="esw-une esw-apparition" data-esw-delai="120"><div class="esw-une__visuel">%1$s</div><div class="esw-une__texte"><svg class="esw-une__anneau" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><circle cx="100" cy="100" r="99"/><path class="esw-une__arc" d="M 100 1 A 99 99 0 0 1 186 51"/></svg><p class="esw-une__surtitre"><span class="esw-une__badge">%2$s</span>%3$s</p><h2 class="esw-une__titre"><a class="esw-une__lien" href="%4$s">%5$s</a></h2>%6$s<p class="esw-une__pied"><span class="esw-une__meta">%7$s</span><span class="esw-une__suite" aria-hidden="true">%8$s <span class="esw-une__fleche">' . Fleche::DROITE . '</span></span></p></div></article>',
			$image,
			esc_html__( 'À la une', 'esquisse-web' ),
			$article->theme ? ' ' . esc_html( $article->theme->name ) : '',
			esc_url( $article->lien ),
			esc_html( $article->titre ),
			'' === $article->extrait ? '' : '<p class="esw-une__extrait">' . esc_html( $article->extrait ) . '</p>',
			$article->meta(),
			esc_html__( 'Lire l\'article', 'esquisse-web' )
		);
	}

	/**
	 * Les images mises en avant d'une liste, en une requête.
	 *
	 * @param \WP_Post[] $posts Articles.
	 */
	private static function prechargerImages( array $posts ): void {
		$ids = array_filter( array_map( static fn( \WP_Post $p ): int => (int) get_post_thumbnail_id( $p ), $posts ) );

		if ( [] !== $ids ) {
			_prime_post_caches( array_values( $ids ), false, true );
		}
	}
}
