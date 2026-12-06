<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tableau de bord administrateur de CampusDocs">
    <title>Administration | CampusDocs</title>

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>

    <!-- Navigation principale -->
    <nav class="main-navbar">
        <a href="/?page=dashboard" class="navbar-brand">
            <span class="admin-logo">CD</span>
            <span>CampusDocs <small>Administration</small></span>
        </a>

        <div class="nav-links">
            <a href="/?page=dashboard" class="active">Tableau de bord</a>
            <a href="/?page=users">Utilisateurs</a>
            <a href="/?page=teachings">Enseignements</a>
            <a href="/?page=teaching-assignments">Affectations</a>

            <form method="POST" action="/?page=logout">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-danger btn-sm">
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>

    <main class="admin-dashboard">

        <!-- Bienvenue -->
        <section class="card admin-welcome">
            <div>
                <span class="admin-eyebrow">ESPACE ADMINISTRATEUR</span>

                <h1>
                    Bienvenue,
                    <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
                </h1>

                <p>
                    Voici un aperçu général de la plateforme CampusDocs.
                    Gérez les utilisateurs, les enseignements et les affectations.
                </p>
            </div>

            <span class="badge badge-primary">ADMIN</span>
        </section>

        <!-- Accès rapides -->
        <section class="admin-section">

            <div class="admin-section-heading">
                <div>
                    <h2>Gestion de la plateforme</h2>
                    <p>Accédez rapidement aux principales fonctionnalités.</p>
                </div>
            </div>

            <div class="content-grid admin-actions">

                <a href="/?page=users" class="card admin-action-card">
                    <span class="admin-action-icon">👥</span>
                    <h3>Utilisateurs</h3>
                    <p>
                        Consulter les comptes, rechercher des utilisateurs,
                        modifier les rôles et gérer les statuts.
                    </p>
                    <span class="admin-action-link">Gérer les utilisateurs →</span>
                </a>

                <a href="/?page=user-create" class="card admin-action-card">
                    <span class="admin-action-icon">➕</span>
                    <h3>Créer un utilisateur</h3>
                    <p>
                        Ajouter un étudiant, un enseignant ou un administrateur
                        à la plateforme.
                    </p>
                    <span class="admin-action-link">Créer un compte →</span>
                </a>

                <a href="/?page=teachings" class="card admin-action-card">
                    <span class="admin-action-icon">📚</span>
                    <h3>Enseignements</h3>
                    <p>
                        Ajouter, consulter, modifier et gérer les enseignements
                        disponibles.
                    </p>
                    <span class="admin-action-link">Gérer les enseignements →</span>
                </a>

                <a href="/?page=teaching-assignments" class="card admin-action-card">
                    <span class="admin-action-icon">🔗</span>
                    <h3>Affectations</h3>
                    <p>
                        Affecter les étudiants et les enseignants aux
                        enseignements correspondants.
                    </p>
                    <span class="admin-action-link">Gérer les affectations →</span>
                </a>

            </div>
        </section>

        <!-- Statistiques -->
        <section class="admin-section">

            <div class="admin-section-heading">
                <div>
                    <h2>Statistiques générales</h2>
                    <p>Indicateurs principaux de CampusDocs.</p>
                </div>
            </div>

            <div class="stats-grid admin-stats">

                <article class="stat-card">
                    <span class="admin-stat-label">Utilisateurs</span>
                    <strong><?= (int) $stats['total_users'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Étudiants</span>
                    <strong><?= (int) $stats['total_students'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Enseignants</span>
                    <strong><?= (int) $stats['total_teachers'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Administrateurs</span>
                    <strong><?= (int) $stats['total_admins'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Comptes actifs</span>
                    <strong><?= (int) $stats['active_users'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Comptes désactivés</span>
                    <strong><?= (int) $stats['inactive_users'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Enseignements</span>
                    <strong><?= (int) $stats['total_teachings'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Enseignements actifs</span>
                    <strong><?= (int) $stats['active_teachings'] ?></strong>
                </article>

                <article class="stat-card">
                    <span class="admin-stat-label">Publications</span>
                    <strong><?= (int) $stats['total_publications'] ?></strong>
                </article>

            </div>
        </section>

        <!-- Derniers utilisateurs -->
        <section class="card admin-panel">

            <div class="admin-section-heading">
                <div>
                    <h2>Derniers utilisateurs créés</h2>
                    <p>Les comptes récemment enregistrés sur la plateforme.</p>
                </div>

                <a href="/?page=users" class="btn btn-outline btn-sm">
                    Voir tous les utilisateurs
                </a>
            </div>

            <?php if (empty($recentUsers)): ?>

                <div class="empty-state">
                    <p>Aucun utilisateur enregistré pour le moment.</p>
                </div>

            <?php else: ?>

                <div class="admin-table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nom complet</th>
                                <th>Adresse email</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($recentUsers as $recentUser): ?>
                                <?php
                                $createdAt = strtotime(
                                    (string) ($recentUser['created_at'] ?? '')
                                );
                                ?>

                                <tr>
                                    <td>
                                        <strong>
                                            <?= e($recentUser['first_name'] . ' ' . $recentUser['last_name']) ?>
                                        </strong>
                                    </td>

                                    <td><?= e($recentUser['email']) ?></td>

                                    <td>
                                        <span class="admin-role">
                                            <?= e($recentUser['role']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ((int) $recentUser['is_active'] === 1): ?>
                                            <span class="admin-status active">
                                                Actif
                                            </span>
                                        <?php else: ?>
                                            <span class="admin-status inactive">
                                                Désactivé
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $createdAt !== false
                                            ? date('d/m/Y H:i', $createdAt)
                                            : '—' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

        <!-- Dernières publications -->
        <section class="card admin-panel">

            <div class="admin-section-heading">
                <div>
                    <h2>Dernières publications</h2>
                    <p>Les ressources pédagogiques récemment publiées.</p>
                </div>
            </div>

            <?php if (empty($recentPublications)): ?>

                <div class="empty-state">
                    <p>Aucune publication enregistrée pour le moment.</p>
                </div>

            <?php else: ?>

                <div class="admin-table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Enseignement</th>
                                <th>Auteur</th>
                                <th>Date de publication</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($recentPublications as $publication): ?>
                                <?php
                                $createdAt = strtotime(
                                    (string) ($publication['created_at'] ?? '')
                                );
                                ?>

                                <tr>
                                    <td>
                                        <strong><?= e($publication['title']) ?></strong>
                                    </td>

                                    <td>
                                        <?= e($publication['teaching_name']) ?>
                                    </td>

                                    <td>
                                        <?= e(
                                            $publication['first_name'] . ' ' .
                                            $publication['last_name']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= $createdAt !== false
                                            ? date('d/m/Y H:i', $createdAt)
                                            : '—' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

        <footer class="admin-footer">
            <p>CampusDocs — Plateforme de gestion des ressources pédagogiques.</p>
        </footer>

    </main>

</body>
</html>
