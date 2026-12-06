<?php
declare(strict_types=1);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

?>

<link rel="stylesheet" href="/assets/css/style.css">

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Modifier un enseignement</h1>
            <p>Mettre à jour les informations de cet enseignement.</p>
        </div>
    </div>

    <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert">
            <?= e($flashError) ?>
        </div>
    <?php endif; ?>

    <section class="card">

        <form method="POST" action="/?page=teaching-update">

            <?= csrfField() ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int) $teaching['id'] ?>"
            >

            <div class="form-group">
                <label for="code">Code de l'enseignement</label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    maxlength="30"
                    required
                    autocomplete="off"
                    value="<?= e($teaching['code']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="name">Nom de l'enseignement</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="150"
                    required
                    value="<?= e($teaching['name']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                ><?= e($teaching['description'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a href="/?page=teachings" class="btn btn-secondary">
                    Annuler
                </a>

            </div>

        </form>

    </section>

</div>
