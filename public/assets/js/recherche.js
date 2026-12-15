// Recherche de la barre du haut (F14), maquette 18
import * as api from './api.js';

// Le champ de recherche et la boîte où s'affichent les résultats
const champ = document.getElementById('recherche');
const boite = document.getElementById('resultats-recherche');

// Faux résultats tant que rechercher() n'existe pas encore dans api.js
const fauxCatalogue = [
    { type: 'genre', nom: 'Pop', lien: '/piece?porte=pop' },
    { type: 'genre', nom: 'Rock', lien: '/piece?porte=rock' },
    { type: 'genre', nom: 'Électro', lien: '/piece?porte=electro' },
    { type: 'genre', nom: 'Rap', lien: '/piece?porte=rap' },
    { type: 'artiste', nom: 'Daft Punk', detail: 'Porte Électro', lien: '/piece?porte=electro' },
    { type: 'artiste', nom: 'Michael Jackson', detail: 'Porte Pop', lien: '/piece?porte=pop' },
    { type: 'artiste', nom: 'Dua Lipa', detail: 'Porte Pop', lien: '/piece?porte=pop' },
    { type: 'artiste', nom: 'Queen', detail: 'Porte Rock', lien: '/piece?porte=rock' },
    { type: 'artiste', nom: 'Eminem', detail: 'Porte Rap', lien: '/piece?porte=rap' },
    { type: 'album', nom: 'One More Time', detail: 'Daft Punk · porte Électro', lien: '/musique?album=1' },
    { type: 'album', nom: 'Billie Jean', detail: 'Michael Jackson · porte Pop', lien: '/musique?album=2' },
    { type: 'album', nom: 'Another One Bites the Dust', detail: 'Queen · porte Rock', lien: '/musique?album=3' },
    { type: 'album', nom: 'Hallucinate', detail: 'Dua Lipa · porte Pop', lien: '/musique?album=4' },
    { type: 'album', nom: 'Lose Yourself', detail: 'Eminem · porte Rap', lien: '/musique?album=5' }
];

// Les groupes de résultats, dans l'ordre d'affichage
const groupes = [
    { type: 'genre', titre: 'Genres' },
    { type: 'artiste', titre: 'Artistes' },
    { type: 'album', titre: 'Titres' }
];

// Sert à attendre que le visiteur arrête de taper
let minuteur = null;

// Zone lue par les lecteurs d'écran (« 4 résultats »)
const annonce = document.createElement('p');
annonce.className = 'visuellement-cache';
annonce.setAttribute('aria-live', 'polite');
champ.parentElement.appendChild(annonce);

// Le style de la liste est dans recherche.css, chargé ici en attendant qu'il soit dans layout.php
if (!document.querySelector('link[href="/assets/css/recherche.css"]')) {
    const style = document.createElement('link');
    style.rel = 'stylesheet';
    style.href = '/assets/css/recherche.css';
    document.head.appendChild(style);
}

// Pour que « electro » trouve aussi « Électro »
function simplifier(texte) {
    return texte.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
}

// Cherche dans la base si possible, sinon dans le faux catalogue
async function chercher(texte) {
    if (typeof api.rechercher === 'function') {
        return await api.rechercher(texte);
    }
    const resultats = [];
    for (const element of fauxCatalogue) {
        if (simplifier(element.nom + ' ' + (element.detail || '')).includes(simplifier(texte))) {
            resultats.push(element);
        }
    }
    return resultats;
}

// Ferme et vide la boîte des résultats
function fermer() {
    boite.hidden = true;
    boite.innerHTML = '';
    champ.setAttribute('aria-expanded', 'false');
}

// Affiche les résultats, rangés par groupe
function afficher(texte, resultats) {
    boite.innerHTML = '';

    // Aucun résultat : message
    if (resultats.length === 0) {
        const vide = document.createElement('p');
        vide.className = 'recherche-vide';
        vide.textContent = 'Aucun résultat pour « ' + texte + ' »';
        boite.appendChild(vide);
    }

    // Pour chaque groupe : son titre puis la liste de ses résultats
    for (const groupe of groupes) {
        const liste = resultats.filter(function (resultat) {
            return resultat.type === groupe.type;
        });
        if (liste.length === 0) {
            continue;
        }

        const titre = document.createElement('p');
        titre.className = 'recherche-groupe';
        titre.textContent = groupe.titre;
        boite.appendChild(titre);

        const ul = document.createElement('ul');
        for (const resultat of liste) {
            // Un résultat = un lien vers la bonne page
            const li = document.createElement('li');
            const lien = document.createElement('a');
            lien.href = resultat.lien;
            lien.className = 'recherche-lien recherche-lien--' + resultat.type;

            // textContent et pas innerHTML : un nom venant de la base ne peut pas injecter de code
            const nom = document.createElement('span');
            nom.className = 'recherche-nom';
            nom.textContent = resultat.nom;
            lien.appendChild(nom);

            if (resultat.detail) {
                const detail = document.createElement('span');
                detail.className = 'recherche-detail';
                detail.textContent = resultat.detail;
                lien.appendChild(detail);
            }

            li.appendChild(lien);
            ul.appendChild(li);
        }
        boite.appendChild(ul);
    }

    // On ouvre la boîte
    boite.hidden = false;
    champ.setAttribute('aria-expanded', 'true');

    // Nombre de résultats lu par les lecteurs d'écran
    if (resultats.length > 1) {
        annonce.textContent = resultats.length + ' résultats';
    } else if (resultats.length === 1) {
        annonce.textContent = '1 résultat';
    } else {
        annonce.textContent = 'Aucun résultat';
    }
}

// Recherche à chaque frappe dans le champ (à partir de 2 lettres)
champ.addEventListener('input', function () {
    clearTimeout(minuteur);
    const texte = champ.value.trim();

    if (texte.length < 2) {
        fermer();
        annonce.textContent = '';
        return;
    }

    // On attend 300 ms après la dernière touche pour ne pas chercher à chaque lettre
    minuteur = setTimeout(async function () {
        try {
            const resultats = await chercher(texte);
            // si le visiteur a continué à taper entre-temps, on ignore ce résultat
            if (champ.value.trim() === texte) {
                afficher(texte, resultats);
            }
        } catch (erreur) {
            console.error(erreur);
        }
    }, 300);
});

// Clavier : flèches pour se déplacer, Échap pour fermer (Entrée ouvre déjà le lien)
function liens() {
    return Array.from(boite.querySelectorAll('a'));
}

// Flèche bas depuis le champ : va au premier résultat
champ.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowDown' && liens().length > 0) {
        event.preventDefault();
        liens()[0].focus();
    } else if (event.key === 'Escape') {
        fermer();
    }
});

// Dans les résultats : flèches haut/bas, Échap pour fermer
boite.addEventListener('keydown', function (event) {
    const tous = liens();
    const position = tous.indexOf(document.activeElement);

    if (event.key === 'ArrowDown' && position < tous.length - 1) {
        event.preventDefault();
        tous[position + 1].focus();
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (position > 0) {
            tous[position - 1].focus();
        } else {
            champ.focus();
        }
    } else if (event.key === 'Escape') {
        fermer();
        champ.focus();
    }
});

// Clic ailleurs ou Tab qui sort de la recherche : on ferme
document.addEventListener('click', function (event) {
    if (!champ.parentElement.contains(event.target)) {
        fermer();
    }
});

champ.parentElement.addEventListener('focusout', function (event) {
    if (event.relatedTarget && !champ.parentElement.contains(event.relatedTarget)) {
        fermer();
    }
});

// Au départ, la liste est fermée
champ.setAttribute('aria-expanded', 'false');
