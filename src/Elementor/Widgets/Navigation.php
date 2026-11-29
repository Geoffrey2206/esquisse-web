<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Navigation du site : logo, liens, bouton de contact, et menu plein écran
 * en dessous de 1000 px.
 *
 * Elementor gratuit n'a pas de widget de menu (Nav Menu est réservé à Pro).
 * Les liens viennent d'un menu WordPress (Apparence > Menus) : le lien de la
 * page en cours y reçoit aria-current="page" sans code, et le pied de page
 * pourra lire le même menu. Logos, boutons et coordonnées sont des réglages
 * du widget.
 *
 * Le menu mobile est un <dialog> modal : Échap, focus gardé dans le menu,
 * reste de la page inerte et retour du focus au bouton d'ouverture sont
 * ceux du navigateur. Les boutons l'ouvrent et le ferment sans JS (commandes
 * d'invocation) ; navigation.js couvre les navigateurs qui ne les ont pas.
 *
 * Les états du header (transparent sur le hero, barre fixe au défilement)
 * vivent sur <header class="esw-header"> : voir SiteHeader et header.css.
 */
final class Navigation extends Widget_Base {

	use CibleLien;

	/** Emplacement de menu d'Hello Elementor, libellé « Header ». */
	private const EMPLACEMENT = 'menu-1';

	/**
	 * Logos par défaut : wordmarks de la charte, texte vectorisé, 460 × 124.
	 * Les wordmark-*.svg d'origine écrivent le texte en Alex Brush et EB
	 * Garamond sans les embarquer : chargés en <img>, ils n'ont pas accès aux
	 * polices de la page et s'affichent dans une police de repli.
	 */
	private const LOGO_FONCE = 'assets/images/logo-assets/wordmark-teal-vectorise.svg';
	private const LOGO_CLAIR = 'assets/images/logo-assets/wordmark-blanc-vectorise.svg';
	private const LOGO_DIMS  = [ 460, 124 ];

	public function get_name(): string {
		return 'esw-navigation';
	}

	public function get_title(): string {
		return __( 'Navigation du site', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-nav-menu';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'menu', 'navigation', 'header', 'en-tête', 'logo' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-navigation' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-navigation' ];
	}

	/** Lit les menus WordPress : jamais servi depuis le cache d'Elementor. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->registerMenuControls();
		$this->registerLogoControls();
		$this->registerBoutonControls();
		$this->registerMobileControls();
	}

	private function registerMenuControls(): void {
		$this->start_controls_section( 'section_menu', [ 'label' => __( 'Menu', 'esquisse-web' ) ] );

		$options = [ '' => __( 'Emplacement « Header »', 'esquisse-web' ) ];

		foreach ( wp_get_nav_menus() as $menu ) {
			$options[ (string) $menu->term_id ] = $menu->name;
		}

		$this->add_control(
			'menu',
			[
				'label'       => __( 'Menu affiché', 'esquisse-web' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $options,
				'default'     => '',
				'description' => __( 'Les liens se modifient dans Apparence > Menus. Seul le premier niveau est affiché. Six liens courts au plus : au-delà, la barre déborde sur le logo vers 1000 px de large.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	private function registerLogoControls(): void {
		$this->start_controls_section( 'section_logo', [ 'label' => __( 'Logo', 'esquisse-web' ) ] );

		$this->add_control(
			'logo',
			[
				'label'   => __( 'Logo sur fond clair', 'esquisse-web' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => get_stylesheet_directory_uri() . '/' . self::LOGO_FONCE ],
			]
		);

		$this->add_control(
			'logo_clair',
			[
				'label'       => __( 'Logo sur fond sombre', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => get_stylesheet_directory_uri() . '/' . self::LOGO_CLAIR ],
				'description' => __( 'Sur la photo du hero et dans le menu mobile.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'logo_alt',
			[
				'label'       => __( 'Texte alternatif', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Esquisse Web — Accueil', 'esquisse-web' ),
				'description' => __( 'Lu à la place du logo, qui mène à l\'accueil.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	private function registerBoutonControls(): void {
		$this->start_controls_section( 'section_bouton', [ 'label' => __( 'Bouton', 'esquisse-web' ) ] );

		$this->add_control(
			'bouton_texte',
			[
				'label'       => __( 'Texte', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Me contacter', 'esquisse-web' ),
				'description' => __( 'Masqué sous 560 px : le menu mobile a le sien. Vide : pas de bouton.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'bouton_lien',
			[
				'label'   => __( 'Lien', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/contact/' ) ],
			]
		);

		$this->end_controls_section();
	}

	private function registerMobileControls(): void {
		$this->start_controls_section( 'section_mobile', [ 'label' => __( 'Menu mobile', 'esquisse-web' ) ] );

		$this->add_control(
			'mobile_bouton_texte',
			[
				'label'   => __( 'Texte du bouton', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Diagnostic gratuit', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'mobile_bouton_lien',
			[
				'label'   => __( 'Lien du bouton', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/contact/' ) ],
			]
		);

		$this->add_control(
			'mobile_email',
			[
				'label'   => __( 'E-mail', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'contact@esquisse-web.fr',
			]
		);

		$this->add_control(
			'mobile_mention',
			[
				'label'   => __( 'Mention', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Avignon · Orange · Vaucluse', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$dialog  = 'esw-menu-mobile-' . $this->get_id();
		$alt     = (string) ( $s['logo_alt'] ?? '' );
		$accueil = home_url( '/' );
		$liens   = $this->menu( $s, '<ul class="esw-nav__liste">%3$s</ul>' );

		echo '<div class="esw-nav">';

		printf(
			'<a class="esw-nav__logo" href="%1$s">%2$s%3$s</a>',
			esc_url( $accueil ),
			$this->logo( (array) ( $s['logo'] ?? [] ), self::LOGO_FONCE, 'esw-nav__logo-img esw-nav__logo-img--fonce', $alt, 'eager' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise échappée par logo().
			$this->logo( (array) ( $s['logo_clair'] ?? [] ), self::LOGO_CLAIR, 'esw-nav__logo-img esw-nav__logo-img--clair', $alt, 'eager' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise échappée par logo().
		);

		if ( '' !== $liens ) {
			printf(
				'<nav class="esw-nav__liens" aria-label="%1$s">%2$s</nav>',
				esc_attr__( 'Navigation principale', 'esquisse-web' ),
				$liens // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sortie de wp_nav_menu(), échappée par son walker.
			);
		} elseif ( $this->enEdition() ) {
			printf(
				'<p class="esw-nav__vide">%s</p>',
				esc_html__( 'Aucun menu : en créer un dans Apparence > Menus, à l\'emplacement « Header ».', 'esquisse-web' )
			);
		}

		echo '<div class="esw-nav__actions">';
		$this->bouton( $s, 'bouton', 'esw-nav__bouton', false );
		printf(
			'<button type="button" class="esw-nav__burger" commandfor="%1$s" command="show-modal" aria-haspopup="dialog" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
			esc_attr( $dialog ),
			esc_attr__( 'Ouvrir le menu', 'esquisse-web' ),
			'<svg width="20" height="14" viewBox="0 0 20 14" aria-hidden="true" focusable="false"><path d="M1 1h18M1 7h18M8 13h11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" fill="none"/></svg>'
		);
		echo '</div>';

		$this->renderMenuMobile( $s, $dialog, $accueil, $alt );

		echo '</div>';
	}

	/**
	 * Le menu plein écran. Fermé, un <dialog> n'est ni affiché ni lu.
	 *
	 * @param array<string, mixed> $s       Réglages du widget.
	 * @param string               $dialog  Identifiant du <dialog>.
	 * @param string               $accueil URL de l'accueil.
	 * @param string               $alt     Texte alternatif du logo.
	 */
	private function renderMenuMobile( array $s, string $dialog, string $accueil, string $alt ): void {
		printf( '<dialog id="%1$s" class="esw-menu-mobile" aria-label="%2$s">', esc_attr( $dialog ), esc_attr__( 'Menu principal', 'esquisse-web' ) );

		// Décor : deux cercles et un arc orange, qui tournent à l'ouverture. Couleurs dans navigation.css.
		echo '<svg class="esw-menu-mobile__decor" viewBox="0 0 400 400" aria-hidden="true" focusable="false"><circle class="esw-menu-mobile__cercle" cx="200" cy="200" r="198" fill="none" stroke-width="1.2"/><circle class="esw-menu-mobile__cercle esw-menu-mobile__cercle--sauge" cx="230" cy="185" r="160" fill="none" stroke-width="1"/><path class="esw-menu-mobile__arc" d="M 200 2 A 198 198 0 0 1 370 100" fill="none" stroke-width="2" stroke-linecap="round"/></svg>';

		printf(
			'<div class="esw-menu-mobile__haut"><a class="esw-menu-mobile__logo" href="%1$s">%2$s</a><button type="button" class="esw-menu-mobile__fermer" commandfor="%3$s" command="close" aria-label="%4$s" autofocus>%5$s</button></div>',
			esc_url( $accueil ),
			$this->logo( (array) ( $s['logo_clair'] ?? [] ), self::LOGO_CLAIR, 'esw-menu-mobile__logo-img', $alt, '' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise échappée par logo().
			esc_attr( $dialog ),
			esc_attr__( 'Fermer le menu', 'esquisse-web' ),
			'<svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2 2l12 12M14 2L2 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>'
		);

		$liens = $this->menu(
			$s,
			'<ol class="esw-menu-mobile__liste">%3$s</ol>',
			[
				'link_before' => '<span class="esw-menu-mobile__libelle">',
				'link_after'  => '</span><span class="esw-menu-mobile__fleche" aria-hidden="true">→</span>',
			]
		);

		if ( '' !== $liens ) {
			printf(
				'<nav class="esw-menu-mobile__nav" aria-label="%1$s">%2$s</nav>',
				esc_attr__( 'Navigation principale', 'esquisse-web' ),
				$liens // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sortie de wp_nav_menu(), échappée par son walker.
			);
		}

		echo '<div class="esw-menu-mobile__pied">';
		$this->bouton( $s, 'mobile_bouton', 'esw-menu-mobile__bouton', true );

		$email   = sanitize_email( (string) ( $s['mobile_email'] ?? '' ) );
		$mention = (string) ( $s['mobile_mention'] ?? '' );

		if ( '' !== $email || '' !== $mention ) {
			echo '<div class="esw-menu-mobile__infos">';

			if ( '' !== $email ) {
				// Coupure permise après l'arobase : l'adresse tient sur un écran de 320 px.
				[ $local, $domaine ] = explode( '@', $email, 2 );
				printf(
					'<a href="%1$s">%2$s@<wbr>%3$s</a>',
					esc_url( 'mailto:' . antispambot( $email ) ),
					esc_html( antispambot( $local ) ),
					esc_html( antispambot( $domaine ) )
				);
			}

			if ( '' !== $mention ) {
				printf( '<span>%s</span>', esc_html( $mention ) );
			}

			echo '</div>';
		}

		echo '</div></dialog>';
	}

	/**
	 * Le menu WordPress choisi, ou celui de l'emplacement « Header », au
	 * premier niveau. Chaîne vide s'il n'y en a pas.
	 *
	 * Le même menu est rendu deux fois (barre et menu mobile) : les
	 * identifiants menu-item-{ID} de ses <li> seraient en double, on les retire.
	 *
	 * @param array<string, mixed> $s          Réglages du widget.
	 * @param string               $items_wrap Balise enveloppe, %3$s pour les éléments.
	 * @param array<string, mixed> $extra      Arguments de wp_nav_menu() en plus.
	 */
	private function menu( array $s, string $items_wrap, array $extra = [] ): string {
		$args = [
			'container'   => false,
			'depth'       => 1,
			'fallback_cb' => false,
			'echo'        => false,
			'items_wrap'  => $items_wrap,
		] + $extra;

		$menu = absint( $s['menu'] ?? 0 );

		if ( $menu > 0 ) {
			$args['menu'] = $menu;
		} else {
			$args['theme_location'] = self::EMPLACEMENT;
		}

		add_filter( 'nav_menu_item_id', '__return_empty_string' );
		$html = wp_nav_menu( $args );
		remove_filter( 'nav_menu_item_id', '__return_empty_string' );

		return is_string( $html ) ? $html : '';
	}

	/**
	 * Un bouton-lien du widget, s'il a un texte et une adresse.
	 *
	 * @param array<string, mixed> $s      Réglages du widget.
	 * @param string               $cle    Préfixe des réglages : {cle}_texte, {cle}_lien.
	 * @param string               $classe Classe du lien.
	 * @param bool                 $fleche Flèche décorative après le texte.
	 */
	private function bouton( array $s, string $cle, string $classe, bool $fleche ): void {
		$texte = (string) ( $s[ $cle . '_texte' ] ?? '' );
		$lien  = (array) ( $s[ $cle . '_lien' ] ?? [] );
		$url   = (string) ( $lien['url'] ?? '' );

		if ( '' === $texte || '' === $url ) {
			return;
		}

		printf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
			esc_attr( $classe ),
			esc_url( $url ),
			$this->attributsCibleLien( $lien ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par le trait.
			esc_html( $texte ),
			$fleche ? ' <span aria-hidden="true">→</span>' : ''
		);
	}

	/**
	 * Balise <img> d'un logo : image de la médiathèque (avec srcset), ou
	 * fichier du thème par défaut, dimensions connues pour ne rien décaler.
	 *
	 * @param array<string, mixed> $media   Valeur du contrôle MEDIA.
	 * @param string               $defaut  Chemin du logo par défaut dans le thème.
	 * @param string               $classe  Classe de l'image.
	 * @param string               $alt     Texte alternatif.
	 * @param string               $loading eager pour les logos de la barre, visibles
	 *                                      dès l'arrivée ; vide pour celui du menu
	 *                                      mobile (un loading posé ici, l'optimiseur
	 *                                      d'images en ajoutait un second).
	 */
	private function logo( array $media, string $defaut, string $classe, string $alt, string $loading ): string {
		$id = absint( $media['id'] ?? 0 );

		if ( $id > 0 ) {
			return wp_get_attachment_image(
				$id,
				'medium_large',
				false,
				[
					'class'    => $classe,
					'alt'      => $alt,
					'loading'  => '' === $loading ? false : $loading,
					'decoding' => 'async',
					'sizes'    => '150px',
				]
			);
		}

		$url_defaut = get_stylesheet_directory_uri() . '/' . $defaut;
		$url        = (string) ( $media['url'] ?? '' );
		$url        = '' === $url ? $url_defaut : $url;
		$dims       = $url === $url_defaut ? sprintf( ' width="%d" height="%d"', self::LOGO_DIMS[0], self::LOGO_DIMS[1] ) : '';

		return sprintf(
			'<img class="%1$s" src="%2$s" alt="%3$s"%4$s%5$s decoding="async">',
			esc_attr( $classe ),
			esc_url( $url ),
			esc_attr( $alt ),
			$dims,
			'' === $loading ? '' : ' loading="' . esc_attr( $loading ) . '"'
		);
	}

	private function enEdition(): bool {
		return \Elementor\Plugin::$instance->editor->is_edit_mode();
	}
}
