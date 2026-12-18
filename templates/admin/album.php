<?php
// Back-office : ajouter ou modifier un album et ses pistes (A3, RG03, RG04, RG15, maquette 12).
// Les listes (artistes, humeurs) sont fournies ici ; l'enregistrement passe par l'API (admin.js).
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$portes = [];
foreach ((new App\Repository\CatalogueAdminRepository())->lister('porte', [], 'ordre, id') as $porte) {
    $portes[$porte['id']] = $porte['nom'];
}
$artistes = [];
foreach ((new App\Repository\CatalogueAdminRepository())->lister('artiste', [], 'porte_id, numero_bac') as $artiste) {
    $artistes[] = ['id' => (int) $artiste['id'], 'nom' => $artiste['nom'], 'porte' => $portes[$artiste['porte_id']] ?? ''];
}
$humeurs = (new App\Repository\HumeurRepository())->toutes();
?>
<h1 id="titre-album"><?= $id ? 'Modifier l\'album' : 'Ajouter un album' ?></h1>
<p><a href="/admin/albums">← Retour aux albums</a></p>

<form id="form-album" class="admin-avec-cote" data-id="<?= $id ?: '' ?>" novalidate>
  <div class="admin-panneau admin-formulaire">
    <div class="admin-formulaire__colonne">
      <div class="champ">
        <label for="album-artiste">Artiste *</label>
        <select id="album-artiste" name="artiste_id" required>
          <option value="">Choisir un artiste</option>
          <?php foreach ($artistes as $artiste): ?>
          <option value="<?= $artiste['id'] ?>"><?= htmlspecialchars($artiste['nom'] . ' (' . $artiste['porte'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="champ">
        <label for="album-titre">Titre *</label>
        <input id="album-titre" name="titre" maxlength="150" placeholder="Titre de l'album" required>
      </div>
      <div class="champ">
        <label for="album-annee">Année *</label>
        <input id="album-annee" name="annee" type="number" min="1900" max="2100" placeholder="AAAA" class="admin-champ-court" required>
      </div>
      <fieldset class="champ">
        <legend>Humeur * (RG04)</legend>
        <div class="admin-puces">
          <?php foreach ($humeurs as $humeur): ?>
          <input type="radio" name="humeur_id" id="humeur-<?= $humeur->getId() ?>" value="<?= $humeur->getId() ?>" class="visuellement-cache">
          <label for="humeur-<?= $humeur->getId() ?>" class="admin-pilule"><?= htmlspecialchars($humeur->getLibelle()) ?></label>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <div class="champ">
        <label for="album-pochette">Pochette (adresse de l'image Spotify, https://i.scdn.co/…)</label>
        <input id="album-pochette" name="pochette_url" type="url" maxlength="255" placeholder="https://i.scdn.co/image/…">
        <div class="admin-pochette" id="apercu-pochette"><span>Aperçu de la pochette</span></div>
      </div>
    </div>

    <div class="admin-formulaire__colonne">
      <fieldset class="champ">
        <legend>Pistes (RG03 : au moins une)</legend>
        <ol id="album-pistes" class="admin-pistes"></ol>
        <button type="button" class="btn-lien" id="ajouter-piste">+ Ajouter une piste</button>
      </fieldset>
      <div class="champ">
        <label for="album-spotify">Identifiant Spotify de l'album (facultatif)</label>
        <input id="album-spotify" name="spotify_id" maxlength="30" placeholder="ex. 2noRn2Aes5aoNVsU6iWThc">
      </div>
      <div class="champ">
        <label for="album-histoire">Histoire de l'album (mode Curieux)</label>
        <textarea id="album-histoire" name="histoire" rows="7" maxlength="5000" placeholder="Quelques lignes écrites par l'équipe…"></textarea>
      </div>
    </div>
  </div>

  <aside class="admin-panneau admin-publier" aria-labelledby="titre-publier">
    <h2 id="titre-publier">Pour publier</h2>
    <ul class="admin-liste-controle" id="controle-publier" aria-live="polite"></ul>
    <p id="album-message" aria-live="polite"></p>
    <div class="admin-boutons admin-boutons--colonne">
      <button type="submit" class="btn-secondaire" name="action" value="brouillon">Brouillon</button>
      <button type="submit" class="btn" name="action" value="publier" id="bouton-publier">Publier</button>
    </div>
  </aside>
</form>

<script type="application/json" id="donnees-album"><?= json_encode(['id' => $id], JSON_HEX_TAG) ?></script>