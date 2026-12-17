<?php // Back-office : avis et souvenirs à modérer (A4, RG12, RG13, maquette 11). Chargés par admin.js. ?>
<h1>Avis et souvenirs à modérer</h1>

<div class="admin-filtres" role="group" aria-label="Afficher les contributions">
  <button type="button" class="admin-pilule" data-statut="en_attente" aria-pressed="true">En attente</button>
  <button type="button" class="admin-pilule" data-statut="validee" aria-pressed="false">Validés</button>
  <button type="button" class="admin-pilule" data-statut="refusee" aria-pressed="false">Refusés</button>
</div>

<p id="moderation-message" aria-live="polite"></p>

<div class="admin-avec-cote">
  <section class="admin-panneau" aria-label="Contributions">
    <div id="moderation-liste"><p class="admin-vide">Chargement…</p></div>
  </section>

  <!-- Refus : le motif est obligatoire, l'auteur le verra dans son espace (RG13) -->
  <aside class="admin-panneau" id="panneau-refus" aria-labelledby="titre-refus" hidden>
    <h2 id="titre-refus">Refuser l'avis</h2>
    <p id="aide-refus">Le motif est obligatoire. L'auteur le verra dans son espace.</p>
    <form id="form-refus" novalidate>
      <label for="motif-refus">Motif du refus</label>
      <textarea id="motif-refus" rows="4" maxlength="255" placeholder="ex. hors sujet, propos insultants…" aria-describedby="aide-refus" required></textarea>
      <p id="erreur-refus" class="message-erreur" role="alert" hidden></p>
      <div class="admin-boutons admin-boutons--colonne">
        <button type="submit" class="btn btn-danger">Confirmer le refus</button>
        <button type="button" class="btn-secondaire" id="annuler-refus">Annuler</button>
      </div>
    </form>
  </aside>
</div>