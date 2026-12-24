<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Page introuvable : carte sombre du hero, « 404 » dessiné d'un seul trait
 * orange, titre, texte, bouton d'accueil et liens.
 *
 * Elementor gratuit ne sait pas tracer un chemin (ADR 0001). Le dessin est
 * un SVG fixe, animé une fois en CSS (page-introuvable.css) : aucun script,
 * et le tracé complet s'affiche sans animation.
 *
 * Le bouton est la pilule du widget Bouton d'appel (trait PiluleAppel).
 */
final class PageIntrouvable extends Widget_Base {

	use PiluleAppel;

	/** Nom du widget, cherché aussi dans le template par Introuvable. */
	public const NOM = 'esw-page-introuvable';

	/**
	 * 4, 0, 4 sans lever le crayon, dans un cadre de 1280 × 400. Les poignées
	 * sont alignées à chaque raccord : déplacer un point casse la courbure.
	 * Le premier et le dernier segment sortent du cadre : le trait atteint les
	 * bords de la carte même quand le dessin est réduit (écran bas ou très large).
	 */
	private const TRACE = 'M-1300 230 C -760 130 -330 342 290 338 C 400 336 450 318 446 286 C 442 258 400 254 360 256 C 310 258 260 262 222 264 C 196 265 196 246 212 226 C 250 176 300 110 334 62 C 348 42 364 46 363 70 C 361 140 356 220 354 300 C 353 350 385 370 445 368 C 520 365 570 346 640 346 C 717 346 780 283 780 206 C 780 129 717 66 640 66 C 563 66 500 129 500 206 C 500 294 566 354 650 352 C 740 350 800 341 930 338 C 1040 336 1090 318 1086 286 C 1082 258 1040 254 1000 256 C 950 258 900 262 862 264 C 836 265 836 246 852 226 C 890 176 940 110 974 62 C 988 42 1004 46 1003 70 C 1001 140 996 220 994 300 C 993 350 1020 370 1080 364 C 1480 324 1760 130 2580 230';

	public function get_name(): string {
		return self::NOM;
	}

	public function get_title(): string {
		return __( 'Page introuvable (404)', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-error-404';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ '404', 'introuvable', 'erreur' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-bouton-appel', 'esw-page-introuvable' ];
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
		$this->start_controls_section( 'section_textes', [ 'label' => __( 'Textes', 'esquisse-web' ) ] );

		$this->add_control(
			'titre',
			[
				'label'       => __( 'Titre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => $this->titreParDefaut(),
				'description' => __( 'Entourez d\'astérisques les mots en vert. Vide : le titre d\'origine.', 'esquisse-web' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => __( 'La page que vous cherchez n\'existe pas, ou son adresse a changé. Vous pouvez reprendre votre visite depuis l\'accueil.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'image',
			[
				'label'       => __( 'Photo de fond', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Facultative et décorative : très assombrie, elle ne fait que donner de la matière au fond.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_liens', [ 'label' => __( 'Bouton et liens', 'esquisse-web' ) ] );

		$this->add_control(
			'bouton_texte',
			[
				'label'   => __( 'Texte du bouton', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Revenir à l\'accueil', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'bouton_lien',
			[
				'label'   => __( 'Lien du bouton', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/' ) ],
			]
		);

		$repeteur = new Repeater();

		$repeteur->add_control(
			'texte',
			[
				'label' => __( 'Texte', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeteur->add_control(
			'lien',
			[
				'label' => __( 'Lien', 'esquisse-web' ),
				'type'  => Controls_Manager::URL,
			]
		);

		$this->add_control(
			'liens',
			[
				'label'       => __( 'Autres pages', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeteur->get_controls(),
				'title_field' => '{{{ texte }}}',
				'separator'   => 'before',
				'default'     => [
					[
						'texte' => __( 'Réalisations', 'esquisse-web' ),
						'lien'  => [ 'url' => home_url( '/realisations/' ) ],
					],
					[
						'texte' => __( 'Services', 'esquisse-web' ),
						'lien'  => [ 'url' => home_url( '/services/' ) ],
					],
					[
						'texte' => __( 'Contact', 'esquisse-web' ),
						'lien'  => [ 'url' => home_url( '/contact/' ) ],
					],
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$texte = trim( (string) ( $s['texte'] ?? '' ) );

		// Photo, bouton et liens sont assemblés et échappés par la méthode qui les produit.
		?>
		<div class="esw-introuvable">
			<div class="esw-introuvable__carte">
				<?php echo $this->photo( (int) ( $s['image']['id'] ?? 0 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<svg class="esw-introuvable__trace" viewBox="0 0 1280 400" role="img" aria-label="<?php esc_attr_e( 'Erreur 404', 'esquisse-web' ); ?>">
					<path pathLength="100" d="<?php echo esc_attr( self::TRACE ); ?>"></path>
				</svg>
				<h1 class="esw-introuvable__titre"><?php echo $this->titre( (string) ( $s['titre'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php if ( '' !== $texte ) : ?>
					<p class="esw-introuvable__texte"><?php echo esc_html( $texte ); ?></p>
				<?php endif; ?>
				<?php
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo $this->piluleAppel( (array) ( $s['bouton_lien'] ?? [] ), [ 'texte' => (string) ( $s['bouton_texte'] ?? '' ) ] );
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo $this->liens( (array) ( $s['liens'] ?? [] ) );
				?>
			</div>
		</div>
		<?php
	}

	/**
	 * Titre échappé, passages entre astérisques en relief. Un astérisque
	 * isolé reste tel quel, visible. Vidé, le titre d'origine revient : c'est
	 * le h1 de la page.
	 *
	 * @param string $titre Titre saisi.
	 */
	private function titre( string $titre ): string {
		$titre = trim( $titre );

		return (string) preg_replace( '/\*([^*]+)\*/', '<span class="esw-introuvable__relief">$1</span>', esc_html( '' === $titre ? $this->titreParDefaut() : $titre ) );
	}

	private function titreParDefaut(): string {
		return __( "Vous avez *perdu le fil\u{00A0}?*", 'esquisse-web' );
	}

	/**
	 * Photo de fond, décorative : alternative vide. Sous un voile à 94 %, les
	 * détails ne se voient pas : `sizes` annonce la moitié de l'écran pour
	 * que le navigateur choisisse un fichier plus léger.
	 *
	 * @param int $id Identifiant de la photo, 0 sans photo.
	 */
	private function photo( int $id ): string {
		if ( ! $id ) {
			return '';
		}

		return wp_get_attachment_image(
			$id,
			'large',
			false,
			[
				'class'   => 'esw-introuvable__photo',
				'alt'     => '',
				'sizes'   => '50vw',
				'loading' => false,
			]
		);
	}

	/**
	 * Liens vers les autres pages, ou rien si aucun n'est complet.
	 *
	 * @param array<int, array<string, mixed>> $liens Lignes du répéteur.
	 */
	private function liens( array $liens ): string {
		$items = '';

		foreach ( $liens as $ligne ) {
			$texte = trim( (string) ( $ligne['texte'] ?? '' ) );
			$lien  = (array) ( $ligne['lien'] ?? [] );
			$url   = (string) ( $lien['url'] ?? '' );

			if ( '' !== $texte && '' !== $url ) {
				$items .= sprintf( '<li><a href="%1$s"%2$s>%3$s</a></li>', esc_url( $url ), $this->attributsCibleLien( $lien ), esc_html( $texte ) );
			}
		}

		return '' === $items ? '' : sprintf(
			'<nav class="esw-introuvable__liens" aria-label="%1$s"><ul>%2$s</ul></nav>',
			esc_attr__( 'Autres pages', 'esquisse-web' ),
			$items
		);
	}
}
