<?php // Back-office : tableau de bord (A2, maquette 10). Les chiffres viennent de GET /api/admin/stats (admin.js). ?>
<h1>Tableau de bord</h1>

<ul class="admin-cartes-chiffres" aria-live="polite">
  <li class="admin-carte"><span>Visites</span><strong id="stat-visites">–</strong></li>
  <li class="admin-carte"><span>Likes</span><strong id="stat-likes">–</strong></li>
  <li class="admin-carte"><span>Albums mis en bac</span><strong id="stat-bacs">–</strong></li>
  <li class="admin-carte"><a href="/admin/moderation">Avis en attente</a><strong id="stat-avis" class="admin-chiffre--alerte">–</strong></li>
</ul>

<div class="admin-deux-colonnes">
  <section class="admin-panneau" aria-labelledby="titre-portes-visitees">
    <h2 id="titre-portes-visitees">Portes les plus visitées</h2>
    <div id="barres-portes"><p class="admin-vide">Chargement…</p></div>
  </section>
  <section class="admin-panneau" aria-labelledby="titre-albums-bac">
    <h2 id="titre-albums-bac">Albums les plus mis en bac</h2>
    <div id="albums-bac"><p class="admin-vide">Chargement…</p></div>
  </section>
</div>

<div class="admin-deux-colonnes">
  <section class="admin-panneau" aria-labelledby="titre-notes">
    <h2 id="titre-notes">Notes moyennes</h2>
    <div id="notes-moyennes"><p class="admin-vide">Chargement…</p></div>
  </section>
  <section class="admin-panneau" aria-labelledby="titre-likes">
    <h2 id="titre-likes">Titres les plus likés</h2>
    <div id="titres-likes"><p class="admin-vide">Chargement…</p></div>
  </section>
</div>

<section class="admin-panneau" aria-labelledby="titre-dernieres-visites">
  <div class="admin-panneau__entete">
    <h2 id="titre-dernieres-visites">Dernières visites enregistrées</h2>
    <a href="/admin/visites">Toutes les visites</a>
  </div>
  <div id="dernieres-visites"><p class="admin-vide">Chargement…</p></div>
</section>
