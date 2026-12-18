# Prompts IA – Annah Chantemesse (devanture, comptoir, bacs de la pièce)

## 16/12/2026 – Annah Chantemesse – Comptoir (HTML + CSS) et corrections de la devanture

**Objectif :** corriger la devanture après la relecture d'Happy (PR #39), puis coder le comptoir (issue #14) en comprenant chaque ligne.

**Prompt utilisé :** « Tu es mon prof de développement web, patient et bienveillant. Je suis Annah, débutante en code, sur la SAE 301 Vinyland. Guide-moi pour l'issue #14 feature/comptoir (templates/comptoir.php et public/assets/css/comptoir.css) en respectant le brief d'Happy (form-comptoir, fieldset/legend, radios mode/humeur/temps, bouton « C'est parti », btn-connais-maison caché, labels en cartes, sélection pas seulement par la couleur, 2 colonnes sur mobile), ma maquette « 02 Comptoir » et les textes du wireframe. Donne-moi UNE SEULE étape à la fois, 10 lignes maximum, explique chaque ligne simplement, dis-moi ce que je dois voir, puis arrête-toi et attends ma réponse. HTML d'abord, CSS ensuite. Lignes temporaires à retirer avant chaque commit. Rappelle-moi de commiter. Ne me fais modifier que mes 2 fichiers. »

**Ce que j'ai gardé :**
- Devanture : les 7 corrections demandées par Happy (div au lieu de main, liens /hall et /comptoir, suppression de Se connecter et de l'aide 360, chemin du logo, vitrine vide avec les classes carte-album__, « mieux notés »).
- Comptoir : j'ai écrit moi-même le formulaire (3 fieldset, radios, labels) et tout le CSS, étape par étape.
- Radios cachées avec opacity: 0 (et pas display: none) pour garder le clavier et le lecteur d'écran.
- Choix sélectionné : fond orange + coche ✓, anneau de focus de 3 px.
- Correction trouvée avec l'IA : .btn-secondaire de la charte annulait l'attribut hidden → #btn-connais-maison[hidden] { display: none; }.
- Corrections W3C : div au lieu de section sans titre, balise fermante en trop.

**Ce que j'ai appris :** sélecteurs :checked, :focus-visible et + (élément suivant), ::before, différence entre opacity: 0 et display: none, git switch, git pull origin dev, répondre à une relecture de PR.

## 14/12/2026 – Annah Chantemesse – Devanture (HTML + CSS)

**Objectif :** me faire guider pour coder la devanture (issue #13) en comprenant chaque ligne.

**Prompt utilisé (résumé) :** « Tu es mon prof de développement web. Je suis débutante, je ne comprends pas tout. Guide-moi pour coder la devanture (templates/devanture.php et public/assets/css/devanture.css) en respectant la maquette Figma, les textes du wireframe et le brief d'Happy. Donne-moi UNE SEULE étape à la fois, 10 lignes de code maximum, explique chaque ligne simplement, dis-moi ce que je dois voir dans le navigateur, puis arrête-toi et attends ma réponse. HTML d'abord, CSS ensuite. Rappelle-moi de commiter. Ne me fais modifier que mes 2 fichiers. »

**Ce que j'ai gardé :**
- J'ai écrit moi-même tout le code, étape par étape (33 étapes), en testant à chaque fois dans le navigateur.
- Structure HTML : enseigne, accueil, vitrine avec 4 faux albums, bouton Entrer, lien Se connecter, aide 360.
- CSS mobile d'abord (vitrine qui défile), puis mise en page ordinateur avec grid-template-areas, d'après ma maquette.
- Corrections faites avec l'IA : justify-content → justify-self, débordement de la page (minmax), vides entre les blocs (align-content).

**Ce que j'ai appris :** grille CSS, flexbox, media queries, accessibilité (alt, focus clavier, texte caché pour lecteur d'écran), validation W3C, poids de page, git add/commit/push et pull request.

## 17/12/2026 – Annah Chantemesse – Mémoire des réglages du comptoir (comptoir.js)

**Objectif :** coder comptoir.js (issue #15) en comprenant chaque ligne : retenir le mode, l'humeur et le temps, et faire marcher « C'est parti » et « Je connais la maison ».

**Prompt utilisé :** même prompt de guidage pas à pas que pour le comptoir (une seule étape à la fois, 10 lignes maximum, chaque ligne expliquée, arrêt et attente de ma réponse), appliqué à la branche feature/comptoir-js et au fichier public/assets/js/comptoir.js, en suivant le brief d'Happy et la fonction demarrerVisite() de api.js.

**Ce que j'ai gardé :**
- lireReglages() et enregistrerReglages() exportées, localStorage (clé vinyles_reglages, JSON) dans un try/catch.
- Au chargement : réponses recochées et bouton « Je connais la maison » affiché si le visiteur est déjà venu.
- Vérification des 3 réponses avec un message (role="alert") qui dit quelle question manque, et focus sur cette question.
- Une fonction allerAuHall() réutilisée par les deux boutons : demarrerVisite({ mode, humeur_id, temps }) puis /hall, sans bloquer la visite si l'API ne répond pas.
- Erreurs trouvées et corrigées : # oublié dans querySelector, accolade fermante manquante, code collé au mauvais endroit, icône d'erreur visible quand le message est vide (hidden).

**Ce que j'ai appris :** import/export, querySelector, addEventListener (submit, click), preventDefault, FormData, localStorage et JSON, async/await, try/catch, lire les erreurs de la console, tester sur le vrai site avec le serveur PHP.

## 17/12/2026 – Annah Chantemesse – Bacs de la pièce (bacs.js)

**Objectif :** coder public/assets/js/bacs.js (issue #34, avec Joris) en comprenant chaque ligne : remplir les bacs d'une pièce avec l'API, selon l'humeur et le temps du visiteur, et enregistrer l'entrée dans la pièce.

**Prompt utilisé :** même prompt de guidage pas à pas que pour le comptoir (une seule étape à la fois, 10 lignes maximum, chaque ligne expliquée, arrêt et attente de ma réponse), appliqué à la branche feature/piece et au fichier bacs.js, en suivant le plan commun d'Happy (structure HTML de piece.php, classes bac, bac__artiste, grille-cartes, carte-album) et la fonction api.bacs() de api.js.

**Ce que j'ai gardé :**
- Lecture de la porte avec dataset (data-porte, data-porte-id) et des réglages du comptoir dans localStorage (vinyles_reglages), avec un objet vide si le visiteur n'est pas passé par le comptoir.
- Lecture de la réponse de l'API directement dans le navigateur (/api/portes/rock/bacs?humeur=4&temps=flanerie) avant d'écrire le code.
- Trois fonctions : creerCarte(album), creerBac(bac) et chargerBacs(), avec forEach pour fabriquer chaque bac et chaque carte.
- textContent pour écrire les titres et les noms (sécurité contre le XSS), alt="" et loading="lazy" sur les pochettes.
- Badge « Conseillé » seulement si conseille: true (visite rapide, RG05) ; message d'erreur si l'API ne répond pas.
- Événement entree_piece envoyé seulement si le jeton vinyles_visite existe (if (jeton)).
- Lien vers la fiche du disque construit avec /musique?album=ID, car la réponse n'a pas de champ lien.

**Ce que j'ai appris :** import * as api, dataset, createElement, append, forEach, l'opérateur ??, lire une réponse JSON d'API dans le navigateur, réparer MySQL dans XAMPP et recréer la base, travailler à deux sur la même branche (git pull avant git push).

## 18/12/2026 – Annah Chantemesse – Vitrine (vitrine.js) et fenêtre « Modifier mes réglages » (comptoir.js)

**Objectif :** coder les deux dernières demandes d'Happy en comprenant chaque ligne : afficher la vitrine des disques les mieux notés sur la devanture, et rendre le bouton « Modifier » de la barre du haut fonctionnel (RG07).

**Prompt utilisé :** même prompt de guidage pas à pas que pour le comptoir (une seule étape à la fois, 10 lignes maximum, chaque ligne expliquée, arrêt et attente de ma réponse), appliqué à vitrine.js (branche feature/devanture) puis à comptoir.js et comptoir.css (branche feature/comptoir-js), en suivant les messages d'Happy et le layout.php (#bouton-reglages, #resume-reglages, #fenetre-reglages).

**Ce que j'ai gardé :**
- Vitrine : lecture de la réponse de /api/vitrine dans le navigateur, puis notes de test ajoutées dans ma base locale (INSERT INTO note) pour voir des disques apparaître (RG19 : au moins 3 notes).
- Vitrine : une fonction creerCarte(album) (pochette, titre avec album.lien, « Artiste · ★ 4,7/5 » avec toLocaleString('fr-FR')), et le message #vitrine-vide affiché s'il n'y a aucun disque ou si l'API ne répond pas.
- Réglages : un dictionnaire NOMS (codes → mots) pour le résumé « Écoute · Nostalgie · Rapide ».
- Réglages : une fonction creerQuestion() qui fabrique les 3 questions du comptoir avec Object.entries() et map(), dans un <form method="dialog"> ouvert avec showModal().
- Réglages : réponses actuelles cochées à l'ouverture, « Enregistrer » qui réutilise enregistrerReglages() puis recharge la page, « Annuler » et Échap qui ferment sans rien changer (evenement.submitter).
- CSS : une classe .comptoir--fenetre pour adapter la taille de la fenêtre sans toucher à la page comptoir.

**Ce que j'ai appris :** la déstructuration ({ albums }), length, Object.entries, map et join, les fenêtres <dialog> (showModal, method="dialog"), evenement.submitter, l'ordre des règles CSS (la dernière gagne à force égale), et créer une application Spotify for Developers (Redirect URI, testeurs, clés gardées privées).