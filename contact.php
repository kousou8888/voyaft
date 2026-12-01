<?php
session_start();
$page_title = "Contact";

// キャッシュ無効化
header('Expires: -1');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// エラーと入力値の復元
$error_message = $_SESSION['error_message'] ?? '';
$inputs = $_SESSION['form_inputs'] ?? [];

// 一度表示したらセッションをクリア
unset($_SESSION['error_message']);
unset($_SESSION['form_inputs']);

include 'includes/header.php';
?>

<section class="contact-hero">
    <div class="container js-fade">
        <h2 class="hero-title">Contact</h2>
        <p class="hero-subtitle">Get in touch with me.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container narrow">
        
        <div class="contact-intro js-fade">
            <p>
                ご質問やお仕事のご相談など、お気軽にお問い合わせください。<br>
                内容を確認次第、担当者よりご連絡させていただきます。
            </p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="error-box js-fade">
                <i class="fas fa-exclamation-circle"></i> 
                <?php echo nl2br(htmlspecialchars($error_message)); ?>
            </div>
        <?php endif; ?>

        <form action="send_mail.php" method="post" id="contactForm" class="contact-form js-fade">
            
            <div class="form-group">
                <label for="name">Name <span class="required">Required</span></label>
                <input type="text" id="name" name="name" class="clean-input" placeholder="お名前" value="<?php echo htmlspecialchars($inputs['name'] ?? '', ENT_QUOTES); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">Required</span></label>
                <input type="email" id="email" name="email" class="clean-input" placeholder="メールアドレス" value="<?php echo htmlspecialchars($inputs['email'] ?? '', ENT_QUOTES); ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Message <span class="required">Required</span></label>
                <textarea id="message" name="message" rows="7" class="clean-input" placeholder="お問い合わせ内容" required><?php echo htmlspecialchars($inputs['message'] ?? '', ENT_QUOTES); ?></textarea>
            </div>

            <div class="privacy-section">
                <label>Privacy Policy <span class="required">Required</span></label>
                <div class="privacy-box">
                    <div class="privacy-content">
                        <p><strong>個人情報の取り扱いについて</strong></p>
                        <p>当サイト（以下「当方」）は、お問い合わせフォームから取得する個人情報について、以下の通り適切に取り扱います。</p>
                        <p>1. 取得する個人情報<br>氏名、メールアドレス、お問い合わせ内容。</p>
                        <p>2. 利用目的<br>お問い合わせへの回答およびご連絡のため。</p>
                        <p>3. 第三者提供<br>法令に基づく場合を除き、ご本人の同意なく第三者に提供することはありません。</p>
                        <p>4. 安全管理<br>個人情報の漏洩、紛失等を防止するため、適切なセキュリティ対策を講じます。</p>
                    </div>
                </div>
                
                <div class="privacy-check">
                    <label class="checkbox-container">
                        <input type="checkbox" name="privacy_agree" value="1" required <?php echo !empty($inputs) ? 'checked' : ''; ?>>
                        <span class="checkmark"></span>
                        <span class="check-text">個人情報の取り扱いに同意する</span>
                    </label>
                </div>
            </div>

            <input type="text" name="honeypot" class="hidden-honeypot" autocomplete="off">
            
            <div class="form-submit">
                <button type="submit" class="submit-btn">
                    SEND MESSAGE <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>

    </div>
</section>

<style>
/* --- Contact Page Styles --- */

/* 1. ヒーローエリア (共通デザイン) */
.contact-hero {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 120px 0 80px;
    text-align: center;
    position: relative;
}
.contact-hero::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background-color: var(--accent-color);
    margin: 20px auto 0;
}
.hero-title {
    font-family: 'Montserrat', sans-serif;
    font-size: 2.5rem;
    margin: 0;
    letter-spacing: 0.1em;
}
.hero-subtitle {
    margin-top: 10px;
    font-size: 0.9rem;
    opacity: 0.8;
}

/* 2. メインコンテナ */
.contact-section {
    padding: 60px 0 100px;
    background-color: var(--bg-color); /* 薄いグレー */
    min-height: 60vh;
}
.narrow { max-width: 700px; margin: 0 auto; }

.contact-intro {
    text-align: center;
    margin-bottom: 50px;
    color: #555;
    line-height: 1.8;
}

/* 3. エラーメッセージ */
.error-box {
    background: #fff5f5;
    border: 1px solid #e53e3e;
    color: #c53030;
    padding: 15px;
    margin-bottom: 30px;
    border-radius: 4px;
    text-align: center;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* 4. フォームカードデザイン */
.contact-form {
    background: var(--white);
    padding: 50px;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05); /* 柔らかい影 */
    border-top: 4px solid var(--primary-color); /* 上部に緑のアクセント */
}

.form-group { margin-bottom: 30px; }

label {
    display: block;
    margin-bottom: 10px;
    color: var(--primary-color);
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 0.9rem;
}

.required {
    background: #e53e3e; /* 赤 */
    color: #fff;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 2px;
    margin-left: 8px;
    font-weight: normal;
    vertical-align: text-bottom;
}

/* 入力欄（クリーンデザイン） */
.clean-input {
    width: 100%;
    padding: 15px;
    background: #f8f8f8;
    border: 1px solid #ddd;
    border-radius: 4px;
    color: var(--text-color);
    font-size: 1rem;
    transition: 0.3s;
    box-sizing: border-box; /* 崩れ防止 */
}

.clean-input:focus {
    outline: none;
    border-color: var(--accent-color); /* フォーカス時にゴールド */
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.1);
}

/* プライバシーポリシー */
.privacy-section { margin-top: 40px; margin-bottom: 40px; }

.privacy-box {
    height: 150px;
    overflow-y: scroll;
    background: #f8f8f8;
    border: 1px solid #eee;
    padding: 20px;
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 20px;
    border-radius: 4px;
}
.privacy-content p { margin-bottom: 10px; line-height: 1.6; margin-top: 0; }

/* チェックボックス装飾 */
.checkbox-container {
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    position: relative;
    padding-left: 35px; /* チェックマークのスペース */
}

.checkbox-container input {
    opacity: 0;
    position: absolute;
    cursor: pointer;
    height: 0;
    width: 0;
}

.checkmark {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    height: 24px;
    width: 24px;
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    transition: 0.2s;
}

.checkbox-container:hover input ~ .checkmark { background-color: #f0f0f0; }
.checkbox-container input:checked ~ .checkmark {
    background-color: var(--primary-color); /* 緑 */
    border-color: var(--primary-color);
}

/* チェックマーク */
.checkmark:after {
    content: "";
    position: absolute;
    display: none;
    left: 8px;
    top: 4px;
    width: 6px;
    height: 12px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}
.checkbox-container input:checked ~ .checkmark:after { display: block; }
.check-text { font-weight: bold; color: var(--text-color); }

/* 送信ボタン */
.form-submit { text-align: center; margin-top: 40px; }

.submit-btn {
    background: var(--accent-color); /* ゴールド背景 */
    color: var(--white);
    border: none;
    padding: 16px 60px;
    font-size: 1rem;
    font-weight: bold;
    font-family: 'Montserrat', sans-serif;
    letter-spacing: 0.1em;
    border-radius: 50px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(197, 160, 89, 0.4);
}

.submit-btn:hover {
    background: var(--primary-color); /* ホバーで深緑 */
    box-shadow: 0 5px 15px rgba(15, 44, 37, 0.4);
    transform: translateY(-2px);
}
.submit-btn i { margin-left: 10px; }
.form-group label {
color: #000000;
}

/* スマホ対応 */
@media (max-width: 768px) {
    .contact-form { padding: 30px 20px; }
    .submit-btn { width: 100%; }
    .hero-title { font-size: 2rem; }
}
</style>

<script>
    // ブラウザバック時の入力値リセット制御（JS部分は変更なし）
    window.addEventListener('pageshow', function(event) {
        var form = document.getElementById('contactForm');
        if (!form) return;

        if (sessionStorage.getItem('contact_completed') === 'true') {
            var inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(function(input) {
                if(input.type === 'checkbox') input.checked = false;
                else input.value = '';
            });
            sessionStorage.removeItem('contact_completed');
            return;
        }
    });
</script>

<?php include 'includes/footer.php'; ?>