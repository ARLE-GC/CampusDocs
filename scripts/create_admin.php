<?php
declare(strict_types=1);


if (PHP_SAPI !== 'cli') {
    exit("Ce script doit être exécuté depuis le teminal.\n");
}

function ask(string $message): string
{
    echo $message;
    return trim((string) fgets(STDIN));
}


function askSecret(string $message): string
{
    echo $message;

    if (function_exists('shell_exec') && PHP_OS_FAMILY !== 'windows') {
        shell_exec('stty -echo');
        try {
            $value = trim((string) fgets(STDIN));
        } finally {
            shell_exec('stty echo');
            echo PHP_EOL;
        }

        return $value;
    }

    return trim((string) fgets(STDIN));
}

try {
     echo "\n====================================\n";
    echo " CAMPUSDOCS - PREMIER ADMINISTRATEUR\n";
    echo "====================================\n\n";

     // Connexion MySQL
    $dbHost = '127.0.0.1';
    $dbName = 'campusdocs';
    $dbUser = 'campusdocs_user';

     $dbPassword = askSecret("Mot de passe MySQL de campusdocs_user : ");

     $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
     );

     $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM users"
     )->fetchColumn();

     if ($count !== 0) {
        exit(
            "ERREUR : la table users n'est pas vide. "
            . "Création initiale refusée.\n"
        );
     }

     echo "\nInformations du premier administrateur :\n";

     $firstName = ask("Prénom : ");
     $lastName = ask("Nom : ");
     $email = strtolower(ask("Adresse e-mail : "));

     if ($firstName === '' || $lastName === '' ) {
        exit("ERREUR : le prénom et le nom sont obligatoires.\n");
     }

     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("ERREUR : adresse e-mail invalide.\n");
     }

     $password = askSecret("Mode de passe (12 caractères minimun) : ");

     if (strlen($password) < 12) {
        exit("ERREUR : le mot de passe doit contenir au moins 12 caractères.\n");
     }

     $confirmation = askSecret("Confirme le mot de passe : ");

     if (!hash_equals($password, $confirmation)) {
        exit("ERREUR : les mots de passe ne correspondent pas.\n");
     }

     $passwordHash = password_hash($password, PASSWORD_DEFAULT);

     $sql = "INSERT INTO users 
            (first_name, last_name, email, password_hash, role, is_active)
            VALUES
            (:first_name, :last_name, :email, :password_hash, 'ADMIN', 1)";

     $statement = $pdo->prepare($sql);
     
     $statement->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'password_hash' => $passwordHash,
     ]);

     echo "\n====================================\n";
     echo " ADMINISTRATEUR CREE AVEC SUCCES !\n";
     echo "====================================\n";
     echo "Identifiant : {$email}\n";
     echo "Rôle        : ADMIN\n";
     echo "Statut      : ACTIF\n";
     echo "Mot de passe : haché en base de données\n\n";


} catch (PDOException $exception) {
    fwrite(STDERR, "\nErreur de base de données : ");
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}