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
 * fait le tour du disque et s'arrête en face de la question. Le disque suit
 * le défilement (sticky), l'arc reste tourné vers la question. Liste classique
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
		const rail = document.createElement( 'div' );
		let actif = false;
		let tours = 0;
		let enTour = false;

		rail.className = 'esw-faq__rail';
		// pathLength 360 : un arc de 56 degrés, centré sur la gauche du cercle.
		// aria-live : la réponse n'est plus juste après sa question.
		rail.innerHTML = '<div class="esw-faq__rond" aria-live="polite"><svg class="esw-faq__arc" viewBox="0 0 200 200" aria-hidden="true" focusable="false"><circle cx="100" cy="100" r="99.5" pathLength="360" stroke-dasharray="56 304" stroke-dashoffset="-152"></circle></svg></div>';
		liste.append( rail );

		const rond = rail.firstElementChild;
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
		const items = panneaux.map( function ( panneau ) {
			return panneau.parentElement;
		} );

		function classes( oui ) {
			section.classList.toggle( 'esw-faq-section', oui );
			cadre.classList.toggle( 'esw-faq-cadre', oui );
			liste.classList.toggle( 'esw-faq--rond', oui );
			liste.classList.toggle( 'esw-faq--rappel', oui );

			// Les réponses vont dans le disque pour le suivre, et reviennent
			// sous leur question dans la liste classique.
			panneaux.forEach( function ( panneau, rang ) {
				const place = oui ? rond : items[ rang ];

				if ( panneau.parentElement !== place ) {
					place.append( panneau );
				}
			} );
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
			enTour = false;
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

			// La course : du titre au bas de la section, et au moins le
			// disque, centré sur le titre et la liste s'ils sont plus courts.
			const titre = cadre.firstElementChild.getBoundingClientRect().top;
			const place = liste.getBoundingClientRect();
			const centre = ( titre + place.bottom ) / 2;
			const haut = Math.min( titre, centre - d / 2 );
			const bas = Math.max( centre + d / 2, section.getBoundingClientRect().bottom - 28 );

			regler( 'haut', haut - place.top );
			regler( 'course', bas - haut );
		}

		/** L'angle qui met l'arc en face d'une question. */
		function visee( bouton ) {
			const place = bouton.getBoundingClientRect();
			const disque = rond.getBoundingClientRect();
			const y = place.top + place.height / 2 - disque.top - disque.height / 2;

			return -Math.asin( Math.max( -0.95, Math.min( 0.95, y / ( disque.height / 2 ) ) ) ) * 180 / Math.PI;
		}

		function poserArc( valeur, mouvement ) {
			enTour = 'est-lance' === mouvement;
			arc.classList.toggle( 'est-lance', enTour );
			arc.classList.toggle( 'est-recale', 'est-recale' === mouvement );
			arc.style.setProperty( '--esw-faq-angle', valeur + 'deg' );
		}

		return {
			actif: function () {
				return actif;
			},
			mesurer: mesurer,
			/** L'arc suit la question au défilement ; un tour lancé va à son terme. */
			viser: function ( bouton ) {
				if ( ! enTour ) {
					poserArc( tours + visee( bouton ) );
				}
			},
			/** Fait défiler juste ce qu'il faut si la réponse choisie est coupée. */
			montrer: function ( bouton ) {
				const place = panneaux[ boutons.indexOf( bouton ) ].getBoundingClientRect();
				// La hauteur du header, posée par global.css pour les ancres.
				const header = parseFloat( window.getComputedStyle( document.documentElement ).scrollPaddingTop ) || 0;
				const haut = place.top - header - 24;
				const bas = place.bottom - window.innerHeight + 24;
				const ecart = haut < 0 ? haut : Math.max( 0, Math.min( bas, haut ) );

				if ( ecart ) {
					window.scrollBy( { top: ecart, behavior: CALME.matches ? 'instant' : 'smooth' } );
				}
			},
			/** Fin du tour : la page a pu défiler entre-temps. */
			finTour: function ( rappel ) {
				arc.addEventListener( 'transitionend', function () {
					if ( enTour ) {
						poserArc( tours + visee( rappel() ), 'est-recale' );
					}
				} );
			},
			/** Un tour dans le sens du déplacement, puis l'arrêt en face. */
			tourner: function ( bouton, versLeBas ) {
				const cible = visee( bouton );

				if ( CALME.matches ) {
					poserArc( tours + cible );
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

				tours = arrivee - cible;
				poserArc( arrivee, 'est-lance' );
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
					rond.montrer( bouton );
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

		rond.finTour( ouverte );

		let image = 0;

		window.addEventListener( 'scroll', function () {
			if ( ! image && rond.actif() ) {
				image = window.requestAnimationFrame( function () {
					image = 0;

					if ( rond.actif() ) {
						rond.viser( ouverte() );
					}
				} );
			}
		}, { passive: true } );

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
