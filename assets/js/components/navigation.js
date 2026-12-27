/**
 * Widget Navigation — menu mobile et header au défilement.
 *
 * Le menu mobile est un <dialog> que les boutons ouvrent et ferment sans JS
 * (commandfor / command). Ce script ne fait que compléter :
 *
 * - ouverture et fermeture là où les commandes d'invocation manquent ;
 * - fermeture au clic sur un lien (une ancre de la page défilerait sous le
 *   menu), sur le voile à côté du volet (tablette) et quand l'écran
 *   s'élargit au-delà de la barre complète ;
 * - en mode « transparent sur le hero », la barre crème fixe passé 85 % de
 *   la hauteur d'écran (header.css).
 */
( () => {
	'use strict';

	/** Largeur où la barre affiche ses liens : même valeur que navigation.css. */
	const LARGEUR_BARRE = 1000;

	const invocationNative = 'commandForElement' in HTMLButtonElement.prototype;

	// Écouteurs délégués au document : dans l'éditeur Elementor, le widget
	// est rendu à nouveau à chaque réglage et ses nœuds sont remplacés.
	document.addEventListener( 'click', ( event ) => {
		const lien = event.target.closest( '.esw-menu-mobile[open] a[href]' );

		if ( lien ) {
			lien.closest( '.esw-menu-mobile' ).close();
			return;
		}

		// Clic sur le voile : la cible est le <dialog>, hors de sa boîte.
		if ( event.target.matches( '.esw-menu-mobile[open]' ) ) {
			const boite = event.target.getBoundingClientRect();

			if ( event.clientX < boite.left ) {
				event.target.close();
				return;
			}
		}

		const bouton = invocationNative ? null : event.target.closest( 'button[commandfor]' );
		const dialog = bouton && document.getElementById( bouton.getAttribute( 'commandfor' ) );

		if ( ! dialog || ! dialog.classList.contains( 'esw-menu-mobile' ) ) {
			return;
		}

		if ( 'close' === bouton.getAttribute( 'command' ) ) {
			dialog.close();
		} else if ( ! dialog.open ) {
			dialog.showModal();
		}
	} );

	window.matchMedia( `(min-width: ${ LARGEUR_BARRE }px)` ).addEventListener( 'change', ( event ) => {
		if ( event.matches ) {
			document.querySelectorAll( '.esw-menu-mobile[open]' ).forEach( ( dialog ) => dialog.close() );
		}
	} );

	const header = document.querySelector( '.esw-header--sur-hero' );

	if ( ! header || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	// La sortie s'anime avant que la barre ne reprenne sa place sur le hero.
	header.addEventListener( 'animationend', ( event ) => {
		if ( 'esw-header-sortie' === event.animationName ) {
			header.classList.remove( 'esw-header--fixe', 'esw-header--sortie' );
		}
	} );

	const basculer = ( fixe ) => {
		if ( fixe ) {
			header.classList.remove( 'esw-header--sortie' );
			header.classList.add( 'esw-header--fixe' );
		} else if ( header.classList.contains( 'esw-header--fixe' ) ) {
			header.classList.add( 'esw-header--sortie' );
		}
	};

	const repere = document.createElement( 'div' );
	repere.className = 'esw-header-repere';
	repere.setAttribute( 'aria-hidden', 'true' );
	document.body.prepend( repere );

	new IntersectionObserver( ( [ entree ] ) => {
		basculer( ! entree.isIntersecting && entree.boundingClientRect.top < 0 );
	} ).observe( repere );
} )();
