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
