<?php // Fenêtre commune pour ajouter ou modifier une porte ou un artiste (remplie par admin.js). ?>
<dialog id="fenetre-edition" aria-labelledby="titre-edition">
  <form id="form-edition" novalidate>
    <h2 id="titre-edition">Modifier</h2>
    <div id="champs-edition"></div>
    <p id="erreur-edition" class="message-erreur" role="alert" hidden></p>
    <div class="admin-boutons">
      <button type="submit" class="btn">Enregistrer</button>
      <button type="button" class="btn-secondaire" id="annuler-edition">Annuler</button>
    </div>
  </form>
</dialog>