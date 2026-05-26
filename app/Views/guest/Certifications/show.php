<?php
$title = $certification->getName() . " | Certification";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f7fafc;
            color: #1a202c;
            line-height: 1.8;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 24px;
            color: #718096;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .back-link:hover {
            color: #2d3748;
        }
        .cert-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .cert-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
            color: white;
            margin: 0 auto 24px;
            box-shadow: 0 4px 12px rgba(253, 160, 133, 0.3);
        }
        .cert-title {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #2d3748;
        }
        .cert-org {
            font-size: 20px;
            color: #4a5568;
            margin-bottom: 32px;
            font-weight: 500;
        }
        .cert-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 40px;
            background: #f7fafc;
            padding: 24px;
            border-radius: 8px;
            text-align: left;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718096;
            font-weight: 700;
        }
        .detail-value {
            font-size: 16px;
            color: #2d3748;
            font-weight: 500;
        }
        .btn-primary {
            display: inline-block;
            background: #2b6cb0;
            color: white;
            padding: 12px 32px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #2c5282;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(43, 108, 176, 0.2);
        }
        @media (max-width: 640px) {
            .cert-details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <a href="<?php echo frontControllerUrl(['action' => 'certifications']); ?>" class="back-link">&larr; Back to Certifications</a>
        
        <div class="cert-card">
            <div class="cert-icon">🏆</div>
            <h1 class="cert-title"><?php echo htmlspecialchars($certification->getName()); ?></h1>
            <div class="cert-org"><?php echo htmlspecialchars($certification->getIssuingOrganization()); ?></div>
            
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
                <a href="<?php echo htmlspecialchars($certification->getCertUrl()); ?>" target="_blank" class="btn-primary">Verify Credential Online</a>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>
</body>
</html>