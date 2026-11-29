<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

/**
 * Une réalisation telle que l'affichent les gabarits : lue une fois depuis
 * le contenu, ses taxonomies et ses métadonnées, sans dépendre d'ACF.
 */
final class Realisation {

	/**
	 * @param int      $id           Identifiant du contenu.
	 * @param string   $nom          Titre.
	 * @param string   $resume       Extrait saisi.
	 * @param string   $lien         Adresse de la page projet.
	 * @param int      $image_id     Image mise en avant, 0 sans photo.
	 * @param string   $badge        Type de projet et contexte : « Site vitrine · Refonte ».
	 * @param string[] $points_forts Étiquettes, dans l'ordre de saisie.
	 * @param string[] $technologies Noms des technologies.
	 * @param int      $cadrage_x    Point de la photo gardé au centre, en %.
	 * @param int      $cadrage_y    Idem, vertical.
	 */
	private function __construct(
		public readonly int $id,
		public readonly string $nom,
		public readonly string $resume,
		public readonly string $lien,
		public readonly int $image_id,
		public readonly string $badge,
		public readonly array $points_forts,
		public readonly array $technologies,
		public readonly int $cadrage_x,
		public readonly int $cadrage_y,
	) {}

	public static function depuis( \WP_Post $post ): self {
		$types    = self::termes( $post->ID, TypeRealisation::TAXONOMIE_TYPE );
		$contexte = trim( (string) get_post_meta( $post->ID, Champs::CONTEXTE, true ) );

		// Une ligne par point fort ; les lignes vides sont des retours en trop.
		$points = preg_split( '/\R/', (string) get_post_meta( $post->ID, Champs::POINTS_FORTS, true ) );
		$points = array_values( array_filter( array_map( 'trim', false === $points ? [] : $points ), 'strlen' ) );

		return new self(
			$post->ID,
			get_the_title( $post ),
			// L'extrait saisi seulement : un extrait tiré du contenu de la
			// page projet serait trop long pour la carte.
			trim( wp_strip_all_tags( $post->post_excerpt ) ),
			(string) get_permalink( $post ),
			(int) get_post_thumbnail_id( $post ),
			implode( ' · ', array_filter( [ $types[0] ?? '', $contexte ], 'strlen' ) ),
			$points,
			self::termes( $post->ID, TypeRealisation::TAXONOMIE_TECHNO ),
			self::pourcentage( get_post_meta( $post->ID, Champs::CADRAGE_X, true ) ),
			self::pourcentage( get_post_meta( $post->ID, Champs::CADRAGE_Y, true ) ),
		);
	}

	/** Les technologies en une phrase : « WordPress », « WordPress et WooCommerce », « A, B et C ». */
	public function technologiesEnPhrase(): string {
		$noms    = $this->technologies;
		$dernier = array_pop( $noms );

		if ( null === $dernier ) {
			return '';
		}

		return [] === $noms
			? $dernier
			/* translators: 1: technologies séparées par des virgules, 2: la dernière. */
			: sprintf( __( '%1$s et %2$s', 'esquisse-web' ), implode( ', ', $noms ), $dernier );
	}

	/**
	 * Noms des termes, dans l'ordre de la taxonomie. get_the_terms() lit le
	 * cache, déjà rempli par la requête de la liste.
	 *
	 * @param int    $id        Identifiant du contenu.
	 * @param string $taxonomie Taxonomie.
	 *
	 * @return string[]
	 */
	private static function termes( int $id, string $taxonomie ): array {
		$termes = get_the_terms( $id, $taxonomie );

		return is_array( $termes ) ? array_map( static fn( \WP_Term $t ): string => $t->name, $termes ) : [];
	}

	/**
	 * Une valeur de cadrage bornée à 0–100, 50 (le centre) si rien n'est saisi.
	 *
	 * @param mixed $valeur Métadonnée brute.
	 */
	private static function pourcentage( mixed $valeur ): int {
		return is_numeric( $valeur ) ? max( 0, min( 100, (int) $valeur ) ) : 50;
	}
}
