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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
    <link rel="stylesheet" href="/PHP/Personal_Website/public/assets/admin.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for standard icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

</head>

<body style="padding: 40px; display: block;">
    <div class="form-container">
        <h2><?= $title ?></h2>
        <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">

            <!-- Post Basics -->
            <fieldset>
                <legend>Post Details</legend>

                <div style="margin-bottom: 10px;">
                    <label for="blog_id">Select Blog category / Parent Blog *</label>
                    <select id="blog_id" name="blog_id" required>
                        <option value="">-- Select a Blog --</option>
                        <?php foreach ($blogs as $b): ?>
                            <option value="<?= $b->getBlogId() ?>" <?= ($isEdit && $post->getBlogId() == $b->getBlogId()) ? 'selected' : '' ?>>
                                <?= escPost($b->getTitle()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="title">Post Title *</label>
                    <input type="text" id="title" name="title" value="<?= $isEdit ? escPost($post->getTitle()) : '' ?>"
                        required>
                </div>

                <div style="margin-bottom: 10px;">
                    <label for="slug">URL Slug (Optional)</label>
                    <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Leave blank to
                        auto-generate from title (e.g., my-first-post).</p>
                    <input type="text" id="slug" name="slug" value="<?= $isEdit ? escPost($post->getSlug()) : '' ?>">
                </div>

                <?php
                $editorName = 'content';
                $editorLabel = 'Content *';
                $initialContent = $isEdit ? $post->getContent() : '';
                require __DIR__ . '/../../../partials/_wysiwyg_editor.php';
                ?>



            </fieldset>

            <!-- Status & Visibility -->
            <fieldset>
                <legend>Publishing Settings</legend>
                <div style="display: flex; gap: 15px;">
                    <div style="flex: 1;">
                        <label for="publish_state">Publish State</label>
                        <select id="publish_state" name="publish_state">
                            <option value="draft" <?= $isEdit && $post->getPublishState() === 'draft' ? 'selected' : '' ?>>
                                Draft</option>
                            <option value="published" <?= $isEdit && $post->getPublishState() === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="post_status">Visibility Status</label>
                        <select id="post_status" name="post_status">
                            <option value="1" <?= $isEdit && $post->getPostStatus() == 1 ? 'selected' : '' ?>>Active /
                                Visible</option>
                            <option value="0" <?= $isEdit && $post->getPostStatus() == 0 ? 'selected' : '' ?>>Hidden /
                                Archive</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label for="published_at">Publish Date & Time</label>
                        <?php
                        $pubAt = '';
                        if ($isEdit && $post->getPublishedAt()) {
                            $pubAt = date('Y-m-d\TH:i', strtotime($post->getPublishedAt()));
                        }
                        ?>
                        <input type="datetime-local" id="published_at" name="published_at" value="<?= $pubAt ?>">
                    </div>
                </div>
            </fieldset>

            <!-- Media Uploads -->
            <fieldset>
                <legend>Media Uploads</legend>
                <div style="margin-bottom: 15px;">
                    <label for="featured_media">Featured Image</label>
                    <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">This will be used as
                        the main header image and thumbnail.</p>
                    <input type="file" id="featured_media" name="featured_media" accept="image/*">
                </div>

                <div>
                    <label for="inline_images">Additional / Inline Images</label>
                    <p style="font-size: 0.85em; color: #666; margin-top: 0; margin-bottom: 5px;">Upload extra images
                        for the article body.</p>
                    <input type="file" id="inline_images" name="inline_images[]" accept="image/*" multiple>
                </div>
            </fieldset>

            <div class="form-actions">
                <a href="index.php?action=dashboard&page=blogs" class="btn btn-secondary">Cancel / Go Back</a>
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?= $btnText ?>
                </button>
            </div>
        </form>
    </div>


</body>

</html>