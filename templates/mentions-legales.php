<?php
/**
 * Vue : mentions légales (C8) – Joris Maurin
 * Utilise uniquement les styles de charte.css. Les données personnelles et les cookies
 * sont détaillés sur la page RGPD de Matéo (/rgpd) : on n'y revient pas ici.
 */
$contact = 'happydagba5@gmail.com'; // adresse de la responsable de la publication
?>
<article class="conteneur texte-long">
  <h1>Mentions légales</h1>

  <section aria-labelledby="ml-editeur">
    <h2 id="ml-editeur">Éditeur du site</h2>
    <p>
      Vinyland est un projet étudiant réalisé dans le cadre de la SAE 301
      « Développer des parcours utilisateur au sein d'un système d'information »,
      en BUT Métiers du Multimédia et de l'Internet (MMI), à l'IUT Clermont Auvergne – Université Clermont Auvergne.
    </p>
    <p>Il a été conçu et développé par :</p>
    <ul>
      <li>Happy Dagba, cheffe de groupe ;</li>
      <li>Annah Chantemesse ;</li>
      <li>Joris Maurin ;</li>
      <li>Kenan Zeybek ;</li>
      <li>Matéo Sabadel.</li>
    </ul>
  </section>

  <section aria-labelledby="ml-publication">
    <h2 id="ml-publication">Responsable de la publication</h2>
    <p>Happy Dagba, cheffe de groupe.</p>
  </section>

  <section aria-labelledby="ml-hebergeur">
    <h2 id="ml-hebergeur">Hébergeur</h2>
    <p>
      ALWAYSDATA, SARL au capital de 200 000 €,<br>
      91 rue du Faubourg Saint-Honoré, 75008 Paris,<br>
      immatriculée au RCS de Paris sous le numéro 492 893 490.<br>
      Site : <a href="https://www.alwaysdata.com">www.alwaysdata.com</a>
    </p>
  </section>

  <section aria-labelledby="ml-contact">
    <h2 id="ml-contact">Contact</h2>
    <p>Pour toute question sur le site, écrivez à Happy Dagba, responsable de la publication :</p>
    <address><a href="mailto:<?= htmlspecialchars($contact) ?>"><?= htmlspecialchars($contact) ?></a></address>
  </section>

  <section aria-labelledby="ml-credits">
    <h2 id="ml-credits">Propriété intellectuelle et crédits</h2>
    <ul>
      <li>Les textes sur les artistes et les disques ont été écrits par l'équipe, à partir des sources indiquées dans notre catalogue.</li>
      <li>
        Le logo, la charte graphique et les décors ont été réalisés par l'équipe.
        Les décors 3D (modélisés sous Blender) et une partie du code ont été produits avec l'aide d'outils d'intelligence artificielle.
      </li>
      <li>
        La musique et les pochettes appartiennent aux artistes et à leurs ayants droit.
        Elles ne sont pas copiées sur notre serveur : elles sont diffusées uniquement par le lecteur officiel de Spotify,
        et chaque disque renvoie vers sa page Spotify. Spotify est une marque de Spotify AB.
      </li>
      <li>
        Polices : Chunk Five (Meredith Mandel) et Hammersmith One (Sorkin Type Co.),
        sous licence SIL Open Font License 1.1.
      </li>
    </ul>
  </section>

  <section aria-labelledby="ml-vente">
    <h2 id="ml-vente">Absence de vente</h2>
    <p>
      Vinyland est une visite, pas une boutique : on n'y achète rien, il n'y a ni panier ni paiement.
      « Mon bac » sert seulement à garder les disques que l'on aime.
    </p>
  </section>

  <section aria-labelledby="ml-donnees">
    <h2 id="ml-donnees">Données personnelles</h2>
    <p>
      Ce que nous gardons sur vous, les cookies du lecteur Spotify et vos droits sont expliqués sur la page
      <a href="/rgpd">Données personnelles</a>.
    </p>
  </section>
</article>
