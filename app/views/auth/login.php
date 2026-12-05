<?php
declare(strict_types=1);
?>
<DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width" , initial-scale="1.0">
        <title>Connexion | CampusDocs</title>
        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
                font-family: Arial, sans-serif;
                background: #f1f5f9;
                color: #1e293b;
            }

            .login-card {
                width: 100%;
                max-width: 420px;
                padding: 35px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            }

            h1 {
                margin-top: 0;
                text-align: center;
                color: #1d4ed8;
            }

            .subtitle {
                margin-bottom: 28px;
                text-align: center;
                color: #64748b;
            }

            label {
                display: block;
                margin-bottom: 8px;
                font-weight: bold;
            }

            input {
                width: 100%;
                min-height: 46px;
                margin-bottom: 20px;
                padding: 10px 12px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                font-size: 16px;
            }

            input:focus {
                outline: 2px solid #2563eb;
                border-color: #2563eb;
            }

            button {
                width: 100%;
                min-height: 46px;
                border: none;
                border-radius: 6px;
                background: #2563eb;
                color: white;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
            }

            button:hover {
                background: #1d4ed8;
            }

            .error {
                margin-bottom: 20px;
                padding: 12px;
                border-radius: 6px;
                background: #fee2e2;
                color: #991b1b;
            }

            .footer {
                margin-top: 25px;
                text-align: center;
                font-size: 13px;
                color: #64748b;
            }
        </style>
    </head>

    <body>
        <main class="login-card">
            <h1>CampusDocs</h1>

            <p class="subtitle">
                Connectez-vous à votre espace pédagogique.
            </p>

            <?php if (isset($error) && is_string($error)): ?>
                <div class="error" role"alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/?page=login">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" autocomplete="username" maxlength="190" required autofocus>

                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>

                <button type="submit">
                    Se connecter
                </button>

            </form>

            <p class="footer">
                CampusDocs — Plateforme de ressources pédagogiques
            </p>
        </main>
    </body>

    </html>