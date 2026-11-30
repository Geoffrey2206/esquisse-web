<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Services\TypeService;

/**
 * Raccourcis vers les services de la page Services (maquette « Services »,
 * en-tête) : une pastille par service, vers son article (#site-vitrine) du
 * widget « Liste des services ». La liste suit le type de contenu : un
 * service ajouté a sa pastille sans retoucher la page.
 *
 * Masqués sous 760 px, comme la maquette : les articles se suivent de près.
 */
final class ServicesRaccourcis extends Widget_Base {

	public function get_name(): string {
		return 'esw-services-raccourcis';
	}

	public function get_title(): string {
		return __( 'Raccourcis des services', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-anchor';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'services', 'ancres', 'raccourcis', 'pastilles' ];
	}

	public function get_style_depends(): array {
		return [ ServicesListe::STYLE ];
	}

	/** Lit les services en base : jamais mis en cache. */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function render(): void {
		$services = TypeService::services();

		if ( [] === $services ) {
			return;
		}

		$liens = '';

		foreach ( $services as $service ) {
			$liens .= sprintf(
				'<li><a class="esw-services-raccourcis__lien" href="#%1$s">%2$s</a></li>',
				esc_attr( $service->slug ),
				esc_html( $service->nom )
			);
		}

		printf(
			'<nav class="esw-services-raccourcis" aria-label="%1$s"><ul role="list">%2$s</ul></nav>',
			esc_attr__( 'Les services', 'esquisse-web' ),
			$liens // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé ci-dessus.
		);
	}
}
