<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | CampusDocs</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        header p {
            margin: 6px 0 0;
            color: #cbd5e1;
        }

        .logout button {
            background: #dc2626;
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 10px 16px;
            cursor: pointer;
        }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 8px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .action-card {
            display: block;
            padding: 22px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-decoration: none;
            color: #1e293b;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s, border-color 0.2s;
        }

        .action-card:hover {
            transform: translateY(-3px);
            border-color: #2563eb;
        }

        .action-card h3 {
            margin: 0 0 9px;
            color: #1d4ed8;
            font-size: 17px;
        }

        .action-card p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .stat-card h3 {
            margin: 0 0 12px;
            font-size: 14px;
            color: #64748b;
        }

        .stat-card strong {
            font-size: 30px;
            color: #172554;
        }

        .panel {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
            overflow-x: auto;
        }

        .panel h2 {
            margin-top: 0;
            font-size: 19px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
        }

        .status-active {
            color: #15803d;
            font-weight: bold;
        }

        .status-inactive {
            color: #dc2626;
            font-weight: bold;
        }

        .role {
            font-weight: bold;
        }

        .panel-link {
            display: inline-block;
            margin-top: 15px;
            color: #1d4ed8;
            font-weight: bold;
            text-decoration: none;
        }

        .panel-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px;
            }

            main {
                padding: 0 12px;
            }

            .stat-card strong {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div>
            <h1>CampusDocs</h1>
            <p>Espace d'administration</p>
        </div>

        <form class="logout" method="POST" action="/?page=logout">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <button type="submit">Déconnexion</button>
        </form>
    </header>

    <main>

        <section class="welcome">
            <h2>
                Bienvenue,
                <?= e($user['first_name'] . ' ' . $user['last_name']) ?>
            </h2>

            <p>Voici un aperçu général de la plateforme CampusDocs.</p>
        </section>

        <section class="quick-actions">

            <a href="/?page=users" class="action-card">
                <h3>Gestion des utilisateurs</h3>
                <p>
                    Consulter les comptes, rechercher un utilisateur,
                    créer un compte, modifier un rôle ou gérer son statut.
                </p>
            </a>

            <a href="/?page=user-create" class="action-card">
                <h3>Créer un utilisateur</h3>
                <p>
                    Ajouter un étudiant, un enseignant ou un administrateur.
                </p>
            </a>

        </section>

        <section class="stats">

            <article class="stat-card">
                <h3>Utilisateurs</h3>
                <strong><?= (int) $stats['total_users'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Étudiants</h3>
                <strong><?= (int) $stats['total_students'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Enseignants</h3>
                <strong><?= (int) $stats['total_teachers'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Administrateurs</h3>
                <strong><?= (int) $stats['total_admins'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Comptes actifs</h3>
                <strong><?= (int) $stats['active_users'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Comptes désactivés</h3>
                <strong><?= (int) $stats['inactive_users'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Enseignements</h3>
                <strong><?= (int) $stats['total_teachings'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Enseignements actifs</h3>
                <strong><?= (int) $stats['active_teachings'] ?></strong>
            </article>

            <article class="stat-card">
                <h3>Publications</h3>
                <strong><?= (int) $stats['total_publications'] ?></strong>
            </article>

        </section>

        <section class="panel">
            <h2>Derniers utilisateurs créés</h2>

            <?php if (empty($recentUsers)): ?>
                <p>Aucun utilisateur enregistré.</p>
            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Création</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($recentUsers as $recentUser): ?>
                            <tr>
                                <td>
                                    <?= e($recentUser['first_name'] . ' ' . $recentUser['last_name']) ?>
                                </td>

                                <td><?= e($recentUser['email']) ?></td>

                                <td class="role">
                                    <?= e($recentUser['role']) ?>
                                </td>

                                <td>
                                    <?php if ((int) $recentUser['is_active'] === 1): ?>
                                        <span class="status-active">Actif</span>
                                    <?php else: ?>
                                        <span class="status-inactive">Désactivé</span>
                                    <?php endif; ?>
                                </td>

                                <?php
                                $createdAt = strtotime((string) ($recentUser['created_at'] ?? ''));
                                ?>

                                <td>
                                    <?= $createdAt !== false ? date('d/m/Y H:i', $createdAt) : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

            <a href="/?page=users" class="panel-link">
                Voir tous les utilisateurs →
            </a>
        </section>

        <section class="panel">
            <h2>Dernières publications</h2>

            <?php if (empty($recentPublications)): ?>
                <p>Aucune publication enregistrée.</p>
            <?php else: ?>

                <table>
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Enseignement</th>
                            <th>Auteur</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($recentPublications as $publication): ?>
                            <tr>
                                <td><?= e($publication['title']) ?></td>
                                <td><?= e($publication['teaching_name']) ?></td>
                                <td>
                                    <?= e($publication['first_name'] . ' ' . $publication['last_name']) ?>
                                </td>
                                <?php
                                $createdAt = strtotime((string) ($recentUser['created_at'] ?? ''));
                                ?>

                                <td>
                                    <?= $createdAt !== false ? date('d/m/Y H:i', $createdAt) : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </section>

    </main>

</body>

</html>