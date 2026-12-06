/**
 * Widget Réalisations — ruban qui défile en boucle.
 *
 * Le HTML porte la liste des projets une fois. Le script :
 *
 * - la recopie autant de fois qu'il faut pour couvrir la fenêtre (copies
 *   aria-hidden, liens hors de l'ordre de tabulation : un lecteur d'écran
 *   et le clavier ne voient chaque projet qu'une fois) ;
 * - déplace la piste d'un jeu de projets, en boucle (WAAPI), puis recale ;
 * - la met en pause au survol d'une pastille, au focus clavier, hors de
 *   l'écran et par le bouton de pause (RGAA 13.8) ;
 * - tient points et compteur sur le projet au centre, ou celui survolé.
 *
 * Au focus clavier, le décalage de la piste passe dans le défilement de la
 * fenêtre (même rendu) : la carte reçue se ramène alors à l'écran, ce que
 * le navigateur ne sait pas faire d'une carte décalée hors à gauche. Il
 * revient dans la piste quand le focus sort.
 *
 * Sans JS, en mouvement réduit ou dans l'éditeur : la rangée reste à plat
 * et se fait défiler à la main.
 *
 * Avec un ou deux projets, le widget ne rend pas le suivi (points, compteur,
 * pause) : rien n'est lancé, les cartes restent fixes et ouvertes.
 */
( () => {
	'use strict';

	if (
		! ( 'animate' in Element.prototype ) ||
		! ( 'IntersectionObserver' in window ) ||
		! ( 'ResizeObserver' in window ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'elementor-editor-active' )
	) {
		return;
	}

	/** Largeur réservée à une carte ouverte au-delà de la fenêtre, en px. */
	const MARGE_OUVERTURE = 600;

	/** Retrait gardé entre une carte focalisée et le bord de la fenêtre. */
	const RETRAIT = 18;

	/** La pastille ne s'ouvre au survol qu'à partir de cette largeur (realisations.css). */
	const ouvrable = window.matchMedia( '(min-width: 768px) and (hover: hover) and (pointer: fine)' );

	/**
	 * @param {HTMLElement} racine Élément .esw-realisations.
	 */
	const animer = ( racine ) => {
		const fenetre = racine.querySelector( '.esw-realisations__fenetre' );
		const piste = racine.querySelector( '.esw-realisations__piste' );
		const suivi = racine.querySelector( '.esw-realisations__suivi' );
		const bouton = suivi?.querySelector( '.esw-realisations__pause' );
		const libelle = bouton?.querySelector( '.screen-reader-text' );
		const reperes = suivi ? suivi.querySelectorAll( '.esw-realisations__repere' ) : [];
		const compteur = suivi?.querySelector( '.esw-realisations__compteur' );
		const originaux = piste ? [ ...piste.children ] : [];
		const n = originaux.length;

		if ( ! fenetre || ! bouton || ! libelle || n < 2 ) {
			return;
		}

		const duree = n * ( Number( racine.dataset.eswSecondes ) || 7 ) * 1000;
		const libellePause = libelle.textContent;
		const libelleReprise = bouton.dataset.eswReprise || libellePause;

		/** Ce qui retient le ruban : bouton, survol, focus, écran. Vide, il défile. */
		const raisons = new Set();
		let animation = null;
		let boucle = 1;
		let copies = [];
		let survolee = null;
		let actif = -1;

		racine.classList.add( 'esw-realisations--anime' );
		suivi.hidden = false;

		/** Décalage courant de la piste, de 0 à la largeur d'un jeu de projets. */
		const decalage = () => ( ( animation.currentTime % duree ) / duree ) * boucle;

		const placer = ( px ) => {
			animation.currentTime = ( ( ( px % boucle ) + boucle ) % boucle / boucle ) * duree;
		};

		const appliquer = () => {
			if ( ! animation ) {
				return;
			}
			if ( raisons.size ) {
				animation.pause();
			} else {
				animation.play();
			}
		};

		const retenir = ( raison, oui ) => {
			if ( oui ) {
				raisons.add( raison );
			} else {
				raisons.delete( raison );
			}
			appliquer();
		};

		/** Copies et animation, à refaire quand la largeur change. */
		const construire = () => {
			const part = animation ? decalage() / boucle : 0;

			copies.forEach( ( copie ) => copie.remove() );
			copies = [];
			animation?.cancel();
			survolee = null;
			raisons.delete( 'survol' );

			// Un jeu de projets fermés : la plus petite pastille est fermée,
			// même si une autre est ouverte (survol) ou en train de s'ouvrir.
			// Transitions coupées le temps de la lecture : la taille, en vw,
			// transite 0,6 s après un redimensionnement ; lue en chemin, la
			// boucle était fausse de quelques pixels par pastille.
			racine.classList.add( 'est-en-mesure' );
			const ecart = parseFloat( getComputedStyle( piste ).columnGap ) || 0;
			const ferme = Math.min( ...originaux.map( ( projet ) => projet.offsetWidth ) );
			racine.classList.remove( 'est-en-mesure' );
			boucle = Math.max( 1, n * ( ferme + ecart ) );

			// Après un jeu de décalage, il faut encore de quoi remplir la
			// fenêtre et une carte ouverte.
			const jeux = Math.ceil( ( fenetre.clientWidth + MARGE_OUVERTURE ) / boucle );

			for ( let j = 0; j < jeux; j++ ) {
				originaux.forEach( ( projet ) => {
					const copie = projet.cloneNode( true );
					copie.setAttribute( 'aria-hidden', 'true' );
					copie.querySelectorAll( 'a' ).forEach( ( lien ) => {
						lien.tabIndex = -1;
					} );
					// Différées, les photos des copies, masquées par la fenêtre,
					// arrivaient en retard au bouclage. Même adresse que les
					// originales : rien de plus à télécharger.
					copie.querySelectorAll( 'img' ).forEach( ( image ) => {
						image.loading = 'eager';
					} );
					piste.append( copie );
					copies.push( copie );
				} );
			}

			animation = piste.animate(
				[ { transform: 'translateX(0)' }, { transform: `translateX(${ -boucle }px)` } ],
				{ duration: duree, iterations: Infinity }
			);
			placer( part * boucle );
			appliquer();
		};

		const marquer = ( rang ) => {
			if ( rang === actif ) {
				return;
			}
			reperes[ actif ]?.classList.remove( 'est-actif' );
			reperes[ rang ]?.classList.add( 'est-actif' );
			if ( compteur ) {
				compteur.textContent = `${ rang + 1 } / ${ n }`;
			}
			actif = rang;
		};

		/** Le projet survolé, sinon celui dont le centre est le plus près du centre de la fenêtre. */
		const suivre = () => {
			if ( null !== survolee ) {
				marquer( survolee );
				return;
			}

			const boite = fenetre.getBoundingClientRect();
			const milieu = boite.left + boite.width / 2;
			let proche = 0;
			let distance = Infinity;

			for ( const projet of piste.children ) {
				const b = projet.getBoundingClientRect();
				const d = Math.abs( b.left + b.width / 2 - milieu );
				if ( d < distance ) {
					distance = d;
					proche = Number( projet.dataset.eswRang ) || 0;
				}
			}

			marquer( proche );
		};

		const rangDe = ( cible ) => Number( cible.closest( '.esw-realisations__projet' )?.dataset.eswRang ) || 0;

		piste.addEventListener( 'pointerover', ( evenement ) => {
			const carte = evenement.target.closest( '.esw-realisations__carte' );
			// Souris ou stylet : ce qui ouvre la carte en CSS ((hover: hover)).
			if ( ! carte || 'touch' === evenement.pointerType || ! ouvrable.matches ) {
				return;
			}
			survolee = rangDe( carte );
			retenir( 'survol', true );
			suivre();
		} );

		piste.addEventListener( 'pointerout', ( evenement ) => {
			const carte = evenement.target.closest( '.esw-realisations__carte' );
			if ( ! carte || carte.contains( evenement.relatedTarget ) ) {
				return;
			}
			survolee = null;
			retenir( 'survol', false );
		} );

		/** Ramène la carte dans la fenêtre, à RETRAIT px des bords. */
		const montrer = ( carte, comportement ) => {
			const f = fenetre.getBoundingClientRect();
			const c = carte.getBoundingClientRect();
			let delta = 0;

			if ( c.left < f.left + RETRAIT ) {
				delta = c.left - f.left - RETRAIT;
			} else if ( c.right > f.right - RETRAIT ) {
				delta = Math.min( c.right - f.right + RETRAIT, c.left - f.left - RETRAIT );
			}

			if ( delta ) {
				fenetre.scrollTo( { left: fenetre.scrollLeft + delta, behavior: comportement } );
			}
		};

		let aReconstruire = false;
		let carteSuivie = null;

		/** Fin de l'ouverture de la carte focalisée (sa largeur seule) : la ramener encore une fois. */
		const finOuverture = ( fin ) => {
			if ( fin.target !== carteSuivie || 'width' !== fin.propertyName ) {
				return;
			}
			montrer( carteSuivie, 'smooth' );
			lacher();
		};

		const lacher = () => {
			carteSuivie?.removeEventListener( 'transitionend', finOuverture );
			carteSuivie = null;
		};

		piste.addEventListener( 'focusin', ( evenement ) => {
			const carte = evenement.target.closest( '.esw-realisations__carte' );

			// Focus clavier seulement : un clic, ou un Ctrl+clic qui ouvre un
			// onglet, donne aussi le focus au lien sans l'ouvrir.
			if ( ! carte || ! carte.matches( ':focus-visible' ) ) {
				return;
			}

			if ( ! raisons.has( 'focus' ) ) {
				// Le décalage passe de la piste à la fenêtre, sans bouger à l'œil.
				const px = decalage() + fenetre.scrollLeft;
				retenir( 'focus', true );
				animation.currentTime = 0;
				fenetre.scrollLeft = px;
			}

			lacher();
			montrer( carte, 'auto' );
			carteSuivie = carte;
			carte.addEventListener( 'transitionend', finOuverture );
		} );

		piste.addEventListener( 'focusout', ( evenement ) => {
			if ( ! raisons.has( 'focus' ) || piste.contains( evenement.relatedTarget ) ) {
				return;
			}
			lacher();
			placer( decalage() + fenetre.scrollLeft );
			fenetre.scrollLeft = 0;
			retenir( 'focus', false );

			if ( aReconstruire ) {
				aReconstruire = false;
				construire();
			}
		} );

		bouton.addEventListener( 'click', () => {
			const enPause = ! raisons.has( 'bouton' );
			retenir( 'bouton', enPause );
			bouton.classList.toggle( 'est-en-pause', enPause );
			libelle.textContent = enPause ? libelleReprise : libellePause;
		} );

		// Hors de l'écran, rien ne défile.
		new IntersectionObserver( ( [ entree ] ) => retenir( 'ecran', ! entree.isIntersecting ) ).observe( racine );

		let attente = 0;
		let largeur = fenetre.clientWidth;

		new ResizeObserver( () => {
			if ( fenetre.clientWidth === largeur ) {
				return;
			}
			largeur = fenetre.clientWidth;
			window.clearTimeout( attente );
			attente = window.setTimeout( () => {
				// Pas pendant un focus (le décalage est dans la fenêtre) : au départ du focus.
				if ( raisons.has( 'focus' ) ) {
					aReconstruire = true;
				} else {
					construire();
				}
			}, 150 );
		} ).observe( fenetre );

		construire();
		suivre();
		window.setInterval( () => ! document.hidden && ! raisons.has( 'ecran' ) && suivre(), 400 );
	};

	document.querySelectorAll( '.esw-realisations' ).forEach( animer );
} )();
