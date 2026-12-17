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
// Modération (A4, RG13) : valider, ou refuser avec un motif, sans recharger la page
// ---------------------------------------------------------------------

const LIBELLES_STATUT = { en_attente: 'En attente', validee: 'Validée', refusee: 'Refusée' };
const CLASSES_STATUT = { en_attente: 'badge--attente', validee: 'badge--valide', refusee: 'badge--refuse' };

function dateLisible(date) {
    return date ? new Date(date.replace(' ', 'T')).toLocaleString('fr-FR', { dateStyle: 'short', timeStyle: 'short' }) : '–';
}

async function moderation() {
    const liste = document.querySelector('#moderation-liste');
    const message = document.querySelector('#moderation-message');
    const onglets = document.querySelectorAll('.admin-onglets button');
    let statutAffiche = 'en_attente';

    function annoncer(texte, erreur = false) {
        message.className = erreur ? 'message-erreur' : 'message-succes';
        message.textContent = texte;
    }

    function carte(contribution) {
        const article = creer('article', '', { class: 'admin-contribution', 'aria-labelledby': 'contribution-' + contribution.id });
        const entete = creer('header', '', { class: 'admin-contribution__entete' });
        entete.append(
            creer('h2', (contribution.type === 'souvenir' ? 'Souvenir' : 'Avis') + ' sur « ' + contribution.album_titre + ' »', { id: 'contribution-' + contribution.id }),
            creer('span', LIBELLES_STATUT[contribution.statut], { class: 'badge ' + CLASSES_STATUT[contribution.statut] }),
        );
        article.append(
            entete,
            creer('p', 'Par ' + contribution.auteur + ', le ' + dateLisible(contribution.date_creation), { class: 'texte-petit' }),
            creer('blockquote', contribution.texte, { class: 'admin-contribution__texte' }),
        );
        if (contribution.statut === 'refusee' && contribution.motif_refus) {
            article.append(creer('p', 'Motif du refus : ' + contribution.motif_refus, { class: 'texte-petit' }));
        }
        if (contribution.statut !== 'en_attente') return article;

        // Les actions : valider tout de suite, ou ouvrir le champ du motif pour refuser
        const actions = creer('div', '', { class: 'admin-contribution__actions' });
        const valider = creer('button', 'Valider', { type: 'button', class: 'btn' });
        const refuser = creer('button', 'Refuser…', { type: 'button', class: 'btn-secondaire', 'aria-expanded': 'false' });
        actions.append(valider, refuser);

        const formRefus = creer('form', '', { class: 'admin-refus', hidden: '', novalidate: '' });
        const idMotif = 'motif-' + contribution.id;
        formRefus.append(
            creer('label', 'Motif du refus (visible par l\'auteur)', { for: idMotif }),
            creer('textarea', '', { id: idMotif, rows: '2', maxlength: '255', required: '' }),
            creer('button', 'Confirmer le refus', { type: 'submit', class: 'btn' }),
        );
        article.append(actions, formRefus);

        async function decider(action, motif) {
            for (const bouton of article.querySelectorAll('button')) bouton.disabled = true;
            try {
                if (action === 'valider') await api.adminValider(contribution.id);
                else await api.adminRefuser(contribution.id, motif);
                annoncer(action === 'valider'
                    ? 'Contribution validée : elle est maintenant visible sur la fiche du disque.'
                    : 'Contribution refusée : l\'auteur verra le motif dans son espace.');
                article.remove();
                if (!liste.querySelector('.admin-contribution')) liste.append(creer('p', 'Plus rien à modérer.', { class: 'admin-vide' }));
            } catch (erreur) {
                annoncer(erreur.message, true);
                for (const bouton of article.querySelectorAll('button')) bouton.disabled = false;
            }
        }

        valider.addEventListener('click', () => decider('valider'));
        refuser.addEventListener('click', () => {
            formRefus.hidden = !formRefus.hidden;
            refuser.setAttribute('aria-expanded', String(!formRefus.hidden));
            if (!formRefus.hidden) formRefus.querySelector('textarea').focus();
        });
        formRefus.addEventListener('submit', (evenement) => {
            evenement.preventDefault();
            const motif = formRefus.querySelector('textarea').value.trim();
            if (motif === '') {
                annoncer('Écris le motif du refus : l\'auteur doit savoir pourquoi (RG13).', true);
                formRefus.querySelector('textarea').focus();
                return;
            }
            decider('refuser', motif);
        });
        return article;
    }

    async function charger(statut) {
        statutAffiche = statut;
        for (const onglet of onglets) onglet.setAttribute('aria-pressed', String(onglet.dataset.statut === statut));
        liste.replaceChildren(creer('p', 'Chargement…'));
        try {
            const { contributions } = await api.adminContributions(statut);
            liste.replaceChildren(...(contributions.length
                ? contributions.map(carte)
                : [creer('p', statut === 'en_attente' ? 'Rien à modérer pour le moment.' : 'Aucune contribution ici.', { class: 'admin-vide' })]));
        } catch (erreur) {
            afficherErreur(liste, erreur);
        }
    }

    for (const onglet of onglets) onglet.addEventListener('click', () => { message.textContent = ''; charger(onglet.dataset.statut); });
    charger(statutAffiche);
}

// ---------------------------------------------------------------------
// Visites (A5, RG18) : anonymes, sans lien avec un compte (CF5)
// ---------------------------------------------------------------------

const LIBELLES = { ecoute: 'Écoute', curieux: 'Curieux', rapide: 'Rapide', flanerie: 'Flânerie' };

async function visites() {
    const zone = document.querySelector('#visites');
    try {
        const { visites } = await api.adminVisites();
        zone.replaceChildren(tableau(
            visites.length + ' visite' + (visites.length > 1 ? 's' : ''),
            ['Début', 'Mode', 'Humeur', 'Temps', 'Pièces vues', 'Disques écoutés', 'Passage à la caisse'],
            visites.map((v) => [
                dateLisible(v.debut), LIBELLES[v.mode], v.humeur, LIBELLES[v.temps],
                v.pieces.length ? v.pieces.join(', ') : 'Aucune', v.albums_ecoutes, v.fin ? dateLisible(v.fin) : 'Non',
            ]),
            'Aucune visite enregistrée pour le moment.',
        ));
    } catch (erreur) {
        afficherErreur(zone, erreur);
    }
}

// ---------------------------------------------------------------------
// Chaque page lance sa partie
// ---------------------------------------------------------------------

if (vue === 'tableau-de-bord') tableauDeBord();
if (vue === 'moderation') moderation();
if (vue === 'visites') visites();