// admin.js – back-office (A1 à A5). Une seule feuille de script pour les 4 pages :
// <body data-vue="…"> indique la page affichée. Le serveur vérifie le rôle admin à chaque page
// et à chaque route de l'API (RG17) : ce script ne fait qu'afficher.
import * as api from './api.js';

const vue = document.body.dataset.vue;

// ---------------------------------------------------------------------
// Petits outils d'affichage (textContent : jamais de HTML venant des données)
// ---------------------------------------------------------------------

/** Crée un élément avec un texte et des attributs : creer('td', '12', { class: 'nombre' }) */
function creer(balise, texte = '', attributs = {}) {
    const element = document.createElement(balise);
    if (texte !== '') element.textContent = texte;
    for (const [nom, valeur] of Object.entries(attributs)) element.setAttribute(nom, valeur);
    return element;
}

/** Bloc avec un titre et un tableau accessible (une ligne par élément), ou un message s'il est vide. */
let numeroBloc = 0;
function tableau(titre, colonnes, lignes, vide = 'Rien pour le moment.') {
    const idTitre = 'bloc-' + (++numeroBloc);
    const bloc = creer('section', '', { class: 'admin-bloc', 'aria-labelledby': idTitre });
    bloc.append(creer('h2', titre, { id: idTitre }));
    if (lignes.length === 0) {
        bloc.append(creer('p', vide, { class: 'admin-vide' }));
        return bloc;
    }
    const table = creer('table', '', { class: 'admin-tableau', 'aria-labelledby': idTitre });
    const entete = table.createTHead().insertRow();
    for (const colonne of colonnes) entete.append(creer('th', colonne, { scope: 'col' }));
    const corps = table.createTBody();
    for (const ligne of lignes) {
        const tr = corps.insertRow();
        for (const cellule of ligne) {
            const td = creer('td');
            if (cellule instanceof Node) td.append(cellule);
            else td.textContent = String(cellule ?? '–');
            tr.append(td);
        }
    }
    const defilement = creer('div', '', { class: 'admin-defilement' });
    defilement.append(table);
    bloc.append(defilement);
    return bloc;
}

function afficherErreur(zone, erreur) {
    zone.replaceChildren(creer('p', erreur.message || 'Erreur, réessaie dans un instant.', { class: 'message-erreur', role: 'alert' }));
}

// ---------------------------------------------------------------------
// Connexion et déconnexion (A1)
// ---------------------------------------------------------------------

const formConnexion = document.querySelector('#form-admin-connexion');
if (formConnexion) {
    const message = document.querySelector('#admin-message');
    formConnexion.addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        message.hidden = true;
        const email = formConnexion.elements.email.value.trim();
        const motDePasse = formConnexion.elements.mot_de_passe.value;
        if (!email || !motDePasse) {
            message.className = 'message-erreur';
            message.textContent = 'Indique ton e-mail et ton mot de passe.';
            message.hidden = false;
            return;
        }
        try {
            const { utilisateur } = await api.connexion(email, motDePasse);
            if (utilisateur.role !== 'admin') {
                await api.deconnexion();
                throw new Error('Ce compte n\'a pas accès au back-office.');
            }
            location.reload(); // le serveur affiche maintenant la page demandée
        } catch (erreur) {
            message.className = 'message-erreur';
            message.textContent = erreur.message;
            message.hidden = false;
            formConnexion.elements.mot_de_passe.value = '';
            formConnexion.elements.mot_de_passe.focus();
        }
    });
}

document.querySelector('#admin-deconnexion')?.addEventListener('click', async () => {
    try { await api.deconnexion(); } finally { location.href = '/admin'; }
});

// ---------------------------------------------------------------------
// Tableau de bord (A2)
// ---------------------------------------------------------------------

async function tableauDeBord() {
    const zone = document.querySelector('#stats');
    try {
        const { stats } = await api.adminStats();

        const chiffres = creer('ul', '', { class: 'admin-chiffres' });
        for (const [libelle, valeur, lien] of [
            ['Visites', stats.visites],
            ['Visites sur 7 jours', stats.visites_7_jours],
            ['Membres', stats.membres],
            ['Avis en attente', stats.avis_en_attente, '/admin/moderation'],
        ]) {
            const carte = creer('li', '', { class: 'admin-chiffre' });
            carte.append(creer('span', String(valeur), { class: 'admin-chiffre__valeur' }));
            carte.append(lien ? Object.assign(creer('a', libelle), { href: lien }) : creer('span', libelle));
            chiffres.append(carte);
        }

        const grille = creer('div', '', { class: 'admin-grille' });
        grille.append(
            tableau('Portes les plus visitées', ['Porte', 'Entrées'], stats.portes_plus_visitees.map((p) => [p.nom, p.entrees])),
            tableau('Disques les plus écoutés', ['Disque', 'Écoutes'], stats.albums_plus_ecoutes.map((a) => [a.titre, a.ecoutes]), 'Aucune écoute pour le moment.'),
            tableau('Disques les plus mis dans les bacs', ['Disque', 'Bacs'], stats.albums_plus_dans_les_bacs.map((a) => [a.titre, a.bacs]), 'Aucun disque dans les bacs pour le moment.'),
            tableau('Notes moyennes', ['Disque', 'Moyenne', 'Notes'], stats.notes_moyennes.map((a) => [a.titre, a.moyenne + ' / 5', a.nombre]), 'Aucune note pour le moment.'),
            tableau('Titres les plus likés', ['Titre', 'Disque', 'Likes'], stats.titres_plus_likes.map((t) => [t.titre, t.album_titre, t.likes]), 'Aucun like pour le moment.'),
        );

        zone.replaceChildren(chiffres, grille);
    } catch (erreur) {
        afficherErreur(zone, erreur);
    }
}

// ---------------------------------------------------------------------
// Chaque page lance sa partie
// ---------------------------------------------------------------------

if (vue === 'tableau-de-bord') tableauDeBord();