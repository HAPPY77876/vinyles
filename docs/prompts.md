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
