/**
 * Widget Méthode — scène collante pilotée par le défilement.
 *
 * Passe la section en mode animé (.esw-methode--anime : section allongée,
 * scène collante), puis, à chaque image où elle est à l'écran, pose :
 *
 * - --esw-methode-pos : l'étape lue, de 0 à n − 1, en fraction, d'après la
 *   part de la section déjà défilée ;
 * - est-active sur l'étape, la photo et la pastille de l'étape arrondie ;
 * - est-passee sur les étapes déjà lues : leur texte sort à droite, celui
 *   des suivantes attend à gauche ;
 * - est-sortie sur l'étape quittée, le temps que son texte s'efface ;
 * - --esw-methode-haut : la hauteur du plus long texte, pour que la barre
 *   de progression reste en place.
 *
 * Tout le reste (rotation, défilement des titres, opacités, progression)
 * est calculé par methode.css à partir de ces deux valeurs.
 *
 * Sans JS, en mouvement réduit ou dans l'éditeur : la section reste à plat,
 * toutes les étapes lisibles l'une sous l'autre.
 */
( () => {
	'use strict';

	if (
		! ( 'IntersectionObserver' in window ) ||
		! CSS.supports( 'container-type', 'inline-size' ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'elementor-editor-active' )
	) {
		return;
	}

	const borner = ( valeur ) => Math.min( 1, Math.max( 0, valeur ) );

	/**
	 * @param {HTMLElement} racine Élément .esw-methode.
	 */
	const animer = ( racine ) => {
		const etapes = racine.querySelectorAll( '.esw-methode__etape' );
		const photos = racine.querySelectorAll( '.esw-methode__photo' );
		const pastilles = racine.querySelectorAll( '.esw-methode__pastille' );
		const scene = racine.querySelector( '.esw-methode__scene' );
		const n = etapes.length;

		if ( n < 2 || ! scene ) {
			return;
		}

		racine.classList.add( 'esw-methode--anime' );

		let active = 0;
		let demande = 0;

		const textes = Array.from( racine.querySelectorAll( '.esw-methode__texte' ) );

		// Le volet masqué et le texte qui compense son glissement (methode.css).
		textes.forEach( ( texte ) => {
			const volet = document.createElement( 'span' );
			const fixe = document.createElement( 'span' );

			volet.className = 'esw-methode__volet';
			fixe.className = 'esw-methode__fixe';
			fixe.append( ...texte.childNodes );
			volet.append( fixe );
			texte.append( volet );
			volet.addEventListener( 'transitionend', () => {
				texte.closest( '.esw-methode__etape' ).classList.remove( 'est-sortie' );
			} );
		} );

		const hauteur = () => {
			racine.style.setProperty( '--esw-methode-haut', '0px' );
			const haut = Math.max( 0, ...textes.map( ( texte ) => texte.offsetHeight ) );
			racine.style.setProperty( '--esw-methode-haut', haut + 'px' );
		};

		const activer = ( rang ) => {
			etapes[ active ].classList.add( 'est-sortie' );
			etapes[ rang ].classList.remove( 'est-sortie' );
			etapes.forEach( ( etape, i ) => etape.classList.toggle( 'est-passee', i < rang ) );

			[ etapes, photos, pastilles ].forEach( ( liste ) => {
				liste[ active ]?.classList.remove( 'est-active' );
				liste[ rang ]?.classList.add( 'est-active' );
			} );
			active = rang;
		};

		const mesurer = () => {
			demande = 0;

			// Course de la scène collante : section moins scène (100vh). Pas
			// innerHeight, qui varie avec la barre d'adresse sur mobile.
			const boite = racine.getBoundingClientRect();
			const course = Math.max( 1, boite.height - scene.offsetHeight );
			const pos = borner( -boite.top / course ) * ( n - 1 );
			const rang = Math.round( pos );

			racine.style.setProperty( '--esw-methode-pos', pos.toFixed( 4 ) );

			if ( rang !== active ) {
				activer( rang );
			}
		};

		const planifier = () => {
			if ( ! demande ) {
				demande = window.requestAnimationFrame( mesurer );
			}
		};

		// N'écoute le défilement que lorsque la section est à l'écran.
		new IntersectionObserver( ( [ entree ] ) => {
			if ( entree.isIntersecting ) {
				window.addEventListener( 'scroll', planifier, { passive: true } );
				window.addEventListener( 'resize', planifier );
				planifier();
			} else {
				window.removeEventListener( 'scroll', planifier );
				window.removeEventListener( 'resize', planifier );
			}
		} ).observe( racine );

		window.addEventListener( 'resize', hauteur );
		document.fonts?.ready.then( hauteur );
		hauteur();
		mesurer();
	};

	document.querySelectorAll( '.esw-methode' ).forEach( animer );
} )();
