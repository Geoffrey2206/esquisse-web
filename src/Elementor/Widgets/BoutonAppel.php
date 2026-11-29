<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Bouton d'appel de la maquette : pilule crème, pastille orange fléchée qui
 * s'élargit au survol pendant que le texte cède la place à un second.
 *
 * Le bouton natif ne sait ni superposer deux textes ni animer un fond
 * d'une pastille à toute la largeur (ADR 0001). Survol et focus sont en
 * CSS ; bouton-appel.js fait « signe » la pastille une fois à chaque entrée
 * du bouton à l'écran (pas de boucle sans fin : WCAG 2.2.2), rien si
 * l'utilisateur réduit les animations.
 *
 * Le second texte n'est pas masqué aux lecteurs d'écran : le nom du lien
 * est « Prendre contact — Réponse sous 48h », comme dans la maquette.
 */
final class BoutonAppel extends Widget_Base {

	use PiluleAppel;

	public function get_name(): string {
		return 'esw-bouton-appel';
	}

	public function get_title(): string {
		return __( 'Bouton d\'appel', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-button';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'bouton', 'contact', 'appel', 'cta' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-bouton-appel' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-bouton-appel' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_bouton', [ 'label' => __( 'Bouton', 'esquisse-web' ) ] );

		$this->add_control(
			'texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Prendre contact', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'texte_survol',
			[
				'label'       => __( 'Texte au survol', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Réponse sous 48h', 'esquisse-web' ),
				'description' => __( 'Remplace le texte quand la pastille orange s\'élargit. Court : il tient sur une ligne.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien',
			[
				'label'   => __( 'Lien', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/contact/' ) ],
			]
		);

		$this->add_responsive_control(
			'largeur',
			[
				'label'       => __( 'Largeur', 'esquisse-web' ),
				'type'        => Controls_Manager::SLIDER,
				'description' => __( 'Vide : 290 px, pleine largeur sur mobile.', 'esquisse-web' ),
				'size_units'  => [ 'px', '%' ],
				'range'       => [
					'px' => [
						'min' => 220,
						'max' => 480,
					],
				],
				'selectors'   => [ '{{WRAPPER}} .esw-bouton-appel' => '--esw-appel-largeur: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$bouton = $this->piluleAppel(
			(array) ( $s['lien'] ?? [] ),
			[
				'texte'  => (string) ( $s['texte'] ?? '' ),
				'survol' => (string) ( $s['texte_survol'] ?? '' ),
			]
		);

		echo $bouton; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- textes et attributs échappés par le trait.
	}
}
