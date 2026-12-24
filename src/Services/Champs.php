<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Services;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Realisations\TypeRealisation;
use EsquisseWeb\Theme\Support\ChampsAcf;

/**
 * Champs propres à un service, en groupe ACF déclaré dans le code, comme
 * ceux des réalisations (même principe : ACF pour l'édition, lecture par
 * get_post_meta() dans Service).
 *
 * ACF gratuit n'a pas de répéteur : formules et questions sont des
 * emplacements numérotés, en groupes (esw_service_formule_2_nom). Un
 * emplacement vide est ignoré à l'affichage.
 *
 * Toutes les clés sont préfixées esw_service_ : les clés ACF dérivent des
 * noms, et doivent rester distinctes de celles des réalisations.
 */
final class Champs implements Hookable {

	use ChampsAcf;

	public const MOT_CLE = 'esw_service_mot_cle';

	public const MENTION = 'esw_service_mention';

	public const PHOTO_MOBILE = 'esw_service_photo_mobile';

	public const MOBILE_X = 'esw_service_mobile_x';

	public const MOBILE_Y = 'esw_service_mobile_y';

	public const MOBILE_ZOOM = 'esw_service_mobile_zoom';

	public const ACCROCHE = 'esw_service_accroche';

	public const LIEN_TEXTE = 'esw_service_lien_texte';

	public const APPEL = 'esw_service_appel';

	/** Préfixe des groupes « nom, texte, délai, prix » : esw_service_formule_1 à _4. */
	public const FORMULE = 'esw_service_formule_';

	public const FORMULES_TITRE = 'esw_service_formules_titre';

	public const PRIX = 'esw_service_prix';

	public const REMARQUES = 'esw_service_remarques';

	public const INCLUS_TITRE = 'esw_service_inclus_titre';

	public const INCLUS = 'esw_service_inclus';

	/** Préfixe des groupes « question, réponse » : esw_service_question_1 à _5. */
	public const QUESTION = 'esw_service_question_';

	public const TYPE_PROJET = 'esw_service_type_projet';

	public const NB_FORMULES = 4;

	public const NB_QUESTIONS = 5;

	/** Taille de la photo sur mobile, rapportée au cercle, sans réglage. */
	public const ZOOM_DEFAUT = 1.25;

	public function register(): void {
		add_action( 'acf/include_fields', [ $this, 'declarer' ] );
	}

	public function declarer(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			[
				'key'                   => 'group_esw_service',
				'title'                 => __( 'Détails du service', 'esquisse-web' ),
				'fields'                => [
					...$this->carte(),
					...$this->presentation(),
					...$this->formules(),
					...$this->inclus(),
					...$this->questions(),
					...$this->realisations(),
				],
				'location'              => [
					[
						[
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => TypeService::TYPE,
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
	}

	/**
	 * La carte de l'accueil et son cadrage sur mobile.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function carte(): array {
		return [
			self::onglet( 'service_carte', __( 'Carte de l\'accueil', 'esquisse-web' ) ),
			self::message( 'service_carte', __( 'Le texte de la carte est l\'extrait (« Extrait », à droite) : une phrase courte. La photo est l\'image mise en avant.', 'esquisse-web' ) ),
			self::texte( self::MOT_CLE, __( 'Mot-clé', 'esquisse-web' ), __( 'Au-dessus du nom, en capitales : « Être trouvé ». Aussi en tête de la page Services et de la page du service.', 'esquisse-web' ), '50' ),
			self::texte( self::MENTION, __( 'Durée ou formule', 'esquisse-web' ), __( 'Au pied de la carte : « 1 à 4 semaines », « Formule mensuelle ».', 'esquisse-web' ), '50' ),
			[
				'key'           => 'field_' . self::PHOTO_MOBILE,
				'name'          => self::PHOTO_MOBILE,
				'label'         => __( 'Photo sur mobile', 'esquisse-web' ),
				'type'          => 'image',
				'instructions'  => __( 'Facultative, pour la carte de l\'accueil sous 768 px. Vide : la photo du service.', 'esquisse-web' ),
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg, jpeg, png, webp',
			],
			self::message( 'service_cadrage', __( 'Sur mobile, seule la moitié droite du cercle de la carte est à l\'écran : on y centre un point de la photo, agrandie.', 'esquisse-web' ) ),
			self::curseur( self::MOBILE_X, __( 'Point visible, horizontal', 'esquisse-web' ), __( '0 le bord gauche, 100 le droit.', 'esquisse-web' ) ),
			self::curseur( self::MOBILE_Y, __( 'Point visible, vertical', 'esquisse-web' ), __( '0 le haut, 100 le bas.', 'esquisse-web' ) ),
			[
				'key'           => 'field_' . self::MOBILE_ZOOM,
				'name'          => self::MOBILE_ZOOM,
				'label'         => __( 'Taille de la photo', 'esquisse-web' ),
				'type'          => 'number',
				'instructions'  => __( 'Largeur de la photo rapportée au cercle : 1 la même, 1,25 un quart de plus.', 'esquisse-web' ),
				'min'           => 0.3,
				'max'           => 3,
				'step'          => 0.01,
				'default_value' => self::ZOOM_DEFAUT,
				'wrapper'       => [ 'width' => '34' ],
			],
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function presentation(): array {
		return [
			self::onglet( 'service_presentation', __( 'Présentation', 'esquisse-web' ) ),
			self::zoneTexte( self::ACCROCHE, __( 'Accroche', 'esquisse-web' ), __( 'Deux phrases, sous le nom, sur la page Services et en tête de la page du service. Le texte libre (éditeur, au-dessus) détaille le service sur sa page.', 'esquisse-web' ), 3 ),
			self::texte( self::LIEN_TEXTE, __( 'Texte du lien', 'esquisse-web' ), __( 'Bouton de la page Services vers la page du service : « Découvrir la boutique ». Vide : le texte réglé dans le widget « Liste des services ».', 'esquisse-web' ) ),
			self::zoneTexte( self::APPEL, __( 'Texte de l\'appel', 'esquisse-web' ), __( 'Sous « Ce service vous correspond ? », en bas de la page du service. Vide : le texte du template « Service — appel », commun à tous les services.', 'esquisse-web' ), 3 ),
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function formules(): array {
		$champs = [
			self::onglet( 'service_formules', __( 'Formules', 'esquisse-web' ) ),
			self::message( 'service_formules', __( 'Jusqu\'à quatre formules, en cartes. Une formule sans nom n\'est pas affichée.', 'esquisse-web' ) ),
			[
				'key'          => 'field_' . self::FORMULES_TITRE,
				'name'         => self::FORMULES_TITRE,
				'label'        => __( 'Titre de la section', 'esquisse-web' ),
				'type'         => 'text',
				'instructions' => __( 'Vide : « Selon votre besoin, pas plus. ». Entourez d\'astérisques la fin à souligner d\'un trait orange : Choisissez *ce qui vous ressemble.*', 'esquisse-web' ),
				'placeholder'  => __( 'Selon votre besoin, *pas plus.*', 'esquisse-web' ),
			],
		];

		for ( $i = 1; $i <= self::NB_FORMULES; $i++ ) {
			$groupe   = self::FORMULE . $i;
			$champs[] = self::groupe(
				$groupe,
				/* translators: %d: numéro de la formule. */
				sprintf( __( 'Formule %d', 'esquisse-web' ), $i ),
				[
					self::texte( 'nom', __( 'Nom', 'esquisse-web' ), __( '« Vitrine ».', 'esquisse-web' ), '50', $groupe ),
					self::texte( 'prix', __( 'Prix', 'esquisse-web' ), __( '« Sur devis », « Mensuel ».', 'esquisse-web' ), '50', $groupe ),
					self::zoneTexte( 'texte', __( 'Texte', 'esquisse-web' ), '', 2, $groupe ),
					self::texte( 'delai', __( 'Délai', 'esquisse-web' ), __( '« 2 à 3 semaines », « Réponse sous 48h ». En semaines et en chiffres, les délais des formules se comparent en barres sur la page du service.', 'esquisse-web' ), '', $groupe ),
				]
			);
		}

		$champs[] = self::texte( self::PRIX, __( 'Ligne de prix', 'esquisse-web' ), __( 'Sous les formules de la page Services : « Sur devis, après un diagnostic gratuit. » Vide : pas de ligne.', 'esquisse-web' ) );
		$champs[] = self::zoneTexte( self::REMARQUES, __( 'Remarques', 'esquisse-web' ), __( 'En petit sous les formules de la page du service, une par ligne : « Délais indicatifs, à partir de la validation de vos contenus. »', 'esquisse-web' ), 2 );

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function inclus(): array {
		return [
			self::onglet( 'service_inclus', __( 'Ce qui est inclus', 'esquisse-web' ) ),
			[
				'key'          => 'field_' . self::INCLUS_TITRE,
				'name'         => self::INCLUS_TITRE,
				'label'        => __( 'Intitulé', 'esquisse-web' ),
				'type'         => 'text',
				'instructions' => __( 'Vide : « Inclus ». « Dans toutes les formules », par exemple.', 'esquisse-web' ),
				'placeholder'  => __( 'Inclus', 'esquisse-web' ),
			],
			self::zoneTexte( self::INCLUS, __( 'Liste', 'esquisse-web' ), __( 'Un élément par ligne, court : « Formulaire de contact ».', 'esquisse-web' ), 5 ),
		];
	}

	/** @return array<int, array<string, mixed>> */
	private function questions(): array {
		$champs = [
			self::onglet( 'service_questions', __( 'Questions', 'esquisse-web' ) ),
			self::message( 'service_questions', __( 'Questions propres à ce service, en accordéon sur sa page. Les questions générales sont sur la page Services (widget FAQ, dans Elementor). Une question sans réponse n\'est pas affichée.', 'esquisse-web' ) ),
		];

		for ( $i = 1; $i <= self::NB_QUESTIONS; $i++ ) {
			$groupe   = self::QUESTION . $i;
			$champs[] = self::groupe(
				$groupe,
				/* translators: %d: numéro de la question. */
				sprintf( __( 'Question %d', 'esquisse-web' ), $i ),
				[
					self::texte( 'question', __( 'Question', 'esquisse-web' ), '', '', $groupe ),
					self::zoneTexte( 'reponse', __( 'Réponse', 'esquisse-web' ), '', 3, $groupe ),
				]
			);
		}

		return $champs;
	}

	/** @return array<int, array<string, mixed>> */
	private function realisations(): array {
		return [
			self::onglet( 'service_realisations', __( 'Réalisations', 'esquisse-web' ) ),
			[
				'key'           => 'field_' . self::TYPE_PROJET,
				'name'          => self::TYPE_PROJET,
				'label'         => __( 'Type de projet', 'esquisse-web' ),
				'type'          => 'taxonomy',
				'instructions'  => __( 'Les projets de ce type sont montrés sur la page du service, avec un lien vers tous. Vide : pas de projets.', 'esquisse-web' ),
				'taxonomy'      => TypeRealisation::TAXONOMIE_TYPE,
				'field_type'    => 'select',
				'allow_null'    => 1,
				'add_term'      => 0,
				'save_terms'    => 0,
				'load_terms'    => 0,
				'return_format' => 'id',
				'multiple'      => 0,
			],
		];
	}

	/**
	 * Un curseur de 0 à 100 %, 50 par défaut : point de cadrage.
	 *
	 * @param string $name         Nom de la méta.
	 * @param string $label        Libellé.
	 * @param string $instructions Aide.
	 *
	 * @return array<string, mixed>
	 */
	private static function curseur( string $name, string $label, string $instructions ): array {
		return [
			'key'           => 'field_' . $name,
			'name'          => $name,
			'label'         => $label,
			'type'          => 'range',
			'instructions'  => $instructions,
			'min'           => 0,
			'max'           => 100,
			'step'          => 0.1,
			'default_value' => 50,
			'append'        => '%',
			'wrapper'       => [ 'width' => '33' ],
		];
	}
}
