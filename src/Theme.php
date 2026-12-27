<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Orchestrateur du thème : la liste des services.
 *
 * Ajouter une responsabilité = une classe Hookable de plus dans boot().
 */
final class Theme {

	/**
	 * @param Hookable[] $services Services à brancher sur WordPress.
	 */
	private function __construct( private readonly array $services ) {}

	public static function boot(): void {
		( new self(
			[
				new AssetsManager(),
				new BrandFonts(),
				new Hardening(),
				new SiteHeader(),
				new SiteFooter(),
				new Introuvable(),
				new Confidentialite(),
				new Realisations\TypeRealisation(),
				new Realisations\Champs(),
				new Realisations\Favori(),
				new Realisations\MenusParType(),
				new Realisations\Gabarits(),
				new Realisations\Questions(),
				new Services\TypeService(),
				new Services\Champs(),
				new Services\Gabarits(),
				new Services\Questions(),
				new Blog\Requetes(),
				new Blog\Champs(),
				new Blog\Gabarits(),
				new Formulaires\BalisageManuel(),
				new Formulaires\AntiSpam(),
				new Formulaires\ChoixServices(),
				new Formulaires\BoutonEnvoi(),
				new Formulaires\MailHtml(),
				new Formulaires\Validation(),
				new Elementor\WidgetsManager(),
				new Elementor\FaqBalisee(),
				new Seo\DescriptionUnique(),
				new Seo\Organisation(),
				new Support\PhotoRognee(),
			]
		) )->registerServices();
	}

	private function registerServices(): void {
		foreach ( $this->services as $service ) {
			$service->register();
		}
	}
}
