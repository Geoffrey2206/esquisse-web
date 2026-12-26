<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Services\Service;
use EsquisseWeb\Theme\Services\TypeService;
use EsquisseWeb\Theme\Support\Fleche;
use EsquisseWeb\Theme\Support\PhotoRognee;

/**
 * Les services de la page Services (maquettes « Trait-Paralleles » et
 * « Trait-Mobile ») : un article par service, grande photo ronde sur un
 * bord de l'écran, à droite puis à gauche ; de l'autre côté, le mot-clé,
 * le nom, l'accroche, le nom et le délai des formules, le prix et le lien
 * vers la page du service. Le détail des formules, ce qui est inclus et
 * l'appel au diagnostic restent sur la page du service : répété à chaque
 * article, l'appel concurrençait le lien.
 *
 * Quatre traits parallèles passent d'une photo à la suivante et se tracent
 * au défilement : services-liste.js les calcule dans le SVG vide rendu
 * ici. Sans JS, pas de traits, rien d'autre ne change.
 *
 * Tout vient du type de contenu (menu Services) ; le widget ne règle que
 * le texte du lien. L'identifiant de chaque article est l'adresse du
 * service (#site-vitrine) : le widget « Raccourcis des services » y mène.
 *
 * Une liste de contenus structurés : hors de portée d'Elementor gratuit,
 * sans boucle ni balises dynamiques (ADR 0001).
 */
final class ServicesListe extends Widget_Base {

	public const STYLE = 'esw-services-liste';

	public const SCRIPT = 'esw-services-liste';

	public function get_name(): string {
		return 'esw-services-liste';
	}

	public function get_title(): string {
		return __( 'Liste des services', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'prestations', 'formules', 'offres', 'tarifs' ];
	}

	public function get_style_depends(): array {
		return [ self::STYLE ];
	}

	public function get_script_depends(): array {
		return [ 'esw-apparition', self::SCRIPT ];
	}

	/** Lit les services en base : jamais mis en cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_liens', [ 'label' => __( 'Lien', 'esquisse-web' ) ] );

		$this->add_control(
			'aide',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Les services, leurs textes, formules et photos se modifient dans le menu Services du tableau de bord ; leur ordre par l\'attribut « Ordre ».', 'esquisse-web' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'detail_texte',
			[
				'label'       => __( 'Texte du lien vers le service', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Le service en détail', 'esquisse-web' ),
				'description' => __( 'Vers la page du service, quand le service n\'a pas son propre « Texte du lien ». Vide : pas de lien.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$services = TypeService::services();

		if ( [] === $services ) {
			return;
		}

		$s     = $this->get_settings_for_display();
		$texte = trim( (string) ( $s['detail_texte'] ?? '' ) );

		echo '<div class="esw-services-liste"><svg class="esw-services-liste__traits" aria-hidden="true" focusable="false"></svg>';

		foreach ( $services as $service ) {
			echo $this->article( $service, $texte ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par article().
		}

		echo '</div>';
	}

	/**
	 * Un service.
	 *
	 * @param Service $service Le service.
	 * @param string  $texte   Texte du lien, si le service n'a pas le sien.
	 */
	private function article( Service $service, string $texte ): string {
		$titre_id = 'esw-service-' . $service->slug;

		return sprintf(
			'<article class="esw-services-liste__service" id="%1$s" aria-labelledby="%2$s"><div class="esw-services-liste__visuel"><span class="esw-services-liste__photo">%3$s</span></div><div class="esw-services-liste__corps esw-apparition">%4$s<h2 class="esw-services-liste__nom" id="%2$s">%5$s</h2>%6$s%7$s%8$s%9$s</div></article>',
			esc_attr( $service->slug ),
			esc_attr( $titre_id ),
			$this->photo( $service ),
			'' === $service->mot_cle ? '' : '<p class="esw-services-liste__mot-cle">' . esc_html( $service->mot_cle ) . '</p>',
			esc_html( $service->nom ),
			'' === $service->accroche ? '' : '<p class="esw-services-liste__accroche">' . esc_html( $service->accroche ) . '</p>',
			$this->formules( $service ),
			'' === $service->prix ? '' : '<p class="esw-services-liste__prix">' . esc_html( $service->prix ) . '</p>',
			$this->lien( $service, $texte )
		);
	}

	/**
	 * Le nom et le délai de chaque formule.
	 *
	 * @param Service $service Le service.
	 */
	private function formules( Service $service ): string {
		$items = '';

		foreach ( $service->formules as $formule ) {
			$items .= sprintf(
				'<li><strong>%1$s</strong>%2$s</li>',
				esc_html( $formule['nom'] ),
				'' === $formule['delai'] ? '' : ' <span>' . esc_html( $formule['delai'] ) . '</span>'
			);
		}

		return '' === $items ? '' : '<ul class="esw-services-liste__formules" role="list">' . $items . '</ul>';
	}

	/**
	 * Le lien vers la page du service, en pilule.
	 *
	 * @param Service $service Le service.
	 * @param string  $commun  Texte du lien, si le service n'a pas le sien.
	 */
	private function lien( Service $service, string $commun ): string {
		$texte = '' === $service->lien_texte ? $commun : $service->lien_texte;

		if ( '' === $texte ) {
			return '';
		}

		// Le texte commun est le même pour tous : le nom du service suit,
		// pour distinguer les liens dans la liste d'un lecteur d'écran.
		return sprintf(
			'<p class="esw-services-liste__actions"><a class="esw-services-liste__detail" href="%1$s"><span class="esw-services-liste__long">%2$s%3$s</span><span class="esw-services-liste__court">%4$s%5$s</span> <span aria-hidden="true">' . Fleche::DROITE . '</span></a></p>',
			esc_url( $service->lien ),
			esc_html( $texte ),
			'' === $service->lien_texte ? $this->nomCache( $service ) : '',
			esc_html__( 'Découvrir', 'esquisse-web' ),
			$this->nomCache( $service )
		);
	}

	/**
	 * Le nom du service, lu par les lecteurs d'écran seulement.
	 *
	 * @param Service $service Le service.
	 */
	private function nomCache( Service $service ): string {
		return '<span class="screen-reader-text"> : ' . esc_html( $service->nom ) . '</span>';
	}

	/**
	 * La photo du service, avec son texte alternatif de la médiathèque.
	 *
	 * @param Service $service Le service.
	 */
	private function photo( Service $service ): string {
		if ( ! $service->image_id ) {
			return '';
		}

		// La photo remplit un cercle : en paysage, il en faut plus large que lui.
		$ratio = PhotoRognee::coefficient( $service->image_id );

		return wp_get_attachment_image(
			$service->image_id,
			'large',
			false,
			[
				'class'   => 'esw-services-liste__image',
				'sizes'   => sprintf(
					'(max-width: 1024px) min(%1$dvw, %2$dpx), min(%3$dvw, %4$dpx)',
					(int) ceil( 69 * $ratio ),
					(int) ceil( 420 * $ratio ),
					(int) ceil( 41 * $ratio ),
					(int) ceil( 680 * $ratio )
				),
				'loading' => 'lazy',
			]
		);
	}
}
