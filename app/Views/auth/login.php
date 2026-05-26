<?php
require_once __DIR__ . '/../../../bootstrap.php';

$loginError = trim($_GET['error'] ?? '');
$successMessage = trim($_GET['success'] ?? '');
$emailOrUsernameInput = trim($_GET['input'] ?? ($_GET['email'] ?? ''));
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?php echo assetUrl('assets/auth.css'); ?>">
</head>

<body>
    <main class="page">
        <section class="card auth-card">
            <h1>Personal Website</h1>
            <p>Login to continue to your dashboard.</p>

            <?php if ($loginError !== ''): ?>
                <p class="alert alert-error"><?php echo e($loginError); ?></p>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <p class="alert alert-success"><?php echo e($successMessage); ?></p>
            <?php endif; ?>

            <form action="index.php?action=login" method="post">
                <div class="form-group">
                    <label for="email">Email/Username</label>
                    <input type="text" id="email" name="input" value="<?php echo e($emailOrUsernameInput); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button class="btn" type="submit">Login</button>
            </form>

            <div class="link-row">
                <p>No account yet?</p>
                <a href="index.php?action=signup">Go to Signup</a>
            </div>
        </section>
    </main>

</body>

</html>