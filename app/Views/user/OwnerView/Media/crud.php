<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload New Media - Admin Panel</title>
    <link rel="stylesheet" href="/PHP/Personal_Website/public/assets/admin.css">
</head>
<body style="padding: 40px; display: block;">
    <div class="form-container">
        <h2>Upload New Media</h2>
        <form action="index.php?action=store_media" method="POST" enctype="multipart/form-data">

            <fieldset>
                <legend>File Upload</legend>

                <div style="margin-bottom: 10px;">
                    <label for="media_file">Select File *</label>
                    <input type="file" id="media_file" name="media_file" required>
                    <p style="font-size: 0.85em; color: #666; margin-top: 5px; margin-bottom: 0;">
                        Accepted formats: Images, Videos, Audio, PDF. Maximum size depends on server settings.
                    </p>
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?action=dashboard&page=media" class="btn btn-secondary">Cancel / Go Back</a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Upload Media
                </button>
            </div>
        </form>
    </div>
</body>
</html>