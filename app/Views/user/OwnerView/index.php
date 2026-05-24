<?php
require_once __DIR__ . '/../../../../bootstrap.php';

$username = $_SESSION['username'] ?? 'Guest';
$role = $_SESSION['user_role'] ?? 'guest';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>

<body>
    <main class="page">
        <section class="card dashboard-shell">
            <header class="dashboard-header">
                <div>
                    <p class="eyebrow">Personal Website</p>
                    <h1>Welcome, <?php echo e($username); ?></h1>
                    <p class="muted-copy">Role: <?php echo e($role); ?>. This dashboard is generated from your authenticated backend session.</p>

                    <form method="post" action="index.php?action=logout">
                        <button class="btn" type="submit">Logout</button>
                    </form>
                </div>

            </header>

            <section class="dashboard-grid">
                <article class="tile">
                    <h2>Account</h2>
                    <p>Your account is active and session is valid.</p>
                </article>
                <article class="tile">
                    <h2>Services</h2>
                    <p>Plug your courses, posts, and certifications modules here next.</p>
                </article>
                <article class="tile tile-wide">
                    <h2>Next Backend Steps</h2>
                    <p>Connect this screen to your domain repositories and expose service data for the logged-in user.</p>
                    <a class="btn" href="index.php">Back to Home</a>
                </article>
            </section>
        </section>
    </main>
</body>

</html>