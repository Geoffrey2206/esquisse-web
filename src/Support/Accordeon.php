<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Questions fréquentes en accordéon (maquette Services, « Avant de se
 * lancer ») : le widget FAQ de la page Services et les questions propres à
 * un service, sur sa page. Feuille faq.css, script faq.js.
 *
 * Chaque question est un <button> dans un titre, qui commande sa réponse
 * (aria-expanded, aria-controls). Le serveur rend les réponses ouvertes :
 * sans JS, tout se lit. Le script les ferme, puis n'en ouvre qu'une à la
 * fois. Les listes sont sous la ligne de flottaison : le repli, joué avant
 * que le visiteur y arrive, ne décale rien de visible.
 *
 * Chaque réponse est une région nommée par sa question, jusqu'à
 * REGIONS_MAX : au-delà, autant de repères encombreraient la liste des
 * régions des lecteurs d'écran (modèle d'accordéon de l'APG).
 */
final class Accordeon {

	public const STYLE = 'esw-faq';

	public const SCRIPT = 'esw-faq';

	private const REGIONS_MAX = 6;

	private function __construct() {}

	/**
	 * @param array<int, array{question: string, reponse: string}> $questions Questions et réponses, texte brut.
	 * @param string                                               $prefixe   Préfixe des identifiants, unique dans la page.
	 * @param string                                               $titre     Balise des questions : h3 sous un h2 de section.
	 * @param array<string, array<string, bool>>                   $balises   Balises permises dans les réponses (wp_kses) ; vide, la réponse est du texte échappé.
	 */
	public static function rendre( array $questions, string $prefixe, string $titre = 'h3', array $balises = [] ): string {
		$titre   = in_array( $titre, [ 'h2', 'h3', 'h4' ], true ) ? $titre : 'h3';
		$valides = self::valides( $questions );
		$region  = count( $valides ) <= self::REGIONS_MAX;
		$items   = '';

		foreach ( $valides as $rang => $item ) {
			$id = $prefixe . '-' . ( $rang + 1 );

			$items .= sprintf(
				'<div class="esw-faq__item"><%1$s class="esw-faq__question"><button type="button" class="esw-faq__declencheur" id="%2$s-bouton" aria-expanded="true" aria-controls="%2$s">%3$s<span class="esw-faq__signe" aria-hidden="true"></span></button></%1$s><div class="esw-faq__panneau" id="%2$s"%4$s><div class="esw-faq__contenu">%5$s</div></div></div>',
				$titre,
				esc_attr( $id ),
				esc_html( $item['question'] ),
				$region ? ' role="region" aria-labelledby="' . esc_attr( $id ) . '-bouton"' : '',
				wpautop( self::reponse( $item['reponse'], $balises ) )
			);
		}

		return '' === $items ? '' : '<div class="esw-faq">' . $items . '</div>';
	}

	/**
	 * Le HTML d'une réponse, avant paragraphes : texte échappé, ou filtré par
	 * wp_kses quand des balises sont permises. Le balisage FAQPage reprend le
	 * même filtre (Support\BalisageFaq), pour dire ce que la page affiche.
	 *
	 * @param string                             $reponse Réponse, texte brut.
	 * @param array<string, array<string, bool>> $balises Balises permises ; vide, texte échappé.
	 */
	public static function reponse( string $reponse, array $balises = [] ): string {
		return [] === $balises ? esc_html( $reponse ) : wp_kses( $reponse, $balises );
	}

	/**
	 * Les questions affichées : question et réponse remplies, sans espaces
	 * autour. Le balisage FAQPage (Support\BalisageFaq) lit la même liste.
	 *
	 * @param array<int, array<string, mixed>> $questions Questions et réponses, texte brut.
	 *
	 * @return array<int, array{question: string, reponse: string}>
	 */
	public static function valides( array $questions ): array {
		return array_values(
			array_filter(
				array_map(
					static fn( array $item ): array => [
						'question' => trim( (string) ( $item['question'] ?? '' ) ),
						'reponse'  => trim( (string) ( $item['reponse'] ?? '' ) ),
					],
					$questions
				),
				static fn( array $item ): bool => '' !== $item['question'] && '' !== $item['reponse']
			)
		);
	}
}
