// Mon bac : compteur du haut sur toutes les pages, liste des titres sur la page /mon-bac
import * as api from './api.js';

const boutonBac = document.querySelector('#bouton-bac');
const compteurBac = document.querySelector('#compteur-bac');

// Ces éléments n'existent que sur la page Mon bac, pour un membre connecté
const liste = document.querySelector('#liste-bac');
const modeleCarte = document.querySelector('#modele-carte-bac');
const bacVide = document.querySelector('#bac-vide');
const nbAlbums = document.querySelector('#nb-albums');
const nbAlbumsTexte = document.querySelector('#nb-albums-texte');
const erreurBac = document.querySelector('#erreur-bac');
const blocAvis = document.querySelector('#bloc-avis');
const modeleAvis = document.querySelector('#modele-avis');

// Le bouton Mon bac du haut mène à la page
if (boutonBac) {
    boutonBac.addEventListener('click', () => {
        window.location.href = '/mon-bac';
    });
}

function mettreAJourCompteurs(nombre) {
    if (compteurBac) {
        compteurBac.textContent = '(' + nombre + ')';
    }
    if (nbAlbums) {
        nbAlbums.textContent = nombre;
        nbAlbumsTexte.textContent = nombre > 1 ? 'titres mis de côté' : 'titre mis de côté';
        bacVide.hidden = nombre > 0;
    }
}

// Copie le modèle de carte et le remplit avec un titre du bac
function creerCarte(album) {
    const carte = modeleCarte.content.firstElementChild.cloneNode(true);
    const artiste = album.artiste.nom ?? '';
    carte.dataset.albumId = album.id;

    const pochette = carte.querySelector('.carte-album__pochette');
    if (album.pochette_url) {
        pochette.src = album.pochette_url;
        pochette.alt = 'Pochette de ' + album.titre + ', ' + artiste;
    } else {
        pochette.remove();
    }

    const lien = carte.querySelector('.carte-album__titre a');
    lien.href = album.lien;
    lien.textContent = album.titre;
    carte.querySelector('.carte-album__artiste').textContent = artiste;

    const bouton = carte.querySelector('.btn-retirer');
    bouton.dataset.albumId = album.id;
    bouton.querySelector('.visuellement-cache').textContent = ' ' + album.titre;

    return carte;
}

// Le serveur renvoie le bac à jour, on redessine compteurs et liste avec
function afficherBac(bac) {
    mettreAJourCompteurs(bac.nombre);
    if (liste) {
        liste.replaceChildren(...bac.albums.map(creerCarte));
    }
}

async function chargerBac() {
    try {
        const { bac } = await api.lireBac();
        afficherBac(bac);
    } catch (erreur) {
        // 401 veut dire pas connecté : pas de bac, le compteur reste à (0)
        if (erreur.statut !== 401) {
            console.error(erreur);
        }
    }
}

chargerBac();

// Texte et classe du badge pour chaque statut de la base
const badges = {
    en_attente: { texte: 'En attente', classe: 'badge--attente' },
    validee: { texte: 'Validé', classe: 'badge--valide' },
    refusee: { texte: 'Refusé', classe: 'badge--refuse' },
};

function creerAvis(contribution) {
    const ligne = modeleAvis.content.firstElementChild.cloneNode(true);
    const badge = badges[contribution.statut];

    // Les souvenirs passent aussi par la modération, on les garde en le précisant
    let titre = contribution.album_titre;
    if (contribution.type === 'souvenir') {
        titre += ' (souvenir)';
    }
    ligne.querySelector('.avis-titre').textContent = titre;
    ligne.querySelector('.badge').textContent = badge.texte;
    ligne.querySelector('.badge').classList.add(badge.classe);

    // Le motif n'existe que pour un avis refusé
    if (contribution.statut === 'refusee' && contribution.motif_refus) {
        const motif = ligne.querySelector('.avis-motif');
        motif.textContent = 'motif : ' + contribution.motif_refus;
        motif.hidden = false;
    }
    return ligne;
}

async function chargerAvis() {
    try {
        const { contributions } = await api.mesContributions();
        // Pas d'avis : le bloc reste caché
        if (contributions.length > 0) {
            blocAvis.querySelector('.mes-avis').replaceChildren(...contributions.map(creerAvis));
            blocAvis.hidden = false;
        }
    } catch (erreur) {
        console.error(erreur);
    }
}

// Le bloc des avis n'est dans la page que pour un membre sur /mon-bac
if (blocAvis) {
    chargerAvis();
}

// Un seul écouteur sur la liste, il sert pour tous les boutons Retirer
if (liste) {
    liste.addEventListener('click', async (evenement) => {
        const bouton = evenement.target.closest('.btn-retirer');
        if (!bouton) {
            return;
        }

        // On retient la carte suivante pour y remettre le focus après
        const carteSuivante = bouton.closest('li').nextElementSibling;
        const idSuivant = carteSuivante ? carteSuivante.dataset.albumId : null;

        bouton.disabled = true;
        erreurBac.hidden = true;
        try {
            const { bac } = await api.retirerDuBac(Number(bouton.dataset.albumId));
            afficherBac(bac);

            // Le bouton cliqué a disparu, le focus va au titre suivant ou au lien du hall
            const prochain = idSuivant ? liste.querySelector('.btn-retirer[data-album-id="' + idSuivant + '"]') : null;
            if (prochain) {
                prochain.focus();
            } else if (bac.nombre === 0) {
                bacVide.querySelector('a').focus();
            }
        } catch (erreur) {
            erreurBac.textContent = erreur.message;
            erreurBac.hidden = false;
            bouton.disabled = false;
            bouton.focus();
        }
    });
}
