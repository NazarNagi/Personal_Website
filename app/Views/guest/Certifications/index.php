<?php
$title = "Certifications | Portfolio";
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
            line-height: 1.6;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }
        .header p {
            font-size: 16px;
            color: #718096;
            margin-top: 8px;
        }
        .certifications-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .cert-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 24px;
            transition: all 0.3s ease;
        }
        .cert-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
        .cert-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            flex-shrink: 0;
            color: white;
        }
        .cert-details {
            flex-grow: 1;
        }
        .cert-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #2d3748;
        }
        .cert-org {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 8px;
        }
        .cert-meta {
            font-size: 14px;
            color: #a0aec0;
            display: flex;
            gap: 16px;
        }
        .cert-action {
            flex-shrink: 0;
        }
        .btn-view {
            background: #e2e8f0;
            color: #4a5568;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }
        .btn-view:hover {
            background: #cbd5e0;
            color: #1a202c;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
            background: #ffffff;
            border-radius: 12px;
            border: 1px dashed #cbd5e0;
        }
        @media (max-width: 640px) {
            .cert-card {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }
            .cert-meta {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <div class="header">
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
