<?php // Vue : compte
$csrf ??= '';
?>

<section class="compte">

    <h1>Mon compte</h1>

    <!-- Choix entre la connexion et l'inscription -->
    <div class="choix-compte">
        <button type="button" aria-controls="form-connexion">Se connecter</button>
        <button type="button" aria-controls="form-inscription">Créer un compte</button>
    </div>

    <!-- Formulaire de connexion -->
    <form id="form-connexion" method="post" action="/compte/connexion">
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

    <!-- Formulaire d'inscription -->
    <form id="form-inscription" method="post" action="/compte/inscription">
        <?= $csrf ?>

        <label for="pseudo">Pseudo</label>
        <input type="text" id="pseudo" name="pseudo"
            minlength="3" maxlength="20" required>

        <label for="email-inscription">E-mail</label>
        <input type="email" id="email-inscription" name="email" autocomplete="email" required>

        <label for="mdp-inscription">Mot de passe</label>
        <input type="password" id="mdp-inscription" name="mot_de_passe"
               minlength="8" pattern=".*[0-9].*" required autocomplete="new-password"
               aria-describedby="aide-inscription">
        <small id="aide-inscription">8 caractères minimum, dont 1 chiffre</small>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation"
               minlength="8" required autocomplete="new-password"
               aria-describedby="aide-inscription erreur-confirmation">
        <p id="erreur-confirmation" role="status"></p>

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

</section>
