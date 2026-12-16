<?php
/**
 * Vue : hall (F03) – Joris Maurin
 *
 * Le visiteur choisit sa porte.
 *
 * Contenu d'exemple : $portes sera remplacé par les vraies données (porte).
 *
 * @var array<int, array{slug:string, nom:string, accroche:string}>|null $portes
 */
$portes ??= [
    ['slug' => 'pop',     'nom' => 'Pop',     'accroche' => 'Boule disco et refrains'],
    ['slug' => 'rock',    'nom' => 'Rock',    'accroche' => 'Amplis et affiches'],
    ['slug' => 'electro', 'nom' => 'Électro', 'accroche' => 'Néons et lasers'],
    ['slug' => 'rap',     'nom' => 'Rap',     'accroche' => 'Béton et graffitis'],
];
?>
<section class="hall theme-sombre" aria-labelledby="hall-titre">
  <div class="hall__entete">
    <h1 id="hall-titre">Le hall</h1>
    <div class="bulle-vendeur">
      <span class="bulle-vendeur__avatar" aria-hidden="true"></span>
      <p class="bulle-vendeur__texte" id="conseil-vendeur">Pour ton humeur, je te conseille cette porte.</p>
    </div>
  </div>

  <ul id="portes" class="portes">
    <?php foreach ($portes as $porte): ?>
    <li class="porte" data-porte="<?= htmlspecialchars($porte['slug']) ?>">
      <a class="porte__lien" href="/piece?porte=<?= urlencode($porte['slug']) ?>">
        <span class="porte__pastille" aria-hidden="true"></span>
        <span class="porte__cadre" aria-hidden="true">
          <span class="porte__piece"></span>
          <span class="porte__battant"><span class="porte__poignee"></span></span>
        </span>
        <span class="porte__texte">
          <span class="porte__nom"><span class="sr-only">Porte </span><?= htmlspecialchars($porte['nom']) ?></span>
          <span class="porte__accroche"><?= htmlspecialchars($porte['accroche']) ?></span>
        </span>
      </a>
    </li>
    <?php endforeach; ?>

  </ul>
</section>
