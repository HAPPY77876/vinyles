<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\Auth;
use App\Core\ErreurApi;
use App\Core\Router;
use App\Model\Album;
use App\Model\Bac;
use App\Model\Contribution;
use App\Model\Utilisateur;
use App\Repository\AlbumRepository;
use App\Repository\BacRepository;
use App\Repository\ContributionRepository;
use App\Repository\HumeurRepository;
use App\Repository\NoteRepository;
use App\Repository\PisteRepository;
use App\Repository\UtilisateurRepository;

/**
 * Routes réservées aux membres connectés (RG01) : Mon bac, notes, likes, contributions et compte.
 * Sans connexion, chaque route répond 401.
 */
final class MembreApi
{
    // -----------------------------------------------------------------
    // Mon bac (F07, RG10)
    // -----------------------------------------------------------------

    /** GET /api/bac */
    public static function lireBac(): array
    {
        return ['bac' => self::bacVersTableau(self::bac(self::membre()))];
    }

    /** POST /api/bac  { album_id } */
    public static function ajouterAuBac(): array
    {
        $membre = self::membre();
        $album  = self::albumPublie((int) (Router::corps()['album_id'] ?? 0));

        // Le modèle Bac applique RG10 : 422 si le disque y est déjà
        $bac = self::bac($membre);
        $bac->ajouterAlbum($album);
        (new BacRepository())->ajouter($membre->getId(), $album->getId());

        return ['bac' => self::bacVersTableau(self::bac($membre))];
    }

    /** DELETE /api/bac  { album_id } */
    public static function retirerDuBac(): array
    {
        $membre = self::membre();
        (new BacRepository())->retirer($membre->getId(), (int) (Router::corps()['album_id'] ?? 0));
        return ['bac' => self::bacVersTableau(self::bac($membre))];
    }

    /**
     * POST /api/bac/fusion  { album_ids: [4, 7] } (RG10)
     * À la connexion, le bac gardé dans le navigateur rejoint le compte. Les doublons sont ignorés.
     */
    public static function fusionnerBac(): array
    {
        $membre = self::membre();
        $ids = Router::corps()['album_ids'] ?? [];
        if (!is_array($ids)) {
            throw new ErreurApi('album_ids doit être une liste.', 422);
        }

        $bacs = new BacRepository();
        foreach ((new AlbumRepository())->publiesParIds(array_slice($ids, 0, 50)) as $album) {
            $bacs->ajouter($membre->getId(), $album->getId());
        }
        return ['bac' => self::bacVersTableau(self::bac($membre))];
    }

    // -----------------------------------------------------------------
    // Notes et likes (F08, F09)
    // -----------------------------------------------------------------

    /** PUT /api/albums/{id}/note  { valeur: 1 à 5 } (RG11 : une note par disque, modifiable) */
    public static function noter(array $p): array
    {
        $membre = self::membre();
        $album  = self::albumPublie((int) $p['id']);

        // Le modèle Note vérifie la valeur : 422 si elle n'est pas entre 1 et 5
        $note  = $membre->noter($album, (int) (Router::corps()['valeur'] ?? 0));
        $notes = new NoteRepository();
        $notes->enregistrer($note);
        $resume = $notes->resume($album->getId());

        return [
            'ma_note'      => $note->getValeur(),
            'note_moyenne' => $resume['moyenne'],
            'nombre_notes' => $resume['nombre'],
        ];
    }

    /** POST /api/pistes/{id}/like (RG20 : un clic like, un second clic retire le like) */
    public static function liker(array $p): array
    {
        $membre = self::membre();
        $pistes = new PisteRepository();
        $piste  = $pistes->trouverPubliee((int) $p['id']);
        if ($piste === null) {
            throw new ErreurApi('Ce titre n\'existe pas.', 404);
        }

        $like = $membre->likerPiste($piste);
        $likee = $pistes->basculerLike($like['utilisateur_id'], $like['piste_id']);

        return ['piste_id' => $piste->getId(), 'likee' => $likee, 'nombre_likes' => $pistes->nombreLikes($piste->getId())];
    }

    // -----------------------------------------------------------------
    // Contributions (F10, F13)
    // -----------------------------------------------------------------

    /** POST /api/contributions  { album_id, type: avis|souvenir, texte } (RG12, RG14) */
    public static function contribuer(): array
    {
        $membre = self::membre();
        $d      = Router::corps();
        $album  = self::albumPublie((int) ($d['album_id'] ?? 0));

        $contributions = new ContributionRepository();
        if (!$membre->peutContribuer($contributions->compterAujourdhui($membre->getId()))) {
            throw new ErreurApi('Tu as déjà envoyé ' . Utilisateur::AVIS_MAX_PAR_JOUR . ' avis aujourd\'hui. Reviens demain !', 429);
        }

        // Le modèle Contribution vérifie le type et la longueur du texte (422 sinon)
        $contribution = new Contribution(null, $membre->getId(), $album->getId(), (string) ($d['type'] ?? ''), (string) ($d['texte'] ?? ''));
        $id = $contributions->creer($contribution);

        return [
            'contribution' => $contributions->trouverParId($id),
            'message'      => 'Merci ! Ton texte sera visible après validation.',
        ];
    }

    /** GET /api/moi/contributions (F13 : suivre ses avis, avec le motif en cas de refus, RG13) */
    public static function mesContributions(): array
    {
        return ['contributions' => (new ContributionRepository())->parAuteur(self::membre()->getId())];
    }

    // -----------------------------------------------------------------
    // Compte (F02, F13, CF5)
    // -----------------------------------------------------------------

    /** PUT /api/moi/preferences  { mode, humeur_id, temps } (null = pas de préférence) */
    public static function preferences(): array
    {
        $membre = self::membre();
        $d      = Router::corps();

        $mode = $d['mode'] ?? null;
        if ($mode !== null && !in_array($mode, ['ecoute', 'curieux'], true)) {
            throw new ErreurApi('Le mode doit être « ecoute » ou « curieux ».', 422);
        }
        $temps = $d['temps'] ?? null;
        if ($temps !== null && !in_array($temps, ['rapide', 'flanerie'], true)) {
            throw new ErreurApi('Le temps doit être « rapide » ou « flanerie ».', 422);
        }
        $humeurId = isset($d['humeur_id']) ? (int) $d['humeur_id'] : null;
        if ($humeurId !== null && (new HumeurRepository())->trouverParId($humeurId) === null) {
            throw new ErreurApi('Cette humeur n\'existe pas.', 422);
        }

        $utilisateurs = new UtilisateurRepository();
        $utilisateurs->enregistrerPreferences($membre->getId(), $mode, $humeurId, $temps);

        return ['utilisateur' => Utilisateur::depuisLigne($utilisateurs->trouverParId($membre->getId()))];
    }

    /**
     * DELETE /api/moi  { mot_de_passe } (CF5 : droit à l'effacement)
     * Le mot de passe est redemandé pour éviter une suppression par erreur.
     */
    public static function supprimerCompte(): array
    {
        $membre = self::membre();
        if (!$membre->verifierMotDePasse((string) (Router::corps()['mot_de_passe'] ?? ''))) {
            throw new ErreurApi('Mot de passe incorrect.', 403);
        }
        (new UtilisateurRepository())->supprimer($membre->getId());
        Auth::deconnecter();
        return ['ok' => true, 'message' => 'Ton compte et tes données ont été supprimés.'];
    }

    // -----------------------------------------------------------------

    /** Le membre connecté (401 sinon). */
    private static function membre(): Utilisateur
    {
        return Utilisateur::depuisLigne(Auth::exigerConnexion());
    }

    private static function albumPublie(int $id): Album
    {
        $album = (new AlbumRepository())->publiesParIds([$id])[0] ?? null;
        if ($album === null) {
            throw new ErreurApi('Ce disque n\'existe pas.', 404);
        }
        return $album;
    }

    /** Le bac du membre, rempli depuis la base. */
    private static function bac(Utilisateur $membre): Bac
    {
        $bac = new Bac($membre);
        $ids = (new BacRepository())->idsAlbums($membre->getId());
        $albums = [];
        foreach ((new AlbumRepository())->publiesParIds($ids) as $album) {
            $albums[$album->getId()] = $album;
        }
        foreach ($ids as $id) { // garde l'ordre : le plus récent d'abord
            if (isset($albums[$id])) {
                $bac->ajouterAlbum($albums[$id]);
            }
        }
        return $bac;
    }

    private static function bacVersTableau(Bac $bac): array
    {
        return [
            'nombre' => $bac->compter(),
            'albums' => array_map(
                fn(Album $album) => $album->versTableau('ecoute') + ['lien' => '/musique?album=' . $album->getId()],
                $bac->getAlbums()
            ),
        ];
    }
}