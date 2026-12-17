<?php
/**
 * Gabarit du back-office (A1 à A5). Fourni par index.php, qui a déjà vérifié l'accès (RG17) :
 *
 * @var string     $vue          tableau-de-bord, catalogue, moderation, visites, connexion, interdit ou introuvable
 * @var string     $titre        titre de l'onglet
 * @var string     $chemin       adresse demandée (ex. admin/catalogue), pour le lien actif du menu
 * @var array|null $utilisateur  le compte connecté, ou null
 */
$estAdmin = $utilisateur !== null && $utilisateur['role'] === 'admin';
$menu = [
    'admin'            => 'Tableau de bord',
    'admin/catalogue'  => 'Catalogue',
    'admin/moderation' => 'Modération',
    'admin/visites'    => 'Visites',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= htmlspecialchars($titre) ?> &ndash; Back-office Vinyland</title>
  <meta name="csrf-token" content="<?= htmlspecialchars(App\Core\Csrf::jeton()) ?>">
  <link rel="stylesheet" href="/assets/css/charte.css">
  <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin" data-vue="<?= htmlspecialchars($vue) ?>">
  <a class="lien-evitement" href="#contenu">Aller au contenu</a>

  <header class="admin-entete theme-sombre">
    <p class="admin-marque">Vinyland <span>back-office</span></p>
    <?php if ($estAdmin): ?>
    <nav aria-label="Back-office">
      <ul class="admin-menu">
        <?php foreach ($menu as $lien => $libelle): ?>
        <li>
          <a href="/<?= $lien ?>"<?= $lien === $chemin ? ' aria-current="page"' : '' ?>><?= $libelle ?></a>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="admin-compte">
      <span><?= htmlspecialchars($utilisateur['pseudo']) ?></span>
      <button type="button" class="btn-secondaire" id="admin-deconnexion">Se déconnecter</button>
    </div>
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

  <script type="module" src="/assets/js/admin.js"></script>
</body>
</html>