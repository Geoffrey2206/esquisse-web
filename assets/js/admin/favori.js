/**
 * Colonne « Favori » de la liste des réalisations — Esquisse Web.
 *
 * Chaque étoile enregistre son état dès le clic. Le serveur renvoie le
 * favori de chaque type : l'étoile du projet qui l'était se ferme, sans
 * rechargement.
 *
 * Le résultat est annoncé par wp.a11y.speak. Le bouton reste actif pendant
 * l'envoi : désactivé, il perdrait le focus clavier.
 */
( function () {
	'use strict';

	const reglages = window.eswFavori;
	const etoiles = document.querySelectorAll( '.esw-favori' );

	if ( ! reglages || ! etoiles.length || ! window.fetch ) {
		return;
	}

	function annoncer( message ) {
		window.wp.a11y.speak( message );
	}

	function appliquer( favoris ) {
		etoiles.forEach( function ( etoile ) {
			const favori = String( favoris[ etoile.dataset.eswType ] || 0 ) === etoile.dataset.eswProjet;

			etoile.setAttribute( 'aria-pressed', favori ? 'true' : 'false' );
		} );
	}

	etoiles.forEach( function ( etoile ) {
		etoile.addEventListener( 'click', function () {
			const avant = etoile.getAttribute( 'aria-pressed' );
			const favori = 'true' !== avant;

			etoile.setAttribute( 'aria-pressed', favori ? 'true' : 'false' );

			fetch( reglages.url, {
				method: 'POST',
				credentials: 'same-origin',
				body: new URLSearchParams( {
					action: reglages.action,
					nonce: reglages.nonce,
					projet: etoile.dataset.eswProjet,
					favori: favori ? '1' : '0',
				} ),
			} )
				.then( function ( reponse ) {
					return reponse.json();
				} )
				.then( function ( json ) {
					if ( ! json || ! json.success ) {
						throw new Error( 'refus' );
					}

					appliquer( json.data || {} );
					annoncer( favori ? reglages.enregistre : reglages.retire );
				} )
				.catch( function () {
					etoile.setAttribute( 'aria-pressed', avant );
					annoncer( reglages.erreur );
					window.alert( reglages.erreur ); // eslint-disable-line no-alert
				} );
		} );
	} );
} )();
