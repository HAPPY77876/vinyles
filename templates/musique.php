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

    <!-- Histoire de l'artiste et de l'album -->
    <section class="histoire-disque curieux-seulement">

        <h2>À propos de l'artiste</h2>
        <p>Biographie de Daft Punk</p>

        <h2>L'histoire de l'album</h2>
        <p>Histoire de Discovery</p>

    </section>

    <!-- Avis et souvenirs des utilisateurs -->
    <section class="avis-disque">

        <h2>Avis et souvenirs</h2>

        <ul id="avis-publies">

            <li class="avis">
                <h3>Lucas</h3>
                <p>Un album que je pourrais écouter en boucle.</p>
            </li>

            <li class="souvenir">
                <h3>Emma</h3>
                <p>Mon premier vinyle, offert pour mes 18 ans.</p>
            </li>

        </ul>

        <!-- Avec popover, je peux ouvrir le formulaire et le fermer avec Échap sans JavaScript. -->
        <button type="button" class="btn" popovertarget="fenetre-avis">Laisser un avis</button>

        <div id="fenetre-avis" popover role="dialog" aria-labelledby="titre-avis">
            <button type="button" class="fermer-avis" popovertarget="fenetre-avis"
                    popovertargetaction="hide" aria-label="Fermer">×</button>
            <h2 id="titre-avis">Laisser un avis</h2>
            <!-- Le traitement de l’envoi sera ajouté dans contribution.js -->
            <form id="form-contribution" method="post">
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

</article>
