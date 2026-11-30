/**
 * Réalisations en grandes rangées — Esquisse Web.
 *
 * Deux rôles :
 *
 * 1. Carrousels de la page Réalisations (.esw-projets__groupe) : le script
 *    superpose les diapositives (.est-carrousel), n'en montre qu'une
 *    (.est-actif ; la précédente, .est-sortant, glisse vers le texte), et
 *    les fait changer par les flèches et par un balayage au doigt. Pas de
 *    défilement automatique. Les diapositives masquées le sont par
 *    visibility (realisations-liste.css) : hors de l'ordre de tabulation et
 *    des technologies d'assistance. Le changement est annoncé dans une zone
 *    d'état polie : « 2 sur 5 : Nom du projet ».
 *    Sans JS ou dans l'éditeur : diapositives les unes sous les autres.
 *
 * 2. Tracé des anneaux : .est-anime sur la liste les efface, .est-trace sur
 *    une rangée (ou le décor d'un carrousel) qui entre à l'écran les trace
 *    puis lance leur mouvement. Sans IntersectionObserver, en mouvement
 *    réduit ou dans l'éditeur, ils restent tracés et immobiles.
 */
( function () {
	'use strict';

	const SEUIL = 0.15;

	/** Balayage minimal, en px, pour changer de diapositive. */
	const BALAYAGE = 40;

	const editeur = document.body.classList.contains( 'elementor-editor-active' );

	function deuxChiffres( nombre ) {
		return String( nombre ).padStart( 2, '0' );
	}

	function carrousel( groupe ) {
		const scene = groupe.querySelector( '.esw-projets__scene' );
		const diapos = Array.from( groupe.querySelectorAll( '.esw-projets__diapo' ) );
		const navigation = groupe.querySelector( '.esw-projets__navigation' );

		if ( ! scene || ! diapos.length ) {
			return;
		}

		scene.classList.add( 'est-carrousel' );
		diapos[ 0 ].classList.add( 'est-actif' );

		if ( diapos.length < 2 || ! navigation ) {
			return;
		}

		const position = navigation.querySelector( '.esw-projets__position' );
		const etat = navigation.querySelector( '.esw-projets__etat' );
		let rang = 0;

		function montrer( demande ) {
			const nouveau = ( ( demande % diapos.length ) + diapos.length ) % diapos.length;

			if ( nouveau === rang ) {
				return;
			}

			diapos.forEach( function ( diapo, i ) {
				diapo.classList.toggle( 'est-actif', i === nouveau );
				diapo.classList.toggle( 'est-sortant', i === rang );
			} );

			rang = nouveau;
			position.textContent = deuxChiffres( rang + 1 ) + ' / ' + deuxChiffres( diapos.length );

			const nom = diapos[ rang ].querySelector( '.esw-projets__nom' );

			etat.textContent = etat.dataset.eswModele
				.replace( '%1$s', String( rang + 1 ) )
				.replace( '%2$s', String( diapos.length ) )
				.replace( '%3$s', nom ? nom.textContent : '' );
		}

		navigation.querySelector( '.esw-projets__bouton--precedent' ).addEventListener( 'click', function () {
			montrer( rang - 1 );
		} );
		navigation.querySelector( '.esw-projets__bouton--suivant' ).addEventListener( 'click', function () {
			montrer( rang + 1 );
		} );

		let depart = null;

		scene.addEventListener(
			'touchstart',
			function ( evenement ) {
				depart = { x: evenement.touches[ 0 ].clientX, y: evenement.touches[ 0 ].clientY };
			},
			{ passive: true }
		);
		scene.addEventListener( 'touchend', function ( evenement ) {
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

		navigation.hidden = false;
	}

	function tracer( liste ) {
		if (
			! ( 'IntersectionObserver' in window ) ||
			window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
			editeur
		) {
			return;
		}

		const observateur = new IntersectionObserver(
			function ( entrees ) {
				entrees.forEach( function ( entree ) {
					if ( entree.isIntersecting ) {
						entree.target.classList.add( 'est-trace' );
						observateur.unobserve( entree.target );
					}
				} );
			},
			{ threshold: SEUIL }
		);

		liste.classList.add( 'est-anime' );

		// La rangée qui porte les anneaux : rangée d'archive ou décor.
		liste.querySelectorAll( '.esw-projets__anneaux' ).forEach( function ( anneaux ) {
			observateur.observe( anneaux.closest( '.esw-projets__projet' ) );
		} );
	}

	document.querySelectorAll( '.esw-projets' ).forEach( function ( liste ) {
		if ( ! editeur ) {
			liste.querySelectorAll( '.esw-projets__groupe' ).forEach( carrousel );
		}

		tracer( liste );
	} );
} )();
