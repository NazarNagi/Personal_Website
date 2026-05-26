<?php
$title = $certification->getName() . " | Certification";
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
        <a href="<?php echo frontControllerUrl(['action' => 'certifications']); ?>" class="back-link">&larr; Back to Certifications</a>
        
        <div class="cert-card--detail">
            <div class="cert-icon cert-icon--large">🏆</div>
            <h1 class="cert-title--hero"><?php echo htmlspecialchars($certification->getName()); ?></h1>
            <div class="cert-org--hero"><?php echo htmlspecialchars($certification->getIssuingOrganization()); ?></div>
            
            <div class="cert-details-grid">
                <div class="detail-item">
                    <span class="detail-label">Issue Date</span>
                    <span class="detail-value">
                        <?php echo $certification->getIssueDate() ? htmlspecialchars(date('F j, Y', strtotime($certification->getIssueDate()))) : 'N/A'; ?>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Expiration Date</span>
                    <span class="detail-value">
                        <?php echo $certification->getExpirationDate() ? htmlspecialchars(date('F j, Y', strtotime($certification->getExpirationDate()))) : 'Does not expire'; ?>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Credential ID</span>
                    <span class="detail-value">
                        <?php echo $certification->getCredentialId() ? htmlspecialchars($certification->getCredentialId()) : 'N/A'; ?>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value">
                        <?php echo $certification->getCertificationStatus() == 1 ? 'Active' : 'Inactive'; ?>
                    </span>
                </div>
            </div>

            <?php if ($certification->getCertUrl()): ?>
                <a href="<?php echo htmlspecialchars($certification->getCertUrl()); ?>" target="_blank" class="btn btn-primary">Verify Credential Online</a>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>