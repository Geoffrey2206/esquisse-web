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

	use CibleLien;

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
		$texte  = (string) ( $s['texte'] ?? '' );
		$survol = (string) ( $s['texte_survol'] ?? '' );
		$lien   = (array) ( $s['lien'] ?? [] );
		$url    = (string) ( $lien['url'] ?? '' );

		if ( '' === $texte || '' === $url ) {
			return;
		}

		printf(
			'<a class="esw-bouton-appel" href="%1$s"%2$s><span class="esw-bouton-appel__texte">%3$s</span><span class="esw-bouton-appel__pastille" aria-hidden="true"><span class="esw-bouton-appel__fond"></span><span class="esw-bouton-appel__fleche">→</span></span>%4$s</a>',
			esc_url( $url ),
			$this->attributsCibleLien( $lien ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par le trait.
			esc_html( $texte ),
			'' === $survol ? '' : sprintf( '<span class="esw-bouton-appel__survol"><span class="screen-reader-text"> — </span>%s</span>', esc_html( $survol ) )
		);
	}
}
