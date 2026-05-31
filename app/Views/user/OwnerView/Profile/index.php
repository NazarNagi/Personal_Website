<?php
// Dummy data to simulate the $user object passed from the Controller
$user = [
    'user_id' => 1,
    'username' => 'nazar_nagi',
    'email' => 'nazar@example.com',
    'user_role' => 'admin',
    'user_status' => 1, // 1 = Active, 0 = Disabled
    'created_at' => '2026-01-15 08:30:00',
];

if (!function_exists('assetUrl')) {
    function assetUrl($path) {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo htmlspecialchars($user['username']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Using the unified global design style -->
    <link rel="stylesheet" href="<?php echo assetUrl('assets/home.css'); ?>">
    <style>
        /* A few helper classes for the profile layout to fit within the global style */
        .profile-wrapper {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            margin-top: 40px;
        }

        .profile-sidebar {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
        }

        .avatar-circle {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 20px;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .profile-main {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .card {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 30px;
        }

        .card-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
        }

        @media (max-width: 768px) {
            .profile-wrapper {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR (Same global style) -->
    <nav class="home-nav">
        <a href="#" class="logo">Dashboard</a>
        <div class="nav-links">
            <a href="/PHP/Personal_Website/public/index.php?url=admin/dashboard">Home</a>
            <a href="#">Projects</a>
            <a href="#">Courses</a>
        </div>
        <div class="nav-actions">
            <a href="/PHP/Personal_Website/public/index.php?url=auth/logout" class="btn btn-outline">Logout</a>
        </div>
    </nav>

    <!-- HEADER -->
    <section class="hero" style="padding: 100px 0 60px;">
        <div class="container">
            <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Account Settings</h1>
            <p style="color: #94a3b8;">Manage your personal information and security settings.</p>
        </div>
    </section>

    <!-- PROFILE CONTENT -->
    <section style="padding-bottom: 100px;">
        <div class="container">
            <div class="profile-wrapper">
                
                <!-- LEFT SIDEBAR: User Summary -->
                <div class="profile-sidebar">
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                    </div>
                    <h2 style="margin-bottom: 5px;"><?php echo htmlspecialchars($user['username']); ?></h2>
                    <p style="color: #94a3b8; margin-bottom: 20px;">#<?php echo $user['user_id']; ?></p>

                    <div style="margin-bottom: 15px;">
                        <span class="badge">Role: <?php echo htmlspecialchars($user['user_role']); ?></span>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <?php if ($user['user_status'] == 1): ?>
                            <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #34d399;">Status: Active</span>
                        <?php else: ?>
                            <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #f87171;">Status: Disabled</span>
                        <?php endif; ?>
                    </div>

                    <p style="font-size: 0.85rem; color: #94a3b8;">
                        Member since: <br>
                        <?php 
                            $date = new DateTime($user['created_at']);
                            echo $date->format('F j, Y'); 
                        ?>
                    </p>
                </div>

                <!-- RIGHT CONTENT: Forms to update Database -->
                <div class="profile-main">
                    
                    <!-- UPDATE PROFILE INFO FORM -->
                    <div class="card">
                        <div class="card-header">
                            <h3 style="font-size: 1.5rem;">Profile Information</h3>
                            <p style="font-size: 0.9rem; color: #94a3b8;">Update your account's profile information.</p>
                        </div>
                        
                        <!-- Route this action to your actual controller method e.g. /PHP/Personal_Website/public/index.php?url=user/updateProfile -->
                        <form action="#" method="POST" class="contact-form">
                            <!-- CSRF Token recommended here -->
                            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                            
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="username" style="display: block; margin-bottom: 8px; font-weight: 600;">Username</label>
                                <!-- $user->getUsername() -->
                                <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 25px;">
                                <label for="email" style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                                <!-- $user->getEmail() -->
                                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>

                    <!-- CHANGE PASSWORD FORM -->
                    <div class="card">
                        <div class="card-header">
                            <h3 style="font-size: 1.5rem;">Update Password</h3>
                            <p style="font-size: 0.9rem; color: #94a3b8;">Ensure your account is using a long, random password to stay secure.</p>
                        </div>
                        
                        <!-- Route this action to your actual controller method e.g. /PHP/Personal_Website/public/index.php?url=user/updatePassword -->
                        <form action="#" method="POST" class="contact-form">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="current_password" style="display: block; margin-bottom: 8px; font-weight: 600;">Current Password</label>
                                <input type="password" id="current_password" name="current_password" class="form-control" required>
                            </div>
                            
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="new_password" style="display: block; margin-bottom: 8px; font-weight: 600;">New Password</label>
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                            </div>

                            <div class="form-group" style="margin-bottom: 25px;">
                                <label for="confirm_password" style="display: block; margin-bottom: 8px; font-weight: 600;">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer style="text-align: center; padding: 40px; border-top: 1px solid rgba(255,255,255,0.1); color: #94a3b8;">
        <p>&copy; <?php echo date('Y'); ?> Portfolify Dashboard.</p>
    </footer>

</body>
</html>
