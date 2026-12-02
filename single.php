<?php
/**
 * Page d'un article : /blog/{article}/.
 *
 * Le corps est le document Elementor de l'article, rendu par le filtre
 * the_content (l'éditeur d'Elementor l'exige) ; le thème l'encadre
 * (Blog\Page). Les
 * titres de niveau 2 du corps reçoivent une ancre et font le sommaire
 * (Blog\Sommaire). Header et footer sont ceux du site, rendus autour.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

use EsquisseWeb\Theme\Blog\Article;
use EsquisseWeb\Theme\Blog\Page;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Gabarit de repli de tout contenu sans single-{type}.php (pièce jointe,
// type ajouté par une extension) : la mise en page d'article n'est que pour
// les articles, les autres gardent celle du thème parent.
if ( ! is_singular( 'post' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();
?>
<main class="esw-page-article">
	<?php
	while ( have_posts() ) {
		the_post();

		if ( post_password_required() ) {
			printf(
				'<div class="esw-article-protege"><h1 class="esw-article-protege__titre">%1$s</h1>%2$s</div>',
				esc_html( get_the_title() ),
				get_the_password_form() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- formulaire du cœur, échappé par WordPress.
			);
			continue;
		}

		$esw_article = Article::depuis( get_post() );

		// L'en-tête part avant le corps : son image est la première que voit
		// l'optimiseur d'images, qui vide son tampon au filtre the_content.
		echo Page::ouvrir( $esw_article ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par Page::ouvrir().

		// Ce que fait the_content(), sans tampon de sortie par-dessus celui
		// d'Elementor : il ne pourrait plus le vider.
		$esw_contenu = str_replace( ']]>', ']]&gt;', (string) apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- filtre du cœur.

		echo Page::fermer( $esw_article, $esw_contenu ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- contenu filtré par the_content, le reste échappé par Page::fermer().
	}
	?>
</main>
<?php
get_footer();
