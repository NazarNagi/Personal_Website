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
        html {
            scroll-behavior: smooth;
        }

        #scrollTopBtn {
            display: none;
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 99;
            background-color: var(--color-primary);
            color: white;
            border: none;
            outline: none;
            cursor: pointer;
            border-radius: 50%;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: background-color 0.3s, transform 0.3s;
            width: 50px;
            height: 50px;
            align-items: center;
            justify-content: center;
            display: flex;
            opacity: 0;
            pointer-events: none;
        }

        #scrollTopBtn.show {
            opacity: 1;
            pointer-events: auto;
        }

        #scrollTopBtn:hover {
            background-color: #2563eb;
            transform: translateY(-3px);
        }

        .full-width-section {
            padding: 5rem 0;
            border-bottom: 1px solid var(--color-border);
        }

        .section-bg-light {
            background-color: var(--color-bg);
            /* Matches guest/index #f8fafc */
        }

        .section-bg-white {
            background-color: var(--color-surface);
            /* Matches guest/index #ffffff */
        }

        /* Contact Form Styles (from guest/index) */
        .contact-form {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: left;
        }

        .form-group label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--color-text-main);
        }

        .form-control {
            padding: 12px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            background-color: var(--color-surface);
            color: var(--color-text-main);
            box-sizing: border-box;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
        }

        .hero-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .hero-content {
            flex: 1;
        }

        .hero-content h3 {
            font-size: 1.5rem;
            color: var(--color-text-main);
            margin-bottom: 0.5rem;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .hero-content h3 span {
            color: var(--color-primary);
        }

        .hero-bio {
            color: var(--color-text-muted);
            font-size: 1.125rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .hero-img {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .hero-avatar {
            width: 350px;
            height: 350px;
            border-radius: 5%;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6rem;
            font-weight: 700;
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
            overflow: hidden;
        }

        /* GitHub Profile Header Styles */
        .profile-header {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            background: var(--color-surface);
            padding: 2rem;
            border-radius: 1rem;
            border: 1px solid var(--color-border);
            text-align: left;
        }

        .profile-avatar img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: .3rem solid #d1d5da;
            object-fit: cover;
        }

        .profile-info {
            flex: 1;
            min-width: 250px;
            color: var(--color-text-main);
        }

        .profile-name {
            font-size: 2rem;
            margin: 0 0 0.5rem 0;
            color: var(--color-text-main);
        }

        .profile-username {
            font-size: 1.25rem;
            font-weight: 400;
            margin: 0 0 1rem 0;
            color: var(--color-text-muted);
        }

        .profile-bio {
            font-size: 1.05rem;
            margin-bottom: 1rem;
            color: var(--color-text-muted);
        }

        .profile-stats {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            font-size: 0.95rem;
        }

        .profile-details p {
            font-size: 0.95rem;
            margin: 0.25rem 0;
            color: var(--color-text-muted);
        }

        .hero-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-section {
            display: flex;
            align-items: center;
            gap: 4rem;
        }

        .about-img {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .about-img .hero-avatar {
            width: 300px;
            height: 300px;
            box-shadow: none;
            border: 5px solid var(--color-surface);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .about-content {
            flex: 1.5;
        }

        .about-content .section-title {
            margin-bottom: 0.5rem;
            text-align: left;
        }

        .about-content .section-title span {
            color: var(--color-primary);
        }

        .about-content h3 {
            font-size: 1.5rem;
            color: var(--color-text-main);
            margin-bottom: 1rem;
        }

        .about-content p {
            color: var(--color-text-muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .github-section {
            padding: 4rem 0;
            margin-bottom: 4rem;
            text-align: center;
        }

        .github-section .section-title span {
            color: var(--color-primary);
        }

        .github-container {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-top: 2rem;
            overflow-x: auto;
        }

        .contribution-box h3 {
            font-size: 1.25rem;
            color: var(--color-text-main);
            margin-bottom: 1.5rem;
        }

        .contribution-chart img {
            max-width: 100%;
            height: auto;
        }

        .chart-caption {
            color: var(--color-text-muted);
            font-size: 0.9rem;
            margin-top: 1rem;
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

        .updates-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 4rem;
        }

        .update-card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: 0.75rem;
            padding: 1.25rem;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .update-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }

        .update-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .update-date {
            color: #94a3b8;
            font-size: 0.78rem;
            white-space: nowrap;
        }

        .update-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--color-text-main);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .update-desc {
            color: var(--color-text-muted);
            font-size: 0.85rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }

        @media (max-width: 768px) {

            .hero-section,
            .about-section {
                flex-direction: column;
                text-align: center;
                gap: 2rem;
            }

            .about-content .section-title {
                text-align: center;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-avatar {
                width: 250px;
                height: 250px;
            }

            .about-img .hero-avatar {
                width: 200px;
                height: 200px;
            }

            .overview-grid {
                grid-template-columns: 1fr;
            }

            .updates-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <?php require_once __DIR__ . '/../../partials/_navbar.php'; ?>

    <main>
        <!-- HERO SECTION -->
        <section class="full-width-section section-bg-light" id="home">
            <div class="container hero-section">
                <div class="hero-content">
                    <h3>Hello there, I'm</h3>
                    <h1><?= htmlspecialchars($fullName) ?></h1>
                    <h3>I'm a <span><?= $jobTitle ?></span></h3>
                    <p class="hero-bio">
                        <?php
                        // Display a short excerpt in the hero section (e.g., first sentence or up to 100 chars)
                        $shortBio = strip_tags($bio);
                        if (strlen($shortBio) > 120) {
                            $shortBio = substr($shortBio, 0, 120) . '...';
                        }
                        echo $shortBio;
                        ?>
                    </p>
                    <div style="margin-top: 1rem;">
                        <a href="#about" class="btn"
                            style="background: var(--color-primary); color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; text-decoration: none; font-weight: 500; display: inline-block;">Read
                            More</a>
                    </div>
                </div>

                <div class="hero-img">
                    <?php if (isset($profilePhoto) && $profilePhoto): ?>
                        <div class="hero-avatar" style="background: none; padding: 0;">
                            <img src="/PHP/Personal_Website<?= htmlspecialchars($profilePhoto->getFileUrl()) ?>"
                                alt="<?= htmlspecialchars($fullName) ?>">
                        </div>
                    <?php else: ?>
                        <div class="hero-avatar"><?= htmlspecialchars($initials) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section class="full-width-section section-bg-white" id="about">
            <div class="container about-section">
                <div class="about-img">
                    <?php if (isset($profilePhoto) && $profilePhoto): ?>
                        <div class="hero-avatar" style="background: none; padding: 0;">
                            <img src="/PHP/Personal_Website<?= htmlspecialchars($profilePhoto->getFileUrl()) ?>"
                                alt="<?= htmlspecialchars($fullName) ?>">
                        </div>
                    <?php else: ?>
                        <div class="hero-avatar"><?= htmlspecialchars($initials) ?></div>
                    <?php endif; ?>
                </div>

                <div class="about-content">
                    <h2 class="section-title">About <span>ME</span></h2>
                    <h3><?= $jobTitle ?></h3>
                    <p>
                        <?= nl2br($bio) ?>
                    </p>
                    <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        <?php if (isset($profile) && $profile->getContactEmail()): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--color-text-muted);">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75" />
                                </svg>
                                <a href="mailto:<?= htmlspecialchars($profile->getContactEmail()) ?>"
                                    style="color: var(--color-primary); font-weight: 500;"><?= htmlspecialchars($profile->getContactEmail()) ?></a>
                            </div>
                        <?php elseif (isset($user) && $user->getEmail()): ?>
                            <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--color-text-muted);">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" style="width: 1.25rem; height: 1.25rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.909A2.25 2.25 0 0 1 2.25 6.993V6.75" />
                                </svg>
                                <a href="mailto:<?= htmlspecialchars($user->getEmail()) ?>"
                                    style="color: var(--color-primary); font-weight: 500;"><?= htmlspecialchars($user->getEmail()) ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- OVERVIEW CARDS -->
        <section class="full-width-section section-bg-light" id="overview">
            <div class="container">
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
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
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
                        <p class="overview-desc">Check out my portfolio of web applications and open-source
                            contributions.</p>
                        <div class="overview-link">
                            Explore projects <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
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
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- LATEST UPDATES -->
        <section class="full-width-section section-bg-white" id="updates">
            <div class="container">
                <h2 class="section-title">Latest Updates</h2>
                <?php
                $latestUpdates = [];

                if (isset($userId) && isset($pdo)) {
                    require_once __DIR__ . '/../../../Models/ModelsRepository/ProjectRepository.php';
                    require_once __DIR__ . '/../../../Models/ModelsRepository/BlogRepository.php';
                    require_once __DIR__ . '/../../../Models/ModelsRepository/PostRepository.php';
                    require_once __DIR__ . '/../../../Models/ModelsRepository/CertificationRepository.php';
                    require_once __DIR__ . '/../../../Models/ModelsRepository/CourseRepository.php';
                    require_once __DIR__ . '/../../../Models/ModelsRepository/LectureRepository.php';

                    // Projects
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

                    // Blogs & Posts
                    $blogRepo = new BlogRepository($pdo);
                    $postRepo = new PostRepository($pdo);
                    $userBlogs = $blogRepo->findPublishedByUser($userId);
                    foreach ($userBlogs as $blog) {
                        $latestUpdates[] = [
                            'type' => 'blog',
                            'title' => 'New Blog: ' . htmlspecialchars($blog->getTitle()),
                            'description' => strip_tags(substr($blog->getDescription(), 0, 120)) . '...',
                            'date' => $blog->getCreatedAt(),
                            'url' => '/PHP/Personal_Website/public/index.php?action=blog_show&id=' . $blog->getBlogId(),
                            'icon_class' => 'icon-blue',
                            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>'
                        ];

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

                    // Certifications
                    $certRepo = new CertificationRepository($pdo);
                    $latestCerts = $certRepo->findActiveByUser($userId);
                    foreach (array_slice($latestCerts, 0, 3) as $cert) {
                        $latestUpdates[] = [
                            'type' => 'certification',
                            'title' => 'Certification: ' . htmlspecialchars($cert->getName()),
                            'description' => htmlspecialchars($cert->getIssuingOrganization()) . ' — Issued ' . (new DateTime($cert->getIssueDate()))->format('M Y'),
                            'date' => $cert->getCreatedAt(),
                            'url' => '/PHP/Personal_Website/public/index.php?action=certification_show&id=' . $cert->getCertId(),
                            'icon_class' => 'icon-purple',
                            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" /></svg>'
                        ];
                    }

                    // Courses
                    $courseRepo = new CourseRepository($pdo);
                    $latestCourses = $courseRepo->findPublished(3, 0, $userId);
                    foreach ($latestCourses as $course) {
                        $latestUpdates[] = [
                            'type' => 'course',
                            'title' => 'New Course: ' . htmlspecialchars($course->getTitle()),
                            'description' => strip_tags(substr($course->getDescription() ?? '', 0, 120)) . '...',
                            'date' => $course->getCreatedAt(),
                            'url' => '/PHP/Personal_Website/public/index.php?action=course_show&id=' . $course->getCourseId(),
                            'icon_class' => 'icon-blue',
                            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>'
                        ];
                    }

                    // Lectures
                    $lectureRepo = new LectureRepository($pdo);
                    $latestLectures = $lectureRepo->findLecturesByUser($userId);
                    foreach (array_slice($latestLectures, 0, 3) as $lecture) {
                        $latestUpdates[] = [
                            'type' => 'lecture',
                            'title' => 'New Lecture: ' . htmlspecialchars($lecture->getTitle()),
                            'description' => strip_tags(substr($lecture->getContent() ?? '', 0, 120)) . '...',
                            'date' => $lecture->getCreatedAt(),
                            'url' => '/PHP/Personal_Website/public/index.php?action=lecture_show&id=' . $lecture->getLectureId(),
                            'icon_class' => 'icon-green',
                            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" /></svg>'
                        ];
                    }

                    usort($latestUpdates, function ($a, $b) {
                        return strtotime($b['date']) - strtotime($a['date']);
                    });
                    $latestUpdates = array_slice($latestUpdates, 0, 4);
                }
                ?>

                <?php if (!empty($latestUpdates)): ?>
                    <div class="updates-grid">
                        <?php foreach ($latestUpdates as $update): ?>
                            <a href="<?= htmlspecialchars($update['url']) ?>" class="update-card">
                                <div class="update-card-top">
                                    <div class="overview-icon <?= $update['icon_class'] ?>"
                                        style="margin-bottom:0; flex-shrink:0;">
                                        <?= $update['icon_svg'] ?>
                                    </div>
                                    <span class="update-date">
                                        <?php
                                        $date = new DateTime($update['date']);
                                        echo $date->format('M j, Y');
                                        ?>
                                    </span>
                                </div>
                                <h3 class="update-title"><?= $update['title'] ?></h3>
                                <p class="update-desc"><?= $update['description'] ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="update-card" style="grid-column: 1 / -1;">
                        <p style="color: var(--color-text-muted); font-size: 0.95rem;">No recent updates available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- GITHUB SECTION -->
        <section class="full-width-section section-bg-light" id="github">
            <div class="container github-section">
                <h2 class="section-title" style="margin-bottom: 2rem;">GitHub <span>Overview</span></h2>

                <?php $githubUsername = (isset($profile) && $profile && $profile->getGithubUsername()) ? $profile->getGithubUsername() : null; ?>
                
                <?php if ($githubUsername): ?>
                <div class="github-container">
                    <!-- Profile Header -->
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <img src="https://avatars.githubusercontent.com/<?= htmlspecialchars($githubUsername) ?>"
                                onerror="this.style.display='none'" alt="<?= htmlspecialchars($githubUsername) ?>" />
                        </div>
                        <div class="profile-info">
                            <h2 class="profile-name"><?= htmlspecialchars($fullName) ?></h2>
                            <h3 class="profile-username"><?= htmlspecialchars($githubUsername) ?></h3>
                            <p class="profile-bio"><?= htmlspecialchars($jobTitle) ?></p>

                            <div class="profile-stats">
                                <span>👥 View full connections and stats on GitHub</span>
                            </div>

                            <a href="https://github.com/<?= htmlspecialchars($githubUsername) ?>" target="_blank" class="btn"
                                style="background: var(--color-primary); color: white; padding: 0.5rem 1.5rem; border-radius: 0.5rem; text-decoration: none; font-weight: 500; display: inline-block; margin-top: 0.5rem;">
                                View Profile
                            </a>
                        </div>
                    </div>

                    <div class="contribution-box">
                        <h3>📊 Contribution Graph</h3>
                        <div class="contribution-chart">
                            <img src="https://ghchart.rshah.org/<?= htmlspecialchars($githubUsername) ?>"
                                alt="<?= htmlspecialchars($githubUsername) ?>'s GitHub Contribution Chart"
                                onerror="this.parentElement.innerHTML='<p class=\'chart-caption\'>GitHub chart unavailable for this username.</p>'" />
                        </div>
                        <p class="chart-caption">Contribution activity for the past year (via GitHub)</p>
                    </div>
                    <div style="margin-top: 1.5rem;">
                        <a href="https://github.com/<?= htmlspecialchars($githubUsername) ?>?tab=repositories" target="_blank"
                            class="btn"
                            style="background: var(--color-surface); color: var(--color-text-main); border: 1px solid var(--color-border); padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;">
                            View all repositories →
                        </a>
                    </div>
                </div>
                <?php else: ?>
                    <div class="github-container" style="text-align: center;">
                        <p style="color: var(--color-text-muted);">GitHub profile is not linked yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section class="full-width-section section-bg-white" id="contact">
            <div class="container" style="text-align: center;">
                <h2 class="section-title" style="margin-bottom: 0.5rem;">Get in Touch</h2>
                <p class="section-subtitle" style="margin-bottom: 2.5rem; color: var(--color-text-muted);">Have
                    questions or want to work together? Send me a message.</p>

                <?php if (isset($_GET['success'])): ?>
                    <div
                        style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                        <?= htmlspecialchars($_GET['success']) ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div
                        style="background-color: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="/PHP/Personal_Website/public/index.php?action=store_message" method="POST"
                    class="contact-form">
                    <input type="hidden" name="user_id"
                        value="<?= isset($user) && $user ? htmlspecialchars($user->getUserId()) : '' ?>">
                    <input type="hidden" name="return_url" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">

                    <div class="form-group">
                        <label for="sender_name">Full Name</label>
                        <input type="text" id="sender_name" name="sender_name" class="form-control"
                            placeholder="John Doe" required>
                    </div>

                    <div class="form-group">
                        <label for="sender_email">Email Address</label>
                        <input type="email" id="sender_email" name="sender_email" class="form-control"
                            placeholder="john@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control"
                            placeholder="Project Inquiry" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" class="form-control"
                            placeholder="How can I help you?" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary"
                        style="margin-top: 0.5rem; font-size: 1.05rem; padding: 0.75rem 1.5rem;">Send Message</button>
                </form>
            </div>
        </section>

    </main>

    <!-- Scroll to Top Button -->
    <button id="scrollTopBtn" title="Go to top">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            style="width: 24px; height: 24px;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
        </svg>
    </button>

    <script>
        // Scroll to Top Logic
        const scrollTopBtn = document.getElementById("scrollTopBtn");

        window.onscroll = function () {
            // Check if user is scrolled below 30% of document height
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            if (window.scrollY > (scrollHeight * 0.3)) {
                scrollTopBtn.classList.add("show");
            } else {
                scrollTopBtn.classList.remove("show");
            }
        };

        scrollTopBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId && targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        e.preventDefault();
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                        // Immediately update active state for snappier feedback
                        document.querySelectorAll(".nav-links .nav-link").forEach(l => l.classList.remove('active'));
                        this.classList.add('active');
                    }
                }
            });
        });

        // Scroll Spy: Automatically detect active section on scroll
        const sections = document.querySelectorAll("section[id]");
        const navLinks = document.querySelectorAll(".nav-links .nav-link");

        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -60% 0px', // Adjust triggers to feel natural while scrolling
            threshold: 0
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const currentId = entry.target.getAttribute('id');

                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        const href = link.getAttribute('href');

                        if (href && href.includes('#' + currentId)) {
                            link.classList.add('active');
                        } else if (currentId === 'home' && link.textContent.trim() === 'Home') {
                            // Match strictly the "Home" link by its text
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });
    </script>

    <!-- FOOTER -->
    <?php require_once __DIR__ . '/../../partials/_footer.php'; ?>

</body>

</html>