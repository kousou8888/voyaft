<?php
$base_title = 'VOYAFT';
$page_title_text = isset($page_title) ? $page_title . ' - ' . $base_title : $base_title . ' - AI × Web Engineering Studio';
$is_home = !empty($is_home_page);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title_text); ?></title>
    <meta name="description" content="VOYAFT - AIとWeb技術で、ビジネスが自走する仕組みを設計するWebエンジニアリングスタジオ。AI接客チャット、3D空間ビューワー、軽量独自CMS、AI駆動の高速Web開発をご提供します。">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- CSS -->
    <?php if (!$is_home): ?>
        <link rel="stylesheet" href="./assets/css/base.css?ver=<?= filemtime(__DIR__ . '/../assets/css/base.css') ?>">
        <link rel="stylesheet" href="./assets/css/style.css?ver=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <?php else: ?>
        <link rel="stylesheet" href="./assets/css/home.css?ver=<?= filemtime(__DIR__ . '/../assets/css/home.css') ?>">
    <?php endif; ?>

    <!-- GSAP for Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body class="<?php echo $is_home ? 'voyaft-home' : ''; ?>">

    <?php if (!$is_home): ?>
        <div id="cursor" class="cursor"></div>
        <div id="cursor-follower" class="cursor-follower"></div>
    <?php endif; ?>

    <header class="header <?php echo $is_home ? 'vh-header' : ''; ?>" id="siteHeader">
        <div class="<?php echo $is_home ? 'vh-header-inner' : ''; ?>" style="<?php echo $is_home ? '' : 'display:contents;'; ?>">
            <h1 class="logo">
                <a href="index.php" class="vh-logo-link">
                    <img src="assets/images/base/logo.png" alt="VOYAFT" style="height: 36px; width: auto;">
                </a>
            </h1>

            <div class="hamburger" id="hamburger" aria-label="メニューを開く">
                <span></span><span></span><span></span>
            </div>

            <nav class="nav <?php echo $is_home ? 'vh-nav' : ''; ?>" id="nav">
                <ul>
                    <li><a href="index.php#capabilities">Capabilities</a></li>
                    <li><a href="index.php#lab">Live Demo</a></li>
                    <li><a href="index.php#ai-workflow">AI Workflow</a></li>
                    <li><a href="works.php">Works</a></li>
                    <li><a href="blog.php">Insights</a></li>
                    <li><a href="contact.php" class="<?php echo $is_home ? 'vh-nav-cta' : ''; ?>">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
