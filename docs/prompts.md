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
