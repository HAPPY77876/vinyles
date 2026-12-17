<?php // Back-office : modération des avis et souvenirs (A4, RG12, RG13). La liste est chargée par admin.js. ?>
<h1>Modération</h1>
<p>Les avis et souvenirs ne sont visibles sur le site qu'une fois validés (CF4). Un refus demande toujours un motif, que l'auteur verra dans son espace (RG13).</p>

<div class="admin-onglets" role="group" aria-label="Afficher les contributions">
  <button type="button" class="btn-secondaire" data-statut="en_attente" aria-pressed="true">En attente</button>
  <button type="button" class="btn-secondaire" data-statut="validee" aria-pressed="false">Validées</button>
  <button type="button" class="btn-secondaire" data-statut="refusee" aria-pressed="false">Refusées</button>
</div>

<p id="moderation-message" aria-live="polite"></p>
<div id="moderation-liste"><p>Chargement…</p></div>
