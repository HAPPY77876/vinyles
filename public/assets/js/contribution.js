// Récupération du formulaire et de la zone de texte
const formulaire = document.querySelector("#form-contribution");
const texte = document.querySelector("#texte-contribution");

if (formulaire && texte) {
  // Récupération du bouton et du message d'aide
  const bouton = formulaire.querySelector('button[type="submit"]');
  const aide = document.querySelector("#aide-contribution");
  // Création du compteur de caractères
  const compteur = document.createElement("p");
  compteur.textContent = "0 / 500";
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
}
