<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use WPCF7_Submission;

/**
 * Pot de miel sur les formulaires Contact Form 7.
 *
 * Un formulaire public sans filtre se fait moissonner en quelques jours.
 * Contact Form 7 n'embarque aucune protection : elle passe soit par une
 * extension supplémentaire, soit par Akismet ou Turnstile — qui réclament
 * tous deux une clé de service.
 *
 * Le pot de miel ne réclame rien : un champ que seul un robot remplit,
 * puisqu'il est masqué à l'écran et retiré de l'ordre de tabulation. Il
 * n'arrête pas un spammeur déterminé, il élimine le bruit automatisé.
 * Akismet ou Turnstile restent le complément à poser le jour où une clé
 * est disponible.
 *
 * Le champ est ajouté au balisage par le filtre de CF7 plutôt que saisi
 * dans le formulaire : la cliente ne peut donc pas le supprimer par
 * inadvertance en modifiant le formulaire.
 */
final class AntiSpam implements Hookable {

	private const CHAMP = 'esw-piege';

	public function register(): void {
		add_action( 'wpcf7_enqueue_styles', [ $this, 'enqueueStyle' ] );
		add_filter( 'wpcf7_form_elements', [ $this, 'injecterChamp' ] );
		add_filter( 'wpcf7_spam', [ $this, 'detecter' ], 10, 2 );
	}

	/**
	 * Met en file la feuille qui masque le leurre.
	 *
	 * Sur `wpcf7_enqueue_styles` et non `wp_enqueue_scripts` : notre feuille
	 * suit ainsi exactement le sort de celle de Contact Form 7, y compris si
	 * le site passe un jour `WPCF7_LOAD_CSS` à false ou branche le chargement
	 * conditionnel de l'extension. Par défaut, CF7 charge ses styles sur
	 * toutes les pages — la nôtre aussi, donc : c'est 400 octets, et la
	 * solidité du lien vaut mieux qu'une condition maison qui se désynchronise.
	 *
	 * Ce qu'il ne faut surtout pas refaire : rattacher cette règle à une page
	 * précise. Le leurre est injecté dans *tous* les formulaires CF7, et
	 * l'oubli se voit — le champ s'affiche et le visiteur le remplit.
	 */
	public function enqueueStyle(): void {
		$relatif = '/assets/css/components/anti-spam.css';
		$chemin  = get_stylesheet_directory() . $relatif;

		if ( ! file_exists( $chemin ) ) {
			return;
		}

		wp_enqueue_style(
			'esw-anti-spam',
			get_stylesheet_directory_uri() . $relatif,
			[],
			filemtime( $chemin )
		);
	}

	/**
	 * Ajoute le champ leurre juste avant la fermeture du formulaire.
	 *
	 * Aria-hidden et tabindex="-1" le retirent du parcours des lecteurs
	 * d'écran et du clavier : un visiteur ne peut pas tomber dessus, et
	 * autocomplete="off" évite qu'un navigateur le remplisse tout seul.
	 *
	 * @param string $elements Balisage du formulaire produit par CF7.
	 */
	public function injecterChamp( $elements ) {
		$champ = sprintf(
			'<div class="esw-pot-de-miel" aria-hidden="true"><label for="%1$s">%2$s</label><input type="text" id="%1$s" name="%1$s" value="" tabindex="-1" autocomplete="off" /></div>',
			esc_attr( self::CHAMP ),
			esc_html__( 'Ne remplissez pas ce champ.', 'esquisse-web' )
		);

		return $elements . $champ;
	}

	/**
	 * Marque l'envoi comme indésirable si le leurre a été rempli.
	 *
	 * CF7 range l'envoi en indésirable, n'envoie aucun courriel et répond
	 * par son statut `spam` et le message « spam » du formulaire : aucun
	 * champ n'est désigné, rien ne dit au robot quel champ l'a trahi. Un
	 * visiteur dont le navigateur aurait rempli le leurre lit ce message,
	 * qui doit l'inviter à réessayer ou à écrire directement.
	 *
	 * @param bool                   $spam       Verdict des filtres précédents.
	 * @param WPCF7_Submission|mixed $submission Envoi en cours.
	 */
	public function detecter( $spam, $submission = null ) {
		if ( $spam ) {
			return true;
		}

		if ( ! $submission instanceof WPCF7_Submission ) {
			$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
		}

		if ( ! $submission instanceof WPCF7_Submission ) {
			return $spam;
		}

		// Le champ n'est pas déclaré dans le formulaire, il n'apparaît donc
		// pas dans get_posted_data() : on lit la requête brute, assainie.
		$valeur = isset( $_POST[ self::CHAMP ] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing -- filtre appelé par CF7 pendant le traitement d'un envoi ; rien n'est enregistré ici, le leurre est seulement lu.
			? sanitize_text_field( wp_unslash( $_POST[ self::CHAMP ] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Missing -- idem.
			: '';

		if ( '' === $valeur ) {
			return $spam;
		}

		$submission->add_spam_log(
			[
				'agent'  => 'esw-antispam',
				'reason' => __( 'Le champ leurre a été rempli.', 'esquisse-web' ),
			]
		);

		return true;
	}
}
