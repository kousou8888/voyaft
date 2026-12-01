<?php
// admin/header.php

// セッションが開始されていなければ開始
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/auth.php';
require_login(); // ログインチェック

// ページタイトルの設定（各ページで $page_title を設定していればそれを使う）
$title = isset($page_title) ? $page_title : 'Admin Panel';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <style>
        /* サイドバーなどの共通スタイル */
        body { overflow-x: hidden; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #2c3e50; /* 少しシックな色に */
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            transition: 0.3s;
        }
        .sidebar-brand {
            display: block;
            padding: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
            background: rgba(0,0,0,0.1);
            text-align: center;
        }
        .sidebar-brand:hover { color: #00ffff; text-decoration: none; }
        
        .sidebar-nav { padding: 0; margin: 0; list-style: none; }
        
        /* リンクのスタイル */
        .sidebar-nav a {
            display: block;
            padding: 15px 20px;
            color: #bdc3c7;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: 0.2s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            padding-left: 25px; /* ホバーで少し動く演出 */
        }
        .sidebar-nav i { margin-right: 10px; width: 20px; text-align: center; }

        /* ドロップダウン（サブメニュー） */
        .dropdown-btn {
            cursor: pointer;
            display: flex !important;
            justify-content: space-between;
            align-items: center;
        }
        .dropdown-container {
            background: #263544; /* 親より少し暗く */
            display: none; /* 初期状態は非表示（JS/CSSで制御） */
        }
        /* Bootstrapのcollapseクラスを使うのでCSSでのdisplay制御は不要な場合もありますが念のため */
        .dropdown-container.show { display: block; }
        
        .dropdown-container a {
            padding-left: 50px; /* インデント */
            font-size: 0.95rem;
        }

        /* メインコンテンツエリア */
        .main-content {
            margin-left: 122px;
            padding: 30px;
            background: #f8f9fc;
            min-height: 100vh;
            transition: 0.3s;
        }

        /* スマホ対応（今回は簡易的） */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="index.php" class="sidebar-brand">LYNEAR Admin</a>
        
        <ul class="sidebar-nav">
            <li>
                <a href="index.php" class="<?php echo ($page_title === 'Dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="#portfolioSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-btn">
                    <span><i class="fas fa-layer-group"></i> Portfolio</span>
                    <i class="fas fa-chevron-down" style="font-size:0.8rem;"></i>
                </a>
                <ul class="collapse dropdown-container list-unstyled" id="portfolioSubmenu">
                    <li>
                        <a href="hero_settings.php">Hero Settings (トップ画像)</a>
                    </li>
                    <li>
                        <a href="works_list.php">Works List (実績)</a>
                    </li>
                    <li>
                        <a href="3d_models.php">3D Property (3D物件管理)</a>
                    </li>
                    <li>
                        <a href="upload.php">Media Library (画像)</a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="blog_form.php" class="<?php echo ($page_title === 'Blog Editor') ? 'active' : ''; ?>">
                    <i class="fas fa-pen-nib"></i> Blog (記事)
                </a>
            </li>

            <li>
                <a href="#travelSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-btn">
                    <span><i class="fas fa-plane-departure"></i> Travel Site</span>
                    <i class="fas fa-chevron-down" style="font-size:0.8rem;"></i>
                </a>
                <ul class="collapse dropdown-container list-unstyled" id="travelSubmenu">
                    <li><a href="travel_hero.php">Hero (Top動画/画像)</a></li>
                    <li><a href="travel_gallery.php">Gallery (写真グリッド)</a></li>
                    <li><a href="travel_blog.php">Blog (旅ブログ)</a></li>
                </ul>
            </li>

            <li>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">