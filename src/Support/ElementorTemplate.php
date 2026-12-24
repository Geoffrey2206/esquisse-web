<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

use WP_Query;

/**
 * Recherche et rendu d'un template Elementor enregistré, désigné par son titre.
 *
 * Elementor gratuit n'a pas de Theme Builder : afficher un header ou un
 * footer construit dans l'éditeur suppose d'aller chercher soi-même le
 * post `elementor_library` et de demander son rendu. SiteHeader et
 * SiteFooter partagent ce besoin — il vit ici plutôt qu'en double.
 */
final class ElementorTemplate {

	private function __construct() {}

	/**
	 * Rend le template portant ce titre exact, ou rien s'il est introuvable.
	 *
	 * Si le template est renommé dans Elementor, la page s'affiche sans lui,
	 * sans erreur PHP : une régression visuelle vaut mieux qu'un site cassé.
	 *
	 * @param string $title Titre exact du template dans Elementor.
	 */
	public static function render( string $title ): void {
		if ( ! self::isAvailable() ) {
			return;
		}

		$template_id = self::findIdByTitle( $title );

		if ( null === $template_id ) {
			return;
		}

		self::enqueueElements( $template_id, true );

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu Elementor, échappé par ses propres widgets.
		echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id );
	}

	/**
	 * Le rendu du template enroulé dans une balise de repère (header, footer),
	 * ou une chaîne vide s'il est introuvable : jamais de balise vide.
	 *
	 * @param string $title Titre exact du template dans Elementor.
	 * @param string $tag   Balise de repère : header ou footer.
	 * @param string $classe Classe CSS de la balise.
	 * @param string $id     Identifiant de la balise, cible d'une ancre ; vide pour aucun.
	 */
	public static function wrapped( string $title, string $tag, string $classe, string $id = '' ): string {
		ob_start();
		self::render( $title );
		$contenu = (string) ob_get_clean();

		if ( '' === trim( $contenu ) ) {
			return '';
		}

		return sprintf(
			'<%1$s%2$s class="%3$s">%4$s</%1$s>',
			tag_escape( $tag ),
			'' === $id ? '' : ' id="' . esc_attr( $id ) . '"',
			esc_attr( $classe ),
			$contenu
		);
	}

	/**
	 * Met en file, dès le <head>, les feuilles dont le template a besoin :
	 * la sienne (post-{id}.css) et celles de ses widgets.
	 *
	 * Sans cela, Elementor ne les découvre qu'au rendu. Rendu sur
	 * `wp_body_open`, donc après `wp_head`, le template voit ses feuilles
	 * imprimées en pied de page, où elles ne retiennent pas le premier
	 * affichage : le navigateur peint d'abord le template sans style. Pour le
	 * header, mesuré à 1905 px une fois sur trois : les cinq boutons empilés
	 * en pleine largeur, puis rangés en ligne — un décalage de 0,25 à lui
	 * seul (CLS).
	 *
	 * À appeler sur `wp_enqueue_scripts`. Ce qu'Elementor met en file au
	 * rendu ensuite n'est pas imprimé deux fois : même identifiant.
	 *
	 * @param string $title Titre exact du template dans Elementor.
	 */
	public static function enqueueStyles( string $title ): void {
		if ( ! self::isAvailable() ) {
			return;
		}

		$template_id = self::findIdByTitle( $title );

		if ( null === $template_id ) {
			return;
		}

		\Elementor\Core\Files\CSS\Post::create( $template_id )->enqueue();

		self::enqueueElements( $template_id, false );
	}

	/**
	 * Met en file ce que déclarent les éléments du template.
	 *
	 * Le cache d'éléments d'Elementor ne retient que les fichiers absents de
	 * la file quand il se construit. Après une purge, si plusieurs visites
	 * simultanées le reconstruisent, celui du pied de page peut omettre le
	 * bouton d'appel, déjà chargé par l'accueil : toutes les autres pages
	 * affichent alors le bouton sans style jusqu'à son expiration (24 h).
	 *
	 * @param int  $template_id  Identifiant du template.
	 * @param bool $avec_scripts Les scripts aussi, pas seulement les feuilles.
	 */
	private static function enqueueElements( int $template_id, bool $avec_scripts ): void {
		$document = \Elementor\Plugin::$instance->documents->get( $template_id );

		if ( $document ) {
			self::enqueueElementAssets( $document->get_elements_data(), $avec_scripts );
		}
	}

	/**
	 * Fichiers déclarés par chaque élément (get_style_depends() et
	 * get_script_depends()), comme le fait Elementor au rendu.
	 *
	 * @param array $elements     Données Elementor d'un niveau de l'arbre.
	 * @param bool  $avec_scripts Les scripts aussi, pas seulement les feuilles.
	 */
	private static function enqueueElementAssets( array $elements, bool $avec_scripts ): void {
		$fabrique = \Elementor\Plugin::$instance->elements_manager;

		foreach ( $elements as $donnees ) {
			$element = $fabrique->create_element_instance( $donnees );

			if ( $element ) {
				$element->enqueue_styles();

				if ( $avec_scripts ) {
					$element->enqueue_scripts();
				}
			}

			if ( ! empty( $donnees['elements'] ) ) {
				self::enqueueElementAssets( $donnees['elements'], $avec_scripts );
			}
		}
	}

	/**
	 * Recherche un template par son titre exact.
	 *
	 * Remplace get_page_by_title(), dépréciée depuis WordPress 6.2.
	 * WP_Query compare le titre lui-même, dans une requête préparée.
	 * Mémoïsé : la mise en file des styles et le rendu le cherchent chacun.
	 *
	 * @param string $title Titre exact du template dans Elementor.
	 */
	public static function findIdByTitle( string $title ): ?int {
		static $trouves = [];

		if ( array_key_exists( $title, $trouves ) ) {
			return $trouves[ $title ];
		}

		$query = new WP_Query(
			[
				'title'          => $title,
				'post_type'      => 'elementor_library',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			]
		);

		$trouves[ $title ] = empty( $query->posts ) ? null : (int) $query->posts[0];

		return $trouves[ $title ];
	}

	/**
	 * Vrai sur une page publique servie avec Elementor actif. Faux dans
	 * l'admin, et sur une page « Elementor Canvas », censée rester vierge
	 * alors que ce gabarit appelle bien wp_body_open et wp_footer.
	 */
	public static function isAvailable(): bool {
		return ! is_admin()
			&& did_action( 'elementor/loaded' )
			&& class_exists( '\Elementor\Plugin' )
			&& ! is_page_template( 'elementor_canvas' );
	}
}
