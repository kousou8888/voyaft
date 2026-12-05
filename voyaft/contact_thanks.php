<?php
$page_title = '送信完了';
require_once __DIR__ . '/includes/header.php';
?>

<style>
    .vct-main {
        min-height: 72vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 72px 24px;
        background: var(--vh-bg-light);
    }
    .vct-card {
        width: 100%;
        max-width: 580px;
        background: #ffffff;
        border: 1px solid var(--vh-border);
        border-radius: 22px;
        padding: 52px 36px;
        text-align: center;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
    }
    .vct-icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.9rem;
        margin-bottom: 20px;
    }
    .vct-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px;
    }
    .vct-sub {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: var(--vh-primary);
        margin-bottom: 22px;
    }
    .vct-text {
        font-size: 0.96rem;
        color: #334155;
        line-height: 1.85;
        margin: 0 0 16px;
    }
    .vct-note {
        font-size: 0.84rem;
        color: var(--vh-muted);
        background: #f8fafc;
        border: 1px solid var(--vh-border);
        border-radius: 10px;
        padding: 14px 16px;
        margin: 0 0 32px;
        line-height: 1.7;
    }
</style>

<main class="vct-main">
    <div class="vct-card">
        <div class="vct-icon"><i class="fas fa-check"></i></div>
        <h2 class="vct-title">Thank You</h2>
        <span class="vct-sub">お問い合わせを受け付けました</span>

        <p class="vct-text">
            お問い合わせいただきありがとうございます。<br>
            内容を確認次第、通常 1〜2 営業日以内にご連絡いたします。
        </p>

        <p class="vct-note">
            ご入力いただいたメールアドレス宛に自動返信メールをお送りしております。<br>
            万が一届かない場合は、迷惑メールフォルダもあわせてご確認ください。
        </p>

        <a href="index.php" class="vh-btn vh-btn-dark">
            <i class="fas fa-home"></i> トップページへ戻る
        </a>
    </div>
</main>

<script>
    sessionStorage.setItem('contact_completed', 'true');
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
