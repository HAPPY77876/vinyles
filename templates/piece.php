<?php
/**
 * Vue : pièce (F05) – Joris Maurin (structure, décor, mise en page) et Annah Chantemesse (bacs.js)
 *
 * Adresse : /piece?porte=rock. La porte vient de la base (table porte).
 * Le décor est un rendu 3D Blender en WebP (960 et 1920 px, srcset), purement décoratif (alt vide).
 * Les bacs sont ajoutés dans #bacs par bacs.js, avec api.bacs(slug, humeur, temps).
 */
$porte = (new App\Repository\PorteRepository())->trouverParSlug($_GET['porte'] ?? '');
if ($porte === null || !$porte->estPubliee()) {
    http_response_code(404);
    echo '<p>Cette pièce n\'existe pas. <a href="/hall">Retour au hall</a></p>';
    return;
}

$slug  = $porte->getSlug();
$decor = '/assets/img/decors/salle-' . rawurlencode($slug);
// Une porte ajoutée plus tard dans l'admin n'a pas forcément de rendu 3D : la pièce s'affiche alors sans image
$aUnDecor = is_file(__DIR__ . '/../public/assets/img/decors/salle-' . $slug . '-1920.webp');
?>
<section class="piece theme-sombre" data-porte="<?= htmlspecialchars($slug) ?>" data-porte-id="<?= $porte->getId() ?>" aria-labelledby="piece-titre">
  <?php if ($aUnDecor): ?>
  <img class="piece__fond"
       src="<?= $decor ?>-1920.webp"
       srcset="<?= $decor ?>-960.webp 960w, <?= $decor ?>-1920.webp 1920w"
       sizes="100vw" width="1920" height="1080" alt="" fetchpriority="high" decoding="async">
  <?php endif; ?>

  <h1 id="piece-titre"><?= htmlspecialchars($porte->getNom()) ?></h1>
  <p id="piece-message" aria-live="polite">Chargement des bacs…</p>
  <ol id="bacs" class="bacs"></ol>
</section>
