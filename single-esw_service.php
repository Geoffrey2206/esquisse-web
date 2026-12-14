<?php
/**
 * Page d'un service : /services/{slug}/.
 *
 * Un gabarit pour tous les services, rempli par leurs champs
 * (Services\Page). Header et footer sont ceux du site (SiteHeader,
 * SiteFooter), rendus autour.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Services\Page;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="esw-page-service">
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
