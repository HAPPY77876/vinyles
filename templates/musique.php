<?php // Vue : fiche du disque ?>

<article class="fiche-disque">

    <div class="presentation-disque">

        <div class="pochette-disque">
        </div>

        <div class="informations-disque">
            <h1>Discovery</h1>
            <p>Daft Punk 2001</p>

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

    <div id="lecteur"></div>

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
