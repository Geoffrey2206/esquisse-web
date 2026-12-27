<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Politique de confidentialité jamais mise en cache.
 *
 * La case de refus de Matomo dépend du visiteur : absente si son navigateur
 * demande à ne pas être suivi, décochée s'il a déjà refusé. Gardée en cache,
 * la page d'un visiteur serait servie à tous, parfois sans la case.
 */
final class Confidentialite implements Hookable {

	public function register(): void {
		add_action( 'template_redirect', [ $this, 'exclureDuCache' ] );
	}

	public function exclureDuCache(): void {
		if ( is_privacy_policy() && ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- constante lue par les extensions de cache.
		}
	}
}
