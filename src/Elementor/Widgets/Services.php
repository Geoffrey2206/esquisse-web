<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;

/**
 * Cartes des services de l'accueil : une photo ronde dans un cercle fin,
 * un arc orange qui tourne au survol, le service, son texte, sa durée.
 *
 * Elementor gratuit ne sait ni poser une image dans un anneau tracé, ni
 * animer un arc, ni sortir la photo à moitié de l'écran sur mobile
 * (ADR 0001). L'en-tête de la section (surtitre, titre, texte, boutons)
 * reste en widgets natifs : ce widget ne porte que la grille de cartes.
 *
 * Chaque carte apparaît au défilement (apparition.js), décalée de 100 ms
 * sur la précédente.
 */
final class Services extends Widget_Base {

	use CibleLien;

	/** Point de rupture mobile d'Elementor : cartes en liste, photo à moitié sortie. */
	private const MEDIA_MOBILE = '(max-width: 767px)';

	/** Décalage d'apparition entre deux cartes, en millisecondes. */
	private const DECALAGE = 100;

	public function get_name(): string {
		return 'esw-services';
	}

	public function get_title(): string {
		return __( 'Services de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-posts-grid';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'prestations', 'offres', 'cartes', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-services' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-apparition' ];
	}

	protected function is_dynamic_content(): bool {
		return false;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_cartes', [ 'label' => __( 'Cartes', 'esquisse-web' ) ] );

		$this->add_control(
			'cartes',
			[
				'label'       => __( 'Services', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $this->champsCarte()->get_controls(),
				'default'     => $this->cartesParDefaut(),
				'title_field' => '{{{ titre }}}',
				'description' => __( 'Sur mobile, le cercle se cale sur le bord de l\'écran en reculant du rembourrage latéral de la section : le laisser à var(--esw-gouttiere).', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien_texte',
			[
				'label'       => __( 'Texte du lien', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Découvrir', 'esquisse-web' ),
				'description' => __( 'Au bas de chaque carte, suivi d\'une flèche.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	/** Les champs d'une carte. */
	private function champsCarte(): Repeater {
		$carte = new Repeater();

		$carte->add_control(
			'mot_cle',
			[
				'label'       => __( 'Mot-clé', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Au-dessus du titre, en capitales. Masqué sur mobile.', 'esquisse-web' ),
			]
		);

		$carte->add_control(
			'titre',
			[
				'label' => __( 'Titre', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$carte->add_control(
			'texte',
			[
				'label' => __( 'Texte', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXTAREA,
				'rows'  => 3,
			]
		);

		$carte->add_control(
			'meta',
			[
				'label'       => __( 'Durée ou formule', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'En bas à gauche, à côté du lien.', 'esquisse-web' ),
			]
		);

		$carte->add_control(
			'lien',
			[
				'label' => __( 'Lien', 'esquisse-web' ),
				'type'  => Controls_Manager::URL,
			]
		);

		$carte->add_control(
			'image',
			[
				'label'       => __( 'Photo', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [ 'url' => Utils::get_placeholder_image_src() ],
				'description' => __( 'Carrée, 800 px environ. Sans texte alternatif : le titre de la carte, dans le même lien, la nomme déjà.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$carte->add_control(
			'image_mobile',
			[
				'label'       => __( 'Photo sur mobile', 'esquisse-web' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => __( 'Facultative, sous 768 px. Vide : la photo principale.', 'esquisse-web' ),
			]
		);

		$carte->add_control(
			'mobile_titre',
			[
				'label'     => __( 'Cadrage sur mobile', 'esquisse-web' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		// Sur mobile, seule la moitié droite du cercle est à l'écran : on y
		// centre un point de la photo, agrandie. Les trois valeurs sont des
		// propriétés CSS de la carte, lues par services.css.
		$carte->add_control(
			'mobile_x',
			[
				'label'       => __( 'Point visible, horizontal (%)', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'default'     => 50,
				'description' => __( 'Point de la photo placé au centre de la partie visible : 0 le bord gauche, 100 le droit.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--esw-services-x: {{VALUE}}%;' ],
			]
		);

		$carte->add_control(
			'mobile_y',
			[
				'label'     => __( 'Point visible, vertical (%)', 'esquisse-web' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 0,
				'max'       => 100,
				'default'   => 50,
				'selectors' => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--esw-services-y: {{VALUE}}%;' ],
			]
		);

		$carte->add_control(
			'mobile_zoom',
			[
				'label'       => __( 'Taille de la photo', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.3,
				'max'         => 3,
				'step'        => 0.05,
				'default'     => 1.25,
				'description' => __( 'Largeur de la photo rapportée au cercle : 1 la même, 1,25 un quart de plus.', 'esquisse-web' ),
				'selectors'   => [ '{{WRAPPER}} {{CURRENT_ITEM}}' => '--esw-services-zoom: {{VALUE}};' ],
			]
		);

		return $carte;
	}

	/**
	 * Les quatre services de la maquette, sans photo : elles se choisissent
	 * dans la médiathèque.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function cartesParDefaut(): array {
		$cartes = [
			[ 'Être trouvé', 'Site vitrine', 'Présentez votre activité et vos réalisations. Vos clients vous trouvent et vous écrivent.', '1 à 4 semaines' ],
			[ 'Vendre', 'Boutique en ligne', 'Vos produits en ligne, un paiement sécurisé, des commandes simples à gérer.', '2 à 6 semaines' ],
			[ 'Être tranquille', 'Suivi et maintenance', 'Mises à jour, sauvegardes, petites retouches : je veille sur votre site chaque mois.', 'Formule mensuelle' ],
			[ 'Aller plus loin', 'Projet sur mesure', 'Livraison par zone, multilingue, outil de gestion : on part de votre façon de travailler.', 'Sur diagnostic' ],
		];

		return array_map(
			static fn( array $c ): array => [
				'mot_cle' => $c[0],
				'titre'   => $c[1],
				'texte'   => $c[2],
				'meta'    => $c[3],
			],
			$cartes
		);
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$cartes = array_values( (array) ( $s['cartes'] ?? [] ) );

		if ( [] === $cartes ) {
			return;
		}

		$lien_texte = trim( (string) ( $s['lien_texte'] ?? '' ) );

		echo '<div class="esw-services">';

		foreach ( $cartes as $i => $carte ) {
			echo $this->carte( $carte, $i, $lien_texte ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par carte().
		}

		echo '</div>';
	}

	/**
	 * Une carte : un lien entier si une adresse est saisie, sinon un bloc.
	 *
	 * @param array<string, mixed> $carte      Réglages de la carte.
	 * @param int                  $rang       Position dans la grille, à partir de 0.
	 * @param string               $lien_texte Texte du lien, commun aux cartes.
	 */
	private function carte( array $carte, int $rang, string $lien_texte ): string {
		$lien = (array) ( $carte['lien'] ?? [] );
		$url  = trim( (string) ( $lien['url'] ?? '' ) );

		$attributs = sprintf(
			'class="esw-services__carte esw-apparition elementor-repeater-item-%1$s" data-esw-delai="%2$d"',
			esc_attr( (string) ( $carte['_id'] ?? '' ) ),
			$rang * self::DECALAGE
		);

		$balise = '' === $url ? 'div' : 'a';

		if ( 'a' === $balise ) {
			$attributs .= ' href="' . esc_url( $url ) . '"' . $this->attributsCibleLien( $lien );
		}

		$mot_cle = trim( (string) ( $carte['mot_cle'] ?? '' ) );
		$texte   = trim( (string) ( $carte['texte'] ?? '' ) );
		$meta    = trim( (string) ( $carte['meta'] ?? '' ) );

		$aller = 'a' === $balise && '' !== $lien_texte
			? '<span class="esw-services__aller">' . esc_html( $lien_texte ) . ' <span aria-hidden="true">→</span></span>'
			: '';

		$pied = '' === $meta && '' === $aller
			? ''
			: sprintf( '<span class="esw-services__pied"><span class="esw-services__meta">%1$s</span>%2$s</span>', esc_html( $meta ), $aller );

		// Un <a> ne contient que du contenu « phrasé » ou des titres : les
		// blocs sont des <span> mis en forme, pas des <div> ni des <p>.
		return sprintf(
			'<%1$s %2$s><span class="esw-services__cercle">%3$s<span class="esw-services__photo">%4$s</span></span>%5$s<h3 class="esw-services__titre">%6$s</h3>%7$s%8$s</%1$s>',
			$balise,
			$attributs,
			$this->anneau(),
			$this->photo( $carte ),
			'' === $mot_cle ? '' : '<span class="esw-services__mot-cle">' . esc_html( $mot_cle ) . '</span>',
			esc_html( (string) ( $carte['titre'] ?? '' ) ),
			'' === $texte ? '' : '<span class="esw-services__texte">' . esc_html( $texte ) . '</span>',
			$pied
		);
	}

	/** Le cercle fin et l'arc orange, décoratifs. */
	private function anneau(): string {
		return '<svg class="esw-services__anneau" viewBox="0 0 200 200" aria-hidden="true" focusable="false">'
			. '<circle class="esw-services__trait" cx="100" cy="100" r="99"></circle>'
			. '<path class="esw-services__arc" d="M 100 4 A 96 96 0 0 1 183 52"></path>'
			. '</svg>';
	}

	/**
	 * Photo de la carte, et sa version mobile en <source>. Sous la ligne de
	 * flottaison : chargement différé, forcé.
	 *
	 * @param array<string, mixed> $carte Réglages de la carte.
	 */
	private function photo( array $carte ): string {
		$image  = (array) ( $carte['image'] ?? [] );
		$mobile = (array) ( $carte['image_mobile'] ?? [] );
		$id     = (int) ( $image['id'] ?? 0 );

		// Cercle de 210 px environ en grille, photo de 250 px agrandie sur mobile.
		$tailles = '(max-width: 767px) 320px, 260px';

		$img = $id
			? wp_get_attachment_image(
				$id,
				'medium_large',
				false,
				[
					'class'   => 'esw-services__image',
					'sizes'   => $tailles,
					// Décorative : le lecteur d'écran lirait le service deux fois.
					'alt'     => '',
					// Toujours sous le hero plein écran : WordPress épargnerait
					// la première, la prenant pour une image de tête.
					'loading' => 'lazy',
				]
			)
			: sprintf( '<img class="esw-services__image" src="%s" alt="" loading="lazy">', esc_url( (string) ( $image['url'] ?? '' ) ) );

		$id_mobile = (int) ( $mobile['id'] ?? 0 );
		$srcset    = $id_mobile ? wp_get_attachment_image_srcset( $id_mobile, 'medium_large' ) : '';

		if ( $id_mobile && ! $srcset ) {
			$srcset = wp_get_attachment_image_url( $id_mobile, 'medium_large' );
		}

		if ( ! $srcset ) {
			return $img;
		}

		return sprintf(
			'<picture><source media="%1$s" srcset="%2$s" sizes="320px">%3$s</picture>',
			esc_attr( self::MEDIA_MOBILE ),
			esc_attr( (string) $srcset ),
			$img
		);
	}
}
