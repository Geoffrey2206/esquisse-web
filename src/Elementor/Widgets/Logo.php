<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Logo de la charte, par défaut le logo complet négatif (anneau orange,
 * monogramme et wordmark crème) pour les fonds teal.
 *
 * Le widget Image natif ne sait afficher un fichier du thème qu'en écrivant
 * son adresse absolue en base, qui casse à la mise en ligne ; et la
 * médiathèque refuse les SVG. Voir LogoTheme.
 */
final class Logo extends Widget_Base {

	use CibleLien;
	use LogoTheme;

	private const LOGO_DEFAUT = 'assets/images/logo-assets/logo-complet-negatif-vectorise.svg';
	private const LOGO_DIMS   = [ 460, 366 ];

	public function get_name(): string {
		return 'esw-logo';
	}

	public function get_title(): string {
		return __( 'Logo', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-site-logo';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'logo', 'marque', 'pied de page' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-logo' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_logo', [ 'label' => __( 'Logo', 'esquisse-web' ) ] );

		$this->add_control(
			'image',
			[
				'label'       => __( 'Image', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => get_stylesheet_directory_uri() . '/' . self::LOGO_DEFAUT ],
				'description' => __( 'Par défaut : logo complet clair, pour un fond teal.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'alt',
			[
				'label'   => __( 'Texte alternatif', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Esquisse Web — De l\'idée à la réalité', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien',
			[
				'label'       => __( 'Lien', 'esquisse-web' ),
				'type'        => Controls_Manager::URL,
				'description' => __( 'Vide : le logo n\'est pas un lien. Avec un lien, le texte alternatif doit dire où il mène.', 'esquisse-web' ),
			]
		);

		$this->add_responsive_control(
			'largeur',
			[
				'label'      => __( 'Largeur', 'esquisse-web' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min' => 80,
						'max' => 460,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 220,
				],
				'selectors'  => [ '{{WRAPPER}} .esw-logo' => 'width: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$lien    = (array) ( $s['lien'] ?? [] );
		$url     = (string) ( $lien['url'] ?? '' );
		$largeur = absint( $s['largeur']['size'] ?? 0 );
		$img     = $this->logo(
			(array) ( $s['image'] ?? [] ),
			self::LOGO_DEFAUT,
			self::LOGO_DIMS,
			'esw-logo__img',
			(string) ( $s['alt'] ?? '' ),
			'lazy',
			// Largeur réglée, pour que le srcset d'une image de la médiathèque suive.
			( $largeur > 0 ? $largeur : 220 ) . 'px'
		);

		if ( '' === $url ) {
			printf( '<div class="esw-logo">%s</div>', $img ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise échappée par logo().
			return;
		}

		printf(
			'<a class="esw-logo" href="%1$s"%2$s>%3$s</a>',
			esc_url( $url ),
			$this->attributsCibleLien( $lien ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributs échappés par le trait.
			$img // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise échappée par logo().
		);
	}
}
