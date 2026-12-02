<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Blog;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Champs ACF du blog, déclarés dans le code (ADR 0003) :
 * - « Rang » d'un thème (Articles > Catégories) : ordre des pastilles de la
 *   page Blog ;
 * - « Photo » d'un utilisateur (Profil) : l'auteur en tête de l'article et
 *   dans « Écrit par ». Une photo de la médiathèque, pas Gravatar : aucun
 *   appel à un service tiers pour l'afficher.
 */
final class Champs implements Hookable {

	/** Méta utilisateur de la photo (identifiant de pièce jointe). */
	public const PHOTO = 'esw_photo';

	public function register(): void {
		add_action( 'acf/include_fields', [ $this, 'declarer' ] );
	}

	public function declarer(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			[
				'key'                   => 'group_esw_theme_blog',
				'title'                 => __( 'Page Blog', 'esquisse-web' ),
				'fields'                => [
					[
						'key'          => 'field_esw_theme_blog_ordre',
						'label'        => __( 'Rang', 'esquisse-web' ),
						'name'         => Themes::ORDRE,
						'type'         => 'number',
						'instructions' => __( 'Place de la pastille du thème sur la page Blog (1 en premier). Sans rang, le thème passe après les autres, par nom.', 'esquisse-web' ),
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
							'value'    => 'category',
						],
					],
				],
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
				'show_in_rest'          => 0,
			]
		);

		acf_add_local_field_group(
			[
				'key'                   => 'group_esw_auteur',
				'title'                 => __( 'Auteur des articles', 'esquisse-web' ),
				'fields'                => [
					[
						'key'           => 'field_esw_auteur_photo',
						'label'         => __( 'Photo', 'esquisse-web' ),
						'name'          => self::PHOTO,
						'type'          => 'image',
						'instructions'  => __( 'Portrait carré, affiché en rond en tête de vos articles et dans « Écrit par ». Le texte de « Écrit par » est celui des Renseignements biographiques, plus haut.', 'esquisse-web' ),
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
						'library'       => 'all',
						'mime_types'    => 'jpg, jpeg, png, webp',
					],
				],
				'location'              => [
					[
						[
							'param'    => 'user_form',
							'operator' => '==',
							'value'    => 'all',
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
}
