import { envoyerContribution } from "./api.js";

// Récupération du formulaire et de la zone de texte
const formulaire = document.querySelector("#form-contribution");
const texte = document.querySelector("#texte-contribution");

if (formulaire && texte) {
  // Récupération du bouton et du message d'aide
  const bouton = formulaire.querySelector('button[type="submit"]');
  const aide = document.querySelector("#aide-contribution");

  // Le lecteur d'écran annonce le résultat de l'envoi.
  const message = document.createElement("p");
  message.setAttribute("aria-live", "polite");
  formulaire.append(message);

  // Création du compteur de caractères
  const compteur = document.createElement("p");
  texte.after(compteur);

  // Vérification de la longueur du texte (RG12)
  function verifierTexte() {
    const longueur = texte.value.length;

    compteur.textContent = longueur + " / 500";

    if (longueur < 10 || longueur > 500) {
      bouton.disabled = true;
      aide.textContent = "Le texte doit contenir entre 10 et 500 caractères.";
    } else {
      bouton.disabled = false;
      aide.textContent = "La longueur du texte est correcte.";
    }
  }

  texte.addEventListener("input", verifierTexte);
  verifierTexte();

  formulaire.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (bouton.disabled || !formulaire.reportValidity()) return;

    const idAlbum = Number(formulaire.dataset.albumId);
    const type = formulaire.elements.namedItem("type").value;

    // Le serveur doit renseigner l'identifiant du disque avant l'envoi.
    if (!Number.isSafeInteger(idAlbum) || idAlbum < 1) {
      message.textContent = "Oups, réessaie dans un instant.";
      return;
    }

    // Éviter les doubles envois et garder la saisie en cas d'erreur.
    bouton.disabled = true;
    texte.readOnly = true;
    const choix = formulaire.querySelector("fieldset");
    choix.disabled = true;
    message.textContent = "Envoi en cours…";

    try {
      await envoyerContribution(idAlbum, type, texte.value);
      formulaire.reset();
      message.textContent = "Merci ! Ton avis est en attente de validation.";
    } catch (erreur) {
      if (erreur.statut === 401) {
        const lien = document.createElement("a");
        lien.href = "/compte";
        lien.textContent = "Connecte-toi pour laisser un avis";
        message.replaceChildren(lien);
      } else if (erreur.statut === 429) {
        message.textContent = "Tu as atteint la limite de 10 avis aujourd'hui.";
      } else {
        message.textContent = "Oups, réessaie dans un instant.";
      }
    } finally {
      choix.disabled = false;
      texte.readOnly = false;
      verifierTexte();
    }
  });
}
