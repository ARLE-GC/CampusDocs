<?php
declare(strict_types=1);

// Récupération des messages temporaires.
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusDocs | Espace enseignant</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <!-- Navigation principale -->
    <header class="main-navbar">

        <a href="/?page=dashboard" class="navbar-brand">
            CampusDocs
        </a>

        <nav class="nav-links">

            <span>
                Bonjour, <?= e($user['first_name']) ?>
            </span>

            <form method="POST" action="/?page=logout">
                <?= csrfField() ?>

                <button type="submit" class="btn btn-danger btn-sm">
                    Se déconnecter
                </button>
            </form>

        </nav>

    </header>

    <main class="page-container">

        <!-- Bienvenue -->
        <section class="card">

            <div class="page-header">

                <div>
                    <h1>
                        Espace enseignant
                    </h1>

                    <p>
                        Bonjour
                        <strong>
                            <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                        </strong>.
                    </p>
                </div>

                <span class="badge badge-info">
                    Espace enseignant
                </span>

            </div>

            <p class="text-muted">
                Gérez vos enseignements et partagez des ressources
                pédagogiques avec vos étudiants.
            </p>

        </section>

        <!-- Messages -->
        <?php if (is_string($message) && $message !== ''): ?>

            <div class="alert alert-success" role="status">
                <?= e($message) ?>
            </div>

        <?php endif; ?>

        <?php if (is_string($flashError) && $flashError !== ''): ?>

            <div class="alert alert-error" role="alert">
                <?= e($flashError) ?>
            </div>

        <?php endif; ?>

        <!-- Statistiques -->
        <section class="stats-grid">

            <article class="stat-card">

                <h3>Mes enseignements</h3>

                <strong>
                    <?= count($teachings) ?>
                </strong>

                <p class="text-muted">
                    Enseignements attribués
                </p>

            </article>

            <article class="stat-card">

                <h3>Mes publications</h3>

                <strong>
                    <?= count($publications) ?>
                </strong>

                <p class="text-muted">
                    Ressources pédagogiques
                </p>

            </article>

        </section>

        <!-- Création d'une publication -->
        <section class="card">

            <div class="page-header">

                <div>
                    <h2>Ajouter une publication</h2>

                    <p>
                        Partagez une nouvelle ressource pédagogique.
                    </p>
                </div>

                <span class="badge badge-success">
                    Nouvelle ressource
                </span>

            </div>

            <?php if (empty($teachings)): ?>

                <div class="empty-state">

                    <h3>Aucun enseignement disponible</h3>

                    <p>
                        Vous devez être affecté à un enseignement actif
                        pour pouvoir publier une ressource.
                    </p>

                    <p>
                        Contactez l'administration pour obtenir une affectation.
                    </p>

                </div>

            <?php else: ?>

                <form method="POST" action="/?page=publication-create">

                    <?= csrfField() ?>

                    <div class="form-group">

                        <label for="title">
                            Titre de la publication
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            maxlength="255"
                            placeholder="Exemple : Introduction à la sécurité Web"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            maxlength="10000"
                            rows="5"
                            placeholder="Présentez brièvement la ressource pédagogique..."
                            required
                        ></textarea>

                    </div>

                    <div class="form-group">

                        <label for="resource_url">
                            Adresse URL de la ressource
                        </label>

                        <input
                            type="url"
                            id="resource_url"
                            name="resource_url"
                            maxlength="2048"
                            placeholder="https://exemple.com/ressource"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="teaching_id">
                            Enseignement concerné
                        </label>

                        <select
                            id="teaching_id"
                            name="teaching_id"
                            required
                        >

                            <option value="">
                                -- Choisir un enseignement --
                            </option>

                            <?php foreach ($teachings as $teaching): ?>

                                <option value="<?= (int) $teaching['id'] ?>">
                                    <?= e($teaching['name']) ?>
                                    (<?= e($teaching['code']) ?>)
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn">
                            Publier la ressource
                        </button>

                    </div>

                </form>

            <?php endif; ?>

        </section>

        <!-- Mes enseignements -->
        <section class="card">

            <div class="page-header">

                <div>
                    <h2>Mes enseignements</h2>

                    <p>
                        Consultez les enseignements qui vous sont attribués.
                    </p>
                </div>

            </div>

            <?php if (empty($teachings)): ?>

                <div class="empty-state">

                    <h3>Aucun enseignement attribué</h3>

                    <p>
                        Vous n'avez actuellement aucun enseignement actif.
                    </p>

                </div>

            <?php else: ?>

                <div class="content-grid">

                    <?php foreach ($teachings as $teaching): ?>

                        <article class="teaching-card">

                            <span class="badge badge-info">
                                <?= e($teaching['code']) ?>
                            </span>

                            <h3 class="mt-2">
                                <?= e($teaching['name']) ?>
                            </h3>

                            <p class="text-muted">
                                <?= e(
                                    $teaching['description']
                                    ?? 'Aucune description disponible.'
                                ) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

        <!-- Mes publications -->
        <section class="card">

            <div class="page-header">

                <div>
                    <h2>Mes publications</h2>

                    <p>
                        Consultez et gérez vos ressources pédagogiques.
                    </p>
                </div>

            </div>

            <!-- Recherche -->
            <form class="search-form" method="GET" action="/">

                <input
                    type="hidden"
                    name="page"
                    value="dashboard"
                >

                <input
                    type="search"
                    name="q"
                    maxlength="100"
                    placeholder="Rechercher une publication..."
                    value="<?= e($search) ?>"
                    aria-label="Rechercher une publication"
                >

                <button type="submit" class="btn">
                    Rechercher
                </button>

            </form>

            <?php if (empty($publications)): ?>

                <div class="empty-state">

                    <h3>
                        <?php if (is_string($search) && trim($search) !== ''): ?>
                            Aucun résultat trouvé
                        <?php else: ?>
                            Aucune publication
                        <?php endif; ?>
                    </h3>

                    <p>
                        <?php if (is_string($search) && trim($search) !== ''): ?>
                            Aucune publication ne correspond à votre recherche.
                        <?php else: ?>
                            Vous n'avez pas encore publié de ressource pédagogique.
                        <?php endif; ?>
                    </p>

                </div>

            <?php else: ?>

                <div class="publication-list">

                    <?php foreach ($publications as $publication): ?>

                        <article class="publication-card">

                            <div class="publication-heading">

                                <h3>
                                    <?= e($publication['title']) ?>
                                </h3>

                                <span class="badge badge-success">
                                    Ma publication
                                </span>

                            </div>

                            <div class="publication-description">

                                <p>
                                    <?= nl2br(e(
                                        $publication['description'] ?? ''
                                    )) ?>
                                </p>

                            </div>

                            <div class="publication-details">

                                <p class="publication-meta">

                                    <strong>Enseignement :</strong>

                                    <?= e($publication['teaching_name']) ?>

                                    (<?= e($publication['teaching_code']) ?>)

                                </p>

                                <p class="publication-meta">

                                    <strong>Date de publication :</strong>

                                    <?= e($publication['created_at']) ?>

                                </p>

                            </div>

                            <?php
                            $url = filter_var(
                                $publication['resource_url'],
                                FILTER_VALIDATE_URL
                            );

                            $scheme = $url
                                ? strtolower(
                                    (string) parse_url($url, PHP_URL_SCHEME)
                                )
                                : '';
                            ?>

                            <?php if (
                                $url
                                && in_array($scheme, ['http', 'https'], true)
                            ): ?>

                                <div class="publication-actions">

                                    <a
                                        class="btn btn-outline"
                                        href="<?= e($url) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Consulter la ressource
                                    </a>

                                </div>

                            <?php else: ?>

                                <p class="alert alert-warning">
                                    L'adresse de cette ressource n'est pas valide.
                                </p>

                            <?php endif; ?>

                            <!-- Actions de gestion -->
                            <div class="publication-actions">

                                <a
                                    class="btn btn-sm"
                                    href="/?page=publication-edit&id=<?= (int) $publication['id'] ?>"
                                >
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    action="/?page=publication-delete"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette publication ?');"
                                >

                                    <?= csrfField() ?>

                                    <input
                                        type="hidden"
                                        name="publication_id"
                                        value="<?= (int) $publication['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                    >
                                        Supprimer
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

    <!-- Pied de page -->
    <footer class="footer">

        <p>
            CampusDocs &copy; <?= date('Y') ?>
            — Plateforme de ressources pédagogiques.
        </p>

    </footer>

</body>
</html>
