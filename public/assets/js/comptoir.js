// comptoir.js – module JavaScript (comptoir)

import { demarrerVisite } from './api.js';
const CLE = 'vinyles_reglages';
const CLE_VISITE = 'vinyles_visite';
export function lireReglages() {
    try {
        return JSON.parse(localStorage.getItem(CLE));
    } catch {
        return null;
    }
}

export function enregistrerReglages(reglages) {
    try {
        localStorage.setItem(CLE, JSON.stringify(reglages));
    } catch {
        // mémoire bloquée : la visite continue quand même
    }
}

async function allerAuHall(reglages) {
    try {
        const { visite } = await demarrerVisite({
            mode: reglages.mode,
            humeur_id: Number(reglages.humeur),
            temps: reglages.temps,
        });
        sessionStorage.setItem(CLE_VISITE, visite.jeton);
    } catch (erreur) {
        console.warn('Visite non enregistrée :', erreur.message);
    }
    window.location.href = '/hall';
}

const form = document.querySelector('#form-comptoir');
const btnMaison = document.querySelector('#btn-connais-maison');

if (form) {
    form.noValidate = true;
    const message = document.createElement('p');
    message.hidden = true;
    message.setAttribute('role', 'alert');
    form.querySelector('.actions').before(message);

    const deja = lireReglages();
    if (deja) {
        form.elements.mode.value = deja.mode;
        form.elements.humeur.value = deja.humeur;
        form.elements.temps.value = deja.temps;
        if (btnMaison) btnMaison.hidden = false;
    }

    form.addEventListener('submit', async (evenement) => {
        evenement.preventDefault();
        const donnees = new FormData(form);
        const reglages = {
            mode: donnees.get('mode'),
            humeur: donnees.get('humeur'),
            temps: donnees.get('temps'),
        };
        const manquante = ['mode', 'humeur', 'temps'].find((nom) => !reglages[nom]);
        if (manquante) {
            const premier = form.elements[manquante][0];
            const titre = premier.closest('fieldset').querySelector('legend').textContent;
            message.className = 'message-erreur';
            message.textContent = `Réponds à la question « ${titre} » avant de continuer.`;
            message.hidden = false;
            premier.focus();
            return;
        }
        message.hidden = true;
        enregistrerReglages(reglages);
        allerAuHall(reglages);
    });

    if (btnMaison) {
        btnMaison.addEventListener('click', () => {
            const reglages = lireReglages();
            if (reglages) allerAuHall(reglages);
        });
    }
}

const NOMS = {
    mode: { ecoute: 'Écoute', curieux: 'Curieux' },
    humeur: { 1: 'Se poser', 2: 'Bosser', 3: 'Faire la fête', 4: 'Nostalgie' },
    temps: { rapide: 'Rapide', flanerie: 'Flânerie' },
};

const resume = document.querySelector('#resume-reglages');
const actuels = lireReglages();
if (resume && actuels) {
    resume.textContent = `${NOMS.mode[actuels.mode]} · ${NOMS.humeur[actuels.humeur]} · ${NOMS.temps[actuels.temps]}`;
}

function creerQuestion(nom, legende) {
    const choix = Object.entries(NOMS[nom]).map(([valeur, texte]) => `
    <input type="radio" name="${nom}" value="${valeur}" id="reglage-${nom}-${valeur}">
    <label for="reglage-${nom}-${valeur}">${texte}</label>`).join('');
    return `<fieldset class="question"><legend>${legende}</legend>${choix}</fieldset>`;
}

const fenetre = document.querySelector('#fenetre-reglages');
const boutonReglages = document.querySelector('#bouton-reglages');

if (fenetre && boutonReglages) {
    fenetre.innerHTML = `
    <form method="dialog" class="comptoir comptoir--fenetre">
      <h2>Modifier mes réglages</h2>
      ${creerQuestion('mode', '1. Tu viens pour…')}
      ${creerQuestion('humeur', '2. Ton humeur du moment ?')}
      ${creerQuestion('temps', '3. Tu as combien de temps ?')}
      <div class="actions">
        <button type="submit" class="btn" value="enregistrer">Enregistrer</button>
        <button type="submit" class="btn-secondaire" value="annuler">Annuler</button>
      </div>
    </form>`;
    const formReglages = fenetre.querySelector('form');

    boutonReglages.addEventListener('click', () => {
        const reglages = lireReglages();
        if (reglages) {
            formReglages.elements.mode.value = reglages.mode;
            formReglages.elements.humeur.value = reglages.humeur;
            formReglages.elements.temps.value = reglages.temps;
        }
        fenetre.showModal();
    });

    formReglages.addEventListener('submit', (evenement) => {
        if (evenement.submitter.value !== 'enregistrer') return;
        const donnees = new FormData(formReglages);
        enregistrerReglages({
            mode: donnees.get('mode'),
            humeur: donnees.get('humeur'),
            temps: donnees.get('temps'),
        });
        window.location.reload();
    });
}