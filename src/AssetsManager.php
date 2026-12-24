<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Mise en file des styles et scripts du thème.
 *
 * Trois façons de charger une feuille, de la plus ciblée à la plus large :
 *
 * 1. Un widget sur mesure déclare les siennes par get_style_depends() :
 *    elles ne se chargent que là où il est posé. Elles ne passent pas ici.
 * 2. Une section composée en widgets natifs porte une classe-marqueur
 *    (SECTIONS ci-dessous) : la feuille se charge sur les pages dont les
 *    données Elementor contiennent ce marqueur.
 * 3. Une page qui a besoin de règles propres a son fichier
 *    assets/css/pages/{slug}.css, chargé sur elle seule.
 *
 * Convention détaillée : 04-css-js-conventions.md du kit.
 */
final class AssetsManager implements Hookable {

	/**
	 * Marqueur => feuille. Le marqueur est une classe CSS posée à la main sur
	 * un conteneur ou un widget dans Elementor (onglet Avancé > Classes CSS).
	 *
	 * Une condition sur la page (is_front_page(), un slug) casse dès que la
	 * cliente pose la section ailleurs ; un chargement global sert les règles
	 * là où rien ne les utilise. Le marqueur dit exactement où elles servent.
	 *
	 * Exemple : 'esw-hero' => 'assets/css/components/hero.css',
	 */
	private const SECTIONS = [
		'esw-entete-section' => 'assets/css/components/entete-section.css',
		'esw-contact'        => 'assets/css/components/contact.css',
		'esw-texte-legal'    => 'assets/css/components/texte-legal.css',
	];

	/**
	 * Même principe pour les scripts, chargés en pied de page. Le handle est
	 * esw-{nom du fichier} : celui qu'un widget déclare pour le même script
	 * (WidgetsManager), qui n'est alors chargé qu'une fois.
	 */
	private const SCRIPTS = [
		'esw-apparition' => 'assets/js/components/apparition.js',
	];

	public function register(): void {
		// Priorité 20 : après Hello Elementor, dont les feuilles sont des
		// dépendances — reset.css d'Hello doit précéder les règles du thème.
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueueGlobalStyles' ], 20 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueueSectionAssets' ], 21 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueuePageStyles' ], 21 );
	}

	public function enqueueGlobalStyles(): void {
		// Polices de la charte (BrandFonts), puis jetons : tout le reste en dépend.
		$this->style( 'esw-fonts', 'assets/css/fonts.css', [] );
		$this->style( 'esw-variables', 'assets/css/variables.css', [] );

		// reset.css d'Hello avant nos règles — mais seulement s'il est là : son
		// réglage « désactiver reset.css » le retire, et WordPress n'imprime
		// pas une feuille dont une dépendance manque. global.css et tout ce
		// qui en dépend disparaîtraient sans erreur.
		$hello = wp_style_is( 'hello-elementor', 'registered' ) ? [ 'hello-elementor' ] : [];
		$this->style( 'esw-global', 'assets/css/global.css', [ ...$hello, 'esw-variables' ] );

		// Header et footer sont rendus sur toutes les pages (SiteHeader,
		// SiteFooter) : leurs feuilles se chargent donc partout.
		$this->style( 'esw-header', 'assets/css/components/header.css', [ 'esw-variables' ] );
		$this->style( 'esw-footer', 'assets/css/components/footer.css', [ 'esw-variables' ] );

		// Bouton WhatsApp : la feuille suit l'extension, et part avec elle.
		if ( wp_style_is( 'qlwapp-frontend', 'registered' ) ) {
			$this->style( 'esw-whatsapp', 'assets/css/components/whatsapp.css', [ 'esw-variables', 'qlwapp-frontend' ] );
		}
	}

	/**
	 * Feuilles et scripts des sections dont le marqueur est posé sur la page,
	 * ou dans les templates Header et Footer, rendus sur toutes les pages.
	 *
	 * Les données Elementor sont une méta déjà en cache d'objet, qu'Elementor
	 * lit de toute façon pour rendre la page.
	 *
	 * Limite : dans l'éditeur, un marqueur tout juste ajouté n'a d'effet
	 * qu'après enregistrement et rechargement de l'aperçu.
	 */
	public function enqueueSectionAssets(): void {
		if ( [] === self::SECTIONS && [] === self::SCRIPTS ) {
			return;
		}

		$donnees = $this->donneesElementor();

		if ( '' === $donnees ) {
			return;
		}

		foreach ( self::SECTIONS as $marqueur => $chemin ) {
			if ( self::contientMarqueur( $donnees, $marqueur ) ) {
				$this->style( 'esw-' . basename( $chemin, '.css' ), $chemin, [ 'esw-global' ] );
			}
		}

		foreach ( self::SCRIPTS as $marqueur => $chemin ) {
			if ( self::contientMarqueur( $donnees, $marqueur ) ) {
				$this->script( 'esw-' . basename( $chemin, '.js' ), $chemin );
			}
		}
	}

	/** Les données Elementor de la page affichée, des templates Header et Footer, et des templates des gabarits (appels, en-tête du blog). */
	private function donneesElementor(): string {
		$ids = [
			ElementorTemplate::findIdByTitle( SiteHeader::TEMPLATE_TITLE ),
			ElementorTemplate::findIdByTitle( SiteFooter::TEMPLATE_TITLE ),
		];

		if ( is_singular() ) {
			$ids[] = get_queried_object_id();
		}

		// Les pages projet et service sont des gabarits du thème : leur partie
		// éditable est un template Elementor, qui porte des marqueurs.
		if ( is_singular( Realisations\TypeRealisation::TYPE ) ) {
			$ids[] = ElementorTemplate::findIdByTitle( Realisations\Page::TEMPLATE_APPEL );
		}

		if ( is_singular( Services\TypeService::TYPE ) ) {
			$ids[] = ElementorTemplate::findIdByTitle( Services\Page::TEMPLATE_APPEL );
		}

		// Blog : en-tête de la page Blog, appel sous un article.
		if ( is_home() ) {
			$ids[] = ElementorTemplate::findIdByTitle( Blog\Archive::TEMPLATE_ENTETE );
		}

		if ( is_singular( 'post' ) ) {
			$ids[] = ElementorTemplate::findIdByTitle( Blog\Page::TEMPLATE_APPEL );
		}

		if ( is_404() ) {
			$ids[] = ElementorTemplate::findIdByTitle( Introuvable::TEMPLATE_TITLE );
		}

		$donnees = '';

		foreach ( array_filter( $ids ) as $id ) {
			$donnees .= (string) get_post_meta( $id, '_elementor_data', true );
		}

		return $donnees;
	}

	/**
	 * Le marqueur comme classe entière : « esw-hero » ne doit pas répondre à
	 * « esw-hero-bis ». Dans les données Elementor, une classe est bornée par
	 * un guillemet ou une espace.
	 *
	 * @param string $donnees  Données Elementor (JSON).
	 * @param string $marqueur Classe-marqueur.
	 */
	private static function contientMarqueur( string $donnees, string $marqueur ): bool {
		return 1 === preg_match( '/(?<=["\s])' . preg_quote( $marqueur, '/' ) . '(?=["\s])/', $donnees );
	}

	/** Feuille propre à la page : pages/{slug}.css, et accueil.css pour l'accueil. */
	public function enqueuePageStyles(): void {
		if ( is_front_page() ) {
			$slug = 'accueil';
		} elseif ( is_page() ) {
			$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		} else {
			return;
		}

		$this->style( 'esw-page-' . $slug, 'assets/css/pages/' . $slug . '.css', [ 'esw-global' ] );
	}

	/**
	 * Met une feuille en file si le fichier existe, versionnée par sa date de
	 * modification : le navigateur ne sert jamais une version périmée.
	 *
	 * @param string   $handle  Identifiant, préfixé esw-.
	 * @param string   $chemin  Chemin relatif au thème.
	 * @param string[] $deps    Dépendances.
	 */
	private function style( string $handle, string $chemin, array $deps ): void {
		$fichier = get_stylesheet_directory() . '/' . $chemin;

		if ( file_exists( $fichier ) ) {
			wp_enqueue_style( $handle, get_stylesheet_directory_uri() . '/' . $chemin, $deps, (string) filemtime( $fichier ) );
		}
	}

	/**
	 * Même chose pour un script, différé en pied de page.
	 *
	 * @param string $handle Identifiant, préfixé esw-.
	 * @param string $chemin Chemin relatif au thème.
	 */
	private function script( string $handle, string $chemin ): void {
		// Déjà enregistré par un widget (WidgetsManager) : sa déclaration
		// fait foi, une seconde serait ignorée sans erreur par WordPress.
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_enqueue_script( $handle );
			return;
		}

		$fichier = get_stylesheet_directory() . '/' . $chemin;

		if ( file_exists( $fichier ) ) {
			wp_enqueue_script(
				$handle,
				get_stylesheet_directory_uri() . '/' . $chemin,
				[],
				(string) filemtime( $fichier ),
				[
					'in_footer' => true,
					'strategy'  => 'defer',
				]
			);
		}
	}
}
