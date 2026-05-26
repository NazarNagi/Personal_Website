<?php
// System Landing Page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('frontControllerUrl')) {
    function frontControllerUrl($params = []) {
        $base = '/PHP/Personal_Website/public/index.php';
        if (!empty($params)) {
            return $base . '?' . http_build_query($params);
        }
        return $base;
    }
}

if (!function_exists('assetUrl')) {
    function assetUrl($path) {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}

$isLoggedIn = !empty($_SESSION['username']);
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Portfolio Platform - Showcase Your Work</title>
    <link rel="stylesheet" href="<?php echo assetUrl('assets/guest.css'); ?>">
</head>

<body>
    <!-- NAVBAR PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_navbar.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Showcase Your<br><span class="highlight">Professional</span><br>Portfolio Online</h1>
            <p>Build and manage your professional portfolio in minutes. Share your projects, blog, courses, and certifications with the world.</p>
            <div class="hero-cta-row">
                <?php if (!$isLoggedIn): ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" class="btn-explore">Get Started Free</a>
                    <a href="<?php echo frontControllerUrl(['action' => 'login']); ?>" class="btn-explore btn-explore--accent">Sign In</a>
                <?php else: ?>
                    <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-explore">Go to Dashboard</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-images">
            <div class="img-placeholder img-placeholder--large img-placeholder--purple">📊</div>
            <div class="img-placeholder img-placeholder--pink">💼</div>
            <div class="img-placeholder img-placeholder--blue">🎯</div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="section" id="features">
        <div class="section-header">
            <h2 class="section-title">Platform Features</h2>
        </div>
        <p class="section-subtitle">Everything you need to build and manage your professional presence</p>

        <div class="home-projects-grid">
            <div class="feature-card">
                <div class="feature-card__icon">📁</div>
                <div class="home-project-card__title">Project Showcase</div>
                <div class="home-project-card__subtitle">Display your work with detailed case studies, live links, and repositories</div>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon">📝</div>
                <div class="home-project-card__title">Blog Platform</div>
                <div class="home-project-card__subtitle">Write and publish articles to establish thought leadership</div>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon">🎓</div>
                <div class="home-project-card__title">Course Management</div>
                <div class="home-project-card__subtitle">Create and share educational courses with structured lectures</div>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon">🏆</div>
                <div class="home-project-card__title">Certifications</div>
                <div class="home-project-card__subtitle">Display credentials and badges earned throughout your career</div>
            </div>
        </div>
    </section>

    <!-- ABOUT THIS PLATFORM SECTION -->
    <section class="section" id="about">
        <div class="section-header">
            <h2 class="section-title">About This Platform</h2>
        </div>

        <div class="home-blog-section">
            <div class="featured-panel">
                <h3>Why Choose Our Platform?</h3>
                <p>We provide a modern, intuitive platform for professionals to build their digital presence. Whether you're a developer, designer, educator, or creator, our system gives you all the tools needed to showcase your expertise and connect with opportunities.</p>
                <ul>
                    <li>✓ <strong>Easy to Use</strong> - Intuitive interface requiring no coding</li>
                    <li>✓ <strong>Fully Featured</strong> - Projects, blog, courses, certifications all-in-one</li>
                    <li>✓ <strong>Responsive Design</strong> - Looks great on all devices</li>
                    <li>✓ <strong>SEO Optimized</strong> - Help your work get discovered</li>
                    <li>✓ <strong>Analytics Ready</strong> - Track your portfolio performance</li>
                </ul>
            </div>

            <div>
                <h3 style="font-size: 18px; margin-bottom: 16px;">Quick Start</h3>
                <div class="quickstart-list">
                    <div class="quickstart-step">
                        <div class="quickstart-step__title">1. Create Your Account</div>
                        <div class="quickstart-step__desc">Sign up in seconds with your email</div>
                    </div>
                    <div class="quickstart-step">
                        <div class="quickstart-step__title">2. Build Your Profile</div>
                        <div class="quickstart-step__desc">Add your information and customize your portfolio</div>
                    </div>
                    <div class="quickstart-step">
                        <div class="quickstart-step__title">3. Add Your Work</div>
                        <div class="quickstart-step__desc">Upload projects, write articles, create courses</div>
                    </div>
                    <div class="quickstart-step">
                        <div class="quickstart-step__title">4. Share &amp; Connect</div>
                        <div class="quickstart-step__desc">Share your portfolio and start building your network</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="section section--gray" id="contact">
        <div class="section-header">
            <h2 class="section-title">Get In Touch</h2>
        </div>
        <p class="section-subtitle">Have questions? We'd love to hear from you</p>

        <form class="contact-form">
            <div>
                <label>Full Name</label>
                <input type="text" placeholder="Your name">
            </div>
            <div>
                <label>Email Address</label>
                <input type="email" placeholder="your@email.com">
            </div>
            <div>
                <label>Message</label>
                <textarea placeholder="Tell us how we can help..." rows="5"></textarea>
            </div>
            <button type="submit" class="btn-submit">Send Message</button>
        </form>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <h2>Ready to Build Your Professional Portfolio?</h2>
        <p>Join hundreds of professionals showcasing their work on our platform.</p>
        <?php if (!$isLoggedIn): ?>
            <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" class="btn-cta">Create Free Account</a>
        <?php else: ?>
            <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-cta">Go to Your Dashboard</a>
        <?php endif; ?>
        <p class="cta-disclaimer">No credit card required. Start building your portfolio for free.</p>
    </section>

    <!-- FOOTER PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_footer.php'; ?>
</body>

</html>