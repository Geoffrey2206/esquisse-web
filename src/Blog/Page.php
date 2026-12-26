<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Support\ElementorTemplate;
use EsquisseWeb\Theme\Support\Fleche;
use EsquisseWeb\Theme\Support\ImagePrioritaire;

/**
 * La page d'un article (maquette Article), rendue par single.php.
 *
 * Le corps est écrit dans Elementor ; le thème l'encadre. De haut en bas :
 * barre de progression de la lecture, fil d'Ariane, thème, titre, chapô
 * (l'extrait saisi), auteur, date et temps de lecture, image mise en avant ;
 * puis le sommaire et le partage en colonne, à côté du corps, suivi de
 * l'appel (template Elementor « Article — appel ») et de « Écrit par » ;
 * enfin « D'autres articles à lire ».
 *
 * Les questions fréquentes d'un article sont dans son corps (widget FAQ du
 * thème, dans Elementor) : elles précèdent donc l'appel, que la maquette
 * place avant elles.
 */
final class Page {

	public const STYLE = 'esw-article';

	public const SCRIPT = 'esw-article';

	/** Template Elementor de l'appel, modifiable par la cliente. */
	public const TEMPLATE_APPEL = 'Article — appel';

	/** Articles de « D'autres articles à lire ». */
	private const SUITE = 3;

	/**
	 * Le haut de la page, jusqu'à l'image : à envoyer avant de rendre le
	 * corps, pour que l'optimiseur d'images voie l'image de tête la première
	 * (ImagePrioritaire).
	 *
	 * @param Article $article L'article.
	 */
	public static function ouvrir( Article $article ): string {
		// Les images du gabarit ne passent plus par l'optimiseur d'Elementor ;
		// celles du corps, si : il les voit après l'image de tête.
		ImagePrioritaire::vider();

		return '<article class="esw-article">'
			. '<div class="esw-article__progression" aria-hidden="true"></div>'
			. self::entete( $article );
	}

	/**
	 * La suite : sommaire et partage, corps, appel, « Écrit par », puis
	 * « D'autres articles à lire ».
	 *
	 * @param Article $article L'article.
	 * @param string  $contenu Corps rendu par le filtre the_content.
	 */
	public static function fermer( Article $article, string $contenu ): string {
		[ $corps, $sommaire ] = Sommaire::traiter( $contenu );

		return '<div class="esw-article__colonnes">'
			. self::aside( $article, $sommaire )
			. '<div class="esw-article__principal"><div class="esw-article__corps">' . $corps . '</div>'
			. ElementorTemplate::wrapped( self::TEMPLATE_APPEL, 'div', 'esw-article__appel' )
			. self::auteur( $article )
			. '</div></div>'
			. '</article>'
			. self::suite( $article );
	}

	private static function entete( Article $article ): string {
		$etapes = FilAriane::debut();
		$theme  = '';

		if ( $article->theme ) {
			$lien = get_term_link( $article->theme );

			if ( ! is_wp_error( $lien ) ) {
				$etapes[] = [ $article->theme->name, $lien ];
				$theme    = sprintf( '<a class="esw-article__theme" href="%1$s">%2$s</a>', esc_url( $lien ), esc_html( $article->theme->name ) );
			}
		}

		$image = $article->image_id
			? sprintf(
				'<figure class="esw-article__visuel esw-apparition" data-esw-delai="120">%s</figure>',
				ImagePrioritaire::rendre(
					$article->image_id,
					'full',
					[
						'class' => 'esw-article__image',
						'sizes' => '(max-width: 1239px) calc(100vw - 40px), 1144px',
					]
				)
			)
			: '';

		return sprintf(
			'<header class="esw-article__entete">%1$s<div class="esw-article__titraille esw-apparition">%2$s<h1 class="esw-article__titre">%3$s</h1>%4$s<div class="esw-article__signature">%5$s<p class="esw-article__infos"><span class="esw-article__auteur">%6$s</span><br>%7$s</p></div></div>%8$s</header>',
			FilAriane::rendre( $etapes ),
			$theme,
			esc_html( $article->titre ),
			'' === $article->chapo ? '' : '<p class="esw-article__chapo">' . esc_html( $article->chapo ) . '</p>',
			self::photo( $article->auteur, 'esw-article__portrait', 48 ),
			esc_html( get_the_author_meta( 'display_name', $article->auteur ) ),
			$article->meta( __( 'Publié le', 'esquisse-web' ) ),
			$image
		);
	}

	/**
	 * Sommaire (s'il a assez d'entrées) et partage.
	 *
	 * @param Article                                      $article  L'article.
	 * @param array<int, array{id: string, titre: string}> $sommaire Entrées du sommaire.
	 */
	private static function aside( Article $article, array $sommaire ): string {
		$liste = '';

		if ( count( $sommaire ) >= Sommaire::MINIMUM ) {
			$items = '';

			foreach ( $sommaire as $entree ) {
				$items .= sprintf(
					'<li><a class="esw-sommaire__lien" href="#%1$s">%2$s</a></li>',
					esc_attr( $entree['id'] ),
					esc_html( $entree['titre'] )
				);
			}

			// Le bouton ne sert que sous 900 px, et seulement avec le script,
			// qui le révèle : sans lui, la liste reste ouverte.
			$liste = sprintf(
				'<nav class="esw-sommaire" aria-labelledby="esw-sommaire-titre"><p class="esw-sommaire__titre" id="esw-sommaire-titre">%1$s</p><button class="esw-sommaire__bascule" type="button" aria-expanded="false" aria-controls="esw-sommaire-liste" hidden>%2$s<span class="esw-sommaire__signe" aria-hidden="true"></span></button><ol class="esw-sommaire__liste" id="esw-sommaire-liste">%3$s</ol></nav>',
				esc_html__( 'Sommaire', 'esquisse-web' ),
				esc_html__( 'Sommaire de l\'article', 'esquisse-web' ),
				$items
			);
		}

		return '<aside class="esw-article__aside" aria-label="' . esc_attr__( 'Sommaire et partage', 'esquisse-web' ) . '"><div class="esw-article__collant esw-apparition">' . $liste . self::partage( $article ) . '</div></aside>';
	}

	private static function partage( Article $article ): string {
		$url = rawurlencode( $article->lien );
		// get_the_title() rend des entités (&#8217;), qu'une adresse afficherait telles quelles.
		$titre  = rawurlencode( html_entity_decode( $article->titre, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		$icones = [
			'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
			'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			// Contour de la bulle WhatsApp, combiné plein.
			'whatsapp' => '<path d="M3 21l1.7-5A9 9 0 1 1 8 19.3z"/><path fill="currentColor" stroke="none" d="M9.2 7.3c.3 0 .5.1.6.4l.7 1.6c.1.3 0 .5-.1.7l-.6.7c.7 1.3 1.6 2.2 3 2.9l.7-.8c.2-.2.4-.3.7-.2l1.6.8c.3.1.4.3.4.6 0 1.2-1 2.1-2.1 2.1-3.3 0-6.7-3.4-6.7-6.7 0-1.1.8-2.1 1.8-2.1z"/>',
			'courriel' => '<rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/>',
			'plus'     => '<path d="M12 15V3"/><path d="M8 6.5L12 3l4 3.5"/><path d="M6 11H5v10h14V11h-1"/>',
			'lien'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
		];
		$svg    = static fn( string $nom ): string => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">' . $icones[ $nom ] . '</svg>';
		$reseau = static fn( string $nom, string $href, string $libelle ): string => sprintf(
			'<a class="esw-partage__bouton" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text">%3$s</span></a>',
			esc_url( $href ),
			$svg( $nom ),
			esc_html( $libelle )
		);

		return sprintf(
			'<div class="esw-partage"><p class="esw-partage__titre">%1$s</p><div class="esw-partage__boutons">%2$s%3$s%9$s%10$s<button class="esw-partage__bouton esw-partage__copier" type="button" data-esw-lien="%4$s" data-esw-copie="%5$s" data-esw-erreur="%8$s" hidden>%6$s<span class="screen-reader-text">%7$s</span></button><button class="esw-partage__bouton esw-partage__plus" type="button" data-esw-lien="%4$s" data-esw-titre="%11$s" hidden>%12$s<span class="screen-reader-text">%13$s</span></button></div><p class="esw-partage__etat" role="status"></p></div>',
			esc_html__( 'Partager', 'esquisse-web' ),
			$reseau( 'linkedin', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url, __( 'Partager sur LinkedIn (nouvelle fenêtre)', 'esquisse-web' ) ),
			$reseau( 'facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url, __( 'Partager sur Facebook (nouvelle fenêtre)', 'esquisse-web' ) ),
			esc_url( $article->lien ),
			esc_attr__( 'Lien copié.', 'esquisse-web' ),
			$svg( 'lien' ),
			esc_html__( 'Copier le lien de l\'article', 'esquisse-web' ),
			esc_attr__( 'Copie impossible : copiez l\'adresse de la page.', 'esquisse-web' ),
			$reseau( 'whatsapp', 'https://wa.me/?text=' . $titre . '%20' . $url, __( 'Partager sur WhatsApp (nouvelle fenêtre)', 'esquisse-web' ) ),
			sprintf(
				'<a class="esw-partage__bouton" href="%1$s">%2$s<span class="screen-reader-text">%3$s</span></a>',
				esc_url( 'mailto:?subject=' . $titre . '&body=' . $url ),
				$svg( 'courriel' ),
				esc_html__( 'Envoyer par e-mail', 'esquisse-web' )
			),
			esc_attr( $article->titre ),
			$svg( 'plus' ),
			esc_html__( 'Partager avec une autre application', 'esquisse-web' )
		);
	}

	/**
	 * « Écrit par » : photo, nom et biographie de l'auteur. Sans biographie, pas de bloc.
	 *
	 * @param Article $article L'article.
	 */
	private static function auteur( Article $article ): string {
		$bio = trim( (string) get_the_author_meta( 'description', $article->auteur ) );

		if ( '' === $bio ) {
			return '';
		}

		return sprintf(
			'<section class="esw-auteur esw-apparition" aria-labelledby="esw-auteur-nom">%1$s<div class="esw-auteur__identite"><p class="esw-auteur__surtitre">%2$s</p><p class="esw-auteur__nom" id="esw-auteur-nom">%3$s</p></div><div class="esw-auteur__bio">%4$s</div></section>',
			self::photo( $article->auteur, 'esw-auteur__photo', 84 ),
			esc_html__( 'Écrit par', 'esquisse-web' ),
			esc_html( get_the_author_meta( 'display_name', $article->auteur ) ),
			wpautop( esc_html( $bio ) )
		);
	}

	/**
	 * La photo de l'auteur (champ « Photo » du profil), décorative : son nom
	 * la suit.
	 *
	 * @param int    $auteur Utilisateur.
	 * @param string $classe Classe de l'image.
	 * @param int    $taille Côté affiché, en px.
	 */
	private static function photo( int $auteur, string $classe, int $taille ): string {
		$id = (int) get_user_meta( $auteur, Champs::PHOTO, true );

		if ( ! $id ) {
			return '';
		}

		return wp_get_attachment_image(
			$id,
			'thumbnail',
			false,
			[
				'class'         => $classe,
				'alt'           => '',
				'width'         => (string) $taille,
				'height'        => (string) $taille,
				'sizes'         => $taille . 'px',
				'loading'       => 'lazy',
				'fetchpriority' => 'auto',
			]
		);
	}

	/**
	 * « D'autres articles à lire » : les articles du même thème, les plus
	 * récents, complétés par les derniers parus.
	 *
	 * @param Article $article L'article affiché.
	 */
	private static function suite( Article $article ): string {
		$base   = [
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'has_password'        => false,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		];
		$exclus = [ $article->id ];
		$posts  = [];

		if ( $article->theme ) {
			$posts = ( new \WP_Query(
				$base + [
					'cat'            => $article->theme->term_id,
					'post__not_in'   => $exclus,
					'posts_per_page' => self::SUITE,
				]
			) )->posts;
		}

		if ( count( $posts ) < self::SUITE ) {
			$exclus = array_merge( $exclus, wp_list_pluck( $posts, 'ID' ) );
			$posts  = array_merge(
				$posts,
				( new \WP_Query(
					$base + [
						'post__not_in'   => $exclus,
						'posts_per_page' => self::SUITE - count( $posts ),
					]
				) )->posts
			);
		}

		if ( [] === $posts ) {
			return '';
		}

		return sprintf(
			'<section class="esw-article-suite" aria-labelledby="esw-article-suite-titre"><div class="esw-article-suite__tete esw-apparition"><h2 class="esw-article-suite__titre" id="esw-article-suite-titre">%1$s</h2><a class="esw-article-suite__tous" href="%2$s">%3$s <span aria-hidden="true">' . Fleche::DROITE . '</span></a></div>%4$s</section>',
			esc_html__( 'D\'autres articles à lire', 'esquisse-web' ),
			esc_url( Requetes::lienBlog() ),
			esc_html__( 'Tous les articles', 'esquisse-web' ),
			Cartes::grille( $posts, 'h3' )
		);
	}
}
