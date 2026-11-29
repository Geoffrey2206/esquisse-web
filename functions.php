<?php
/**
 * Point d'entrée du thème : charge l'autoloader et démarre les services.
 * Rien d'autre ne vit ici — le métier est dans src/.
 *
 * @package EsquisseWeb\Theme
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$esw_autoload = get_stylesheet_directory() . '/vendor/autoload.php';

if ( ! file_exists( $esw_autoload ) ) {
	add_action(
		'admin_notices',
		function () {
			if ( current_user_can( 'manage_options' ) ) {
				echo '<div class="notice notice-error"><p>' .
					esc_html__( 'Le thème nécessite l\'exécution de "composer install" dans son dossier.', 'esquisse-web' ) .
					'</p></div>';
			}
		}
	);
	return;
}

require_once $esw_autoload;

EsquisseWeb\Theme\Theme::boot();
