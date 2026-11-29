<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Hero de l'accueil : carte photo plein écran, titre, et l'intro animée de
 * la maquette (photo qui recule, cadre tracé jusqu'au bouton, compteur,
 * mots du titre qui montent un à un).
 *
 * Elementor gratuit ne sait ni tracer un contour, ni enchaîner une
 * chronologie, ni découper un titre en mots (ADR 0001). Tout le texte est
 * rendu ici, en PHP : sans JS, la page est complète. La chronologie est en
 * CSS (hero.css) ; hero.js ne fait que dessiner le cadre aux dimensions de
 * la carte.
 *
 * Le bouton reprend la pilule du widget Bouton d'appel (trait PiluleAppel),
 * agrandie.
 */
final class Hero extends Widget_Base {

	use PiluleAppel;

	/** Point de rupture mobile d'Elementor : photo portrait, textes courts. */
	private const MEDIA_MOBILE = '(max-width: 767px)';

	public function get_name(): string {
		return 'esw-hero';
	}

	public function get_title(): string {
		return __( 'Hero de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-header';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'hero', 'accueil', 'bandeau', 'titre', 'photo' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-bouton-appel', 'esw-hero' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-bouton-appel', 'esw-hero' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->controlesPhoto();
		$this->controlesTextes();
		$this->controlesBouton();
	}

	private function controlesPhoto(): void {
		$this->start_controls_section( 'section_photo', [ 'label' => __( 'Photo', 'esquisse-web' ) ] );

		$this->add_control(
			'image',
			[
				'label'       => __( 'Photo', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
				'description' => __( 'Paysage, 2000 px de large environ. Le texte se pose sur la gauche, assombrie. Le texte alternatif vient de la médiathèque.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'image_mobile',
			[
				'label'       => __( 'Photo sur mobile', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Facultative : un cadrage portrait, affiché sous 768 px. Vide : la photo principale.', 'esquisse-web' ),
			]
		);

		$this->add_responsive_control(
			'cadrage',
			[
				'label'       => __( 'Cadrage vertical', 'esquisse-web' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ '%' ],
				'range'       => [
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'description' => __( 'Partie de la photo gardée quand elle est rognée : 0 le haut, 100 le bas.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} .esw-hero__image' => 'object-position: 50% {{SIZE}}%;' ],
			]
		);

		$this->end_controls_section();
	}

	private function controlesTextes(): void {
		$this->start_controls_section( 'section_textes', [ 'label' => __( 'Textes', 'esquisse-web' ) ] );

		$this->add_control(
			'accroche',
			[
				'label'   => __( 'Accroche', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Développeur web · Avignon, Orange, Vaucluse', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'accroche_mobile',
			[
				'label'       => __( 'Accroche sur mobile', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Développeur web · Vaucluse', 'esquisse-web' ),
				'description' => __( 'Facultative, sous 768 px. Vide : l\'accroche.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'titre',
			[
				'label'       => __( 'Titre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'De *l\'idée* à la réalité.', 'esquisse-web' ),
				'description' => __( 'Titre principal de la page (h1). Entourez d\'astérisques les mots en italique vert : De *l\'idée* à la réalité.', 'esquisse-web' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => __( 'Un développeur près de chez vous, qui prend le temps de comprendre votre métier. Je crée votre site ou votre boutique en ligne, je vous apprends à le faire vivre et je reste à vos côtés après la mise en ligne.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'texte_mobile',
			[
				'label'       => __( 'Texte sur mobile', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => __( 'Un développeur près de chez vous, qui prend le temps de comprendre votre métier et vous accompagne.', 'esquisse-web' ),
				'description' => __( 'Facultatif, sous 768 px : deux lignes de moins laissent la photo respirer. Vide : le texte.', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	private function controlesBouton(): void {
		$this->start_controls_section( 'section_bouton', [ 'label' => __( 'Bouton', 'esquisse-web' ) ] );

		$this->add_control(
			'bouton_texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Demander mon diagnostic gratuit', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'bouton_survol',
			[
				'label'   => __( 'Texte au survol', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Votre réponse sous 48h', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'bouton_texte_court',
			[
				'label'       => __( 'Texte court', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Diagnostic gratuit', 'esquisse-web' ),
				'description' => __( 'Sous 480 px, où le texte long ne tient pas. Vide : le texte.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'bouton_survol_court',
			[
				'label'   => __( 'Texte au survol court', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Réponse sous 48h', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'bouton_lien',
			[
				'label'     => __( 'Lien', 'esquisse-web' ),
				'type'      => Controls_Manager::URL,
				'default'   => [ 'url' => home_url( '/contact/' ) ],
				'separator' => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();

		$bouton = $this->piluleAppel(
			(array) ( $s['bouton_lien'] ?? [] ),
			[
				'texte'        => (string) ( $s['bouton_texte'] ?? '' ),
				'texte_court'  => (string) ( $s['bouton_texte_court'] ?? '' ),
				'survol'       => (string) ( $s['bouton_survol'] ?? '' ),
				'survol_court' => (string) ( $s['bouton_survol_court'] ?? '' ),
				'classes'      => 'esw-hero__bouton',
				'avant'        => '<span class="esw-hero__compteur" aria-hidden="true"></span>',
			]
		);

		// Chaque echo imprime un balisage assemblé et échappé par la méthode qui le produit.
		?>
		<div class="esw-hero">
			<div class="esw-hero__carte">
				<div class="esw-hero__media"><?php echo $this->photo( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="esw-hero__voile"></div>
				<svg class="esw-hero__trace" aria-hidden="true" focusable="false">
					<path class="esw-hero__cadre" pathLength="100"></path>
					<path class="esw-hero__contour" pathLength="100"></path>
				</svg>
				<span class="esw-hero__tete" aria-hidden="true"></span>
				<div class="esw-hero__contenu">
					<?php echo $this->accroche( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h1 class="esw-hero__titre"><?php echo $this->motsDuTitre( (string) ( $s['titre'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
					<?php echo $this->paragraphe( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<?php echo $bouton; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Photo du hero, avec sa version mobile en <source>. C'est l'image la
	 * plus grande de l'écran d'arrivée (LCP) : jamais différée. Pas de
	 * fetchpriority ici : le filtre de contenu de WordPress le pose sur la
	 * première grande image, et l'aurait doublé.
	 *
	 * @param array<string, mixed> $s Réglages du widget.
	 */
	private function photo( array $s ): string {
		$image  = (array) ( $s['image'] ?? [] );
		$mobile = (array) ( $s['image_mobile'] ?? [] );
		$id     = (int) ( $image['id'] ?? 0 );

		$attributs = [
			'class'   => 'esw-hero__image',
			'sizes'   => '100vw',
			'loading' => false,
		];

		$img = $id
			? wp_get_attachment_image( $id, 'full', false, $attributs )
			: sprintf( '<img class="esw-hero__image" src="%s" alt="">', esc_url( (string) ( $image['url'] ?? '' ) ) );

		$id_mobile = (int) ( $mobile['id'] ?? 0 );
		$srcset    = $id_mobile ? wp_get_attachment_image_srcset( $id_mobile, 'full' ) : '';

		if ( $id_mobile && ! $srcset ) {
			$srcset = wp_get_attachment_image_url( $id_mobile, 'full' );
		}

		if ( ! $srcset ) {
			return $img;
		}

		return sprintf(
			'<picture><source media="%1$s" srcset="%2$s" sizes="100vw">%3$s</picture>',
			esc_attr( self::MEDIA_MOBILE ),
			esc_attr( (string) $srcset ),
			$img
		);
	}

	/**
	 * Accroche au-dessus du titre, précédée d'un point orange (CSS).
	 *
	 * @param array<string, mixed> $s Réglages du widget.
	 */
	private function accroche( array $s ): string {
		$texte = $this->variantesMobile( (string) ( $s['accroche'] ?? '' ), (string) ( $s['accroche_mobile'] ?? '' ) );

		return '' === $texte ? '' : '<p class="esw-hero__accroche">' . $texte . '</p>';
	}

	/**
	 * Texte sous le titre.
	 *
	 * @param array<string, mixed> $s Réglages du widget.
	 */
	private function paragraphe( array $s ): string {
		$texte = $this->variantesMobile( (string) ( $s['texte'] ?? '' ), (string) ( $s['texte_mobile'] ?? '' ) );

		return '' === $texte ? '' : '<p class="esw-hero__texte">' . $texte . '</p>';
	}

	/**
	 * Texte échappé, doublé d'une version mobile si elle diffère. La version
	 * masquée l'est par display: none, absente des lecteurs d'écran.
	 *
	 * @param string $texte  Texte affiché à partir de 768 px.
	 * @param string $mobile Texte affiché en dessous, facultatif.
	 */
	private function variantesMobile( string $texte, string $mobile ): string {
		$texte  = trim( $texte );
		$mobile = trim( $mobile );

		if ( '' === $texte ) {
			return '';
		}

		if ( '' === $mobile || $mobile === $texte ) {
			return esc_html( $texte );
		}

		return sprintf(
			'<span class="esw-hero__large">%s</span><span class="esw-hero__mobile">%s</span>',
			esc_html( $texte ),
			esc_html( $mobile )
		);
	}

	/**
	 * Un <span> par mot, numéroté pour décaler son apparition (--i). Les
	 * passages entre astérisques passent en <em>, même collés à une lettre
	 * ou à une ponctuation (« d'*idée*. ») : un mot qui en contient reste un
	 * seul <span>, sans espace ajoutée. Les espaces de la saisie restent du
	 * texte : le titre se lit, se copie et se coupe comme un titre ordinaire.
	 * Un nombre impair d'astérisques les laisse tels quels, visibles.
	 *
	 * @param string $titre Titre saisi, passages en relief entre astérisques.
	 */
	private function motsDuTitre( string $titre ): string {
		$titre   = trim( $titre );
		$astres  = 0 === substr_count( $titre, '*' ) % 2;
		$mots    = preg_split( '/\s+/u', $titre, -1, PREG_SPLIT_NO_EMPTY );
		$relief  = false;
		$balises = [];

		foreach ( false === $mots ? [] : $mots as $i => $mot ) {
			$html = '';

			foreach ( $astres ? explode( '*', $mot ) : [ $mot ] as $k => $morceau ) {
				if ( $k > 0 ) {
					$relief = ! $relief;
				}

				if ( '' !== $morceau ) {
					$html .= $relief ? '<em class="esw-hero__relief">' . esc_html( $morceau ) . '</em>' : esc_html( $morceau );
				}
			}

			$balises[] = sprintf( '<span class="esw-hero__mot" style="--i: %d">%s</span>', $i, $html );
		}

		return implode( ' ', $balises );
	}
}
