<?php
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

require_once __DIR__ . '/includes/header.php';
?>

<style>
    .vc-hero {
        background: linear-gradient(135deg, #070b14 0%, #0f172a 60%, #1e293b 100%);
        color: #ffffff;
        padding: 88px 24px 68px;
        text-align: center;
    }
    .vc-eyebrow {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #38bdf8;
        margin-bottom: 10px;
    }
    .vc-hero h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #ffffff;
    }
    .vc-hero p {
        color: #cbd5e1;
        font-size: 0.98rem;
        max-width: 600px;
        margin: 0 auto;
    }
    .vc-main {
        padding: 56px 0 96px;
        background: var(--vh-bg-light);
    }
    .vc-container {
        max-width: 780px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .vc-topics {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-bottom: 32px;
    }
    .vc-topic-chip {
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        background: #ffffff;
        border: 1px solid var(--vh-border);
        padding: 6px 14px;
        border-radius: 999px;
    }
    .vc-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.6;
    }
    .vc-error i {
        margin-top: 3px;
        flex-shrink: 0;
    }
    .vc-card {
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 20px;
        padding: 44px 42px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
    }
    .vc-field {
        margin-bottom: 26px;
    }
    .vc-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .vc-req {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .vc-input {
        width: 100%;
        padding: 13px 16px;
        background: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px;
        color: #0f172a !important;
        font-size: 0.96rem;
        font-family: inherit;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }
    .vc-input:focus {
        outline: none;
        border-color: var(--vh-primary) !important;
        background: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
    }
    textarea.vc-input {
        resize: vertical;
        min-height: 160px;
        line-height: 1.75;
    }
    .vc-privacy-box {
        height: 150px;
        overflow-y: auto;
        background: #f8fafc;
        border: 1px solid var(--vh-border);
        border-radius: 10px;
        padding: 18px 20px;
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.75;
        margin-bottom: 18px;
    }
    .vc-privacy-box p {
        margin: 0 0 10px;
    }
    .vc-privacy-box p:last-child {
        margin-bottom: 0;
    }
    .vc-agree-wrap {
        display: flex;
        justify-content: center;
        margin: 18px 0 32px;
    }
    .vc-agree-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
        user-select: none;
    }
    .vc-agree-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--vh-primary);
        cursor: pointer;
    }
    .vc-honeypot {
        display: none !important;
        visibility: hidden;
        position: absolute;
        left: -9999px;
    }
    .vc-submit-wrap {
        text-align: center;
    }
    .vc-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: 260px;
        padding: 15px 36px;
        border-radius: 999px;
        border: none;
        background: var(--vh-grad);
        color: #ffffff;
        font-size: 0.96rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(79, 70, 229, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .vc-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(79, 70, 229, 0.48);
    }
    @media (max-width: 640px) {
        .vc-card { padding: 28px 20px; }
        .vc-submit-btn { width: 100%; }
    }
</style>

<section class="vc-hero">
    <div class="container">
        <span class="vc-eyebrow">Contact</span>
        <h2>無料相談・お問い合わせ</h2>
        <p>要件が固まっていない段階でも構いません。内容を確認のうえ、通常 1〜2 営業日以内にご返信いたします。</p>
    </div>
</section>

<main class="vc-main">
    <div class="vc-container">
        <div class="vc-topics">
            <span class="vc-topic-chip"><i class="fas fa-check text-primary mr-1"></i> Webサイト制作・リニューアル</span>
            <span class="vc-topic-chip"><i class="fas fa-check text-primary mr-1"></i> 自社EC・Stripe決済導入</span>
            <span class="vc-topic-chip"><i class="fas fa-check text-primary mr-1"></i> 軽量独自CMS・管理画面</span>
            <span class="vc-topic-chip"><i class="fas fa-check text-primary mr-1"></i> 3D表現・業務自動化</span>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="vc-error">
                <i class="fas fa-exclamation-circle"></i>
                <div><?php echo nl2br(htmlspecialchars($error_message)); ?></div>
            </div>
        <?php endif; ?>

        <form action="send_mail.php" method="post" id="contactForm" class="vc-card">
            <div class="vc-field">
                <label for="name" class="vc-label">お名前 <span class="vc-req">必須</span></label>
                <input type="text" id="name" name="name" class="vc-input" placeholder="例：山田 太郎" value="<?php echo htmlspecialchars($inputs['name'] ?? '', ENT_QUOTES); ?>" required>
            </div>

            <div class="vc-field">
                <label for="email" class="vc-label">メールアドレス <span class="vc-req">必須</span></label>
                <input type="email" id="email" name="email" class="vc-input" placeholder="例：info@example.com" value="<?php echo htmlspecialchars($inputs['email'] ?? '', ENT_QUOTES); ?>" required>
            </div>

            <div class="vc-field">
                <label for="message" class="vc-label">お問い合わせ内容 <span class="vc-req">必須</span></label>
                <textarea id="message" name="message" rows="7" class="vc-input" placeholder="ご相談内容や現在の課題、ご検討中のスケジュールなどをご記入ください。" required><?php echo htmlspecialchars($inputs['message'] ?? '', ENT_QUOTES); ?></textarea>
            </div>

            <div class="vc-field">
                <span class="vc-label">個人情報の取り扱いについて <span class="vc-req">必須</span></span>
                <div class="vc-privacy-box">
                    <p><strong>個人情報の取り扱いについて</strong></p>
                    <p>当サイト（以下「当方」）は、お問い合わせフォームから取得する個人情報について、以下の通り適切に取り扱います。</p>
                    <p>1. 取得する個人情報：氏名、メールアドレス、お問い合わせ内容。</p>
                    <p>2. 利用目的：お問い合わせへの回答およびご連絡のため。</p>
                    <p>3. 第三者提供：法令に基づく場合を除き、ご本人の同意なく第三者に提供することはありません。</p>
                    <p>4. 安全管理：個人情報の漏洩、紛失等を防止するため、適切なセキュリティ対策を講じます。</p>
                </div>

                <div class="vc-agree-wrap">
                    <label class="vc-agree-label">
                        <input type="checkbox" name="privacy_agree" value="1" required <?php echo !empty($inputs) ? 'checked' : ''; ?>>
                        <span>個人情報の取り扱いに同意する</span>
                    </label>
                </div>
            </div>

            <input type="text" name="honeypot" class="vc-honeypot" tabindex="-1" autocomplete="off">

            <div class="vc-submit-wrap">
                <button type="submit" class="vc-submit-btn">
                    この内容で送信する <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    // ブラウザバック時の入力値リセット制御
    window.addEventListener('pageshow', function() {
        var form = document.getElementById('contactForm');
        if (!form) return;

        if (sessionStorage.getItem('contact_completed') === 'true') {
            var inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(function(input) {
                if (input.type === 'checkbox') input.checked = false;
                else input.value = '';
            });
            sessionStorage.removeItem('contact_completed');
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
