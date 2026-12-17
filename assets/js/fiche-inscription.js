/**
 * Fiche mission : inscription SIMULÉE.
 * Au clic sur « S'inscrire » (champs remplis), le bouton devient « Inscrit(e) »
 * et une notification s'affiche. Aucun mail n'est envoyé, rien n'est enregistré.
 */
document.querySelectorAll('form.fiche-formulaire').forEach(function (form) {
	var bouton = form.querySelector('button[type="submit"]');

	// La zone existe avant le message, pour que les lecteurs d'écran l'annoncent.
	var notif = document.createElement('div');
	notif.className = 'fiche-notif';
	notif.setAttribute('role', 'status');
	document.body.appendChild(notif);

	// Le navigateur ne déclenche « submit » que si les champs requis sont valides.
	form.addEventListener('submit', function (event) {
		event.preventDefault();
		bouton.textContent = 'Inscrit(e) ✓';
		bouton.disabled = true;
		notif.textContent = 'Mail envoyé (simulation)';
		notif.classList.add('est-visible');
		setTimeout(function () {
			notif.classList.remove('est-visible');
		}, 4000);
	});
});
