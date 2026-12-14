<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Realisations\Groupes;
use EsquisseWeb\Theme\Realisations\Liste;

/**
 * Les réalisations par type, en damier de carrousels (page Réalisations) :
 * le nombre de projets publiés, puis un groupe par type de projet.
 *
 * Le contenu se règle dans le tableau de bord : projets, favori de chaque
 * type (colonne « Favori »), ordre des projets (attribut « Ordre ») et des
 * groupes (champ « Rang » du type). Le widget ne règle que le libellé du
 * lien de la dernière diapositive. Balisage : Groupes, sur les rangées de
 * l'archive (Liste).
 *
 * is_dynamic_content() n'est pas surchargé (vrai par défaut) : le rendu
 * suit les réalisations, pas les réglages.
 */
final class RealisationsGroupes extends Widget_Base {

	public function get_name(): string {
		return 'esw-realisations-groupes';
	}

	public function get_title(): string {
		return __( 'Réalisations par type', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'réalisations', 'projets', 'portfolio', 'carrousel', 'type' ];
	}

	public function get_style_depends(): array {
		return [ Liste::STYLE ];
	}

	public function get_script_depends(): array {
		return [ Liste::SCRIPT, 'esw-apparition' ];
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_projets', [ 'label' => __( 'Projets', 'esquisse-web' ) ] );

		$this->add_control(
			'aide',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Un carrousel par type de projet : son favori (colonne « Favori » du menu Réalisations), puis jusqu\'à trois autres projets selon l\'attribut « Ordre ». L\'ordre des groupes suit le champ « Rang » de chaque type.', 'esquisse-web' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'plus_texte',
			[
				'label'       => __( 'Lien de la dernière diapositive', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Voir plus', 'esquisse-web' ),
				'description' => __( 'Au-delà de quatre projets d\'un type, une dernière diapositive mène à tous les projets de ce type. Vide : pas de dernière diapositive.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$html = Groupes::rendre( (string) ( $s['plus_texte'] ?? '' ) );

		if ( '' === $html ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				printf(
					'<p class="esw-projets__vide">%s</p>',
					esc_html__( 'Aucune réalisation publiée : ajoutez-en dans le menu Réalisations du tableau de bord.', 'esquisse-web' )
				);
			}

			return;
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Groupes::rendre().
	}
}
