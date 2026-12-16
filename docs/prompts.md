# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

## 14/12/2026 – Annah Chantemesse – Devanture (HTML + CSS)

**Objectif :** me faire guider pour coder la devanture (issue #13) en comprenant chaque ligne.

**Prompt utilisé (résumé) :** « Tu es mon prof de développement web. Je suis débutante, je ne comprends pas tout. Guide-moi pour coder la devanture (templates/devanture.php et public/assets/css/devanture.css) en respectant la maquette Figma, les textes du wireframe et le brief d'Happy. Donne-moi UNE SEULE étape à la fois, 10 lignes de code maximum, explique chaque ligne simplement, dis-moi ce que je dois voir dans le navigateur, puis arrête-toi et attends ma réponse. HTML d'abord, CSS ensuite. Rappelle-moi de commiter. Ne me fais modifier que mes 2 fichiers. »

**Ce que j'ai gardé :**
- J'ai écrit moi-même tout le code, étape par étape (33 étapes), en testant à chaque fois dans le navigateur.
- Structure HTML : enseigne, accueil, vitrine avec 4 faux albums, bouton Entrer, lien Se connecter, aide 360.
- CSS mobile d'abord (vitrine qui défile), puis mise en page ordinateur avec grid-template-areas, d'après ma maquette.
- Corrections faites avec l'IA : justify-content → justify-self, débordement de la page (minmax), vides entre les blocs (align-content).

**Ce que j'ai appris :** grille CSS, flexbox, media queries, accessibilité (alt, focus clavier, texte caché pour lecteur d'écran), validation W3C, poids de page, git add/commit/push et pull request.

## 14/12/2026, Kenan, page Mon bac (branche feature/mon-bac)

Objectif : faire la page Mon bac avec du faux contenu, en gardant la structure demandée (#liste-bac, .carte-album, .btn-retirer, #bac-vide).

Outil : Claude

Prompt : « Aide-moi à faire ma page Mon bac (templates/mon-bac.php et public/assets/css/mon-bac.css) à partir de ma feuille de route et de la maquette 08. Garde les id et classes imposée. »

Résultat : la première version ne ressemblait pas à la maquette, je l'ai vu en la testant. J'ai donné une capture de la maquette 08 pour qu'on reparte de là : panneau sombre à droite, liste des disques avec petites pochettes, bouton Retirer, partie Mes avis avec les statuts.

Ce que j'ai changé : j'ai vérifié que le code utilisait bien les classes de la charte de Joris (.btn, .badge, .visuellement-cache, la carte album) et les adresses du routeur de Happy, et j'ai fait corriger ce qui n'allait pas. J'ai renommé le bouton « Passer en caisse » en « Terminer la visite », parce que Vinyland n'est pas une boutique, on n'y achète rien. J'ai testé la page dans le gabarit sur mobile, sur ordi et au clavier.
