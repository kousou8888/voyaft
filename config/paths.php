<?php
// config/paths.php - VOYAFT 共通パス定数定義

if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}
if (!defined('CONFIG_DIR')) {
    define('CONFIG_DIR', PROJECT_ROOT . '/config');
}
if (!defined('DATA_DIR')) {
    define('DATA_DIR', PROJECT_ROOT . '/data');
}
if (!defined('PUBLIC_DIR')) {
    define('PUBLIC_DIR', PROJECT_ROOT . '/voyaft');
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
