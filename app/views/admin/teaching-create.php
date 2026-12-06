<?php
declare(strict_types=1);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

?>

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Nouvel enseignement</h1>
            <p>Ajouter un enseignement dans CampusDocs.</p>
        </div>
    </div>

    <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <form method="POST" action="/?page=teaching-create">

            <?= csrfField() ?>

            <div class="form-group">
                <label for="code">Code de l'enseignement</label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    maxlength="30"
                    placeholder="Exemple : SEC-WEB"
                    required
                    autocomplete="off"
                    value="<?= e($_POST['code'] ?? '') ?>"
                >

                <small>
                    Le code doit être unique. Exemple : SEC-WEB, BDD, RESEAUX.
                </small>
            </div>

            <div class="form-group">
                <label for="name">Nom de l'enseignement</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="150"
                    placeholder="Exemple : Sécurité Web"
                    required
                    value="<?= e($_POST['name'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Décrivez brièvement cet enseignement..."
                ><?= e($_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    Créer l'enseignement
                </button>

                <a href="/?page=teachings" class="btn btn-secondary">
                    Annuler
                </a>

            </div>

        </form>

    </section>

</div>
