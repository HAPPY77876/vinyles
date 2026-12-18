// vitrine.js – module JavaScript (vitrine)
import * as api from './api.js';

const liste = document.querySelector('#vitrine');
const vide = document.querySelector('#vitrine-vide');

function creerCarte(album) {
    const carte = document.createElement('li');
    carte.className = 'carte-album';
    carte.dataset.albumId = album.id;
    carte.innerHTML = `
    <img class="carte-album__pochette" alt="" loading="lazy">
    <h3 class="carte-album__titre"><a></a></h3>
    <p class="carte-album__artiste"></p>`;
    carte.querySelector('img').src = album.pochette_url;
    carte.querySelector('a').href = album.lien;
    carte.querySelector('a').textContent = album.titre;
    const note = album.note_moyenne.toLocaleString('fr-FR');
    carte.querySelector('p').textContent = `${album.artiste.nom} · ★ ${note}/5`;
    return carte;
}

async function chargerVitrine() {
    try {
        const { albums } = await api.vitrine();
        if (albums.length === 0) {
            vide.hidden = false;
            return;
        }
        albums.forEach((album) => liste.append(creerCarte(album)));
    } catch {
        vide.textContent = "La vitrine n'a pas pu se charger. Entrez quand même découvrir les bacs !";
        vide.hidden = false;
    }
}

if (liste) chargerVitrine();