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
 * fois.
 */
final class Faq {

	public const STYLE = 'esw-faq';

	public const SCRIPT = 'esw-faq';

	private function __construct() {}

	/**
	 * @param array<int, array{question: string, reponse: string}> $questions Questions et réponses, texte brut.
	 * @param string                                               $prefixe   Préfixe des identifiants, unique dans la page.
	 * @param string                                               $titre     Balise des questions : h3 sous un h2 de section.
	 */
	public static function rendre( array $questions, string $prefixe, string $titre = 'h3' ): string {
		$titre  = in_array( $titre, [ 'h2', 'h3', 'h4' ], true ) ? $titre : 'h3';
		$items  = '';
		$numero = 0;

		foreach ( $questions as $item ) {
			$question = trim( (string) ( $item['question'] ?? '' ) );
			$reponse  = trim( (string) ( $item['reponse'] ?? '' ) );

			if ( '' === $question || '' === $reponse ) {
				continue;
			}

			++$numero;
			$id = $prefixe . '-' . $numero;

			$items .= sprintf(
				'<div class="esw-faq__item"><%1$s class="esw-faq__question"><button type="button" class="esw-faq__declencheur" id="%2$s-bouton" aria-expanded="true" aria-controls="%2$s">%3$s<span class="esw-faq__signe" aria-hidden="true"></span></button></%1$s><div class="esw-faq__panneau" id="%2$s" role="region" aria-labelledby="%2$s-bouton"><div class="esw-faq__contenu">%4$s</div></div></div>',
				$titre,
				esc_attr( $id ),
				esc_html( $question ),
				wpautop( esc_html( $reponse ) )
			);
		}

		return '' === $items ? '' : '<div class="esw-faq">' . $items . '</div>';
	}
}
