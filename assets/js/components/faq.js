/**
 * Questions fréquentes en accordéon — Esquisse Web.
 *
 * Le serveur rend les réponses ouvertes (lisibles sans JS) ; le script les
 * ferme, puis chaque question ouvre sa réponse et ferme celle qui l'était :
 * une seule ouverte à la fois par liste. aria-expanded suit l'état.
 *
 * Widget FAQ (page Services), questions d'un service et d'un projet : même
 * balisage (Support\Accordeon).
 *
 * À partir de 760 px, « rond des réponses » : les questions à gauche, la
 * réponse dans un disque à droite, toujours une d'ouverte ; un trait orange
 * fait le tour du disque et s'arrête en face de la question. Liste classique
 * en mobile, dans un article, ou si une réponse ne tient pas dans le disque.
 */
( function () {
	'use strict';

	function poser( bouton, ouvert ) {
		const panneau = document.getElementById( bouton.getAttribute( 'aria-controls' ) );

		bouton.setAttribute( 'aria-expanded', String( ouvert ) );

		if ( panneau ) {
			panneau.classList.toggle( 'est-ferme', ! ouvert );
		}
	}

	const LARGE = window.matchMedia( '(min-width: 760px)' );
	const CALME = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	/**
	 * La section qui coupe le disque, et le bloc qui porte le titre et la
	 * liste : le même élément dans les gabarits du thème, deux dans Elementor.
	 */
	function cadreDe( liste ) {
		const gabarit = liste.closest( '.esw-realisation__questions, .esw-service__questions' );

		if ( gabarit ) {
			return { section: gabarit, cadre: gabarit };
		}

		const widget = liste.closest( '.elementor-widget-esw-faq' );
		const section = widget && ! liste.closest( '.esw-article' ) ? widget.closest( '.e-con.e-parent' ) : null;

		return section ? { section: section, cadre: widget.parentElement } : null;
	}

	/** Le rond des réponses d'une liste. Rend null si la page ne s'y prête pas. */
	function creerRond( liste, boutons ) {
		const cadres = cadreDe( liste );

		if ( ! cadres || boutons.length < 2 ) {
			return null;
		}

		const { section, cadre } = cadres;
		const rond = document.createElement( 'span' );
		let actif = false;
		let rayon = 0;
		let centre = 0;

		rond.className = 'esw-faq__rond';
		rond.setAttribute( 'aria-hidden', 'true' );
		// pathLength 360 : un arc de 56 degrés, centré sur la gauche du cercle.
		rond.innerHTML = '<svg class="esw-faq__arc" viewBox="0 0 200 200" focusable="false"><circle cx="100" cy="100" r="99.5" pathLength="360" stroke-dasharray="56 304" stroke-dashoffset="-152"></circle></svg>';
		liste.append( rond );

		const arc = rond.firstElementChild;

		// La question, redite au-dessus de sa réponse ; décor pour les
		// lecteurs d'écran, qui viennent de la lire.
		boutons.forEach( function ( bouton ) {
			const panneau = document.getElementById( bouton.getAttribute( 'aria-controls' ) );
			const rappel = document.createElement( 'span' );

			rappel.className = 'esw-faq__rappel';
			rappel.setAttribute( 'aria-hidden', 'true' );
			rappel.textContent = bouton.textContent;
			panneau.firstElementChild.prepend( rappel );
		} );

		const panneaux = Array.from( liste.querySelectorAll( '.esw-faq__panneau' ) );

		function classes( oui ) {
			section.classList.toggle( 'esw-faq-section', oui );
			cadre.classList.toggle( 'esw-faq-cadre', oui );
			liste.classList.toggle( 'esw-faq--rond', oui );
			liste.classList.toggle( 'esw-faq--rappel', oui );
		}

		function regler( nom, valeur ) {
			( 'hauteur' === nom ? cadre : liste ).style.setProperty( '--esw-faq-' + nom, Math.round( valeur ) + 'px' );
		}

		/** Le plus petit disque où la plus longue réponse tient, sinon 0. */
		function diametre( base, retrait ) {
			for ( const rappel of [ true, false ] ) {
				liste.classList.toggle( 'esw-faq--rappel', rappel );

				const texte = Math.max( ...panneaux.map( function ( panneau ) {
					return panneau.offsetHeight;
				} ) );

				for ( let d = base; d <= base + 160; d += 20 ) {
					// Hauteur de la corde du disque, là où le texte commence.
					if ( 2 * Math.sqrt( retrait * ( d - retrait ) ) >= texte + 32 ) {
						return d;
					}
				}
			}

			return 0;
		}

		function mesurer() {
			actif = LARGE.matches;
			classes( actif );

			if ( ! actif ) {
				return;
			}

			const ecran = document.documentElement.clientWidth;
			const boite = liste.getBoundingClientRect();
			const ecart = Math.min( 70, Math.max( 34, ecran * 0.05 ) );
			const retrait = Math.min( 88, Math.max( 54, ecran * 0.07 ) );
			const base = Math.min( 640, Math.max( 540, ecran * 0.5 ) );

			regler( 'ecart', ecart );
			regler( 'retrait', retrait );
			regler( 'largeur', Math.min( 440, base - 2 * retrait + 40, ecran - 28 - boite.right - ecart - retrait ) );

			const d = diametre( base, retrait );

			if ( ! d ) {
				actif = false;
				classes( false );
				return;
			}

			const style = window.getComputedStyle( cadre );

			regler( 'diametre', d );
			regler( 'hauteur', d + 40 + parseFloat( style.paddingTop ) + parseFloat( style.paddingBottom ) );

			// Le disque est centré sur l'ensemble titre et liste.
			const haut = cadre.firstElementChild.getBoundingClientRect().top;
			const place = liste.getBoundingClientRect();

			rayon = d / 2;
			centre = ( haut + place.bottom ) / 2 - place.top;
			regler( 'centre', centre );
		}

		/** L'angle qui met l'arc en face d'une question. */
		function visee( bouton ) {
			const place = bouton.getBoundingClientRect();
			const y = place.top + place.height / 2 - liste.getBoundingClientRect().top - centre;

			return -Math.asin( Math.max( -0.95, Math.min( 0.95, y / rayon ) ) ) * 180 / Math.PI;
		}

		function poserArc( valeur, anime ) {
			arc.classList.toggle( 'est-lance', anime );
			arc.style.setProperty( '--esw-faq-angle', valeur + 'deg' );
		}

		return {
			actif: function () {
				return actif;
			},
			mesurer: mesurer,
			viser: function ( bouton ) {
				poserArc( visee( bouton ), false );
			},
			/** Un tour dans le sens du déplacement, puis l'arrêt en face. */
			tourner: function ( bouton, versLeBas ) {
				const cible = visee( bouton );

				if ( CALME.matches ) {
					poserArc( cible, false );
					return;
				}

				// L'angle affiché, même en plein mouvement : des appuis
				// rapprochés n'accumulent pas les tours.
				const depart = parseFloat( window.getComputedStyle( arc ).rotate ) || 0;
				const sens = versLeBas ? -1 : 1;
				let arrivee = cible + 360 * Math.round( ( depart - cible ) / 360 );

				while ( ( arrivee - depart ) * sens < 270 ) {
					arrivee += 360 * sens;
				}

				poserArc( arrivee, true );
			},
		};
	}

	function lancer( liste ) {
		// Déjà lancée : l'éditeur Elementor relance les scripts au rendu.
		if ( liste.dataset.eswPret ) {
			return;
		}

		liste.dataset.eswPret = '1';

		const boutons = Array.from( liste.querySelectorAll( '.esw-faq__declencheur' ) );

		const rond = creerRond( liste, boutons );

		function ouverte() {
			return boutons.find( function ( bouton ) {
				return 'true' === bouton.getAttribute( 'aria-expanded' );
			} );
		}

		boutons.forEach( function ( bouton, rang ) {
			poser( bouton, false );

			bouton.addEventListener( 'click', function () {
				const avant = ouverte();
				const enRond = rond && rond.actif();

				// Le disque n'est jamais vide.
				if ( enRond && avant === bouton ) {
					return;
				}

				boutons.forEach( function ( autre ) {
					if ( autre !== bouton ) {
						poser( autre, false );
					}
				} );

				poser( bouton, avant !== bouton );

				if ( enRond ) {
					rond.tourner( bouton, rang > boutons.indexOf( avant ) );
				}
			} );
		} );

		if ( ! rond ) {
			return;
		}

		let largeur = 0;
		let etait = false;

		function ajuster() {
			rond.mesurer();

			const est = rond.actif();

			if ( est && ! ouverte() ) {
				poser( boutons[ 0 ], true );
			} else if ( etait && ! est ) {
				poser( ouverte(), false );
			}

			if ( est ) {
				rond.viser( ouverte() );
			}

			etait = est;
		}

		// La largeur seule : la hauteur de la page change à chaque réponse
		// ouverte, et avec la barre d'adresse au téléphone.
		new ResizeObserver( function () {
			const nouvelle = document.documentElement.clientWidth;

			if ( nouvelle !== largeur ) {
				largeur = nouvelle;
				ajuster();
			}
		} ).observe( document.documentElement );

		// Les polices changent la hauteur des textes.
		document.fonts.ready.then( ajuster );
	}

	document.querySelectorAll( '.esw-faq' ).forEach( lancer );

	// Aperçu de l'éditeur : un widget posé ou modifié est rendu à nouveau.
	window.addEventListener( 'elementor/frontend/init', function () {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/esw-faq.default', function ( $element ) {
			$element[ 0 ].querySelectorAll( '.esw-faq' ).forEach( lancer );
		} );
	} );
} )();
