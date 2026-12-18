# Cahier de recette – Vinyland

Ce cahier vérifie tout le site : le parcours du visiteur, les fonctionnalités (F), les règles de gestion (RG), le back-office (A), la sécurité et les contraintes (C, CF) du cahier des charges.

Pour chaque test : ce qu'on fait, le résultat attendu, le résultat obtenu (`✅ OK` ou `❌ KO` + ce qui ne va pas) et la capture, rangée dans `docs/recette/` (ex. `T05.png`). (en cours de test ☐ OK ☐ KO)

---

## Préparation

1. **Dernière version :** `git switch dev` puis `git pull --no-edit origin dev`.
2. **Base propre :** XAMPP → Apache et MySQL démarrés → http://localhost/phpmyadmin → base `vinyles` → **Importer** `sql/schema.sql`, puis `sql/seed.sql`. Recréer l'admin : `/c/xampp/php/php.exe sql/creer-admin.php`.
3. **Lancer le site :** `/c/xampp/php/php.exe -S 127.0.0.1:8000 -t public public/index.php`, puis ouvrir **http://127.0.0.1:8000** (pas « localhost » : Spotify le refuse).
4. **Outils :** F12 → **Console** (tests en code) ou **Réseau**. Chaque bloc de code commence par `const api = await import('/assets/js/api.js');`. Pour être un **nouveau visiteur**, ouvrir une fenêtre **InPrivate** (Ctrl + Maj + N).

---

## 0. Tests automatiques des classes

### T00 – Les 12 classes et leurs règles (niveaux 3 et 4 du syllabus)
**Faire :** `/c/xampp/php/php.exe tests/test-modeles.php`
**Attendu :** `25 réussis, 0 échoué`.
**Obtenu :** ✅ OK  **Capture :** `T00.png`

---

## 1. Parcours du visiteur sans compte

### T01 – Devanture (F01)
**Faire :** ouvrir http://127.0.0.1:8000.
**Attendu :** le décor, l'enseigne, « Bienvenue chez Vinyland », **Entrer** ; en haut la recherche, Mon bac, Spotify, Se connecter ; en bas Mentions légales et Données personnelles. Seule erreur console acceptée : 401 sur `/api/bac` (pas de compte).
**Obtenu :** ✅ OK  **Capture :** `T01.png`

### T02 – Vitrine (F02, RG19)
**Attendu :** sur une base neuve, « La vitrine se remplit avec vos notes. Entrez découvrir les bacs ! » et aucun faux disque. Un disque n'y entre qu'à partir de 3 notes.
**Obtenu :** ✅ OK  **Capture :** `T02.png`

### T03 – Comptoir : réponses obligatoires (F02)
**Faire :** en **InPrivate** (sinon le site se souvient des réponses précédentes, voir T05) : **Entrer** → **C'est parti** sans rien choisir.
**Attendu :** « Réponds à la question « 1. Tu viens pour… » avant de continuer. »
**Obtenu :** ❌ KO au 1er essai, fait dans une fenêtre normale : les réponses de la visite précédente étaient déjà cochées (c'est le comportement de T05). À refaire en InPrivate : ☐ OK  **Capture :** `T03.png`

### T04 – Comptoir : départ de la visite (F02, RG18)
**Faire :** Curieux, Faire la fête, Visite rapide → **C'est parti**.
**Attendu :** les choix se voient (orange + coche ✓) ; arrivée au hall ; `sessionStorage.getItem('vinyles_visite')` renvoie un jeton.
**Obtenu :** ✅ OK  **Capture :** `T04.png`

### T05 – Le site se souvient des réglages
**Attendu :** en revenant au comptoir, les 3 réponses sont déjà cochées ; « Je connais la maison » mène directement au hall.
**Obtenu :** ✅ OK  **Capture :** `T05.png`

### T06 – Bouton « Modifier » de la barre du haut
**Faire :** **Modifier** → Se poser → Enregistrer ; rouvrir, puis Échap. Remettre ensuite Faire la fête.
**Attendu :** le résumé « Curieux · Faire la fête · Rapide », la fenêtre avec les choix cochés ; après Enregistrer, « Curieux · Se poser · Rapide » et le hall conseille **Électro** ; Échap ferme.
**Obtenu :** ✅ OK  **Capture :** `T06.png`

### T07 – Hall et porte conseillée (F03, RG07)
**Attendu :** « Pour ton humeur, je te conseille la porte Pop. », ★ Conseillée sur Pop, 4 portes + Surprise, bouton **Passer à la caisse**.
**Obtenu :** ✅ OK  **Capture :** `T07.jpeg`

### T08 – Porte Surprise (F12, RG08)
**Attendu :** 3 clics → 3 fiches tirées au hasard, pas toujours la même.
**Obtenu :** ✅ OK  **Captures :** `T08.1.png`, `T08.2.png`, `T08.3.png`

### T09 – Pièce et « Avant de partir… » (F04, F11, RG04, RG05, RG09)
**Faire :** hall → **Pop** → descendre en bas.
**Attendu :** 5 bacs (Michael Jackson, Dua Lipa, ABBA, Angèle, The Weeknd), **3 badges Conseillé** (visite rapide). En bas, le vendeur conseille la porte **Électro** ou, si le bac contient déjà un disque, un album en citant ce disque (« Tu as mis « … » dans ton bac… »), avec **Retour au hall**.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T09.png`

### T10 – Fiche disque et lecteur (F06, RG06, C3, CF5)
**Faire :** ouvrir **Billie Jean**. F12 → Réseau → filtre `spotify` → recharger, puis cliquer **▶ Écouter sur Spotify**. Ensuite, Modifier → **Écoute** → rouvrir la fiche, puis revenir en Curieux.
**Attendu :** titre, artiste, année, porte, étoiles, J'aime, + Mon bac, durée ; en Curieux la biographie et « L'histoire de l'album », en Écoute plus d'histoire. **Aucune requête vers spotify.com avant le clic**, puis le lecteur s'affiche sans se lancer tout seul.
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T10a.png` (Réseau avant le clic), `T10b.png` (lecteur)

### T11 – Sans compte : noter, aimer et donner son avis (RG01, RG12)
**Faire :** cliquer une étoile, puis J'aime. Puis **Laisser un avis** → écrire `Court` → puis `Un avis de test assez long.` → **Avis** → Envoyer.
**Attendu :** la fenêtre « Connexion nécessaire » ; pour l'avis : `5 / 500` et Envoyer grisé, puis actif ; l'envoi affiche « Connecte-toi pour laisser un avis » et le texte reste là.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T11.png`

### T12 – Bac sans compte (F07, RG10)
**Faire :** **+ Mon bac** sur Billie Jean et sur One More Time (`/musique?album=21`) → **Mon bac** → **Retirer** One More Time.
**Attendu :** « Disque ajouté à ton bac. », le compteur (1) puis (2) ; Mon bac montre les 2 disques et invite à créer un compte ; après le retrait, « 1 titre mis de côté » et le compteur (1).
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T12.png`

### T13 – Recherche, à la souris et au clavier (F14)
**Faire :** taper `d`, puis `da`, puis `zzzz`. Retaper `da` → flèche bas → Entrée.
**Attendu :** rien avec 1 lettre ; avec `da` : Daft Punk (Artistes) et Amour, haine et danger (Titres) ; « Aucun résultat pour « zzzz » » ; Entrée ouvre la pièce Électro sur le bac de Daft Punk ; Échap ferme la liste.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T13.png`

### T14 – Caisse (F08, RG18, C2)
**Faire :** **Passer à la caisse** (hall) ou **Terminer la visite** (Mon bac). Puis F12 → Ctrl + Maj + P → `reduced` → « Emulate prefers-reduced-motion: reduce » → recharger.
**Attendu :** le ticket avec les pièces visitées, les écoutes, le genre du jour, l'humeur, le bac et le conseil du vendeur, animé en moins de 2 s ; sans animation en mode « reduce » ; **Revenir au hall** et **Quitter le magasin** marchent.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T14.png`

### T15 – Pages légales et pages introuvables (C5)
**Faire :** Mentions légales, Données personnelles, puis `/nimporte`, `/musique?album=999`, `/piece?porte=jazz`.
**Attendu :** les mentions (projet SAE 301, IUT, e-mail du projet) et la page RGPD avec son sommaire ; pour les mauvaises adresses, un message clair avec **Retour au hall**, jamais de page blanche ni d'erreur PHP.
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T15a.png`, `T15b.png`

---

## 2. Règles et sécurité vérifiées sur le serveur (console)

### T16 – Règles de gestion (F03, RG04, RG05, RG06, RG08, RG09, RG19)
Sur http://127.0.0.1:8000/hall, coller dans la console :
```js
const api = await import('/assets/js/api.js');
console.log('F03 porte conseillée (Se poser) :', (await api.portes(1)).porte_conseillee_id);
console.log('RG04 premier disque de chaque bac :', (await api.bacs('pop', 3, 'flanerie')).bacs.map((b) => b.albums[0].humeur.libelle));
console.log('RG05 conseillés rapide / flânerie :', (await api.bacs('pop', 3, 'rapide')).conseilles.length, (await api.bacs('pop', 3, 'flanerie')).conseilles.length);
console.log('RG06 histoire en Écoute / Curieux :', (await api.album(21, 'ecoute')).album.histoire, '/', (await api.album(21, 'curieux')).album.histoire?.slice(0, 30));
const tirages = []; for (let i = 0; i < 10; i++) tirages.push((await api.surprise('pop')).porte.nom);
console.log('RG08 Surprise depuis Pop :', tirages.join(', '));
console.log('RG09 recommandation :', (await api.recommandation('pop')).raison, '|', (await api.recommandation('pop', [21])).raison);
console.log('RG19 vitrine :', (await api.vitrine()).albums.length, 'disque(s)');
```
**Attendu :** porte conseillée `3` (Électro) ; « Faire la fête » en premier quand l'artiste en a un ; `3` puis `0` ; `undefined` puis le début de l'histoire ; **jamais Pop** dans les tirages ; d'abord la porte Électro, puis un album qui cite One More Time ; `0` disque sur une base neuve.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T16.png`

### T17 – Sécurité (C7, RG01, RG17, cahier technique 6.6)
```js
const api = await import('/assets/js/api.js');
const r = await fetch('/api/connexion', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{}' });
console.log('CSRF sans jeton :', r.status);
try { await api.noter(21, 5); } catch (e) { console.log('Noter sans compte :', e.statut, e.message); }
console.log('Admin sans compte :', (await fetch('/api/admin/stats')).status);
for (const [p, e, m] of [['ab', 'a@b.fr', 'motdepasse1'], ['recette', 'pas-un-email', 'motdepasse1'], ['recette', 'r@v.fr', 'court1']]) {
  try { await api.inscription(p, e, m); } catch (x) { console.log('Inscription refusée :', x.statut, x.message); }
}
```
**Attendu :** `403` ; `401` « Connecte-toi pour faire ça. » ; `401` ; 3 refus `422` (pseudo de 3 à 20 caractères, e-mail invalide, mot de passe d'au moins 8 caractères dont 1 chiffre). Après T18, dans phpMyAdmin, le mot de passe de `recette` commence par `$2y$` (jamais en clair).
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T17a.png` (console), `T17b.png` (phpMyAdmin)

---

## 3. Membre connecté (compte « recette »)

Rester dans la fenêtre InPrivate de la partie 1 : le bac sans compte contient Billie Jean.

### T18 – Créer un compte, le bac suit (F09, RG10)
**Faire :** **Se connecter** → **Créer un compte** → `recette`, `recette@vinyland.fr`, `motdepasse1`, confirmation `motdepasse2` puis `motdepasse1` → **Créer mon compte** → **Mon bac**.
**Attendu :** « Les deux mots de passe doivent être identiques. », puis le bouton du haut affiche **recette** ; Billie Jean est toujours dans Mon bac, désormais dans le compte.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T18.png`

### T19 – Noter, aimer, mettre en bac (F05, RG10, RG11, RG20)
**Faire :** sur Billie Jean : 4e étoile puis 5e ; J'aime deux fois. Sur One More Time : + Mon bac deux fois.
**Attendu :** « Moyenne 4,0/5 » puis « 5,0/5 » (la note est remplacée) ; le cœur ♥ puis ♡ ; « Disque ajouté à ton bac. » puis « Ce disque est déjà dans ton bac. »
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T19.png`

### T20 – Avis, souvenirs et limite de 10 par jour (F10, F13, RG12, RG14)
**Faire :** sur Billie Jean, envoyer un **avis** `Test de recette : avis à valider.` et un **souvenir** `Test de recette : souvenir à refuser.` → **Mon bac**. Puis dans la console :
```js
const api = await import('/assets/js/api.js');
for (let i = 3; i <= 11; i++) { try { await api.envoyerContribution(22, 'avis', 'Test de recette numéro ' + i + '.'); } catch (e) { console.log(i, e.statut, e.message); } }
```
**Attendu :** « Merci ! Ton avis est en attente de validation. » ; dans Mon bac, **Mes avis** avec 2 badges **En attente** ; dans la console, seul le 11e est refusé : `429` « Tu as déjà envoyé 10 avis aujourd'hui. Reviens demain ! »
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T20.png`

### T21 – Déconnexion, reconnexion, accès admin refusé (F09, RG17)
**Faire :** ouvrir `/admin` ; puis **recette** → **Se déconnecter** ; puis **Se connecter** avec `mauvais12`, puis `motdepasse1`.
**Attendu :** `/admin` affiche « Accès réservé » ; après la déconnexion, le bouton redevient « Se connecter » ; « E-mail ou mot de passe incorrect. », puis la connexion, et Mon bac retrouve ses disques.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T21.png`

---

## 4. Back-office (avec le compte admin, fenêtre normale)

### T22 – Connexion et tableau de bord (A1, A2)
**Faire :** http://127.0.0.1:8000/admin → d'abord un mauvais mot de passe, puis le bon.
**Attendu :** « E-mail ou mot de passe incorrect. », puis le tableau de bord : Visites, Likes, Albums mis en bac, **Avis en attente : 10**, portes les plus visitées, albums les plus mis en bac, notes moyennes (Billie Jean 5,0/5), dernières visites ; menu **Avis (10)**.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T22.png`

### T23 – Portes : ajout, publication dans le hall, suppression protégée (A3, RG16)
**Faire :** **Portes** → + Ajouter → Nom `Jazz`, Slug `Jazz Club` → Enregistrer ; puis Slug `jazz`. **Modifier** Jazz → cocher **Publiée** → ouvrir le hall ; décocher. Puis **Supprimer** Pop.
**Attendu :** « Le slug ne contient que des minuscules, des chiffres et des tirets (ex. hip-hop). », puis Jazz ajoutée ; Jazz **apparaît dans le hall** une fois publiée, et disparaît ensuite ; Pop refusée : « … cette porte contient encore 5 artistes… » avec **Voir ses artistes**.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T23.png`

### T24 – Artistes : bac de 1 à 5, suppression protégée (A3, RG02, RG03)
**Faire :** **Artistes** → + Ajouter → Porte Pop, `Artiste test`, Bac `6`, puis `3`, puis Porte **Jazz** Bac `1`. Puis **Supprimer** Daft Punk.
**Attendu :** bac 6 refusé ; Pop bac 3 refusé (« Cette valeur est déjà utilisée… ») ; Jazz bac 1 accepté ; Daft Punk refusé : « encore 2 albums » avec **Voir ses albums**.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T24.png`

### T25 – Albums : publier un album complet, brouillon, suppression (A3, RG15)
**Faire :** **Albums** → + Ajouter → Artiste test, `Album de recette`, 2001, Bosser ; piste `Piste de recette`, Spotify `0DiWol3AO6WpXZgp0goxAV`, pochette `https://i.scdn.co/image/ab67616d0000b273b33d46dfa2635a47eebf63b2` → **Publier** ; puis **Modifier** → **Brouillon**. Enfin, supprimer l'album, Artiste test et Jazz.
**Attendu :** **Publier grisé** tant que le panneau « Pour publier » a des ✗ ; « … est publié : il est visible dans le magasin. » ; en brouillon, il n'est plus trouvé par la recherche du site ; les 3 suppressions sont acceptées et le catalogue revient à 4 portes, 20 artistes, 40 disques.
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T25a.png` (Publier grisé), `T25b.png` (publié)

### T26 – Modération (A4, RG13, CF4)
**Faire :** menu **Avis** → **Refuser** le souvenir sans motif, puis avec le motif `Test de recette` ; **Valider** l'avis → ouvrir Billie Jean sur le site, puis Mon bac de `recette`.
**Attendu :** « Écris le motif du refus : l'auteur doit savoir pourquoi (RG13). » ; la ligne disparaît sans recharger la page ; l'avis validé apparaît sur la fiche avec le pseudo `recette` ; dans Mon bac : **Validé** et **Refusé** (avec le motif).
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T26.png`

### T27 – Visites anonymes et déconnexion (A5, CF5)
**Faire :** menu **Visites** → filtres (Aujourd'hui, Curieux, Faire la fête, Rapide) → cliquer une visite. Puis **Déconnexion** et rouvrir `/admin/albums`.
**Attendu :** les filtres réduisent la liste ; le détail montre le parcours dans l'ordre, **sans nom ni e-mail** ; après la déconnexion, retour à la page de connexion.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T27.png`

---

## 5. Qualité

### T28 – Responsive (C1)
**Faire :** F12 → Ctrl + Maj + M → **360**, **768** et **1920 px** sur devanture, hall, pièce, fiche, Mon bac, caisse et admin.
**Attendu :** aucun défilement horizontal, rien de coupé, une colonne sur téléphone.
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T28-360.png`, `T28-1920.png`

### T29 – Clavier et zoom (C2)
**Faire :** parcours complet sans souris (Tab, Entrée, Espace, flèches, Échap), puis zoom à **200 %** sur le hall et une fiche.
**Attendu :** « Aller au contenu » à la 1re tabulation, focus toujours visible, fenêtres fermées par Échap, jamais bloqué ; à 200 %, tout reste lisible.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T29.png`

### T30 – Lighthouse (C2, C4)
**Faire :** en InPrivate, F12 → **Lighthouse** sur la devanture, le hall, une pièce et une fiche.
**Attendu :** au moins **90** en performance et en accessibilité (scores dans le bilan).
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T30-<page>.png`

### T31 – HTML valide et poids des pages (CE4.01, C3)
**Faire :** Ctrl + U → copier → https://validator.w3.org/#validate_by_input (devanture, hall, pièce, fiche, Mon bac, caisse). Puis F12 → Réseau → Désactiver le cache → recharger le hall et une pièce.
**Attendu :** aucune erreur W3C (ou seulement des avertissements, à noter) ; noter le poids transféré ; pas de requête Spotify avant un clic ; aucune erreur 404 sur nos fichiers.
**Obtenu :** ☐ OK ☐ KO  **Captures :** `T31-w3c.png`, `T31-poids.png`

---

## 6. Fin de la recette

### T32 – Option Spotify (B08)
**Faire :** les clés d'Annah dans `config/config.php` (redirect `http://127.0.0.1:8000/spotify/retour`) → relancer le serveur → console `console.log(await (await import('/assets/js/api.js')).spotifyEtat());` → sur une fiche, **Spotify** → **Se connecter à Spotify** → compte autorisé par Annah → **Ajouter à ma playlist**.
**Attendu :** `disponible: true` ; la page de connexion Spotify ; puis **Spotify ✓** et le titre dans la playlist « Vinyland ».
**Obtenu :** clés et ouverture de la connexion ✅ OK le 18/12 ; connexion avec un compte autorisé : ☐ OK ☐ KO
**Captures :** `T32a.png` (disponible: true), `T32b.png` (page Spotify), `T32c.png` (playlist)

### T33 – Supprimer son compte efface ses données (CF5)
**Faire :** connecté avec `recette` → **recette** → **Supprimer mon compte** → `fauxmdp1`, puis `motdepasse1`.
**Attendu :** « Mot de passe incorrect. », puis compte supprimé et déconnexion ; dans l'admin, ses avis ont disparu et Billie Jean n'a plus sa note.
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T33.png`

### T34 – Blocage après 5 mots de passe faux (6.6, à faire en dernier)
```js
const api = await import('/assets/js/api.js');
await api.inscription('recette2', 'recette2@vinyland.fr', 'motdepasse1'); await api.deconnexion();
for (let i = 1; i <= 6; i++) { try { await api.connexion('recette2@vinyland.fr', 'mauvais' + i); } catch (e) { console.log(i, e.statut, e.message); } }
```
**Attendu :** 5 fois `401` « E-mail ou mot de passe incorrect. », puis `429` « Trop d'essais. Réessaie dans 15 minutes. » (même avec le bon mot de passe). Après 15 min : `await api.connexion('recette2@vinyland.fr', 'motdepasse1'); await api.supprimerCompte('motdepasse1');`
**Obtenu :** ☐ OK ☐ KO  **Capture :** `T34.png`

