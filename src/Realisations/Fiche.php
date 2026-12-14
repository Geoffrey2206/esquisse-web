<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

/**
 * Le détail d'une réalisation, que seule sa page projet affiche : lu à part
 * de Realisation, que la liste et l'accueil chargent pour chaque projet.
 *
 * Les séries (chiffres, constats, étapes, captures) sont des emplacements
 * numérotés (Champs) : ceux qui sont vides sont écartés ici, les gabarits
 * ne reçoivent que ce qui s'affiche.
 */
final class Fiche {

	/**
	 * @param string                                                                     $secteur          Secteur d'activité.
	 * @param string                                                                     $lieu             Ville ou mention « fictive ».
	 * @param string                                                                     $annee            Année.
	 * @param string                                                                     $adresse_site     Adresse du site en ligne.
	 * @param array<int, array{valeur: string, libelle: string}>                         $chiffres         Chiffres clés.
	 * @param string                                                                     $depart_titre     Titre du point de départ.
	 * @param array<int, array{titre: string, texte: string}>                            $constats         Constats du point de départ.
	 * @param string                                                                     $etapes_titre     Titre de la démarche.
	 * @param array<int, array{titre: string, texte: string}>                            $etapes           Ce qui a été fait.
	 * @param string                                                                     $duree            Durée.
	 * @param string[]                                                                   $services         Services rendus.
	 * @param array<int, array{image: int, libelle: string, legende: string}>            $captures    Captures d'écran.
	 * @param array<int, array{vue: string, avant: int, apres: int}>                     $avant_apres      Paires de captures complètes, ordinateur puis téléphone.
	 * @param array{avant: string, apres: string}                                        $avant_apres_legendes Légendes de l'avant / après.
	 * @param string                                                                     $resultat_titre   Titre du résultat.
	 * @param string                                                                     $resultat_texte   Texte du résultat.
	 * @param array{citation: string, auteur: string, role: string, source: string}|null $temoignage Avis réel du client.
	 * @param array<int, array{question: string, reponse: string}>                       $questions        Questions fréquentes du projet.
	 */
	private function __construct(
		public readonly string $secteur,
		public readonly string $lieu,
		public readonly string $annee,
		public readonly string $adresse_site,
		public readonly array $chiffres,
		public readonly string $depart_titre,
		public readonly array $constats,
		public readonly string $etapes_titre,
		public readonly array $etapes,
		public readonly string $duree,
		public readonly array $services,
		public readonly array $captures,
		public readonly array $avant_apres,
		public readonly array $avant_apres_legendes,
		public readonly string $resultat_titre,
		public readonly string $resultat_texte,
		public readonly ?array $temoignage,
		public readonly array $questions,
	) {}

	/**
	 * Le détail d'un projet, lu une fois par requête : la page, ses assets
	 * et son balisage le demandent chacun.
	 *
	 * @param int $id Identifiant du projet.
	 */
	public static function depuis( int $id ): self {
		static $lues = [];

		$lues[ $id ] ??= self::lire( $id );

		return $lues[ $id ];
	}

	private static function lire( int $id ): self {
		$citation = self::texte( $id, Champs::TEMOIGNAGE_CITATION );

		return new self(
			self::texte( $id, Champs::SECTEUR ),
			self::texte( $id, Champs::LIEU ),
			self::texte( $id, Champs::ANNEE ),
			esc_url_raw( self::texte( $id, Champs::ADRESSE_SITE ) ),
			self::serie( $id, Champs::CHIFFRE, Champs::NB_CHIFFRES, [ 'valeur', 'libelle' ], 'valeur' ),
			self::texte( $id, Champs::DEPART_TITRE ),
			self::serie( $id, Champs::CONSTAT, Champs::NB_CONSTATS, [ 'titre', 'texte' ], 'titre' ),
			self::texte( $id, Champs::ETAPES_TITRE ),
			self::serie( $id, Champs::ETAPE, Champs::NB_ETAPES, [ 'titre', 'texte' ], 'titre' ),
			self::texte( $id, Champs::DUREE ),
			self::lignes( $id, Champs::SERVICES ),
			self::captures( $id ),
			self::avantApres( $id ),
			[
				'avant' => self::texte( $id, Champs::AVANT_LEGENDE ),
				'apres' => self::texte( $id, Champs::APRES_LEGENDE ),
			],
			self::texte( $id, Champs::RESULTAT_TITRE ),
			self::texte( $id, Champs::RESULTAT_TEXTE ),
			'' === $citation ? null : [
				'citation' => $citation,
				'auteur'   => self::texte( $id, Champs::TEMOIGNAGE_AUTEUR ),
				'role'     => self::texte( $id, Champs::TEMOIGNAGE_ROLE ),
				'source'   => self::texte( $id, Champs::TEMOIGNAGE_SOURCE ),
			],
			// Une question sans sa réponse, ou l'inverse, n'est ni affichée ni balisée.
			array_values(
				array_filter(
					self::serie( $id, Champs::QUESTION, Champs::NB_QUESTIONS, [ 'question', 'reponse' ], 'reponse' ),
					static fn( array $item ): bool => '' !== $item['question']
				)
			),
		);
	}

	/**
	 * L'adresse sans protocole ni barre finale, pour la barre du navigateur
	 * dessinée : « visiondunjour.fr ».
	 */
	public function adresseCourte(): string {
		return untrailingslashit( (string) preg_replace( '#^https?://(www\.)?#i', '', $this->adresse_site ) );
	}

	/**
	 * Une méta texte, sans espaces autour.
	 *
	 * @param int    $id  Identifiant du contenu.
	 * @param string $cle Clé de la méta.
	 */
	private static function texte( int $id, string $cle ): string {
		return trim( (string) get_post_meta( $id, $cle, true ) );
	}

	/**
	 * Une méta à un élément par ligne.
	 *
	 * @param int    $id  Identifiant du contenu.
	 * @param string $cle Clé de la méta.
	 *
	 * @return string[]
	 */
	private static function lignes( int $id, string $cle ): array {
		$lignes = preg_split( '/\R/', self::texte( $id, $cle ) );

		return array_values( array_filter( array_map( 'trim', false === $lignes ? [] : $lignes ), 'strlen' ) );
	}

	/**
	 * Les emplacements remplis d'une série de groupes ACF.
	 *
	 * @param int      $id      Identifiant du contenu.
	 * @param string   $prefixe Préfixe des groupes : esw_etape_.
	 * @param int      $nombre  Nombre d'emplacements.
	 * @param string[] $champs  Sous-champs à lire.
	 * @param string   $requis  Sous-champ sans lequel l'emplacement est ignoré.
	 *
	 * @return array<int, array<string, string>>
	 */
	private static function serie( int $id, string $prefixe, int $nombre, array $champs, string $requis ): array {
		$serie = [];

		for ( $i = 1; $i <= $nombre; $i++ ) {
			$element = [];

			foreach ( $champs as $champ ) {
				$element[ $champ ] = self::texte( $id, $prefixe . $i . '_' . $champ );
			}

			if ( '' !== $element[ $requis ] ) {
				$serie[] = $element;
			}
		}

		return $serie;
	}

	/**
	 * Les captures qui ont une image ; à défaut, la photo du projet.
	 *
	 * @param int $id Identifiant du contenu.
	 *
	 * @return array<int, array{image: int, libelle: string, legende: string}>
	 */
	private static function captures( int $id ): array {
		$captures = [];

		for ( $i = 1; $i <= Champs::NB_CAPTURES; $i++ ) {
			$image = (int) get_post_meta( $id, Champs::CAPTURE . $i . '_image', true );

			if ( $image > 0 && wp_attachment_is_image( $image ) ) {
				$captures[] = [
					'image'   => $image,
					'libelle' => self::texte( $id, Champs::CAPTURE . $i . '_libelle' ),
					'legende' => self::texte( $id, Champs::CAPTURE . $i . '_legende' ),
				];
			}
		}

		$photo = (int) get_post_thumbnail_id( $id );

		if ( [] === $captures && $photo > 0 ) {
			$captures[] = [
				'image'   => $photo,
				'libelle' => __( 'Page d\'accueil', 'esquisse-web' ),
				'legende' => '',
			];
		}

		return $captures;
	}

	/**
	 * Les paires avant / après dont les deux captures sont des images :
	 * une paire à moitié remplie ne montrerait rien à comparer.
	 *
	 * @param int $id Identifiant du contenu.
	 *
	 * @return array<int, array{vue: string, avant: int, apres: int}>
	 */
	private static function avantApres( int $id ): array {
		$paires = [];

		foreach (
			[
				'ordinateur' => [ Champs::AVANT_ORDINATEUR, Champs::APRES_ORDINATEUR ],
				'telephone'  => [ Champs::AVANT_TELEPHONE, Champs::APRES_TELEPHONE ],
			] as $vue => [ $cle_avant, $cle_apres ]
		) {
			$avant = (int) get_post_meta( $id, $cle_avant, true );
			$apres = (int) get_post_meta( $id, $cle_apres, true );

			if ( $avant > 0 && $apres > 0 && wp_attachment_is_image( $avant ) && wp_attachment_is_image( $apres ) ) {
				$paires[] = [
					'vue'   => $vue,
					'avant' => $avant,
					'apres' => $apres,
				];
			}
		}

		return $paires;
	}
}
