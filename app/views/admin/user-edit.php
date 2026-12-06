<?php
declare(strict_types=1);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

$roleLabels = [
    'ETUDIANT' => 'Étudiant',
    'ENSEIGNANT' => 'Enseignant',
    'ADMIN' => 'Administrateur',
];

$currentUserId = (int) ($user['id'] ?? 0);
$targetUserId = (int) $targetUser['id'];
$isEditingOwnAccount = $currentUserId === $targetUserId;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un utilisateur | CampusDocs</title>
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
        <button type="submit" class="btn btn-danger btn-sm">Déconnexion</button>
    </form>
</nav>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Modifier un utilisateur</h1>
            <p>Modification du compte #<?= $targetUserId ?>.</p>
        </div>
    </div>

    <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <?php if ($isEditingOwnAccount): ?>
        <div class="alert alert-info" role="status">
            Vous modifiez votre propre compte.
            Votre rôle ne peut pas être changé depuis cette page.
        </div>
    <?php endif; ?>

    <section class="card admin-form-card">

        <form method="POST" action="/?page=user-update">

            <?= csrfField() ?>

            <input type="hidden" name="id" value="<?= $targetUserId ?>">

            <div class="form-group">
                <label for="first_name">Prénom</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    maxlength="100"
                    value="<?= e($targetUser['first_name']) ?>"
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
                    value="<?= e($targetUser['last_name']) ?>"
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
                    value="<?= e($targetUser['email']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>

                <select
                    id="role"
                    name="role"
                    required
                    <?= $isEditingOwnAccount ? 'disabled' : '' ?>
                >
                    <?php foreach ($roleLabels as $role => $label): ?>
                        <option
                            value="<?= e($role) ?>"
                            <?= $targetUser['role'] === $role ? 'selected' : '' ?>
                        >
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if ($isEditingOwnAccount): ?>
                    <input
                        type="hidden"
                        name="role"
                        value="<?= e($targetUser['role']) ?>"
                    >
                <?php endif; ?>

                <small class="help">
                    Le rôle détermine les fonctionnalités accessibles à l'utilisateur.
                </small>
            </div>

            <div class="form-group">
                <label for="account-status">Statut du compte</label>
                <input
                    type="text"
                    id="account-status"
                    value="<?= (int) $targetUser['is_active'] === 1 ? 'Actif' : 'Désactivé' ?>"
                    disabled
                >
                <small class="help">
                    Le statut se modifie depuis la liste des utilisateurs.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a href="/?page=users" class="btn btn-secondary">
                    Retour à la liste
                </a>
            </div>

        </form>

    </section>

    <footer class="footer">
        <p>CampusDocs — Administration de la plateforme pédagogique.</p>
    </footer>

</main>

</body>
</html>
