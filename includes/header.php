<?php
$base_title = 'VOYAFT';
$page_title_text = isset($page_title) ? $page_title . ' - ' . $base_title : $base_title . ' - Web Production Studio';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title_text); ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Noto+Sans+JP:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- CSS (Cache Busting) -->
    <link rel="stylesheet" href="./assets/css/base.css?ver=<?= time() ?>">
    <link rel="stylesheet" href="./assets/css/style.css?ver=<?= time() ?>">

    <!-- GSAP for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body>
    <div id="loading-overlay">
        <div class="loading-content">
            <div class="portfolio-loader">
                <div class="cube-box">
                    <div class="cube"></div>
                    <div class="cube"></div>
                    <div class="cube"></div>
                    <div class="cube"></div>
                </div>
            </div>
            <p id="loading-percent" class="percent-text">0%</p>
            <p class="loading-text">Loading...</p>
        </div>
    </div>

    <div id="cursor" class="cursor"></div>
    <div id="cursor-follower" class="cursor-follower"></div>

    <header class="header">
        <h1 class="logo"><a href="index.php"><img src="assets/images/base/logo.png" alt="VOYAFT" style="height: 40px; width: auto;"></a></h1>
        
        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>

        <nav class="nav" id="nav">
            <ul>
                <li><a href="index.php#about">About</a></li>
                <li><a href="works.php">Works</a></li>
                <li><a href="index.php#blog">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
    </header>