<?php // Back-office : connexion (A1). Le serveur vérifie ensuite le rôle admin à chaque page et à chaque route (RG17). ?>
<section class="admin-connexion panneau" aria-labelledby="titre-connexion">
  <h1 id="titre-connexion">Connexion au back-office</h1>
  <form id="form-admin-connexion" novalidate>
    <div class="champ">
      <label for="admin-email">E-mail</label>
      <input id="admin-email" name="email" type="email" autocomplete="username" required>
    </div>
    <div class="champ">
      <label for="admin-mdp">Mot de passe</label>
      <input id="admin-mdp" name="mot_de_passe" type="password" autocomplete="current-password" required>
    </div>
    <p id="admin-message" role="alert" hidden></p>
    <button type="submit" class="btn">Se connecter</button>
  </form>
  <p><a href="/hall">Retourner au magasin</a></p>
</section>