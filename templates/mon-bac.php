<?php
// Mon bac : faux contenu en attendant la base
// Les titres mis de côté
$albums = [
    ['id' => 1, 'titre' => 'One More Time', 'artiste' => 'Daft Punk', 'porte' => 'Électro', 'fond' => '21DBF4', 'rond' => '3FF598'],
    ['id' => 2, 'titre' => 'Billie Jean', 'artiste' => 'Michael Jackson', 'porte' => 'Pop', 'fond' => 'EB1F72', 'rond' => 'FFCC00'],
    ['id' => 3, 'titre' => 'Another One Bites the Dust', 'artiste' => 'Queen', 'porte' => 'Rock', 'fond' => 'D8B42C', 'rond' => 'C0262D'],
    ['id' => 4, 'titre' => 'Hallucinate', 'artiste' => 'Dua Lipa', 'porte' => 'Pop', 'fond' => '7FD3D0', 'rond' => 'F05A28'],
    ['id' => 5, 'titre' => 'Lose Yourself', 'artiste' => 'Eminem', 'porte' => 'Rap', 'fond' => 'F0B44C', 'rond' => 'C0262D'],
];

// Les avis écrits par le visiteur
$avis = [
    ['titre' => 'One More Time', 'statut' => 'attente', 'motif' => ''],
    ['titre' => 'Billie Jean', 'statut' => 'refuse', 'motif' => 'hors sujet'],
];

// Visiteur connecté ou non et nombre de titres dans le bac
$estConnecte = true;
$nbAlbums = count($albums);
?>

<?php // Panneau principal de la page Mon bac ?>
<section class="panneau mon-bac" aria-labelledby="titre-mon-bac">
    <?php // Bouton pour fermer et revenir au hall ?>
    <a class="btn-fermer" href="/hall" aria-label="Fermer Mon bac">×</a>

    <?php // Titre et compteur de titres ?>
    <h1 id="titre-mon-bac">Mon bac</h1>
    <p class="sous-titre">
        <span id="nb-albums"><?php echo $nbAlbums; ?></span>
        <?php if ($nbAlbums > 1) { echo 'titres mis de côté'; } else { echo 'titre mis de côté'; } ?>
    </p>

    <?php // Liste des titres mis de côté ?>
    <ul id="liste-bac">
        <?php foreach ($albums as $album) {
            $titre = htmlspecialchars($album['titre']);
            $artiste = htmlspecialchars($album['artiste']);
            // pochette de remplacement : un aplat de couleur et un vinyle
            $pochette = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E"
                . "%3Crect width='64' height='64' fill='%23" . $album['fond'] . "'/%3E"
                . "%3Ccircle cx='42' cy='22' r='18' fill='%23161210'/%3E"
                . "%3Ccircle cx='42' cy='22' r='5' fill='%23" . $album['rond'] . "'/%3E%3C/svg%3E";
        ?>
            <?php // Carte d'un titre ?>
            <li class="carte-album" data-album-id="<?php echo $album['id']; ?>">
                <?php // Pochette ?>
                <img class="carte-album__pochette" src="<?php echo $pochette; ?>"
                     alt="Pochette de <?php echo $titre; ?>, <?php echo $artiste; ?>" width="64" height="64">
                <?php // Titre, artiste et porte ?>
                <div>
                    <h3 class="carte-album__titre">
                        <a href="/musique?album=<?php echo $album['id']; ?>"><?php echo $titre; ?></a>
                    </h3>
                    <p class="carte-album__artiste"><?php echo $artiste; ?> · porte <?php echo htmlspecialchars($album['porte']); ?></p>
                </div>
                <?php // Bouton pour retirer le titre du bac ?>
                <button type="button" class="btn-retirer" data-album-id="<?php echo $album['id']; ?>">
                    Retirer<span class="visuellement-cache"> <?php echo $titre; ?></span>
                </button>
            </li>
        <?php } ?>
    </ul>

    <?php // Message affiché quand le bac est vide (caché par défaut) ?>
    <div id="bac-vide" hidden>
        <p>Ton bac est vide. Va fouiller dans les bacs du magasin !</p>
        <a href="/hall">Retourner au hall</a>
    </div>

    <?php // Mes avis si connecté, sinon invitation à créer un compte ?>
    <?php if ($estConnecte) { ?>
        <h2>Mes avis</h2>
        <ul class="mes-avis">
            <?php foreach ($avis as $unAvis) { ?>
                <li>
                    <span class="avis-titre"><?php echo htmlspecialchars($unAvis['titre']); ?></span>
                    <?php // Badge selon le statut de l'avis (avec le motif si refusé) ?>
                    <?php if ($unAvis['statut'] == 'attente') { ?>
                        <span class="badge badge--attente">En attente</span>
                    <?php } elseif ($unAvis['statut'] == 'valide') { ?>
                        <span class="badge badge--valide">Validé</span>
                    <?php } else { ?>
                        <span class="badge badge--refuse">Refusé</span>
                        <span>motif : <?php echo htmlspecialchars($unAvis['motif']); ?></span>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <p>Ton bac est gardé sur cet appareil. <a href="/compte">Crée un compte</a> pour le retrouver partout.</p>
    <?php } ?>

    <?php // Bouton pour passer à la caisse ?>
    <a class="btn" href="/caisse">Terminer la visite</a>
</section>
