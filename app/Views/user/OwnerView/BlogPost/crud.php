<?php
$isEdit = isset($post) && $post !== null;
$actionUrl = $isEdit ? "index.php?action=update_post&id=" . $post->getPostId() : "index.php?action=store_post";
$title = $isEdit ? "Edit Blog Post" : "Create New Blog Post";
$btnText = $isEdit ? "Update Blog Post" : "Save Blog Post";

// Fetch the user's blogs to populate the dropdown
if (session_status() === PHP_SESSION_NONE)
    session_start();
$pdo = getDatabaseConnection(); // assumes this is available via bootstrap.php which includes this file indirectly
require_once __DIR__ . '/../../../../Models/ModelsRepository/BlogRepository.php';
$blogRepo = new BlogRepository($pdo);
$blogs = $blogRepo->findByUser($_SESSION['user_id'] ?? 0);

if (empty($blogs)) {
    header("Location: index.php?action=dashboard&page=blogs&error=" . urlencode("You must create a Blog Feed before you can write a Post."));
    exit;
}

function escPost($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<div class="post-form-container" style="max-width: 800px; margin: 0 auto; padding: 20px; font-family: sans-serif;">
    <h2><?= $title ?></h2>
    <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 15px;">

        <!-- Post Basics -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Post Details</legend>

            <div style="margin-bottom: 10px;">
                <label for="blog_id" style="display: block; margin-bottom: 5px;">Select Blog category / Parent Blog
                    *</label>
                <select id="blog_id" name="blog_id" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                    <option value="">-- Select a Blog --</option>
                    <?php foreach ($blogs as $b): ?>
                        <option value="<?= $b->getBlogId() ?>" <?= ($isEdit && $post->getBlogId() == $b->getBlogId()) ? 'selected' : '' ?>>
                            <?= escPost($b->getTitle()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-bottom: 10px;">
                <label for="title" style="display: block; margin-bottom: 5px;">Post Title *</label>
                <input type="text" id="title" name="title" value="<?= $isEdit ? escPost($post->getTitle()) : '' ?>"
                    required style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 10px;">
                <label for="slug" style="display: block; margin-bottom: 5px;">URL Slug (Optional)</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Leave blank to
                    auto-generate from title (e.g., my-first-post).</p>
                <input type="text" id="slug" name="slug" value="<?= $isEdit ? escPost($post->getSlug()) : '' ?>"
                    style="width: 100%; padding: 8px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 0;">
                <label for="content" style="display: block; margin-bottom: 5px;">Content *</label>
                <textarea id="content" name="content" rows="12" required
                    style="width: 100%; padding: 8px; box-sizing: border-box; font-family: monospace;"><?= $isEdit ? escPost($post->getContent()) : '' ?></textarea>
            </div>
        </fieldset>

        <!-- Status & Visibility -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Publishing Settings</legend>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label for="publish_state" style="display: block; margin-bottom: 5px;">Publish State</label>
                    <select id="publish_state" name="publish_state"
                        style="width: 100%; padding: 8px; box-sizing: border-box;">
                        <option value="draft" <?= $isEdit && $post->getPublishState() === 'draft' ? 'selected' : '' ?>>
                            Draft</option>
                        <option value="published" <?= $isEdit && $post->getPublishState() === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label for="post_status" style="display: block; margin-bottom: 5px;">Visibility Status</label>
                    <select id="post_status" name="post_status"
                        style="width: 100%; padding: 8px; box-sizing: border-box;">
                        <option value="1" <?= $isEdit && $post->getPostStatus() == 1 ? 'selected' : '' ?>>Active / Visible
                        </option>
                        <option value="0" <?= $isEdit && $post->getPostStatus() == 0 ? 'selected' : '' ?>>Hidden / Archive
                        </option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label for="published_at" style="display: block; margin-bottom: 5px;">Publish Date & Time</label>
                    <?php
                    $pubAt = '';
                    if ($isEdit && $post->getPublishedAt()) {
                        $pubAt = date('Y-m-d\TH:i', strtotime($post->getPublishedAt()));
                    }
                    ?>
                    <input type="datetime-local" id="published_at" name="published_at" value="<?= $pubAt ?>"
                        style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
            </div>
        </fieldset>

        <!-- Media Uploads (Approach 1) -->
        <fieldset style="padding: 15px; border: 1px solid #ccc; border-radius: 5px;">
            <legend style="font-weight: bold;">Media Uploads</legend>
            <div style="margin-bottom: 15px;">
                <label for="featured_media" style="display: block; margin-bottom: 5px; font-weight: bold;">Featured
                    Image</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">This will be used as the
                    main header image and thumbnail (stored as `featured_media_id`).</p>
                <input type="file" id="featured_media" name="featured_media" accept="image/*">
            </div>

            <div>
                <label for="inline_images" style="display: block; margin-bottom: 5px; font-weight: bold;">Additional /
                    Inline Images</label>
                <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Upload extra images for
                    the article body (stored via polymorphic `entity_media`).</p>
                <input type="file" id="inline_images" name="inline_images[]" accept="image/*" multiple>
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