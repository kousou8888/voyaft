<?php
// travel/contact.php
session_start();
$page_title = 'Contact';

// キャッシュ無効化
header('Expires: -1');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// エラーと入力値の復元
$error_message = $_SESSION['error_message'] ?? '';
$inputs = $_SESSION['form_inputs'] ?? [];

unset($_SESSION['error_message']);
unset($_SESSION['form_inputs']);

include 'includes/header.php';
?>

<header class="hero-slider sub_pages">
    <div class="hero-item active">
        <img src="assets/images/about/about_bg_1.jpg" alt="Hero Image">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-title">
            <h1>Get In Touch</h1>
            <p class="hero-subtitle">Let's plan the next adventure.</p>
        </div>
    </div>
</header>

<section class="contact-section">
    <p class="contact-intro">
        旅に関するご質問、お仕事のご依頼、あるいはただの旅話でも。<br>
        内容を確認次第、通常 1〜2 営業日以内にご連絡いたします。
    </p>

    <?php if (!empty($error_message)): ?>
        <div class="travel-error-box">
            <i class="fas fa-exclamation-circle"></i>
            <div><?php echo nl2br(htmlspecialchars($error_message)); ?></div>
        </div>
    <?php endif; ?>

    <form action="../send_mail.php" method="post" id="contactForm" class="contact-form">
        <div class="form-group">
            <label for="name">Name / お名前 <span class="req-badge">必須</span></label>
            <input type="text" id="name" name="name" class="form-control" placeholder="例：山田 太郎" value="<?php echo htmlspecialchars($inputs['name'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email / メールアドレス <span class="req-badge">必須</span></label>
            <input type="email" id="email" name="email" class="form-control" placeholder="例：info@example.com" value="<?php echo htmlspecialchars($inputs['email'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="form-group">
            <label for="message">Message / お問い合わせ内容 <span class="req-badge">必須</span></label>
            <textarea id="message" name="message" rows="7" class="form-control" placeholder="ご質問やご依頼内容をご記入ください。" required><?php echo htmlspecialchars($inputs['message'] ?? '', ENT_QUOTES); ?></textarea>
        </div>

        <div class="form-group">
            <label>Privacy Policy / 個人情報の取り扱いについて <span class="req-badge">必須</span></label>
            <div class="travel-privacy-box">
                <p><strong>個人情報の取り扱いについて</strong></p>
                <p>当サイト（以下「当方」）は、お問い合わせフォームから取得する個人情報について、以下の通り適切に取り扱います。</p>
                <p>1. 取得する個人情報：氏名、メールアドレス、お問い合わせ内容。</p>
                <p>2. 利用目的：お問い合わせへの回答およびご連絡のため。</p>
                <p>3. 第三者提供：法令に基づく場合を除き、ご本人の同意なく第三者に提供することはありません。</p>
                <p>4. 安全管理：個人情報の漏洩、紛失等を防止するため、適切なセキュリティ対策を講じます。</p>
            </div>
            <div class="travel-agree-wrap">
                <label class="travel-agree-label">
                    <input type="checkbox" name="privacy_agree" value="1" required <?php echo !empty($inputs) ? 'checked' : ''; ?>>
                    <span>個人情報の取り扱いに同意する</span>
                </label>
            </div>
        </div>

        <input type="text" name="honeypot" style="display:none !important;" tabindex="-1" autocomplete="off">
        <input type="hidden" name="source" value="travel_site">

        <button type="submit" class="submit-btn">SEND MESSAGE <i class="fas fa-paper-plane" style="margin-left:8px;"></i></button>
    </form>
</section>

<style>
    .travel-error-box {
        background: #fef2f2;
        border: 1px solid #f5c2c7;
        color: #b42318;
        padding: 14px 18px;
        margin-bottom: 28px;
        border-radius: 6px;
        font-size: 0.92rem;
        line-height: 1.65;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .req-badge {
        display: inline-block;
        margin-left: 8px;
        padding: 2px 8px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #fff;
        background: var(--accent-rust);
        border-radius: 3px;
        vertical-align: middle;
    }
    .travel-privacy-box {
        height: 145px;
        overflow-y: auto;
        background: #faf9f6;
        border: 1px solid #ddd;
        padding: 16px 18px;
        font-size: 0.85rem;
        color: #555;
        line-height: 1.75;
        margin-bottom: 16px;
    }
    .travel-privacy-box p {
        margin: 0 0 8px;
    }
    .travel-agree-wrap {
        text-align: center;
        margin-top: 12px;
    }
    .travel-agree-label {
        display: inline-flex !important;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 0.95rem !important;
        font-weight: 600;
        color: var(--accent-dark);
    }
    .travel-agree-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--accent-rust);
        cursor: pointer;
    }
</style>

<script>
    window.addEventListener('pageshow', function() {
        var form = document.getElementById('contactForm');
        if (!form) return;
        if (sessionStorage.getItem('contact_completed') === 'true') {
            form.querySelectorAll('input, textarea').forEach(function(input) {
                if (input.type === 'checkbox') input.checked = false;
                else if (input.type !== 'hidden') input.value = '';
            });
            sessionStorage.removeItem('contact_completed');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
