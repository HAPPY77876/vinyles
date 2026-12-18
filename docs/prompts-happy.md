# Prompts IA – Happy Dagba (base de données, back-end, API, back-office)

IA utilisée : Claude (Anthropic). Chaque prompt donne le **contexte**, le **rôle**, la **tâche**, le **format attendu** et les **contraintes**.

**Méthode :** j'ai testé le code au fur et à mesure : l'IA me donnait le code par étapes, je copiais les bouts de code dans le projet, puis je testais chaque partie sur ma machine (navigateur, console, terminal) avant de commiter (voir le cahier de recette). Je relis aussi les Pull Requests de l'équipe.

**Contexte commun à tous mes prompts :** « SAE 301 BUT MMI, groupe de 5, site Vinyland (magasin de vinyles virtuel). PHP 8.2 orienté objet sans framework (MVC fait main), MariaDB (XAMPP), API JSON sous /api, JavaScript natif en modules, pas de framework CSS/JS. Le cahier des charges (spectre fonctionnel et technique) et le diagramme de classes sont joints. Je suis débutante en back-end : explique pas à pas, en français, et attends mon retour avant l'étape suivante. »

---

## 16/12/2026 – Base de données (schema.sql et seed.sql)

**Prompt :** « Rôle : tu es un développeur back-end et tu m'accompagnes. Tâche : écrire le script de création des 12 tables à partir de notre MCD/MLD, puis les données du catalogue (4 portes, 4 humeurs, 20 artistes, 40 albums et leurs pistes) à partir du document "Catalogue musical". Format : un fichier sql/schema.sql et un fichier sql/seed.sql, commentés. Contraintes : MariaDB, utf8mb4, clés étrangères avec les bonnes règles de suppression (RG16 : on ne supprime pas une porte qui a des artistes), aucune fausse donnée, pas de mot de passe en clair, ordre des portes comme sur la maquette. Avance porte par porte. »

**Résultat :** les 12 tables et les données réelles du catalogue (pochettes et identifiants Spotify repris du document, biographies et histoires écrites par l'équipe).

**Ce que j'ai vérifié / changé :** import sur ma base locale sans erreur, vérification des 40 disques et des portes voisines ; j'ai refusé les données inventées (avis, notes) : la base ne contient que le vrai catalogue.

## 17/12/2026 – Noyau du back-end (feature/core)

**Prompt :** « Rôle : tu es un développeur PHP. Tâche : la structure du code back-end d'après le spectre technique (6.2 et 6.6) : chargement automatique des classes, connexion à la base en singleton, routeur de l'API, session sécurisée, jeton CSRF, inscription/connexion. Format : un fichier par classe dans src/Core, avec un commentaire qui explique le rôle de la classe, et un test à lancer pour chaque étape. Contraintes : requêtes préparées PDO, mots de passe avec password_hash (bcrypt), blocage 15 min après 5 échecs, cookie HttpOnly et SameSite=Lax, déconnexion après 2 h, les identifiants de la base seulement dans config/config.php (non versionné). »

**Résultat :** Autoloader, Database (singleton, niveau 4 du syllabus), Router, ErreurApi, Session, Csrf, Auth, UtilisateurRepository, api.js côté navigateur, et le script sql/creer-admin.php.

**Ce que j'ai vérifié / changé :** test de connexion (40 disques, singleton), routes /api, test CSRF dans la console (403 sans jeton, accepté avec), parcours inscription → connexion → déconnexion → mauvais mot de passe (401). J'ai demandé que le compte admin soit créé par un script dans le terminal plutôt que dans seed.sql, parce que le dépôt est public.

## 17/12/2026 – Les 12 classes du diagramme UML (feature/models)

**Prompt :** « Rôle : tu es un développeur PHP orienté objet. Tâche : implémenter toutes les classes du diagramme de classes (attributs privés, getters, méthodes métier) avec les règles de gestion RG09 à RG17. Format : un fichier par classe dans src/Model, et un script tests/test-modeles.php qui vérifie chaque règle. Contraintes : une règle non respectée lève une exception, les classes ne touchent pas à la base (ce sont les Repository qui le font). »

**Résultat :** Porte, Artiste, Album, Piste, Humeur, Note, Bac, Utilisateur, Contribution, Visite, Evenement et l'énumération TypeEvenement.

**Ce que j'ai vérifié / changé :** 25 tests sur 25 réussis sur ma base. J'ai choisi d'écrire toutes les classes tout de suite (niveau 3 du syllabus).

## 17/12/2026 – L'API (feature/api, en 4 lots)

**Prompt :** « Rôle : tu es un développeur qui conçoit des APIs. Tâche : toutes les routes de la partie 6.5 du spectre technique, lot par lot : 1) catalogue (portes, bacs, fiche disque), 2) découverte (vitrine, surprise, recherche, recommandation), 3) visite et caisse, 4) membres (Mon bac, notes, likes, avis, compte). Format : des classes Api et Repository commentées, une fonction par route dans api.js, et pour chaque lot les adresses ou le code console à tester. Contraintes : les Repository renvoient les objets des classes métier, réponses JSON avec un message clair (401, 403, 404, 422), toutes les règles vérifiées côté serveur, visites anonymes (CF5), aucune fausse note pour remplir la vitrine. »

**Résultat :** 40 routes environ, dans CatalogueApi, DecouverteApi, VisiteApi, MembreApi, AdminApi et CatalogueAdminApi.

**Ce que j'ai vérifié / changé :** chaque lot testé avant le commit (navigateur et console) : tri des bacs par humeur et 3 disques conseillés en visite rapide (RG04, RG05), surprise jamais dans la porte quittée (RG08), visite complète jusqu'au récap, compte de test créé puis supprimé avec toutes ses données (CF5), suppression d'une porte refusée (RG16). Un oubli de fichier a été repéré grâce aux erreurs de VS Code.

## 17/12/2026 – Option Spotify (B08)

**Prompt :** « Rôle : tu es un développeur back-end. Tâche : connexion du visiteur à son compte Spotify et ajout d'un titre à une playlist "Vinyland". Format : une classe SpotifyClient, deux pages de connexion et les routes /api/spotify. Contraintes : le secret reste sur le serveur, rien n'est enregistré en base, le visiteur peut refuser sans rien perdre, et vérifie les règles actuelles de Spotify avant d'écrire le code. »

**Résultat :** le code, avec les nouvelles règles de Spotify en 2026 : l'application Spotify doit appartenir à un compte Premium, et seuls 5 comptes Spotify ajoutés à la main peuvent utiliser l'option playlist (les comptes Vinyland, eux, ne sont pas limités) ; en local, Spotify refuse « localhost » et impose 127.0.0.1.

**Ce que j'ai vérifié / changé :** sans clés, l'option est simplement indisponible et le site marche ; la connexion réelle sera testée avec le compte Premium d'Annah.

## 17/12/2026 – Back-office (feature/admin)

**Prompt :** « Rôle : tu es un développeur front-end et back-end. Tâche : le back-office A1 à A5 (connexion, tableau de bord, catalogue, modération, visites), puis le refaire au design des maquettes 10, 11, 12, 22 et 23. Format : un gabarit admin, une page par écran, un seul admin.js, testés dans un navigateur avant de me les donner. Contraintes : accès vérifié par le serveur sur chaque page (RG17), textes affichés sans innerHTML, utilisable au clavier, responsive, et explique ce qui n'est pas repris de la maquette et pourquoi. »

**Résultat :** /admin, /admin/portes, /admin/artistes, /admin/albums, /admin/album, /admin/moderation, /admin/visites.

**Ce que j'ai vérifié / changé :** test de chaque page sur ma base ; mes captures ont permis de corriger 3 défauts (champ « Source » qui exigeait une adresse web, icône d'erreur vide, coche restée seule). Non repris : les points cliquables du 360° (abandonné) et la page Utilisateurs (hors cahier).

## 17/12/2026 – Relecture des Pull Request de l'équipe au fur et à mesure

**Prompt :** « Rôle : relecteur de code. Tâche : relire les Pull Request ouvertes (fichiers, conflits avec dev, branchement sur l'API, accessibilité, sécurité). Format : un tableau Pull Request / auteur / verdict, puis pour chaque Pull Request soit "à fusionner", soit le commentaire prêt à coller. Contraintes : bienveillant, précis, avec le code exact à utiliser. »

**Résultat :** une vingtaine de Pull Request relues et fusionnées, avec des commentaires précis (portes lues dans la base, jeton de visite, données d'exemple à retirer).

**Ce que j'ai vérifié / changé :** j'ai relu chaque commentaire avant de l'envoyer, et j'ai décidé moi-même de l'ordre des fusions et de la répartition du travail.