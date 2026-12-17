// Récupération de l'emplacement du lecteur Spotify
const lecteur = document.querySelector("#lecteur");
if (lecteur) {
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
  lecteur.append(information);
}
