<?php
require_once __DIR__ . '/../../../../bootstrap.php';

if (!function_exists('view_get')) {
    function view_get($source, $key, $default = '')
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

$certification = $certification ?? null;

$name = view_get($certification, 'name', 'Untitled certification');
$organization = view_get($certification, 'issuing_organization', 'Unknown organization');
$issueDate = view_get($certification, 'issue_date', '');
$expirationDate = view_get($certification, 'expiration_date', '');
$certUrl = view_get($certification, 'cert_url', '');
$createdAt = view_get($certification, 'created_at', '');

$ownerUsername = $ownerUsername ?? '';
$backUrl = $backUrl ?? 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($name); ?> | Certification</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card model-shell model-certification">
            <p class="eyebrow">Certification</p>
            <h1 class="model-title"><?php echo e($name); ?></h1>
            <?php if ($ownerUsername !== ''): ?>
                <p class="model-owner">From <?php echo e($ownerUsername); ?>'s website.</p>
            <?php endif; ?>

            <section class="model-section">
                <h2>Issuer</h2>
                <p class="model-description"><?php echo e($organization); ?></p>
            </section>

            <section class="model-section">
                <h2>Timeline</h2>
                <ul class="model-meta">
                    <li><strong>Issue date</strong><span><?php echo e($issueDate !== '' ? $issueDate : 'Not specified'); ?></span></li>
                    <li><strong>Expiration</strong><span><?php echo e($expirationDate !== '' ? $expirationDate : 'No expiration'); ?></span></li>
                    <li><strong>Added on</strong><span><?php echo e($createdAt !== '' ? $createdAt : 'Not available'); ?></span></li>
                </ul>
            </section>

            <div class="actions">
                <?php if ($certUrl !== ''): ?>
                    <a class="btn" href="<?php echo e($certUrl); ?>" target="_blank" rel="noopener noreferrer">View Certificate</a>
                <?php endif; ?>
                <a class="btn btn-ghost" href="<?php echo e($backUrl); ?>">Back</a>
            </div>
        </section>
    </main>
</body>

</html>