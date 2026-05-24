<?php
// System Landing Page
// Main homepage showcasing the platform

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('frontControllerUrl')) {
    function frontControllerUrl($params = [])
    {
        $base = '/PHP/Personal_Website/public/index.php';
        if (!empty($params)) {
            return $base . '?' . http_build_query($params);
        }
        return $base;
    }
}

// Check session
$isLoggedIn = !empty($_SESSION['username']);
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Portfolio Platform - Showcase Your Work</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #1a202c;
            background: #f7fafc;
            line-height: 1.6;
        }

        /* HERO SECTION */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            padding: 80px 52px;
            align-items: center;
            background: white;
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 24px;
            color: #1a202c;
        }

        .hero-content h1 .highlight {
            color: #718096;
            font-weight: 400;
        }

        .hero-content p {
            font-size: 16px;
            color: #718096;
            margin-bottom: 32px;
            line-height: 1.8;
        }

        .hero-content .btn-explore {
            background: #2d3748;
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
        }

        .hero-content .btn-explore:hover {
            background: #1a202c;
        }

        .hero-images {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            height: 400px;
        }

        .hero-images .img-placeholder {
            background: #cbd5e0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 48px;
        }

        .hero-images .img-placeholder.large {
            grid-row: 1 / 3;
        }

        /* FEATURED PROJECTS SECTION */
        .section {
            padding: 80px 52px;
            background: white;
            margin-top: 40px;
        }

        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            color: #1a202c;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .filter-tabs {
            display: flex;
            gap: 16px;
            list-style: none;
            border-bottom: 1px solid #e2e8f0;
        }

        .filter-tabs li {
            padding-bottom: 12px;
        }

        .filter-tabs a {
            text-decoration: none;
            color: #718096;
            font-size: 14px;
            cursor: pointer;
            transition: color 0.3s;
            border-bottom: 2px solid transparent;
            padding-bottom: 4px;
        }

        .filter-tabs a.active {
            color: #1a202c;
            border-bottom-color: #1a202c;
            font-weight: 600;
        }

        .filter-tabs a:hover {
            color: #1a202c;
        }

        .view-all-link {
            text-decoration: none;
            color: #1a202c;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid #cbd5e0;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .view-all-link:hover {
            border-color: #1a202c;
            background: #f7fafc;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .project-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }

        .project-card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }

        .project-card-image {
            width: 100%;
            height: 180px;
            background: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 36px;
        }

        .project-card-content {
            padding: 16px;
        }

        .project-card-title {
            font-weight: 600;
            font-size: 14px;
            color: #1a202c;
            margin-bottom: 4px;
        }

        .project-card-subtitle {
            font-size: 12px;
            color: #718096;
        }

        /* LATEST BLOG POSTS SECTION */
        .blog-section {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }

        .featured-post {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .featured-post-image {
            width: 100%;
            height: 280px;
            background: #cbd5e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 48px;
        }

        .featured-post-content {
            padding: 24px;
        }

        .featured-post-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .featured-post-meta {
            font-size: 12px;
            color: #718096;
            margin-bottom: 12px;
        }

        .featured-post-excerpt {
            font-size: 14px;
            color: #4a5568;
            line-height: 1.6;
        }

        .recent-posts-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .post-item {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: background 0.3s;
        }

        .post-item:hover {
            background: #f7fafc;
            border-radius: 6px;
        }

        .post-item-title {
            font-weight: 600;
            font-size: 13px;
            color: #1a202c;
            margin-bottom: 4px;
        }

        .post-item-meta {
            font-size: 11px;
            color: #a0aec0;
        }

        /* ABOUT SECTION */
        .about-section {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 40px;
            align-items: start;
            margin-top: 40px;
            padding: 40px;
            background: #f7fafc;
            border-radius: 12px;
        }

        .about-avatar {
            width: 160px;
            height: 160px;
            background: #cbd5e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            font-size: 48px;
        }

        .about-content h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 4px;
        }

        .about-content .about-role {
            font-size: 13px;
            color: #718096;
            margin-bottom: 16px;
        }

        .about-content .about-rating {
            font-size: 13px;
            color: #718096;
            margin-bottom: 16px;
        }

        .about-content p {
            font-size: 14px;
            color: #4a5568;
            line-height: 1.8;
        }

        /* NEWSLETTER SECTION */
        .newsletter-section {
            background: #cbd5e0;
            padding: 60px 52px;
            text-align: center;
            margin-top: 40px;
        }

        .newsletter-section h2 {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 12px;
        }

        .newsletter-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-bottom: 32px;
        }

        .newsletter-form {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-bottom: 16px;
        }

        .newsletter-form input {
            padding: 12px 16px;
            border: none;
            border-radius: 6px;
            width: 250px;
            font-size: 14px;
        }

        .newsletter-form button {
            background: #2d3748;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }

        .newsletter-form button:hover {
            background: #1a202c;
        }

        .newsletter-disclaimer {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-disclaimer a {
            color: white;
            text-decoration: none;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 40px 20px;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .projects-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .blog-section {
                grid-template-columns: 1fr;
            }

            .about-section {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 40px 20px;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_navbar.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Showcase Your<br><span class="highlight">Professional</span><br>Portfolio Online</h1>
            <p>Build and manage your professional portfolio in minutes. Share your projects, blog, courses, and certifications with the world. A complete platform designed for professionals.</p>
            <div style="display: flex; gap: 12px;">
                <?php if (!$isLoggedIn): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" class="btn-explore" style="text-decoration: none; color: white; display: inline-block;">Get Started Free</a>
                    <a href="<?php echo frontControllerUrl(['action' => 'login']); ?>" class="btn-explore" style="text-decoration: none; color: white; display: inline-block; background: #667eea;">Sign In</a>
                <?php else: ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-explore" style="text-decoration: none; color: white; display: inline-block;">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-images">
            <div class="img-placeholder large" style="background: linear-gradient(135deg, #667eea, #764ba2);">📊</div>
            <div class="img-placeholder" style="background: linear-gradient(135deg, #f093fb, #f5576c);">💼</div>
            <div class="img-placeholder" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">🎯</div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="section" id="features">
        <div class="section-header">
            <h2 class="section-title">Platform Features</h2>
            <p style="color: #718096; text-align: center; margin-top: 12px;">Everything you need to build and manage your professional presence</p>
        </div>

        <div class="projects-grid">
            <div class="feature-card" style="padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0; background: white;">
                <div style="font-size: 40px; margin-bottom: 12px;">📁</div>
                <div class="project-card-title">Project Showcase</div>
                <div class="project-card-subtitle">Display your work with detailed case studies, live links, and repositories</div>
            </div>
            <div class="feature-card" style="padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0; background: white;">
                <div style="font-size: 40px; margin-bottom: 12px;">📝</div>
                <div class="project-card-title">Blog Platform</div>
                <div class="project-card-subtitle">Write and publish articles to establish thought leadership</div>
            </div>
            <div class="feature-card" style="padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0; background: white;">
                <div style="font-size: 40px; margin-bottom: 12px;">🎓</div>
                <div class="project-card-title">Course Management</div>
                <div class="project-card-subtitle">Create and share educational courses with structured lectures</div>
            </div>
            <div class="feature-card" style="padding: 24px; border-radius: 12px; border: 1px solid #e2e8f0; background: white;">
                <div style="font-size: 40px; margin-bottom: 12px;">🏆</div>
                <div class="project-card-title">Certifications</div>
                <div class="project-card-subtitle">Display credentials and badges earned throughout your career</div>
            </div>
        </div>
    </section>

    <!-- ABOUT US SECTION -->
    <section class="section" id="about">
        <div class="section-header">
            <h2 class="section-title">About This Platform</h2>
        </div>

        <div class="blog-section">
            <div class="featured-post" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 32px; border-radius: 12px;">
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 24px; margin-bottom: 12px;">Why Choose Our Platform?</h3>
                    <p>We provide a modern, intuitive platform for professionals to build their digital presence. Whether you're a developer, designer, educator, or creator, our system gives you all the tools needed to showcase your expertise and connect with opportunities.</p>
                </div>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 12px;">✓ <strong>Easy to Use</strong> - Intuitive interface requiring no coding</li>
                    <li style="margin-bottom: 12px;">✓ <strong>Fully Featured</strong> - Projects, blog, courses, certifications all-in-one</li>
                    <li style="margin-bottom: 12px;">✓ <strong>Responsive Design</strong> - Looks great on all devices</li>
                    <li style="margin-bottom: 12px;">✓ <strong>SEO Optimized</strong> - Help your work get discovered</li>
                    <li style="margin-bottom: 12px;">✓ <strong>Analytics Ready</strong> - Track your portfolio performance</li>
                </ul>
            </div>

            <div class="recent-posts-list">
                <h3 style="font-size: 18px; margin-bottom: 16px;">Quick Start</h3>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div style="padding: 12px; border-left: 4px solid #667eea;">
                        <div class="post-item-title">1. Create Your Account</div>
                        <div class="post-item-meta">Sign up in seconds with your email</div>
                    </div>
                    <div style="padding: 12px; border-left: 4px solid #667eea;">
                        <div class="post-item-title">2. Build Your Profile</div>
                        <div class="post-item-meta">Add your information and customize your portfolio</div>
                    </div>
                    <div style="padding: 12px; border-left: 4px solid #667eea;">
                        <div class="post-item-title">3. Add Your Work</div>
                        <div class="post-item-meta">Upload projects, write articles, create courses</div>
                    </div>
                    <div style="padding: 12px; border-left: 4px solid #667eea;">
                        <div class="post-item-title">4. Share & Connect</div>
                        <div class="post-item-meta">Share your portfolio and start building your network</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="section" id="contact" style="background: #f7fafc;">
        <div class="section-header">
            <h2 class="section-title">Get In Touch</h2>
            <p style="color: #718096; text-align: center; margin-top: 12px;">Have questions? We'd love to hear from you</p>
        </div>

        <div class="about-section" style="max-width: 600px; margin: 0 auto;">
            <form style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #1a202c;">Full Name</label>
                    <input type="text" placeholder="Your name" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #1a202c;">Email Address</label>
                    <input type="email" placeholder="your@email.com" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #1a202c;">Message</label>
                    <textarea placeholder="Tell us how we can help..." rows="5" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
                </div>
                <button type="submit" style="background: #667eea; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s;">Send Message</button>
            </form>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="newsletter-section">
        <h2>Ready to Build Your Professional Portfolio?</h2>
        <p>Join hundreds of professionals showcasing their work on our platform.</p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); alert('You will be redirected to sign up');">
            <?php if (!$isLoggedIn): ?>
                <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" style="background: #667eea; color: white; border: none; padding: 12px 32px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block;">Create Free Account</a>
            <?php else: ?>
                <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" style="background: #667eea; color: white; border: none; padding: 12px 32px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block;">Go to Your Dashboard</a>
            <?php endif; ?>
        </form>
        <p class="newsletter-disclaimer">No credit card required. Start building your portfolio for free.</p>
    </section>

    <!-- FOOTER PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_footer.php'; ?>
</body>

</html>