<div class="project-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2>Create New Project</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">

        <!-- Project Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Project Details</legend>
            <div style="margin-bottom: 10px;">
                <label for="name" style="display: block; margin-bottom: 5px;">Project Name *</label>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="description" style="display: block; margin-bottom: 5px;">Description</label>
                <textarea id="description" name="description" rows="5" style="width: 100%; padding: 8px; box-sizing: border-box;"></textarea>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="project_status" style="display: block; margin-bottom: 5px;">Project Status</label>
                <select id="project_status" name="project_status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="1">Active / Published</option>
                    <option value="0">Draft / Hidden</option>
                </select>
            </div>
        </fieldset>

        <!-- URLs -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Links</legend>
            <div style="margin-bottom: 10px;">
                <label for="repository_url" style="display: block; margin-bottom: 5px;">Repository URL</label>
                <input type="url" id="repository_url" name="repository_url" placeholder="https://github.com/..." style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="live_url" style="display: block; margin-bottom: 5px;">Live URL</label>
                <input type="url" id="live_url" name="live_url" placeholder="https://..." style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>
        </fieldset>

        <!-- Dates -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Timeline</legend>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label for="start_date" style="display: block; margin-bottom: 5px;">Start Date</label>
                    <input type="date" id="start_date" name="start_date" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
                <div style="flex: 1;">
                    <label for="end_date" style="display: block; margin-bottom: 5px;">End Date</label>
                    <input type="date" id="end_date" name="end_date" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Media Uploads</legend>
            <div style="margin-bottom: 15px;">
                <label for="main_cover" style="display: block; margin-bottom: 5px; font-weight: bold;">Main Cover Image *</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">This will be the primary thumbnail for the project.</p>
                <input type="file" id="main_cover" name="main_cover" accept="image/*" required>
            </div>

            <div>
                <label for="gallery_images" style="display: block; margin-bottom: 5px; font-weight: bold;">Additional Screenshots / Gallery</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Hold CTRL (or CMD) to select multiple files.</p>
                <input type="file" id="gallery_images" name="gallery_images[]" accept="image/*" multiple>
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="../index.php?page=projects" style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel / Go Back</a>
            <button type="submit" style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                Save Project
            </button>
        </div>
    </form>
</div>