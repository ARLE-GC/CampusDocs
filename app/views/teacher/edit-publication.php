<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier une publication - CampusDocs</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="publication-edit-page">

<nav class="main-navbar teacher-navbar">
    <a href="/?page=dashboard" class="navbar-brand">
        <span class="auth-logo-icon">CD</span>
        CampusDocs
    </a>

    <div class="nav-links">
        <a href="/?page=dashboard">Tableau de bord</a>
    </div>

    <form method="POST" action="/?page=logout">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger btn-sm">
            Déconnexion
        </button>
    </form>
</nav>

<main class="page-container publication-edit-container">

    <header class="page-header publication-edit-header">
        <div>
            <span class="admin-eyebrow">ESPACE ENSEIGNANT</span>
            <h1>Modifier une publication</h1>
            <p>
                Modifiez les informations de votre ressource pédagogique.
            </p>
        </div>

        <a href="/?page=dashboard" class="btn btn-secondary">
            Retour au tableau de bord
        </a>
    </header>

    <section class="card publication-edit-card">

        <div class="publication-edit-intro">
            <h2>Informations de la publication</h2>

            <p class="user-info">
                Connecté en tant que :
                <strong>
                    <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                </strong>
            </p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-error" role="alert">
                <?= e((string) $message) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($teachings)): ?>

            <div class="empty-state publication-edit-empty">
                <h3>Aucun enseignement disponible</h3>

                <p>
                    Aucun enseignement actif n'est actuellement disponible
                    pour modifier cette publication.
                </p>

                <a class="btn btn-secondary" href="/?page=dashboard">
                    Retour au tableau de bord
                </a>
            </div>

        <?php else: ?>

            <form
                method="POST"
                action="/?page=publication-update"
                class="publication-edit-form"
            >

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
                    <label for="title">Titre de la publication</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        required
                        value="<?= e($publication['title']) ?>"
                        placeholder="Saisir le titre de la publication"
                    >
                </div>

                <div class="form-group">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        maxlength="10000"
                        required
                        placeholder="Décrire le contenu de la ressource"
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
                        placeholder="https://exemple.com/ressource"
                    >

                    <small class="form-help">
                        Indiquez une adresse Internet commençant par
                        https:// ou http://.
                    </small>
                </div>

                <div class="form-group">
                    <label for="teaching_id">Enseignement associé</label>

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

                <div class="form-actions publication-edit-actions">

                    <button type="submit" class="btn btn-primary">
                        Enregistrer les modifications
                    </button>

                    <a href="/?page=dashboard" class="btn btn-secondary">
                        Annuler
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </section>

    <footer class="page-footer">
        <a href="/?page=dashboard">
            ← Retour au tableau de bord
        </a>
    </footer>

</main>

</body>
</html>
