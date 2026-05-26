<?php
$isLoggedIn = !empty($_SESSION['username']);
$isOwnPortfolio = $isLoggedIn && $_SESSION['username'] === explode('/', $_GET['username'] ?? '')[0];
// Navbar Partial
// Pass: $username, $isLoggedIn, $isOwnPortfolio, e(), frontControllerUrl()
?>
<style>
    /* NAVBAR */
    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 52px;
        background: white;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .nav-left {
        display: flex;
        align-items: center;
        gap: 48px;
    }

    .logo {
        font-weight: 700;
        font-size: 18px;
        color: #1a202c;
    }

    .nav-menu {
        display: flex;
        gap: 32px;
        list-style: none;
    }

    .nav-menu a {
        text-decoration: none;
        color: #4a5568;
        font-size: 14px;
        transition: color 0.3s;
    }

    .nav-menu a:hover {
        color: #1a202c;
        font-weight: 600;
    }

    .nav-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .nav-search {
        background: #f7fafc;
        border: 1px solid #e2e8f0;
        padding: 8px 12px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-search input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 14px;
        width: 150px;
    }

    .btn-login {
        background: #1a202c;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-login:hover {
        background: #2d3748;
    }

    .btn-dashboard {
        background: #667eea;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        nav {
            padding: 12px 20px;
        }

        .nav-menu {
            display: none;
        }
    }
</style>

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