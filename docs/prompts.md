# Prompts IA utilisés

Pour chaque prompt : date, auteur, objectif, texte du prompt, résultat obtenu, ce qu'on a modifié.

## 15/12/2026, Kenan, option Spotify côté site (branche feature/spotify-front)

Objectif : la fenêtre qui propose de se connecter à Spotify et le bouton « Ajouter à ma playlist »

Outil : Claude

prompt : «Pourquoi "ajouter a spotify" est toujours visible? »

Résultat : le problème principal qu'on a eu, c'est un élément caché qui restait visible. Le bouton « Ajouter à ma playlist » avait l'attribut hidden mais s'affichait quand même, parce que la charte met display: inline-flex sur .btn-spotify, et ce display passe avant le hidden du navigateur. La solution : mettre le hidden sur un <span> autour du bouton, comme le span n'a pas de display imposé, il se cache bien. J'ai aussi vu pourquoi le code vérifie que la fenêtre existe avant de l'ouvrir (le script est chargé sur toutes les pages mais la fenêtre n'est que sur la fiche), et pourquoi le localStorage est dans un try/catch (en navigation privée il peut planter, et le refus ne doit jamais bloquer la visite).
