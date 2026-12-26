<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Formulaires;

use EsquisseWeb\Theme\Contracts\Hookable;
use WPCF7_ContactForm;
use WPCF7_Mail;
use WPCF7_Submission;

/**
 * Met en forme le courriel de notification d'un formulaire Contact Form 7.
 *
 * Un formulaire l'active dans son onglet « Réglages supplémentaires », avec
 * une ligne `esw_mail: cercle`. Sans cette ligne, rien ne change.
 *
 * Le corps saisi dans l'onglet « E-mail » reste en texte brut : il part en
 * version alternative, et c'est lui qui arrive si une extension d'envoi
 * n'utilise pas PHPMailer. Ne pas cocher « format HTML » dans cet onglet : le
 * courriel ne serait plus reconnu et partirait sans habillage. Le logo est joint au message (cid) plutôt que
 * chargé depuis le site : une messagerie bloque les images distantes.
 */
final class MailHtml implements Hookable {

	private const REGLAGE = 'esw_mail';

	/** Gabarits permis et leur logo, dans assets/images/mail/. */
	private const GABARITS = [
		'cercle' => 'logo-negatif.png',
	];

	/** Donnée du gabarit => nom du champ dans le formulaire. */
	private const CHAMPS = [
		'prenom'   => 'prenom',
		'nom'      => 'nom',
		'email'    => 'email',
		'tel'      => 'tel',
		'services' => 'services',
		'message'  => 'message',
	];

	private const TITRE         = 'Nouvelle demande de diagnostic';
	private const OBJET_REPONSE = 'Votre demande de diagnostic';

	/** La charte, en dur : une messagerie ne lit pas les variables CSS. */
	private const CHARTE = [
		'primaire'     => '#066057',
		'sur_primaire' => '#ffffff',
		'accent'       => '#e1814c',
		'sur_accent'   => '#22231f',
		'fond'         => '#faf9f5',
		'texte'        => '#22231f',
		'gris'         => '#5b6b67',
		'filet'        => '#e5e3dc',
		'anneau'       => '#5d9891',
		'police'       => "Georgia, 'Times New Roman', serif",
	];

	/**
	 * HTML en attente de son courriel, vide sinon.
	 *
	 * @var string
	 */
	private string $html = '';

	/**
	 * Corps texte du même courriel, pour le reconnaître à l'envoi.
	 *
	 * @var string
	 */
	private string $texte = '';

	/**
	 * Chemin du logo à joindre.
	 *
	 * @var string
	 */
	private string $logo = '';

	public function register(): void {
		add_filter( 'wpcf7_mail_components', [ $this, 'preparer' ], 10, 3 );
		// Après wpcf7_phpmailer_init (10), qui vide la version alternative.
		add_action( 'phpmailer_init', [ $this, 'habiller' ], 20 );
	}

	/**
	 * Compose le HTML, sans toucher aux éléments du courriel.
	 *
	 * @param array                  $elements   Objet, corps, destinataire.
	 * @param WPCF7_ContactForm|null $formulaire Formulaire envoyé.
	 * @param WPCF7_Mail|null        $mail       Courriel en cours.
	 */
	public function preparer( $elements, $formulaire = null, $mail = null ) {
		$this->html = '';

		$envoi = WPCF7_Submission::get_instance();

		// `mail_2` est la réponse automatique au visiteur : jamais habillée ici.
		if ( ! $formulaire instanceof WPCF7_ContactForm || ! $mail instanceof WPCF7_Mail || 'mail' !== $mail->name() || ! $envoi ) {
			return $elements;
		}

		$gabarit = (string) $formulaire->pref( self::REGLAGE );

		if ( ! isset( self::GABARITS[ $gabarit ] ) ) {
			return $elements;
		}

		$this->texte = (string) $elements['body'];
		$this->logo  = get_stylesheet_directory() . '/assets/images/mail/' . self::GABARITS[ $gabarit ];
		$this->html  = $this->composer( $gabarit, $envoi );

		return $elements;
	}

	/**
	 * Pose le HTML sur le courriel préparé, et sur lui seul.
	 *
	 * @param \PHPMailer\PHPMailer\PHPMailer $phpmailer Courriel sur le départ.
	 */
	public function habiller( $phpmailer ): void {
		// Un autre courriel peut partir dans la même requête : on compare le corps.
		if ( '' === $this->html || $phpmailer->Body !== $this->texte ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- propriété de PHPMailer.
			return;
		}

		$phpmailer->isHTML( true );
		$phpmailer->Body    = $this->html; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- propriété de PHPMailer.
		$phpmailer->AltBody = $this->texte; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- propriété de PHPMailer.

		if ( is_readable( $this->logo ) ) {
			$phpmailer->addEmbeddedImage( $this->logo, 'esw-logo', 'logo.png' );
		}

		$this->html = '';
	}

	private function composer( string $gabarit, WPCF7_Submission $envoi ): string {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du thème.
		$html = (string) file_get_contents( __DIR__ . '/gabarits-mail/' . $gabarit . '.html' );

		$valeurs = $this->valeurs( $envoi );

		// Blocs facultatifs, avant les valeurs : une saisie ne peut pas en ouvrir un.
		$html = (string) preg_replace_callback(
			'/<!-- si:(\w+) -->(.*?)<!-- fin:\1 -->/s',
			static fn( array $bloc ): string => '' === ( $valeurs[ $bloc[1] ] ?? '' ) ? '' : $bloc[2],
			$html
		);

		$remplacements = [];

		foreach ( self::CHARTE + $valeurs as $cle => $valeur ) {
			$remplacements[ '{{' . $cle . '}}' ] = $valeur;
		}

		// Une seule passe : un `{{…}}` saisi par le visiteur reste du texte.
		return strtr( $html, $remplacements );
	}

	/**
	 * Valeurs du gabarit, déjà échappées pour du HTML.
	 *
	 * @param WPCF7_Submission $envoi Envoi en cours.
	 *
	 * @return array<string, string>
	 */
	private function valeurs( WPCF7_Submission $envoi ): array {
		$champs = [];

		foreach ( self::CHAMPS as $cle => $champ ) {
			$champs[ $cle ] = array_filter( array_map( 'trim', array_map( 'strval', (array) $envoi->get_posted_data( $champ ) ) ), 'strlen' );
		}

		$prenom  = implode( ' ', $champs['prenom'] );
		$nom     = implode( ' ', $champs['nom'] );
		$complet = trim( $prenom . ' ' . $nom );
		$email   = implode( '', $champs['email'] );
		$tel     = implode( ' ', $champs['tel'] );
		$message = implode( "\n", $champs['message'] );
		$recu    = (int) $envoi->get_meta( 'timestamp' );

		// Une adresse valide peut contenir « ? » ou « & » : encodée, elle ne peut
		// pas ajouter un destinataire en copie au lien de réponse.
		$adresse = str_replace( '%40', '@', rawurlencode( $email ) );

		return [
			'langue'         => esc_attr( get_bloginfo( 'language' ) ),
			'site'           => esc_html( get_bloginfo( 'name' ) ),
			'titre'          => esc_html( self::TITRE ),
			'apercu'         => esc_html( wp_html_excerpt( $message, 120, '…' ) ),
			'nom_complet'    => esc_html( $complet ),
			'taille_nom'     => $this->tailleNom( $complet ),
			// Sur téléphone, un contenu long passe du cercle à une carte arrondie.
			'longueur'       => mb_strlen( $complet ) > 20 || mb_strlen( $email ) > 28 || count( $champs['services'] ) > 2 ? 'long' : 'court',
			'repondre'       => esc_html( '' !== $prenom && mb_strlen( $prenom ) <= 16 ? 'Répondre à ' . $prenom : 'Répondre' ),
			'services'       => esc_html( implode( ', ', $champs['services'] ) ),
			// Au-delà de deux, une ligne par service ferait déborder le cercle.
			'services_liste' => implode( count( $champs['services'] ) > 2 ? ', ' : '<br>', array_map( 'esc_html', $champs['services'] ) ),
			'email'          => esc_html( $email ),
			'email_lien'     => esc_url( 'mailto:' . $adresse . '?subject=' . rawurlencode( self::OBJET_REPONSE ) ),
			'tel'            => esc_html( $tel ),
			'tel_lien'       => esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', str_starts_with( $tel, '+' ) ? str_replace( '(0)', '', $tel ) : $tel ) ),
			'message'        => str_replace( '<p>', '<p style="margin: 0 0 16px;">', wpautop( esc_html( $message ) ) ),
			'date'           => esc_html( wp_date( 'j F \à G \h i', $recu ) ),
			'page'           => esc_url( (string) $envoi->get_meta( 'url' ) ),
		];
	}

	/**
	 * Taille du nom en px : un nom long doit tenir sur la largeur prévue.
	 *
	 * @param string $nom Nom complet.
	 */
	private function tailleNom( string $nom ): string {
		$longueur = mb_strlen( $nom );

		return match ( true ) {
			$longueur <= 16 => '44',
			$longueur <= 24 => '34',
			default         => '26',
		};
	}
}
