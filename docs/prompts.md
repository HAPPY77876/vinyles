# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.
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
