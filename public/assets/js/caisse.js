// Caisse : on lance l'animation du ticket, puis on le remplit avec le récap de la visite
import * as api from './api.js';

// le ticket de la page
const ticket = document.querySelector('.ticket');

// Si le visiteur a demandé moins d'animations on laisse le ticket tel quel
const moinsDAnimations = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function lancerAnimation() {
    // Les morceaux du ticket l'un après l'autre
    const morceaux = ticket.querySelectorAll('.ticket__lignes > div, h2, .carte-album, .ticket__phrase, .ticket__boutons');

    // chaque morceau arrive 150 ms après le précédent
    let delai = 600; // on attend que le ticket soit sorti
    for (const morceau of morceaux) {
        morceau.classList.add('ticket__morceau');
        morceau.style.animationDelay = delai + 'ms';
        delai = delai + 150;
    }

    // on lance la sortie du ticket
    ticket.classList.add('ticket--impression');
}

// textContent et pas innerHTML : un texte venant de la base ne peut pas injecter de code
function ecrire(id, texte) {
    document.getElementById(id).textContent = texte;
}

// La carte du disque conseillé, même structure que les autres cartes de la charte
function afficherConseil(conseil) {
    const carte = document.getElementById('dernier-conseil');
    const artiste = conseil.artiste.nom || '';

    if (conseil.pochette_url) {
        const pochette = document.createElement('img');
        pochette.className = 'carte-album__pochette';
        pochette.src = conseil.pochette_url;
        pochette.alt = 'Pochette de ' + conseil.titre + ', ' + artiste;
        pochette.width = 74;
        pochette.height = 74;
        pochette.loading = 'lazy';
        carte.appendChild(pochette);
    }

    const infos = document.createElement('div');
    const titre = document.createElement('h3');
    titre.className = 'carte-album__titre';
    const lien = document.createElement('a');
    lien.href = conseil.lien;
    lien.textContent = conseil.titre;
    titre.appendChild(lien);
    infos.appendChild(titre);

    const nomArtiste = document.createElement('p');
    nomArtiste.className = 'carte-album__artiste';
    nomArtiste.textContent = artiste;
    infos.appendChild(nomArtiste);

    carte.appendChild(infos);
    carte.hidden = false;
}

async function remplirTicket() {
    // Le jeton de la visite est gardé par le comptoir (comptoir.js d'Annah)
    let jeton = null;
    try {
        jeton = sessionStorage.getItem('vinyles_visite');
    } catch (erreur) {
        // mémoire du navigateur bloquée : on fait comme s'il n'y avait pas de visite
    }

    if (!jeton) {
        document.getElementById('ticket-sans-visite').hidden = false;
        return;
    }

    try {
        const recap = await api.recapVisite(jeton);

        if (recap.pieces.length > 0) {
            const liste = document.getElementById('recap-pieces');
            liste.innerHTML = '';
            for (const piece of recap.pieces) {
                const li = document.createElement('li');
                li.textContent = piece.nom;
                liste.appendChild(li);
            }
        }

        ecrire('recap-ecoutes', recap.titres_ecoutes);
        if (recap.genre_du_jour) {
            ecrire('recap-genre', recap.genre_du_jour.nom);
        }
        if (recap.humeur) {
            ecrire('recap-humeur', recap.humeur.libelle);
        }
        if (recap.conseil) {
            afficherConseil(recap.conseil);
        }

        // la visite est finie, on oublie le jeton
        sessionStorage.removeItem('vinyles_visite');
    } catch (erreur) {
        // jeton inconnu ou serveur indisponible : on garde les « – »
        console.error(erreur);
        document.getElementById('ticket-sans-visite').hidden = false;
    }
}

if (ticket) {
    if (!moinsDAnimations) {
        lancerAnimation();
    }
    remplirTicket();
}
