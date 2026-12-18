import * as api from './api.js';

const boutonCompte = document.querySelector('#bouton-compte');
const fenetreCompte = document.querySelector('#fenetre-compte');
let panneauCompte = document.querySelector('.compte');
const pageCompte = panneauCompte?.parentElement;

let utilisateur = null;
let erreurSession = '';

async function chargerSession() {
    try {
        const session = await api.moi();
        utilisateur = session.utilisateur;
        if (utilisateur) boutonCompte.textContent = utilisateur.pseudo;
    } catch (erreur) {
        erreurSession = erreur.message;
    }
}

function afficherSession() {
    panneauCompte.querySelector('#message-compte').textContent = erreurSession;
    if (utilisateur) {
        panneauCompte.querySelector('.choix-compte').hidden = true;
        panneauCompte.querySelector('#form-connexion').hidden = true;
        panneauCompte.querySelector('#form-inscription').hidden = true;
        panneauCompte.querySelector('#espace-perso').hidden = false;
        panneauCompte.querySelector('#pseudo-utilisateur').textContent = utilisateur.pseudo;
    }
}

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
        panneauCompte.querySelector('#message-compte').textContent = '';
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

    const statut = panneauCompte.querySelector('#message-compte');

    function viderFormulaires() {
        formulaireConnexion.reset();
        formulaireInscription.reset();
        verifierConfirmation();
    }

    afficherSession();

    // Après connexion, mon-bac.js fusionne le bac visiteur au rechargement.
    async function envoyer(bouton, action, zoneErreur) {
        if (bouton.disabled) return;
        bouton.disabled = true;
        zoneErreur.textContent = '';
        try {
            await action();
            location.reload();
        } catch (erreur) {
            zoneErreur.textContent = erreur.message;
            bouton.disabled = false;
        }
    }

    formulaireConnexion.addEventListener('submit', event => {
        event.preventDefault();
        const champs = formulaireConnexion.elements;
        envoyer(formulaireConnexion.querySelector('button[type="submit"]'),
            () => api.connexion(champs.email.value.trim(), champs.mot_de_passe.value), statut);
    });

    formulaireInscription.addEventListener('submit', event => {
        event.preventDefault();
        const champs = formulaireInscription.elements;
        envoyer(formulaireInscription.querySelector('button[type="submit"]'),
            () => api.inscription(champs.pseudo.value.trim(), champs.email.value.trim(), motDePasse.value), statut);
    });

    const deconnexion = panneauCompte.querySelector('#deconnexion');
    deconnexion.addEventListener('click', () => envoyer(deconnexion, api.deconnexion, statut));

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
if (boutonCompte && fenetreCompte) {
    if (panneauCompte) preparerCompte();
    const sessionPrete = chargerSession().then(() => {
        if (panneauCompte) afficherSession();
    });
    boutonCompte.addEventListener('click', async () => {
        await sessionPrete;
        if (!fenetreCompte.open) ouvrirCompte();
    });
}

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
