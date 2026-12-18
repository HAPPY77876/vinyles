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
