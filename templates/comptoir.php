<?php // Vue : comptoir ?>
<div class="comptoir theme-sombre">

    <img class="comptoir__fond" src="/assets/img/decors/comptoir-1920.webp"
        srcset="/assets/img/decors/comptoir-960.webp 960w, /assets/img/decors/comptoir-1920.webp 1920w" sizes="100vw"
        width="1920" height="1080" alt="">

    <h1 class="visuellement-cache">Le comptoir</h1>

    <div class="panneau comptoir-panneau">
        <p class="vendeur-nom">Le vendeur</p>
        <p class="bulle-vendeur">« Bienvenue ! Je vais te guider. »</p>
        <form id="form-comptoir">
            <fieldset class="question">
                <legend>1. Tu viens pour…</legend>
                <input type="radio" name="mode" value="ecoute" id="mode-ecoute" required>
                <label for="mode-ecoute">Écoute <span class="choix-aide">Juste la musique</span></label>
                <input type="radio" name="mode" value="curieux" id="mode-curieux">
                <label for="mode-curieux">Curieux <span class="choix-aide">La musique et l'histoire des
                        artistes</span></label>
            </fieldset>

            <fieldset class="question">
                <legend>2. Ton humeur du moment ?</legend>
                <input type="radio" name="humeur" value="1" id="humeur-se-poser" required>
                <label for="humeur-se-poser">Se poser</label>
                <input type="radio" name="humeur" value="2" id="humeur-bosser">
                <label for="humeur-bosser">Bosser</label>
                <input type="radio" name="humeur" value="3" id="humeur-faire-la-fete">
                <label for="humeur-faire-la-fete">Faire la fête</label>
                <input type="radio" name="humeur" value="4" id="humeur-nostalgie">
                <label for="humeur-nostalgie">Nostalgie</label>
            </fieldset>

            <fieldset class="question">
                <legend>3. Tu as combien de temps ?</legend>
                <input type="radio" name="temps" value="rapide" id="temps-rapide" required>
                <label for="temps-rapide">Visite rapide</label>
                <input type="radio" name="temps" value="flanerie" id="temps-flanerie">
                <label for="temps-flanerie">Flânerie</label>
            </fieldset>

            <div class="actions">
                <button type="submit" class="btn">C'est parti</button>
                <button type="button" class="btn-secondaire" id="btn-connais-maison" hidden>Je connais la
                    maison</button>
                <p class="aide-reglages">Tes réponses restent modifiables dans la barre du haut.</p>
            </div>
        </form>
    </div>
</div>