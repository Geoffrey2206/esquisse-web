/**
 * Widget Bouton d'appel — la pastille « fait signe » à l'arrivée à l'écran.
 *
 * Une animation qui tourne sans fin, sans moyen de l'arrêter, enfreint
 * WCAG 2.2.2 (RGAA 13.8) ; et lancée au chargement, elle se jouerait hors
 * de l'écran, le bouton étant dans le pied de page. Le signe se joue donc
 * une fois (3,6 s) chaque fois que le bouton entre à l'écran : la classe
 * esw-bouton-appel--signe le déclenche (bouton-appel.css), sa sortie de
 * l'écran la retire pour le prochain passage.
 *
 * Sans JS ou sans IntersectionObserver : pas de signe, le bouton reste
 * entier. Sous prefers-reduced-motion, la feuille coupe l'animation.
 */
( () => {
	'use strict';

	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const CLASSE = 'esw-bouton-appel--signe';

	const observateur = new IntersectionObserver(
		( entrees ) => {
			entrees.forEach( ( entree ) => {
				entree.target.classList.toggle( CLASSE, entree.isIntersecting );
			} );
		},
		{ threshold: 0.6 }
	);

	const observer = () => {
		document.querySelectorAll( '.esw-bouton-appel' ).forEach( ( bouton ) => observateur.observe( bouton ) );
	};

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', observer );
	} else {
		observer();
	}
} )();
