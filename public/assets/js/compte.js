const boutonCompte = document.querySelector('#bouton-compte');
const fenetreCompte = document.querySelector('#fenetre-compte');
let panneauCompte = document.querySelector('.compte');
const pageCompte = panneauCompte?.parentElement;

function preparerCompte() {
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

    const choix = panneauCompte.querySelector('.choix-compte');
    const espace = panneauCompte.querySelector('#espace-perso');
    const pseudo = panneauCompte.querySelector('#pseudo-utilisateur');
    const suppression = panneauCompte.querySelector('#confirmation-suppression');
    const statut = panneauCompte.querySelector('#message-compte');
    const titre = panneauCompte.querySelector('h1');

    function viderFormulaires() {
        formulaireConnexion.reset();
        formulaireInscription.reset();
        verifierConfirmation();
    }

    // Démo locale en attendant l’API. Seul le pseudo est affiché sur la page.
    function simulerConnexion(event) {
        event.preventDefault();
        const nom = event.target === formulaireInscription
            ? formulaireInscription.elements.pseudo.value.trim() : 'Matéo';
        if (!nom) {
            formulaireInscription.elements.pseudo.focus();
            statut.textContent = 'Saisis un pseudo avec au moins un caractère visible.';
            return;
        }
        viderFormulaires();
        pseudo.textContent = nom;
        boutonCompte.textContent = nom;
        choix.hidden = true;
        formulaireConnexion.hidden = true;
        formulaireInscription.hidden = true;
        espace.hidden = false;
        statut.textContent = 'Connexion simulée.';
        titre.focus();
    }

    function deconnecter() {
        viderFormulaires();
        espace.hidden = true;
        choix.hidden = false;
        pseudo.textContent = '';
        boutonCompte.textContent = 'Se connecter';
        afficherInscription(false);
        statut.textContent = 'Déconnexion simulée.';
        boutonConnexion.focus();
    }

    formulaireConnexion.addEventListener('submit', simulerConnexion);
    formulaireInscription.addEventListener('submit', simulerConnexion);
    panneauCompte.querySelector('#deconnexion').addEventListener('click', deconnecter);
    panneauCompte.querySelector('#supprimer-compte').addEventListener('click', () => suppression.showModal());
    panneauCompte.querySelector('#annuler-suppression').addEventListener('click', () => suppression.close());
    panneauCompte.querySelector('#confirmer-suppression').addEventListener('click', () => {
        suppression.close();
        deconnecter();
        statut.textContent = 'Suppression simulée.';
    });

    const fermer = panneauCompte.querySelector('#fermer-compte');
    fermer.addEventListener('click', () => fenetreCompte.close());
    fenetreCompte.addEventListener('close', () => {
        viderFormulaires();
        if (pageCompte) {
            fermer.hidden = true;
            pageCompte.append(panneauCompte);
        }
        boutonCompte.focus();
    });
}

// Sur /compte, réutiliser le panneau existant pour éviter les identifiants en double.
if (panneauCompte) preparerCompte();

async function ouvrirCompte() {
    if (!panneauCompte) {
        boutonCompte.disabled = true;
        try {
            const reponse = await fetch('/compte');
            if (!reponse.ok) throw new Error('Compte indisponible');
            const page = new DOMParser().parseFromString(await reponse.text(), 'text/html');
            panneauCompte = page.querySelector('.compte');
            if (!panneauCompte) throw new Error('Panneau absent');
            preparerCompte();
        } catch {
            boutonCompte.textContent = 'Réessayer la connexion';
            boutonCompte.disabled = false;
            boutonCompte.focus();
            return;
        } finally {
            boutonCompte.disabled = false;
        }
    }
    fenetreCompte.append(panneauCompte);
    panneauCompte.querySelector('#fermer-compte').hidden = false;
    fenetreCompte.showModal();
    panneauCompte.querySelector('h1').focus();
}

boutonCompte.addEventListener('click', ouvrirCompte);
