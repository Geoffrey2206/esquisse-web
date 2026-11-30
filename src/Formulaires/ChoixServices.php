<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Services\TypeService;

/**
 * Cases à cocher Contact Form 7 remplies par les services publiés, et
 * cochées d'avance pour le service d'où vient le visiteur.
 *
 * Dans le gabarit du formulaire, la balise porte la source `data:esw_services` :
 *
 *     [checkbox services use_label_element data:esw_services "Je ne sais pas encore"]
 *
 * Les services (menu Services, dans leur ordre) précèdent les choix écrits
 * dans la balise : un service ajouté ou renommé apparaît dans le formulaire
 * sans le modifier. La source `data:` native de CF7 placerait les services
 * après « Je ne sais pas encore », et sa présélection par l'adresse attend
 * le libellé exact (`?services=Site vitrine`).
 *
 * `?service=site-vitrine` (slug du service, posé par LienService sur les
 * liens d'appel des pages Services) coche le service. Le filtre
 * `wpcf7_form_tag` s'applique au rendu comme à la validation : la liste
 * acceptée par CF7 est la même que la liste affichée.
 */
final class ChoixServices implements Hookable {

	private const SOURCE = 'data:esw_services';

	/** @var array<int, array{nom: string, slug: string}>|null Services de la requête, lus une fois. */
	private ?array $services = null;

	public function register(): void {
		add_filter( 'wpcf7_form_tag', [ $this, 'remplir' ] );
	}

	/**
	 * @param array<string, mixed>|mixed $balise Balise analysée par CF7.
	 * @return array<string, mixed>|mixed
	 */
	public function remplir( $balise ) {
		if (
			! is_array( $balise )
			|| ! in_array( $balise['basetype'] ?? '', [ 'checkbox', 'radio' ], true )
			|| ! in_array( self::SOURCE, (array) ( $balise['options'] ?? [] ), true )
		) {
			return $balise;
		}

		$services = $this->services();
		$noms     = array_column( $services, 'nom' );

		$balise['values']  = [ ...$noms, ...(array) ( $balise['values'] ?? [] ) ];
		$balise['labels']  = [ ...$noms, ...(array) ( $balise['labels'] ?? [] ) ];
		$balise['options'] = array_values( array_diff( (array) $balise['options'], [ self::SOURCE ] ) );

		$rang = array_search( self::demande(), array_column( $services, 'slug' ), true );

		// Le service demandé remplace un choix par défaut écrit dans le gabarit :
		// deux options default: se cumuleraient.
		if ( false !== $rang ) {
			$balise['options']   = array_values(
				array_filter( $balise['options'], static fn( $option ): bool => ! str_starts_with( (string) $option, 'default:' ) )
			);
			$balise['options'][] = 'default:' . ( $rang + 1 );
		}

		return $balise;
	}

	/** Le slug demandé par l'adresse, vide sans paramètre. */
	private static function demande(): string {
		// Lecture d'un paramètre d'affichage : rien n'est enregistré, aucun nonce à vérifier.
		return isset( $_GET[ LienService::PARAMETRE ] ) && is_string( $_GET[ LienService::PARAMETRE ] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			? sanitize_title( wp_unslash( $_GET[ LienService::PARAMETRE ] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			: '';
	}

	/**
	 * CF7 analyse le gabarit plusieurs fois par requête (rendu, schéma de
	 * validation) : une seule lecture des services.
	 *
	 * @return array<int, array{nom: string, slug: string}>
	 */
	private function services(): array {
		if ( null === $this->services ) {
			$this->services = array_map(
				static fn( $service ): array => [
					'nom'  => $service->nom,
					'slug' => $service->slug,
				],
				TypeService::services()
			);
		}

		return $this->services;
	}
}
