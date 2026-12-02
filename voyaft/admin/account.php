<?php
// admin/account.php - 管理者アカウント設定（メールアドレス・パスワード変更）
require_once __DIR__ . '/auth.php';
require_login();

$user_id = $_SESSION['user_id'];
$users   = file_exists(USER_FILE) ? (json_decode(file_get_contents(USER_FILE), true) ?: []) : [];
$current_user = $users[$user_id] ?? ['email' => '', 'password' => ''];

$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_email') {
        $new_email = trim($_POST['email'] ?? '');
        if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = '正しいメールアドレス形式で入力してください。';
        } else {
            $users[$user_id]['email'] = $new_email;
            save_json(USER_FILE, $users);
            $current_user['email'] = $new_email;
            $success_msg = 'メールアドレスを更新しました。パスワード再設定メールはこのアドレス宛に送信されます。';
        }
    } elseif ($action === 'update_password') {
        $current_pw = $_POST['current_password'] ?? '';
        $new_pw     = $_POST['new_password'] ?? '';
        $confirm_pw = $_POST['confirm_password'] ?? '';

        if (!password_verify($current_pw, $current_user['password'] ?? '')) {
            $error_msg = '現在のパスワードが正しくありません。';
        } elseif (strlen($new_pw) < 8) {
            $error_msg = '新しいパスワードは8文字以上で入力してください。';
        } elseif ($new_pw !== $confirm_pw) {
            $error_msg = '確認用パスワードが一致しません。';
        } else {
            $users[$user_id]['password'] = password_hash($new_pw, PASSWORD_DEFAULT);
            save_json(USER_FILE, $users);
            $current_user['password'] = $users[$user_id]['password'];
            $success_msg = 'パスワードを変更しました。';
        }
    }
}

$page_title = 'アカウント設定';
require_once __DIR__ . '/header.php';
?>

<div class="page-header">
    <h2 class="page-title">アカウント設定</h2>
    <span class="text-muted small">ログイン中ID: <strong><?php echo htmlspecialchars($user_id); ?></strong></span>
</div>

<?php if ($success_msg): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
<?php endif; ?>
<?php if ($error_msg): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <h5 class="font-weight-bold mb-3"><i class="fas fa-envelope text-primary mr-2"></i>メールアドレス設定</h5>
            <p class="text-muted small mb-3">パスワードを忘れた際のリセットURL送信先として使用されます。</p>
            <form method="post">
                <input type="hidden" name="action" value="update_email">
                <div class="form-group">
                    <label for="accountEmail">登録メールアドレス</label>
                    <input type="email" id="accountEmail" name="email" class="form-control" value="<?php echo htmlspecialchars($current_user['email'] ?? ''); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">メールアドレスを保存</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <h5 class="font-weight-bold mb-3"><i class="fas fa-lock text-primary mr-2"></i>パスワード変更</h5>
            <p class="text-muted small mb-3">8文字以上の安全なパスワードを設定してください。</p>
            <form method="post">
                <input type="hidden" name="action" value="update_password">
                <div class="form-group">
                    <label for="currentPassword">現在のパスワード</label>
                    <input type="password" id="currentPassword" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="newPassword">新しいパスワード（8文字以上）</label>
                    <input type="password" id="newPassword" name="new_password" class="form-control" minlength="8" required>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">新しいパスワード（確認）</label>
                    <input type="password" id="confirmPassword" name="confirm_password" class="form-control" minlength="8" required>
                </div>
                <button type="submit" class="btn btn-primary">パスワードを変更</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
