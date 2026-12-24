<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Services\Service;
use EsquisseWeb\Theme\Services\TypeService;
use EsquisseWeb\Theme\Support\Anneau;
use EsquisseWeb\Theme\Support\PhotoRognee;

/**
 * Liens vers des services, en photos rondes cerclées : la version courte
 * des cartes de l'accueil (Cartes), sans texte ni pied. Le texte du lien se
 * règle ici, la photo vient du service.
 *
 * Trois par rangée ; sous 768 px, une liste, la photo à gauche du nom.
 */
final class ServicesCercles extends Widget_Base {

	private const STYLE = 'esw-services-cercles';

	public function get_name(): string {
		return 'esw-services-cercles';
	}

	public function get_title(): string {
		return __( 'Services en cercles', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-circle-o';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'cercles', 'liens', 'photos' ];
	}

	public function get_style_depends(): array {
		return [ self::STYLE ];
	}

	/** Lit les services en base : jamais mis en cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_cercles', [ 'label' => __( 'Cercles', 'esquisse-web' ) ] );

		$ligne = new Repeater();

		$ligne->add_control(
			'service',
			[
				'label'       => __( 'Service', 'esquisse-web' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => TypeService::choix(),
				'description' => __( 'Sa photo et son adresse. Un service non publié n\'est pas affiché.', 'esquisse-web' ),
			]
		);

		$ligne->add_control(
			'texte',
			[
				'label'       => __( 'Texte du lien', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => __( 'Vide : le nom du service.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'cercles',
			[
				'label'       => __( 'Cercles', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $ligne->get_controls(),
				'title_field' => '{{{ texte }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$cercles  = (array) ( $this->get_settings_for_display( 'cercles' ) ?? [] );
		$ids      = array_filter( array_map( 'absint', array_column( $cercles, 'service' ) ) );
		$services = [];
		$liens    = '';

		// Sans identifiant, TypeService::services() les rendrait tous.
		foreach ( [] === $ids ? [] : TypeService::services( $ids ) as $service ) {
			$services[ $service->id ] = $service;
		}

		foreach ( $cercles as $cercle ) {
			$service = $services[ absint( $cercle['service'] ?? 0 ) ] ?? null;

			if ( $service ) {
				$liens .= self::lien( $service, trim( (string) ( $cercle['texte'] ?? '' ) ) );
			}
		}

		if ( '' !== $liens ) {
			echo '<ul class="esw-services-cercles" role="list">' . $liens . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par lien().
		}
	}

	/**
	 * Un cercle : un seul lien, photo et texte.
	 *
	 * @param Service $service Le service.
	 * @param string  $texte   Texte du lien ; vide pour le nom du service.
	 */
	private static function lien( Service $service, string $texte ): string {
		return sprintf(
			'<li class="esw-services-cercles__element"><a class="esw-services-cercles__lien" href="%1$s"><span class="esw-services-cercles__cercle">%2$s<span class="esw-services-cercles__photo">%3$s</span></span><span class="esw-services-cercles__texte">%4$s</span></a></li>',
			esc_url( $service->lien ),
			Anneau::svg( 'esw-services-cercles' ),
			self::photo( $service->image_id ),
			esc_html( '' === $texte ? $service->nom : $texte )
		);
	}

	/**
	 * Photo du cercle, décorative : le texte du même lien la nomme.
	 *
	 * @param int $image_id Image mise en avant du service, 0 sans.
	 */
	private static function photo( int $image_id ): string {
		if ( ! $image_id ) {
			return '';
		}

		// La photo remplit un cercle : en paysage, il en faut plus large que lui.
		$ratio = PhotoRognee::coefficient( $image_id );

		return wp_get_attachment_image(
			$image_id,
			'medium_large',
			false,
			[
				'class'   => 'esw-services-cercles__image',
				'sizes'   => sprintf( '(max-width: 767px) %1$dpx, %2$dpx', (int) ceil( 90 * $ratio ), (int) ceil( 190 * $ratio ) ),
				'alt'     => '',
				'loading' => 'lazy',
			]
		);
	}
}
