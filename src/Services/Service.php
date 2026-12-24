<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

/**
 * Un service tel que l'affichent les widgets et le gabarit : lu une fois
 * depuis le contenu et ses métadonnées, sans dépendre d'ACF.
 */
final class Service {

	/**
	 * @param int                                                                        $id           Identifiant du contenu.
	 * @param string                                                                     $nom          Titre.
	 * @param string                                                                     $slug         Identifiant d'adresse, aussi ancre de la page Services.
	 * @param string                                                                     $lien         Adresse de la page du service.
	 * @param string                                                                     $resume       Extrait saisi : texte de la carte de l'accueil.
	 * @param string                                                                     $accroche     Présentation, page Services et en-tête.
	 * @param string                                                                     $lien_texte   Bouton de la page Services vers la page du service.
	 * @param string                                                                     $appel        Texte de l'appel, vide pour celui du template.
	 * @param string                                                                     $mot_cle      « Être trouvé ».
	 * @param string                                                                     $mention      Durée ou formule de la carte : « 1 à 4 semaines ».
	 * @param int                                                                        $image_id     Image mise en avant, 0 sans photo.
	 * @param int                                                                        $image_mobile Photo de la carte sous 768 px, 0 sans.
	 * @param float                                                                      $mobile_x     Point de la photo visible sur mobile, en %.
	 * @param float                                                                      $mobile_y     Idem, vertical.
	 * @param float                                                                      $mobile_zoom  Taille de la photo rapportée au cercle.
	 * @param array<int, array{nom: string, texte: string, delai: string, prix: string}> $formules  Formules nommées.
	 * @param string                                                                     $formules_titre Titre de la section, fin à souligner entre astérisques.
	 * @param string                                                                     $prix         Ligne de prix de la page Services.
	 * @param string[]                                                                   $remarques    Une ligne chacune.
	 * @param string                                                                     $inclus_titre « Inclus ».
	 * @param string[]                                                                   $inclus       Ce qui est inclus.
	 * @param array<int, array{question: string, reponse: string}>                       $questions    Questions propres au service.
	 * @param int                                                                        $type_projet  Type de projet lié, 0 sans.
	 */
	private function __construct(
		public readonly int $id,
		public readonly string $nom,
		public readonly string $slug,
		public readonly string $lien,
		public readonly string $resume,
		public readonly string $accroche,
		public readonly string $lien_texte,
		public readonly string $appel,
		public readonly string $mot_cle,
		public readonly string $mention,
		public readonly int $image_id,
		public readonly int $image_mobile,
		public readonly float $mobile_x,
		public readonly float $mobile_y,
		public readonly float $mobile_zoom,
		public readonly array $formules,
		public readonly string $formules_titre,
		public readonly string $prix,
		public readonly array $remarques,
		public readonly string $inclus_titre,
		public readonly array $inclus,
		public readonly array $questions,
		public readonly int $type_projet,
	) {}

	public static function depuis( \WP_Post $post ): self {
		$id = $post->ID;

		$formules = [];

		for ( $i = 1; $i <= Champs::NB_FORMULES; $i++ ) {
			$formule = [
				'nom'   => self::meta( $id, Champs::FORMULE . $i . '_nom' ),
				'texte' => self::meta( $id, Champs::FORMULE . $i . '_texte' ),
				'delai' => self::meta( $id, Champs::FORMULE . $i . '_delai' ),
				'prix'  => self::meta( $id, Champs::FORMULE . $i . '_prix' ),
			];

			if ( '' !== $formule['nom'] ) {
				$formules[] = $formule;
			}
		}

		$questions = [];

		for ( $i = 1; $i <= Champs::NB_QUESTIONS; $i++ ) {
			$question = [
				'question' => self::meta( $id, Champs::QUESTION . $i . '_question' ),
				'reponse'  => self::meta( $id, Champs::QUESTION . $i . '_reponse' ),
			];

			if ( '' !== $question['question'] && '' !== $question['reponse'] ) {
				$questions[] = $question;
			}
		}

		$formules_titre = self::meta( $id, Champs::FORMULES_TITRE );
		$inclus_titre   = self::meta( $id, Champs::INCLUS_TITRE );
		$zoom           = get_post_meta( $id, Champs::MOBILE_ZOOM, true );

		return new self(
			$id,
			// Sans « Protégé : » ni « Privé : » : le titre seul, typographié.
			wptexturize( $post->post_title ),
			$post->post_name,
			(string) get_permalink( $post ),
			// L'extrait saisi seulement : un extrait tiré du texte libre
			// serait trop long pour la carte.
			trim( wp_strip_all_tags( $post->post_excerpt ) ),
			self::meta( $id, Champs::ACCROCHE ),
			self::meta( $id, Champs::LIEN_TEXTE ),
			self::meta( $id, Champs::APPEL ),
			self::meta( $id, Champs::MOT_CLE ),
			self::meta( $id, Champs::MENTION ),
			(int) get_post_thumbnail_id( $post ),
			(int) get_post_meta( $id, Champs::PHOTO_MOBILE, true ),
			self::pourcentage( get_post_meta( $id, Champs::MOBILE_X, true ) ),
			self::pourcentage( get_post_meta( $id, Champs::MOBILE_Y, true ) ),
			is_numeric( $zoom ) && (float) $zoom > 0 ? min( 3.0, (float) $zoom ) : Champs::ZOOM_DEFAUT,
			$formules,
			'' === $formules_titre ? __( 'Selon votre besoin, *pas plus.*', 'esquisse-web' ) : $formules_titre,
			self::meta( $id, Champs::PRIX ),
			self::lignes( get_post_meta( $id, Champs::REMARQUES, true ) ),
			'' === $inclus_titre ? __( 'Inclus', 'esquisse-web' ) : $inclus_titre,
			self::lignes( get_post_meta( $id, Champs::INCLUS, true ) ),
			$questions,
			(int) get_post_meta( $id, Champs::TYPE_PROJET, true ),
		);
	}

	/**
	 * Une méta texte, rognée.
	 *
	 * @param int    $id  Contenu.
	 * @param string $cle Méta.
	 */
	private static function meta( int $id, string $cle ): string {
		return trim( (string) get_post_meta( $id, $cle, true ) );
	}

	/**
	 * Les lignes non vides d'un texte saisi « une par ligne ».
	 *
	 * @param mixed $valeur Métadonnée brute.
	 *
	 * @return string[]
	 */
	private static function lignes( mixed $valeur ): array {
		$lignes = preg_split( '/\R/', (string) $valeur );

		return array_values( array_filter( array_map( 'trim', false === $lignes ? [] : $lignes ), 'strlen' ) );
	}

	/**
	 * Une valeur de cadrage bornée à 0–100, 50 (le centre) si rien n'est saisi.
	 *
	 * @param mixed $valeur Métadonnée brute.
	 */
	private static function pourcentage( mixed $valeur ): float {
		return is_numeric( $valeur ) ? max( 0.0, min( 100.0, (float) $valeur ) ) : 50.0;
	}
}
