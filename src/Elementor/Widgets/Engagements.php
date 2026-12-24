<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Engagements numérotés (maquette Services, « Ce qui est compris, quel que
 * soit le projet ») : chacun dans une colonne, son numéro dans un petit
 * anneau dont l'arc orange tourne d'un cinquième de tour d'un engagement à
 * l'autre. Les colonnes défilent à l'horizontale quand elles ne tiennent
 * pas.
 *
 * Une liste numérotée à anneaux : Elementor gratuit n'a ni compteur ni
 * cercle tracé (ADR 0001). Le fond, l'en-tête et les marges de la section
 * restent dans Elementor.
 */
final class Engagements extends Widget_Base {

	/** Rotation de l'arc d'un engagement au suivant : un cinquième de tour. */
	private const PAS_ARC = 72;

	public function get_name(): string {
		return 'esw-engagements';
	}

	public function get_title(): string {
		return __( 'Engagements', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-number-field';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'engagements', 'garanties', 'promesses', 'compris', 'liste' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-engagements' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_engagements', [ 'label' => __( 'Engagements', 'esquisse-web' ) ] );

		$item = new Repeater();

		$item->add_control(
			'titre',
			[
				'label'       => __( 'Titre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			]
		);

		$item->add_control(
			'texte',
			[
				'label' => __( 'Texte', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 3,
			]
		);

		$this->add_control(
			'engagements',
			[
				'label'       => __( 'Engagements', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $item->get_controls(),
				'default'     => self::parDefaut(),
				'title_field' => '{{{ titre }}}',
				'description' => __( 'Numérotés dans l\'ordre de la liste.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'balise',
			[
				'label'     => __( 'Niveau des titres', 'esquisse-web' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => [
					'h3' => 'H3',
					'h4' => 'H4',
					'p'  => __( 'Paragraphe', 'esquisse-web' ),
				],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Les engagements de la maquette.
	 *
	 * @return array<int, array<string, string>>
	 */
	private static function parDefaut(): array {
		return [
			[
				'titre' => __( 'Diagnostic gratuit', 'esquisse-web' ),
				'texte' => __( 'Un premier entretien pour comprendre votre besoin, puis trois recommandations concrètes et un devis chiffré.', 'esquisse-web' ),
			],
			[
				'titre' => __( 'Garantie 30 jours', 'esquisse-web' ),
				'texte' => __( 'Un souci après la mise en ligne ? Je le corrige.', 'esquisse-web' ),
			],
		];
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array_values( (array) ( $s['engagements'] ?? [] ) );
		$tag   = in_array( $s['balise'] ?? '', [ 'h3', 'h4', 'p' ], true ) ? $s['balise'] : 'h3';
		$liste = '';
		$rang  = 0;

		foreach ( $items as $item ) {
			$titre = trim( (string) ( $item['titre'] ?? '' ) );
			$texte = trim( (string) ( $item['texte'] ?? '' ) );

			if ( '' === $titre && '' === $texte ) {
				continue;
			}

			$liste .= sprintf(
				'<li class="esw-engagements__item" style="--esw-engagements-arc: %1$ddeg"><span class="esw-engagements__pastille" aria-hidden="true"><svg viewBox="0 0 56 56" focusable="false"><circle cx="28" cy="28" r="27"></circle><path d="M 28 1 A 27 27 0 0 1 51 14"></path></svg>%2$d</span>%3$s%4$s</li>',
				( $rang * self::PAS_ARC ) % 360,
				$rang + 1,
				'' === $titre ? '' : sprintf( '<%1$s class="esw-engagements__titre">%2$s</%1$s>', $tag, esc_html( $titre ) ),
				'' === $texte ? '' : '<p class="esw-engagements__texte">' . esc_html( $texte ) . '</p>'
			);

			++$rang;
		}

		if ( '' === $liste ) {
			return;
		}

		// Défilement horizontal : la zone reçoit le focus pour que le
		// clavier puisse la faire défiler (WCAG 2.1.1).
		printf(
			'<div class="esw-engagements" role="region" aria-label="%1$s" tabindex="0"><ol class="esw-engagements__liste" role="list">%2$s</ol></div>',
			esc_attr__( 'Engagements', 'esquisse-web' ),
			$liste // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé ci-dessus.
		);
	}
}
