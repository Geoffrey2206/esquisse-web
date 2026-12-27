/**
 * Widget Méthode — scène collante pilotée par le défilement.
 *
 * Passe la section en mode animé (.esw-methode--anime : section allongée,
 * scène collante), puis :
 *
 * - anime d'après le défilement la roue, les titres et la progression. Ces
 *   animations suivent la page d'elles-mêmes (ViewTimeline), hors du fil
 *   principal ; sans ViewTimeline, leur avancée est posée à chaque image.
 *   Passer par une variable CSS recalculait les styles à chaque image, ce
 *   qui ramait sur téléphone ;
 * - est-active sur l'étape, la photo et la pastille de l'étape arrondie ;
 * - est-passee sur les étapes déjà lues : leur texte sort à droite, celui
 *   des suivantes attend à gauche ;
 * - est-sortie sur l'étape quittée, le temps que son texte s'efface ;
 * - --esw-methode-haut : la hauteur du plus long texte, pour que la barre
 *   de progression reste en place.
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
	 * Images clés du titre i : une ligne plus bas par étape de retard, atténué
	 * et réduit avec la distance, fondu aux bords de la fenêtre (1,7 ligne).
	 * Huit par étape : l'opacité ne varie pas en ligne droite.
	 *
	 * @param {number} i Rang du titre.
	 * @param {number} n Nombre d'étapes.
	 * @return {Object[]} Images clés, à intervalles réguliers.
	 */
	const clesTitre = ( i, n ) =>
		Array.from( { length: ( n - 1 ) * 8 + 1 }, ( _, k ) => {
			const d = Math.abs( i - k / 8 );

			return {
				translate: `0 ${ ( i - k / 8 ) * 100 }%`,
				opacity: Math.max( 0.12, 1 - d * 0.6 ) * borner( ( 1.7 - d ) / 1.088 ),
				scale: Math.max( 0.78, 1 - d * 0.14 ),
			};
		} );

	/**
	 * Crée les animations de la scène, de la première à la dernière étape.
	 *
	 * @param {HTMLElement} racine Élément .esw-methode.
	 * @param {number}      n      Nombre d'étapes.
	 * @return {Animation[]} Animations à faire avancer à la main ; vide si
	 *                       elles suivent seules le défilement.
	 */
	const creerAnimations = ( racine, n ) => {
		const pas = 360 / n;
		const tour = pas * ( n - 1 );
		const options = { duration: 1000, fill: 'both' };
		const chrono = 'ViewTimeline' in window ? new window.ViewTimeline( { subject: racine } ) : null;
		// Un parent qui défile ou coupe (overflow) capterait la chronologie.
		const seul = chrono?.source === document.scrollingElement;

		if ( seul ) {
			// Du haut de la section en haut de l'écran à son bas en bas.
			Object.assign( options, {
				duration: 'auto',
				timeline: chrono,
				rangeStart: 'contain 0%',
				rangeEnd: 'contain 100%',
			} );
		}

		const animations = [];
		const ajouter = ( element, cles, plus = {} ) => {
			if ( element ) {
				animations.push( element.animate( cles, { ...options, ...plus } ) );
			}
		};
		const ancre = ( angle ) => ( {
			transform: `rotate( ${ angle }deg ) translateX( calc( var( --esw-methode-taille ) / 2 ) ) rotate( ${ -angle }deg )`,
		} );

		ajouter( racine.querySelector( '.esw-methode__traits' ), { rotate: [ '0deg', `${ -tour }deg` ] } );
		racine.querySelectorAll( '.esw-methode__pastille' ).forEach( ( pastille, i ) =>
			ajouter( pastille, [ ancre( 180 + i * pas ), ancre( 180 + i * pas - tour ) ] )
		);
		racine.querySelectorAll( '.esw-methode__nom' ).forEach( ( nom, i ) => ajouter( nom, clesTitre( i, n ) ) );
		ajouter(
			racine.querySelector( '.esw-methode__progression' ),
			{ scale: [ '0 1', '1 1' ] },
			{ pseudoElement: '::before' }
		);

		if ( seul ) {
			return [];
		}

		animations.forEach( ( animation ) => animation.pause() );
		return animations;
	};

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

		const animations = creerAnimations( racine, n );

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
			const part = borner( -boite.top / course );
			const rang = Math.round( part * ( n - 1 ) );

			animations.forEach( ( animation ) => {
				animation.currentTime = part * 1000;
			} );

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

		// À la largeur seulement : la barre d'adresse d'un téléphone change la
		// hauteur en plein défilement, sans changer les textes.
		let largeur = window.innerWidth;
		window.addEventListener( 'resize', () => {
			if ( window.innerWidth !== largeur ) {
				largeur = window.innerWidth;
				hauteur();
			}
		} );
		document.fonts?.ready.then( hauteur );
		hauteur();
		mesurer();
	};

	document.querySelectorAll( '.esw-methode' ).forEach( animer );
} )();
