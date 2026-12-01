<?php
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['id'], $_POST['password'])) {
        header('Location: index.php');
        exit;
    } else {
        $error = "IDまたはパスワードが違います";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; }
        .login-box { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #333; color: #fff; border: none; cursor: pointer; }
        .error { color: red; font-size: 0.8rem; margin-bottom: 10px; }
        .link { font-size: 0.8rem; text-align: center; margin-top: 10px; display: block; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="text-align:center;">Admin</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="id" placeholder="ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <a href="reset.php" class="link">パスワードを忘れましたか？</a>
    </div>
</body>
</html>