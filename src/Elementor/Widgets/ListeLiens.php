<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Liste verticale des liens d'un menu WordPress : colonnes du pied de page.
 *
 * Nav Menu est réservé à Elementor Pro, et une liste d'icônes saisie à la
 * main n'aurait ni aria-current ni partage avec les autres menus. Le titre
 * de la colonne reste un widget Titre natif, posé au-dessus.
 */
final class ListeLiens extends Widget_Base {

	use MenuWordPress;

	/** Emplacement de menu d'Hello Elementor, libellé « Footer ». */
	private const EMPLACEMENT = 'menu-2';

	public function get_name(): string {
		return 'esw-liste-liens';
	}

	public function get_title(): string {
		return __( 'Liste de liens (menu)', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-bullet-list';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'menu', 'liens', 'pied de page', 'footer', 'navigation' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-liste-liens' ];
	}

	/** Lit un menu en base : le rendu ne doit pas être figé dans le cache d'Elementor. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_menu', [ 'label' => __( 'Menu', 'esquisse-web' ) ] );

		$this->add_control(
			'menu',
			[
				'label'       => __( 'Menu affiché', 'esquisse-web' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $this->optionsMenu( __( 'Emplacement « Footer »', 'esquisse-web' ) ),
				'default'     => '',
				'description' => __( 'Les liens se modifient dans Apparence > Menus. Seul le premier niveau est affiché.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'nom',
			[
				'label'       => __( 'Nom de la navigation', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Pied de page', 'esquisse-web' ),
				'description' => __( 'Annoncé par les lecteurs d\'écran pour distinguer cette liste des autres menus.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			[
				'label' => __( 'Liens', 'esquisse-web' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'typographie',
				'selector' => '{{WRAPPER}} .esw-liens a',
			]
		);

		$this->add_control(
			'couleur',
			[
				'label'     => __( 'Couleur', 'esquisse-web' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .esw-liens' => '--esw-liens-couleur: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'couleur_survol',
			[
				'label'     => __( 'Couleur au survol', 'esquisse-web' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .esw-liens' => '--esw-liens-survol: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'ecart',
			[
				'label'      => __( 'Écart entre les liens', 'esquisse-web' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 0,
						'max' => 40,
					],
				],
				'selectors'  => [ '{{WRAPPER}} .esw-liens' => '--esw-liens-ecart: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$liens = $this->menuWordPress( $s, self::EMPLACEMENT, '<ul class="esw-liens__liste">%3$s</ul>' );

		if ( '' === $liens ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				printf(
					'<p class="esw-liens__vide">%s</p>',
					esc_html__( 'Aucun menu : en créer un dans Apparence > Menus, ou en choisir un dans le réglage « Menu affiché ».', 'esquisse-web' )
				);
			}

			return;
		}

		$nom = (string) ( $s['nom'] ?? '' );

		printf(
			'<nav class="esw-liens"%1$s>%2$s</nav>',
			'' === $nom ? '' : ' aria-label="' . esc_attr( $nom ) . '"',
			$liens // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sortie de wp_nav_menu(), échappée par son walker.
		);
	}
}
