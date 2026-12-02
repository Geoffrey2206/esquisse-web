<?php
/**
 * Recherche dans les articles du blog : /?s=…, depuis le champ de la page
 * Blog (la seule recherche du site, Blog\Requetes).
 *
 * Rendu par Blog\Archive sur la requête principale. Header et footer sont
 * ceux du site (SiteHeader, SiteFooter), rendus autour.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Blog\Archive;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;

echo Archive::rendre( $wp_query ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Archive::rendre().

get_footer();
