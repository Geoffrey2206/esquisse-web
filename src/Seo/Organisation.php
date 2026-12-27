<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Seo;

use EsquisseWeb\Theme\Contracts\Hookable;

/**
 * Complète l'organisation du balisage de Yoast : contact, fondateur, zone,
 * fiche Google.
 *
 * Yoast gratuit n'en porte que le nom, l'adresse, le logo et les profils.
 * Uniquement des faits affichés sur le site. Sans adresse postale publiée,
 * le type reste Organization : LocalBusiness en demande une.
 */
final class Organisation implements Hookable {

	private const EMAIL     = 'contact@esquisse-web.fr';
	private const TELEPHONE = '+33698566402';
	private const FONDATEUR = 'Geoffrey-Alexandre Contat';
	private const LINKEDIN  = 'https://www.linkedin.com/in/geoffrey-alexandre-contat-2abbb7244';

	/** Fiche Google : identifiant permanent, le lien court de partage peut changer. */
	private const FICHE_GOOGLE = 'https://www.google.com/search?kgmid=/g/11_0pdx4cv';

	/** Zone desservie : nom => type schema.org. */
	private const ZONES = [
		'Avignon'  => 'City',
		'Orange'   => 'City',
		'Vaucluse' => 'AdministrativeArea',
		'France'   => 'Country',
	];

	public function register(): void {
		add_filter( 'wpseo_schema_organization', [ $this, 'completer' ] );
	}

	/**
	 * Ce qui serait saisi un jour dans Yoast garde la priorité.
	 *
	 * @param mixed $organisation Nœud Organization de Yoast.
	 * @return mixed
	 */
	public function completer( $organisation ) {
		if ( ! is_array( $organisation ) ) {
			return $organisation;
		}

		$zones = [];

		foreach ( self::ZONES as $nom => $type ) {
			$zones[] = [
				'@type' => $type,
				'name'  => $nom,
			];
		}

		// S'ajoute aux profils saisis dans Yoast (Instagram).
		$organisation['sameAs'] = array_values(
			array_unique( [ ...(array) ( $organisation['sameAs'] ?? [] ), self::FICHE_GOOGLE ] )
		);

		return $organisation + [
			'email'      => self::EMAIL,
			'telephone'  => self::TELEPHONE,
			'founder'    => [
				'@type'  => 'Person',
				'name'   => self::FONDATEUR,
				'sameAs' => [ self::LINKEDIN ],
			],
			'areaServed' => $zones,
		];
	}
}
