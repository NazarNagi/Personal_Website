<?php
if (!function_exists('assetUrl')) {
    function assetUrl($path)
    {
        return '/PHP/Personal_Website/public/' . ltrim($path, '/');
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Construction</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PHP/Personal_Website/app/Views/systemErrors/assests/style.css">
</head>

<body>
    <div class="error-container error-container-wide">
        <div class="error-code error-code-emoji">🚧</div>
        <h1 class="error-title error-title-large text-gradient-warning">Under Construction</h1>
        <p class="error-message error-message-large">This page is currently undergoing scheduled maintenance and
            upgrades. We are working to get it back online as soon as possible.</p>
        <a href="/PHP/Personal_Website/public/index.php" class="btn">Return to Homepage</a>
    </div>
</body>

</html>