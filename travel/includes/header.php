<?php
// travel/includes/header.php
$base_title = 'WAYFAHIRO';
$page_title_text = isset($page_title) ? $page_title . ' - ' . $base_title : $base_title . ' - Travel & Adventure';

// $is_home = basename($_SERVER['PHP_SELF']) === 'index.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title_text); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&family=Oswald:wght@400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="./assets/css/style.css?=ver=1.0">
    <link rel="stylesheet" href="./assets/css/base.css?ver=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <div id="loading-overlay">
        <div class="loading-content">
            <div class="travel-loader">
                <div class="sky-container">
                    <div class="cloud cloud1"></div>
                    <div class="cloud cloud2"></div>
                    <div class="plane-wrapper">
                        <div class="contrail"></div>
                        <i class="fas fa-plane plane-icon"></i>
                    </div>
                </div>
            </div>
            <p id="loading-percent" class="percent-text">0%</p>
            <p class="loading-text">Loading...</p>
        </div>
    </div>

    <!-- <nav class="t-nav <?php echo !$is_home ? 'scrolled-static' : ''; ?>"> -->
    <nav class="t-nav">
        <div class="nav-container">
            <a href="index" class="logo">
                <img src="assets/images/logo.png" alt="WAYFAHIRO" class="logo-nomal">
                <img src="assets/images/logo-w.png" alt="WAYFAHIRO" class="logo-white">
            </a>

            <div class="menu desktop-only">
                <a href="index.php">Home</a>
                <a href="blog.php">Journal</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
            </div>

            <div class="mobile-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="mobile-menu-overlay" id="mobileMenu">
        <div class="mobile-menu-close" onclick="toggleMenu()">&times;</div>
        <div class="mobile-menu-links">
            <a href="index.php">Home</a>
            <a href="blog.php">Journal</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            const body = document.body;
            menu.classList.toggle('active');
            
            // メニューが開いているときは背景スクロール禁止
            if (menu.classList.contains('active')) {
                body.style.overflow = 'hidden';
            } else {
                body.style.overflow = '';
            }
        }
    </script>