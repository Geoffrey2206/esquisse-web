/**
 * Widget Hero — géométrie du cadre tracé, et fin de l'intro au clavier.
 *
 * L'animation elle-même est en CSS (hero.css). Ce script :
 *
 * - dessine le cadre aux dimensions de la carte : un trait qui part du
 *   bouton, fait le tour de la carte à --esw-hero-cadre-marge du bord,
 *   et revient au bouton, puis le contour du bouton. Redessiné quand la
 *   carte change de taille ;
 * - achève l'intro dès que le clavier entre dans la page, pour ne jamais
 *   donner le focus à un lien encore invisible.
 *
 * Sans JS : pas de cadre, tout le reste est en place.
 */
( () => {
	'use strict';

	/** Sous ce seuil (mobile d'Elementor), le cadre part des coins, sans amorce. */
	const AVEC_AMORCE = window.matchMedia( '(min-width: 768px)' );

	/** Bas du cadre sans bouton : à ce retrait du bord, comme avec. */
	const RETRAIT_BAS = 52;

	const largeurDe = ( style, propriete, repli ) => parseFloat( style.getPropertyValue( propriete ) ) || repli;

	/**
	 * Le cadre, en sens inverse des aiguilles d'une montre depuis le bouton,
	 * et le contour du bouton, depuis son extrémité droite.
	 *
	 * @param {HTMLElement} carte
	 * @return {{ cadre: string, contour: string }}
	 */
	const geometrie = ( carte ) => {
		const style = getComputedStyle( carte );
		const m = largeurDe( style, '--esw-hero-cadre-marge', 16 );
		const rr = largeurDe( style, '--esw-hero-cadre-rayon', 24 );
		const w = carte.clientWidth;
		const h = carte.clientHeight;
		const bouton = carte.querySelector( '.esw-hero__bouton' );

		const x0 = m;
		const y0 = m;
		const x1 = w - m;
		const y1 = bouton ? bouton.offsetTop + bouton.offsetHeight / 2 : h - RETRAIT_BAS;
		const L = bouton ? bouton.offsetLeft : w / 2;
		const R = bouton ? L + bouton.offsetWidth : w / 2;
		const r = bouton ? bouton.offsetHeight / 2 : 0;

		const amorce = AVEC_AMORCE.matches;
		const sx = amorce ? L : x0 + rr;
		const ex = amorce ? R : x1 - rr;
		const arc = ( x, y ) => `A${ rr } ${ rr } 0 0 1 ${ x } ${ y }`;

		const cadre = [
			`M${ sx } ${ y1 }`,
			`H${ x0 + rr }`, arc( x0, y1 - rr ),
			`V${ y0 + rr }`, arc( x0 + rr, y0 ),
			`H${ x1 - rr }`, arc( x1, y0 + rr ),
			`V${ y1 - rr }`, arc( x1 - rr, y1 ),
			`H${ ex }`,
		].join( ' ' );

		const demi = ( x, y ) => `A${ r } ${ r } 0 0 0 ${ x } ${ y }`;
		const contour = bouton
			? [
				`M${ R } ${ y1 }`, demi( R - r, y1 - r ),
				`H${ L + r }`, demi( L, y1 ), demi( L + r, y1 + r ),
				`H${ R - r }`, demi( R, y1 ),
			].join( ' ' )
			: '';

		return { cadre, contour };
	};

	/** @param {HTMLElement} carte */
	const tracer = ( carte ) => {
		const { cadre, contour } = geometrie( carte );

		carte.querySelector( '.esw-hero__cadre' )?.setAttribute( 'd', cadre );
		carte.querySelector( '.esw-hero__contour' )?.setAttribute( 'd', contour );

		const tete = carte.querySelector( '.esw-hero__tete' );

		if ( tete ) {
			tete.style.offsetPath = `path("${ cadre }")`;
		}

		carte.classList.add( 'esw-hero--trace' );
	};

	const redimensionnement = 'ResizeObserver' in window
		? new ResizeObserver( ( entrees ) => entrees.forEach( ( entree ) => tracer( entree.target ) ) )
		: null;

	/** @param {ParentNode} racine */
	const initialiser = ( racine ) => {
		racine.querySelectorAll( '.esw-hero__carte:not( [data-esw-hero] )' ).forEach( ( carte ) => {
			carte.dataset.eswHero = '';
			tracer( carte );
			redimensionnement?.observe( carte );
		} );
	};

	// Le seuil de l'amorce change sans forcément changer la taille de la carte.
	AVEC_AMORCE.addEventListener( 'change', () => {
		document.querySelectorAll( '.esw-hero__carte[data-esw-hero]' ).forEach( tracer );
	} );

	// Premier focus pendant l'intro : elle s'achève (hero.css).
	document.addEventListener(
		'focusin',
		() => document.documentElement.classList.add( 'esw-hero-sans-intro' ),
		{ once: true }
	);

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', () => initialiser( document ) );
	} else {
		initialiser( document );
	}

	// Éditeur Elementor : le widget est rendu à nouveau à chaque réglage.
	// Elementor émet son événement d'init en jQuery et en natif ; s'il est
	// déjà passé, ses crochets existent : s'y brancher tout de suite.
	const brancherEditeur = () => {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/esw-hero.default', ( $element ) => {
			initialiser( $element[ 0 ] );
		} );
	};

	if ( window.elementorFrontend?.hooks ) {
		brancherEditeur();
	} else {
		window.addEventListener( 'elementor/frontend/init', brancherEditeur, { once: true } );
	}
} )();
