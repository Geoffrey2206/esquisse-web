/**
 * Questions fréquentes en accordéon — Esquisse Web.
 *
 * Le serveur rend les réponses ouvertes (lisibles sans JS) ; le script les
 * ferme, puis chaque question ouvre sa réponse et ferme celle qui l'était :
 * une seule ouverte à la fois par liste. aria-expanded suit l'état.
 *
 * Widget FAQ (page Services) et questions d'un service (sa page) : même
 * balisage (Support\Faq).
 */
( function () {
	'use strict';

	function poser( bouton, ouvert ) {
		const panneau = document.getElementById( bouton.getAttribute( 'aria-controls' ) );

		bouton.setAttribute( 'aria-expanded', String( ouvert ) );

		if ( panneau ) {
			panneau.classList.toggle( 'est-ferme', ! ouvert );
		}
	}

	function lancer( liste ) {
		// Déjà lancée : l'éditeur Elementor relance les scripts au rendu.
		if ( liste.dataset.eswPret ) {
			return;
		}

		liste.dataset.eswPret = '1';

		const boutons = Array.from( liste.querySelectorAll( '.esw-faq__declencheur' ) );

		boutons.forEach( function ( bouton ) {
			poser( bouton, false );

			bouton.addEventListener( 'click', function () {
				const ouvrir = 'true' !== bouton.getAttribute( 'aria-expanded' );

				boutons.forEach( function ( autre ) {
					if ( autre !== bouton ) {
						poser( autre, false );
					}
				} );

				poser( bouton, ouvrir );
			} );
		} );
	}

	document.querySelectorAll( '.esw-faq' ).forEach( lancer );

	// Aperçu de l'éditeur : un widget posé ou modifié est rendu à nouveau.
	window.addEventListener( 'elementor/frontend/init', function () {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/esw-faq.default', function ( $element ) {
			$element[ 0 ].querySelectorAll( '.esw-faq' ).forEach( lancer );
		} );
	} );
} )();
