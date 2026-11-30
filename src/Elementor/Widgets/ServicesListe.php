<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Formulaires\LienService;
use EsquisseWeb\Theme\Services\Blocs;
use EsquisseWeb\Theme\Services\Service;
use EsquisseWeb\Theme\Services\TypeService;
use EsquisseWeb\Theme\Support\Anneau;

/**
 * Les services de la page Services (maquette « Services ») : un article
 * par service, photo ronde dans son anneau d'un côté, de l'autre le
 * mot-clé, le nom, l'accroche, les formules en cartes, les remarques, ce
 * qui est inclus, l'appel au diagnostic et le lien vers la page du service.
 * Les articles alternent la photo à gauche et à droite.
 *
 * Tout vient du type de contenu (menu Services) ; le widget ne règle que
 * l'appel et le lien. L'identifiant de chaque article est l'adresse du
 * service (#site-vitrine) : le widget « Raccourcis des services » y mène.
 *
 * Une liste de contenus structurés : hors de portée d'Elementor gratuit,
 * sans boucle ni balises dynamiques (ADR 0001).
 */
final class ServicesListe extends Widget_Base {

	use CibleLien;

	public const STYLE = 'esw-services-liste';

	/** Classe du composant, préfixe de ses éléments. */
	private const BLOC = 'esw-services-liste';

	public function get_name(): string {
		return 'esw-services-liste';
	}

	public function get_title(): string {
		return __( 'Liste des services', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'prestations', 'formules', 'offres', 'tarifs' ];
	}

	public function get_style_depends(): array {
		return [ self::STYLE ];
	}

	public function get_script_depends(): array {
		return [ 'esw-apparition' ];
	}

	/** Lit les services en base : jamais mis en cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_liens', [ 'label' => __( 'Liens', 'esquisse-web' ) ] );

		$this->add_control(
			'aide',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Les services, leurs textes, formules et photos se modifient dans le menu Services du tableau de bord ; leur ordre par l\'attribut « Ordre ».', 'esquisse-web' ),
				'content_classes' => 'elementor-descriptor',
			]
		);

		$this->add_control(
			'appel_texte',
			[
				'label'     => __( 'Texte de l\'appel', 'esquisse-web' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Demander mon diagnostic gratuit', 'esquisse-web' ),
				'separator' => 'before',
			]
		);

		$this->add_control(
			'appel_lien',
			[
				'label'   => __( 'Lien de l\'appel', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/contact/' ) ],
			]
		);

		$this->add_control(
			'detail_texte',
			[
				'label'       => __( 'Texte du lien vers le service', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Le service en détail', 'esquisse-web' ),
				'description' => __( 'Vers la page du service. Vide : pas de lien.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$services = TypeService::services();

		if ( [] === $services ) {
			return;
		}

		$s     = $this->get_settings_for_display();
		$appel = (array) ( $s['appel_lien'] ?? [] );

		$liens = [
			'appel'  => trim( (string) ( $appel['url'] ?? '' ) ),
			'cible'  => $this->attributsCibleLien( $appel ),
			'texte'  => trim( (string) ( $s['appel_texte'] ?? '' ) ),
			'detail' => trim( (string) ( $s['detail_texte'] ?? '' ) ),
		];

		echo '<div class="esw-services-liste">';

		foreach ( $services as $service ) {
			echo $this->article( $service, $liens ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par article().
		}

		echo '</div>';
	}

	/**
	 * Un service.
	 *
	 * @param Service               $service Le service.
	 * @param array<string, string> $liens   Appel (adresse, cible, texte) et texte du lien vers le service.
	 */
	private function article( Service $service, array $liens ): string {
		$titre_id = 'esw-service-' . $service->slug;

		return sprintf(
			'<article class="esw-services-liste__service" id="%1$s" aria-labelledby="%2$s"><div class="esw-services-liste__visuel esw-apparition">%3$s<span class="esw-services-liste__photo">%4$s</span></div><div class="esw-services-liste__corps esw-apparition" data-esw-delai="120">%5$s<h2 class="esw-services-liste__nom" id="%2$s">%6$s</h2>%7$s%8$s%9$s%10$s%11$s</div></article>',
			esc_attr( $service->slug ),
			esc_attr( $titre_id ),
			Anneau::svg( 'esw-services-liste' ),
			$this->photo( $service ),
			'' === $service->mot_cle ? '' : '<p class="esw-services-liste__mot-cle">' . esc_html( $service->mot_cle ) . '</p>',
			esc_html( $service->nom ),
			'' === $service->accroche ? '' : '<p class="esw-services-liste__accroche">' . esc_html( $service->accroche ) . '</p>',
			Blocs::formules( $service, self::BLOC ),
			Blocs::remarques( $service, self::BLOC ),
			Blocs::inclus( $service, self::BLOC ),
			$this->actions( $service, $liens )
		);
	}

	/**
	 * L'appel au diagnostic et le lien vers la page du service.
	 *
	 * @param Service               $service Le service.
	 * @param array<string, string> $liens   Réglages des liens.
	 */
	private function actions( Service $service, array $liens ): string {
		$appel = '' === $liens['appel'] || '' === $liens['texte']
			? ''
			: sprintf(
				'<a class="esw-services-liste__appel" href="%1$s"%2$s>%3$s <span aria-hidden="true">→</span></a>',
				esc_url( LienService::pourService( $liens['appel'], $service->slug ) ),
				$liens['cible'],
				esc_html( $liens['texte'] )
			);

		// Le nom du service suit, pour les lecteurs d'écran : cinq liens
		// « Le service en détail » ne se distingueraient pas dans une liste.
		$detail = '' === $liens['detail']
			? ''
			: sprintf(
				'<a class="esw-services-liste__detail" href="%1$s">%2$s<span class="screen-reader-text"> : %3$s</span> <span aria-hidden="true">→</span></a>',
				esc_url( $service->lien ),
				esc_html( $liens['detail'] ),
				esc_html( $service->nom )
			);

		return '' === $appel . $detail ? '' : '<p class="esw-services-liste__actions">' . $appel . $detail . '</p>';
	}

	/**
	 * La photo du service, avec son texte alternatif de la médiathèque.
	 *
	 * @param Service $service Le service.
	 */
	private function photo( Service $service ): string {
		if ( ! $service->image_id ) {
			return '';
		}

		return wp_get_attachment_image(
			$service->image_id,
			'medium_large',
			false,
			[
				'class'   => 'esw-services-liste__image',
				'sizes'   => '(max-width: 759px) 90vw, 440px',
				'loading' => 'lazy',
			]
		);
	}
}
