<?php
// L'identifiant dans l'adresse permet de charger le disque choisi.
try {
    $fiche = App\Api\CatalogueApi::album(['id' => $_GET['album'] ?? 0]);
} catch (App\Core\ErreurApi $e) {
    http_response_code(404);
    echo '<p>Ce disque n’existe pas. <a href="/hall">Retour au hall</a></p>';
    return;
}

$scripts[] = 'musique.js';
$album = $fiche['album'];
$pistes = $album['pistes'];
$premierePiste = $pistes[0] ?? null;
$nomArtiste = htmlspecialchars($album['artiste']['nom'] ?? '', ENT_QUOTES, 'UTF-8');
$titreDisque = htmlspecialchars($album['titre'], ENT_QUOTES, 'UTF-8');
$pistesLikees = $fiche['pistes_likees'] ?? [];
$modeCurieux = $fiche['mode'] === 'curieux';
?>
<article class="fiche-disque theme-sombre" data-album-id="<?= (int) $album['id'] ?>">
    <a class="retour-disque" href="/hall" aria-label="Retour au hall"><span class="croix-disque" aria-hidden="true"></span></a>
    <form method="dialog" class="fermeture-disque">
        <button type="submit" aria-label="Fermer la fiche"><span class="croix-disque" aria-hidden="true"></span></button>
    </form>

    <!-- Présentation de l'album -->
    <div class="presentation-disque">

        <div class="visuel-disque">
            <?php if (!empty($album['pochette_url'])): ?>
                <img class="pochette-disque" style="width: 100%; padding: 0; object-fit: cover" src="<?= htmlspecialchars($album['pochette_url'], ENT_QUOTES, 'UTF-8') ?>" alt="Pochette de <?= $titreDisque ?>">
            <?php else: ?>
                <div class="pochette-disque"><?= $titreDisque ?></div>
            <?php endif; ?>
            <div id="lecteur" data-album-id="<?= (int) $album['id'] ?>"></div>
        </div>

        <div class="informations-disque">
            <h1><?= $titreDisque ?></h1>
            <p class="infos-album"><strong><?= $nomArtiste ?></strong> <span><?= (int) $album['annee'] ?></span> <span><?= htmlspecialchars($fiche['porte']['nom'], ENT_QUOTES, 'UTF-8') ?></span></p>

            <!-- Une seule note par sélection, modifiable au clavier -->
            <div class="notation-disque">
                <fieldset class="note-disque">
                    <legend class="sr-only">Ta note</legend>
                    <div class="etoiles-disque">
                        <?php for ($note = 1; $note <= 5; $note++): ?>
                            <input class="sr-only" type="radio" name="note" id="note-<?= $note ?>" value="<?= $note ?>" <?= $fiche['ma_note'] === $note ? 'checked' : '' ?>>
                            <label for="note-<?= $note ?>"><span class="sr-only"><?= $note ?> sur 5</span></label>
                        <?php endfor; ?>
                    </div>
                </fieldset>
                <span class="moyenne-disque" aria-live="polite">
                    <?= $album['note_moyenne'] === null ? 'Aucune note' : 'Moyenne ' . number_format($album['note_moyenne'], 1, ',', '') . '/5' ?>
                </span>
            </div>

            <!-- Actions de l'utilisateur -->
            <div class="actions-disque">
                <?php if ($premierePiste !== null): ?>
                    <?php $aime = in_array($premierePiste->getId(), $pistesLikees, true); ?>
                    <button type="button" class="btn-like btn-secondaire" data-piste-id="<?= $premierePiste->getId() ?>"
                            aria-pressed="<?= $aime ? 'true' : 'false' ?>">
                        <span aria-hidden="true"><?= $aime ? '♥' : '♡' ?></span> J'aime
                    </button>
                <?php endif; ?>

                <button type="button" class="btn-bac btn" data-album-id="<?= (int) $album['id'] ?>" aria-label="Ajouter à Mon bac">
                    + Mon bac
                </button>

                <?php if ($premierePiste !== null): ?>
                    <?php
                    $idPiste = $premierePiste->getId();
                    require __DIR__ . '/partials/bouton-spotify.php';
                    ?>
                <?php endif; ?>
            </div>
            <div id="message-fiche" role="status"></div>
            <div id="message-ajout-bac" role="status"></div>
        </div>

    </div>

    <!-- Les liens fonctionnent aussi au clavier et sans JavaScript. -->
    <nav class="rubriques-disque" aria-label="Dans cet album">
        <a href="#titres">Titre</a>
        <?php if ($modeCurieux): ?>
            <a href="#artiste" class="curieux-seulement">L’artiste</a>
            <a href="#album" class="curieux-seulement">L’album</a>
        <?php endif; ?>
        <a href="#avis">Avis</a>
    </nav>

    <!-- Un seul morceau par 45 tours (RG03) -->
    <section class="liste-titres" id="titres" tabindex="-1">
        <h2>Le titre</h2>
        <ol>
            <?php foreach ($pistes as $piste): ?>
                <?php $titrePiste = htmlspecialchars($piste->getTitre(), ENT_QUOTES, 'UTF-8'); ?>
                <li data-spotify-id="<?= htmlspecialchars($piste->getSpotifyId() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <span><?= $titrePiste ?></span>
                    <?php if ($piste->getDureeS() !== null): ?>
                        <small><?= gmdate('i:s', $piste->getDureeS()) ?></small>
                    <?php endif; ?>
                    <?php $aime = in_array($piste->getId(), $pistesLikees, true); ?>
                    <button type="button" class="btn-like"
                            data-piste-id="<?= $piste->getId() ?>"
                            aria-pressed="<?= $aime ? 'true' : 'false' ?>" aria-label="J'aime <?= $titrePiste ?>">
                        <span aria-hidden="true"><?= $aime ? '♥' : '♡' ?></span>
                    </button>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <?php if ($modeCurieux): ?>
        <!-- Histoire de l'artiste et de l'album -->
        <div class="histoire-disque curieux-seulement">
            <section id="artiste" tabindex="-1">
                <h2><?= $nomArtiste ?></h2>
                <p><?= htmlspecialchars($album['artiste']['biographie'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            </section>
            <section id="album" tabindex="-1">
                <h2>L’histoire de l’album</h2>
                <p><?= htmlspecialchars($album['histoire'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
            </section>
        </div>
    <?php endif; ?>
    <!-- Avis et souvenirs des utilisateurs -->
    <section class="avis-disque" id="avis" tabindex="-1">

        <h2>Avis et souvenirs</h2>

        <!-- L'API renvoie uniquement les contributions validées. -->
        <ul id="avis-publies">
            <?php foreach ($fiche['contributions'] as $avis): ?>
                <li>
                    <strong><?= htmlspecialchars($avis['pseudo'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span><?= $avis['type'] === 'souvenir' ? 'Souvenir' : 'Avis' ?></span>
                    <p><?= htmlspecialchars($avis['texte'], ENT_QUOTES, 'UTF-8') ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (empty($fiche['contributions'])): ?>
            <p>Aucun avis pour l'instant</p>
        <?php endif; ?>

        <!-- Avec popover, je peux ouvrir le formulaire et le fermer avec Échap sans JavaScript. -->
        <button type="button" class="btn" popovertarget="fenetre-avis">Laisser un avis</button>

        <div id="fenetre-avis" popover role="dialog" aria-labelledby="titre-avis">
            <button type="button" class="fermer-avis" popovertarget="fenetre-avis"
                    popovertargetaction="hide" aria-label="Fermer"><span class="croix-disque" aria-hidden="true"></span></button>
            <h2 id="titre-avis">Laisser un avis</h2>
            <!-- Le traitement de l’envoi sera ajouté dans contribution.js -->
            <form id="form-contribution" data-album-id="<?= (int) $album['id'] ?>" method="post">
                <fieldset>
                    <legend class="sr-only">Que veux-tu partager ?</legend>
                    <div class="choix-contribution">
                        <label>
                            <input class="sr-only" type="radio" name="type" value="avis" required>
                            <span>Avis</span>
                        </label>
                        <label>
                            <input class="sr-only" type="radio" name="type" value="souvenir" required>
                            <span>Souvenir</span>
                        </label>
                    </div>
                </fieldset>

                <div class="champ">
                    <label class="sr-only" for="texte-contribution">Ton message</label>
                    <textarea id="texte-contribution" name="texte" rows="7" placeholder="Écris ton avis ou ton souvenir…"
                              required minlength="10" maxlength="500"
                              aria-describedby="aide-contribution"></textarea>
                    <p class="aide" id="aide-contribution">De 10 à 500 caractères.</p>
                </div>

                <button type="submit" class="btn">Envoyer</button>
            </form>
        </div>
    </section>

    <!-- RG01 : les notes et les likes sont réservés aux membres. -->
    <div id="invitation-like" popover role="dialog" aria-labelledby="titre-like" aria-describedby="aide-like">
        <h2 id="titre-like">Connexion nécessaire</h2>
        <p id="aide-like">Pour noter ce disque ou aimer ce titre, connecte-toi ou crée un compte depuis « Se connecter » en haut de la page.</p>
        <button type="button" class="btn" popovertarget="invitation-like" popovertargetaction="hide" autofocus>
            Continuer ma visite
        </button>
    </div>
</article>
