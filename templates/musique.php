<?php
// Vue : fiche du disque
// Données du catalogue pour l’aperçu, en attendant les pistes fournies par le serveur.
$pistes ??= [
    ['titre' => 'One More Time', 'duree' => '5:20', 'spotify_id' => '0DiWol3AO6WpXZgp0goxAV'],
];
?>
<?php if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__): ?>
    <!-- Aperçu direct dans XAMPP. Le gabarit commun charge déjà ces styles. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../public/assets/css/charte.css">
    <link rel="stylesheet" href="../public/assets/css/musique.css">
<?php endif; ?>

<!-- Identifiants de démonstration en attendant les données de l’album. -->
<article class="fiche-disque theme-sombre" data-album-id="1">
    <a class="retour-disque" href="/hall" aria-label="Retour au hall"><span class="croix-disque" aria-hidden="true"></span></a>
    <form method="dialog" class="fermeture-disque">
        <button type="submit" aria-label="Fermer la fiche"><span class="croix-disque" aria-hidden="true"></span></button>
    </form>

    <!-- Présentation de l'album -->
    <div class="presentation-disque">

        <div class="visuel-disque">
            <!-- Pochette provisoire inspirée de la maquette -->
            <div class="pochette-disque" role="img" aria-label="Pochette de One More Time, Daft Punk">
                <span aria-hidden="true">One More Time</span>
            </div>
            <!-- Identifiant Spotify du 45 tours à fournir par le serveur pour lecteur.js -->
            <div id="lecteur" data-album-id="1" data-spotify-id=""></div>
        </div>

        <div class="informations-disque">
            <h1>One More Time</h1>
            <p class="infos-album curieux-seulement"><strong>Daft Punk</strong> <span>2000</span> <span>Électro</span></p>

            <!-- Une seule note par sélection, modifiable au clavier -->
            <div class="notation-disque curieux-seulement">
                <fieldset class="note-disque">
                    <legend class="sr-only">Ta note</legend>
                    <div class="etoiles-disque">
                        <input class="sr-only" type="radio" name="note" id="note-1" value="1">
                        <label for="note-1"><span class="sr-only">1 sur 5</span></label>
                        <input class="sr-only" type="radio" name="note" id="note-2" value="2">
                        <label for="note-2"><span class="sr-only">2 sur 5</span></label>
                        <input class="sr-only" type="radio" name="note" id="note-3" value="3">
                        <label for="note-3"><span class="sr-only">3 sur 5</span></label>
                        <input class="sr-only" type="radio" name="note" id="note-4" value="4">
                        <label for="note-4"><span class="sr-only">4 sur 5</span></label>
                        <input class="sr-only" type="radio" name="note" id="note-5" value="5">
                        <label for="note-5"><span class="sr-only">5 sur 5</span></label>
                    </div>
                </fieldset>
                <!-- Moyenne fictive en attendant les données -->
                <p class="moyenne-disque">Moyenne 4,3/5</p>
            </div>

            <!-- Actions de l'utilisateur -->
            <div class="actions-disque curieux-seulement">
                <button type="button" class="btn-like btn-secondaire" popovertarget="invitation-like" aria-pressed="false">
                    ♡ J'aime
                </button>

                <button type="button" class="btn-bac btn" data-album-id="1" aria-label="Ajouter à Mon bac">
                    + Mon bac
                </button>

                <?php include 'partials/bouton-spotify.php'; ?>
            </div>
        </div>

    </div>

    <!-- Les liens fonctionnent aussi au clavier et sans JavaScript. -->
    <nav class="rubriques-disque curieux-seulement" aria-label="Dans cet album">
        <a href="#titres">Titre</a>
        <a href="#artiste" class="curieux-seulement">L’artiste</a>
        <a href="#album" class="curieux-seulement">L’album</a>
        <a href="#avis">Avis (2)</a>
    </nav>

    <!-- Un seul morceau par 45 tours (RG03) -->
    <section class="liste-titres curieux-seulement" id="titres" tabindex="-1">
        <h2>Le titre</h2>
        <ol>
            <?php foreach ($pistes as $piste): ?>
                <?php $titrePiste = htmlspecialchars($piste['titre'], ENT_QUOTES, 'UTF-8'); ?>
                <li data-spotify-id="<?= htmlspecialchars($piste['spotify_id'], ENT_QUOTES, 'UTF-8') ?>">
                    <span><?= $titrePiste ?></span>
                    <small><?= htmlspecialchars($piste['duree'], ENT_QUOTES, 'UTF-8') ?></small>
                    <button type="button" class="btn-like"
                            <?php if (isset($piste['id'])): ?>data-piste-id="<?= (int) $piste['id'] ?>"<?php endif; ?>
                            popovertarget="invitation-like" aria-pressed="false" aria-label="J'aime <?= $titrePiste ?>">♡</button>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <!-- Histoire de l'artiste et de l'album -->
    <div class="histoire-disque curieux-seulement">
        <section id="artiste" tabindex="-1">
            <h2>Daft Punk</h2>
            <p>Thomas Bangalter et Guy-Manuel de Homem-Christo forment Daft Punk à Paris. Les casques de robots deviennent leur signe distinctif à l’époque de Discovery. Le duo se sépare en 2021.</p>
        </section>
        <section id="album" tabindex="-1">
            <h2>L’histoire de l’album</h2>
            <p>Sorti en 2000, One More Time annonce Discovery, qui paraît l’année suivante. La voix de Romanthony, transformée par les effets, donne au refrain son timbre si particulier.</p>
        </section>
    </div>

    <!-- Avis et souvenirs des utilisateurs -->
    <section class="avis-disque curieux-seulement" id="avis" tabindex="-1">

        <h2>Avis et souvenirs</h2>

        <ul id="avis-publies">

            <li class="avis">
                <h3>Lucas <span>Avis</span></h3>
                <p>Un album que je pourrais écouter en boucle.</p>
            </li>

            <li class="souvenir">
                <h3>Emma <span>Souvenir</span></h3>
                <p>Mon premier vinyle, offert pour mes 18 ans.</p>
            </li>

        </ul>

        <!-- Avec popover, je peux ouvrir le formulaire et le fermer avec Échap sans JavaScript. -->
        <button type="button" class="btn" popovertarget="fenetre-avis">Laisser un avis</button>

        <div id="fenetre-avis" popover role="dialog" aria-labelledby="titre-avis">
            <button type="button" class="fermer-avis" popovertarget="fenetre-avis"
                    popovertargetaction="hide" aria-label="Fermer"><span class="croix-disque" aria-hidden="true"></span></button>
            <h2 id="titre-avis">Laisser un avis</h2>
            <!-- Le traitement de l’envoi sera ajouté dans contribution.js -->
            <form id="form-contribution" data-album-id="1" method="post">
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

    <!-- RG01 : tant que la connexion n’est pas branchée, la fiche est en mode visiteur. -->
    <div id="invitation-like" popover role="dialog" aria-labelledby="titre-like" aria-describedby="aide-like">
        <h2 id="titre-like">Tu aimes ce titre ?</h2>
        <p id="aide-like">Pour aimer ce titre, connecte-toi ou crée un compte depuis « Se connecter » en haut de la page.</p>
        <button type="button" class="btn" popovertarget="invitation-like" popovertargetaction="hide" autofocus>
            Continuer ma visite
        </button>
    </div>
</article>
