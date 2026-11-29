<?php
/**
 * Lecture filtrée des données Elementor d'une page.
 *
 * Le JSON brut de `_elementor_data` pèse souvent plus de 100 ko. Ce script n'en
 * sort que l'arbre, ou les réglages demandés : de quoi trouver un élément et
 * lire ses valeurs sans tout charger.
 *
 *   node bin/wp-local.mjs eval-file bin/elementor-dump.php <cible> [filtres]
 *
 * Cible : un identifiant, un chemin de page (« contact », « services/ceremonie »),
 * ou « tout » pour parcourir les contenus Elementor publiés (100 au plus).
 *
 * Filtres, combinables (tous doivent correspondre) :
 *   classe=<css>   css_classes de l'élément contient <css>
 *   widget=<type>  widgetType (heading, image, button, text-editor…)
 *   id=<id>        un élément précis
 *   texte=<mot>    un réglage de l'élément contient <mot>
 *   cles=<a,b>     réglages affichés : clés commençant par a ou b, « * » pour tous
 *
 * Sous Git Bash, une valeur qui commence par « / » (texte=/contact/) est
 * convertie en chemin Windows : préfixer la commande de MSYS_NO_PATHCONV=1.
 *
 * Sans filtre ni cles : l'arbre seul (type, identifiant, classes). Avec un
 * filtre sans cles : tous les réglages non vides des éléments retenus.
 *
 * Outil de développement, en lecture seule, à laisser hors du paquet de
 * déploiement. Sans effet hors de WP-CLI, même appelé par URL.
 *
 * @package EsquisseWeb\Theme
 */

if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

/**
 * Point d'entrée : WP-CLI fournit les arguments positionnels dans $args.
 *
 * @param string[] $arguments Cible, puis filtres cle=valeur.
 */
function esw_elementor_dump( array $arguments ): void {
	$cible = array_shift( $arguments );
	if ( null === $cible || '' === $cible ) {
		WP_CLI::error( 'usage : eval-file bin/elementor-dump.php <id|chemin|tout> [classe=…] [widget=…] [id=…] [texte=…] [cles=…]' );
	}

	$filtres = [];
	foreach ( $arguments as $argument ) {
		[ $cle, $valeur ] = array_pad( explode( '=', $argument, 2 ), 2, '' );
		if ( ! in_array( $cle, [ 'classe', 'widget', 'id', 'texte', 'cles' ], true ) ) {
			WP_CLI::error( "filtre inconnu : {$cle}" );
		}
		if ( '' === $valeur ) {
			WP_CLI::error( "filtre vide : {$cle}=" );
		}
		$filtres[ $cle ] = $valeur;
	}
	$cles = isset( $filtres['cles'] ) ? array_filter( explode( ',', $filtres['cles'] ) ) : null;
	unset( $filtres['cles'] );

	foreach ( esw_elementor_dump_contenus( $cible ) as $contenu ) {
		$donnees = json_decode( (string) get_post_meta( $contenu->ID, '_elementor_data', true ), true );
		if ( ! is_array( $donnees ) ) {
			continue;
		}
		$lignes = [];
		esw_elementor_dump_parcourir( $donnees, $filtres, $cles, 0, $lignes );
		if ( $lignes ) {
			WP_CLI::line( "== {$contenu->ID} {$contenu->post_type} « {$contenu->post_title} »" );
			array_map( [ WP_CLI::class, 'line' ], $lignes );
		}
	}
}

/**
 * Contenus visés : un seul, ou tous ceux qu'Elementor édite.
 *
 * @param string $cible Identifiant, chemin de page ou « tout ».
 * @return WP_Post[]
 */
function esw_elementor_dump_contenus( string $cible ): array {
	if ( 'tout' === $cible ) {
		$requete = new WP_Query(
			[
				'post_type'      => [ ...get_post_types( [ 'public' => true ] ), 'elementor_library' ], // « any » écarte les modèles Elementor.
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'meta_key'       => '_elementor_data', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- outil CLI ponctuel.
				'no_found_rows'  => true,
			]
		);
		if ( 100 === count( $requete->posts ) ) {
			WP_CLI::warning( 'limite de 100 contenus atteinte : le résultat peut être incomplet.' );
		}
		return $requete->posts;
	}

	$contenu = ctype_digit( $cible ) ? get_post( (int) $cible ) : get_page_by_path( $cible, OBJECT, [ 'page', 'post', 'elementor_library' ] );
	if ( ! $contenu instanceof WP_Post ) {
		WP_CLI::error( "aucun contenu pour « {$cible} »" );
	}
	return [ $contenu ];
}

/**
 * Parcourt l'arbre et collecte une ligne par élément retenu.
 *
 * Sans filtre, tout élément est retenu et l'arbre est indenté. Avec un filtre,
 * seuls les éléments correspondants sortent, précédés du chemin de leurs ancêtres.
 *
 * @param array<int, array<string, mixed>> $elements Éléments d'un niveau.
 * @param array<string, string>            $filtres  Filtres actifs.
 * @param string[]|null                    $cles     Préfixes des réglages à afficher.
 * @param int                              $niveau   Profondeur courante.
 * @param string[]                         $lignes   Sortie, par référence.
 * @param string[]                         $chemin   Identifiants des ancêtres.
 */
function esw_elementor_dump_parcourir( array $elements, array $filtres, ?array $cles, int $niveau, array &$lignes, array $chemin = [] ): void {
	foreach ( $elements as $element ) {
		$reglages = is_array( $element['settings'] ?? null ) ? $element['settings'] : [];
		$type     = $element['widgetType'] ?? $element['elType'] ?? '?';
		$id       = (string) ( $element['id'] ?? '?' );
		$classes  = (string) ( $reglages['css_classes'] ?? '' );

		if ( esw_elementor_dump_retenu( $type, $id, $classes, $reglages, $filtres ) ) {
			$entete   = $filtres
				? ( $chemin ? implode( ' > ', $chemin ) . ' > ' : '' ) . "{$type} {$id}"
				: str_repeat( '  ', $niveau ) . "{$type} {$id}";
			$lignes[] = $entete . ( '' !== $classes ? " [{$classes}]" : '' );

			$a_afficher = null !== $cles ? $cles : ( $filtres ? [ '*' ] : [] );
			foreach ( esw_elementor_dump_reglages( $reglages, $a_afficher ) as $cle => $valeur ) {
				$lignes[] = str_repeat( '  ', $filtres ? 1 : $niveau + 1 ) . "· {$cle} = {$valeur}";
			}
		}

		if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
			esw_elementor_dump_parcourir( $element['elements'], $filtres, $cles, $niveau + 1, $lignes, [ ...$chemin, $id ] );
		}
	}
}

/**
 * L'élément satisfait-il tous les filtres ?
 *
 * @param string                $type     widgetType ou elType.
 * @param string                $id       Identifiant Elementor.
 * @param string                $classes  css_classes.
 * @param array<string, mixed>  $reglages Réglages de l'élément.
 * @param array<string, string> $filtres  Filtres actifs.
 */
function esw_elementor_dump_retenu( string $type, string $id, string $classes, array $reglages, array $filtres ): bool {
	foreach ( $filtres as $cle => $valeur ) {
		$correspond = match ( $cle ) {
			'classe' => str_contains( $classes, $valeur ),
			'widget' => $type === $valeur,
			'id'     => $id === $valeur,
			'texte'  => str_contains( (string) wp_json_encode( $reglages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), $valeur ),
			default  => true,
		};
		if ( ! $correspond ) {
			return false;
		}
	}
	return true;
}

/**
 * Réglages non vides dont la clé commence par l'un des préfixes, valeurs abrégées.
 *
 * @param array<string, mixed> $reglages  Réglages de l'élément.
 * @param string[]             $prefixes  Préfixes, « * » pour tous.
 * @return array<string, string>
 */
function esw_elementor_dump_reglages( array $reglages, array $prefixes ): array {
	$retenus = [];
	foreach ( $reglages as $cle => $valeur ) {
		if ( '' === $valeur || [] === $valeur || null === $valeur ) {
			continue;
		}
		$garde = false;
		foreach ( $prefixes as $prefixe ) {
			$garde = $garde || '*' === $prefixe || str_starts_with( (string) $cle, $prefixe );
		}
		if ( $garde ) {
			$texte           = is_scalar( $valeur ) ? (string) $valeur : (string) wp_json_encode( $valeur, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
			$retenus[ $cle ] = mb_strlen( $texte ) > 160 ? mb_substr( $texte, 0, 160 ) . '…' : $texte;
		}
	}
	return $retenus;
}

esw_elementor_dump( $args ?? [] );
