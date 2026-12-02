<?php
require_once __DIR__ . '/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['id'] ?? '', $_POST['password'] ?? '')) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'IDまたはパスワードが違います';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | VOYAFT Admin</title>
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
        .login-card {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.28);
        }
        .login-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .login-brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }
        .login-brand-text {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #0f172a;
        }
        .login-sub {
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
            margin: 0 0 24px;
        }
        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            font-size: 0.85rem;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .field {
            margin-bottom: 16px;
        }
        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .field input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #0f172a;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }
        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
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
            transition: background-color 0.15s ease;
        }
        .submit-btn:hover {
            background: #4338ca;
        }
        .reset-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 0.82rem;
            color: #64748b;
            text-decoration: none;
        }
        .reset-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <span class="login-brand-badge"><i class="fas fa-compass"></i></span>
            <span class="login-brand-text">VOYAFT Admin</span>
        </div>
        <p class="login-sub">管理画面にログインしてください</p>

        <?php if (isset($error)): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="field">
                <label for="loginId">ログインID または メールアドレス</label>
                <input type="text" id="loginId" name="id" placeholder="admin または 登録メールアドレス" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="loginPassword">パスワード</label>
                <div class="input-wrap">
                    <input type="password" id="loginPassword" name="password" placeholder="••••••••" autocomplete="current-password" required style="padding-right: 38px;">
                    <button type="button" class="toggle-pw" id="togglePw" aria-label="パスワードを表示">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="submit-btn">ログイン</button>
        </form>
        <a href="reset.php" class="reset-link">パスワードを忘れた場合</a>
    </div>

    <script>
        (function() {
            var btn = document.getElementById('togglePw');
            var input = document.getElementById('loginPassword');
            if (btn && input) {
                btn.addEventListener('click', function() {
                    var isPw = input.type === 'password';
                    input.type = isPw ? 'text' : 'password';
                    btn.innerHTML = isPw ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
                });
            }
        })();
    </script>
</body>
</html>
