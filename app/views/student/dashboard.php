<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusDocs | Espace étudiant</title>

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
                        Bienvenue dans votre espace étudiant
                    </h1>

                    <p>
                        Bonjour
                        <strong>
                            <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                        </strong>.
                    </p>
                </div>

                <span class="badge badge-info">
                    Espace étudiant
                </span>
            </div>

            <p class="text-muted">
                Retrouvez ici les enseignements qui vous sont attribués
                et consultez les ressources pédagogiques mises à disposition
                par vos enseignants.
            </p>

        </section>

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
                <h3>Ressources affichées</h3>

                <strong>
                    <?= count($publications) ?>
                </strong>

                <p class="text-muted">
                    Publications disponibles
                </p>
            </article>

        </section>

        <!-- Enseignements -->
        <section class="card">

            <div class="page-header">
                <div>
                    <h2>Mes enseignements</h2>

                    <p>
                        Liste de vos enseignements actifs.
                    </p>
                </div>
            </div>

            <?php if (empty($teachings)): ?>

                <div class="empty-state">
                    <h3>Aucun enseignement disponible</h3>

                    <p>
                        Aucun enseignement ne vous est actuellement attribué.
                        Contactez l'administration si nécessaire.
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

        <!-- Ressources pédagogiques -->
        <section class="card">

            <div class="page-header">
                <div>
                    <h2>Ressources pédagogiques</h2>

                    <p>
                        Consultez les publications de vos enseignants.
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
                    placeholder="Rechercher par titre, description ou enseignement..."
                    value="<?= e($search) ?>"
                    aria-label="Rechercher une ressource pédagogique"
                >

                <button type="submit" class="btn">
                    Rechercher
                </button>

            </form>

            <?php if (empty($publications)): ?>

                <div class="empty-state">
                    <h3>Aucune ressource trouvée</h3>

                    <p>
                        Aucune publication ne correspond à votre recherche
                        ou aucun enseignant n'a encore publié de ressource.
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
                                    Ressource pédagogique
                                </span>

                            </div>

                            <div class="publication-description">
                                <p>
                                    <?= nl2br(e($publication['description'])) ?>
                                </p>
                            </div>

                            <div class="publication-details">

                                <p class="publication-meta">
                                    <strong>Enseignement :</strong>

                                    <?= e($publication['teaching_name']) ?>

                                    (<?= e($publication['teaching_code']) ?>)
                                </p>

                                <p class="publication-meta">
                                    <strong>Publié par :</strong>

                                    <?= e(
                                        $publication['author_first_name']
                                        . ' '
                                        . $publication['author_last_name']
                                    ) ?>
                                </p>

                            </div>

                            <?php
                            $url = filter_var(
                                $publication['resource_url'],
                                FILTER_VALIDATE_URL
                            );

                            $scheme = $url
                                ? strtolower((string) parse_url($url, PHP_URL_SCHEME))
                                : '';

                            if ($url && in_array($scheme, ['http', 'https'], true)):
                            ?>

                                <div class="publication-actions">

                                    <a
                                        class="btn"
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

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

    <footer class="footer">
        <p>
            CampusDocs &copy; <?= date('Y') ?> —
            Plateforme de ressources pédagogiques.
        </p>
    </footer>

</body>
</html>
