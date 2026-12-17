<?php // Back-office : portes du hall (A3, RG09, RG16). Chargées par admin.js. ?>
<div class="admin-titre">
  <h1>Portes</h1>
  <button type="button" class="btn" id="ajouter-porte">+ Ajouter une porte</button>
</div>
<p id="admin-message" aria-live="polite"></p>
<section class="admin-panneau" aria-label="Liste des portes">
  <div id="table-portes"><p class="admin-vide">Chargement…</p></div>
</section>
<?php require __DIR__ . '/edition.php'; ?>