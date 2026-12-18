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

feature/mon-bac-api
Pourquoi : après la relecture de Happy, notamment concernant les fausses données qui ont dû être retirées dans plusieurs pages, j'ai voulu fixer un cadre de travail plus clair pour la suite. J'ai repris les critères d'un bon prompt vus en cours : le rôle, le contexte, la méthode, les contraintes et la manière dont l'IA doit répondre.

Résultat : le problème principal qu'on a eu, c'est un élément caché qui restait visible. Le bouton « Ajouter à ma playlist » avait l'attribut hidden mais s'affichait quand même, parce que la charte met display: inline-flex sur .btn-spotify, et ce display passe avant le hidden du navigateur. La solution : mettre le hidden sur un <span> autour du bouton, comme le span n'a pas de display imposé, il se cache bien. J'ai aussi vu pourquoi le code vérifie que la fenêtre existe avant de l'ouvrir (le script est chargé sur toutes les pages mais la fenêtre n'est que sur la fiche), et pourquoi le localStorage est dans un try/catch (en navigation privée il peut planter, et le refus ne doit jamais bloquer la visite).
dev
dev
dev

feature/lecteur
## Matéo Sabadel Chargement du lecteur Spotify au clic

**Date** 17 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Charger Spotify à la demande sur la fiche disque (F06, C2, C3 et CF5) et vérifier comment enregistrer une écoute (RG18).

### Texte du prompt

On continue sur le développement de Vinyland, cette fois-ci
sur la branche feature/lecteur.

J'ai déjà créé dans lecteur.js le bouton « Écouter sur Spotify »
ainsi que le message informant l'utilisateur du dépôt de cookies
avec un lien vers la page RGPD.

J'aimerais maintenant rendre ce lecteur fonctionnel en respectant
les consignes de Happy, la fonctionnalité F06, la règle de gestion
RG18 et les contraintes C2, C3 et CF5 du cahier des charges.

Je voudrais que le lecteur officiel Spotify se charge uniquement
lorsque l'utilisateur clique sur le bouton afin de limiter les
requêtes externes et de respecter les contraintes d'écoconception
et de confidentialité du projet.

Au clic, le bouton et le message doivent être remplacés par
une iframe contenant le lecteur officiel Spotify.

L'identifiant Spotify doit être récupéré depuis l'attribut
data-spotify-id prévu dans la fiche disque.

Le lecteur doit respecter les caractéristiques suivantes :

- Une hauteur de 352 px.
- Une largeur adaptée à son conteneur.
- Un attribut title accessible contenant le titre du disque.
- Un attribut loading="lazy".
- Aucun lancement automatique de la musique.
- Une utilisation possible au clavier.

Il faut également prendre en compte l'enregistrement des
écoutes prévu par la règle RG18.

Happy a récemment mis à jour api.js. Analyse son fonctionnement,
notamment la fonction enregistrerEvenement() et la gestion du
jeton de visite, avant de réaliser le branchement.

Vérifie également la cohérence entre les identifiants Spotify
des pistes et ceux des albums. Si des informations nécessaires
sont manquantes, signale-le sans inventer de données.

Respecte les contraintes suivantes :

- Travaille uniquement dans public/assets/js/lecteur.js.
- Conserve le code que j'ai déjà réalisé.
- Ne modifie pas api.js, musique.php ou layout.php.
- Utilise uniquement du JavaScript natif.
- Ne conserve aucun identifiant Spotify fictif dans le code final.
- Gère les erreurs éventuelles.
- Ne réalise aucun commit ni push.

Comme précédemment, appuie-toi sur les méthodes étudiées
en BUT MMI et privilégie un code simple, organisé et lisible.

Ajoute quelques commentaires utiles en français et explique-moi
les nouvelles notions utilisées ainsi que leur correspondance
avec les exercices étudiés en cours lorsque cela est possible.

Pour finir, vérifie le fonctionnement du lecteur à la souris
et au clavier ainsi que l'absence de requêtes vers Spotify
avant le clic dans l'onglet Réseau du navigateur.

### Résultat obtenu

ChatGPT a proposé de créer l’iframe au clic et de lui donner le focus. Sur la copie de test, le navigateur a contacté uniquement le serveur local avant le clic. La première requête vers Spotify est partie à l’activation du bouton. Le lecteur a affiché One More Time à la souris et avec la touche Entrée.

### Ce qu'on a modifié

j'ai gardé le bouton et le lien RGPD. Le script lit l’identifiant de l’album et, à défaut, celui de la piste si le disque contient un seul titre. Si aucun identifiant utilisable n’est disponible, un message s’affiche. L’enregistrement des écoutes reste à brancher une fois la récupération du jeton de visite précisée.

## Matéo Sabadel Enregistrement des écoutes Spotify

**Date** 17 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Enregistrer l’ouverture du lecteur pour les statistiques et le récapitulatif de la visite (RG18).

### Texte du prompt

On continue sur le lecteur Spotify de Vinyland.

Le lecteur fonctionne déjà avec un chargement uniquement au clic. J'aimerais maintenant enregistrer les écoutes pour alimenter les statistiques de visite et le récapitulatif de la caisse conformément à la règle RG18.

Happy a précisé dans notre document que le jeton de visite est enregistré dans le sessionStorage sous le nom `vinyles_visite`.

Je voudrais récupérer ce jeton ainsi que l'identifiant de l'album et utiliser la fonction `enregistrerEvenement()` déjà présente dans `api.js` lorsque l'utilisateur active le lecteur.

Si le jeton est absent ou si le serveur rencontre une erreur, le lecteur doit rester utilisable.

Modifie uniquement `public/assets/js/lecteur.js`. Conserve le fonctionnement actuel, les commentaires et les règles d'accessibilité. Utilise du JavaScript natif et les méthodes étudiées en BUT MMI.

Explique-moi simplement les modifications et les tests à effectuer. Ne réalise aucun commit ni push.

### Résultat obtenu

ChatGPT a ajouté un appel à l’API après l’ouverture du lecteur. Une écoute correspond ici au clic qui ouvre le lecteur. On ne sait pas si la personne a ensuite lancé la musique dans Spotify.

### Ce qu'on a modifié

Dans `lecteur.js`, on lit le jeton de visite et le numéro de l’album. Si l’un des deux manque ou est invalide, on garde le lecteur sans envoyer de requête. Si le navigateur bloque le stockage ou si le serveur ne répond pas correctement, le lecteur reste accessible.

Les huit tests simulés sous Node.js ont réussi. L’enregistrement dans la base du projet reste à vérifier avec une vraie visite.

feature/comptoir-js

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

## Matéo Sabadel Envoi des avis et souvenirs

**Date** 17 décembre 2026
**Auteur** Matéo Sabadel
**Objectif** Gérer l'envoi d'une contribution et afficher la réponse du serveur.

### Texte du prompt (reformulé)

On continue sur Vinyland dans la branche `feature/contribution`. J'ai déjà intégré le formulaire dans `musique.php`. Le compteur et la validation de 10 à 500 caractères sont en place dans `contribution.js`.

J'aimerais maintenant gérer l'envoi des avis et des souvenirs en suivant les consignes de Happy pour F10 et les règles RG01, RG12 et RG14.

Quand je clique sur Envoyer, je voudrais rester sur la fiche du disque. Utilise `event.preventDefault()` puis récupère l'identifiant de l'album, le choix entre avis et souvenir et le texte saisi. Vérifie comment fonctionne `envoyerContribution()` dans `api.js` avant de l'utiliser. Si elle manque, dis-le-moi sans inventer son fonctionnement.

Je voudrais afficher le résultat dans une zone `aria-live="polite"` pour que les lecteurs d'écran puissent l'annoncer.

- Si l'envoi réussit, affiche « Merci ! Ton avis est en attente de validation. » puis vide le formulaire et remets à zéro le compteur et l'état du bouton.
- Pour une erreur 401, affiche « Connecte-toi pour laisser un avis » avec un lien vers le compte.
- Pour une erreur 429, affiche « Tu as atteint la limite de 10 avis aujourd'hui. »
- Pour les autres erreurs, affiche « Oups, réessaie dans un instant. »

En cas d'erreur je veux pouvoir réessayer sans tout retaper. Garde la navigation au clavier et la validation existante. Travaille uniquement dans `public/assets/js/contribution.js` en JavaScript natif sans modifier les fichiers du groupe ni faire de commit ou de push.

Comme pour les autres pages, appuie-toi sur les méthodes vues en BUT MMI. Garde le code simple avec quelques commentaires en français. Explique-moi les événements, les fonctions asynchrones et la gestion des erreurs avec les références aux exercices si tu les retrouves. Indique comment tester les quatre réponses et ce que tu as réellement vérifié.

### Résultat obtenu

Le formulaire utilise la fonction commune de l'API. Les quatre réponses ont été simulées sur un serveur PHP local avec un formulaire simulé sous Node.js. L'enregistrement réel reste à vérifier avec le serveur du groupe.

### Ce qu'on a modifié

j'ai bloqué l'envoi si l'identifiant de l'album est vide ou invalide et empêché les doubles envois. Le texte reste disponible après une erreur. Après un succès, le compteur revient à zéro et le bouton est désactivé.
 dev

feature/rgpd
## 17/12/2026, Matéo Sabadel, page RGPD (feature/rgpd)

**Objectif** Expliquer aux visiteurs ce que Vinyland conserve et pourquoi.

**Prompt résumé** Aide-moi à structurer la page avec un sommaire et à rédiger les six rubriques en tutoyant le visiteur. Vérifie les informations dans le code et signale les points à confirmer.

**Résultat** ChatGPT a proposé la structure HTML et les textes. Le contenu de la page, testé séparément du bandeau commun, a passé la validation W3C.

**Modifications** J'ai ensuite reformulé les titres et les textes en questions et ajouté des exemples de visite et un lien de retour au sommaire.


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
dev
dev
dev

## Matéo Sabadel : Prompt n°1 "Notation des albums"

**Date** 14 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Permettre de choisir et modifier une note de 1 à 5 sur la fiche album, à la souris ou au clavier (F08, RG11).

### Texte du prompt

Je suis étudiant en deuxième année de BUT MMI et je travaille actuellement sur la SAÉ 301. Avec mon groupe, on développe un site de découverte de vinyles qui s'appelle Vinyland.

J'aimerais que tu m'aides en tant que développeur web spécialisé en HTML, CSS et accessibilité, tout en prenant en compte mon niveau et les notions qu'on a étudiées en cours.

Je travaille actuellement sur la fiche d'un album, sur la branche `feature/musique`. J'ai déjà réalisé la structure HTML de ma page, les boutons d'interaction, l'emplacement du lecteur Spotify et la liste des morceaux.

Je voudrais maintenant mettre en place le système de notation des albums de 1 à 5 étoiles.

Pour cela, je dois respecter les consignes données par Happy dans notre document de répartition du travail :

« La note de 1 à 5 étoiles : 5 boutons radio cachés derrière des étoiles, dans un `<fieldset>` avec une `<legend>` "Ta note", pour qu'elle marche au clavier, et la note moyenne affichée à côté. »

Je dois également respecter la règle de gestion RG11 de notre cahier des charges :

« Un utilisateur ne peut noter un album qu'une fois, de 1 à 5. Il peut modifier sa note. »

Concrètement, je voudrais que l'utilisateur puisse sélectionner une note en cliquant sur les étoiles ou en utilisant son clavier. Par exemple, s'il sélectionne 3 étoiles sur 5, les trois premières doivent être remplies et les deux autres rester vides. S'il change d'avis et sélectionne 4 étoiles, l'affichage doit se mettre à jour.

Je voudrais également afficher la moyenne des utilisateurs à côté des étoiles. Pour l'instant, tu peux utiliser une moyenne fictive puisque le branchement avec la base de données sera fait plus tard. Il faut donc uniquement réaliser la partie interface de cette fonctionnalité.

Avant de commencer, regarde ce que j'ai déjà fait dans mon code, analyse la maquette Figma et la charte graphique du projet pour que le résultat corresponde à ce qu'on a prévu, aussi bien sur ordinateur que sur mobile.

Je voudrais que tu t'appuies sur les méthodes de développement qu'on a étudiées en BUT2 MMI et sur les supports de cours que je te fournis en pièces jointes. Respecte les conventions de mes enseignants et privilégie un code simple, lisible et facile à modifier pour que je puisse comprendre ce que tu as fait et être capable de le reproduire.

Commence par réaliser la structure HTML du système de notation, puis sa mise en forme en CSS et enfin vérifie son fonctionnement et son accessibilité.

J'ai quelques contraintes à respecter :

- Modifie uniquement `templates/musique.php` et `public/assets/css/musique.css`.
- Conserve le code que j'ai déjà réalisé et mes commentaires.
- Utilise uniquement du HTML et du CSS, sans JavaScript, framework ou bibliothèque externe.
- Utilise cinq boutons radio appartenant au même groupe avec les balises `fieldset`, `legend` et `label`.
- Fais en sorte que les boutons radio soient cachés visuellement tout en restant accessibles au clavier, avec un focus visible.
- Réutilise les variables CSS de notre charte graphique si elles existent.
- Respecte la façon dont les classes sont déjà nommées dans le projet.
- Ajoute quelques commentaires en français pour expliquer les parties importantes du code.
- Ne touche pas à la base de données ni aux fichiers des autres membres de mon groupe.
- Ne crée pas de fichier supplémentaire et ne réalise aucun commit ni push, je m'en occuperai moi-même.

Une fois que tu as terminé, j'aimerais que tu me présentes les modifications que tu as faites dans chaque fichier, puis que tu m'expliques simplement comment fonctionne le code, notamment les nouvelles balises HTML, les propriétés CSS et les sélecteurs que tu as utilisés.

Fais-moi également un tableau avec les notions utilisées, leur utilité et les cours ou exercices auxquels elles correspondent, en précisant les pages si possible. Si une notion n'a pas été abordée dans mes cours ou si tu n'as pas accès à un document, précise-le sans inventer de référence.

Pour finir, explique-moi comment je peux vérifier moi-même que tout fonctionne à la souris, au clavier, sur ordinateur et sur mobile, ainsi que la validité du code avec le validateur W3C. Précise aussi les tests que tu as réellement effectués.

### Résultat obtenu

Les cinq boutons radio partagent le même nom. Le CSS remplit les étoiles jusqu'à la note choisie. Dans XAMPP, un clic sur 3 puis la flèche droite sélectionne 4, avec un focus visible. La moyenne reste fictive (4,3/5). La sauvegarde et l'unicité par membre restent à gérer côté serveur. La validation W3C et le test avec lecteur d'écran restent à faire.

### Ce qu'on a modifié

Après récupération de dev, j'ai appliqué avec l'aide de ChatGPT une adaptation utilisant les variables communes et la classe sr-only. Une condition PHP charge les styles uniquement pour l'aperçu direct sous XAMPP, puisque le gabarit commun les charge déjà.

## Matéo Sabadel : Prompt n°2 "Formulaire de contribution"

**Date** 15 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Permettre de choisir entre un avis et un souvenir sur la fiche d’un album et de saisir un message de 10 à 500 caractères.

### Texte du prompt

On continue sur la fiche de l'album. J'ai maintenant ajouté la partie concernant l'histoire de l'artiste et de l'album ainsi que la liste des avis et souvenirs des utilisateurs.

Je voudrais que tu m'aides à réaliser le formulaire de contribution en gardant les mêmes méthodes de développement que pour le système de notation.

D'après les consignes données par Happy, le formulaire doit contenir :

- Un choix entre « Avis » et « Souvenir » avec deux boutons radio.
- Une zone de texte permettant de saisir entre 10 et 500 caractères.
- Un bouton « Envoyer ».
- L'identifiant `form-contribution` sur le formulaire.
- Une navigation accessible au clavier avec un focus visible.
- Une mise en forme respectant la charte graphique officielle et la maquette Figma.

Par exemple, si un utilisateur souhaite partager un souvenir lié à un album, il doit pouvoir sélectionner « Souvenir », écrire son texte et cliquer sur « Envoyer ».

Pour l'instant, je voudrais uniquement réaliser la structure HTML et la mise en forme CSS du formulaire. Utilise les attributs HTML natifs comme `required`, `minlength` et `maxlength` pour gérer les contraintes de saisie.

Ne réalise pas encore le compteur dynamique de caractères ni le comportement JavaScript du formulaire, puisque je dois m'en occuper plus tard dans le fichier `contribution.js` sur la branche `feature/contribution`. Ne réalise pas non plus le traitement côté serveur.

Avant de commencer, analyse mon code actuel et le fichier `charte.css` pour réutiliser les variables et les composants déjà définis dans le projet.

Respecte les contraintes suivantes :

- Modifie uniquement `templates/musique.php` et `public/assets/css/musique.css`.
- Conserve le code et les commentaires déjà présents.
- Utilise uniquement du HTML et du CSS natifs.
- Utilise les balises `form`, `fieldset`, `legend`, `label` et `textarea` de manière appropriée.
- Adapte le formulaire aux ordinateurs et aux mobiles.
- Respecte les conventions de nommage du projet.
- Ajoute quelques commentaires utiles en français.
- Ne modifie pas les fichiers des autres membres du groupe.
- Ne réalise aucun commit ni push.

Comme pour la fonctionnalité précédente, privilégie les méthodes étudiées en cours et un code simple que je puisse comprendre et reproduire.

Une fois terminé, explique-moi les modifications réalisées, les nouvelles notions utilisées et leur correspondance avec mes supports de cours lorsque tu peux les vérifier.

Indique-moi également comment tester le formulaire, notamment avec un texte trop court, un texte trop long, une zone vide et une navigation uniquement au clavier. Précise les tests que tu as réellement effectués.

### Résultat obtenu

Le formulaire propose deux choix exclusifs et un champ obligatoire. En prévisualisation, le navigateur refuse un champ vide ou 9 caractères, accepte 10 caractères et limite la frappe à 500. Le compteur, la publication et la confirmation restent à développer.

### Ce qu'on a modifié

La première version était sous les avis. Après comparaison avec Figma, j’ai demandé une vérification du rendu. ChatGPT a adapté le formulaire en fenêtre sombre avec des choix arrondis et un état sélectionné orange. Le changement de choix avec les flèches et la fermeture avec Échap ont été vérifiés en prévisualisation.

## Matéo Sabadel : Prompt n°3 "Mise en forme de la fiche disque"

**Date** 15 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Intégrer la fiche disque de Vinyland sur ordinateur et mobile et adapter son contenu aux modes Écoute et Curieux (F06, RG03 et RG06).

### Texte du prompt

On continue sur la branche `feature/musique`. J’ai déjà la structure de ma fiche, les étoiles, les avis et le formulaire de contribution. Maintenant, j’aimerais que la page ressemble à ce qu’on a prévu sur Figma et qu’elle s’intègre bien au travail du reste du groupe.

Avant de modifier le code, compare ma fiche avec les maquettes ordinateur et mobile. Regarde aussi la charte CSS sur GitHub et relis le cahier des charges et l’onglet « Matéo \_ dev ». Happy a apporté quelques modifications et je veux éviter de refaire quelque chose qui est déjà prévu ailleurs.

Sur ordinateur, je voudrais avoir la pochette et l’emplacement du lecteur à gauche, avec les informations du disque à droite. Sur téléphone, vérifie surtout que le titre reste lisible et qu’on puisse noter le disque et écrire un avis sans avoir à faire défiler la page horizontalement.

Pour les morceaux, je ne comprends pas pourquoi on affiche plusieurs titres alors qu’on en a sélectionné beaucoup moins. Vérifie le catalogue et montre-moi comment utiliser PHP pour afficher le morceau du disque choisi sans devoir réécrire la fiche à chaque fois. Tu peux prendre « One More Time » de Daft Punk pour l’exemple.

Vérifie aussi ce qui doit rester visible quand on passe du mode Curieux au mode Écoute. Pour le bouton de lecture, explique-moi ce qui sera directement fourni par Spotify et ce que je dois prévoir dans ma page.

Travaille uniquement dans `templates/musique.php` et `public/assets/css/musique.css`. Réutilise les variables de `charte.css`, conserve les identifiants dont le groupe aura besoin pour le JavaScript et garde la navigation accessible au clavier. On s’occupera du lecteur et du branchement aux données plus tard.

Garde un code simple, en reprenant les méthodes vues en cours. Explique-moi comment fonctionne la boucle PHP et comment la mise en page s’adapte à la taille de l’écran. Précise ce que tu as pu tester.

### Résultat obtenu

ChatGPT a repris la mise en page de la fiche et ajouté des règles CSS pour les petits écrans. La classe `curieux-seulement` sert à masquer les sections supplémentaires en mode Écoute (RG06). Dans l’aperçu, la boucle `foreach` parcourt un tableau provisoire qui contient un seul morceau. Les données du serveur et le lecteur Spotify restent à intégrer.

### Ce qu'on a modifié

En regardant la première version, j’ai trouvé que les points entre le nom de l’artiste, l’année et le genre alourdissaient la fiche. Je l'ai retiré, y compris entre le pseudo et le type de contribution, et j'ai recentré les croix de fermeture. J’ai aussi fait quelques retouches dans le code pour ajuster le rendu à mon goût.

Au départ, la fiche regroupait « One More Time » et « Veridis Quo ». Après avoir relu la règle RG03, j'ai gardé uniquement « One More Time » puisque chaque 45 tours correspond à un seul morceau. j'ai retiré le bouton de lecture en double et conservé la zone `#lecteur` pour la branche `feature/lecteur`.
Après les tests au clavier, j’ai également corrigé avec ChatGPT le comportement des boutons cœur en réutilisant le principe du popover pour les visiteurs non connectés.

## Matéo Sabadel : Prompt n°4 "Branchement de la fiche disque au catalogue"

**Date** 18 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Afficher le disque choisi à partir des données du catalogue et vérifier le lecteur Spotify.

### Texte du prompt

On continue sur la fiche disque de Vinyland.

J'ai déjà réalisé la structure HTML et la mise en forme CSS
de la fiche disque. Maintenant que Happy a terminé l'API
et que la base de données est installée en local, je voudrais
remplacer les données écrites en dur par les véritables
informations des disques.

Suite à son retour sur ma pull request #44, Happy m'a demandé
d'utiliser cette méthode au début de musique.php :

$fiche = App\Api\CatalogueApi::album(['id' => $\_GET['album'] ?? 0]);

Je voudrais que la fiche s'adapte automatiquement au disque
sélectionné par l'utilisateur.

Il faut récupérer et afficher :

- Le titre du disque, son année et sa pochette
- Le nom de l'artiste et son genre musical
- L'histoire du disque et la biographie de l'artiste
- Les pistes et leurs durées
- La moyenne des notes et la note de l'utilisateur
- Les avis et souvenirs validés

Il faut également remplir les attributs data-album-id
et data-spotify-id avec les bons identifiants.

Pour Spotify, Happy a déjà créé un composant dans
partials/bouton-spotify.php. Utilise-le en lui transmettant
l'identifiant de la première piste si elle existe.

Respecte les modes Écoute et Curieux. En mode Écoute,
seules la biographie et l'histoire doivent être masquées.
Vérifie le comportement JavaScript existant et tiens compte
des données que l'API renvoie selon le mode.

Si le disque n'existe pas, affiche une erreur 404 avec
un lien permettant de retourner au hall.

Analyse les fichiers existants avant de commencer.

- Modifie uniquement templates/musique.php pour cette étape.
- Conserve ma mise en page, mes classes et mes commentaires utiles.
- Réutilise les méthodes PHP déjà présentes dans le projet.
- Utilise des boucles foreach et des conditions simples.
- Protège les données affichées avec htmlspecialchars.
- Ne réalise aucune requête SQL directement dans la vue.
- Ne modifie ni l'API ni les fichiers des autres membres.
- Ne réalise aucun commit ni push.

Comme précédemment, appuie-toi sur les méthodes étudiées
en cours de BUT MMI et privilégie un code simple et lisible.

Ajoute quelques commentaires utiles en français et explique-moi
notamment le fonctionnement de $\_GET, des tableaux associatifs,
des boucles foreach et du bloc try/catch.

Vérifie également que plusieurs disques différents peuvent
être affichés et indique-moi les tests réellement effectués.

### Résultat obtenu

La même page affiche « Billie Jean » ou « One More Time » selon l’identifiant dans l’adresse. Les tests PHP sur une copie locale ont vérifié ces deux disques en modes Écoute et Curieux ainsi que l’erreur 404 pour un disque inexistant. L’enregistrement des notes reste à tester.

### Ce qu'on a modifié

En cliquant sur le lecteur de « One More Time », j’ai vu que Spotify affichait « Page not found ». j'ai donc retiré l’identifiant Spotify du bloc lecteur et je l'ai mis sur la piste. Le script construit alors une adresse avec `/embed/track/`. L’aperçu du morceau s’affiche bien dans le navigateur.

## Matéo Sabadel : Prompt n°5 "Ajout d’un disque à Mon bac"

**Date** 18 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Ajouter un disque depuis sa fiche avec ou sans compte en respectant la règle RG10.

### Texte du prompt

On continue sur la fiche disque de Vinyland.

J'ai maintenant relié ma fiche disque à la base de données
grâce à l'API du catalogue. Je voudrais rendre fonctionnel
le bouton « Mon bac » que j'ai déjà intégré dans musique.php.

Happy m'a donné les consignes suivantes :

Si l'utilisateur est connecté, il faut utiliser
await api.ajouterAuBac(albumId).

Si l'utilisateur n'est pas connecté, il faut enregistrer
l'identifiant du disque dans le localStorage sous la clé
vinyles_bac, sous forme de tableau d'identifiants.

Il faut respecter la règle de gestion RG10 qui interdit
d'ajouter plusieurs fois le même disque dans son bac.

Je voudrais que l'utilisateur ait un retour visuel lorsqu'il
ajoute un disque ou lorsque celui-ci est déjà présent dans
son bac.

Prévois également la gestion des erreurs pour éviter
d'afficher un message de réussite si l'ajout a échoué.

Analyse les fichiers existants avant de commencer,
notamment musique.php, api.js et mon-bac.js afin de
comprendre le fonctionnement prévu par le groupe.

Respecte les contraintes suivantes :

- Travaille uniquement sur l'ajout depuis la fiche disque.
- Récupère l'identifiant grâce à l'attribut data-album-id.
- Réutilise les fonctions existantes de l'API.
- Ne modifie pas api.js ni mon-bac.js qui appartiennent
  aux autres membres du groupe.
- Ne réalise pas encore la fusion du bac après connexion,
  elle sera traitée dans compte.js.
- Utilise uniquement du JavaScript natif.
- Conserve la mise en forme et l'accessibilité existantes.
- Ne réalise aucun commit ni push.

Comme précédemment, utilise les méthodes étudiées en cours
de BUT MMI et privilégie un code simple et facile à comprendre.

Ajoute quelques commentaires utiles en français et explique-moi
notamment le fonctionnement du localStorage, de JSON.parse(),
de JSON.stringify(), de includes() et de async/await.

Pour finir, indique-moi comment tester le fonctionnement
avec et sans connexion ainsi que la gestion des doublons.

### Résultat obtenu

En mode visiteur, le premier clic sur « One More Time » ajoute le disque. Au deuxième clic, le message « Ce disque est déjà dans ton bac » apparaît et le compteur reste à 1. Le disque est toujours reconnu après rechargement, même si le compteur du bandeau revient à 0 avant le prochain clic. Pour les membres, les réponses de l’API ont été simulées. Il reste à tester avec un compte réel.

### Ce qu'on a modifié

Avec ChatGPT, on a ajouté une zone de message dans musique.php et chargé musique.js sur la fiche. Le script vérifie la connexion avec api.moi() et bloque le bouton pendant l’ajout pour éviter les doubles clics. La fusion du bac après connexion sera traitée dans compte.js.

## Matéo Sabadel : Prompt n°6 "Likes et notation avec l’API"

**Date** 18 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Relier les étoiles et les deux boutons J’aime à l’API de Vinyland.

### Texte du prompt

On continue sur la fiche disque de Vinyland.

J'ai déjà intégré le système de notation en HTML et CSS
ainsi que les boutons J'aime. Maintenant que l'API est
disponible, je voudrais rendre ces éléments fonctionnels.

Pour la notation, utilise la fonction api.noter(albumId, valeur).

L'utilisateur connecté doit pouvoir donner une note de 1 à 5
étoiles et la modifier conformément à la RG11. La moyenne
doit s'actualiser sans recharger la page.

Pour les likes, utilise api.likerPiste(pisteId).

Conformément à la RG20, un premier clic ajoute le like
et un second le retire. Les deux boutons cœur de la fiche
doivent rester synchronisés lorsqu'ils concernent la même piste.

Respecte également la RG01. Si le visiteur n'est pas connecté,
invite-le à se connecter avant de noter ou d'aimer un titre.

Récupère les notes et les likes déjà enregistrés pour afficher
le bon état lorsque l'utilisateur revient sur la fiche.

Analyse le code existant avant de commencer.

- Travaille uniquement dans musique.php et musique.js.
- Réutilise les fonctions présentes dans api.js.
- Conserve le fonctionnement de Mon bac et du lecteur Spotify.
- Respecte la navigation au clavier et l'accessibilité.
- Gère les erreurs et rétablis l'état précédent en cas d'échec.
- Utilise uniquement du JavaScript natif.
- Ne modifie pas les fichiers des autres membres.
- Ne réalise aucun commit ni push.

Comme précédemment, appuie-toi sur les méthodes étudiées
en BUT MMI et privilégie un code simple et compréhensible.

Ajoute quelques commentaires utiles en français et explique-moi
les nouvelles notions utilisées ainsi que les tests à effectuer.

### Résultat obtenu

Sur la fiche de One More Time en mode visiteur, un clic sur le cœur ou la sélection de trois étoiles au clavier ouvre l’invitation à se connecter. Échap ferme la fenêtre et rend le focus au cœur. La note refusée ne reste pas cochée. La mise à jour de la moyenne et des deux cœurs a été testée avec des réponses simulées. Il reste à vérifier l’enregistrement avec un compte connecté.

### Ce qu'on a modifié

Avec ChatGPT, on a utilisé l’identifiant du disque pour la note et celui de la piste pour les deux cœurs. La fiche récupère les valeurs enregistrées au chargement. Si l’envoi de la note échoue, le script rétablit la dernière note confirmée par le serveur.
