<section class="compte">
    <button type="button" id="fermer-compte" hidden>Fermer</button>
    <p id="message-compte" role="status"></p>

    <h1 tabindex="-1">Mon compte</h1>

    <!-- Choix entre la connexion et l'inscription -->
    <div class="choix-compte">
        <button type="button" aria-controls="form-connexion">Se connecter</button>
        <button type="button" aria-controls="form-inscription">Créer un compte</button>
    </div>

    <!-- Formulaire de connexion -->
    <form id="form-connexion" method="post">
        <label for="email-connexion">E-mail</label>
        <input type="email" id="email-connexion" name="email" required>
        <label for="mdp-connexion">Mot de passe</label>
        <input type="password" id="mdp-connexion" name="mot_de_passe"
               autocomplete="current-password" required>
        <button type="submit" class="btn">Se connecter</button>
    </form>

    <!-- Formulaire d'inscription -->
    <form id="form-inscription" method="post" hidden>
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

    <!-- Espace personnel de l'utilisateur connecté -->
    <div id="espace-perso" hidden>

        <h2>Mon espace personnel</h2>

        <p>Bonjour <strong id="pseudo-utilisateur"></strong></p>

        <button type="button" class="btn-secondaire" id="deconnexion">Se déconnecter</button>
        <button type="button" id="supprimer-compte" aria-haspopup="dialog"
                aria-controls="confirmation-suppression">Supprimer mon compte</button>

        <!-- La confirmation s'ouvre avant toute demande de suppression. -->
        <dialog id="confirmation-suppression" aria-labelledby="titre-suppression"
                aria-describedby="aide-suppression">
            <h2 id="titre-suppression">Supprimer ton compte ?</h2>
            <p id="aide-suppression">Cette action est définitive.</p>
            <form id="form-suppression" method="post">
                <label for="mdp-suppression">Ton mot de passe</label>
                <input type="password" id="mdp-suppression" name="mot_de_passe"
                       autocomplete="current-password" aria-describedby="erreur-suppression" required>
                <p id="erreur-suppression" role="alert"></p>
                <button type="button" class="btn-secondaire" id="annuler-suppression" autofocus>Annuler</button>
                <button type="submit" class="btn" id="confirmer-suppression">Confirmer la suppression</button>
            </form>
        </dialog>
    </div>

</section>
