/**
 * Apparition au défilement — Esquisse Web.
 *
 * Tout élément de classe esw-apparition monte de 32 px en se dévoilant,
 * en 0,9 s, quand il entre à l'écran (maquette Accueil v5). Classe posée
 * à la main dans Elementor (Avancé > Classes CSS) ou par un widget du
 * thème ; data-esw-delai (ms) décale le départ, pour des cartes en série.
 *
 * Rien n'est masqué en CSS : sans JS, en mouvement réduit ou dans
 * l'éditeur, le contenu est simplement là. Ce qui est déjà à l'écran au
 * chargement n'est pas animé. Un élément atteint au clavier avant d'être
 * apparu se montre d'un coup : aucun lien n'est focalisé invisible.
 */
( function () {
	'use strict';

	if (
		! ( 'IntersectionObserver' in window ) ||
		! ( 'animate' in Element.prototype ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'elementor-editor-active' )
	) {
		return;
	}

	const IMAGES = [
		{ opacity: 0, translate: '0 32px' },
		{ opacity: 1, translate: '0 0' },
	];

	const enAttente = new Map();

	function montrer( element ) {
		const animation = enAttente.get( element );

		if ( animation ) {
			enAttente.delete( element );
			observateur.unobserve( element );
			animation.play();
		}
	}

	const observateur = new IntersectionObserver(
		function ( entrees ) {
			entrees.forEach( function ( entree ) {
				if ( entree.isIntersecting ) {
					montrer( entree.target );
				}
			} );
		},
		{ threshold: 0.12 }
	);

	document.querySelectorAll( '.esw-apparition' ).forEach( function ( element ) {
		if ( element.getBoundingClientRect().top < window.innerHeight * 0.9 ) {
			return;
		}

		const animation = element.animate( IMAGES, {
			duration: 900,
			delay: parseInt( element.dataset.eswDelai, 10 ) || 0,
			easing: 'cubic-bezier(0.2, 0.7, 0.2, 1)',
			fill: 'both',
		} );

		animation.pause();
		// Achevée, l'animation rend la main aux styles de l'élément.
		animation.finished.then( function () {
			animation.cancel();
		} );

		enAttente.set( element, animation );
		observateur.observe( element );
	} );

	document.addEventListener( 'focusin', function ( evenement ) {
		enAttente.forEach( function ( animation, element ) {
			if ( element.contains( evenement.target ) ) {
				enAttente.delete( element );
				observateur.unobserve( element );
				animation.finish();
			}
		} );
	} );
} )();
