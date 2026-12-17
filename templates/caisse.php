<?php
// La caisse : récap de fin de visite
// Les vraies valeurs viendront du récap de la visite (serveur), en attendant on affiche « – »
?>

<?php // Ticket de visite ?>
<section class="ticket" aria-labelledby="titre-ticket">
    <?php // Titre du ticket  ?>
    <h1 id="titre-ticket">Vinyland · ticket de visite</h1>
    <p class="visuellement-cache">Alors, cette visite ?</p>

    <?php // Lignes du récap ?>
    <dl class="ticket__lignes">
        <?php // Pièces visitées ?>
        <div>
            <dt>Pièces visitées</dt>
            <dd>
                <ul id="recap-pieces">
                    <li>–</li>
                </ul>
            </dd>
        </div>
        <?php // Nombre de titres écoutés ?>
        <div>
            <dt>Titres écoutés</dt>
            <dd><span id="recap-ecoutes">–</span></dd>
        </div>
        <?php // Genre du jour ?>
        <div>
            <dt>Genre du jour</dt>
            <dd><span id="recap-genre">–</span></dd>
        </div>
        <?php // Humeur ?>
        <div>
            <dt>Humeur</dt>
            <dd>–</dd>
        </div>
        <?php // Titres dans le bac, avec le lien vers Mon bac ?>
        <div>
            <dt>Dans ton bac</dt>
            <dd><a href="/mon-bac" aria-label="Voir mon bac">–</a></dd>
        </div>
    </dl>

    <?php // Conseil du vendeur : la carte sera remplie par le serveur ?>
    <h2>Le conseil du vendeur</h2>
    <article id="dernier-conseil" class="carte-album" hidden></article>

    <?php // Boutons : revenir au hall ou quitter le magasin ?>
    <div class="ticket__boutons">
        <a class="btn-secondaire" href="/hall">Revenir au hall</a>
        <a class="btn" href="/">Quitter le magasin</a>
    </div>
</section>
