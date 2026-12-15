<?php
// La caisse récap de fin de visite, faux contenu en attendant la base
// Récap de la visite : pièces visitées, écoutes, genre, humeur, titres dans le bac
$pieces = ['Électro', 'Pop'];
$nbEcoutes = 6;
$genre = 'Électro';
$humeur = 'Se poser';
$nbBac = 5;

// Le disque conseillé par le vendeur, et sa phrase
$conseil = ['id' => 7, 'titre' => 'Future Nostalgia', 'artiste' => 'Dua Lipa', 'porte' => 'Pop', 'fond' => '7FD3D0', 'rond' => 'F05A28'];
$phrase = "Tu as aimé l'Électro au calme ? Essaie ce disque, il fait danser sans forcer.";

// Textes sécurisés et pochette de remplacement 
$titre = htmlspecialchars($conseil['titre']);
$artiste = htmlspecialchars($conseil['artiste']);
$pochette = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E"
    . "%3Crect width='64' height='64' fill='%23" . $conseil['fond'] . "'/%3E"
    . "%3Ccircle cx='42' cy='22' r='18' fill='%23161210'/%3E"
    . "%3Ccircle cx='42' cy='22' r='5' fill='%23" . $conseil['rond'] . "'/%3E%3C/svg%3E";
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
                    <?php foreach ($pieces as $piece) { ?>
                        <li><?php echo htmlspecialchars($piece); ?></li>
                    <?php } ?>
                </ul>
            </dd>
        </div>
        <?php // Nombre de titres écoutés ?>
        <div>
            <dt>Titres écoutés</dt>
            <dd><span id="recap-ecoutes"><?php echo $nbEcoutes; ?></span></dd>
        </div>
        <?php // Genre du jour ?>
        <div>
            <dt>Genre du jour</dt>
            <dd><span id="recap-genre"><?php echo htmlspecialchars($genre); ?></span></dd>
        </div>
        <?php // Humeur ?>
        <div>
            <dt>Humeur</dt>
            <dd><?php echo htmlspecialchars($humeur); ?></dd>
        </div>
        <?php // Nombre de titres dans le bac, avec le lien vers Mon bac ?>
        <div>
            <dt>Dans ton bac</dt>
            <dd><a href="/mon-bac"><?php echo $nbBac; ?> <?php if ($nbBac > 1) { echo 'titres'; } else { echo 'titre'; } ?></a></dd>
        </div>
    </dl>

    <?php // Conseil du vendeur : carte du titre ?>
    <h2>Le conseil du vendeur</h2>
    <article id="dernier-conseil" class="carte-album">
        <?php // Pochette ?>
        <img class="carte-album__pochette" src="<?php echo $pochette; ?>"
             alt="Pochette de <?php echo $titre; ?>, <?php echo $artiste; ?>" width="74" height="74">
        <?php // Titre, artiste et porte (genre) ?>
        <div>
            <h3 class="carte-album__titre">
                <a href="/musique?album=<?php echo $conseil['id']; ?>"><?php echo $titre; ?></a>
            </h3>
            <p class="carte-album__artiste"><?php echo $artiste; ?> · porte <?php echo htmlspecialchars($conseil['porte']); ?></p>
        </div>
    </article>
    <?php // Phrase du vendeur ?>
    <p class="ticket__phrase">« <?php echo htmlspecialchars($phrase); ?> »</p>

    <?php // Boutons : revenir au hall ou quitter le magasin ?>
    <div class="ticket__boutons">
        <a class="btn-secondaire" href="/hall">Revenir au hall</a>
        <a class="btn" href="/">Quitter le magasin</a>
    </div>
</section>
