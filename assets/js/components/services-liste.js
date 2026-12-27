/**
 * Liste des services : les traits entre les photos — Esquisse Web.
 *
 * Quatre traits parallèles suivent une même courbe directrice, faite
 * d'arcs de cercle : même ordre partout, donc aucun croisement.
 * - Ordinateur et tablette (maquette « Trait-Paralleles ») : une seule courbe
 *   serpente de photo en photo, d'un bord de l'écran à l'autre.
 * - Jusqu'à 767 px (« Trait-Mobile ») : un faisceau par photo entre par
 *   le bord opposé, contourne la photo et sort de son côté, sans jamais
 *   passer dans le texte.
 *
 * Les traits se tracent au défilement, avec un léger retard. Ils sont
 * recalculés quand la taille de la liste change (police chargée après,
 * redimensionnement). En mouvement réduit : entiers et immobiles.
 */
( function () {
	'use strict';

	const NS = 'http://www.w3.org/2000/svg';
	const PI = Math.PI;

	/* Place des quatre traits de part et d'autre de la directrice, en
	   écarts ; leurs couleurs sont dans services-liste.css. */
	const RANGS = [ 1.5, 0.5, -0.5, -1.5 ];

	/* Le même seuil que services-liste.css. */
	const etroit = window.matchMedia( '(max-width: 767px)' );
	const calme = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	const borner = ( x, min, max ) => Math.min( max, Math.max( min, x ) );
	const adoucir = ( t ) => t * t * ( 3 - 2 * t );

	/* Point d'un cercle à l'angle a. sens = -1 retourne le dessin : photo à
	   gauche au lieu d'à droite. */
	const surCercle = ( c, a, r, sens ) => [ c.x + sens * r * Math.cos( a ), c.y + r * Math.sin( a ) ];

	function arc( c, de, a, r, sens ) {
		const n = Math.max( 2, Math.ceil( ( Math.abs( a - de ) * r ) / 3 ) );

		return Array.from( { length: n + 1 }, ( _, i ) => surCercle( c, de + ( ( a - de ) * i ) / n, r, sens ) );
	}

	/* Moyenne répétée de chaque point avec ses voisins : fond les jonctions
	   entre deux arcs. */
	function lisser( points, passes ) {
		let l = points;

		for ( let k = 0; k < passes; k++ ) {
			l = l.map( ( p, i ) => {
				const a = l[ i - 1 ];
				const b = l[ i + 1 ];

				return a && b ? [ ( a[ 0 ] + 2 * p[ 0 ] + b[ 0 ] ) / 4, ( a[ 1 ] + 2 * p[ 1 ] + b[ 1 ] ) / 4 ] : p;
			} );
		}

		return l;
	}

	/* La courbe décalée perpendiculairement de decalage( i ). */
	function parallele( l, decalage ) {
		return l.map( ( p, i ) => {
			const a = l[ Math.max( 0, i - 3 ) ];
			const b = l[ Math.min( l.length - 1, i + 3 ) ];
			const longueur = Math.hypot( b[ 0 ] - a[ 0 ], b[ 1 ] - a[ 1 ] ) || 1;
			const d = decalage( i );

			return [ p[ 0 ] + ( ( b[ 1 ] - a[ 1 ] ) / longueur ) * d, p[ 1 ] - ( ( b[ 0 ] - a[ 0 ] ) / longueur ) * d ];
		} );
	}

	function tracer( svg, points ) {
		const chemin = document.createElementNS( NS, 'path' );

		chemin.setAttribute( 'd', 'M' + points.map( ( p ) => p[ 0 ].toFixed( 1 ) + ' ' + p[ 1 ].toFixed( 1 ) ).join( 'L' ) );
		chemin.setAttribute( 'pathLength', '1' );
		chemin.setAttribute( 'stroke-dasharray', '1 1' );
		svg.appendChild( chemin );

		return chemin;
	}

	function reveler( chemin, part ) {
		chemin.style.strokeDashoffset = String( 1 - part );
		// Une extrémité ronde laisserait un point au départ.
		chemin.style.visibility = part < 0.002 ? 'hidden' : 'visible';
	}

	/* --- Ordinateur et tablette : une courbe de photo en photo --- */

	/* Angle auquel la courbe quitte une photo et aborde la suivante. Plus
	   l'écran est large et l'espace entre services court, plus elle
	   remonterait entre les deux : on la quitte alors plus tôt. */
	function angleDePassage( a, b, marge, sens ) {
		let angle = 0.36;

		for ( ; angle > -0.3; angle -= 0.02 ) {
			const p = surCercle( a, -PI - angle, a.r + marge, sens );
			const q = surCercle( b, -angle, b.r + marge, sens );
			const cap = PI / 2 - angle;

			if ( 2 * Math.atan2( q[ 1 ] - p[ 1 ], sens * ( q[ 0 ] - p[ 0 ] ) ) - cap <= 3.45 ) {
				break;
			}
		}

		return angle;
	}

	function monterLarge( svg, photos, largeur ) {
		const echelle = photos[ 0 ].r / 260;
		const serre = 13 * echelle;
		const large = 27 * echelle;
		const marge = large * 1.5;
		const sensDe = ( i ) => ( photos[ i ].x > largeur / 2 ? 1 : -1 );
		const angles = photos.slice( 1 ).map( ( b, i ) => angleDePassage( photos[ i ], b, marge, sensDe( i ) ) );
		const points = [];
		// Indice du point le plus avancé dans la page, photo par photo.
		const reperes = [];

		photos.forEach( ( c, i ) => {
			const sens = sensDe( i );
			const r = c.r + marge;
			const bord = sens === 1 ? largeur - c.x : c.x;
			// Où le cercle sort de l'écran, 40 px plus loin.
			const ouverture = Math.acos( borner( ( bord + 40 ) / r, -1, 1 ) );
			const de = i === 0 ? -ouverture : -PI + angles[ i - 1 ];
			const a = i === photos.length - 1 ? -2 * PI + ouverture : -PI - angles[ i ];

			reperes.push( points.length + Math.round( ( Math.abs( -PI - de ) * r ) / 3 ) );
			points.push( ...arc( c, de, a, r, sens ) );

			const suivante = photos[ i + 1 ];

			if ( ! suivante ) {
				return;
			}

			// D'une photo à l'autre : deux arcs opposés de même rayon.
			const p0 = surCercle( c, -PI - angles[ i ], r, sens );
			const p1 = surCercle( suivante, -angles[ i ], suivante.r + marge, sens );
			const dx = sens * ( p1[ 0 ] - p0[ 0 ] );
			const dy = p1[ 1 ] - p0[ 1 ];
			const cap = PI / 2 - angles[ i ];
			const phi = Math.atan2( dy, dx ) - cap;
			const rayon = Math.hypot( dx, dy ) / ( 4 * Math.sin( phi ) );
			const n = Math.ceil( ( 2 * phi * rayon ) / 3 );
			const pas = ( 2 * phi ) / n;
			const corde = 2 * rayon * Math.sin( pas / 2 );
			let x = 0;
			let y = 0;
			let t = cap;

			for ( let k = 0; k < 2 * n - 1; k++ ) {
				const tour = k < n ? 1 : -1;

				x += corde * Math.cos( t + ( tour * pas ) / 2 );
				y += corde * Math.sin( t + ( tour * pas ) / 2 );
				t += tour * pas;
				points.push( [ p0[ 0 ] + sens * x, p0[ 1 ] + y ] );
			}
		} );

		reperes.push( points.length - 1 );

		const l = lisser( points, 160 );

		// Les traits s'écartent devant les photos et se resserrent entre deux.
		const ecarts = l.map( ( p, i ) => {
			if ( i < reperes[ 0 ] || i > reperes[ photos.length - 1 ] ) {
				return large;
			}

			const proche = Math.max(
				...photos.map( ( c ) => 1 - borner( ( Math.abs( p[ 1 ] - c.y ) - 60 * echelle ) / ( c.r + 30 * echelle ), 0, 1 ) )
			);

			return serre + ( large - serre ) * adoucir( proche );
		} );

		const cote = sensDe( 0 );
		const chemins = RANGS.map( ( rang ) => tracer( svg, parallele( l, ( i ) => rang * ecarts[ i ] * cote ) ) );
		const total = l.length - 1;

		return {
			// Une étape par tronçon : jusqu'à la première photo, d'une photo à
			// la suivante, puis la sortie. y : le point suivi ; haut : sa place
			// à l'écran au départ ; course : le défilement qui la remplit.
			etapes: ( ecran ) => [
				{ y: photos[ 0 ].y, haut: ecran * 1.28, course: ecran * 0.5 },
				...photos.map( ( c, i ) => ( {
					y: c.y,
					haut: ecran * 0.78,
					course: photos[ i + 1 ] ? photos[ i + 1 ].y - c.y : 200,
				} ) ),
			],
			dessiner( parts ) {
				const atteint = parts.reduce( ( s, x, i ) => s + x * ( reperes[ i ] - ( i ? reperes[ i - 1 ] : 0 ) ), 0 ) / total;

				chemins.forEach( ( chemin, j ) => reveler( chemin, atteint > 0.995 ? 1 : Math.max( 0, atteint - j * 0.012 ) ) );
			},
		};
	}

	/* --- Mobile : un faisceau par photo --- */

	function monterEtroit( svg, photos, largeur ) {
		const faisceaux = photos.map( ( c, i ) => {
			const sens = c.x > largeur / 2 ? 1 : -1;
			const pas = ( 10 * c.r ) / 135;
			const r = c.r + pas * 1.5;
			const angle = 0.32;
			// Point de contact, puis grand arc opposé, assez large pour partir
			// d'au-delà du bord de l'écran.
			const contact = surCercle( c, -PI + angle, r, sens );
			const distance = sens === 1 ? contact[ 0 ] : largeur - contact[ 0 ];
			const rayon = ( distance + 24 + pas * 2 ) / ( 1 + Math.cos( angle ) );
			const centre = {
				x: contact[ 0 ] - sens * rayon * Math.cos( angle ),
				y: contact[ 1 ] + rayon * Math.sin( angle ),
			};
			const l = lisser(
				arc( centre, -PI * 1.02, -angle, rayon, sens ).concat( arc( c, -PI + angle, -PI * 1.75, r, sens ).slice( 1 ) ),
				120
			);

			// L'ordre s'inverse d'une photo à l'autre : le trait sorti en haut
			// rentre en haut.
			return RANGS.map( ( rang ) => tracer( svg, parallele( l, () => ( i % 2 ? -rang : rang ) * pas * sens ) ) );
		} );

		return {
			etapes: ( ecran ) => photos.map( ( c ) => ( { y: c.y, haut: ecran, course: ecran * 0.55 } ) ),
			dessiner( parts ) {
				faisceaux.forEach( ( chemins, i ) =>
					chemins.forEach( ( chemin, j ) => reveler( chemin, adoucir( borner( parts[ i ] * 1.12 - j * 0.04, 0, 1 ) ) ) )
				);
			},
		};
	}

	/* --- Une liste --- */

	function lancer( liste ) {
		const svg = liste.querySelector( '.esw-services-liste__traits' );
		const visuels = Array.from( liste.querySelectorAll( '.esw-services-liste__visuel' ) );

		if ( ! svg || ! visuels.length || ! ( 'ResizeObserver' in window ) || liste.dataset.eswLance ) {
			return;
		}

		liste.dataset.eswLance = '1';

		let photos = [];
		let dessin = null;
		let vues = [];
		let image = 0;

		function construire() {
			// L'éditeur Elementor remplace le widget à chaque réglage.
			if ( ! liste.isConnected ) {
				arreter();
				return;
			}

			const cadre = liste.getBoundingClientRect();

			svg.textContent = '';
			dessin = null;

			// Liste masquée : rien à mesurer. L'observateur rappelle à son retour.
			if ( ! cadre.width ) {
				photos = [];
				return;
			}

			photos = visuels.map( ( el ) => {
				const b = el.getBoundingClientRect();

				return { x: b.left - cadre.left + b.width / 2, y: b.top - cadre.top + b.height / 2, r: b.width / 2, el };
			} );

			if ( etroit.matches ) {
				dessin = monterEtroit( svg, photos, cadre.width );
			} else if ( photos.length > 1 ) {
				// Une photo seule n'a rien à relier.
				dessin = monterLarge( svg, photos, cadre.width );
			}

			// Sans attendre l'image suivante : les traits neufs, encore entiers,
			// apparaîtraient d'un éclair.
			window.cancelAnimationFrame( image );
			peindre();
		}

		function peindre() {
			image = 0;

			const ecran = window.innerHeight;
			const haut = liste.getBoundingClientRect().top;
			let reste = false;

			if ( dessin ) {
				const etapes = dessin.etapes( ecran );

				vues = etapes.map( ( e, i ) => {
					const vue = vues[ i ] || 0;
					const cible = calme.matches ? 1 : borner( ( e.haut - e.y - haut ) / e.course, 0, 1 );
					const ecart = cible - vue;

					if ( calme.matches || Math.abs( ecart ) < 0.0006 ) {
						return cible;
					}

					reste = true;

					return vue + ecart * 0.085;
				} );

				dessin.dessiner( vues );
			}

			photos.forEach( ( c ) => {
				const place = calme.matches ? 0 : borner( ( c.y + haut - ecran / 2 ) / ecran, -1, 1 );

				c.el.style.setProperty( '--esw-glisse', ( place * -0.042 * 2 * c.r ).toFixed( 1 ) + 'px' );
			} );

			if ( reste ) {
				demander();
			}
		}

		function demander() {
			if ( ! image ) {
				image = window.requestAnimationFrame( peindre );
			}
		}

		const observateur = new ResizeObserver( construire );

		function arreter() {
			window.cancelAnimationFrame( image );
			observateur.disconnect();
			window.removeEventListener( 'scroll', demander );
			calme.removeEventListener( 'change', demander );
		}

		// construire() est appelé une première fois dès l'observation.
		observateur.observe( liste );
		window.addEventListener( 'scroll', demander, { passive: true } );
		calme.addEventListener( 'change', demander );
	}

	document.querySelectorAll( '.esw-services-liste' ).forEach( lancer );

	// Éditeur Elementor : le widget est rendu à nouveau à chaque réglage.
	window.addEventListener( 'elementor/frontend/init', function () {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/esw-services-liste.default', function ( $element ) {
			$element[ 0 ].querySelectorAll( '.esw-services-liste' ).forEach( lancer );
		} );
	} );
} )();
