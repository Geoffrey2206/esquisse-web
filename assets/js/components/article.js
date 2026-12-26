/**
 * Page d'un article — Esquisse Web.
 *
 * - Progression : la barre orange du haut suit la lecture du corps
 *   (--esw-lecture, de 0 à 1).
 * - Sommaire : le titre dépassé le plus bas est marqué
 *   (aria-current="location") ;
 *   sous 900 px, la liste se replie derrière un bouton. Sans script, elle
 *   reste ouverte et le bouton caché.
 * - Partage : « Copier le lien », montré seulement si le presse-papiers
 *   est accessible ; la confirmation passe par une zone d'état.
 *
 * Rien ne bouge au défilement que deux valeurs, une fois par image.
 */
( function () {
	'use strict';

	const article = document.querySelector( '.esw-article' );

	if ( ! article ) {
		return;
	}

	const corps = article.querySelector( '.esw-article__corps' );
	const barre = article.querySelector( '.esw-article__progression' );
	const liens = Array.from( article.querySelectorAll( '.esw-sommaire__lien' ) );
	// L'identifiant tel qu'écrit dans href : sanitize_title() peut y laisser
	// des « %xx » littéraux, qu'un décodage ferait manquer.
	const cibles = liens.map( function ( lien ) {
		return document.getElementById( ( lien.getAttribute( 'href' ) || '' ).slice( 1 ) );
	} );

	/* --- Progression et titre courant --- */

	// Un titre devient courant quand il passe au tiers haut de l'écran.
	const SEUIL = 0.35;
	let attente = 0;
	let courant = -1;

	function marquer( rang ) {
		if ( rang === courant ) {
			return;
		}

		courant = rang;
		liens.forEach( function ( lien, i ) {
			if ( i === rang ) {
				lien.setAttribute( 'aria-current', 'location' );
			} else {
				lien.removeAttribute( 'aria-current' );
			}
		} );
	}

	function mesurer() {
		attente = 0;

		const hauteur = window.innerHeight || document.documentElement.clientHeight;
		const ligne = hauteur * SEUIL;

		if ( corps && barre ) {
			const boite = corps.getBoundingClientRect();
			const course = Math.max( 1, boite.height - hauteur * 0.3 );
			const lu = Math.min( 1, Math.max( 0, ( ligne - boite.top ) / course ) );

			barre.style.setProperty( '--esw-lecture', lu.toFixed( 4 ) );
		}

		let rang = cibles.length ? 0 : -1;

		cibles.forEach( function ( cible, i ) {
			if ( cible && cible.getBoundingClientRect().top < ligne ) {
				rang = i;
			}
		} );

		marquer( rang );
	}

	function demander() {
		if ( ! attente ) {
			attente = window.requestAnimationFrame( mesurer );
		}
	}

	window.addEventListener( 'scroll', demander, { passive: true } );
	window.addEventListener( 'resize', demander, { passive: true } );
	mesurer();

	/* --- Sommaire replié sous 900 px --- */

	const sommaire = article.querySelector( '.esw-sommaire' );
	const bascule = sommaire && sommaire.querySelector( '.esw-sommaire__bascule' );
	const etroit = window.matchMedia( '( max-width: 899px )' );

	function ouvrir( ouvert ) {
		sommaire.classList.toggle( 'est-ouvert', ouvert );
		bascule.setAttribute( 'aria-expanded', String( ouvert ) );
	}

	function adapter() {
		bascule.hidden = ! etroit.matches;

		// En grand écran, la liste reste ouverte, sans bouton.
		if ( ! etroit.matches ) {
			ouvrir( false );
		}
	}

	if ( sommaire && bascule ) {
		sommaire.classList.add( 'est-pret' );
		adapter();
		etroit.addEventListener( 'change', adapter );

		bascule.addEventListener( 'click', function () {
			ouvrir( 'true' !== bascule.getAttribute( 'aria-expanded' ) );
		} );

		// Un lien suivi en mobile : la liste se replie, le titre visé reste en vue.
		liens.forEach( function ( lien ) {
			lien.addEventListener( 'click', function () {
				if ( etroit.matches ) {
					ouvrir( false );
				}
			} );
		} );
	}

	/* --- Copier le lien --- */

	const copier = article.querySelector( '.esw-partage__copier' );
	const etat = article.querySelector( '.esw-partage__etat' );
	let effacer = 0;

	function annoncer( texte ) {
		if ( ! etat ) {
			return;
		}

		etat.textContent = texte || '';
		window.clearTimeout( effacer );
		effacer = window.setTimeout( function () {
			etat.textContent = '';
		}, 2400 );
	}

	if ( copier && navigator.clipboard && window.isSecureContext ) {
		copier.hidden = false;

		copier.addEventListener( 'click', function () {
			navigator.clipboard.writeText( copier.dataset.eswLien || window.location.href ).then(
				function () {
					annoncer( copier.dataset.eswCopie );
				},
				function () {
					annoncer( copier.dataset.eswErreur );
				}
			);
		} );
	}

	/* --- Partage du téléphone (Messages, Instagram…) ---
	   Au doigt seulement : sur ordinateur, la fenêtre du système fait
	   double emploi avec les boutons. */

	const autre = article.querySelector( '.esw-partage__plus' );

	if ( autre && navigator.share && window.matchMedia( '( pointer: coarse )' ).matches ) {
		autre.hidden = false;

		autre.addEventListener( 'click', function () {
			// Refermer la fenêtre sans partager rejette la promesse : rien à dire.
			navigator.share( { title: autre.dataset.eswTitre, url: autre.dataset.eswLien } ).catch( function () {} );
		} );
	}
}() );
