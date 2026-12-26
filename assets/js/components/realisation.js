/**
 * Page d'un projet — Esquisse Web.
 *
 * 1. Étapes « Ce que j'ai fait » en accordéon : le serveur les rend
 *    ouvertes (lisibles sans JS) ; le script ferme toutes sauf la
 *    première, puis chaque bouton ouvre ou ferme son panneau.
 *
 * 2. Galerie « En images » : une capture à la fois. Flèches, vignettes,
 *    flèches du clavier dans la galerie, et défilement natif au doigt. Le compte, le
 *    libellé et la légende, dans une zone polie, annoncent la capture. Les
 *    captures hors champ sont masquées aux technologies d'assistance. Sans
 *    JS, elles s'empilent, sans flèches ni vignettes.
 *
 * 3. Avant / après : le curseur, rendu masqué, est révélé ; sa valeur
 *    devient --esw-position, la limite de l'ancien site. Sa valeur parlée
 *    suit le modèle traduit de data-esw-modele. Le clavier et les lecteurs
 *    d'écran passent par le curseur ; la souris et le doigt saisissent la
 *    capture n'importe où (le pouce natif, fin, échappe au doigt sur iOS).
 *    Près d'un bord, l'étiquette du côté réduit s'efface.
 */
( function () {
	'use strict';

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
		const fenetre = carrousel.querySelector( '.esw-realisation__fenetre' );
		const diapos = carrousel.querySelectorAll( '.esw-realisation__diapo' );
		const vignettes = carrousel.querySelectorAll( '.esw-realisation__vignette' );
		const fleches = carrousel.querySelector( '.esw-realisation__fleches' );
		const listeVignettes = carrousel.querySelector( '.esw-realisation__vignettes' );
		const compte = carrousel.querySelector( '.esw-realisation__compte' );
		const texte = carrousel.querySelector( '.esw-realisation__legende-texte' );
		const n = diapos.length;
		const immobile = window.matchMedia( '( prefers-reduced-motion: reduce )' );
		let courante = 0;
		// Capture visée par un bouton : celles que le défilement traverse
		// pour y aller ne sont pas annoncées.
		let visee = null;

		if ( ! fenetre || n < 2 ) {
			return;
		}

		function deux( k ) {
			return String( k ).padStart( 2, '0' );
		}

		// Au chargement (annoncer faux), la légende du serveur est déjà juste :
		// la réécrire la ferait lire par la zone polie.
		function afficher( rang, annoncer ) {
			courante = rang;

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

		function aller( cible ) {
			visee = ( ( cible % n ) + n ) % n;
			fenetre.scrollTo( {
				left: visee * fenetre.clientWidth,
				behavior: immobile.matches ? 'auto' : 'smooth',
			} );
			afficher( visee );
		}

		carrousel.classList.add( 'est-carrousel' );
		fleches.hidden = false;
		listeVignettes.hidden = false;
		// Une zone qui défile prend le focus : flèches et vignettes suffisent.
		fenetre.tabIndex = -1;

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

		fenetre.addEventListener(
			'scroll',
			function () {
				const rang = Math.min( n - 1, Math.max( 0, Math.round( fenetre.scrollLeft / fenetre.clientWidth ) ) );

				if ( null !== visee ) {
					if ( rang === visee ) {
						visee = null;
					}

					return;
				}

				if ( rang !== courante ) {
					afficher( rang );
				}
			},
			{ passive: true }
		);

		// Le doigt ou la molette reprennent la main sur un défilement lancé
		// par un bouton.
		[ 'touchstart', 'pointerdown', 'wheel' ].forEach( function ( geste ) {
			fenetre.addEventListener(
				geste,
				function () {
					visee = null;
				},
				{ passive: true }
			);
		} );

		// La visionneuse se ferme : la galerie reprend à la capture qu'elle montrait.
		carrousel.addEventListener( 'esw-capture', function ( evenement ) {
			if ( evenement.detail !== courante ) {
				visee = null;
				afficher( evenement.detail );
				fenetre.scrollTo( { left: courante * fenetre.clientWidth, behavior: 'instant' } );
			}
		} );

		// Rotation du téléphone : la capture en cours reste calée.
		window.addEventListener( 'resize', function () {
			fenetre.scrollTo( { left: courante * fenetre.clientWidth, behavior: 'instant' } );
		} );

		afficher( 0, false );
	}

	const BORD = 12;

	function comparaison( curseur ) {
		const vue = curseur.closest( '.esw-comparaison__vue' );
		const modele = curseur.getAttribute( 'data-esw-modele' ) || '%s';
		let saisie = null;

		if ( ! vue ) {
			return;
		}

		function suivre() {
			const valeur = Number( curseur.value );

			vue.style.setProperty( '--esw-position', valeur + '%' );
			vue.classList.toggle( 'est-avant-reduit', valeur < BORD );
			vue.classList.toggle( 'est-apres-reduit', valeur > 100 - BORD );
			curseur.setAttribute( 'aria-valuetext', modele.replace( '%s', String( valeur ) ) );
		}

		function poser( evenement ) {
			const cadre = vue.getBoundingClientRect();
			const part = ( evenement.clientX - cadre.left ) / cadre.width;

			curseur.value = String( Math.round( Math.min( 1, Math.max( 0, part ) ) * 100 ) );
			suivre();
		}

		vue.addEventListener( 'pointerdown', function ( evenement ) {
			if ( 0 !== evenement.button ) {
				return;
			}

			saisie = evenement.pointerId;

			// Pointeur déjà relâché : la saisie suit seulement la vue.
			try {
				vue.setPointerCapture( saisie );
			} catch ( erreur ) {}

			poser( evenement );
		} );

		vue.addEventListener( 'pointermove', function ( evenement ) {
			if ( saisie === evenement.pointerId ) {
				poser( evenement );
			}
		} );

		[ 'pointerup', 'pointercancel' ].forEach( function ( type ) {
			vue.addEventListener( type, function () {
				saisie = null;
			} );
		} );

		curseur.hidden = false;
		curseur.addEventListener( 'input', suivre );
		suivre();
	}

	accordeon();
	document.querySelectorAll( '.esw-realisation__carrousel' ).forEach( galerie );
	document.querySelectorAll( '.esw-comparaison__curseur' ).forEach( comparaison );
} )();
