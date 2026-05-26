<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload New Media</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body style="background: #f4f7f6; padding: 40px 20px;">
<div class="crud-container" style="max-width: 600px;">
    <h2>Upload New Media</h2>
    <form action="index.php?action=store_media" method="POST" enctype="multipart/form-data" class="crud-form">
        
        <fieldset class="crud-fieldset">
            <legend>File Upload</legend>
            
            <div class="form-group">
                <label for="media_file" class="form-label">Select File *</label>
                <input type="file" id="media_file" name="media_file" required class="form-control">
                <span class="form-help">
                    Accepted formats: Images, Videos, Audio, PDF. Maximum size depends on server settings.
                </span>
            </div>
        </fieldset>

        <div class="form-actions">
            <a href="index.php?action=dashboard&page=media" class="btn btn-secondary">Cancel / Go Back</a>
            <button type="submit" class="btn btn-primary">Upload Media</button>
        </div>
    </form>
</div>
</body>
</html>