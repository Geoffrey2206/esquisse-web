<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Formulaires\LienService;
use EsquisseWeb\Theme\Realisations\Groupes;
use EsquisseWeb\Theme\Realisations\Liste;
use EsquisseWeb\Theme\Realisations\Realisation;
use EsquisseWeb\Theme\Realisations\TypeRealisation;
use EsquisseWeb\Theme\Support\Accordeon;
use EsquisseWeb\Theme\Support\Anneau;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * La page d'un service, rendue par single-esw_service.php : un seul
 * gabarit pour tous les services, rempli par leurs champs (Service).
 *
 * Sans maquette propre : elle reprend l'article de la page Services et le
 * prolonge. De haut en bas : en-tête (mot-clé, nom, accroche, photo dans
 * son anneau), formules et ce qui est inclus, texte libre de l'éditeur,
 * projets du type lié, questions propres au service, appel (template
 * Elementor, éditable), autres services. Un bloc sans contenu n'est pas
 * rendu.
 */
final class Page {

	public const STYLE = 'esw-service';

	/** Animation de la section Formules à son entrée à l'écran. */
	public const SCRIPT = 'esw-service';

	/** Template Elementor de l'appel, modifiable par la cliente. */
	public const TEMPLATE_APPEL = 'Service — appel';

	/** Ancre de l'appel, visée par le bouton de l'en-tête. */
	private const ANCRE_APPEL = 'appel';

	/** Projets montrés après le favori du type lié. */
	private const PROJETS_AUTRES = 1;

	private const BLOC = 'esw-service';

	/**
	 * Cercles ouverts autour des numéros des formules, tracés à la main :
	 * un par rang, en boucle, pour qu'aucun ne soit la copie du voisin.
	 */
	private const ANNEAUX = [
		'M62 18C52 6 26 4 14 18 2 32 8 58 28 66c18 7 38-4 41-22 2-10-1-18-5-23',
		'M58 14C44 4 20 8 11 26 3 42 14 64 34 68c20 4 36-12 34-30-1-8-4-14-8-18',
		'M64 22C58 8 34 2 18 14 4 26 4 52 22 64c18 11 42 2 48-18 2-8 0-14-3-19',
	];

	/** Le trait sous la fin du titre des formules. */
	private const TRAIT = 'M4 10C70 4 170 3 296 9';

	public static function rendre( \WP_Post $post ): string {
		$service = Service::depuis( $post );
		// Les liens de l'appel vers la page Contact emportent le service : il y est coché d'avance.
		$appel = LienService::dansHtml(
			self::texteAppel(
				ElementorTemplate::wrapped( self::TEMPLATE_APPEL, 'div', 'esw-service__appel', self::ANCRE_APPEL ),
				$service->appel
			),
			$service->slug
		);

		return '<div class="esw-service">'
			. self::entete( $service, '' !== $appel )
			. self::offre( $service )
			. self::detail( $post )
			. self::realisations( $service )
			. self::questions( $service )
			. $appel
			. self::autres( $service )
			. '</div>';
	}

	/**
	 * L'appel, avec le texte propre au service s'il en a un : il prend la
	 * place du premier widget « Éditeur de texte » du template. Remplacé après
	 * le rendu, le template étant mis en cache par Elementor, commun à tous.
	 *
	 * @param string $html  Template rendu.
	 * @param string $texte Texte du service, vide pour garder celui du template.
	 */
	private static function texteAppel( string $html, string $texte ): string {
		if ( '' === $texte ) {
			return $html;
		}

		return (string) preg_replace_callback(
			'#(data-widget_type="text-editor\.default">\s*)<p>.*?</p>#s',
			static fn( array $m ): string => $m[1] . '<p>' . nl2br( esc_html( $texte ) ) . '</p>',
			$html,
			1
		);
	}

	/**
	 * Surtitre : texte, puis un trait orange.
	 *
	 * @param string $texte Texte.
	 */
	private static function surtitre( string $texte ): string {
		return '<p class="esw-service__surtitre">' . esc_html( $texte ) . '</p>';
	}

	/**
	 * Un titre de section. Un passage entre astérisques, « Selon votre
	 * besoin, *pas plus.* », reçoit le trait orange si $souligne. Un nombre
	 * impair d'astérisques les laisse tels quels, visibles.
	 *
	 * @param string $id       Identifiant, pour nommer la section.
	 * @param string $titre    Titre, saisi ou traduit.
	 * @param bool   $souligne Un trait orange tracé sous le premier passage.
	 */
	private static function titre( string $id, string $titre, bool $souligne = false ): string {
		$morceaux = 0 === substr_count( $titre, '*' ) % 2 ? explode( '*', $titre ) : [ $titre ];
		$html     = '';

		foreach ( $morceaux as $i => $morceau ) {
			if ( '' === $morceau ) {
				continue;
			}

			if ( 1 !== $i % 2 || ! $souligne ) {
				$html .= esc_html( $morceau );
				continue;
			}

			$html .= sprintf(
				'<span class="esw-service__relief-trace">%1$s<svg class="esw-service__trait" viewBox="0 0 300 16" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path pathLength="1" d="%2$s"/></svg></span>',
				esc_html( $morceau ),
				esc_attr( self::TRAIT )
			);

			$souligne = false;
		}

		return sprintf( '<h2 class="esw-service__titre" id="%1$s">%2$s</h2>', esc_attr( $id ), $html );
	}

	/**
	 * @param Service $service Le service.
	 * @param bool    $appel   L'appel est rendu : le bouton y mène.
	 */
	private static function entete( Service $service, bool $appel ): string {
		$bouton = $appel
			? sprintf(
				'<p class="esw-service__boutons"><a class="elementor-button esw-service__bouton" href="#%1$s">%2$s <span aria-hidden="true">→</span></a></p>',
				esc_attr( self::ANCRE_APPEL ),
				esc_html__( 'Demander mon diagnostic gratuit', 'esquisse-web' )
			)
			: '';

		$photo = $service->image_id
			? sprintf(
				'<div class="esw-service__visuel esw-apparition" data-esw-delai="120">%1$s<span class="esw-service__photo">%2$s</span></div>',
				Anneau::svg( self::BLOC ),
				// Image de tête : ni différée, ni privée de priorité.
				wp_get_attachment_image(
					$service->image_id,
					'medium_large',
					false,
					[
						'class'         => 'esw-service__image',
						'sizes'         => '(max-width: 759px) 80vw, 460px',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
					]
				)
			)
			: '';

		return sprintf(
			'<header class="esw-service__entete"><a class="esw-service__retour" href="%1$s"><span aria-hidden="true">←</span> %2$s</a><div class="esw-service__titraille"><div class="esw-service__intro esw-apparition">%3$s<h1 class="esw-service__nom">%4$s</h1>%5$s%6$s</div>%7$s</div></header>',
			esc_url( TypeService::lienPage() ),
			esc_html__( 'Tous les services', 'esquisse-web' ),
			self::surtitre( '' === $service->mot_cle ? __( 'Service', 'esquisse-web' ) : $service->mot_cle ),
			esc_html( $service->nom ),
			'' === $service->accroche ? '' : '<p class="esw-service__accroche">' . esc_html( $service->accroche ) . '</p>',
			$bouton,
			$photo
		);
	}

	/**
	 * Formules, remarques et ce qui est inclus. L'animation de la section
	 * (service.js) remplace ici l'apparition des blocs.
	 *
	 * @param Service $service Le service.
	 */
	private static function offre( Service $service ): string {
		$formules = self::formules( $service ) . Blocs::remarques( $service, self::BLOC );
		$inclus   = Blocs::inclus( $service, self::BLOC );

		if ( '' === $formules && '' === $inclus ) {
			return '';
		}

		return sprintf(
			'<section class="esw-service__offre" aria-labelledby="esw-service-offre-titre"><div class="esw-service__tete esw-apparition">%1$s%2$s</div>%3$s%4$s</section>',
			self::surtitre( __( 'Formules', 'esquisse-web' ) ),
			self::titre( 'esw-service-offre-titre', $service->formules_titre, true ),
			$formules,
			'' === $inclus ? '' : '<div class="esw-service__inclus-bloc">' . $inclus . '</div>'
		);
	}

	/**
	 * Les formules en colonnes : numéro dans un cercle ouvert, nom, texte,
	 * délai et prix, et une barre de durée quand les délais se comparent.
	 *
	 * @param Service $service Le service.
	 */
	private static function formules( Service $service ): string {
		if ( [] === $service->formules ) {
			return '';
		}

		$durees = self::durees( $service->formules );
		$cartes = '';

		foreach ( $service->formules as $i => $formule ) {
			$ligne = '' === $formule['delai'] && '' === $formule['prix']
				? ''
				: sprintf(
					'<p class="esw-service__formule-ligne">%1$s%2$s</p>',
					'' === $formule['delai'] ? '' : '<span>' . esc_html( $formule['delai'] ) . '</span>',
					'' === $formule['prix'] ? '' : '<strong>' . esc_html( $formule['prix'] ) . '</strong>'
				);

			$barre = null === $durees
				? ''
				: sprintf( '<span class="esw-service__formule-duree" aria-hidden="true"><span style="--esw-duree: %s"></span></span>', esc_attr( number_format( $durees[ $i ], 3, '.', '' ) ) );

			$cartes .= sprintf(
				'<li class="esw-service__formule"><span class="esw-service__formule-rang" aria-hidden="true"><svg class="esw-service__formule-anneau" viewBox="0 0 76 76" focusable="false"><path pathLength="1" d="%1$s"/></svg>%2$d</span><h3 class="esw-service__formule-nom">%3$s</h3>%4$s%5$s</li>',
				esc_attr( self::ANNEAUX[ $i % count( self::ANNEAUX ) ] ),
				$i + 1,
				esc_html( $formule['nom'] ),
				'' === $formule['texte'] ? '' : '<p class="esw-service__formule-texte">' . esc_html( $formule['texte'] ) . '</p>',
				'' === $ligne . $barre ? '' : '<div class="esw-service__formule-pied">' . $ligne . $barre . '</div>'
			);
		}

		return sprintf(
			'<ul class="esw-service__formules%1$s" role="list" style="--esw-formules: %2$d">%3$s</ul>',
			4 === count( $service->formules ) ? ' esw-service__formules--quatre' : '',
			count( $service->formules ),
			$cartes
		);
	}

	/**
	 * Durées relatives des formules, de 0 à 1, pour les barres : seulement
	 * si au moins deux formules ont un délai en semaines, écrit en chiffres
	 * (« 2 à 3 semaines » compte 3), et qu'ils diffèrent. Un délai d'une
	 * autre nature (« Réponse sous 48h ») : aucune barre.
	 *
	 * @param array<int, array{nom: string, texte: string, delai: string, prix: string}> $formules Formules nommées.
	 *
	 * @return float[]|null
	 */
	private static function durees( array $formules ): ?array {
		if ( count( $formules ) < 2 ) {
			return null;
		}

		$semaines = [];

		foreach ( $formules as $formule ) {
			if ( ! preg_match( '/semaines?\b/u', $formule['delai'] ) || ! preg_match_all( '/\d+/', $formule['delai'], $nombres ) ) {
				return null;
			}

			$semaines[] = max( array_map( 'intval', $nombres[0] ) );
		}

		$plus_long = max( $semaines );

		// Toutes égales : des barres pleines ne compareraient rien.
		return $plus_long > 0 && min( $semaines ) < $plus_long
			? array_map( static fn( int $n ): float => $n / $plus_long, $semaines )
			: null;
	}

	/**
	 * Le texte libre de l'éditeur : le détail du service, avec ses propres
	 * titres.
	 *
	 * @param \WP_Post $post Le service.
	 */
	private static function detail( \WP_Post $post ): string {
		// Contenu brut : une image ou une vidéo seule, sans texte, compte.
		if ( '' === trim( $post->post_content ) ) {
			return '';
		}

		$html = apply_filters( 'the_content', get_the_content( null, false, $post ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- filtre du cœur.

		return '' === trim( (string) $html ) ? '' : '<div class="esw-service__detail esw-apparition">' . $html . '</div>';
	}

	/**
	 * Les projets du type de projet lié : le favori, puis le suivant, en
	 * rangées de la page Réalisations ; un lien vers l'archive du type,
	 * s'il y a d'autres projets à y voir.
	 *
	 * @param Service $service Le service.
	 */
	private static function realisations( Service $service ): string {
		$type = $service->type_projet ? get_term( $service->type_projet, TypeRealisation::TAXONOMIE_TYPE ) : null;

		if ( ! $type instanceof \WP_Term ) {
			return '';
		}

		$posts = Groupes::projets( $type, self::PROJETS_AUTRES );

		if ( [] === $posts ) {
			return '';
		}

		Liste::prechargerPhotos( $posts );

		$rangees = '';

		foreach ( array_values( $posts ) as $rang => $post ) {
			$rangees .= Liste::rangee( Realisation::depuis( $post ), $rang, false, 'h3' );
		}

		// L'archive n'est proposée que si elle montre plus que la page.
		$lien = $type->count > count( $posts ) ? get_term_link( $type ) : '';

		return sprintf(
			'<section class="esw-service__realisations" aria-labelledby="esw-service-realisations-titre"><div class="esw-service__tete esw-apparition">%1$s%2$s</div><div class="esw-projets"><div class="esw-projets__liste">%3$s</div></div>%4$s</section>',
			self::surtitre( __( 'Réalisations', 'esquisse-web' ) ),
			self::titre( 'esw-service-realisations-titre', __( 'Des projets que j\'ai réalisés.', 'esquisse-web' ) ),
			$rangees,
			! is_string( $lien ) || '' === $lien
				? ''
				: sprintf(
					'<p class="esw-service__tous"><a class="esw-service__lien" href="%1$s">%2$s <span aria-hidden="true">→</span></a></p>',
					esc_url( $lien ),
					/* translators: %s: type de projet, « Site vitrine ». */
					esc_html( sprintf( __( 'Tous les projets « %s »', 'esquisse-web' ), $type->name ) )
				)
		);
	}

	/**
	 * Les questions propres au service, en accordéon.
	 *
	 * @param Service $service Le service.
	 */
	private static function questions( Service $service ): string {
		$faq = Accordeon::rendre( $service->questions, 'esw-service-faq' );

		if ( '' === $faq ) {
			return '';
		}

		return sprintf(
			'<section class="esw-service__questions" aria-labelledby="esw-service-questions-titre"><div class="esw-service__tete esw-apparition">%1$s%2$s</div><div class="esw-apparition" data-esw-delai="120">%3$s</div></section>',
			self::surtitre( __( 'Questions fréquentes', 'esquisse-web' ) ),
			self::titre( 'esw-service-questions-titre', __( 'Avant de se lancer.', 'esquisse-web' ) ),
			$faq
		);
	}

	/**
	 * Les autres services, en cartes de l'accueil.
	 *
	 * @param Service $service Le service affiché.
	 */
	private static function autres( Service $service ): string {
		$autres = array_values( array_filter( TypeService::services(), static fn( Service $s ): bool => $s->id !== $service->id ) );

		if ( [] === $autres ) {
			return '';
		}

		return sprintf(
			'<section class="esw-service__autres" aria-labelledby="esw-service-autres-titre"><div class="esw-service__tete esw-apparition">%1$s%2$s</div>%3$s</section>',
			self::surtitre( __( 'Services', 'esquisse-web' ) ),
			self::titre( 'esw-service-autres-titre', __( 'Vous avez un autre besoin ?', 'esquisse-web' ) ),
			Cartes::rendre( $autres, __( 'Découvrir', 'esquisse-web' ) )
		);
	}
}
