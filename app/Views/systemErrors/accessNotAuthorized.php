<?php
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
    <title>403 - Access Denied</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PHP/Personal_Website/app/Views/systemErrors/assests/style.css">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-danger">403</div>
        <h1 class="error-title">Access Denied</h1>
        <p class="error-message">You do not have permission to access this resource. If you believe this is an error, please contact the administrator or log in with a different account.</p>
        <a href="/PHP/Personal_Website/public/index.php" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
