<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use WPCF7_ContactForm;
use WPCF7_FormTag;
use WPCF7_Validation;

/**
 * Forme attendue des champs du formulaire de contact.
 *
 * Contact Form 7 vérifie la présence, la longueur et l'adresse e-mail, pas
 * les caractères : un nom comme « </test> » passait. Les règles sont
 * écrites ici une seule fois. Le serveur les applique à chaque envoi ; le
 * widget les transmet au script (data-esw-regles), qui prévient dès la
 * sortie du champ.
 *
 * Ce n'est pas la protection contre l'injection : les valeurs sont échappées
 * là où elles s'affichent (MailHtml).
 */
final class Validation implements Hookable {

	/** Formulaires au gabarit du thème, comme BalisageManuel. */
	private const MARQUEUR = 'class="esw-form';

	public function register(): void {
		foreach ( [ 'text', 'text*', 'email', 'email*', 'tel', 'tel*', 'textarea', 'textarea*' ] as $type ) {
			add_filter( 'wpcf7_validate_' . $type, [ $this, 'verifier' ], 20, 2 );
		}
	}

	/**
	 * Motif et message par nom de champ. Les motifs servent aussi en
	 * JavaScript (drapeau u) : s'en tenir à la syntaxe commune.
	 *
	 * @return array<string, array{motif: string, message: string}>
	 */
	public static function regles(): array {
		$nom = '^[\p{L}\p{M}][\p{L}\p{M} .\'’\-]*$';

		return [
			'nom'     => [
				'motif'   => $nom,
				'message' => __( 'Lettres, espaces et tirets uniquement.', 'esquisse-web' ),
			],
			'prenom'  => [
				'motif'   => $nom,
				'message' => __( 'Lettres, espaces et tirets uniquement.', 'esquisse-web' ),
			],
			'email'   => [
				'motif'   => '^[^\s@<>]+@[^\s@<>]+\.[^\s@<>.]{2,}$',
				'message' => __( 'Adresse attendue : marie@exemple.fr', 'esquisse-web' ),
			],
			'tel'     => [
				'motif'   => '^(?=(?:[^0-9]*[0-9]){9,15}[^0-9]*$)\+?[0-9 .()\-]+$',
				'message' => __( 'Numéro attendu : 06 12 34 56 78', 'esquisse-web' ),
			],
			'message' => [
				'motif'   => '^(?![\s\S]*<[a-zA-Z\/!?])[\s\S]*$',
				'message' => __( 'Retirez les balises, comme <test>.', 'esquisse-web' ),
			],
		];
	}

	/**
	 * Refuse une valeur remplie qui n'a pas la forme attendue. Un champ vide
	 * reste l'affaire de CF7, qui sait s'il est obligatoire.
	 *
	 * @param WPCF7_Validation|mixed $resultat Verdict des vérifications précédentes.
	 * @param WPCF7_FormTag|mixed    $balise   Champ vérifié.
	 */
	public function verifier( $resultat, $balise ) {
		if ( ! $resultat instanceof WPCF7_Validation || ! $balise instanceof WPCF7_FormTag ) {
			return $resultat;
		}

		$regle      = self::regles()[ $balise->name ] ?? null;
		$formulaire = WPCF7_ContactForm::get_current();

		if ( ! $regle || ! $formulaire || ! str_contains( (string) $formulaire->prop( 'form' ), self::MARQUEUR ) ) {
			return $resultat;
		}

		$valeur = $_POST[ $balise->name ] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- filtre appelé par CF7 pendant l'envoi ; la valeur brute est comparée à un motif, jamais affichée ni enregistrée.
		$valeur = is_string( $valeur ) ? trim( wp_unslash( $valeur ) ) : '';

		if ( '' !== $valeur && 1 !== preg_match( '/' . $regle['motif'] . '/u', $valeur ) ) {
			$resultat->invalidate( $balise, $regle['message'] );
		}

		return $resultat;
	}
}
