<?php // Back-office : catalogue des albums (A3, RG15, RG16, maquette 23). Chargé par admin.js. ?>
<div class="admin-titre">
  <h1>Albums</h1>
  <a class="btn" href="/admin/album">+ Ajouter un album</a>
</div>
<div class="admin-filtres">
  <label class="visuellement-cache" for="filtre-porte">Porte</label>
  <select id="filtre-porte" class="admin-pilule"><option value="">Porte : toutes</option></select>
  <label class="visuellement-cache" for="filtre-artiste">Artiste</label>
  <select id="filtre-artiste" class="admin-pilule"><option value="">Artiste : tous</option></select>
  <label class="visuellement-cache" for="filtre-statut">Statut</label>
  <select id="filtre-statut" class="admin-pilule">
    <option value="">Statut : tous</option>
    <option value="publie">Publiés</option>
    <option value="brouillon">Brouillons</option>
  </select>
</div>
<p id="admin-message" aria-live="polite"></p>
<section class="admin-panneau" aria-label="Liste des albums">
  <div id="table-albums"><p class="admin-vide">Chargement…</p></div>
</section>