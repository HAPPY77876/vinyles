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
## 14/12/2026, Kenan, page caisse (branche feature/caisse)

Objectif : la page de fin de visite. On n'achète rien à Vinyland, donc la « caisse » est juste un récap de ce que le visiteur a fait, présenté comme un ticket.

Outil : Claude

Prompt : « Voilà la maquette 09 de la caisse. Je veux le ticket à droite avec les infos de la visite et le conseil du vendeur en dessous. Il me faut #recap-pieces, #recap-ecoutes, #recap-genre et #dernier-conseil pour que Happy puisse brancher les vraies données après. » Puis : « Explique-moi à quoi sert htmlspecialchars et comment tu fais la pochette sans image. »

Résultat : Le ticket correspondait à la maquette. Pour mes questions : htmlspecialchars transforme les caractères spéciaux (< > " &) pour qu'un titre ou un nom venant de la base ne puisse pas casser la page ou injecter du code. La pochette est une petite image SVG écrite directement dans le src (un carré de couleur et un vinyle), en attendant les vraies pochettes.

Ce que j'ai changé : la maquette n'a pas de bouton Voir mon bac alors que ma feuille de route en demande un, donc on a mis le lien sur « 5   titres ». Pareil pour « Alors, cette visite ? » qui n'est pas sur la maquette : la phrase est dans le code mais cachée. J'ai testé en local, la page s'affiche mais sans couleurs pour l'instant parce que la charte de Joris n'est pas encore dans dev.

## 16/12/2026, Kenan, animation de la caisse (branche feature/caisse)

Objectif : animer le ticket de la caisse.

Outil : Claude

Prompt : Aide moi a coder une animation comme un ticket de caisse en js.

Résultat : caisse.js ajoute une classe au ticket et donne un petit décalage à chaque ligne. L'animation elle-même est dans caisse.css : le ticket se découvre de haut en bas par crans avec clip-path et steps(), puis chaque ligne apparaît en fondu.

Ce que j'ai vérifié : sans JavaScript, le ticket s'affiche normalement, rien n'est caché. Si le visiteur a demandé moins d'animations dans son système, il n'y a pas d'animation du tout. L'animation dure environ 2 secondes en tout, pour ne pas faire attendre.

feature/mon-bac
## 14/12/2026, Kenan, page Mon bac (branche feature/mon-bac)

Objectif : faire la page Mon bac avec du faux contenu, en gardant la structure demandée (#liste-bac, .carte-album, .btn-retirer, #bac-vide).

Outil : Claude

Prompt : « Aide-moi à faire ma page Mon bac (templates/mon-bac.php et public/assets/css/mon-bac.css) à partir de ma feuille de route et de la maquette 08. Garde les id et classes imposée. »

Résultat : la première version ne ressemblait pas à la maquette, je l'ai vu en la testant. J'ai donné une capture de la maquette 08 pour qu'on reparte de là : panneau sombre à droite, liste des disques avec petites pochettes, bouton Retirer, partie Mes avis avec les statuts.

Ce que j'ai changé : j'ai vérifié que le code utilisait bien les classes de la charte de Joris (.btn, .badge, .visuellement-cache, la carte album) et les adresses du routeur de Happy, et j'ai fait corriger ce qui n'allait pas. J'ai renommé le bouton « Passer en caisse » en « Terminer la visite », parce que Vinyland n'est pas une boutique, on n'y achète rien. J'ai testé la page dans le gabarit sur mobile, sur ordi et au clavier.

feature/recherche
## 15/12/2026, Kenan, recherche de la barre du haut (branche feature/recherche)

Objectif : que les résultats s'affichent pendant que le visiteur tape, sans recharger la page.

Outil : Claude

Prompt : Je demande à l'IA de corriger mon code et d'ajouter des éléments si besoin. Il faut écouter #recherche, attendre 2 lettres et 300 ms, appeler rechercher() de api.js et afficher les résultats groupés (genres, artistes, titres) dans #resultats-recherche.

Résultat : pour les 2 lettres, on enlève les espaces autour du texte avec trim() et on regarde sa longueur : en dessous de 2, la liste se ferme et rien n'est cherché. Pour les 300 ms, à chaque touche on annule le minuteur précédent avec clearTimeout() et on en relance un avec setTimeout(..., 300). La recherche ne part donc que si le visiteur arrête de taper pendant 300 ms, au lieu d'envoyer une requête par lettre. Quand le résultat revient, on vérifie que le texte du champ n'a pas changé entre-temps, sinon on l'ignore. Comme rechercher() est encore vide dans api.js, le script utilise de faux résultats en attendant.

Ce que j'ai changé : sur la maquette le groupe s'appelle « Albums », je l'ai renommé « Titres » parce que chaque disque est un 45 tours avec un seul titre. J'ai laissé de côté « Voir tous les résultats » car il n'y a pas de page de résultats dans le routeur.
Il manquera le logo cliquable

## 15/12/2026, Kenan, option Spotify côté site (branche feature/spotify-front)

Objectif : la fenêtre qui propose de se connecter à Spotify et le bouton « Ajouter à ma playlist »

Outil : Claude

prompt : «Pourquoi "ajouter a spotify" est toujours visible? »

Résultat : le problème principal qu'on a eu, c'est un élément caché qui restait visible. Le bouton « Ajouter à ma playlist » avait l'attribut hidden mais s'affichait quand même, parce que la charte met display: inline-flex sur .btn-spotify, et ce display passe avant le hidden du navigateur. La solution : mettre le hidden sur un <span> autour du bouton, comme le span n'a pas de display imposé, il se cache bien. J'ai aussi vu pourquoi le code vérifie que la fenêtre existe avant de l'ouvrir (le script est chargé sur toutes les pages mais la fenêtre n'est que sur la fiche), et pourquoi le localStorage est dans un try/catch (en navigation privée il peut planter, et le refus ne doit jamais bloquer la visite).
dev
dev
dev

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
