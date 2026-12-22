<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Seo;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Une seule meta description par page.
 *
 * Hello Elementor imprime la sienne, tirée de l'extrait, sur tout contenu
 * qui en a un (services, réalisations, articles). Quand Yoast en sert une
 * aussi, la page en avait deux, et Google choisit alors laquelle afficher.
 * Celle de Hello ne reste qu'en repli, là où Yoast n'en a pas.
 */
final class DescriptionUnique implements Hookable {

	public function register(): void {
		add_filter( 'hello_elementor_description_meta_tag', [ $this, 'helloEnRepli' ] );
	}

	/**
	 * Appelé dans wp_head (priorité 10), après la sortie de Yoast (priorité 1).
	 *
	 * @param mixed $afficher Valeur du filtre : la meta de Hello est imprimée.
	 */
	public function helloEnRepli( $afficher ): bool {
		if ( ! function_exists( 'YoastSEO' ) ) {
			return (bool) $afficher;
		}

		$description = (string) YoastSEO()->meta->for_current_page()->description;

		return '' === trim( $description ) && (bool) $afficher;
	}
}
