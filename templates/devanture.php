<?php // Vue : devanture ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../public/assets/css/devanture.css">
<main class="devanture theme-sombre">

    <h1 class="enseigne">
        <img src="assets/img/logo/logo.webp" alt="" width="420" height="219">
        <span class="visuellement-cache">Vinyland</span>
    </h1>


    <section class="accueil panneau" aria-labelledby="titre-accueil">
        <h2 id="titre-accueil">Bienvenue chez Vinyland</h2>
        <p class="accroche">Un disquaire où l'on fouille les bacs comme avant.<br>Clique sur la porte pour entrer.</p>
        <a class="lien-maison" href="hall.php">Je connais la maison → aller au hall</a>
    </section>


    <section class="vitrine panneau" id="panneau-vitrine" aria-labelledby="titre-vitrine">
        <h2 id="titre-vitrine"> En vitrine</h2>
        <p class="sous-titre">Les albums les plus aimés</p>
        <ul id="vitrine" tabindex="0" aria-labelledby="titre-vitrine">
            <li class="carte-album" data-album-id="1">
                <img src="asset/img/pochettes/test.webp" alt="Pochette de Album test 1" width="300" height="300">
                <h3>Album test 1</h3>
                <p> Artiste 1 · ♥ 12 </p>
            </li>
            <li class="carte-album" data-album-id="2">
                <img src="assets/img/pochettes/test.webp" alt="Pochette de Album test 2" width="300" height="300">
                <h3>Album test 2</h3>
                <p>Artiste 2 · ♥ 9</p>
            </li>
            <li class="carte-album" data-album-id="3">
                <img src="assets/img/pochettes/test.webp" alt="Pochette de Album test 3" width="300" height="300">
                <h3>Album test 3</h3>
                <p>Artiste 3 · ♥ 9</p>
            </li>
            <li class="carte-album" data-album-id="4">
                <img src="assets/img/pochettes/test.webp" alt="Pochette de Album test 4" width="300" height="300">
                <h3>Album test 4</h3>
                <p>Artiste 4 · ♥ 9</p>
            </li>
        </ul>
        <p id="vitrine-vide" hidden>La vitrine se remplit avec vos notes. Entrez découvrir les bacs !</p>
    </section>


<div class="points">
    <a class="btn bouton-entrer" href="comptoir.php">Entrer</a>
    <a class="btn-secondaire lien-vitrine" href="#panneau-vitrine">La vitrine</a>
</div>

<a class="lien-discret" href="compte.php">Se connecter</a>

<p class="aide-360">Glisse pour regarder autour de toi</p>

</main>