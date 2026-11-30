/**
 * Widget Avis — carrousel des citations.
 *
 * Le HTML porte tous les avis à la suite. Le script les superpose
 * (.est-carrousel), n'en montre qu'un, et :
 *
 * - passe au suivant quand la barre de progression est pleine (WAAPI) ;
 * - suspend la barre au survol (souris, stylet), au focus clavier, hors de
 *   l'écran, onglet caché, et par le bouton de pause (RGAA 13.8) ;
 * - change d'avis par les flèches et par un balayage au doigt.
 *
 * En mouvement réduit : pas de défilement automatique (.est-manuel), les
 * flèches restent. Les avis masqués sont aria-hidden ; tant que le
 * carrousel est arrêté, le changement d'avis est annoncé (aria-live).
 *
 * Sans JS ou dans l'éditeur : les avis restent les uns sous les autres.
 */
( () => {
	'use strict';

	if ( ! ( 'animate' in Element.prototype ) || document.body.classList.contains( 'elementor-editor-active' ) ) {
		return;
	}

	/** Balayage minimal, en px, pour changer d'avis. */
	const BALAYAGE = 40;

	const automatique = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	const deuxChiffres = ( nombre ) => String( nombre ).padStart( 2, '0' );

	function lancer( racine ) {
		const diapos = racine.querySelector( '.esw-avis__diapos' );
		const suivi = racine.querySelector( '.esw-avis__suivi' );
		const avis = diapos ? Array.from( diapos.children ) : [];

		if ( avis.length < 2 || ! suivi ) {
			return;
		}

		const compteur = suivi.querySelector( '.esw-avis__compteur' );
		const progression = suivi.querySelector( '.esw-avis__progression' );
		const pause = suivi.querySelector( '.esw-avis__bouton--pause' );
		const libelle = pause.querySelector( '.screen-reader-text' );
		const libelles = [ libelle.textContent, pause.dataset.eswReprise ];
		const duree = Number( racine.dataset.eswSecondes ) * 1000;

		/** Raisons de suspendre la barre : vide, elle avance. */
		const raisons = new Set();
		let rang = 0;
		let barre = null;

		function annoncer() {
			diapos.setAttribute( 'aria-live', ! automatique || raisons.size ? 'polite' : 'off' );
		}

		function demarrer() {
			if ( ! automatique ) {
				return;
			}

			if ( barre ) {
				barre.cancel();
			}

			barre = progression.animate( [ { scale: '0 1' }, { scale: '1 1' } ], { duration: duree, fill: 'forwards' } );
			barre.onfinish = () => montrer( rang + 1 );

			if ( raisons.size ) {
				barre.pause();
			}
		}

		function montrer( demande ) {
			const nouveau = ( ( demande % avis.length ) + avis.length ) % avis.length;

			avis.forEach( ( element, i ) => {
				element.classList.toggle( 'est-actif', i === nouveau );
				element.classList.toggle( 'est-sortant', i === rang && i !== nouveau );

				if ( i === nouveau ) {
					element.removeAttribute( 'aria-hidden' );
				} else {
					element.setAttribute( 'aria-hidden', 'true' );
				}
			} );

			rang = nouveau;
			compteur.textContent = deuxChiffres( rang + 1 ) + ' / ' + deuxChiffres( avis.length );
			demarrer();
		}

		function retenir( raison, oui ) {
			if ( oui ) {
				raisons.add( raison );
			} else {
				raisons.delete( raison );
			}

			annoncer();

			if ( barre ) {
				if ( raisons.size ) {
					barre.pause();
				} else {
					barre.play();
				}
			}
		}

		racine.classList.add( 'est-carrousel' );
		racine.classList.toggle( 'est-manuel', ! automatique );
		suivi.hidden = false;
		annoncer();
		montrer( 0 );

		suivi.querySelector( '.esw-avis__bouton--precedent' ).addEventListener( 'click', () => montrer( rang - 1 ) );
		suivi.querySelector( '.esw-avis__bouton--suivant' ).addEventListener( 'click', () => montrer( rang + 1 ) );

		pause.addEventListener( 'click', () => {
			const enPause = ! raisons.has( 'bouton' );

			pause.classList.toggle( 'est-en-pause', enPause );
			libelle.textContent = libelles[ enPause ? 1 : 0 ];
			retenir( 'bouton', enPause );
		} );

		// Souris et stylet ; un toucher déclencherait un survol sans fin.
		racine.addEventListener( 'pointerenter', ( evenement ) => {
			if ( 'touch' !== evenement.pointerType ) {
				retenir( 'survol', true );
			}
		} );
		racine.addEventListener( 'pointerleave', () => retenir( 'survol', false ) );

		// Focus clavier seulement : un clic sur une flèche donne aussi le focus.
		racine.addEventListener( 'focusin', ( evenement ) => {
			if ( evenement.target.matches( ':focus-visible' ) ) {
				retenir( 'focus', true );
			}
		} );
		racine.addEventListener( 'focusout', ( evenement ) => {
			if ( ! racine.contains( evenement.relatedTarget ) ) {
				retenir( 'focus', false );
			}
		} );

		let depart = null;

		racine.addEventListener(
			'touchstart',
			( evenement ) => {
				depart = { x: evenement.touches[ 0 ].clientX, y: evenement.touches[ 0 ].clientY };
			},
			{ passive: true }
		);
		racine.addEventListener( 'touchend', ( evenement ) => {
			if ( null === depart ) {
				return;
			}

			const ecart = evenement.changedTouches[ 0 ].clientX - depart.x;
			const derive = evenement.changedTouches[ 0 ].clientY - depart.y;

			depart = null;

			// Un défilement de la page en diagonale n'est pas un balayage.
			if ( Math.abs( ecart ) > BALAYAGE && Math.abs( ecart ) > Math.abs( derive ) ) {
				montrer( rang + ( ecart < 0 ? 1 : -1 ) );
			}
		} );

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( ( [ entree ] ) => retenir( 'ecran', ! entree.isIntersecting ) ).observe( racine );
		}

		document.addEventListener( 'visibilitychange', () => retenir( 'onglet', document.hidden ) );
	}

	document.querySelectorAll( '.esw-avis__carrousel[data-esw-secondes]' ).forEach( lancer );
} )();
