<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Support\Anneau;
use EsquisseWeb\Theme\Support\ElementorTemplate;
use EsquisseWeb\Theme\Support\Fleche;

/**
 * La page d'un projet (maquette « Realisation »), rendue par
 * single-esw_realisation.php : un seul gabarit pour toutes les
 * réalisations, rempli par leurs champs (Realisation, Fiche).
 *
 * De haut en bas : en-tête, aperçu des écrans, chiffres clés, point de
 * départ et étapes à côté de la fiche technique, avant / après
 * (AvantApres), galerie « En images », résultat et témoignage, questions
 * fréquentes (Questions), appel (template Elementor), projet suivant.
 * Un bloc sans contenu n'est pas rendu.
 *
 * Les libellés suivent la nature du projet : un projet démo dit « L'idée »
 * et « Ce que la démo montre », un projet client « Le point de départ » et
 * « Ce que ça a changé ».
 */
final class Page {

	public const STYLE = 'esw-realisation';

	public const SCRIPT = 'esw-realisation';

	/** Template Elementor de l'appel « Un projet similaire ? », modifiable par la cliente. */
	public const TEMPLATE_APPEL = 'Réalisation — appel';

	/** Plafond de la requête du projet suivant. */
	private const PLAFOND_SUIVANT = 100;

	public static function rendre( \WP_Post $post ): string {
		$projet = Realisation::depuis( $post );
		$fiche  = Fiche::depuis( $post->ID );

		return '<div class="esw-realisation">'
			. self::entete( $projet, $fiche )
			. self::apercu( $projet, $fiche )
			. self::chiffres( $fiche )
			. self::recit( $projet, $fiche )
			. AvantApres::rendre( $projet, $fiche )
			. self::galerie( $projet, $fiche )
			. self::resultat( $projet, $fiche )
			. Questions::rendre( $projet, $fiche )
			. ElementorTemplate::wrapped( self::TEMPLATE_APPEL, 'div', 'esw-realisation__appel' )
			. self::suivant( $post )
			. '</div>';
	}

	/**
	 * Surtitre maison : texte, puis un trait orange.
	 *
	 * @param string $texte  Texte.
	 * @param string $classe Modificateur (sur fond teal).
	 */
	private static function surtitre( string $texte, string $classe = '' ): string {
		return sprintf(
			'<p class="esw-realisation__surtitre%1$s">%2$s</p>',
			'' === $classe ? '' : ' esw-realisation__surtitre--' . esc_attr( $classe ),
			esc_html( $texte )
		);
	}

	private static function entete( Realisation $projet, Fiche $fiche ): string {
		$meta = implode( ' · ', array_filter( [ $fiche->secteur, $fiche->lieu, $fiche->annee ], 'strlen' ) );

		$archive = TypeRealisation::lienPage();

		return sprintf(
			'<header class="esw-realisation__entete"><a class="esw-realisation__retour" href="%1$s"><span aria-hidden="true">' . Fleche::GAUCHE . '</span> %2$s</a><div class="esw-realisation__titraille esw-apparition"><div class="esw-realisation__intro"><p class="esw-realisation__badges"><span class="esw-realisation__badge%3$s">%4$s</span>%5$s</p><h1 class="esw-realisation__nom">%6$s</h1>%7$s%8$s</div>%9$s</div></header>',
			esc_url( $archive ),
			esc_html__( 'Toutes les réalisations', 'esquisse-web' ),
			$projet->demo ? '' : ' esw-realisation__badge--client',
			$projet->demo ? esc_html__( 'Projet démo', 'esquisse-web' ) : esc_html__( 'Client', 'esquisse-web' ),
			'' === $projet->type ? '' : '<span class="esw-realisation__type">' . esc_html( $projet->type ) . '</span>',
			esc_html( $projet->nom ),
			'' === $meta ? '' : '<p class="esw-realisation__meta">' . esc_html( $meta ) . '</p>',
			'' === $projet->resume ? '' : '<p class="esw-realisation__resume">' . esc_html( $projet->resume ) . '</p>',
			[] === $fiche->captures ? self::enLigne( $projet, $fiche ) : ''
		);
	}

	/**
	 * Le bouton vers le site : dans l'aperçu, ou dans l'en-tête quand le
	 * projet n'a pas de capture.
	 *
	 * @param Realisation $projet Le projet.
	 * @param Fiche       $fiche  Son détail.
	 */
	private static function enLigne( Realisation $projet, Fiche $fiche ): string {
		return '' === $fiche->adresse_site
			? ''
			: sprintf(
				'<a class="elementor-button esw-realisation__en-ligne" href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a>',
				esc_url( $fiche->adresse_site ),
				$projet->demo ? esc_html__( 'Voir la démo en ligne', 'esquisse-web' ) : esc_html__( 'Voir le site en ligne', 'esquisse-web' ),
				esc_html__( '(nouvel onglet)', 'esquisse-web' )
			);
	}

	/**
	 * Trois écrans en éventail sur fond teal : la première capture au
	 * centre, la deuxième à droite, la dernière à gauche. Décor : les
	 * mêmes captures, nommées, sont dans la galerie plus bas.
	 *
	 * @param Realisation $projet Le projet.
	 * @param Fiche       $fiche  Son détail.
	 */
	private static function apercu( Realisation $projet, Fiche $fiche ): string {
		$captures = $fiche->captures;
		$n        = count( $captures );

		if ( 0 === $n ) {
			return '';
		}

		$places = [ 'centre' => $captures[0] ];

		if ( $n >= 2 ) {
			$places['droite'] = $captures[1];
		}

		if ( $n >= 3 ) {
			$places['gauche'] = $captures[ $n - 1 ];
		}

		$ecrans = '';

		foreach ( $places as $place => $capture ) {
			$ecrans .= sprintf(
				'<span class="esw-realisation__ecran esw-realisation__ecran--%1$s">%2$s<span class="esw-realisation__vue">%3$s</span></span>',
				esc_attr( $place ),
				self::barre(),
				self::image( $capture['image'], '', 'centre' === $place ? '(max-width: 759px) 90vw, 54vw' : '(max-width: 759px) 60vw, 35vw', 'centre' === $place )
			);
		}

		return sprintf(
			'<div class="esw-realisation__apercu esw-apparition" data-esw-delai="120" style="%1$s"><div class="esw-realisation__scene" aria-hidden="true">%2$s</div>%3$s</div>',
			esc_attr( self::ratio( $captures[0]['image'] ) ),
			$ecrans,
			self::enLigne( $projet, $fiche )
		);
	}

	/**
	 * Les trois points d'une barre de navigateur dessinée.
	 *
	 * @param string $adresse Adresse affichée dans la barre, vide pour aucune.
	 */
	private static function barre( string $adresse = '' ): string {
		return '<span class="esw-realisation__barre"><span></span><span></span><span></span>'
			. ( '' === $adresse ? '' : '<span class="esw-realisation__adresse">' . esc_html( $adresse ) . '</span>' )
			. '</span>';
	}

	/**
	 * Le rapport largeur / hauteur de la première capture, pour que tous les
	 * cadres en prennent la forme.
	 *
	 * @param int $image Pièce jointe.
	 */
	private static function ratio( int $image ): string {
		$meta = wp_get_attachment_metadata( $image );

		if ( ! is_array( $meta ) || empty( $meta['width'] ) || empty( $meta['height'] ) ) {
			return '--esw-realisation-ratio: 16 / 10;';
		}

		return sprintf( '--esw-realisation-ratio: %1$d / %2$d;', (int) $meta['width'], (int) $meta['height'] );
	}

	/**
	 * Une capture.
	 *
	 * @param int    $image     Pièce jointe.
	 * @param string $alt       Texte de remplacement, vide pour un décor.
	 * @param string $sizes     Attribut sizes.
	 * @param bool   $prioritaire Au-dessus de la ligne de flottaison.
	 */
	private static function image( int $image, string $alt, string $sizes, bool $prioritaire = false ): string {
		$attributs = [
			'class' => 'esw-realisation__image',
			'alt'   => $alt,
			'sizes' => $sizes,
		];

		// L'aperçu central est l'image principale de la page : chargée tout
		// de suite. Le reste est sous la ligne de flottaison.
		if ( $prioritaire ) {
			$attributs['loading'] = 'eager';
		} else {
			$attributs['loading']       = 'lazy';
			$attributs['fetchpriority'] = 'auto';
		}

		return (string) wp_get_attachment_image( $image, 'large', false, $attributs );
	}

	private static function chiffres( Fiche $fiche ): string {
		if ( [] === $fiche->chiffres ) {
			return '';
		}

		$lignes = '';

		foreach ( $fiche->chiffres as $chiffre ) {
			$lignes .= sprintf(
				'<div class="esw-realisation__chiffre"><dt>%1$s</dt><dd>%2$s<span>%3$s</span></dd></div>',
				esc_html( $chiffre['libelle'] ),
				Anneau::svg( 'esw-realisation' ),
				self::valeur( $chiffre['valeur'] )
			);
		}

		return '<dl class="esw-realisation__chiffres esw-apparition">' . $lignes . '</dl>';
	}

	/**
	 * La valeur d'un chiffre, son unité à part (« 10 » et « jours ») : en
	 * mobile, elle passe sous le nombre, dans l'anneau.
	 *
	 * @param string $valeur Valeur saisie.
	 */
	private static function valeur( string $valeur ): string {
		if ( ! preg_match( '/^(\S*\d(?:[\d\s.,]*\d)?)(\s+)(\D+)$/u', $valeur, $parties ) ) {
			return esc_html( $valeur );
		}

		return esc_html( $parties[1] . $parties[2] ) . '<span class="esw-realisation__unite">' . esc_html( $parties[3] ) . '</span>';
	}

	/**
	 * Point de départ et étapes, à côté de la fiche technique.
	 *
	 * @param Realisation $projet Le projet.
	 * @param Fiche       $fiche  Son détail.
	 */
	private static function recit( Realisation $projet, Fiche $fiche ): string {
		$depart = '';

		if ( '' !== $fiche->depart_titre || [] !== $fiche->constats ) {
			$constats = '';

			foreach ( $fiche->constats as $i => $constat ) {
				$constats .= sprintf(
					'<li class="esw-realisation__constat"><span class="esw-realisation__numero" aria-hidden="true">%1$s</span><span><strong>%2$s</strong>%3$s</span></li>',
					esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ),
					esc_html( $constat['titre'] ),
					'' === $constat['texte'] ? '' : '<span>' . esc_html( $constat['texte'] ) . '</span>'
				);
			}

			$depart = sprintf(
				'<div class="esw-realisation__depart esw-apparition">%1$s%2$s%3$s</div>',
				self::surtitre( $projet->demo ? __( 'L\'idée', 'esquisse-web' ) : __( 'Le point de départ', 'esquisse-web' ) ),
				'' === $fiche->depart_titre ? '' : '<h2 class="esw-realisation__titre">' . esc_html( $fiche->depart_titre ) . '</h2>',
				'' === $constats ? '' : '<ul class="esw-realisation__constats" role="list">' . $constats . '</ul>'
			);
		}

		$etapes = '';

		if ( [] !== $fiche->etapes ) {
			$lignes = '';

			foreach ( $fiche->etapes as $i => $etape ) {
				$id      = wp_unique_id( 'esw-etape-' );
				$lignes .= sprintf(
					'<li class="esw-realisation__etape"><h3 class="esw-realisation__etape-titre"><button type="button" class="esw-realisation__declencheur" id="%1$s-bouton" aria-expanded="true" aria-controls="%1$s"><span class="esw-realisation__pastille" aria-hidden="true">%2$d</span><span class="esw-realisation__intitule">%3$s</span><span class="esw-realisation__plus" aria-hidden="true"></span></button></h3><div class="esw-realisation__panneau" id="%1$s" role="region" aria-labelledby="%1$s-bouton"><div><p>%4$s</p></div></div></li>',
					esc_attr( $id ),
					(int) $i + 1,
					esc_html( $etape['titre'] ),
					esc_html( $etape['texte'] )
				);
			}

			$etapes = sprintf(
				'<div class="esw-realisation__demarche esw-apparition">%1$s%2$s<ol class="esw-realisation__etapes" role="list">%3$s</ol></div>',
				self::surtitre( __( 'Ce que j\'ai fait', 'esquisse-web' ) ),
				'' === $fiche->etapes_titre ? '' : '<h2 class="esw-realisation__titre">' . esc_html( $fiche->etapes_titre ) . '</h2>',
				$lignes
			);
		}

		$fiche_technique = self::ficheTechnique( $projet, $fiche );

		if ( '' === $depart && '' === $etapes && '' === $fiche_technique ) {
			return '';
		}

		return sprintf(
			'<div class="esw-realisation__recit"><div class="esw-realisation__colonne">%1$s%2$s</div>%3$s</div>',
			$depart,
			$etapes,
			$fiche_technique
		);
	}

	private static function ficheTechnique( Realisation $projet, Fiche $fiche ): string {
		$lignes = '';

		foreach (
			[
				__( 'Type', 'esquisse-web' )   => $projet->type_complet,
				__( 'Durée', 'esquisse-web' )  => $fiche->duree,
				__( 'Outils', 'esquisse-web' ) => implode( ', ', $projet->technologies ),
			] as $terme => $valeur
		) {
			if ( '' !== $valeur ) {
				$lignes .= '<div class="esw-realisation__ligne"><dt>' . esc_html( $terme ) . '</dt><dd>' . esc_html( $valeur ) . '</dd></div>';
			}
		}

		if ( [] !== $fiche->services ) {
			$lignes .= '<div class="esw-realisation__ligne"><dt>' . esc_html__( 'Services', 'esquisse-web' ) . '</dt>'
				. implode( '', array_map( static fn( string $s ): string => '<dd class="esw-realisation__service">' . esc_html( $s ) . '</dd>', $fiche->services ) )
				. '</div>';
		}

		if ( '' === $lignes ) {
			return '';
		}

		return sprintf(
			'<aside class="esw-realisation__fiche" aria-label="%1$s"><div class="esw-realisation__carte esw-apparition" data-esw-delai="120">%2$s<dl>%3$s</dl></div></aside>',
			esc_attr__( 'Fiche technique', 'esquisse-web' ),
			self::surtitre( __( 'Fiche technique', 'esquisse-web' ) ),
			$lignes
		);
	}

	/**
	 * La galerie « En images » : un écran à la fois dans un cadre de
	 * navigateur, flèches, compte et légende, vignettes. Sans JS, les
	 * vignettes et les flèches sont masquées et les écrans s'empilent.
	 *
	 * @param Realisation $projet Le projet.
	 * @param Fiche       $fiche  Son détail.
	 */
	private static function galerie( Realisation $projet, Fiche $fiche ): string {
		$captures = $fiche->captures;
		$n        = count( $captures );

		if ( 0 === $n ) {
			return '';
		}

		$diapos    = '';
		$vignettes = '';

		foreach ( $captures as $i => $capture ) {
			/* translators: 1: libellé de la capture, 2: nom du projet. */
			$alt = sprintf( __( '%1$s du site %2$s', 'esquisse-web' ), $capture['libelle'], $projet->nom );

			$diapos .= sprintf(
				'<li class="esw-realisation__diapo" data-esw-libelle="%1$s" data-esw-legende="%2$s"%4$s>%3$s</li>',
				esc_attr( $capture['libelle'] ),
				esc_attr( $capture['legende'] ),
				self::image( $capture['image'], $alt, '(max-width: 1180px) 92vw, 1100px' ),
				Visionneuse::attributs( $capture['image'] )
			);

			$vignettes .= sprintf(
				'<li><button type="button" class="esw-realisation__vignette" data-esw-index="%1$d"%2$s><span class="esw-realisation__miniature">%3$s</span><span class="esw-realisation__vignette-nom">%4$s</span><span class="screen-reader-text">%5$s</span></button></li>',
				(int) $i,
				0 === $i ? ' aria-current="true"' : '',
				(string) wp_get_attachment_image(
					$capture['image'],
					'medium',
					false,
					[
						'class'         => 'esw-realisation__image',
						'alt'           => '',
						'loading'       => 'lazy',
						'fetchpriority' => 'auto',
						'sizes'         => '180px',
					]
				),
				esc_html( $capture['libelle'] ),
				/* translators: %d: numéro de la capture. */
				esc_html( sprintf( __( ', capture %d', 'esquisse-web' ), $i + 1 ) )
			);
		}

		$premiere   = $captures[0];
		$navigation = $n < 2 ? '' : sprintf(
			'<div class="esw-realisation__fleches" hidden><button type="button" class="esw-realisation__fleche" data-esw-pas="-1"><span aria-hidden="true">' . Fleche::GAUCHE . '</span><span class="screen-reader-text">%1$s</span></button><button type="button" class="esw-realisation__fleche" data-esw-pas="1"><span aria-hidden="true">' . Fleche::DROITE . '</span><span class="screen-reader-text">%2$s</span></button></div>',
			esc_html__( 'Capture précédente', 'esquisse-web' ),
			esc_html__( 'Capture suivante', 'esquisse-web' )
		);

		return sprintf(
			'<section class="esw-realisation__galerie" aria-labelledby="esw-realisation-galerie-titre"><div class="esw-realisation__galerie-fond"><div class="esw-realisation__carrousel" style="%1$s" data-esw-total="%2$d"><div class="esw-realisation__galerie-tete esw-apparition"><div>%3$s<h2 class="esw-realisation__titre esw-realisation__titre--clair" id="esw-realisation-galerie-titre">%4$s</h2></div>%5$s</div><div class="esw-realisation__cadre esw-apparition" data-esw-delai="120">%6$s<div class="esw-realisation__ecran-galerie"><div class="esw-realisation__fenetre"><ul class="esw-realisation__piste" role="list">%7$s</ul></div>%12$s</div></div><p class="esw-realisation__legende" aria-live="polite"><span class="esw-realisation__compte">%8$s</span><span class="esw-realisation__legende-texte"><strong>%9$s</strong>%10$s</span></p>%11$s</div></div>%13$s</section>',
			esc_attr( self::ratio( $premiere['image'] ) ),
			(int) $n,
			self::surtitre( __( 'En images', 'esquisse-web' ), 'clair' ),
			esc_html__( 'Le site, écran par écran.', 'esquisse-web' ),
			$navigation,
			self::barre( $fiche->adresseCourte() ),
			$diapos,
			esc_html( sprintf( '01 / %02d', $n ) ),
			esc_html( $premiere['libelle'] ),
			'' === $premiere['legende'] ? '' : ' <span>— ' . esc_html( $premiere['legende'] ) . '</span>',
			$n < 2 ? '' : '<ul class="esw-realisation__vignettes" role="list" hidden>' . $vignettes . '</ul>',
			Visionneuse::bouton(),
			Visionneuse::rendre( $n )
		);
	}

	private static function resultat( Realisation $projet, Fiche $fiche ): string {
		if ( '' === $fiche->resultat_titre && '' === $fiche->resultat_texte && null === $fiche->temoignage && [] === $projet->points_forts ) {
			return '';
		}

		$texte = sprintf(
			'<div class="esw-realisation__bilan esw-apparition">%1$s%2$s%3$s</div>',
			self::surtitre( $projet->demo ? __( 'Ce que la démo montre', 'esquisse-web' ) : __( 'Ce que ça a changé', 'esquisse-web' ) ),
			'' === $fiche->resultat_titre ? '' : '<h2 class="esw-realisation__titre">' . esc_html( $fiche->resultat_titre ) . '</h2>',
			'' === $fiche->resultat_texte ? '' : '<p class="esw-realisation__texte">' . esc_html( $fiche->resultat_texte ) . '</p>'
		);

		if ( null !== $fiche->temoignage ) {
			$t       = $fiche->temoignage;
			$legende = implode( ' — ', array_filter( [ '' === $t['auteur'] ? '' : '<strong>' . esc_html( $t['auteur'] ) . '</strong>', esc_html( $t['role'] ) ], 'strlen' ) );
			$encart  = sprintf(
				'<figure class="esw-realisation__temoignage"><blockquote><p>%1$s</p></blockquote><figcaption>%2$s%3$s</figcaption></figure>',
				esc_html( $t['citation'] ),
				'' === $legende ? '' : '<span>' . $legende . '</span>',
				'' === $t['source'] ? '' : '<span class="esw-realisation__source">' . esc_html( $t['source'] ) . '</span>'
			);
		} elseif ( [] !== $projet->points_forts ) {
			$encart = sprintf(
				'<div class="esw-realisation__en-bref"><p class="esw-realisation__en-bref-titre">%1$s</p><ol class="esw-realisation__points" role="list">%2$s</ol></div>',
				esc_html__( 'En bref', 'esquisse-web' ),
				implode( '', array_map( static fn( string $p ): string => '<li>' . Anneau::svg( 'esw-realisation' ) . '<span>' . esc_html( $p ) . '</span></li>', $projet->points_forts ) )
			);
		} else {
			$encart = '';
		}

		return sprintf(
			'<div class="esw-realisation__resultat">%1$s%2$s</div>',
			$texte,
			'' === $encart ? '' : '<div class="esw-realisation__encart esw-apparition" data-esw-delai="120">' . $encart . '</div>'
		);
	}

	/**
	 * Le projet suivant, tous types confondus, dans l'ordre de l'attribut
	 * « Ordre » puis du plus récent ; après le dernier, le premier. Rien
	 * s'il n'y a qu'un projet, ni au-delà des PLAFOND_SUIVANT premiers.
	 * Les projets protégés par mot de passe sont sautés.
	 *
	 * @param \WP_Post $post Projet affiché.
	 */
	private static function suivant( \WP_Post $post ): string {
		$ids = get_posts(
			[
				'post_type'        => TypeRealisation::TYPE,
				'post_status'      => 'publish',
				'has_password'     => false,
				'posts_per_page'   => self::PLAFOND_SUIVANT,
				'fields'           => 'ids',
				'orderby'          => [
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				],
				'no_found_rows'    => true,
				'suppress_filters' => false,
			]
		);

		$rang = array_search( $post->ID, array_map( 'intval', $ids ), true );

		if ( false === $rang || count( $ids ) < 2 ) {
			return '';
		}

		$suivant = get_post( (int) $ids[ ( $rang + 1 ) % count( $ids ) ] );

		if ( ! $suivant instanceof \WP_Post ) {
			return '';
		}

		$projet = Realisation::depuis( $suivant );
		$photo  = $projet->image_id
			? (string) wp_get_attachment_image(
				$projet->image_id,
				'medium_large',
				false,
				[
					'class'         => 'esw-realisation__image',
					'alt'           => '',
					'loading'       => 'lazy',
					'fetchpriority' => 'auto',
					'sizes'         => '(max-width: 759px) 184px, 170px',
					'style'         => sprintf( 'object-position: %1$d%% %2$d%%', $projet->cadrage_x, $projet->cadrage_y ),
				]
			)
			: '';

		return sprintf(
			'<nav class="esw-realisation__suivant" aria-label="%1$s"><a class="esw-realisation__lien-suivant esw-apparition" href="%2$s"><span class="esw-realisation__suivant-texte"><span class="esw-realisation__suivant-surtitre">%3$s</span><span class="esw-realisation__suivant-nom">%4$s <span class="esw-realisation__suivant-fleche" aria-hidden="true">' . Fleche::DROITE . '</span></span>%5$s</span><span class="esw-realisation__suivant-cercle" aria-hidden="true"><svg viewBox="0 0 200 200" focusable="false"><circle cx="100" cy="100" r="99"></circle><path d="M 100 4 A 96 96 0 0 1 183 52"></path></svg><span class="esw-realisation__suivant-photo">%6$s</span></span></a></nav>',
			esc_attr__( 'Projet suivant', 'esquisse-web' ),
			esc_url( $projet->lien ),
			esc_html__( 'Projet suivant', 'esquisse-web' ),
			esc_html( $projet->nom ),
			'' === $projet->type_complet ? '' : '<span class="esw-realisation__suivant-type">' . esc_html( $projet->type_complet ) . '</span>',
			$photo
		);
	}
}
