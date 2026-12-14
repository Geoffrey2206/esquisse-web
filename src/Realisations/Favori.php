<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Le favori de chaque type de projet : la première diapositive de son
 * groupe sur la page Réalisations.
 *
 * Choisi dans la liste du tableau de bord : une colonne « Favori » porte,
 * sur chaque ligne, une étoile à bascule, enregistrée dès le clic. Le
 * favori est une méta du type (META = identifiant du projet), pas du
 * projet : un type n'en a qu'un par construction, et le donner à un
 * projet le retire à celui qui l'avait.
 *
 * Le groupe d'un projet est son type (TypeRealisation::typeDe()). Un
 * favori qui a changé de type ou n'est plus publié est ignoré par de().
 */
final class Favori implements Hookable {

	public const META = 'esw_favori';

	private const COLONNE = 'esw_favori';

	private const ACTION = 'esw_favori';

	private const ECRAN = 'edit-' . TypeRealisation::TYPE;

	public function register(): void {
		add_filter( 'manage_' . TypeRealisation::TYPE . '_posts_columns', [ $this, 'ajouterColonne' ] );
		add_action( 'manage_' . TypeRealisation::TYPE . '_posts_custom_column', [ $this, 'rendreColonne' ], 10, 2 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'enregistrer' ] );
	}

	/**
	 * Le favori publié, sans mot de passe, d'un type ; 0 sans.
	 *
	 * @param \WP_Term $type Type de projet.
	 */
	public static function de( \WP_Term $type ): int {
		$id     = self::brut( $type->term_id );
		$groupe = $id > 0 && 'publish' === get_post_status( $id ) && '' === get_post_field( 'post_password', $id ) ? TypeRealisation::typeDe( $id ) : null;

		return null !== $groupe && $groupe->term_id === $type->term_id ? $id : 0;
	}

	/**
	 * La colonne après le titre.
	 *
	 * @param array<string, string> $colonnes Colonnes de la liste.
	 *
	 * @return array<string, string>
	 */
	public function ajouterColonne( array $colonnes ): array {
		$resultat = [];

		foreach ( $colonnes as $cle => $libelle ) {
			$resultat[ $cle ] = $libelle;

			if ( 'title' === $cle ) {
				$resultat[ self::COLONNE ] = __( 'Favori', 'esquisse-web' );
			}
		}

		return $resultat;
	}

	/**
	 * L'étoile de la ligne. Sans droit de modifier le projet et son type,
	 * l'état est seulement affiché.
	 *
	 * @param string $colonne Colonne rendue.
	 * @param int    $id      Projet de la ligne.
	 */
	public function rendreColonne( string $colonne, int $id ): void {
		if ( self::COLONNE !== $colonne ) {
			return;
		}

		$type = TypeRealisation::typeDe( $id );

		if ( null === $type ) {
			printf( '<span aria-hidden="true">—</span><span class="screen-reader-text">%s</span>', esc_html__( 'Sans type de projet', 'esquisse-web' ) );
			return;
		}

		$favori = self::brut( $type->term_id ) === $id;

		if ( ! self::peutChoisir( $id, $type ) ) {
			echo esc_html( $favori ? __( 'Favori', 'esquisse-web' ) : '—' );
			return;
		}

		printf(
			'<button type="button" class="button-link esw-favori" data-esw-projet="%1$d" data-esw-type="%2$d" aria-pressed="%3$s"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><span class="screen-reader-text">%4$s</span></button>',
			(int) $id,
			(int) $type->term_id,
			$favori ? 'true' : 'false',
			/* translators: 1: nom du projet, 2: type de projet. */
			esc_html( sprintf( __( '« %1$s » favori des projets « %2$s »', 'esquisse-web' ), get_the_title( $id ), $type->name ) )
		);
	}

	public function enqueue( string $page ): void {
		$ecran = get_current_screen();

		if ( 'edit.php' !== $page || null === $ecran || self::ECRAN !== $ecran->id ) {
			return;
		}

		$chemin  = 'assets/js/admin/favori.js';
		$fichier = get_stylesheet_directory() . '/' . $chemin;

		wp_enqueue_script(
			'esw-favori',
			get_stylesheet_directory_uri() . '/' . $chemin,
			[ 'wp-a11y' ],
			(string) filemtime( $fichier ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_add_inline_script(
			'esw-favori',
			'window.eswFavori = ' . wp_json_encode(
				[
					'url'        => admin_url( 'admin-ajax.php' ),
					'action'     => self::ACTION,
					'nonce'      => wp_create_nonce( self::ACTION ),
					'enregistre' => __( 'Favori enregistré.', 'esquisse-web' ),
					'retire'     => __( 'Favori retiré.', 'esquisse-web' ),
					'erreur'     => __( 'Le favori n\'a pas pu être enregistré. Rechargez la page et réessayez.', 'esquisse-web' ),
				]
			) . ';',
			'before'
		);

		// Étoile vide en gris de l'interface, pleine en orange foncé de la
		// charte (l'orange clair n'a pas 3:1 sur blanc).
		wp_add_inline_style(
			'list-tables',
			'.column-' . self::COLONNE . '{width:5em}'
			. '.esw-favori{color:#646970}'
			// --esw-color-orange-texte, absent de l'admin.
			. '.esw-favori[aria-pressed="true"]{color:#a9572a}'
			. '.esw-favori[aria-pressed="false"] .dashicons-star-filled:before{content:"\f154"}'
		);
	}

	/**
	 * Fait d'un projet le favori de son type (favori = 1), ou le lui retire
	 * (favori = 0), et renvoie le favori de chaque type : la liste met ses
	 * autres lignes à jour sans rechargement.
	 */
	public function enregistrer(): void {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( null, 403 );
		}

		$id   = isset( $_POST['projet'] ) ? absint( wp_unslash( $_POST['projet'] ) ) : 0;
		$type = $id && TypeRealisation::TYPE === get_post_type( $id ) ? TypeRealisation::typeDe( $id ) : null;

		if ( null === $type || ! self::peutChoisir( $id, $type ) ) {
			wp_send_json_error( null, 403 );
		}

		check_ajax_referer( self::ACTION, 'nonce' );

		$favori = isset( $_POST['favori'] ) && '1' === sanitize_key( wp_unslash( $_POST['favori'] ) );

		if ( $favori ) {
			update_term_meta( $type->term_id, self::META, $id );
		} elseif ( self::brut( $type->term_id ) === $id ) {
			delete_term_meta( $type->term_id, self::META );
		}

		$favoris = [];

		foreach ( TypeRealisation::types() as $terme ) {
			$favoris[ $terme->term_id ] = self::brut( $terme->term_id );
		}

		wp_send_json_success( $favoris );
	}

	/**
	 * Le favori enregistré d'un type, quel que soit son état.
	 *
	 * @param int $type Identifiant du type.
	 */
	private static function brut( int $type ): int {
		return (int) get_term_meta( $type, self::META, true );
	}

	/**
	 * Choisir le favori modifie le projet et son type : les deux droits.
	 *
	 * @param int      $id   Projet.
	 * @param \WP_Term $type Son type.
	 */
	private static function peutChoisir( int $id, \WP_Term $type ): bool {
		return current_user_can( 'edit_post', $id ) && current_user_can( 'edit_term', $type->term_id );
	}
}
