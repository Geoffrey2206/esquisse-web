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
 *
 * Limite assumée : si la sortie de Yoast était coupée (présentateur de la
 * description retiré), la page n'aurait plus de description du tout.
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
		$afficher = (bool) $afficher;

		// Hello ne l'imprime que sur un contenu : inutile d'interroger Yoast ailleurs.
		if ( ! $afficher || ! is_singular() || ! function_exists( 'YoastSEO' ) ) {
			return $afficher;
		}

		try {
			$description = (string) YoastSEO()->meta->for_current_page()->description;
		} catch ( \Throwable ) {
			return $afficher;
		}

		return '' === trim( $description );
	}
}
