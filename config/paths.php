<?php
// config/paths.php - VOYAFT 共通パス定数定義
// ローカル: [プロジェクトルート]/config/paths.php → PROJECT_ROOT = [プロジェクトルート]
// さくら:   /home/<アカウント>/config/paths.php  → PROJECT_ROOT = /home/<アカウント>（www の完全な外側）

if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}
if (!defined('CONFIG_DIR')) {
    define('CONFIG_DIR', PROJECT_ROOT . '/config');
}

// サーバー固有の上書き設定（Git除外・自動デプロイ除外）があれば最優先で読み込む
if (file_exists(CONFIG_DIR . '/local_paths.php')) {
    require_once CONFIG_DIR . '/local_paths.php';
}

if (!defined('DATA_DIR')) {
    define('DATA_DIR', PROJECT_ROOT . '/data');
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
