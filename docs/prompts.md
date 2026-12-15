# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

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
