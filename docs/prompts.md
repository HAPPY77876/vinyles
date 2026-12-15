# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

## 15/12/2026, Kenan, recherche de la barre du haut (branche feature/recherche)

Objectif : que les résultats s'affichent pendant que le visiteur tape, sans recharger la page.

Outil : Claude

Prompt : Je demande à l'IA de corriger mon code et d'ajouter des éléments si besoin. Il faut écouter #recherche, attendre 2 lettres et 300 ms, appeler rechercher() de api.js et afficher les résultats groupés (genres, artistes, titres) dans #resultats-recherche.

Résultat : pour les 2 lettres, on enlève les espaces autour du texte avec trim() et on regarde sa longueur : en dessous de 2, la liste se ferme et rien n'est cherché. Pour les 300 ms, à chaque touche on annule le minuteur précédent avec clearTimeout() et on en relance un avec setTimeout(..., 300). La recherche ne part donc que si le visiteur arrête de taper pendant 300 ms, au lieu d'envoyer une requête par lettre. Quand le résultat revient, on vérifie que le texte du champ n'a pas changé entre-temps, sinon on l'ignore. Comme rechercher() est encore vide dans api.js, le script utilise de faux résultats en attendant.

Ce que j'ai changé : sur la maquette le groupe s'appelle « Albums », je l'ai renommé « Titres » parce que chaque disque est un 45 tours avec un seul titre. J'ai laissé de côté « Voir tous les résultats » car il n'y a pas de page de résultats dans le routeur.
Il manquera le logo cliquable