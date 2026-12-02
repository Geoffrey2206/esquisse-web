<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Encadré « À retenir » d'un article (maquette Article) : un surtitre, une
 * phrase en relief, sur fond sauge, filet orange à gauche.
 *
 * Un conteneur natif saurait le dessiner, mais Elementor gratuit n'a pas
 * de widget global : la cliente devrait refaire fond, filet, rayon et
 * typographies à chaque article. Ici, elle ne saisit que le texte.
 */
final class Encadre extends Widget_Base {

	public const STYLE = 'esw-encadre';

	public function get_name(): string {
		return 'esw-encadre';
	}

	public function get_title(): string {
		return __( 'Encadré « À retenir »', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'encadré', 'retenir', 'article', 'blog', 'note' ];
	}

	public function get_style_depends(): array {
		return [ self::STYLE ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_encadre', [ 'label' => __( 'Encadré', 'esquisse-web' ) ] );

		$this->add_control(
			'surtitre',
			[
				'label'       => __( 'Surtitre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'À retenir', 'esquisse-web' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'texte',
			[
				'label'       => __( 'Texte', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => __( 'Une page = une intention de recherche. Plus elle est précise, plus elle a de chances d\'être trouvée par la bonne personne.', 'esquisse-web' ),
				'description' => __( 'Texte simple, une ou deux phrases.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$texte = trim( (string) ( $s['texte'] ?? '' ) );

		if ( '' === $texte ) {
			return;
		}

		$surtitre = trim( (string) ( $s['surtitre'] ?? '' ) );

		printf(
			'<div class="esw-encadre" role="note">%1$s<p class="esw-encadre__texte">%2$s</p></div>',
			'' === $surtitre ? '' : '<p class="esw-encadre__surtitre">' . esc_html( $surtitre ) . '</p>',
			esc_html( $texte )
		);
	}
}
