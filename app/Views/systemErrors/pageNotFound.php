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
    <title>404 - Page Not Found</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PHP/Personal_Website/app/Views/systemErrors/assests/style.css">
</head>
<body>
    <div class="error-container">
        <div class="error-code text-gradient-primary">404</div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-message">We couldn't find the page you were looking for. It might have been moved, renamed, or perhaps it never existed.</p>
        <a href="/PHP/Personal_Website/public/index.php" class="btn">Return to Homepage</a>
    </div>
</body>
</html>
