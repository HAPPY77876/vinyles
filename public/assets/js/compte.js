const panneauCompte = document.querySelector('.compte');

if (panneauCompte) {
    const formulaireConnexion = panneauCompte.querySelector('#form-connexion');
    const formulaireInscription = panneauCompte.querySelector('#form-inscription');
    const boutonConnexion = panneauCompte.querySelector('[aria-controls="form-connexion"]');
    const boutonInscription = panneauCompte.querySelector('[aria-controls="form-inscription"]');
    const motDePasse = panneauCompte.querySelector('#mdp-inscription');
    const confirmation = panneauCompte.querySelector('#confirmation');
    const message = panneauCompte.querySelector('#erreur-confirmation');

    // Le navigateur retire aussi les champs masqués de la navigation au clavier.
    function afficherInscription(inscriptionVisible) {
        formulaireInscription.hidden = !inscriptionVisible;
        formulaireConnexion.hidden = inscriptionVisible;
        boutonConnexion.setAttribute('aria-pressed', String(!inscriptionVisible));
        boutonInscription.setAttribute('aria-pressed', String(inscriptionVisible));
    }

    boutonConnexion.addEventListener('click', () => afficherInscription(false));
    boutonInscription.addEventListener('click', () => afficherInscription(true));
    afficherInscription(false);

    // Une erreur personnalisée empêche l'envoi. La chaîne vide la retire.
    function verifierConfirmation() {
        const motsDePasseDifferents = confirmation.value !== '' && confirmation.value !== motDePasse.value;
        const erreur = motsDePasseDifferents ? 'Les deux mots de passe doivent être identiques.' : '';
        confirmation.setCustomValidity(erreur);
        if (message.textContent !== erreur) {
            message.textContent = erreur;
        }
    }

    motDePasse.addEventListener('input', verifierConfirmation);
    confirmation.addEventListener('input', verifierConfirmation);
}
