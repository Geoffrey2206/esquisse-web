<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Formulaires\Validation;
use EsquisseWeb\Theme\Support\Anneau;
use EsquisseWeb\Theme\Support\Fleche;

/**
 * Formulaire de contact de la maquette Contact : un formulaire Contact
 * Form 7 dans un grand cercle teal entouré d'anneaux tracés (une carte
 * arrondie sous 1025 px), puis un remerciement à la place du formulaire
 * une fois la demande envoyée.
 *
 * Elementor gratuit n'a pas de formulaire : les champs, les courriels et
 * les messages d'erreur vivent dans Contact Form 7 (menu Contact), le
 * widget n'en règle que l'habillage, le titre et le remerciement.
 *
 * Le remerciement est rendu caché ; contact-formulaire.js le montre à
 * l'événement wpcf7mailsent, y place le prénom saisi et y porte le focus.
 * Sans JS, CF7 recharge la page et affiche son propre message.
 */
final class ContactFormulaire extends Widget_Base {

	use CibleLien;

	/** Remplacé par le prénom saisi dans le titre du remerciement. */
	private const PRENOM = '{prenom}';

	/** Formulaires proposés dans le réglage. */
	private const PLAFOND = 20;

	/** @var array<string, string>|null Formulaires lus une fois par requête : Elementor déclare les contrôles au rendu aussi. */
	private static ?array $formulaires = null;

	public function get_name(): string {
		return 'esw-contact-formulaire';
	}

	public function get_title(): string {
		return __( 'Formulaire de contact', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-form-horizontal';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'contact', 'formulaire', 'diagnostic', 'cf7' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-bouton-appel', 'esw-contact-formulaire' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-bouton-appel', 'esw-contact-formulaire' ];
	}

	/**
	 * Jamais en cache : le formulaire coche le service lu dans l'adresse
	 * (Formulaires\ChoixServices) et CF7 y place ses jetons.
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_formulaire', [ 'label' => __( 'Formulaire', 'esquisse-web' ) ] );

		$this->add_control(
			'formulaire',
			[
				'label'       => __( 'Formulaire Contact Form 7', 'esquisse-web' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => self::formulaires(),
				'default'     => (string) array_key_first( self::formulaires() ),
				'description' => __( 'Champs, courriels et messages se modifient dans le menu Contact.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'titre',
			[
				'label'       => __( 'Titre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Demandez votre diagnostic gratuit.', 'esquisse-web' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'balise',
			[
				'label'   => __( 'Niveau du titre', 'esquisse-web' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => [
					'h2' => 'H2',
					'h3' => 'H3',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_merci', [ 'label' => __( 'Après l\'envoi', 'esquisse-web' ) ] );

		$this->add_control(
			'merci_titre',
			[
				'label'       => __( 'Titre', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Merci {prenom}, c\'est bien reçu.', 'esquisse-web' ),
				'label_block' => true,
				'description' => __( '{prenom} est remplacé par le champ « prenom » du formulaire Contact Form 7 (à garder sous ce nom).', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'merci_texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => __( 'Je lis votre message et je vous contacte sous 48h pour fixer notre premier rendez-vous.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'merci_lien_texte',
			[
				'label'       => __( 'Texte du lien', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Voir les réalisations', 'esquisse-web' ),
				'description' => __( 'Vide : pas de lien.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'merci_lien',
			[
				'label'   => __( 'Lien', 'esquisse-web' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/realisations/' ) ],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Formulaires Contact Form 7 publiés : identifiant => titre.
	 *
	 * @return array<string, string>
	 */
	private static function formulaires(): array {
		if ( null !== self::$formulaires ) {
			return self::$formulaires;
		}

		if ( ! post_type_exists( 'wpcf7_contact_form' ) ) {
			return [];
		}

		$requete = new \WP_Query(
			[
				'post_type'      => 'wpcf7_contact_form',
				'post_status'    => 'publish',
				'posts_per_page' => self::PLAFOND,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			]
		);

		$choix = [];

		foreach ( $requete->posts as $post ) {
			$choix[ (string) $post->ID ] = get_the_title( $post );
		}

		self::$formulaires = $choix;

		return $choix;
	}

	protected function render(): void {
		$s          = $this->get_settings_for_display();
		$formulaire = $this->formulaire( (int) ( $s['formulaire'] ?? 0 ) );

		if ( '' === $formulaire ) {
			return;
		}

		$balise = in_array( $s['balise'] ?? '', [ 'h2', 'h3' ], true ) ? $s['balise'] : 'h2';
		$titre  = trim( (string) ( $s['titre'] ?? '' ) );

		printf(
			'<div class="esw-contact-formulaire" data-esw-regles="%6$s">%1$s<div class="esw-contact-formulaire__cercle">%2$s<div class="esw-contact-formulaire__contenu"><div class="esw-contact-formulaire__demande">%3$s%4$s</div>%5$s</div></div></div>',
			self::traces(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG constant.
			Anneau::svg( 'esw-contact-formulaire' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- échappé par Anneau.
			'' === $titre ? '' : sprintf( '<%1$s class="esw-contact-formulaire__titre">%2$s</%1$s>', $balise, esc_html( $titre ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balise prise dans une liste fermée.
			$formulaire, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendu par Contact Form 7.
			$this->merci( $s, $balise ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par merci().
			esc_attr( (string) wp_json_encode( Validation::regles() ) )
		);
	}

	/**
	 * Le formulaire rendu par Contact Form 7, vide s'il n'existe plus ou si
	 * l'extension est désactivée.
	 *
	 * @param int $id Identifiant du formulaire.
	 */
	private function formulaire( int $id ): string {
		if ( $id <= 0 || ! function_exists( 'wpcf7_contact_form' ) || ! wpcf7_contact_form( $id ) ) {
			return '';
		}

		return do_shortcode( sprintf( '[contact-form-7 id="%d"]', $id ) );
	}

	/**
	 * Le remerciement, caché jusqu'à l'envoi. Le titre porte son modèle
	 * (avec {prenom}) pour le script, et s'affiche sans prénom par défaut.
	 *
	 * @param array<string, mixed> $s      Réglages.
	 * @param string               $balise Niveau du titre.
	 */
	private function merci( array $s, string $balise ): string {
		$modele  = trim( (string) ( $s['merci_titre'] ?? '' ) );
		$texte   = trim( (string) ( $s['merci_texte'] ?? '' ) );
		$lien    = (array) ( $s['merci_lien'] ?? [] );
		$url     = trim( (string) ( $lien['url'] ?? '' ) );
		$libelle = trim( (string) ( $s['merci_lien_texte'] ?? '' ) );

		if ( '' === $modele ) {
			$modele = __( 'Merci, c\'est bien reçu.', 'esquisse-web' );
		}

		return sprintf(
			'<div class="esw-contact-formulaire__merci" hidden><span class="esw-contact-formulaire__coche" aria-hidden="true"><svg viewBox="0 0 76 76" focusable="false"><circle class="esw-contact-formulaire__coche-trait" cx="38" cy="38" r="37"></circle><path class="esw-contact-formulaire__coche-arc" d="M 38 1 A 37 37 0 0 1 70 19"></path><path class="esw-contact-formulaire__coche-signe" d="M 50 30 L 34 46 L 26 38"></path></svg></span><%1$s class="esw-contact-formulaire__titre" tabindex="-1" data-esw-modele="%2$s">%3$s</%1$s>%4$s%5$s</div>',
			$balise,
			esc_attr( $modele ),
			esc_html( self::sansPrenom( $modele ) ),
			'' === $texte ? '' : '<p class="esw-contact-formulaire__texte">' . esc_html( $texte ) . '</p>',
			'' === $url || '' === $libelle ? '' : sprintf(
				'<a class="esw-contact-formulaire__lien" href="%1$s"%2$s>%3$s <span aria-hidden="true">' . Fleche::DROITE . '</span></a>',
				esc_url( $url ),
				$this->attributsCibleLien( $lien ),
				esc_html( $libelle )
			)
		);
	}

	/**
	 * Le titre sans prénom : « Merci {prenom}, » devient « Merci, ».
	 *
	 * @param string $modele Titre saisi.
	 */
	private static function sansPrenom( string $modele ): string {
		return trim( (string) preg_replace( '/\s*' . preg_quote( self::PRENOM, '/' ) . '/u', '', $modele ) );
	}

	/**
	 * Les trois anneaux tracés autour du cercle (maquette). `pathLength`
	 * ramène chaque cercle à une longueur 1 : la feuille trace avec
	 * stroke-dashoffset de 1 à 0, sans mesurer.
	 */
	private static function traces(): string {
		return '<svg class="esw-contact-formulaire__traces" viewBox="0 0 1000 1000" aria-hidden="true" focusable="false">'
			. '<circle class="esw-contact-formulaire__trace" cx="440" cy="500" r="500" pathLength="1"></circle>'
			. '<circle class="esw-contact-formulaire__trace" cx="520" cy="470" r="490" pathLength="1"></circle>'
			. '<circle class="esw-contact-formulaire__trace" cx="560" cy="540" r="470" pathLength="1"></circle>'
			. '</svg>';
	}
}
