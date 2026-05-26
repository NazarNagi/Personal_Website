<?php
$isEdit = isset($blog) && $blog !== null;
$actionUrl = $isEdit ? "index.php?action=update_blog&id=" . $blog->getBlogId() : "index.php?action=store_blog";
$title = $isEdit ? "Edit Blog Feed" : "Create New Blog Feed";
$btnText = $isEdit ? "Update Blog Feed" : "Save Blog Feed";

function escBlog($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<div class="blog-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2><?= $title ?></h2>
    <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Use this to create a new blog category/feed. Later,
        you can assign individual Blog Posts to this feed.</p>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 15px;">

        <!-- Blog Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Blog feed Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Blog Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escBlog($blog->getTitle()) : '' ?>"
                    required style="width: 100%; padding: 8px; box-sizing: border-box;"
                    placeholder="e.g. Tech Updates, Personal Diary">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="description" style="display: block; margin-bottom: 5px;">Description</label>
                <textarea id="description" name="description" rows="4"
                    style="width: 100%; padding: 8px; box-sizing: border-box;"
                    placeholder="What is this blog feed about?"><?= $isEdit ? escBlog($blog->getDescription()) : '' ?></textarea>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="blog_status" style="display: block; margin-bottom: 5px;">Visibility Status</label>
                <select id="blog_status" name="blog_status" style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="1" <?= $isEdit && $blog->getBlogStatus() == 1 ? 'selected' : '' ?>>Active / Visible
                    </option>
                    <option value="0" <?= $isEdit && $blog->getBlogStatus() == 0 ? 'selected' : '' ?>>Draft / Hidden
                    </option>
                </select>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) via polymorphic entity_media -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Media Settings</legend>
            <div style="margin-bottom: 15px;">
                <label for="blog_cover" style="display: block; margin-bottom: 5px; font-weight: bold;">Blog Cover /
                    Banner Image</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Optional banner image for
                    the blog. Handled dynamically via `entity_media` using role: 'blog_cover'.</p>
                <input type="file" id="blog_cover" name="blog_cover" accept="image/*">
            </div>
        </fieldset>

        <div style="display: flex; gap: 15px; margin-top: 10px;">
            <a href="index.php?action=dashboard&page=blogs"
                style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 5px; font-size: 16px; text-align: center;">Cancel
                / Go Back</a>
            <button type="submit"
                style="padding: 12px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; flex: 1;">
                <?= $btnText ?>
            </button>
        </div>
    </form>
</div>