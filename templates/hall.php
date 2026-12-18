<?php
/**
 * Vue : hall (F03, F04, RG05, RG08) – Joris Maurin
 *
 * Le décor est une image WebP rendue avec Blender (une vue fixe, deux tailles via srcset) ;
 * les portes, leurs noms et la porte Surprise restent en HTML/CSS par-dessus.
 *
 * Le visiteur choisit sa porte. La porte conseillée selon son humeur est mise en avant
 * (classe .porte--conseillee + badge), sans bloquer les autres portes (RG05).
 * La porte Surprise mène vers un album au hasard dans une autre porte (RG08).
 *
 * Le script en bas de page (module, api.js) :
 * - demande les portes à l'API avec l'humeur du visiteur (GET /api/portes?humeur=…)
 *   et met en avant la porte conseillée ;
 * - branche la porte Surprise sur GET /api/surprise et ouvre le disque tiré au hasard.
 * Sans JavaScript, les portes restent de simples liens vers /piece?porte=….
 *
 * Les portes viennent de la base : seules les portes publiées s'affichent, dans l'ordre choisi
 * dans l'administration. Une porte ajoutée ou dépubliée dans l'admin apparaît ou disparaît du hall.
 */
$portes = (new App\Repository\PorteRepository())->publiees();

// Petites accroches sous le nom des portes (elles ne sont pas dans la base).
// Une porte qui n'a pas d'accroche ici n'en affiche pas.
$accroches = [
    'pop'     => 'Boule disco et refrains',
    'rock'    => 'Amplis et affiches',
    'electro' => 'Néons et lasers',
    'rap'     => 'Béton et graffitis',
];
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
      <p class="bulle-vendeur__texte" id="conseil-vendeur" aria-live="polite">Choisis ta porte, ou laisse-toi surprendre.</p>
    </div>
  </div>

  <ul id="portes" class="portes">
    <?php foreach ($portes as $porte): ?>
    <?php $slug = $porte->getSlug(); ?>
    <li class="porte" data-porte="<?= htmlspecialchars($slug) ?>" style="--couleur-salle: <?= htmlspecialchars($porte->getCouleur()) ?>">
      <a class="porte__lien" href="/piece?porte=<?= urlencode($slug) ?>">
        <span class="porte__pastille" aria-hidden="true"></span>
        <span class="porte__cadre" aria-hidden="true">
          <span class="porte__piece"></span>
          <span class="porte__battant"><span class="porte__poignee"></span></span>
        </span>
        <span class="porte__texte">
          <span class="porte__nom"><span class="sr-only">Porte </span><?= htmlspecialchars($porte->getNom()) ?></span>
          <?php if (isset($accroches[$slug])): ?>
          <span class="porte__accroche"><?= htmlspecialchars($accroches[$slug]) ?></span>
          <?php endif; ?>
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

  <p class="hall__sortie">
    <a class="btn btn-secondaire" href="/caisse">Passer à la caisse</a>
  </p>
</section>

<script type="module">
  import * as api from '/assets/js/api.js';

  const bulle = document.querySelector('#conseil-vendeur');

  // Humeur du visiteur : ?humeur=… dans l'adresse, sinon les réglages gardés par le comptoir (vinyles_reglages)
  function humeurDuVisiteur() {
    const dansAdresse = new URLSearchParams(location.search).get('humeur');
    if (dansAdresse) return dansAdresse;
    try {
      return JSON.parse(localStorage.getItem('vinyles_reglages') || '{}')?.humeur ?? null;
    } catch (erreur) {
      return null;
    }
  }

  // F03, RG05 : la porte conseillée est mise en avant, les autres restent ouvertes
  async function montrerPorteConseillee() {
    const humeur = humeurDuVisiteur();
    if (!humeur) return;
    try {
      const { portes, porte_conseillee_id: idConseillee } = await api.portes(humeur);
      const conseillee = portes.find((porte) => porte.id === idConseillee);
      if (!conseillee) return;
      document.querySelectorAll('#portes .porte').forEach((li) => {
        li.classList.toggle('porte--conseillee', li.dataset.porte === conseillee.slug);
      });
      bulle.textContent = `Pour ton humeur, je te conseille la porte ${conseillee.nom}.`;
    } catch (erreur) {
      // sans conseil, le hall reste utilisable : toutes les portes sont des liens
    }
  }

  // F04, RG08 : un disque au hasard
  document.querySelector('#porte-surprise').addEventListener('click', async (evenement) => {
    evenement.preventDefault();
    try {
      const { album } = await api.surprise();
      location.href = album.lien;
    } catch (erreur) {
      bulle.textContent = erreur.message;
    }
  });

  montrerPorteConseillee();
</script>
