<?php
// config/paths.php - VOYAFT 共通パス定数定義

if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}
if (!defined('CONFIG_DIR')) {
    define('CONFIG_DIR', PROJECT_ROOT . '/config');
}
if (!defined('PUBLIC_DIR')) {
    define('PUBLIC_DIR', PROJECT_ROOT . '/voyaft');
}

// 1. サーバー固有のパス設定（Git除外・自動デプロイ除外）があれば最優先で読み込む
if (file_exists(CONFIG_DIR . '/local_paths.php')) {
    require_once CONFIG_DIR . '/local_paths.php';
}

// 2. DATA_DIR の決定
//    さくらのレンタルサーバー（/home/<user>/www/<dir>）で www の外側に
//    /home/<user>/<dir>_data フォルダが存在する場合は自動でそちらを使用（完全非公開）
if (!defined('DATA_DIR')) {
    $resolved_data_dir = PROJECT_ROOT . '/data';
    if (preg_match('#^(/home/[^/]+)/www/([^/]+)$#', PROJECT_ROOT, $m)) {
        $outside_dir = $m[1] . '/' . $m[2] . '_data';
        if (is_dir($outside_dir)) {
            $resolved_data_dir = $outside_dir;
        }
    }
    define('DATA_DIR', $resolved_data_dir);
}

if (!defined('AUTH_DATA_DIR')) {
    define('AUTH_DATA_DIR', DATA_DIR . '/auth');
}
if (!defined('PORTFOLIO_DATA_DIR')) {
    define('PORTFOLIO_DATA_DIR', DATA_DIR . '/portfolio');
}
if (!defined('TRAVEL_DATA_DIR')) {
    define('TRAVEL_DATA_DIR', DATA_DIR . '/travel');
}
