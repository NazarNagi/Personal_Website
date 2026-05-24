<div class="course-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2>Create New Course</h2>
    <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Use this to create a parent course. You can later add Lectures to this course.</p>
    <form action="" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">

        <!-- Course Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Course Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Course Title *</label>
                <input type="text" id="title" name="title" required style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="e.g. Advanced PHP Development">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="description" style="display: block; margin-bottom: 5px;">Course Description</label>
                <textarea id="description" name="description" rows="5" style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="Provide an overview of what students will learn..."></textarea>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="status" style="display: block; margin-bottom: 5px;">Publication Status</label>
                <select id="status" name="status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="draft">Draft (Hidden from students)</option>
                    <option value="published">Published (Live to students)</option>
                </select>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1 - Direct FK + Polymorphic) -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Course Media</legend>

            <div style="margin-bottom: 15px;">
                <label for="thumbnail_media" style="display: block; margin-bottom: 5px; font-weight: bold;">Course Thumbnail *</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">This will be stored directly as `thumbnail_media_id` in the course table.</p>
                <input type="file" id="thumbnail_media" name="thumbnail_media" accept="image/*" required>
            </div>

            <div>
                <label for="promotional_video" style="display: block; margin-bottom: 5px; font-weight: bold;">Promotional Video (Optional)</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">A short teaser reel for the course landing page. Linked via polymorphic `entity_media`.</p>
                <input type="file" id="promotional_video" name="promotional_video" accept="video/mp4, video/webm">
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="../index.php?page=courses" style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel / Go Back</a>
            <button type="submit" style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                Save Course
            </button>
        </div>
    </form>
</div>