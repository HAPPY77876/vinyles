<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\Auth;
use App\Core\ErreurApi;
use App\Core\Router;
use App\Model\Contribution;
use App\Model\Utilisateur;
use App\Repository\ContributionRepository;
use App\Repository\StatistiqueRepository;

/**
 * Back-office (cahier technique, 6.5) : tableau de bord, modération et visites.
 * Chaque route vérifie d'abord le rôle admin (RG17 : 401 ou 403 sinon).
 */
final class AdminApi
{
    /** GET /api/admin/stats (A2) */
    public static function stats(): array
    {
        Auth::exigerRole('admin');
        return ['stats' => (new StatistiqueRepository())->tableauDeBord()];
    }

    /** GET /api/admin/contributions?statut=en_attente (A4) */
    public static function contributions(): array
    {
        Auth::exigerRole('admin');
        $statut = $_GET['statut'] ?? Contribution::EN_ATTENTE;
        if (!in_array($statut, [Contribution::EN_ATTENTE, Contribution::VALIDEE, Contribution::REFUSEE], true)) {
            throw new ErreurApi('Le statut doit être en_attente, validee ou refusee.', 422);
        }
        $contributions = new ContributionRepository();
        return [
            'statut'        => $statut,
            'compteurs'     => $contributions->compterParStatut(),
            'contributions' => $contributions->parStatut($statut),
        ];
    }

    /**
     * PATCH /api/admin/contributions/{id}  { action: 'valider' } ou { action: 'refuser', motif } (A4, RG13)
     * Sans recharger la page : la réponse contient la contribution mise à jour.
     */
    public static function moderer(array $p): array
    {
        $admin = Utilisateur::depuisLigne(Auth::exigerRole('admin'));
        $d     = Router::corps();

        $contributions = new ContributionRepository();
        $contribution  = $contributions->trouverParId((int) $p['id']);
        if ($contribution === null) {
            throw new ErreurApi('Contribution introuvable.', 404);
        }

        // Le modèle Contribution vérifie le rôle (RG17) et le motif obligatoire du refus (RG13) : 422 sinon
        match ($d['action'] ?? '') {
            'valider' => $contribution->valider($admin),
            'refuser' => $contribution->refuser($admin, (string) ($d['motif'] ?? '')),
            default   => throw new ErreurApi('L\'action doit être « valider » ou « refuser ».', 422),
        };
        $contributions->enregistrerModeration($contribution);

        return ['contribution' => $contribution];
    }

    /** GET /api/admin/visites (A5) : les visites anonymes, sans lien avec un compte (CF5). */
    public static function visites(): array
    {
        Auth::exigerRole('admin');
        return ['visites' => (new StatistiqueRepository())->visites()];
    }

    /** GET /api/admin/visites/{id} (A5) : le parcours d'une visite, sans aucun lien avec un compte (CF5). */
    public static function visite(array $p): array
    {
        Auth::exigerRole('admin');
        $visite = (new StatistiqueRepository())->detailVisite((int) $p['id']);
        if ($visite === null) {
            throw new ErreurApi('Visite introuvable.', 404);
        }
        return ['visite' => $visite];
    }
}