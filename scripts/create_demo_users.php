
<?php
declare(strict_types=1);



if (PHP_SAPI !== 'cli') {
    exit("Ce script doit être exécuté dans le terminal.\n");
}


function askSecret(string $message): string
{
    echo $message;

    $hidden = false;

    if (PHP_OS_FAMILY !== 'Windows' && function_exists('shell_exec')) {
        shell_exec('stty -echo');
        $hidden = true;
    }

    try {
        $value = trim((string) fgets(STDIN));
    } finally {
        if ($hidden) {
            shell_exec('stty echo');
            echo PHP_EOL;
        }
    }

    return $value;
}


function askPassword(string $email): string
{
    while (true) {
        echo "\nDéfinition du mot de passe pour : {$email}\n";

        $password = askSecret("Choisis ton mot de passe : ");

        if (strlen($password) < 12) {
            echo "Erreur : 12 caractères minimum sont requis.\n";
            continue;
        }

        $confirmation = askSecret("Confirme le mot de passe : ");

        if (!hash_equals($password, $confirmation)) {
            echo "Erreur : les deux mots de passe sont différents.\n";
            continue;
        }

        return $password;
    }
}


$users = [
    [
        'first_name' => 'Awa',
        'last_name' => 'Enseignante',
        'email' => 'enseignant1@campusdocs.test',
        'role' => 'ENSEIGNANT',
        'teachings' => ['SEC-WEB', 'DEV-WEB'],
    ],
    [
        'first_name' => 'Koffi',
        'last_name' => 'Enseignant',
        'email' => 'enseignant2@campusdocs.test',
        'role' => 'ENSEIGNANT',
        'teachings' => ['BDD', 'RESEAUX', 'SYSTEMES'],
    ],
    [
        'first_name' => 'Aya',
        'last_name' => 'Etudiante',
        'email' => 'etudiant1@campusdocs.test',
        'role' => 'ETUDIANT',
        'teachings' => ['SEC-WEB', 'DEV-WEB'],
    ],
    [
        'first_name' => 'Yao',
        'last_name' => 'Etudiant',
        'email' => 'etudiant2@campusdocs.test',
        'role' => 'ETUDIANT',
        'teachings' => ['BDD', 'RESEAUX'],
    ],
    [
        'first_name' => 'Mariam',
        'last_name' => 'Etudiante',
        'email' => 'etudiant3@campusdocs.test',
        'role' => 'ETUDIANT',
        'teachings' => ['SEC-WEB', 'BDD', 'SYSTEMES'],
    ],
];

$pdo = null;

try {
    echo "========================================\n";
    echo " CAMPUSDOCS - COMPTES DE DEMONSTRATION\n";
    echo "========================================\n\n";

    // Connexion à MySQL.
    $dbPassword = askSecret(
        "Mot de passe MySQL de campusdocs_user : "
    );

    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=campusdocs;charset=utf8mb4',
        'campusdocs_user',
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    
    $adminCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM users
         WHERE role = 'ADMIN' AND is_active = 1"
    )->fetchColumn();

    if ($adminCount < 1) {
        throw new RuntimeException(
            "Aucun administrateur actif trouvé."
        );
    }

    
    $teachingRows = $pdo->query(
        "SELECT id, code FROM teachings WHERE is_active = 1"
    )->fetchAll();

    $teachingIds = [];

    foreach ($teachingRows as $teaching) {
        $teachingIds[$teaching['code']] = (int) $teaching['id'];
    }

   
    foreach ($users as $user) {
        foreach ($user['teachings'] as $code) {
            if (!isset($teachingIds[$code])) {
                throw new RuntimeException(
                    "Enseignement introuvable : {$code}"
                );
            }
        }
    }

    
    $checkEmail = $pdo->prepare(
        "SELECT COUNT(*) FROM users WHERE email = :email"
    );

    foreach ($users as $user) {
        $checkEmail->execute([
            'email' => $user['email']
        ]);

        if ((int) $checkEmail->fetchColumn() > 0) {
            throw new RuntimeException(
                "Le compte {$user['email']} existe déjà. "
                . "Aucun compte n'a été créé."
            );
        }
    }

    
    $preparedUsers = [];

    echo "\n========================================\n";
    echo " CHOIX PERSONNEL DES MOTS DE PASSE\n";
    echo "========================================\n";

    foreach ($users as $user) {
        $plainPassword = askPassword($user['email']);

        $user['password_hash'] = password_hash(
            $plainPassword,
            PASSWORD_DEFAULT
        );

        $preparedUsers[] = $user;

        
        unset($plainPassword);
    }

    
    $insertUser = $pdo->prepare(
        "INSERT INTO users
        (first_name, last_name, email, password_hash, role, is_active)
        VALUES
        (:first_name, :last_name, :email, :password_hash, :role, 1)"
    );

    $insertTeacherAssignment = $pdo->prepare(
        "INSERT INTO teacher_teachings (teacher_id, teaching_id)
         VALUES (:user_id, :teaching_id)"
    );

    $insertStudentAssignment = $pdo->prepare(
        "INSERT INTO student_teachings (student_id, teaching_id)
         VALUES (:user_id, :teaching_id)"
    );

    
    $pdo->beginTransaction();

    foreach ($preparedUsers as $user) {
        $insertUser->execute([
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'password_hash' => $user['password_hash'],
            'role' => $user['role'],
        ]);

        $userId = (int) $pdo->lastInsertId();

       
        foreach ($user['teachings'] as $code) {
            $teachingId = $teachingIds[$code];

            if ($user['role'] === 'ENSEIGNANT') {
                $insertTeacherAssignment->execute([
                    'user_id' => $userId,
                    'teaching_id' => $teachingId,
                ]);
            } else {
                $insertStudentAssignment->execute([
                    'user_id' => $userId,
                    'teaching_id' => $teachingId,
                ]);
            }
        }
    }

    $pdo->commit();

    echo "\n========================================\n";
    echo " COMPTES CREES AVEC SUCCES !\n";
    echo "========================================\n";

    foreach ($preparedUsers as $user) {
        echo "\n";
        echo "Nom : {$user['first_name']} {$user['last_name']}\n";
        echo "Email : {$user['email']}\n";
        echo "Rôle : {$user['role']}\n";
        echo "Statut : ACTIF\n";
        echo "Mot de passe : enregistré sous forme hachée\n";
    }

    echo "\nTotal : " . count($preparedUsers) . " comptes créés.\n";

} catch (Throwable $exception) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    fwrite(
        STDERR,
        "\nERREUR : " . $exception->getMessage() . "\n"
    );

    exit(1);
}
