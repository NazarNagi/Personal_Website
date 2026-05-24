<div class="media-library-container" style="max-width: 1000px; margin: 0 auto; padding: 20px; font-family: sans-serif;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Media Library</h2>
        <a href="../index.php?page=dashboard" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">&larr; Back to Dashboard</a>
    </div>

    <!-- Upload New Media Section -->
    <fieldset style="padding: 20px; border: 1px dashed #007BFF; border-radius: 5px; background-color: #f8fbff; margin-bottom: 30px;">
        <legend style="font-weight: bold; color: #007BFF;">Upload New File</legend>
        <form action="" method="POST" enctype="multipart/form-data" style="display: flex; gap: 15px; align-items: center;">
            <div style="flex: 1;">
                <input type="file" id="media_upload" name="media_upload[]" accept="image/*, .pdf, .zip, .mp4" multiple style="width: 100%;">
                <p style="font-size: 0.85em; color: #666; margin: 5px 0 0 0;">You can select multiple files to upload at once.</p>
            </div>
            <button type="submit" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; white-space: nowrap;">
                Upload Media
            </button>
        </form>
    </fieldset>

    <!-- Gallery Collection View -->
    <div class="media-gallery" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">

        <!-- MOCK MEDIA ITEM 1 -->
        <div style="border: 1px solid #ddd; border-radius: 5px; overflow: hidden; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div style="height: 150px; background-color: #eee; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <!-- Replace src with actual PHP dynamic URL later -->
                <img src="https://via.placeholder.com/250x150?text=Preview+Image" alt="Mock Image" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div style="padding: 10px;">
                <p style="margin: 0 0 5px 0; font-size: 0.9em; font-weight: bold; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="weather_app_cover.jpg">weather_app_cover.jpg</p>
                <p style="margin: 0 0 10px 0; font-size: 0.8em; color: #888;">image/jpeg • 450 KB</p>

                <div style="display: flex; gap: 5px;">
                    <button type="button" style="flex: 1; padding: 5px; font-size: 0.8em; background-color: #28a745; color: white; border: none; border-radius: 3px; cursor: pointer;" title="Copy File URL">Copy URL</button>
                    <button type="button" style="padding: 5px; font-size: 0.8em; background-color: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;" title="Delete File">Delete</button>
                </div>
            </div>
        </div>

        <!-- MOCK MEDIA ITEM 2 (Document) -->
        <div style="border: 1px solid #ddd; border-radius: 5px; overflow: hidden; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div style="height: 150px; background-color: #f5f5f5; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #ddd;">
                <span style="font-size: 2em; color: #999;">📄 PDF</span>
            </div>
            <div style="padding: 10px;">
                <p style="margin: 0 0 5px 0; font-size: 0.9em; font-weight: bold; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="aws_cert_2026.pdf">aws_cert_2026.pdf</p>
                <p style="margin: 0 0 10px 0; font-size: 0.8em; color: #888;">application/pdf • 1.2 MB</p>

                <div style="display: flex; gap: 5px;">
                    <button type="button" style="flex: 1; padding: 5px; font-size: 0.8em; background-color: #28a745; color: white; border: none; border-radius: 3px; cursor: pointer;">Copy URL</button>
                    <button type="button" style="padding: 5px; font-size: 0.8em; background-color: #dc3545; color: white; border: none; border-radius: 3px; cursor: pointer;">Delete</button>
                </div>
            </div>
        </div>

        <!-- Add more dynamic items using a PHP foreach loop here later -->

    </div>
</div>