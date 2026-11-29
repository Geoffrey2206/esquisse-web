<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme;

use EsquisseWeb\Theme\Contracts\Hookable;
use WP_Error;

/**
 * Durcissement applicatif de base.
 *
 * Ne couvre ni la limitation des tentatives de connexion (Turnstile sur la
 * page de connexion, voir wp-init), ni les en-têtes servis par l'hébergeur.
 * Voir 03-securite-deploiement.md du kit.
 */
final class Hardening implements Hookable {

	/** Les erreurs qui révèlent si l'identifiant existe. */
	private const ERREURS_IDENTIFIANTS = [ 'invalid_username', 'invalid_email', 'incorrect_password' ];

	public function register(): void {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'the_generator', '__return_empty_string' );
		add_filter( 'wp_login_errors', [ $this, 'genericLoginErrors' ] );
		add_filter( 'rest_endpoints', [ $this, 'restrictUsersEndpoint' ] );
		add_action( 'template_redirect', [ $this, 'blockAuthorEnumeration' ], 0 );
		add_filter( 'wp_sitemaps_add_provider', [ $this, 'removeUsersSitemap' ], 10, 2 );
		add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );
		add_action( 'send_headers', [ $this, 'securityHeaders' ] );
	}

	/**
	 * Un seul message pour « identifiant inconnu » et « mot de passe faux ».
	 * Les autres erreurs (Turnstile, compte bloqué…) passent telles quelles :
	 * les masquer ferait croire à un mauvais mot de passe.
	 *
	 * @param WP_Error $errors Erreurs de la page de connexion.
	 */
	public function genericLoginErrors( WP_Error $errors ): WP_Error {
		$trouvees = array_intersect( $errors->get_error_codes(), self::ERREURS_IDENTIFIANTS );

		if ( [] === $trouvees ) {
			return $errors;
		}

		foreach ( $trouvees as $code ) {
			$errors->remove( $code );
		}

		$errors->add( 'esw_identifiants', esc_html__( 'Identifiants incorrects.', 'esquisse-web' ) );

		return $errors;
	}

	/**
	 * Ferme /wp/v2/users aux visiteurs non connectés : la route liste les
	 * identifiants à quiconque la demande. Les comptes connectés la gardent,
	 * l'éditeur de blocs s'en sert pour le panneau « Auteur ».
	 *
	 * @param array $endpoints Routes REST enregistrées.
	 */
	public function restrictUsersEndpoint( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	/**
	 * Bloque l'énumération des comptes par les archives d'auteur, pour tout le
	 * monde — un administrateur connecté y compris : un site vitrine n'a pas
	 * d'archive d'auteur à prévisualiser.
	 *
	 * La priorité 0 est indispensable : redirect_canonical() du cœur, en
	 * priorité 10 et enregistré avant le thème, redirigerait sinon /?author=1
	 * vers /author/{identifiant}/ — exactement ce qu'on veut taire.
	 */
	public function blockAuthorEnumeration(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- pas un traitement de formulaire : blocage d'une URL publique.
		if ( ! isset( $_GET['author'] ) && ! is_author() ) {
			return;
		}

		wp_die( esc_html__( 'Accès non autorisé.', 'esquisse-web' ), '', [ 'response' => 403 ] );
	}

	/**
	 * Retire les auteurs des plans de site, ceux du cœur comme ceux de Yoast
	 * (second filtre, dans register()) : ils publient /author/{identifiant}/.
	 *
	 * @param \WP_Sitemaps_Provider|false $provider Fournisseur de plan de site.
	 * @param string                      $name     Nom du fournisseur.
	 * @return \WP_Sitemaps_Provider|false
	 */
	public function removeUsersSitemap( $provider, string $name ) {
		return 'users' === $name ? false : $provider;
	}

	/** Checklist point 24. HSTS reste à l'hébergeur : il suppose HTTPS partout. */
	public function securityHeaders(): void {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	}
}
