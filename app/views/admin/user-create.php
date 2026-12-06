<?php
declare(strict_types=1);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un utilisateur | CampusDocs</title>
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
            <h1>Créer un utilisateur</h1>
            <p>Ajouter un étudiant, un enseignant ou un administrateur.</p>
        </div>
    </div>

    <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <section class="card admin-form-card">

        <form method="POST" action="/?page=user-create">

            <?= csrfField() ?>

            <div class="form-group">
                <label for="first_name">Prénom</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    maxlength="100"
                    autocomplete="given-name"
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
                    autocomplete="family-name"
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
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Rôle</label>
                <select id="role" name="role" required>
                    <option value="">Sélectionner un rôle</option>
                    <option value="ETUDIANT">Étudiant</option>
                    <option value="ENSEIGNANT">Enseignant</option>
                    <option value="ADMIN">Administrateur</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe provisoire</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="12"
                    autocomplete="new-password"
                    required
                >
                <small class="help">
                    Au moins 12 caractères. Le mot de passe sera enregistré sous forme de hash sécurisé.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Créer le compte
                </button>

                <a href="/?page=users" class="btn btn-secondary">
                    Annuler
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
