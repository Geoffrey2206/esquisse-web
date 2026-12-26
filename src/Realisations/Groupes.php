<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Support\Fleche;

/**
 * Les groupes de la page Réalisations : un par type de projet, dans l'ordre
 * de leur rang (TypeRealisation::types()), en damier.
 *
 * Chaque groupe est un carrousel à flèches : le favori du type (Favori),
 * puis jusqu'à AUTRES projets du type dans l'ordre de l'attribut « Ordre ».
 * Au-delà de 1 + AUTRES projets, une dernière diapositive « Voir plus »
 * mène à l'archive du type.
 *
 * Les diapositives sont des rangées de la liste (Liste::rangee()) ; les
 * anneaux restent fixes dans le décor (Liste::decor()) pendant que le
 * contenu glisse. Le script (realisations-liste.js) superpose les
 * diapositives et pose la navigation, rendue masquée : sans lui, les
 * diapositives restent les unes sous les autres, toutes lisibles.
 */
final class Groupes {

	/** Projets montrés après le favori. */
	private const AUTRES = 3;

	/**
	 * Le nombre de projets publiés, puis un carrousel par type qui en a.
	 *
	 * Le nombre ne tient que les projets visibles dans un groupe : publiés,
	 * sans mot de passe, avec un type ; un projet à deux types compte une
	 * fois.
	 *
	 * @param string $plus_texte Libellé du lien de la dernière diapositive.
	 */
	public static function rendre( string $plus_texte ): string {
		$total = self::compter(
			[
				[
					'taxonomy' => TypeRealisation::TAXONOMIE_TYPE,
					'operator' => 'EXISTS',
				],
			]
		);

		if ( 0 === $total ) {
			return '';
		}

		$groupes = '';
		$rang    = 0;

		foreach ( TypeRealisation::types() as $type ) {
			$posts = self::projets( $type );

			if ( [] === $posts ) {
				continue;
			}

			$groupes .= self::groupe( $type, $posts, self::compter( self::filtre( $type ) ), $rang, $plus_texte );
			++$rang;
		}

		return '<div class="esw-projets esw-projets--groupes">' . Liste::compteur( $total ) . '<div class="esw-projets__liste">' . $groupes . '</div></div>';
	}

	/**
	 * Le favori, puis les suivants dans l'ordre de la page. Aussi pour les
	 * projets d'un type sur la page d'un service.
	 *
	 * @param \WP_Term $type   Type de projet.
	 * @param int      $autres Projets après le favori (un de plus sans favori), AUTRES au plus.
	 *
	 * @return \WP_Post[]
	 */
	public static function projets( \WP_Term $type, int $autres = self::AUTRES ): array {
		$favori = Favori::de( $type );
		$nombre = max( 0, min( $autres, self::AUTRES ) );

		$posts = get_posts(
			[
				'post_type'        => TypeRealisation::TYPE,
				'post_status'      => 'publish',
				'has_password'     => false,
				'posts_per_page'   => 0 === $favori ? $nombre + 1 : $nombre,
				'post__not_in'     => [ $favori ], // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- un seul identifiant.
				'tax_query'        => self::filtre( $type ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- requête bornée, une par type.
				'orderby'          => [
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				],
				'suppress_filters' => false,
			]
		);

		$premier = 0 === $favori ? null : get_post( $favori );

		return null === $premier ? $posts : [ $premier, ...$posts ];
	}

	/**
	 * Les projets d'un type.
	 *
	 * @param \WP_Term $type Type de projet.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function filtre( \WP_Term $type ): array {
		return [
			[
				'taxonomy' => TypeRealisation::TAXONOMIE_TYPE,
				'terms'    => $type->term_id,
			],
		];
	}

	/**
	 * Le nombre de projets visibles qui répondent à un filtre de taxonomie :
	 * publiés, sans mot de passe. Une ligne lue, le compte de la requête.
	 *
	 * Pas le compte du terme : il tient aussi les projets protégés par mot
	 * de passe.
	 *
	 * @param array<int, array<string, mixed>> $filtre tax_query.
	 */
	private static function compter( array $filtre ): int {
		$requete = new \WP_Query(
			[
				'post_type'              => TypeRealisation::TYPE,
				'post_status'            => 'publish',
				'has_password'           => false,
				'posts_per_page'         => 1,
				'fields'                 => 'ids',
				'tax_query'              => $filtre, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- une ligne lue.
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		return (int) $requete->found_posts;
	}

	/**
	 * Un groupe : titre, décor, diapositives, navigation.
	 *
	 * @param \WP_Term   $type       Type de projet.
	 * @param \WP_Post[] $posts      Projets montrés.
	 * @param int        $total      Projets visibles du type.
	 * @param int        $rang       Position du groupe : sens du damier.
	 * @param string     $plus_texte Libellé du lien « Voir plus ».
	 */
	private static function groupe( \WP_Term $type, array $posts, int $total, int $rang, string $plus_texte ): string {
		Liste::prechargerPhotos( $posts );

		$reste  = $total - count( $posts );
		$diapos = array_map(
			static fn( \WP_Post $post ): string => Liste::rangee( Realisation::depuis( $post ), $rang, true ),
			$posts
		);

		$plus = $reste > 0 && '' !== trim( $plus_texte ) ? self::plus( $type, $reste, $rang, $plus_texte ) : '';

		if ( '' !== $plus ) {
			$diapos[] = $plus;
		}

		$n     = count( $diapos );
		$id    = wp_unique_id( 'esw-projets-groupe-' );
		$corps = '';

		foreach ( $diapos as $i => $diapo ) {
			$corps .= sprintf(
				'<div class="esw-projets__diapo" role="group" aria-roledescription="%1$s" aria-label="%2$s">%3$s</div>',
				esc_attr__( 'diapositive', 'esquisse-web' ),
				/* translators: 1: rang de la diapositive, 2: nombre de diapositives. */
				esc_attr( sprintf( __( '%1$d sur %2$d', 'esquisse-web' ), $i + 1, $n ) ),
				$diapo
			);
		}

		return sprintf(
			'<section class="esw-projets__groupe%1$s" aria-labelledby="%2$s-titre" aria-roledescription="%3$s"><h2 class="esw-projets__groupe-titre" id="%2$s-titre">%4$s%5$s</h2><div class="esw-projets__scene esw-apparition">%6$s<div class="esw-projets__diapos" id="%2$s-diapos">%7$s</div></div>%8$s</section>',
			Liste::sens( $rang ),
			esc_attr( $id ),
			esc_attr__( 'carrousel', 'esquisse-web' ),
			esc_html( $type->name ),
			// Même seuil que le bandeau de la page : « 1 projet » n'est pas affiché.
			$total < Liste::COMPTEUR_MIN ? '' : ' <span class="esw-projets__groupe-compte">'
				/* translators: %d: nombre de projets du type. */
				. esc_html( sprintf( _n( '%d projet', '%d projets', $total, 'esquisse-web' ), $total ) )
				. '</span>',
			Liste::decor( $rang ),
			$corps,
			$n > 1 ? self::navigation( $id, $n, $type->name ) : ''
		);
	}

	/**
	 * La dernière diapositive : combien d'autres projets, et le lien vers
	 * l'archive du type. Même géométrie qu'une rangée.
	 *
	 * @param \WP_Term $type       Type de projet.
	 * @param int      $reste      Projets du type non montrés.
	 * @param int      $rang       Position du groupe.
	 * @param string   $plus_texte Libellé du lien.
	 */
	private static function plus( \WP_Term $type, int $reste, int $rang, string $plus_texte ): string {
		$lien = get_term_link( $type );

		if ( ! is_string( $lien ) ) {
			return '';
		}

		/* translators: %d: nombre de projets non montrés. */
		$titre = sprintf( _n( 'Et %d autre projet', 'Et %d autres projets', $reste, 'esquisse-web' ), $reste );

		return sprintf(
			'<div class="esw-projets__projet esw-projets__projet--plus%1$s"><a class="esw-projets__visuel" href="%2$s" tabindex="-1" aria-hidden="true"><span class="esw-projets__ecran"><span class="esw-projets__barre"><span></span><span></span><span></span></span><span class="esw-projets__image esw-projets__reste">+%3$d</span></span></a><div class="esw-projets__texte"><p class="esw-projets__surtitre"><span class="esw-projets__type">%4$s</span></p><h3 class="esw-projets__nom">%5$s</h3><a class="esw-projets__lien" href="%2$s">%6$s<span class="screen-reader-text"> : %7$s</span> <span class="esw-projets__fleche" aria-hidden="true">' . Fleche::DROITE . '</span></a></div></div>',
			Liste::sens( $rang ),
			esc_url( $lien ),
			(int) $reste,
			esc_html( $type->name ),
			esc_html( $titre ),
			esc_html( $plus_texte ),
			/* translators: %s: type de projet. */
			esc_html( sprintf( __( 'tous les projets « %s »', 'esquisse-web' ), $type->name ) )
		);
	}

	/**
	 * Flèches et compteur, masqués jusqu'au script. Le compteur change à
	 * chaque diapositive : aria-hidden, le changement est annoncé par la
	 * zone d'état.
	 *
	 * Les flèches nomment leur type : trois carrousels, trois paires
	 * distinctes pour un lecteur d'écran.
	 *
	 * @param string $id  Préfixe des identifiants du groupe.
	 * @param int    $n   Nombre de diapositives.
	 * @param string $nom Type de projet.
	 */
	private static function navigation( string $id, int $n, string $nom ): string {
		return sprintf(
			'<div class="esw-projets__navigation" hidden><button type="button" class="esw-projets__bouton esw-projets__bouton--precedent" aria-controls="%1$s-diapos"><span aria-hidden="true">‹</span><span class="screen-reader-text">%2$s</span></button><span class="esw-projets__position" aria-hidden="true">01 / %3$02d</span><button type="button" class="esw-projets__bouton esw-projets__bouton--suivant" aria-controls="%1$s-diapos"><span aria-hidden="true">›</span><span class="screen-reader-text">%4$s</span></button><p class="esw-projets__etat screen-reader-text" aria-live="polite" data-esw-modele="%5$s"></p></div>',
			esc_attr( $id ),
			/* translators: %s: type de projet du carrousel. */
			esc_html( sprintf( __( 'Projet précédent : %s', 'esquisse-web' ), $nom ) ),
			(int) $n,
			/* translators: %s: type de projet du carrousel. */
			esc_html( sprintf( __( 'Projet suivant : %s', 'esquisse-web' ), $nom ) ),
			/* translators: 1: rang de la diapositive, 2: nombre de diapositives, 3: titre de la diapositive. */
			esc_attr__( '%1$s sur %2$s : %3$s', 'esquisse-web' )
		);
	}
}
