<?php // Vue : compte
$csrf ??= '';
?>

<section class="compte">
    <button type="button" id="fermer-compte" hidden>Fermer</button>
    <p>Mode démo. Utilise des données fictives.</p>
    <p id="message-compte" role="status"></p>

    <h1 tabindex="-1">Mon compte</h1>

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
        <input type="password" autocomplete="off" id="mdp-connexion" name="mot_de_passe" minlength="8" pattern=".*[0-9].*" required aria-describedby="aide-connexion">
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
               minlength="8" pattern=".*[0-9].*" required autocomplete="off"
               aria-describedby="aide-inscription">
        <small id="aide-inscription">8 caractères minimum, dont 1 chiffre</small>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation" name="confirmation"
               minlength="8" required autocomplete="off"
               aria-describedby="aide-inscription erreur-confirmation">
        <p id="erreur-confirmation" role="status"></p>

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

    <!-- Espace personnel de l'utilisateur connecté -->
    <div id="espace-perso" hidden>

        <h2>Mon espace personnel</h2>

        <p>Bonjour <strong id="pseudo-utilisateur">Matéo</strong></p>

        <h3>Mes avis et souvenirs</h3>

        <ul id="mes-contributions">
            <li>
                <h4>Avis sur One More Time</h4>
                <p>Un morceau que je pourrais écouter en boucle.</p>
                <span class="statut-valide">Validé</span>
            </li>

            <li>
                <h4>Souvenir de Veridis Quo</h4>
                <p>Ce morceau me rappelle les trajets en voiture avec mon père.</p>
                <span class="statut-attente">En attente</span>
            </li>

            <li>
                <h4>Avis sur One More Time</h4>
                <p>Une musique incroyable.</p>
                <span class="statut-refuse">Refusé</span>
                <p>Motif du refus : avis en double.</p>
            </li>
        </ul>

        <button type="button" class="btn-secondaire" id="deconnexion">Se déconnecter</button>
        <button type="button" id="supprimer-compte" aria-haspopup="dialog"
                aria-controls="confirmation-suppression">Supprimer mon compte</button>

        <!-- La confirmation s'ouvre avant toute demande de suppression. -->
        <dialog id="confirmation-suppression" aria-labelledby="titre-suppression"
                aria-describedby="aide-suppression">
            <h2 id="titre-suppression">Supprimer ton compte ?</h2>
            <p id="aide-suppression">Cette action est définitive.</p>
            <button type="button" class="btn-secondaire" id="annuler-suppression" autofocus>Annuler</button>
            <button type="button" class="btn" id="confirmer-suppression">Confirmer la suppression</button>
        </dialog>
    </div>

</section>
