<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Affiche en haut de chaque page le template Elementor « Header ».
 *
 * Elementor gratuit n'a pas de Theme Builder : on coupe le header et le
 * footer d'Hello Elementor et on rend à la place un template enregistré
 * (Elementor > Modèles), pour que la cliente garde la main sur la
 * navigation dans l'éditeur. Le titre du template fait le lien : le
 * renommer dans Elementor retire le header, sans erreur.
 */
final class SiteHeader implements Hookable {

	public const TEMPLATE_TITLE = 'Header';

	public function register(): void {
		add_filter( 'hello_elementor_header_footer', '__return_false' );
		// Hello imprime son lien d'évitement APRÈS wp_body_open, donc après ce
		// header : au clavier, il faudrait traverser toute la navigation pour
		// l'atteindre (RGAA 12.7). On rend le nôtre devant le header.
		add_filter( 'hello_elementor_enable_skip_link', '__return_false' );
		add_action( 'wp_body_open', [ $this, 'render' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueueStyles' ], 20 );
	}

	/**
	 * Les feuilles du template dès le <head> : rendu sur wp_body_open, il
	 * verrait sinon les siennes imprimées en pied de page, et le header
	 * s'afficherait un instant sans style (décalage de mise en page mesuré).
	 *
	 * Priorité 20, après Hello : à 10, les feuilles d'Elementor passent avant
	 * reset.css et theme.css d'Hello, dont `.page-content a { underline }`
	 * l'emporte alors et souligne tous les boutons du contenu.
	 */
	public function enqueueStyles(): void {
		ElementorTemplate::enqueueStyles( self::TEMPLATE_TITLE );
	}

	/**
	 * Lien d'évitement, le template enroulé dans un <header> (le rendu
	 * Elementor n'émet que des <div>, le repère « banner » manquerait), puis
	 * la cible du lien.
	 *
	 * Le lien reprend les classes d'Hello, dont theme.css le masque hors
	 * focus. Sa cible est posée ici et non `#content` d'Hello : le gabarit
	 * « Elementor Pleine largeur » n'a pas de <main id="content">, le lien n'y
	 * mènerait nulle part. Sans template, ni header ni lien : rien à éviter.
	 */
	public function render(): void {
		$header = ElementorTemplate::wrapped( self::TEMPLATE_TITLE, 'header', 'esw-header' );

		if ( '' === $header ) {
			return;
		}

		printf(
			'<a class="skip-link screen-reader-text" href="#esw-contenu">%s</a>',
			esc_html__( 'Aller au contenu', 'esquisse-web' )
		);

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu Elementor, échappé par ses propres widgets.
		echo $header;

		// tabindex="-1" : le focus suit le lien jusqu'ici, la tabulation reprend au contenu.
		echo '<span id="esw-contenu" tabindex="-1"></span>';
	}
}
