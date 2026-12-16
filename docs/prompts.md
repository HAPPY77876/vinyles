# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

## Matéo Sabadel : Compte, connexion et inscription

**Date** 16 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Passer d’un formulaire à l’autre et éviter qu’une erreur de confirmation du mot de passe bloque l’inscription sans explication.

### Texte du prompt

On continue sur la partie compte de Vinyland.

J'ai déjà intégré mes formulaires de connexion et d'inscription
dans compte.php en suivant les consignes du cahier des charges
et les contraintes de validation HTML.

J'aimerais maintenant que tu m'aides à rendre cette partie
fonctionnelle en JavaScript.

Je voudrais que, lorsqu'on arrive sur la page, seul le formulaire
de connexion soit visible. Lorsqu'on clique sur « Créer un compte »,
le formulaire d'inscription doit apparaître à sa place et inversement,
sans avoir besoin de recharger la page.

Pour l'inscription, j'aimerais également vérifier que les deux
mots de passe renseignés correspondent. Dans le cas contraire,
il faudrait afficher un message d'erreur sous le champ de
confirmation et empêcher l'envoi du formulaire.

Il faut que l'ensemble reste accessible au clavier et respecte
les règles d'accessibilité vues en cours.

Appuie-toi sur les méthodes de développement étudiées en BUT MMI
et privilégie un code simple, lisible et adapté à mon niveau,
pour que je puisse comprendre et reproduire ce que tu as fait.

Analyse mon code existant avant de commencer et conserve
la structure que j'ai déjà réalisée autant que possible.

Travaille uniquement dans compte.php et compte.js, sans utiliser
de bibliothèque externe. La mise en forme CSS et le branchement
avec le serveur seront réalisés plus tard.

Ajoute quelques commentaires utiles en français et explique-moi
ensuite ton raisonnement, les nouvelles notions utilisées et
comment vérifier que tout fonctionne correctement.

### Résultat obtenu

ChatGPT a proposé deux fonctions. La première masque le formulaire inactif avec `hidden` et indique le bouton sélectionné avec `aria-pressed`. La seconde utilise `setCustomValidity` pour bloquer l’envoi en cas de différence. Une chaîne vide annule cette erreur une fois la saisie corrigée.

### Ce qu'on a modifié

J’ai corrigé la conexion pour relier chaque bouton à son formulaire avec `aria-controls` et la confirmation à son message avec `aria-describedby`. Le script vérifie que la section du compte existe, car le site charge `compte.js` sur toutes les pages.

La syntaxe PHP et JavaScript a été vérifiée. La bascule et la correction des mots de passe ont été testées en simulation.

## Matéo Sabadel : Ouverture du compte et espace personnel

**Date** 16 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Tester le parcours du compte depuis le bandeau du site avant le branchement au serveur.

### Texte du prompt

On continue sur la partie compte de Vinyland.

J'ai maintenant intégré la structure HTML de l'espace personnel
avec le pseudo de l'utilisateur, ses avis et souvenirs, leurs
différents statuts ainsi que les boutons de déconnexion et de
suppression du compte.

J'aimerais maintenant rendre cette partie interactive en
JavaScript, en respectant les consignes présentes dans notre
document de répartition du travail et les règles de gestion
RG01, RG13 ainsi que la contrainte CF5.

Happy a déjà prévu dans layout.php une fenêtre avec
l'identifiant fenetre-compte et un bouton avec l'identifiant
bouton-compte.

Je voudrais que lorsqu'un utilisateur clique sur « Se connecter »
dans le bandeau, la fenêtre du compte s'ouvre sans qu'il ait
besoin de quitter la page sur laquelle il se trouve.

Une fois connecté, son pseudo doit remplacer le bouton
« Se connecter » et son espace personnel doit devenir accessible.

Il doit également pouvoir se déconnecter et demander la
suppression de son compte avec une fenêtre de confirmation
pour éviter les suppressions accidentelles.

Pour l'instant, utilise des données fictives afin de pouvoir
tester les différentes interactions en attendant le branchement
avec le serveur par Happy.

Analyse les fichiers existants avant de commencer et conserve
le fonctionnement des formulaires que nous avons déjà réalisé.

Respecte les contraintes suivantes :

- Travaille uniquement dans compte.php et compte.js.
- Ne modifie pas layout.php ni api.js.
- Utilise uniquement du JavaScript natif.
- Respecte la navigation au clavier et la gestion du focus.
- Permets de fermer les fenêtres avec la touche Échap.
- Ne conserve aucun mot de passe dans le navigateur.
- Ne réalise pas encore la mise en forme CSS.
- Ne réalise aucun commit ni push.

Comme précédemment, appuie-toi sur les méthodes étudiées
en cours de BUT MMI et privilégie un code simple, organisé
et facile à comprendre.

Ajoute quelques commentaires utiles en français et explique-moi
les nouvelles notions utilisées ainsi que les tests à effectuer
pour vérifier le fonctionnement de chaque interaction.

### Résultat obtenu

Au premier clic, le script récupère la page avec `fetch('/compte')` et extrait la section `.compte` avec `DOMParser`. Il l’affiche dans une fenêtre `dialog`. La connexion, l’inscription et la suppression sont simulées. Recharger la page réinitialise la démo.

### Ce qu'on a modifié

j'ai adapté le HTML pour réutiliser la même section dans la fenêtre et ajouté la gestion du focus dans compte.js. À la fermeture, le clavier revient au bouton du bandeau. Les formulaires sont vidés pour éviter de laisser les mots de passe dans les champs.

Sur la démo, j'ai testé l’ouverture au clavier, l’inscription, l’affichage du pseudo et des statuts, l’annulation puis la confirmation de la suppression, la connexion et la déconnexion.

## Matéo Sabadel : Mise en forme et responsive de l'espace compte

**Date** 16 décembre 2026

**Auteur** Matéo Sabadel

**Objectif** Mettre en forme les fenêtres du compte avec la charte commune et vérifier leur utilisation sur différentes tailles d'écran.

### Texte du prompt

On continue sur la partie compte de Vinyland.

J'ai maintenant terminé la structure HTML de mes formulaires de
connexion et d'inscription ainsi que celle de l'espace personnel.
Les différentes interactions en JavaScript sont également en place.

J'aimerais maintenant travailler sur la mise en forme de cette
partie pour qu'elle corresponde le plus fidèlement possible à
notre maquette Figma et à la direction artistique du site.

Happy a déjà mis en place une charte graphique commune dans
charte.css avec les différentes variables de couleurs, les
typographies, les espacements et certains composants réutilisables.

Avant de commencer, analyse cette feuille de style, la maquette
Figma ainsi que les fichiers compte.php, compte.js et layout.php
pour comprendre comment mon interface est intégrée au reste du site.

Je souhaite que la fenêtre du compte s'affiche au centre de
l'écran, au-dessus de la page actuelle, en reprenant l'apparence
prévue dans la maquette.

Il faudra notamment travailler sur :

- La fenêtre de connexion et d'inscription.
- Le bouton de fermeture de la fenêtre.
- Les boutons permettant de passer d'un formulaire à l'autre.
- Les champs de saisie, leurs labels et les messages d'erreur.
- Les boutons de validation et leurs différents états.
- L'affichage du pseudo et de l'espace personnel.
- La présentation des avis et souvenirs de l'utilisateur.
- La distinction visuelle des trois statuts de contribution.
- La fenêtre de confirmation de suppression du compte.

Pour les éléments qui ne sont pas représentés dans Figma,
appuie-toi sur les composants déjà présents dans le projet
afin de conserver une cohérence graphique avec les autres pages.

Je voudrais également que l'interface soit responsive et reste
facile à utiliser sur ordinateur, tablette et mobile, notamment
lorsque la hauteur de l'écran est insuffisante pour afficher
l'intégralité du formulaire.

Respecte les consignes présentes dans notre document de
répartition du travail ainsi que les contraintes suivantes :

- Travaille uniquement dans public/assets/css/compte.css.
- Ne modifie pas charte.css, layout.php, compte.php ou compte.js.
- Réutilise les variables CSS et les composants existants.
- Respecte les conventions de nommage du projet.
- Utilise uniquement du CSS natif.
- Privilégie Flexbox, Grid et les media queries lorsque cela
  est pertinent.
- Respecte les règles d'accessibilité, notamment les contrastes,
  la visibilité du focus et la navigation au clavier.
- Ne différencie pas les statuts uniquement par leur couleur.
- Conserve le fonctionnement de l'attribut hidden et des
  fenêtres dialog déjà mises en place.
- Limite les sélecteurs CSS à la partie compte pour éviter
  de modifier les autres pages du site.
- Évite les répétitions de code et les propriétés inutiles.
- Ne réalise aucun commit ni push.

Comme précédemment, appuie-toi sur les méthodes de développement
étudiées en BUT MMI et sur les supports de cours fournis.

Privilégie un code simple, organisé et facile à maintenir,
avec quelques commentaires en français pour identifier les
différentes parties de la feuille de style.

Une fois la mise en forme terminée, compare le résultat obtenu
avec la maquette Figma et indique-moi les éventuelles différences
ainsi que les choix graphiques que tu as dû faire.

Explique-moi les nouvelles propriétés CSS utilisées, leur
utilité et leur correspondance avec les exercices réalisés
en cours, sans inventer de références.

Pour finir, vérifie le responsive, l'accessibilité et le bon
fonctionnement des interactions existantes. Précise les tests
que tu as réellement effectués et ceux que je dois encore
réaliser moi-même.

### Résultat obtenu

ChatGPT a repris les styles de la charte pour les champs, les boutons et les fenêtres. La fenêtre s'élargit quand l'espace personnel est visible. Sur petit écran, le statut passe sous le texte et les boutons s'empilent. Si le formulaire est trop haut, on peut le faire défiler.

### Ce qu'on a modifié

j'ai gardé les deux formulaires existants et la règle du document de Happy pour le mot de passe (8 caractères minimum dont un chiffre). La croix est dessinée en CSS et le bouton garde son nom « Fermer ». Chaque statut reste écrit en toutes lettres. j'ai conservé la déconnexion et limité la mise en forme aux éléments déjà présents dans le HTML.

Sur la démo, les fenêtres ont été vérifiées à 1280, 768 et 320 px de large. Les essais ont porté sur la saisie de mots de passe différents, l'inscription fictive, la déconnexion et le retour du focus après Échap. Les tailles mobiles ont été simulées dans le navigateur.
