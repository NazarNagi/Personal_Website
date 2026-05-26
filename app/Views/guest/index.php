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
    <!-- Load guest.css for base navbar/footer -->
    <link rel="stylesheet" href="<?php echo assetUrl('assets/guest.css'); ?>">
    <!-- Load home.css for premium homepage design -->
    <link rel="stylesheet" href="<?php echo assetUrl('assets/home.css'); ?>">
    <style>
        /* Homepage Specific Navbar/Footer Overrides for Dark Theme integration */
        nav {
            background: rgba(11, 15, 25, 0.8) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(16px);
        }
        .logo, .nav-menu a { color: #FFFFFF !important; }
        .nav-menu a:hover { color: #00F0FF !important; }
        .nav-search { background: rgba(255,255,255,0.05) !important; border: 1px solid rgba(255,255,255,0.1) !important; }
        .nav-search input { color: white !important; }
        .btn-login { background: rgba(255,255,255,0.1) !important; color: white !important; }
        .btn-login:hover { background: rgba(255,255,255,0.2) !important; }
        
        footer { border-top: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>

<body>
    <!-- Background Glow Effects -->
    <div class="bg-glow bg-glow-top"></div>
    <div class="bg-glow bg-glow-bottom"></div>

    <!-- NAVBAR PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_navbar.php'; ?>

    <!-- PREMIUM HERO SECTION -->
    <section class="home-hero">
        <div class="hero-badge">🚀 The Ultimate Portfolio Builder</div>
        <h1>Create Your <span class="text-gradient">Digital Legacy</span></h1>
        <p>A unified platform to host your projects, write technical blogs, offer educational courses, and showcase your hard-earned certifications to the world.</p>
        
        <div class="hero-actions">
            <?php if (!$isLoggedIn): ?>
                <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" class="btn-premium btn-glow">Start Building Free</a>
                <a href="<?php echo frontControllerUrl(['action' => 'login']); ?>" class="btn-premium btn-primary">Sign In</a>
            <?php else: ?>
                <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-premium btn-glow">Enter Dashboard</a>
            <?php endif; ?>
        </div>
        
        <div class="hero-visuals">
            <div class="glass-card card-1">
                <div class="card-header">
                    <div class="card-icon" style="color: var(--neon-cyan)">📁</div>
                    <span>Project Showcase</span>
                </div>
                <div class="skeleton-line"></div>
                <div class="skeleton-line short"></div>
                <div class="skeleton-line"></div>
            </div>
            
            <div class="glass-card card-2">
                <div class="card-header">
                    <div class="card-icon" style="color: var(--neon-purple)">📝</div>
                    <span>Blog Platform</span>
                </div>
                <div class="skeleton-line"></div>
                <div class="skeleton-line"></div>
                <div class="skeleton-line short"></div>
                <div class="skeleton-line"></div>
            </div>
            
            <div class="glass-card card-3">
                <div class="card-header">
                    <div class="card-icon" style="color: var(--neon-pink)">🎓</div>
                    <span>Courses</span>
                </div>
                <div class="skeleton-line short"></div>
                <div class="skeleton-line"></div>
            </div>
        </div>
    </section>

    <!-- FEATURES BENTO GRID -->
    <section class="features-section" id="features">
        <h2 class="section-title">Everything You Need</h2>
        <p class="section-subtitle">A complete suite of tools to elevate your professional presence</p>
        
        <div class="bento-grid">
            <div class="bento-item span-2-col span-2-row">
                <div class="bento-icon">💻</div>
                <h3 class="bento-title">Developer Portfolios</h3>
                <p class="bento-desc">Showcase your coding projects with rich case studies, repository links, and live demos. Perfect for software engineers and designers looking to highlight their technical capabilities.</p>
            </div>
            
            <div class="bento-item">
                <div class="bento-icon">✍️</div>
                <h3 class="bento-title">Integrated Blog</h3>
                <p class="bento-desc">Write and publish articles seamlessly. Build an audience and establish yourself as an industry thought leader.</p>
            </div>
            
            <div class="bento-item">
                <div class="bento-icon">🏆</div>
                <h3 class="bento-title">Certifications</h3>
                <p class="bento-desc">Display your badges and credentials in a verified, professional format to build instant trust.</p>
            </div>
            
            <div class="bento-item span-2-col">
                <div class="bento-icon">🎓</div>
                <h3 class="bento-title">Course Management System</h3>
                <p class="bento-desc">Not just a portfolio—a teaching platform. Create structured courses, organize lectures, and share your knowledge with students worldwide in a beautiful, distraction-free environment.</p>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS (TIMELINE) -->
    <section class="workflow-section">
        <h2 class="section-title">How It Works</h2>
        <p class="section-subtitle">Get your professional site running in minutes</p>
        
        <div class="workflow-container">
            <div class="step">
                <div class="step-number">1</div>
                <h4 class="step-title">Create Account</h4>
                <p class="step-desc">Sign up and get instant access to the builder dashboard.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h4 class="step-title">Add Content</h4>
                <p class="step-desc">Upload projects, write posts, or structure courses effortlessly.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h4 class="step-title">Customize</h4>
                <p class="step-desc">Tweak the visibility and metadata of your portfolio items.</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h4 class="step-title">Publish & Share</h4>
                <p class="step-desc">Share your public link and connect with recruiters or students.</p>
            </div>
        </div>
    </section>

    <!-- CTA FOOTER -->
    <section class="cta-footer">
        <div class="cta-box">
            <h2>Ready to stand out?</h2>
            <p>Join the next generation of creators, developers, and educators.</p>
            <?php if (!$isLoggedIn): ?>
                <a href="<?php echo frontControllerUrl(['action' => 'signup']); ?>" class="btn-premium btn-glow">Create Free Account</a>
            <?php else: ?>
                <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-premium btn-glow">Go to Your Dashboard</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- FOOTER PARTIAL -->
    <?php require_once __DIR__ . '/../partials/_footer.php'; ?>
</body>

</html>