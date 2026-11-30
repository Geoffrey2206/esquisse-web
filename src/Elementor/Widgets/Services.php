<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Services\Cartes;
use EsquisseWeb\Theme\Services\TypeService;

/**
 * Cartes des services de l'accueil : une photo ronde dans un cercle fin,
 * un arc orange qui tourne au survol, le service, son texte, sa durée.
 *
 * Les services viennent du type de contenu (menu Services du tableau de
 * bord) : nom, extrait, photo, mot-clé, durée et cadrage mobile s'y
 * saisissent une fois, pour l'accueil, la page Services et la page du
 * service. Le widget ne règle que la sélection et le texte du lien.
 *
 * Elementor gratuit ne sait ni poser une image dans un anneau tracé, ni
 * animer un arc, ni sortir la photo à moitié de l'écran sur mobile
 * (ADR 0001). L'en-tête de la section (surtitre, titre, texte, boutons)
 * reste en widgets natifs : ce widget ne porte que la grille de cartes.
 */
final class Services extends Widget_Base {

	public function get_name(): string {
		return 'esw-services';
	}

	public function get_title(): string {
		return __( 'Services de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'prestations', 'offres', 'cartes', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ Cartes::STYLE ];
	}

	public function get_script_depends(): array {
		return [ 'esw-apparition' ];
	}

	/** Lit les services en base : jamais mis en cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_cartes', [ 'label' => __( 'Cartes', 'esquisse-web' ) ] );

		$this->add_control(
			'services',
			[
				'label'       => __( 'Services affichés', 'esquisse-web' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'options'     => TypeService::choix(),
				'description' => __( 'Dans l\'ordre de sélection. Vide : tous les services publiés, dans leur ordre (attribut « Ordre »). Textes, photos et cadrage mobile se modifient dans le menu Services.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien_texte',
			[
				'label'       => __( 'Texte du lien', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Découvrir', 'esquisse-web' ),
				'description' => __( 'Au bas de chaque carte, suivi d\'une flèche. Sur mobile, le cercle se cale sur le bord de l\'écran en reculant du rembourrage latéral de la section : le laisser à var(--esw-gouttiere).', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();

		$html = Cartes::rendre(
			TypeService::services( (array) ( $s['services'] ?? [] ) ),
			trim( (string) ( $s['lien_texte'] ?? '' ) )
		);

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Cartes.
	}
}
