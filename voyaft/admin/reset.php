<?php
// admin/reset.php - パスワードリセット（本番メール送信対応）
require_once __DIR__ . '/auth.php';

mb_language('uni');
mb_internal_encoding('UTF-8');

$msg = '';
$msg_type = 'info'; // info | success | error
$token_from_get = $_GET['token'] ?? '';
$show_password_form = false;

// 送信元メールアドレスの取得（config/secrets.php があれば優先）
$from_email = 'info@voyaft.com';
$secrets_file = CONFIG_DIR . '/secrets.php';
if (file_exists($secrets_file)) {
    $secrets = include $secrets_file;
    if (is_array($secrets) && !empty($secrets['mail_from'])) {
        $from_email = $secrets['mail_from'];
    }
}

// 1. リセットURL送信処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $input_email = trim($_POST['email']);
    if (!filter_var($input_email, FILTER_VALIDATE_EMAIL)) {
        $msg = '正しいメールアドレス形式で入力してください。';
        $msg_type = 'error';
    } else {
        $token = generate_reset_token($input_email);
        if ($token) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'] ?? 'hirotaka.net';
            $dir    = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            $reset_url = $scheme . '://' . $host . $dir . '/reset.php?token=' . urlencode($token);

            $subject = '【VOYAFT Admin】パスワード再設定のご案内';
            $body  = "VOYAFT 管理画面のパスワード再設定リクエストを受け付けました。\n\n";
            $body .= "以下のURLから新しいパスワードを設定してください（有効期限：1時間）。\n";
            $body .= $reset_url . "\n\n";
            $body .= "※このメールに心当たりがない場合は、このまま破棄してください。\n";

            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Transfer-Encoding: 8bit\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $headers .= "From: " . mb_encode_mimeheader('VOYAFT Admin', 'UTF-8', 'B') . " <{$from_email}>\r\n";
            $headers .= "Reply-To: {$from_email}\r\n";

            @mb_send_mail($input_email, $subject, $body, $headers, '-f ' . $from_email);
        }

        // アカウント列挙防止のため、登録有無に関わらず同一メッセージを表示
        $msg = 'ご入力いただいたメールアドレスが登録されている場合、パスワード再設定用のURLを送信しました。メールボックス（迷惑メールフォルダ含む）をご確認ください。';
        $msg_type = 'success';
    }
}

// 2. 新しいパスワード設定処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'], $_POST['token'])) {
    $token        = $_POST['token'];
    $new_password = $_POST['new_password'];
    $confirm_pw   = $_POST['confirm_password'] ?? '';

    if (strlen($new_password) < 8) {
        $msg = 'パスワードは8文字以上で入力してください。';
        $msg_type = 'error';
        $token_from_get = $token;
        $show_password_form = true;
    } elseif ($new_password !== $confirm_pw) {
        $msg = '確認用パスワードが一致しません。';
        $msg_type = 'error';
        $token_from_get = $token;
        $show_password_form = true;
    } else {
        $tokens = file_exists(TOKEN_FILE) ? (json_decode(file_get_contents(TOKEN_FILE), true) ?: []) : [];

        if (isset($tokens[$token]) && ($tokens[$token]['expires'] ?? 0) > time()) {
            $userId = $tokens[$token]['id'];
            $users = file_exists(USER_FILE) ? (json_decode(file_get_contents(USER_FILE), true) ?: []) : [];

            if (isset($users[$userId])) {
                $users[$userId]['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                save_json(USER_FILE, $users);
            }

            unset($tokens[$token]);
            save_json(TOKEN_FILE, $tokens);

            $msg = 'パスワードを変更しました。新しいパスワードでログインしてください。';
            $msg_type = 'success';
            $token_from_get = '';
        } else {
            $msg = 'リセットリンクが無効か、有効期限（1時間）が切れています。再度お手続きください。';
            $msg_type = 'error';
            $token_from_get = '';
        }
    }
}

// GET でトークンが渡された場合、有効性を事前チェック
if (!$show_password_form && !empty($token_from_get)) {
    $tokens = file_exists(TOKEN_FILE) ? (json_decode(file_get_contents(TOKEN_FILE), true) ?: []) : [];
    if (isset($tokens[$token_from_get]) && ($tokens[$token_from_get]['expires'] ?? 0) > time()) {
        $show_password_form = true;
    } else {
        $msg = 'リセットリンクが無効か、有効期限（1時間）が切れています。再度メールアドレスを送信してください。';
        $msg_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>パスワード再設定 | VOYAFT Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', 'Noto Sans JP', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 20px;
            color: #1e293b;
        }
        .reset-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.28);
        }
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .brand-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f172a;
        }
        .sub {
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            margin: 0 0 24px;
        }
        .alert-box {
            font-size: 0.85rem;
            line-height: 1.6;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .alert-box.success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .alert-box.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }
        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .field input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .field input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            background: #4f46e5;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        .submit-btn:hover { background: #4338ca; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 0.84rem;
            color: #64748b;
            text-decoration: none;
        }
        .back-link:hover { color: #4f46e5; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="brand">
            <span class="brand-badge"><i class="fas fa-key"></i></span>
            <span class="brand-text">パスワード再設定</span>
        </div>
        <p class="sub">VOYAFT Admin アカウント復旧</p>

        <?php if (!empty($msg)): ?>
            <div class="alert-box <?php echo htmlspecialchars($msg_type); ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <?php if ($show_password_form): ?>
            <form method="post">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token_from_get); ?>">
                <div class="field">
                    <label for="new_password">新しいパスワード（8文字以上）</label>
                    <input type="password" id="new_password" name="new_password" minlength="8" required autofocus>
                </div>
                <div class="field">
                    <label for="confirm_password">新しいパスワード（確認）</label>
                    <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>
                </div>
                <button type="submit" class="submit-btn">パスワードを変更する</button>
            </form>
        <?php elseif ($msg_type !== 'success'): ?>
            <form method="post">
                <div class="field">
                    <label for="email">登録メールアドレス</label>
                    <input type="email" id="email" name="email" placeholder="example@domain.com" required autofocus>
                </div>
                <button type="submit" class="submit-btn">再設定URLをメールで送信</button>
            </form>
        <?php endif; ?>

        <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> ログイン画面に戻る</a>
    </div>
</body>
</html>
