<?php
// Mon bac : réservé aux membres, la liste et les avis sont remplis par mon-bac.js
$estConnecte = App\Core\Auth::utilisateur() !== null;
?>

<?php // Panneau principal de la page Mon bac ?>
<section class="panneau mon-bac" aria-labelledby="titre-mon-bac">
    <?php // Bouton pour fermer et revenir au hall ?>
    <a class="btn-fermer" href="/hall" aria-label="Fermer Mon bac">×</a>

    <h1 id="titre-mon-bac">Mon bac</h1>

    <?php if ($estConnecte) { ?>
        <?php // Compteur de titres ?>
        <p class="sous-titre">
            <span id="nb-albums">0</span> <span id="nb-albums-texte">titre mis de côté</span>
        </p>

        <?php // Message si le serveur n'a pas pu retirer un titre ?>
        <p id="erreur-bac" class="message-erreur" role="alert" hidden></p>

        <?php // Liste des titres mis de côté ?>
        <ul id="liste-bac"></ul>

        <?php // Modèle d'une carte, copié par le JS pour chaque titre ?>
        <template id="modele-carte-bac">
            <li class="carte-album">
                <img class="carte-album__pochette" src="" alt="" width="64" height="64">
                <div>
                    <h2 class="carte-album__titre"><a href=""></a></h2>
                    <p class="carte-album__artiste"></p>
                </div>
                <button type="button" class="btn-retirer">
                    Retirer<span class="visuellement-cache"></span>
                </button>
            </li>
        </template>

        <?php // Message affiché quand le bac est vide ?>
        <div id="bac-vide" hidden>
            <p>Ton bac est vide. Va fouiller dans les bacs du magasin !</p>
            <a href="/hall">Retourner au hall</a>
        </div>

        <?php // Mes avis, affichés seulement s'il y en a ?>
        <div id="bloc-avis" hidden>
            <h2>Mes avis</h2>
            <ul class="mes-avis"></ul>
        </div>

        <?php // Modèle d'un avis, le JS met le bon badge ?>
        <template id="modele-avis">
            <li>
                <span class="avis-titre"></span>
                <span class="badge"></span>
                <span class="avis-motif" hidden></span>
            </li>
        </template>
    <?php } else { ?>
        <?php // Pas de compte, pas de bac : on invite à en créer un ?>
        <p><a href="/compte">Connecte-toi ou crée un compte</a> pour mettre des disques de côté.</p>
    <?php } ?>

    <?php // Bouton pour terminer la visite ?>
    <a class="btn" href="/caisse">Terminer la visite</a>
</section>
