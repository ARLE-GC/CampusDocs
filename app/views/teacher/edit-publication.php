<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une publication - CampusDocs</title>
</head>
<body>

    <h1>Modifier une publication</h1>

    <p>
        Connecté en tant que :
        <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
    </p>

    <?php if (!empty($message)): ?>
        <p role="alert"><?= e((string) $message) ?></p>
    <?php endif; ?>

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

        <div>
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

        <div>
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                maxlength="10000"
                required
            ><?= e($publication['description']) ?></textarea>
        </div>

        <div>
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

        <div>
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

        <button type="submit">
            Enregistrer les modifications
        </button>

        <a href="/?page=dashboard">
            Annuler
        </a>

    </form>

</body>
</html>
