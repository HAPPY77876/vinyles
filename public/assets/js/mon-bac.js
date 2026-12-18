// Mon bac : compteur du haut sur toutes les pages, liste des titres sur la page /mon-bac
// Avec un compte le bac est sur le serveur, sans compte il est gardé dans le navigateur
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

// Bac du navigateur : une liste d'ids de titres, par exemple [4, 21]
const CLE_BAC = 'vinyles_bac';
let connecte = false;

// localStorage peut être refusé (navigation privée) : dans ce cas le bac est vide
function lireBacLocal() {
    try {
        const ids = JSON.parse(localStorage.getItem(CLE_BAC)) ?? [];
        return Array.isArray(ids) ? ids.filter(Number.isInteger) : [];
    } catch {
        return [];
    }
}

function ecrireBacLocal(ids) {
    try {
        localStorage.setItem(CLE_BAC, JSON.stringify(ids));
    } catch {
        // rien à faire, le bac ne sera simplement pas gardé
    }
}

// Pour le bouton « Ajouter au bac » de la fiche disque quand le visiteur n'a pas de compte
export function ajouterAuBacLocal(albumId) {
    const ids = lireBacLocal();
    if (!ids.includes(albumId)) {
        ids.push(albumId);
        ecrireBacLocal(ids);
    }
    mettreAJourCompteurs(ids.length);
}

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

// Sans compte : on charge chaque titre gardé dans le navigateur
async function afficherBacLocal() {
    const ids = lireBacLocal();
    mettreAJourCompteurs(ids.length);

    // Sur les autres pages il n'y a que le compteur, pas besoin de charger les titres
    if (!liste) {
        return;
    }

    const albums = [];
    const idsValides = [];
    for (const id of ids) {
        try {
            const reponse = await api.album(id, 'ecoute');
            albums.push({ ...reponse.album, lien: '/musique?album=' + id });
            idsValides.push(id);
        } catch (erreur) {
            // 404 : le disque n'existe plus, on le sort du bac. Sinon on le garde pour plus tard
            if (erreur.statut !== 404) {
                idsValides.push(id);
                console.error(erreur);
            }
        }
    }
    ecrireBacLocal(idsValides);
    afficherBac({ nombre: albums.length, albums });
}

async function chargerBac() {
    try {
        let { bac } = await api.lireBac();
        connecte = true;

        // Il reste des titres dans le navigateur : le visiteur vient de se connecter,
        // on les verse dans son bac de compte (RG10)
        const idsLocaux = lireBacLocal();
        if (idsLocaux.length > 0) {
            try {
                ({ bac } = await api.fusionnerBac(idsLocaux));
                ecrireBacLocal([]);
            } catch (erreur) {
                console.error(erreur);
            }
        }
        afficherBac(bac);
    } catch (erreur) {
        // 401 veut dire pas connecté : on passe au bac du navigateur
        if (erreur.statut === 401) {
            afficherBacLocal();
        } else {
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
        const albumId = Number(bouton.dataset.albumId);

        bouton.disabled = true;
        erreurBac.hidden = true;
        try {
            let nombre;
            if (connecte) {
                const { bac } = await api.retirerDuBac(albumId);
                afficherBac(bac);
                nombre = bac.nombre;
            } else {
                const ids = lireBacLocal().filter((id) => id !== albumId);
                ecrireBacLocal(ids);
                bouton.closest('li').remove();
                mettreAJourCompteurs(ids.length);
                nombre = ids.length;
            }

            // Le bouton cliqué a disparu, le focus va au titre suivant ou au lien du hall
            const prochain = idSuivant ? liste.querySelector('.btn-retirer[data-album-id="' + idSuivant + '"]') : null;
            if (prochain) {
                prochain.focus();
            } else if (nombre === 0) {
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
