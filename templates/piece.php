<?php
/**
 * Vue : pièce (F05) – Joris Maurin (structure, décor, mise en page) et Annah Chantemesse (bacs.js)
 *
 * Adresse : /piece?porte=rock. La porte vient de la base (table porte).
 * Le décor est un rendu 3D Blender en WebP (960 et 1920 px, srcset), purement décoratif (alt vide).
 * Les bacs sont ajoutés dans #bacs par bacs.js, avec api.bacs(slug, humeur, temps).
 * En bas, « Avant de partir… » : le vendeur conseille une porte proche ou un disque lié à Mon bac (F11),
 * avec api.recommandation (script en bas de page). Sans JavaScript, il reste le lien « Retour au hall ».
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

  <aside class="piece__sortie" aria-labelledby="sortie-titre">
    <h2 id="sortie-titre" class="piece__sortie-titre">Avant de partir…</h2>
    <div class="bulle-vendeur">
      <span class="bulle-vendeur__avatar" aria-hidden="true"></span>
      <p class="bulle-vendeur__texte" id="conseil-sortie" aria-live="polite">Merci de ta visite !</p>
    </div>
    <p class="piece__liens">
      <a class="btn" id="lien-conseil" href="/hall" hidden></a>
      <a class="btn btn-secondaire" href="/hall">Retour au hall</a>
    </p>
  </aside>
</section>

<script type="module">
  import * as api from '/assets/js/api.js';

  const piece = document.querySelector('.piece');
  const bulle = document.querySelector('#conseil-sortie');
  const lien  = document.querySelector('#lien-conseil');

  // Disques de Mon bac gardés dans le navigateur (visiteur sans compte).
  // Avec un compte, l'API lit directement le bac du compte.
  function idsDuBac() {
    try {
      const bac = JSON.parse(localStorage.getItem('vinyles_bac') || '[]');
      return Array.isArray(bac) ? bac.map(Number).filter(Boolean) : [];
    } catch (erreur) {
      return [];
    }
  }

  // F11 : en sortant d'une pièce, le vendeur conseille une porte proche ou un disque lié à Mon bac
  async function afficherConseil() {
    try {
      const r = await api.recommandation(piece.dataset.porte, idsDuBac());
      bulle.textContent = r.raison;
      if (r.type === 'porte') {
        lien.href = r.porte.lien;
        lien.textContent = `Pousser la porte ${r.porte.nom}`;
        lien.hidden = false;
      } else if (r.type === 'album') {
        lien.href = r.album.lien;
        lien.textContent = `Écouter « ${r.album.titre} »`;
        lien.hidden = false;
      }
    } catch (erreur) {
      // sans conseil, il reste le lien « Retour au hall »
    }
  }

  afficherConseil();
</script>
