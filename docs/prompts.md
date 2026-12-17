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

feature/caisse

## Prompts IA utilisés – Kenan

### 14/12/2026 – Page Mon bac (branche feature/mon-bac)

Objectif : réaliser la page Mon bac en respectant la maquette et les éléments demandés (#liste-bac, .carte-album, .btn-retirer, #bac-vide).

Outil : Claude

Prompt utilisé :

« Tu es mon assistant en développement web. Aide-moi à réaliser la page Mon bac à partir de la maquette 08.

Le projet est un site appelé Vinyland, développé en PHP sans framework. Il utilise le layout et le routeur de Happy ainsi que la charte CSS de Joris.

Je veux créer templates/mon-bac.php et public/assets/css/mon-bac.css.

Commence par regarder la maquette et explique-moi comment organiser la page. Aide-moi à construire le HTML et le CSS en respectant les différentes parties : le panneau sombre à droite, la liste des disques avec leurs pochettes, les boutons Retirer et la partie Mes avis.

Explique-moi les choix techniques quand c'est nécessaire et aide-moi à corriger les problèmes si le résultat ne ressemble pas à la maquette.

Garde obligatoirement les identifiants et classes demandés : #liste-bac, .carte-album, .btn-retirer et #bac-vide.

Utilise les classes de la charte de Joris, respecte les routes de Happy et pense à l'accessibilité au clavier. La page doit être adaptée aux écrans de 360 à 1920 px.

Ne modifie pas les autres fichiers et n'ajoute pas de fonctionnalités qui ne sont pas demandées. Si les vraies données ne sont pas disponibles, ne les invente pas pour faire croire que la page fonctionne.

Accompagne-moi dans les corrections et explique-moi comment vérifier le résultat. »

Résultat : la première version ne ressemblait pas vraiment à la maquette. J'ai donc envoyé une capture de la maquette 08 pour mieux montrer ce que je voulais obtenir. On a repris la présentation avec le panneau sombre à droite, les pochettes, les boutons Retirer et la partie Mes avis avec les statuts.

Ce que j'ai changé : j'ai vérifié que le code utilisait bien les classes de la charte de Joris (.btn, .badge, .visuellement-cache et la carte album) ainsi que les routes de Happy. J'ai aussi renommé « Passer en caisse » en « Terminer la visite », puisque Vinyland n'est pas une boutique et qu'on n'y achète rien. J'ai testé la page sur mobile, ordinateur et au clavier.

### 14/12/2026 – Page caisse (branche feature/caisse)

Objectif : créer la page de fin de visite. La caisse ne sert pas à acheter quelque chose, mais à récapituler la visite sous forme de ticket.

Outil : Claude

Prompt utilisé :

« Voici la maquette 09 de la caisse. Aide-moi à réaliser cette page en PHP et CSS.

Je voudrais avoir le ticket sur la droite, avec les informations de la visite, puis le conseil du vendeur en dessous.

Il faut conserver les identifiants #recap-pieces, #recap-ecoutes, #recap-genre et #dernier-conseil pour que Happy puisse connecter les vraies données plus tard.

Aide-moi à organiser le HTML et le CSS pour que le résultat ressemble à la maquette. Explique-moi les parties importantes du code et les choix que tu fais.

Je voudrais aussi comprendre à quoi sert htmlspecialchars() et comment créer une pochette temporaire sans avoir besoin d'un fichier image.

Respecte le fonctionnement du projet et ne crée pas de fausses fonctionnalités. »

Résultat : le ticket correspondait à la maquette. J'ai compris que htmlspecialchars() transforme les caractères spéciaux (<, >, ", &) pour éviter qu'un titre ou un nom venant de la base puisse casser la page ou injecter du code. Pour la pochette, on a utilisé une petite image SVG directement dans le src, avec un carré de couleur et un vinyle, en attendant les vraies pochettes.

Ce que j'ai changé : la maquette ne contient pas de bouton « Voir mon bac », alors que ma feuille de route le demande. On a donc placé le lien sur « 5 titres ». La phrase « Alors, cette visite ? » n'est pas non plus présente sur la maquette, donc elle est dans le code mais reste cachée à l'écran. J'ai testé la page en local. Elle s'affichait sans couleurs car la charte de Joris n'était pas encore présente dans dev.

### 15/12/2026 – Recherche de la barre du haut (branche feature/recherche)

Objectif : afficher les résultats pendant que le visiteur tape, sans avoir besoin de recharger la page.

Outil : Claude

Prompt utilisé :

« Aide-moi à mettre en place la recherche dynamique dans la barre du haut du site.

Je travaille sur la maquette 18. Il faut écouter ce que le visiteur écrit dans #recherche, attendre qu'il ait écrit au moins deux lettres et qu'il arrête de taper pendant 300 ms, puis appeler la fonction rechercher() présente dans api.js.

Explique-moi comment fonctionne cette recherche et aide-moi à organiser le code dans public/assets/js/recherche.js.

Les résultats doivent apparaître dans #resultats-recherche et être séparés en trois groupes : genres, artistes et titres.

Je veux également pouvoir utiliser la recherche au clavier avec les flèches, Entrée et Échap. Pense aussi à aria-live pour annoncer le nombre de résultats aux personnes utilisant un lecteur d'écran.

Explique-moi notamment comment éviter de lancer une recherche à chaque lettre et comment empêcher l'affichage d'anciens résultats lorsqu'une nouvelle recherche a déjà été lancée.

Ne modifie pas layout.php ni api.js. Si la fonction de recherche n'est pas encore opérationnelle, indique-moi clairement ce qui manque au lieu de présenter de faux résultats comme s'ils venaient réellement de la base de données. »

Résultat : pour les deux lettres, on utilise trim() pour enlever les espaces autour du texte et vérifier sa longueur. Si le visiteur écrit moins de deux caractères, la liste se ferme. Pour les 300 ms, on utilise clearTimeout() pour annuler le minuteur précédent, puis setTimeout(..., 300) pour en lancer un nouveau. La recherche ne part donc que lorsque le visiteur arrête de taper. Quand un résultat revient, le script vérifie que le texte n'a pas changé entre-temps.

Comme rechercher() était encore vide dans api.js, le script utilisait des faux résultats en attendant. Après la relecture de Happy, les faux résultats ont été remplacés par le message « La recherche arrive bientôt ».

Ce que j'ai changé : sur la maquette, le groupe s'appelle « Albums ». Je l'ai renommé « Titres » car chaque disque est un 45 tours avec un seul titre. J'ai laissé de côté « Voir tous les résultats » car il n'existe pas de page de résultats dans le routeur. Il manque également le logo cliquable.

### 15/12/2026 – Option Spotify côté site (branche feature/spotify-front)

Objectif : comprendre pourquoi le bouton « Ajouter à ma playlist » reste toujours visible et corriger son affichage.

Outil : Claude

Prompt utilisé :

« J'ai un problème avec le bouton "Ajouter à ma playlist" : il reste visible alors qu'il devrait être caché.

Aide-moi à comprendre d'où vient le problème et comment le corriger. Regarde notamment l'utilisation de l'attribut hidden et les règles CSS appliquées au bouton.

Explique-moi pourquoi une règle display peut empêcher un élément de se cacher et propose-moi une solution qui respecte la charte CSS du projet.

Je veux aussi comprendre comment vérifier que le bouton apparaît uniquement lorsque le visiteur est réellement connecté à Spotify.

Évite de modifier les autres éléments si ce n'est pas nécessaire et explique-moi les changements effectués. »

Résultat : le problème venait de l'attribut hidden. Le bouton avait bien cet attribut, mais la charte appliquait display: inline-flex à .btn-spotify, ce qui empêchait de le cacher. On a donc placé le hidden sur un <span> autour du bouton.

Ce que j'ai appris : j'ai compris pourquoi le script vérifie que la fenêtre Spotify existe avant de l'ouvrir. Le JavaScript est chargé sur toutes les pages, mais la fenêtre n'est présente que sur la fiche. J'ai aussi compris pourquoi localStorage est placé dans un try/catch : en navigation privée, son accès peut échouer et cela ne doit pas empêcher le visiteur de continuer sa visite.

### 16/12/2026 – Animation de la caisse (branche feature/caisse)

Objectif : ajouter une animation au ticket pour donner l'impression qu'il sort d'une imprimante.

Outil : Claude

Prompt utilisé :

« Aide-moi à trouver une animation pour le ticket de la page caisse. J'aimerais donner l'impression qu'il sort progressivement d'une imprimante.

Propose-moi quelques idées et explique-moi rapidement comment elles pourraient fonctionner. Une fois que j'ai choisi, aide-moi à réaliser l'animation avec JavaScript et CSS.

Je voudrais comprendre comment utiliser clip-path et steps() pour faire apparaître le ticket progressivement.

L'animation doit durer moins de deux secondes. Le ticket doit rester visible normalement si JavaScript est désactivé et il ne doit pas y avoir d'animation si le visiteur a activé prefers-reduced-motion.

Aide-moi à tester le résultat pour vérifier que l'animation ne gêne pas l'utilisation de la page. »

Résultat : caisse.js ajoute une classe au ticket et donne un petit décalage à chaque ligne. L'animation est dans caisse.css : le ticket se découvre de haut en bas par crans avec clip-path et steps(), puis chaque ligne apparaît progressivement en fondu.

Ce que j'ai vérifié : sans JavaScript, le ticket s'affiche normalement et rien n'est caché. Si le visiteur préfère limiter les animations dans son système, aucune animation ne se lance. Le tout dure environ deux secondes.

### 17/12/2026 – Prompt de cadrage pour la suite de ma partie (feature/mon-bac)

Objectif : définir une manière de travailler avec l'IA pour la suite du projet, avec des explications, un accompagnement progressif et sans fausses données.

Outil : Claude

Prompt utilisé :

« Tu es mon assistant de développement web et tu m'accompagnes dans la réalisation de ma partie du projet.

Je travaille sur un projet de développement web et je souhaite produire un code propre, fonctionnel et conforme aux consignes, tout en comprenant les choix techniques réalisés.

Je veux que tu m'accompagnes comme un collègue ou un mentor. Explique-moi les notions techniques lorsque c'est utile, conseille-moi et aide-moi à trouver des solutions adaptées.

Avance étape par étape et évite de me donner trop d'informations d'un coup. Explique les choix techniques et le fonctionnement du code. Adapte tes explications à mes questions sans supposer que je maîtrise ou que je ne maîtrise pas une notion.

Laisse-moi participer aux décisions et présente les avantages et inconvénients des différentes solutions lorsqu'il y en a plusieurs.

Quand je rencontre une erreur, aide-moi à comprendre son origine avant de proposer une correction.

Respecte les consignes, les maquettes, l'architecture et les conventions déjà présentes dans le projet. Ne modifie pas les fichiers qui ne sont pas concernés et n'ajoute pas de fonctionnalités non demandées.

Privilégie un code lisible, maintenable et accessible. Ne crée jamais de fausses données ou de faux résultats pour faire croire qu'une fonctionnalité fonctionne réellement.

Adopte un ton naturel, respectueux et encourageant. L'objectif est de travailler efficacement ensemble et de me permettre de comprendre les solutions mises en place.

Quand une étape est terminée, indique-moi ce que je peux vérifier et attends mon retour avant de poursuivre. »

Pourquoi : après la relecture de Happy, notamment concernant les fausses données qui ont dû être retirées dans plusieurs pages, j'ai voulu fixer un cadre de travail plus clair pour la suite. J'ai repris les critères d'un bon prompt vus en cours : le rôle, le contexte, la méthode, les contraintes et la manière dont l'IA doit répondre.
