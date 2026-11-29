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
 * (Realisation) : ACF désactivé, les champs disparaissent de l'écran
 * d'édition, mais la section reste affichée avec les valeurs enregistrées.
 */
final class Champs implements Hookable {

	public const CONTEXTE = 'esw_contexte';

	public const POINTS_FORTS = 'esw_points_forts';

	public const CADRAGE_X = 'esw_cadrage_x';

	public const CADRAGE_Y = 'esw_cadrage_y';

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
					[
						'key'          => 'field_esw_contexte',
						'name'         => self::CONTEXTE,
						'label'        => __( 'Contexte', 'esquisse-web' ),
						'type'         => 'text',
						'instructions' => __( 'Après le type de projet, dans le badge : « Refonte », « Création », « Projet démo ». Un projet imaginé pour l\'exemple doit le dire.', 'esquisse-web' ),
						'maxlength'    => 40,
					],
					[
						'key'          => 'field_esw_points_forts',
						'name'         => self::POINTS_FORTS,
						'label'        => __( 'Points forts', 'esquisse-web' ),
						'type'         => 'textarea',
						'instructions' => __( 'Un par ligne, deux ou trois, courts (30 caractères environ) : affichés en étiquettes sur la carte de l\'accueil.', 'esquisse-web' ),
						'rows'         => 3,
						'new_lines'    => '',
					],
					[
						'key'           => 'field_esw_cadrage_x',
						'name'          => self::CADRAGE_X,
						'label'         => __( 'Cadrage de la photo, horizontal', 'esquisse-web' ),
						'type'          => 'range',
						'instructions'  => __( 'Point de la photo gardé au centre du cercle : 0 le bord gauche, 100 le droit.', 'esquisse-web' ),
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
	}
}
