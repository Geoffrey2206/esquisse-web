<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Enregistre la catégorie et les widgets Elementor sur mesure du thème.
 *
 * Un widget sur mesure comble un manque précis d'Elementor gratuit : une
 * structure qu'il ne sait pas produire. Tout le reste se fait en widgets
 * natifs, pour que la cliente garde la main (ADR 0001).
 *
 * Les fichiers CSS et JS ne sont pas mis en file ici : chaque widget les
 * déclare par get_style_depends() / get_script_depends(), ce qui les charge
 * uniquement sur les pages où le widget est réellement présent.
 */
final class WidgetsManager implements Hookable {

	public const CATEGORIE = 'esw';

	/**
	 * Widgets du thème : une ligne par classe.
	 *
	 * @var array<int, class-string<\Elementor\Widget_Base>>
	 */
	private const WIDGETS = [
		Widgets\Navigation::class,
		Widgets\ListeLiens::class,
		Widgets\BoutonAppel::class,
		Widgets\Logo::class,
		Widgets\Hero::class,
		Widgets\Services::class,
		Widgets\ServicesListe::class,
		Widgets\ServicesRaccourcis::class,
		Widgets\ServicesCercles::class,
		Widgets\Engagements::class,
		Widgets\Faq::class,
		Widgets\Methode::class,
		Widgets\Realisations::class,
		Widgets\RealisationsGroupes::class,
		Widgets\Avis::class,
		Widgets\APropos::class,
		Widgets\ContactFormulaire::class,
		Widgets\Encadre::class,
		Widgets\PageIntrouvable::class,
	];

	/**
	 * Feuilles des widgets : handle => chemin depuis le thème. Un handle
	 * déclaré ici n'est chargé que si un widget le demande.
	 */
	private const STYLES = [
		'esw-navigation'         => 'assets/css/components/navigation.css',
		'esw-liste-liens'        => 'assets/css/components/liste-liens.css',
		'esw-bouton-appel'       => 'assets/css/components/bouton-appel.css',
		'esw-logo'               => 'assets/css/components/logo.css',
		'esw-hero'               => 'assets/css/components/hero.css',
		'esw-services'           => 'assets/css/components/services.css',
		'esw-services-liste'     => 'assets/css/components/services-liste.css',
		'esw-services-cercles'   => 'assets/css/components/services-cercles.css',
		'esw-service'            => 'assets/css/components/service.css',
		'esw-engagements'        => 'assets/css/components/engagements.css',
		'esw-faq'                => 'assets/css/components/faq.css',
		'esw-methode'            => 'assets/css/components/methode.css',
		'esw-realisations'       => 'assets/css/components/realisations.css',
		'esw-realisations-liste' => 'assets/css/components/realisations-liste.css',
		'esw-realisation'        => 'assets/css/components/realisation.css',
		'esw-visionneuse'        => 'assets/css/components/visionneuse.css',
		'esw-avis'               => 'assets/css/components/avis.css',
		'esw-apropos'            => 'assets/css/components/apropos.css',
		'esw-contact-formulaire' => 'assets/css/components/contact-formulaire.css',
		'esw-blog'               => 'assets/css/components/blog.css',
		'esw-article'            => 'assets/css/components/article.css',
		'esw-encadre'            => 'assets/css/components/encadre.css',
		'esw-page-introuvable'   => 'assets/css/components/page-introuvable.css',
	];

	/**
	 * Scripts : handle => [ chemin, dépendances ]. `swiper` est celui
	 * qu'Elementor enregistre déjà (v8) : ne jamais en embarquer une copie.
	 */
	private const SCRIPTS = [
		'esw-navigation'         => [ 'assets/js/components/navigation.js', [] ],
		'esw-bouton-appel'       => [ 'assets/js/components/bouton-appel.js', [] ],
		'esw-hero'               => [ 'assets/js/components/hero.js', [] ],
		'esw-apparition'         => [ 'assets/js/components/apparition.js', [] ],
		'esw-methode'            => [ 'assets/js/components/methode.js', [] ],
		'esw-realisations'       => [ 'assets/js/components/realisations.js', [] ],
		'esw-realisations-liste' => [ 'assets/js/components/realisations-liste.js', [] ],
		'esw-realisation'        => [ 'assets/js/components/realisation.js', [] ],
		'esw-visionneuse'        => [ 'assets/js/components/visionneuse.js', [] ],
		'esw-avis'               => [ 'assets/js/components/avis.js', [] ],
		'esw-apropos'            => [ 'assets/js/components/apropos.js', [] ],
		'esw-faq'                => [ 'assets/js/components/faq.js', [] ],
		'esw-contact-formulaire' => [ 'assets/js/components/contact-formulaire.js', [] ],
		'esw-article'            => [ 'assets/js/components/article.js', [] ],
		'esw-blog'               => [ 'assets/js/components/blog.js', [] ],
		'esw-service'            => [ 'assets/js/components/service.js', [] ],
		'esw-services-liste'     => [ 'assets/js/components/services-liste.js', [] ],
	];

	public function register(): void {
		add_action( 'elementor/elements/categories_registered', [ $this, 'registerCategory' ] );
		add_action( 'elementor/widgets/register', [ $this, 'registerWidgets' ] );
		// L'aperçu de l'éditeur est une page publique : wp_enqueue_scripts y suffit.
		add_action( 'wp_enqueue_scripts', [ $this, 'registerAssets' ] );
	}

	public function registerCategory( \Elementor\Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			self::CATEGORIE,
			[
				'title' => __( 'Widgets du site', 'esquisse-web' ),
				'icon'  => 'eicon-star',
			]
		);
	}

	public function registerWidgets( \Elementor\Widgets_Manager $widgets_manager ): void {
		foreach ( self::WIDGETS as $classe ) {
			$widgets_manager->register( new $classe() );
		}
	}

	/**
	 * Déclare — sans les mettre en file — les assets des widgets.
	 *
	 * Les feuilles dépendent de esw-global : elles passent après reset.css
	 * d'Hello et les règles globales du thème, enregistrées à la priorité 20.
	 * Versionnés par filemtime() : un fichier modifié invalide le cache.
	 */
	public function registerAssets(): void {
		$dir = get_stylesheet_directory();
		$uri = get_stylesheet_directory_uri();

		foreach ( self::STYLES as $handle => $chemin ) {
			if ( file_exists( $dir . '/' . $chemin ) ) {
				wp_register_style( $handle, $uri . '/' . $chemin, [ 'esw-global' ], (string) filemtime( $dir . '/' . $chemin ) );
			}
		}

		foreach ( self::SCRIPTS as $handle => [ $chemin, $dependances ] ) {
			if ( file_exists( $dir . '/' . $chemin ) ) {
				wp_register_script(
					$handle,
					$uri . '/' . $chemin,
					$dependances,
					(string) filemtime( $dir . '/' . $chemin ),
					[
						'in_footer' => true,
						'strategy'  => 'defer',
					]
				);
			}
		}
	}
}
