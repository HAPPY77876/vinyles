<?php // Back-office : artistes, un par bac (A3, RG02, RG16). Chargés par admin.js. ?>
<div class="admin-titre">
  <h1>Artistes</h1>
  <button type="button" class="btn" id="ajouter-artiste">+ Ajouter un artiste</button>
</div>
<div class="admin-filtres">
  <label class="visuellement-cache" for="filtre-porte">Porte</label>
  <select id="filtre-porte" class="admin-pilule"><option value="">Porte : toutes</option></select>
</div>
<p id="admin-message" aria-live="polite"></p>
<section class="admin-panneau" aria-label="Liste des artistes">
  <div id="table-artistes"><p class="admin-vide">Chargement…</p></div>
</section>
<?php require __DIR__ . '/edition.php'; ?>