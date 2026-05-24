<div class="certification-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2>Create New Certification</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
        
        <!-- Certification Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Certification Details</legend>
            
            <div style="margin-bottom: 10px;">
                <label for="name" style="display: block; margin-bottom: 5px;">Certification Name *</label>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="e.g. AWS Certified Solutions Architect">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="issuing_organization" style="display: block; margin-bottom: 5px;">Issuing Organization *</label>
                <input type="text" id="issuing_organization" name="issuing_organization" required style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="e.g. Amazon Web Services">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="cert_url" style="display: block; margin-bottom: 5px;">Credential URL</label>
                <input type="url" id="cert_url" name="cert_url" placeholder="https://..." style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="certification_status" style="display: block; margin-bottom: 5px;">Status</label>
                <select id="certification_status" name="certification_status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="1">Active / Visible</option>
                    <option value="0">Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- Dates -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Timeline</legend>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label for="issue_date" style="display: block; margin-bottom: 5px;">Issue Date *</label>
                    <input type="date" id="issue_date" name="issue_date" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
                <div style="flex: 1;">
                    <label for="expiration_date" style="display: block; margin-bottom: 5px;">Expiration Date</label>
                    <input type="date" id="expiration_date" name="expiration_date" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Media Uploads</legend>
            <div style="margin-bottom: 15px;">
                <label for="certificate_file" style="display: block; margin-bottom: 5px; font-weight: bold;">Certificate Document / Image</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Upload a scan (PDF or Image) of the certificate.</p>
                <!-- Accepts both images and PDF for certifications -->
                <input type="file" id="certificate_file" name="certificate_file" accept=".pdf, image/*">
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="../index.php?page=certifications" style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel / Go Back</a>
            <button type="submit" style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                Save Certification
            </button>
        </div>
    </form>
</div>
