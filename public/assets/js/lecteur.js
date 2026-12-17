import { enregistrerEvenement } from "./api.js";

// RG18 : le clic qui ouvre le lecteur compte comme une écoute.
async function enregistrerEcoute(lecteur) {
  const idAlbum = Number(lecteur.dataset.albumId);
  if (!Number.isSafeInteger(idAlbum) || idAlbum < 1) return;

  try {
    const jeton = sessionStorage.getItem("vinyles_visite");
    if (!jeton || !/^[a-f0-9]{32}$/.test(jeton)) return;

    await enregistrerEvenement(jeton, { type: "ecoute", album_id: idAlbum });
  } catch {
    // Le lecteur reste disponible si le stockage ou le serveur est bloqué.
    console.warn("L'écoute n'a pas pu être enregistrée.");
  }
}

// Récupération de l'emplacement du lecteur Spotify
function preparerLecteur(lecteur) {
  if (!lecteur || lecteur.childElementCount > 0) return;

  // Création du bouton de lecture
  const bouton = document.createElement("button");
  bouton.type = "button";
  bouton.className = "btn-spotify";
  bouton.textContent = "▶ Écouter sur Spotify";

  lecteur.append(bouton);

  // Information sur les cookies Spotify
  const information = document.createElement("p");
  information.textContent =
    "Le lecteur est fourni par Spotify, qui dépose des cookies. ";

  const lien = document.createElement("a");
  lien.href = "/rgpd";
  lien.textContent = "En savoir plus";

  information.append(lien);
  const erreur = document.createElement("span");
  erreur.setAttribute("role", "status");
  lecteur.append(information, erreur);

  // Le lecteur distant est créé uniquement après activation du bouton.
  bouton.addEventListener("click", () => {
    const fiche = lecteur.closest(".fiche-disque");
    const pistes = fiche?.querySelectorAll(".liste-titres li");
    let type = "album";
    let identifiant = lecteur.dataset.spotifyId?.trim();

    // Pour un 45 tours à un seul titre, le catalogue fournit l'identifiant de la piste.
    if (!identifiant && pistes?.length === 1) {
      type = "track";
      identifiant = pistes[0].dataset.spotifyId?.trim();
    }

    if (!/^[a-zA-Z0-9]{22}$/.test(identifiant || "")) {
      erreur.textContent = "Le lecteur Spotify est indisponible pour ce disque.";
      return;
    }

    const titre = fiche?.querySelector("h1")?.textContent.trim();
    const iframe = document.createElement("iframe");
    iframe.title = titre ? "Lecteur Spotify : " + titre : "Lecteur Spotify";
    iframe.width = "100%";
    iframe.height = "352";
    iframe.loading = "lazy";
    iframe.src = "https://open.spotify.com/embed/" + type + "/" + identifiant;
    lecteur.replaceChildren(iframe);
    iframe.focus();
    enregistrerEcoute(lecteur);
  });
}

preparerLecteur(document.querySelector("#lecteur"));

// La fenêtre du disque peut recevoir sa fiche après le chargement de la page.
const fenetreDisque = document.querySelector("#fenetre-disque");
if (fenetreDisque) {
  const observateur = new MutationObserver(() => {
    preparerLecteur(fenetreDisque.querySelector("#lecteur"));
  });
  observateur.observe(fenetreDisque, { childList: true, subtree: true });
}
