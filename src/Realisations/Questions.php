<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Realisations;

use EsquisseWeb\Theme\Contracts\Hookable;
use EsquisseWeb\Theme\Support\Accordeon;

/**
 * Les questions fréquentes d'un projet : accordéon de la page projet
 * (Support\Accordeon, comme la page d'un service) et balisage FAQPage
 * ajouté au nœud WebPage du graphe Yoast, pour que Google et les moteurs
 * de réponse lisent chaque question avec sa réponse.
 *
 * Le balisage reprend mot pour mot ce que la page affiche : un projet
 * protégé par mot de passe n'affiche rien, et ne balise rien.
 */
final class Questions implements Hookable {

	/** Balises permises dans une réponse : un lien, rien d'autre. */
	public const BALISES = [
		'a' => [ 'href' => true ],
	];

	public function register(): void {
		add_filter( 'wpseo_schema_webpage', [ $this, 'baliser' ] );
	}

	/**
	 * @param Realisation $projet Le projet.
	 * @param Fiche       $fiche  Son détail.
	 */
	public static function rendre( Realisation $projet, Fiche $fiche ): string {
		$faq = Accordeon::rendre( $fiche->questions, 'esw-realisation-faq', 'h3', self::BALISES );

		if ( '' === $faq ) {
			return '';
		}

		return sprintf(
			'<section class="esw-realisation__questions" aria-labelledby="esw-realisation-questions-titre"><div class="esw-realisation__questions-tete esw-apparition"><p class="esw-realisation__surtitre">%1$s</p><h2 class="esw-realisation__titre" id="esw-realisation-questions-titre">%2$s</h2></div><div class="esw-apparition" data-esw-delai="120">%3$s</div></section>',
			esc_html__( 'Questions fréquentes', 'esquisse-web' ),
			wp_kses(
				/* translators: %s: nom du projet ; la fin, entre <em>, en relief. */
				sprintf( __( '%s, <em>en quelques questions.</em>', 'esquisse-web' ), esc_html( $projet->nom ) ),
				[ 'em' => [] ]
			),
			$faq
		);
	}

	/**
	 * Le nœud WebPage d'une page projet devient aussi une FAQPage, ses
	 * questions en entité principale.
	 *
	 * @param mixed $data Nœud WebPage du graphe Yoast.
	 *
	 * @return mixed
	 */
	public function baliser( $data ) {
		// Une entité principale déjà posée par un autre filtre est gardée.
		if ( ! is_array( $data ) || isset( $data['mainEntity'] ) || ! is_singular( TypeRealisation::TYPE ) || post_password_required() ) {
			return $data;
		}

		$questions = Fiche::depuis( (int) get_queried_object_id() )->questions;

		if ( [] === $questions ) {
			return $data;
		}

		$data['@type']      = array_values( array_unique( array_merge( (array) ( $data['@type'] ?? 'WebPage' ), [ 'FAQPage' ] ) ) );
		$data['mainEntity'] = array_map(
			static fn( array $item ): array => [
				'@type'          => 'Question',
				'name'           => $item['question'],
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => wp_kses( $item['reponse'], self::BALISES ),
				],
			],
			$questions
		);

		return $data;
	}
}
