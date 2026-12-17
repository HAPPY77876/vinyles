<?php // Back-office : visites enregistrées (A5, RG18, maquette 22). Anonymes : aucune n'est reliée à un compte (CF5). ?>
<h1>Visites enregistrées</h1>

<div class="admin-filtres">
  <label class="visuellement-cache" for="filtre-periode">Période</label>
  <select id="filtre-periode" class="admin-pilule">
    <option value="7">Cette semaine</option>
    <option value="1">Aujourd'hui</option>
    <option value="0">Toutes</option>
  </select>
  <label class="visuellement-cache" for="filtre-mode">Mode</label>
  <select id="filtre-mode" class="admin-pilule">
    <option value="">Mode : tous</option>
    <option value="ecoute">Écoute</option>
    <option value="curieux">Curieux</option>
  </select>
  <label class="visuellement-cache" for="filtre-humeur">Humeur</label>
  <select id="filtre-humeur" class="admin-pilule">
    <option value="">Humeur : toutes</option>
  </select>
  <label class="visuellement-cache" for="filtre-temps">Temps</label>
  <select id="filtre-temps" class="admin-pilule">
    <option value="">Temps : tous</option>
    <option value="rapide">Rapide</option>
    <option value="flanerie">Flânerie</option>
  </select>
</div>

<div class="admin-avec-cote">
  <section class="admin-panneau" aria-label="Liste des visites">
    <div id="visites"><p class="admin-vide">Chargement…</p></div>
    <p class="texte-petit admin-note">Aucune visite n'est reliée à un compte (CF5).</p>
  </section>
  <aside class="admin-panneau" id="detail-visite" aria-live="polite">
    <p class="admin-vide">Choisis une visite pour voir son parcours.</p>
  </aside>
</div>