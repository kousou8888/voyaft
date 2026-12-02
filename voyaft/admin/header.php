<?php
// admin/header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';
require_login();

$current_script = basename($_SERVER['PHP_SELF']);

$page_labels = [
    'index.php'          => 'ダッシュボード',
    'hero_settings.php'  => 'トップ背景設定（Portfolio）',
    'works_list.php'     => '実績一覧（Portfolio）',
    'works_form.php'     => '実績の編集・追加',
    '3d_models.php'      => '3D物件管理',
    '3d_models_form.php' => '3D物件の編集・追加',
    'blog_form.php'      => 'ブログ記事管理（Portfolio）',
    'upload.php'         => '画像ライブラリ',
    'travel_hero.php'    => 'トップ背景設定（Travel）',
    'travel_gallery.php' => 'ギャラリー管理（Travel）',
    'travel_blog.php'    => '旅ブログ記事管理（Travel）',
    'account.php'        => 'アカウント設定',
];

$display_title = isset($page_title) ? $page_title : ($page_labels[$current_script] ?? 'VOYAFT Admin');
$title = $display_title . ' | VOYAFT Admin';

function is_nav_active($targets, $current) {
    return in_array($current, (array)$targets, true) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css?ver=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body class="admin-body">

    <div class="admin-overlay" id="adminOverlay"></div>

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <a href="index.php" class="admin-brand">
                <span class="admin-brand-badge"><i class="fas fa-compass"></i></span>
                <span>VOYAFT Admin</span>
            </a>
            <button type="button" class="admin-sidebar-close" id="sidebarCloseBtn" aria-label="メニューを閉じる">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="admin-sidebar-nav">
            <div class="admin-nav-group">
                <div class="admin-nav-label">Overview</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="index.php" class="<?php echo is_nav_active('index.php', $current_script); ?>">
                            <i class="fas fa-home"></i> ダッシュボード
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-nav-group">
                <div class="admin-nav-label">Portfolio</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="works_list.php" class="<?php echo is_nav_active(['works_list.php', 'works_form.php'], $current_script); ?>">
                            <i class="fas fa-briefcase"></i> 実績管理
                        </a>
                    </li>
                    <li>
                        <a href="blog_form.php" class="<?php echo is_nav_active('blog_form.php', $current_script); ?>">
                            <i class="fas fa-pen-nib"></i> ブログ記事
                        </a>
                    </li>
                    <li>
                        <a href="3d_models.php" class="<?php echo is_nav_active(['3d_models.php', '3d_models_form.php'], $current_script); ?>">
                            <i class="fas fa-cube"></i> 3D物件管理
                        </a>
                    </li>
                    <li>
                        <a href="hero_settings.php" class="<?php echo is_nav_active('hero_settings.php', $current_script); ?>">
                            <i class="fas fa-photo-video"></i> トップ背景設定
                        </a>
                    </li>
                    <li>
                        <a href="upload.php" class="<?php echo is_nav_active('upload.php', $current_script); ?>">
                            <i class="fas fa-images"></i> 画像ライブラリ
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-nav-group">
                <div class="admin-nav-label">Travel Site</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="travel_blog.php" class="<?php echo is_nav_active('travel_blog.php', $current_script); ?>">
                            <i class="fas fa-book-open"></i> 旅ブログ記事
                        </a>
                    </li>
                    <li>
                        <a href="travel_gallery.php" class="<?php echo is_nav_active('travel_gallery.php', $current_script); ?>">
                            <i class="fas fa-th-large"></i> ギャラリー
                        </a>
                    </li>
                    <li>
                        <a href="travel_hero.php" class="<?php echo is_nav_active('travel_hero.php', $current_script); ?>">
                            <i class="fas fa-film"></i> トップ背景
                        </a>
                    </li>
                </ul>
            </div>
            <div class="admin-nav-group">
                <div class="admin-nav-label">Settings</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="account.php" class="<?php echo is_nav_active('account.php', $current_script); ?>">
                            <i class="fas fa-user-shield"></i> アカウント設定
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="../index.php" target="_blank" rel="noopener">
                <i class="fas fa-external-link-alt"></i> ポートフォリオを見る
            </a>
            <a href="../travel/index.php" target="_blank" rel="noopener">
                <i class="fas fa-plane"></i> 旅サイトを見る
            </a>
            <a href="logout.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> ログアウト
            </a>
        </div>
    </aside>

    <div class="admin-wrapper">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="admin-menu-btn" id="sidebarToggleBtn" aria-label="メニューを開く">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="admin-topbar-title"><?php echo htmlspecialchars($display_title); ?></h1>
            </div>
            <div class="admin-topbar-actions">
                <a href="../index.php" target="_blank" rel="noopener" class="admin-site-link">
                    <i class="fas fa-external-link-alt"></i> サイト確認
                </a>
            </div>
        </header>

        <main class="admin-main">
