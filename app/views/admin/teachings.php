<?php
declare(strict_types=1);

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

?>

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Gestion des enseignements</h1>
            <p>Consulter et administrer les enseignements de CampusDocs.</p>
        </div>

        <a href="/?page=teaching-create" class="btn btn-primary">
            + Nouvel enseignement
        </a>
    </div>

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

    <section class="card">

        <form method="GET" action="/" class="search-form">
            <input type="hidden" name="page" value="teachings">

            <label for="search">Rechercher un enseignement</label>

            <div class="search-controls">
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="<?= e($search) ?>"
                    placeholder="Code ou nom de l'enseignement"
                >

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>

                <?php if ($search !== ''): ?>
                    <a href="/?page=teachings" class="btn btn-secondary">
                        Réinitialiser
                    </a>
                <?php endif; ?>
            </div>
        </form>

    </section>

    <section class="card">

        <div class="section-header">
            <h2>Liste des enseignements</h2>

            <span>
                <?= count($teachings) ?>
                enseignement(s)
            </span>
        </div>

        <?php if (empty($teachings)): ?>

            <div class="empty-state">
                <p>Aucun enseignement trouvé.</p>
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom</th>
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
                                    <strong>
                                        <?= e($teaching['code']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <div>
                                        <?= e($teaching['name']) ?>
                                    </div>

                                    <?php if (!empty($teaching['description'])): ?>
                                        <small>
                                            <?= e($teaching['description']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= (int) $teaching['teacher_count'] ?>
                                </td>

                                <td>
                                    <?= (int) $teaching['student_count'] ?>
                                </td>

                                <td>
                                    <?= (int) $teaching['publication_count'] ?>
                                </td>

                                <td>
                                    <?php if ((int) $teaching['is_active'] === 1): ?>
                                        <span class="badge badge-success">
                                            Actif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">
                                            Inactif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="/?page=teaching-edit&id=<?= (int) $teaching['id'] ?>"
                                            class="btn btn-small btn-secondary"
                                        >
                                            Modifier
                                        </a>

                                        <a
                                            href="/?page=teaching-assignments&id=<?= (int) $teaching['id'] ?>"
                                            class="btn btn-small btn-secondary"
                                        >
                                            Affectations
                                        </a>

                                        <form
                                            method="POST"
                                            action="/?page=teaching-status"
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
                                                <button
                                                    type="submit"
                                                    class="btn btn-small btn-danger"
                                                >
                                                    Désactiver
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="submit"
                                                    class="btn btn-small btn-success"
                                                >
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

    <div class="page-footer">
        <a href="/?page=dashboard">
            ← Retour au tableau de bord
        </a>
    </div>

</div>
