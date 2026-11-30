<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Support\Accordeon;

/**
 * Questions fréquentes en accordéon (maquette Services) : une question par
 * ligne, un signe + dans un cercle, qui se remplit quand la réponse est
 * ouverte. Une seule réponse ouverte à la fois.
 *
 * L'accordéon natif d'Elementor rend un <details> à icônes de police : ni
 * le cercle qui se remplit, ni l'ouverture une à une sans saut, ni le même
 * balisage que les questions d'un service, rendues par le thème
 * (Support\Accordeon). L'en-tête de la section reste en widgets natifs.
 */
final class Faq extends Widget_Base {

	public function get_name(): string {
		return 'esw-faq';
	}

	public function get_title(): string {
		return __( 'Questions fréquentes', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-accordion';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'faq', 'questions', 'accordéon', 'réponses' ];
	}

	public function get_style_depends(): array {
		return [ Accordeon::STYLE ];
	}

	public function get_script_depends(): array {
		return [ Accordeon::SCRIPT ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_questions', [ 'label' => __( 'Questions', 'esquisse-web' ) ] );

		$item = new Repeater();

		$item->add_control(
			'question',
			[
				'label'       => __( 'Question', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$item->add_control(
			'reponse',
			[
				'label'       => __( 'Réponse', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'description' => __( 'Texte simple ; une ligne vide fait un nouveau paragraphe.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'questions',
			[
				'label'       => __( 'Questions', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $item->get_controls(),
				'default'     => self::parDefaut(),
				'title_field' => '{{{ question }}}',
			]
		);

		$this->add_control(
			'balise',
			[
				'label'     => __( 'Niveau des questions', 'esquisse-web' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Les questions de la maquette.
	 *
	 * @return array<int, array<string, string>>
	 */
	private static function parDefaut(): array {
		return [
			[
				'question' => __( 'Dois-je fournir les textes et les photos ?', 'esquisse-web' ),
				'reponse'  => __( 'Oui, ils viennent de vous : personne ne connaît votre métier mieux que vous. Je vous guide sur ce qu\'il faut préparer, et je peux vous orienter vers un rédacteur ou un photographe si besoin.', 'esquisse-web' ),
			],
			[
				'question' => __( 'L\'hébergement est-il compris ?', 'esquisse-web' ),
				'reponse'  => __( 'Non, il reste à votre nom et à votre charge, pour que votre site vous appartienne vraiment. Je vous aide à le choisir, ou je peux m\'en occuper avec l\'option hébergement géré du suivi.', 'esquisse-web' ),
			],
		];
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();

		$html = Accordeon::rendre(
			array_values( (array) ( $s['questions'] ?? [] ) ),
			'esw-faq-' . $this->get_id(),
			(string) ( $s['balise'] ?? 'h3' )
		);

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Support\Accordeon.
	}
}
