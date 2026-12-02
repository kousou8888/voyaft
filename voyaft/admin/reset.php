<?php
require 'auth.php';
$msg = "";

// 1. メールアドレス送信処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $token = generate_reset_token($_POST['email']);
    if ($token) {
        // 本来はここで mb_send_mail() ですが、ローカル用にリンクを表示します
        $link = "reset.php?token=$token";
        $msg = "リセット用リンクを送信しました（本来はメール）：<br><a href='$link'>$link</a>";
    } else {
        $msg = "登録されていないメールアドレスです。";
    }
}

// 2. 新しいパスワード設定処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password']) && isset($_POST['token'])) {
    $token = $_POST['token'];
    $tokens = json_decode(file_get_contents(TOKEN_FILE), true);
    
    if (isset($tokens[$token]) && $tokens[$token]['expires'] > time()) {
        $userId = $tokens[$token]['id'];
        $users = json_decode(file_get_contents(USER_FILE), true);
        
        // パスワード更新
        $users[$userId]['password'] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        save_json(USER_FILE, $users);
        
        // トークン削除
        unset($tokens[$token]);
        save_json(TOKEN_FILE, $tokens);
        
        $msg = "パスワードを変更しました。<a href='login.php'>ログインへ</a>";
    } else {
        $msg = "リンクが無効か期限切れです。";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Reset Password</title></head>
<body style="padding: 50px; font-family: sans-serif;">
    <h2>パスワードリセット</h2>
    <p><?php echo $msg; ?></p>

    <?php if (!isset($_GET['token']) && empty($_POST['token'])): ?>
    <form method="post">
        <label>登録メールアドレス:</label><br>
        <input type="email" name="email" required>
        <button type="submit">送信</button>
    </form>
    
    <?php elseif (isset($_GET['token'])): ?>
    <form method="post">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token']); ?>">
        <label>新しいパスワード:</label><br>
        <input type="password" name="new_password" required>
        <button type="submit">変更</button>
    </form>
    <?php endif; ?>
</body>
</html>