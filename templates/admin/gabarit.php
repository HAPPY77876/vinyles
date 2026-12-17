<?php
/**
 * Gabarit du back-office (A1 à A5), d'après les maquettes 10 à 13 et 22-23 : menu à gauche, contenu à droite.
 * Fourni par index.php, qui a déjà vérifié l'accès (RG17) :
 *
 * @var string     $vue          tableau-de-bord, portes, artistes, albums, album, moderation, visites, connexion, interdit ou introuvable
 * @var string     $titre        titre de l'onglet
 * @var string     $chemin       adresse demandée (ex. admin/albums), pour le lien actif du menu
 * @var array|null $utilisateur  le compte connecté, ou null
 */
$estAdmin = $utilisateur !== null && $utilisateur['role'] === 'admin';
$avisEnAttente = $estAdmin ? (new App\Repository\ContributionRepository())->compterParStatut()['en_attente'] : 0;
$menu = [
    'admin'            => 'Tableau de bord',
    'admin/portes'     => 'Portes',
    'admin/artistes'   => 'Artistes',
    'admin/albums'     => 'Albums',
    'admin/moderation' => 'Avis' . ($avisEnAttente > 0 ? ' (' . $avisEnAttente . ')' : ''),
    'admin/visites'    => 'Visites',
];
$actif = $chemin === 'admin/album' ? 'admin/albums' : $chemin; // la fiche d'un album reste dans « Albums »
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= htmlspecialchars($titre) ?> &ndash; Administration Vinyland</title>
  <meta name="csrf-token" content="<?= htmlspecialchars(App\Core\Csrf::jeton()) ?>">
  <link rel="stylesheet" href="/assets/css/charte.css">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin<?= $estAdmin ? ' admin--connecte' : '' ?>" data-vue="<?= htmlspecialchars($vue) ?>">
  <a class="lien-evitement" href="#contenu">Aller au contenu</a>

  <header class="admin-cote">
    <a class="admin-logo" href="<?= $estAdmin ? '/admin' : '/hall' ?>">
      <img src="/assets/img/logo.webp" alt="Vinyland" width="166" height="88">
      <span>Administration</span>
    </a>
    <?php if ($estAdmin): ?>
    <nav aria-label="Administration">
      <ul class="admin-menu">
        <?php foreach ($menu as $lien => $libelle): ?>
        <li><a href="/<?= $lien ?>"<?= $lien === $actif ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($libelle) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <p class="admin-compte">
      <?= htmlspecialchars($utilisateur['pseudo']) ?> ·
      <button type="button" class="admin-compte__deconnexion" id="admin-deconnexion">Déconnexion</button>
    </p>
    <?php endif; ?>
  </header>

  <main id="contenu" class="admin-contenu">
    <?php if ($vue === 'interdit'): ?>
      <h1>Accès réservé</h1>
      <p>Cette partie du site est réservée aux administrateurs.</p>
      <p><a href="/hall">Retourner au magasin</a></p>
    <?php elseif ($vue === 'introuvable'): ?>
      <h1>Page introuvable</h1>
      <p><a href="/admin">Retour au tableau de bord</a></p>
    <?php else: ?>
      <?php require __DIR__ . '/' . $vue . '.php'; ?>
    <?php endif; ?>
  </main>

  <!-- Fenêtre de message (ex. suppression impossible, RG16) -->
  <dialog id="fenetre-message" aria-labelledby="fenetre-message-titre">
    <h2 id="fenetre-message-titre"></h2>
    <p id="fenetre-message-texte"></p>
    <div class="admin-boutons">
      <a class="btn" id="fenetre-message-lien" hidden></a>
      <button type="button" class="btn-secondaire" id="fenetre-message-fermer">Fermer</button>
    </div>
  </dialog>

  <script type="module" src="/assets/js/admin.js"></script>
</body>
</html>