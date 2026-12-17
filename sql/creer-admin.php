<?php
/**
 * Crée le compte administrateur (cahier technique 6.6 : aucune inscription publique
 * ne peut donner le rôle admin). À lancer une seule fois, dans le terminal :
 *
 *   php sql/creer-admin.php
 *
 * Le mot de passe est demandé au clavier et enregistré haché (password_hash) :
 * il n'est écrit nulle part dans le dépôt GitHub.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Ce script se lance uniquement dans le terminal.');
}

require __DIR__ . '/../src/Core/Autoloader.php';
App\Core\Autoloader::enregistrer();

use App\Core\Database;

function demander(string $question): string
{
    echo $question;
    return trim((string) fgets(STDIN));
}

$pseudo     = demander('Pseudo de l\'admin (3 à 20 caractères) : ');
$email      = mb_strtolower(demander('E-mail : '));
$motDePasse = demander('Mot de passe (au moins 8 caractères dont 1 chiffre) : ');

// Mêmes règles que l'inscription (6.6)
if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 20) {
    exit("Pseudo invalide.\n");
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    exit("E-mail invalide.\n");
}
if (strlen($motDePasse) < 8 || !preg_match('/\d/', $motDePasse)) {
    exit("Mot de passe trop faible : au moins 8 caractères dont 1 chiffre.\n");
}

$pdo = Database::getInstance()->getConnexion();

try {
    $requete = $pdo->prepare(
        "INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash, role)
         VALUES (:pseudo, :email, :hash, 'admin')"
    );
    $requete->execute([
        'pseudo' => $pseudo,
        'email'  => $email,
        'hash'   => password_hash($motDePasse, PASSWORD_BCRYPT),
    ]);
} catch (PDOException $erreur) {
    // 23000 : pseudo ou e-mail déjà utilisé (clés uniques)
    exit($erreur->getCode() === '23000'
        ? "Ce pseudo ou cet e-mail est déjà utilisé.\n"
        : "Erreur : " . $erreur->getMessage() . "\n");
}

echo "Compte admin « {$pseudo} » créé.\n";