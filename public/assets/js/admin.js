// admin.js – back-office (A1 à A5), d'après les maquettes 10, 11, 12, 22 et 23.
// Une seule feuille de script pour toutes les pages : <body data-vue="…"> indique la page affichée.
// Le serveur vérifie le rôle admin à chaque page et à chaque route de l'API (RG17), ainsi que
// toutes les règles (RG02, RG03, RG13, RG15, RG16) : ce script affiche, et montre ses messages.
import * as api from './api.js';

const vue = document.body.dataset.vue;
const parametres = new URLSearchParams(location.search);

// =====================================================================
// Petits outils (textContent : jamais de HTML venant des données)
// =====================================================================

/** creer('td', '12', { class: 'nombre' }) */
function creer(balise, texte = '', attributs = {}) {
    const element = document.createElement(balise);
    if (texte !== '') element.textContent = texte;
    for (const [nom, valeur] of Object.entries(attributs)) {
        if (valeur !== false && valeur !== null && valeur !== undefined) element.setAttribute(nom, valeur === true ? '' : valeur);
    }
    return element;
}

/** Tableau accessible : colonnes, puis une ligne par élément (texte ou élément HTML par cellule). */
function tableau(legende, colonnes, lignes, vide = 'Rien pour le moment.') {
    if (lignes.length === 0) return creer('p', vide, { class: 'admin-vide' });
    const table = creer('table', '', { class: 'admin-tableau' });
    table.append(creer('caption', legende, { class: 'visuellement-cache' }));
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
    return defilement;
}

function dateLisible(date, avecJour = true) {
    if (!date) return '–';
    const d = new Date(date.replace(' ', 'T'));
    const heure = d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
    return avecJour ? d.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit' }) + ' · ' + heure : heure;
}

function afficherErreur(zone, erreur) {
    zone.replaceChildren(creer('p', erreur.message || 'Erreur, réessaie dans un instant.', { class: 'message-erreur', role: 'alert' }));
}

/** Message en haut de page (succès ou erreur), lu par les lecteurs d'écran. */
function annoncer(texte, erreur = false, zone = document.querySelector('#admin-message')) {
    if (!zone) return;
    zone.className = erreur ? 'message-erreur' : 'message-succes';
    zone.textContent = texte;
}

/** Un message gardé pour la page suivante (ex. « Album enregistré » après le retour à la liste). */
function messageSuivant(texte) {
    try { sessionStorage.setItem('admin_message', texte); } catch { /* pas grave */ }
}
function afficherMessageGarde() {
    try {
        const texte = sessionStorage.getItem('admin_message');
        if (texte) { annoncer(texte); sessionStorage.removeItem('admin_message'); }
    } catch { /* pas grave */ }
}

/** Fenêtre de message, ex. suppression impossible (RG16), avec un lien utile. */
function fenetreMessage(titre, texte, lien = null) {
    const fenetre = document.querySelector('#fenetre-message');
    document.querySelector('#fenetre-message-titre').textContent = titre;
    document.querySelector('#fenetre-message-texte').textContent = texte;
    const bouton = document.querySelector('#fenetre-message-lien');
    bouton.hidden = !lien;
    if (lien) { bouton.textContent = lien.texte; bouton.href = lien.href; }
    fenetre.showModal();
}
document.querySelector('#fenetre-message-fermer')?.addEventListener('click', () => document.querySelector('#fenetre-message').close());

function badge(texte, classe) {
    return creer('span', texte, { class: 'badge ' + classe });
}

function pastille(couleur) {
    return creer('span', '', { class: 'admin-pastille', style: '--pastille:' + couleur, 'aria-hidden': 'true' });
}

/** Boutons « Modifier » et « Supprimer » d'une ligne de tableau. */
function actions(libelle, surModifier, surSupprimer) {
    const zone = creer('span', '', { class: 'admin-actions' });
    const modifier = typeof surModifier === 'string'
        ? creer('a', 'Modifier', { href: surModifier, class: 'admin-action', 'aria-label': 'Modifier ' + libelle })
        : creer('button', 'Modifier', { type: 'button', class: 'admin-action', 'aria-label': 'Modifier ' + libelle });
    if (typeof surModifier === 'function') modifier.addEventListener('click', surModifier);
    const supprimer = creer('button', 'Supprimer', { type: 'button', class: 'admin-action admin-action--danger', 'aria-label': 'Supprimer ' + libelle });
    supprimer.addEventListener('click', surSupprimer);
    zone.append(modifier, supprimer);
    return zone;
}

function remplirSelect(select, options, valeur = '') {
    for (const [cle, libelle] of options) select.append(creer('option', libelle, { value: String(cle) }));
    if (valeur) select.value = String(valeur);
}

// =====================================================================
// Connexion et déconnexion (A1)
// =====================================================================

const formConnexion = document.querySelector('#form-admin-connexion');
if (formConnexion) {
    const message = document.querySelector('#admin-message');
    formConnexion.addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        const email = formConnexion.elements.email.value.trim();
        const motDePasse = formConnexion.elements.mot_de_passe.value;
        message.hidden = false;
        if (!email || !motDePasse) {
            annoncer('Indique ton e-mail et ton mot de passe.', true, message);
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
            annoncer(erreur.message, true, message);
            formConnexion.elements.mot_de_passe.value = '';
            formConnexion.elements.mot_de_passe.focus();
        }
    });
}

document.querySelector('#admin-deconnexion')?.addEventListener('click', async () => {
    try { await api.deconnexion(); } finally { location.href = '/admin'; }
});

// =====================================================================
// Tableau de bord (A2, maquette 10)
// =====================================================================

const LIBELLES = { ecoute: 'Écoute', curieux: 'Curieux', rapide: 'Rapide', flanerie: 'Flânerie' };

async function tableauDeBord() {
    try {
        const [{ stats }, { visites }] = await Promise.all([api.adminStats(), api.adminVisites()]);

        document.querySelector('#stat-visites').textContent = stats.visites;
        document.querySelector('#stat-likes').textContent = stats.likes;
        document.querySelector('#stat-bacs').textContent = stats.albums_en_bac;
        document.querySelector('#stat-avis').textContent = stats.avis_en_attente;

        // Portes les plus visitées : une barre par porte, de sa couleur (la longueur est relative à la plus visitée)
        const max = Math.max(1, ...stats.portes_plus_visitees.map((p) => Number(p.entrees)));
        const barres = creer('ul', '', { class: 'admin-barres' });
        for (const porte of stats.portes_plus_visitees) {
            const li = creer('li', '', { class: 'admin-barre' });
            const piste = creer('span', '', { class: 'admin-barre__piste', 'aria-hidden': 'true' });
            piste.append(creer('span', '', { class: 'admin-barre__valeur', style: `--valeur:${Number(porte.entrees) / max};--pastille:${porte.couleur}` }));
            li.append(creer('span', porte.nom, { class: 'admin-barre__nom' }), piste,
                creer('span', porte.entrees + (Number(porte.entrees) > 1 ? ' entrées' : ' entrée'), { class: 'admin-barre__nombre' }));
            barres.append(li);
        }
        document.querySelector('#barres-portes').replaceChildren(stats.portes_plus_visitees.length ? barres : creer('p', 'Aucune porte.', { class: 'admin-vide' }));

        // Albums les plus mis en bac : pochette, titre, artiste
        const albums = creer('ul', '', { class: 'admin-liste-albums' });
        for (const album of stats.albums_plus_dans_les_bacs.slice(0, 3)) {
            const li = creer('li');
            li.append(album.pochette_url
                ? creer('img', '', { src: album.pochette_url, alt: '', width: '64', height: '64', loading: 'lazy' })
                : creer('span', '', { class: 'admin-pochette-vide', 'aria-hidden': 'true' }));
            const texte = creer('div');
            texte.append(creer('strong', album.titre), creer('span', album.artiste + ' · ' + album.bacs + ' bac' + (album.bacs > 1 ? 's' : '')));
            li.append(texte);
            albums.append(li);
        }
        document.querySelector('#albums-bac').replaceChildren(stats.albums_plus_dans_les_bacs.length ? albums : creer('p', 'Aucun disque dans les bacs pour le moment.', { class: 'admin-vide' }));

        document.querySelector('#notes-moyennes').replaceChildren(tableau('Notes moyennes', ['Disque', 'Moyenne', 'Notes'],
            stats.notes_moyennes.map((a) => [a.titre, a.moyenne + ' / 5', a.nombre]), 'Aucune note pour le moment.'));
        document.querySelector('#titres-likes').replaceChildren(tableau('Titres les plus likés', ['Titre', 'Disque', 'Likes'],
            stats.titres_plus_likes.map((t) => [t.titre, t.album_titre, t.likes]), 'Aucun like pour le moment.'));

        document.querySelector('#dernieres-visites').replaceChildren(tableau('Dernières visites', ['Date', 'Mode', 'Humeur', 'Temps', 'Pièces vues'],
            visites.slice(0, 3).map((v) => [dateLisible(v.debut), LIBELLES[v.mode], v.humeur, LIBELLES[v.temps], v.pieces.join(', ') || 'Aucune']),
            'Aucune visite enregistrée pour le moment.'));
    } catch (erreur) {
        afficherErreur(document.querySelector('#barres-portes'), erreur);
    }
}

// =====================================================================
// Modération (A4, RG13, maquette 11) : valider, ou refuser avec un motif, sans recharger la page
// =====================================================================

async function moderation() {
    const liste = document.querySelector('#moderation-liste');
    const message = document.querySelector('#moderation-message');
    const onglets = document.querySelectorAll('[data-statut]');
    const panneau = document.querySelector('#panneau-refus');
    const formRefus = document.querySelector('#form-refus');
    const motif = document.querySelector('#motif-refus');
    const erreurRefus = document.querySelector('#erreur-refus');
    const NOMS = { en_attente: 'En attente', validee: 'Validés', refusee: 'Refusés' };
    let statut = 'en_attente';
    let enCours = null; // la contribution qu'on est en train de refuser

    function fermerRefus() {
        panneau.hidden = true;
        enCours = null;
        liste.querySelector('.admin-ligne--active')?.classList.remove('admin-ligne--active');
    }

    async function decider(contribution, action, texteMotif) {
        try {
            if (action === 'valider') await api.adminValider(contribution.id);
            else await api.adminRefuser(contribution.id, texteMotif);
            annoncer(action === 'valider'
                ? 'L\'avis de ' + contribution.auteur + ' est validé : il est visible sur la fiche du disque.'
                : 'L\'avis de ' + contribution.auteur + ' est refusé : il verra le motif dans son espace.', false, message);
            fermerRefus();
            await charger(statut);
        } catch (erreur) {
            annoncer(erreur.message, true, message);
        }
    }

    function extrait(texte) {
        return '« ' + (texte.length > 60 ? texte.slice(0, 60) + '…' : texte) + ' »';
    }

    async function charger(nouveau) {
        statut = nouveau;
        try {
            const { contributions, compteurs } = await api.adminContributions(statut);
            for (const onglet of onglets) {
                onglet.setAttribute('aria-pressed', String(onglet.dataset.statut === statut));
                onglet.textContent = NOMS[onglet.dataset.statut] + (compteurs[onglet.dataset.statut] ? ' (' + compteurs[onglet.dataset.statut] + ')' : '');
            }
            const colonnes = statut === 'en_attente' ? ['Auteur', 'Album', 'Extrait', 'Actions'] : ['Auteur', 'Album', 'Extrait', statut === 'refusee' ? 'Motif' : 'Date'];
            const lignes = contributions.map((c) => {
                const texte = creer('span', extrait(c.texte), { title: c.texte });
                let derniere;
                if (statut === 'en_attente') {
                    derniere = creer('span', '', { class: 'admin-actions' });
                    const valider = creer('button', 'Valider', { type: 'button', class: 'admin-bouton admin-bouton--valider', 'aria-label': 'Valider l\'avis de ' + c.auteur });
                    const refuser = creer('button', 'Refuser', { type: 'button', class: 'admin-bouton admin-bouton--refuser', 'aria-label': 'Refuser l\'avis de ' + c.auteur });
                    valider.addEventListener('click', () => decider(c, 'valider'));
                    refuser.addEventListener('click', () => {
                        liste.querySelector('.admin-ligne--active')?.classList.remove('admin-ligne--active');
                        refuser.closest('tr').classList.add('admin-ligne--active');
                        enCours = c;
                        document.querySelector('#titre-refus').textContent = 'Refuser l\'avis de ' + c.auteur;
                        document.querySelector('#aide-refus').textContent = 'Le motif est obligatoire. ' + c.auteur + ' le verra dans son espace.';
                        motif.value = '';
                        erreurRefus.hidden = true;
                        panneau.hidden = false;
                        motif.focus();
                    });
                    derniere.append(valider, refuser);
                } else {
                    derniere = statut === 'refusee' ? (c.motif_refus || '–') : dateLisible(c.date_creation);
                }
                return [creer('strong', c.auteur), c.album_titre, texte, derniere];
            });
            liste.replaceChildren(tableau('Contributions ' + NOMS[statut].toLowerCase(), colonnes, lignes,
                statut === 'en_attente' ? 'Rien à modérer pour le moment.' : 'Aucune contribution ici.'));
        } catch (erreur) {
            afficherErreur(liste, erreur);
        }
    }

    formRefus.addEventListener('submit', (evenement) => {
        evenement.preventDefault();
        if (motif.value.trim() === '') {
            erreurRefus.textContent = 'Écris le motif du refus : l\'auteur doit savoir pourquoi (RG13).';
            erreurRefus.hidden = false;
            motif.focus();
            return;
        }
        if (enCours) decider(enCours, 'refuser', motif.value.trim());
    });
    document.querySelector('#annuler-refus').addEventListener('click', fermerRefus);
    for (const onglet of onglets) onglet.addEventListener('click', () => {
        message.className = '';
        message.textContent = '';
        fermerRefus();
        charger(onglet.dataset.statut);
    });
    charger(statut);
}

// =====================================================================
// Visites (A5, RG18, maquette 22) : anonymes, sans lien avec un compte (CF5)
// =====================================================================

async function visites() {
    const zone = document.querySelector('#visites');
    const detail = document.querySelector('#detail-visite');
    const filtres = {
        periode: document.querySelector('#filtre-periode'),
        mode: document.querySelector('#filtre-mode'),
        humeur: document.querySelector('#filtre-humeur'),
        temps: document.querySelector('#filtre-temps'),
    };
    let toutes = [];

    async function afficherDetail(id, bouton) {
        zone.querySelector('.admin-ligne--active')?.classList.remove('admin-ligne--active');
        bouton.closest('tr').classList.add('admin-ligne--active');
        try {
            const { visite } = await api.adminVisite(id);
            const minutes = visite.fin ? Math.max(1, Math.round((new Date(visite.fin.replace(' ', 'T')) - new Date(visite.debut.replace(' ', 'T'))) / 60000)) : null;
            const frise = creer('ol', '', { class: 'admin-frise' });
            for (const e of visite.evenements) {
                const li = creer('li');
                li.append(creer('span', e.type === 'ecoute' ? 'Écoute · ' + e.album : 'Entrée · pièce ' + e.porte), creer('time', dateLisible(e.date_heure, false)));
                frise.append(li);
            }
            if (visite.fin) {
                const caisse = creer('li', '', { class: 'admin-frise__caisse' });
                caisse.append(creer('span', 'Caisse'), creer('time', dateLisible(visite.fin, false)));
                frise.append(caisse);
            }
            detail.replaceChildren(
                creer('h2', 'Visite du ' + dateLisible(visite.debut)),
                creer('p', [LIBELLES[visite.mode], visite.humeur, LIBELLES[visite.temps], minutes ? minutes + ' min' : 'en cours'].join(' · '), { class: 'texte-petit' }),
                visite.evenements.length || visite.fin ? frise : creer('p', 'Aucun événement enregistré.', { class: 'admin-vide' }),
            );
        } catch (erreur) {
            afficherErreur(detail, erreur);
        }
    }

    function afficher() {
        const jours = Number(filtres.periode.value);
        const limite = jours ? Date.now() - jours * 86400000 : 0;
        const choisies = toutes.filter((v) =>
            (!limite || new Date(v.debut.replace(' ', 'T')).getTime() >= limite)
            && (!filtres.mode.value || v.mode === filtres.mode.value)
            && (!filtres.humeur.value || v.humeur === filtres.humeur.value)
            && (!filtres.temps.value || v.temps === filtres.temps.value));
        zone.replaceChildren(tableau(choisies.length + ' visite(s)', ['Date', 'Mode', 'Humeur', 'Temps', 'Pièces vues', 'Écoutes'],
            choisies.map((v) => {
                const bouton = creer('button', dateLisible(v.debut), { type: 'button', class: 'admin-lien-ligne', 'aria-label': 'Voir le parcours de la visite du ' + dateLisible(v.debut) });
                bouton.addEventListener('click', () => afficherDetail(v.id, bouton));
                return [bouton, LIBELLES[v.mode], v.humeur, LIBELLES[v.temps], v.pieces.join(', ') || 'Aucune', v.albums_ecoutes];
            }), 'Aucune visite pour ces filtres.'));
    }

    try {
        ({ visites: toutes } = await api.adminVisites());
        remplirSelect(filtres.humeur, [...new Set(toutes.map((v) => v.humeur))].map((h) => [h, h]));
        for (const select of Object.values(filtres)) select.addEventListener('change', afficher);
        afficher();
    } catch (erreur) {
        afficherErreur(zone, erreur);
    }
}

// =====================================================================
// Catalogue (A3) : fenêtre commune pour les portes et les artistes
// =====================================================================

const FORMULAIRES = {
    portes: {
        nom: 'la porte',
        enregistre: 'Porte enregistrée.',
        champs: [
            { nom: 'nom', libelle: 'Nom', requis: true, max: 50 },
            { nom: 'slug', libelle: 'Slug (adresse : minuscules et tirets, ex. hip-hop)', requis: true, max: 50 },
            { nom: 'couleur', libelle: 'Couleur', type: 'color', requis: true },
            { nom: 'description', libelle: 'Description', type: 'textarea', max: 2000 },
            { nom: 'ordre', libelle: 'Ordre dans le hall', type: 'number', min: 0, max: 255 },
            { nom: 'porte_voisine_id', libelle: 'Porte voisine (recommandation, RG09)', type: 'select' },
            { nom: 'publiee', libelle: 'Publiée dans le hall', type: 'checkbox' },
        ],
    },
    artistes: {
        nom: 'l\'artiste',
        enregistre: 'Artiste enregistré.',
        champs: [
            { nom: 'porte_id', libelle: 'Porte', type: 'select', requis: true },
            { nom: 'nom', libelle: 'Nom', requis: true, max: 100 },
            { nom: 'numero_bac', libelle: 'Numéro du bac (1 à 5, RG02)', type: 'number', min: 1, max: 5, requis: true },
            { nom: 'biographie', libelle: 'Biographie (mode Curieux)', type: 'textarea', max: 5000 },
            { nom: 'source', libelle: 'Source de la biographie (ex. Wikipédia – Future Nostalgia)', max: 255 },
        ],
    },
};

/** Ouvre la fenêtre d'édition ; options : { [nomDuChamp]: [[valeur, libelle], …] } pour les listes. */
function ouvrirEdition(ressource, valeurs, options, surEnregistre) {
    const fenetre = document.querySelector('#fenetre-edition');
    const form = document.querySelector('#form-edition');
    const zone = document.querySelector('#champs-edition');
    const erreur = document.querySelector('#erreur-edition');
    const config = FORMULAIRES[ressource];

    document.querySelector('#titre-edition').textContent = (valeurs.id ? 'Modifier ' : 'Ajouter ') + config.nom;
    zone.replaceChildren();
    for (const champ of config.champs) {
        const id = 'champ-' + champ.nom;
        const bloc = creer('div', '', { class: champ.type === 'checkbox' ? 'champ champ--case' : 'champ' });
        let entree;
        if (champ.type === 'textarea') entree = creer('textarea', '', { rows: '4' });
        else if (champ.type === 'select') {
            entree = creer('select');
            if (!champ.requis) entree.append(creer('option', 'Aucune', { value: '' }));
            remplirSelect(entree, options[champ.nom] || []);
        } else entree = creer('input', '', { type: champ.type || 'text' });
        entree.id = id;
        entree.name = champ.nom;
        if (champ.requis) entree.required = true;
        if (champ.max && champ.type !== 'number') entree.maxLength = champ.max;
        if (champ.type === 'number') { entree.min = champ.min; entree.max = champ.max; }

        const valeur = valeurs[champ.nom];
        if (champ.type === 'checkbox') entree.checked = Boolean(Number(valeur));
        else if (valeur !== null && valeur !== undefined) entree.value = String(valeur);
        else if (champ.type === 'color') entree.value = '#F18C25';

        const label = creer('label', champ.libelle + (champ.requis ? ' *' : ''), { for: id });
        if (champ.type === 'checkbox') bloc.append(entree, label); else bloc.append(label, entree);
        zone.append(bloc);
    }
    erreur.hidden = true;

    form.onsubmit = async (evenement) => {
        evenement.preventDefault();
        const donnees = {};
        for (const champ of config.champs) {
            const entree = form.elements[champ.nom];
            donnees[champ.nom] = champ.type === 'checkbox' ? entree.checked : (entree.value.trim() === '' ? null : entree.value.trim());
        }
        try {
            if (valeurs.id) await api.adminModifier(ressource, valeurs.id, donnees);
            else await api.adminAjouter(ressource, donnees);
            fenetre.close();
            annoncer(config.enregistre);
            await surEnregistre();
        } catch (e) {
            erreur.textContent = e.message; // message du serveur (règle non respectée, doublon…)
            erreur.hidden = false;
        }
    };
    document.querySelector('#annuler-edition').onclick = () => fenetre.close();
    fenetre.showModal();
    zone.querySelector('input, select, textarea')?.focus();
}

// =====================================================================
// Portes (A3, RG09, RG16)
// =====================================================================

async function portes() {
    const zone = document.querySelector('#table-portes');

    async function charger() {
        const [{ portes }, { artistes }] = await Promise.all([api.adminLister('portes'), api.adminLister('artistes')]);
        const noms = Object.fromEntries(portes.map((p) => [p.id, p.nom]));
        const options = () => ({ porte_voisine_id: portes.map((p) => [p.id, p.nom]) });

        zone.replaceChildren(tableau('Portes', ['Porte', 'Slug', 'Ordre', 'Porte voisine', 'Artistes', 'Statut', 'Actions'], portes.map((porte) => {
            const nom = creer('span', '', { class: 'admin-nom' });
            nom.append(pastille(porte.couleur), creer('strong', porte.nom));
            const nombre = artistes.filter((a) => a.porte_id === porte.id).length;
            return [
                nom, porte.slug, porte.ordre, noms[porte.porte_voisine_id] || '–', nombre,
                Number(porte.publiee) ? badge('Publiée', 'badge--valide') : badge('Masquée', 'badge--attente'),
                actions('la porte ' + porte.nom,
                    () => ouvrirEdition('portes', porte, { porte_voisine_id: portes.filter((p) => p.id !== porte.id).map((p) => [p.id, p.nom]) }, charger),
                    async () => {
                        if (nombre > 0) { // RG16 : on explique tout de suite, sans appeler le serveur
                            fenetreMessage('Impossible de supprimer « ' + porte.nom + ' »',
                                'Cette porte contient encore ' + nombre + ' artiste' + (nombre > 1 ? 's' : '') + '. Supprime ou déplace d\'abord ses artistes, puis réessaie.',
                                { texte: 'Voir ses artistes', href: '/admin/artistes?porte=' + porte.id });
                            return;
                        }
                        if (!confirm('Supprimer la porte « ' + porte.nom + ' » ? Cette action est définitive.')) return;
                        try { await api.adminSupprimer('portes', porte.id); annoncer('La porte « ' + porte.nom + ' » a été supprimée.'); await charger(); }
                        catch (e) { annoncer(e.message, true); }
                    }),
            ];
        }), 'Aucune porte.'));

        document.querySelector('#ajouter-porte').onclick = () => ouvrirEdition('portes', { ordre: portes.length + 1 }, options(), charger);
    }

    try { await charger(); } catch (erreur) { afficherErreur(zone, erreur); }
}

// =====================================================================
// Artistes (A3, RG02, RG16)
// =====================================================================

async function artistes() {
    const zone = document.querySelector('#table-artistes');
    const filtre = document.querySelector('#filtre-porte');

    async function charger() {
        const [{ portes }, { artistes }, { albums }] = await Promise.all([api.adminLister('portes'), api.adminLister('artistes'), api.adminLister('albums')]);
        if (filtre.options.length === 1) remplirSelect(filtre, portes.map((p) => [p.id, p.nom]), parametres.get('porte') || '');
        const porteParId = Object.fromEntries(portes.map((p) => [p.id, p]));
        const choisis = artistes.filter((a) => !filtre.value || String(a.porte_id) === filtre.value);
        const optionsPortes = { porte_id: portes.map((p) => [p.id, p.nom]) };

        zone.replaceChildren(tableau('Artistes', ['Bac', 'Artiste', 'Porte', 'Albums', 'Actions'], choisis.map((artiste) => {
            const porte = porteParId[artiste.porte_id];
            const nomPorte = creer('span', '', { class: 'admin-nom' });
            nomPorte.append(pastille(porte?.couleur || '#ccc'), creer('span', porte?.nom || '–'));
            const nombre = albums.filter((a) => a.artiste.id === artiste.id).length;
            const lienAlbums = creer('a', String(nombre), { href: '/admin/albums?artiste=' + artiste.id, 'aria-label': nombre + ' albums de ' + artiste.nom });
            return [
                'Bac ' + artiste.numero_bac, creer('strong', artiste.nom), nomPorte, lienAlbums,
                actions(artiste.nom,
                    () => ouvrirEdition('artistes', artiste, optionsPortes, charger),
                    async () => {
                        if (nombre > 0) { // RG16
                            fenetreMessage('Impossible de supprimer « ' + artiste.nom + ' »',
                                'Cet artiste a encore ' + nombre + ' album' + (nombre > 1 ? 's' : '') + '. Supprime ou déplace d\'abord ses albums, puis réessaie.',
                                { texte: 'Voir ses albums', href: '/admin/albums?artiste=' + artiste.id });
                            return;
                        }
                        if (!confirm('Supprimer l\'artiste « ' + artiste.nom + ' » ? Cette action est définitive.')) return;
                        try { await api.adminSupprimer('artistes', artiste.id); annoncer('« ' + artiste.nom + ' » a été supprimé.'); await charger(); }
                        catch (e) { annoncer(e.message, true); }
                    }),
            ];
        }), 'Aucun artiste pour cette porte.'));

        document.querySelector('#ajouter-artiste').onclick = () => {
            const porteId = filtre.value || portes[0]?.id;
            const bacs = artistes.filter((a) => String(a.porte_id) === String(porteId)).map((a) => a.numero_bac);
            const libre = [1, 2, 3, 4, 5].find((n) => !bacs.includes(n)) || 1;
            ouvrirEdition('artistes', { porte_id: porteId, numero_bac: libre }, optionsPortes, charger);
        };
    }

    filtre.addEventListener('change', () => charger().catch((e) => afficherErreur(zone, e)));
    try { await charger(); } catch (erreur) { afficherErreur(zone, erreur); }
}

// =====================================================================
// Albums (A3, RG15, RG16, maquette 23)
// =====================================================================

async function albums() {
    const zone = document.querySelector('#table-albums');
    const filtres = {
        porte: document.querySelector('#filtre-porte'),
        artiste: document.querySelector('#filtre-artiste'),
        statut: document.querySelector('#filtre-statut'),
    };
    afficherMessageGarde();

    try {
        const [{ portes }, { artistes }] = await Promise.all([api.adminLister('portes'), api.adminLister('artistes')]);
        const porteParId = Object.fromEntries(portes.map((p) => [p.id, p]));
        const artisteParId = Object.fromEntries(artistes.map((a) => [a.id, a]));
        remplirSelect(filtres.porte, portes.map((p) => [p.id, p.nom]), parametres.get('porte') || '');
        remplirSelect(filtres.artiste, artistes.map((a) => [a.id, a.nom]), parametres.get('artiste') || '');
        let tous = [];

        function afficher() {
            const choisis = tous.filter((album) => {
                const artiste = artisteParId[album.artiste.id];
                return (!filtres.porte.value || String(artiste?.porte_id) === filtres.porte.value)
                    && (!filtres.artiste.value || String(album.artiste.id) === filtres.artiste.value)
                    && (!filtres.statut.value || (filtres.statut.value === 'publie') === album.publie);
            });
            zone.replaceChildren(tableau('Albums', ['Pochette', 'Titre', 'Artiste', 'Porte', 'Statut', 'Actions'], choisis.map((album) => {
                const artiste = artisteParId[album.artiste.id];
                const porte = porteParId[artiste?.porte_id];
                const pochette = album.pochette_url
                    ? creer('img', '', { src: album.pochette_url, alt: '', width: '56', height: '56', loading: 'lazy', class: 'admin-pochette-mini' })
                    : creer('span', '', { class: 'admin-pochette-vide', 'aria-hidden': 'true' });
                return [
                    pochette, creer('strong', album.titre), artiste?.nom || '–', porte?.nom || '–',
                    album.publie ? badge('Publié', 'badge--valide') : badge('Brouillon', 'badge--attente'),
                    actions('l\'album ' + album.titre, '/admin/album?id=' + album.id, async () => {
                        if (!confirm('Supprimer l\'album « ' + album.titre + ' » et ses pistes ? Cette action est définitive.')) return;
                        try { await api.adminSupprimer('albums', album.id); annoncer('« ' + album.titre + ' » a été supprimé.'); await charger(); }
                        catch (e) { annoncer(e.message, true); }
                    }),
                ];
            }), 'Aucun album pour ces filtres.'));
        }

        async function charger() {
            ({ albums: tous } = await api.adminLister('albums'));
            afficher();
        }

        for (const select of Object.values(filtres)) select.addEventListener('change', afficher);
        await charger();
    } catch (erreur) {
        afficherErreur(zone, erreur);
    }
}

// =====================================================================
// Ajouter ou modifier un album et ses pistes (A3, RG03, RG15, maquette 12)
// =====================================================================

async function ficheAlbum() {
    const form = document.querySelector('#form-album');
    const listePistes = document.querySelector('#album-pistes');
    const controle = document.querySelector('#controle-publier');
    const boutonPublier = document.querySelector('#bouton-publier');
    const message = document.querySelector('#album-message');
    const apercu = document.querySelector('#apercu-pochette');
    let albumId = form.dataset.id ? Number(form.dataset.id) : null;
    let pistesSupprimees = [];
    let numeroLigne = 0;
    // Les champs de l'album, lus par leur id : les pistes ont aussi des champs « titre » et « spotify_id »
    const champs = {
        artiste_id: document.querySelector('#album-artiste'),
        titre: document.querySelector('#album-titre'),
        annee: document.querySelector('#album-annee'),
        pochette_url: document.querySelector('#album-pochette'),
        spotify_id: document.querySelector('#album-spotify'),
        histoire: document.querySelector('#album-histoire'),
    };

    function lignePiste(piste = {}) {
        const n = ++numeroLigne;
        const li = creer('li', '', { class: 'admin-piste' });
        if (piste.id) li.dataset.id = piste.id;
        const champ = (nom, libelle, attributs) => {
            const bloc = creer('div', '', { class: 'admin-piste__champ' });
            const input = creer('input', '', { id: `piste-${nom}-${n}`, name: nom, ...attributs });
            if (piste[nom] !== undefined && piste[nom] !== null) input.value = piste[nom];
            input.addEventListener('input', verifier);
            bloc.append(creer('label', libelle, { for: input.id, class: 'texte-petit' }), input);
            return bloc;
        };
        const retirer = creer('button', 'Retirer', { type: 'button', class: 'admin-action admin-action--danger', 'aria-label': 'Retirer cette piste' });
        retirer.addEventListener('click', () => {
            if (li.dataset.id) pistesSupprimees.push(Number(li.dataset.id));
            li.remove();
            verifier();
        });
        li.append(
            champ('titre', 'Titre de la piste', { maxlength: '150', placeholder: 'Titre' }),
            champ('duree_s', 'Durée (secondes)', { type: 'number', min: '1', max: '3600', class: 'admin-champ-court' }),
            champ('spotify_id', 'Identifiant Spotify du titre', { maxlength: '30', placeholder: 'ex. 0DiWol3AO6WpXZgp0goxAV' }),
            retirer,
        );
        listePistes.append(li);
    }

    /** RG15 : la liste « Pour publier » se met à jour à chaque saisie ; « Publier » reste grisé tant qu'il manque un élément. */
    function verifier() {
        const pistes = [...listePistes.querySelectorAll('.admin-piste')];
        const avecTitre = pistes.filter((li) => li.querySelector('[name="titre"]').value.trim() !== '');
        const conditions = [
            ['Une pochette', champs.pochette_url.value.trim().startsWith('https://')],
            ['Au moins une piste', avecTitre.length > 0],
            ['Le lien Spotify (album ou piste)', champs.spotify_id.value.trim() !== '' || avecTitre.some((li) => li.querySelector('[name="spotify_id"]').value.trim() !== '')],
        ];
        controle.replaceChildren(...conditions.map(([texte, ok]) => creer('li', (ok ? '✓ ' : '✗ ') + texte, { class: ok ? 'admin-ok' : 'admin-manque' })));
        boutonPublier.disabled = !conditions.every(([, ok]) => ok);

        const url = champs.pochette_url.value.trim();
        apercu.replaceChildren(url.startsWith('https://') ? creer('img', '', { src: url, alt: 'Aperçu de la pochette' }) : creer('span', 'Aperçu de la pochette'));
    }

    // Remplir le formulaire si on modifie un album existant
    if (albumId) {
        try {
            const { album } = await api.adminVoir('albums', albumId);
            champs.artiste_id.value = album.artiste.id;
            champs.titre.value = album.titre;
            champs.annee.value = album.annee ?? '';
            champs.pochette_url.value = album.pochette_url ?? '';
            champs.spotify_id.value = album.spotify_id ?? '';
            champs.histoire.value = album.histoire ?? '';
            const humeur = form.querySelector(`[name="humeur_id"][value="${album.humeur_id}"]`);
            if (humeur) humeur.checked = true;
            for (const piste of album.pistes) lignePiste(piste);
            document.querySelector('#titre-album').textContent = 'Modifier « ' + album.titre + ' »';
        } catch (erreur) {
            annoncer(erreur.message, true, message);
        }
    } else {
        champs.artiste_id.value = parametres.get('artiste') || '';
        lignePiste();
    }
    if (listePistes.children.length === 0) lignePiste();

    document.querySelector('#ajouter-piste').addEventListener('click', () => { lignePiste(); listePistes.lastElementChild.querySelector('input').focus(); });
    form.addEventListener('input', verifier);
    verifier();

    form.addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        const publier = evenement.submitter?.value === 'publier';
        const valeur = (nom) => champs[nom].value.trim() || null;
        const donnees = {
            artiste_id: valeur('artiste_id'),
            titre: valeur('titre'),
            annee: valeur('annee'),
            humeur_id: form.querySelector('[name="humeur_id"]:checked')?.value || null,
            pochette_url: valeur('pochette_url'),
            spotify_id: valeur('spotify_id'),
            histoire: valeur('histoire'),
        };
        const manque = [['artiste_id', 'l\'artiste'], ['titre', 'le titre'], ['annee', 'l\'année'], ['humeur_id', 'l\'humeur']].filter(([cle]) => !donnees[cle]);
        if (manque.length) {
            annoncer('Il manque : ' + manque.map(([, nom]) => nom).join(', ') + '.', true, message);
            return;
        }
        for (const bouton of form.querySelectorAll('[type="submit"]')) bouton.disabled = true;
        try {
            // 1. L'album (le serveur vérifie chaque champ)
            if (albumId) await api.adminModifier('albums', albumId, donnees);
            else albumId = (await api.adminAjouter('albums', donnees)).album.id;

            // 2. Les pistes : ajouts et modifications d'abord, suppressions ensuite (RG03)
            const lignes = [...listePistes.querySelectorAll('.admin-piste')];
            let numero = 0;
            for (const li of lignes) {
                const titre = li.querySelector('[name="titre"]').value.trim();
                if (!titre) continue;
                const piste = {
                    album_id: albumId, numero: ++numero, titre,
                    duree_s: li.querySelector('[name="duree_s"]').value.trim() || null,
                    spotify_id: li.querySelector('[name="spotify_id"]').value.trim() || null,
                };
                if (li.dataset.id) await api.adminModifier('pistes', li.dataset.id, piste);
                else li.dataset.id = (await api.adminAjouter('pistes', piste)).piste.id;
            }
            for (const id of pistesSupprimees) await api.adminSupprimer('pistes', id);
            pistesSupprimees = [];

            // 3. Publier (RG15, vérifié par le serveur) ou garder en brouillon
            await api.adminPublier(albumId, publier);
            messageSuivant('« ' + donnees.titre + ' » ' + (publier ? 'est publié : il est visible dans le magasin.' : 'est enregistré en brouillon.'));
            location.href = '/admin/albums?artiste=' + donnees.artiste_id;
        } catch (erreur) {
            annoncer(erreur.message, true, message);
            if (albumId && !form.dataset.id) { form.dataset.id = albumId; history.replaceState(null, '', '/admin/album?id=' + albumId); }
        } finally {
            for (const bouton of form.querySelectorAll('[type="submit"]')) bouton.disabled = false;
            verifier();
        }
    });
}

// =====================================================================
// Chaque page lance sa partie
// =====================================================================

const pages = { 'tableau-de-bord': tableauDeBord, moderation, visites, portes, artistes, albums, album: ficheAlbum };
pages[vue]?.();