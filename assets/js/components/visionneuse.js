/**
 * Visionneuse des captures d'un projet — Esquisse Web.
 *
 * S'ouvre sur la capture affichée, d'un appui sur elle ou sur son bouton.
 * Un appui l'agrandit autour du point touché, un second la réduit ;
 * agrandie, elle se déplace au doigt (défilement natif) ou à la souris. Le
 * pincement reste celui du navigateur. Non agrandie : balayage, boutons et
 * flèches du clavier passent d'une capture à l'autre.
 *
 * À la fermeture, l'évènement esw-capture ramène la galerie
 * (realisation.js) sur la dernière capture vue.
 */
( function () {
	'use strict';

	/* Balayage : distance à partir de laquelle il change de capture. */
	const BALAYAGE = 40;
	/* En deçà, un déplacement de la souris reste un clic. */
	const TREMBLE = 5;
	/* Déplacement d'une capture agrandie, par appui sur une flèche. */
	const PAS = 80;
	const FLECHES = { ArrowLeft: [ -1, 0 ], ArrowRight: [ 1, 0 ], ArrowUp: [ 0, -1 ], ArrowDown: [ 0, 1 ] };

	function monter( galerie ) {
		const dialog = galerie.querySelector( '.esw-visionneuse' );
		const ouvrir = galerie.querySelector( '.esw-visionneuse-ouvrir' );
		const fenetre = galerie.querySelector( '.esw-realisation__fenetre' );
		const carrousel = galerie.querySelector( '.esw-realisation__carrousel' );
		const diapos = [ ...galerie.querySelectorAll( '.esw-realisation__diapo[data-esw-grande]' ) ];

		if ( ! dialog || ! dialog.showModal || ! ouvrir || ! diapos.length ) {
			return;
		}

		const scene = dialog.querySelector( '.esw-visionneuse__scene' );
		const image = dialog.querySelector( '.esw-visionneuse__image' );
		const zoom = dialog.querySelector( '.esw-visionneuse__zoom' );
		const compte = dialog.querySelector( '.esw-visionneuse__compte' );
		const legende = dialog.querySelector( '.esw-visionneuse__legende' );
		const n = diapos.length;
		let courante = 0;
		let agrandie = false;

		const deux = ( k ) => String( k ).padStart( 2, '0' );

		function reduire() {
			agrandie = false;
			dialog.classList.remove( 'est-agrandie' );
			image.style.width = '';
			scene.tabIndex = -1;
			zoom.setAttribute( 'aria-pressed', 'false' );
		}

		/* x et y : point de l'écran à garder sous le doigt ; sinon le centre. */
		function agrandir( x, y ) {
			const avant = image.getBoundingClientRect();
			const cadre = scene.getBoundingClientRect();
			const px = undefined === x ? cadre.left + cadre.width / 2 : x;
			const py = undefined === y ? cadre.top + cadre.height / 2 : y;
			const partX = ( px - avant.left ) / avant.width;
			const partY = ( py - avant.top ) / avant.height;

			// 2,5 fois sur un téléphone, sans dépasser l'image d'origine ;
			// au moins 1,5 fois sur un grand écran.
			const largeur = Math.max( Math.min( avant.width * 2.5, Number( diapos[ courante ].dataset.eswLargeur ) ), avant.width * 1.5 );

			agrandie = true;
			image.style.width = `${ Math.round( largeur ) }px`;
			dialog.classList.add( 'est-agrandie' );
			scene.tabIndex = 0;
			zoom.setAttribute( 'aria-pressed', 'true' );

			const apres = image.getBoundingClientRect();

			scene.scrollLeft += apres.left + partX * apres.width - px;
			scene.scrollTop += apres.top + partY * apres.height - py;
		}

		function basculer( x, y ) {
			if ( agrandie ) {
				reduire();
			} else {
				agrandir( x, y );
			}
		}

		function montrer( rang ) {
			courante = ( rang + n ) % n;

			const diapo = diapos[ courante ];
			const petite = diapo.querySelector( 'img' );
			const grande = new Image();

			reduire();
			image.style.setProperty( '--esw-visionneuse-largeur', `${ diapo.dataset.eswLargeur }px` );
			image.style.setProperty( '--esw-visionneuse-ratio', diapo.dataset.eswLargeur / diapo.dataset.eswHauteur );
			image.alt = petite.alt;
			// L'image déjà chargée par la galerie, puis l'originale.
			image.src = petite.currentSrc || petite.src;
			grande.onload = () => {
				if ( diapos[ courante ] === diapo ) {
					image.src = grande.src;
				}
			};
			grande.src = diapo.dataset.eswGrande;

			compte.textContent = n < 2 ? '' : `${ deux( courante + 1 ) } / ${ deux( n ) }`;
			legende.textContent = [ diapo.dataset.eswLibelle, diapo.dataset.eswLegende ].filter( Boolean ).join( ' — ' );
		}

		function lancer() {
			const affichee = diapos.findIndex( ( diapo ) => 'true' !== diapo.getAttribute( 'aria-hidden' ) );

			// Le focus revient là d'où la visionneuse a été ouverte.
			ouvrir.focus( { preventScroll: true } );
			dialog.showModal();
			montrer( Math.max( 0, affichee ) );
		}

		ouvrir.hidden = false;
		fenetre.classList.add( 'est-agrandissable' );
		ouvrir.addEventListener( 'click', lancer );
		fenetre.addEventListener( 'click', lancer );

		zoom.addEventListener( 'click', () => basculer() );
		dialog.querySelector( '.esw-visionneuse__fermer' ).addEventListener( 'click', () => dialog.close() );
		dialog.querySelectorAll( '[data-esw-pas]' ).forEach( ( bouton ) => {
			bouton.addEventListener( 'click', () => montrer( courante + Number( bouton.dataset.eswPas ) ) );
		} );

		dialog.addEventListener( 'close', () => {
			carrousel.dispatchEvent( new CustomEvent( 'esw-capture', { detail: courante } ) );
		} );

		// Agrandie, les flèches déplacent la capture, où que soit le focus.
		dialog.addEventListener( 'keydown', ( evenement ) => {
			const sens = FLECHES[ evenement.key ];

			if ( agrandie && sens ) {
				evenement.preventDefault();
				scene.scrollBy( sens[ 0 ] * PAS, sens[ 1 ] * PAS );
				return;
			}

			if ( agrandie || n < 2 || ! [ 'ArrowLeft', 'ArrowRight' ].includes( evenement.key ) ) {
				return;
			}

			evenement.preventDefault();
			montrer( courante + ( 'ArrowLeft' === evenement.key ? -1 : 1 ) );
		} );

		let glisse = null;
		let ignorer = false;

		// Souris : la capture agrandie se tire. Au doigt, elle défile seule.
		scene.addEventListener( 'pointerdown', ( evenement ) => {
			ignorer = false;

			if ( 'mouse' === evenement.pointerType && 0 === evenement.button && agrandie ) {
				glisse = { x: evenement.clientX, y: evenement.clientY, gauche: scene.scrollLeft, haut: scene.scrollTop };
			}
		} );

		scene.addEventListener( 'pointermove', ( evenement ) => {
			// Bouton relâché hors de la scène, ou sur sa barre de défilement.
			if ( ! glisse || ! ( evenement.buttons & 1 ) ) {
				glisse = null;
				return;
			}

			const dx = evenement.clientX - glisse.x;
			const dy = evenement.clientY - glisse.y;

			if ( Math.hypot( dx, dy ) > TREMBLE ) {
				ignorer = true;
			}

			scene.scrollLeft = glisse.gauche - dx;
			scene.scrollTop = glisse.haut - dy;
		} );

		[ 'pointerup', 'pointercancel', 'pointerleave' ].forEach( ( type ) => {
			scene.addEventListener( type, () => {
				glisse = null;
			} );
		} );

		image.addEventListener( 'dragstart', ( evenement ) => evenement.preventDefault() );

		// Sur la capture : agrandir ou réduire. À côté : fermer.
		scene.addEventListener( 'click', ( evenement ) => {
			if ( ignorer ) {
				ignorer = false;
			} else if ( evenement.target === image ) {
				basculer( evenement.clientX, evenement.clientY );
			} else {
				dialog.close();
			}
		} );

		let depart = null;

		scene.addEventListener(
			'touchstart',
			( evenement ) => {
				const pincee = window.visualViewport && window.visualViewport.scale > 1.01;

				depart = agrandie || pincee || evenement.touches.length > 1 ? null : evenement.touches[ 0 ];
			},
			{ passive: true }
		);

		scene.addEventListener( 'touchend', ( evenement ) => {
			if ( ! depart || n < 2 ) {
				return;
			}

			const dx = evenement.changedTouches[ 0 ].clientX - depart.clientX;
			const dy = evenement.changedTouches[ 0 ].clientY - depart.clientY;

			depart = null;

			if ( Math.abs( dx ) > BALAYAGE && Math.abs( dx ) > Math.abs( dy ) * 1.5 ) {
				montrer( courante + ( dx < 0 ? 1 : -1 ) );
			}
		} );

		// Rotation du téléphone : la largeur agrandie ne vaudrait plus.
		window.addEventListener( 'resize', () => {
			if ( agrandie ) {
				reduire();
			}
		} );
	}

	document.querySelectorAll( '.esw-realisation__galerie' ).forEach( monter );
} )();
