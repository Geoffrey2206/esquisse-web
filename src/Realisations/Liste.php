<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

/**
 * Liste des réalisations en grandes rangées (maquette « Réalisations ») :
 * capture dans un cadre de navigateur entourée d'anneaux, puis badge,
 * type, nom, description, besoin, technologies, étiquettes et lien.
 *
 * Partagée par l'archive d'un type (rendre()) et les carrousels de la page
 * Réalisations (Groupes, qui fait de chaque rangée une diapositive) : un
 * seul balisage, une seule feuille (realisations-liste.css), un seul
 * script.
 *
 * Sans JS, tout est lisible : anneaux tracés, rangées alternées par le
 * serveur, diapositives les unes sous les autres.
 */
final class Liste {

	public const STYLE = 'esw-realisations-liste';

	public const SCRIPT = 'esw-realisations-liste';

	/** Nombre de projets à partir duquel le bandeau « 03 projets » s'affiche. */
	public const COMPTEUR_MIN = 3;

	/**
	 * Trois compositions d'anneaux, une par rangée à tour de rôle, chacune
	 * avec son mouvement (realisations-liste.css). Cercles : cx, cy, r,
	 * couleur, épaisseur, part tracée.
	 */
	private const ANNEAUX = [
		[
			'mouvement' => 'orbite',
			'cercles'   => [
				[ 470, 500, 470, 'accent', 2, 1 ],
				[ 540, 470, 455, 'sauge', 1.6, 1 ],
				[ 560, 540, 430, 'eau', 1.2, 1 ],
			],
		],
		[
			'mouvement' => 'contraire',
			'cercles'   => [
				[ 500, 500, 480, 'sauge', 1.6, 1 ],
				[ 500, 500, 420, 'accent', 2, 0.72 ],
				[ 500, 500, 360, 'eau', 1.2, 0.55 ],
			],
		],
		[
			'mouvement' => 'derive',
			'cercles'   => [
				[ 430, 520, 460, 'eau', 1.2, 1 ],
				[ 600, 430, 400, 'sauge', 1.6, 1 ],
				[ 830, 820, 150, 'accent', 2, 1 ],
			],
		],
	];

	/**
	 * La liste d'une archive : le nombre de projets, puis une rangée par
	 * projet, en alternance.
	 *
	 * @param \WP_Post[] $posts Projets de la page, dans l'ordre d'affichage.
	 * @param int        $total Projets de l'archive, toutes pages comprises.
	 */
	public static function rendre( array $posts, int $total ): string {
		if ( [] === $posts ) {
			return '';
		}

		self::prechargerPhotos( $posts );

		$rangees = '';

		foreach ( array_values( $posts ) as $rang => $post ) {
			$rangees .= self::rangee( Realisation::depuis( $post ), $rang );
		}

		return '<div class="esw-projets">' . self::compteur( $total ) . '<div class="esw-projets__liste">' . $rangees . '</div></div>';
	}

	/**
	 * Le bandeau du nombre de projets : « 06 projets ». Rien en dessous de
	 * COMPTEUR_MIN : « 01 projet » souligne le peu plus qu'il ne rassure.
	 *
	 * @param int $n Nombre de projets.
	 */
	public static function compteur( int $n ): string {
		if ( $n < self::COMPTEUR_MIN ) {
			return '';
		}

		return sprintf(
			'<div class="esw-projets__bandeau"><p class="esw-projets__compte">%s</p></div>',
			/* translators: %s: nombre de projets sur deux chiffres. */
			esc_html( sprintf( _n( '%s projet', '%s projets', $n, 'esquisse-web' ), str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ) )
		);
	}

	/**
	 * Les photos en une requête plutôt qu'une par rangée. Les requêtes de
	 * projets chargent déjà métadonnées et termes ; le favori d'un groupe,
	 * lu par get_post(), coûte une lecture de métadonnées de plus.
	 *
	 * @param \WP_Post[] $posts Projets.
	 */
	public static function prechargerPhotos( array $posts ): void {
		$requete        = new \WP_Query();
		$requete->posts = $posts;
		update_post_thumbnail_cache( $requete );
	}

	/**
	 * Une rangée. Le visuel est un second lien vers le projet, retiré de
	 * l'ordre de tabulation et des technologies d'assistance : le lien du
	 * texte, nommé, suffit.
	 *
	 * En diapositive (Groupes), le nom passe en h3 sous le titre du groupe,
	 * et les anneaux, fixes, sont dans le décor du carrousel (decor()).
	 *
	 * @param Realisation $projet   Le projet.
	 * @param int         $rang     Position, à partir de 0 : alterne le sens.
	 * @param bool        $en_diapo Rangée d'un carrousel de la page.
	 * @param string      $titre    Balise du nom, si la page la fixe : h3 sous un h2 de section.
	 */
	public static function rangee( Realisation $projet, int $rang, bool $en_diapo = false, string $titre = '' ): string {
		$lien = $projet->demo ? __( 'Voir la démo', 'esquisse-web' ) : __( 'Voir le projet', 'esquisse-web' );

		$infos = '';

		if ( '' !== $projet->besoin ) {
			$infos .= self::info( $projet->demo ? __( 'L\'idée', 'esquisse-web' ) : __( 'Le besoin', 'esquisse-web' ), $projet->besoin );
		}

		if ( '' !== $projet->technologiesEnPhrase() ) {
			$infos .= self::info( __( 'Réalisé avec', 'esquisse-web' ), $projet->technologiesEnPhrase() );
		}

		$etiquettes = [] === $projet->points_forts
			? ''
			: '<ul class="esw-projets__etiquettes" role="list">' . implode(
				'',
				array_map( static fn( string $p ): string => '<li class="esw-projets__etiquette">' . esc_html( $p ) . '</li>', $projet->points_forts )
			) . '</ul>';

		return sprintf(
			'<article class="esw-projets__projet%1$s%2$s"><a class="esw-projets__visuel" href="%3$s" tabindex="-1" aria-hidden="true">%4$s%5$s</a><div class="esw-projets__texte"><p class="esw-projets__surtitre"><span class="esw-projets__badge%6$s">%7$s</span>%8$s</p><%14$s class="esw-projets__nom">%9$s</%14$s>%10$s%11$s%12$s<a class="esw-projets__lien" href="%3$s">%13$s<span class="screen-reader-text"> : %9$s</span> <span class="esw-projets__fleche" aria-hidden="true">→</span></a></div></article>',
			$en_diapo ? '' : ' esw-apparition',
			self::sens( $rang ),
			esc_url( $projet->lien ),
			$en_diapo ? '' : self::anneaux( $rang ),
			self::ecran( $projet ),
			$projet->demo ? '' : ' esw-projets__badge--client',
			$projet->demo ? esc_html__( 'Projet démo', 'esquisse-web' ) : esc_html__( 'Client', 'esquisse-web' ),
			'' === $projet->type_complet ? '' : '<span class="esw-projets__type">' . esc_html( $projet->type_complet ) . '</span>',
			esc_html( $projet->nom ),
			'' === $projet->resume ? '' : '<p class="esw-projets__resume">' . esc_html( $projet->resume ) . '</p>',
			'' === $infos ? '' : '<dl class="esw-projets__infos">' . $infos . '</dl>',
			$etiquettes,
			esc_html( $lien ),
			'' !== $titre ? tag_escape( $titre ) : ( $en_diapo ? 'h3' : 'h2' )
		);
	}

	/**
	 * Le décor fixe d'un carrousel : une rangée vide aux mêmes classes que
	 * les diapositives, donc à la même géométrie, qui ne porte que les
	 * anneaux. Les diapositives glissent au-dessus sans les emporter.
	 *
	 * @param int $rang Position du groupe : composition et sens.
	 */
	public static function decor( int $rang ): string {
		return sprintf(
			'<div class="esw-projets__projet esw-projets__decor%1$s" aria-hidden="true"><span class="esw-projets__visuel">%2$s<span class="esw-projets__ecran esw-projets__ecran--fantome"><span class="esw-projets__barre"></span><span class="esw-projets__image"></span></span></span><span class="esw-projets__texte"></span></div>',
			self::sens( $rang ),
			self::anneaux( $rang )
		);
	}

	/**
	 * Une rangée sur deux inversée : capture à droite.
	 *
	 * @param int $rang Position, à partir de 0.
	 */
	public static function sens( int $rang ): string {
		return 1 === $rang % 2 ? ' est-inverse' : '';
	}

	/**
	 * Une ligne de la liste de définitions.
	 *
	 * @param string $terme      Libellé.
	 * @param string $definition Valeur.
	 */
	private static function info( string $terme, string $definition ): string {
		return '<div class="esw-projets__info"><dt>' . esc_html( $terme ) . '</dt><dd>' . esc_html( $definition ) . '</dd></div>';
	}

	/**
	 * Les anneaux décoratifs. pathLength="1" ramène chaque cercle à une
	 * longueur de 1 : le tracé se règle en CSS sans calculer de périmètre.
	 *
	 * @param int $rang Position de la rangée.
	 */
	private static function anneaux( int $rang ): string {
		$jeu     = self::ANNEAUX[ $rang % count( self::ANNEAUX ) ];
		$cercles = '';

		foreach ( $jeu['cercles'] as $i => [ $cx, $cy, $r, $couleur, $epaisseur, $trace ] ) {
			$cercles .= sprintf(
				'<circle class="esw-projets__anneau esw-projets__anneau--%1$s" cx="%2$d" cy="%3$d" r="%4$d" pathLength="1" stroke-width="%5$s" style="--esw-trace: %6$s; --esw-i: %7$d"></circle>',
				esc_attr( $couleur ),
				(int) $cx,
				(int) $cy,
				(int) $r,
				esc_attr( (string) $epaisseur ),
				esc_attr( (string) $trace ),
				(int) $i
			);
		}

		return sprintf(
			'<span class="esw-projets__anneaux"><svg class="esw-projets__svg esw-projets__svg--%1$s" viewBox="0 0 1000 1000" focusable="false">%2$s</svg></span>',
			esc_attr( $jeu['mouvement'] ),
			$cercles
		);
	}

	/**
	 * La capture dans un cadre de navigateur. Décorative : le lien qui la
	 * porte est masqué, le nom du projet est dans la rangée.
	 *
	 * @param Realisation $projet Le projet.
	 */
	private static function ecran( Realisation $projet ): string {
		$image = $projet->image_id
			? (string) wp_get_attachment_image(
				$projet->image_id,
				'large',
				false,
				[
					'class'   => 'esw-projets__image',
					'sizes'   => '(max-width: 759px) calc(100vw - 64px), 640px',
					'alt'     => '',
					'loading' => 'lazy',
				]
			)
			: '';

		return '<span class="esw-projets__ecran"><span class="esw-projets__barre"><span></span><span></span><span></span></span>' . $image . '</span>';
	}
}
