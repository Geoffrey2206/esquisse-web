<?php
/**
 * Archive d'un type de projet : /realisations/categorie/{type}/.
 *
 * En tête, le nom du type et sa description, saisis dans Réalisations >
 * Types de projet ; puis le nombre de projets et les projets du type en
 * grandes rangées (Liste), dans l'ordre de l'attribut « Ordre »
 * (TypeRealisation::ordonnerArchive()), par pages.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Realisations\Liste;
use EsquisseWeb\Theme\Realisations\TypeRealisation;
use EsquisseWeb\Theme\Support\Fleche;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;

$esw_type        = get_queried_object();
$esw_nom         = $esw_type instanceof WP_Term ? $esw_type->name : '';
$esw_description = $esw_type instanceof WP_Term ? term_description( $esw_type ) : '';

if ( '' === trim( wp_strip_all_tags( $esw_description ) ) ) {
	/* translators: %s: type de projet. */
	$esw_description = '<p>' . esc_html( sprintf( __( 'Tous les projets « %s » réalisés par Esquisse Web.', 'esquisse-web' ), $esw_nom ) ) . '</p>';
}
?>
<main class="esw-archive-realisations">
	<header class="esw-archive-realisations__entete esw-apparition">
		<a class="esw-archive-realisations__retour" href="<?php echo esc_url( TypeRealisation::lienPage() ); ?>"><span aria-hidden="true"><?php echo Fleche::GAUCHE; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage fixe. ?></span> <?php esc_html_e( 'Toutes les réalisations', 'esquisse-web' ); ?></a>
		<h1 class="esw-archive-realisations__titre"><?php echo esc_html( $esw_nom ); ?></h1>
		<div class="esw-archive-realisations__intro"><?php echo wp_kses_post( $esw_description ); ?></div>
	</header>
	<div class="esw-archive-realisations__liste">
		<?php
		if ( have_posts() ) {
			echo Liste::rendre( $wp_query->posts, (int) $wp_query->found_posts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par Liste::rendre().

			the_posts_pagination(
				[
					'class'              => 'esw-archive-realisations__pages',
					'screen_reader_text' => __( 'Pages de réalisations', 'esquisse-web' ),
					'prev_text'          => __( 'Précédentes', 'esquisse-web' ),
					'next_text'          => __( 'Suivantes', 'esquisse-web' ),
				]
			);
		} else {
			printf( '<p class="esw-projets__vide">%s</p>', esc_html__( 'Aucune réalisation de ce type pour l\'instant.', 'esquisse-web' ) );
		}
		?>
	</div>
</main>
<?php
get_footer();
