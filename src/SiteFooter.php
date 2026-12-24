<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Affiche en bas de chaque page le template Elementor « Footer », et fournit
 * les shortcodes du pied de page : crédit de réalisation [esw_credit] et
 * année en cours [esw_annee].
 *
 * Même schéma que SiteHeader, qui coupe déjà le footer d'Hello. Les feuilles
 * ne sont pas remontées dans le <head> : hors de l'écran d'arrivée, leur
 * arrivée tardive ne décale rien de visible.
 */
final class SiteFooter implements Hookable {

	public const TEMPLATE_TITLE = 'Footer';

	/** Réglage de page Elementor : pied de page sans l'appel « Parlons de votre projet ». */
	public const REGLAGE_SANS_APPEL = 'esw_footer_sans_appel';

	private const CREDIT_NOM   = 'Esquisse Web';
	private const CREDIT_URL   = 'https://esquisse-web.fr';
	private const CREDIT_ICONE = 'assets/images/logo-assets/esquisse-web-icone-mini-negatif.svg';

	public function register(): void {
		add_action( 'elementor/documents/register_controls', [ $this, 'registerPageSetting' ] );
		// Priorité 5 : avant les scripts que WordPress et les extensions y déposent.
		add_action( 'wp_footer', [ $this, 'render' ], 5 );
		add_shortcode( 'esw_credit', [ $this, 'credit' ] );
		add_shortcode( 'esw_annee', [ $this, 'annee' ] );
	}

	/**
	 * Réglage « Masquer l'appel à prendre contact » (Réglages de la page) :
	 * sur la page Contact, l'appel mènerait à la page où l'on se trouve déjà.
	 *
	 * @param \Elementor\Core\Base\Document $document Document en cours d'enregistrement de ses contrôles.
	 */
	public function registerPageSetting( \Elementor\Core\Base\Document $document ): void {
		if ( ! $document instanceof \Elementor\Core\DocumentTypes\PageBase ) {
			return;
		}

		$document->start_controls_section(
			'esw_section_footer',
			[
				'label' => __( 'Pied de page', 'esquisse-web' ),
				'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
			]
		);

		$document->add_control(
			self::REGLAGE_SANS_APPEL,
			[
				'label'        => __( 'Masquer l\'appel à prendre contact', 'esquisse-web' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'description'  => __( 'Retire le bloc « Parlons de votre projet » du pied de page, par exemple sur la page Contact. Visible après rechargement de l\'aperçu.', 'esquisse-web' ),
			]
		);

		$document->end_controls_section();
	}

	/** Le template enroulé dans un <footer>, pour le repère « contentinfo ». */
	public function render(): void {
		$classe = $this->isSansAppel() ? 'esw-footer esw-footer--sans-appel' : 'esw-footer';

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu Elementor, échappé par ses propres widgets.
		echo ElementorTemplate::wrapped( self::TEMPLATE_TITLE, 'footer', $classe );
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

	/**
	 * L'année en cours, pour la mention « © » : les balises dynamiques sont
	 * réservées à Elementor Pro, et le widget Texte exécute les shortcodes.
	 */
	public function annee(): string {
		return esc_html( wp_date( 'Y' ) );
	}

	/**
	 * Le réglage de la page, puis le filtre esw_footer_sans_appel : une page
	 * rendue par le thème, qui porte son propre appel, n'a pas de réglages
	 * Elementor et s'en sert (Realisations\Gabarits).
	 */
	private function isSansAppel(): bool {
		$sans_appel = false;

		if ( is_singular() && ElementorTemplate::isAvailable() ) {
			$document   = \Elementor\Plugin::$instance->documents->get( get_queried_object_id() );
			$sans_appel = $document && 'yes' === $document->get_settings( self::REGLAGE_SANS_APPEL );
		}

		return (bool) apply_filters( 'esw_footer_sans_appel', $sans_appel );
	}
}
