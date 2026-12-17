<?php
/**
 * Vue : hall (F03, F04, RG05, RG08) – Joris Maurin
 *
 * Le décor est une image WebP rendue avec Blender (une vue fixe, deux tailles via srcset) ;
 * les portes, leurs noms et la porte Surprise restent en HTML/CSS par-dessus.
 *
 * Le visiteur choisit sa porte. La porte conseillée selon son humeur est mise en avant
 * (classe .porte--conseillee + badge), sans bloquer les autres portes (RG05).
 * La porte Surprise mène vers un album au hasard dans une autre porte (RG08) :
 * son lien sera branché sur GET /api/surprise.
 *
 * Contenu d'exemple : $portes et $conseil seront remplacés par les vraies données (porte, humeur).
 *
 * @var array<int, array{slug:string, nom:string, accroche:string}>|null $portes
 * @var string|null $conseil  slug de la porte conseillée pour l'humeur du visiteur
 */
$portes ??= [
    ['slug' => 'pop',     'nom' => 'Pop',     'accroche' => 'Boule disco et refrains'],
    ['slug' => 'rock',    'nom' => 'Rock',    'accroche' => 'Amplis et affiches'],
    ['slug' => 'electro', 'nom' => 'Électro', 'accroche' => 'Néons et lasers'],
    ['slug' => 'rap',     'nom' => 'Rap',     'accroche' => 'Béton et graffitis'],
];
$conseil ??= 'electro'; // exemple : humeur « se poser »
?>
<section class="hall theme-sombre" aria-labelledby="hall-titre">
  <!-- Décor du hall : rendu 3D Blender, purement décoratif (alt vide). Les portes restent en HTML par-dessus. -->
  <img class="hall__fond"
       src="/assets/img/decors/hall-1920.webp"
       srcset="/assets/img/decors/hall-960.webp 960w, /assets/img/decors/hall-1920.webp 1920w"
       sizes="100vw" width="1920" height="1080" alt="" fetchpriority="high" decoding="async">

  <div class="hall__entete">
    <h1 id="hall-titre">Le hall</h1>
    <div class="bulle-vendeur">
      <span class="bulle-vendeur__avatar" aria-hidden="true"></span>
      <p class="bulle-vendeur__texte" id="conseil-vendeur">Pour ton humeur, je te conseille cette porte.</p>
    </div>
  </div>

  <ul id="portes" class="portes">
    <?php foreach ($portes as $porte): ?>
    <li class="porte<?= $porte['slug'] === $conseil ? ' porte--conseillee' : '' ?>" data-porte="<?= htmlspecialchars($porte['slug']) ?>">
      <a class="porte__lien" href="/piece?porte=<?= urlencode($porte['slug']) ?>">
        <span class="porte__pastille" aria-hidden="true"></span>
        <span class="porte__cadre" aria-hidden="true">
          <span class="porte__piece"></span>
          <span class="porte__battant"><span class="porte__poignee"></span></span>
        </span>
        <span class="porte__texte">
          <span class="porte__nom"><span class="sr-only">Porte </span><?= htmlspecialchars($porte['nom']) ?></span>
          <span class="porte__accroche"><?= htmlspecialchars($porte['accroche']) ?></span>
          <span class="badge badge--conseillee porte__badge">★ Conseillée pour ton humeur</span>
        </span>
      </a>
    </li>
    <?php endforeach; ?>

    <li class="porte-surprise" data-porte="surprise">
      <a id="porte-surprise" class="porte__lien" href="#">
        <span class="porte__pastille" aria-hidden="true"></span>
        <span class="porte__cadre" aria-hidden="true">
          <span class="porte__piece"></span>
          <span class="porte__battant"><span class="porte__point-interrogation">?</span><span class="porte__poignee"></span></span>
        </span>
        <span class="porte__texte">
          <span class="porte__nom"><span class="sr-only">Porte </span>Surprise</span>
          <span class="porte__accroche">Un disque au hasard, dans une autre porte</span>
        </span>
      </a>
    </li>
  </ul>
</section>
