<?php
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$urlParts = explode('/', $url);
$username = $urlParts[0];
$fullName = isset($user) && $user ? htmlspecialchars($user->getUsername()) : 'John Doe';
$jobTitle = (isset($profile) && $profile && $profile->getTitle()) ? htmlspecialchars($profile->getTitle()) : 'Welcome to My Portfolio';
$bio = (isset($profile) && $profile && $profile->getAboutInfo()) ? $profile->getAboutInfo() : "Full-stack developer passionate about building modern web applications.\nExplore my blog, projects, and certifications.";

if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
$initials = "JD";
if ($fullName && $fullName !== 'John Doe') {
    $parts = explode(' ', trim($fullName));
    if (count($parts) > 1) {
        $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    } else {
        $initials = strtoupper(substr($fullName, 0, 2));
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($fullName); ?>'s Portfolio</title>
    <link rel="stylesheet" href="<?php echo assetUrl('assets/portfolio-theme.css'); ?>">
    <style>
        .hero-section {
            padding: 4rem 0;
            text-align: center;
            background-color: var(--color-surface);
            margin-bottom: 2rem;
        }

        .hero-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 auto 2rem auto;
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 1rem;
        }

        .hero-bio {
            max-width: 600px;
            margin: 0 auto;
            color: var(--color-text-muted);
            font-size: 1.125rem;
            line-height: 1.6;
        }

        .overview-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 4rem;
        }

        .overview-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 0.75rem;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .overview-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .overview-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .icon-blue {
            background: #eff6ff;
            color: #3b82f6;
        }

        .icon-green {
            background: #f0fdf4;
            color: #22c55e;
        }

        .icon-purple {
            background: #faf5ff;
            color: #a855f7;
        }

        .overview-icon svg {
            width: 20px;
            height: 20px;
        }

        .overview-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--color-text-main);
            margin-bottom: 0.5rem;
        }

        .overview-desc {
            color: var(--color-text-muted);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
            flex-grow: 1;
        }

        .overview-link {
            color: var(--color-primary);
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .overview-link:hover {
            text-decoration: underline;
        }

        .overview-link svg {
            width: 16px;
            height: 16px;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-text-main);
            margin-bottom: 1.25rem;
        }

        .update-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 0.75rem;
            padding: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 1.25rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .update-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        @media (max-width: 768px) {
            .overview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main class="container">
        <!-- HERO SECTION -->
        <section class="hero-section">
            <?php if (isset($profilePhoto) && $profilePhoto): ?>
                <div class="hero-avatar" style="background: none; padding: 0; overflow: hidden;">
                    <img src="/PHP/Personal_Website<?= htmlspecialchars($profilePhoto->getFileUrl()) ?>"
                         alt="<?= htmlspecialchars($fullName) ?>"
                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
            <?php else: ?>
                <div class="hero-avatar"><?= htmlspecialchars($initials) ?></div>
            <?php endif; ?>
            <h1 class="hero-title"><?php echo $jobTitle; ?></h1>
            <p class="hero-bio"><?php echo $bio; ?></p>
        </section>


        <!-- OVERVIEW CARDS -->
        <div class="overview-grid">
            <!-- Blog Card -->
            <a href="/PHP/Personal_Website/public/index.php?url=<?= htmlspecialchars($username) ?>/blogs"
                class="overview-card" style="text-decoration:none;">
                <div class="overview-icon icon-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <h3 class="overview-title">Blog Posts</h3>
                <p class="overview-desc">Read my latest thoughts on web development, design, and technology.</p>
                <div class="overview-link">
                    View all posts <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>

            <!-- Projects Card -->
            <a href="/PHP/Personal_Website/public/index.php?url=<?= htmlspecialchars($username) ?>/projects"
                class="overview-card" style="text-decoration:none;">
                <div class="overview-icon icon-green">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                    </svg>
                </div>
                <h3 class="overview-title">Projects</h3>
                <p class="overview-desc">Check out my portfolio of web applications and open-source contributions.</p>
                <div class="overview-link">
                    Explore projects <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>

            <!-- Certifications Card -->
            <a href="/PHP/Personal_Website/public/index.php?url=<?= htmlspecialchars($username) ?>/certifications"
                class="overview-card" style="text-decoration:none;">
                <div class="overview-icon icon-purple">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                    </svg>
                </div>
                <h3 class="overview-title">Certifications</h3>
                <p class="overview-desc">View my professional certifications and achievements in technology.</p>
                <div class="overview-link">
                    View credentials <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- LATEST UPDATES -->
        <h2 class="section-title">Latest Updates</h2>
        <?php
        $latestUpdates = [];

        if (isset($userId) && isset($pdo)) {
            require_once __DIR__ . '/../../../Models/ModelsRepository/ProjectRepository.php';
            require_once __DIR__ . '/../../../Models/ModelsRepository/BlogRepository.php';
            require_once __DIR__ . '/../../../Models/ModelsRepository/PostRepository.php';

            $projectRepo = new ProjectRepository($pdo);
            $latestProjects = $projectRepo->findAllActive(3, 0, $userId);
            foreach ($latestProjects as $project) {
                $latestUpdates[] = [
                    'type' => 'project',
                    'title' => 'New Project: ' . htmlspecialchars($project->getName()),
                    'description' => strip_tags(substr($project->getDescription(), 0, 120)) . '...',
                    'date' => $project->getCreatedAt(),
                    'url' => '/PHP/Personal_Website/public/index.php?action=project_show&id=' . $project->getProjectId(),
                    'icon_class' => 'icon-green',
                    'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" /></svg>'
                ];
            }

            $blogRepo = new BlogRepository($pdo);
            $postRepo = new PostRepository($pdo);
            $userBlogs = $blogRepo->findPublishedByUser($userId);
            foreach ($userBlogs as $blog) {
                $posts = $postRepo->findPublishedByBlogId($blog->getBlogId(), 3, 0);
                foreach ($posts as $post) {
                    $latestUpdates[] = [
                        'type' => 'post',
                        'title' => 'New Blog Post: ' . htmlspecialchars($post->getTitle()),
                        'description' => strip_tags(substr($post->getContent(), 0, 120)) . '...',
                        'date' => $post->getPublishedAt(),
                        'url' => '/PHP/Personal_Website/public/index.php?action=post_show&id=' . $post->getPostId(),
                        'icon_class' => 'icon-blue',
                        'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                    ];
                }
            }

            usort($latestUpdates, function($a, $b) {
                return strtotime($b['date']) - strtotime($a['date']);
            });
            $latestUpdates = array_slice($latestUpdates, 0, 3);
        }
        ?>

        <?php if (!empty($latestUpdates)): ?>
            <?php foreach ($latestUpdates as $update): ?>
                <a href="<?= htmlspecialchars($update['url']) ?>" class="update-card" style="text-decoration:none; color:inherit;">
                    <div class="overview-icon <?= $update['icon_class'] ?>" style="margin-bottom:0; flex-shrink:0;">
                        <?= $update['icon_svg'] ?>
                    </div>
                    <div>
                        <h3 style="font-size: 1.05rem; font-weight: 600; color: var(--color-text-main); margin-bottom:0.25rem;">
                            <?= $update['title'] ?></h3>
                        <p style="color: var(--color-text-muted); font-size: 0.95rem; margin-bottom: 0.5rem;">
                            <?= $update['description'] ?></p>
                        <div style="color: #94a3b8; font-size: 0.85rem;">
                            <?php 
                                $date = new DateTime($update['date']);
                                echo $date->format('F j, Y'); 
                            ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="update-card">
                <p style="color: var(--color-text-muted); font-size: 0.95rem;">No recent updates available.</p>
            </div>
        <?php endif; ?>

        <!-- CONTACT SECTION -->
        <h2 class="section-title" style="margin-top: 3rem;">Contact Me</h2>
        <?php if (isset($_GET['success'])): ?>
            <div
                style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($_GET['success']) ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div
                style="background-color: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        <form action="/PHP/Personal_Website/public/index.php?action=store_message" method="POST" class="overview-card"
            style="display: block;">
            <input type="hidden" name="user_id"
                value="<?= isset($user) && $user ? htmlspecialchars($user->getUserId()) : '' ?>">
            <input type="hidden" name="return_url" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">

            <div style="margin-bottom: 1rem;">
                <label for="sender_name"
                    style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--color-text-main);">Your
                    Name</label>
                <input type="text" id="sender_name" name="sender_name" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: 0.5rem; background-color: var(--color-surface); color: var(--color-text-main); box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="sender_email"
                    style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--color-text-main);">Your
                    Email</label>
                <input type="email" id="sender_email" name="sender_email" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: 0.5rem; background-color: var(--color-surface); color: var(--color-text-main); box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="subject"
                    style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--color-text-main);">Subject</label>
                <input type="text" id="subject" name="subject"
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: 0.5rem; background-color: var(--color-surface); color: var(--color-text-main); box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="message"
                    style="display: block; font-weight: 500; margin-bottom: 0.5rem; color: var(--color-text-main);">Message</label>
                <textarea id="message" name="message" rows="5" required
                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); border-radius: 0.5rem; background-color: var(--color-surface); color: var(--color-text-main); resize: vertical; box-sizing: border-box;"></textarea>
            </div>

            <button type="submit"
                style="background-color: #6366f1; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: background-color 0.3s ease;">Send
                Message</button>
        </form>

    </main>

    <!-- FOOTER -->
    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>

</body>

</html>