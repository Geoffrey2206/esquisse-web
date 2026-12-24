<?php
/**
 * Page introuvable (404).
 *
 * Contenu : template Elementor « Page 404 » (Introuvable). Header et footer
 * sont ceux du site (SiteHeader, SiteFooter), rendus autour.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Introuvable;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

echo Introuvable::rendre(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu Elementor, ou repli échappé par Introuvable::rendre().

get_footer();
