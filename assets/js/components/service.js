/**
 * Page d'un service, section Formules — Esquisse Web.
 *
 * À l'entrée de la section à l'écran : le trait se trace sous le titre,
 * les colonnes montent l'une après l'autre, chaque cercle se trace autour
 * de son numéro, les barres de durée s'allongent, puis le bandeau de ce
 * qui est inclus arrive et ses coches apparaissent. Tout est en CSS
 * (service.css) : ce script ne pose que deux classes sur la section,
 * .est-anime (état de départ), puis .est-joue.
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

	section.classList.add( 'est-anime' );

	const observateur = new IntersectionObserver(
		function ( entrees ) {
			if ( entrees.some( ( entree ) => entree.isIntersecting ) ) {
				jouer();
			}
		},
		{ rootMargin: '0px 0px -20% 0px' }
	);

	function jouer() {
		observateur.disconnect();
		section.classList.add( 'est-joue' );
	}

	observateur.observe( section );
	// Atteinte au clavier avant d'être à l'écran : elle se joue aussitôt.
	section.addEventListener( 'focusin', jouer, { once: true } );
} )();
