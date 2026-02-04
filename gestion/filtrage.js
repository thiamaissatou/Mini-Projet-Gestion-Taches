document.addEventListener("DOMContentLoaded", function () {

	const form = document.getElementById("formulaire");

	// Recuperation champs
	const titre = document.getElementById("titre");
	const description = document.getElementById("description");
	const responsable = document.getElementById("responsable");

	if (form) {
		form.addEventListener("submit", function (event) {

			let valid = true;

			// Effacer messages erreur
			document.getElementById("titreError").textContent = "";
			document.getElementById("descriptionError").textContent = "";
			document.getElementById("responsableError").textContent = "";

			// Regle de saisie
			const regextitre = /^[A-Za-zÀ-ÿ\s]+$/;
			const regexdescription = /^[A-Za-zÀ-ÿ0-9\s'.,-]+$/;
			const regexresponsable = /^[A-Za-zÀ-ÿ\s'-]+$/;

			// TITRE
			if (titre) {
				if (titre.value.trim() === "" || !regextitre.test(titre.value.trim())) {
					document.getElementById("titreError").textContent =
						"Le titre doit contenir uniquement des lettres et des espaces";
					document.getElementById("titreError").style.color = "red";
					valid = false;
				}
			}

			// DESCRIPTION
			if (description) {
				if (description.value.trim() === "" || !regexdescription.test(description.value.trim())) {
					document.getElementById("descriptionError").textContent =
						"La description contient des caractères invalides";
					document.getElementById("descriptionError").style.color = "red";
					valid = false;
				}
			}

			// RESPONSABLE
			if (responsable) {
				if (responsable.value.trim() === "" || !regexresponsable.test(responsable.value.trim())) {
					document.getElementById("responsableError").textContent =
						"Le nom et le prénom doivent contenir uniquement des lettres";
					document.getElementById("responsableError").style.color = "red";
					valid = false;
				}
			}

			// BLOCAGE
			if (!valid) {
				event.preventDefault(); // Bloquer l’envoi
				console.log("Formulaire bloqué");
			} else {
				console.log("Formulaire valide");
			}
		});
	}
});

document.addEventListener("DOMContentLoaded", function () {
  console.log("Filtre Actif");

  const search = document.getElementById("recherche");
  const statut = document.getElementById("filtre_statut");
  const priorite = document.getElementById("filtre_priorite");

  if (!search) {
	console.log("Champ Recherche Introuvable");
	return;
  }

  function filtrer() {
	const txt = search.value.toLowerCase();
	const st = statut.value.toLowerCase();
	const pr = priorite.value.toLowerCase();

	document.querySelectorAll(".task-card").forEach((card) => {
	  const titre = card.querySelector(".titre")?.innerText.toLowerCase() || "";
	  const desc =
		card.querySelector(".description")?.innerText.toLowerCase() || "";

	  // Recuperation des Classes Badges
	  const badges = card.querySelectorAll(".badge");

	  const badgePriorite = badges[0]?.innerText.toLowerCase() || "";
	  const badgeStatut = badges[1]?.innerText.toLowerCase() || "";

	  const okSearch = titre.includes(txt) || desc.includes(txt);

	  const okStatut = !st || badgeStatut.includes(st);

	  const okPriorite = !pr || badgePriorite.includes(pr);

	  card.style.display = okSearch && okStatut && okPriorite ? "" : "none";
	});
  }

  search.addEventListener("input", filtrer);
  statut.addEventListener("change", filtrer);
  priorite.addEventListener("change", filtrer);

  window.resetFiltres = function () {
	search.value = "";
	statut.value = "";
	priorite.value = "";
	filtrer();
  };
});

