import * as api from './api.js';

const bouton = document.querySelector('.fiche-disque .btn-bac');
const message = document.querySelector('#message-ajout-bac');

// Kenan utilise la même clé pour retrouver les disques du visiteur.
function ajouterEnLocal(albumId) {
    const ids = JSON.parse(localStorage.getItem('vinyles_bac') ?? '[]');
    if (!Array.isArray(ids) || !ids.every(id => Number.isSafeInteger(id) && id > 0)) {
        throw new Error('Bac local invalide');
    }

    // RG10 : un disque ne peut apparaître qu'une fois.
    const dejaPresent = ids.includes(albumId);
    if (!dejaPresent) {
        ids.push(albumId);
        localStorage.setItem('vinyles_bac', JSON.stringify(ids));
    }
    return { nombre: ids.length, dejaPresent };
}

async function ajouterDisque() {
    if (bouton.disabled) return;
    const albumId = Number(bouton.dataset.albumId);
    if (!Number.isSafeInteger(albumId) || albumId < 1) {
        message.textContent = 'Disque introuvable.';
        return;
    }

    bouton.disabled = true;
    message.textContent = '';
    try {
        const { utilisateur } = await api.moi();
        let resultat;
        // Seule une session visiteur confirmée permet un ajout local.
        if (utilisateur === null) {
            resultat = ajouterEnLocal(albumId);
        } else {
            const { bac } = await api.ajouterAuBac(albumId);
            resultat = bac;
        }

        const compteur = document.querySelector('#compteur-bac');
        if (compteur) compteur.textContent = '(' + resultat.nombre + ')';
        message.textContent = resultat.dejaPresent
            ? 'Ce disque est déjà dans ton bac.'
            : 'Disque ajouté à ton bac.';
    } catch (erreur) {
        // Le serveur signale aussi les doublons pour les membres.
        message.textContent = erreur.statut === 422
            ? erreur.message
            : 'Impossible d’ajouter ce disque. Réessaie dans un instant.';
    } finally {
        bouton.disabled = false;
    }
}

if (bouton && message) bouton.addEventListener('click', ajouterDisque);

const fiche = document.querySelector('.fiche-disque');
const invitation = document.querySelector('#invitation-like');
const retour = document.querySelector('#message-fiche');

function signalerErreur(erreur) {
    if (erreur.statut === 401) {
        invitation.showPopover();
    } else {
        retour.textContent = 'Modification impossible. Réessaie dans un instant.';
    }
}

// On garde la dernière note confirmée pour pouvoir la rétablir en cas d'erreur.
const etoiles = fiche.querySelectorAll('input[name="note"]');
let noteSauvee = fiche.querySelector('input[name="note"]:checked')?.value;
let envoiNote = false;

function afficherNote() {
    for (const etoile of etoiles) etoile.checked = etoile.value === noteSauvee;
}

async function noterDisque(event) {
    if (envoiNote) {
        afficherNote();
        return;
    }
    envoiNote = true;
    retour.textContent = '';
    try {
        const resultat = await api.noter(Number(fiche.dataset.albumId), Number(event.target.value));
        noteSauvee = String(resultat.ma_note);
        const moyenne = resultat.note_moyenne.toFixed(1).replace('.', ',');
        fiche.querySelector('.moyenne-disque').textContent = 'Moyenne ' + moyenne + '/5';
    } catch (erreur) {
        signalerErreur(erreur);
    } finally {
        afficherNote();
        envoiNote = false;
    }
}

for (const etoile of etoiles) etoile.addEventListener('change', noterDisque);

// Les deux cœurs du 45 tours représentent la même piste (RG20).
const coeurs = fiche.querySelectorAll('.btn-like[data-piste-id]');
let envoiLike = false;

async function aimerPiste(event) {
    if (envoiLike) return;
    envoiLike = true;
    retour.textContent = '';
    try {
        const id = Number(event.currentTarget.dataset.pisteId);
        const resultat = await api.likerPiste(id);
        for (const coeur of coeurs) {
            if (Number(coeur.dataset.pisteId) === id) {
                coeur.setAttribute('aria-pressed', String(resultat.likee));
                coeur.querySelector('span').textContent = resultat.likee ? '♥' : '♡';
            }
        }
    } catch (erreur) {
        signalerErreur(erreur);
    } finally {
        envoiLike = false;
    }
}

for (const coeur of coeurs) coeur.addEventListener('click', aimerPiste);
