<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Champs propres à une réalisation, en groupe ACF déclaré dans le code :
 * versionné avec le thème, identique en local et en production, sans
 * synchronisation de base.
 *
 * ACF ne sert qu'à l'édition. Le site lit les valeurs par get_post_meta()
 * (Realisation, Fiche) : ACF désactivé, les champs disparaissent de l'écran
 * d'édition, mais les pages restent affichées avec les valeurs enregistrées.
 *
 * ACF gratuit n'a ni répéteur ni galerie : les éléments répétés (chiffres,
 * constats, étapes, captures) sont des emplacements numérotés, en groupes.
 * Un groupe enregistre chaque sous-champ en méta « {groupe}_{sous-champ} » :
 * esw_etape_2_titre. Un emplacement vide est ignoré à l'affichage.
 */
final class Champs implements Hookable {

	public const NATURE = 'esw_nature';

	public const NATURE_CLIENT = 'client';

	public const NATURE_DEMO = 'demo';

	public const CONTEXTE = 'esw_contexte';

	public const BESOIN = 'esw_besoin';

	public const POINTS_FORTS = 'esw_points_forts';

	public const CADRAGE_X = 'esw_cadrage_x';

	public const CADRAGE_Y = 'esw_cadrage_y';

	public const SECTEUR = 'esw_secteur';

	public const LIEU = 'esw_lieu';

	public const ANNEE = 'esw_annee';

	public const ADRESSE_SITE = 'esw_adresse_site';

	/** Préfixe des groupes « valeur, libellé » : esw_chiffre_1 à _3. */
	public const CHIFFRE = 'esw_chiffre_';

	public const DEPART_TITRE = 'esw_depart_titre';

	/** Préfixe des groupes « titre, texte » : esw_constat_1 à _3. */
	public const CONSTAT = 'esw_constat_';

	/** Préfixe des groupes « titre, texte » : esw_etape_1 à _6. */
	public const ETAPE = 'esw_etape_';

	public const DUREE = 'esw_duree';

	public const SERVICES = 'esw_services';

	/** Préfixe des groupes « image, libellé, légende » : esw_capture_1 à _6. */
	public const CAPTURE = 'esw_capture_';

	public const RESULTAT_TITRE = 'esw_resultat_titre';

	public const RESULTAT_TEXTE = 'esw_resultat_texte';

	public const TEMOIGNAGE_CITATION = 'esw_temoignage_citation';

	public const TEMOIGNAGE_AUTEUR = 'esw_temoignage_auteur';

	public const TEMOIGNAGE_ROLE = 'esw_temoignage_role';

	public const TEMOIGNAGE_SOURCE = 'esw_temoignage_source';

	/** Nombre d'emplacements de chaque série. */
	public const NB_CHIFFRES = 3;

	public const NB_CONSTATS = 3;

	public const NB_ETAPES = 6;

	public const NB_CAPTURES = 6;

	public function register(): void {
		add_action( 'acf/include_fields', [ $this, 'declarer' ] );
	}

	public function declarer(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			[
				'key'                   => 'group_esw_realisation',
				'title'                 => __( 'Détails de la réalisation', 'esquisse-web' ),
				'fields'                => [
					...$this->carte(),
					...$this->entete(),
					...$this->chiffres(),
					...$this->depart(),
					...$this->etapes(),
					...$this->ficheTechnique(),
					...$this->captures(),
					...$this->resultat(),
					...$this->temoignage(),
				],
				'location'              => [
					[
						[
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => TypeRealisation::TYPE,
						],
					],
				],
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
				'show_in_rest'          => 0,
			]
		);

		acf_add_local_field_group(
			[
				'key'                   => 'group_esw_type_realisation',
				'title'                 => __( 'Page Réalisations', 'esquisse-web' ),
				'fields'                => [
					[
						'key'          => 'field_esw_ordre',
						'label'        => __( 'Rang', 'esquisse-web' ),
						'name'         => TypeRealisation::ORDRE,
						'type'         => 'number',
						'instructions' => __( 'Place du groupe sur la page Réalisations et dans le menu (1 en premier). Sans rang, le type passe après les autres, par nom.', 'esquisse-web' ),
						'min'          => 1,
						'max'          => 20,
						'step'         => 1,
					],
				],
				'location'              => [
					[
						[
							'param'    => 'taxonomy',
							'operator' => '==',
							'value'    => TypeRealisation::TAXONOMIE_TYPE,
						],
					],
				],
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
				'show_in_rest'          => 0,
			]
		);
	}

	/**
	 * Ce que montrent la carte de l'accueil et la rangée de la page
	 * Réalisations.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function carte(): array {
		return [
			self::onglet( 'carte', __( 'Carte et liste', 'esquisse-web' ) ),
			[
				'key'           => 'field_esw_nature',
				'name'          => self::NATURE,
				'label'         => __( 'Nature du projet', 'esquisse-web' ),
				'type'          => 'button_group',
				'instructions'  => __( 'Un projet imaginé pour l\'exemple est un projet démo, et le site le dit : badge « Projet démo », « L\'idée » au lieu du « besoin », « Voir la démo ».', 'esquisse-web' ),
				'choices'       => [
					self::NATURE_CLIENT => __( 'Client', 'esquisse-web' ),
					self::NATURE_DEMO   => __( 'Projet démo', 'esquisse-web' ),
				],
				'default_value' => self::NATURE_CLIENT,
				'return_format' => 'value',
			],
			[
				'key'          => 'field_esw_contexte',
				'name'         => self::CONTEXTE,
				'label'        => __( 'Contexte', 'esquisse-web' ),
				'type'         => 'text',
				'instructions' => __( 'Facultatif, après le type de projet : « Refonte », « Création ».', 'esquisse-web' ),
				'maxlength'    => 40,
			],
			[
				'key'          => 'field_esw_besoin',
				'name'         => self::BESOIN,
				'label'        => __( 'Le besoin (ou l\'idée, pour une démo)', 'esquisse-web' ),
				'type'         => 'text',
				'instructions' => __( 'Une ligne : « Une image plus haut de gamme, des prestations lisibles ».', 'esquisse-web' ),
				'maxlength'    => 90,
			],
			[
				'key'          => 'field_esw_points_forts',
				'name'         => self::POINTS_FORTS,
				'label'        => __( 'Points forts', 'esquisse-web' ),
				'type'         => 'textarea',
				'instructions' => __( 'Un par ligne, deux ou trois, courts (30 caractères environ) : affichés en étiquettes.', 'esquisse-web' ),
				'rows'         => 3,
				'new_lines'    => '',
			],
			[
				'key'           => 'field_esw_cadrage_x',
				'name'          => self::CADRAGE_X,
				'label'         => __( 'Cadrage de la photo, horizontal', 'esquisse-web' ),
				'type'          => 'range',
				'instructions'  => __( 'Point de la photo gardé au centre du cercle de l\'accueil : 0 le bord gauche, 100 le droit.', 'esquisse-web' ),
				'min'           => 0,
				'max'           => 100,
				'step'          => 1,
				'default_value' => 50,
				'append'        => '%',
				'wrapper'       => [ 'width' => '50' ],
			],
			[
				'key'           => 'field_esw_cadrage_y',
				'name'          => self::CADRAGE_Y,
				'label'         => __( 'Cadrage de la photo, vertical', 'esquisse-web' ),
				'type'          => 'range',
				'instructions'  => __( '0 le haut, 100 le bas.', 'esquisse-web' ),
				'min'           => 0,
				'max'           => 100,
				'step'          => 1,
				'default_value' => 50,
				'append'        => '%',
				'wrapper'       => [ 'width' => '50' ],
			],
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function entete(): array {
		return [
			self::onglet( 'entete', __( 'En-tête de la page', 'esquisse-web' ) ),
			self::texte( self::SECTEUR, __( 'Secteur', 'esquisse-web' ), __( '« Événementiel ».', 'esquisse-web' ), '33' ),
			self::texte( self::LIEU, __( 'Lieu', 'esquisse-web' ), __( '« Avignon ».', 'esquisse-web' ), '33' ),
			self::texte( self::ANNEE, __( 'Année', 'esquisse-web' ), __( '« 2026 ».', 'esquisse-web' ), '33' ),
			[
				'key'          => 'field_' . self::ADRESSE_SITE,
				'name'         => self::ADRESSE_SITE,
				'label'        => __( 'Adresse du site en ligne', 'esquisse-web' ),
				'type'         => 'url',
				'instructions' => __( 'Bouton « Voir le site en ligne » (ou « la démo ») ; aussi affichée dans la barre du navigateur dessinée au-dessus des captures. Vide : pas de bouton.', 'esquisse-web' ),
			],
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function chiffres(): array {
		$champs = [
			self::onglet( 'chiffres', __( 'Chiffres clés', 'esquisse-web' ) ),
			self::message( 'chiffres', __( 'Trois chiffres sous l\'aperçu : « 12 » / « Pages », « 6 semaines » / « Délai de réalisation ». Un chiffre sans valeur n\'est pas affiché ; aucun chiffre, la bande disparaît.', 'esquisse-web' ) ),
		];

		for ( $i = 1; $i <= self::NB_CHIFFRES; $i++ ) {
			$champs[] = self::groupe(
				self::CHIFFRE . $i,
				/* translators: %d: numéro du chiffre. */
				sprintf( __( 'Chiffre %d', 'esquisse-web' ), $i ),
				[
					self::texte( 'valeur', __( 'Valeur', 'esquisse-web' ), '', '40', self::CHIFFRE . $i ),
					self::texte( 'libelle', __( 'Libellé', 'esquisse-web' ), '', '60', self::CHIFFRE . $i ),
				],
				'33'
			);
		}

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function depart(): array {
		$champs = [
			self::onglet( 'depart', __( 'Point de départ', 'esquisse-web' ) ),
			self::texte( self::DEPART_TITRE, __( 'Titre', 'esquisse-web' ), __( '« Un savoir-faire haut de gamme, un site qui ne suivait pas. » Surtitre : « Le point de départ », ou « L\'idée » pour une démo.', 'esquisse-web' ) ),
		];

		for ( $i = 1; $i <= self::NB_CONSTATS; $i++ ) {
			$champs[] = self::titreTexte(
				self::CONSTAT . $i,
				/* translators: %d: numéro du constat. */
				sprintf( __( 'Constat %d', 'esquisse-web' ), $i )
			);
		}

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function etapes(): array {
		$champs = [
			self::onglet( 'etapes', __( 'Ce que j\'ai fait', 'esquisse-web' ) ),
			self::message( 'etapes', __( 'Jusqu\'à six étapes, affichées en accordéon : le titre seul, le texte au clic. Une étape sans titre n\'est pas affichée.', 'esquisse-web' ) ),
		];

		for ( $i = 1; $i <= self::NB_ETAPES; $i++ ) {
			$champs[] = self::titreTexte(
				self::ETAPE . $i,
				/* translators: %d: numéro de l'étape. */
				sprintf( __( 'Étape %d', 'esquisse-web' ), $i )
			);
		}

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function ficheTechnique(): array {
		return [
			self::onglet( 'fiche', __( 'Fiche technique', 'esquisse-web' ) ),
			self::message( 'fiche', __( 'Le type et les outils viennent des cases « Types de projet » et « Technologies », à droite.', 'esquisse-web' ) ),
			self::texte( self::DUREE, __( 'Durée', 'esquisse-web' ), __( '« 6 semaines ».', 'esquisse-web' ) ),
			[
				'key'          => 'field_' . self::SERVICES,
				'name'         => self::SERVICES,
				'label'        => __( 'Services', 'esquisse-web' ),
				'type'         => 'textarea',
				'instructions' => __( 'Un par ligne : « Maquette », « Développement WordPress », « Prise en main ».', 'esquisse-web' ),
				'rows'         => 4,
				'new_lines'    => '',
			],
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function captures(): array {
		$champs = [
			self::onglet( 'captures', __( 'Captures', 'esquisse-web' ) ),
			self::message( 'captures', __( 'Jusqu\'à six captures d\'écran, dans l\'ordre : la première est la page d\'accueil. Elles forment l\'aperçu en tête de page et la galerie « En images ». Sans capture, la photo du projet est reprise.', 'esquisse-web' ) ),
		];

		for ( $i = 1; $i <= self::NB_CAPTURES; $i++ ) {
			$groupe   = self::CAPTURE . $i;
			$champs[] = self::groupe(
				$groupe,
				/* translators: %d: numéro de la capture. */
				sprintf( __( 'Capture %d', 'esquisse-web' ), $i ),
				[
					[
						'key'           => 'field_' . $groupe . '_image',
						'name'          => 'image',
						'label'         => __( 'Image', 'esquisse-web' ),
						'type'          => 'image',
						'return_format' => 'id',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'mime_types'    => 'jpg, jpeg, png, webp',
						'wrapper'       => [ 'width' => '30' ],
					],
					self::texte( 'libelle', __( 'Libellé', 'esquisse-web' ), __( '« Page d\'accueil ». Décrit aussi l\'image aux lecteurs d\'écran.', 'esquisse-web' ), '30', $groupe ),
					self::texte( 'legende', __( 'Légende', 'esquisse-web' ), __( 'Une phrase sous la galerie.', 'esquisse-web' ), '40', $groupe ),
				]
			);
		}

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function resultat(): array {
		return [
			self::onglet( 'resultat', __( 'Résultat', 'esquisse-web' ) ),
			self::texte( self::RESULTAT_TITRE, __( 'Titre', 'esquisse-web' ), __( '« Un site à la hauteur des événements. » Surtitre : « Ce que ça a changé », ou « Ce que la démo montre ».', 'esquisse-web' ) ),
			[
				'key'       => 'field_' . self::RESULTAT_TEXTE,
				'name'      => self::RESULTAT_TEXTE,
				'label'     => __( 'Texte', 'esquisse-web' ),
				'type'      => 'textarea',
				'rows'      => 4,
				'new_lines' => '',
			],
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function temoignage(): array {
		return [
			self::onglet( 'temoignage', __( 'Témoignage', 'esquisse-web' ) ),
			self::message( 'temoignage', __( 'Uniquement un avis réel du client (repris de Google par exemple), jamais un texte écrit à sa place. Sans citation, les points forts sont affichés à la place, sous « En bref ».', 'esquisse-web' ) ),
			[
				'key'       => 'field_' . self::TEMOIGNAGE_CITATION,
				'name'      => self::TEMOIGNAGE_CITATION,
				'label'     => __( 'Citation', 'esquisse-web' ),
				'type'      => 'textarea',
				'rows'      => 3,
				'new_lines' => '',
			],
			self::texte( self::TEMOIGNAGE_AUTEUR, __( 'Auteur', 'esquisse-web' ), __( '« Prénom N. »', 'esquisse-web' ), '33' ),
			self::texte( self::TEMOIGNAGE_ROLE, __( 'Rôle', 'esquisse-web' ), __( '« Fondatrice, Vision d\'un Jour »', 'esquisse-web' ), '33' ),
			self::texte( self::TEMOIGNAGE_SOURCE, __( 'Source', 'esquisse-web' ), __( '« Avis Google »', 'esquisse-web' ), '33' ),
		];
	}

	/**
	 * Un onglet : ACF range les champs qui le suivent dessous.
	 *
	 * @param string $id    Suffixe de la clé.
	 * @param string $label Libellé.
	 *
	 * @return array<string, mixed>
	 */
	private static function onglet( string $id, string $label ): array {
		return [
			'key'       => 'field_esw_onglet_' . $id,
			'label'     => $label,
			'type'      => 'tab',
			'placement' => 'top',
		];
	}

	/**
	 * Un texte d'aide sans saisie.
	 *
	 * @param string $id    Suffixe de la clé.
	 * @param string $texte Aide.
	 *
	 * @return array<string, mixed>
	 */
	private static function message( string $id, string $texte ): array {
		return [
			'key'     => 'field_esw_message_' . $id,
			'label'   => '',
			'type'    => 'message',
			'message' => $texte,
		];
	}

	/**
	 * Un champ texte d'une ligne.
	 *
	 * @param string $name         Nom (méta, ou sous-champ d'un groupe).
	 * @param string $label        Libellé.
	 * @param string $instructions Aide.
	 * @param string $largeur      Largeur en %, vide pour toute la ligne.
	 * @param string $groupe_parent Groupe parent, pour une clé unique.
	 *
	 * @return array<string, mixed>
	 */
	private static function texte( string $name, string $label, string $instructions = '', string $largeur = '', string $groupe_parent = '' ): array {
		$champ = [
			'key'          => 'field_' . ( '' === $groupe_parent ? '' : $groupe_parent . '_' ) . $name,
			'name'         => $name,
			'label'        => $label,
			'type'         => 'text',
			'instructions' => $instructions,
		];

		if ( '' !== $largeur ) {
			$champ['wrapper'] = [ 'width' => $largeur ];
		}

		return $champ;
	}

	/**
	 * Un groupe « titre, texte » : constat ou étape.
	 *
	 * @param string $name  Nom du groupe.
	 * @param string $label Libellé.
	 *
	 * @return array<string, mixed>
	 */
	private static function titreTexte( string $name, string $label ): array {
		return self::groupe(
			$name,
			$label,
			[
				self::texte( 'titre', __( 'Titre', 'esquisse-web' ), '', '', $name ),
				[
					'key'       => 'field_' . $name . '_texte',
					'name'      => 'texte',
					'label'     => __( 'Texte', 'esquisse-web' ),
					'type'      => 'textarea',
					'rows'      => 2,
					'new_lines' => '',
				],
			]
		);
	}

	/**
	 * Un groupe ACF : ses sous-champs sont enregistrés en « {name}_{sous-champ} ».
	 *
	 * @param string                           $name       Nom du groupe.
	 * @param string                           $label      Libellé.
	 * @param array<int, array<string, mixed>> $sous_champs Sous-champs.
	 * @param string                           $largeur    Largeur en %.
	 *
	 * @return array<string, mixed>
	 */
	private static function groupe( string $name, string $label, array $sous_champs, string $largeur = '' ): array {
		$groupe = [
			'key'        => 'field_' . $name,
			'name'       => $name,
			'label'      => $label,
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => $sous_champs,
		];

		if ( '' !== $largeur ) {
			$groupe['wrapper'] = [ 'width' => $largeur ];
		}

		return $groupe;
	}
}
