<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Affiche en bas de chaque page le template Elementor « Footer », et fournit
 * le crédit de réalisation [esw_credit].
 *
 * Même schéma que SiteHeader, qui coupe déjà le footer d'Hello. Les feuilles
 * ne sont pas remontées dans le <head> : hors de l'écran d'arrivée, leur
 * arrivée tardive ne décale rien de visible.
 */
final class SiteFooter implements Hookable {

	public const TEMPLATE_TITLE = 'Footer';

	private const CREDIT_NOM   = 'Esquisse Web';
	private const CREDIT_URL   = 'https://esquisse-web.fr';
	private const CREDIT_ICONE = 'assets/images/esquisse-web-icone.png';

	public function register(): void {
		// Priorité 5 : avant les scripts que WordPress et les extensions y déposent.
		add_action( 'wp_footer', [ $this, 'render' ], 5 );
		add_shortcode( 'esw_credit', [ $this, 'credit' ] );
	}

	/** Le template enroulé dans un <footer>, pour le repère « contentinfo ». */
	public function render(): void {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu Elementor, échappé par ses propres widgets.
		echo ElementorTemplate::wrapped( self::TEMPLATE_TITLE, 'footer', 'esw-footer' );
	}

	/**
	 * « Site réalisé par Esquisse Web ». Son contenu vit ici, pas dans
	 * Elementor : ce n'est pas un texte de la cliente, et l'adresse de l'icône
	 * suit le site d'un environnement à l'autre. Sa place se choisit dans le
	 * template, avec un widget Shortcode.
	 */
	public function credit(): string {
		return sprintf(
			'<p class="esw-credit">%1$s <a class="esw-credit__lien" href="%2$s" target="_blank" rel="noopener noreferrer"><img class="esw-credit__icone" src="%3$s" alt="" width="24" height="24" loading="lazy" decoding="async">%4$s<span class="screen-reader-text"> %5$s</span></a></p>',
			esc_html__( 'Site réalisé par', 'esquisse-web' ),
			esc_url( self::CREDIT_URL ),
			esc_url( get_stylesheet_directory_uri() . '/' . self::CREDIT_ICONE ),
			esc_html( self::CREDIT_NOM ),
			esc_html__( '(nouvel onglet)', 'esquisse-web' )
		);
	}
}
