<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion | CampusDocs</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="auth-page">

    <main class="auth-container">

        <header class="auth-header">

            <div class="auth-logo">
                <span class="auth-logo-icon">CD</span>
            </div>

            <h1>CampusDocs</h1>

            <p>
                Votre espace de ressources pédagogiques.
                Connectez-vous pour continuer.
            </p>

        </header>

        <?php if (isset($error) && is_string($error)): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/?page=login">

            <?= csrfField() ?>

            <div class="form-group">

                <label for="email">
                    Adresse e-mail
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@campusdocs.com"
                    autocomplete="username"
                    maxlength="190"
                    required
                    autofocus
                >

            </div>

            <div class="form-group">

                <label for="password">
                    Mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Saisissez votre mot de passe"
                    autocomplete="current-password"
                    required
                >

            </div>

            <button type="submit" class="btn btn-block">
                Se connecter
            </button>

        </form>

        <footer class="auth-footer">

            <p>
                CampusDocs — Plateforme de ressources pédagogiques
            </p>

            <p>
                Accès réservé aux utilisateurs autorisés.
            </p>

        </footer>

    </main>

</body>
</html>
