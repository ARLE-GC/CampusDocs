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
    <title>Gestion des utilisateurs - CampusDocs</title>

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
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #94a3b8;
            margin: 0;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .button-primary {
            background: #2563eb;
            color: white;
        }

        .button-secondary {
            background: #334155;
            color: white;
        }

        .button-warning {
            background: #92400e;
            color: #fef3c7;
        }

        .button-success {
            background: #166534;
            color: #dcfce7;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #14532d;
            color: #dcfce7;
        }

        .alert-error {
            background: #7f1d1d;
            color: #fee2e2;
        }

        .panel {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 22px;
        }

        .search-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #475569;
            background: #0f172a;
            color: white;
            font-size: 14px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #334155;
            font-size: 14px;
        }

        th {
            color: #94a3b8;
            font-size: 12px;
            text-transform: uppercase;
        }

        td {
            color: #e2e8f0;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .role-admin {
            background: #312e81;
            color: #c7d2fe;
        }

        .role-enseignant {
            background: #164e63;
            color: #a5f3fc;
        }

        .role-etudiant {
            background: #374151;
            color: #e5e7eb;
        }

        .status-active {
            background: #14532d;
            color: #bbf7d0;
        }

        .status-inactive {
            background: #7f1d1d;
            color: #fecaca;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .user-actions form {
            margin: 0;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #94a3b8;
        }

        .count {
            margin: 0 0 18px;
            color: #94a3b8;
            font-size: 14px;
        }

        @media (max-width: 700px) {
            body {
                padding: 16px;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <header class="header">
            <div>
                <h1>Gestion des utilisateurs</h1>
                <p class="subtitle">
                    Consultez, recherchez et gérez les comptes CampusDocs.
                </p>
            </div>

            <div class="actions">
                <a href="/?page=dashboard" class="button button-secondary">
                    Tableau de bord
                </a>

                <a href="/?page=user-create" class="button button-primary">
                    + Nouvel utilisateur
                </a>
            </div>
        </header>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success">
                <?= e($flashSuccess) ?>
            </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="alert alert-error">
                <?= e($flashError) ?>
            </div>
        <?php endif; ?>

        <section class="panel">

            <form method="GET" action="/" class="search-form">
                <input type="hidden" name="page" value="users">

                <input type="search" name="search" placeholder="Rechercher par nom, prénom ou e-mail..."
                    value="<?= e($search) ?>">

                <button type="submit" class="button button-primary">
                    Rechercher
                </button>

                <a href="/?page=users" class="button button-secondary">
                    Réinitialiser
                </a>
            </form>

            <p class="count">
                <?= count($users) ?>
                utilisateur(s) trouvé(s)
            </p>

            <?php if (empty($users)): ?>

                <div class="empty">
                    Aucun utilisateur ne correspond à votre recherche.
                </div>

            <?php else: ?>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Identifiant</th>
                                <th>Nom complet</th>
                                <th>Adresse e-mail</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Création</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($users as $item): ?>
                                <?php
                                $role = $item['role'];
                                $roleClass = match ($role) {
                                    'ADMIN' => 'role-admin',
                                    'ENSEIGNANT' => 'role-enseignant',
                                    default => 'role-etudiant',
                                };

                                $isActive = (int) $item['is_active'] === 1;
                                ?>

                                <tr>
                                    <td>
                                        #<?= (int) $item['id'] ?>
                                    </td>

                                    <td>
                                        <?= e($item['first_name'] . ' ' . $item['last_name']) ?>
                                    </td>

                                    <td>
                                        <?= e($item['email']) ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $roleClass ?>">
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
                                                Inactif
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php
                                        $createdAt = strtotime((string) ($item['created_at'] ?? ''));
                                        ?>

                                        <?= $createdAt !== false ? date('d/m/Y', $createdAt) : '—' ?>
                                    </td>

                                    <td>
                                        <div class="user-actions">

                                            <a href="/?page=user-edit&id=<?= (int) $item['id'] ?>"
                                                class="button button-secondary">
                                                Modifier
                                            </a>

                                            <?php if ((int) $item['id'] !== (int) $user['id']): ?>

                                                <form method="POST" action="/?page=user-status"
                                                    onsubmit="return confirm('Confirmer le changement de statut de ce compte ?');">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">

                                                    <input type="hidden" name="is_active" value="<?= $isActive ? '0' : '1' ?>">

                                                    <?php if ($isActive): ?>
                                                        <button type="submit" class="button button-warning">
                                                            Désactiver
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" class="button button-success">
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

    </div>
</body>

</html>