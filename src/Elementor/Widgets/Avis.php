<?php

declare( strict_types=1 );

namespace EsquisseWeb\Theme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;
use EsquisseWeb\Theme\Elementor\WidgetsManager;
use EsquisseWeb\Theme\Support\Fleche;

/**
 * Avis clients de l'accueil : note Google, carrousel de citations, liens
 * vers la fiche Google.
 *
 * Elementor gratuit n'a ni carrousel de témoignages ni note en étoiles
 * (ADR 0001). L'en-tête (surtitre, titre) reste en widgets natifs, dans le
 * même conteneur `esw-avis` : sur le site, le widget s'efface
 * (`display: contents`) et note, carrousel et liens prennent place dans la
 * grille du conteneur, à côté de l'en-tête.
 *
 * Aucun avis ni note par défaut (ADR 0002) : tout est saisi d'après la
 * fiche Google. Sans avis valide, la section entière est masquée sur le
 * site (ADR 0009, rendreVide()) ; sans note ou sans adresse, le bloc
 * correspondant n'est pas rendu.
 *
 * Le HTML porte tous les avis à la suite : avis.js les superpose en
 * carrousel et ajoute compteur, barre et boutons. Sans JS ou dans
 * l'éditeur, ils restent lisibles les uns sous les autres.
 *
 * is_dynamic_content() n'est pas surchargé : l'ancienneté d'un avis
 * (« il y a 2 semaines ») se calcule à chaque affichage.
 */
final class Avis extends Widget_Base {

	use CibleLien;

	/** Plafond des avis rendus : au-delà, le carrousel ne se parcourt plus. */
	private const AVIS_MAX = 12;

	public function get_name(): string {
		return 'esw-avis';
	}

	public function get_title(): string {
		return __( 'Avis de l\'accueil', 'esquisse-web' );
	}

	public function get_icon(): string {
		return 'eicon-testimonial-carousel';
	}

	public function get_categories(): array {
		return [ WidgetsManager::CATEGORIE ];
	}

	public function get_keywords(): array {
		return [ 'avis', 'témoignages', 'google', 'note', 'étoiles', 'carrousel', 'accueil' ];
	}

	public function get_style_depends(): array {
		return [ 'esw-avis' ];
	}

	public function get_script_depends(): array {
		// esw-apparition : les classes sont rendues ici, AssetsManager ne les voit pas dans les données.
		return [ 'esw-avis', 'esw-apparition' ];
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_avis', [ 'label' => __( 'Avis', 'esquisse-web' ) ] );

		$repeteur = new Repeater();

		$repeteur->add_control(
			'citation',
			[
				'label'       => __( 'Citation', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'description' => __( 'Le texte de l\'avis, tel que publié sur Google.', 'esquisse-web' ),
			]
		);

		$repeteur->add_control(
			'nom',
			[
				'label'       => __( 'Nom', 'esquisse-web' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Tel qu\'affiché sur Google, par exemple « Claire M. ».', 'esquisse-web' ),
			]
		);

		$repeteur->add_control(
			'activite',
			[
				'label' => __( 'Activité', 'esquisse-web' ),
				'type'  => Controls_Manager::TEXT,
			]
		);

		$repeteur->add_control(
			'date',
			[
				'label'          => __( 'Date de publication', 'esquisse-web' ),
				'type'           => Controls_Manager::DATE_TIME,
				'picker_options' => [ 'enableTime' => false ],
				'description'    => __( 'Affichée en ancienneté : « il y a 2 semaines ».', 'esquisse-web' ),
			]
		);

		$repeteur->add_control(
			'note',
			[
				'label'   => __( 'Note', 'esquisse-web' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					''  => __( '— Choisir —', 'esquisse-web' ),
					'5' => '5',
					'4' => '4',
					'3' => '3',
					'2' => '2',
					'1' => '1',
				],
				'default' => '',
			]
		);

		$this->add_control(
			'avis',
			[
				'label'       => __( 'Avis', 'esquisse-web' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeteur->get_controls(),
				'default'     => [],
				'title_field' => '{{{ nom || "—" }}}',
				'description' => __( 'Un avis sans citation, sans nom ou sans note n\'est pas affiché. Aucun avis affiché : sur le site, tout le conteneur de premier niveau qui porte ce widget est masqué, en-tête compris.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'secondes',
			[
				'label'   => __( 'Secondes par avis', 'esquisse-web' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 4,
				'max'     => 20,
				'step'    => 1,
				'default' => 8,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_note', [ 'label' => __( 'Note Google', 'esquisse-web' ) ] );

		$this->add_control(
			'note_aide',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => esc_html__( 'À recopier depuis la fiche Google. Tant que l\'un des deux champs est vide, la note n\'est pas affichée.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'moyenne',
			[
				'label' => __( 'Note moyenne', 'esquisse-web' ),
				'type'  => Controls_Manager::NUMBER,
				'min'   => 1,
				'max'   => 5,
				'step'  => 0.1,
			]
		);

		$this->add_control(
			'nombre',
			[
				'label' => __( 'Nombre d\'avis', 'esquisse-web' ),
				'type'  => Controls_Manager::NUMBER,
				'min'   => 1,
				'step'  => 1,
			]
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_liens', [ 'label' => __( 'Liens', 'esquisse-web' ) ] );

		$this->add_control(
			'liens_aide',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => esc_html__( 'Adresses de la fiche Google. Un lien sans adresse n\'est pas affiché.', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien_tous',
			[
				'label' => __( 'Lire tous les avis', 'esquisse-web' ),
				'type'  => Controls_Manager::URL,
			]
		);

		$this->add_control(
			'lien_tous_texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Lire tous les avis', 'esquisse-web' ),
			]
		);

		$this->add_control(
			'lien_laisser',
			[
				'label'     => __( 'Laisser un avis', 'esquisse-web' ),
				'type'      => Controls_Manager::URL,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'lien_laisser_texte',
			[
				'label'   => __( 'Texte', 'esquisse-web' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Laisser un avis', 'esquisse-web' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$avis = $this->avisValides( is_array( $s['avis'] ?? null ) ? $s['avis'] : [] );

		if ( [] === $avis ) {
			$this->rendreVide();
			return;
		}

		echo $this->note( $s['moyenne'] ?? '', $s['nombre'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par note().
		echo $this->carrousel( $avis, (int) ( $s['secondes'] ?? 8 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par carrousel().
		echo $this->liens( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- assemblé et échappé par liens().
	}

	/**
	 * Dans l'éditeur, quoi faire. Sur le site, un marqueur vide : la feuille
	 * masque la section qui le contient (un en-tête « Ce que mes clients en
	 * disent » sans aucun avis n'a rien à montrer). Pas de filtre côté
	 * serveur sur le conteneur : Elementor met la page en cache, seul ce
	 * widget dynamique est rendu à chaque vue — le premier avis saisi
	 * réaffiche la section sans purge.
	 */
	private function rendreVide(): void {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<div class="esw-avis-absents" hidden></div>';
			return;
		}

		printf(
			'<p class="esw-avis__vide">%s</p>',
			esc_html__( 'Aucun avis complet (citation, nom et note) : la section est masquée sur le site. Ajoutez un avis de la fiche Google dans ce widget.', 'esquisse-web' )
		);
	}

	/**
	 * Les avis complets (citation, nom, note), bornés à AVIS_MAX.
	 *
	 * @param array<int, mixed> $saisis Lignes du répéteur.
	 *
	 * @return array<int, array{citation: string, nom: string, activite: string, date: string, note: int}>
	 */
	private function avisValides( array $saisis ): array {
		$avis = [];

		foreach ( $saisis as $ligne ) {
			if ( ! is_array( $ligne ) ) {
				continue;
			}

			$citation = trim( (string) ( $ligne['citation'] ?? '' ) );
			$nom      = trim( (string) ( $ligne['nom'] ?? '' ) );
			$note     = (int) ( $ligne['note'] ?? 0 );

			if ( '' === $citation || '' === $nom || $note < 1 || $note > 5 ) {
				continue;
			}

			$avis[] = [
				'citation' => $citation,
				'nom'      => $nom,
				'activite' => trim( (string) ( $ligne['activite'] ?? '' ) ),
				'date'     => (string) ( $ligne['date'] ?? '' ),
				'note'     => $note,
			];

			if ( count( $avis ) >= self::AVIS_MAX ) {
				break;
			}
		}

		return $avis;
	}

	/**
	 * Note moyenne de la fiche Google : chiffre, étoiles remplies à
	 * proportion, légende. Rien si la moyenne ou le nombre manque.
	 *
	 * @param mixed $moyenne Note saisie, de 1 à 5.
	 * @param mixed $nombre  Nombre d'avis saisi.
	 */
	private function note( mixed $moyenne, mixed $nombre ): string {
		$moyenne = is_numeric( $moyenne ) ? round( (float) $moyenne, 1 ) : 0.0;
		$nombre  = is_numeric( $nombre ) ? (int) $nombre : 0;

		if ( $moyenne < 1 || $moyenne > 5 || $nombre < 1 ) {
			return '';
		}

		return sprintf(
			'<div class="esw-avis__note esw-apparition" data-esw-delai="60"><p class="esw-avis__moyenne"><span class="esw-avis__chiffre">%1$s</span><span class="screen-reader-text"> %2$s</span>%3$s<span class="esw-avis__legende">%4$s</span></p></div>',
			esc_html( number_format_i18n( $moyenne, 1 ) ),
			esc_html__( 'sur 5.', 'esquisse-web' ),
			$this->etoiles( $moyenne, 'esw-avis__etoiles esw-avis__etoiles--grandes', '' ),
			esc_html(
				sprintf(
					/* translators: %s : nombre d'avis publiés sur Google. */
					_n( 'Note moyenne sur %s avis publié sur Google', 'Note moyenne sur %s avis publiés sur Google', $nombre, 'esquisse-web' ),
					number_format_i18n( $nombre )
				)
			)
		);
	}

	/**
	 * Cinq étoiles grises, recouvertes d'orange à proportion de la note.
	 *
	 * @param float  $note     Note, de 1 à 5.
	 * @param string $classes  Classes du bloc.
	 * @param string $libelle  Nom accessible ; vide, le bloc est décoratif.
	 */
	private function etoiles( float $note, string $classes, string $libelle ): string {
		$accessibilite = '' === $libelle
			? ' aria-hidden="true"'
			: ' role="img" aria-label="' . esc_attr( $libelle ) . '"';

		return sprintf(
			'<span class="%1$s" style="--esw-avis-note: %2$s"%3$s>★★★★★</span>',
			esc_attr( $classes ),
			esc_attr( (string) ( $note / 5 ) ),
			$accessibilite
		);
	}

	/**
	 * Le carrousel : les avis à la suite, puis le suivi (compteur, barre,
	 * boutons) masqué tant que avis.js ne l'a pas lancé.
	 *
	 * @param array<int, array{citation: string, nom: string, activite: string, date: string, note: int}> $avis     Avis valides.
	 * @param int                                                                                         $secondes Durée d'un avis.
	 */
	private function carrousel( array $avis, int $secondes ): string {
		$n          = count( $avis );
		$diapos     = '';
		$maintenant = new \DateTimeImmutable( 'now', wp_timezone() );

		foreach ( $avis as $rang => $un ) {
			$diapos .= $this->diapo( $un, $rang, $n, $maintenant );
		}

		$suivi = 1 === $n ? '' : $this->suivi( $n );

		return sprintf(
			'<div class="esw-avis__carrousel esw-apparition" data-esw-delai="120" data-esw-secondes="%1$d" role="region" aria-roledescription="%2$s" aria-label="%3$s"><span class="esw-avis__guillemet" aria-hidden="true">“</span><div class="esw-avis__diapos">%4$s</div>%5$s</div>',
			max( 4, min( 20, $secondes ) ),
			esc_attr__( 'carrousel', 'esquisse-web' ),
			esc_attr__( 'Avis clients', 'esquisse-web' ),
			$diapos,
			$suivi
		);
	}

	/**
	 * Un avis : citation, puis auteur (initiale dans un anneau, nom,
	 * activité et ancienneté, source et note).
	 *
	 * @param array{citation: string, nom: string, activite: string, date: string, note: int} $avis       L'avis.
	 * @param int                                                                             $rang       Position, à partir de 0.
	 * @param int                                                                             $n          Nombre d'avis.
	 * @param \DateTimeImmutable                                                              $maintenant Maintenant, fuseau du site.
	 */
	private function diapo( array $avis, int $rang, int $n, \DateTimeImmutable $maintenant ): string {
		$details = array_filter( [ $avis['activite'], $this->anciennete( $avis['date'], $maintenant ) ] );
		$details = [] === $details
			? ''
			: '<span class="esw-avis__details">' . esc_html( implode( ' · ', $details ) ) . '</span>';

		$initiale = mb_strtoupper( mb_substr( $avis['nom'], 0, 1 ) );

		return sprintf(
			'<figure class="esw-avis__avis" role="group" aria-roledescription="%9$s" aria-label="%1$s"><blockquote class="esw-avis__citation"><p>%2$s</p></blockquote><figcaption class="esw-avis__auteur"><span class="esw-avis__avatar" aria-hidden="true">%3$s<span class="esw-avis__initiale">%4$s</span></span><span class="esw-avis__identite"><strong class="esw-avis__nom">%5$s</strong>%6$s<span class="esw-avis__source"><span class="esw-avis__google" aria-hidden="true">G</span>%7$s%8$s</span></span></figcaption></figure>',
			esc_attr(
				sprintf(
					/* translators: 1 : rang de l'avis, 2 : nombre d'avis. Précédé du rôle « avis » à la lecture. */
					__( '%1$d sur %2$d', 'esquisse-web' ),
					$rang + 1,
					$n
				)
			),
			nl2br( esc_html( $avis['citation'] ), false ),
			$this->anneau(),
			esc_html( $initiale ),
			esc_html( $avis['nom'] ),
			$details,
			esc_html__( 'Publié sur Google', 'esquisse-web' ),
			$this->etoiles(
				(float) $avis['note'],
				'esw-avis__etoiles',
				sprintf(
					/* translators: %d : note de l'avis. */
					_n( '%d étoile sur 5', '%d étoiles sur 5', $avis['note'], 'esquisse-web' ),
					$avis['note']
				)
			),
			esc_attr__( 'avis', 'esquisse-web' )
		);
	}

	/**
	 * « il y a 2 semaines », d'après la date saisie (un jour, sans heure),
	 * dans le fuseau du site. « aujourd'hui » le jour même : une durée en
	 * heures depuis minuit serait une fausse précision. Vide sans date ou
	 * pour une date à venir.
	 *
	 * @param string             $date       Date du contrôle (AAAA-MM-JJ, heure ignorée).
	 * @param \DateTimeImmutable $maintenant Maintenant, fuseau du site.
	 */
	private function anciennete( string $date, \DateTimeImmutable $maintenant ): string {
		$jour = '' === $date ? false : \DateTimeImmutable::createFromFormat( '!Y-m-d', substr( $date, 0, 10 ), wp_timezone() );

		if ( false === $jour || $jour > $maintenant ) {
			return '';
		}

		if ( $jour->format( 'Y-m-d' ) === $maintenant->format( 'Y-m-d' ) ) {
			return __( 'aujourd’hui', 'esquisse-web' );
		}

		return sprintf(
			/* translators: %s : durée, par exemple « 2 semaines ». */
			__( 'il y a %s', 'esquisse-web' ),
			human_time_diff( $jour->getTimestamp(), $maintenant->getTimestamp() )
		);
	}

	/** Anneau teal et arc orange autour de l'initiale ; l'arc tourne quand l'avis s'affiche. */
	private function anneau(): string {
		return '<svg class="esw-avis__anneau" viewBox="0 0 66 66" focusable="false"><circle cx="33" cy="33" r="32" /><path d="M 33 1 A 32 32 0 0 1 61 17" /></svg>';
	}

	/**
	 * Compteur, barre de progression et boutons, masqués (hidden) jusqu'au
	 * lancement par avis.js. Compteur et barre sont décoratifs : ils
	 * changent sans cesse. Le bouton pause rend le défilement automatique
	 * arrêtable (RGAA 13.8) ; son libellé est permuté par le script.
	 *
	 * @param int $n Nombre d'avis.
	 */
	private function suivi( int $n ): string {
		return sprintf(
			'<div class="esw-avis__suivi" hidden><span class="esw-avis__compteur" aria-hidden="true">01 / %1$02d</span><span class="esw-avis__barre" aria-hidden="true"><span class="esw-avis__progression"></span></span><span class="esw-avis__boutons"><button type="button" class="esw-avis__bouton esw-avis__bouton--pause" data-esw-reprise="%2$s"><span class="esw-avis__icone" aria-hidden="true"></span><span class="screen-reader-text">%3$s</span></button><button type="button" class="esw-avis__bouton esw-avis__bouton--precedent" aria-label="%4$s"><span aria-hidden="true">‹</span></button><button type="button" class="esw-avis__bouton esw-avis__bouton--suivant" aria-label="%5$s"><span aria-hidden="true">›</span></button></span></div>',
			$n,
			esc_attr__( 'Reprendre le défilement des avis', 'esquisse-web' ),
			esc_html__( 'Mettre en pause le défilement des avis', 'esquisse-web' ),
			esc_attr__( 'Avis précédent', 'esquisse-web' ),
			esc_attr__( 'Avis suivant', 'esquisse-web' )
		);
	}

	/**
	 * Liens vers la fiche Google, ceux qui ont une adresse.
	 *
	 * @param array<string, mixed> $s Réglages du widget.
	 */
	private function liens( array $s ): string {
		$liens = '';

		foreach ( [ 'tous', 'laisser' ] as $cle ) {
			$lien  = is_array( $s[ 'lien_' . $cle ] ?? null ) ? $s[ 'lien_' . $cle ] : [];
			$url   = (string) ( $lien['url'] ?? '' );
			$texte = trim( (string) ( $s[ 'lien_' . $cle . '_texte' ] ?? '' ) );

			if ( '' === $url || '' === $texte ) {
				continue;
			}

			$liens .= sprintf(
				'<a class="esw-avis__lien esw-avis__lien--%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
				esc_attr( $cle ),
				esc_url( $url ),
				$this->attributsCibleLien( $lien ),
				esc_html( $texte ),
				'tous' === $cle ? '<span class="esw-avis__fleche" aria-hidden="true"> ' . Fleche::DROITE . '</span>' : ''
			);
		}

		return '' === $liens ? '' : '<div class="esw-avis__liens esw-apparition" data-esw-delai="120">' . $liens . '</div>';
	}
}
