<?php // Vue : fiche du disque ?>
<?php if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__): ?>
    <!-- Aperçu direct dans XAMPP. Le gabarit commun charge déjà ces styles. -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../public/assets/css/charte.css">
    <link rel="stylesheet" href="../public/assets/css/musique.css">
<?php endif; ?>

<article class="fiche-disque">

    <!-- Présentation de l'album -->
    <div class="presentation-disque">

        <div class="pochette-disque">
        </div>

        <div class="informations-disque">
            <h1>Discovery</h1>
            <p>Daft Punk 2001</p>

            <!-- Une seule note par sélection, modifiable au clavier -->
            <div class="notation-disque">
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
            <div class="actions-disque">
             <button type="button" class="btn-like" aria-pressed="false">
                 ♡ J'aime
             </button>

             <button type="button" class="btn-bac">
                 + Mon bac
             </button>
               
             <?php include 'partials/bouton-spotify.php'; ?>
            </div>
        </div>

    </div>

    <!-- Emplacement du lecteur Spotify -->
    <div id="lecteur"></div>

    <!-- Liste des morceaux -->
    <section class="liste-titres">
        <h2>Liste des titres</h2>

        <ol>
            <li>
                <span>One More Time</span>
                <button type="button" class="btn-like"
                        aria-pressed="false"
                        aria-label="J'aime One More Time">
                    ♡
                </button>
            </li>

            <li>
                <span>Aerodynamic</span>
                <button type="button" class="btn-like"
                        aria-pressed="false"
                        aria-label="J'aime Aerodynamic">
                    ♡
                </button>
            </li>

            <li>
                <span>Digital Love</span>
                <button type="button" class="btn-like"
                        aria-pressed="false"
                        aria-label="J'aime Digital Love">
                    ♡
                </button>
            </li>

        </ol>
    </section>

</article>
