# Prompts IA utilisés – Joris Maurin

Outil : Claude (assistant IA d'Anthropic), avec accès à mon dossier `vinyles` sur mon PC et à Blender pour les rendus 3D.

**Ce que l'IA a fait :** elle a écrit les fichiers de mes branches (charte, décors, hall, mentions légales, pièce), calculé les rendus 3D sous Blender et découpé chaque fichier en plusieurs commits à mon nom. Ces commits ont été préparés par l'IA, pas codés à la main étape par étape.

**Ce que j'ai fait :** donner les consignes de Happy et les documents du projet, choisir le rendu (je trouvais le décor CSS trop plat et j'ai proposé la 3D à Happy), fournir le vrai logo de la DA (non généré par IA), vérifier chaque page dans le navigateur et chaque PR sur GitHub, faire les push et ouvrir les PR.

**Sur la forme des prompts :** mes vrais prompts étaient courts (je donnais surtout le contexte en joignant les documents du projet). Pour chaque tâche, je les recopie tels quels, puis je donne la version complète, réécrite après coup avec les 5 éléments demandés par le cahier des charges (contexte, rôle, tâche, format, contraintes). C'est ce prompt complet que j'utiliserai désormais.

---

### 13/12/2026 – Lecture du brief et répartition du travail

**Prompt réel :** « Je te passe la partie que mon chef de projet m'a donné je veux que tu regardes tout et que tu m'expliques si j'ai des trucs à faire et les trucs que tu peux faire toi je veux que tu les fasses » (avec le brief de mes 4 branches, le catalogue, la DA, les parcours, les choix techniques, le cahier des charges et le diagramme de classes).

**Version complète :**
« **Contexte :** je suis étudiant en BUT MMI et je travaille sur la SAE 301 Vinyland, un magasin de vinyles virtuel en PHP 8 orienté objet, MVC maison, MariaDB et API JSON en AJAX, sans framework. Mon chef de projet (Happy) m'a confié 4 branches : feature/charte (charte.css, pour le 14/12 à 17 h), feature/decors (logo et décors SVG, pour le 14/12), feature/hall (hall.php et hall.css, pour le 16/12) et feature/mentions-legales (mentions-legales.php, pour le 17/12). Je te joins son brief, le catalogue, le document de DA, les parcours utilisateurs, les choix techniques, le cahier des charges et le diagramme de classes.
**Rôle :** tu es un chef de projet web qui aide un étudiant à organiser son travail.
**Tâche :** lis tous les documents, liste ce que je dois livrer pour chaque branche (fichiers, exigences F/RG/C, dates), signale ce qui manque ou ce qui est flou, et propose un ordre de travail.
**Format :** un tableau par branche (fichier, exigences, date, points à demander à Happy), puis une liste des priorités.
**Contraintes :** ne propose que mes fichiers ; ne touche ni à src/, sql/, config/, templates/admin/, layout.php ni api.js ; ne travaille jamais sur dev ou main ; tout le texte en français. »

**Résultat :** la liste de mes 4 tâches avec les dates, les questions à poser à Happy, et une première version de chaque fichier.

---

### 14/12/2026 – Charte CSS (feature/charte, PR #38)

**Prompt réel :** « Est-ce que tu peux faire tout ça toi-même ? » puis « Vérifie que tout est bon ».

**Version complète :**
« **Contexte :** SAE 301 Vinyland. La DA définit la palette du magasin (crème #FCF1DE, brun #3A2317, orange #F18C25, terre cuite #A5432F, vert sapin #315D50, cuivre #804822), une couleur par porte (Pop, Rock, Électro, Rap, Surprise), les polices Chunk Five (titres) et Hammersmith One (texte). Le layout de Happy utilise les classes .barre-haut, .logo, .recherche, .barre-actions, .pied-discret, .visuellement-cache et dialog. Les autres membres vont utiliser la charte pour leurs pages.
**Rôle :** tu es intégrateur web spécialisé en design system et en accessibilité.
**Tâche :** écrire public/assets/css/charte.css (C1, C2, C3) : les variables (--couleur-fond/texte/accent, --porte-pop… --porte-surprise, --police-titre/texte, --taille-s à xl, --espace-s à l, --arrondi), un thème sombre, les styles de base, les classes du layout et les composants .btn, .btn-secondaire, .carte-album, champs de formulaire, .message-erreur, .badge, .panneau, .bulle-vendeur. Puis vérifier le résultat sur une page de test.
**Format :** un seul fichier CSS commenté, découpé en sections numérotées ; une page de test HTML à part (non commitée) ; une liste des contrastes calculés.
**Contraintes :** contraste d'au moins 4,5:1 pour tout texte (le vérifier par le calcul), :focus-visible bien visible, .sr-only, prefers-reduced-motion respecté, cible de 44 px minimum, CSS valide au W3C, pas de framework, ne modifier que charte.css. »

**Résultat :** `charte.css` en 10 commits (polices, variables, thème sombre, base, barre du haut, boutons, carte album, formulaires, badges et panneaux, couleurs des pièces).

**Ce que j'ai vérifié :** la PR #38 (base dev, un seul fichier modifié) et le rendu des pages dans le navigateur. Les contrastes et le score Lighthouse (accessibilité 100) ont été mesurés par l'IA.

---

### 15/12/2026 – Décors SVG et logo (feature/decors, PR #43, #54 et #76)

**Prompt réel :** « Je veux que tu fasses comme prévu et que tu me dises quoi faire. »

**Version complète :**
« **Contexte :** SAE 301 Vinyland. Chaque porte (Pop, Rock, Électro, Rap) mène à une pièce avec son propre décor. Le brief de Happy demande des SVG dans public/assets/img/decors/ : un modèle de pièce recolorable, plus un décor par genre, et un logo avec un <title>. La charte définit déjà des variables de couleur par porte.
**Rôle :** tu es illustrateur et intégrateur SVG.
**Tâche :** dessiner piece.svg (mur, sol, bois, lumière) recolorable avec des variables CSS (--decor-*), puis decor-pop.svg, decor-rock.svg, decor-electro.svg et decor-rap.svg avec les objets propres à chaque salle, et logo.svg ; supprimer le fichier provisoire A-LIRE.md ; me dire ensuite comment pousser et ouvrir la PR.
**Format :** des fichiers SVG avec viewBox 0 0 1600 900, classes et identifiants préfixés pour éviter les conflits quand ils sont insérés dans la page ; un commit par fichier.
**Contraintes :** moins de 30 Ko par SVG et moins de 200 Ko au total, SVG bien formé (vérifié avec xmllint), décors décoratifs (aria-hidden), couleurs de secours quand le SVG est utilisé dans un <img>, ne toucher qu'au dossier img/. »

**Résultat :** le logo SVG et les 5 décors SVG. Le logo SVG a ensuite été remplacé par le logo officiel de la DA, que j'ai fourni (non généré par IA), recadré pour la barre du haut, puis supprimé (PR #76).

**Ce que j'ai vérifié :** les PR #43, #54 et #76 sur GitHub, le logo dans la barre du haut.

---

### 16/12/2026 – Hall en HTML/CSS (feature/hall, PR #53)

**Prompt réel :** « Ok on fait la suite », puis, après avoir vu le résultat : « pourquoi c'est dégueulasse et ça ressemble pas à ce que tu m'avais fait avec un style 3D ».

**Version complète :**
« **Contexte :** SAE 301 Vinyland. Après le comptoir, le visiteur arrive dans le hall et choisit une porte (F03, F04, RG05, RG08). Une porte lui est conseillée selon son humeur, sans bloquer les autres, et une porte Surprise l'envoie vers un disque au hasard. La charte et les décors sont déjà fusionnés dans dev.
**Rôle :** tu es développeur front-end attentif à l'accessibilité et aux performances.
**Tâche :** écrire templates/hall.php et public/assets/css/hall.css : un <ul id="portes"> avec un <li class="porte" data-porte="…"> par salle, chaque porte étant un lien vers /piece?porte=<slug>, la classe .porte--conseillee avec un badge, et <a id="porte-surprise">. Les portes s'ouvrent avec transform: rotateY au survol et au focus clavier.
**Format :** les deux fichiers complets et commentés, découpés en commits (structure, décor, grille, portes, porte conseillée, Surprise, mouvements réduits).
**Contraintes :** 2 colonnes sur mobile avec la Surprise sur toute la largeur, portes côte à côte sur ordinateur ; prefers-reduced-motion respecté (pas de rotation) ; noms des portes lisibles (contraste ≥ 4,5:1) ; Lighthouse ≥ 90 ; HTML valide ; pas de nouveau fichier en dehors des miens. »

**Résultat :** `hall.php` et `hall.css` en 7 commits.

**Ce que j'ai modifié / décidé :** le rendu ne me plaisait pas, trop plat par rapport au prototype 3D ; j'ai demandé à Happy de passer à des décors 3D.

---

### 17/12/2026 – Décors 3D Blender (hall et 4 salles, PR #53 et #60)

**Prompt réel :** les conditions de Happy, transmises telles quelles : « go pour les images WebP rendues avec Blender, avec les portes en HTML/CSS par-dessus. 1. Moins de 200 Ko par image, en deux tailles (1920 px et ~960 px pour le mobile, avec srcset). 2. Une seule vue fixe par salle. 3. L'image est décorative (alt=""), les noms des portes restent en HTML et bien lisibles. 4. Priorité : le hall et les 4 salles. » avec « est-ce que c'est faisable, si oui on fait ».

**Version complète :**
« **Contexte :** SAE 301 Vinyland. Le hall en CSS est trop plat. Happy valide des décors rendus avec Blender, à partir des scènes 3D du prototype (hall, Pop, Rock, Électro, Rap), avec les portes et les bacs en HTML par-dessus. Les bacs viennent de la base de données.
**Rôle :** tu es artiste 3D et intégrateur web.
**Tâche :** pour chaque lieu, rendre une vue fixe en perspective face au mur du fond (pas de 360°), en cachant dans le hall les portes 3D et dans les salles les bacs 3D, qui portent des noms d'artistes écrits en dur. Exporter en WebP, puis afficher le décor du hall derrière les portes avec srcset.
**Format :** hall-1920.webp, hall-960.webp et salle-<genre>-1920.webp / -960.webp dans public/assets/img/decors/ ; les modifications de hall.php et hall.css ; un commit par image ou par étape.
**Contraintes :** moins de 200 Ko par image ; alt="" ; noms des portes en HTML et lisibles sur l'image ; image fixe sur mobile plutôt qu'étirée ; Lighthouse ≥ 90 ; rendu terminé avant 18 h. »

**Résultat :** 5 rendus en WebP 1920 et 960 px (de 32 à 138 Ko), le décor du hall placé derrière les portes.

**Ce que j'ai vérifié :** les captures avant/après, envoyées à Happy pour validation ; les PR #53 et #60.

---

### 17/12/2026 – Hall branché sur l'API (PR #53)

**Prompt réel :** le message de Happy sur l'API (« La porte Surprise : const { album } = await api.surprise(); location.href = album.lien; »), transmis tel quel.

**Version complète :**
« **Contexte :** SAE 301 Vinyland. L'API de Happy est prête (public/assets/js/api.js). Le comptoir d'Annah enregistre les réglages du visiteur dans localStorage, sous la clé vinyles_reglages ({ mode, humeur, temps }). Dans le hall, la porte conseillée est encore un exemple écrit en dur.
**Rôle :** tu es développeur JavaScript front-end.
**Tâche :** dans hall.php, ajouter un petit script (module) qui lit l'humeur, appelle api.portes(humeur) pour mettre .porte--conseillee sur la bonne porte et adapter la bulle du vendeur, et branche la porte Surprise sur api.surprise() puis location.href = album.lien.
**Format :** le script en bas de hall.php, commenté, sans nouveau fichier.
**Contraintes :** ne pas toucher à index.php, layout.php ni api.js ; textContent et pas innerHTML ; le hall reste utilisable sans JavaScript et sans humeur ; la Surprise marche au clavier ; message d'erreur dans la bulle (aria-live) si l'API ne répond pas. »

**Résultat :** la porte conseillée suit l'humeur (testé : « Bosser » → Rap, « Nostalgie » → Rock), la Surprise ouvre /musique?album=…

**Ce que j'ai vérifié :** la PR #53 avant la fusion par Happy.

---

### 17/12/2026 – Mentions légales (feature/mentions-legales, PR #58)

**Prompt réel :** « on va faire la suite de ce qui est prévu dans le planning ».

**Version complète :**
« **Contexte :** SAE 301 Vinyland, site étudiant sans vente, hébergé chez alwaysdata. Éditeurs : Happy Dagba, Annah Chantemesse, Joris Maurin, Kenan Zeybek, Matéo Sabadel ; responsable de la publication : Happy Dagba. Les polices sont sous licence OFL, les pochettes viennent de Spotify.
**Rôle :** tu es développeur web qui connaît les obligations légales d'un site français (LCEN).
**Tâche :** écrire templates/mentions-legales.php (C8) : éditeur, responsable de la publication, hébergeur (informations copiées de la page d'alwaysdata), contact, propriété intellectuelle et crédits, absence de vente, lien vers /rgpd.
**Format :** le fichier PHP complet, une section <section> par rubrique, un commit par rubrique.
**Contraintes :** aucun nouveau fichier CSS (seulement les classes de charte.css) ; HTML valide ; crédits exacts, y compris l'usage de l'IA pour les décors 3D et une partie du code ; pas d'adresse personnelle inutile. »

**Résultat :** `mentions-legales.php` en 5 commits. Happy a ensuite remplacé l'adresse de contact par l'adresse du projet (PR #74).

**Ce que j'ai vérifié :** la PR #58 et l'adresse de contact.

---

### 17-18/12/2026 – Pièce (feature/piece, avec Annah, PR #75)

**Prompt réel :** le plan de Happy pour la carte #34 (structure de piece.php, classes à styler, bloc « Avant de partir… » avec api.recommandation), transmis tel quel.

**Version complète :**
« **Contexte :** SAE 301 Vinyland. La page pièce (/piece?porte=rock) affiche les 5 bacs d'une porte. Annah écrit bacs.js, qui remplit #bacs avec api.bacs(slug, humeur, temps) ; moi, je fais piece.php et piece.css. Le décor de chaque salle est un rendu 3D en WebP (960 et 1920 px). En sortant, le vendeur conseille une porte proche ou un disque lié à Mon bac (F11).
**Rôle :** tu es développeur front-end.
**Tâche :** écrire piece.php (porte lue dans la base avec PorteRepository, 404 si elle n'existe pas ou n'est pas publiée, décor en srcset, <h1>, #piece-message, #bacs, bloc « Avant de partir… » avec une bulle du vendeur remplie par api.recommandation, lien « Pousser la porte … » ou vers le disque, lien « Retour au hall ») et piece.css (.piece, .piece__fond, .bacs, .bac, .bac__artiste).
**Format :** les deux fichiers complets et commentés ; d'abord la structure vide, poussée tout de suite pour qu'Annah puisse tester, puis le CSS, puis le conseil du vendeur.
**Contraintes :** ne pas toucher à bacs.js, src/, layout.php ni api.js ; image décorative (alt="") ; textContent et pas innerHTML ; la page marche sans JavaScript (lien Retour au hall) ; accessible au clavier ; les cartes .carte-album déjà stylées dans charte.css ; Lighthouse ≥ 90. »

**Résultat :** `piece.php` et `piece.css`, testés avec le bacs.js d'Annah et la base de l'équipe (5 bacs affichés, depuis Pop le vendeur conseille Électro ; Lighthouse accessibilité 100).

**Ce que j'ai vérifié :** la PR #75 sur GitHub (seuls piece.php et piece.css modifiés) et la réponse d'Annah sur le format des liens.

---

### 18/12/2026 – Hall : portes lues dans la base et lien vers la caisse (feature/hall)

**Prompt réel :** les deux demandes de Happy, transmises telles quelles : « remplacer le tableau par les portes publiées de la base : $portes = (new App\Repository\PorteRepository())->publiees(); … Tes petites accroches ne sont pas dans la base : garde-les dans un petit tableau rangé par slug, et n'affiche rien pour une porte qui n'en a pas » et « Tu peux ajouter un lien « Passer à la caisse » (vers /caisse) dans le hall ? ».

**Version complète :**
« **Contexte :** SAE 301 Vinyland. Dans hall.php, les portes sont écrites à la main dans un tableau $portes : une porte ajoutée ou dépubliée dans l'administration ne change rien dans le hall, alors que le syllabus demande de gérer les lieux depuis l'admin. PorteRepository::publiees() renvoie les portes publiées (objets Porte, triées par ordre). On ne peut aller à la caisse que depuis Mon bac.
**Rôle :** tu es développeur PHP et front-end.
**Tâche :** remplacer le tableau par les portes publiées de la base (getNom, getSlug, getCouleur) ; garder les accroches dans un tableau rangé par slug et ne rien afficher pour une porte sans accroche ; donner à chaque porte sa couleur de la base ; afficher toutes les portes sur une ligne quel que soit leur nombre ; ajouter un lien « Passer à la caisse » vers /caisse.
**Format :** hall.php et hall.css modifiés, commentés, en commits séparés.
**Contraintes :** ne pas toucher à src/ ni à layout.php ; textes échappés avec htmlspecialchars ; garder le script de la porte conseillée et de la Surprise ; tester en dépubliant une porte et en en ajoutant une nouvelle dans la base. »

**Résultat :** le hall affiche les portes publiées de la base. Testé : en dépubliant Rap et en ajoutant une porte Jazz, le hall montre Pop, Rock, Électro et Jazz (sans accroche), sans modifier le code. Le lien « Passer à la caisse » est sous les portes.

**Ce que j'ai vérifié :** la PR sur GitHub et le hall dans le navigateur.
