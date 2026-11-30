<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Briques des groupes ACF déclarés dans le code (réalisations, services).
 *
 * Les clés ACF doivent être uniques sur tout le site : elles se dérivent du
 * nom du champ (« field_{nom} », « field_{groupe}_{sous-champ} ») et de
 * l'identifiant d'onglet ou de message. Chaque type de contenu préfixe donc
 * ses noms et ses identifiants (esw_service_…).
 */
trait ChampsAcf {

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
	 * @param string $name          Nom (méta, ou sous-champ d'un groupe).
	 * @param string $label         Libellé.
	 * @param string $instructions  Aide.
	 * @param string $largeur       Largeur en %, vide pour toute la ligne.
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
	 * Un texte de plusieurs lignes, sans mise en forme : le gabarit découpe
	 * ou échappe lui-même.
	 *
	 * @param string $name          Nom (méta, ou sous-champ d'un groupe).
	 * @param string $label         Libellé.
	 * @param string $instructions  Aide.
	 * @param int    $lignes        Hauteur du champ.
	 * @param string $groupe_parent Groupe parent, pour une clé unique.
	 *
	 * @return array<string, mixed>
	 */
	private static function zoneTexte( string $name, string $label, string $instructions = '', int $lignes = 3, string $groupe_parent = '' ): array {
		return [
			'key'          => 'field_' . ( '' === $groupe_parent ? '' : $groupe_parent . '_' ) . $name,
			'name'         => $name,
			'label'        => $label,
			'type'         => 'textarea',
			'instructions' => $instructions,
			'rows'         => $lignes,
			'new_lines'    => '',
		];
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
				self::zoneTexte( 'texte', __( 'Texte', 'esquisse-web' ), '', 2, $name ),
			]
		);
	}

	/**
	 * Un groupe ACF : ses sous-champs sont enregistrés en « {name}_{sous-champ} ».
	 *
	 * @param string                           $name        Nom du groupe.
	 * @param string                           $label       Libellé.
	 * @param array<int, array<string, mixed>> $sous_champs Sous-champs.
	 * @param string                           $largeur     Largeur en %.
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
