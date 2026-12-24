<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Support\PhotoRognee;

/**
 * Méthode de l'accueil : les étapes défilent pendant que la section reste
 * à l'écran, une roue tourne à droite et montre la photo de l'étape.
 *
 * Elementor gratuit ne sait ni maintenir une scène collante pendant le
 * défilement, ni faire tourner une roue au rythme de la page (ADR 0001).
 *
 * Le contenu est une vraie liste ordonnée — titre et texte de chaque étape —
 * lisible sans JS, en mouvement réduit et dans l'éditeur : la scène s'y
 * affiche à plat, étapes l'une sous l'autre. methode.js ne fait que poser
 * la position de défilement (--esw-methode-pos) et l'étape active ; toute la
 * géométrie est en CSS. La roue est décorative.
 */
final class Methode extends Widget_Base {

	public function get_name(): string {
		return 'esw-methode';
	}

	public function get_title(): string {
		return __( 'Méthode de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-time-line';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'méthode', 'étapes', 'processus', 'roue', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-methode' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-methode' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_entete', [ 'label' => __( 'En-tête', 'esquisse-web' ) ] );

		$this->add_control(
			'surtitre',
			[
				'label'   => __( 'Surtitre', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Méthode', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'titre',
			[
				'label'   => __( 'Titre', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => __( 'Un seul interlocuteur, du premier échange au suivi de votre site.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_etapes', [ 'label' => __( 'Étapes', 'esquisse-web' ) ] );

		$this->add_control(
			'etapes',
			[
				'label'       => __( 'Étapes', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $this->champsEtape()->get_controls(),
				'default'     => $this->etapesParDefaut(),
				'title_field' => '{{{ titre }}}',
				'description' => __( 'De 3 à 6 étapes conseillées : la section reste à l\'écran le temps de les faire défiler, sa hauteur suit leur nombre. Le conteneur de la section ne doit pas masquer son débordement, sinon elle ne reste plus à l\'écran.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	/** Les champs d'une étape. */
	private function champsEtape(): Repeater {
		$etape = new Repeater();

		$etape->add_control(
			'titre',
			[
				'label' => __( 'Titre', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$etape->add_control(
			'texte',
			[
				'label'       => __( 'Texte', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'description' => __( 'Trois ou quatre lignes au plus : un seul texte est visible à la fois.', 'esquisse-web' ),
			]
		);

		$etape->add_control(
			'court',
			[
				'label'       => __( 'Mot de la roue', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Un ou deux mots, dans la pastille de la roue.', 'esquisse-web' ),
			]
		);

		$etape->add_control(
			'image',
			[
				'label'       => __( 'Photo', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Dans le disque de la roue, dont on ne voit que la partie gauche. 1 200 px de large environ.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$etape->add_control(
			'image_x',
			[
				'label'       => __( 'Point visible, horizontal (%)', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'default'     => 50,
				'description' => __( 'Point de la photo gardé dans le disque : 0 le bord gauche, 100 le droit.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--esw-methode-x: {{VALUE}}%;' ],
			]
		);

		$etape->add_control(
			'image_y',
			[
				'label'     => __( 'Point visible, vertical (%)', 'esquisse-web' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 100,
				'default'   => 50,
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--esw-methode-y: {{VALUE}}%;' ],
			]
		);

		return $etape;
	}

	/**
	 * Les cinq étapes de la maquette, sans photo : elles se choisissent dans
	 * la médiathèque.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function etapesParDefaut(): array {
		$etapes = [
			[ 'Échange', 'Premier échange', 'Un appel ou un café pour parler de votre activité et de vos clients. Sous 48h, vous recevez mon diagnostic gratuit avec mes recommandations, sans aucun engagement.' ],
			[ 'Esquisse', 'L\'esquisse', 'Je trace la structure : les pages, les contenus, le parcours de vos visiteurs. Vous validez avant la moindre ligne de code.' ],
			[ 'Maquette', 'La maquette', 'L\'esquisse prend vos couleurs, vos photos et vos textes. Vous voyez votre site avant qu\'il existe.' ],
			[ 'Code', 'Le développement', 'Je donne vie à la maquette avec des outils éprouvés, que vous pourrez gérer vous-même. Un site rapide, agréable sur téléphone et prêt pour Google.' ],
			[ 'Mise en ligne', 'La mise en ligne', 'Déploiement en ligne, puis une prise en main pour que vous modifiiez vos contenus vous-même. Et je reste à votre écoute pour tout besoin supplémentaire.' ],
		];

		return array_map(
			static fn( array $e ): array => [
				'court' => $e[0],
				'titre' => $e[1],
				'texte' => $e[2],
			],
			$etapes
		);
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$etapes = array_values( (array) ( $s['etapes'] ?? [] ) );
		$nombre = count( $etapes );

		if ( 0 === $nombre ) {
			return;
		}

		$surtitre = trim( (string) ( $s['surtitre'] ?? '' ) );
		$titre    = trim( (string) ( $s['titre'] ?? '' ) );

		printf( '<div class="esw-methode" style="--esw-methode-n: %d"><div class="esw-methode__scene">', (int) $nombre );

		echo $this->roue( $etapes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par roue().

		echo '<span class="esw-methode__ligne" aria-hidden="true"></span><div class="esw-methode__contenu">';

		if ( '' !== $surtitre || '' !== $titre ) {
			echo '<div class="esw-methode__entete">';

			if ( '' !== $surtitre ) {
				echo '<p class="esw-methode__surtitre">' . esc_html( $surtitre ) . '</p>';
			}

			if ( '' !== $titre ) {
				echo '<h2 class="esw-methode__titre">' . esc_html( $titre ) . '</h2>';
			}

			echo '</div>';
		}

		echo '<ol class="esw-methode__etapes">';

		foreach ( $etapes as $i => $etape ) {
			echo $this->etape( $etape, $i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par etape().
		}

		echo '</ol></div></div></div>';
	}

	/**
	 * Une étape : numéro, titre, texte, et la barre de progression de la
	 * section, recopiée dans chaque étape pour suivre son texte.
	 *
	 * @param array<string, mixed> $etape Réglages de l'étape.
	 * @param int                  $rang  Position, à partir de 0.
	 */
	private function etape( array $etape, int $rang ): string {
		$texte = trim( (string) ( $etape['texte'] ?? '' ) );

		return sprintf(
			'<li class="esw-methode__etape%1$s" style="--esw-methode-i: %2$d"><h3 class="esw-methode__nom"><span class="esw-methode__numero" aria-hidden="true">%3$s</span> %4$s</h3><div class="esw-methode__detail">%5$s<span class="esw-methode__progression" aria-hidden="true"></span></div></li>',
			0 === $rang ? ' est-active' : '',
			$rang,
			esc_html( str_pad( (string) ( $rang + 1 ), 2, '0', STR_PAD_LEFT ) ),
			esc_html( (string) ( $etape['titre'] ?? '' ) ),
			'' === $texte ? '' : '<p class="esw-methode__texte">' . esc_html( $texte ) . '</p>'
		);
	}

	/**
	 * La roue, décorative : cercle, traits orange qui tournent, disque des
	 * photos et pastilles des étapes.
	 *
	 * @param array<int, array<string, mixed>> $etapes Réglages des étapes.
	 */
	private function roue( array $etapes ): string {
		$photos    = '';
		$pastilles = '';

		foreach ( $etapes as $i => $etape ) {
			$active = 0 === $i ? ' est-active' : '';

			$photos .= sprintf(
				'<span class="esw-methode__photo elementor-repeater-item-%1$s%2$s">%3$s</span>',
				esc_attr( (string) ( $etape['_id'] ?? '' ) ),
				$active,
				$this->photo( $etape )
			);

			$pastilles .= sprintf(
				'<span class="esw-methode__pastille%1$s" style="--esw-methode-i: %2$d"><span class="esw-methode__mot">%3$s</span></span>',
				$active,
				$i,
				esc_html( (string) ( $etape['court'] ?? '' ) )
			);
		}

		return '<div class="esw-methode__roue" aria-hidden="true">'
			. '<span class="esw-methode__cercle"></span>'
			. '<span class="esw-methode__traits"><span></span><span></span><span></span></span>'
			. '<span class="esw-methode__disque">' . $photos . '</span>'
			. $pastilles
			. '</div>';
	}

	/**
	 * Photo d'une étape. Toute la roue est décorative (alt vide) et sous la
	 * ligne de flottaison : chargement différé, forcé.
	 *
	 * @param array<string, mixed> $etape Réglages de l'étape.
	 */
	private function photo( array $etape ): string {
		$image = (array) ( $etape['image'] ?? [] );
		$id    = (int) ( $image['id'] ?? 0 );

		if ( $id ) {
			return (string) wp_get_attachment_image(
				$id,
				'full',
				false,
				[
					'class'   => 'esw-methode__image',
					// Disque de 91 % de la roue, dont la taille est calculée dans
					// methode.css, multiplié par le rapport d'une photo paysage.
					'sizes'   => sprintf(
						'(max-width: 767px) calc(118vw * %1$s), calc(max(310px, min(137vh, 1365px, 107vw - 612px)) * %1$s)',
						number_format( PhotoRognee::coefficient( $id ), 2, '.', '' )
					),
					'alt'     => '',
					'loading' => 'lazy',
				]
			);
		}

		$url = trim( (string) ( $image['url'] ?? '' ) );

		return '' === $url ? '' : sprintf( '<img class="esw-methode__image" src="%s" alt="" loading="lazy">', esc_url( $url ) );
	}
}
