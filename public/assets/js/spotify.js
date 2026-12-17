// Option Spotify (B08) : la fenêtre de connexion et le bouton « Ajouter à ma playlist »
import * as api from './api.js';

// les éléments du partial bouton-spotify.php
const fenetre = document.getElementById('fenetre-spotify');
const boutonOuvrir = document.getElementById('ouvrir-spotify');
const boutonPlaylist = document.getElementById('ajouter-playlist');
const boutonPlusTard = document.getElementById('plus-tard');
const lienConnexion = document.getElementById('connexion-spotify');
const boutonBarre = document.getElementById('bouton-spotify');
const message = document.getElementById('message-spotify');

// data-spotify-connecte="1" sur la page quand le visiteur est connecté
const connecte = document.querySelector('[data-spotify-connecte="1"]') !== null;

// ouvre la fenêtre si elle n'est pas déjà ouverte
function ouvrir() {
    if (fenetre && !fenetre.open) {
        fenetre.showModal();
    }
}

// Tant que ajouterPlaylist() n'existe pas dans api.js, on affiche l'erreur (pas de faux succès)
async function ajouter(idPiste) {
    if (typeof api.ajouterPlaylist !== 'function') {
        throw new Error('ajouterPlaylist() pas encore prête');
    }
    return await api.ajouterPlaylist(idPiste);
}

// connecté : on affiche « Ajouter à ma playlist » à la place
if (connecte) {
    if (boutonBarre) {
        boutonBarre.textContent = 'Spotify ✓';
    }
    if (boutonOuvrir && boutonPlaylist) {
        document.getElementById('zone-ouvrir').hidden = true;
        document.getElementById('zone-playlist').hidden = false;
    }
} else {
    // pas connecté : les boutons ouvrent la fenêtre
    if (boutonOuvrir) {
        boutonOuvrir.addEventListener('click', ouvrir);
    }
    if (boutonBarre) {
        boutonBarre.addEventListener('click', ouvrir);
    }
}

// « Plus tard » ferme juste la fenêtre, elle ne s'ouvre qu'au clic sur un bouton Spotify
if (boutonPlusTard) {
    boutonPlusTard.addEventListener('click', function () {
        fenetre.close();
    });
}

// La connexion s'ouvre dans une petite fenêtre à part, pour ne pas quitter le magasin
if (lienConnexion) {
    lienConnexion.addEventListener('click', function (event) {
        const popup = window.open('/spotify/connexion', 'spotify', 'width=500,height=700');
        // si le navigateur bloque la fenêtre, le lien marche normalement
        if (popup) {
            event.preventDefault();
            fenetre.close();
        }
    });
}

// Échap ferme déjà la fenêtre tout seul grâce à showModal()

// ajout à la playlist, avec un message si ça marche ou pas
if (boutonPlaylist) {
    boutonPlaylist.addEventListener('click', async function () {
        boutonPlaylist.disabled = true;
        try {
            await ajouter(boutonPlaylist.dataset.pisteId);
            message.className = 'message-succes';
            message.textContent = 'Ajouté à ta playlist';
        } catch (erreur) {
            message.className = 'message-erreur';
            message.textContent = "Impossible d'ajouter ce titre pour le moment, réessaie plus tard.";
        }
        boutonPlaylist.disabled = false;
    });
}
