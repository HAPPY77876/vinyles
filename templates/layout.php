<?php
/**
 * Gabarit commun des pages. Les variables sont fournies par index.php.
 *
 * @var string   $titre    titre de l'onglet
 * @var string   $page     nom de la page, déjà vérifié par index.php (devanture, hall, piece…)
 * @var string   $contenu  HTML de la page
 * @var string[] $scripts  scripts propres à la page, ex. ['bacs.js', 'lecteur.js']
 */
$avecReglages = !in_array($page, ['devanture', 'comptoir'], true); // RG07
$scripts = $scripts ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre) ?> &ndash; Vinyland</title>
  <link rel="stylesheet" href="/assets/css/charte.css">
  <?php if (is_file(__DIR__ . '/../public/assets/css/' . $page . '.css')): ?>
  <link rel="stylesheet" href="/assets/css/<?= htmlspecialchars($page) ?>.css">
  <?php endif; ?>
  <script>
    // Mode Écoute : cache l'histoire des disques (Matéo)
    try {
      const r = JSON.parse(localStorage.getItem('reglages') || '{}');
      if (r.mode === 'ecoute') document.documentElement.classList.add('mode-ecoute');
    } catch (e) {}
  </script>
</head>
<body class="page-<?= htmlspecialchars($page) ?>">
  <a class="lien-evitement" href="#contenu">Aller au contenu</a>

  <header class="barre-haut">
    <a href="/hall" class="logo">
      <img src="/assets/img/logo.svg" alt="Vinyland, retour au hall">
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
             autocomplete="off" aria-controls="resultats-recherche">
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

  <script type="module" src="/assets/js/recherche.js"></script>
  <script type="module" src="/assets/js/mon-bac.js"></script>
  <script type="module" src="/assets/js/spotify.js"></script>
  <script type="module" src="/assets/js/compte.js"></script>
  <?php foreach ($scripts as $script): ?>
  <script type="module" src="/assets/js/<?= htmlspecialchars($script) ?>"></script>
  <?php endforeach; ?>
</body>
</html>