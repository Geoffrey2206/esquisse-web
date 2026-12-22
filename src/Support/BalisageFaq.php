<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Support;

/**
 * Balisage FAQPage d'une page qui affiche des questions fréquentes : le
 * nœud WebPage du graphe Yoast devient aussi une FAQPage, ses questions en
 * entité principale. Google et les moteurs de réponse lisent alors chaque
 * question avec sa réponse.
 *
 * Le balisage reprend mot pour mot les questions que l'accordéon affiche
 * (Accordeon::valides()), et leurs réponses filtrées comme il les rend :
 * jamais de question ni de balise qui ne seraient pas sur la page.
 *
 * Plusieurs services posent ce balisage sur le même filtre ; le premier qui
 * pose mainEntity l'emporte, les suivants le gardent. Elementor\FaqBalisee
 * passe en dernier (priorité 20) : les questions propres d'un projet ou d'un
 * service priment sur un widget posé dans la même page.
 */
final class BalisageFaq {

	private function __construct() {}

	/**
	 * @param array<string, mixed>               $data      Nœud WebPage du graphe Yoast.
	 * @param array<int, array<string, mixed>>   $questions Questions et réponses, comme les reçoit l'accordéon.
	 * @param array<string, array<string, bool>> $balises   Balises permises dans les réponses ; vide, texte seul.
	 *
	 * @return array<string, mixed>
	 */
	public static function ajouter( array $data, array $questions, array $balises = [] ): array {
		$valides = Accordeon::valides( $questions );

		if ( [] === $valides ) {
			return $data;
		}

		$data['@type']      = array_values( array_unique( array_merge( (array) ( $data['@type'] ?? 'WebPage' ), [ 'FAQPage' ] ) ) );
		$data['mainEntity'] = array_map(
			static fn( array $item ): array => [
				'@type'          => 'Question',
				// La page affiche la question échappée : son texte lu est la
				// question aux entités décodées. Sans balise, pour qu'aucune
				// ne ferme le <script> du graphe.
				'name'           => wp_strip_all_tags( html_entity_decode( $item['question'], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ),
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => [] === $balises ? self::texte( $item['reponse'] ) : Accordeon::reponse( $item['reponse'], $balises ),
				],
			],
			$valides
		);

		return $data;
	}

	/**
	 * Une réponse en texte seul, comme l'accordéon l'échappe (une balise
	 * saisie s'y lit telle quelle), sans encoder apostrophes ni guillemets :
	 * le même HTML, lisible tel quel par un moteur de réponse.
	 *
	 * @param string $reponse Réponse, texte brut.
	 */
	private static function texte( string $reponse ): string {
		return htmlspecialchars( $reponse, ENT_NOQUOTES | ENT_HTML5, 'UTF-8', false );
	}
}
