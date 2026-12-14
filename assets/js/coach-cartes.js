/**
 * EKO LINK — Résultats du Coach avec les cartes du thème.
 *
 * L'extension Eco IA fabrique les propositions après l'envoi du formulaire :
 * on ne peut pas leur donner de classe dans l'éditeur. Ce script le fait dès
 * qu'elles apparaissent, pour que card.css s'applique aussi au Coach.
 */
( function () {
	function habiller() {
		document.querySelectorAll( '.ecologis__cartes' ).forEach( ( liste ) => {
			liste.querySelectorAll( '.ecologis__carte' ).forEach( ( carte, rang ) => {
				if ( carte.classList.contains( 'wp-block-group' ) ) {
					return; // déjà habillée
				}
				// La 1re proposition devient la « Carte mise en avant ».
				carte.classList.add( 'wp-block-group', 0 === rang ? 'is-style-eco-card-featured' : 'is-style-eco-card' );
				const titre = carte.querySelector( 'h4' );
				if ( titre ) {
					titre.classList.add( 'eco-card__title' );
				}
			} );
		} );
	}

	new MutationObserver( habiller ).observe( document.body, { childList: true, subtree: true } );
	habiller();
} )();
