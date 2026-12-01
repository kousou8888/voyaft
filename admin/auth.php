<?php
// admin/auth.php
session_start();

// 定数：画像保存ディレクトリ
define('UPLOAD_DIR', '../assets/images/');

// JSONデータのパス
define('USER_FILE', __DIR__ . '/data/users.json');
define('TOKEN_FILE', __DIR__ . '/data/tokens.json');

// 初期管理者作成（ファイルがない場合）
if (!file_exists(USER_FILE)) {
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

// ログイン処理
function login($id, $password) {
    $users = json_decode(file_get_contents(USER_FILE), true);
    if (isset($users[$id]) && password_verify($password, $users[$id]['password'])) {
        $_SESSION['user_id'] = $id;
        return true;
    }
    return false;
}

// パスワードリセット用トークン生成
function generate_reset_token($email) {
    $users = json_decode(file_get_contents(USER_FILE), true);
    $targetId = null;
    
    foreach ($users as $id => $data) {
        if ($data['email'] === $email) {
            $targetId = $id;
            break;
        }
    }

    if ($targetId) {
        $token = bin2hex(random_bytes(16));
        $tokens = file_exists(TOKEN_FILE) ? json_decode(file_get_contents(TOKEN_FILE), true) : [];
        $tokens[$token] = ['id' => $targetId, 'expires' => time() + 3600]; // 1時間有効
        file_put_contents(TOKEN_FILE, json_encode($tokens));
        return $token;
    }
    return false;
}

// 安全なJSON保存
function save_json($filepath, $data) {
    file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>