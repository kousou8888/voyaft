<?php
// voyaft/includes/bootstrap.php
// ローカル（voyaft/ の1階層上）およびさくらサーバー（www/staging/ や www/voyaft/ の2階層上）から
// config/paths.php を自動検出して読み込む共通ローダー

if (!defined('VOYAFT_BOOTSTRAPPED')) {
    define('VOYAFT_BOOTSTRAPPED', true);

    $public_root = dirname(__DIR__); // voyaft/ または www/staging/ または www/voyaft/
    $candidates = [
        dirname($public_root) . '/config/paths.php',    // ローカル: [プロジェクトルート]/config/paths.php
        dirname($public_root, 2) . '/config/paths.php', // さくら:   /home/<アカウント>/config/paths.php
    ];

    $loaded = false;
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            require_once $path;
            $loaded = true;
            break;
        }
    }

    // 万が一 config/paths.php が未配置でも動作するようフォールバック
    if (!$loaded) {
        $fallback_root = is_dir(dirname($public_root, 2) . '/data')
            ? dirname($public_root, 2)
            : dirname($public_root);
        if (!defined('PROJECT_ROOT'))       define('PROJECT_ROOT', $fallback_root);
        if (!defined('CONFIG_DIR'))         define('CONFIG_DIR', PROJECT_ROOT . '/config');
        if (!defined('DATA_DIR'))           define('DATA_DIR', PROJECT_ROOT . '/data');
        if (!defined('AUTH_DATA_DIR'))      define('AUTH_DATA_DIR', DATA_DIR . '/auth');
        if (!defined('PORTFOLIO_DATA_DIR')) define('PORTFOLIO_DATA_DIR', DATA_DIR . '/portfolio');
        if (!defined('TRAVEL_DATA_DIR'))    define('TRAVEL_DATA_DIR', DATA_DIR . '/travel');
    }
}
