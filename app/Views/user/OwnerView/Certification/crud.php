<?php
require_once __DIR__ . '/../../../../../bootstrap.php';

if (!function_exists('crud_get')) {
    function crud_get($source, $key, $default = '')
    {
        if (is_array($source) && array_key_exists($key, $source)) {
            return $source[$key];
        }

        if (is_object($source) && isset($source->$key)) {
            return $source->$key;
        }

        return $default;
    }
}

$mode = $mode ?? 'create';
$ownerUsername = $ownerUsername ?? ($_SESSION['username'] ?? 'owner');
$formAction = $formAction ?? '';
$certifications = $certifications ?? [];
$certForm = $certForm ?? [];

$name = crud_get($certForm, 'name');
$organization = crud_get($certForm, 'issuing_organization');
$issueDate = crud_get($certForm, 'issue_date');
$expirationDate = crud_get($certForm, 'expiration_date');
$certUrl = crud_get($certForm, 'cert_url');
$status = (string) crud_get($certForm, 'certification_status', '1');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certification CRUD</title>
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/auth.css')); ?>">
</head>

<body>
    <main class="page">
        <section class="card crud-shell">
            <header class="crud-header">
                <p class="eyebrow">Owner View</p>
                <h1>Certifications CRUD</h1>
                <p class="crud-subtitle">Manage certifications for <?php echo e($ownerUsername); ?>.</p>
            </header>

            <section class="crud-grid">
                <article class="crud-panel">
                    <h2><?php echo e($mode === 'edit' ? 'Update Certification' : 'Create Certification'); ?></h2>
                    <form class="crud-form" action="<?php echo e($formAction); ?>" method="post">
                        <div class="form-group">
                            <label for="cert-name">Certification Name</label>
                            <input id="cert-name" type="text" name="name" value="<?php echo e($name); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="cert-org">Issuing Organization</label>
                            <input id="cert-org" type="text" name="issuing_organization" value="<?php echo e($organization); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="cert-issue-date">Issue Date</label>
                            <input id="cert-issue-date" type="date" name="issue_date" value="<?php echo e($issueDate); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="cert-expiration-date">Expiration Date</label>
                            <input id="cert-expiration-date" type="date" name="expiration_date" value="<?php echo e($expirationDate); ?>">
                        </div>

                        <div class="form-group">
                            <label for="cert-url">Certificate URL</label>
                            <input id="cert-url" type="url" name="cert_url" value="<?php echo e($certUrl); ?>">
                        </div>

                        <div class="form-group">
                            <label for="cert-status">Status</label>
                            <select id="cert-status" name="certification_status">
                                <option value="1" <?php echo $status === '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo $status === '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="crud-actions">
                            <button class="btn" type="submit"><?php echo e($mode === 'edit' ? 'Update Certification' : 'Create Certification'); ?></button>
                            <a class="btn btn-ghost" href="index.php?action=dashboard">Cancel</a>
                        </div>
                    </form>
                </article>

                <article class="crud-panel">
                    <h2>Your Certifications</h2>
                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Issuer</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($certifications)): ?>
                                    <?php foreach ($certifications as $cert): ?>
                                        <?php $isActive = (string) crud_get($cert, 'certification_status', '1') === '1'; ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e(crud_get($cert, 'name', 'Untitled')); ?></strong><br>
                                                <span><?php echo e(crud_get($cert, 'issue_date', '-')); ?></span>
                                            </td>
                                            <td><?php echo e(crud_get($cert, 'issuing_organization', '-')); ?></td>
                                            <td><span class="status-pill <?php echo $isActive ? 'status-valid' : 'status-expired'; ?>"><?php echo $isActive ? 'Active' : 'Inactive'; ?></span></td>
                                            <td>
                                                <a class="btn btn-ghost btn-small" href="#">Edit</a>
                                                <a class="btn btn-danger btn-small" href="#">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4">No certifications yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        </section>
    </main>
</body>

</html>