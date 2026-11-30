/**
 * Page d'un projet — Esquisse Web.
 *
 * 1. Étapes « Ce que j'ai fait » en accordéon : le serveur les rend
 *    ouvertes (lisibles sans JS) ; le script ferme toutes sauf la
 *    première, puis chaque bouton ouvre ou ferme son panneau.
 *
 * 2. Galerie « En images » : une capture à la fois. Flèches, vignettes,
 *    flèches du clavier dans la galerie et balayage tactile. Le compte, le
 *    libellé et la légende, dans une zone polie, annoncent la capture. Les
 *    captures hors champ sont masquées aux technologies d'assistance. Sans
 *    JS, elles s'empilent, sans flèches ni vignettes.
 */
( function () {
	'use strict';

	const BALAYAGE = 40;

	function accordeon() {
		document.querySelectorAll( '.esw-realisation__declencheur' ).forEach( function ( bouton, rang ) {
			const panneau = document.getElementById( bouton.getAttribute( 'aria-controls' ) );

			if ( ! panneau ) {
				return;
			}

			function poser( ouvert ) {
				bouton.setAttribute( 'aria-expanded', String( ouvert ) );
				panneau.classList.toggle( 'est-ferme', ! ouvert );
			}

			poser( 0 === rang );

			bouton.addEventListener( 'click', function () {
				poser( 'true' !== bouton.getAttribute( 'aria-expanded' ) );
			} );
		} );
	}

	function galerie( carrousel ) {
		const piste = carrousel.querySelector( '.esw-realisation__piste' );
		const diapos = carrousel.querySelectorAll( '.esw-realisation__diapo' );
		const vignettes = carrousel.querySelectorAll( '.esw-realisation__vignette' );
		const fleches = carrousel.querySelector( '.esw-realisation__fleches' );
		const listeVignettes = carrousel.querySelector( '.esw-realisation__vignettes' );
		const compte = carrousel.querySelector( '.esw-realisation__compte' );
		const texte = carrousel.querySelector( '.esw-realisation__legende-texte' );
		const n = diapos.length;
		let courante = 0;

		if ( ! piste || n < 2 ) {
			return;
		}

		function deux( k ) {
			return String( k ).padStart( 2, '0' );
		}

		// Au chargement (annoncer faux), la légende du serveur est déjà juste :
		// la réécrire la ferait lire par la zone polie.
		function aller( cible, annoncer ) {
			courante = ( ( cible % n ) + n ) % n;
			piste.style.translate = ( -100 * courante ) + '% 0';

			diapos.forEach( function ( diapo, k ) {
				diapo.setAttribute( 'aria-hidden', String( k !== courante ) );
			} );

			vignettes.forEach( function ( vignette, k ) {
				if ( k === courante ) {
					vignette.setAttribute( 'aria-current', 'true' );
				} else {
					vignette.removeAttribute( 'aria-current' );
				}
			} );

			if ( false === annoncer ) {
				return;
			}

			const diapo = diapos[ courante ];
			const fort = document.createElement( 'strong' );

			fort.textContent = diapo.dataset.eswLibelle || '';
			texte.replaceChildren( fort );

			if ( diapo.dataset.eswLegende ) {
				const legende = document.createElement( 'span' );

				legende.textContent = ' — ' + diapo.dataset.eswLegende;
				texte.appendChild( legende );
			}

			compte.textContent = deux( courante + 1 ) + ' / ' + deux( n );
		}

		carrousel.classList.add( 'est-carrousel' );
		fleches.hidden = false;
		listeVignettes.hidden = false;

		fleches.querySelectorAll( '[data-esw-pas]' ).forEach( function ( fleche ) {
			fleche.addEventListener( 'click', function () {
				aller( courante + Number( fleche.dataset.eswPas ) );
			} );
		} );

		vignettes.forEach( function ( vignette ) {
			vignette.addEventListener( 'click', function () {
				aller( Number( vignette.dataset.eswIndex ) );
			} );
		} );

		carrousel.addEventListener( 'keydown', function ( evenement ) {
			if ( 'ArrowLeft' === evenement.key || 'ArrowRight' === evenement.key ) {
				evenement.preventDefault();
				aller( courante + ( 'ArrowLeft' === evenement.key ? -1 : 1 ) );
			}
		} );

		let depart = null;

		piste.addEventListener(
			'touchstart',
			function ( evenement ) {
				depart = { x: evenement.touches[ 0 ].clientX, y: evenement.touches[ 0 ].clientY };
			},
			{ passive: true }
		);

		piste.addEventListener( 'touchend', function ( evenement ) {
			if ( null === depart ) {
				return;
			}

			const ecart = evenement.changedTouches[ 0 ].clientX - depart.x;
			const derive = evenement.changedTouches[ 0 ].clientY - depart.y;

			depart = null;

			// Un défilement de la page en diagonale n'est pas un balayage.
			if ( Math.abs( ecart ) > BALAYAGE && Math.abs( ecart ) > Math.abs( derive ) ) {
				aller( courante + ( ecart < 0 ? 1 : -1 ) );
			}
		} );

		aller( 0, false );
	}

	accordeon();
	document.querySelectorAll( '.esw-realisation__carrousel' ).forEach( galerie );
} )();
