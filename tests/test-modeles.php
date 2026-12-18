<?php
// Tests des classes métier : chaque ligne vérifie une règle de gestion. Lancer : php tests/test-modeles.php
declare(strict_types=1);

require dirname(__DIR__) . '/src/Core/Autoloader.php';
App\Core\Autoloader::enregistrer();

use App\Core\Database;
use App\Model\{Album, Artiste, Bac, Contribution, Evenement, Piste, Porte, TypeEvenement, Utilisateur, Visite};

$pdo = Database::getInstance()->getConnexion();
$ok = 0; $ko = 0;
function verifier(string $nom, bool $condition): void
{
    global $ok, $ko;
    $condition ? $ok++ : $ko++;
    echo ($condition ? 'OK  ' : 'KO  ') . $nom . "\n";
}
function refuse(callable $action): bool
{
    try { $action(); return false; } catch (DomainException) { return true; }
}

// Porte + artistes depuis la base
$porte = Porte::depuisLigne($pdo->query("SELECT * FROM porte WHERE slug = 'electro'")->fetch());
$artistes = array_map([Artiste::class, 'depuisLigne'], $pdo->query('SELECT * FROM artiste WHERE porte_id = 3')->fetchAll());
$porte->setArtistes($artistes);
verifier('Porte Électro : 5 artistes, Daft Punk au bac 1', count($porte->getArtistes()) === 5 && $porte->getArtistes()[0]->getNom() === 'Daft Punk');
verifier('RG16 : porte avec artistes non supprimable', !$porte->estSupprimable());

// Album + humeur + piste
$ligne = $pdo->query('SELECT a.*, h.libelle AS humeur_libelle, h.porte_conseillee_id AS humeur_porte_conseillee_id
                      FROM album a JOIN humeur h ON h.id = a.humeur_id WHERE a.id = 21')->fetch();
$album = Album::depuisLigne($ligne);
$album->setPistes([Piste::depuisLigne($pdo->query('SELECT * FROM piste WHERE album_id = 21')->fetch())]);
$album->setArtiste($artistes[0]);
verifier('Album 21 : One More Time, humeur Nostalgie', $album->getTitre() === 'One More Time' && $album->getHumeur()->getLibelle() === 'Nostalgie');
verifier('Lien Spotify du titre', $album->getLienSpotify() === 'https://open.spotify.com/track/0DiWol3AO6WpXZgp0goxAV');
verifier('RG15 : album complet publiable', $album->estPubliable());
verifier('RG06 : mode écoute sans histoire', !isset($album->versTableau('ecoute')['histoire']));
verifier('RG06 : mode curieux avec histoire et biographie', isset($album->versTableau('curieux')['histoire'], $album->versTableau('curieux')['artiste']['biographie']));
$sansPiste = Album::depuisLigne($ligne);
verifier('RG15 : album sans piste non publiable', !$sansPiste->estPubliable() && refuse(fn() => $sansPiste->publier()));

// Utilisateur, note, bac
$membre = new Utilisateur(1, 'ines', 'ines@exemple.fr', password_hash('vinyle2026', PASSWORD_BCRYPT), 'membre', null, null, null, '2026-12-17 06:00:00', 0, null);
$admin  = new Utilisateur(2, 'claire', 'claire@exemple.fr', 'x', 'admin', null, null, null, '2026-12-17 06:00:00', 0, null);
verifier('Mot de passe vérifié', $membre->verifierMotDePasse('vinyle2026') && !$membre->verifierMotDePasse('faux'));
verifier('Rôles', !$membre->estAdmin() && $admin->estAdmin());
verifier('Blocage', !$membre->estBloque() && (new Utilisateur(3, 'x', 'x@x.fr', 'x', 'membre', null, null, null, 'x', 0, date('Y-m-d H:i:s', time() + 600)))->estBloque());
$note = $membre->noter($album, 4);
$note->modifier(5);
verifier('RG11 : note modifiable (5)', $note->getValeur() === 5);
verifier('RG11 : note 6 refusée', refuse(fn() => $membre->noter($album, 6)));
$bac = new Bac($membre);
$bac->ajouterAlbum($album);
verifier('RG10 : un album une seule fois dans le bac', $bac->compter() === 1 && refuse(fn() => $bac->ajouterAlbum($album)));
verifier('RG14 : 10 avis par jour maximum', $membre->peutContribuer(9) && !$membre->peutContribuer(10));
verifier('JSON utilisateur sans e-mail ni hash', !str_contains(json_encode($membre), 'exemple.fr') && !str_contains(json_encode($membre), '$2y$'));

// Contribution
verifier('RG12 : texte trop court refusé', refuse(fn() => new Contribution(null, 1, 21, 'avis', 'Trop')));
$avis = new Contribution(null, 1, 21, 'souvenir', 'Je l\'ai découvert pendant un trajet en voiture.');
verifier('Créée en attente, pas publique', $avis->getStatut() === 'en_attente' && !$avis->estPublique());
verifier('RG13 : refus sans motif impossible', refuse(fn() => $avis->refuser($admin, '  ')));
verifier('RG17 : un membre ne peut pas modérer', refuse(fn() => $avis->valider($membre)));
$avis->valider($admin);
verifier('Validée par un admin, publique', $avis->estPublique());

// Visite et événements
verifier('Entrée en pièce sans porte refusée', refuse(fn() => new Evenement(null, 1, TypeEvenement::ENTREE_PIECE, null, null, 'x')));
$visite = new Visite(1, bin2hex(random_bytes(16)), 'curieux', 1, 'flanerie', date('Y-m-d H:i:s'));
foreach ([[3, null], [null, 21], [1, null], [3, null], [1, null]] as $i => [$p, $a]) {
    $type = $p !== null ? TypeEvenement::ENTREE_PIECE : TypeEvenement::ECOUTE;
    $visite->enregistrer(new Evenement(null, 1, $type, $p, $a, "2026-12-17 10:0$i:00"));
}
verifier('Portes visitées : Électro puis Pop', $visite->getPortesVisitees() === [3, 1]);
verifier('RG09 : genre du jour à égalité = la dernière visitée (Pop)', $visite->getPorteDuJour() === 1);
verifier('Récap : 1 disque écouté', $visite->getRecap()['albums_ecoutes'] === 1);

echo "\n$ok réussis, $ko échoués\n";
