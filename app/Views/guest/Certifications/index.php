<?php
$title = "Certifications | Portfolio";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container--reading">
        <div class="page-header">
            <h1>Certifications</h1>
            <p>Professional credentials and achievements.</p>
        </div>

        <div class="certifications-list">
            <?php if (empty($certifications)): ?>
                <div class="empty-state">
                    <p>No active certifications found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($certifications as $cert): ?>
                    <div class="cert-card">
                        <div class="cert-icon">🏆</div>
                        <div class="cert-details">
                            <h2 class="cert-title"><?php echo htmlspecialchars($cert->getName()); ?></h2>
                            <div class="cert-org"><?php echo htmlspecialchars($cert->getIssuingOrganization()); ?></div>
                            <div class="cert-meta">
                                <span>Issued: <?php echo htmlspecialchars($cert->getIssueDate() ? date('M Y', strtotime($cert->getIssueDate())) : 'N/A'); ?></span>
                                <?php if ($cert->getExpirationDate()): ?>
                                    <span>Expires: <?php echo htmlspecialchars(date('M Y', strtotime($cert->getExpirationDate()))); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($cert->getCertUrl()): ?>
                            <div class="cert-action">
                                <a href="<?php echo htmlspecialchars($cert->getCertUrl()); ?>" target="_blank" class="btn-view">View Credential</a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>
