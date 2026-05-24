<div class="lecture-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2>Add New Lecture</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">

        <!-- Parent Course Selection -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Course Assignment</legend>
            <div style="margin-bottom: 0;">
                <label for="course_id" style="display: block; margin-bottom: 5px;">Select Parent Course *</label>
                <!-- This dropdown would be populated via database query from the 'course' table -->
                <?php $selected_course = isset($_GET['course_id']) ? $_GET['course_id'] : ''; ?>
                <select id="course_id" name="course_id" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="">-- Select a Course --</option>
                    <option value="1" <?= $selected_course == 1 ? 'selected' : '' ?>>Introduction to PHP</option>
                    <option value="2" <?= $selected_course == 2 ? 'selected' : '' ?>>Advanced Database Architecture</option>
                    <option value="3" <?= $selected_course == 3 ? 'selected' : '' ?>>Advanced PHP OOP</option>
                </select>
            </div>
        </fieldset>

        <!-- Lecture Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Lecture Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Lecture Title *</label>
                <input type="text" id="title" name="title" required style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="e.g. Chapter 1: Syntax Basics">
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 10px;">
                <div style="flex: 1;">
                    <label for="order_index" style="display: block; margin-bottom: 5px;">Order / Chapter Number</label>
                    <input type="number" id="order_index" name="order_index" min="0" value="0" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
                <div style="flex: 1;">
                    <label for="lecture_status" style="display: block; margin-bottom: 5px;">Visibility Status</label>
                    <select id="lecture_status" name="lecture_status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                        <option value="1">Active / Visible</option>
                        <option value="0">Draft / Hidden</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 0;">
                <label for="content" style="display: block; margin-bottom: 5px;">Lecture Text/Notes</label>
                <textarea id="content" name="content" rows="10" style="width: 100%; padding: 8px; box-sizing: border-box; font-family: monospace;" placeholder="Enter lecture textual content here..."></textarea>
            </div>
        </fieldset>

        <!-- Media Uploads (Polymorphic entity_media) -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Lecture Media & Attachments</legend>

            <!-- Video / Main Media -->
            <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                <label for="main_video" style="display: block; margin-bottom: 5px; font-weight: bold;">Main Video File (Optional)</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">If this lecture has a hosted video file. Will be linked as `primary_video` in entity_media.</p>
                <input type="file" id="main_video" name="main_video" accept="video/mp4, video/webm">
            </div>

            <!-- Documents / Attachments -->
            <div>
                <label for="lecture_attachments" style="display: block; margin-bottom: 5px; font-weight: bold;">Downloadable Materials</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Upload code snippets (.zip), slides (.pdf), or extra images. Will be linked as `attachment` in entity_media.</p>
                <input type="file" id="lecture_attachments" name="lecture_attachments[]" accept=".pdf, .zip, image/*" multiple>
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <?php $back_url = isset($_GET['course_id']) ? "../index.php?page=view_course&id=" . htmlspecialchars($_GET['course_id']) : "../index.php?page=courses"; ?>
            <a href="<?= $back_url ?>" style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel / Go Back</a>
            <button type="submit" style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                Save Lecture
            </button>
        </div>
    </form>
</div>