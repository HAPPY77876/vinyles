// Option Spotify (B08) : la fenêtre de connexion et le bouton « Ajouter à ma playlist »
import * as api from './api.js';

// les éléments du partial bouton-spotify.php
const fenetre = document.getElementById('fenetre-spotify');
const boutonOuvrir = document.getElementById('ouvrir-spotify');
const boutonPlaylist = document.getElementById('ajouter-playlist');
const boutonPlusTard = document.getElementById('plus-tard');
const boutonBarre = document.getElementById('bouton-spotify');
const message = document.getElementById('message-spotify');

// Le style de la fenêtre est dans spotify.css, chargé ici en attendant qu'il soit dans layout.php
if (fenetre && !document.querySelector('link[href="/assets/css/spotify.css"]')) {
    const style = document.createElement('link');
    style.rel = 'stylesheet';
    style.href = '/assets/css/spotify.css';
    document.head.appendChild(style);
}

// data-spotify-connecte="1" sur la page quand le visiteur est connecté
const connecte = document.querySelector('[data-spotify-connecte="1"]') !== null;

// ouvre la fenêtre si elle n'est pas déjà ouverte
function ouvrir() {
    if (fenetre && !fenetre.open) {
        fenetre.showModal();
    }
}

// Faux ajout tant que ajouterPlaylist() n'existe pas encore dans api.js
async function ajouter(idPiste) {
    if (typeof api.ajouterPlaylist === 'function') {
        return await api.ajouterPlaylist(idPiste);
    }
    return true;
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

    // On propose la fenêtre une seule fois, tant que le visiteur n'a pas dit « Plus tard »
    let refus = null;
    try {
        refus = localStorage.getItem('spotify-plus-tard');
    } catch (erreur) {
        // navigation privée on ne retient rien
    }
    if (fenetre && refus === null) {
        ouvrir();
    }
}

// « Plus tard » : on retient le refus et on ferme
if (boutonPlusTard) {
    boutonPlusTard.addEventListener('click', function () {
        try {
            localStorage.setItem('spotify-plus-tard', '1');
        } catch (erreur) {
            // pareil, navigation privée on ne retient rien
        }
        fenetre.close();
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
