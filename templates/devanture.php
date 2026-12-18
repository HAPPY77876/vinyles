<?php // Vue : devanture ?>
<div class="devanture theme-sombre">

    <img class="devanture__fond" src="/assets/img/decors/devanture-1920.webp"
        srcset="/assets/img/decors/devanture-960.webp 960w, /assets/img/decors/devanture-1920.webp 1920w" sizes="100vw"
        width="1920" height="1080" alt="">

    <h1 class="enseigne">
        <img src="/assets/img/logo.webp" alt="" width="420" height="219">
        <span class="visuellement-cache">Vinyland</span>
    </h1>


    <section class="accueil panneau" aria-labelledby="titre-accueil">
        <h2 id="titre-accueil">Bienvenue chez Vinyland</h2>
        <p class="accroche">Un disquaire où l'on fouille les bacs comme avant.<br>Clique sur la porte pour entrer.</p>
        <a class="lien-maison" href="/hall">Je connais la maison → aller au hall</a>
    </section>


    <section class="vitrine panneau" id="panneau-vitrine" aria-labelledby="titre-vitrine">
        <h2 id="titre-vitrine"> En vitrine</h2>
        <p class="sous-titre">Les albums les mieux notés</p>
        <ul id="vitrine" tabindex="0" aria-labelledby="titre-vitrine">
        </ul>
        <p id="vitrine-vide" hidden>La vitrine se remplit avec vos notes. Entrez découvrir les bacs !</p>
    </section>


    <div class="points">
        <a class="btn bouton-entrer" href="/comptoir">Entrer</a>
        <a class="btn-secondaire lien-vitrine" href="#panneau-vitrine">La vitrine</a>
    </div>

</div>