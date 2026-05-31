<?php
$isEdit = isset($certification) && $certification !== null;
$actionUrl = $isEdit ? "index.php?action=update_certification&id=" . $certification->getCertId() : "index.php?action=store_certification";
$title = $isEdit ? "Edit Certification" : "Create New Certification";
$btnText = $isEdit ? "Update Certification" : "Save Certification";

function escCert($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
    <link rel="stylesheet" href="/PHP/Personal_Website/public/assets/admin.css">
</head>
<body style="padding: 40px; display: block;">
    <div class="form-container">
        <h2><?= $title ?></h2>
        <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">

            <!-- Certification Basics -->
            <fieldset>
                <legend>Certification Details</legend>

                <div style="margin-bottom: 10px;">
                    <label for="name">Certification Name *</label>
                    <input type="text" id="name" name="name"
                        value="<?= $isEdit ? escCert($certification->getName()) : '' ?>" required
                        placeholder="e.g. AWS Certified Solutions Architect">
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="issuing_organization">Issuing Organization *</label>
                    <input type="text" id="issuing_organization" name="issuing_organization"
                        value="<?= $isEdit ? escCert($certification->getIssuingOrganization()) : '' ?>" required
                        placeholder="e.g. Amazon Web Services">
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="cert_url">Credential URL</label>
                    <input type="url" id="cert_url" name="cert_url"
                        value="<?= $isEdit ? escCert($certification->getCertUrl()) : '' ?>" placeholder="https://...">
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="certification_status">Status</label>
                    <select id="certification_status" name="certification_status">
                        <option value="1" <?= $isEdit && $certification->getCertificationStatus() == 1 ? 'selected' : '' ?>>Active / Visible</option>
                        <option value="0" <?= $isEdit && $certification->getCertificationStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden</option>
                    </select>
                </div>
            </fieldset>

            <!-- Dates -->
            <fieldset>
                <legend>Timeline</legend>
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label for="issue_date">Issue Date *</label>
                        <input type="date" id="issue_date" name="issue_date"
                            value="<?= $isEdit ? escCert($certification->getIssueDate()) : '' ?>" required>
                    </div>
                    <div style="flex: 1;">
                        <label for="expiration_date">Expiration Date</label>
                        <input type="date" id="expiration_date" name="expiration_date"
                            value="<?= $isEdit ? escCert($certification->getExpirationDate()) : '' ?>">
                    </div>
                </div>
            </fieldset>

            <!-- Media Uploads -->
            <fieldset>
                <legend>Media Uploads</legend>
                <div style="margin-bottom: 15px;">
                    <label for="certificate_file">Certificate Document / Image</label>
                    <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Upload a scan (PDF or Image) of the certificate.</p>
                    <input type="file" id="certificate_file" name="certificate_file" accept=".pdf, image/*">
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?action=dashboard&page=certifications" class="btn btn-secondary">Cancel / Go Back</a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?= $btnText ?>
                </button>
            </div>
        </form>
    </div>
</body>
</html>