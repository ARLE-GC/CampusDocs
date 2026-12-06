<?php
declare(strict_types=1);

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;

unset($_SESSION['flash_success'], $_SESSION['flash_error']);

/*
 * Préparer les utilisateurs disponibles.
 * Seuls les comptes actifs ETUDIANT et ENSEIGNANT
 * peuvent être proposés pour une nouvelle affectation.
 */
$availableUsers = array_values(array_filter(
    $users ?? [],
    static function (array $availableUser): bool {
        return
            (int) ($availableUser['is_active'] ?? 0) === 1
            && in_array(
                $availableUser['role'] ?? '',
                ['ETUDIANT', 'ENSEIGNANT'],
                true
            );
    }
));

?>

<link rel="stylesheet" href="/assets/css/style.css">

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Gestion des affectations</h1>

            <p>
                Enseignement :
                <strong><?= e($teaching['name']) ?></strong>
                (<?= e($teaching['code']) ?>)
            </p>
        </div>

        <a href="/?page=teachings" class="btn btn-secondary">
            Retour aux enseignements
        </a>
    </div>

    <!-- MESSAGES -->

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


    <!-- FORMULAIRE D'AFFECTATION -->

    <section class="card">

        <h2>Affecter un utilisateur</h2>

        <?php if (empty($availableUsers)): ?>

            <div class="empty-state">
                <p>
                    Aucun utilisateur actif disponible pour une nouvelle
                    affectation.
                </p>
            </div>

        <?php else: ?>

            <form method="POST" action="/?page=teaching-assign">

                <?= csrfField() ?>

                <input
                    type="hidden"
                    name="teaching_id"
                    value="<?= (int) $teaching['id'] ?>"
                >

                <div class="form-group">

                    <label for="user_id">
                        Utilisateur
                    </label>

                    <select
                        id="user_id"
                        name="user_id"
                        required
                    >

                        <option value="">
                            Sélectionner un utilisateur
                        </option>

                        <?php foreach ($availableUsers as $availableUser): ?>

                            <option
                                value="<?= (int) $availableUser['id'] ?>"
                                data-role="<?= e($availableUser['role']) ?>"
                            >
                                <?= e(
                                    $availableUser['first_name']
                                    . ' '
                                    . $availableUser['last_name']
                                ) ?>

                                — <?= e($availableUser['email']) ?>

                                (<?= e($availableUser['role']) ?>)

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="role">
                        Rôle dans l'enseignement
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        disabled
                    >
                        <option value="">
                            Sélectionner d'abord un utilisateur
                        </option>

                        <option value="ETUDIANT">
                            Étudiant
                        </option>

                        <option value="ENSEIGNANT">
                            Enseignant
                        </option>

                    </select>

                    <small>
                        Le rôle est automatiquement déterminé à partir
                        du compte sélectionné.
                    </small>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Affecter à cet enseignement
                    </button>

                </div>

            </form>

        <?php endif; ?>

    </section>


    <!-- LISTE DES UTILISATEURS AFFECTÉS -->

    <section class="card">

        <h2>Utilisateurs affectés</h2>

        <?php if (empty($assignments)): ?>

            <div class="empty-state">
                <p>
                    Aucun utilisateur n'est affecté à cet enseignement.
                </p>
            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Statut du compte</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($assignments as $assignment): ?>

                            <tr>

                                <td>
                                    <?= e(
                                        $assignment['first_name']
                                        . ' '
                                        . $assignment['last_name']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($assignment['email']) ?>
                                </td>

                                <td>

                                    <?php if ($assignment['role'] === 'ENSEIGNANT'): ?>

                                        <span class="badge badge-info">
                                            Enseignant
                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-secondary">
                                            Étudiant
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if (
                                        (int) $assignment['is_active'] === 1
                                    ): ?>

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

                                    <form
                                        method="POST"
                                        action="/?page=teaching-unassign"
                                        onsubmit="return confirm('Retirer cette affectation ?');"
                                    >

                                        <?= csrfField() ?>

                                        <input
                                            type="hidden"
                                            name="teaching_id"
                                            value="<?= (int) $teaching['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="user_id"
                                            value="<?= (int) $assignment['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="role"
                                            value="<?= e($assignment['role']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-small btn-danger"
                                        >
                                            Retirer
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>


    <div class="page-footer">

        <a href="/?page=teachings">
            ← Retour aux enseignements
        </a>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const userSelect = document.getElementById('user_id');
    const roleSelect = document.getElementById('role');

    if (!userSelect || !roleSelect) {
        return;
    }

    function updateRole() {
        const selectedOption =
            userSelect.options[userSelect.selectedIndex];

        const selectedRole =
            selectedOption?.dataset.role || '';

        roleSelect.value = selectedRole;
        roleSelect.disabled = selectedRole === '';
    }

    userSelect.addEventListener('change', updateRole);

    updateRole();
});
</script>
