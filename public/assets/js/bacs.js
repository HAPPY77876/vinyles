// bacs.js – module JavaScript (bacs)
import * as api from './api.js';

const piece = document.querySelector('.piece');
const liste = document.querySelector('#bacs');
const message = document.querySelector('#piece-message');

function lireReglages() {
    try {
        return JSON.parse(localStorage.getItem('vinyles_reglages')) ?? {};
    } catch {
        return {};
    }
}

function creerCarte(album) {
    const carte = document.createElement('li');
    carte.className = 'carte-album';
    carte.innerHTML = `
    <img class="carte-album__pochette" alt="" loading="lazy">
    <h3 class="carte-album__titre"><a></a></h3>
    <p class="carte-album__artiste"></p>`;
    carte.querySelector('img').src = album.pochette_url;
    carte.querySelector('a').href = `/musique?album=${album.id}`;
    carte.querySelector('a').textContent = album.titre;
    carte.querySelector('p').textContent = album.annee;

    if (album.conseille) {
        const badge = document.createElement('span');
        badge.className = 'badge badge--conseillee';
        badge.textContent = 'Conseillé';
        carte.append(badge);
    }

    return carte;
}

function creerBac(bac) {
    const element = document.createElement('li');
    element.className = 'bac';
    element.id = `bac-${bac.numero_bac}`;
    const titre = document.createElement('h2');
    titre.className = 'bac__artiste';
    titre.textContent = bac.artiste.nom;
    const grille = document.createElement('ul');
    grille.className = 'grille-cartes';
    bac.albums.forEach((album) => grille.append(creerCarte(album)));
    element.append(titre, grille);
    return element;
}

async function chargerBacs() {
    const reglages = lireReglages();
    try {
        const reponse = await api.bacs(piece.dataset.porte, reglages.humeur, reglages.temps);
        reponse.bacs.forEach((bac) => liste.append(creerBac(bac)));
        message.textContent = '';
    } catch (erreur) {
        message.textContent = "Les bacs n'ont pas pu se charger. Réessaie dans un instant.";
    }
}

if (piece) {
    chargerBacs();
    const jeton = sessionStorage.getItem('vinyles_visite');
    if (jeton) {
        api.enregistrerEvenement(jeton, { type: 'entree_piece', porte_id: Number(piece.dataset.porteId) })
            .catch(() => { });
    }
}