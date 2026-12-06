<?php
declare(strict_types=1);

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;

unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<nav class="main-navbar admin-navbar">
    <a href="/?page=dashboard" class="navbar-brand">
        <span class="auth-logo-icon admin-logo">CD</span>
        <link rel="stylesheet" href="/assets/css/style.css">
        <span>CampusDocs</span>
    </a>

    <div class="nav-links">
        <a href="/?page=dashboard">Tableau de bord</a>
        <a href="/?page=users">Utilisateurs</a>
        <a href="/?page=teachings" class="nav-link-active">Enseignements</a>
    </div>

    <form method="POST" action="/?page=logout" class="navbar-logout">
        <?= csrfField() ?>
        <button type="submit" class="btn btn-danger btn-sm">
            Déconnexion
        </button>
    </form>
</nav>

<main class="page-container admin-teachings-page">

    <header class="page-header admin-page-header">
        <div>
            <span class="admin-eyebrow">ESPACE ADMINISTRATION</span>
            <h1>Gestion des enseignements</h1>
            <p>Consulter, organiser et administrer les enseignements de CampusDocs.</p>
        </div>

        <a href="/?page=teaching-create" class="btn btn-primary">
            <span aria-hidden="true">+</span>
            Nouvel enseignement
        </a>
    </header>

    <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="status">
            <?= e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <section class="card teaching-search-card">

        <div class="admin-section-heading">
            <div>
                <h2>Rechercher un enseignement</h2>
                <p>Rechercher par code ou par nom.</p>
            </div>
        </div>

        <form method="GET" action="/" class="search-form teaching-search-form">
            <input type="hidden" name="page" value="teachings">

            <div class="search-controls teaching-search-controls">
                <div class="form-group search-input-group">
                    <label for="search">Code ou nom de l'enseignement</label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="<?= e($search) ?>"
                        placeholder="Exemple : SEC-WEB ou Sécurité Web"
                    >
                </div>

                <div class="search-action-group">
                    <button type="submit" class="btn btn-primary">
                        Rechercher
                    </button>

                    <?php if ($search !== ''): ?>
                        <a href="/?page=teachings" class="btn btn-outline">
                            Réinitialiser
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

    </section>

    <section class="card admin-teachings-list">

        <div class="section-header admin-table-header">
            <div>
                <h2>Liste des enseignements</h2>
                <p class="text-muted">
                    Gestion des enseignements et de leurs affectations.
                </p>
            </div>

            <span class="teaching-count">
                <?= count($teachings) ?>
                enseignement(s)
            </span>
        </div>

        <?php if (empty($teachings)): ?>

            <div class="empty-state teaching-empty-state">
                <div class="empty-state-icon" aria-hidden="true">📚</div>
                <h3>Aucun enseignement trouvé</h3>
                <p>
                    Aucun enseignement ne correspond à votre recherche.
                </p>

                <?php if ($search !== ''): ?>
                    <a href="/?page=teachings" class="btn btn-outline">
                        Afficher tous les enseignements
                    </a>
                <?php endif; ?>
            </div>

        <?php else: ?>

            <div class="table-responsive admin-teachings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom de l'enseignement</th>
                            <th>Enseignants</th>
                            <th>Étudiants</th>
                            <th>Publications</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($teachings as $teaching): ?>
                            <tr>
                                <td>
                                    <span class="teaching-code">
                                        <?= e($teaching['code']) ?>
                                    </span>
                                </td>

                                <td class="teaching-name-cell">
                                    <strong>
                                        <?= e($teaching['name']) ?>
                                    </strong>

                                    <?php if (!empty($teaching['description'])): ?>
                                        <small class="table-description">
                                            <?= e($teaching['description']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="teaching-counter">
                                        <?= (int) $teaching['teacher_count'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="teaching-counter">
                                        <?= (int) $teaching['student_count'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="teaching-counter">
                                        <?= (int) $teaching['publication_count'] ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ((int) $teaching['is_active'] === 1): ?>
                                        <span class="badge status-active">
                                            Actif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge status-inactive">
                                            Inactif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="action-buttons teaching-actions">

                                        <a
                                            href="/?page=teaching-edit&id=<?= (int) $teaching['id'] ?>"
                                            class="btn btn-secondary btn-sm"
                                        >
                                            Modifier
                                        </a>

                                        <a
                                            href="/?page=teaching-assignments&id=<?= (int) $teaching['id'] ?>"
                                            class="btn btn-outline btn-sm"
                                        >
                                            Affectations
                                        </a>

                                        <form
                                            method="POST"
                                            action="/?page=teaching-status"
                                            class="teaching-status-form"
                                            onsubmit="return confirm('Confirmer le changement de statut de cet enseignement ?');"
                                        >
                                            <?= csrfField() ?>

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int) $teaching['id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="is_active"
                                                value="<?= (int) $teaching['is_active'] === 1 ? '0' : '1' ?>"
                                            >

                                            <?php if ((int) $teaching['is_active'] === 1): ?>
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Désactiver
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Activer
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

    <footer class="page-footer admin-page-footer">
        <a href="/?page=dashboard">
            ← Retour au tableau de bord
        </a>
    </footer>

</main>
