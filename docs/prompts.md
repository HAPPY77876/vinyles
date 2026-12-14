# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

## 14/12/2026, Kenan, page Mon bac (branche feature/mon-bac)

Objectif : faire la page Mon bac avec du faux contenu, en gardant la structure demandée (#liste-bac, .carte-album, .btn-retirer, #bac-vide).

Outil : Claude

Prompt : « Aide-moi à faire ma page Mon bac (templates/mon-bac.php et public/assets/css/mon-bac.css) à partir de ma feuille de route et de la maquette 08. Garde les id et classes imposée. »

Résultat : la première version ne ressemblait pas à la maquette, je l'ai vu en la testant. J'ai donné une capture de la maquette 08 pour qu'on reparte de là : panneau sombre à droite, liste des disques avec petites pochettes, bouton Retirer, partie Mes avis avec les statuts.

Ce que j'ai changé : j'ai vérifié que le code utilisait bien les classes de la charte de Joris (.btn, .badge, .visuellement-cache, la carte album) et les adresses du routeur de Happy, et j'ai fait corriger ce qui n'allait pas. J'ai renommé le bouton « Passer en caisse » en « Terminer la visite », parce que Vinyland n'est pas une boutique, on n'y achète rien. J'ai testé la page dans le gabarit sur mobile, sur ordi et au clavier.
