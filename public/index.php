
<?php

declare(strict_types=1);

session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusDocs</title>
</head>
<body>
    <h1>Bienvenue sur CampusDocs</h1>

    <p>
        Plateforme de gestion des ressources pédagogiques.
    </p>

    <p>Serveur PHP opérationnel.</p>
</body>
</html>
