<?php
declare(strict_types=1);

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$roleLabels = [
    'ADMIN' => 'Administrateur',
    'ENSEIGNANT' => 'Enseignant',
    'ETUDIANT' => 'Étudiant',
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs | CampusDocs</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <nav class="main-navbar">
        <a href="/?page=dashboard" class="navbar-brand">
            <span class="auth-logo-icon">CD</span>
            CampusDocs
        </a>

        <div class="nav-links">
            <a href="/?page=dashboard">Tableau de bord</a>
            <a href="/?page=users">Utilisateurs</a>
            <a href="/?page=teachings">Enseignements</a>
        </div>

        <form method="POST" action="/?page=logout">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-danger btn-sm">
                Déconnexion
            </button>
        </form>
    </nav>

    <main class="container">

        <header class="page-header">
            <div>
                <h1>Gestion des utilisateurs</h1>
                <p>Consultez, recherchez et gérez les comptes CampusDocs.</p>
            </div>

            <div class="actions">
                <a href="/?page=user-create" class="btn btn-primary">
                    + Nouvel utilisateur
                </a>
            </div>
        </header>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success" role="alert">
                <?= e($flashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="alert alert-error" role="alert">
                <?= e($flashError) ?>
            </div>
        <?php endif; ?>

        <section class="card">

            <div class="page-header">
                <div>
                    <h2>Liste des utilisateurs</h2>
                    <p>Recherchez et gérez les comptes de la plateforme.</p>
                </div>

                <span class="badge">
                    <?= count($users) ?> utilisateur(s)
                </span>
            </div>

            <form method="GET" action="/" class="search-form">
                <input type="hidden" name="page" value="users">

                <input
                    type="search"
                    name="search"
                    placeholder="Rechercher par nom, prénom ou e-mail..."
                    value="<?= e($search) ?>"
                    aria-label="Rechercher un utilisateur"
                >

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>

                <a href="/?page=users" class="btn btn-secondary">
                    Réinitialiser
                </a>
            </form>

            <?php if (empty($users)): ?>

                <div class="empty-state">
                    <h3>Aucun utilisateur trouvé</h3>
                    <p>Aucun compte ne correspond à votre recherche.</p>
                </div>

            <?php else: ?>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom complet</th>
                                <th>Adresse e-mail</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($users as $item): ?>

                                <?php
                                $role = (string) $item['role'];

                                $roleClass = match ($role) {
                                    'ADMIN' => 'role-admin',
                                    'ENSEIGNANT' => 'role-enseignant',
                                    default => 'role-etudiant',
                                };

                                $isActive = (int) $item['is_active'] === 1;

                                $createdAt = strtotime(
                                    (string) ($item['created_at'] ?? '')
                                );
                                ?>

                                <tr>
                                    <td>#<?= (int) $item['id'] ?></td>

                                    <td>
                                        <strong>
                                            <?= e($item['first_name'] . ' ' . $item['last_name']) ?>
                                        </strong>
                                    </td>

                                    <td><?= e($item['email']) ?></td>

                                    <td>
                                        <span class="badge <?= e($roleClass) ?>">
                                            <?= e($roleLabels[$role] ?? $role) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($isActive): ?>
                                            <span class="badge status-active">
                                                Actif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge status-inactive">
                                                Désactivé
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $createdAt !== false
                                            ? date('d/m/Y', $createdAt)
                                            : '—' ?>
                                    </td>

                                    <td>
                                        <div class="user-actions">

                                            <a
                                                href="/?page=user-edit&id=<?= (int) $item['id'] ?>"
                                                class="btn btn-secondary btn-sm"
                                            >
                                                Modifier
                                            </a>

                                            <?php if ((int) $item['id'] !== (int) $user['id']): ?>

                                                <form
                                                    method="POST"
                                                    action="/?page=user-status"
                                                    onsubmit="return confirm('Confirmer le changement de statut de ce compte ?');"
                                                >
                                                    <?= csrfField() ?>

                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= (int) $item['id'] ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="is_active"
                                                        value="<?= $isActive ? '0' : '1' ?>"
                                                    >

                                                    <?php if ($isActive): ?>
                                                        <button
                                                            type="submit"
                                                            class="btn btn-warning btn-sm"
                                                        >
                                                            Désactiver
                                                        </button>
                                                    <?php else: ?>
                                                        <button
                                                            type="submit"
                                                            class="btn btn-success btn-sm"
                                                        >
                                                            Activer
                                                        </button>
                                                    <?php endif; ?>

                                                </form>

                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

        <footer class="footer">
            <p>CampusDocs — Administration de la plateforme pédagogique.</p>
        </footer>

    </main>

</body>
</html>
