<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Chargement des images d'un gabarit du thème face à l'optimiseur d'images
 * d'Elementor (Elementor > Réglages > Performance).
 *
 * L'optimiseur coupe la logique de WordPress et pose lui-même loading et
 * fetchpriority : sur le haut de page, mis en tampon jusqu'au premier
 * the_content, puis sur les images du contenu, par le filtre
 * wp_content_img_tag. Il double tout attribut déjà posé (deux
 * fetchpriority="high", deux loading="lazy"), et une image rendue par le
 * thème hors de ces deux voies lui échappe.
 *
 * Un gabarit du blog commence donc par vider le tampon (vider()) : ses
 * images ne passent plus qu'une fois, là où le thème le décide. La photo de
 * tête passe par le filtre (rendre()) : l'optimiseur la voit la première,
 * lui donne la priorité et n'en donne plus ensuite (le corps d'un article
 * vient après). Les autres sont différées par le thème, sans lui.
 *
 * S'appuie sur le module image-loading-optimization d'Elementor (testé en
 * 4.4.2) : à chaque mise à jour, compter les fetchpriority="high" de la page
 * Blog et d'un article (un seul, sur la photo de tête).
 */
final class ImagePrioritaire {

	private function __construct() {}

	/**
	 * Vide le tampon du haut de page, comme le fait l'optimiseur au premier
	 * the_content. Sans effet s'il est déjà vidé, ou sans Elementor.
	 */
	public static function vider(): void {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->modules_manager ) ) {
			return;
		}

		$module = \Elementor\Plugin::$instance->modules_manager->get_modules( 'image-loading-optimization' );

		if ( is_object( $module ) && method_exists( $module, 'flush_header_buffer' ) ) {
			$module->flush_header_buffer( '' );
		}
	}

	/**
	 * La photo de tête, à charger en priorité.
	 *
	 * @param int                  $id        Pièce jointe.
	 * @param string               $taille    Taille d'image.
	 * @param array<string, mixed> $attributs Attributs (classe, sizes…), sans loading ni fetchpriority.
	 */
	public static function rendre( int $id, string $taille, array $attributs ): string {
		self::vider();

		$image = wp_get_attachment_image( $id, $taille, false, [ 'loading' => 'eager' ] + $attributs );

		if ( '' === $image ) {
			return '';
		}

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- filtre du cœur.
		return (string) apply_filters( 'wp_content_img_tag', $image, 'esw_image_prioritaire', $id );
	}
}
