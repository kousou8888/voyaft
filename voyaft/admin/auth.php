<?php
// admin/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 共通パス定数の読み込み（ドメイン外の config/・data/ を参照）
require_once dirname(__DIR__) . '/includes/bootstrap.php';

// 定数：画像保存ディレクトリ
if (!defined('UPLOAD_DIR')) {
    define('UPLOAD_DIR', dirname(__DIR__) . '/assets/images/');
}

// JSONデータのパス（ドメイン外の data/auth/ 配下）
if (!defined('USER_FILE')) {
    define('USER_FILE', AUTH_DATA_DIR . '/users.json');
}
if (!defined('TOKEN_FILE')) {
    define('TOKEN_FILE', AUTH_DATA_DIR . '/tokens.json');
}

// 初期管理者作成（ファイルがない場合）
if (!file_exists(USER_FILE)) {
    if (!is_dir(AUTH_DATA_DIR)) {
        mkdir(AUTH_DATA_DIR, 0755, true);
    }
    $initialAdmin = [
        'admin' => [
            // パスワード: password123 (本番では変更必須)
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'email' => 'admin@example.com'
        ]
    ];
    file_put_contents(USER_FILE, json_encode($initialAdmin, JSON_PRETTY_PRINT));
}

// ログインチェック関数
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// ログイン処理（ログインID または 登録メールアドレスの両方に対応）
function login($id, $password) {
    $users = file_exists(USER_FILE) ? (json_decode(file_get_contents(USER_FILE), true) ?: []) : [];
    $identifier = trim((string)$id);

    // 1. ログインIDで照合
    if (isset($users[$identifier]) && password_verify($password, $users[$identifier]['password'])) {
        $_SESSION['user_id'] = $identifier;
        return true;
    }

    // 2. 登録メールアドレスで照合
    $normalized = strtolower($identifier);
    foreach ($users as $userId => $data) {
        if (isset($data['email']) && strtolower(trim($data['email'])) === $normalized) {
            if (password_verify($password, $data['password'])) {
                $_SESSION['user_id'] = $userId;
                return true;
            }
        }
    }

    return false;
}

// パスワードリセット用トークン生成
function generate_reset_token($email) {
    $users = file_exists(USER_FILE) ? (json_decode(file_get_contents(USER_FILE), true) ?: []) : [];
    $targetId = null;
    $normalizedEmail = strtolower(trim($email));
    
    foreach ($users as $id => $data) {
        if (isset($data['email']) && strtolower(trim($data['email'])) === $normalizedEmail) {
            $targetId = $id;
            break;
        }
    }

    if ($targetId) {
        $token = bin2hex(random_bytes(16));
        $tokens = file_exists(TOKEN_FILE) ? (json_decode(file_get_contents(TOKEN_FILE), true) ?: []) : [];
        $tokens[$token] = ['id' => $targetId, 'expires' => time() + 3600]; // 1時間有効
        save_json(TOKEN_FILE, $tokens);
        return $token;
    }
    return false;
}

// 安全なJSON保存（保存先ディレクトリが無ければ自動作成）
function save_json($filepath, $data) {
    $dir = dirname($filepath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>