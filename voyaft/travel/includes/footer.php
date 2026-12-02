<?php
// travel/includes/footer.php
?>
    <footer style="background:#2c4f45; color:#fff; padding:40px; text-align:center; margin-top: auto;">
        <p>&copy; 2024 Wanderlust. All Rights Reserved.</p>
    </footer>

    <script>
        // Nav Scroll Effect
        // トップページ（ヒーローがある場合）のみスクロールで背景色を変える
        const nav = document.querySelector('.t-nav');
        const isHome = !nav.classList.contains('scrolled-static');

        if (isHome) {
            window.addEventListener('scroll', () => {
                if(window.scrollY > 100) nav.classList.add('scrolled');
                else nav.classList.remove('scrolled');
            });
        }
    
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
        </script>
</body>
</html>