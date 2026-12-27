/**
 * Widget Formulaire de contact — Esquisse Web.
 *
 * 1. Services : le serveur rend des cases à cocher dans un <fieldset>
 *    (lisibles sans JS). Le script les range dans une liste déroulante :
 *    un bouton résume la sélection (aria-expanded), la liste s'ouvre
 *    par-dessus les champs suivants, Échap ou un clic ailleurs la ferme.
 *    Les cases restent de vraies cases : CF7 les envoie et les valide sans
 *    rien savoir de la liste.
 * 2. Remerciement : à l'envoi réussi (événement wpcf7mailsent de Contact
 *    Form 7), le formulaire cède la place au remerciement, dont le titre
 *    reçoit le prénom saisi (champ « prenom » du gabarit) et le focus.
 * 3. Envoi refusé : le focus va au premier champ en erreur, qui peut être
 *    hors écran au-dessus du bouton sur téléphone. Son message, relié par
 *    CF7 (aria-describedby), est alors lu.
 * 4. Forme des champs : à la sortie d'un champ, sa valeur est comparée à la
 *    règle du serveur (data-esw-regles, Formulaires\Validation). Refusée,
 *    le champ est marqué comme CF7 le ferait ; sinon CF7 fait ses propres
 *    vérifications.
 *
 * Sans JS : cases à cocher visibles, et CF7 recharge la page à l'envoi.
 */
( () => {
	'use strict';

	const PRENOM = '{prenom}';
	let compteur = 0;

	const deroulante = ( choix ) => {
		const liste = choix.querySelector( '.wpcf7-checkbox' );

		if ( ! liste ) {
			return;
		}

		const cases = Array.from( liste.querySelectorAll( 'input[type="checkbox"]' ) );
		const invite = choix.dataset.eswInvite || '';
		const bouton = document.createElement( 'button' );

		if ( ! liste.id ) {
			compteur += 1;
			liste.id = 'esw-choix-' + compteur;
		}

		bouton.type = 'button';
		bouton.className = 'esw-form__choix-bouton';
		bouton.setAttribute( 'aria-controls', liste.id );
		( liste.closest( '.wpcf7-form-control-wrap' ) || liste ).before( bouton );
		choix.classList.add( 'esw-form__choix--deroulant' );

		const ouvert = () => 'true' === bouton.getAttribute( 'aria-expanded' );

		const ouvrir = ( oui ) => {
			bouton.setAttribute( 'aria-expanded', oui ? 'true' : 'false' );
			liste.hidden = ! oui;
		};

		const resumer = () => {
			const noms = cases
				.filter( ( coche ) => coche.checked )
				.map( ( coche ) => ( coche.closest( 'label' ) || coche ).textContent.trim() || coche.value );

			bouton.textContent = noms.length ? noms.join( ', ' ) : invite;
			bouton.classList.toggle( 'esw-form__choix-bouton--vide', ! noms.length );
		};

		ouvrir( false );
		resumer();

		bouton.addEventListener( 'click', () => ouvrir( ! ouvert() ) );
		liste.addEventListener( 'change', resumer );

		choix.addEventListener( 'keydown', ( evenement ) => {
			if ( 'Escape' === evenement.key && ouvert() ) {
				evenement.preventDefault();
				ouvrir( false );
				bouton.focus();
			}
		} );

		// Le focus ou un clic hors de la liste la ferme.
		choix.addEventListener( 'focusout', ( evenement ) => {
			if ( evenement.relatedTarget && ! choix.contains( evenement.relatedTarget ) ) {
				ouvrir( false );
			}
		} );

		// Dans l'éditeur, le widget est rendu à nouveau : l'écouteur d'un
		// rendu retiré du DOM se retire lui-même.
		const horsListe = ( evenement ) => {
			if ( ! choix.isConnected ) {
				document.removeEventListener( 'pointerdown', horsListe );
				return;
			}

			if ( ouvert() && ! choix.contains( evenement.target ) ) {
				ouvrir( false );
			}
		};

		document.addEventListener( 'pointerdown', horsListe );

		// reset() du formulaire rétablit les cases après coup.
		const formulaire = choix.closest( 'form' );

		if ( formulaire ) {
			formulaire.addEventListener( 'reset', () => window.setTimeout( resumer, 0 ) );
		}
	};

	const remerciement = ( racine ) => {
		const cf7 = racine.querySelector( '.wpcf7' );
		const demande = racine.querySelector( '.esw-contact-formulaire__demande' );
		const merci = racine.querySelector( '.esw-contact-formulaire__merci' );

		if ( ! cf7 || ! demande || ! merci ) {
			return;
		}

		cf7.addEventListener( 'wpcf7mailsent', ( evenement ) => {
			const entrees = ( evenement.detail && evenement.detail.inputs ) || [];
			const entree = entrees.find( ( champ ) => 'prenom' === champ.name );
			const prenom = entree ? String( entree.value ).trim() : '';
			const titre = merci.querySelector( '[data-esw-modele]' );

			if ( titre ) {
				const modele = titre.dataset.eswModele || '';

				titre.textContent = prenom
					? modele.split( PRENOM ).join( prenom )
					: modele.replace( /\s*\{prenom\}/, '' );
			}

			demande.hidden = true;
			merci.hidden = false;

			if ( titre ) {
				titre.focus();
			}
		} );
	};

	const erreurs = ( racine ) => {
		// CF7 émet l'événement juste avant de marquer les champs : attendre.
		racine.addEventListener( 'wpcf7invalid', () => {
			window.setTimeout( () => {
				const champ = racine.querySelector( '.wpcf7-not-valid' );

				if ( ! champ ) {
					return;
				}

				// Des cases à cocher sont rangées dans la liste déroulante : son bouton.
				const choix = champ.closest( '.esw-form__choix' );
				const cible = choix ? choix.querySelector( '.esw-form__choix-bouton' ) : champ;

				cible?.focus();
			}, 0 );
		} );
	};

	const formes = ( racine ) => {
		let regles = {};

		try {
			regles = JSON.parse( racine.dataset.eswRegles || '{}' );
		} catch {
			return;
		}

		// En capture : CF7 écoute le même événement sur le formulaire et
		// effacerait le message.
		racine.addEventListener( 'change', ( evenement ) => {
			const champ = evenement.target;
			const regle = Object.hasOwn( regles, champ.name ) ? regles[ champ.name ] : null;
			const enveloppe = regle && champ.closest( '.wpcf7-form-control-wrap' );

			if ( ! enveloppe ) {
				return;
			}

			const valeur = champ.value.trim();

			enveloppe.querySelector( '.wpcf7-not-valid-tip' )?.remove();

			if ( ! valeur || new RegExp( regle.motif, 'u' ).test( valeur ) ) {
				champ.classList.remove( 'wpcf7-not-valid' );
				champ.setAttribute( 'aria-invalid', 'false' );
				champ.removeAttribute( 'aria-describedby' );
				return;
			}

			evenement.stopPropagation();

			const message = document.createElement( 'span' );
			message.className = 'wpcf7-not-valid-tip';
			message.id = 'esw-erreur-' + champ.name;
			message.setAttribute( 'role', 'alert' );
			message.textContent = regle.message;
			enveloppe.append( message );
			champ.classList.add( 'wpcf7-not-valid' );
			champ.setAttribute( 'aria-invalid', 'true' );
			champ.setAttribute( 'aria-describedby', message.id );
		}, true );
	};

	const lancer = ( racine ) => {
		if ( racine.dataset.eswPret ) {
			return;
		}

		racine.dataset.eswPret = '1';
		racine.querySelectorAll( '.esw-form__choix' ).forEach( deroulante );
		remerciement( racine );
		erreurs( racine );
		formes( racine );
	};

	document.querySelectorAll( '.esw-contact-formulaire' ).forEach( lancer );

	// Aperçu de l'éditeur : un widget posé ou modifié est rendu à nouveau.
	window.addEventListener( 'elementor/frontend/init', () => {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/esw-contact-formulaire.default', ( $element ) => {
			$element[ 0 ].querySelectorAll( '.esw-contact-formulaire' ).forEach( lancer );
		} );
	} );
} )();
