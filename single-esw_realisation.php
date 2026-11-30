<?php
/**
 * Page d'un projet : /realisations/{slug}/.
 *
 * Un gabarit pour toutes les réalisations, rempli par leurs champs
 * (Realisations\Page). Header et footer sont ceux du site (SiteHeader,
 * SiteFooter), rendus autour.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Realisations\Page;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="esw-page-realisation">
	<?php
	while ( have_posts() ) {
		the_post();
		// Les champs ne passent pas par the_content() : le mot de passe se
		// vérifie ici, sinon il ne protégerait rien.
		if ( post_password_required() ) {
			echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- formulaire du cœur, échappé par WordPress.
			continue;
		}

		echo Page::rendre( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Page::rendre().
	}
	?>
</main>
<?php
get_footer();
