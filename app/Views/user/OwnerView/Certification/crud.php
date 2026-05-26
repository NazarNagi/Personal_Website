<?php
$isEdit = isset($certification) && $certification !== null;
$actionUrl = $isEdit ? "index.php?action=update_certification&id=" . $certification->getCertId() : "index.php?action=store_certification";
$title = $isEdit ? "Edit Certification" : "Create New Certification";
$btnText = $isEdit ? "Update Certification" : "Save Certification";

function escCert($val) { return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body style="background: #f4f7f6; padding: 40px 20px;">
<div class="crud-container">
    <h2><?= $title ?></h2>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="crud-form">
        
        <!-- Certification Basics -->
        <fieldset class="crud-fieldset">
            <legend>Certification Details</legend>
            
            <div class="form-group">
                <label for="name" class="form-label">Certification Name *</label>
                <input type="text" id="name" name="name" value="<?= $isEdit ? escCert($certification->getName()) : '' ?>" required class="form-control" placeholder="e.g. AWS Certified Solutions Architect">
            </div>

            <div class="form-group">
                <label for="issuing_organization" class="form-label">Issuing Organization *</label>
                <input type="text" id="issuing_organization" name="issuing_organization" value="<?= $isEdit ? escCert($certification->getIssuingOrganization()) : '' ?>" required class="form-control" placeholder="e.g. Amazon Web Services">
            </div>

            <div class="form-group">
                <label for="cert_url" class="form-label">Credential URL</label>
                <input type="url" id="cert_url" name="cert_url" value="<?= $isEdit ? escCert($certification->getCertUrl()) : '' ?>" placeholder="https://..." class="form-control">
            </div>

            <div class="form-group">
                <label for="certification_status" class="form-label">Status</label>
                <select id="certification_status" name="certification_status" class="form-control">
                    <option value="1" <?= $isEdit && $certification->getCertificationStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                    <option value="0" <?= $isEdit && $certification->getCertificationStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- Dates -->
        <fieldset class="crud-fieldset">
            <legend>Timeline</legend>
            <div class="form-row">
                <div class="form-col">
                    <label for="issue_date" class="form-label">Issue Date *</label>
                    <input type="date" id="issue_date" name="issue_date" value="<?= $isEdit ? escCert($certification->getIssueDate()) : '' ?>" required class="form-control">
                </div>
                <div class="form-col">
                    <label for="expiration_date" class="form-label">Expiration Date</label>
                    <input type="date" id="expiration_date" name="expiration_date" value="<?= $isEdit ? escCert($certification->getExpirationDate()) : '' ?>" class="form-control">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset class="crud-fieldset">
            <legend>Media Uploads</legend>
            <div class="form-group">
                <label for="certificate_file" class="form-label">Certificate Document / Image</label>
                <span class="form-help">Upload a scan (PDF or Image) of the certificate.</span>
                <!-- Accepts both images and PDF for certifications -->
                <input type="file" id="certificate_file" name="certificate_file" accept=".pdf, image/*">
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=certifications" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary"><?= $btnText ?></button>
        </div>
    </form>
</div>
</body>
</html>
