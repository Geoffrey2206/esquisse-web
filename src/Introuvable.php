<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Elementor\Widgets\PageIntrouvable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Page 404 (404.php) : le template Elementor « Page 404 », sous l'en-tête
 * transparent du hero.
 *
 * Même schéma que SiteHeader : le titre du template fait le lien. Renommé ou
 * dépublié dans Elementor, la page garde un titre et un lien vers l'accueil,
 * sous l'en-tête ordinaire.
 */
final class Introuvable implements Hookable {

	public const TEMPLATE_TITLE = 'Page 404';

	public function register(): void {
		// Priorité 22 : après WidgetsManager (10), qui enregistre les feuilles, et Hello (20).
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueueStyles' ], 22 );
		add_filter( 'esw_header_sur_hero', [ $this, 'headerSurHero' ] );
	}

	/** Les feuilles du template dès le <head>, pour un premier affichage déjà en place. */
	public function enqueueStyles(): void {
		if ( is_404() ) {
			ElementorTemplate::enqueueStyles( self::TEMPLATE_TITLE );
		}
	}

	/**
	 * En-tête crème sur la carte sombre du widget. Sans lui (template absent,
	 * vidé ou refait autrement), la page est claire : il y serait illisible.
	 *
	 * @param mixed $sur_hero Valeur du filtre.
	 */
	public function headerSurHero( $sur_hero ): bool {
		if ( ! is_404() ) {
			return (bool) $sur_hero;
		}

		$id = ElementorTemplate::isAvailable() ? ElementorTemplate::findIdByTitle( self::TEMPLATE_TITLE ) : null;

		return null !== $id
			&& str_contains( (string) get_post_meta( $id, '_elementor_data', true ), '"widgetType":"' . PageIntrouvable::NOM . '"' );
	}

	/** Contenu de la page, prêt à imprimer. */
	public static function rendre(): string {
		$page = ElementorTemplate::wrapped( self::TEMPLATE_TITLE, 'main', 'esw-page-introuvable' );

		if ( '' !== $page ) {
			return $page;
		}

		return sprintf(
			'<main class="site-main"><div class="page-header"><h1 class="entry-title">%1$s</h1></div><div class="page-content"><p><a href="%2$s">%3$s</a></p></div></main>',
			esc_html__( 'Cette page est introuvable.', 'esquisse-web' ),
			esc_url( home_url( '/' ) ),
			esc_html__( 'Revenir à l\'accueil', 'esquisse-web' )
		);
	}
}
