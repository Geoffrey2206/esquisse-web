<?php
/**
 * Applique la charte Esquisse Web au kit Elementor actif.
 *
 * Usage :
 *   node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=<ID admin>
 *
 * Le kit fait autorité sur couleurs et polices : variables.css n'en est que le
 * reflet. Ce script pose la charte (« Direction artistique », tokens.json) là
 * où Elementor la lit : couleurs et typographies globales, styles du thème
 * (corps, liens, titres, boutons), largeur de contenu.
 *
 * Rejouable : les couleurs et typographies globales sont fusionnées par
 * identifiant. Un élément de la charte est remis exactement à ses valeurs,
 * y compris s'il a été retouché dans Elementor ; ceux ajoutés à la main sont
 * gardés tels quels. Les réglages du thème (titres, boutons…) : chaque clé
 * posée ici est écrasée, les autres restent. Une clé retirée de ce script
 * reste donc en base, à effacer dans Elementor.
 *
 * Écrit par Kit::update_settings(), jamais par la méta directe, puis purge le
 * CSS généré. --user est obligatoire : sans utilisateur courant, Elementor
 * n'enregistre rien et ne le signale pas.
 *
 * Sans effet hors de WP-CLI, même appelé par URL.
 *
 * @package EsquisseWeb\Theme
 */

if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

/**
 * Couleurs de la charte. Système : les quatre rôles qu'Elementor propose
 * partout. Personnalisées : le reste de la palette, sous des identifiants
 * lisibles (--e-global-color-creme…).
 *
 * Contrastes sur fond-creme (tokens.json) : teal 7,1:1, vert-sauge 4,5:1,
 * encre 15:1, gris-texte 5,3:1. Orange, menthe et sauge pâle ne portent jamais
 * de texte sur fond clair.
 *
 * @return array{system: array<int, array<string, string>>, custom: array<int, array<string, string>>}
 */
function esw_charte_couleurs(): array {
	return [
		'system' => [
			[
				'_id'   => 'primary',
				'title' => 'Teal profond',
				'color' => '#066057',
			],
			[
				'_id'   => 'secondary',
				'title' => 'Vert sauge',
				'color' => '#318067',
			],
			[
				'_id'   => 'text',
				'title' => 'Encre',
				'color' => '#22231F',
			],
			[
				'_id'   => 'accent',
				'title' => 'Orange terre',
				'color' => '#E1814C',
			],
		],
		'custom' => [
			[
				'_id'   => 'creme',
				'title' => 'Fond crème',
				'color' => '#FAF9F5',
			],
			[
				'_id'   => 'fondsauge',
				'title' => 'Fond sauge',
				'color' => '#F4F6EF',
			],
			[
				'_id'   => 'blanc',
				'title' => 'Fond blanc',
				'color' => '#FFFFFF',
			],
			[
				'_id'   => 'saugepale',
				'title' => 'Sauge pâle',
				'color' => '#C9D1A5',
			],
			[
				'_id'   => 'gris',
				'title' => 'Gris texte',
				'color' => '#5B6B67',
			],
			[
				'_id'   => 'filet',
				'title' => 'Filet',
				'color' => '#E5E3DC',
			],
			[
				'_id'   => 'menthe',
				'title' => 'Vert menthe',
				'color' => '#4BC1A0',
			],
			[
				'_id'   => 'rouge',
				'title' => 'Rouge terre (alertes)',
				'color' => '#D05657',
			],
		],
	];
}

/**
 * Un style de texte global, en EB Garamond.
 *
 * @param string               $id     Identifiant (--e-global-typography-<id>-…).
 * @param string               $title  Nom affiché dans Elementor.
 * @param string               $weight Graisse : 400 ou 700, les seules servies.
 * @param array<string, mixed> $extra  Taille, interligne, style, casse.
 * @return array<string, mixed>
 */
function esw_charte_style( string $id, string $title, string $weight, array $extra = [] ): array {
	return [
		'_id'                    => $id,
		'title'                  => $title,
		'typography_typography'  => 'custom',
		'typography_font_family' => 'EB Garamond',
		'typography_font_weight' => $weight,
	] + $extra;
}

/**
 * Typographies de la charte, tailles relevées sur la maquette Accueil v5.
 *
 * @return array{system: array<int, array<string, mixed>>, custom: array<int, array<string, mixed>>}
 */
function esw_charte_typographies(): array {
	$px     = static fn( float $taille ): array => [
		'unit' => 'px',
		'size' => $taille,
	];
	$em     = static fn( float $taille ): array => [
		'unit' => 'em',
		'size' => $taille,
	];
	$fluide = static fn( string $clamp ): array => [
		'unit' => 'custom',
		'size' => $clamp,
	];

	return [
		'system' => [
			esw_charte_style( 'primary', 'Titres', '700', [ 'typography_line_height' => $em( 1.06 ) ] ),
			esw_charte_style(
				'secondary',
				'Promesse',
				'400',
				[
					'typography_font_style'  => 'italic',
					'typography_line_height' => $em( 1.4 ),
				]
			),
			esw_charte_style(
				'text',
				'Texte',
				'400',
				[
					'typography_font_size'        => $px( 18 ),
					'typography_font_size_mobile' => $px( 17 ),
					'typography_line_height'      => $em( 1.5 ),
				]
			),
			esw_charte_style(
				'accent',
				'Boutons',
				'700',
				[
					'typography_font_size'   => $px( 17 ),
					'typography_line_height' => $em( 1.2 ),
				]
			),
		],
		'custom' => [
			esw_charte_style(
				'display',
				'Titre hero',
				'700',
				[
					'typography_font_size'        => $fluide( 'clamp(42px, 6.2vw, 86px)' ),
					'typography_font_size_mobile' => $fluide( 'clamp(46px, 13vw, 60px)' ),
					'typography_line_height'      => $em( 1 ),
				]
			),
			esw_charte_style(
				'titresection',
				'Titre de section',
				'700',
				[
					'typography_font_size'   => $fluide( 'clamp(34px, 4.6vw, 56px)' ),
					'typography_line_height' => $em( 1.06 ),
				]
			),
			esw_charte_style(
				'titrecarte',
				'Titre de carte',
				'700',
				[
					'typography_font_size'        => $px( 28 ),
					'typography_font_size_mobile' => $px( 25 ),
					'typography_line_height'      => $em( 1.15 ),
				]
			),
			esw_charte_style(
				'surtitre',
				'Surtitre',
				'400',
				[
					'typography_font_size'      => $px( 14 ),
					'typography_text_transform' => 'uppercase',
					'typography_letter_spacing' => $em( 0.2 ),
					'typography_line_height'    => $em( 1.4 ),
				]
			),
			esw_charte_style(
				'legende',
				'Légende',
				'400',
				[
					'typography_font_size'   => $px( 14 ),
					'typography_line_height' => $px( 20 ),
				]
			),
		],
	];
}

/**
 * Styles du thème rattachés aux globaux : changer une couleur globale dans
 * Elementor les suit.
 *
 * @return array<string, mixed>
 */
function esw_charte_styles_theme(): array {
	$couleur = static fn( string $id ): string => 'globals/colors?id=' . $id;
	$texte   = static fn( string $id ): string => 'globals/typography?id=' . $id;
	$pilule  = [
		'unit'     => 'px',
		'top'      => '999',
		'right'    => '999',
		'bottom'   => '999',
		'left'     => '999',
		'isLinked' => true,
	];

	$globaux = [
		'body_color'                    => $couleur( 'text' ),
		'body_typography_typography'    => $texte( 'text' ),
		'body_background_color'         => $couleur( 'creme' ),
		'link_normal_color'             => $couleur( 'primary' ),
		'link_hover_color'              => $couleur( 'secondary' ),
		'h1_typography_typography'      => $texte( 'display' ),
		'h2_typography_typography'      => $texte( 'titresection' ),
		'h3_typography_typography'      => $texte( 'titrecarte' ),
		'h4_typography_typography'      => $texte( 'primary' ),
		'h5_typography_typography'      => $texte( 'primary' ),
		'h6_typography_typography'      => $texte( 'primary' ),
		'button_typography_typography'  => $texte( 'accent' ),
		'button_text_color'             => $couleur( 'creme' ),
		'button_background_color'       => $couleur( 'primary' ),
		// Survol : encre sur orange, 5,6:1. Le crème sur orange (2,7:1) ne
		// passe pas, même en gros caractères gras.
		'button_hover_text_color'       => $couleur( 'text' ),
		'button_hover_background_color' => $couleur( 'accent' ),
	];

	foreach ( [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ] as $titre ) {
		$globaux[ $titre . '_color' ] = $couleur( 'primary' );
	}

	return [
		'__globals__'                        => $globaux,
		'body_background_background'         => 'classic',
		'button_background_background'       => 'classic',
		'button_hover_background_background' => 'classic',
		'button_border_radius'               => $pilule,
		'button_hover_border_radius'         => $pilule,
		'button_padding'                     => [
			'unit'     => 'px',
			'top'      => '12',
			'right'    => '22',
			'bottom'   => '12',
			'left'     => '22',
			'isLinked' => false,
		],
		// Largeur de contenu de la maquette.
		'container_width'                    => [
			'unit' => 'px',
			'size' => 1240,
		],
	];
}

/**
 * Fusionne par _id : les éléments de la charte remplacent leur homonyme à sa
 * place, les autres sont gardés, les nouveaux ajoutés à la fin.
 *
 * L'ordre compte : update_settings() fusionne par position
 * (array_replace_recursive), la liste rendue doit donc prolonger l'existante.
 *
 * @param array<int, array<string, mixed>> $existants Éléments du kit.
 * @param array<int, array<string, mixed>> $charte    Éléments de la charte.
 * @return array<int, array<string, mixed>>
 */
function esw_charte_fusion( array $existants, array $charte ): array {
	$par_id = array_column( $charte, null, '_id' );
	$liste  = [];

	foreach ( $existants as $element ) {
		$id = $element['_id'] ?? '';

		if ( isset( $par_id[ $id ] ) ) {
			// update_settings() remplace clé par clé : une clé retouchée dans
			// Elementor et absente de la charte (une taille tablette, un
			// style) survivrait. La vider remet l'élément à la charte.
			$liste[] = array_replace( array_fill_keys( array_keys( $element ), '' ), $par_id[ $id ] );
			unset( $par_id[ $id ] );
		} else {
			$liste[] = $element;
		}
	}

	return array_merge( $liste, array_values( $par_id ) );
}

/** Point d'entrée. */
function esw_charte_appliquer(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		WP_CLI::error( 'Lancer avec --user=<ID d\'un administrateur> : sans utilisateur, Elementor n\'enregistre rien.' );
	}

	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		WP_CLI::error( 'Elementor n\'est pas actif.' );
	}

	$kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit();

	if ( ! $kit || ! $kit->get_id() ) {
		WP_CLI::error( 'Aucun kit Elementor actif.' );
	}

	$actuels      = $kit->get_settings();
	$couleurs     = esw_charte_couleurs();
	$typographies = esw_charte_typographies();

	$kit->update_settings(
		[
			'system_colors'     => esw_charte_fusion( $actuels['system_colors'] ?? [], $couleurs['system'] ),
			'custom_colors'     => esw_charte_fusion( $actuels['custom_colors'] ?? [], $couleurs['custom'] ),
			'system_typography' => esw_charte_fusion( $actuels['system_typography'] ?? [], $typographies['system'] ),
			'custom_typography' => esw_charte_fusion( $actuels['custom_typography'] ?? [], $typographies['custom'] ),
		] + esw_charte_styles_theme()
	);

	// Sans ces deux options, chaque widget reprend une couleur et une police
	// globales par défaut, qui passent devant les styles du thème posés
	// ci-dessus : un bouton neuf prend l'accent en fond (crème sur orange,
	// 2,7:1) au lieu du style Boutons du kit. Elementor > Réglages > Général.
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );

	// Le CSS du kit et des pages est régénéré à la prochaine visite.
	\Elementor\Plugin::$instance->files_manager->clear_cache();

	$relu = \Elementor\Plugin::$instance->documents->get( $kit->get_id(), false )->get_settings();

	WP_CLI::success(
		sprintf(
			'Kit %d : %d couleurs, %d typographies globales. Couleurs et polices par défaut d\'Elementor désactivées. CSS Elementor purgé.',
			$kit->get_id(),
			count( $relu['system_colors'] ?? [] ) + count( $relu['custom_colors'] ?? [] ),
			count( $relu['system_typography'] ?? [] ) + count( $relu['custom_typography'] ?? [] )
		)
	);
}

esw_charte_appliquer();
