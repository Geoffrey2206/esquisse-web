<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Netteté des photos rognées (object-fit: cover), surtout dans un cercle.
 *
 * WordPress met « auto » devant le sizes des images différées : le
 * navigateur choisit alors le fichier d'après la largeur de la boîte. Or
 * une photo paysage qui remplit un cercle est rendue plus large que lui :
 * un fichier de 300 × 147 px se retrouvait étiré à 290 px de haut. Le thème
 * annonce lui-même la largeur de ses images, « auto » est donc retiré.
 */
final class PhotoRognee implements Hookable {

	public function register(): void {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- filtre du cœur.
		add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
	}

	/**
	 * Largeur rendue d'une photo qui remplit un carré ou un cercle, pour un
	 * côté de 1 : son rapport largeur / hauteur en paysage, 1 en portrait.
	 *
	 * @param int $id Pièce jointe.
	 */
	public static function coefficient( int $id ): float {
		$meta = (array) wp_get_attachment_metadata( $id );

		return empty( $meta['width'] ) || empty( $meta['height'] )
			? 1.0
			: max( 1.0, $meta['width'] / $meta['height'] );
	}
}
