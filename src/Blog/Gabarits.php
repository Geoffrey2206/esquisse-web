<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\ElementorTemplate;

/**
 * Feuilles et scripts des gabarits du blog : listes (home.php,
 * category.php, search.php) et article (single.php). Elementor gratuit n'a
 * pas de Theme Builder : ces pages sont rendues par le thème, et rien ne
 * charge leurs assets à leur place. Le corps d'un article, document
 * Elementor, charge lui-même ceux de ses widgets.
 */
final class Gabarits implements Hookable {

	public function register(): void {
		// Après WidgetsManager (10), qui enregistre les handles, et Hello (20).
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue' ], 22 );
	}

	public function enqueue(): void {
		if ( is_home() || is_category() || is_search() ) {
			if ( is_home() ) {
				ElementorTemplate::enqueueStyles( Archive::TEMPLATE_ENTETE );
			}

			wp_enqueue_style( Cartes::STYLE );
			wp_enqueue_script( Cartes::SCRIPT );
			wp_enqueue_script( 'esw-apparition' );
			return;
		}

		$post = is_singular( 'post' ) ? get_queried_object() : null;

		if ( ! $post instanceof \WP_Post ) {
			return;
		}

		// Protégé par mot de passe : le titre et le formulaire, rien d'autre.
		if ( post_password_required( $post ) ) {
			wp_enqueue_style( Page::STYLE );
			return;
		}

		ElementorTemplate::enqueueStyles( Page::TEMPLATE_APPEL );
		wp_enqueue_style( Cartes::STYLE );
		wp_enqueue_style( Page::STYLE );
		wp_enqueue_script( Page::SCRIPT );
		wp_enqueue_script( 'esw-apparition' );
	}
}
