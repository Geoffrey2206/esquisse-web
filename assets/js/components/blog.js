/**
 * Blog — barre des thèmes et de la recherche (Blog\Archive, blog.css).
 *
 * - Le champ de recherche se replie derrière la loupe ; ouvert, il s'étire
 *   à côté du menu des thèmes, ou à sa place sur mobile (blog.css). Échap et la croix le
 *   referment et rendent le focus à la loupe. Sur une page de résultats,
 *   il s'affiche ouvert, avec les termes cherchés.
 * - Le menu des thèmes, un <details>, se referme par Échap, au clic en
 *   dehors, et quand le focus en sort.
 *
 * Sans JS : le menu fonctionne, et le champ reste ouvert à côté de lui.
 */
( () => {
	'use strict';

	const barre = document.querySelector( '.esw-blog__barre' );

	if ( ! barre ) {
		return;
	}

	const menu = barre.querySelector( '.esw-blog__themes' );
	const loupe = barre.querySelector( '.esw-blog__ouvrir' );
	const champ = barre.querySelector( '.esw-blog__champ' );
	const croix = barre.querySelector( '.esw-blog__fermer' );

	const basculer = ( ouverte ) => {
		barre.classList.toggle( 'est-recherche', ouverte );
		loupe.setAttribute( 'aria-expanded', String( ouverte ) );
	};

	const fermer = () => {
		basculer( false );
		loupe.focus( { preventScroll: true } );
	};

	basculer( '' !== champ.value );
	loupe.hidden = false;
	croix.hidden = false;
	barre.classList.add( 'est-prete' );

	loupe.addEventListener( 'click', () => {
		menu.open = false;
		basculer( true );
		// Dans le clic même : iOS n'ouvre le clavier qu'à cette condition.
		champ.focus( { preventScroll: true } );
	} );

	croix.addEventListener( 'click', fermer );

	barre.addEventListener( 'keydown', ( evenement ) => {
		if ( 'Escape' !== evenement.key ) {
			return;
		}

		if ( menu.open ) {
			menu.open = false;
			menu.querySelector( 'summary' ).focus();
		} else if ( barre.classList.contains( 'est-recherche' ) ) {
			fermer();
		}
	} );

	// pointerdown : iOS n'envoie pas toujours de click hors d'un élément interactif.
	document.addEventListener( 'pointerdown', ( evenement ) => {
		if ( ! menu.contains( evenement.target ) ) {
			menu.open = false;
		}
	} );

	menu.addEventListener( 'focusout', ( evenement ) => {
		if ( evenement.relatedTarget && ! menu.contains( evenement.relatedTarget ) ) {
			menu.open = false;
		}
	} );
} )();
