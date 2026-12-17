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
