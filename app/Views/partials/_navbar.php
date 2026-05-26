<?php
$isLoggedIn = !empty($_SESSION['username']);
$isOwnPortfolio = $isLoggedIn && $_SESSION['username'] === explode('/', $_GET['username'] ?? '')[0];
// Navbar Partial
// Pass: $username, $isLoggedIn, $isOwnPortfolio, e(), frontControllerUrl()
?>
<link rel="stylesheet" href="<?php echo assetUrl('assets/guest.css'); ?>">

<!-- NAVBAR -->
<nav>
    <div class="nav-left">
        <div class="logo">Logo</div>
        <ul class="nav-menu">
            <li><a href="<?php echo frontControllerUrl(['action' => 'projects']); ?>">Projects</a></li>
            <li><a href="<?php echo frontControllerUrl(['action' => 'blogs']); ?>">Blog</a></li>
            <li><a href="<?php echo frontControllerUrl(['action' => 'courses']); ?>">Courses</a></li>
            <li><a href="<?php echo frontControllerUrl(['action' => 'certifications']); ?>">Certs</a></li>
            <li><a href="<?php echo frontControllerUrl(); ?>#about">About</a></li>
        </ul>
    </div>
    <div class="nav-right">
        <div class="nav-search">
            <span>🔍</span>
            <input type="text" placeholder="Search">
        </div>
        <?php if ($isLoggedIn && $isOwnPortfolio): ?>
            <a href="<?php echo frontControllerUrl(['action' => 'dashboard']); ?>" class="btn-dashboard">Dashboard</a>
        <?php else: ?>
            <a href="<?php echo frontControllerUrl(['action' => 'login']); ?>" class="btn-login">Login</a>
        <?php endif; ?>
    </div>
</nav>