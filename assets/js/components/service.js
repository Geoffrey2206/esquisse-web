/**
 * Page d'un service, section Formules — Esquisse Web.
 *
 * Chaque partie de la section se joue quand elle entre à l'écran, pas
 * avant : le trait sous le titre, chaque formule (elle monte, son cercle
 * se trace autour du numéro, sa barre de durée s'allonge), les remarques,
 * puis le bandeau de ce qui est inclus et ses coches. Tout est en CSS
 * (service.css) : ce script pose .est-anime (état de départ) sur la
 * section, puis .est-joue sur chaque partie. Les parties entrées ensemble
 * (les colonnes, sur grand écran) reçoivent --esw-ordre : elles partent
 * l'une après l'autre.
 *
 * Rien n'est masqué sans lui : sans JS, en mouvement réduit, ou si la
 * section est déjà à l'écran au chargement, elle est simplement là.
 */
( function () {
	'use strict';

	const section = document.querySelector( '.esw-service__offre' );

	if (
		! section ||
		! ( 'IntersectionObserver' in window ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		section.getBoundingClientRect().top < window.innerHeight * 0.85
	) {
		return;
	}

	const parties = section.querySelectorAll(
		'.esw-service__tete, .esw-service__formule, .esw-service__remarques, .esw-service__inclus-bloc'
	);

	section.classList.add( 'est-anime' );

	function jouer( partie, ordre ) {
		observateur.unobserve( partie );
		partie.style.setProperty( '--esw-ordre', String( ordre ) );
		partie.classList.add( 'est-joue' );
	}

	// Déclenchée quand la partie a passé le bas de l'écran d'un quart :
	// elle est bien en vue quand elle s'anime.
	const observateur = new IntersectionObserver(
		function ( entrees ) {
			entrees
				.filter( ( entree ) => entree.isIntersecting )
				.forEach( ( entree, ordre ) => jouer( entree.target, ordre ) );
		},
		{ rootMargin: '0px 0px -25% 0px' }
	);

	parties.forEach( ( partie ) => observateur.observe( partie ) );

	// Atteinte au clavier avant d'être à l'écran : tout se montre aussitôt.
	section.addEventListener(
		'focusin',
		function () {
			parties.forEach( ( partie ) => jouer( partie, 0 ) );
		},
		{ once: true }
	);
} )();
