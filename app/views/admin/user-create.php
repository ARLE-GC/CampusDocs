<?php
declare(strict_types=1);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un utilisateur - CampusDocs</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
        }

        .panel {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 28px;
        }

        h1 {
            margin-top: 0;
            font-size: 27px;
        }

        .subtitle {
            color: #94a3b8;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: #0f172a;
            color: white;
            font-size: 15px;
        }

        input:focus, select:focus {
            outline: 2px solid #3b82f6;
            border-color: #3b82f6;
        }

        .help {
            display: block;
            margin-top: 7px;
            color: #94a3b8;
            font-size: 12px;
        }

        .alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #7f1d1d;
            color: #fee2e2;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .button {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .button-primary {
            background: #2563eb;
            color: white;
        }

        .button-secondary {
            background: #334155;
            color: white;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <section class="panel">

        <h1>Créer un utilisateur</h1>

        <p class="subtitle">
            Ajouter un étudiant, un enseignant ou un administrateur.
        </p>

        <?php if ($flashError): ?>
            <div class="alert">
                <?= e($flashError) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/?page=user-create">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">
                <label for="first_name">Prénom</label>

                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    maxlength="100"
                    autocomplete="given-name"
                    required
                >
            </div>

            <div class="form-group">
                <label for="last_name">Nom</label>

                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    maxlength="100"
                    autocomplete="family-name"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="190"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>

                <select id="role" name="role" required>
                    <option value="">Sélectionner un rôle</option>
                    <option value="ETUDIANT">Étudiant</option>
                    <option value="ENSEIGNANT">Enseignant</option>
                    <option value="ADMIN">Administrateur</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe provisoire</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="12"
                    autocomplete="new-password"
                    required
                >

                <small class="help">
                    Au moins 12 caractères. Le mot de passe sera enregistré sous forme de hash sécurisé.
                </small>
            </div>

            <div class="actions">

                <button
                    type="submit"
                    class="button button-primary"
                >
                    Créer le compte
                </button>

                <a
                    href="/?page=users"
                    class="button button-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    </section>

</div>

</body>
</html>
