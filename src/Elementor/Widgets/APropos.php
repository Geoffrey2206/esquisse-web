<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * À propos de l'accueil : portrait révélé au défilement, présentation et
 * citation.
 *
 * Elementor gratuit ne sait ni maintenir une scène à l'écran pendant le
 * défilement, ni lier l'ouverture d'une photo à la position de la page
 * (ADR 0001). Le portrait et les textes sont dans la même scène : ils sont
 * portés par un seul widget, comme la Méthode.
 *
 * Sans JS, en mouvement réduit et dans l'éditeur : portrait rond et textes,
 * côte à côte, dans leur état final. apropos.js ne pose que la progression
 * (--esw-apropos-p sur ordinateur, --esw-apropos-t sur mobile) ; ouverture
 * du cercle, couleurs, anneau et apparition des textes en découlent en CSS.
 */
final class APropos extends Widget_Base {

	public function get_name(): string {
		return 'esw-apropos';
	}

	public function get_title(): string {
		return __( 'À propos de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-person';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'à propos', 'portrait', 'présentation', 'citation', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-apropos' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-apropos' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_contenu', [ 'label' => __( 'Présentation', 'esquisse-web' ) ] );

		$this->add_control(
			'surtitre',
			[
				'label'   => __( 'Surtitre', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'À propos', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'titre',
			[
				'label'   => __( 'Titre', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Geoffrey-Alexandre Contat',
			]
		);

		$this->add_control(
			'texte',
			[
				'label'       => __( 'Texte', 'esquisse-web' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => $this->texteParDefaut(),
				'description' => __( 'Les deux premiers paragraphes apparaissent ensemble, les suivants ensuite. Quatre paragraphes courts tiennent à l\'écran sur un ordinateur portable.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'citation',
			[
				'label'   => __( 'Citation', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( '« Un site web ne se résume pas à ses fonctionnalités. Il raconte votre histoire, reflète votre univers et révèle ce qui vous rend unique. Montrez-moi votre site, je vous dirai qui vous êtes. »', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_portrait', [ 'label' => __( 'Portrait', 'esquisse-web' ) ] );

		$this->add_control(
			'image',
			[
				'label'       => __( 'Photo', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Photo verticale ou carrée, 1 000 px de large environ. Le texte alternatif se saisit dans la médiathèque. Sur mobile, elle finit par remplir l\'écran : le conteneur de la section ne doit pas masquer son débordement, sinon elle ne reste plus à l\'écran.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'image_x',
			[
				'label'       => __( 'Point visible, horizontal (%)', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'default'     => 50,
				'description' => __( 'Point de la photo gardé dans le cercle : 0 le bord gauche, 100 le droit.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} .esw-apropos' => '--esw-apropos-x: {{VALUE}}%;' ],
			]
		);

		$this->add_control(
			'image_y',
			[
				'label'       => __( 'Point visible, vertical (%)', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'default'     => 20,
				'description' => __( '0 le haut, 100 le bas : la hauteur du visage. Sur mobile, le disque se centre sur ce point.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} .esw-apropos' => '--esw-apropos-y: {{VALUE}}%; --esw-apropos-yn: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();
	}

	/** Les quatre paragraphes de la maquette. */
	private function texteParDefaut(): string {
		$paragraphes = [
			'Après plusieurs années dans le bâtiment et la logistique, j\'ai choisi de me consacrer à ce qui me passionne : le développement web, à la croisée de la création et de la logique.',
			'Mon parcours m\'a appris l\'importance du travail bien fait, de l\'écoute et des solutions concrètes. Des valeurs que je retrouve aujourd\'hui dans ma façon de concevoir chaque projet web.',
			'Fort d\'une expérience en agence sur des projets variés et exigeants, j\'accompagne aujourd\'hui les entrepreneurs et les entreprises dans leurs projets numériques, avec une approche à la fois technique, créative et humaine.',
			'Basé dans le Vaucluse, près d\'Avignon et d\'Orange, je collabore avec des professionnels partout en France.',
		];

		return '<p>' . implode( '</p><p>', $paragraphes ) . '</p>';
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$surtitre = trim( (string) ( $s['surtitre'] ?? '' ) );
		$titre    = trim( (string) ( $s['titre'] ?? '' ) );
		$texte    = trim( (string) ( $s['texte'] ?? '' ) );
		$citation = trim( (string) ( $s['citation'] ?? '' ) );

		echo '<div class="esw-apropos"><div class="esw-apropos__scene"><div class="esw-apropos__grille">';

		echo $this->portrait( (array) ( $s['image'] ?? [] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par portrait().

		echo '<div class="esw-apropos__contenu">';

		if ( '' !== $surtitre ) {
			echo '<p class="esw-apropos__surtitre">' . esc_html( $surtitre ) . '</p>';
		}

		if ( '' !== $titre ) {
			echo '<h2 class="esw-apropos__titre">' . $this->sansCoupure( $titre ) . '</h2>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par sansCoupure().
		}

		if ( '' !== $texte ) {
			echo '<div class="esw-apropos__texte">' . wp_kses_post( wpautop( $this->parse_text_editor( $texte ) ) ) . '</div>';
		}

		if ( '' !== $citation ) {
			echo '<p class="esw-apropos__citation">' . esc_html( $citation ) . '</p>';
		}

		echo '</div></div></div></div>';
	}

	/**
	 * Titre échappé, ses mots composés (« Geoffrey-Alexandre ») gardés sur
	 * une ligne. En CSS plutôt qu'avec un trait d'union insécable : le nom
	 * reste écrit tel qu'on le cherche.
	 *
	 * @param string $titre Titre saisi.
	 */
	private function sansCoupure( string $titre ): string {
		return (string) preg_replace(
			'/[\p{L}]+(?:-[\p{L}]+)+/u',
			'<span class="esw-apropos__compose">$0</span>',
			esc_html( $titre )
		);
	}

	/**
	 * Le portrait : fond sauge, photo dans un cercle, anneau orange et voile
	 * (mobile), décoratifs autour de la photo.
	 *
	 * @param array<string, mixed> $image Réglage Média.
	 */
	private function portrait( array $image ): string {
		return '<div class="esw-apropos__portrait">'
			. '<span class="esw-apropos__fond" aria-hidden="true"></span>'
			. '<span class="esw-apropos__cadre">' . $this->photo( $image ) . '</span>'
			. '<svg class="esw-apropos__anneau" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="49" pathLength="100"></circle></svg>'
			. '<span class="esw-apropos__voile" aria-hidden="true"></span>'
			. '</div>';
	}

	/**
	 * La photo, sous la ligne de flottaison : chargement différé, forcé
	 * (WordPress ne le pose pas sur les premières images du contenu).
	 *
	 * @param array<string, mixed> $image Réglage Média.
	 */
	private function photo( array $image ): string {
		$id = (int) ( $image['id'] ?? 0 );

		if ( $id ) {
			return (string) wp_get_attachment_image(
				$id,
				'full',
				false,
				[
					'class'   => 'esw-apropos__image',
					// Mobile : la photo remplit l'écran en hauteur ; ailleurs, cercle de 480 px au plus.
					'sizes'   => '(max-width: 767px) 100vh, min(480px, 62vh, 100vw)',
					'loading' => 'lazy',
				]
			);
		}

		$url = trim( (string) ( $image['url'] ?? '' ) );

		return '' === $url ? '' : sprintf( '<img class="esw-apropos__image" src="%s" alt="" loading="lazy">', esc_url( $url ) );
	}
}
