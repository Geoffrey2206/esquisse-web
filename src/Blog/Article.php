<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

/**
 * Un article, lu pour sa carte et pour l'en-tête de sa page.
 *
 * Le contenu est écrit dans Elementor, qui en garde une copie en texte dans
 * post_content à chaque enregistrement : le temps de lecture et l'extrait
 * de repli se comptent sur elle, sans rendre la page.
 */
final class Article {

	/** Vitesse de lecture retenue, en mots par minute. */
	private const MOTS_PAR_MINUTE = 200;

	/** Longueur de l'extrait de repli, en mots. */
	private const MOTS_EXTRAIT = 28;

	/**
	 * @param int           $id       Identifiant.
	 * @param string        $titre    Titre, texte brut.
	 * @param string        $lien     Adresse.
	 * @param string        $chapo    Extrait saisi, vide sinon : le chapô de la page.
	 * @param string        $extrait  Extrait saisi, à défaut le début du texte : la carte.
	 * @param string        $date     Date de publication, en toutes lettres.
	 * @param string        $date_iso Date de publication, pour <time>.
	 * @param int           $lecture  Temps de lecture, en minutes (1 au moins).
	 * @param \WP_Term|null $theme    Thème affiché.
	 * @param int           $image_id Image mise en avant, 0 sans.
	 * @param int           $auteur   Auteur.
	 */
	private function __construct(
		public readonly int $id,
		public readonly string $titre,
		public readonly string $lien,
		public readonly string $chapo,
		public readonly string $extrait,
		public readonly string $date,
		public readonly string $date_iso,
		public readonly int $lecture,
		public readonly ?\WP_Term $theme,
		public readonly int $image_id,
		public readonly int $auteur,
	) {}

	public static function depuis( \WP_Post $post ): self {
		$texte = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) ) );
		$mots  = '' === $texte ? 0 : count( explode( ' ', $texte ) );
		$chapo = has_excerpt( $post ) ? trim( wp_strip_all_tags( $post->post_excerpt ) ) : '';

		return new self(
			$post->ID,
			get_the_title( $post ),
			(string) get_permalink( $post ),
			$chapo,
			'' !== $chapo ? $chapo : wp_trim_words( $texte, self::MOTS_EXTRAIT, '…' ),
			(string) get_the_date( 'j F Y', $post ),
			(string) get_the_date( 'c', $post ),
			max( 1, (int) ceil( $mots / self::MOTS_PAR_MINUTE ) ),
			Themes::de( $post->ID ),
			(int) get_post_thumbnail_id( $post ),
			(int) $post->post_author,
		);
	}

	/**
	 * « 18 novembre 2026 · 7 min de lecture », avec la date en <time>.
	 *
	 * @param string $prefixe Texte avant la date, déjà traduit : « Publié le ».
	 */
	public function meta( string $prefixe = '' ): string {
		return sprintf(
			'%1$s<time datetime="%2$s">%3$s</time> · %4$s',
			'' === $prefixe ? '' : esc_html( $prefixe ) . ' ',
			esc_attr( $this->date_iso ),
			esc_html( $this->date ),
			/* translators: %d: minutes de lecture. */
			esc_html( sprintf( _n( '%d min de lecture', '%d min de lecture', $this->lecture, 'esquisse-web' ), $this->lecture ) )
		);
	}
}
