<?php
/**
 * Gabarit commun des pages. Les variables sont fournies par index.php.
 *
 * @var string   $titre    titre de l'onglet
 * @var string   $page     nom de la page, déjà vérifié par index.php (devanture, hall, piece…)
 * @var string   $contenu  HTML de la page
 * @var string[] $scripts  scripts propres à la page, ex. ['bacs.js']
 */
$avecReglages = !in_array($page, ['devanture', 'comptoir'], true); // RG07
$scripts = $scripts ?? [];
// Feuilles chargées sur toutes les pages : la charte, la recherche et les fenêtres communes,
// puis la feuille propre à la page (en dernier, pour pouvoir surcharger).
$feuilles = array_unique(['charte', 'recherche', 'spotify', 'comptoir', 'mon-bac', 'compte', 'musique', $page]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre) ?> &ndash; Vinyland</title>
  <meta name="csrf-token" content="<?= htmlspecialchars(App\Core\Csrf::jeton()) ?>">
  <?php foreach ($feuilles as $feuille): ?>
    <?php if (is_file(__DIR__ . '/../public/assets/css/' . $feuille . '.css')): ?>
  <link rel="stylesheet" href="/assets/css/<?= htmlspecialchars($feuille) ?>.css">
    <?php endif; ?>
  <?php endforeach; ?>
  <script>
    // Mode Écoute : cache l'histoire des disques (Matéo)
    try {
      const r = JSON.parse(localStorage.getItem('vinyles_reglages') || '{}');
      if (r.mode === 'ecoute') document.documentElement.classList.add('mode-ecoute');
    } catch (e) {}
  </script>
</head>
<body class="page-<?= htmlspecialchars($page) ?>"<?= App\Core\SpotifyClient::estConnecte() ? ' data-spotify-connecte="1"' : '' ?>>
  <a class="lien-evitement" href="#contenu">Aller au contenu</a>

  <header class="barre-haut">
    <a href="/hall" class="logo">
      <img src="/assets/img/logo.webp" alt="Vinyland, retour au hall" width="332" height="176">
    </a>

    <?php if ($avecReglages): ?>
    <button id="bouton-reglages" class="pastille-reglages" type="button" aria-controls="fenetre-reglages">
      <span id="resume-reglages"></span>
      <span class="pastille-action">Modifier</span>
    </button>
    <?php endif; ?>

    <div class="recherche" role="search">
      <label for="recherche" class="visuellement-cache">Rechercher un artiste, un album</label>
        <input id="recherche" type="search" placeholder="Rechercher un artiste, un album…"
            autocomplete="off" role="combobox" aria-expanded="false"
             aria-autocomplete="list" aria-controls="resultats-recherche">
      <div id="resultats-recherche" hidden></div>
    </div>

    <nav class="barre-actions" aria-label="Mon espace">
      <button id="bouton-bac" type="button" aria-controls="fenetre-bac">
        Mon bac <span id="compteur-bac">(0)</span>
      </button>
      <button id="bouton-spotify" type="button">Spotify</button>
      <button id="bouton-compte" type="button" aria-controls="fenetre-compte">Se connecter</button>
    </nav>
  </header>

  <main id="contenu">
    <?= $contenu ?>
  </main>

  <!-- Fenêtres communes, ouvertes par-dessus la pièce -->
  <dialog id="fenetre-reglages" aria-label="Modifier mes réglages"></dialog> <!-- Annah -->
  <dialog id="fenetre-bac" aria-label="Mon bac"></dialog>                  <!-- Kenan -->
  <dialog id="fenetre-compte" aria-label="Mon compte"></dialog>            <!-- Matéo -->
  <dialog id="fenetre-disque" aria-label="Fiche du disque"></dialog>       <!-- Matéo -->

  <footer class="pied-discret">
    <a href="/mentions-legales">Mentions légales</a>
    <a href="/rgpd">Données personnelles</a>
  </footer>

  <!-- Scripts communs : barre du haut et fenêtres, présents sur toutes les pages -->
  <script type="module" src="/assets/js/recherche.js"></script>
  <script type="module" src="/assets/js/comptoir.js"></script>
  <script type="module" src="/assets/js/mon-bac.js"></script>
  <script type="module" src="/assets/js/compte.js"></script>
  <script type="module" src="/assets/js/lecteur.js"></script>
  <script type="module" src="/assets/js/spotify.js"></script>
  <!-- Scripts propres à la page -->
  <?php foreach ($scripts as $script): ?>
  <script type="module" src="/assets/js/<?= htmlspecialchars($script) ?>"></script>
  <?php endforeach; ?>
</body>
</html>