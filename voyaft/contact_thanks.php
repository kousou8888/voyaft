<?php
// ページ設定
$page_title = "Sent Successfully";
include 'includes/header.php'; 
?>

<section class="section-container thanks-container">
    <div class="container narrow thanks-narrow">

        <div class="thanks-content">
            <div class="section-title thanks-title-wrap">
                <h2 class="thanks-title">Thank You</h2>
                <span class="thanks-subtitle">送信完了</span>
            </div>

            <p class="thanks-text">
                お問い合わせありがとうございます。<br>
                内容を確認次第、担当者よりご連絡いたします。
            </p>

            <p class="thanks-subtext">
                ※自動返信メールをお送りしております。<br>
                万が一届かない場合は、迷惑メールフォルダをご確認ください。
            </p>

            <a href="index.php" class="back-btn">Back to Top</a>
        </div>

    </div>
</section>

<script>
    sessionStorage.setItem('contact_completed', 'true');
</script>

<style>
.back-btn {
    display: inline-block;
    padding: 15px 50px;
    border: 1px solid #00ffff;
    color: #00ffff;
    text-decoration: none;
    border-radius: 50px;
    transition: all 0.3s ease;
    font-weight: bold;
    letter-spacing: 0.1em;
    background: rgba(0, 255, 255, 0.05);
}

.back-btn:hover {
    background: #00ffff;
    color: #000;
    box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
    transform: translateY(-3px);
}
</style>

<?php include 'includes/footer.php'; ?>