<?php
// includes/footer.php
?>
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <div class="footer-brand">
                    <h2 class="footer-logo"><a href="index.php"><img src="assets/images/base/logo.png" alt="VOYAFT" style="height: 40px; width: auto;"></a></h2>
                    <p class="footer-desc">
                        Logic & Nature.<br>
                        論理と感性を融合させる<br>
                        Webクリエイターのポートフォリオ。
                    </p>
                </div>

                <div class="footer-nav">
                    <h3 class="footer-title">Sitemap</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#about">About Me</a></li>
                        <li><a href="works.php">Works</a></li>
                        <li><a href="blog.php">Blog & News</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-nav">
                    <h3 class="footer-title">Works Category</h3>
                    <ul>
                        <li><a href="index.php#works">Web Creative</a></li>
                        <li><a href="index.php#works">Marketing</a></li>
                        <li><a href="index.php#works">Graphic / Photo</a></li>
                    </ul>
                </div>

                <div class="footer-nav external-nav">
                    <h3 class="footer-title">Other Project</h3>
                    <ul>
                        <li>
                            <a href="https://travel.voyaft.com/" target="_blank" rel="noopener" class="travel-link">
                                <i class="fas fa-plane-departure"></i> Travel Blog
                                <span class="sub-text">旅と写真の記録</span>
                            </a>
                        </li>
                        </ul>
                </div>

            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> voyaft All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script src="./assets/js/script.js"></script>

    <script>
        // ローディング処理 (パーセンテージ付き)
        document.addEventListener('DOMContentLoaded', function() {
            const percentElement = document.getElementById('loading-percent');
            const overlay = document.getElementById('loading-overlay');
            let progress = 0;
            
            // 1. 疑似カウントアップ (読み込み完了前)
            // 10msごとにランダムに数値を増やし、99%で止める
            const timer = setInterval(() => {
                if (progress < 99) {
                    progress += Math.random() * 2; // ランダムに進める
                    if (progress > 99) progress = 99;
                    if (percentElement) {
                        percentElement.textContent = Math.floor(progress) + '%';
                    }
                }
            }, 50);

            // 2. 読み込み完了時の処理
            window.addEventListener('load', function() {
                // タイマーを止めて100%にする
                clearInterval(timer);
                if (percentElement) {
                    percentElement.textContent = '100%';
                }

                // 100%を見せるために少し待ってから消す
                setTimeout(() => {
                    if (overlay) {
                        overlay.classList.add('loaded');
                    }
                }, 400); // 0.4秒待機

                // フェードアウト後に削除
                if (overlay) {
                    overlay.addEventListener('transitionend', function() {
                        overlay.remove();
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const categoryCards = document.querySelectorAll('.category-card');
            const targetSection = document.getElementById('works');

            categoryCards.forEach(card => {
                // (e) を追加してイベントを受け取る
                card.addEventListener('click', (e) => {
                    
                    // 【重要】ブラウザの瞬間移動（標準のリンク動作）をここでストップ！
                    e.preventDefault(); 

                    // ヘッダーが固定されている場合は、その高さ分（例: 80px）ズラす
                    const headerOffset = 80; 
                    const elementPosition = targetSection.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    // ゆるっとスクロールを実行
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: "smooth"
                    });
                });
            });
        });
    </script>
</body>
</html>