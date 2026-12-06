<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier une publication - CampusDocs</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            background: #f1f5f9;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 750px;
            margin: 0 auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .06);
        }

        h1 {
            margin-top: 0;
            color: #0f172a;
        }

        .user-info {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: 2px solid #2563eb;
            border-color: #2563eb;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 7px;
        }

        .error {
            color: #991b1b;
            background: #fee2e2;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        button,
        .cancel {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            color: white;
            background: #2563eb;
        }

        button:hover {
            background: #1d4ed8;
        }

        .cancel {
            color: #334155;
            background: #e2e8f0;
        }

        .cancel:hover {
            background: #cbd5e1;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            .actions {
                flex-direction: column;
            }

            button,
            .cancel {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Modifier une publication</h1>

    <p class="user-info">
        Connecté en tant que :
        <strong>
            <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
        </strong>
    </p>

    <?php if (!empty($message)): ?>
        <p class="message error" role="alert">
            <?= e((string) $message) ?>
        </p>
    <?php endif; ?>

    <?php if (empty($teachings)): ?>

        <p class="message error" role="alert">
            Aucun enseignement actif n'est actuellement disponible
            pour modifier cette publication.
        </p>

        <a class="cancel" href="/?page=dashboard">
            Retour au tableau de bord
        </a>

    <?php else: ?>

        <form method="POST" action="/?page=publication-update">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <input
                type="hidden"
                name="publication_id"
                value="<?= e((string) $publication['id']) ?>"
            >

            <div class="form-group">
                <label for="title">Titre</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="255"
                    required
                    value="<?= e($publication['title']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    maxlength="10000"
                    required
                ><?= e($publication['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="resource_url">Adresse de la ressource</label>

                <input
                    type="url"
                    id="resource_url"
                    name="resource_url"
                    maxlength="2048"
                    required
                    value="<?= e($publication['resource_url']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="teaching_id">Enseignement</label>

                <select
                    id="teaching_id"
                    name="teaching_id"
                    required
                >
                    <?php foreach ($teachings as $teaching): ?>

                        <option
                            value="<?= e((string) $teaching['id']) ?>"
                            <?= (int) $teaching['id'] === (int) $publication['teaching_id']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($teaching['name']) ?>
                            (<?= e($teaching['code']) ?>)
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="actions">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a class="cancel" href="/?page=dashboard">
                    Annuler
                </a>

            </div>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
