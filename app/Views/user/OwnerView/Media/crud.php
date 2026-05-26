<div class="media-form-container" style="max-width: 600px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2>Upload New Media</h2>
    <form action="index.php?action=store_media" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 15px;">

        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">File Upload</legend>

            <div style="margin-bottom: 10px;">
                <label for="media_file" style="display: block; margin-bottom: 5px;">Select File *</label>
                <input type="file" id="media_file" name="media_file" required
                    style="width: 100%; padding: 8px; box-sizing: border-box;">
                <p style="font-size: 0.85em; color: #666; margin-top: 5px; margin-bottom: 0;">
                    Accepted formats: Images, Videos, Audio, PDF. Maximum size depends on server settings.
                </p>
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="index.php?action=dashboard&page=media"
                style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel
                / Go Back</a>
            <button type="submit"
                style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                Upload Media
            </button>
        </div>
    </form>
</div>