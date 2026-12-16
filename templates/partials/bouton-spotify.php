<?php
// Option Spotify : la page qui inclut ce fichier donne $idPiste (fourni par le serveur)
?>

<!-- le bouton sur la fiche du disque -->
<div class="bloc-spotify">
    <!-- pas connecté : ouvre la fenêtre -->
    <span id="zone-ouvrir">
        <button type="button" class="btn-spotify" id="ouvrir-spotify" aria-haspopup="dialog">
            Écouter en entier sur Spotify
        </button>
    </span>
    <!-- le hidden est sur le span car la charte affiche toujours .btn-spotify -->
    <span id="zone-playlist" hidden>
        <button type="button" class="btn-spotify" id="ajouter-playlist" data-piste-id="<?php if (isset($idPiste)) { echo (int) $idPiste; } ?>">
            Ajouter à ma playlist
        </button>
    </span>
    <!-- le message après l'ajout -->
    <p id="message-spotify" role="status"></p>
</div>

<!-- la fenêtre de connexion -->
<dialog id="fenetre-spotify" aria-labelledby="titre-spotify">
    <!-- la croix ferme la fenêtre, même sans JS -->
    <form method="dialog">
        <button type="submit" class="btn-fermer-spotify" aria-label="Fermer">×</button>
    </form>

    <h2 id="titre-spotify">Écoute en entier</h2>
    <p>Connecte ton compte Spotify pour écouter les titres en entier et les ajouter à ta playlist.</p>

    <!-- se connecter ou passer -->
    <div class="boutons-spotify">
        <a class="btn-spotify" id="connexion-spotify" href="/spotify/connexion" autofocus>Se connecter à Spotify</a>
        <button type="button" class="btn-secondaire" id="plus-tard">Plus tard</button>
    </div>

    <p class="texte-petit note-spotify">Sans compte Spotify, tu gardes les extraits et tu peux continuer ta visite.</p>
</dialog>
