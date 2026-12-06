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
    <title>CampusDocs - Espace enseignant</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 20px 6%;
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

        .logout button {
            padding: 10px 16px;
            border: 1px solid white;
            border-radius: 6px;
            background: transparent;
            color: white;
            cursor: pointer;
        }

        main {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .welcome,
        .panel,
        .stat {
            background: white;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .welcome h2 {
            margin-top: 0;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat strong {
            display: block;
            font-size: 30px;
            color: #1d4ed8;
            margin-top: 8px;
        }

        .teaching-list,
        .publication-list {
            display: grid;
            gap: 14px;
        }

        .teaching,
        .publication {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 18px;
        }

        .teaching h3,
        .publication h3 {
            margin-top: 0;
            color: #1e40af;
        }

        .muted {
            color: #64748b;
            font-size: 14px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .search-form button {
            padding: 12px 18px;
            border: 0;
            border-radius: 6px;
            background: #1d4ed8;
            color: white;
            cursor: pointer;
        }

        .empty {
            padding: 18px;
            background: #f8fafc;
            border-radius: 8px;
            color: #64748b;
        }

        .success,
        .error {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .resource-link {
            display: inline-block;
            margin-top: 10px;
            color: #1d4ed8;
            font-weight: bold;
        }

        .publication-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .action-button {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-button {
            background: #dbeafe;
            color: #1e40af;
        }

        .delete-button {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 550px) {
            .search-form {
                flex-direction: column;
            }

            .search-form button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>CampusDocs</h1>

        <form class="logout" method="POST" action="/?page=logout">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >
            <button type="submit">Se déconnecter</button>
        </form>
    </header>

    <main>

        <section class="welcome">
            <h2>
                Bonjour
                <?= e($user['first_name'] . ' ' . $user['last_name']) ?> !
            </h2>

            <p>Bienvenue dans votre espace enseignant CampusDocs.</p>

            <p class="muted">
                Gérez les ressources pédagogiques de vos enseignements.
            </p>
        </section>

        <?php if (is_string($message) && $message !== ''): ?>
            <div class="success" role="status">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <?php if (is_string($flashError) && $flashError !== ''): ?>
            <div class="error" role="alert">
                <?= e($flashError) ?>
            </div>
        <?php endif; ?>

        <section class="panel">

            <h2>Ajouter une publication</h2>

            <p class="muted">
                Partagez une ressource pédagogique avec les étudiants
                de l'un de vos enseignements.
            </p>

            <?php if (empty($teachings)): ?>

                <p class="empty">
                    Vous devez être affecté à un enseignement actif
                    pour pouvoir publier une ressource.
                </p>

            <?php else: ?>

                <form method="POST" action="/?page=publication-create">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <div style="margin-bottom: 16px;">
                        <label for="title">Titre de la publication</label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            maxlength="255"
                            required
                            style="display:block;width:100%;padding:12px;margin-top:6px;border:1px solid #cbd5e1;border-radius:6px;"
                            placeholder="Exemple : Introduction à la sécurité Web"
                        >
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="description">Description</label>

                        <textarea
                            id="description"
                            name="description"
                            maxlength="10000"
                            rows="5"
                            required
                            style="display:block;width:100%;padding:12px;margin-top:6px;border:1px solid #cbd5e1;border-radius:6px;"
                            placeholder="Présentez brièvement la ressource pédagogique..."
                        ></textarea>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label for="resource_url">URL de la ressource</label>

                        <input
                            type="url"
                            id="resource_url"
                            name="resource_url"
                            maxlength="2048"
                            required
                            style="display:block;width:100%;padding:12px;margin-top:6px;border:1px solid #cbd5e1;border-radius:6px;"
                            placeholder="https://exemple.com/ressource"
                        >
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="teaching_id">Enseignement concerné</label>

                        <select
                            id="teaching_id"
                            name="teaching_id"
                            required
                            style="display:block;width:100%;padding:12px;margin-top:6px;border:1px solid #cbd5e1;border-radius:6px;background:white;"
                        >
                            <option value="">-- Choisir un enseignement --</option>

                            <?php foreach ($teachings as $teaching): ?>
                                <option value="<?= (int) $teaching['id'] ?>">
                                    <?= e($teaching['name']) ?>
                                    (<?= e($teaching['code']) ?>)
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button
                        type="submit"
                        style="padding:12px 20px;border:0;border-radius:6px;background:#1d4ed8;color:white;font-weight:bold;cursor:pointer;"
                    >
                        Publier la ressource
                    </button>

                </form>

            <?php endif; ?>

        </section>

        <section class="stats">

            <div class="stat">
                <span>Mes enseignements</span>
                <strong><?= count($teachings) ?></strong>
            </div>

            <div class="stat">
                <span>Mes publications</span>
                <strong><?= count($publications) ?></strong>
            </div>

        </section>

        <section class="panel">

            <h2>Mes enseignements</h2>

            <?php if (empty($teachings)): ?>

                <p class="empty">
                    Aucun enseignement ne vous est actuellement attribué.
                </p>

            <?php else: ?>

                <div class="teaching-list">

                    <?php foreach ($teachings as $teaching): ?>

                        <article class="teaching">

                            <h3><?= e($teaching['name']) ?></h3>

                            <p class="muted">
                                Code : <?= e($teaching['code']) ?>
                            </p>

                            <p>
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

        <section class="panel">

            <h2>Mes publications</h2>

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
                >

                <button type="submit">Rechercher</button>

            </form>

            <?php if (empty($publications)): ?>

                <p class="empty">
                    <?php if (is_string($search) && trim($search) !== ''): ?>
                        Aucune publication ne correspond à votre recherche.
                    <?php else: ?>
                        Vous n'avez encore aucune publication.
                    <?php endif; ?>
                </p>

            <?php else: ?>

                <div class="publication-list">

                    <?php foreach ($publications as $publication): ?>

                        <article class="publication">

                            <h3><?= e($publication['title']) ?></h3>

                            <p>
                                <?= nl2br(e(
                                    $publication['description']
                                    ?? ''
                                )) ?>
                            </p>

                            <p class="muted">
                                Enseignement :
                                <?= e($publication['teaching_name']) ?>
                                (<?= e($publication['teaching_code']) ?>)
                            </p>

                            <p class="muted">
                                Publié le :
                                <?= e($publication['created_at']) ?>
                            </p>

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

                                <a
                                    class="resource-link"
                                    href="<?= e($url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Consulter la ressource
                                </a>

                            <?php else: ?>

                                <p class="muted">
                                    Adresse de ressource invalide.
                                </p>

                            <?php endif; ?>

                            <div class="publication-actions">

                                <a
                                    class="action-button edit-button"
                                    href="/?page=publication-edit&id=<?= (int) $publication['id'] ?>"
                                >
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    action="/?page=publication-delete"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette publication ?');"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(csrfToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="publication_id"
                                        value="<?= (int) $publication['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button delete-button"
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

</body>
</html>
