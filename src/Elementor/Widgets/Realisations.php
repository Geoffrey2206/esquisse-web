<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Realisations\Realisation;
use EsquisseWeb\Theme\Realisations\TypeRealisation;
use EsquisseWeb\Theme\Support\Fleche;
use EsquisseWeb\Theme\Support\PhotoRognee;

/**
 * Ruban des réalisations de l'accueil : des photos rondes qui défilent en
 * boucle ; au survol ou au focus, la pastille s'ouvre en carte teal (type,
 * nom, description, points forts, technologies, lien).
 *
 * Elementor gratuit ne sait ni faire défiler une piste en continu, ni
 * ouvrir une pastille en carte (ADR 0001). Les projets viennent du type de
 * contenu Réalisation (ADR 0003) : le widget ne règle que leur nombre et
 * les textes communs. L'en-tête de la section reste en widgets natifs.
 *
 * Le HTML ne porte que la liste des projets, une fois : realisations.js
 * la duplique pour la boucle (copies masquées aux technologies
 * d'assistance) et ajoute points, compteur et bouton de pause. Sans JS, en
 * mouvement réduit ou dans l'éditeur, la liste se fait défiler à la main.
 *
 * Sous SEUIL_RUBAN projets, le ruban répéterait le même projet côte à
 * côte : ils restent fixes et ouverts (esw-realisations--fixe), un seul en
 * carte large (--seul), deux en colonnes (--duo). Sans aucun projet, la
 * section entière est masquée sur le site (rendreVide()).
 *
 * is_dynamic_content() n'est pas surchargé (vrai par défaut) : le rendu
 * vient des réalisations, pas des réglages du widget. Mis en cache, il ne
 * suivrait pas une réalisation modifiée ou ajoutée.
 */
final class Realisations extends Widget_Base {

	/** Plafond du nombre de projets : la requête reste bornée. */
	private const NOMBRE_MAX = 9;

	/** Nombre de projets à partir duquel ils défilent en ruban. */
	private const SEUIL_RUBAN = 3;

	/** Angle de départ du premier arc, en degrés ; les suivants se répartissent sur le tour. */
	private const ARC_DEPART = -20;

	public function get_name(): string {
		return 'esw-realisations';
	}

	public function get_title(): string {
		return __( 'Réalisations de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-slider-push';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'réalisations', 'projets', 'portfolio', 'carrousel', 'défilement', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-realisations' ];
	}

	public function get_script_depends(): array {
		return [ 'esw-realisations' ];
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_projets', [ 'label' => __( 'Projets', 'esquisse-web' ) ] );

		$this->add_control(
			'nombre',
			[
				'label'       => __( 'Nombre de réalisations', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => self::NOMBRE_MAX,
				'default'     => 3,
				'description' => __( 'Les réalisations publiées, dans l\'ordre de leur attribut « Ordre » (menu Réalisations), puis les plus récentes. Chacune y a son titre, son extrait, sa photo mise en avant, son type, ses technologies et ses détails. Selon le nombre affiché : une, carte ouverte ; deux, deux cartes ; trois et plus, ruban qui défile. Aucune réalisation publiée : sur le site, tout le conteneur de premier niveau qui porte ce widget est masqué, avec ce qu\'il contient d\'autre.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'techno_texte',
			[
				'label'       => __( 'Avant les technologies', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Réalisé avec', 'esquisse-web' ),
				'description' => __( 'Suivi des technologies du projet : « Réalisé avec WordPress et WooCommerce ».', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->add_control(
			'lien_texte',
			[
				'label'       => __( 'Texte du lien', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Voir le projet', 'esquisse-web' ),
				'description' => __( 'Au bas de la carte ouverte, suivi d\'une flèche.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'secondes',
			[
				'label'       => __( 'Vitesse (secondes par projet)', 'esquisse-web' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 3,
				'max'         => 20,
				'step'        => 1,
				'default'     => 7,
				'description' => __( 'À partir de trois réalisations. Temps que met un projet à défiler de sa largeur et de l\'espace qui le suit. Plus la valeur est grande, plus le ruban est lent.', 'esquisse-web' ),
				'separator'   => 'before',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$projets = $this->projets( (int) ( $s['nombre'] ?? 3 ) );

		if ( [] === $projets ) {
			$this->rendreVide();
			return;
		}

		$n            = count( $projets );
		$techno_texte = trim( (string) ( $s['techno_texte'] ?? '' ) );
		$lien_texte   = trim( (string) ( $s['lien_texte'] ?? '' ) );
		$secondes     = max( 3, min( 20, (int) ( $s['secondes'] ?? 7 ) ) );

		$ruban   = $n >= self::SEUIL_RUBAN;
		$classes = 'esw-realisations';

		if ( ! $ruban ) {
			$classes .= ' esw-realisations--fixe';
			$classes .= 1 === $n ? ' esw-realisations--seul' : ' esw-realisations--duo';
		}

		printf(
			'<div class="%1$s" data-esw-secondes="%2$d"><div class="esw-realisations__fenetre"><ul class="esw-realisations__piste" role="list">',
			esc_attr( $classes ),
			(int) $secondes
		);

		foreach ( $projets as $rang => $projet ) {
			echo $this->carte( $projet, $rang, $n, $techno_texte, $lien_texte ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par carte().
		}

		echo '</ul></div>';

		// Sans suivi, realisations.js ne lance rien : les projets restent fixes.
		if ( $ruban ) {
			echo $this->suivi( $n ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par suivi().
		}

		echo '</div>';
	}

	/**
	 * Points, compteur et bouton de pause, masqués (hidden) tant que
	 * realisations.js n'a pas lancé le défilement : sans lui, ils ne
	 * suivraient rien.
	 *
	 * Points et compteur sont décoratifs : ils changent sans cesse, un
	 * lecteur d'écran les annoncerait en boucle. Le bouton est ce qui rend
	 * le mouvement automatique arrêtable (RGAA 13.8) ; son libellé, en texte
	 * masqué, est permuté par le script.
	 *
	 * @param int $n Nombre de projets.
	 */
	private function suivi( int $n ): string {
		return sprintf(
			'<div class="esw-realisations__suivi" hidden><span class="esw-realisations__reperes" aria-hidden="true">%1$s</span><span class="esw-realisations__compteur" aria-hidden="true">1 / %2$d</span><button type="button" class="esw-realisations__pause" data-esw-reprise="%3$s"><span class="esw-realisations__icone" aria-hidden="true"></span><span class="screen-reader-text">%4$s</span></button></div>',
			str_repeat( '<span class="esw-realisations__repere"></span>', $n ),
			(int) $n,
			esc_attr__( 'Reprendre le défilement des réalisations', 'esquisse-web' ),
			esc_html__( 'Mettre en pause le défilement des réalisations', 'esquisse-web' )
		);
	}

	/**
	 * Les réalisations publiées, dans l'ordre choisi par la cliente.
	 *
	 * @param int $nombre Nombre demandé, borné à NOMBRE_MAX.
	 *
	 * @return Realisation[]
	 */
	private function projets( int $nombre ): array {
		$requete = new \WP_Query(
			[
				'post_type'           => TypeRealisation::TYPE,
				'post_status'         => 'publish',
				'has_password'        => false,
				'posts_per_page'      => max( 1, min( self::NOMBRE_MAX, $nombre ) ),
				'orderby'             => [
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				],
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			]
		);

		// Les photos en une requête plutôt qu'une par carte.
		update_post_thumbnail_cache( $requete );

		return array_map( [ Realisation::class, 'depuis' ], $requete->posts );
	}

	/**
	 * Dans l'éditeur, quoi faire. Sur le site, un marqueur vide : la feuille
	 * masque la section qui le contient (en-tête et boutons annonceraient un
	 * ruban absent). Pas de filtre côté serveur sur le conteneur : Elementor
	 * met la page en cache, seul ce widget dynamique est rendu à chaque vue.
	 */
	private function rendreVide(): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="esw-realisations-absentes" hidden></div>';
			return;
		}

		printf(
			'<p class="esw-realisations__vide">%s</p>',
			esc_html__( 'Aucune réalisation publiée : ajoutez-en dans le menu Réalisations du tableau de bord.', 'esquisse-web' )
		);
	}

	/**
	 * Une pastille : le projet entier dans un lien. Le <a>, dans un <li>,
	 * peut contenir des blocs : le texte est un <div>, car un <h3> n'est pas
	 * permis dans un <span>.
	 *
	 * @param Realisation $projet       Le projet.
	 * @param int         $rang         Position dans la liste, à partir de 0.
	 * @param int         $n            Nombre de projets.
	 * @param string      $techno_texte Texte avant les technologies.
	 * @param string      $lien_texte   Texte du lien.
	 */
	private function carte( Realisation $projet, int $rang, int $n, string $techno_texte, string $lien_texte ): string {
		$points = [] === $projet->points_forts
			? ''
			: '<span class="esw-realisations__etiquettes">' . implode(
				'',
				array_map( static fn( string $p ): string => '<span class="esw-realisations__etiquette">' . esc_html( $p ) . '</span>', $projet->points_forts )
			) . '</span>';

		$technos = $projet->technologiesEnPhrase();
		$technos = '' === $technos ? '' : trim( $techno_texte . ' ' . $technos );

		// Décor : chaque arc part d'un angle différent, répartis sur le tour.
		// En style en ligne avec le cadrage, qui vient du contenu : ce sont
		// des valeurs par projet, pas des règles de mise en forme.
		$arc = self::ARC_DEPART + (int) round( $rang * 360 / $n );

		return sprintf(
			'<li class="esw-realisations__projet" data-esw-rang="%1$d"><a class="esw-realisations__carte" href="%2$s" style="%3$s"><span class="esw-realisations__cercle">%4$s<span class="esw-realisations__photo">%5$s</span></span><div class="esw-realisations__details">%6$s<h3 class="esw-realisations__nom">%7$s</h3>%8$s%9$s%10$s%11$s</div></a></li>',
			(int) $rang,
			esc_url( $projet->lien ),
			esc_attr( sprintf( '--esw-realisations-x: %1$d%%; --esw-realisations-y: %2$d%%; --esw-realisations-arc: %3$ddeg;', $projet->cadrage_x, $projet->cadrage_y, $arc ) ),
			$this->anneau(),
			$this->photo( $projet ),
			'' === $projet->badge ? '' : '<span class="esw-realisations__badge">' . esc_html( $projet->badge ) . '</span>',
			esc_html( $projet->nom ),
			'' === $projet->resume ? '' : '<span class="esw-realisations__resume">' . esc_html( $projet->resume ) . '</span>',
			$points,
			'' === $technos ? '' : '<span class="esw-realisations__technos">' . esc_html( $technos ) . '</span>',
			'' === $lien_texte ? '' : '<span class="esw-realisations__aller">' . esc_html( $lien_texte ) . ' <span aria-hidden="true">' . Fleche::DROITE . '</span></span>'
		);
	}

	/** Le cercle fin et l'arc orange, décoratifs. */
	private function anneau(): string {
		return '<svg class="esw-realisations__anneau" viewBox="0 0 200 200" aria-hidden="true" focusable="false">'
			. '<circle class="esw-realisations__trait" cx="100" cy="100" r="98"></circle>'
			. '<path class="esw-realisations__arc" d="M 100 4 A 96 96 0 0 1 183 52"></path>'
			. '</svg>';
	}

	/**
	 * Photo du projet, avec le texte alternatif de la médiathèque : une
	 * capture du site livré. Sous la ligne de flottaison : chargement
	 * différé, forcé.
	 *
	 * @param Realisation $projet Le projet.
	 */
	private function photo( Realisation $projet ): string {
		if ( ! $projet->image_id ) {
			return '';
		}

		// La photo remplit un cercle : en paysage, il en faut plus large que lui.
		$ratio = PhotoRognee::coefficient( $projet->image_id );

		return (string) wp_get_attachment_image(
			$projet->image_id,
			'medium_large',
			false,
			[
				'class'   => 'esw-realisations__image',
				// Cercle de 300 à 380 px ouvert, photo à 84 % de son diamètre.
				'sizes'   => sprintf( '(max-width: 767px) %1$dpx, %2$dpx', (int) ceil( 170 * $ratio ), (int) ceil( 330 * $ratio ) ),
				'loading' => 'lazy',
			]
		);
	}
}
