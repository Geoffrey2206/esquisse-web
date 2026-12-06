/**
 * Widget À propos — portrait révélé au défilement.
 *
 * Passe la section en mode animé (.esw-apropos--anime : section allongée et
 * scène collante sur ordinateur, portrait collé en plein écran sur mobile),
 * puis, à chaque image où elle est à l'écran, pose :
 *
 * - --esw-apropos-p : de 0 à 1, part de la section défilée, à partir du
 *   moment où son haut passe à 60 % de l'écran (ordinateur) ;
 * - --esw-apropos-t : de 0 à 3, position du haut de la section en hauteurs
 *   d'écran, 0 quand il entre par le bas (mobile).
 *
 * Tout le reste est calculé par apropos.css. Sur mobile, chaque bloc de
 * texte reçoit aussi est-vue en entrant à l'écran ; l'observation tourne
 * à toutes les largeurs (sans effet sur ordinateur), pour qu'un passage
 * d'ordinateur à mobile ne cache pas un texte déjà lu.
 *
 * Sans JS, en mouvement réduit ou dans l'éditeur : portrait et textes à
 * plat, dans leur état final.
 */
( () => {
	'use strict';

	if (
		! ( 'IntersectionObserver' in window ) ||
		! CSS.supports( 'width', 'hypot( 3px, 4px )' ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ||
		document.body.classList.contains( 'elementor-editor-active' )
	) {
		return;
	}

	const mobile = window.matchMedia( '(max-width: 767px)' );
	const borner = ( valeur, max = 1 ) => Math.min( max, Math.max( 0, valeur ) );

	const lignes = new IntersectionObserver(
		( entrees ) => {
			entrees.forEach( ( entree ) => {
				if ( entree.isIntersecting ) {
					entree.target.classList.add( 'est-vue' );
					lignes.unobserve( entree.target );
				}
			} );
		},
		{ threshold: 0.12 }
	);

	/**
	 * @param {HTMLElement} racine Élément .esw-apropos.
	 */
	const animer = ( racine ) => {
		const portrait = racine.querySelector( '.esw-apropos__portrait' );

		if ( ! portrait ) {
			return;
		}

		racine
			.querySelectorAll( '.esw-apropos__surtitre, .esw-apropos__titre, .esw-apropos__texte > *, .esw-apropos__citation' )
			.forEach( ( ligne ) => {
				ligne.classList.add( 'esw-apropos__ligne' );
				lignes.observe( ligne );
			} );

		racine.classList.add( 'esw-apropos--anime' );

		let demande = 0;

		const mesurer = () => {
			demande = 0;

			const boite = racine.getBoundingClientRect();

			if ( mobile.matches ) {
				// Hauteur du portrait collé (100vh), pas innerHeight, qui varie avec la barre d'adresse.
				const ecran = Math.max( 1, portrait.offsetHeight );
				racine.style.setProperty( '--esw-apropos-t', borner( ( ecran - boite.top ) / ecran, 3 ).toFixed( 4 ) );
			} else {
				const ecran = document.documentElement.clientHeight;
				const course = Math.max( 1, boite.height - ecran * 0.4 );
				racine.style.setProperty( '--esw-apropos-p', borner( ( ecran * 0.6 - boite.top ) / course ).toFixed( 4 ) );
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
				// Après un défilement rapide, la dernière image peut précéder la sortie.
				planifier();
			}
		} ).observe( racine );

		mobile.addEventListener( 'change', planifier );
		mesurer();
	};

	document.querySelectorAll( '.esw-apropos' ).forEach( animer );
} )();
