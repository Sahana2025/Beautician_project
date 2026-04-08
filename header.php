<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Default meta values (fallback if not set by controller)
$page_title = $page_title ?? 'Glow Beauty Salon';
$page_description = $page_description ?? 'Glow Beauty Salon – expert hair, skin, and makeup services. Book your appointment today.';
$page_keywords = $page_keywords ?? 'beauty salon, hair, makeup, skincare, appointments';
$page_author = $page_author ?? 'Glow Beauty Salon';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
    <meta name="author" content="<?= htmlspecialchars($page_author) ?>">

    <link rel="preload" href="/Beautician/public/css/beautician.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="stylesheet" href="/Beautician/public/css/footer.css">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/beautician/public/favicon.ico">
</head>
<body>
    <a href="#main" class="skip-link">Skip to main content</a>

    <?php if (!isset($hide_navigation) || !$hide_navigation): ?>
    <div class="navbar">
        <div class="container">
            <ul>
                <li><a href="home">Home</a></li>
                <li><a href="services">Services</a></li>
                <li><a href="about">About</a></li>   <!-- About link in header -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="appointments">My Appointments</a></li>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a href="dashboard">Admin Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="login">Login</a></li>
                    <li><a href="register">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>

    <main id="main" class="container">