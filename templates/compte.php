<?php // Vue : compte
$csrf ??= '';
?>

<section class="compte">

    <h1>Mon compte</h1>

    <!-- Choix entre la connexion et l'inscription -->
    <div class="choix-compte">
        <button type="button">Se connecter</button>
        <button type="button">Créer un compte</button>
    </div>

    <!-- Formulaire de connexion -->
    <form method="post" action="/compte/connexion">
        <?= $csrf ?>

        <label for="email-connexion">E-mail</label>
        <input type="email" id="email-connexion" name="email" required>
        <label for="mdp-connexion">Mot de passe</label>
        <input type="password" id="mdp-connexion" name="mot_de_passe" minlength="8" pattern=".*[0-9].*" required aria-describedby="aide-connexion">
        <small id="aide-connexion">
            8 caractères minimum, dont 1 chiffre
        </small>
        <button type="submit" class="btn">Se connecter</button>
    </form>

</section>
